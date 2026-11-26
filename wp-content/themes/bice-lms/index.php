<?php
/**
 * Generic archive / fallback template.
 *
 * @package BICE_LMS
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="bice-container bice-section">
        <?php if ( is_archive() ) : ?>
                <div class="bice-section__head">
                        <div class="bice-section__eyebrow"><?php esc_html_e( 'Browse', 'bice-lms' ); ?></div>
                        <h1><?php the_archive_title(); ?></h1>
                        <p><?php the_archive_description(); ?></p>
                </div>
        <?php else : ?>
                <div class="bice-section__head"><h1><?php esc_html_e( 'Latest from BICE', 'bice-lms' ); ?></h1></div>
        <?php endif; ?>

        <div class="bice-cards-grid">
                <?php
                if ( have_posts() ) :
                        while ( have_posts() ) :
                                the_post();
                                if ( 'courses' === get_post_type() ) {
                                        get_template_part( 'inc/template-parts/course-card' );
                                } else {
                                        bice_generic_card();
                                }
                        endwhile;
                else :
                        echo '<p>' . esc_html__( 'Nothing found here yet.', 'bice-lms' ) . '</p>';
                endif;
                ?>
        </div>

        <div class="bice-mt-3"><?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?></div>
</div>
<?php
get_footer();
