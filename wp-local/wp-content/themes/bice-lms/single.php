<?php
/**
 * Single post template.
 *
 * @package bice-lms
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="bice-page-hero">
		<div class="bice-container">
			<div class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a> / <a href="<?php echo esc_url( home_url( '/blog' ) ); ?>"><?php esc_html_e( 'Updates', 'bice-lms' ); ?></a></div>
			<h1><?php the_title(); ?></h1>
			<p><?php echo esc_html( get_the_date( 'F j, Y' ) . ' · ' . get_the_author() ); ?></p>
		</div>
	</section>

	<section class="bice-section">
		<div class="bice-container">
			<div class="bice-content">
				<?php if ( has_post_thumbnail() ) : ?>
					<p><?php the_post_thumbnail( 'large' ); ?></p>
				<?php endif; ?>
				<?php the_content(); ?>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
