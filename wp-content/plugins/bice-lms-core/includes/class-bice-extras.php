<?php
/**
 * Extras: certificates, wishlist, notifications, admin analytics, payment log.
 *
 * @package BICE_LMS_Core
 */

defined( 'ABSPATH' ) || exit;

class BICE_Extras {

	public static function init(): void {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );

		// Certificates on course completion.
		add_action( 'tutor_course_complete_after', array( __CLASS__, 'issue_certificate' ), 10, 3 );

		// Wishlist toggle via AJAX-ish REST.
		// Notifications on enrolment/completion.
		add_action( 'bice_student_enrolled', array( __CLASS__, 'notify_enrolled' ), 10, 3 );

		// Admin analytics + payment log + firebase status.
		add_action( 'admin_menu', array( __CLASS__, 'admin_pages' ) );

		// Certificate public page.
		add_action( 'init', array( __CLASS__, 'add_certificate_rewrite' ) );
		add_action( 'template_redirect', array( __CLASS__, 'handle_certificate_page' ) );
	}

	/* ---------------------------------------------------------------------
	 * Certificates (custom - Tutor LMS free has none)
	 * ------------------------------------------------------------------- */

	public static function issue_certificate( int $course_id, int $user_id, $completion ): void {
		global $wpdb;
		$table = $wpdb->prefix . 'bice_certificates';

		$exists = (int) $wpdb->get_var(
			$wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE user_id = %d AND course_id = %d", $user_id, $course_id )
		);
		if ( $exists ) {
			return;
		}

		$code = strtoupper( 'BICE-' . substr( bin2hex( random_bytes( 12 ) ), 0, 12 ) );
		$wpdb->insert( $table, array(
			'user_id'           => $user_id,
			'course_id'         => $course_id,
			'verification_code' => $code,
			'completed_at'      => current_time( 'mysql', true ),
		), array( '%d', '%d', '%s', '%s' ) );

		self::notify( $user_id, sprintf(
			/* translators: %s: course name */
			__( 'Congratulations! You completed %s. Your certificate is ready in your dashboard.', 'bice-lms-core' ),
			get_the_title( $course_id )
		), 'certificate' );
	}

	public static function add_certificate_rewrite(): void {
		add_rewrite_rule( '^certificate/([A-Za-z0-9\-]+)/?$', 'index.php?bice_certificate=$matches[1]', 'top' );
		add_rewrite_tag( '%bice_certificate%', '([A-Za-z0-9\-]+)' );
	}

	public static function handle_certificate_page(): void {
		global $wp;
		if ( empty( $wp->query_vars['bice_certificate'] ) ) {
			return;
		}

		$code = sanitize_text_field( $wp->query_vars['bice_certificate'] );
		global $wpdb;
		$table = $wpdb->prefix . 'bice_certificates';
		$row   = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE verification_code = %s", $code ) );

		nocache_headers();
		header( 'Content-Type: text/html; charset=utf-8' );
		if ( ! $row ) {
			status_header( 404 );
			echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Certificate not found</title></head><body style="font-family:sans-serif;text-align:center;padding:80px;"><h1>Certificate not found</h1><p>Verification code <strong>' . esc_html( $code ) . '</strong> is not valid.</p></body></html>';
			exit;
		}

		$user   = get_userdata( (int) $row->user_id );
		$course = get_post( (int) $row->course_id );
		$name   = $user ? $user->display_name : 'Student';
		$course_name = $course ? $course->post_title : 'Course';
		$date   = gmdate( 'd M Y', strtotime( $row->completed_at ) );
		?>
		<!DOCTYPE html>
		<html lang="en">
		<head>
			<meta charset="utf-8" />
			<meta name="viewport" content="width=device-width, initial-scale=1" />
			<title>Certificate of Completion - <?php echo esc_html( $name ); ?></title>
			<style>
				body { font-family: Georgia, 'Times New Roman', serif; background: #f1f5f9; margin: 0; padding: 40px 16px; }
				.cert {
					max-width: 900px; margin: 0 auto; background: #fff; padding: 64px 72px;
					border: 1px solid #e2e8f0; border-top: 10px solid #1e3a8a;
					box-shadow: 0 16px 40px rgba(15,23,42,.12); text-align: center;
				}
				.brand { font-family: Arial, sans-serif; font-weight: 800; color: #1e3a8a; letter-spacing: 2px; font-size: 22px; }
				.kicker { font-family: Arial, sans-serif; color: #d97706; text-transform: uppercase; letter-spacing: 4px; font-size: 13px; margin: 28px 0 8px; }
				h1 { font-size: 42px; margin: 0 0 10px; color: #0f172a; }
				.recipient { font-size: 34px; font-style: italic; color: #3b5bdb; margin: 18px 0 6px; }
				.line { width: 220px; border-bottom: 2px solid #d97706; margin: 12px auto 24px; }
				.course { font-size: 20px; color: #475569; margin: 6px 0 4px; }
				.meta { font-family: Arial, sans-serif; font-size: 13px; color: #94a3b8; margin-top: 36px; }
				.meta code { background: #f1f5f9; padding: 3px 8px; border-radius: 6px; }
				@media print { body { background: #fff; padding: 0; } .cert { box-shadow: none; border: 1px solid #e2e8f0; } .no-print { display: none; } }
				.no-print { text-align: center; margin-bottom: 24px; }
				.no-print button { background: #3b5bdb; color: #fff; border: 0; padding: 12px 28px; border-radius: 8px; font-size: 15px; cursor: pointer; }
			</style>
		</head>
		<body>
			<div class="no-print"><button onclick="window.print()">Print / Save as PDF</button></div>
			<div class="cert">
				<div class="brand">BICE LEARNING</div>
				<div class="kicker">Certificate of Completion</div>
				<h1>Awarded to</h1>
				<div class="recipient"><?php echo esc_html( $name ); ?></div>
				<div class="line"></div>
				<p class="course">for successfully completing</p>
				<h2><?php echo esc_html( $course_name ); ?></h2>
				<p class="meta">
					Completed on <?php echo esc_html( $date ); ?> &middot;
					Verification code <code><?php echo esc_html( $row->verification_code ); ?></code><br />
					Verify authenticity at <?php echo esc_html( home_url( '/certificate/' . $row->verification_code ) ); ?>
				</p>
			</div>
		</body>
		</html>
		<?php
		exit;
	}

	/* ---------------------------------------------------------------------
	 * Wishlist + notifications (REST)
	 * ------------------------------------------------------------------- */

	public static function register_routes(): void {
		register_rest_route( 'bice/v1', '/wishlist', array(
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'rest_wishlist_toggle' ),
				'permission_callback' => 'is_user_logged_in',
				'args'                => array(
					'course_id' => array( 'required' => true, 'validate_callback' => function ( $p ) { return is_numeric( $p ); } ),
				),
			),
		) );
		register_rest_route( 'bice/v1', '/notifications', array(
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'rest_notifications' ),
				'permission_callback' => 'is_user_logged_in',
			),
		) );
	}

	public static function rest_wishlist_toggle( WP_REST_Request $request ) {
		$course_id = absint( $request->get_param( 'course_id' ) );
		if ( ! $course_id || 'courses' !== get_post_type( $course_id ) ) {
			return new WP_Error( 'bice_bad_course', __( 'Invalid course.', 'bice-lms-core' ), array( 'status' => 400 ) );
		}
		$user_id = get_current_user_id();
		$list    = (array) get_user_meta( $user_id, 'bice_wishlist', true );

		$in_list = in_array( $course_id, $list, true );
		if ( $in_list ) {
			$list = array_values( array_diff( $list, array( $course_id ) ) );
		} else {
			$list[] = $course_id;
		}
		update_user_meta( $user_id, 'bice_wishlist', $list );

		return rest_ensure_response( array( 'ok' => true, 'in_wishlist' => ! $in_list, 'count' => count( $list ) ) );
	}

	public static function rest_notifications( WP_REST_Request $request ) {
		$items = self::get_notifications( get_current_user_id() );
		return rest_ensure_response( array( 'ok' => true, 'items' => $items ) );
	}

	public static function notify( int $user_id, string $message, string $type = 'info' ): void {
		$items   = (array) get_user_meta( $user_id, 'bice_notifications', true );
		$items[] = array(
			'message' => $message,
			'type'    => $type,
			'time'    => time(),
			'read'    => false,
		);
		// Keep the newest 30.
		$items = array_slice( array_reverse( $items ), 0, 30 );
		update_user_meta( $user_id, 'bice_notifications', $items );
	}

	public static function get_notifications( int $user_id ): array {
		$items = (array) get_user_meta( $user_id, 'bice_notifications', true );
		return array_reverse( $items );
	}

	public static function notify_enrolled( int $user_id, int $course_id, int $order_id ): void {
		self::notify( $user_id, sprintf(
			/* translators: %s: course name */
			__( 'You are now enrolled in %s. Start learning from your dashboard.', 'bice-lms-core' ),
			get_the_title( $course_id )
		), 'enrolment' );
	}

	/* ---------------------------------------------------------------------
	 * Admin pages: analytics + payment log + firebase status
	 * ------------------------------------------------------------------- */

	public static function admin_pages(): void {
		add_submenu_page( 'bice-platform', __( 'Analytics', 'bice-lms-core' ), __( 'Analytics', 'bice-lms-core' ), 'manage_options', 'bice-analytics', array( __CLASS__, 'render_analytics' ) );
		add_submenu_page( 'bice-platform', __( 'Payment Log', 'bice-lms-core' ), __( 'Payment Log', 'bice-lms-core' ), 'manage_options', 'bice-paylog', array( __CLASS__, 'render_paylog' ) );
	}

	public static function render_analytics(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Insufficient permissions.', 'bice-lms-core' ) );
		}
		global $wpdb;

		$total_students = count_users();
		$students       = $total_students['avail_roles']['subscriber'] ?? 0;

		$courses = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'courses' AND post_status = 'publish'" );

		$revenue = 0.0;
		$order_count = 0;
		if ( class_exists( 'WooCommerce' ) ) {
			$revenue = (float) $wpdb->get_var(
				"SELECT SUM(meta_total.meta_value)
				   FROM {$wpdb->posts} p
				   INNER JOIN {$wpdb->postmeta} meta_total ON meta_total.post_id = p.ID AND meta_total.meta_key = '_order_total'
				  WHERE p.post_type = 'shop_order' AND p.post_status IN ('wc-completed','wc-processing')"
			);
			$order_count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'shop_order' AND post_status IN ('wc-completed','wc-processing')" );
		}

		$enrolments = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}tutor_enrollments WHERE status = 'completed'" );
		$completions = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}bice_certificates" );

		$recent_orders = $wpdb->get_results(
			"SELECT p.ID, p.post_date, total.meta_value AS total, p.post_status
			   FROM {$wpdb->posts} p
			   LEFT JOIN {$wpdb->postmeta} total ON total.post_id = p.ID AND total.meta_key = '_order_total'
			  WHERE p.post_type = 'shop_order'
			  ORDER BY p.post_date DESC LIMIT 10", ARRAY_A
		);
		?>
		<div class="wrap">
			<h1>BICE Analytics</h1>
			<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin:24px 0;max-width:1000px;">
				<div style="background:#fff;border:1px solid #dcdcde;padding:20px;border-radius:8px;"><h2 style="margin:0;font-size:15px;color:#646970;">Total students</h2><p style="font-size:32px;margin:8px 0 0;font-weight:700;"><?php echo esc_html( $students ); ?></p></div>
				<div style="background:#fff;border:1px solid #dcdcde;padding:20px;border-radius:8px;"><h2 style="margin:0;font-size:15px;color:#646970;">Published courses</h2><p style="font-size:32px;margin:8px 0 0;font-weight:700;"><?php echo esc_html( $courses ); ?></p></div>
				<div style="background:#fff;border:1px solid #dcdcde;padding:20px;border-radius:8px;"><h2 style="margin:0;font-size:15px;color:#646970;">Revenue (paid orders)</h2><p style="font-size:32px;margin:8px 0 0;font-weight:700;"><?php echo esc_html( function_exists( 'wc_price' ) ? wc_price( $revenue ) : $revenue ); ?></p></div>
				<div style="background:#fff;border:1px solid #dcdcde;padding:20px;border-radius:8px;"><h2 style="margin:0;font-size:15px;color:#646970;">Orders</h2><p style="font-size:32px;margin:8px 0 0;font-weight:700;"><?php echo esc_html( $order_count ); ?></p></div>
				<div style="background:#fff;border:1px solid #dcdcde;padding:20px;border-radius:8px;"><h2 style="margin:0;font-size:15px;color:#646970;">Enrolments</h2><p style="font-size:32px;margin:8px 0 0;font-weight:700;"><?php echo esc_html( $enrolments ); ?></p></div>
				<div style="background:#fff;border:1px solid #dcdcde;padding:20px;border-radius:8px;"><h2 style="margin:0;font-size:15px;color:#646970;">Completions</h2><p style="font-size:32px;margin:8px 0 0;font-weight:700;"><?php echo esc_html( $completions ); ?></p></div>
			</div>

			<h2>Recent orders</h2>
			<table class="widefat striped" style="max-width:900px;">
				<thead><tr><th>Order</th><th>Date</th><th>Total</th><th>Status</th></tr></thead>
				<tbody>
				<?php if ( empty( $recent_orders ) ) : ?>
					<tr><td colspan="4">No orders yet.</td></tr>
				<?php else : ?>
					<?php foreach ( $recent_orders as $o ) : ?>
						<tr>
							<td><a href="<?php echo esc_url( admin_url( 'post.php?post=' . $o['ID'] . '&action=edit' ) ); ?>">#<?php echo esc_html( $o['ID'] ); ?></a></td>
							<td><?php echo esc_html( $o['post_date'] ); ?></td>
							<td><?php echo esc_html( $o['total'] ); ?></td>
							<td><?php echo esc_html( $o['post_status'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
				</tbody>
			</table>

			<h2>Platform configuration status</h2>
			<table class="widefat striped" style="max-width:900px;">
				<tbody>
					<tr><td>Firebase Authentication</td><td><?php echo BICE_Firebase_Auth::is_configured() ? '<strong style="color:green;">Configured</strong> (keys set in wp-config.php)' : '<strong style="color:#d63638;">Not configured</strong> - add BICE_FIREBASE_API_KEY and BICE_FIREBASE_PROJECT_ID to wp-config.php'; ?></td></tr>
					<tr><td>WooCommerce</td><td><?php echo class_exists( 'WooCommerce' ) ? '<strong style="color:green;">Active</strong>' : '<strong style="color:#d63638;">Inactive</strong>'; ?></td></tr>
					<tr><td>Monetisation</td><td><?php echo esc_html( get_option( 'tutor_option' )['monetize_by'] ?? 'unknown' ); ?></td></tr>
					<tr><td>Razorpay</td><td><?php echo class_exists( 'Razorpay' ) || defined( 'RAZORPAY_PLUGIN_VERSION' ) ? '<strong style="color:green;">Plugin active</strong> - configure keys in WooCommerce > Payments' : 'Check WooCommerce > Payments for Razorpay settings'; ?></td></tr>
					<tr><td>Secure video storage</td><td><code><?php echo esc_html( BICE_SECURE_VIDEO_DIR ); ?></code> (writable: <?php echo is_writable( BICE_SECURE_VIDEO_DIR ) ? 'yes' : 'NO'; ?>)</td></tr>
					<tr><td>Secure resource storage</td><td><code><?php echo esc_html( BICE_SECURE_RESOURCE_DIR ); ?></code> (writable: <?php echo is_writable( BICE_SECURE_RESOURCE_DIR ) ? 'yes' : 'NO'; ?>)</td></tr>
				</tbody>
			</table>
		</div>
		<?php
	}

	public static function render_paylog(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Insufficient permissions.', 'bice-lms-core' ) );
		}
		global $wpdb;
		$table = $wpdb->prefix . 'bice_payment_log';
		$rows  = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY id DESC LIMIT 200", ARRAY_A );
		?>
		<div class="wrap">
			<h1>BICE Payment &amp; Security Log</h1>
			<p>Audit trail of orders, enrolments, refunds and verification events. 200 most recent shown.</p>
			<table class="widefat striped">
				<thead><tr><th>ID</th><th>When (UTC)</th><th>Event</th><th>Order</th><th>User</th><th>Amount</th><th>Verified</th><th>Note</th></tr></thead>
				<tbody>
				<?php if ( empty( $rows ) ) : ?>
					<tr><td colspan="8">No events logged yet.</td></tr>
				<?php else : ?>
					<?php foreach ( $rows as $r ) : ?>
						<tr>
							<td><?php echo esc_html( $r['id'] ); ?></td>
							<td><?php echo esc_html( $r['created_at'] ); ?></td>
							<td><code><?php echo esc_html( $r['event'] ); ?></code></td>
							<td><?php echo esc_html( $r['order_id'] ?: '-' ); ?></td>
							<td><?php echo esc_html( $r['user_id'] ? get_userdata( (int) $r['user_id'] )->user_login ?? $r['user_id'] : '-' ); ?></td>
							<td><?php echo esc_html( $r['amount'] ?: '-' ); ?></td>
							<td><?php echo esc_html( $r['verified'] ? 'yes' : 'no' ); ?></td>
							<td><?php echo esc_html( $r['note'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
	}
}
