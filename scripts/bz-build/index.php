<?php
/**
 * Blog / archive fallback — 3D edition: dark hero + bz-styled post cards.
 *
 * @package bice-lms
 */

get_header();

if ( is_home() ) {
	bice_bz_page_hero( array(
		'crumb'   => array(
			array( get_bloginfo( 'name' ), home_url( '/' ) ),
			array( __( 'Updates', 'bice-lms' ), '' ),
		),
		'eyebrow' => __( 'The BICE desk', 'bice-lms' ),
		'title'   => __( 'Playbooks &amp;', 'bice-lms' ) . ' <span class="bz-grad">' . esc_html__( 'career notes', 'bice-lms' ) . '</span>',
		'sub'     => __( 'Playbooks, course announcements and career notes from the BICE faculty.', 'bice-lms' ),
	) );
} else {
	bice_bz_page_hero( array(
		'crumb'   => array(
			array( get_bloginfo( 'name' ), home_url( '/' ) ),
			array( wp_strip_all_tags( get_the_archive_title() ), '' ),
		),
		'eyebrow' => __( 'Archive', 'bice-lms' ),
		'title'   => wp_strip_all_tags( get_the_archive_title() ),
		'sub'     => get_the_archive_description(),
	) );
}
?>

<section class="bzcat" data-bz-root>
	<div style="max-width:1240px;margin:0 auto;position:relative;">
		<?php if ( have_posts() ) : ?>
			<div class="bzcat__grid">
				<?php
				$i = 0;
				while ( have_posts() ) :
					the_post();
					?>
					<article class="bz-card" style="--d:<?php echo (int) ( $i % 6 ); ?>" data-tilt>
						<a class="bz-card__media" href="<?php the_permalink(); ?>" style="display:block">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'bice-course' ); ?>
							<?php else : ?>
								<img src="<?php echo esc_url( BICE_THEME_URI . '/assets/img/course-placeholder.png' ); ?>" alt="" loading="lazy">
							<?php endif; ?>
						</a>
						<div class="bz-card__body">
							<span class="bz-card__tag bz-card__tag--new"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
							<h3 class="bz-card__title" style="margin-top:12px"><a href="<?php the_permalink(); ?>" style="color:inherit;text-decoration:none"><?php the_title(); ?></a></h3>
							<div class="bz-card__meta bz-card__meta--excerpt"><span><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></span></div>
							<div class="bz-card__foot">
								<div class="bz-card__price"><small><?php echo esc_html( get_the_author() ); ?></small></div>
								<a class="bz-card__btn bz-card__btn--ghost" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read article', 'bice-lms' ); ?></a>
							</div>
						</div>
					</article>
					<?php
					$i++;
				endwhile;
				?>
			</div>
			<?php bice_bz_pagination( $wp_query ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited ?>
		<?php else : ?>
			<div class="bzcat__empty"><?php esc_html_e( 'Nothing published here yet.', 'bice-lms' ); ?></div>
		<?php endif; ?>
	</div>
</section>

<?php
bice_bz_cta();
get_footer();
