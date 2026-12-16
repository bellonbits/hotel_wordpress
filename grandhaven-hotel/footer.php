<?php
/**
 * Theme Footer
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tagline = get_theme_mod( 'gh_footer_tagline', 'An independent coastal boutique hotel dedicated to quiet architecture, seasonal gastronomy, and restorative living.' );
$address = get_theme_mod( 'gh_contact_address', '14 Coastal Promenade, Grandhaven Bay' );
$phone   = get_theme_mod( 'gh_contact_phone', '+30 22860 00000' );
$email   = get_theme_mod( 'gh_contact_email', 'concierge@grandhaven-example.com' );
?>

<footer class="gh-footer">
	<div class="gh-container">
		<div class="gh-footer__grid">
			<div class="gh-footer__brand">
				<span class="gh-wordmark__name"><?php bloginfo( 'name' ); ?></span>
				<p class="gh-footer__tagline"><?php echo esc_html( $tagline ); ?></p>
			</div>

			<div class="gh-footer__col">
				<h3 class="gh-footer__heading"><?php esc_html_e( 'The Hotel', 'grandhaven-hotel' ); ?></h3>
				<?php
				if ( has_nav_menu( 'footer_explore' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer_explore',
							'menu_class'     => 'gh-footer__links',
							'container'      => false,
							'depth'          => 1,
						)
					);
				} else {
					?>
					<ul class="gh-footer__links">
						<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-rooms.php', '/rooms/' ) ); ?>"><?php esc_html_e( 'Rooms & Suites', 'grandhaven-hotel' ); ?></a></li>
						<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-dining.php', '/dining/' ) ); ?>"><?php esc_html_e( 'Dining & Cellar', 'grandhaven-hotel' ); ?></a></li>
						<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-spa.php', '/spa-wellness/' ) ); ?>"><?php esc_html_e( 'Spa & Thermal Pool', 'grandhaven-hotel' ); ?></a></li>
						<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-events.php', '/events/' ) ); ?>"><?php esc_html_e( 'Events & Celebrations', 'grandhaven-hotel' ); ?></a></li>
						<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-offers.php', '/special-offers/' ) ); ?>"><?php esc_html_e( 'Special Offers', 'grandhaven-hotel' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>

			<div class="gh-footer__col">
				<h3 class="gh-footer__heading"><?php esc_html_e( 'Concierge', 'grandhaven-hotel' ); ?></h3>
				<ul class="gh-footer__links gh-footer__contact">
					<li><?php echo esc_html( $address ); ?></li>
					<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
					<li><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
				</ul>
				<?php if ( is_active_sidebar( 'footer-concierge' ) ) : ?>
					<?php dynamic_sidebar( 'footer-concierge' ); ?>
				<?php endif; ?>
			</div>

			<div class="gh-footer__col">
				<h3 class="gh-footer__heading"><?php esc_html_e( 'Information', 'grandhaven-hotel' ); ?></h3>
				<?php
				if ( has_nav_menu( 'footer_legal' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer_legal',
							'menu_class'     => 'gh-footer__links',
							'container'      => false,
							'depth'          => 1,
						)
					);
				} else {
					?>
					<ul class="gh-footer__links">
						<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-booking.php', '/booking-enquiry/' ) ); ?>"><?php esc_html_e( 'Booking Enquiry', 'grandhaven-hotel' ); ?></a></li>
						<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-about.php', '/about/' ) ); ?>"><?php esc_html_e( 'Architecture & Story', 'grandhaven-hotel' ); ?></a></li>
						<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-privacy.php', '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'grandhaven-hotel' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>
		</div>

		<div class="gh-footer__bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Fictional luxury hospitality portfolio theme.', 'grandhaven-hotel' ); ?></p>
			<div class="gh-footer__search">
				<?php get_search_form(); ?>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
