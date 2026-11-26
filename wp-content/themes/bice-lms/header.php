<?php
/**
 * Header template for BICE LMS.
 *
 * Renders the sticky glass navigation with logo, primary menu,
 * account actions (login/register via Firebase modal, or dashboard link).
 *
 * @package BICE_LMS
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="profile" href="https://gmpg.org/xfn/11" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="bice-skip-link" href="#bice-main"><?php esc_html_e( 'Skip to content', 'bice-lms' ); ?></a>

<header class="bice-header" id="bice-header">
	<div class="bice-container bice-header__inner">
		<div class="bice-header__brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="bice-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr( get_bloginfo( 'name' ) ); ?>">
					<span class="bice-logo__mark" aria-hidden="true">B</span>
					<span class="bice-logo__text">
						<span class="bice-logo__name"><?php bloginfo( 'name' ); ?></span>
						<span class="bice-logo__tag"><?php esc_html_e( 'Learn. Practice. Master.', 'bice-lms' ); ?></span>
					</span>
				</a>
			<?php endif; ?>
		</div>

		<nav class="bice-header__nav" aria-label="<?php esc_attr_e( 'Primary', 'bice-lms' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'menu_class'     => 'bice-menu',
					'container'      => false,
					'fallback_cb'    => false,
					'depth'          => 2,
				) );
			}
			?>
		</nav>

		<div class="bice-header__actions">
			<?php if ( is_user_logged_in() ) : ?>
				<?php
				$user        = wp_get_current_user();
				$dashboard   = function_exists( 'tutor_utils' ) ? tutor_utils()->tutor_dashboard_url() : home_url( '/dashboard/' );
				$avatar_url  = get_avatar_url( $user->ID, array( 'size' => 64 ) );
				?>
				<a href="<?php echo esc_url( $dashboard ); ?>" class="bice-btn bice-btn--ghost bice-btn--sm">
					<img src="<?php echo esc_url( $avatar_url ); ?>" alt="" class="bice-header__avatar" />
					<?php echo esc_html( $user->display_name ? $user->display_name : __( 'Dashboard', 'bice-lms' ) ); ?>
				</a>
			<?php else : ?>
				<a href="#" class="bice-login-trigger bice-btn bice-btn--ghost bice-btn--sm"><?php esc_html_e( 'Log in', 'bice-lms' ); ?></a>
				<a href="#" class="bice-login-trigger bice-btn bice-btn--primary bice-btn--sm" data-auth-mode="register"><?php esc_html_e( 'Get started', 'bice-lms' ); ?></a>
			<?php endif; ?>

			<button class="bice-header__burger" id="bice-burger" aria-label="<?php esc_attr_e( 'Open menu', 'bice-lms' ); ?>" aria-expanded="false">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>

	<div class="bice-mobile-nav" id="bice-mobile-nav">
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'menu_class'     => 'bice-menu bice-menu--mobile',
				'container'      => false,
				'fallback_cb'    => false,
				'depth'          => 2,
			) );
		}
		?>
		<div class="bice-mobile-nav__actions">
			<?php if ( is_user_logged_in() ) : ?>
				<?php $dashboard = function_exists( 'tutor_utils' ) ? tutor_utils()->tutor_dashboard_url() : home_url( '/dashboard/' ); ?>
				<a href="<?php echo esc_url( $dashboard ); ?>" class="bice-btn bice-btn--primary"><?php esc_html_e( 'My dashboard', 'bice-lms' ); ?></a>
			<?php else : ?>
				<a href="#" class="bice-login-trigger bice-btn bice-btn--primary"><?php esc_html_e( 'Log in / Sign up', 'bice-lms' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</header>

<main id="bice-main" class="bice-main">
