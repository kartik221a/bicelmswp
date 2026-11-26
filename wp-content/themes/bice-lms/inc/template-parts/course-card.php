<?php
/**
 * Course card - used on the homepage grid and the course archive.
 *
 * Expects $args['course'] (WP_Post) or falls back to the current post.
 *
 * @package BICE_LMS
 */

defined( 'ABSPATH' ) || exit;

$course  = $args['course'] ?? get_post( get_the_ID() );
if ( ! $course || 'courses' !== $course->post_type ) {
	return;
}

$course_id = (int) $course->ID;
$permalink = get_permalink( $course_id );
$thumb     = get_the_post_thumbnail( $course_id, 'bice-course-card' );

// Pricing - works with both WooCommerce monetisation and Tutor native pricing.
$price_html = '';
$price_type = '';

if ( function_exists( 'tutor_utils' ) ) {
	$is_free = tutor_utils()->is_course_free( $course_id );
	if ( class_exists( 'WooCommerce' ) && ! $is_free ) {
		$product_id = tutor_utils()->get_course_product_id( $course_id );
		$product    = $product_id ? wc_get_product( $product_id ) : false;
		if ( $product ) {
			$price_html = wc_price( $product->get_price() );
			$reg_price  = $product->get_regular_price();
			$sale_price = $product->get_sale_price();
			if ( $reg_price && $sale_price && (float) $sale_price < (float) $reg_price ) {
				$price_html = wc_price( $sale_price ) . '<span class="bice-price-strike">' . wc_price( $reg_price ) . '</span>';
			}
			$price_type = 'paid';
		}
	} elseif ( $is_free ) {
		$price_html = esc_html__( 'Free', 'bice-lms' );
		$price_type = 'free';
	}
}

// Lesson count and level from Tutor meta.
$lesson_count = function_exists( 'tutor_utils' ) ? tutor_utils()->get_lesson_count( $course_id ) : 0;
$level        = get_post_meta( $course_id, '_tutor_course_level', true );
$level_labels = array(
	'beginner'     => __( 'Beginner', 'bice-lms' ),
	'intermediate' => __( 'Intermediate', 'bice-lms' ),
	'expert'       => __( 'Advanced', 'bice-lms' ),
);
$level_label  = $level_labels[ $level ] ?? '';
?>
<article class="bice-course-card">
	<a class="bice-course-card__thumb" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( get_the_title( $course ) ); ?>">
		<?php
		if ( $thumb ) {
			echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput -- core thumbnail markup.
		} else {
			echo '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-family:var(--bice-font-display);font-weight:800;font-size:40px;color:var(--bice-primary-500);">' . esc_html( mb_substr( get_the_title( $course ), 0, 1 ) ) . '</div>';
		}
		?>
	</a>
	<div class="bice-course-card__body">
		<div class="bice-course-card__meta">
			<?php if ( $level_label ) : ?>
				<span class="bice-badge bice-badge--level"><?php echo esc_html( $level_label ); ?></span>
			<?php endif; ?>
			<?php if ( 'free' === $price_type ) : ?>
				<span class="bice-badge bice-badge--free"><?php esc_html_e( 'Free course', 'bice-lms' ); ?></span>
			<?php elseif ( 'paid' === $price_type ) : ?>
				<span class="bice-badge bice-badge--paid"><?php esc_html_e( 'Paid course', 'bice-lms' ); ?></span>
			<?php endif; ?>
		</div>
		<h3 class="bice-course-card__title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( get_the_title( $course ) ); ?></a></h3>
		<div class="bice-course-card__foot">
			<span class="bice-course-card__price"><?php echo wp_kses_post( $price_html ); ?></span>
			<span class="bice-course-card__lessons">
				<?php
				/* translators: %d: number of lessons. */
				echo esc_html( sprintf( _n( '%d lesson', '%d lessons', $lesson_count, 'bice-lms' ), $lesson_count ) );
				?>
			</span>
		</div>
	</div>
</article>
