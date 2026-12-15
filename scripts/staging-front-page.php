<?php
/**
 * Front page: BICE 3D homepage — "React Bits 3D Edition".
 *
 * Ships pre-wired with the theme so the animated homepage needs zero manual
 * setup: brand preloader, gradient scroll progress, Three.js 3D hero,
 * count-up stats, marquee ticker, spotlight course cards, bento grid, wave
 * divider, testimonials, starfield band, CTA, FAQ accordion and cursor glow.
 *
 * Every section is a self-contained part in template-parts/home/ (its own
 * <style> + markup + <script>). Three.js is vendored locally in
 * assets/vendor/three.min.js — no CDN dependency; if WebGL is unavailable
 * the hero falls back to the animated CSS aurora automatically.
 *
 * The optional Elementor route (elementor-kit/bice-home-v3.json) reproduces
 * the same 13 sections as an importable template for visual editing; it is
 * NOT required for this page to work.
 *
 * @package bice-lms
 */

// Mark the front page body so theme CSS can make the sections full-bleed.
add_filter( 'body_class', 'bice_front_body_class' );

/**
 * Add the bice-front body class on the 3D homepage.
 *
 * @param array $classes Body classes.
 * @return array
 */
function bice_front_body_class( $classes ) {
	$classes[] = 'bice-front';
	return $classes;
}

get_header();

// Self-contained homepage sections, in display order.
$parts = array(
	'preloader',
	'scroll-progress',
	'hero-aurora',
	'countup-stats',
	'marquee-loop',
	'spotlight-courses',
	'bento-grid',
	'wave-divider',
	'testimonials',
	'starfield-band',
	'cta-shine',
	'faq-accordion',
	'cursor-glow',
);

foreach ( $parts as $part ) {
	get_template_part( 'template-parts/home/' . $part );
}

get_footer();
