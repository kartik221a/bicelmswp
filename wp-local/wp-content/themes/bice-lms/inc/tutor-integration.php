<?php
/**
 * Tutor LMS integration: BICE course cards, queries and helpers.
 * All Tutor API calls are defensive so the theme keeps working if Tutor is off.
 *
 * @package bice-lms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether Tutor LMS is active.
 */
function bice_is_tutor_active() {
	return function_exists( 'tutor_utils' );
}

/**
 * Count lessons of a course directly from Tutor lesson posts (no fragile APIs).
 */
function bice_course_lessons_count( $course_id ) {
	// Tutor 4: lessons/quizzes hang off topic posts under the course.
	$topics = get_posts( array(
		'post_type'      => 'topics',
		'post_parent'    => (int) $course_id,
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	) );

	if ( $topics ) {
		$q = new WP_Query( array(
			'post_type'       => array( 'lesson', 'tutor_quiz', 'tutor_assignments' ),
			'post_parent__in' => $topics,
			'post_status'     => array( 'publish', 'inherit' ),
			'posts_per_page'  => -1,
			'fields'          => 'ids',
			'no_found_rows'   => false,
		) );
		return (int) $q->found_posts;
	}

	// Legacy Tutor meta fallback.
	$q = new WP_Query( array(
		'post_type'      => 'lesson',
		'post_status'    => array( 'publish', 'inherit' ),
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'no_found_rows'  => false,
		'meta_query'     => array(
			array(
				'key'   => '_tutor_course_id_for_lessons',
				'value' => (int) $course_id,
			),
		),
	) );
	return (int) $q->found_posts;
}

/**
 * Rating stars markup from Tutor ratings.
 */
function bice_course_rating_stars( $course_id ) {
	if ( ! bice_is_tutor_active() ) {
		return '';
	}
	$rating = tutor_utils()->get_course_rating( $course_id );
	if ( ! is_array( $rating ) || empty( $rating['rating_count'] ) ) {
		return '<span class="bice-stars"><span class="muted">★★★★★</span> <span>' . esc_html__( 'New', 'bice-lms' ) . '</span></span>';
	}
	$avg = (float) $rating['rating_avg'];
	$full = (int) floor( $avg + 0.5 );
	$stars = '';
	for ( $i = 1; $i <= 5; $i++ ) {
		$stars .= $i <= $full ? '★' : '<span class="muted">★</span>';
	}
	return '<span class="bice-stars" aria-label="' . esc_attr( sprintf( '%.1f / 5', $avg ) ) . '">' . $stars . '</span> <span>' . esc_html( number_format( $avg, 1 ) ) . ' (' . (int) $rating['rating_count'] . ')</span>';
}

/**
 * Price markup for a course card footer.
 */
function bice_course_price_html( $course_id ) {
	$price = null;
	if ( bice_is_tutor_active() ) {
		$price = tutor_utils()->get_course_price( $course_id );
	}
	if ( null === $price || '' === $price ) {
		return '<span class="bice-price bice-price--free">' . esc_html__( 'Free', 'bice-lms' ) . '</span>';
	}
	if ( is_string( $price ) && ! is_numeric( $price ) ) {
		// Formatted HTML/price from Tutor, strip tags to keep our own markup.
		return '<span class="bice-price">' . wp_kses_post( $price ) . '</span>';
	}
	return '<span class="bice-price">' . esc_html( bice_format_price( $price ) ) . '</span>';
}

/**
 * Course categories for a course (Tutor course-category taxonomy).
 */
function bice_course_category( $course_id, $limit = 1 ) {
	if ( ! taxonomy_exists( 'course-category' ) ) {
		return array();
	}
	$terms = get_the_terms( $course_id, 'course-category' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return array();
	}
	return array_slice( $terms, 0, $limit );
}

/**
 * Single BICE course card.
 */
function bice_course_card( $course_id ) {
	$course_id = (int) $course_id;
	$title     = get_the_title( $course_id );
	$link      = get_permalink( $course_id );
	$author    = get_userdata( get_post_field( 'post_author', $course_id ) );
	$cats      = bice_course_category( $course_id );
	$lessons   = bice_course_lessons_count( $course_id );
	$thumb     = get_the_post_thumbnail( $course_id, 'bice-course' );
	if ( ! $thumb ) {
		$thumb = '<img src="' . esc_url( BICE_THEME_URI . '/assets/img/course-placeholder.png' ) . '" alt="" loading="lazy">';
	}
	?>
	<article class="bice-course-card">
		<a class="bice-course-card__thumb" href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( $title ); ?>">
			<?php echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
		<div class="bice-course-card__body">
			<div class="bice-course-card__tags">
				<?php foreach ( $cats as $term ) : ?>
					<span class="bice-tag"><?php echo esc_html( $term->name ); ?></span>
				<?php endforeach; ?>
				<?php if ( bice_is_tutor_active() && tutor_utils()->is_course_purchasable( $course_id ) ) : ?>
					<span class="bice-tag bice-tag--black"><?php esc_html_e( 'Bestseller', 'bice-lms' ); ?></span>
				<?php endif; ?>
			</div>
			<h3 class="bice-course-card__title"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $title ); ?></a></h3>
			<div class="bice-course-card__instructor">
				<?php echo get_avatar( $author ? $author->ID : 0, 28, '', '', array( 'class' => 'bice-avatar' ) ); ?>
				<span><?php echo esc_html( $author ? $author->display_name : '' ); ?></span>
			</div>
			<div class="bice-course-card__meta">
				<?php echo bice_course_rating_stars( $course_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span>·</span>
				<span><?php echo esc_html( sprintf( _n( '%d lesson', '%d lessons', $lessons, 'bice-lms' ), $lessons ) ); ?></span>
			</div>
		</div>
		<div class="bice-course-card__footer">
			<?php echo bice_course_price_html( $course_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<a class="bice-btn bice-btn--black bice-btn--sm" href="<?php echo esc_url( $link ); ?>"><?php esc_html_e( 'View', 'bice-lms' ); ?></a>
		</div>
	</article>
	<?php
}

/**
 * Query for the homepage featured courses band.
 */
function bice_featured_courses( $limit = 6 ) {
	return new WP_Query( array(
		'post_type'           => 'courses',
		'post_status'         => 'publish',
		'posts_per_page'      => $limit,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
}

/**
 * Catalog query with GET filters: bcat (category slug), level, sort, s (search).
 */
function bice_catalog_query() {
	$args = array(
		'post_type'           => 'courses',
		'post_status'         => 'publish',
		'posts_per_page'      => 9,
		'paged'               => max( 1, (int) get_query_var( 'paged' ) ),
		'ignore_sticky_posts' => true,
	);

	// Search.
	$s = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $s ) {
		$args['s'] = $s;
	}

	// Category filter.
	$cat = isset( $_GET['bcat'] ) ? sanitize_title( wp_unslash( $_GET['bcat'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $cat && taxonomy_exists( 'course-category' ) ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'course-category',
				'field'    => 'slug',
				'terms'    => $cat,
			),
		);
	}

	// Level filter (Tutor stores this in post meta).
	$level = isset( $_GET['level'] ) ? sanitize_key( wp_unslash( $_GET['level'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( in_array( $level, array( 'beginner', 'intermediate', 'advanced' ), true ) ) {
		$args['meta_query'] = array(
			array(
				'key'   => '_tutor_course_level',
				'value' => $level,
			),
		);
	}

	// Sort.
	$sort = isset( $_GET['sort'] ) ? sanitize_key( wp_unslash( $_GET['sort'] ) ) : 'newest'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( 'price-asc' === $sort ) {
		$args['meta_key'] = '_tutor_course_price';
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'ASC';
	} elseif ( 'price-desc' === $sort ) {
		$args['meta_key'] = '_tutor_course_price';
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'DESC';
	} elseif ( 'title' === $sort ) {
		$args['orderby'] = 'title';
		$args['order']   = 'ASC';
	}

	return new WP_Query( $args );
}

/**
 * Current URL with replaced/added query args (for filter links).
 */
function bice_catalog_url( $overrides = array() ) {
	$params = $_GET; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	foreach ( $overrides as $k => $v ) {
		if ( '' === $v || null === $v ) {
			unset( $params[ $k ] );
		} else {
			$params[ $k ] = $v;
		}
	}
	unset( $params['paged'] );
	$url = get_permalink();
	if ( ! empty( $params ) ) {
		$url = add_query_arg( array_map( 'rawurlencode', array_map( 'strval', $params ) ), $url );
	}
	return $url;
}
