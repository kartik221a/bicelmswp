<?php
/**
 * Plugin Name: BICE LMS Core
 * Plugin URI:  https://github.com/kartik221a/bicelmswp
 * Description: Custom platform glue for the BICE learning platform: Firebase Authentication sync, protected video streaming, purchase-gated learning resources, verified WooCommerce/Razorpay enrolment, certificates, wishlist, notifications and site security hardening. Requires Elementor, Tutor LMS and WooCommerce.
 * Version:     1.0.0
 * Author:      BICE Learning Platform
 * Author URI:  https://github.com/kartik221a
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: bice-lms-core
 * Requires at least: 6.5
 * Requires PHP: 8.1
 *
 * Security notes:
 *  - No API keys or secrets are stored in code. Firebase PUBLIC web config may
 *    be defined in wp-config.php (BICE_FIREBASE_PROJECT_ID / BICE_FIREBASE_API_KEY);
 *    payment keys live only in WooCommerce settings.
 *  - Every REST endpoint performs capability/permission checks; sensitive
 *    endpoints are rate limited.
 *
 * @package BICE_LMS_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'BICE_CORE_VERSION', '1.0.0' );
define( 'BICE_CORE_FILE', __FILE__ );
define( 'BICE_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'BICE_CORE_URL', plugin_dir_url( __FILE__ ) );

/**
 * Secure media directory (outside uploads, never publicly reachable on a
 * correctly configured server; see hostable/DEPLOYMENT.md for the Apache /
 * LiteSpeed rules that enforce this and the nginx equivalent).
 */
define( 'BICE_SECURE_MEDIA_DIR', WP_CONTENT_DIR . '/bice-secure-media' );
define( 'BICE_SECURE_VIDEO_DIR', BICE_SECURE_MEDIA_DIR . '/videos' );
define( 'BICE_SECURE_RESOURCE_DIR', BICE_SECURE_MEDIA_DIR . '/resources' );

require_once BICE_CORE_DIR . 'includes/functions.php';
require_once BICE_CORE_DIR . 'includes/class-bice-security.php';
require_once BICE_CORE_DIR . 'includes/class-bice-firebase-auth.php';
require_once BICE_CORE_DIR . 'includes/class-bice-video-guard.php';
require_once BICE_CORE_DIR . 'includes/class-bice-resources.php';
require_once BICE_CORE_DIR . 'includes/class-bice-enrolment.php';
require_once BICE_CORE_DIR . 'includes/class-bice-extras.php';

/**
 * Activation: create storage dirs, DB tables, defaults.
 */
function bice_core_activate() {
	global $wpdb;

	// Secure media directories + deny-all rules.
	foreach ( array( BICE_SECURE_MEDIA_DIR, BICE_SECURE_VIDEO_DIR, BICE_SECURE_RESOURCE_DIR ) as $dir ) {
		if ( ! is_dir( $dir ) ) {
			wp_mkdir_p( $dir );
		}
		// Apache / LiteSpeed (Hostinger default): deny everything.
		$htaccess = $dir . '/.htaccess';
		if ( ! file_exists( $htaccess ) ) {
			file_put_contents( $htaccess, "# BICE secure media - no direct HTTP access.\nRequire all denied\nDeny from all\n" );
		}
		$index = $dir . '/index.php';
		if ( ! file_exists( $index ) ) {
			file_put_contents( $index, "<?php // Silence is golden.\n" );
		}
	}

	// Payment audit table.
	$table = $wpdb->prefix . 'bice_payment_log';
	$charset = $wpdb->get_charset_collate();
	$sql = "CREATE TABLE {$table} (
		id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
		order_id BIGINT UNSIGNED NULL,
		gateway_order_id VARCHAR(128) NULL,
		event VARCHAR(64) NOT NULL,
		verified TINYINT(1) NOT NULL DEFAULT 0,
		user_id BIGINT UNSIGNED NULL,
		amount DECIMAL(12,2) NULL,
		note VARCHAR(255) NULL,
		created_at DATETIME NOT NULL,
		PRIMARY KEY (id),
		KEY order_id (order_id),
		KEY event (event)
	) {$charset};";
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql );

	// Certificates table.
	$cert_table = $wpdb->prefix . 'bice_certificates';
	$sql2 = "CREATE TABLE {$cert_table} (
		id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
		user_id BIGINT UNSIGNED NOT NULL,
		course_id BIGINT UNSIGNED NOT NULL,
		verification_code VARCHAR(32) NOT NULL,
		completed_at DATETIME NOT NULL,
		PRIMARY KEY (id),
		UNIQUE KEY verification_code (verification_code),
		KEY user_course (user_id, course_id)
	) {$charset};";
	dbDelta( $sql2 );

	update_option( 'bice_core_version', BICE_CORE_VERSION );
}
register_activation_hook( __FILE__, 'bice_core_activate' );

/**
 * Deactivation: nothing destructive; logs and media are preserved.
 */
register_deactivation_hook( __FILE__, function () {} );

/**
 * Boot modules.
 */
function bice_core_init() {
	// Failsafe dependency notice (plugins may not be present).
	if ( ! function_exists( 'tutor_utils' ) ) {
		add_action( 'admin_notices', function () {
			echo '<div class="notice notice-error"><p><strong>BICE LMS Core</strong> requires the <em>Tutor LMS</em> plugin to be installed and active.</p></div>';
		} );
	}
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', function () {
			echo '<div class="notice notice-warning"><p><strong>BICE LMS Core</strong> works best with <em>WooCommerce</em> active for paid course enrolment and Razorpay payments.</p></div>';
		} );
	}

	BICE_Security::init();
	BICE_Firebase_Auth::init();
	BICE_Video_Guard::init();
	BICE_Resources::init();
	BICE_Enrolment::init();
	BICE_Extras::init();
}
add_action( 'plugins_loaded', 'bice_core_init', 20 );
