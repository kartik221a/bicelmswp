<?php
/**
 * Clean re-test: fresh student -> paid order -> enrolment (no duplicates)
 * -> access -> signed playback. Also verifies revocation on refund.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo "== BICE clean e2e (v2) ==\n";

// Remove earlier test enrollments for student 3 + course 18 (test artifacts).
global $wpdb;
$removed = $wpdb->query(
	"DELETE FROM {$wpdb->posts} WHERE post_type = 'tutor_enrolled' AND post_parent = 18 AND post_author = 3"
);
$wpdb->query( "DELETE pm FROM {$wpdb->postmeta} pm LEFT JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE p.ID IS NULL" );
echo "cleaned old test enrollments: $removed\n";

// Fresh student.
$student_id = wp_insert_user( array(
	'user_login'   => 'e2e_student_' . time(),
	'user_email'   => 'e2e-' . time() . '@bice-learning.local',
	'user_pass'    => wp_generate_password( 20 ),
	'display_name' => 'E2E Student',
	'role'         => 'subscriber',
) );
echo "fresh student: $student_id\n";

// Paid order.
$order = wc_create_order( array( 'customer_id' => $student_id, 'status' => 'pending' ) );
$order->add_product( wc_get_product( 38 ), 1 );
$order->set_payment_method( 'cashfree' );
$order->set_payment_method_title( 'Cashfree (UPI)' );
$order->calculate_totals();
$order->save();
$order_id = $order->get_id();

// Mark paid (gateway verified) -> hooks fire.
$order->update_status( 'processing' );
$order->update_status( 'completed' );

// Direct count: must be EXACTLY 1.
$n = (int) $wpdb->get_var(
	$wpdb->prepare(
		"SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'tutor_enrolled' AND post_parent = %d AND post_author = %d AND post_status = 'completed'",
		18,
		$student_id
	)
);
echo "enrollment records (must be 1): $n\n";

// Idempotency: run repair again - must not duplicate.
BICE_Enrolment::ensure_order_enrolment( $order_id );
BICE_Enrolment::ensure_order_enrolment( $order_id );
$n2 = (int) $wpdb->get_var(
	$wpdb->prepare(
		"SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'tutor_enrolled' AND post_parent = %d AND post_author = %d AND post_status IN ('completed','pending')",
		18,
		$student_id
	)
);
echo "after idempotent repair runs (must be 1): $n2\n";

// Access + playback. Resolve the protected-video lesson of course 18 dynamically.
$video_lesson = (int) $wpdb->get_var(
    "SELECT p.ID FROM {$wpdb->posts} p
     JOIN {$wpdb->postmeta} pm ON pm.post_id = p.ID AND pm.meta_key = '_bice_video_id'
     JOIN {$wpdb->posts} t ON t.ID = p.post_parent AND t.post_type = 'topics'
     WHERE t.post_parent = 18 AND p.post_status = 'publish'
     ORDER BY t.menu_order, p.menu_order LIMIT 1"
);
echo "video lesson of course 18: $video_lesson\n";

wp_set_current_user( $student_id );
$can = bice_user_can_access_content( $video_lesson, $student_id );
echo "student can access paid lesson: " . ( $can ? 'YES' : 'NO (FAIL)' ) . "\n";

$url = BICE_Video_Guard::playback_url( $video_lesson, $student_id );
parse_str( (string) parse_url( $url, PHP_URL_QUERY ), $q );
$v = bice_verify_token( 'stream', $video_lesson, $q['t'] ?? '' );
echo "playback token valid for lesson $video_lesson + user $student_id: " . ( $v['ok'] && $v['user_id'] === $student_id ? 'YES' : 'NO' ) . "\n";

// Refund -> revocation.
$order->update_status( 'refunded' );
$still = (int) $wpdb->get_var(
	$wpdb->prepare(
		"SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'tutor_enrolled' AND post_parent = %d AND post_author = %d AND post_status = 'completed'",
		18,
		$student_id
	)
);
echo "completed enrollments after refund (must be 0): $still\n";
wp_set_current_user( $student_id );
$can_after = bice_user_can_access_content( 87, $student_id );
echo "student can access lesson after refund: " . ( $can_after ? 'YES (SECURITY BUG!)' : 'NO (correct)' ) . "\n";

echo "\n== done ==\n";
