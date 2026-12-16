<?php
/**
 * Theme header: sticky dark-glass header with BICE wordmark, nav, auth actions.
 *
 * @package bice-lms
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
// Site-wide 3D effects (reading progress + cursor glow) — the front page
// ships its own copies, so only load them on inner pages.
if ( ! is_front_page() ) {
	bice_bz_site_effects();
}
?>
<a class="bice-skip" href="#bice-main"><?php esc_html_e( 'Skip to content', 'bice-lms' ); ?></a>

<header class="bice-header" id="bice-header">
	<div class="bice-container bice-header__inner">
		<?php bice_brand_logo(); ?>

		<nav class="bice-nav" id="bice-nav" aria-label="<?php esc_attr_e( 'Primary', 'bice-lms' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
				) );
			} else {
				echo '<ul>';
				printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( '/' ) ), esc_html__( 'Home', 'bice-lms' ) );
				printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( '/courses' ) ), esc_html__( 'Courses', 'bice-lms' ) );
				printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( '/dashboard' ) ), esc_html__( 'Dashboard', 'bice-lms' ) );
				printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( '/about' ) ), esc_html__( 'About', 'bice-lms' ) );
				echo '</ul>';
			}
			?>
		</nav>

		<div class="bice-header__actions">
			<?php if ( is_user_logged_in() ) : ?>
				<?php
				$dash = function_exists( 'tutor_utils' ) ? tutor_utils()->tutor_dashboard_url() : home_url( '/dashboard' );
				$user = wp_get_current_user();
				?>
				<a class="bice-btn bice-btn--outline bice-btn--sm" href="<?php echo esc_url( $dash ); ?>">
					<?php echo esc_html( $user->display_name ? $user->display_name : __( 'Dashboard', 'bice-lms' ) ); ?>
				</a>
				<a class="bice-btn bice-btn--primary bice-btn--sm" href="<?php echo esc_url( $dash ); ?>"><?php esc_html_e( 'My Learning', 'bice-lms' ); ?></a>
			<?php else : ?>
				<?php $auth_url = get_permalink( get_page_by_path( 'sign-in' ) ); ?>
				<a class="bice-btn bice-btn--outline bice-btn--sm" href="<?php echo esc_url( $auth_url ? $auth_url : home_url( '/sign-in' ) ); ?>"><?php esc_html_e( 'Log in', 'bice-lms' ); ?></a>
				<a class="bice-btn bice-btn--primary bice-btn--sm" href="<?php echo esc_url( $auth_url ? $auth_url : home_url( '/sign-in' ) ); ?>"><?php esc_html_e( 'Get started', 'bice-lms' ); ?></a>
			<?php endif; ?>
			<button class="bice-burger" id="bice-burger" aria-label="<?php esc_attr_e( 'Menu', 'bice-lms' ); ?>" aria-expanded="false">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>
</header>

<main id="bice-main" class="bice-main">
