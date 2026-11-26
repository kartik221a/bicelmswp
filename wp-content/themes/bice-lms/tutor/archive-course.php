<?php
/**
 * Course catalogue (archive) - premium BICE grid with search & filters.
 *
 * Theme override of Tutor LMS templates/archive-course.php.
 * Tutor's filter bar remains functional; the grid uses the BICE design system.
 *
 * @package BICE_LMS
 */

defined( 'ABSPATH' ) || exit;

tutor_utils()->tutor_custom_header();
?>

<section class="bice-hero" style="padding:64px 0 48px;">
	<div class="bice-container bice-hero__inner">
		<span class="bice-hero__eyebrow"><?php esc_html_e( 'Course catalogue', 'bice-lms' ); ?></span>
		<h1 class="bice-hero__title" style="font-size:clamp(1.9rem,4vw,2.6rem);"><?php esc_html_e( 'Find your next skill', 'bice-lms' ); ?></h1>
		<p class="bice-hero__sub" style="font-size:16px;"><?php esc_html_e( 'Structured video courses with notes, practice files, quizzes and certificates - from beginner Excel to advanced Power BI.', 'bice-lms' ); ?></p>
	</div>
</section>

<section class="bice-section" style="padding-top:40px;">
	<div class="bice-container">
		<?php
		// Tutor's working search + filter machinery (free-text search, categories, level).
		if ( tutor_utils()->get_option( 'course_filters' ) || tutor_utils()->get_option( 'default_course_category', '' ) ) {
			tutor_load_template( 'course-filter.course-archive-filter-bar' );
		}
		?>
		<div style="height:32px;"></div>

		<?php if ( have_posts() ) : ?>
			<div class="bice-cards-grid" id="tutor-course-list-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'inc/template-parts/course-card' );
				endwhile;
				?>
			</div>
			<div class="bice-mt-4"><?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?></div>
		<?php else : ?>
			<div class="bice-faq bice-mb-2">
				<div class="bice-faq__item is-open">
					<div class="bice-faq__q"><?php esc_html_e( 'No courses match your filters', 'bice-lms' ); ?></div>
					<div class="bice-faq__a"><?php esc_html_e( 'Try clearing the search box or selecting a different category/level. New courses are added regularly.', 'bice-lms' ); ?></div>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
tutor_utils()->tutor_custom_footer();
