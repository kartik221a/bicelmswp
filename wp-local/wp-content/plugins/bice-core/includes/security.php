<?php
/**
 * BICE Core — platform hardening.
 *
 * Blocks anonymous user enumeration over REST and author archives, disables
 * XML-RPC, rate limits the sensitive auth REST routes, and sends baseline
 * security headers.
 *
 * @package bice-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hide /wp/v2/users from anyone without list_users capability (404 keeps the
 * route itself invisible rather than answering 401 with a list).
 *
 * @param array $endpoints REST endpoints.
 * @return array
 */
function bice_hide_users_rest( $endpoints ) {
	if ( current_user_can( 'list_users' ) ) {
		return $endpoints;
	}

	unset(
		$endpoints['/wp/v2/users'],
		$endpoints['/wp/v2/users/(?P<id>[\d]+)'],
		$endpoints['/wp/v2/users/me']
	);

	return $endpoints;
}
add_filter( 'rest_endpoints', 'bice_hide_users_rest' );

/**
 * Disable XML-RPC entirely (not used by this platform; removes a whole
 * brute-force surface).
 */
add_filter( 'xmlrpc_enabled', '__return_false' );

/**
 * Kill WP author archives (username enumeration) except for admins.
 */
function bice_block_author_archives() {
	if ( is_author() && ! current_user_can( 'manage_options' ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'bice_block_author_archives', 1 );

/**
 * Rate limit sensitive REST namespaces (auth + payment related) per IP.
 * Generous but bounded: 20 auth calls / 5 minutes / IP.
 *
 * @param mixed             $result Response.
 * @param WP_REST_Server    $server Server.
 * @param WP_REST_Request   $request Request.
 * @return mixed
 */
function bice_rest_rate_limit( $result, $server, $request ) {
	$route = (string) $request->get_route();

	if ( 0 !== strpos( $route, '/bice-auth/v1' ) ) {
		return $result;
	}

	if ( ! bice_rate_limit_allow( 'auth', 'ip' . bice_client_ip(), 20, 300 ) ) {
		return new WP_Error(
			'bice_rate_limited',
			__( 'Too many attempts. Please wait a few minutes and try again.', 'bice-core' ),
			array( 'status' => 429 )
		);
	}

	return $result;
}
add_filter( 'rest_pre_dispatch', 'bice_rest_rate_limit', 10, 3 );

/**
 * Baseline security headers on HTML responses.
 */
function bice_security_headers() {
	if ( headers_sent() || is_admin() ) {
		return;
	}

	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
}
add_action( 'send_headers', 'bice_security_headers' );

/**
 * Strip generator/version hints.
 */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
