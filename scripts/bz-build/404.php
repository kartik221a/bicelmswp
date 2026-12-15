<?php
/**
 * 404 template — 3D edition: starfield + animated gradient code.
 *
 * @package bice-lms
 */

get_header();
?>
<section class="bz404" data-bz-root>
	<canvas class="bz-space__canvas" aria-hidden="true"></canvas>
	<div class="bz404__inner">
		<h1 class="bz404__code">404</h1>
		<p class="bz404__sub"><?php esc_html_e( 'This page wandered off the syllabus. Head back to the courses instead — they are all still there.', 'bice-lms' ); ?></p>
		<div class="bz404__btns">
			<a class="bzbtn" href="<?php echo esc_url( home_url( '/courses' ) ); ?>"><?php esc_html_e( 'Browse courses', 'bice-lms' ); ?></a>
			<a class="bzbtn bzbtn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'bice-lms' ); ?></a>
		</div>
	</div>
</section>
<?php
bice_bz_marquee();
get_footer();
