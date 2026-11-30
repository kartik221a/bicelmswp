<?php
/**
 * BICE Core — admin tools.
 *
 * Settings > BICE LMS: platform status, secure media uploader (videos +
 * resources), enrolment repair and the payment audit trail.
 *
 * @package bice-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the settings page under Settings.
 */
function bice_core_admin_menu() {
	add_options_page(
		__( 'BICE LMS', 'bice-core' ),
		__( 'BICE LMS', 'bice-core' ),
		'manage_options',
		'bice-core',
		'bice_core_admin_page'
	);
}
add_action( 'admin_menu', 'bice_core_admin_menu' );

/**
 * Allowed media types per bucket.
 *
 * @return array
 */
function bice_core_allowed_media() {
	return array(
		'videos'    => array(
			'label' => __( 'Protected videos', 'bice-core' ),
			'ext'   => array( 'mp4', 'webm' ),
			'mime'  => array( 'video/mp4', 'video/webm' ),
			'max'   => 512, // MB — raised memory/time limits handled by the handler.
		),
		'resources' => array(
			'label' => __( 'Resources (notes & files)', 'bice-core' ),
			'ext'   => array( 'pdf', 'xlsx', 'xls', 'csv', 'docx', 'pptx', 'zip' ),
			'mime'  => array( 'application/pdf', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'text/csv', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip' ),
			'max'   => 50,
		),
	);
}

/**
 * Handle uploads (admin-post).
 */
function bice_core_handle_upload() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'bice-core' ) );
	}
	check_admin_referer( 'bice_upload_media' );

	$bucket = isset( $_POST['bucket'] ) ? sanitize_key( $_POST['bucket'] ) : '';
	$spec   = bice_core_allowed_media()[ $bucket ] ?? null;
	if ( ! $spec ) {
		wp_die( esc_html__( 'Unknown bucket.', 'bice-core' ) );
	}

	if ( empty( $_FILES['mediafile'] ) || ! is_array( $_FILES['mediafile'] ) ) {
		wp_die( esc_html__( 'No file received.', 'bice-core' ) );
	}

	$file    = $_FILES['mediafile']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- validated below via move_uploaded_file path + extension check.
	$name    = sanitize_file_name( (string) $file['name'] );
	$ext     = strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
	$check   = wp_check_filetype( $name, array_combine( $spec['mime'], array_map( fn( $m ) => explode( '/', $m )[1], $spec['mime'] ) ) );

	if ( ! in_array( $ext, $spec['ext'], true ) || empty( $check['type'] ) || ! in_array( $check['type'], $spec['mime'], true ) ) {
		wp_die( esc_html__( 'File type not allowed for this bucket.', 'bice-core' ) );
	}

	// WP text/zip sniffing guard.
	if ( function_exists( 'wp_check_filetype_and_ext' ) ) {
		$full = wp_check_filetype_and_ext( $file['tmp_name'], $name );
		if ( ! empty( $full['type'] ) && ! in_array( $full['type'], $spec['mime'], true ) ) {
			wp_die( esc_html__( 'File content does not match its extension.', 'bice-core' ) );
		}
	}

	$dir = bice_secure_media_dir() . '/' . $bucket;
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}

	// Keep the original name (sanitized) — ids in lesson meta reference it.
	$target = $dir . '/' . wp_unique_filename( $dir, $name );

	$moved = is_uploaded_file( $file['tmp_name'] ) && @move_uploaded_file( $file['tmp_name'], $target ); // phpcs:ignore
	if ( ! $moved ) {
		wp_die( esc_html__( 'Could not store the file.', 'bice-core' ) );
	}
	@chmod( $target, 0640 );

	// Sync video meta for lessons pointing at this video id (basename).
	if ( 'videos' === $bucket ) {
		$vid = pathinfo( $target, PATHINFO_FILENAME );
		bice_core_repoint_lesson_videos( (string) $vid );
	}

	wp_safe_redirect( admin_url( 'options-general.php?page=bice-core&done=upload&bucket=' . $bucket ) );
	exit;
}
add_action( 'admin_post_bice_upload_media', 'bice_core_handle_upload' );

/**
 * Re-sync lessons whose _bice_video_id matches a (re)uploaded video name.
 *
 * @param string $vid Video id.
 */
function bice_core_repoint_lesson_videos( $vid ) {
	$q = new WP_Query( array(
		'post_type'      => 'lesson',
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_query'     => array(
			array( 'key' => '_bice_video_id', 'value' => $vid ),
		),
	) );
	foreach ( $q->posts as $lesson_id ) {
		bice_sync_lesson_video_meta( (int) $lesson_id );
	}
}

/**
 * Handle media deletion.
 */
function bice_core_handle_delete() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'bice-core' ) );
	}
	check_admin_referer( 'bice_delete_media' );

	$bucket = isset( $_GET['bucket'] ) ? sanitize_key( $_GET['bucket'] ) : '';
	$file   = isset( $_GET['file'] ) ? sanitize_file_name( wp_unslash( $_GET['file'] ) ) : '';

	$spec = bice_core_allowed_media()[ $bucket ] ?? null;
	if ( $spec && $file && false === strpos( $file, '..' ) ) {
		$path = bice_secure_media_dir() . '/' . $bucket . '/' . $file;
		if ( is_file( $path ) ) {
			wp_delete_file( $path );
		}
	}

	wp_safe_redirect( admin_url( 'options-general.php?page=bice-core&done=delete&bucket=' . $bucket ) );
	exit;
}
add_action( 'admin_post_bice_delete_media', 'bice_core_handle_delete' );

/**
 * Handle enrolment repair.
 */
function bice_core_handle_repair() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'bice-core' ) );
	}
	check_admin_referer( 'bice_repair_enrolments' );

	$n = BICE_Enrolment::repair_all();

	wp_safe_redirect( admin_url( 'options-general.php?page=bice-core&done=repair&n=' . (int) $n ) );
	exit;
}
add_action( 'admin_post_bice_repair_enrolments', 'bice_core_handle_repair' );

/**
 * Render the admin page.
 */
function bice_core_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$firebase_ready = ( defined( 'BICE_FIREBASE_API_KEY' ) && BICE_FIREBASE_API_KEY ) || get_option( 'bice_fa_api_key' );
	$cashfree       = method_exists( 'WC_Payment_Gateways', 'instance' ) && class_exists( 'WC_Cashfree' );
	$cf_settings    = $cashfree ? get_option( 'woocommerce_cashfree_settings', array() ) : array();
	$cf_enabled     = ! empty( $cf_settings['enabled'] ) && 'yes' === $cf_settings['enabled'];
	$cf_keys_set    = ! empty( $cf_settings['app_id'] ) && ! empty( $cf_settings['secret_key'] );

	$media_base = bice_secure_media_dir();
	$writable   = is_dir( $media_base ) && is_writable( $media_base );

	$status = array(
		array(
			__( 'Firebase Authentication', 'bice-core' ),
			$firebase_ready ? __( 'Configured', 'bice-core' ) : __( 'Keys pending — Settings constants or BICE Firebase Auth options', 'bice-core' ),
			$firebase_ready,
		),
		array(
			__( 'Cashfree gateway', 'bice-core' ),
			$cashfree ? ( $cf_keys_set ? ( $cf_enabled ? __( 'Enabled with keys', 'bice-core' ) : __( 'Keys set, disabled', 'bice-core' ) ) : __( 'Enabled plugin; add app id + secret in WooCommerce → Payments', 'bice-core' ) ) : __( 'Cashfree plugin missing', 'bice-core' ),
			$cashfree && $cf_keys_set,
		),
		array(
			__( 'Secure media storage', 'bice-core' ),
			$writable ? __( 'Writable + protected (deny-all)', 'bice-core' ) : __( 'Not writable — check permissions', 'bice-core' ),
			$writable,
		),
	);

	$videos    = is_dir( $media_base . '/videos' ) ? (array) scandir( $media_base . '/videos' ) : array();
	$resources = is_dir( $media_base . '/resources' ) ? (array) scandir( $media_base . '/resources' ) : array();
	$videos    = array_filter( $videos, fn( $f ) => ! str_starts_with( $f, '.' ) && 'index.php' !== $f );
	$resources = array_filter( $resources, fn( $f ) => ! str_starts_with( $f, '.' ) && 'index.php' !== $f );

	global $wpdb;
	$recent_log = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}bice_payment_log ORDER BY id DESC LIMIT 25", ARRAY_A );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'BICE LMS — platform status', 'bice-core' ); ?></h1>

		<?php if ( isset( $_GET['done'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p>
				<?php
				switch ( sanitize_key( (string) $_GET['done'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					case 'upload':
						esc_html_e( 'File uploaded to secure media.', 'bice-core' );
						break;
					case 'delete':
						esc_html_e( 'File deleted.', 'bice-core' );
						break;
					case 'repair':
						echo esc_html( sprintf( __( 'Enrolment repair ran for %d paid orders.', 'bice-core' ), (int) $_GET['n'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						break;
				}
				?>
			</p></div>
		<?php endif; ?>

		<table class="widefat striped" style="max-width:720px">
			<thead><tr><th><?php esc_html_e( 'Component', 'bice-core' ); ?></th><th><?php esc_html_e( 'Status', 'bice-core' ); ?></th></tr></thead>
			<tbody>
				<?php foreach ( $status as $row ) : ?>
					<tr><td><strong><?php echo esc_html( $row[0] ); ?></strong></td>
					<td style="<?php echo $row[2] ? 'color:#1a7f37' : 'color:#C8102E'; ?>"><?php echo esc_html( $row[1] ); ?></td></tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<h2 style="margin-top:2rem"><?php esc_html_e( 'Secure media — upload', 'bice-core' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Files here are never publicly accessible: students receive short-lived signed links only after enrolment checks. Reference uploaded videos from lessons with the video id (file name without extension), e.g. set the lesson meta _bice_video_id.', 'bice-core' ); ?></p>

		<?php foreach ( bice_core_allowed_media() as $bucket => $spec ) : ?>
			<div style="background:#fff;border:1px solid #c3c4c7;padding:16px;margin-top:12px;max-width:720px">
				<h3 style="margin-top:0"><?php echo esc_html( $spec['label'] ); ?> (<?php echo esc_html( $bucket ); ?>)</h3>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" style="display:flex;gap:8px;align-items:center">
					<input type="hidden" name="action" value="bice_upload_media">
					<input type="hidden" name="bucket" value="<?php echo esc_attr( $bucket ); ?>">
					<?php wp_nonce_field( 'bice_upload_media' ); ?>
					<input type="file" name="mediafile" required accept="<?php echo esc_attr( '.' . implode( ',.', $spec['ext'] ) ); ?>">
					<button type="submit" class="button button-primary"><?php esc_html_e( 'Upload', 'bice-core' ); ?></button>
					<span class="description">max <?php echo esc_html( (string) $spec['max'] ); ?> MB — <?php echo esc_html( implode( ', ', $spec['ext'] ) ); ?></span>
				</form>
				<?php
				$files = 'videos' === $bucket ? $videos : $resources;
				if ( $files ) :
					?>
					<table class="widefat striped" style="margin-top:10px">
						<thead><tr><th><?php esc_html_e( 'File', 'bice-core' ); ?></th><th style="width:90px"><?php esc_html_e( 'Size', 'bice-core' ); ?></th><th style="width:70px"></th></tr></thead>
						<tbody>
							<?php foreach ( $files as $f ) : ?>
								<tr>
									<td><code><?php echo esc_html( $f ); ?></code></td>
									<td><?php echo esc_html( size_format( (int) @filesize( $media_base . '/' . $bucket . '/' . $f ) ) ); // phpcs:ignore ?></td>
									<td><a class="button-link-delete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=bice_delete_media&bucket=' . $bucket . '&file=' . rawurlencode( $f ) ), 'bice_delete_media' ) ); ?>" onclick="return confirm('Delete this file?')"><?php esc_html_e( 'Delete', 'bice-core' ); ?></a></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php else : ?>
					<p class="description"><?php esc_html_e( 'No files uploaded yet.', 'bice-core' ); ?></p>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>

		<h2 style="margin-top:2rem"><?php esc_html_e( 'Maintenance', 'bice-core' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="bice_repair_enrolments">
			<?php wp_nonce_field( 'bice_repair_enrolments' ); ?>
			<p><button type="submit" class="button button-secondary"><?php esc_html_e( 'Repair enrolments for all paid orders', 'bice-core' ); ?></button></p>
			<p class="description"><?php esc_html_e( 'Re-runs the idempotent enrolment engine across every processing/completed WooCommerce order. Safe to run repeatedly.', 'bice-core' ); ?></p>
		</form>

		<h2 style="margin-top:2rem"><?php esc_html_e( 'Payment audit trail (latest 25)', 'bice-core' ); ?></h2>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Time', 'bice-core' ); ?></th><th><?php esc_html_e( 'Order', 'bice-core' ); ?></th><th><?php esc_html_e( 'Gateway ref', 'bice-core' ); ?></th><th><?php esc_html_e( 'Event', 'bice-core' ); ?></th><th><?php esc_html_e( 'User', 'bice-core' ); ?></th><th><?php esc_html_e( 'Amount', 'bice-core' ); ?></th><th><?php esc_html_e( 'Note', 'bice-core' ); ?></th></tr></thead>
			<tbody>
				<?php if ( $recent_log ) : ?>
					<?php foreach ( $recent_log as $row ) : ?>
						<tr>
							<td><?php echo esc_html( $row['created_at'] ); ?></td>
							<td>#<?php echo esc_html( (string) $row['order_id'] ); ?></td>
							<td><?php echo esc_html( $row['gateway_order_id'] ?: '—' ); ?></td>
							<td><code><?php echo esc_html( $row['event'] ); ?></code></td>
							<td><?php echo esc_html( $row['user_id'] ? (string) $row['user_id'] : '—' ); ?></td>
							<td><?php echo esc_html( $row['amount'] ?: '—' ); ?></td>
							<td><?php echo esc_html( $row['note'] ?: '' ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr><td colspan="7"><?php esc_html_e( 'No events yet.', 'bice-core' ); ?></td></tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}
