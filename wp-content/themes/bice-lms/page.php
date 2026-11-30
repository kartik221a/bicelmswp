<?php
/**
 * Single page template.
 *
 * @package BICE_LMS
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'single' ) ) {
		echo '<div class="bice-container bice-section">';
		echo '<article class="bice-dash-card">';
		echo '<h1>' . esc_html( get_the_title() ) . '</h1>';
		the_content();
		wp_link_pages();
		echo '</article></div>';
	}
endwhile;

get_footer();
