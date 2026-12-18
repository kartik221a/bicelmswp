<?php
/**
 * BICE Firebase Auth — REST endpoints.
 *
 * Namespace: /wp-json/bice-auth/v1
 *   POST /login    {email, password}
 *   POST /register {name, email, password}
 *   POST /reset    {email}
 *   POST /token    {id_token}   (Firebase ID token, e.g. from Google sign-in)
 *
 * @package bice-firebase-auth
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

/**
 * Call the Firebase Identity Toolkit REST API.
 *
 * @param string $endpoint One of: signUp, signInWithPassword, sendOobCode.
 * @param array  $payload  Request body.
 * @return array|WP_Error Decoded response or error.
 */
function bice_fa_firebase_call( $endpoint, $payload ) {
        $config = bice_firebase_auth_config();
        if ( empty( $config['apiKey'] ) ) {
                return new WP_Error( 'bice_fa_not_configured', __( 'Firebase is not configured yet.', 'bice-firebase-auth' ), array( 'status' => 500 ) );
        }
        $url = 'https://identitytoolkit.googleapis.com/v1/' . $endpoint . '?key=' . rawurlencode( $config['apiKey'] );

        $res = wp_remote_post( $url, array(
                'timeout' => 15,
                'headers' => array( 'Content-Type' => 'application/json' ),
                'body'    => wp_json_encode( $payload ),
        ) );

        if ( is_wp_error( $res ) ) {
                return new WP_Error( 'bice_fa_network', $res->get_error_message(), array( 'status' => 502 ) );
        }

        $code = wp_remote_retrieve_response_code( $res );
        $body = json_decode( wp_remote_retrieve_body( $res ), true );

        if ( 200 !== $code ) {
                $fb_code = isset( $body['error']['message'] ) ? strtoupper( preg_replace( '/\s*\(.*\)$/', '', (string) $body['error']['message'] ) ) : 'UNKNOWN';
                return new WP_Error(
                        'bice_fa_' . strtolower( str_replace( '_', '-', $fb_code ) ),
                        bice_firebase_auth_friendly_error( $fb_code, __( 'Authentication failed. Please try again.', 'bice-firebase-auth' ) ),
                        array( 'status' => $code >= 500 ? 502 : 400, 'firebase_code' => $fb_code )
                );
        }

        return is_array( $body ) ? $body : array();
}

/**
 * Send the Firebase email-verification message (VERIFY_EMAIL oob code).
 *
 * Uses the fresh ID token of the just-authenticated Firebase user, so no
 * service account is needed. The email's "Continue" button returns the
 * student to the site's sign-in page.
 *
 * @param string $id_token Fresh Firebase ID token.
 * @return bool True when Firebase accepted the send request.
 */
function bice_fa_send_verification_email( $id_token ) {
        if ( empty( $id_token ) ) {
                return false;
        }

        $page     = get_page_by_path( 'sign-in' );
        $continue = $page ? get_permalink( $page ) : home_url( '/' );

        $result = bice_fa_firebase_call( 'accounts:sendOobCode', array(
                'requestType' => 'VERIFY_EMAIL',
                'idToken'     => $id_token,
                'continueUrl' => $continue,
        ) );

        if ( is_wp_error( $result ) ) {
                // Make failures visible (wp-admin → Settings → BICE Firebase Auth)
                // so a silent mail outage can never disable the gate unnoticed.
                update_option( 'bice_fa_last_mail_failure', array(
                        'at'      => time(),
                        'context' => 'verify_email',
                        'code'    => $result->get_error_code(),
                        'message' => $result->get_error_message(),
                ), false );
                return false;
        }

        delete_option( 'bice_fa_last_mail_failure' );
        return true;
}

/**
 * Register routes.
 */
function bice_fa_register_routes() {
        register_rest_route( 'bice-auth/v1', '/login', array(
                'methods'             => 'POST',
                'callback'            => 'bice_fa_route_login',
                'permission_callback' => '__return_true',
                'args'                => array(
                        'email'    => array( 'required' => true, 'type' => 'string' ),
                        'password' => array( 'required' => true, 'type' => 'string' ),
                ),
        ) );

        register_rest_route( 'bice-auth/v1', '/register', array(
                'methods'             => 'POST',
                'callback'            => 'bice_fa_route_register',
                'permission_callback' => '__return_true',
                'args'                => array(
                        'email'    => array( 'required' => true, 'type' => 'string' ),
                        'password' => array( 'required' => true, 'type' => 'string' ),
                        'name'     => array( 'required' => false, 'type' => 'string' ),
                ),
        ) );

        register_rest_route( 'bice-auth/v1', '/reset', array(
                'methods'             => 'POST',
                'callback'            => 'bice_fa_route_reset',
                'permission_callback' => '__return_true',
                'args'                => array(
                        'email' => array( 'required' => true, 'type' => 'string' ),
                ),
        ) );

        register_rest_route( 'bice-auth/v1', '/token', array(
                'methods'             => 'POST',
                'callback'            => 'bice_fa_route_token',
                'permission_callback' => '__return_true',
                'args'                => array(
                        'id_token' => array( 'required' => true, 'type' => 'string' ),
                ),
        ) );
}
add_action( 'rest_api_init', 'bice_fa_register_routes' );

/**
 * Shared success payload.
 *
 * @return WP_REST_Response
 */
function bice_fa_success_response() {
        $config   = bice_firebase_auth_config();
        $dash_url = function_exists( 'tutor_utils' ) ? tutor_utils()->tutor_dashboard_url() : home_url( '/dashboard' );
        return new WP_REST_Response( array(
                'ok'       => true,
                'redirect' => $dash_url,
        ), 200 );
}

/**
 * POST /login
 */
function bice_fa_route_login( WP_REST_Request $request ) {
        $email    = sanitize_email( $request->get_param( 'email' ) );
        $password = (string) $request->get_param( 'password' );

        if ( ! is_email( $email ) || strlen( $password ) < 6 ) {
                return new WP_Error( 'bice_fa_invalid_input', __( 'Please enter a valid email and password.', 'bice-firebase-auth' ), array( 'status' => 400 ) );
        }

        $result = bice_fa_firebase_call( 'accounts:signInWithPassword', array(
                'email'             => $email,
                'password'          => $password,
                'returnSecureToken' => true,
        ) );
        if ( is_wp_error( $result ) ) {
                return $result;
        }

        // Email/password accounts must verify their address before getting a
        // session. Every attempt re-sends the link, so a lost email self-heals.
        // (Google sign-ins always carry a verified email and skip this gate.)
        if ( empty( $result['emailVerified'] ) ) {
                $sent = bice_fa_send_verification_email( isset( $result['idToken'] ) ? $result['idToken'] : '' );
                return new WP_Error(
                        'bice_fa_email_unverified',
                        $sent
                                ? __( 'Please verify your email before signing in — we just sent the verification link again. Check your inbox (and spam folder).', 'bice-firebase-auth' )
                                : __( 'Please verify your email before signing in. Open the verification link we emailed you (check spam), then try again in a few minutes.', 'bice-firebase-auth' ),
                        array( 'status' => 403 )
                );
        }

        try {
                bice_firebase_auth_sync_user(
                        isset( $result['email'] ) ? $result['email'] : $email,
                        isset( $result['displayName'] ) ? $result['displayName'] : '',
                        isset( $result['localId'] ) ? $result['localId'] : ''
                );
        } catch ( Exception $e ) {
                return new WP_Error( 'bice_fa_sync_failed', $e->getMessage(), array( 'status' => 500 ) );
        }

        return bice_fa_success_response();
}

/**
 * POST /register
 */
function bice_fa_route_register( WP_REST_Request $request ) {
        $email    = sanitize_email( $request->get_param( 'email' ) );
        $password = (string) $request->get_param( 'password' );
        $name     = sanitize_text_field( (string) $request->get_param( 'name' ) );

        if ( ! is_email( $email ) || strlen( $password ) < 6 ) {
                return new WP_Error( 'bice_fa_invalid_input', __( 'Please enter a valid email and a password of at least 6 characters.', 'bice-firebase-auth' ), array( 'status' => 400 ) );
        }

        if ( get_user_by( 'email', $email ) ) {
                return new WP_Error( 'bice_fa_wp_email_exists', __( 'This email already has an account — try signing in.', 'bice-firebase-auth' ), array( 'status' => 400 ) );
        }

        $result = bice_fa_firebase_call( 'accounts:signUp', array(
                'email'             => $email,
                'password'          => $password,
                'returnSecureToken' => true,
        ) );
        if ( is_wp_error( $result ) ) {
                return $result;
        }

        // Send the verification email while we still hold the fresh ID token.
        // When delivery works, the account stays unverified: no WordPress
        // session is created until the student opens the email link.
        if ( bice_fa_send_verification_email( isset( $result['idToken'] ) ? $result['idToken'] : '' ) ) {
                return new WP_REST_Response( array(
                        'ok'                    => true,
                        'verification_required' => true,
                        'message'               => __( 'Account created — we sent a verification link to your email. Open it (check spam too), then sign in.', 'bice-firebase-auth' ),
                ), 200 );
        }

        // Verification mail could not be sent (Firebase hiccup): never strand
        // the student — create the account and let them in.
        try {
                bice_firebase_auth_sync_user( $email, $name, isset( $result['localId'] ) ? $result['localId'] : '' );
        } catch ( Exception $e ) {
                return new WP_Error( 'bice_fa_sync_failed', $e->getMessage(), array( 'status' => 500 ) );
        }

        return bice_fa_success_response();
}

/**
 * POST /reset
 */
function bice_fa_route_reset( WP_REST_Request $request ) {
        $email = sanitize_email( $request->get_param( 'email' ) );
        if ( ! is_email( $email ) ) {
                return new WP_Error( 'bice_fa_invalid_input', __( 'Please enter a valid email address.', 'bice-firebase-auth' ), array( 'status' => 400 ) );
        }

        $result = bice_fa_firebase_call( 'accounts:sendOobCode', array(
                'requestType' => 'PASSWORD_RESET',
                'email'       => $email,
        ) );
        if ( is_wp_error( $result ) ) {
                return $result;
        }

        return new WP_REST_Response( array(
                'ok'      => true,
                'message' => __( 'Password reset email sent — check your inbox.', 'bice-firebase-auth' ),
        ), 200 );
}

/**
 * POST /token — verify a Firebase ID token (used after Google sign-in).
 */
function bice_fa_route_token( WP_REST_Request $request ) {
        $token = trim( (string) $request->get_param( 'id_token' ) );
        if ( ! $token ) {
                return new WP_Error( 'bice_fa_invalid_input', __( 'Missing ID token.', 'bice-firebase-auth' ), array( 'status' => 400 ) );
        }

        $claims = bice_fa_verify_id_token( $token );
        if ( is_wp_error( $claims ) ) {
                // Normalize malformed/invalid tokens to a client-side rejection.
                if ( ! $claims->get_error_data( 'status' ) ) {
                        $claims->add_data( array( 'status' => 403 ) );
                }
                return $claims;
        }

        $email = isset( $claims['email'] ) ? $claims['email'] : '';
        if ( ! $email || ! is_email( $email ) ) {
                return new WP_Error( 'bice_fa_no_email', __( 'Your Google account has no usable email address.', 'bice-firebase-auth' ), array( 'status' => 400 ) );
        }

        $name = '';
        if ( ! empty( $claims['name'] ) ) {
                $name = $claims['name'];
        } elseif ( ! empty( $claims['user_id'] ) && ! empty( $claims['firebase']['identities']['google.com'][0] ) ) {
                $name = '';
        }

        try {
                bice_firebase_auth_sync_user( $email, $name, isset( $claims['sub'] ) ? $claims['sub'] : '' );
        } catch ( Exception $e ) {
                return new WP_Error( 'bice_fa_sync_failed', $e->getMessage(), array( 'status' => 500 ) );
        }

        return bice_fa_success_response();
}
