<?php
/**
 * BICE LMS theme bootstrap.
 *
 * Responsibilities:
 *  - Register theme supports and asset loading.
 *  - Provide a single design system used by Elementor pages and Tutor LMS overrides.
 *  - Declare Elementor support so marketing pages get full-width canvas.
 *
 * Business logic (auth, video protection, resources, enrolment) intentionally
 * lives in the bice-lms-core plugin, never in the theme.
 *
 * @package BICE_LMS
 */

defined( 'ABSPATH' ) || exit;

define( 'BICE_THEME_VERSION', '1.0.0' );
define( 'BICE_THEME_DIR', get_template_directory() );
define( 'BICE_THEME_URI', get_template_directory_uri() );

/**
 * Theme supports.
 */
function bice_theme_setup() {
        load_theme_textdomain( 'bice-lms', BICE_THEME_DIR . '/languages' );

        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'customize-selective-refresh-widgets' );
        add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
        add_theme_support( 'custom-logo', array(
                'height'      => 64,
                'width'       => 220,
                'flex-height' => true,
                'flex-width'  => true,
        ) );
        add_theme_support( 'elementor' );          // Elementor page builder support.
        add_theme_support( 'tutor-lms' );          // Declares compatibility for Tutor LMS.

        // Image sizes used by course cards and hero sections.
        add_image_size( 'bice-course-card', 640, 400, true );
        add_image_size( 'bice-hero', 1440, 720, true );

        register_nav_menus( array(
                'primary' => __( 'Primary Menu', 'bice-lms' ),
                'footer'  => __( 'Footer Menu', 'bice-lms' ),
        ) );
}
add_action( 'after_setup_theme', 'bice_theme_setup' );

/**
 * Enqueue styles and scripts.
 * Google Fonts is used on production; local sandbox falls back to system fonts.
 */
function bice_theme_enqueue_assets() {
        wp_enqueue_style(
                'bice-lms-main',
                BICE_THEME_URI . '/assets/css/main.css',
                array(),
                BICE_THEME_VERSION
        );

        wp_enqueue_style(
                'bice-lms-fonts',
                'https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap',
                array(),
                null
        );

        wp_enqueue_script(
                'bice-lms-main',
                BICE_THEME_URI . '/assets/js/main.js',
                array(),
                BICE_THEME_VERSION,
                true
        );

        if ( is_singular() && comments_open() ) {
                wp_enqueue_script( 'comment-reply' );
        }
}
add_action( 'wp_enqueue_scripts', 'bice_theme_enqueue_assets' );

/**
 * Body classes that let CSS target Elementor canvas vs normal pages.
 */
function bice_theme_body_classes( array $classes ): array {
        $classes[] = 'bice-site';
        if ( is_user_logged_in() ) {
                $classes[] = 'bice-logged-in';
        }
        return $classes;
}
add_filter( 'body_class', 'bice_theme_body_classes' );

/**
 * Elementor defaults: full width, no gap, canvas where template asks.
 */
function bice_theme_elementor_defaults() {
        // Elementor CPT support is enabled via the elementor CPT settings option.
        $cpt = get_option( 'elementor_cpt_support', array( 'page', 'post' ) );
        if ( ! in_array( 'courses', $cpt, true ) ) {
                $cpt[] = 'courses';
                update_option( 'elementor_cpt_support', $cpt, false );
        }
}
add_action( 'after_switch_theme', 'bice_theme_elementor_defaults' );

require BICE_THEME_DIR . '/inc/template-tags.php';
