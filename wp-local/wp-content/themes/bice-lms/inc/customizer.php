<?php
/**
 * Customizer: hero content, stats, contact info.
 *
 * @package bice-lms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register BICE customizer settings.
 */
function bice_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'bice_homepage', array(
		'title'    => __( 'BICE Homepage', 'bice-lms' ),
		'priority' => 30,
	) );

	$fields = array(
		'bice_hero_eyebrow' => array( __( 'Hero eyebrow', 'bice-lms' ), __( 'NEW EXECUTIVE CURRICULUM 2026', 'bice-lms' ), 'text' ),
		'bice_hero_title'   => array( __( 'Hero headline', 'bice-lms' ), 'Learn skills that move your |career| forward', 'text' ),
		'bice_hero_sub'     => array( __( 'Hero subtext', 'bice-lms' ), __( 'Master high-impact craft in software engineering, data and AI with world-class practitioners. Cohort-based, highly curated, undeniably rigorous.', 'bice-lms' ), 'textarea' ),
		'bice_hero_image'   => array( __( 'Hero image URL (leave empty to use the built-in artwork)', 'bice-lms' ), '', 'url' ),
		'bice_stat1_num'    => array( __( 'Stat 1 — number', 'bice-lms' ), '50K+', 'text' ),
		'bice_stat1_label'  => array( __( 'Stat 1 — label', 'bice-lms' ), 'Active learners & careers moving weekly', 'text' ),
		'bice_stat2_num'    => array( __( 'Stat 2 — number', 'bice-lms' ), '200+', 'text' ),
		'bice_stat2_label'  => array( __( 'Stat 2 — label', 'bice-lms' ), 'Rigorous courses & hands-on tracks', 'text' ),
		'bice_stat3_num'    => array( __( 'Stat 3 — number', 'bice-lms' ), '4.8/5', 'text' ),
		'bice_stat3_label'  => array( __( 'Stat 3 — label', 'bice-lms' ), 'Average rating across 12,500+ learner reviews', 'text' ),
		'bice_contact_email' => array( __( 'Contact email (footer)', 'bice-lms' ), 'hello@bicelearning.com', 'text' ),
		'bice_contact_phone' => array( __( 'Contact phone (footer)', 'bice-lms' ), '+91 98765 43210', 'text' ),
	);

	foreach ( $fields as $key => $conf ) {
		list( $label, $default, $type ) = $conf;
		$wp_customize->add_setting( $key, array(
			'default'           => $default,
			'sanitize_callback' => 'url' === $type ? 'esc_url_raw' : 'sanitize_text_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $label,
			'section' => 'bice_homepage',
			'type'    => 'textarea' === $type ? 'textarea' : $type,
		) );
	}
}
add_action( 'customize_register', 'bice_customize_register' );

/**
 * Hero headline helper: wraps the segment between pipes in a red accent span.
 */
function bice_hero_title_html( $title ) {
	$title = $title ? $title : 'Learn skills that move your |career| forward';
	if ( false !== strpos( $title, '|' ) ) {
		$parts = explode( '|', $title );
		return esc_html( $parts[0] ) . '<span class="accent">' . esc_html( isset( $parts[1] ) ? $parts[1] : '' ) . '</span>' . esc_html( isset( $parts[2] ) ? $parts[2] : '' );
	}
	return esc_html( $title );
}
