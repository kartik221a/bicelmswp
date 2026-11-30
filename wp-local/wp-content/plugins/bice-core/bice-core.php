<?php
/**
 * Plugin Name: BICE Core
 * Plugin URI: https://github.com/kartik221a/bicelmswp
 * Description: Core engine for the BICE LMS — verified-payment enrolment, protected video streaming with signed short-lived tokens, permission-checked learning resources, certificates, payment audit trail and platform hardening. Pairs with Tutor LMS, WooCommerce + Cashfree, and the BICE Firebase Auth plugin.
 * Version: 1.1.0
 * Author: BICE Web
 * License: GPL v2 or later
 * Text Domain: bice-core
 * Requires PHP: 8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

define( 'BICE_CORE_VERSION', '1.1.0' );
define( 'BICE_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'BICE_CORE_FILE', __FILE__ );

/**
 * Secure media root. Lives in wp-content/bice-secure-media and is NEVER served
 * directly: a deny-all .htaccess (Apache/LiteSpeed) blocks public access and
 * the signed streaming endpoint is the only legitimate path. The dev router
 * mirrors the deny rule for the php -S built-in server.
 */
function bice_secure_media_dir() {
        return WP_CONTENT_DIR . '/bice-secure-media';
}

require BICE_CORE_DIR . 'includes/tokens.php';
require BICE_CORE_DIR . 'includes/enrolment.php';
require BICE_CORE_DIR . 'includes/video-guard.php';
require BICE_CORE_DIR . 'includes/resource-guard.php';
require BICE_CORE_DIR . 'includes/certificates.php';
require BICE_CORE_DIR . 'includes/security.php';
require BICE_CORE_DIR . 'includes/admin.php';

/* -------------------------------------------------------------------------
 * Custom tables
 * ---------------------------------------------------------------------- */

/**
 * Full table schema, shared by activation and repair.
 *
 * @return array
 */
function bice_core_schema() {
        global $wpdb;

        $charset  = $wpdb->get_charset_collate();
        $log      = $wpdb->prefix . 'bice_payment_log';
        $certs    = $wpdb->prefix . 'bice_certificates';
        $webhooks = $wpdb->prefix . 'bice_webhook_requests';

        return array(
                "CREATE TABLE {$log} (
                        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                        order_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
                        gateway_order_id VARCHAR(64) NULL,
                        event VARCHAR(64) NOT NULL,
                        verified TINYINT(1) NOT NULL DEFAULT 1,
                        user_id BIGINT UNSIGNED NULL,
                        amount DECIMAL(12,2) NULL,
                        note VARCHAR(255) NULL,
                        created_at DATETIME NOT NULL,
                        PRIMARY KEY (id),
                        KEY order_id (order_id),
                        KEY event (event),
                        KEY created_at (created_at)
                ) {$charset}",
                "CREATE TABLE {$certs} (
                        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                        user_id BIGINT UNSIGNED NOT NULL,
                        course_id BIGINT UNSIGNED NOT NULL,
                        enrollment_id BIGINT UNSIGNED NULL,
                        certificate_code VARCHAR(64) NOT NULL,
                        issued_at DATETIME NOT NULL,
                        PRIMARY KEY (id),
                        UNIQUE KEY certificate_code (certificate_code),
                        KEY user_course (user_id, course_id)
                ) {$charset}",
                "CREATE TABLE {$webhooks} (
                        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                        gateway VARCHAR(32) NOT NULL DEFAULT 'cashfree',
                        event VARCHAR(64) NULL,
                        signature_valid TINYINT(1) NOT NULL DEFAULT 0,
                        payload LONGTEXT NULL,
                        received_at DATETIME NOT NULL,
                        PRIMARY KEY (id),
                        KEY gateway (gateway),
                        KEY received_at (received_at)
                ) {$charset}",
        );
}

/**
 * Install / upgrade tables and secure media directories.
 */
function bice_core_install() {
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        foreach ( bice_core_schema() as $sql ) {
                dbDelta( $sql );
        }

        // Secure media storage (deny-all at the web server layer).
        $base = bice_secure_media_dir();
        foreach ( array( '', '/videos', '/resources' ) as $sub ) {
                $dir = $base . $sub;
                if ( ! is_dir( $dir ) ) {
                        wp_mkdir_p( $dir );
                }
                if ( ! file_exists( $dir . '/index.php' ) ) {
                        @file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" );
                }
                if ( ! file_exists( $dir . '/.htaccess' ) ) {
                        $deny = "# BICE secure media - no direct HTTP access.\nRequire all denied\nDeny from all\n";
                        @file_put_contents( $dir . '/.htaccess', $deny );
                }
        }

        // One-time rewrite flush (also guarded on init for safety).
        update_option( 'bice_core_flush_rewrites', 1 );
}
register_activation_hook( __FILE__, 'bice_core_install' );

/* -------------------------------------------------------------------------
 * Endpoints: /bice-stream/  /bice-download/  /bice-certificate/
 * ---------------------------------------------------------------------- */

/**
 * Register endpoint query vars.
 *
 * @param array $vars Query vars.
 * @return array
 */
function bice_core_query_vars( $vars ) {
        $vars[] = 'bice_stream';
        $vars[] = 'bice_download';
        $vars[] = 'bice_certificate';

        return $vars;
}
add_filter( 'query_vars', 'bice_core_query_vars' );

/**
 * Register rewrite rules.
 */
function bice_core_rewrites() {
        add_rewrite_rule( '^bice-stream/?$', 'index.php?bice_stream=1', 'top' );
        add_rewrite_rule( '^bice-download/?$', 'index.php?bice_download=1', 'top' );
        add_rewrite_rule( '^bice-certificate/?$', 'index.php?bice_certificate=1', 'top' );
}
add_action( 'init', 'bice_core_rewrites', 5 );

/**
 * Flush rewrites after activation (and whenever rules are missing).
 */
function bice_core_maybe_flush() {
        if ( get_option( 'bice_core_flush_rewrites' ) ) {
                update_option( 'bice_core_flush_rewrites', 0 );
                flush_rewrite_rules( false );
                return;
        }
        $rules = get_option( 'rewrite_rules' );
        if ( ! is_array( $rules ) || ( ! isset( $rules['bice-stream/?$'] ) && ! isset( $rules['^bice-stream/?$'] ) ) ) {
                flush_rewrite_rules( false );
        }
}
add_action( 'init', 'bice_core_maybe_flush', 99 );

/**
 * Dispatch endpoints.
 */
function bice_core_template_redirect() {
        global $wp;

        if ( isset( $wp->query_vars['bice_stream'] ) ) {
                BICE_Video_Guard::handle_stream_request();
        }
        if ( isset( $wp->query_vars['bice_download'] ) ) {
                BICE_Resource_Guard::handle_download_request();
        }
        if ( isset( $wp->query_vars['bice_certificate'] ) ) {
                BICE_Certificates::handle_view_request();
        }
}
add_action( 'template_redirect', 'bice_core_template_redirect', 0 );

/* -------------------------------------------------------------------------
 * Lesson video plumbing
 * ---------------------------------------------------------------------- */

/**
 * Resolve the owning course id of a lesson/quiz via the Tutor 4 parent chain
 * (lesson -> topic -> course). Falls back to the legacy meta key used by
 * older Tutor versions / importers.
 *
 * @param int $content_id Lesson/quiz post id.
 * @return int Course id (0 when the content is not attached to a course).
 */
function bice_lesson_course_id( $content_id ) {
	$post = get_post( (int) $content_id );
	if ( ! $post ) {
		return 0;
	}

	// Legacy meta first (cheap, present on imported lessons).
	$legacy = (int) get_post_meta( $post->ID, '_tutor_course_id_for_lessons', true );
	if ( $legacy && get_post_field( 'post_type', $legacy ) === 'courses' ) {
		return $legacy;
	}

	// Tutor 4: lesson/quiz -> topics -> courses.
	$topic_id = (int) $post->post_parent;
	$course_id = 0;
	if ( $topic_id && 'topics' === get_post_field( 'post_type', $topic_id ) ) {
		$course_id = (int) get_post_field( 'post_parent', $topic_id );
	}
	if ( ! $course_id && 'topics' === $post->post_type ) {
		$course_id = (int) $post->post_parent;
	}

	return ( 'courses' === get_post_field( 'post_type', $course_id ) ) ? $course_id : 0;
}

/**
 * Whether a lesson carries a BICE protected video.
 */
function bice_lesson_has_protected_video( $lesson_id ) {
        $id = get_post_meta( (int) $lesson_id, '_bice_video_id', true );

        return ! empty( $id );
}

/**
 * Keep Tutor's own video meta in sync so its lesson template knows a video
 * exists and the completion tracker is fed a duration. source "bice" is a
 * custom source key; the player HTML is replaced by our filter.
 *
 * @param int $lesson_id Lesson post ID.
 */
function bice_sync_lesson_video_meta( $lesson_id ) {
        $lesson_id = (int) $lesson_id;
        $vid       = get_post_meta( $lesson_id, '_bice_video_id', true );
        if ( ! $vid ) {
                return;
        }
        $duration = (int) get_post_meta( $lesson_id, '_bice_video_duration_sec', true );
        $meta     = array(
                'source'      => 'bice',
                'source_bice' => (string) $vid,
                'runtime'     => array(
                        'hours'   => '00',
                        'minutes' => sprintf( '%02d', intdiv( $duration, 60 ) ),
                        'seconds' => sprintf( '%02d', $duration % 60 ),
                ),
                'duration_sec' => $duration,
        );
        update_post_meta( $lesson_id, '_tutor_video', $meta );
	// Tutor 4.x reads `_video`; `_tutor_video` kept for legacy/compat tools.
	update_post_meta( $lesson_id, '_video', $meta );
}

/**
 * Replace Tutor's lesson video output with the BICE protected player.
 * Non-BICE lessons pass through untouched.
 *
 * @param string $html       Default Tutor video HTML.
 * @param mixed  $video_info Video info object.
 * @param string $source_key Source key.
 * @return string
 */
function bice_filter_lesson_video( $html, $video_info = null, $source_key = null ) {
        $lesson_id = get_the_ID();

        if ( ! $lesson_id || ! bice_lesson_has_protected_video( $lesson_id ) ) {
                return $html;
        }

        $user_id = get_current_user_id();

        if ( ! $user_id ) {
                return '<div class="bice-player bice-player--locked"><p>' . esc_html__( 'Sign in to your BICE account to watch this lesson.', 'bice-core' ) . '</p><a class="bice-btn bice-btn--primary" href="' . esc_url( wp_login_url( get_permalink( $lesson_id ) ) ) . '">' . esc_html__( 'Sign in', 'bice-core' ) . '</a></div>';
        }

        if ( ! bice_user_can_access_content( $lesson_id, $user_id ) ) {
                return '<div class="bice-player bice-player--locked"><p>' . esc_html__( 'This lesson is part of a course you have not unlocked yet.', 'bice-core' ) . '</p><a class="bice-btn bice-btn--primary" href="' . esc_url( get_permalink( bice_lesson_course_id( $lesson_id ) ) ) . '">' . esc_html__( 'Unlock the course', 'bice-core' ) . '</a></div>';
        }

        $src = BICE_Video_Guard::playback_url( $lesson_id, $user_id );
        if ( ! $src ) {
                return '<div class="bice-player bice-player--locked"><p>' . esc_html__( 'Video temporarily unavailable. Please contact support.', 'bice-core' ) . '</p></div>';
        }

        $user     = get_userdata( $user_id );
        $wm       = $user ? $user->user_email : 'user-' . $user_id;
        $duration = (int) get_post_meta( $lesson_id, '_bice_video_duration_sec', true );

        ob_start();
        ?>
        <div class="bice-player" id="bice-player-<?php echo esc_attr( (string) $lesson_id ); ?>"
                data-lesson="<?php echo esc_attr( (string) $lesson_id ); ?>"
                data-watermark="<?php echo esc_attr( $wm ); ?>">
                <video id="bice-video-<?php echo esc_attr( (string) $lesson_id ); ?>"
                        controls preload="metadata" playsinline
                        data-duration="<?php echo esc_attr( (string) $duration ); ?>"
                        oncontextmenu="return false"
                        controlslist="nodownload noplaybackrate noremoteplayback"
                        disablepictureinpicture>
                        <source src="<?php echo esc_url( $src ); ?>" type="video/mp4">
                        <?php esc_html_e( 'Your browser does not support HTML video.', 'bice-core' ); ?>
                </video>
                <div class="bice-player__watermark" aria-hidden="true"></div>
        </div>
        <?php
        $out = ob_get_clean();

        static $js_added = false;
        if ( ! $js_added ) {
                $out .= '<script>
(function(){
  function wm(el){
    var box = el.querySelector(".bice-player__watermark");
    var video = el.querySelector("video");
    if(!box||!video) return;
    var txt = el.getAttribute("data-watermark") + " - BICE";
    function draw(){
      box.style.left = (10 + Math.floor(Math.random()*70)) + "%";
      box.style.top = (10 + Math.floor(Math.random()*75)) + "%";
    }
    box.textContent = txt;
    draw();
    setInterval(draw, 9000);
    video.addEventListener("contextmenu", function(e){ e.preventDefault(); });
  }
  document.querySelectorAll(".bice-player").forEach(wm);
})();
</script>';
                $js_added = true;
        }

        return $out;
}
add_filter( 'tutor_single_lesson_video', 'bice_filter_lesson_video', 10, 3 );

/**
 * Append the permission-checked "Downloads" section under lesson content.
 *
 * @param string $content Post content.
 * @return string
 */
function bice_filter_lesson_resources( $content ) {
        $post_id = get_the_ID();

        if ( ! $post_id || 'lesson' !== get_post_type( $post_id ) ) {
                return $content;
        }

        $html = BICE_Resource_Guard::lesson_resources_html( $post_id );

        return $content . $html;
}
add_filter( 'the_content', 'bice_filter_lesson_resources', 20 );

/**
 * Keep lesson video meta fresh when lessons are saved.
 *
 * @param int $post_id Post ID.
 */
function bice_on_lesson_save( $post_id ) {
        if ( 'lesson' === get_post_type( $post_id ) ) {
                bice_sync_lesson_video_meta( $post_id );
        }
}
add_action( 'save_post_tutor_lesson', 'bice_on_lesson_save' );

/**
 * Enrolment repair helper used by the admin tool.
 */
function bice_repair_all_enrolments() {
        BICE_Enrolment::repair_all();
}
