<?php
/**
 * Static page template (About, Contact, Privacy…) — 3D edition:
 * dark page hero with blur-in gradient title + glass content card.
 *
 * @package bice-lms
 */

get_header();
while ( have_posts() ) :
	the_post();
	$page_title = get_the_title();
	bice_bz_page_hero( array(
		'crumb'   => array(
			array( get_bloginfo( 'name' ), home_url( '/' ) ),
			array( $page_title, '' ),
		),
		'eyebrow' => __( 'BICE', 'bice-lms' ),
		'title'   => bice_bz_grad_last_word( $page_title ),
		'sub'     => has_excerpt() ? get_the_excerpt() : '',
	) );
	?>
	<section class="bzpg">
		<div class="bzpg__wrap">
			<div class="bzpg__card" data-bzr style="--d:1">
				<?php the_content(); ?>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
