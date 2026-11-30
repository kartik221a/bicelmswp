<?php
/**
 * BICE Firebase Auth — RS256 ID-token verification (Google securetoken).
 *
 * Verifies Firebase ID tokens against Google's public x509 certificates.
 * Includes a test seam (BICE_TEST_FIREBASE_PUBKEY) used by the automated
 * token-verification test (scripts/test-firebase-auth.php).
 *
 * @package bice-firebase-auth
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fetch (and cache) Google's public certificates for securetoken signers.
 *
 * @return array kid => PEM
 */
function bice_fa_google_certs() {
	if ( defined( 'BICE_TEST_FIREBASE_PUBKEY' ) ) {
		return array( 'test-kid' => BICE_TEST_FIREBASE_PUBKEY );
	}
	$cached = get_transient( 'bice_fa_google_certs' );
	if ( is_array( $cached ) && ! empty( $cached ) ) {
		return $cached;
	}
	$res = wp_remote_get( 'https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com', array( 'timeout' => 10 ) );
	if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
		return array();
	}
	$body = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( ! is_array( $body ) || empty( $body ) ) {
		return array();
	}
	// Values are "-----BEGIN CERTIFICATE-----\n...\n-----END CERTIFICATE-----\n" strings.
	set_transient( 'bice_fa_google_certs', $body, HOUR_IN_SECONDS );
	return $body;
}

/**
 * b64url decode.
 *
 * @param string $data Base64url string.
 * @return string|false
 */
function bice_fa_b64url_decode( $data ) {
	$rest = strlen( $data ) % 4;
	if ( $rest ) {
		$data .= str_repeat( '=', 4 - $rest );
	}
	return base64_decode( strtr( $data, '-_', '+/' ), true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
}

/**
 * Verify a Firebase ID token and return its claims.
 *
 * @param string $token JWT.
 * @return array|WP_Error Claims on success.
 */
function bice_fa_verify_id_token( $token ) {
	$config = bice_firebase_auth_config();
	$project_id = $config['projectId'];

	$parts = explode( '.', $token );
	if ( 3 !== count( $parts ) ) {
		return new WP_Error( 'bice_fa_bad_token', __( 'Malformed token.', 'bice-firebase-auth' ) );
	}

	$header = json_decode( bice_fa_b64url_decode( $parts[0] ), true );
	$claims = json_decode( bice_fa_b64url_decode( $parts[1] ), true );
	if ( ! is_array( $header ) || ! is_array( $claims ) ) {
		return new WP_Error( 'bice_fa_bad_token', __( 'Malformed token.', 'bice-firebase-auth' ) );
	}

	if ( isset( $header['alg'] ) && 'none' === $header['alg'] ) {
		return new WP_Error( 'bice_fa_insecure_alg', __( 'Insecure token algorithm.', 'bice-firebase-auth' ) );
	}
	if ( ! isset( $header['alg'] ) || 'RS256' !== $header['alg'] ) {
		return new WP_Error( 'bice_fa_bad_alg', __( 'Unsupported token algorithm.', 'bice-firebase-auth' ) );
	}
	if ( empty( $header['kid'] ) ) {
		return new WP_Error( 'bice_fa_no_kid', __( 'Token is missing kid.', 'bice-firebase-auth' ) );
	}

	$certs = bice_fa_google_certs();
	if ( empty( $certs ) ) {
		return new WP_Error( 'bice_fa_certs_unavailable', __( 'Could not load signing certificates. Try again.', 'bice-firebase-auth' ) );
	}
	$kid = $header['kid'];
	if ( empty( $certs[ $kid ] ) ) {
		return new WP_Error( 'bice_fa_unknown_kid', __( 'Token signed by an unknown key.', 'bice-firebase-auth' ) );
	}

	$signature = bice_fa_b64url_decode( $parts[2] );
	if ( false === $signature ) {
		return new WP_Error( 'bice_fa_bad_sig', __( 'Malformed signature.', 'bice-firebase-auth' ) );
	}

	$pubkey = null;
	if ( defined( 'BICE_TEST_FIREBASE_PUBKEY' ) ) {
		$pubkey = openssl_pkey_get_public( $certs[ $kid ] );
	} else {
		$cert = openssl_x509_read( $certs[ $kid ] );
		if ( ! $cert ) {
			return new WP_Error( 'bice_fa_bad_cert', __( 'Invalid certificate.', 'bice-firebase-auth' ) );
		}
		$pubkey = openssl_pkey_get_public( $cert );
	}
	if ( ! $pubkey ) {
		return new WP_Error( 'bice_fa_bad_pubkey', __( 'Invalid public key.', 'bice-firebase-auth' ) );
	}

	$ok = openssl_verify( $parts[0] . '.' . $parts[1], $signature, $pubkey, 'sha256WithRSAEncryption' );
	if ( 1 !== $ok ) {
		return new WP_Error( 'bice_fa_sig_mismatch', __( 'Token signature verification failed.', 'bice-firebase-auth' ) );
	}

	// Standard Firebase claims.
	$now = time();
	if ( empty( $claims['exp'] ) || $now >= (int) $claims['exp'] ) {
		return new WP_Error( 'bice_fa_expired', __( 'Token expired. Please sign in again.', 'bice-firebase-auth' ) );
	}
	if ( isset( $claims['iat'] ) && $now + 60 < (int) $claims['iat'] ) {
		return new WP_Error( 'bice_fa_future_iat', __( 'Token issued in the future.', 'bice-firebase-auth' ) );
	}
	if ( empty( $claims['aud'] ) || ( $project_id && $claims['aud'] !== $project_id ) ) {
		return new WP_Error( 'bice_fa_bad_aud', __( 'Token audience mismatch.', 'bice-firebase-auth' ) );
	}
	$expected_iss = 'https://securetoken.google.com/' . $project_id;
	if ( empty( $claims['iss'] ) || ( $project_id && $claims['iss'] !== $expected_iss ) ) {
		return new WP_Error( 'bice_fa_bad_iss', __( 'Token issuer mismatch.', 'bice-firebase-auth' ) );
	}
	if ( empty( $claims['sub'] ) ) {
		return new WP_Error( 'bice_fa_no_sub', __( 'Token is missing subject.', 'bice-firebase-auth' ) );
	}
	if ( strlen( (string) $claims['sub'] ) > 128 ) {
		return new WP_Error( 'bice_fa_bad_sub', __( 'Token subject invalid.', 'bice-firebase-auth' ) );
	}
	if ( isset( $claims['auth_time'] ) && $now + 60 < (int) $claims['auth_time'] ) {
		return new WP_Error( 'bice_fa_future_auth_time', __( 'Token auth_time invalid.', 'bice-firebase-auth' ) );
	}

	return $claims;
}
