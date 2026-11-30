<?php
/**
 * BICE Core — course completion certificates.
 *
 * When Tutor marks a course complete for a student we mint a unique,
 * verifiable certificate code and store it in bice_certificates. Students
 * view / print their certificate at /bice-certificate/?code=... (the code is
 * the capability — only the owner ever receives it in their dashboard).
 *
 * @package bice-core
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

class BICE_Certificates {

        /**
         * Wire hooks.
         */
        public static function init() {
                add_action( 'tutor_course_complete_after', array( __CLASS__, 'on_course_complete' ), 10, 2 );
        }

        /**
         * Tutor hook: do_action( 'tutor_course_complete_after', $course_id, $user_id ).
         *
         * @param int $course_id Course id.
         * @param int $user_id   User id.
         */
        public static function on_course_complete( $course_id, $user_id ) {
                self::issue( (int) $course_id, (int) $user_id );
        }

        /**
         * Issue (or fetch the existing) certificate for a user+course.
         *
         * @param int   $course_id Course id.
         * @param int   $user_id   User id.
         * @param array $enrollment_id Optional enrollment post id.
         * @return array|false {id,code,issued_at} or false on failure.
         */
        public static function issue( $course_id, $user_id, $enrollment_id = 0 ) {
                global $wpdb;

                $course_id = (int) $course_id;
                $user_id   = (int) $user_id;
                if ( ! $course_id || ! $user_id ) {
                        return false;
                }

                $table = $wpdb->prefix . 'bice_certificates';

                $existing = $wpdb->get_row(
                        $wpdb->prepare( "SELECT id, certificate_code, issued_at FROM {$table} WHERE user_id = %d AND course_id = %d", $user_id, $course_id ),
                        ARRAY_A
                );
                if ( $existing ) {
                        return $existing;
                }

                for ( $i = 0; $i < 5; $i++ ) {
                        $code = 'BICE-' . strtoupper( wp_generate_password( 12, false, false ) );
                        $ok   = $wpdb->insert(
                                $table,
                                array(
                                        'user_id'         => $user_id,
                                        'course_id'       => $course_id,
                                        'enrollment_id'   => (int) $enrollment_id,
                                        'certificate_code' => $code,
                                        'issued_at'       => current_time( 'mysql', true ),
                                ),
                                array( '%d', '%d', '%d', '%s', '%s' )
                        );
                        if ( $ok ) {
                                return array(
                                        'id'         => (int) $wpdb->insert_id,
                                        'code'       => $code,
                                        'issued_at'  => current_time( 'mysql', true ),
                                );
                        }
                }

                return false;
        }

        /**
         * All certificates of a user, newest first.
         *
         * @param int $user_id User id.
         * @return array[]
         */
        public static function for_user( $user_id ) {
                global $wpdb;

                $rows = $wpdb->get_results(
                        $wpdb->prepare(
                                "SELECT c.id, c.certificate_code, c.issued_at, c.course_id, p.post_title AS course_title
                                 FROM {$wpdb->prefix}bice_certificates c
                                 LEFT JOIN {$wpdb->posts} p ON p.ID = c.course_id
                                 WHERE c.user_id = %d
                                 ORDER BY c.issued_at DESC",
                                (int) $user_id
                        ),
                        ARRAY_A
                );

                return is_array( $rows ) ? $rows : array();
        }

        /**
         * Fetch a certificate by its public code.
         *
         * @param string $code Certificate code.
         * @return array|null
         */
        public static function find_by_code( $code ) {
                global $wpdb;

                if ( ! preg_match( '/^BICE-[A-Z0-9]{8,16}$/', (string) $code ) ) {
                        return null;
                }

                $row = $wpdb->get_row(
                        $wpdb->prepare(
                                "SELECT c.*, p.post_title AS course_title
                                 FROM {$wpdb->prefix}bice_certificates c
                                 LEFT JOIN {$wpdb->posts} p ON p.ID = c.course_id
                                 WHERE c.certificate_code = %s",
                                $code
                        ),
                        ARRAY_A
                );

                return $row ?: null;
        }

        /**
         * Endpoint: /bice-certificate/?code=BICE-XXXXXXXXXXXX
         * Renders a print-ready certificate page in the BICE design system.
         */
        public static function handle_view_request() {
                nocache_headers();

                $code = isset( $_GET['code'] ) ? sanitize_text_field( wp_unslash( $_GET['code'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $cert = self::find_by_code( $code );

                status_header( 200 );
                header( 'Content-Type: text/html; charset=utf-8' );
                header( 'X-Robots-Tag: noindex, nofollow' );

                if ( ! $cert ) {
                        exit( '<!doctype html><html><head><meta charset="utf-8"><title>BICE Certificate</title></head><body style="font-family:sans-serif;text-align:center;padding:4rem"><h1>Certificate not found</h1><p>Please check the certificate code or open your dashboard.</p></body></html>' );
                }

                $user    = get_userdata( (int) $cert['user_id'] );
                $student = $user ? $user->display_name : '';
                $course  = (string) $cert['course_title'];
                $date    = mysql2date( 'j F Y', $cert['issued_at'] );

                $css = 'body{background:#f5f5f5;font-family:Georgia,"Times New Roman",serif;margin:0;padding:24px}
.bice-cert{max-width:820px;margin:0 auto;background:#fff;border:1px solid #cfcfcf;border-top:8px solid #C8102E;padding:56px 64px;box-shadow:0 2px 10px rgba(0,0,0,.08)}
.bice-cert__brand{font-family:Arial,sans-serif;font-weight:800;font-size:26px;letter-spacing:.06em;color:#0A0A0A}
.bice-cert__brand span{color:#C8102E}
.bice-cert__label{margin-top:34px;font-family:Arial,sans-serif;font-size:12px;letter-spacing:.35em;color:#6B6B6B;text-transform:uppercase}
.bice-cert__name{margin-top:12px;font-size:38px;color:#0A0A0A;border-bottom:2px solid #C8102E;display:inline-block;padding-bottom:8px}
.bice-cert__course{margin-top:26px;font-size:22px;color:#3D3D3D}
.bice-cert__meta{margin-top:42px;display:flex;justify-content:space-between;font-family:Arial,sans-serif;font-size:13px;color:#6B6B6B}
.bice-cert__meta b{display:block;color:#0A0A0A;margin-top:6px;font-weight:700}
@media print{body{background:#fff;padding:0}.bice-cert{border:none;box-shadow:none}}';

                $html = '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>BICE Certificate — ' . esc_html( $course ) . '</title><style>' . $css . '</style></head><body>';
                $html .= '<div class="bice-cert">';
                $html .= '<div class="bice-cert__brand">BICE<span>.</span></div>';
                $html .= '<div class="bice-cert__label">Certificate of Completion</div>';
                $html .= '<p style="margin-top:26px;color:#3D3D3D">This certifies that</p>';
                $html .= '<div class="bice-cert__name">' . esc_html( $student ) . '</div>';
                $html .= '<p style="margin-top:22px;color:#3D3D3D">has successfully completed the course</p>';
                $html .= '<div class="bice-cert__course"><strong>' . esc_html( $course ) . '</strong></div>';
                $html .= '<div class="bice-cert__meta"><div>Issued on<b>' . esc_html( $date ) . '</b></div><div>Certificate code<b>' . esc_html( $cert['certificate_code'] ) . '</b></div></div>';
                $html .= '</div>';
                $html .= '<p style="text-align:center;font-family:Arial,sans-serif;font-size:12px;color:#6B6B6B"><a href="javascript:window.print()" style="color:#C8102E">Print / save as PDF</a></p>';
                $html .= '</body></html>';

                exit( $html );
        }

        /**
         * Certificates block for the student dashboard.
         *
         * @return string HTML
         */
        public static function dashboard_html() {
                $user_id = get_current_user_id();
                if ( ! $user_id ) {
                        return '';
                }

                $certs = self::for_user( $user_id );
                if ( ! $certs ) {
                        return '';
                }

                $rows = '';
                foreach ( $certs as $c ) {
                        $url   = add_query_arg( 'code', rawurlencode( $c['certificate_code'] ), home_url( '/bice-certificate/' ) );
                        $rows .= '<li><span class="bice-cert-row__course">' . esc_html( $c['course_title'] ?: ( '#' . $c['course_id'] ) ) . '</span> <span class="bice-cert-row__code">' . esc_html( $c['certificate_code'] ) . '</span> <a class="bice-btn bice-btn--sm bice-btn--primary" href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html__( 'View', 'bice-core' ) . '</a></li>';
                }

                return '<div class="bice-certificates"><h3>' . esc_html__( 'My certificates', 'bice-core' ) . '</h3><ul class="bice-certificates__list">' . $rows . '</ul></div>';
        }
}

BICE_Certificates::init();

/**
 * Render the certificates card on the Tutor dashboard overview page.
 * Hook: tutor_load_dashboard_template_before fires with the page slug.
 *
 * @param string $dashboard_page Current dashboard page slug.
 */
function bice_certificates_in_dashboard( $dashboard_page = '' ) {
	// Root student dashboard fires without a page name; subpages use 'index'.
	$page = (string) $dashboard_page;
	if ( '' !== $page && 'index' !== $page ) {
		return;
	}
	echo BICE_Certificates::dashboard_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped internally.
}
add_action( 'tutor_load_dashboard_template_before', 'bice_certificates_in_dashboard', 10 );
add_action( 'tutor_before_dashboard_content', 'bice_certificates_in_dashboard', 10 );
