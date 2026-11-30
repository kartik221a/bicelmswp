<?php
/**
 * BICE Core — permission-checked learning resources.
 *
 * Notes, cheat sheets and practice files live in wp-content/bice-secure-media/
 * resources (deny-all). Each lesson declares its resources in the
 * _bice_resources meta as a JSON list of {id,label,file}. Downloads go through
 * /bice-download/?lesson=X&id=Y&t=TOKEN with the same signed-token +
 * enrolment discipline as video playback. Notes stay downloadable for
 * legitimate students while videos remain stream-only.
 *
 * @package bice-core
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

class BICE_Resource_Guard {

        /**
         * Resource manifest of a lesson.
         *
         * @param int $lesson_id Lesson id.
         * @return array[] Each: {id,label,file}
         */
        public static function lesson_resources( $lesson_id ) {
                $raw = get_post_meta( (int) $lesson_id, '_bice_resources', true );
                if ( ! $raw ) {
                        return array();
                }
                $list = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );
                if ( ! is_array( $list ) ) {
                        return array();
                }

                $out = array();
                foreach ( $list as $item ) {
                        if ( ! is_array( $item ) ) {
                                continue;
                        }
                        $id   = (string) ( $item['id'] ?? '' );
                        $file = (string) ( $item['file'] ?? '' );
                        if ( ! preg_match( '/^[A-Za-z0-9_-]{1,64}$/', $id ) ) {
                                continue;
                        }
                        if ( ! preg_match( '/^[A-Za-z0-9][A-Za-z0-9._-]{0,127}$/', $file ) || false !== strpos( $file, '..' ) ) {
                                continue;
                        }
                        $out[] = array(
                                'id'    => $id,
                                'label' => sanitize_text_field( (string) ( $item['label'] ?? $file ) ),
                                'file'  => $file,
                        );
                }

                return $out;
        }

        /**
         * Resolve a resource id to its local file path.
         *
         * @param int    $lesson_id Lesson id.
         * @param string $res_id    Resource id.
         * @return array|false {path,file,label}
         */
        public static function resolve( $lesson_id, $res_id ) {
                foreach ( self::lesson_resources( $lesson_id ) as $item ) {
                        if ( hash_equals( $item['id'], (string) $res_id ) ) {
                                $path = bice_secure_media_dir() . '/resources/' . $item['file'];
                                if ( is_file( $path ) && is_readable( $path ) ) {
                                        return array(
                                                'path'  => $path,
                                                'file'  => $item['file'],
                                                'label' => $item['label'],
                                        );
                                }
                                return false;
                        }
                }
                return false;
        }

        /**
         * Signed download URL for a resource.
         *
         * @param int      $lesson_id Lesson owning the resource.
         * @param string   $res_id    Resource id.
         * @param int|null $user_id   User (defaults to current).
         * @param int      $ttl       Token lifetime seconds.
         * @return string|false
         */
        public static function download_url( $lesson_id, $res_id, $user_id = null, $ttl = 900 ) {
                $lesson_id = (int) $lesson_id;
                $user_id   = null === $user_id ? get_current_user_id() : (int) $user_id;

                if ( ! $lesson_id || ! $user_id || ! self::resolve( $lesson_id, $res_id ) ) {
                        return false;
                }

                if ( ! bice_user_can_access_content( $lesson_id, $user_id ) ) {
                        return false;
                }

                // Tokens bind BOTH the lesson and the resource id (scope "download".
                $token = bice_sign_token( 'download:' . $res_id, $lesson_id, $user_id, $ttl );

                return add_query_arg(
                        array(
                                'lesson' => $lesson_id,
                                'id'     => $res_id,
                                't'      => rawurlencode( $token ),
                        ),
                        home_url( '/bice-download/' )
                );
        }

        /**
         * Endpoint handler for /bice-download/.
         */
        public static function handle_download_request() {
                nocache_headers();
                // The endpoint URL matches no real post, so WordPress's main query has
                // already sent a 404 status — reset it for successful downloads.
                status_header( 200 );

                $lesson_id = isset( $_GET['lesson'] ) ? (int) $_GET['lesson'] : 0;
                $res_id    = isset( $_GET['id'] ) ? (string) wp_unslash( $_GET['id'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $token     = isset( $_GET['t'] ) ? (string) wp_unslash( $_GET['t'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

                $user_id = get_current_user_id();
                if ( ! $user_id ) {
                        status_header( 401 );
                        exit( 'Authentication required.' );
                }

                if ( ! bice_rate_limit_allow( 'download', 'u' . $user_id, 60, 60 ) ) {
                        status_header( 429 );
                        exit( 'Too many requests.' );
                }

                if ( ! preg_match( '/^[A-Za-z0-9_-]{1,64}$/', $res_id ) ) {
                        status_header( 403 );
                        exit( 'Invalid resource id.' );
                }

                $check = bice_verify_token( 'download:' . $res_id, $lesson_id, $token, $user_id );
                if ( ! $check['ok'] ) {
                        status_header( 403 );
                        exit( 'Invalid download token (' . $check['reason'] . ').' );
                }

                $course_id = 0;
                if ( ! bice_user_can_access_content( $lesson_id, $user_id, $course_id ) ) {
                        status_header( 403 );
                        exit( 'You are not enrolled in this course.' );
                }

                $res = self::resolve( $lesson_id, $res_id );
                if ( ! $res ) {
                        status_header( 404 );
                        exit( 'Resource not found.' );
                }

                $mime = wp_check_filetype( $res['file'] );
                $type = $mime['type'] ?? 'application/octet-stream';

                header( 'Content-Type: ' . $type );
                header( 'X-Content-Type-Options: nosniff' );
                header( 'Cache-Control: private, no-store, must-revalidate' );
                header( 'X-Robots-Tag: noindex, nofollow' );
                header( 'Content-Disposition: attachment; filename="' . basename( $res['file'] ) . '"' );
                header( 'Content-Length: ' . filesize( $res['path'] ) );

                if ( ob_get_level() ) {
                        ob_end_clean();
                }
                readfile( $res['path'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
                exit;
        }

        /**
         * Render the downloads box appended to lesson content.
         *
         * @param int $lesson_id Lesson id.
         * @return string HTML (empty when no resources).
         */
        public static function lesson_resources_html( $lesson_id ) {
                $resources = self::lesson_resources( $lesson_id );
                if ( ! $resources ) {
                        return '';
                }

                $user_id = get_current_user_id();
                if ( ! $user_id || ! bice_user_can_access_content( $lesson_id, $user_id ) ) {
                        return '';
                }

                $rows = '';
                foreach ( $resources as $res ) {
                        $url  = self::download_url( $lesson_id, $res['id'], $user_id );
                        $name = $res['label'];
                        $rows .= $url
                                ? '<li><a class="bice-resource__link" href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a></li>'
                                : '<li><span class="bice-resource__link bice-resource__link--missing">' . esc_html( $name ) . '</span></li>';
                }

                if ( ! $rows ) {
                        return '';
                }

                return '<div class="bice-resources"><h4 class="bice-resources__title">' . esc_html__( 'Lesson downloads', 'bice-core' ) . '</h4><ul class="bice-resources__list">' . $rows . '</ul><p class="bice-resources__note">' . esc_html__( 'Study materials for enrolled students.', 'bice-core' ) . '</p></div>';
        }
}
