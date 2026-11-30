<?php
/**
 * Static page template.
 *
 * @package bice-lms
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="bice-page-hero">
		<div class="bice-container">
			<div class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a> / <?php the_title(); ?></div>
			<h1><?php the_title(); ?></h1>
		</div>
	</section>

	<section class="bice-section">
		<div class="bice-container">
			<div class="bice-content">
				<?php the_content(); ?>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
