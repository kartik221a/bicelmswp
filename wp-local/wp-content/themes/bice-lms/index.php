<?php
/**
 * Blog / archive fallback in the BICE design.
 *
 * @package bice-lms
 */

get_header();
?>
<section class="bice-page-hero">
	<div class="bice-container">
		<div class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a> / <?php esc_html_e( 'Updates', 'bice-lms' ); ?></div>
		<h1><?php echo is_home() ? esc_html__( 'From the BICE desk', 'bice-lms' ) : get_the_archive_title(); ?></h1>
		<p><?php echo is_home() ? esc_html__( 'Playbooks, course announcements and career notes from the BICE faculty.', 'bice-lms' ) : wp_kses_post( get_the_archive_description() ); ?></p>
	</div>
</section>

<section class="bice-section">
	<div class="bice-container">
		<?php if ( have_posts() ) : ?>
			<div class="bice-courses-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article class="bice-course-card">
						<a class="bice-course-card__thumb" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'bice-course' ); ?>
							<?php else : ?>
								<img src="<?php echo esc_url( BICE_THEME_URI . '/assets/img/course-placeholder.png' ); ?>" alt="">
							<?php endif; ?>
						</a>
						<div class="bice-course-card__body">
							<div class="bice-course-card__tags"><span class="bice-tag"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span></div>
							<h3 class="bice-course-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<div class="bice-course-card__meta"><span><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></span></div>
						</div>
					</article>
					<?php
				endwhile;
				?>
			</div>
			<div class="bice-pagination">
				<?php echo paginate_links( array( 'prev_text' => '←', 'next_text' => '→' ) ); // phpcs:ignore ?>
			</div>
		<?php else : ?>
			<div class="bice-alert"><?php esc_html_e( 'Nothing published here yet.', 'bice-lms' ); ?></div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
