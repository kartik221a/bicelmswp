<?php
/**
 * Plugin Name: BICE Firebase Auth
 * Plugin URI: https://github.com/kartik221a/bicelmswp
 * Description: Firebase Authentication for the BICE LMS WordPress theme. Email/password + Google sign-in via Firebase, automatic WordPress user sync, password reset. Pairs with the BICE LMS theme auth page.
 * Version: 1.1.1
 * Author: BICE Web
 * License: GPL v2 or later
 * Text Domain: bice-firebase-auth
 * Requires PHP: 8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

define( 'BICE_FA_VERSION', '1.1.1' );
define( 'BICE_FA_DIR', plugin_dir_path( __FILE__ ) );
define( 'BICE_FA_URL', plugin_dir_url( __FILE__ ) );

require BICE_FA_DIR . 'includes/settings.php';
require BICE_FA_DIR . 'includes/jwt.php';
require BICE_FA_DIR . 'includes/rest.php';

/**
 * Firebase web config. Constants from wp-config.php win over stored options.
 *
 * @return array {apiKey, projectId, authDomain}
 */
function bice_firebase_auth_config() {
        $config = array(
                'apiKey'     => get_option( 'bice_fa_api_key', '' ),
                'projectId'  => get_option( 'bice_fa_project_id', '' ),
                'authDomain' => get_option( 'bice_fa_auth_domain', '' ),
        );
        if ( defined( 'BICE_FIREBASE_API_KEY' ) && BICE_FIREBASE_API_KEY ) {
                $config['apiKey'] = BICE_FIREBASE_API_KEY;
        }
        if ( defined( 'BICE_FIREBASE_PROJECT_ID' ) && BICE_FIREBASE_PROJECT_ID ) {
                $config['projectId'] = BICE_FIREBASE_PROJECT_ID;
        }
        if ( empty( $config['authDomain'] ) && ! empty( $config['projectId'] ) ) {
                $config['authDomain'] = $config['projectId'] . '.firebaseapp.com';
        }
        return apply_filters( 'bice_firebase_config', $config );
}

/**
 * Whether Firebase is configured enough for email/password auth.
 */
function bice_firebase_auth_ready() {
        $config = bice_firebase_auth_config();
        return ! empty( $config['apiKey'] ) && ! empty( $config['projectId'] );
}

/**
 * Whether the Google sign-in button is enabled.
 */
function bice_firebase_auth_google_enabled() {
        return bice_firebase_auth_ready() && '1' === get_option( 'bice_fa_google_enabled', '1' );
}

/**
 * Assets: only on the BICE auth page template.
 */
function bice_firebase_auth_assets() {
        if ( ! is_page_template( 'page-templates/page-auth.php' ) ) {
                return;
        }
        wp_enqueue_style( 'bice-fa-auth', BICE_FA_URL . 'assets/auth.css', array(), BICE_FA_VERSION );
        wp_enqueue_script( 'bice-fa-auth', BICE_FA_URL . 'assets/auth.js', array(), BICE_FA_VERSION, true );

        // Deploy fingerprint: view-source on the auth page shows the LIVE plugin
        // version in one glance (Hostinger's extractor skips existing files, so
        // an over-extract can silently keep the old plugin — this makes it visible).
        add_action( 'wp_head', function () {
                echo '<!-- BICE Firebase Auth v' . esc_html( BICE_FA_VERSION ) . " -->\n";
        }, 99 );

        $config   = bice_firebase_auth_config();
        $dash_url = function_exists( 'tutor_utils' ) ? tutor_utils()->tutor_dashboard_url() : home_url( '/dashboard' );

        wp_localize_script( 'bice-fa-auth', 'BICE_AUTH', array(
                'restUrl'       => esc_url_raw( rest_url( 'bice-auth/v1/' ) ),
                'nonce'         => wp_create_nonce( 'wp_rest' ),
                'apiKey'        => $config['apiKey'],
                'projectId'     => $config['projectId'],
                'authDomain'    => $config['authDomain'],
                'googleEnabled' => bice_firebase_auth_google_enabled(),
                'redirect'      => esc_url_raw( $dash_url ),
                'i18n'          => array(
                        'invalid'      => __( 'Please enter a valid email and password.', 'bice-firebase-auth' ),
                        'resetOk'      => __( 'Password reset email sent — check your inbox.', 'bice-firebase-auth' ),
                        'networkError' => __( 'Network error. Please try again.', 'bice-firebase-auth' ),
                        'working'      => __( 'Please wait…', 'bice-firebase-auth' ),
                ),
        ) );
}
add_action( 'wp_enqueue_scripts', 'bice_firebase_auth_assets' );

/**
 * Sign a WordPress user in (creating it when needed) after Firebase auth success.
 *
 * @param string $email  Email from Firebase.
 * @param string $name   Display name.
 * @param string $uid    Firebase UID (stored in user meta).
 * @return WP_User
 */
function bice_firebase_auth_sync_user( $email, $name = '', $uid = '' ) {
        $email = strtolower( sanitize_email( $email ) );
        $user  = get_user_by( 'email', $email );

        if ( ! $user ) {
                $login = sanitize_user( current( explode( '@', $email ) ), true );
                if ( empty( $login ) ) {
                        $login = 'biceuser';
                }
                $suffix   = 1;
                $login_try = $login;
                while ( get_user_by( 'login', $login_try ) ) {
                        $login_try = $login . $suffix;
                        $suffix++;
                }
                $login    = $login_try;
                $password = wp_generate_password( 24, true, true );
                $user_id  = wp_create_user( $login, $password, $email );
                if ( is_wp_error( $user_id ) ) {
                        throw new Exception( __( 'Could not create your account. Please contact support.', 'bice-firebase-auth' ) );
                }
                wp_update_user( array(
                        'ID'           => $user_id,
                        'display_name' => $name ? sanitize_text_field( $name ) : $login,
                        'role'         => 'subscriber',
                ) );
                $user = new WP_User( $user_id );
        }

        if ( $uid ) {
                update_user_meta( $user->ID, 'bice_firebase_uid', sanitize_text_field( $uid ) );
        }

        wp_set_current_user( $user->ID );
        wp_set_auth_cookie( $user->ID, true );
        do_action( 'wp_login', $user->user_login, $user );

        return $user;
}

/**
 * Friendly error messages for Firebase error codes.
 */
function bice_firebase_auth_friendly_error( $code, $fallback = '' ) {
        $map = array(
                'EMAIL_EXISTS'                => __( 'This email already has an account — try signing in.', 'bice-firebase-auth' ),
                'EMAIL_NOT_FOUND'             => __( 'No account found with this email.', 'bice-firebase-auth' ),
                'INVALID_PASSWORD'            => __( 'Incorrect email or password.', 'bice-firebase-auth' ),
                'INVALID_LOGIN_CREDENTIALS'   => __( 'Incorrect email or password.', 'bice-firebase-auth' ),
                'INVALID_EMAIL'               => __( 'Please enter a valid email address.', 'bice-firebase-auth' ),
                'WEAK_PASSWORD'               => __( 'Password should be at least 6 characters.', 'bice-firebase-auth' ),
                'TOO_MANY_ATTEMPTS_TRY_LATER' => __( 'Too many attempts. Please wait a moment and try again.', 'bice-firebase-auth' ),
                'USER_DISABLED'               => __( 'This account has been disabled.', 'bice-firebase-auth' ),
                'OPERATION_NOT_ALLOWED'       => __( 'This sign-in method is not enabled yet.', 'bice-firebase-auth' ),
        );
        return isset( $map[ $code ] ) ? $map[ $code ] : $fallback;
}
