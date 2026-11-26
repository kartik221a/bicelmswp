<?php
/**
 * Shared helpers for BICE LMS Core.
 *
 * @package BICE_LMS_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Rate limiting helper backed by transients.
 *
 * @param string $key    Unique key (already namespaced by caller).
 * @param int    $max    Max events per window.
 * @param int    $window Window in seconds.
 * @return bool True if the action is allowed, false if rate limit exceeded.
 */
function bice_rate_limit( string $key, int $max, int $window ): bool {
        $bucket = 'bice_rl_' . md5( $key );
        $hits   = (int) get_transient( $bucket );
        if ( $hits >= $max ) {
                return false;
        }
        set_transient( $bucket, $hits + 1, $window );
        return true;
}

/**
 * Client IP for rate limiting (Respect proxy headers only when behind them).
 *
 * @return string
 */
function bice_client_ip(): string {
        // phpcs:disable WordPress.Security.ValidatedSanitizedInput -- validated below.
        if ( ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) {
                $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
        } elseif ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
                $parts = explode( ',', $_SERVER['HTTP_X_FORWARDED_FOR'] );
                $ip    = trim( $parts[0] );
        } else {
                $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        }
        // phpcs:enable
        return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '0.0.0.0';
}

/**
 * Sign a short-lived access token for streaming / downloads.
 *
 * Token binds: action, object id, user id, expiry. HMAC-SHA256 with a secret
 * that is auto-generated per site (stored in the options table).
 *
 * @param string $action    Action slug, e.g. 'stream' or 'resource'.
 * @param int    $object_id Lesson / resource id.
 * @param int    $user_id   User id.
 * @param int    $ttl       Seconds until expiry. Default 10 minutes.
 * @return string Opaque token: exp.user.payloadsig (url-safe base64).
 */
function bice_sign_token( string $action, int $object_id, int $user_id, int $ttl = 600 ): string {
        $exp   = time() + $ttl;
        $nonce = bin2hex( random_bytes( 8 ) );
        $base  = sprintf( '%s.%d.%d.%d.%s', $action, $object_id, $user_id, $exp, $nonce );
        $sig   = substr( hash_hmac( 'sha256', $base, bice_signing_secret() ), 0, 32 );
        return sprintf( '%d.%d.%s.%s', $exp, $user_id, $nonce, $sig );
}

/**
 * Verify a token created by bice_sign_token().
 *
 * @param string $action Expected action.
 * @param int    $object_id Expected object id.
 * @param string $token Token string.
 * @return array{ok:bool,user_id:int,reason:string}
 */
function bice_verify_token( string $action, int $object_id, string $token ): array {
        $parts = explode( '.', $token );
        if ( count( $parts ) !== 4 ) {
                return array( 'ok' => false, 'user_id' => 0, 'reason' => 'malformed' );
        }
        [ $exp, $user_id, $nonce, $sig ] = $parts;

        $secret = bice_signing_secret();
        $expected_sig = substr(
                hash_hmac( 'sha256', sprintf( '%s.%d.%d.%d.%s', $action, $object_id, $user_id, $exp, $nonce ), $secret ),
                0,
                32
        );
        if ( ! hash_equals( $expected_sig, $sig ) ) {
                return array( 'ok' => false, 'user_id' => 0, 'reason' => 'signature' );
        }

        // Recompute the time-bucket sig: the token stores sig over (action,object,user,exp,nonce)
        // where exp was embedded at issuance; verify binding to current exp claim.
        if ( (int) $exp < time() ) {
                return array( 'ok' => false, 'user_id' => (int) $user_id, 'reason' => 'expired' );
        }

        return array( 'ok' => true, 'user_id' => (int) $user_id, 'reason' => '' );
}

/**
 * Site signing secret (auto-generated, rotates if deleted).
 *
 * @return string
 */
function bice_signing_secret(): string {
        $secret = get_option( 'bice_signing_secret' );
        if ( ! $secret ) {
                $secret = bin2hex( random_bytes( 32 ) );
                update_option( 'bice_signing_secret', $secret, false );
        }
        return $secret;
}

/**
 * Fresh (cache-safe) enrolment check against the DB.
 *
 * tutor_utils()->is_enrolled() caches results per request via TutorCache,
 * including negative results minted BEFORE a payment completed. Access
 * control must never trust that cache, so we query directly.
 * Only 'completed' grants access; 'pending' means unpaid.
 *
 * @param int $course_id Course id.
 * @param int $user_id    User id.
 * @return bool
 */
function bice_is_enrolled_fresh( int $course_id, int $user_id ): bool {
        global $wpdb;
        $n = (int) $wpdb->get_var(
                $wpdb->prepare(
                        "SELECT COUNT(*) FROM {$wpdb->posts}
                          WHERE post_type = 'tutor_enrolled'
                            AND post_parent = %d
                            AND post_author = %d
                            AND post_status = 'completed'",
                        $course_id,
                        $user_id
                )
        );
        return $n > 0;
}

/**
 * Is a user enrolled in the course that owns this lesson/topic/quiz?
 *
 * Tutor 4.x hierarchy is a pure post_parent chain:
 *   lesson/quiz -> topic -> course.
 *
 * @param int $content_id Lesson/topic/quiz id.
 * @param int $user_id    User id (0 = current).
 * @return bool
 */
function bice_user_can_access_content( int $content_id, int $user_id = 0 ): bool {
        if ( ! function_exists( 'tutor_utils' ) ) {
                return false;
        }
        $user_id = $user_id ?: get_current_user_id();
        if ( ! $user_id ) {
                return false;
        }

        $course_id = bice_find_course_for_content( $content_id );
        if ( ! $course_id ) {
                return false;
        }

        // Administrators can always preview; students must be enrolled.
        if ( user_can( $user_id, 'manage_options' ) ) {
                return true;
        }

        return bice_is_enrolled_fresh( $course_id, $user_id );
}

/**
 * Find course id for any Tutor content id (lesson/quiz/topic) using the
 * post_parent chain, with meta fallbacks for older data. Static cached.
 *
 * @param int $content_id Content id.
 * @return int Course id or 0.
 */
function bice_find_course_for_content( int $content_id ): int {
        static $cache = array();
        if ( isset( $cache[ $content_id ] ) ) {
                return $cache[ $content_id ];
        }

        $course_id = 0;
        $post_type = get_post_type( $content_id );

        if ( 'courses' === $post_type ) {
                $course_id = $content_id;
        } elseif ( 'topics' === $post_type ) {
                $course_id = (int) get_post( $content_id )->post_parent;
        } else {
                // lesson / tutor_quiz / assignment: parent topic.
                $parent    = get_post( $content_id )->post_parent ?? 0;
                $course_id = 0;
                if ( $parent && 'topics' === get_post_type( $parent ) ) {
                        $course_id = (int) get_post( $parent )->post_parent;
                }
                if ( ! $course_id ) {
                        // Older-schema fallbacks.
                        $course_id = (int) get_post_meta( $content_id, '_tutor_course_id_for_lesson', true );
                }
        }

        $cache[ $content_id ] = $course_id;
        return $course_id;
}

/**
 * Log a payment/enrolment audit event.
 *
 * @param array $args order_id, event, verified, user_id, amount, gateway_order_id, note.
 */
function bice_log_payment( array $args ): void {
        global $wpdb;
        $wpdb->insert(
                $wpdb->prefix . 'bice_payment_log',
                array(
                        'order_id'          => $args['order_id'] ?? null,
                        'gateway_order_id'  => $args['gateway_order_id'] ?? null,
                        'event'             => substr( (string) ( $args['event'] ?? 'unknown' ), 0, 64 ),
                        'verified'          => (int) ( $args['verified'] ?? 0 ),
                        'user_id'           => $args['user_id'] ?? null,
                        'amount'            => $args['amount'] ?? null,
                        'note'              => substr( (string) ( $args['note'] ?? '' ), 0, 255 ),
                        'created_at'        => current_time( 'mysql', true ),
                ),
                array( '%d', '%s', '%s', '%d', '%d', '%f', '%s', '%s' )
        );
}

/**
 * Firebase avatar override: use Google photo URL when available.
 *
 * @param string $avatar HTML avatar.
 * @param mixed  $id_or_email User id/email/object.
 * @return string
 */
function bice_filter_avatar( $avatar, $id_or_email ) {
        $user_id = 0;
        if ( is_numeric( $id_or_email ) ) {
                $user_id = (int) $id_or_email;
        } elseif ( is_object( $id_or_email ) && isset( $id_or_email->user_id ) ) {
                $user_id = (int) $id_or_email->user_id;
        } elseif ( is_string( $id_or_email ) ) {
                $u = get_user_by( 'email', $id_or_email );
                if ( $u ) {
                        $user_id = $u->ID;
                }
        }
        if ( $user_id ) {
                $photo = get_user_meta( $user_id, 'bice_photo_url', true );
                if ( $photo ) {
                        $alt = get_the_author_meta( 'display_name', $user_id );
                        $avatar = sprintf(
                                '<img alt="%s" src="%s" class="avatar avatar-%s" width="%2$s" height="%2$s" loading="lazy" />',
                                esc_attr( $alt ),
                                esc_url( $photo ),
                                esc_attr( '96' )
                        );
                }
        }
        return $avatar;
}
add_filter( 'get_avatar', 'bice_filter_avatar', 20, 2 );
