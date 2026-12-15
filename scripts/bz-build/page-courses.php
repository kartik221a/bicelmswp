<?php
/**
 * Template Name: BICE — Courses Catalog (3D edition)
 * Dark glass catalog: page hero, live count-up stats, marquee, filter
 * sidebar + bz-styled course cards with live Tutor/WooCommerce data.
 *
 * @package bice-lms
 */

get_header();

$selected_cat   = isset( $_GET['bcat'] ) ? sanitize_title( wp_unslash( $_GET['bcat'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$selected_level = isset( $_GET['level'] ) ? sanitize_key( wp_unslash( $_GET['level'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$selected_sort  = isset( $_GET['sort'] ) ? sanitize_key( wp_unslash( $_GET['sort'] ) ) : 'newest'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$search         = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$cats = taxonomy_exists( 'course-category' ) ? get_terms( array(
	'taxonomy'   => 'course-category',
	'hide_empty' => false,
) ) : array();

bice_bz_page_hero( array(
	'crumb'   => array(
		array( get_bloginfo( 'name' ), home_url( '/' ) ),
		array( __( 'Courses', 'bice-lms' ), '' ),
	),
	'eyebrow' => __( 'Course catalog', 'bice-lms' ),
	'title'   => __( 'Master', 'bice-lms' ) . ' <span class="bz-grad">' . esc_html__( 'high-impact skills', 'bice-lms' ) . '</span>.',
	'sub'     => __( 'Curated, intensive, industry programs led by active practitioners — every course ships with a graded capstone and a verifiable certificate.', 'bice-lms' ),
	'buttons' => array(
		array( __( 'Explore the catalog', 'bice-lms' ), '#catalog', false ),
		array( __( 'Start learning free', 'bice-lms' ), '/sign-in', true ),
	),
) );

// Live stats from the database — no invented numbers.
$course_counts = wp_count_posts( 'courses' );
$course_total  = isset( $course_counts->publish ) ? (int) $course_counts->publish : 0;
$lessons_total = 0;
$all_course_ids = get_posts( array(
	'post_type'      => 'courses',
	'post_status'    => 'publish',
	'numberposts'    => -1,
	'fields'         => 'ids',
	'no_found_rows'  => true,
) );
foreach ( $all_course_ids as $cid ) {
	$lessons_total += (int) bice_course_lessons_count( $cid );
}
$user_counts = count_users();
$learner_total = isset( $user_counts['total_users'] ) ? (int) $user_counts['total_users'] : 0;

bice_bz_stats( array(
	array( max( $course_total, 1 ), '+', 0, __( 'Rigorous courses & hands-on tracks', 'bice-lms' ) ),
	array( max( $lessons_total, 1 ), '+', 0, __( 'Lessons with graded capstones', 'bice-lms' ) ),
	array( max( $learner_total, 1 ), '+', 0, __( 'Learners already inside the cohort', 'bice-lms' ) ),
) );

bice_bz_marquee();
?>

<section class="bzcat" id="catalog" data-bz-root>
	<div class="bzcat__inner">

		<!-- Filters -->
		<aside class="bzcat__side" data-bzr style="--d:0">
			<h4><?php esc_html_e( 'Search', 'bice-lms' ); ?></h4>
			<form method="get" action="<?php echo esc_url( get_permalink() ); ?>">
				<input class="bzcat__input" type="text" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search courses…', 'bice-lms' ); ?>">
				<?php if ( $selected_cat ) : ?>
					<input type="hidden" name="bcat" value="<?php echo esc_attr( $selected_cat ); ?>">
				<?php endif; ?>
				<?php if ( $selected_level ) : ?>
					<input type="hidden" name="level" value="<?php echo esc_attr( $selected_level ); ?>">
				<?php endif; ?>
			</form>

			<h4><?php esc_html_e( 'Course categories', 'bice-lms' ); ?></h4>
			<?php if ( is_array( $cats ) && ! empty( $cats ) ) : ?>
				<?php foreach ( $cats as $term ) : ?>
					<label class="bzcat__check">
						<input type="checkbox" <?php checked( $selected_cat, $term->slug ); ?> onchange="window.location.href='<?php echo esc_js( bice_catalog_url( array( 'bcat' => $selected_cat === $term->slug ? '' : $term->slug ) ) ); ?>'">
						<span><?php echo esc_html( $term->name ); ?></span>
						<span class="bzcat__count"><?php echo (int) $term->count; ?></span>
					</label>
				<?php endforeach; ?>
			<?php else : ?>
				<span style="font-size:13px;color:#6f6f78;"><?php esc_html_e( 'No categories yet.', 'bice-lms' ); ?></span>
			<?php endif; ?>

			<h4><?php esc_html_e( 'Difficulty level', 'bice-lms' ); ?></h4>
			<div class="bzcat__pills">
				<?php
				$levels = array(
					'beginner'     => __( 'Beginner', 'bice-lms' ),
					'intermediate' => __( 'Intermediate', 'bice-lms' ),
					'advanced'     => __( 'Advanced', 'bice-lms' ),
				);
				foreach ( $levels as $key => $label ) :
					?>
					<a class="bzcat__pill <?php echo $selected_level === $key ? 'is-active' : ''; ?>"
						href="<?php echo esc_url( bice_catalog_url( array( 'level' => $selected_level === $key ? '' : $key ) ) ); ?>">
						<?php echo esc_html( $label ); ?>
					</a>
				<?php endforeach; ?>
			</div>

			<h4><?php esc_html_e( 'Reset', 'bice-lms' ); ?></h4>
			<a class="bzcat__clear" href="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'Clear all filters', 'bice-lms' ); ?></a>
		</aside>

		<!-- Grid -->
		<div>
			<?php $catalog = bice_catalog_query(); ?>
			<div class="bzcat__bar" data-bzr style="--d:1">
				<span class="bzcat__count">
					<?php
					printf(
						/* translators: %1$s: shown count, %2$s: total count */
						esc_html__( 'Showing %1$s of %2$s courses', 'bice-lms' ),
						'<strong>' . (int) $catalog->post_count . '</strong>',
						'<strong>' . (int) $catalog->found_posts . '</strong>'
					);
					?>
				</span>
				<label class="bzcat__sort">
					<?php esc_html_e( 'Sort by', 'bice-lms' ); ?>
					<select onchange="window.location.href=this.value;">
						<option value="<?php echo esc_url( bice_catalog_url( array( 'sort' => 'newest' ) ) ); ?>" <?php selected( $selected_sort, 'newest' ); ?>><?php esc_html_e( 'Newest', 'bice-lms' ); ?></option>
						<option value="<?php echo esc_url( bice_catalog_url( array( 'sort' => 'price-asc' ) ) ); ?>" <?php selected( $selected_sort, 'price-asc' ); ?>><?php esc_html_e( 'Price: low to high', 'bice-lms' ); ?></option>
						<option value="<?php echo esc_url( bice_catalog_url( array( 'sort' => 'price-desc' ) ) ); ?>" <?php selected( $selected_sort, 'price-desc' ); ?>><?php esc_html_e( 'Price: high to low', 'bice-lms' ); ?></option>
						<option value="<?php echo esc_url( bice_catalog_url( array( 'sort' => 'title' ) ) ); ?>" <?php selected( $selected_sort, 'title' ); ?>><?php esc_html_e( 'Title A–Z', 'bice-lms' ); ?></option>
					</select>
				</label>
			</div>

			<?php if ( $catalog->have_posts() ) : ?>
				<div class="bzcat__grid">
					<?php
					$i = 0;
					while ( $catalog->have_posts() ) {
						$catalog->the_post();
						bice_bz_course_card( get_the_ID(), $i );
						$i++;
					}
					wp_reset_postdata();
					?>
				</div>
				<?php bice_bz_pagination( $catalog ); ?>
			<?php else : ?>
				<div class="bzcat__empty"><?php esc_html_e( 'No courses match these filters yet — try clearing them.', 'bice-lms' ); ?></div>
			<?php endif; ?>
		</div>

	</div>
</section>

<?php
bice_bz_cta();
get_footer();
