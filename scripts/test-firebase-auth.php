<?php
/**
 * Automated test: BICE Firebase ID token verification (bice-firebase-auth plugin).
 *
 * Generates a throwaway RSA keypair + self-signed certificate, builds a
 * Firebase-shaped ID token (RS256 JWT with iss/aud/exp/iat/sub/email claims),
 * and runs it through the production verification code.
 *
 * Run: wp eval-file scripts/test-firebase-auth.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Test seams: point config at a fake project and inject the test certificate.
add_filter( 'bice_firebase_config', function () {
	return array(
		'apiKey'     => 'test-key',
		'projectId'  => 'test-project',
		'authDomain' => 'test-project.firebaseapp.com',
	);
} );

// 1. RSA keypair + self-signed cert (x509, like Google's metadata endpoint).
$privkey = openssl_pkey_new( array(
	'private_key_bits' => 2048,
	'private_key_type' => OPENSSL_KEYTYPE_RSA,
) );

$csr = openssl_csr_new( array( 'CN' => 'securetoken@system.gserviceaccount.com' ), $privkey, array( 'digest_alg' => 'sha256' ) );
$cert = openssl_csr_sign( $csr, null, $privkey, 365, array( 'digest_alg' => 'sha256' ) );

openssl_x509_export( $cert, $cert_pem );
openssl_pkey_export( $privkey, $priv_pem );
$pub_pem = openssl_pkey_get_details( $privkey )['key'];

// Inject the test certificate as a known kid.
define( 'BICE_TEST_FIREBASE_PUBKEY', $cert_pem );

$b64url = function ( $data ) {
	return rtrim( strtr( base64_encode( $data ), '+/', '-_' ), '=' );
};

$pass = 0;
$fail = 0;
function check( string $label, bool $ok ) {
	global $pass, $fail;
	if ( $ok ) { $pass++; echo "  [PASS] $label\n"; }
	else { $fail++; echo "  [FAIL] $label\n"; }
}

echo "== Firebase token verification tests ==\n";

function make_token( $priv_pem, $b64url, array $claims, string $alg = 'RS256', ?string $override_sig_for = null ): string {
	$header = array( 'alg' => $alg, 'typ' => 'JWT', 'kid' => 'test-kid' );
	$segments = array(
		$b64url( json_encode( $header ) ),
		$b64url( json_encode( $claims ) ),
	);
	$signing_input = $segments[0] . '.' . $segments[1];
	openssl_sign( $signing_input, $sig, $priv_pem, 'sha256WithRSAEncryption' );
	if ( 'none' === $alg ) {
		return $signing_input . '.';
	}
	return $signing_input . '.' . $b64url( $sig );
}

$now = time();

// 2. Valid token.
$claims = array(
	'iss' => 'https://securetoken.google.com/test-project',
	'aud' => 'test-project',
	'exp' => $now + 3000,
	'iat' => $now - 30,
	'auth_time' => $now - 60,
	'sub' => 'firebase-uid-123',
	'email' => 'student@example.com',
	'email_verified' => true,
	'name' => 'Test Student',
	'picture' => 'https://example.com/pic.jpg',
	'firebase' => array( 'identities' => array(), 'sign_in_provider' => 'password' ),
);
$good_token = make_token( $priv_pem, $b64url, $claims );

$result = bice_fa_verify_id_token( $good_token );
check( 'valid token returns claims array', is_array( $result ) && ! is_wp_error( $result ) );
if ( is_array( $result ) ) {
	check( 'subject (uid) preserved', $result['sub'] === 'firebase-uid-123' );
	check( 'email preserved', $result['email'] === 'student@example.com' );
}

// 3. Expired token.
$expired = make_token( $priv_pem, $b64url, array_merge( $claims, array( 'exp' => $now - 1000 ) ) );
$result = bice_fa_verify_id_token( $expired );
check( 'expired token rejected', is_wp_error( $result ) && $result->get_error_code() === 'bice_fa_expired' );

// 4. Wrong audience.
$bad_aud = make_token( $priv_pem, $b64url, array_merge( $claims, array( 'aud' => 'other-project' ) ) );
$result = bice_fa_verify_id_token( $bad_aud );
check( 'wrong audience rejected', is_wp_error( $result ) && $result->get_error_code() === 'bice_fa_bad_aud' );

// 5. Wrong issuer.
$bad_iss = make_token( $priv_pem, $b64url, array_merge( $claims, array( 'iss' => 'https://evil.example.com/' ) ) );
$result = bice_fa_verify_id_token( $bad_iss );
check( 'wrong issuer rejected', is_wp_error( $result ) && $result->get_error_code() === 'bice_fa_bad_iss' );

// 6. Tampered payload (edit email after signing).
$tampered_claims = array_merge( $claims, array( 'email' => 'admin@bice-learning.local' ) );
$tampered = make_token( $priv_pem, $b64url, $claims );
$parts = explode( '.', $tampered );
$parts[1] = $b64url( json_encode( $tampered_claims ) );
$result = bice_fa_verify_id_token( implode( '.', $parts ) );
check( 'tampered payload rejected', is_wp_error( $result ) && in_array( $result->get_error_code(), array( 'bice_fa_sig_mismatch', 'bice_fa_bad_sig' ), true ) );

// 7. alg=none attack.
$none_token = make_token( $priv_pem, $b64url, $claims, 'none' );
$result = bice_fa_verify_id_token( $none_token );
check( 'alg=none rejected', is_wp_error( $result ) );

// 8. Garbage.
check( 'garbage rejected', is_wp_error( bice_fa_verify_id_token( 'abc.def.ghi' ) ) );

// 9. User provisioning from valid token claims.
try {
	$user = bice_firebase_auth_sync_user( $claims['email'], $claims['name'], $claims['sub'] );
	check( 'user created from token claims', $user instanceof WP_User );
	if ( $user instanceof WP_User ) {
		check( 'user email synced', strtolower( $user->user_email ) === 'student@example.com' );
		check( 'firebase uid stored', get_user_meta( $user->ID, 'bice_firebase_uid', true ) === 'firebase-uid-123' );
		check( 'role is subscriber', in_array( 'subscriber', (array) $user->roles, true ) );

		// 10. Same email logs in again -> same account (no duplicate).
		$user2 = bice_firebase_auth_sync_user( $claims['email'], $claims['name'], $claims['sub'] );
		check( 'repeat token = same account', $user2 instanceof WP_User && $user2->ID === $user->ID );
	}
} catch ( Exception $e ) {
	check( 'user provisioning threw: ' . $e->getMessage(), false );
}

echo "\nRESULT: $pass passed, $fail failed\n";
if ( $fail > 0 ) {
	exit( 1 );
}
