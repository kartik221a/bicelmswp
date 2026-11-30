<?php
/**
 * Clean ALL test/e2e artifacts so the exported database ships production-clean.
 * Keeps: admin (1) and the demo student (3) with the free-course enrolment.
 *
 * Run: wp eval-file scripts/clean-for-export.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;

echo "== Cleaning test artifacts for export ==\n";

/* 1. Orders: HPOS + legacy + related logs. */
$order_ids = $wpdb->get_col( "SELECT id FROM {$wpdb->prefix}wc_orders" );
foreach ( $order_ids as $oid ) {
	$order = wc_get_order( $oid );
	if ( $order ) {
		$order->delete( true );
	} else {
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->prefix}wc_orders WHERE id = %d", $oid ) );
	}
}
$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}wc_order_addresses" );
$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}wc_order_operational_data" );
$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}wc_order_stats" );
$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}wc_order_product_lookup" );
$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}wc_order_coupon_lookup" );
$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}wc_order_tax_lookup" );
$wpdb->query( "DELETE FROM {$wpdb->posts} WHERE post_type IN ('shop_order','shop_order_refund')" );
$wpdb->query( "DELETE pm FROM {$wpdb->postmeta} pm LEFT JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE p.ID IS NULL" );
echo "  orders removed: " . count( $order_ids ) . "\n";

/* 2. Tutor ledger rows referencing test orders. */
$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}tutor_earnings" );
echo "  tutor earnings truncated\n";

/* 3. E2E test users (everything except admin id=1 and demo student id=3). */
$keep   = array( 1, 3 );
$users  = $wpdb->get_col( "SELECT ID FROM {$wpdb->users}" );
$removed = 0;
foreach ( $users as $uid ) {
	if ( in_array( (int) $uid, $keep, true ) ) {
		continue;
	}
	if ( function_exists( 'wp_delete_user' ) ) {
		wp_delete_user( (int) $uid );
	} else {
		require_once ABSPATH . 'wp-admin/includes/user.php';
		wp_delete_user( (int) $uid );
	}
	$removed++;
}
echo "  test users removed: $removed\n";

/* 4. Orphaned enrolments + audit + certificates (fresh ledger). */
$wpdb->query( "DELETE FROM {$wpdb->posts} WHERE post_type = 'tutor_enrolled' AND post_author NOT IN (1,3)" );
$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}bice_payment_log" );
$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}bice_certificates" );
echo "  enrolments kept only for demo student; audit + certificates truncated\n";

/* 5. Legacy Razorpay webhook table (gateway switched to Cashfree). */
$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}rzp_webhook_requests" );
echo "  legacy rzp_webhook_requests dropped\n";

/* 6. Transients / sessions from local testing. */
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_bice_rl_%' OR option_name LIKE '_transient_timeout_bice_rl_%'" );
$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}woocommerce_sessions" );
echo "  sessions + rate-limit transients cleared\n";

echo "== done ==\n";
