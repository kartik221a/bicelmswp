<?php
/**
 * Single post template — 3D edition: dark hero with reading time +
 * glass article card with polished typography.
 *
 * @package bice-lms
 */

get_header();
while ( have_posts() ) :
	the_post();

	$plain       = wp_strip_all_tags( (string) get_the_content() );
	$word_count  = count( preg_split( '/\s+/', $plain, -1, PREG_SPLIT_NO_EMPTY ) );
	$read_mins   = max( 1, (int) ceil( $word_count / 200 ) );

	bice_bz_page_hero( array(
		'crumb'   => array(
			array( get_bloginfo( 'name' ), home_url( '/' ) ),
			array( __( 'Updates', 'bice-lms' ), home_url( '/blog' ) ),
		),
		'eyebrow' => __( 'Article', 'bice-lms' ),
		'title'   => bice_bz_grad_last_word( get_the_title() ),
		'sub'     => esc_html( get_the_date( 'F j, Y' ) ) . ' · ' . esc_html( get_the_author() ) . ' · ' . sprintf( _n( '%d min read', '%d min read', $read_mins, 'bice-lms' ), $read_mins ),
	) );
	?>
	<section class="bzpg">
		<div class="bzpg__wrap">
			<div class="bzpg__card" data-bzr style="--d:1">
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
