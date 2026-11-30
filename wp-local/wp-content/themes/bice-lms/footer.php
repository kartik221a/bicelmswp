<?php
/**
 * Theme footer: full black band with link columns + newsletter.
 *
 * @package bice-lms
 */

$contact_email = get_theme_mod( 'bice_contact_email', 'hello@bicelearning.com' );
$contact_phone = get_theme_mod( 'bice_contact_phone', '+91 98765 43210' );
?>
</main>

<footer class="bice-footer">
	<div class="bice-container">
		<div class="bice-footer__grid">
			<div>
				<?php bice_brand_logo(); ?>
				<p class="bice-footer__about"><?php echo esc_html( get_bloginfo( 'description' ) ? get_bloginfo( 'description' ) : __( 'Master high-impact craft in design, software engineering, and artificial intelligence with world-class practitioners.', 'bice-lms' ) ); ?></p>
			</div>

			<div>
				<h4><?php esc_html_e( 'Platform', 'bice-lms' ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer_product' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer_product', 'container' => false, 'depth' => 1 ) );
				} else {
					bice_footer_menu_fallback( 'footer_product' );
				}
				?>
			</div>

			<div>
				<h4><?php esc_html_e( 'Company', 'bice-lms' ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer_company' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer_company', 'container' => false, 'depth' => 1 ) );
				} else {
					bice_footer_menu_fallback( 'footer_company' );
				}
				?>
			</div>

			<div class="bice-footer__news">
				<h4><?php esc_html_e( 'Stay in the loop', 'bice-lms' ); ?></h4>
				<p><?php esc_html_e( 'New courses, live sessions and career playbooks — once a week.', 'bice-lms' ); ?></p>
				<form class="bice-footer__form" action="#" method="post" onsubmit="return false;">
					<input type="email" placeholder="<?php esc_attr_e( 'Email address', 'bice-lms' ); ?>" aria-label="<?php esc_attr_e( 'Email address', 'bice-lms' ); ?>">
					<button class="bice-btn bice-btn--primary bice-btn--sm" type="submit"><?php esc_html_e( 'Subscribe', 'bice-lms' ); ?></button>
				</form>
				<p style="margin-top:16px;font-size:13px;">
					<?php echo esc_html( $contact_email ); ?> · <?php echo esc_html( $contact_phone ); ?>
				</p>
			</div>
		</div>

		<div class="bice-footer__bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'bice-lms' ); ?></span>
			<div class="bice-footer__social">
				<a href="#" aria-label="LinkedIn"><?php esc_html_e( 'LinkedIn', 'bice-lms' ); ?></a>
				<a href="#" aria-label="YouTube"><?php esc_html_e( 'YouTube', 'bice-lms' ); ?></a>
				<a href="#" aria-label="Instagram"><?php esc_html_e( 'Instagram', 'bice-lms' ); ?></a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
