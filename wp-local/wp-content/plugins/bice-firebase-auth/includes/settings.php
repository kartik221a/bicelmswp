<?php
/**
 * BICE Firebase Auth — admin settings page.
 *
 * @package bice-firebase-auth
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

/**
 * Register settings.
 */
function bice_fa_register_settings() {
        register_setting( 'bice_fa', 'bice_fa_api_key', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field' ) );
        register_setting( 'bice_fa', 'bice_fa_project_id', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field' ) );
        register_setting( 'bice_fa', 'bice_fa_auth_domain', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field' ) );
        register_setting( 'bice_fa', 'bice_fa_google_enabled', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field' ) );
}
add_action( 'admin_init', 'bice_fa_register_settings' );

/**
 * Settings page under Options.
 */
function bice_fa_settings_page() {
        add_options_page(
                __( 'BICE Firebase Auth', 'bice-firebase-auth' ),
                __( 'BICE Firebase Auth', 'bice-firebase-auth' ),
                'manage_options',
                'bice-firebase-auth',
                'bice_fa_render_settings'
        );
}
add_action( 'admin_menu', 'bice_fa_settings_page' );

/**
 * Render the settings screen.
 */
function bice_fa_render_settings() {
        if ( ! current_user_can( 'manage_options' ) ) {
                return;
        }
        $api_key     = esc_attr( get_option( 'bice_fa_api_key', '' ) );
        $project_id  = esc_attr( get_option( 'bice_fa_project_id', '' ) );
        $auth_domain = esc_attr( get_option( 'bice_fa_auth_domain', '' ) );
        $google      = get_option( 'bice_fa_google_enabled', '1' );
        $const_key   = defined( 'BICE_FIREBASE_API_KEY' ) && BICE_FIREBASE_API_KEY;
        $const_proj  = defined( 'BICE_FIREBASE_PROJECT_ID' ) && BICE_FIREBASE_PROJECT_ID;
        ?>
        <div class="wrap">
                <h1><?php esc_html_e( 'BICE Firebase Auth', 'bice-firebase-auth' ); ?></h1>
                <p><?php printf( esc_html__( 'Deployed plugin version: %s', 'bice-firebase-auth' ), '<code>v' . esc_html( BICE_FA_VERSION ) . '</code>' ); ?> — <?php esc_html_e( 'the same version is printed as an HTML comment when you view the source of the /sign-in/ page.', 'bice-firebase-auth' ); ?></p>
                <p><?php esc_html_e( 'Paste the values from Firebase console → Project settings → General → Your apps (Web app SDK setup).', 'bice-firebase-auth' ); ?></p>

                <?php $mail_fail = get_option( 'bice_fa_last_mail_failure' ); ?>
                <?php if ( is_array( $mail_fail ) ) : ?>
                        <div class="notice notice-warning">
                                <p><strong><?php esc_html_e( 'Verification email delivery failed:', 'bice-firebase-auth' ); ?></strong>
                                <?php
                                printf(
                                        /* translators: 1: time since failure, 2: error code, 3: error message */
                                        esc_html__( '%1$s ago — %2$s: %3$s. Until mail delivery works again, register/login attempts may be admitted without verification (safety fallback so no student is stranded).', 'bice-firebase-auth' ),
                                        esc_html( human_time_diff( (int) ( $mail_fail['at'] ?? time() ) ) ),
                                        esc_html( (string) ( $mail_fail['code'] ?? 'unknown' ) ),
                                        esc_html( (string) ( $mail_fail['message'] ?? '' ) )
                                );
                                ?>
                                </p>
                        </div>
                <?php endif; ?>

                <?php if ( $const_key || $const_proj ) : ?>
                        <div class="notice notice-info"><p><?php esc_html_e( 'Values are currently defined via BICE_FIREBASE_* constants in wp-config.php and take priority over the fields below.', 'bice-firebase-auth' ); ?></p></div>
                <?php endif; ?>

                <form method="post" action="options.php">
                        <?php settings_fields( 'bice_fa' ); ?>
                        <table class="form-table" role="presentation">
                                <tr>
                                        <th scope="row"><label for="bice_fa_api_key"><?php esc_html_e( 'Web API Key', 'bice-firebase-auth' ); ?></label></th>
                                        <td><input name="bice_fa_api_key" id="bice_fa_api_key" type="text" class="regular-text" value="<?php echo $api_key; ?>" <?php echo $const_key ? 'readonly placeholder="' . esc_attr__( 'Set via constant', 'bice-firebase-auth' ) . '"' : ''; ?> autocomplete="off"></td>
                                </tr>
                                <tr>
                                        <th scope="row"><label for="bice_fa_project_id"><?php esc_html_e( 'Project ID', 'bice-firebase-auth' ); ?></label></th>
                                        <td><input name="bice_fa_project_id" id="bice_fa_project_id" type="text" class="regular-text" value="<?php echo $project_id; ?>" <?php echo $const_proj ? 'readonly placeholder="' . esc_attr__( 'Set via constant', 'bice-firebase-auth' ) . '"' : ''; ?>></td>
                                </tr>
                                <tr>
                                        <th scope="row"><label for="bice_fa_auth_domain"><?php esc_html_e( 'Auth Domain', 'bice-firebase-auth' ); ?></label></th>
                                        <td><input name="bice_fa_auth_domain" id="bice_fa_auth_domain" type="text" class="regular-text" value="<?php echo $auth_domain; ?>" placeholder="<?php esc_attr_e( 'e.g. bice-lms.firebaseapp.com (auto-filled from Project ID if empty)', 'bice-firebase-auth' ); ?>"></td>
                                </tr>
                                <tr>
                                        <th scope="row"><?php esc_html_e( 'Google sign-in', 'bice-firebase-auth' ); ?></th>
                                        <td>
                                                <label><input type="radio" name="bice_fa_google_enabled" value="1" <?php checked( $google, '1' ); ?>> <?php esc_html_e( 'Enabled', 'bice-firebase-auth' ); ?></label>
                                                &nbsp;&nbsp;
                                                <label><input type="radio" name="bice_fa_google_enabled" value="0" <?php checked( $google, '0' ); ?>> <?php esc_html_e( 'Disabled', 'bice-firebase-auth' ); ?></label>
                                                <p class="description"><?php esc_html_e( 'Requires the Google provider to be enabled in Firebase console → Authentication → Sign-in method.', 'bice-firebase-auth' ); ?></p>
                                        </td>
                                </tr>
                        </table>
                        <?php submit_button(); ?>
                </form>

                <h2><?php esc_html_e( 'Setup checklist', 'bice-firebase-auth' ); ?></h2>
                <ol>
                        <li><?php esc_html_e( 'Create the Firebase project and a Web app; copy the Web API Key and Project ID here.', 'bice-firebase-auth' ); ?></li>
                        <li><?php esc_html_e( 'Enable Email/Password (and Google, if used) under Authentication → Sign-in method.', 'bice-firebase-auth' ); ?></li>
                        <li><?php esc_html_e( 'Add your site domain under Authentication → Settings → Authorized domains.', 'bice-firebase-auth' ); ?></li>
                        <li><?php esc_html_e( 'Create a page using the “BICE — Sign In / Register (Firebase)” template and set its slug to sign-in.', 'bice-firebase-auth' ); ?></li>
                </ol>
        </div>
        <?php
}
