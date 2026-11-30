<?php
/**
 * BICE Core — signed short-lived tokens.
 *
 * Playback / download tokens bind: scope (stream|download|certificate), the
 * object id (lesson / resource), the owner user id and an expiry. The user
 * binding is checked against the LOGGED-IN SESSION at verify time, so a token
 * minted for user A is worthless to user B, a token for lesson X cannot be
 * replayed for lesson Y, and a token cannot outlive its short TTL.
 *
 * @package bice-core
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

/**
 * Derived signing secret. Combines the site salt (stable per install) with a
 * per-install random component stored in the options table, so copying the
 * database alone does not carry the secret and rotating it invalidates all
 * outstanding tokens.
 */
function bice_secret_key() {
        $secret = get_option( 'bice_core_secret' );
        if ( ! $secret ) {
                $secret = wp_generate_password( 64, false, false );
                update_option( 'bice_core_secret', $secret );
        }

        return hash( 'sha256', wp_salt( 'auth' ) . '|' . $secret );
}

/**
 * URL-safe base64 (RFC 4648 §5, no padding).
 *
 * @param string $raw Binary data.
 * @return string
 */
function bice_b64url_encode( $raw ) {
        return rtrim( strtr( base64_encode( $raw ), '+/', '-_' ), '=' ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
}

/**
 * URL-safe base64 decode.
 *
 * @param string $data Encoded string.
 * @return string|false
 */
function bice_b64url_decode( $data ) {
        $rest = strlen( $data ) % 4;
        if ( $rest ) {
                $data .= str_repeat( '=', 4 - $rest );
        }

        return base64_decode( strtr( $data, '-_', '+/' ), true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode
}

/**
 * Build the canonical payload string for a token.
 *
 * @param string $scope     Scope.
 * @param int    $object_id Object id.
 * @param int    $user_id   Owner user id.
 * @param int    $exp       Expiry timestamp.
 * @param string $nonce     Random nonce.
 * @return string
 */
function bice_token_payload( $scope, $object_id, $user_id, $exp, $nonce ) {
        return implode( '|', array( (string) $scope, (string) (int) $object_id, (string) (int) $user_id, (string) $exp, $nonce ) );
}

/**
 * Sign a token for a scope/object/user triple.
 *
 * @param string $scope     Token scope: 'stream', 'download', 'certificate'.
 * @param int    $object_id Lesson / resource id the token is bound to.
 * @param int    $user_id   Owner of the token (defaults to current user).
 * @param int    $ttl       Seconds the token stays valid (default 10 min).
 * @return string URL-safe token "exp.nonce.signature".
 */
function bice_sign_token( $scope, $object_id, $user_id = null, $ttl = 600 ) {
        $user_id = null === $user_id ? get_current_user_id() : (int) $user_id;
        $exp     = time() + max( 1, (int) $ttl );
        $nonce   = bin2hex( random_bytes( 8 ) );
        $sig     = hash_hmac( 'sha256', bice_token_payload( $scope, $object_id, $user_id, $exp, $nonce ), bice_secret_key() );

        return bice_b64url_encode( $exp . '.' . $nonce . '.' . $sig );
}

/**
 * Verify a signed token against scope + object + the logged-in session.
 *
 * @param string   $scope         Expected scope.
 * @param int      $object_id     Object the token must be bound to.
 * @param string   $token         The token string.
 * @param int|null $expected_user User id the token must belong to
 *                                (defaults to the current session user).
 * @return array {ok:bool, user_id:int, reason:string}
 */
function bice_verify_token( $scope, $object_id, $token, $expected_user = null ) {
        $expected_user = null === $expected_user ? get_current_user_id() : (int) $expected_user;
        $object_id     = (int) $object_id;

        if ( ! $expected_user ) {
                return array( 'ok' => false, 'user_id' => 0, 'reason' => 'no_session' );
        }

        $raw = bice_b64url_decode( (string) $token );
        $parts = false === $raw ? array() : explode( '.', $raw );
        if ( 3 !== count( $parts ) ) {
                return array( 'ok' => false, 'user_id' => $expected_user, 'reason' => 'malformed' );
        }

        list( $exp, $nonce, $sig ) = $parts;

        if ( ! preg_match( '/^\d{10}$/', $exp ) || ! preg_match( '/^[0-9a-f]{16}$/', $nonce ) || ! preg_match( '/^[0-9a-f]{64}$/', $sig ) ) {
                return array( 'ok' => false, 'user_id' => $expected_user, 'reason' => 'malformed' );
        }

        $expected_sig = hash_hmac( 'sha256', bice_token_payload( $scope, $object_id, $expected_user, $exp, $nonce ), bice_secret_key() );
        if ( ! hash_equals( $expected_sig, $sig ) ) {
                return array( 'ok' => false, 'user_id' => $expected_user, 'reason' => 'bad_signature' );
        }

        if ( time() > (int) $exp ) {
                return array( 'ok' => false, 'user_id' => $expected_user, 'reason' => 'expired' );
        }

        return array( 'ok' => true, 'user_id' => (int) $expected_user, 'reason' => 'ok' );
}

/**
 * Rate limiter: fixed window counter per key.
 *
 * @param string $bucket   Bucket name (e.g. 'stream', 'auth').
 * @param string $identity Per-identity suffix (user id / IP).
 * @param int    $limit    Max requests per window.
 * @param int    $window   Window seconds.
 * @return bool True when allowed, false when over the limit.
 */
function bice_rate_limit_allow( $bucket, $identity, $limit, $window = 60 ) {
        $key   = 'bice_rl_' . md5( $bucket . '|' . $identity );
        $now   = time();
        $state = get_transient( $key );

        if ( ! is_array( $state ) || ( (int) $state['reset'] <= $now ) ) {
                set_transient( $key, array( 'n' => 1, 'reset' => $now + $window ), $window + 5 );
                return true;
        }

        if ( (int) $state['n'] >= $limit ) {
                return false;
        }

        $state['n']++;
        set_transient( $key, $state, $window + 5 );

        return true;
}

/**
 * Best-effort client IP for rate limiting (never trusted for auth).
 *
 * @return string
 */
function bice_client_ip() {
        if ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
                return (string) $_SERVER['REMOTE_ADDR'];
        }
        return '0.0.0.0';
}
