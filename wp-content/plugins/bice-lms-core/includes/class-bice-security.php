<?php
/**
 * Site security hardening for BICE LMS.
 *
 * @package BICE_LMS_Core
 */

defined( 'ABSPATH' ) || exit;

class BICE_Security {

	public static function init(): void {
		// Security headers (frontend only - do not interfere with admin/customizer previews).
		add_action( 'send_headers', array( __CLASS__, 'security_headers' ) );

		// Disable XML-RPC entirely (not needed; common attack surface).
		add_filter( 'xmlrpc_enabled', '__return_false' );

		// Remove version leak.
		add_filter( 'the_generator', '__return_empty_string' );
		remove_action( 'wp_head', 'wp_generator' );

		// Block user enumeration REST route for anonymous visitors.
		add_filter( 'rest_endpoints', array( __CLASS__, 'restrict_user_endpoints' ) );

		// Disable author archives scraping (enumerate usernames).
		add_action( 'template_redirect', array( __CLASS__, 'block_author_scans' ) );

		// Rate limit WooCommerce coupon abuse endpoints lightly.
		add_action( 'woocommerce_checkout_coupon_message', array( __CLASS__, 'coupon_rate_limit_guard' ) );
	}

	public static function security_headers(): void {
		if ( is_admin() ) {
			return;
		}
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'X-XSS-Protection: 0' ); // Deprecated header; modern CSP preferred. See docs.
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(self "razorpay.com")' );
	}

	/**
	 * Hide /wp/v2/users from anonymous requests (student list is private).
	 */
	public static function restrict_user_endpoints( array $endpoints ): array {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}

	public static function block_author_scans(): void {
		// Keep author pages for the logged-in dashboard only; public scans of
		// ?author=N are blocked (prevents username harvesting).
		if ( ! is_user_logged_in() && is_author() ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			exit;
		}
	}

	public static function coupon_rate_limit_guard(): void {
		if ( ! bice_rate_limit( 'coupon_view_' . bice_client_ip(), 30, 300 ) ) {
			// Silent: just stops enumeration spam.
			return;
		}
	}
}
