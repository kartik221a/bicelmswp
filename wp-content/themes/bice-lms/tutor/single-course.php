<?php
/**
 * Course landing page - premium BICE layout.
 *
 * Theme override of Tutor LMS templates/single-course.php.
 * Reuses Tutor's working template parts (entry box, curriculum, reviews) so
 * WooCommerce pricing, add-to-cart, previews and enrolment keep functioning.
 *
 * @package BICE_LMS
 */

defined( 'ABSPATH' ) || exit;

use Tutor\Models\EnrollmentModel;

$course_id     = get_the_ID();
$course_rating = tutor_utils()->get_course_rating( $course_id );
$is_enrolled   = EnrollmentModel::is_enrolled( $course_id, get_current_user_id() );

$level        = get_post_meta( $course_id, '_tutor_course_level', true );
$level_labels = array(
	'beginner'     => __( 'Beginner', 'bice-lms' ),
	'intermediate' => __( 'Intermediate', 'bice-lms' ),
	'expert'       => __( 'Advanced', 'bice-lms' ),
);
$level_label  = $level_labels[ $level ] ?? '';

$lesson_count = tutor_utils()->get_lesson_count( $course_id );
$duration     = get_tutor_course_duration_context( $course_id );
$course_cats  = get_the_terms( $course_id, 'course-category' );

tutor_utils()->tutor_custom_header();
?>

<section class="bice-course-hero">
	<div class="bice-container">
		<div class="bice-course-hero__crumbs">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'bice-lms' ); ?></a>
			<span>/</span>
			<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>"><?php esc_html_e( 'Courses', 'bice-lms' ); ?></a>
			<span>/</span>
			<?php if ( $course_cats && ! is_wp_error( $course_cats ) ) : ?>
				<a href="<?php echo esc_url( get_term_link( $course_cats[0] ) ); ?>"><?php echo esc_html( $course_cats[0]->name ); ?></a>
			<?php endif; ?>
		</div>

		<div class="bice-course-hero__grid">
			<div class="bice-course-hero__info">
				<div class="bice-course-hero__badges">
					<?php if ( $level_label ) : ?>
						<span class="bice-badge bice-badge--level"><?php echo esc_html( $level_label ); ?></span>
					<?php endif; ?>
					<?php if ( $course_rating->rating_count > 0 ) : ?>
						<span class="bice-stars"><?php echo esc_html( str_repeat( "\u{2605}", (int) round( $course_rating->rating_avg ) ) ); ?></span>
						<span class="bice-course-hero__ratingmeta">
							<?php
							echo esc_html( number_format( (float) $course_rating->rating_avg, 1 ) );
							/* translators: %d: rating count */
							echo esc_html( sprintf( ' (%d)', $course_rating->rating_count ) );
							?>
						</span>
					<?php endif; ?>
				</div>

				<h1 class="bice-course-hero__title"><?php echo esc_html( get_the_title( $course_id ) ); ?></h1>
				<p class="bice-course-hero__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $course_id ), 40 ) ); ?></p>

				<div class="bice-course-hero__facts">
					<span>&#127916; <?php echo esc_html( sprintf( _n( '%d lesson', '%d lessons', $lesson_count, 'bice-lms' ), $lesson_count ) ); ?></span>
					<?php if ( $duration ) : ?><span>&#9201; <?php echo esc_html( $duration ); ?></span><?php endif; ?>
					<span>&#127942; <?php esc_html_e( 'Certificate', 'bice-lms' ); ?></span>
					<span>&#128196; <?php esc_html_e( 'Practice files', 'bice-lms' ); ?></span>
				</div>

				<div class="bice-course-hero__instructor">
					<?php
					$instructor = get_userdata( (int) get_post_meta( $course_id, '_tutor_course_instructor', true ) ?: 0 );
					if ( ! $instructor && function_exists( 'tutor_utils' ) ) {
						$instructors = tutor_utils()->get_instructors_by_course( $course_id );
						if ( $instructors && count( $instructors ) ) {
							$instructor = get_userdata( $instructors[0]->ID );
						}
					}
					if ( $instructor ) :
						?>
						<?php echo get_avatar( $instructor->ID, 40 ); ?>
						<div>
							<div class="bice-course-hero__instname"><?php echo esc_html( $instructor->display_name ); ?></div>
							<div class="bice-course-hero__instrole"><?php esc_html_e( 'Instructor', 'bice-lms' ); ?></div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<div class="bice-container bice-course-layout">
	<main class="bice-course-main">
		<?php if ( $is_enrolled ) : ?>
			<div class="bice-dash-card bice-mb-3">
				<?php tutor_load_template( 'single.course.continue-lesson' ); ?>
			</div>
		<?php endif; ?>

		<?php if ( apply_filters( 'tutor_course_has_video', tutor_utils()->has_video_in_single(), $course_id ) ) : ?>
			<div class="bice-dash-card bice-mb-3 bice-course-preview">
				<?php tutor_course_video(); ?>
				<p class="bice-mt-2" style="color:var(--bice-slate-400);font-size:13px;"><?php esc_html_e( 'Course introduction video', 'bice-lms' ); ?></p>
			</div>
		<?php else : ?>
			<div class="bice-dash-card bice-mb-3 bice-course-preview">
				<?php get_tutor_course_thumbnail(); ?>
			</div>
		<?php endif; ?>

		<section class="bice-course-section">
			<h2><?php esc_html_e( 'About this course', 'bice-lms' ); ?></h2>
			<div class="bice-course-section__body"><?php echo apply_filters( 'the_content', get_post_field( 'post_content', $course_id ) ); // phpcs:ignore ?></div>
		</section>

		<?php
		$benefits = tutor_utils()->get_course_benefits( $course_id );
		if ( $benefits && count( $benefits ) ) :
			?>
			<section class="bice-course-section">
				<h2><?php esc_html_e( 'What you will learn', 'bice-lms' ); ?></h2>
				<ul class="bice-checklist">
					<?php foreach ( $benefits as $benefit ) : ?>
						<li><?php echo esc_html( $benefit ); ?></li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<section class="bice-course-section" id="course-curriculum">
			<h2><?php esc_html_e( 'Course curriculum', 'bice-lms' ); ?></h2>
			<p class="bice-course-section__hint"><?php esc_html_e( 'Explore every module before you buy. Marked lessons are free previews.', 'bice-lms' ); ?></p>
			<?php tutor_load_template( 'single.course.course-content', array( 'course_id' => $course_id ) ); ?>
		</section>

		<?php
		$requirements = tutor_utils()->get_course_requirements( $course_id );
		if ( $requirements && count( $requirements ) ) :
			?>
			<section class="bice-course-section">
				<h2><?php esc_html_e( 'Requirements', 'bice-lms' ); ?></h2>
				<ul class="bice-dotlist">
					<?php foreach ( $requirements as $req ) : ?>
						<li><?php echo esc_html( $req ); ?></li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<?php
		$audience = tutor_utils()->get_course_target_audience( $course_id );
		if ( $audience && count( $audience ) ) :
			?>
			<section class="bice-course-section">
				<h2><?php esc_html_e( 'Who this course is for', 'bice-lms' ); ?></h2>
				<ul class="bice-dotlist">
					<?php foreach ( $audience as $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<section class="bice-course-section">
			<h2><?php esc_html_e( 'Included in this course', 'bice-lms' ); ?></h2>
			<?php tutor_load_template( 'single.course.material-includes', array( 'course_id' => $course_id ) ); ?>
		</section>

		<section class="bice-course-section">
			<h2><?php esc_html_e( 'Student reviews', 'bice-lms' ); ?></h2>
			<?php tutor_load_template( 'single.course.reviews', array( 'course_id' => $course_id ) ); ?>
		</section>

		<section class="bice-course-section">
			<h2><?php esc_html_e( 'Meet your instructor', 'bice-lms' ); ?></h2>
			<?php tutor_load_template( 'single.course.instructors', array( 'course_id' => $course_id ) ); ?>
		</section>
	</main>

	<aside class="bice-course-aside">
		<div class="bice-course-entry">
			<?php tutor_load_template( 'single.course.course-entry-box' ); ?>
		</div>

		<div class="bice-dash-card bice-mt-3">
			<h3 style="font-size:15px;margin-bottom:12px;"><?php esc_html_e( 'This course includes', 'bice-lms' ); ?></h3>
			<ul class="bice-includes">
				<li>&#127916; <?php echo esc_html( sprintf( _n( '%d on-demand lesson', '%d on-demand lessons', $lesson_count, 'bice-lms' ), $lesson_count ) ); ?></li>
				<?php if ( $duration ) : ?><li>&#9201; <?php echo esc_html( $duration ); ?> <?php esc_html_e( 'of video', 'bice-lms' ); ?></li><?php endif; ?>
				<li>&#128196; <?php esc_html_e( 'Downloadable notes & practice files', 'bice-lms' ); ?></li>
				<li>&#9997; <?php esc_html_e( 'Quizzes and assignments', 'bice-lms' ); ?></li>
				<li>&#127942; <?php esc_html_e( 'Completion certificate', 'bice-lms' ); ?></li>
				<li>&#128274; <?php esc_html_e( 'Lifetime access after enrolment', 'bice-lms' ); ?></li>
			</ul>
		</div>

		<?php if ( ! is_user_logged_in() ) : ?>
			<div class="bice-dash-card bice-mt-3">
				<p style="font-size:14px;color:var(--bice-slate-600);"><?php esc_html_e( 'Already have an account?', 'bice-lms' ); ?></p>
				<a href="#" class="bice-login-trigger bice-btn bice-btn--ghost bice-btn--block"><?php esc_html_e( 'Log in', 'bice-lms' ); ?></a>
			</div>
		<?php endif; ?>
	</aside>
</div>

<?php
tutor_utils()->tutor_custom_footer();
