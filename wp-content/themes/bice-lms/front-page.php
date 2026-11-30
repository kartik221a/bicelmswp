<?php
/**
 * Front page fallback.
 *
 * Marketing pages are built with Elementor; this template renders when the
 * homepage has not yet been assigned to an Elementor page (or during setup),
 * so the site never looks broken at any point.
 *
 * @package BICE_LMS
 */

defined( 'ABSPATH' ) || exit;

get_header();

// Elementor takes over when this page is Elementor-built.
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'single' ) ) :

        $courses = get_posts( array(
                'post_type'      => 'courses',
                'posts_per_page' => 6,
                'post_status'    => 'publish',
        ) );
        ?>
        <section class="bice-hero">
                <div class="bice-container bice-hero__inner">
                        <span class="bice-hero__eyebrow"><?php esc_html_e( 'Practical data-skills training', 'bice-lms' ); ?></span>
                        <h1 class="bice-hero__title"><?php esc_html_e( 'Master Excel, Power Query and Power BI', 'bice-lms' ); ?></h1>
                        <p class="bice-hero__sub"><?php esc_html_e( 'Project-based courses with downloadable notes, practice files and step-by-step video lessons. Learn at your pace, track your progress, and get certified.', 'bice-lms' ); ?></p>
                        <div class="bice-hero__cta">
                                <a class="bice-btn bice-btn--primary bice-btn--lg" href="<?php echo esc_url( home_url( '/courses/' ) ); ?>"><?php esc_html_e( 'Explore courses', 'bice-lms' ); ?></a>
                                <a class="bice-btn bice-btn--ghost bice-btn--lg bice-login-trigger" href="#"><?php esc_html_e( 'Create free account', 'bice-lms' ); ?></a>
                        </div>
                </div>
        </section>

        <section class="bice-section">
                <div class="bice-container">
                        <div class="bice-section__head">
                                <div class="bice-section__eyebrow"><?php esc_html_e( 'Featured courses', 'bice-lms' ); ?></div>
                                <h2><?php esc_html_e( 'Learn the skills employers actually want', 'bice-lms' ); ?></h2>
                        </div>
                        <div class="bice-cards-grid">
                                <?php
                                if ( $courses ) {
                                        foreach ( $courses as $course ) {
                                                get_template_part( 'inc/template-parts/course-card', null, array( 'course' => $course ) );
                                        }
                                } else {
                                        echo '<p class="bice-text-center">' . esc_html__( 'Courses are being prepared. Please check back soon.', 'bice-lms' ) . '</p>';
                                }
                                ?>
                        </div>
                        <p class="bice-text-center bice-mt-3">
                                <a class="bice-btn bice-btn--ghost" href="<?php echo esc_url( home_url( '/courses/' ) ); ?>"><?php esc_html_e( 'View all courses', 'bice-lms' ); ?></a>
                        </p>
                </div>
        </section>

        <section class="bice-section bice-section--alt">
                <div class="bice-container">
                        <div class="bice-section__head">
                                <div class="bice-section__eyebrow"><?php esc_html_e( 'Why learn with us', 'bice-lms' ); ?></div>
                                <h2><?php esc_html_e( 'Built for real jobs, not certificates on a wall', 'bice-lms' ); ?></h2>
                        </div>
                        <div class="bice-features-grid">
                                <div class="bice-feature-card">
                                        <div class="bice-feature-card__icon">&#127916;</div>
                                        <h3><?php esc_html_e( 'Structured video lessons', 'bice-lms' ); ?></h3>
                                        <p><?php esc_html_e( 'Every module builds on the last. Watch in HD, resume where you left off, and revisit any lesson any time.', 'bice-lms' ); ?></p>
                                </div>
                                <div class="bice-feature-card">
                                        <div class="bice-feature-card__icon">&#128196;</div>
                                        <h3><?php esc_html_e( 'Notes and practice files', 'bice-lms' ); ?></h3>
                                        <p><?php esc_html_e( 'Cheat sheets, formula guides and real practice datasets accompany every module.', 'bice-lms' ); ?></p>
                                </div>
                                <div class="bice-feature-card">
                                        <div class="bice-feature-card__icon">&#127942;</div>
                                        <h3><?php esc_html_e( 'Certificates on completion', 'bice-lms' ); ?></h3>
                                        <p><?php esc_html_e( 'Finish quizzes and assignments to earn a verifiable course completion certificate.', 'bice-lms' ); ?></p>
                                </div>
                                <div class="bice-feature-card">
                                        <div class="bice-feature-card__icon">&#128241;</div>
                                        <h3><?php esc_html_e( 'Learn on any device', 'bice-lms' ); ?></h3>
                                        <p><?php esc_html_e( 'Desktop, tablet or phone - your dashboard and lessons are fully responsive.', 'bice-lms' ); ?></p>
                                </div>
                        </div>
                </div>
        </section>

        <section class="bice-section">
                <div class="bice-container">
                        <div class="bice-section__head">
                                <div class="bice-section__eyebrow"><?php esc_html_e( 'Trusted by learners', 'bice-lms' ); ?></div>
                                <h2><?php esc_html_e( 'What students say', 'bice-lms' ); ?></h2>
                        </div>
                        <div class="bice-cards-grid">
                                <?php
                                // Managed via admin dashboard (Dashboard > Testimonials) - seeded defaults below.
                                $testimonials = get_option( 'bice_home_testimonials', array() );
                                if ( empty( $testimonials ) ) {
                                        $testimonials = array(
                                                array( 'name' => 'Priya S.', 'role' => 'MIS Analyst', 'stars' => 5, 'quote' => 'The Power Query course finally made sense of messy reports. The practice files are exactly like my daily work files.' ),
                                                array( 'name' => 'Rahul M.', 'role' => 'Data Analyst', 'stars' => 5, 'quote' => 'Loved how every concept was followed by a real exercise. The dashboard lessons in Power BI were outstanding.' ),
                                                array( 'name' => 'Ankit K.', 'role' => 'Commerce Student', 'stars' => 5, 'quote' => 'Started with zero Excel knowledge, now I build automation-ready sheets for my internship team.' ),
                                        );
                                }
                                foreach ( $testimonials as $t ) :
                                        ?>
                                        <div class="bice-testimonial">
                                                <div class="bice-stars"><?php echo esc_html( str_repeat( "\u{2605}", max( 1, min( 5, (int) ( $t['stars'] ?? 5 ) ) ) ) ); ?></div>
                                                <p class="bice-testimonial__quote">&ldquo;<?php echo esc_html( $t['quote'] ?? '' ); ?>&rdquo;</p>
                                                <div class="bice-testimonial__who">
                                                        <span class="bice-testimonial__avatar"><?php echo esc_html( mb_substr( $t['name'] ?? 'S', 0, 1 ) ); ?></span>
                                                        <div>
                                                                <div class="bice-testimonial__name"><?php echo esc_html( $t['name'] ?? '' ); ?></div>
                                                                <div class="bice-testimonial__role"><?php echo esc_html( $t['role'] ?? '' ); ?></div>
                                                        </div>
                                                </div>
                                        </div>
                                <?php endforeach; ?>
                        </div>
                </div>
        </section>

        <?php
endif;

get_footer();
