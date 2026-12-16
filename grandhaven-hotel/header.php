<?php
/**
 * Theme Header
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$booking_url = grandhaven_get_page_url_by_template( 'page-templates/template-booking.php', '/booking-enquiry/' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main-content">
	<?php esc_html_e( 'Skip to content', 'grandhaven-hotel' ); ?>
</a>

<header class="gh-header<?php echo is_front_page() ? ' gh-header--transparent' : ' gh-header--solid'; ?>" id="site-header">
	<div class="gh-container gh-header__inner">
		<div class="gh-header__brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="gh-wordmark" rel="home">
					<span class="gh-wordmark__name"><?php bloginfo( 'name' ); ?></span>
					<span class="gh-wordmark__sub"><?php esc_html_e( 'Hotel & Sanctuary', 'grandhaven-hotel' ); ?></span>
				</a>
			<?php endif; ?>
		</div>

		<nav class="gh-nav" id="primary-navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'grandhaven-hotel' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_class'     => 'gh-nav__list',
						'container'      => false,
						'depth'          => 2,
					)
				);
			} else {
				?>
				<ul class="gh-nav__list">
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-rooms.php', '/rooms/' ) ); ?>"><?php esc_html_e( 'Rooms & Suites', 'grandhaven-hotel' ); ?></a></li>
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-experiences.php', '/experiences/' ) ); ?>"><?php esc_html_e( 'Experiences', 'grandhaven-hotel' ); ?></a></li>
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-dining.php', '/dining/' ) ); ?>"><?php esc_html_e( 'Dining', 'grandhaven-hotel' ); ?></a></li>
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-gallery.php', '/gallery/' ) ); ?>"><?php esc_html_e( 'Gallery', 'grandhaven-hotel' ); ?></a></li>
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-about.php', '/about/' ) ); ?>"><?php esc_html_e( 'About', 'grandhaven-hotel' ); ?></a></li>
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-contact.php', '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'grandhaven-hotel' ); ?></a></li>
				</ul>
				<?php
			}
			?>
		</nav>

		<div class="gh-header__actions">
			<a href="<?php echo esc_url( $booking_url ); ?>" class="gh-btn gh-btn--primary gh-header__cta">
				<?php esc_html_e( 'Book Your Stay', 'grandhaven-hotel' ); ?>
			</a>
			<button
				type="button"
				class="gh-menu-toggle"
				aria-controls="mobile-drawer"
				aria-expanded="false"
				aria-label="<?php esc_attr_e( 'Open navigation menu', 'grandhaven-hotel' ); ?>"
			>
				<span class="gh-menu-toggle__line"></span>
				<span class="gh-menu-toggle__line"></span>
			</button>
		</div>
	</div>
</header>

<div class="gh-mobile-drawer" id="mobile-drawer" aria-hidden="true">
	<div class="gh-mobile-drawer__inner">
		<button type="button" class="gh-mobile-drawer__close" aria-label="<?php esc_attr_e( 'Close navigation menu', 'grandhaven-hotel' ); ?>">&times;</button>
		<nav aria-label="<?php esc_attr_e( 'Mobile Navigation', 'grandhaven-hotel' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_class'     => 'gh-mobile-nav__list',
						'container'      => false,
						'depth'          => 1,
					)
				);
			} else {
				?>
				<ul class="gh-mobile-nav__list">
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-rooms.php', '/rooms/' ) ); ?>"><?php esc_html_e( 'Rooms & Suites', 'grandhaven-hotel' ); ?></a></li>
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-experiences.php', '/experiences/' ) ); ?>"><?php esc_html_e( 'Experiences', 'grandhaven-hotel' ); ?></a></li>
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-dining.php', '/dining/' ) ); ?>"><?php esc_html_e( 'Dining', 'grandhaven-hotel' ); ?></a></li>
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-spa.php', '/spa-wellness/' ) ); ?>"><?php esc_html_e( 'Spa & Wellness', 'grandhaven-hotel' ); ?></a></li>
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-events.php', '/events/' ) ); ?>"><?php esc_html_e( 'Events & Celebrations', 'grandhaven-hotel' ); ?></a></li>
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-gallery.php', '/gallery/' ) ); ?>"><?php esc_html_e( 'Gallery', 'grandhaven-hotel' ); ?></a></li>
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-offers.php', '/special-offers/' ) ); ?>"><?php esc_html_e( 'Special Offers', 'grandhaven-hotel' ); ?></a></li>
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-about.php', '/about/' ) ); ?>"><?php esc_html_e( 'About', 'grandhaven-hotel' ); ?></a></li>
					<li><a href="<?php echo esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-contact.php', '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'grandhaven-hotel' ); ?></a></li>
				</ul>
				<?php
			}
			?>
		</nav>
		<a href="<?php echo esc_url( $booking_url ); ?>" class="gh-btn gh-btn--primary gh-btn--full">
			<?php esc_html_e( 'Book Your Stay', 'grandhaven-hotel' ); ?>
		</a>
	</div>
</div>
