<?php
/**
 * Template Name: BICE — Courses Catalog
 * The course catalog with the BICE filter sidebar and grid.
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
?>
<section class="bice-page-hero">
	<div class="bice-container">
		<div class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a> / <?php esc_html_e( 'Courses', 'bice-lms' ); ?></div>
		<h1>All Courses<span style="color:var(--bice-red)">.</span></h1>
		<p><?php esc_html_e( 'Master high-impact craft led by verified industry practitioners. Uncompromising technical rigor designed for ambitious, unstoppable careers.', 'bice-lms' ); ?></p>
	</div>
</section>

<section class="bice-section" style="padding-top:48px;">
	<div class="bice-container">
		<div class="bice-catalog">

			<!-- Filters -->
			<aside class="bice-filters">
				<h4><?php esc_html_e( 'Search', 'bice-lms' ); ?></h4>
				<form method="get" action="<?php echo esc_url( get_permalink() ); ?>">
					<input type="text" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search courses…', 'bice-lms' ); ?>">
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
						<label class="bice-check">
							<input type="checkbox" <?php checked( $selected_cat, $term->slug ); ?> onchange="window.location.href='<?php echo esc_js( bice_catalog_url( array( 'bcat' => $selected_cat === $term->slug ? '' : $term->slug ) ) ); ?>'">
							<span><?php echo esc_html( $term->name ); ?></span>
							<span class="count"><?php echo (int) $term->count; ?></span>
						</label>
					<?php endforeach; ?>
				<?php else : ?>
					<span style="font-size:13px;color:var(--bice-gray-500);"><?php esc_html_e( 'No categories yet.', 'bice-lms' ); ?></span>
				<?php endif; ?>

				<h4><?php esc_html_e( 'Difficulty level', 'bice-lms' ); ?></h4>
				<div class="bice-pills">
					<?php
					$levels = array(
						'beginner'     => __( 'Beginner', 'bice-lms' ),
						'intermediate' => __( 'Intermediate', 'bice-lms' ),
						'advanced'     => __( 'Advanced', 'bice-lms' ),
					);
					foreach ( $levels as $key => $label ) :
						?>
						<a class="bice-pill <?php echo $selected_level === $key ? 'is-active' : ''; ?>"
							href="<?php echo esc_url( bice_catalog_url( array( 'level' => $selected_level === $key ? '' : $key ) ) ); ?>">
							<?php echo esc_html( $label ); ?>
						</a>
					<?php endforeach; ?>
				</div>

				<h4><?php esc_html_e( 'Reset', 'bice-lms' ); ?></h4>
				<a class="bice-btn bice-btn--outline bice-btn--sm bice-btn--block" href="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'Clear all filters', 'bice-lms' ); ?></a>
			</aside>

			<!-- Grid -->
			<div>
				<?php $catalog = bice_catalog_query(); ?>
				<div class="bice-catalog__bar">
					<span class="count">
						<?php
						printf(
							/* translators: %1$s: shown count, %2$s: total count */
							esc_html__( 'Showing %1$s of %2$s courses', 'bice-lms' ),
							'<strong>' . (int) $catalog->post_count . '</strong>',
							'<strong>' . (int) $catalog->found_posts . '</strong>'
						);
						?>
					</span>
					<label class="bice-sort">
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
					<div class="bice-courses-grid" style="grid-template-columns:repeat(2,1fr);">
						<?php
						while ( $catalog->have_posts() ) {
							$catalog->the_post();
							bice_course_card( get_the_ID() );
						}
						wp_reset_postdata();
						?>
					</div>
					<div class="bice-pagination">
						<?php
						echo paginate_links( array(
							'total'     => $catalog->max_num_pages,
							'current'   => max( 1, (int) get_query_var( 'paged' ) ),
							'prev_text' => '←',
							'next_text' => '→',
						) );
						?>
					</div>
				<?php else : ?>
					<div class="bice-alert"><?php esc_html_e( 'No courses match these filters yet — try clearing them.', 'bice-lms' ); ?></div>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>
<?php
get_footer();
