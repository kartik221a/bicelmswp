<?php
/**
 * BICE bz-components — shared PHP helpers for the 3D page system.
 *
 * Page heroes, dynamic stats, bz-styled course cards, marquee, CTA band
 * and site-wide effects. All markup matches the QA-tested homepage component
 * classes so the shared CSS/JS engines drive every page.
 *
 * @package bice-lms
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

/**
 * Last word of a plain string wrapped in the animated gradient span.
 */
function bice_bz_grad_last_word( $text ) {
        $text    = trim( (string) $text );
        $parts   = preg_split( '/\s+/', $text );
        $last    = array_pop( $parts );
        $before  = implode( ' ', $parts );
        $grad    = '<span class="bz-grad">' . esc_html( $last ) . '</span>';
        return $before ? esc_html( $before ) . ' ' . $grad : $grad;
}

/**
 * Dark page hero: aurora orbs + grid + scramble chip + blur-in title.
 *
 * $args: crumb (array of [label, url|null]), eyebrow, title (HTML),
 * sub (HTML), buttons (array of [label, url, ghost(bool)]).
 */
function bice_bz_page_hero( $args = array() ) {
        $crumbs   = isset( $args['crumb'] ) ? $args['crumb'] : array();
        $eyebrow  = isset( $args['eyebrow'] ) ? $args['eyebrow'] : '';
        $title    = isset( $args['title'] ) ? $args['title'] : '';
        $sub      = isset( $args['sub'] ) ? $args['sub'] : '';
        $buttons  = isset( $args['buttons'] ) ? $args['buttons'] : array();

        echo '<section class="bzph" data-bz-root>';
        echo '<div class="bzph__orb bzph__orb--a" aria-hidden="true"></div>';
        echo '<div class="bzph__orb bzph__orb--b" aria-hidden="true"></div>';
        echo '<div class="bzph__orb bzph__orb--c" aria-hidden="true"></div>';
        echo '<div class="bzph__inner">';

        if ( ! empty( $crumbs ) ) {
                echo '<nav class="bzph__crumb" data-bzr style="--d:0" aria-label="Breadcrumb">';
                $first = true;
                foreach ( $crumbs as $c ) {
                        if ( ! $first ) {
                                echo '<span aria-hidden="true">/</span>';
                        }
                        $first = false;
                        if ( ! empty( $c[1] ) ) {
                                echo '<a href="' . esc_url( $c[1] ) . '">' . esc_html( $c[0] ) . '</a>';
                        } else {
                                echo '<span>' . esc_html( $c[0] ) . '</span>';
                        }
                }
                echo '</nav>';
        }

        if ( $eyebrow ) {
                echo '<span class="bzph__chip" data-bzr style="--d:1"><span class="bz-dot" aria-hidden="true"></span><span class="bz-chip__txt">' . esc_html( $eyebrow ) . '</span></span>';
        }

        if ( $title ) {
                echo '<h1 class="bzph__title" data-bz-words>' . wp_kses_post( $title ) . '</h1>';
        }

        if ( $sub ) {
                echo '<p class="bzph__sub" data-bzr style="--d:2">' . wp_kses_post( $sub ) . '</p>';
        }

        if ( ! empty( $buttons ) ) {
                echo '<div class="bzph__btns" data-bzr style="--d:3">';
                foreach ( $buttons as $b ) {
                        $ghost = ! empty( $b[2] );
                        echo '<a class="bzbtn' . ( $ghost ? ' bzbtn--ghost' : '' ) . '" href="' . esc_url( $b[1] ) . '">' . esc_html( $b[0] ) . '</a>';
                }
                echo '</div>';
        }

        echo '</div></section>';
}

/**
 * Count-up stats strip. $stats: array of [target, suffix, decimals, label_html].
 */
function bice_bz_stats( $stats ) {
        if ( empty( $stats ) ) {
                return;
        }
        echo '<section class="bz-stats" data-bz-root><div class="bz-stats__inner">';
        $i = 0;
        foreach ( $stats as $s ) {
                echo '<div class="bz-stat" style="--d:' . (int) $i . '">';
                echo '<div class="bz-stat__num" data-target="' . esc_attr( $s[0] ) . '"'
                        . ( isset( $s[1] ) && '' !== $s[1] ? ' data-suffix="' . esc_attr( $s[1] ) . '"' : '' )
                        . ( isset( $s[2] ) ? ' data-decimals="' . (int) $s[2] . '"' : '' )
                        . '>0</div>';
                echo '<div class="bz-stat__label">' . wp_kses_post( $s[3] ) . '</div>';
                echo '</div>';
                $i++;
        }
        echo '</div></section>';
}

/**
 * Red marquee band. $items: array of plain strings.
 */
function bice_bz_marquee( $items = array() ) {
        if ( empty( $items ) ) {
                $items = array( 'Excel', 'Power BI', 'Data Analytics', 'Dashboarding', 'AI Tools', 'SQL', 'Capstone Projects', 'Verified Certificates' );
        }
        $star = '<svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z"/></svg>';
        echo '<div class="bz-mq" aria-hidden="true"><div class="bz-mq__viewport"><div class="bz-mq__track">';
        for ( $g = 0; $g < 2; $g++ ) {
                echo '<div class="bz-mq__group">';
                foreach ( $items as $item ) {
                        echo '<span class="bz-mq__item">' . esc_html( $item ) . ' ' . $star . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
                }
                echo '</div>';
        }
        echo '</div></div></div>';
}

/**
 * One bz-styled course card with live Tutor/WooCommerce data.
 */
function bice_bz_course_card( $course_id, $i = 0 ) {
        $course_id = (int) $course_id;
        $title     = get_the_title( $course_id );
        $link      = get_permalink( $course_id );
        $lessons   = bice_course_lessons_count( $course_id );
        $cats      = bice_course_category( $course_id );
        $thumb     = get_the_post_thumbnail( $course_id, 'bice-course' );
        if ( ! $thumb ) {
                $thumb = '<img src="' . esc_url( BICE_THEME_URI . '/assets/img/course-placeholder.png' ) . '" alt="" loading="lazy">';
        }

        // Price / free detection (Tutor stores price in meta or via WooCommerce).
        $price_val = null;
        if ( bice_is_tutor_active() ) {
                $price_val = tutor_utils()->get_course_price( $course_id );
        }
        $is_free  = ( null === $price_val || '' === $price_val || 0.0 === (float) $price_val );
        $purchasable = bice_is_tutor_active() && tutor_utils()->is_course_purchasable( $course_id );

        // Price display.
        if ( $is_free ) {
                $price_main = esc_html__( 'FREE', 'bice-lms' );
                $price_sub  = esc_html__( 'no card required', 'bice-lms' );
        } else {
                if ( is_string( $price_val ) && ! is_numeric( $price_val ) ) {
                        $price_main = esc_html( trim( wp_strip_all_tags( $price_val ) ) );
                } else {
                        $price_main = esc_html( bice_format_price( (float) $price_val ) );
                }
                $price_sub  = esc_html__( 'one-time · lifetime access', 'bice-lms' );
        }

        // Tag: Free > Bestseller > category name.
        if ( $is_free ) {
                $tag_class = 'bz-card__tag bz-card__tag--free';
                $tag_text  = esc_html__( 'Free', 'bice-lms' );
        } elseif ( $purchasable ) {
                $tag_class = 'bz-card__tag bz-card__tag--hot';
                $tag_text  = esc_html__( 'Bestseller', 'bice-lms' );
        } elseif ( ! empty( $cats ) ) {
                $tag_class = 'bz-card__tag bz-card__tag--new';
                $tag_text  = esc_html( $cats[0]->name );
        } else {
                $tag_class = 'bz-card__tag bz-card__tag--new';
                $tag_text  = esc_html__( 'Course', 'bice-lms' );
        }

        // Meta pieces.
        $level = get_post_meta( $course_id, '_tutor_course_level', true );
        $meta  = array();
        if ( $lessons ) {
                $meta[] = esc_html( sprintf( _n( '%d lesson', '%d lessons', $lessons, 'bice-lms' ), $lessons ) );
        }
        if ( in_array( (string) $level, array( 'beginner', 'intermediate', 'advanced' ), true ) ) {
                $meta[] = esc_html( ucfirst( (string) $level ) );
        }
        if ( ! empty( $cats ) ) {
                $meta[] = esc_html( $cats[0]->name );
        }
        $rating_html = bice_course_rating_stars( $course_id );

        echo '<article class="bz-card" style="--d:' . (int) ( $i % 6 ) . '" data-tilt>';
        echo '<div class="bz-card__media">';
        echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput
        echo '<span class="' . esc_attr( $tag_class ) . '">' . $tag_text . '</span>';
        echo '</div>';
        echo '<div class="bz-card__body">';
        echo '<h3 class="bz-card__title"><a href="' . esc_url( $link ) . '" style="color:inherit;text-decoration:none">' . esc_html( $title ) . '</a></h3>';
        echo '<div class="bz-card__meta">';
        echo '<span class="bz-card__rate">' . $rating_html . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
        foreach ( $meta as $m ) {
                echo '<span>' . $m . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
        }
        echo '</div>';
        echo '<div class="bz-card__foot">';
        echo '<div class="bz-card__price' . ( $is_free ? ' bz-card__price--free' : '' ) . '">' . $price_main . '<small>' . $price_sub . '</small></div>';
        echo '<a class="bz-card__btn' . ( $is_free ? ' bz-card__btn--ghost' : '' ) . '" href="' . esc_url( $link ) . '">'
                . ( $is_free ? esc_html__( 'Start free', 'bice-lms' ) : esc_html__( 'Enroll now', 'bice-lms' ) ) . '</a>';
        echo '</div>';
        echo '</div>';
        echo '</article>';
}

/**
 * Dark CTA band with starfield canvas + border beam.
 */
function bice_bz_cta( $args = array() ) {
        $title = isset( $args['title'] ) ? $args['title'] : 'Your next role starts with <span class="bz-grad">one decision</span>';
        $sub   = isset( $args['sub'] ) ? $args['sub'] : __( 'Join thousands of learners building data careers with BICE. Start free today — upgrade whenever you are ready.', 'bice-lms' );
        $primary   = isset( $args['primary'] ) ? $args['primary'] : array( __( 'Start learning free', 'bice-lms' ), '/sign-in' );
        $secondary = isset( $args['secondary'] ) ? $args['secondary'] : array( __( 'Browse courses', 'bice-lms' ), '/courses' );
        $note  = isset( $args['note'] ) ? $args['note'] : __( 'No credit card required for free courses · Cancel anytime', 'bice-lms' );

        echo '<section class="bz-cta" data-bz-root>';
        echo '<canvas class="bz-cta__stars" aria-hidden="true"></canvas>';
        echo '<div class="bz-cta__inner"><div class="bz-cta__banner">';
        echo '<div class="bz-cta__beam" aria-hidden="true"></div>';
        echo '<div class="bz-cta__content">';
        echo '<h2>' . wp_kses_post( $title ) . '</h2>';
        echo '<p>' . esc_html( $sub ) . '</p>';
        echo '<div class="bz-cta__btns">';
        echo '<a class="bz-cta__btn bz-cta__btn--primary" href="' . esc_url( home_url( $primary[1] ) ) . '">' . esc_html( $primary[0] ) . '</a>';
        echo '<a class="bz-cta__btn bz-cta__btn--ghost" href="' . esc_url( home_url( $secondary[1] ) ) . '">' . esc_html( $secondary[0] ) . '</a>';
        echo '</div>';
        echo '<div class="bz-cta__note">' . esc_html( $note ) . '</div>';
        echo '</div></div></div></section>';
}

/**
 * Site-wide effects: reading progress bar + cursor glow blob.
 * (The front page ships its own copies — header.php calls this on inner pages.)
 */
function bice_bz_site_effects() {
        echo '<div class="bz-progress" aria-hidden="true"></div>';
        echo '<div class="bz-glow" aria-hidden="true"></div>';
}

/**
 * Pagination for a WP_Query, bz-styled.
 */
function bice_bz_pagination( $query ) {
        $links = paginate_links( array(
                'total'     => (int) $query->max_num_pages,
                'current'   => max( 1, (int) get_query_var( 'paged' ) ),
                'prev_text' => '←',
                'next_text' => '→',
                'type'      => 'plain',
        ) );
        if ( $links ) {
                echo '<nav class="bzpage">' . $links . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput
        }
}
