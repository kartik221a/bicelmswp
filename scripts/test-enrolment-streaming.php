<?php
/**
 * End-to-end test: WooCommerce order -> verified enrolment -> protected streaming.
 *
 * Run: wp eval-file scripts/test-enrolment-streaming.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo "== BICE enrolment + streaming e2e tests ==\n";

// Fresh student each run so Tutor's in-process cache cannot leak results
// from the "before payment" check into the "after payment" check.
$student_id = wp_insert_user( array(
    'user_login'   => 'stream_e2e_' . time(),
    'user_email'   => 'stream-e2e-' . time() . '@bice-learning.local',
    'user_pass'    => wp_generate_password( 20 ),
    'display_name' => 'Stream E2E',
    'role'         => 'subscriber',
) );
$excel_id   = 18; // paid course
global $wpdb;
$lesson_id = (int) $wpdb->get_var(
    "SELECT p.ID FROM {$wpdb->posts} p
     JOIN {$wpdb->postmeta} pm ON pm.post_id = p.ID AND pm.meta_key = '_bice_video_id'
     JOIN {$wpdb->posts} t ON t.ID = p.post_parent AND t.post_type = 'topics'
     WHERE t.post_parent = {$excel_id} AND p.post_status = 'publish'
     ORDER BY t.menu_order, p.menu_order LIMIT 1"
);
echo "fresh student: $student_id\n";

/* ---------------------------------------------------------------
 * 1. WooCommerce order -> enrolment
 * ------------------------------------------------------------- */
$order = wc_create_order( array( 'customer_id' => $student_id, 'status' => 'pending' ) );
$order->add_product( wc_get_product( 38 ), 1 );
$order->set_payment_method( 'cashfree' );
$order->set_payment_method_title( 'Cashfree (UPI)' );
$order->calculate_totals();
$order->save();
$order_id = $order->get_id();
echo "order created: $order_id total=" . $order->get_total() . "\n";

$pre = tutor_utils()->is_enrolled( $excel_id, $student_id );
echo "enrolled before payment: " . ( $pre && is_object( $pre ) ? 'YES (BAD)' : 'no (correct)' ) . "\n";

// Payment verified by gateway -> order processing -> completed.
$status_handler = 'BICE_Enrolment::on_order_paid';
$order->update_status( 'processing' );
$order->update_status( 'completed' );

// Direct SQL (tutor_utils()->is_enrolled caches per-process and would return
// the pre-payment negative result even after enrolment).
global $wpdb;
$enrolled_id = (int) $wpdb->get_var( $wpdb->prepare(
    "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'tutor_enrolled' AND post_parent = %d AND post_author = %d AND post_status = 'completed'",
    $excel_id, $student_id
) );
echo "enrolled after completed order: " . ( $enrolled_id ? 'YES (enrollment #' . $enrolled_id . ')' : 'NO (FAIL)' ) . "\n";

// Audit log entries?
global $wpdb;
$logs = $wpdb->get_col( "SELECT event FROM {$wpdb->prefix}bice_payment_log WHERE order_id = {$order_id} ORDER BY id ASC" );
echo "audit trail: " . implode( ' -> ', $logs ) . "\n";

/* ---------------------------------------------------------------
 * 2. Access control: content access + signed playback URL
 * ------------------------------------------------------------- */
wp_set_current_user( $student_id );

$can_access = bice_user_can_access_content( $lesson_id, $student_id );
echo "student can access paid lesson now: " . ( $can_access ? 'YES' : 'NO (FAIL)' ) . "\n";

$playback = BICE_Video_Guard::playback_url( $lesson_id, $student_id );
echo "playback url minted: " . ( $playback ? 'YES (token: ' . parse_url( $playback, PHP_URL_QUERY ) . ')' : 'NO (FAIL)' ) . "\n";

// Token sanity: user match, expiry, and rejection for another lesson.
$url_parts = array();
parse_str( (string) parse_url( $playback, PHP_URL_QUERY ), $url_parts );
$token = $url_parts['t'] ?? '';
$v = bice_verify_token( 'stream', $lesson_id, $token );
echo "token verifies (same lesson): " . ( $v['ok'] ? 'YES user=' . $v['user_id'] : 'NO ' . $v['reason'] ) . "\n";

$other_lesson = 93; // Power BI course lesson (not purchased)
$v2 = bice_verify_token( 'stream', $other_lesson, $token );
echo "token on DIFFERENT lesson: " . ( $v2['ok'] ? 'ACCEPTED (SECURITY BUG!)' : 'rejected (correct)' ) . "\n";

// A token minted for user A must NOT verify inside user B's session
// (binding comes from the logged-in session, never from the token).
$admin_id  = 1;
$admin_tok = bice_sign_token( 'stream', $lesson_id, $admin_id, 600 );
$v3        = bice_verify_token( 'stream', $lesson_id, $admin_tok );
echo "admin token rejected in student session: " . ( ! $v3['ok'] ? 'YES (correct)' : 'ACCEPTED (SECURITY BUG!)' ) . "\n";

/* ---------------------------------------------------------------
 * 3. Expired token rejected
 * ------------------------------------------------------------- */
$expired_token = bice_sign_token( 'stream', $lesson_id, $student_id, 1 );
sleep( 2 );
$v4 = bice_verify_token( 'stream', $lesson_id, $expired_token );
echo "expired token: " . ( ! $v4['ok'] && 'expired' === $v4['reason'] ? 'rejected (correct)' : 'ACCEPTED (BUG)' ) . "\n";

/* ---------------------------------------------------------------
 * 4. Resource download tokens
 * ------------------------------------------------------------- */
$res_token = bice_sign_token( 'resource', 0, $student_id, 900 );
$rv = bice_verify_token( 'resource', 0, $res_token );
echo "resource token: " . ( $rv['ok'] && $rv['user_id'] === $student_id ? 'OK' : 'FAIL' ) . "\n";

/* ---------------------------------------------------------------
 * 5. Enrolment for another student must NOT exist
 * ------------------------------------------------------------- */
$other = tutor_utils()->is_enrolled( $excel_id, get_user_by( 'login', 'bice_admin' ) ? get_user_by( 'login', 'bice_admin' )->ID : 0 );
echo "admin not enrolled as student: " . ( ! $other ? 'correct' : 'unexpected' ) . "\n";

/* ---------------------------------------------------------------
 * 6. Cleanup: keep the order (realistic data) but revoke for isolation
 * ------------------------------------------------------------- */
echo "\n== Tests finished ==\n";
