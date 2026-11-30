<?php
/**
 * Firebase Authentication bridge.
 *
 * Flow:
 *  1. Front-end (assets/js/bice-auth.js) signs the user in with the Firebase JS
 *     SDK (email/password, Google popup, password reset).
 *  2. The JS SDK hands us an ID token (JWT, RS256).
 *  3. The token is POSTed to REST route /bice/v1/auth/login.
 *  4. SERVER verifies the JWT against Google's public certificates:
 *     issuer, audience, expiry, and signature (openssl). Client-side auth state
 *     is NEVER trusted on its own.
 *  5. The WP user is located or created (matched by firebase uid meta, then
 *     email), logged in via wp_set_auth_cookie, and profile fields synced.
 *
 * @package BICE_LMS_Core
 */

defined( 'ABSPATH' ) || exit;

class BICE_Firebase_Auth {

	/** @var string Google x509 endpoint for securetoken certificates. */
	const JWKS_URL = 'https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com';

	public static function init(): void {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'bice_render_auth_modal', array( __CLASS__, 'render_auth_modal' ) );
		add_action( 'wp_footer', array( __CLASS__, 'maybe_print_modal' ), 5 );
		add_shortcode( 'bice_auth_modal', array( __CLASS__, 'render_auth_modal' ) );

		// Restrict dashboard/profile to logged-in users (students land here via auth).
		add_action( 'template_redirect', array( __CLASS__, 'guard_tutor_dashboard' ) );

		// Verification-code test seam (unit tests inject a public key).
		add_filter( 'bice_firebase_public_keys', array( __CLASS__, 'filter_test_keys' ), 10, 1 );
	}

	/* ---------------------------------------------------------------------
	 * Configuration
	 * ------------------------------------------------------------------- */

	/**
	 * Firebase Web config (public client identifiers - safe for browsers).
	 * Values come from wp-config.php defines or the bice_firebase_config filter.
	 *
	 * @return array{apiKey:string,projectId:string,authDomain:string}
	 */
	public static function config(): array {
		$config = array(
			'apiKey'     => defined( 'BICE_FIREBASE_API_KEY' ) ? BICE_FIREBASE_API_KEY : '',
			'projectId'  => defined( 'BICE_FIREBASE_PROJECT_ID' ) ? BICE_FIREBASE_PROJECT_ID : '',
			'authDomain' => defined( 'BICE_FIREBASE_PROJECT_ID' ) && BICE_FIREBASE_PROJECT_ID
				? BICE_FIREBASE_PROJECT_ID . '.firebaseapp.com'
				: '',
		);
		return apply_filters( 'bice_firebase_config', $config );
	}

	/**
	 * Is Firebase configured? Used to show admin notices / hide UI.
	 */
	public static function is_configured(): bool {
		$config = self::config();
		return ! empty( $config['apiKey'] ) && ! empty( $config['projectId'] );
	}

	/* ---------------------------------------------------------------------
	 * REST routes
	 * ------------------------------------------------------------------- */

	public static function register_routes(): void {
		register_rest_route(
			'bice/v1',
			'/auth/login',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'rest_login' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'id_token' => array(
						'required'          => true,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_text_field',
					),
				),
			)
		);
	}

	/**
	 * Verify the Firebase ID token and log the user in.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function rest_login( WP_REST_Request $request ) {
		// Rate limit: 15 attempts / 5 min per IP.
		if ( ! bice_rate_limit( 'auth_login_' . bice_client_ip(), 15, 300 ) ) {
			return new WP_Error( 'bice_rate_limited', __( 'Too many attempts. Please wait a few minutes.', 'bice-lms-core' ), array( 'status' => 429 ) );
		}

		$token = (string) $request->get_param( 'id_token' );
		if ( strlen( $token ) > 4096 ) {
			return new WP_Error( 'bice_bad_token', __( 'Invalid token.', 'bice-lms-core' ), array( 'status' => 400 ) );
		}

		$claims = self::verify_id_token( $token );
		if ( is_wp_error( $claims ) ) {
			bice_log_payment( array( 'event' => 'auth_verify_failed', 'verified' => 0, 'note' => $claims->get_error_code() ) );
			return new WP_Error( 'bice_auth_failed', __( 'Authentication failed: ', 'bice-lms-core' ) . $claims->get_error_code(), array( 'status' => 401 ) );
		}

		$user = self::find_or_create_user( $claims );
		if ( is_wp_error( $user ) ) {
			return $user;
		}

		// Server-side session (secure cookie via WordPress core).
		wp_set_current_user( $user->ID );
		wp_set_auth_cookie( $user->ID, true );

		/**
		 * Fires after a successful Firebase login + WordPress session.
		 *
		 * @param WP_User $user   Logged in user.
		 * @param array   $claims Verified token claims.
		 */
		do_action( 'bice_firebase_login', $user, $claims );

		return rest_ensure_response( array(
			'ok'       => true,
			'user'     => array(
				'id'          => $user->ID,
				'name'        => $user->display_name,
				'email'       => $user->user_email,
				'is_admin'    => user_can( $user, 'manage_options' ),
				'dashboard'   => function_exists( 'tutor_utils' ) ? tutor_utils()->tutor_dashboard_url() : home_url( '/' ),
			),
			'redirect' => apply_filters( 'bice_login_redirect', function_exists( 'tutor_utils' ) ? tutor_utils()->tutor_dashboard_url() : home_url( '/' ), $user ),
		) );
	}

	/* ---------------------------------------------------------------------
	 * JWT verification (server-side, RS256 via Google public certs)
	 * ------------------------------------------------------------------- */

	/**
	 * Fetch and cache Google's public certificates.
	 *
	 * @return array<string,string> kid => PEM certificate.
	 */
	public static function public_keys(): array {
		$cached = get_transient( 'bice_firebase_public_keys' );
		if ( is_array( $cached ) && ! empty( $cached ) ) {
			return $cached;
		}

		$response = wp_remote_get( self::JWKS_URL, array( 'timeout' => 10 ) );
		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			return array();
		}

		$raw = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $raw ) ) {
			return array();
		}

		// Extract PEM bodies from x509 JSON: { kid: "-----BEGIN CERTIFICATE-----..." }.
		$keys = array();
		foreach ( $raw as $kid => $cert ) {
			$keys[ $kid ] = $cert;
		}

		// Cache for one hour (Google rotates keys; endpoint documents max-age).
		set_transient( 'bice_firebase_public_keys', $keys, HOUR_IN_SECONDS );
		return $keys;
	}

	/**
	 * Test seam: allows injecting known keys when BICE_TEST_FIREBASE_PUBKEY
	 * is defined (used by the automated verification test only).
	 */
	public static function filter_test_keys( array $keys ): array {
		if ( defined( 'BICE_TEST_FIREBASE_PUBKEY' ) && BICE_TEST_FIREBASE_PUBKEY ) {
			return array( 'test-kid' => BICE_TEST_FIREBASE_PUBKEY );
		}
		return $keys;
	}

	/**
	 * Verify a Firebase ID token and return its claims.
	 *
	 * @param string $token JWT.
	 * @return array|WP_Error Claims or error.
	 */
	public static function verify_id_token( string $token ) {
		$parts = explode( '.', $token );
		if ( count( $parts ) !== 3 ) {
			return new WP_Error( 'malformed', 'Token must have 3 segments' );
		}

		$decoded_header = json_decode( self::b64url_decode( $parts[0] ), true );
		$payload        = json_decode( self::b64url_decode( $parts[1] ), true );
		if ( ! is_array( $decoded_header ) || ! is_array( $payload ) ) {
			return new WP_Error( 'malformed', 'Malformed token' );
		}

		if ( ( $decoded_header['alg'] ?? '' ) !== 'RS256' || ( $decoded_header['typ'] ?? '' ) !== 'JWT' ) {
			return new WP_Error( 'bad_alg', 'Only RS256 JWTs are accepted' );
		}

		$kid = $decoded_header['kid'] ?? '';
		if ( ! $kid ) {
			return new WP_Error( 'no_kid', 'Missing kid header' );
		}

		$keys = apply_filters( 'bice_firebase_public_keys', self::public_keys() );
		if ( empty( $keys ) ) {
			return new WP_Error( 'keys_unavailable', 'Unable to load signing certificates' );
		}
		if ( empty( $keys[ $kid ] ) ) {
			return new WP_Error( 'unknown_kid', 'Unknown token key id' );
		}

		// Verify signature: openssl against the x509 certificate.
		$signature = self::b64url_decode( $parts[2] );
		$signed    = $parts[0] . '.' . $parts[1];
		$cert      = openssl_x509_read( $keys[ $kid ] );
		if ( ! $cert ) {
			return new WP_Error( 'bad_cert', 'Certificate could not be parsed' );
		}
		$pubkey = openssl_pkey_get_public( $cert );
		$ok     = openssl_verify( $signed, $signature, $pubkey, OPENSSL_ALGO_SHA256 );
		if ( 1 !== $ok ) {
			return new WP_Error( 'bad_signature', 'Token signature verification failed' );
		}

		// Verify standard claims against the configured project.
		$project_id = self::config()['projectId'] ?? '';
		if ( ! $project_id ) {
			return new WP_Error( 'not_configured', 'Firebase project id is not configured' );
		}
		if ( ( $payload['aud'] ?? '' ) !== $project_id ) {
			return new WP_Error( 'bad_audience', 'Token audience mismatch' );
		}
		if ( ( $payload['iss'] ?? '' ) !== 'https://securetoken.google.com/' . $project_id ) {
			return new WP_Error( 'bad_issuer', 'Token issuer mismatch' );
		}

		$now = time();
		if ( isset( $payload['exp'] ) && (int) $payload['exp'] < $now ) {
			return new WP_Error( 'expired', 'Token expired' );
		}
		if ( isset( $payload['iat'] ) && (int) $payload['iat'] > $now + 300 ) {
			return new WP_Error( 'future_iat', 'Token issued in the future' );
		}
		if ( empty( $payload['sub'] ) ) {
			return new WP_Error( 'no_subject', 'Token missing subject (uid)' );
		}
		if ( isset( $payload['auth_time'] ) && (int) $payload['auth_time'] > $now + 300 ) {
			return new WP_Error( 'bad_auth_time', 'Invalid auth_time' );
		}

		return $payload;
	}

	/**
	 * Base64url decode.
	 */
	private static function b64url_decode( string $data ): string {
		$pad = strlen( $data ) % 4;
		if ( $pad ) {
			$data .= str_repeat( '=', 4 - $pad );
		}
		return (string) base64_decode( strtr( $data, '-_', '+/' ), true ); // phpcs:ignore
	}

	/* ---------------------------------------------------------------------
	 * User resolution
	 * ------------------------------------------------------------------- */

	/**
	 * Find or create the WordPress user for verified claims.
	 *
	 * @param array $claims Verified token claims (sub, email, name, picture).
	 * @return WP_User|WP_Error
	 */
	public static function find_or_create_user( array $claims ) {
		$uid    = (string) ( $claims['sub'] ?? '' );
		$email  = (string) ( $claims['email'] ?? '' );
		$name   = (string) ( $claims['name'] ?? '' );
		$pic    = (string) ( $claims['picture'] ?? '' );

		// 1. Match by firebase uid.
		$users = get_users( array(
			'meta_key'    => 'bice_firebase_uid',
			'meta_value'  => $uid,
			'number'      => 1,
			'fields'      => 'all',
		) );

		// 2. Match by email (only for VERIFIED emails).
		if ( empty( $users ) && $email && ! empty( $claims['email_verified'] ) ) {
			$by_email = get_user_by( 'email', $email );
			if ( $by_email ) {
				update_user_meta( $by_email->ID, 'bice_firebase_uid', $uid );
				$users = array( $by_email );
			}
		}

		// 3. Create a fresh student account.
		if ( empty( $users ) ) {
			if ( ! $email ) {
				return new WP_Error( 'no_email', __( 'Firebase account has no email address; cannot create a student account.', 'bice-lms-core' ), array( 'status' => 400 ) );
			}
			if ( email_exists( $email ) && empty( $claims['email_verified'] ) ) {
				return new WP_Error( 'email_unverified', __( 'This email already has an account. Please verify your Firebase email first.', 'bice-lms-core' ), array( 'status' => 403 ) );
			}

			$user_id = wp_insert_user( array(
				'user_login'   => self::unique_login( $email, $uid ),
				'user_email'   => $email,
				'user_pass'    => wp_generate_password( 32, true, true ),
				'first_name'   => $name,
				'display_name' => $name ? $name : ( $email ? strtok( $email, '@' ) : 'Student' ),
				'role'         => 'subscriber',
			) );

			if ( is_wp_error( $user_id ) ) {
				return new WP_Error( 'create_failed', __( 'Could not create the student account.', 'bice-lms-core' ), array( 'status' => 500 ) );
			}
			update_user_meta( $user_id, 'bice_firebase_uid', $uid );
			$users = array( get_userdata( $user_id ) );

			/**
			 * New student created through Firebase auth.
			 *
			 * @param int   $user_id New user id.
			 * @param array $claims  Token claims.
			 */
			do_action( 'bice_firebase_user_created', $user_id, $claims );
		}

		$user = $users[0];
		if ( ! $user instanceof WP_User ) {
			$user = get_userdata( $user->ID );
		}

		// Sync profile fields from claims.
		if ( $name && $name !== $user->display_name && empty( $user->first_name ) ) {
			wp_update_user( array( 'ID' => $user->ID, 'display_name' => $name, 'first_name' => $name ) );
		}
		if ( $pic && $pic !== get_user_meta( $user->ID, 'bice_photo_url', true ) ) {
			update_user_meta( $user->ID, 'bice_photo_url', esc_url_raw( $pic ) );
		}
		if ( ! empty( $claims['email_verified'] ) ) {
			update_user_meta( $user->ID, 'bice_email_verified', 1 );
		}

		return $user;
	}

	/**
	 * Derive a unique user_login from email/uid.
	 */
	private static function unique_login( string $email, string $uid ): string {
		$base = $email ? sanitize_user( strtok( $email, '@' ), true ) : 'student';
		if ( ! $base ) {
			$base = 'student';
		}
		$login = $base;
		$i     = 1;
		while ( username_exists( $login ) ) {
			$login = $base . '-' . substr( $uid, 0, 6 ) . ( $i > 1 ? '-' . $i : '' );
			$i++;
		}
		return $login;
	}

	/* ---------------------------------------------------------------------
	 * Front-end assets + modal
	 * ------------------------------------------------------------------- */

	public static function enqueue(): void {
		// Auth assets are needed on every public page (header login buttons).
		wp_register_script(
			'bice-firebase-sdk',
			'https://www.gstatic.com/firebasejs/10.14.1/firebase-app-compat.js',
			array(),
			'10.14.1',
			true
		);
		wp_register_script(
			'bice-firebase-auth-sdk',
			'https://www.gstatic.com/firebasejs/10.14.1/firebase-auth-compat.js',
			array( 'bice-firebase-sdk' ),
			'10.14.1',
			true
		);
		wp_enqueue_script(
			'bice-auth',
			BICE_CORE_URL . 'assets/js/bice-auth.js',
			array( 'bice-firebase-sdk', 'bice-firebase-auth-sdk' ),
			BICE_CORE_VERSION,
			true
		);
		wp_localize_script( 'bice-auth', 'BICE_AUTH', array(
			'config'     => self::config(),
			'restUrl'    => esc_url_raw( rest_url( 'bice/v1/auth/login' ) ),
			'nonce'      => wp_create_nonce( 'wp_rest' ),
			'loggedIn'   => is_user_logged_in(),
			'dashboard'  => function_exists( 'tutor_utils' ) ? tutor_utils()->tutor_dashboard_url() : home_url( '/' ),
			'i18n'       => array(
				'network' => __( 'Network error. Please try again.', 'bice-lms-core' ),
				'failed'  => __( 'Sign-in failed. Please check your details and try again.', 'bice-lms-core' ),
			),
		) );
		wp_enqueue_style( 'bice-auth', BICE_CORE_URL . 'assets/css/bice-auth.css', array(), BICE_CORE_VERSION );
	}

	/**
	 * Print the auth modal in the footer when the visitor is logged out
	 * (logged-in visitors never see it; header shows a dashboard link).
	 */
	public static function maybe_print_modal(): void {
		if ( is_user_logged_in() || wp_doing_ajax() ) {
			return;
		}
		if ( ! self::is_configured() ) {
			return;
		}
		self::render_auth_modal();
	}

	/**
	 * Modal markup (login + register + reset tabs).
	 */
	public static function render_auth_modal(): string {
		static $printed = false;
		if ( $printed ) {
			return '';
		}
		$printed = true;

		ob_start();
		?>
		<div class="bice-modal-overlay" id="bice-auth-modal" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Sign in to BICE', 'bice-lms-core' ); ?>">
			<div class="bice-modal">
				<button type="button" class="bice-modal__close" data-bice-auth-close aria-label="<?php esc_attr_e( 'Close', 'bice-lms-core' ); ?>">&times;</button>

				<h3 class="bice-modal__title"><?php esc_html_e( 'Welcome to BICE', 'bice-lms-core' ); ?></h3>
				<p class="bice-modal__sub"><?php esc_html_e( 'Sign in to continue learning, or create a free account in seconds.', 'bice-lms-core' ); ?></p>

				<div class="bice-auth-tabs" role="tablist">
					<button type="button" class="bice-auth-tab is-active" data-auth-tab="login"><?php esc_html_e( 'Log in', 'bice-lms-core' ); ?></button>
					<button type="button" class="bice-auth-tab" data-auth-tab="register"><?php esc_html_e( 'Sign up', 'bice-lms-core' ); ?></button>
				</div>

				<div class="bice-auth-error" id="bice-auth-error" role="alert"></div>

				<form id="bice-auth-form" autocomplete="on">
					<div class="bice-auth-field" data-field="name" style="display:none;">
						<label for="bice-auth-name"><?php esc_html_e( 'Full name', 'bice-lms-core' ); ?></label>
						<input type="text" id="bice-auth-name" name="name" autocomplete="name" />
					</div>
					<div class="bice-auth-field">
						<label for="bice-auth-email"><?php esc_html_e( 'Email', 'bice-lms-core' ); ?></label>
						<input type="email" id="bice-auth-email" name="email" autocomplete="email" required />
					</div>
					<div class="bice-auth-field">
						<label for="bice-auth-password"><?php esc_html_e( 'Password', 'bice-lms-core' ); ?></label>
						<input type="password" id="bice-auth-password" name="password" autocomplete="current-password" required minlength="6" />
					</div>

					<button type="submit" class="bice-btn bice-btn--primary bice-btn--block" id="bice-auth-submit"><?php esc_html_e( 'Log in', 'bice-lms-core' ); ?></button>
				</form>

				<button type="button" class="bice-google-btn bice-mt-2" id="bice-google-login">
					<svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
					<?php esc_html_e( 'Continue with Google', 'bice-lms-core' ); ?>
				</button>

				<p class="bice-auth-note"><button type="button" id="bice-forgot" style="background:none;border:0;color:inherit;cursor:pointer;text-decoration:underline;padding:0;"><?php esc_html_e( 'Forgot password?', 'bice-lms-core' ); ?></button></p>
				<p class="bice-auth-note"><?php esc_html_e( 'By continuing you agree to our Terms of Use and Privacy Policy.', 'bice-lms-core' ); ?></p>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Students hitting the dashboard while logged out are redirected to home
	 * (the login modal opens automatically there).
	 */
	public static function guard_tutor_dashboard(): void {
		if ( is_admin() || is_user_logged_in() ) {
			return;
		}
		if ( function_exists( 'tutor_utils' ) && tutor_utils()->is_tutor_page() ) {
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}
	}
}
