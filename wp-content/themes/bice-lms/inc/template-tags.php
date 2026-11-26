<?php
/**
 * Shared template tags for BICE LMS.
 *
 * @package BICE_LMS
 */

defined( 'ABSPATH' ) || exit;

/**
 * Generic card for the blog/archive listing (index.php).
 */
function bice_generic_card() {
	?>
	<article class="bice-course-card">
		<?php if ( has_post_thumbnail() ) : ?>
			<a class="bice-course-card__thumb" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'bice-course-card' ); ?></a>
		<?php endif; ?>
		<div class="bice-course-card__body">
			<h3 class="bice-course-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<p class="bice-mb-1" style="color:var(--bice-slate-600);font-size:14px;margin:0;"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
			<div class="bice-course-card__foot">
				<span class="bice-course-card__lessons"><?php echo esc_html( get_the_date() ); ?></span>
				<a href="<?php the_permalink(); ?>" class="bice-btn bice-btn--ghost bice-btn--sm"><?php esc_html_e( 'Read', 'bice-lms' ); ?></a>
			</div>
		</div>
	</article>
	<?php
}
