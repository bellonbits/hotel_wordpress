<?php
/**
 * Template Name: Contact
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'  => __( 'Concierge & Arrival', 'grandhaven-hotel' ),
		'title'    => get_the_title(),
		'subtitle' => __( 'Our concierge team is at your disposal for stay enquiries, private transfers, and tailored itineraries.', 'grandhaven-hotel' ),
	)
);

$address = get_theme_mod( 'gh_contact_address', '14 Coastal Promenade, Grandhaven Bay' );
$phone   = get_theme_mod( 'gh_contact_phone', '+30 22860 00000' );
$email   = get_theme_mod( 'gh_contact_email', 'concierge@grandhaven-example.com' );
$book_url = grandhaven_get_page_url_by_template( 'page-templates/template-booking.php', '/booking-enquiry/' );
?>

<main id="main-content" class="gh-section gh-section--tight-top">
	<div class="gh-container gh-split">
		<div class="gh-split__content">
			<h2 class="gh-section-title"><?php esc_html_e( 'Direct Concierge Desk', 'grandhaven-hotel' ); ?></h2>
			<dl class="gh-location-specs">
				<div>
					<dt><?php esc_html_e( 'Address', 'grandhaven-hotel' ); ?></dt>
					<dd><?php echo esc_html( $address ); ?></dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'Telephone', 'grandhaven-hotel' ); ?></dt>
					<dd><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'Email', 'grandhaven-hotel' ); ?></dt>
					<dd><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></dd>
				</div>
			</dl>
			<div class="gh-mt-md">
				<a href="<?php echo esc_url( $book_url ); ?>" class="gh-btn gh-btn--primary">
					<?php esc_html_e( 'Submit a Booking Enquiry', 'grandhaven-hotel' ); ?>
				</a>
			</div>
		</div>
		<div class="gh-split__media">
			<figure class="gh-editorial-frame">
				<img src="<?php echo esc_url( GRANDHAVEN_URI . '/assets/images/hero-hotel.png' ); ?>" alt="<?php esc_attr_e( 'Grandhaven Hotel coastal arrival', 'grandhaven-hotel' ); ?>" loading="lazy" decoding="async">
			</figure>
		</div>
	</div>
</main>

<?php get_footer(); ?>
