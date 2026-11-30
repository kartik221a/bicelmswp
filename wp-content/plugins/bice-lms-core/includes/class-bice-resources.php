<?php
/**
 * Learning resources: PDFs, cheat sheets, practice files.
 *
 * Resources are files in the secure directory (never public URLs). They are
 * attached to courses or individual lessons and served through
 * /bice/v1/resource with enrolment verification + short-lived tokens, so
 * students only ever download materials for courses they purchased.
 *
 * @package BICE_LMS_Core
 */

defined( 'ABSPATH' ) || exit;

class BICE_Resources {

        /** Allowed file types for learning resources. */
        private const ALLOWED_EXT = array(
                'pdf', 'xlsx', 'xls', 'csv', 'docx', 'doc', 'pptx', 'ppt',
                'zip', 'png', 'jpg', 'jpeg', 'txt',
        );

        private const MIMES = array(
                'pdf'  => 'application/pdf',
                'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'xls'  => 'application/vnd.ms-excel',
                'csv'  => 'text/csv',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'doc'  => 'application/msword',
                'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'ppt'  => 'application/vnd.ms-powerpoint',
                'zip'  => 'application/zip',
                'png'  => 'image/png',
                'jpg'  => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'txt'  => 'text/plain',
        );

        public static function init(): void {
                add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
                add_action( 'admin_menu', array( __CLASS__, 'admin_submenu' ) );
                add_action( 'admin_post_bice_upload_resource', array( __CLASS__, 'handle_upload' ) );
                add_action( 'admin_post_bice_delete_resource', array( __CLASS__, 'handle_delete' ) );
                add_action( 'add_meta_boxes', array( __CLASS__, 'course_metabox' ) );
                add_action( 'save_post_courses', array( __CLASS__, 'save_course_meta' ) );
                add_action( 'add_meta_boxes', array( __CLASS__, 'lesson_metabox' ) );
                add_action( 'save_post_lesson', array( __CLASS__, 'save_lesson_meta' ) );
        }

        /* ---------------------------------------------------------------------
         * Registry
         * ------------------------------------------------------------------- */

        public static function resources(): array {
                $registry = get_option( 'bice_resource_registry', array() );
                foreach ( $registry as $id => $info ) {
                        if ( empty( $info['file'] ) || ! file_exists( $info['file'] ) ) {
                                unset( $registry[ $id ] );
                        }
                }
                return $registry;
        }

        public static function save_registry( array $registry ): void {
                update_option( 'bice_resource_registry', $registry, false );
        }

        /**
         * Resources attached to a course (course-level + lesson-level).
         *
         * @param int $course_id Course id.
         * @return array course-level list and lesson-wise map.
         */
        public static function resources_for_course( int $course_id ): array {
                $course_resources = array();
                $lesson_resources = array();

                foreach ( self::resources() as $id => $info ) {
                        if ( (int) ( $info['course_id'] ?? 0 ) === $course_id && empty( $info['lesson_id'] ) ) {
                                $course_resources[ $id ] = $info;
                        }
                }

                // Lessons of this course (module-wise).
                $topics = tutor_utils()->get_topics( $course_id ) ?? array();
                foreach ( $topics as $topic ) {
                        $lessons = tutor_utils()->get_lessons_by_topic( $topic->ID ) ?? array();
                        foreach ( $lessons as $lesson ) {
                                $lesson_items = array();
                                foreach ( self::resources() as $id => $info ) {
                                        if ( (int) ( $info['lesson_id'] ?? 0 ) === (int) $lesson->ID ) {
                                                $lesson_items[ $id ] = $info;
                                        }
                                }
                                if ( $lesson_items ) {
                                        $lesson_resources[ $lesson->ID ] = array(
                                                'lesson'    => $lesson,
                                                'resources' => $lesson_items,
                                        );
                                }
                        }
                }

                return array( 'course' => $course_resources, 'lessons' => $lesson_resources );
        }

        /* ---------------------------------------------------------------------
         * Admin
         * ------------------------------------------------------------------- */

        public static function admin_submenu(): void {
                add_submenu_page(
                        'bice-platform',
                        __( 'Learning Resources', 'bice-lms-core' ),
                        __( 'Learning Resources', 'bice-lms-core' ),
                        'manage_options',
                        'bice-resources',
                        array( __CLASS__, 'render_admin_page' )
                );
        }

        public static function render_admin_page(): void {
                if ( ! current_user_can( 'manage_options' ) ) {
                        wp_die( esc_html__( 'Insufficient permissions.', 'bice-lms-core' ) );
                }

                $resources = self::resources();
                $courses   = get_posts( array( 'post_type' => 'courses', 'posts_per_page' => -1, 'post_status' => 'publish' ) );
                ?>
                <div class="wrap">
                        <h1>BICE Learning Resources</h1>
                        <p>Notes, cheat sheets, practice files and templates. Files live in secure storage; students download them through a permission-checked endpoint only.</p>

                        <h2>Upload a resource</h2>
                        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" style="margin:16px 0;padding:16px;background:#fff;border:1px solid #ccd0d4;max-width:720px;">
                                <?php wp_nonce_field( 'bice_upload_resource' ); ?>
                                <input type="hidden" name="action" value="bice_upload_resource" />
                                <table class="form-table">
                                        <tr><th>File</th><td><input type="file" name="bice_resource" required /> <span class="description"><?php echo esc_html( implode( ', ', self::ALLOWED_EXT ) ); ?></span></td></tr>
                                        <tr><th>Display name</th><td><input type="text" name="bice_res_name" class="regular-text" placeholder="Module 1 - Shortcut Cheat Sheet.pdf" /></td></tr>
                                        <tr><th>Attach to course</th><td>
                                                <select name="bice_res_course"><option value=""><?php esc_html_e( 'None', 'bice-lms-core' ); ?></option>
                                                <?php foreach ( $courses as $c ) : ?>
                                                        <option value="<?php echo esc_attr( $c->ID ); ?>"><?php echo esc_html( $c->post_title ); ?></option>
                                                <?php endforeach; ?></select>
                                        </td></tr>
                                        <tr><th>Attach to lesson</th><td><input type="number" name="bice_res_lesson" min="0" class="small-text" placeholder="lesson ID (optional)" /> <span class="description">Optional: makes it module/lesson-specific.</span></td></tr>
                                </table>
                                <?php submit_button( 'Upload resource', 'primary', 'submit', false ); ?>
                        </form>

                        <h2>Resources (<?php echo esc_html( count( $resources ) ); ?>)</h2>
                        <table class="widefat striped" style="max-width:960px;">
                                <thead><tr><th>ID</th><th>Name</th><th>File</th><th>Course</th><th>Lesson</th><th>Size</th><th>Actions</th></tr></thead>
                                <tbody>
                                <?php if ( empty( $resources ) ) : ?>
                                        <tr><td colspan="7">No resources uploaded yet.</td></tr>
                                <?php else : ?>
                                        <?php foreach ( $resources as $id => $info ) : ?>
                                                <tr>
                                                        <td><code><?php echo esc_html( $id ); ?></code></td>
                                                        <td><?php echo esc_html( $info['name'] ); ?></td>
                                                        <td><code><?php echo esc_html( pathinfo( $info['file'], PATHINFO_BASENAME ) ); ?></code></td>
                                                        <td><?php echo esc_html( $info['course_id'] ? get_the_title( (int) $info['course_id'] ) : '-' ); ?></td>
                                                        <td><?php echo esc_html( $info['lesson_id'] ? get_the_title( (int) $info['lesson_id'] ) : '-' ); ?></td>
                                                        <td><?php echo esc_html( size_format( (int) $info['size'] ) ); ?></td>
                                                        <td><a class="button button-small button-link-delete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=bice_delete_resource&rid=' . $id ), 'bice_delete_resource_' . $id ) ); ?>" onclick="return confirm('Delete this resource?');">Delete</a></td>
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
                check_admin_referer( 'bice_upload_resource' );

                if ( empty( $_FILES['bice_resource'] ) ) {
                        wp_safe_redirect( admin_url( 'admin.php?page=bice-resources' ) );
                        exit;
                }

                $file = $_FILES['bice_resource']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
                $ext  = strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) );

                if ( ! in_array( $ext, self::ALLOWED_EXT, true ) ) {
                        wp_die( esc_html__( 'File type not allowed for learning resources.', 'bice-lms-core' ) );
                }
                // Double-check the MIME via content.
                $detected = mime_content_type( $file['tmp_name'] );
                $allowed_mime_values = array_values( self::MIMES );
                if ( $detected && ! in_array( $detected, $allowed_mime_values, true ) && ! in_array( $detected, array( 'application/octet-stream', 'application/zip', 'text/plain' ), true ) ) {
                        wp_die( esc_html__( 'File content does not match an allowed type.', 'bice-lms-core' ) );
                }

                $registry = self::resources();
                $n        = 1;
                while ( isset( $registry[ 'r' . $n ] ) ) { $n++; }
                $id = 'r' . $n;

                $dest = BICE_SECURE_RESOURCE_DIR . '/' . $id . '.' . $ext;
                // phpcs:ignore WordPress.PHP.NoSilencedErrors
                if ( ! @move_uploaded_file( $file['tmp_name'], $dest ) ) {
                        wp_die( esc_html__( 'Could not store the file securely.', 'bice-lms-core' ) );
                }
                chmod( $dest, 0640 );

                $registry[ $id ] = array(
                        'file'      => $dest,
                        'name'      => sanitize_text_field( wp_unslash( $_POST['bice_res_name'] ?? basename( $file['name'] ) ) ),
                        'size'      => filesize( $dest ),
                        'course_id' => absint( $_POST['bice_res_course'] ?? 0 ),
                        'lesson_id' => absint( $_POST['bice_res_lesson'] ?? 0 ),
                        'uploaded'  => current_time( 'mysql' ),
                );
                self::save_registry( $registry );

                wp_safe_redirect( admin_url( 'admin.php?page=bice-resources' ) );
                exit;
        }

        public static function handle_delete(): void {
                if ( ! current_user_can( 'manage_options' ) ) {
                        wp_die( esc_html__( 'Insufficient permissions.', 'bice-lms-core' ) );
                }
                $rid = isset( $_GET['rid'] ) ? sanitize_key( wp_unslash( $_GET['rid'] ) ) : '';
                check_admin_referer( 'bice_delete_resource_' . $rid );

                $registry = self::resources();
                if ( isset( $registry[ $rid ] ) ) {
                        $real = realpath( $registry[ $rid ]['file'] );
                        $base = realpath( BICE_SECURE_RESOURCE_DIR );
                        if ( $real && $base && 0 === strpos( $real, $base . DIRECTORY_SEPARATOR ) ) {
                                wp_delete_file( $real );
                        }
                        unset( $registry[ $rid ] );
                        self::save_registry( $registry );
                }
                wp_safe_redirect( admin_url( 'admin.php?page=bice-resources' ) );
                exit;
        }

        /* ---------------------------------------------------------------------
         * Course / lesson metaboxes to attach resources inline
         * ------------------------------------------------------------------- */

        public static function course_metabox(): void {
                add_meta_box( 'bice_course_resources', __( 'BICE Resources', 'bice-lms-core' ), array( __CLASS__, 'render_course_metabox' ), 'courses', 'side' );
        }

        public static function render_course_metabox( $post ): void {
                $attached = array();
                foreach ( self::resources() as $id => $info ) {
                        if ( (int) ( $info['course_id'] ?? 0 ) === (int) $post->ID ) {
                                $attached[] = $info['name'];
                        }
                }
                echo '<p>' . esc_html( $attached ? implode( '<br />', $attached ) : 'No resources attached yet.' ) . '</p>'; // phpcs:ignore
                echo '<p><a class="button" href="' . esc_url( admin_url( 'admin.php?page=bice-resources' ) ) . '">Manage resources</a></p>';
        }

        public static function save_course_meta( int $post_id ): void {} // Resources attach via admin page.

        public static function lesson_metabox(): void {
                add_meta_box( 'bice_lesson_resources', __( 'BICE Lesson Resources', 'bice-lms-core' ), array( __CLASS__, 'render_lesson_metabox' ), 'lesson', 'side' );
        }

        public static function render_lesson_metabox( $post ): void {
                $attached = array();
                foreach ( self::resources() as $id => $info ) {
                        if ( (int) ( $info['lesson_id'] ?? 0 ) === (int) $post->ID ) {
                                $attached[] = $info['name'];
                        }
                }
                echo '<p>' . esc_html( $attached ? implode( '<br />', $attached ) : 'No lesson resources attached.' ) . '</p>'; // phpcs:ignore
                echo '<p><a class="button" href="' . esc_url( admin_url( 'admin.php?page=bice-resources' ) ) . '">Manage resources</a></p>';
        }

        public static function save_lesson_meta( int $post_id ): void {}

        /* ---------------------------------------------------------------------
         * Download endpoints (rewrite endpoint, cookie auth)
         * ------------------------------------------------------------------- */

        public static function register_routes(): void {
                // Downloads use the /bice-download/ rewrite endpoint (see
                // BICE_Video_Guard::add_rewrites) - no REST route is needed.
        }

        public static function check_permission() {
                $rid   = isset( $_GET['id'] ) ? sanitize_key( wp_unslash( $_GET['id'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $token = isset( $_GET['t'] ) ? sanitize_text_field( wp_unslash( $_GET['t'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

                if ( ! $rid || ! $token ) {
                        return new WP_Error( 'bice_missing_params', __( 'Missing parameters.', 'bice-lms-core' ), array( 'status' => 400 ) );
                }
                if ( ! is_user_logged_in() ) {
                        return new WP_Error( 'bice_not_logged_in', __( 'Please log in to download course resources.', 'bice-lms-core' ), array( 'status' => 401 ) );
                }

                $verified = bice_verify_token( 'resource', 0, $token );
                if ( ! $verified['ok'] ) {
                        return new WP_Error( 'bice_bad_token', __( 'Download link expired. Reload the page.', 'bice-lms-core' ), array( 'status' => 403 ) );
                }
                if ( $verified['user_id'] !== get_current_user_id() ) {
                        return new WP_Error( 'bice_token_user_mismatch', __( 'This download link belongs to another session.', 'bice-lms-core' ), array( 'status' => 403 ) );
                }

                $info = self::resources()[ $rid ] ?? null;
                if ( ! $info ) {
                        return new WP_Error( 'bice_not_found', __( 'Resource not found.', 'bice-lms-core' ), array( 'status' => 404 ) );
                }

                // Permission: resource attached to a course requires enrolment; lesson
                // resources require enrolment in that lesson's course too.
                $course_id = (int) ( $info['course_id'] ?? 0 );
                if ( ! $course_id && (int) ( $info['lesson_id'] ?? 0 ) ) {
                        $course_id = bice_find_course_for_content( (int) $info['lesson_id'] );
                }
                if ( $course_id && ! user_can( get_current_user_id(), 'manage_options' ) ) {
                        $enrolled = function_exists( 'tutor_utils' ) ? tutor_utils()->is_enrolled( $course_id, get_current_user_id() ) : false;
                        if ( ! $enrolled ) {
                                return new WP_Error( 'bice_not_enrolled', __( 'This resource belongs to a course you have not purchased.', 'bice-lms-core' ), array( 'status' => 403 ) );
                        }
                }

                return true;
        }

        /**
         * Full permission gate for a resource download (shared by endpoint).
         *
         * @return array{ok:bool,rid:string,reason:string,code:int}
         */
        public static function gate_download_request(): array {
                $rid   = isset( $_GET['id'] ) ? sanitize_key( wp_unslash( $_GET['id'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $token = isset( $_GET['t'] ) ? sanitize_text_field( wp_unslash( $_GET['t'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

                if ( ! $rid || ! $token ) {
                        return array( 'ok' => false, 'rid' => $rid, 'reason' => 'missing_parameters', 'code' => 400 );
                }
                if ( ! is_user_logged_in() ) {
                        return array( 'ok' => false, 'rid' => $rid, 'reason' => 'not_logged_in', 'code' => 401 );
                }

                $verified = bice_verify_token( 'resource', 0, $token );
                if ( ! $verified['ok'] ) {
                        return array( 'ok' => false, 'rid' => $rid, 'reason' => 'bad_token', 'code' => 403 );
                }
                if ( $verified['user_id'] !== get_current_user_id() ) {
                        return array( 'ok' => false, 'rid' => $rid, 'reason' => 'token_user_mismatch', 'code' => 403 );
                }

                $info = self::resources()[ $rid ] ?? null;
                if ( ! $info ) {
                        return array( 'ok' => false, 'rid' => $rid, 'reason' => 'not_found', 'code' => 404 );
                }

                // Permission: resource attached to a course requires enrolment.
                $course_id = (int) ( $info['course_id'] ?? 0 );
                if ( ! $course_id && (int) ( $info['lesson_id'] ?? 0 ) ) {
                        $course_id = bice_find_course_for_content( (int) $info['lesson_id'] );
                }
                if ( $course_id && ! user_can( get_current_user_id(), 'manage_options' ) ) {
                        if ( ! bice_is_enrolled_fresh( $course_id, get_current_user_id() ) ) {
                                return array( 'ok' => false, 'rid' => $rid, 'reason' => 'not_enrolled', 'code' => 403 );
                        }
                }

                return array( 'ok' => true, 'rid' => $rid, 'reason' => '', 'code' => 200 );
        }

        /**
         * Rewrite-endpoint download handler (/bice-download/).
         */
        public static function handle_download_request(): void {
                $gate = self::gate_download_request();

                if ( ! $gate['ok'] ) {
                        status_header( $gate['code'] );
                        header( 'Content-Type: application/json' );
                        echo wp_json_encode( array( 'ok' => false, 'error' => $gate['reason'] ) );
                        exit;
                }

                $info = self::resources()[ $gate['rid'] ] ?? null;
                if ( ! $info ) {
                        status_header( 404 );
                        exit;
                }

                $ext  = strtolower( pathinfo( $info['file'], PATHINFO_EXTENSION ) );
                $mime = self::MIMES[ $ext ] ?? 'application/octet-stream';

                BICE_Video_Guard::serve_file_with_range( $info['file'], $mime, 'attachment' );
                exit;
        }

        /**
         * Signed download URL for a resource (used in templates).
         *
         * @param string $rid Resource id.
         * @return string
         */
        public static function download_url( string $rid ): string {
                $user_id = get_current_user_id();
                if ( ! $user_id ) {
                        return '';
                }
                $token = bice_sign_token( 'resource', 0, $user_id, 900 );
                return add_query_arg( array( 'id' => $rid, 't' => $token ), home_url( '/bice-download/' ) );
        }
}
