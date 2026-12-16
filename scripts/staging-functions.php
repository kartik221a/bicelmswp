<?php
/**
 * BICE LMS theme functions.
 *
 * Red/White/Black premium design system for the BICE learning platform.
 * Built to pair with Tutor LMS and the BICE Firebase Auth plugin.
 *
 * @package bice-lms
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

define( 'BICE_THEME_VERSION', '1.3.0' );
define( 'BICE_THEME_DIR', get_template_directory() );
define( 'BICE_THEME_URI', get_template_directory_uri() );

require BICE_THEME_DIR . '/inc/tutor-integration.php';
require BICE_THEME_DIR . '/inc/customizer.php';
require BICE_THEME_DIR . '/inc/bz-components.php';
	require BICE_THEME_DIR . '/inc/content-pages.php';

/**
 * Theme setup.
 */
function bice_theme_setup() {
        load_theme_textdomain( 'bice-lms', BICE_THEME_DIR . '/languages' );

        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
        add_theme_support( 'custom-logo', array(
                'height'      => 40,
                'width'       => 160,
                'flex-height' => true,
                'flex-width'  => true,
        ) );
        add_theme_support( 'align-wide' );
        add_theme_support( 'responsive-embeds' );

        add_image_size( 'bice-course', 640, 400, true );
        add_image_size( 'bice-hero', 1200, 900, true );

        register_nav_menus( array(
                'primary'       => __( 'Primary Menu', 'bice-lms' ),
                'footer_product' => __( 'Footer — Platform', 'bice-lms' ),
                'footer_company' => __( 'Footer — Company', 'bice-lms' ),
        ) );
}
add_action( 'after_setup_theme', 'bice_theme_setup' );

/**
 * Enqueue styles and scripts.
 */
function bice_theme_assets() {
        wp_enqueue_style(
                'bice-fonts',
                'https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap',
                array(),
                null
        );
        wp_enqueue_style( 'bice-style', get_stylesheet_uri(), array( 'bice-fonts' ), BICE_THEME_VERSION );
        wp_enqueue_style( 'bice-tutor-overrides', BICE_THEME_URI . '/assets/css/tutor-overrides.css', array( 'bice-style' ), BICE_THEME_VERSION );
        wp_enqueue_style( 'bice-bz-pages', BICE_THEME_URI . '/assets/css/bz-pages.css', array( 'bice-style' ), BICE_THEME_VERSION );

        wp_enqueue_script( 'bice-script', BICE_THEME_URI . '/assets/js/bice.js', array(), BICE_THEME_VERSION, true );
        wp_enqueue_script( 'bice-bz-shared', BICE_THEME_URI . '/assets/js/bz-shared.js', array(), BICE_THEME_VERSION, true );

        if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
                wp_enqueue_script( 'comment-reply' );
        }
}
add_action( 'wp_enqueue_scripts', 'bice_theme_assets' );

/**
 * Excerpt tweaks.
 */
function bice_excerpt_length( $length ) {
        return 22;
}
add_filter( 'excerpt_length', 'bice_excerpt_length' );

function bice_excerpt_more( $more ) {
        return '&hellip;';
}
add_filter( 'excerpt_more', 'bice_excerpt_more' );

/**
 * Brand logo: custom logo if set, otherwise the BICE wordmark with red dot.
 */
function bice_brand_logo() {
        if ( has_custom_logo() ) {
                the_custom_logo();
                return;
        }
        printf(
                '<a class="bice-logo" href="%1$s" aria-label="%2$s">%2$s<span class="dot">.</span></a>',
                esc_url( home_url( '/' ) ),
                esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'BICE' )
        );
}

/**
 * Footer links: use menus when set, sensible fallbacks otherwise.
 */
function bice_footer_menu_fallback( $location ) {
        $items = array(
                'footer_product' => array(
                        __( 'All Courses', 'bice-lms' ) => '/courses',
                        __( 'Student Dashboard', 'bice-lms' ) => '/dashboard',
                        __( 'Sign In', 'bice-lms' ) => '/sign-in',
                ),
                'footer_company' => array(
                        __( 'About', 'bice-lms' ) => '/about',
                        __( 'Contact', 'bice-lms' ) => '/contact',
                        __( 'Privacy Policy', 'bice-lms' ) => '/privacy-policy',
                ),
        );
        if ( empty( $items[ $location ] ) ) {
                return;
        }
        echo '<ul>';
        foreach ( $items[ $location ] as $label => $path ) {
                printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( $path ) ), esc_html( $label ) );
        }
        echo '</ul>';
}

/**
 * Body classes for page context styling.
 */
function bice_body_classes( $classes ) {
        $classes[] = 'bice-theme';
        if ( function_exists( 'tutor_utils' ) && tutor_utils()->is_course_page() ) {
                $classes[] = 'bice-tutor-page';
        }
        if ( is_page_template( 'page-templates/page-auth.php' ) ) {
                $classes[] = 'bice-auth-page';
        }
        return $classes;
}
add_filter( 'body_class', 'bice_body_classes' );

/**
 * Price formatting helper (₹ market by default, filterable).
 */
function bice_format_price( $amount ) {
        if ( '' === $amount || null === $amount ) {
                return '';
        }
        $symbol = apply_filters( 'bice_currency_symbol', '₹' );
        return $symbol . number_format( (float) $amount, 0 );
}
