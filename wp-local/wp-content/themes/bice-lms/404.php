<?php
/**
 * 404 template.
 *
 * @package bice-lms
 */

get_header();
?>
<section class="bice-section">
	<div class="bice-container" style="text-align:center;padding:60px 0;">
		<h1 style="font-size:5rem;">4<span style="color:var(--bice-red)">0</span>4</h1>
		<p style="color:var(--bice-gray-500);max-width:420px;margin:0 auto 28px;"><?php esc_html_e( 'This page wandered off the syllabus. Head back to the courses instead.', 'bice-lms' ); ?></p>
		<a class="bice-btn bice-btn--primary" href="<?php echo esc_url( home_url( '/courses' ) ); ?>"><?php esc_html_e( 'Browse courses', 'bice-lms' ); ?></a>
	</div>
</section>
<?php
get_footer();
