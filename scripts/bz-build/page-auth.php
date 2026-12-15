<?php
/**
 * Template Name: BICE — Sign In / Register (Firebase) — 3D edition
 * Full-dark split screen: aurora brand panel + glass auth card.
 * The forms talk to the BICE Firebase Auth plugin REST endpoints —
 * all element IDs are unchanged so the plugin JS keeps working.
 *
 * @package bice-lms
 */

get_header();

if ( is_user_logged_in() ) {
	$dash = function_exists( 'tutor_utils' ) ? tutor_utils()->tutor_dashboard_url() : home_url( '/dashboard' );
	echo '<section class="bzpg"><div class="bzpg__wrap"><div class="bzpg__card" style="text-align:center;">'
		. esc_html__( 'You are already signed in.', 'bice-lms' )
		. ' <a href="' . esc_url( $dash ) . '">' . esc_html__( 'Go to dashboard →', 'bice-lms' ) . '</a></div></div></section>';
	get_footer();
	return;
}
?>
<div class="bzauth">
	<div class="bzauth__brand">
		<div class="bzauth__orb bzauth__orb--a" aria-hidden="true"></div>
		<div class="bzauth__orb bzauth__orb--b" aria-hidden="true"></div>

		<div class="bzauth__chip bzauth__chip--a" aria-hidden="true">
			<strong>50K+</strong>
			<span>Active learners</span>
		</div>
		<div class="bzauth__chip bzauth__chip--b" aria-hidden="true">
			<strong>4.8/5</strong>
			<span>Avg. learner rating</span>
		</div>

		<div class="bzauth__content">
			<a class="bzauth__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">BICE<span class="dot">.</span></a>
			<h2 class="bzauth__title">Welcome back to <span class="bz-grad">BICE</span>.</h2>
			<p class="bzauth__sub"><?php esc_html_e( 'The premium cohort-based platform for serious engineers, designers and analysts.', 'bice-lms' ); ?></p>
			<ul class="bzauth__bullets">
				<li><span class="tick">✓</span> <?php esc_html_e( 'Curated learning tracks vetted by senior staff worldwide', 'bice-lms' ); ?></li>
				<li><span class="tick">✓</span> <?php esc_html_e( 'Interactive live critiques and personal feedback', 'bice-lms' ); ?></li>
				<li><span class="tick">✓</span> <?php esc_html_e( 'Verified certificates recognized by hiring teams', 'bice-lms' ); ?></li>
			</ul>
		</div>
	</div>

	<div class="bzauth__formwrap">
		<div class="bzauth__box" id="bice-auth-box">
			<h2><?php esc_html_e( 'Sign in', 'bice-lms' ); ?></h2>
			<p class="lead"><?php esc_html_e( 'Access your curriculum, live cohorts, and personal workspace.', 'bice-lms' ); ?></p>

			<div class="bzauth__tabs" role="tablist">
				<button type="button" id="bice-tab-login" class="is-active"><?php esc_html_e( 'Sign in', 'bice-lms' ); ?></button>
				<button type="button" id="bice-tab-register"><?php esc_html_e( 'Create account', 'bice-lms' ); ?></button>
			</div>

			<div class="bzauth__msg" id="bice-auth-msg" role="alert"></div>

			<!-- LOGIN -->
			<form id="bice-login-form" autocomplete="on">
				<div class="bzauth__field">
					<label for="bice-login-email"><?php esc_html_e( 'Email', 'bice-lms' ); ?></label>
					<input type="email" id="bice-login-email" name="email" required placeholder="you@example.com">
				</div>
				<div class="bzauth__field">
					<label for="bice-login-password"><?php esc_html_e( 'Password', 'bice-lms' ); ?></label>
					<input type="password" id="bice-login-password" name="password" required minlength="6" placeholder="••••••••">
				</div>
				<div class="bzauth__row">
					<a href="#" id="bice-forgot"><?php esc_html_e( 'Forgot password?', 'bice-lms' ); ?></a>
				</div>
				<button class="bzbtn bzbtn--block" type="submit" id="bice-login-submit" style="width:100%;justify-content:center"><?php esc_html_e( 'Sign in', 'bice-lms' ); ?></button>
			</form>

			<!-- REGISTER -->
			<form id="bice-register-form" style="display:none;" autocomplete="on">
				<div class="bzauth__field">
					<label for="bice-reg-name"><?php esc_html_e( 'Full name', 'bice-lms' ); ?></label>
					<input type="text" id="bice-reg-name" name="name" required placeholder="Aarav Sharma">
				</div>
				<div class="bzauth__field">
					<label for="bice-reg-email"><?php esc_html_e( 'Email', 'bice-lms' ); ?></label>
					<input type="email" id="bice-reg-email" name="email" required placeholder="you@example.com">
				</div>
				<div class="bzauth__field">
					<label for="bice-reg-password"><?php esc_html_e( 'Password', 'bice-lms' ); ?></label>
					<input type="password" id="bice-reg-password" name="password" required minlength="8" placeholder="<?php esc_attr_e( 'At least 8 characters', 'bice-lms' ); ?>">
				</div>
				<button class="bzbtn bzbtn--block" type="submit" id="bice-register-submit" style="width:100%;justify-content:center"><?php esc_html_e( 'Create account', 'bice-lms' ); ?></button>
				<p style="font-size:12px;color:#8b8b93;margin:14px 0 0;"><?php esc_html_e( 'By creating an account you agree to the BICE Terms and Privacy Policy.', 'bice-lms' ); ?></p>
			</form>

			<!-- RESET -->
			<form id="bice-reset-form" style="display:none;">
				<div class="bzauth__field">
					<label for="bice-reset-email"><?php esc_html_e( 'Account email', 'bice-lms' ); ?></label>
					<input type="email" id="bice-reset-email" name="email" required placeholder="you@example.com">
				</div>
				<button class="bzbtn bzbtn--ghost bzbtn--block" type="submit" style="width:100%;justify-content:center"><?php esc_html_e( 'Send reset link', 'bice-lms' ); ?></button>
			</form>

			<div class="bzauth__or"><?php esc_html_e( 'or', 'bice-lms' ); ?></div>

			<button type="button" class="bice-btn bice-btn--google bice-btn--block" id="bice-google-btn" <?php echo ( function_exists( 'bice_firebase_auth_google_enabled' ) && bice_firebase_auth_google_enabled() ) ? '' : 'disabled style="opacity:.55;cursor:not-allowed;"'; ?>>
				<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.2-1.6 3.6-5.5 3.6-3.3 0-6-2.7-6-6.1s2.7-6.1 6-6.1c1.9 0 3.1.8 3.9 1.5l2.7-2.6C16.9 2.9 14.7 2 12 2 6.9 2 2.8 6.1 2.8 11.6S6.9 21.2 12 21.2c5.6 0 9.3-3.9 9.3-9.4 0-.6-.1-1.1-.2-1.6H12z"/></svg>
				<?php esc_html_e( 'Continue with Google', 'bice-lms' ); ?>
			</button>

			<p class="bzauth__foot">
				<span id="bice-switch-hint"><?php esc_html_e( 'New to BICE?', 'bice-lms' ); ?></span>
				<a href="#" id="bice-switch-link"><?php esc_html_e( 'Create account', 'bice-lms' ); ?></a>
			</p>
		</div>
	</div>
</div>
<?php
get_footer();
