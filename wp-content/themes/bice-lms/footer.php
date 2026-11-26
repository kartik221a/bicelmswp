<?php
/**
 * Footer template for BICE LMS.
 *
 * @package BICE_LMS
 */

defined( 'ABSPATH' ) || exit;

$year = gmdate( 'Y' );
?>
</main>

<footer class="bice-footer">
	<div class="bice-container">
		<div class="bice-footer__grid">
			<div class="bice-footer__brand">
				<a class="bice-logo bice-logo--light" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="bice-logo__mark" aria-hidden="true">B</span>
					<span class="bice-logo__name"><?php bloginfo( 'name' ); ?></span>
				</a>
				<p class="bice-footer__about">
					<?php esc_html_e( 'Practical, project-based training in Excel, Power Query, Power BI and data analysis - built for Indian professionals and students.', 'bice-lms' ); ?>
				</p>
				<div class="bice-footer__payments">
					<span class="bice-footer__paypill">UPI</span>
					<span class="bice-footer__paypill">RuPay</span>
					<span class="bice-footer__paypill">Visa</span>
					<span class="bice-footer__paypill">Mastercard</span>
					<span class="bice-footer__paypill">Net Banking</span>
				</div>
			</div>

			<div class="bice-footer__col">
				<h3 class="bice-footer__title"><?php esc_html_e( 'Explore', 'bice-lms' ); ?></h3>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'menu_class'     => 'bice-footer__menu',
						'container'      => false,
						'fallback_cb'    => false,
						'depth'          => 1,
					) );
				} else {
					echo '<ul class="bice-footer__menu">';
					echo '<li><a href="' . esc_url( home_url( '/courses/' ) ) . '">' . esc_html__( 'All courses', 'bice-lms' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'About us', 'bice-lms' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact', 'bice-lms' ) . '</a></li>';
					echo '</ul>';
				}
				?>
			</div>

			<div class="bice-footer__col">
				<h3 class="bice-footer__title"><?php esc_html_e( 'Support', 'bice-lms' ); ?></h3>
				<ul class="bice-footer__menu">
					<li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>"><?php esc_html_e( 'FAQ', 'bice-lms' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact support', 'bice-lms' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/policies/refund-policy/' ) ); ?>"><?php esc_html_e( 'Refund policy', 'bice-lms' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/policies/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy policy', 'bice-lms' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/policies/terms/' ) ); ?>"><?php esc_html_e( 'Terms of use', 'bice-lms' ); ?></a></li>
				</ul>
			</div>

			<div class="bice-footer__col bice-footer__col--wide">
				<h3 class="bice-footer__title"><?php esc_html_e( 'Start learning today', 'bice-lms' ); ?></h3>
				<p class="bice-footer__cta-text"><?php esc_html_e( 'Join thousands of learners mastering data skills with structured lessons, practice files and expert support.', 'bice-lms' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="bice-btn bice-btn--accent"><?php esc_html_e( 'Browse courses', 'bice-lms' ); ?></a>
			</div>
		</div>

		<div class="bice-footer__bottom">
			<p>&copy; <?php echo esc_html( $year ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'bice-lms' ); ?></p>
			<p class="bice-footer__legal"><?php esc_html_e( 'Made in India', 'bice-lms' ); ?></p>
		</div>
	</div>
</footer>

<?php
/**
 * Firebase auth modal - rendered by the bice-lms-core plugin when active.
 */
if ( did_action( 'bice_auth_modal_loaded' ) === 0 ) {
	do_action( 'bice_render_auth_modal' );
}

wp_footer();
?>
</body>
</html>
