<?php
/**
 * BICE Core — verified-payment enrolment engine.
 *
 * Course access is granted ONLY from verified WooCommerce order states
 * (processing / completed, i.e. the gateway already confirmed the money) and
 * is revoked on refund / cancellation. Every state change is written to the
 * bice_payment_log audit trail with the gateway order reference. Opening a
 * "payment success" page in the browser grants nothing.
 *
 * @package bice-core
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

class BICE_Enrolment {

        /**
         * Wire WooCommerce hooks.
         */
        public static function init() {
                add_action( 'woocommerce_order_status_processing', array( __CLASS__, 'on_order_paid' ), 10, 1 );
                add_action( 'woocommerce_order_status_completed', array( __CLASS__, 'on_order_paid' ), 10, 1 );
                add_action( 'woocommerce_order_status_refunded', array( __CLASS__, 'on_order_revoked' ), 10, 1 );
                add_action( 'woocommerce_order_status_cancelled', array( __CLASS__, 'on_order_revoked' ), 10, 1 );
                add_action( 'woocommerce_payment_complete', array( __CLASS__, 'on_order_paid' ), 10, 1 );
        }

        /**
         * Append a row to the payment audit log (deduped per order+event).
         *
         * @param array $args {order_id, event, user_id, amount, gateway_order_id, note, verified}.
         */
        public static function log( $args ) {
                global $wpdb;

                $order_id = (int) ( $args['order_id'] ?? 0 );
                $event    = (string) ( $args['event'] ?? '' );
                if ( ! $order_id || ! $event ) {
                        return;
                }

                // Dedupe identical order+event rows (idempotent hook re-entry).
                $exists = (int) $wpdb->get_var(
                        $wpdb->prepare(
                                "SELECT COUNT(*) FROM {$wpdb->prefix}bice_payment_log WHERE order_id = %d AND event = %s",
                                $order_id,
                                $event
                        )
                );
                if ( $exists ) {
                        return;
                }

                $wpdb->insert(
                        $wpdb->prefix . 'bice_payment_log',
                        array(
                                'order_id'         => $order_id,
                                'gateway_order_id' => $args['gateway_order_id'] ?? null,
                                'event'            => $event,
                                'verified'         => empty( $args['verified'] ) ? 0 : 1,
                                'user_id'          => $args['user_id'] ?? null,
                                'amount'           => isset( $args['amount'] ) ? (string) $args['amount'] : null,
                                'note'             => $args['note'] ?? null,
                                'created_at'       => current_time( 'mysql', true ),
                        ),
                        array( '%d', '%s', '%s', '%d', '%d', '%s', '%s', '%s' )
                );
        }

        /**
         * Gateway order reference for the audit trail (Cashfree first, generic
         * transaction id second).
         *
         * @param WC_Order $order Order.
         * @return string|null
         */
        protected static function gateway_reference( $order ) {
                foreach ( array( '_cashfree_order_id', '_cf_order_id', 'cf_order_id', '_cashfree_payment_id' ) as $key ) {
                        $meta = $order->get_meta( $key, true );
                        if ( $meta ) {
                                return (string) $meta;
                        }
                }
                $txn = $order->get_transaction_id();
                return $txn ? (string) $txn : null;
        }

        /**
         * Hook handler: order reached a verified paid state.
         *
         * @param int $order_id Order id.
         */
        public static function on_order_paid( $order_id ) {
                self::ensure_order_enrolment( (int) $order_id );
        }

        /**
         * Hook handler: order refunded / cancelled — revoke access.
         *
         * @param int $order_id Order id.
         */
        public static function on_order_revoked( $order_id ) {
                global $wpdb;

                $order = wc_get_order( $order_id );
                if ( ! $order ) {
                        return;
                }

                $user_id    = (int) $order->get_user_id();
                $event_name = $order->has_status( 'refunded' ) ? 'order_refunded' : 'order_cancelled';

                self::log( array(
                        'order_id'         => (int) $order_id,
                        'event'            => $event_name,
                        'user_id'          => $user_id ?: null,
                        'amount'           => $order->get_total(),
                        'gateway_order_id' => self::gateway_reference( $order ),
                        'note'             => 'gateway:' . ( $order->get_payment_method() ?: 'unknown' ),
                ) );

                if ( ! $user_id ) {
                        return;
                }

                foreach ( self::order_course_ids( $order ) as $course_id ) {
                        $wpdb->query(
                                $wpdb->prepare(
                                        "UPDATE {$wpdb->posts} SET post_status = 'cancelled'
                                         WHERE post_type = 'tutor_enrolled' AND post_parent = %d AND post_author = %d AND post_status = 'completed'",
                                        $course_id,
                                        $user_id
                                )
                        );
                        self::log( array(
                                'order_id' => (int) $order_id,
                                'event'    => 'enrol_revoked',
                                'user_id'  => $user_id,
                                'note'     => 'course:' . $course_id,
                        ) );
                }
        }

        /**
         * Course ids attached to an order's line items via Tutor's WooCommerce
         * monetization link (course meta _tutor_course_product_id).
         *
         * @param WC_Order $order Order.
         * @return int[]
         */
        public static function order_course_ids( $order ) {
                global $wpdb;

                $course_ids = array();
                foreach ( $order->get_items() as $item ) {
                        $product_id = (int) $item->get_product_id();
                        if ( ! $product_id ) {
                                continue;
                        }
                        $found = $wpdb->get_col(
                                $wpdb->prepare(
                                        "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_tutor_course_product_id' AND meta_value = %s",
                                        (string) $product_id
                                )
                        );
                        foreach ( $found as $cid ) {
                                $cid = (int) $cid;
                                if ( $cid && get_post( $cid ) ) {
                                        $course_ids[ $cid ] = $cid;
                                }
                        }
                }

                return array_values( $course_ids );
        }

        /**
         * Idempotently enrol the order's customer into every course on the order.
         * Safe to run any number of times for the same order.
         *
         * @param int $order_id Order id.
         */
        public static function ensure_order_enrolment( $order_id ) {
                $order = wc_get_order( $order_id );
                if ( ! $order ) {
                        return;
                }

                $user_id = (int) $order->get_user_id();
                $status  = $order->get_status();

                // Only verified paid states grant access. "processing" already means
                // the gateway confirmed the payment for virtual goods; "completed"
                // covers manual / delayed flows.
                if ( ! in_array( $status, array( 'processing', 'completed' ), true ) ) {
                        return;
                }

                $event_name = 'processing' === $status ? 'order_processing' : 'order_completed';
                self::log( array(
                        'order_id'         => (int) $order_id,
                        'event'            => $event_name,
                        'user_id'          => $user_id ?: null,
                        'amount'           => $order->get_total(),
                        'gateway_order_id' => self::gateway_reference( $order ),
                        'note'             => 'gateway:' . ( $order->get_payment_method() ?: 'unknown' ),
                ) );

                if ( ! $user_id ) {
                        self::log( array(
                                'order_id' => (int) $order_id,
                                'event'    => 'enrol_skipped_guest',
                                'note'     => 'no linked WP user',
                        ) );
                        return;
                }

                foreach ( self::order_course_ids( $order ) as $course_id ) {
                        self::enrol_user_into_course( $course_id, $user_id, (int) $order_id );
                }
        }

        /**
         * Enrol a user into one course (idempotent) and audit it. Called only for
         * VERIFIED paid orders (processing/completed), so the enrolment row lands
         * directly on 'completed' — the only status Tutor treats as active access.
         *
         * @param int $course_id Course id.
         * @param int $user_id   User id.
         * @param int $order_id  Originating order id.
         */
        public static function enrol_user_into_course( $course_id, $user_id, $order_id = 0 ) {
                global $wpdb;

                $completed = (int) $wpdb->get_var(
                        $wpdb->prepare(
                                "SELECT COUNT(*) FROM {$wpdb->posts}
                                 WHERE post_type = 'tutor_enrolled' AND post_parent = %d AND post_author = %d
                                 AND post_status = 'completed'",
                                $course_id,
                                $user_id
                        )
                );

                if ( $completed ) {
                        self::log( array(
                                'order_id' => $order_id,
                                'event'    => 'enrol_already_active',
                                'user_id'  => $user_id,
                                'note'     => 'course:' . $course_id,
                        ) );
                        return;
                }

                // Promote rows left in intermediate states (pending/processing by
                // Tutor's own bridge) to completed — payment is verified at this point.
                $promoted = (int) $wpdb->query(
                        $wpdb->prepare(
                                "UPDATE {$wpdb->posts} SET post_status = 'completed'
                                 WHERE post_type = 'tutor_enrolled' AND post_parent = %d AND post_author = %d
                                 AND post_status IN ('pending','processing')",
                                $course_id,
                                $user_id
                        )
                );

                if ( ! $promoted ) {
                        // No row at all — create via Tutor's model (fires its hooks), then
                        // force the status to completed (do_enroll uses 'pending' for
                        // purchasable courses even when the order is already paid).
                        $enrollment_id = 0;
                        if ( class_exists( '\Tutor\Models\EnrollmentModel' ) ) {
                                try {
                                        $enrollment_id = (int) \Tutor\Models\EnrollmentModel::do_enroll( $course_id, $order_id, $user_id );
                                } catch ( Throwable $e ) {
                                        $enrollment_id = 0;
                                }
                        }

                        if ( ! $enrollment_id ) {
                                $enrollment_id = (int) wp_insert_post(
                                        array(
                                                'post_type'   => 'tutor_enrolled',
                                                'post_status' => 'completed',
                                                'post_author' => $user_id,
                                                'post_parent' => $course_id,
                                        )
                                );
                        }

                        if ( $enrollment_id ) {
                                $wpdb->query(
                                        $wpdb->prepare(
                                                "UPDATE {$wpdb->posts} SET post_status = 'completed'
                                                 WHERE ID = %d AND post_type = 'tutor_enrolled' AND post_status IN ('pending','processing')",
                                                $enrollment_id
                                        )
                                );
                                update_post_meta( $enrollment_id, '_tutor_enrolled_by_order_id', $order_id );
                                update_post_meta( $enrollment_id, 'time', current_time( 'mysql' ) );
                        }
                }

                $active = (int) $wpdb->get_var(
                        $wpdb->prepare(
                                "SELECT COUNT(*) FROM {$wpdb->posts}
                                 WHERE post_type = 'tutor_enrolled' AND post_parent = %d AND post_author = %d
                                 AND post_status = 'completed'",
                                $course_id,
                                $user_id
                        )
                );

                self::log( array(
                        'order_id' => $order_id,
                        'event'    => $active ? 'enrol_created_verified' : 'enrol_failed',
                        'user_id'  => $user_id,
                        'verified' => $active ? 1 : 0,
                        'note'     => 'course:' . $course_id,
                ) );
        }

        /**
         * Scan all paid WooCommerce orders and make sure enrolments exist.
         * Used by the admin repair tool after migrations or plugin changes.
         *
         * @return int Number of orders processed.
         */
        public static function repair_all() {
                if ( ! function_exists( 'wc_get_orders' ) ) {
                        return 0;
                }

                $orders = wc_get_orders( array(
                        'status'  => array( 'processing', 'completed' ),
                        'limit'   => 500,
                        'return'  => 'ids',
                ) );

                foreach ( $orders as $order_id ) {
                        self::ensure_order_enrolment( (int) $order_id );
                }

                return count( $orders );
        }
}

BICE_Enrolment::init();

/* -------------------------------------------------------------------------
 * Content access control
 * ---------------------------------------------------------------------- */

/**
 * Whether $user_id may open lesson/content $lesson_id.
 * Strategy: deny by default, allow only via verified Tutor enrolment into the
 * owning course (or an admin doing platform QA).
 *
 * @param int   $lesson_id Lesson / content post id.
 * @param int   $user_id   Candidate user.
 * @param array $course_id Optional out-param: set to the owning course id.
 * @return bool
 */
function bice_user_can_access_content( $lesson_id, $user_id, &$course_id = null ) {
        $lesson_id = (int) $lesson_id;
        $user_id   = (int) $user_id;

        if ( ! $lesson_id || ! $user_id ) {
                return false;
        }

        if ( user_can( $user_id, 'manage_options' ) ) {
                return true; // Administrators can QA every lesson.
        }

        $course_id = bice_lesson_course_id( $lesson_id );

        if ( ! $course_id ) {
                return false; // Secure default: no course context = no access.
        }

        if ( function_exists( 'tutor_utils' ) ) {
                $enrolled = tutor_utils()->is_enrolled( $course_id, $user_id );
                if ( $enrolled && is_object( $enrolled ) ) {
                        return true;
                }
        }

        // Direct SQL fallback (works even while Tutor is mid-upgrade).
        global $wpdb;
        $n = (int) $wpdb->get_var(
                $wpdb->prepare(
                        "SELECT COUNT(*) FROM {$wpdb->posts}
                         WHERE post_type = 'tutor_enrolled' AND post_parent = %d AND post_author = %d
                         AND post_status = 'completed'",
                        $course_id,
                        $user_id
                )
        );

        return $n > 0;
}
