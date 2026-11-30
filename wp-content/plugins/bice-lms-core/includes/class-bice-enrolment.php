<?php
/**
 * Enrolment bridge: WooCommerce <-> Tutor LMS <-> Razorpay (Tutor 4.x schema).
 *
 * How Tutor 4.x enrolments work (verified from plugin source):
 *  - Enrolment is a post of type `tutor_enrolled`; post_author = student,
 *    post_parent = course; post_status = completed | pending | cancel.
 *  - Order/product linkage lives on enrollment meta `_tutor_enrolled_by_order_id`
 *    and `_tutor_enrolled_by_product_id`.
 *  - Tutor's own WooCommerce integration enrolls students when orders come in
 *    and flips enrollment status when the order completes.
 *
 * This module is the VERIFICATION and REPAIR layer around that flow:
 *  - Logs every order transition to the audit table (bwp_bice_payment_log).
 *  - Verifies enrolment exists after completed/processing orders; repairs via
 *    verified records when the gateway callback raced.
 *  - Revokes enrolments on refund/cancel (idempotent).
 *  - Hourly sweep for missed enrolments.
 *
 * A student can never obtain paid access by opening a success page: only
 * verified WooCommerce order records drive enrolment here.
 *
 * @package BICE_LMS_Core
 */

defined( 'ABSPATH' ) || exit;

use Tutor\Models\EnrollmentModel;

class BICE_Enrolment {

        public static function init(): void {
                // Prefer WooCommerce monetisation when both plugins are active.
                add_action( 'admin_init', array( __CLASS__, 'prefer_wc_monetization' ) );
                add_action( 'plugins_loaded', array( __CLASS__, 'prefer_wc_monetization' ), 30 );

                // Audit + verify enrolments after WooCommerce completes / processes an order.
                add_action( 'woocommerce_order_status_completed', array( __CLASS__, 'on_order_paid' ), 20 );
                add_action( 'woocommerce_order_status_processing', array( __CLASS__, 'on_order_paid' ), 20 );

                // Refunds / cancellations / failures.
                add_action( 'woocommerce_order_status_refunded', array( __CLASS__, 'on_order_revoked' ), 20 );
                add_action( 'woocommerce_order_status_cancelled', array( __CLASS__, 'on_order_revoked' ), 20 );
                add_action( 'woocommerce_order_status_failed', array( __CLASS__, 'log_failed' ), 20 );

                // Generic audit trail for every transition.
                add_action( 'woocommerce_order_status_changed', array( __CLASS__, 'log_order_transition' ), 10, 4 );

                // Idempotent enrolment repair sweep (hourly).
                add_action( 'bice_enrolment_sweep', array( __CLASS__, 'sweep_unenrolled_orders' ) );
                if ( ! wp_next_scheduled( 'bice_enrolment_sweep' ) ) {
                        wp_schedule_event( time() + HOUR_IN_SECONDS, 'hourly', 'bice_enrolment_sweep' );
                }
        }

        /**
         * With WooCommerce active, paid courses must be monetized through it
         * (so purchases and enrolments flow through verified order records).
         */
        public static function prefer_wc_monetization(): void {
                if ( ! class_exists( 'WooCommerce' ) ) {
                        return;
                }
                $tutor_options = get_option( 'tutor_option', array() );
                if ( ( $tutor_options['monetize_by'] ?? '' ) !== 'wc' ) {
                        $tutor_options['monetize_by'] = 'wc';
                        update_option( 'tutor_option', $tutor_options );
                }
        }

        /* ---------------------------------------------------------------------
         * Core: verified enrolment
         * ------------------------------------------------------------------- */

        /**
         * Ensure every course item in a PAID order is enrolled.
         *
         * @param int $order_id WooCommerce order id.
         */
        public static function ensure_order_enrolment( int $order_id ): void {
                $order = wc_get_order( $order_id );
                if ( ! $order ) {
                        return;
                }

                $user_id = (int) $order->get_user_id();
                if ( ! $user_id ) {
                        bice_log_payment( array(
                                'order_id' => $order_id,
                                'event'    => 'enrol_skipped_guest',
                                'amount'   => (float) $order->get_total(),
                                'note'     => 'Order has no user account (guest checkout disabled for courses)',
                        ) );
                        return;
                }

                foreach ( $order->get_items() as $item ) {
                        $course_id = self::course_id_for_product( (int) $item->get_product_id() );
                        if ( ! $course_id ) {
                                continue;
                        }

                        self::ensure_course_enrolment( $course_id, $user_id, $order_id );
                }
        }

        /**
         * Ensure one course enrolment for one paid order.
         *
         * @param int $course_id Course id.
         * @param int $user_id    Student id.
         * @param int $order_id   Order id.
         */
        public static function ensure_course_enrolment( int $course_id, int $user_id, int $order_id ): void {
                // Direct DB lookup: TutorCache poisons tutor_utils()->is_enrolled()
                // within a request (a pre-payment false result sticks), which
                // would create duplicate enrolments.
                global $wpdb;
                $enrolled_id = (int) $wpdb->get_var(
                        $wpdb->prepare(
                                "SELECT ID FROM {$wpdb->posts}
                                  WHERE post_type = %s AND post_parent = %d AND post_author = %d
                                    AND post_status IN (%s, %s)
                                  ORDER BY ID ASC LIMIT 1",
                                EnrollmentModel::POST_TYPE,
                                $course_id,
                                $user_id,
                                EnrollmentModel::STATUS_COMPLETED,
                                EnrollmentModel::STATUS_PENDING
                        )
                );

                if ( $enrolled_id ) {
                        // Note: fetch the status from the post directly.
                        $current_status = get_post_status( $enrolled_id );
                        if ( EnrollmentModel::STATUS_PENDING === $current_status ) {
                                // Payment verified now: flip pending -> completed.
                                tutor_utils()->course_enrol_status_change( $enrolled_id, EnrollmentModel::STATUS_COMPLETED );
                                bice_log_payment( array(
                                        'order_id' => $order_id,
                                        'event'    => 'enrol_completed_pending',
                                        'verified' => 1,
                                        'user_id'  => $user_id,
                                        'note'     => 'course:' . $course_id,
                                ) );
                                do_action( 'tutor_after_enrolled', $course_id, $user_id, $enrolled_id );
                                do_action( 'bice_student_enrolled', $user_id, $course_id, $order_id );
                        } else {
                                bice_log_payment( array(
                                        'order_id' => $order_id,
                                        'event'    => 'enrol_already_active',
                                        'verified' => 1,
                                        'user_id'  => $user_id,
                                        'note'     => 'course:' . $course_id,
                                ) );
                        }
                        return;
                }

                // No enrollment record: create it (verified payment path).
                $enrolled_id = wp_insert_post( array(
                        'post_type'     => EnrollmentModel::POST_TYPE,
                        'post_title'    => __( 'Course Enrolled', 'bice-lms-core' ) . ' - order #' . $order_id,
                        'post_status'   => EnrollmentModel::STATUS_COMPLETED,
                        'post_author'   => $user_id,
                        'post_parent'   => $course_id,
                        'post_date_gmt' => current_time( 'mysql', true ),
                ) );

                if ( is_wp_error( $enrolled_id ) || ! $enrolled_id ) {
                        bice_log_payment( array(
                                'order_id' => $order_id,
                                'event'    => 'enrol_create_failed',
                                'verified' => 0,
                                'user_id'  => $user_id,
                                'note'     => 'course:' . $course_id,
                        ) );
                        return;
                }

                update_post_meta( $enrolled_id, EnrollmentModel::ENROLLMENT_ORDER_ID_META, $order_id );
                update_post_meta( $enrolled_id, EnrollmentModel::ENROLLMENT_PRODUCT_ID_META, tutor_utils()->get_course_product_id( $course_id ) );

                // Mark the WC order as a tutor order for the course (same as native flow).
                if ( class_exists( 'TUTOR\Course' ) ) {
                        $order = wc_get_order( $order_id );
                        if ( $order ) {
                                $order->update_meta_data( \TUTOR\Course::IS_TUTOR_ORDER_FOR_COURSE_META, tutor_time() );
                                $order->update_meta_data( \TUTOR\Course::TUTOR_ORDER_FOR_COURSE_ID_META . $course_id, $enrolled_id );
                                $order->save();
                        }
                }

                update_user_meta( $user_id, 'is_tutor_student', tutor_time() );

                bice_log_payment( array(
                        'order_id' => $order_id,
                        'event'    => 'enrol_created_verified',
                        'verified' => 1,
                        'user_id'  => $user_id,
                        'note'     => 'course:' . $course_id,
                ) );

                do_action( 'tutor_after_enrolled', $course_id, $user_id, $enrolled_id );
                do_action( 'bice_student_enrolled', $user_id, $course_id, $order_id );
        }

        public static function on_order_paid( int $order_id ): void {
                self::ensure_order_enrolment( $order_id );
        }

        public static function log_failed( int $order_id ): void {
                $order = wc_get_order( $order_id );
                bice_log_payment( array(
                        'order_id' => $order_id,
                        'event'    => 'order_failed',
                        'verified' => 0,
                        'user_id'  => $order ? (int) $order->get_user_id() : null,
                        'amount'   => $order ? (float) $order->get_total() : null,
                        'note'     => $order && $order->get_payment_method() ? 'gateway:' . $order->get_payment_method() : '',
                ) );
        }

        /* ---------------------------------------------------------------------
         * Revocation (refund / cancel)
         * ------------------------------------------------------------------- */

        public static function on_order_revoked( int $order_id ): void {
                $order = wc_get_order( $order_id );
                if ( ! $order ) {
                        return;
                }
                $user_id = (int) $order->get_user_id();
                if ( ! $user_id ) {
                        return;
                }

                foreach ( $order->get_items() as $item ) {
                        $course_id = self::course_id_for_product( (int) $item->get_product_id() );
                        if ( ! $course_id ) {
                                continue;
                        }

                        $enrolled = tutor_utils()->is_enrolled( $course_id, $user_id );
                        if ( $enrolled && is_object( $enrolled ) && EnrollmentModel::STATUS_CANCEL !== get_post_status( $enrolled->ID ) ) {
                                tutor_utils()->course_enrol_status_change( $enrolled->ID, EnrollmentModel::STATUS_CANCEL );

                                bice_log_payment( array(
                                        'order_id' => $order_id,
                                        'event'    => 'enrol_revoked',
                                        'verified' => 1,
                                        'user_id'  => $user_id,
                                        'amount'   => (float) $order->get_total(),
                                        'note'     => 'course:' . $course_id . ' via refund/cancel',
                                ) );

                                do_action( 'bice_student_enrolment_revoked', $user_id, $course_id, $order_id );
                        }
                }
        }

        /**
         * Log every order status change into the audit table (payment trail).
         */
        public static function log_order_transition( $order_id, $from, $to, $order ): void {
                bice_log_payment( array(
                        'order_id' => (int) $order_id,
                        'event'    => 'order_' . ( $to ?? 'unknown' ),
                        'verified' => in_array( $to, array( 'completed', 'processing' ), true ) ? 1 : 0,
                        'user_id'  => $order ? (int) $order->get_user_id() : null,
                        'amount'   => $order ? (float) $order->get_total() : null,
                        'note'     => $order && $order->get_payment_method() ? 'gateway:' . $order->get_payment_method() : '',
                ) );
        }

        /* ---------------------------------------------------------------------
         * Product <-> course linkage
         * ------------------------------------------------------------------- */

        /**
         * Course id for a WooCommerce product.
         *
         * Tutor 4.x stores the product on the course meta `_tutor_course_product_id`.
         *
         * @param int $product_id Product id.
         * @return int Course id or 0.
         */
        public static function course_id_for_product( int $product_id ): int {
                global $wpdb;

                $course_id = (int) $wpdb->get_var(
                        $wpdb->prepare(
                                "SELECT post_id FROM {$wpdb->postmeta}
                                  WHERE meta_key = '_tutor_course_product_id' AND meta_value = %s
                                  LIMIT 1",
                                (string) $product_id
                        )
                );

                if ( ! $course_id ) {
                        // Variable products: check the parent.
                        $product = function_exists( 'wc_get_product' ) ? wc_get_product( $product_id ) : null;
                        if ( $product && $product->get_parent_id() ) {
                                $course_id = (int) $wpdb->get_var(
                                        $wpdb->prepare(
                                                "SELECT post_id FROM {$wpdb->postmeta}
                                                  WHERE meta_key = '_tutor_course_product_id' AND meta_value = %s
                                                  LIMIT 1",
                                                (string) $product->get_parent_id()
                                        )
                                );
                        }
                }

                return $course_id;
        }

        /* ---------------------------------------------------------------------
         * Hourly repair sweep
         * ------------------------------------------------------------------- */

        public static function sweep_unenrolled_orders(): void {
                if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'tutor_utils' ) ) {
                        return;
                }
                $orders = wc_get_orders( array(
                        'status'       => array( 'completed', 'processing' ),
                        'limit'        => 100,
                        'date_created' => '>' . ( time() - WEEK_IN_SECONDS ),
                ) );

                foreach ( $orders as $order ) {
                        $needs_check = false;
                        foreach ( $order->get_items() as $item ) {
                                if ( self::course_id_for_product( (int) $item->get_product_id() ) ) {
                                        $needs_check = true;
                                        break;
                                }
                        }
                        if ( $needs_check ) {
                                self::ensure_order_enrolment( $order->get_id() );
                        }
                }
        }
}
