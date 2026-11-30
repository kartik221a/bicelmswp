<?php
/**
 * Front page: BICE homepage per the Stitch red/white/black design.
 *
 * @package bice-lms
 */

get_header();

$eyebrow = get_theme_mod( 'bice_hero_eyebrow', 'NEW EXECUTIVE CURRICULUM 2026' );
$hero_img = get_theme_mod( 'bice_hero_image', BICE_THEME_URI . '/assets/img/hero-portrait.png' );
?>

<!-- ============ HERO ============ -->
<section class="bice-hero">
	<div class="bice-container">
		<div class="bice-hero__grid">
			<div>
				<span class="bice-eyebrow">● <?php echo esc_html( $eyebrow ); ?></span>
				<h1 class="bice-hero__title"><?php echo bice_hero_title_html( get_theme_mod( 'bice_hero_title', '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1>
				<p class="bice-hero__sub"><?php echo esc_html( get_theme_mod( 'bice_hero_sub', '' ) ); ?></p>
				<div class="bice-hero__cta">
					<a class="bice-btn bice-btn--primary" href="<?php echo esc_url( home_url( '/sign-in' ) ); ?>"><?php esc_html_e( 'Start learning free', 'bice-lms' ); ?> →</a>
					<a class="bice-btn bice-btn--outline" href="<?php echo esc_url( home_url( '/courses' ) ); ?>"><?php esc_html_e( 'Explore courses', 'bice-lms' ); ?></a>
				</div>
				<div class="bice-hero__trust">
					<span class="tick">✓</span>
					<?php esc_html_e( 'Direct syllabus accreditation vetted by senior staff & tech directors worldwide', 'bice-lms' ); ?>
				</div>
			</div>
			<div class="bice-hero__media">
				<img src="<?php echo esc_url( $hero_img ); ?>" alt="<?php esc_attr_e( 'BICE learner', 'bice-lms' ); ?>" loading="eager">
				<div class="bice-hero__badge">
					<span class="dot">●</span> <?php esc_html_e( 'VERIFIED FACULTY', 'bice-lms' ); ?>
					<strong><?php esc_html_e( '10+ Institutional credit', 'bice-lms' ); ?></strong>
					<?php esc_html_e( 'The most rigorous cohort-based training on the market', 'bice-lms' ); ?>
				</div>
			</div>
		</div>

		<div class="bice-stats">
			<div class="bice-stat">
				<div class="bice-stat__num"><?php echo esc_html( get_theme_mod( 'bice_stat1_num', '50K+' ) ); ?></div>
				<div class="bice-stat__label"><?php echo esc_html( get_theme_mod( 'bice_stat1_label', '' ) ); ?></div>
			</div>
			<div class="bice-stat">
				<div class="bice-stat__num"><?php echo esc_html( get_theme_mod( 'bice_stat2_num', '200+' ) ); ?></div>
				<div class="bice-stat__label"><?php echo esc_html( get_theme_mod( 'bice_stat2_label', '' ) ); ?></div>
			</div>
			<div class="bice-stat">
				<div class="bice-stat__num"><?php echo esc_html( get_theme_mod( 'bice_stat3_num', '4.8/5' ) ); ?></div>
				<div class="bice-stat__label"><?php echo esc_html( get_theme_mod( 'bice_stat3_label', '' ) ); ?></div>
			</div>
		</div>
	</div>
</section>

<!-- ============ FEATURED COURSES (dark band) ============ -->
<section class="bice-section bice-section--dark bice-band-dark">
	<div class="bice-container">
		<div class="bice-band-dark__head">
			<div>
				<h2><?php esc_html_e( 'Featured courses', 'bice-lms' ); ?></h2>
				<p style="color:#a8a8a8;margin:0;max-width:560px;"><?php esc_html_e( 'Curated, intensive, industry programs led by active practitioners.', 'bice-lms' ); ?></p>
			</div>
			<a class="bice-btn bice-btn--white" href="<?php echo esc_url( home_url( '/courses' ) ); ?>"><?php esc_html_e( 'View all courses', 'bice-lms' ); ?> →</a>
		</div>

		<?php $featured = bice_featured_courses( 6 ); ?>
		<?php if ( $featured->have_posts() ) : ?>
			<div class="bice-courses-grid">
				<?php
				while ( $featured->have_posts() ) {
					$featured->the_post();
					bice_course_card( get_the_ID() );
				}
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<p style="color:#a8a8a8;"><?php esc_html_e( 'Courses are being prepared — check back shortly.', 'bice-lms' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<!-- ============ WHY BICE ============ -->
<section class="bice-section">
	<div class="bice-container">
		<div class="bice-section-head">
			<span class="bice-eyebrow"><?php esc_html_e( 'Why BICE', 'bice-lms' ); ?></span>
			<h2><?php esc_html_e( 'Engineered for tangible career trajectory', 'bice-lms' ); ?></h2>
			<p style="color:var(--bice-gray-500);"><?php esc_html_e( 'Not another video library. Real feedback, real projects, real outcomes — the most rigorous cohort-based training on the market.', 'bice-lms' ); ?></p>
		</div>

		<div class="bice-features">
			<div class="bice-feature">
				<div class="bice-feature__icon">
					<svg viewBox="0 0 24 24"><path d="M12 2 2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
				</div>
				<h3><?php esc_html_e( 'Cohort-based learning', 'bice-lms' ); ?></h3>
				<p><?php esc_html_e( 'Learn alongside a vetted peer group with live critique sessions from faculty, not pre-recorded monologues.', 'bice-lms' ); ?></p>
			</div>
			<div class="bice-feature">
				<div class="bice-feature__icon">
					<svg viewBox="0 0 24 24"><path d="M14.7 6.3a4.5 4.5 0 0 0-6.4 6.4l-6 6L4 20l1.3-1.3L7 20.4l1.3-1.3-1.6-1.7 4.9-4.9"/><path d="M17.5 10.5 21 7l-2-2-3.5 3.5"/><path d="M9 15l-3 3"/></svg>
				</div>
				<h3><?php esc_html_e( 'Hands-on curriculum', 'bice-lms' ); ?></h3>
				<p><?php esc_html_e( 'Every module ships with production-grade projects, code reviews and rubrics used by hiring teams.', 'bice-lms' ); ?></p>
			</div>
			<div class="bice-feature">
				<div class="bice-feature__icon">
					<svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="5"/><path d="M8.5 13 7 22l5-3 5 3-1.5-9"/></svg>
				</div>
				<h3><?php esc_html_e( 'Verified certificates', 'bice-lms' ); ?></h3>
				<p><?php esc_html_e( 'Industry-recognized certificates with verifiable credentials that recruiters can check in one click.', 'bice-lms' ); ?></p>
			</div>
		</div>
	</div>
</section>

<!-- ============ MENTORS ============ -->
<?php
$instructors = get_users( array(
	'role__in' => array( 'tutor_instructor', 'administrator' ),
	'number'   => 4,
) );
if ( ! empty( $instructors ) ) :
	?>
	<section class="bice-section bice-section--gray">
		<div class="bice-container">
			<div class="bice-section-head">
				<span class="bice-eyebrow"><?php esc_html_e( 'Mentors', 'bice-lms' ); ?></span>
				<h2><?php esc_html_e( 'Learn from active practitioners', 'bice-lms' ); ?></h2>
				<p style="color:var(--bice-gray-500);"><?php esc_html_e( 'Direct syllabus accreditation vetted by senior staff and tech directors worldwide.', 'bice-lms' ); ?></p>
			</div>
			<div class="bice-mentors">
				<?php foreach ( $instructors as $inst ) : ?>
					<div class="bice-mentor">
						<?php echo get_avatar( $inst->ID, 72, '', $inst->display_name ); ?>
						<div class="bice-mentor__name"><?php echo esc_html( $inst->display_name ); ?></div>
						<div class="bice-mentor__role"><?php echo esc_html( get_the_author_meta( 'description', $inst->ID ) ? wp_trim_words( get_the_author_meta( 'description', $inst->ID ), 10 ) : __( 'Lead instructor', 'bice-lms' ) ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<!-- ============ CTA ============ -->
<section class="bice-section">
	<div class="bice-container">
		<div class="bice-cta">
			<div>
				<h2><?php esc_html_e( 'Ready to move your career forward?', 'bice-lms' ); ?></h2>
				<p><?php esc_html_e( 'Join thousands of learners already inside the BICE cohort.', 'bice-lms' ); ?></p>
			</div>
			<div style="display:flex;gap:14px;flex-wrap:wrap;">
				<a class="bice-btn bice-btn--primary" href="<?php echo esc_url( home_url( '/sign-in' ) ); ?>"><?php esc_html_e( 'Get started free', 'bice-lms' ); ?></a>
				<a class="bice-btn bice-btn--outline" href="<?php echo esc_url( home_url( '/courses' ) ); ?>"><?php esc_html_e( 'Browse courses', 'bice-lms' ); ?></a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
