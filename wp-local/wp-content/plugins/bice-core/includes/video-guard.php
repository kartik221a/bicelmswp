<?php
/**
 * BICE Core — protected video streaming.
 *
 * Files live in wp-content/bice-secure-media/videos (deny-all at the web
 * server layer). The ONLY delivery path is /bice-stream/?lesson=X&t=TOKEN
 * which enforces, in order: authenticated session (401), valid unexpired
 * signature bound to the session user and lesson (403), verified enrolment in
 * the owning course (403), and a per-user rate limit (429). The endpoint
 * supports HTTP Range requests so real seeking works, never exposes the file
 * path, and sends no-store cache headers.
 *
 * @package bice-core
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

class BICE_Video_Guard {

        /**
         * Mint a playback URL for a lesson.
         *
         * @param int      $lesson_id Lesson post id.
         * @param int|null $user_id   User (defaults to current user).
         * @param int      $ttl       Token lifetime in seconds.
         * @return string|false URL or false when the user cannot access it.
         */
        public static function playback_url( $lesson_id, $user_id = null, $ttl = 600 ) {
                $lesson_id = (int) $lesson_id;
                $user_id   = null === $user_id ? get_current_user_id() : (int) $user_id;

                if ( ! $lesson_id || ! $user_id ) {
                        return false;
                }

                if ( ! self::lesson_video_path( $lesson_id ) ) {
                        return false;
                }

                // Minting is not the security boundary — the stream endpoint re-checks
                // session + signature + enrolment — but stay disciplined: mint only
                // when the target user actually has access, and the caller is either
                // the target, an administrator, or the CLI.
                if ( ! bice_user_can_access_content( $lesson_id, $user_id ) ) {
                        return false;
                }

                $is_target     = $user_id === get_current_user_id();
                $trusted_tools = defined( 'WP_CLI' ) && WP_CLI;
                $is_admin      = user_can( get_current_user_id(), 'manage_options' );

                if ( ! ( $is_target || $trusted_tools || $is_admin ) ) {
                        return false;
                }

                $token = bice_sign_token( 'stream', $lesson_id, $user_id, $ttl );

                return add_query_arg(
                        array(
                                'lesson' => $lesson_id,
                                't'      => rawurlencode( $token ),
                        ),
                        home_url( '/bice-stream/' )
                );
        }

        /**
         * Resolve the local file for a lesson's protected video.
         *
         * @param int $lesson_id Lesson id.
         * @return string|false Absolute path or false.
         */
        public static function lesson_video_path( $lesson_id ) {
                $vid = get_post_meta( (int) $lesson_id, '_bice_video_id', true );
                if ( ! is_string( $vid ) || ! preg_match( '/^[A-Za-z0-9_-]{1,64}$/', $vid ) ) {
                        return false;
                }

                $dir = bice_secure_media_dir() . '/videos';

                foreach ( array( $vid . '.mp4', $vid . '.webm', $vid ) as $candidate ) {
                        $path = $dir . '/' . $candidate;
                        if ( is_file( $path ) && is_readable( $path ) ) {
                                return $path;
                        }
                }

                return false;
        }

        /**
         * Endpoint handler for /bice-stream/.
         */
        public static function handle_stream_request() {
                nocache_headers();

                $lesson_id = isset( $_GET['lesson'] ) ? (int) $_GET['lesson'] : 0;
                $token     = isset( $_GET['t'] ) ? (string) wp_unslash( $_GET['t'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

                $user_id = get_current_user_id();
                if ( ! $user_id ) {
                        self::fail( 401, 'Authentication required.' );
                }

                if ( ! bice_rate_limit_allow( 'stream', 'u' . $user_id, 240, 60 ) ) {
                        self::fail( 429, 'Too many requests.' );
                }

                $check = bice_verify_token( 'stream', $lesson_id, $token, $user_id );
                if ( ! $check['ok'] ) {
                        self::fail( 403, 'Invalid playback token (' . $check['reason'] . ').' );
                }

                $course_id = 0;
                if ( ! bice_user_can_access_content( $lesson_id, $user_id, $course_id ) ) {
                        BICE_Enrolment::log( array(
                                'event'    => 'stream_denied_no_access',
                                'user_id'  => $user_id,
                                'verified' => 0,
                                'note'     => 'lesson:' . $lesson_id . ($course_id ? ' course:' . $course_id : ''),
                        ) );
                        self::fail( 403, 'You are not enrolled in this course.' );
                }

                $path = self::lesson_video_path( $lesson_id );
                if ( ! $path ) {
                        self::fail( 404, 'Video not found.' );
                }

                self::send_file( $path, $lesson_id );
        }

        /**
         * Stream a local file with HTTP Range support (206) and hard cache rules.
         *
         * @param string $path      Absolute file path.
         * @param int    $lesson_id Lesson id (for the inline filename only).
         */
        protected static function send_file( $path, $lesson_id ) {
                $size = (int) filesize( $path );
                $mime = 'video/mp4';
                if ( substr( $path, -5 ) === '.webm' ) {
                        $mime = 'video/webm';
                }

                header( 'Content-Type: ' . $mime );
                header( 'Accept-Ranges: bytes' );
                header( 'X-Content-Type-Options: nosniff' );
                header( 'Cache-Control: private, no-store, must-revalidate' );
                header( 'X-Robots-Tag: noindex, nofollow' );
                header( 'Content-Disposition: inline; filename="bice-lesson-' . (int) $lesson_id . '.mp4"' );
                header_remove( 'Set-Cookie' ); // Playback is not a browsing surface.

                $start = 0;
                $end   = $size - 1;

                if ( isset( $_SERVER['HTTP_RANGE'] ) && preg_match( '/^bytes=(\d*)-(\d*)/i', (string) $_SERVER['HTTP_RANGE'], $m ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                        if ( '' !== $m[1] ) {
                                $start = (int) $m[1];
                        }
                        if ( '' !== $m[2] ) {
                                $end = ( '' === $m[1] ) ? ( $size - (int) $m[2] ) : (int) $m[2];
                        }

                        if ( $start > $end || $start >= $size ) {
                                status_header( 416 );
                                header( 'Content-Range: bytes */' . $size );
                                exit;
                        }

                        $end = min( $end, $size - 1 );
                        status_header( 206 );
                        header( 'Content-Range: bytes ' . $start . '-' . $end . '/' . $size );
                } else {
                        status_header( 200 );
                }

                $length = $end - $start + 1;
                header( 'Content-Length: ' . $length );

                // Clean any buffered output so the file bytes are pristine.
                if ( ob_get_level() ) {
                        ob_end_clean();
                }

                $fh = fopen( $path, 'rb' );
                if ( ! $fh ) {
                        self::fail( 500, 'Cannot open video.' );
                }

                fseek( $fh, $start );
                $chunk = 256 * 1024;
                while ( ! feof( $fh ) && $length > 0 ) {
                        $buffer = fread( $fh, (int) min( $chunk, $length ) );
                        if ( false === $buffer ) {
                                break;
                        }
                        echo $buffer; // phpcs:ignore WordPress.Security.EscapeOutput -- raw file bytes.
                        $length -= strlen( $buffer );
                        flush();
                }
                fclose( $fh );
                exit;
        }

        /**
         * JSON-free plain-text failure response for the streaming endpoint.
         *
         * @param int    $code HTTP status.
         * @param string $msg  Message.
         */
        protected static function fail( $code, $msg ) {
                status_header( $code );
                header( 'Content-Type: text/plain; charset=utf-8' );
                header( 'X-Robots-Tag: noindex, nofollow' );
                exit( esc_html( $msg ) );
        }
}
