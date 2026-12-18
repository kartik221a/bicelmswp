<?php
/**
 * Stub harness for bice-firebase-auth v1.1.0 REST routes.
 * Exercises: register (verification sent / send failed), login (unverified gate / verified path).
 * No WordPress, no network: bice_fa_firebase_call is stubbed per scenario.
 */

define( 'ABSPATH', '/tmp/' );

// ---- WordPress stubs -------------------------------------------------------
$GLOBALS['calls']   = array();
$GLOBALS['http_stack'] = array(); // list of [endpoint, response|WP_Error]
$GLOBALS['users']   = array();  // email => WP_User-ish array
$GLOBALS['synced']  = array();

class WP_Error {
        public $code; public $message; public $data;
        public function __construct( $code = '', $message = '', $data = array() ) {
                $this->code = $code; $this->message = $message; $this->data = $data;
        }
        public function get_error_message() { return $this->message; }
        public function get_error_code() { return $this->code; }
        public function get_error_data( $k ) { return $this->data[ $k ] ?? null; }
        public function add_data( $d ) { $this->data = array_merge( $this->data, (array) $d ); }
        public static function is_error( $x ) { return $x instanceof self; }
}
function is_wp_error( $x ) { return WP_Error::is_error( $x ); }
class WP_REST_Request {
        private $p;
        public function __construct( $p = array() ) { $this->p = $p; }
        public function get_param( $k ) { return $this->p[ $k ] ?? null; }
}
class WP_REST_Response {
        public $data; public $status;
        public function __construct( $data, $status = 200 ) { $this->data = $data; $this->status = $status; }
}
function sanitize_email( $e ) { return trim( (string) $e ); }
function sanitize_text_field( $s ) { return trim( (string) $s ); }
function is_email( $e ) { return (bool) filter_var( $e, FILTER_VALIDATE_EMAIL ); }
function __( $s, $d = null ) { return $s; }
function add_action( ...$a ) {}
function get_page_by_path( $p ) { return (object) array( 'ID' => 12 ); }
function get_permalink( $p ) { return 'https://bice.annaadhya.com/sign-in/'; }
function home_url( $p = '' ) { return 'https://bice.annaadhya.com' . $p; }
function get_user_by( $field, $val ) {
        if ( 'email' === $field && isset( $GLOBALS['users'][ $val ] ) ) {
                return (object) array( 'ID' => 55, 'user_email' => $val );
        }
        return false;
}
function bice_firebase_auth_sync_user( $email, $name, $uid ) {
        $GLOBALS['synced'][] = array( $email, $name, $uid );
        return (object) array( 'ID' => 55 );
}

// HTTP-layer stubs so the REAL bice_fa_firebase_call runs end-to-end.
$GLOBALS['calls']    = array(); // recorded identitytoolkit requests
$GLOBALS['http_stack'] = array(); // list of array(code, body)

function bice_firebase_auth_config() {
        return array( 'apiKey' => 'FAKE-KEY', 'projectId' => 'bice-fake', 'authDomain' => 'bice-fake.firebaseapp.com' );
}
function wp_remote_post( $url, $args = array() ) {
        list( $code, $body ) = array_shift( $GLOBALS['http_stack'] );
        $GLOBALS['calls'][] = array( 'url' => $url, 'body' => json_decode( $args['body'], true ) );
        return array( 'code' => $code, 'body' => $body );
}
function wp_json_encode( $d ) { return json_encode( $d ); }
function bice_firebase_auth_friendly_error( $code, $fallback = '' ) { return $fallback; }
function wp_remote_retrieve_response_code( $res ) { return $res['code']; }
function wp_remote_retrieve_body( $res ) { return $res['body']; }

// Options store (for the mail-failure visibility feature).
$GLOBALS['options'] = array();
function get_option( $k, $d = false ) { return $GLOBALS['options'][ $k ] ?? $d; }
function update_option( $k, $v, $autoload = null ) { $GLOBALS['options'][ $k ] = $v; return true; }
function delete_option( $k ) { unset( $GLOBALS['options'][ $k ] ); return true; }

// ---- Load plugin routes ----------------------------------------------------
require '/home/z/my-project/wp-local/wp-content/plugins/bice-firebase-auth/includes/rest.php';

// ---- Scenario 1: register happy path (signUp OK, sendOobCode OK) -----------
$GLOBALS['http_stack'] = array(
        array( 200, json_encode( array( 'localId' => 'uid123', 'idToken' => 'TOKEN-A', 'email' => 'new@example.com' ) ) ),
        array( 200, json_encode( array( 'email' => 'new@example.com' ) ) ),
);
$res = bice_fa_route_register( new WP_REST_Request( array( 'name' => 'Riya', 'email' => 'new@example.com', 'password' => 'secret123' ) ) );
assert( $res instanceof WP_REST_Response && 200 === $res->status );
assert( true === $res->data['verification_required'] );
assert( false !== strpos( $res->data['message'], 'verification link' ) );
assert( false !== strpos( $GLOBALS['calls'][0]['url'], 'accounts:signUp?key=FAKE-KEY' ) );
assert( false !== strpos( $GLOBALS['calls'][1]['url'], 'accounts:sendOobCode?key=FAKE-KEY' ) );
assert( 'TOKEN-A' === $GLOBALS['calls'][1]['body']['idToken'] );
assert( 'VERIFY_EMAIL' === $GLOBALS['calls'][1]['body']['requestType'] );
assert( 'https://bice.annaadhya.com/sign-in/' === $GLOBALS['calls'][1]['body']['continueUrl'] );
assert( empty( $GLOBALS['synced'] ) ); // no WP session before verification
assert( ! isset( $GLOBALS['options']['bice_fa_last_mail_failure'] ) ); // success clears the failure flag
echo "S1 register (verify sent): PASS\n";

// ---- Scenario 2: register fallback (sendOobCode fails) ----------------------
$GLOBALS['calls'] = array(); $GLOBALS['synced'] = array();
$GLOBALS['http_stack'] = array(
        array( 200, json_encode( array( 'localId' => 'uid123', 'idToken' => 'TOKEN-B' ) ) ),
        array( 400, json_encode( array( 'error' => array( 'message' => 'QUOTA_EXCEEDED (5 minutes)' ) ) ) ),
);
$res = bice_fa_route_register( new WP_REST_Request( array( 'name' => 'Riya', 'email' => 'fbdown@example.com', 'password' => 'secret123' ) ) );
assert( $res instanceof WP_REST_Response && 200 === $res->status );
assert( ! isset( $res->data['verification_required'] ) );
assert( 1 === count( $GLOBALS['synced'] ) ); // stranded-student fallback logged them in
assert( isset( $GLOBALS['options']['bice_fa_last_mail_failure'] ) ); // failure is now VISIBLE
assert( false !== strpos( (string) $GLOBALS['options']['bice_fa_last_mail_failure']['code'], 'quota' ) );
echo "S2 register (mail fail fallback): PASS\n";

// ---- Scenario 3: login with unverified email -> 403 + auto-resend -----------
$GLOBALS['calls'] = array(); $GLOBALS['synced'] = array();
$GLOBALS['http_stack'] = array(
        array( 200, json_encode( array( 'localId' => 'uid123', 'idToken' => 'TOKEN-C', 'emailVerified' => false ) ) ),
        array( 200, json_encode( array( 'email' => 'x@example.com' ) ) ),
);
$res = bice_fa_route_login( new WP_REST_Request( array( 'email' => 'x@example.com', 'password' => 'secret123' ) ) );
assert( is_wp_error( $res ) && 403 === $res->get_error_data( 'status' ) );
assert( false !== strpos( $res->get_error_message(), 'verify your email' ) );
assert( false !== strpos( $GLOBALS['calls'][1]['url'], 'accounts:sendOobCode?key=FAKE-KEY' ) );
assert( 'TOKEN-C' === $GLOBALS['calls'][1]['body']['idToken'] );
assert( empty( $GLOBALS['synced'] ) ); // no session for unverified
assert( ! isset( $GLOBALS['options']['bice_fa_last_mail_failure'] ) ); // resend SUCCEEDED here
echo "S3 login (unverified gate + resend): PASS\n";

// ---- Scenario 4: login verified email -> success + sync ---------------------
$GLOBALS['calls'] = array(); $GLOBALS['synced'] = array();
$GLOBALS['http_stack'] = array(
        array( 200, json_encode( array( 'localId' => 'uid123', 'idToken' => 'TOKEN-D', 'emailVerified' => true, 'email' => 'ok@example.com' ) ) ),
);
$res = bice_fa_route_login( new WP_REST_Request( array( 'email' => 'ok@example.com', 'password' => 'secret123' ) ) );
assert( $res instanceof WP_REST_Response && 200 === $res->status && true === $res->data['ok'] );
assert( 1 === count( $GLOBALS['synced'] ) );
echo "S4 login (verified): PASS\n";

// ---- Scenario 5: reset route unchanged --------------------------------------
$GLOBALS['calls'] = array();
$GLOBALS['http_stack'] = array( array( 200, json_encode( array( 'email' => 'r@example.com' ) ) ) );
$res = bice_fa_route_reset( new WP_REST_Request( array( 'email' => 'r@example.com' ) ) );
assert( $res instanceof WP_REST_Response && true === $res->data['ok'] );
assert( 'PASSWORD_RESET' === $GLOBALS['calls'][0]['body']['requestType'] );
echo "S5 reset (unchanged): PASS\n";

echo "ALL HARNESSES PASS\n";
