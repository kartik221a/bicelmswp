<?php
/**
 * Protected video streaming system.
 *
 * Architecture:
 *  - Video files live in wp-content/bice-secure-media/videos (no public URL,
 *    .htaccess deny-all, outside uploads).
 *  - Lessons reference a video by secure id (options registry + post meta
 *    `_bice_video_id` on the lesson).
 *  - Playback goes through a dedicated endpoint (/bice-stream/) which verifies:
 *      1. a short-lived HMAC token bound to (user, lesson, expiry),
 *      2. a logged-in WordPress session matching the token user,
 *      3. Tutor LMS enrolment in the lesson's course,
 *      4. optional same-site Referer.
 *    Only then is the file streamed with HTTP Range support (seeking works).
 *  - Tokens are minted server-side when the lesson page renders. Tokens are
 *    useless without the logged-in session cookie, so URL sharing does not
 *    grant access.
 *  - The custom player (assets/js/bice-player.js) has no download affordances
 *    and reports playback position for resume-where-you-left-off.
 *
 * Honest limitation (documented in docs/SECURITY-MODEL.md): any video a browser
 * can play can technically be screen-recorded. This design prevents anonymous
 * hotlinking, URL sharing, and direct file access - the realistic threats on
 * shared hosting - and adds a per-student watermark to discourage recording.
 *
 * @package BICE_LMS_Core
 */

defined( 'ABSPATH' ) || exit;

class BICE_Video_Guard {

        public static function init(): void {
                add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
                add_action( 'admin_menu', array( __CLASS__, 'admin_page' ) );
                add_action( 'admin_post_bice_upload_video', array( __CLASS__, 'handle_upload' ) );
                add_action( 'admin_post_bice_delete_video', array( __CLASS__, 'handle_delete' ) );

                // Lesson editor: choose an uploaded secure video for this lesson.
                add_action( 'add_meta_boxes', array( __CLASS__, 'lesson_metabox' ) );
                add_action( 'save_post', array( __CLASS__, 'save_lesson_meta' ), 10, 2 );

                // Front-end assets for the custom player.
                add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_player' ) );

                // Replace Tutor's default lesson player with the protected player
                // whenever the lesson uses a secure video.
                add_filter( 'tutor_single_lesson_video', array( __CLASS__, 'filter_lesson_video' ), 5 );

                /**
                 * Streaming uses a dedicated rewrite endpoint (not REST): browsers'
                 * <video> tags cannot send REST nonces, and cookie-authenticated REST
                 * requests without a nonce are treated as anonymous by core. Plain
                 * template_redirect endpoints use normal page-load cookie auth.
                 */
                add_action( 'init', array( __CLASS__, 'add_rewrites' ) );
                add_filter( 'query_vars', array( __CLASS__, 'register_query_var' ) );
                add_action( 'template_redirect', array( __CLASS__, 'maybe_handle_request' ) );

                // Hide the media library entries pointing at secure files.
                add_action( 'parse_query', array( __CLASS__, 'hide_secure_attachments' ) );
        }

        /**
         * Register /bice-stream/ and /bice-download/ endpoints.
         */
        public static function add_rewrites(): void {
                add_rewrite_rule( '^bice-stream/?$', 'index.php?bice_action=stream', 'top' );
                add_rewrite_rule( '^bice-download/?$', 'index.php?bice_action=download', 'top' );
        }

        public static function register_query_var( array $vars ): array {
                $vars[] = 'bice_action';
                return $vars;
        }

        /**
         * Dispatch secure endpoints during template_redirect (full WP loaded,
         * normal cookie authentication).
         */
        public static function maybe_handle_request(): void {
                $action = get_query_var( 'bice_action' );
                if ( 'stream' === $action ) {
                        self::handle_stream_request();
                } elseif ( 'download' === $action && class_exists( 'BICE_Resources' ) ) {
                        BICE_Resources::handle_download_request();
                }
        }

        /* ---------------------------------------------------------------------
         * Secure endpoints (non-REST, cookie auth)
         * ------------------------------------------------------------------- */

        /**
         * Full permission gate for streaming, shared by the rewrite endpoint.
         *
         * @return array{ok:bool,lesson:int,reason:string,code:int}
         */
        public static function gate_stream_request(): array {
                $lesson = isset( $_GET['lesson'] ) ? absint( $_GET['lesson'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $token  = isset( $_GET['t'] ) ? sanitize_text_field( wp_unslash( $_GET['t'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

                if ( ! $lesson || ! $token ) {
                        return array( 'ok' => false, 'lesson' => $lesson, 'reason' => 'missing_parameters', 'code' => 400 );
                }

                if ( ! is_user_logged_in() ) {
                        return array( 'ok' => false, 'lesson' => $lesson, 'reason' => 'not_logged_in', 'code' => 401 );
                }

                // Same-site referer (blocks direct hotlinking from other sites).
                $referer = wp_get_referer();
                if ( $referer && ! str_starts_with( $referer, home_url() ) ) {
                        return array( 'ok' => false, 'lesson' => $lesson, 'reason' => 'bad_referer', 'code' => 403 );
                }

                $verified = bice_verify_token( 'stream', $lesson, $token );
                if ( ! $verified['ok'] ) {
                        return array( 'ok' => false, 'lesson' => $lesson, 'reason' => 'bad_token:' . $verified['reason'], 'code' => 403 );
                }

                $user_id = get_current_user_id();
                if ( $verified['user_id'] !== $user_id ) {
                        return array( 'ok' => false, 'lesson' => $lesson, 'reason' => 'token_user_mismatch', 'code' => 403 );
                }

                if ( ! bice_user_can_access_content( $lesson, $user_id ) ) {
                        return array( 'ok' => false, 'lesson' => $lesson, 'reason' => 'not_enrolled', 'code' => 403 );
                }

                return array( 'ok' => true, 'lesson' => $lesson, 'reason' => '', 'code' => 200 );
        }

        /**
         * Rewrite-endpoint stream handler.
         */
        public static function handle_stream_request(): void {
                $gate = self::gate_stream_request();

                if ( ! $gate['ok'] ) {
                        status_header( $gate['code'] );
                        header( 'Content-Type: application/json' );
                        echo wp_json_encode( array( 'ok' => false, 'error' => $gate['reason'] ) );
                        exit;
                }

                $lesson = $gate['lesson'];
                $vid    = (string) get_post_meta( $lesson, '_bice_video_id', true );
                $videos = self::videos();

                if ( ! $vid || ! isset( $videos[ $vid ] ) ) {
                        status_header( 404 );
                        echo wp_json_encode( array( 'ok' => false, 'error' => 'no_video' ) );
                        exit;
                }

                $path = $videos[ $vid ]['file'];
                if ( ! self::is_safe_path( $path ) ) {
                        status_header( 400 );
                        exit;
                }

                // Log a view once per hour per user+lesson (cheap analytics).
                $key = 'bice_view_' . get_current_user_id() . '_' . $lesson;
                if ( ! get_transient( $key ) ) {
                        set_transient( $key, 1, HOUR_IN_SECONDS );
                        bice_log_payment( array( 'event' => 'video_view', 'user_id' => get_current_user_id(), 'note' => 'lesson:' . $lesson ) );
                }

                self::serve_file_with_range( $path, 'video/' . ( 'webm' === pathinfo( $path, PATHINFO_EXTENSION ) ? 'webm' : 'mp4' ) );
                exit;
        }

        /**
         * Swap the protected player into the Tutor lesson view.
         *
         * @param string $html Default Tutor player HTML.
         * @return string
         */
        public static function filter_lesson_video( $html ): string {
                $lesson_id = (int) get_the_ID();
                if ( ! $lesson_id || 'lesson' !== get_post_type( $lesson_id ) ) {
                        // Tutor 4 learning-area context: the global holds the content id.
                        global $tutor_current_content_id;
                        $lesson_id = (int) ( $tutor_current_content_id ?? 0 );
                }
                if ( ! $lesson_id || 'lesson' !== get_post_type( $lesson_id ) ) {
                        return (string) $html;
                }
                if ( ! get_post_meta( $lesson_id, '_bice_video_id', true ) ) {
                        return (string) $html; // Lesson uses Tutor's own public video source.
                }

                ob_start();
                self::render_player( $lesson_id );
                return (string) ob_get_clean();
        }

        /* ---------------------------------------------------------------------
         * Video registry
         * ------------------------------------------------------------------- */

        /**
         * All secure videos: id => {file, size, name, uploaded}.
         *
         * @return array
         */
        public static function videos(): array {
                $registry = get_option( 'bice_video_registry', array() );
                // Drop entries whose file disappeared (deleted via FTP etc.).
                foreach ( $registry as $id => $info ) {
                        if ( empty( $info['file'] ) || ! file_exists( $info['file'] ) ) {
                                unset( $registry[ $id ] );
                        }
                }
                return $registry;
        }

        public static function save_registry( array $registry ): void {
                update_option( 'bice_video_registry', $registry, false );
        }

        /**
         * Next registry id (v1, v2, ...).
         */
        private static function next_id( array $registry ): string {
                $n = 1;
                while ( isset( $registry[ 'v' . $n ] ) ) {
                        $n++;
                }
                return 'v' . $n;
        }

        /**
         * Validate that a resolved path is inside the secure video directory.
         */
        private static function is_safe_path( string $path ): bool {
                $real      = realpath( $path );
                $base_real = realpath( BICE_SECURE_VIDEO_DIR );
                return $real && $base_real && 0 === strpos( $real, $base_real . DIRECTORY_SEPARATOR );
        }

        /* ---------------------------------------------------------------------
         * Admin: upload / list / delete + lesson metabox
         * ------------------------------------------------------------------- */

        public static function admin_page(): void {
                add_menu_page(
                        __( 'BICE Platform', 'bice-lms-core' ),
                        __( 'BICE Platform', 'bice-lms-core' ),
                        'manage_options',
                        'bice-platform',
                        array( __CLASS__, 'render_admin_page' ),
                        'dashicons-shield-alt',
                        3
                );
        }

        public static function render_admin_page(): void {
                if ( ! current_user_can( 'manage_options' ) ) {
                        wp_die( esc_html__( 'Insufficient permissions.', 'bice-lms-core' ) );
                }
                $videos = self::videos();
                ?>
                <div class="wrap">
                        <h1>BICE Platform &mdash; Secure Videos</h1>
                        <p>Uploaded videos are stored outside the public uploads folder and can only be streamed to enrolled students through the protected endpoint.</p>

                        <h2>Upload a video</h2>
                        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" style="margin:16px 0;padding:16px;background:#fff;border:1px solid #ccd0d4;max-width:640px;">
                                <?php wp_nonce_field( 'bice_upload_video' ); ?>
                                <input type="hidden" name="action" value="bice_upload_video" />
                                <p>
                                        <input type="file" name="bice_video" accept="video/mp4,video/webm" required />
                                </p>
                                <p>
                                        <label>Display name (optional)<br />
                                        <input type="text" name="bice_video_name" style="width:100%;" placeholder="Module 1 - Getting Started.mp4" /></label>
                                </p>
                                <?php submit_button( 'Upload to secure storage', 'primary', 'submit', false ); ?>
                                <p class="description">Server upload limits apply (typically 128&ndash;256&nbsp;MB). For larger videos, upload via FTP/SFTP into <code>wp-content/bice-secure-media/videos/</code> and refresh this page &mdash; files placed there manually are detected automatically.</p>
                        </form>

                        <h2>Videos (<?php echo esc_html( count( $videos ) ); ?>)</h2>
                        <table class="widefat striped" style="max-width:860px;">
                                <thead><tr><th>ID</th><th>Name</th><th>Size</th><th>Uploaded</th><th>Actions</th></tr></thead>
                                <tbody>
                                <?php if ( empty( $videos ) ) : ?>
                                        <tr><td colspan="5">No videos yet. Upload one above or drop files into the secure folder via FTP.</td></tr>
                                <?php else : ?>
                                        <?php foreach ( $videos as $id => $info ) : ?>
                                                <tr>
                                                        <td><code><?php echo esc_html( $id ); ?></code></td>
                                                        <td><?php echo esc_html( $info['name'] ); ?></td>
                                                        <td><?php echo esc_html( size_format( (int) $info['size'] ) ); ?></td>
                                                        <td><?php echo esc_html( $info['uploaded'] ); ?></td>
                                                        <td>
                                                                <a class="button button-small button-link-delete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=bice_delete_video&vid=' . $id ), 'bice_delete_video_' . $id ) ); ?>" onclick="return confirm('Delete this video permanently?');">Delete</a>
                                                        </td>
                                                </tr>
                                        <?php endforeach; ?>
                                <?php endif; ?>
                                </tbody>
                        </table>
                </div>
                <?php
        }

        public static function handle_upload(): void {
                if ( ! current_user_can( 'manage_options' ) ) {
                        wp_die( esc_html__( 'Insufficient permissions.', 'bice-lms-core' ) );
                }
                check_admin_referer( 'bice_upload_video' );

                if ( empty( $_FILES['bice_video'] ) || ! is_array( $_FILES['bice_video'] ) ) {
                        wp_safe_redirect( add_query_arg( 'bice_msg', 'err', admin_url( 'admin.php?page=bice-platform' ) ) );
                        exit;
                }

                $file = $_FILES['bice_video']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

                // Verify it really is a video by inspecting the content, not the name.
                $check = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], array( 'mp4' => 'video/mp4', 'webm' => 'video/webm' ) );
                $ext   = strtolower( $check['ext'] ?? '' );
                if ( ! in_array( $ext, array( 'mp4', 'webm' ), true ) ) {
                        wp_die( esc_html__( 'Only MP4 and WebM files are accepted.', 'bice-lms-core' ) );
                }

                $registry = self::videos();
                $id       = self::next_id( $registry );

                $safe_name = sanitize_file_name( $file['name'] );
                $dest      = BICE_SECURE_VIDEO_DIR . '/' . $id . '.' . $ext;

                // phpcs:ignore WordPress.PHP.NoSilencedErrors
                if ( ! @move_uploaded_file( $file['tmp_name'], $dest ) ) {
                        wp_die( esc_html__( 'Could not move the uploaded file into secure storage.', 'bice-lms-core' ) );
                }
                chmod( $dest, 0640 );

                $display = ! empty( $_POST['bice_video_name'] )
                        ? sanitize_text_field( wp_unslash( $_POST['bice_video_name'] ) )
                        : $safe_name;

                $registry[ $id ] = array(
                        'file'     => $dest,
                        'name'     => $display,
                        'size'     => filesize( $dest ),
                        'ext'      => $ext,
                        'uploaded' => current_time( 'mysql' ),
                );
                self::save_registry( $registry );

                wp_safe_redirect( add_query_arg( 'bice_msg', 'uploaded', admin_url( 'admin.php?page=bice-platform' ) ) );
                exit;
        }

        public static function handle_delete(): void {
                if ( ! current_user_can( 'manage_options' ) ) {
                        wp_die( esc_html__( 'Insufficient permissions.', 'bice-lms-core' ) );
                }
                $vid = isset( $_GET['vid'] ) ? sanitize_key( wp_unslash( $_GET['vid'] ) ) : '';
                check_admin_referer( 'bice_delete_video_' . $vid );

                $registry = self::videos();
                if ( isset( $registry[ $vid ] ) ) {
                        // Detach from lessons first.
                        global $wpdb;
                        $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->postmeta} WHERE meta_key = '_bice_video_id' AND meta_value = %s", $vid ) );
                        if ( self::is_safe_path( $registry[ $vid ]['file'] ) ) {
                                wp_delete_file( $registry[ $vid ]['file'] );
                        }
                        unset( $registry[ $vid ] );
                        self::save_registry( $registry );
                }

                wp_safe_redirect( admin_url( 'admin.php?page=bice-platform' ) );
                exit;
        }

        /**
         * Metabox on lessons: pick a secure video.
         */
        public static function lesson_metabox(): void {
                if ( function_exists( 'tutor_utils' ) && post_type_exists( 'lesson' ) ) {
                        add_meta_box( 'bice_lesson_video', __( 'BICE Secure Video', 'bice-lms-core' ), array( __CLASS__, 'render_lesson_metabox' ), 'lesson', 'side' );
                }
        }

        public static function render_lesson_metabox( $post ): void {
                wp_nonce_field( 'bice_lesson_video_save', 'bice_lesson_video_nonce' );
                $current  = (string) get_post_meta( $post->ID, '_bice_video_id', true );
                $videos   = self::videos();
                ?>
                <p><label><strong><?php esc_html_e( 'Video for this lesson', 'bice-lms-core' ); ?></strong></label></p>
                <select name="bice_video_id" style="width:100%;">
                        <option value=""><?php esc_html_e( '&mdash; none &mdash;', 'bice-lms-core' ); ?></option>
                        <?php foreach ( $videos as $id => $info ) : ?>
                                <option value="<?php echo esc_attr( $id ); ?>" <?php selected( $current, $id ); ?>>
                                        <?php echo esc_html( $id . ' — ' . $info['name'] ); ?>
                                </option>
                        <?php endforeach; ?>
                </select>
                <p class="description"><?php esc_html_e( 'Upload videos under BICE Platform in the admin menu. Students stream through the protected endpoint; the file URL is never exposed.', 'bice-lms-core' ); ?></p>
                <?php
        }

        public static function save_lesson_meta( int $post_id, $post ): void {
                if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
                        return;
                }
                if ( ! isset( $_POST['bice_lesson_video_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bice_lesson_video_nonce'] ) ), 'bice_lesson_video_save' ) ) {
                        return;
                }
                if ( ! current_user_can( 'edit_post', $post_id ) ) {
                        return;
                }
                if ( empty( $_POST['bice_video_id'] ) ) {
                        delete_post_meta( $post_id, '_bice_video_id' );
                        return;
                }
                $vid = sanitize_key( wp_unslash( $_POST['bice_video_id'] ) );
                $videos = self::videos();
                if ( isset( $videos[ $vid ] ) ) {
                        update_post_meta( $post_id, '_bice_video_id', $vid );
                }
        }

        /* ---------------------------------------------------------------------
         * REST: stream + progress
         * ------------------------------------------------------------------- */

        public static function register_routes(): void {
                register_rest_route( 'bice/v1', '/progress', array(
                        'methods'             => 'POST',
                        'callback'            => array( __CLASS__, 'rest_progress' ),
                        'permission_callback' => 'is_user_logged_in',
                        'args'                => array(
                                'lesson_id' => array( 'required' => true, 'validate_callback' => function ( $p ) { return is_numeric( $p ); } ),
                                'position'  => array( 'required' => true, 'validate_callback' => function ( $p ) { return is_numeric( $p ); } ),
                                'duration'  => array( 'required' => false, 'validate_callback' => function ( $p ) { return is_numeric( $p ); } ),
                        ),
                ) );
        }

        /**
         * HTTP Range-aware file streaming (needed for seeking and mobile playback).
         */
        public static function serve_file_with_range( string $path, string $mime, string $disposition = 'inline' ): void {
                $size = filesize( $path );
                if ( false === $size ) {
                        status_header( 404 );
                        exit;
                }

                $fh = fopen( $path, 'rb' );
                if ( ! $fh ) {
                        status_header( 500 );
                        exit;
                }

                // Where does the client want to start?
                $start = 0;
                $end   = $size - 1;
                $is_range = false;

                // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $range_header = isset( $_SERVER['HTTP_RANGE'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_RANGE'] ) ) : '';
                if ( preg_match( '/bytes=(\d*)-(\d*)/', $range_header, $m ) ) {
                        $is_range = true;
                        if ( '' !== $m[1] ) {
                                $start = (int) $m[1];
                        }
                        if ( '' !== $m[2] ) {
                                $end = (int) $m[2];
                        }
                        if ( '' === $m[1] && '' !== $m[2] ) {
                                // suffix range: last N bytes
                                $end   = $size - 1;
                                $start = max( 0, $size - (int) $m[2] );
                        }
                        if ( $start > $end || $start >= $size ) {
                                fclose( $fh );
                                status_header( 416 );
                                header( 'Content-Range: bytes */' . $size );
                                exit;
                        }
                }

                header( 'Content-Type: ' . $mime );
                header( 'Accept-Ranges: bytes' );
                header( 'Cache-Control: private, max-age=0, no-store' );
                header( 'X-Content-Type-Options: nosniff' );
                header( 'Content-Disposition: ' . ( 'attachment' === $disposition ? 'attachment' : 'inline' ) );
                header_remove( 'X-Pingback' );

                if ( $is_range ) {
                        status_header( 206 );
                        header( 'Content-Range: bytes ' . $start . '-' . $end . '/' . $size );
                        $length = $end - $start + 1;
                } else {
                        status_header( 200 );
                        $length = $size;
                }
                header( 'Content-Length: ' . $length );

                fseek( $fh, $start );
                $chunk = 2 * 1024 * 1024; // 2 MB
                $remaining = $length;

                while ( ! feof( $fh ) && $remaining > 0 && ! connection_aborted() ) {
                        $read   = ( $remaining > $chunk ) ? $chunk : $remaining;
                        // phpcs:ignore WordPress.WP.AlternativeFunctions
                        echo fread( $fh, $read ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fread
                        flush();
                        $remaining -= $read;
                }
                fclose( $fh );
        }

        /**
         * Playback progress (resume position).
         */
        public static function rest_progress( WP_REST_Request $request ) {
                if ( ! bice_rate_limit( 'progress_' . get_current_user_id(), 120, 60 ) ) {
                        return new WP_Error( 'bice_rate_limited', __( 'Slow down.', 'bice-lms-core' ), array( 'status' => 429 ) );
                }

                $lesson_id = absint( $request->get_param( 'lesson_id' ) );
                $position  = (float) $request->get_param( 'position' );
                $duration  = (float) $request->get_param( 'duration' );

                if ( ! $lesson_id || ! bice_user_can_access_content( $lesson_id ) ) {
                        return new WP_Error( 'bice_forbidden', __( 'No access to this lesson.', 'bice-lms-core' ), array( 'status' => 403 ) );
                }

                $progress = (array) get_user_meta( get_current_user_id(), 'bice_watch_progress', true );
                $progress[ $lesson_id ] = array(
                        'position' => round( $position, 1 ),
                        'duration' => round( $duration, 1 ),
                        'updated'  => time(),
                );
                update_user_meta( get_current_user_id(), 'bice_watch_progress', $progress );

                return rest_ensure_response( array( 'ok' => true ) );
        }

        /* ---------------------------------------------------------------------
         * Front-end
         * ------------------------------------------------------------------- */

        public static function enqueue_player(): void {
                wp_enqueue_script( 'bice-player', BICE_CORE_URL . 'assets/js/bice-player.js', array(), BICE_CORE_VERSION, true );
                wp_enqueue_style( 'bice-player', BICE_CORE_URL . 'assets/css/bice-player.css', array(), BICE_CORE_VERSION );
                wp_localize_script( 'bice-player', 'BICE_PLAYER', array(
                        'restProgress' => esc_url_raw( rest_url( 'bice/v1/progress' ) ),
                        'nonce'        => wp_create_nonce( 'wp_rest' ),
                        'logged_in'    => is_user_logged_in(),
                ) );
        }

        /**
         * Signed playback URL for a lesson (called from templates).
         *
         * @param int      $lesson_id Lesson id.
         * @param int|null $user_id   User id (default current).
         * @return string|'' URL or empty when no access / no video.
         */
        public static function playback_url( int $lesson_id, ?int $user_id = null ): string {
                $user_id = $user_id ?: get_current_user_id();
                if ( ! $user_id || ! bice_user_can_access_content( $lesson_id, $user_id ) ) {
                        return '';
                }
                if ( ! get_post_meta( $lesson_id, '_bice_video_id', true ) ) {
                        return '';
                }
                $token = bice_sign_token( 'stream', $lesson_id, $user_id, 600 );
                return add_query_arg(
                        array( 'lesson' => $lesson_id, 't' => $token ),
                        home_url( '/bice-stream/' )
                );
        }

        /**
         * Render the protected player for a lesson (used by the lesson template).
         *
         * @param int $lesson_id Lesson id.
         */
        public static function render_player( int $lesson_id ): void {
                $url = self::playback_url( $lesson_id );
                if ( ! $url ) {
                        echo '<div class="bice-player-locked"><p>' . esc_html__( 'This lesson video is available after enrolment.', 'bice-lms-core' ) . '</p></div>';
                        return;
                }

                $user      = wp_get_current_user();
                $watermark = $user->display_name;
                $email     = $user->user_email;
                if ( $email ) {
                        $parts     = explode( '@', $email );
                        $masked    = strlen( $parts[0] ) > 2 ? substr( $parts[0], 0, 2 ) . str_repeat( '*', max( 3, strlen( $parts[0] ) - 2 ) ) : $parts[0];
                        $watermark = $user->display_name . ' · ' . $masked . '@' . ( $parts[1] ?? '' );
                }
                ?>
                <div class="bice-player" data-lesson="<?php echo esc_attr( $lesson_id ); ?>" id="bice-player-<?php echo esc_attr( $lesson_id ); ?>">
                        <video preload="metadata"
                                playsinline
                                disablepictureinpicture
                                controlslist="nodownload noplaybackrate noremoteplayback"
                                oncontextmenu="return false;">
                                <source src="<?php echo esc_url( $url ); ?>" type="video/mp4" />
                                <?php esc_html_e( 'Your browser does not support HTML5 video.', 'bice-lms-core' ); ?>
                        </video>
                        <div class="bice-player__watermark"><?php echo esc_html( $watermark ); ?></div>
                        <div class="bice-player__controls">
                                <button type="button" class="bice-player__btn" data-player-action="play" aria-label="Play/Pause">&#9654;</button>
                                <div class="bice-player__progress" data-player-action="seek" aria-label="Seek bar"><div class="bice-player__progress-fill"></div></div>
                                <span class="bice-player__time"><span data-player-time-current>0:00</span> / <span data-player-time-total>0:00</span></span>
                                <button type="button" class="bice-player__btn" data-player-action="mute" aria-label="Mute">&#128263;</button>
                                <button type="button" class="bice-player__btn" data-player-action="fullscreen" aria-label="Fullscreen">&#x26F6;</button>
                        </div>
                </div>
                <?php
        }

        /**
         * Keep secure files out of the media library / attachment queries.
         */
        public static function hide_secure_attachments( $query ) {
                if ( is_admin() && $query->is_admin ) {
                        return;
                }
                // Attachments never point at secure dir (we do not register them), but
                // as defense-in-depth, block queries for the registry post meta.
                if ( isset( $query->query_vars['meta_key'] ) && 'bice_video_registry' === $query->query_vars['meta_key'] ) {
                        $query->set( 'post__in', array( 0 ) );
                }
        }
}
