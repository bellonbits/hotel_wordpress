<?php
/**
 * Template Name: Spa & Wellness
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'  => __( 'Thermal Sanctuary', 'grandhaven-hotel' ),
		'title'    => get_the_title(),
		'subtitle' => __( 'Carved limestone thermal pools, botanical apothecary rituals, and private sea-view treatment suites.', 'grandhaven-hotel' ),
	)
);
$booking_url = grandhaven_get_page_url_by_template( 'page-templates/template-booking.php', '/booking-enquiry/' );
?>

<main id="main-content">
	<section class="gh-section gh-section--tight-top">
		<div class="gh-container gh-split">
			<div class="gh-split__media">
				<figure class="gh-editorial-frame">
					<img src="<?php echo esc_url( GRANDHAVEN_URI . '/assets/images/spa-wellness.png' ); ?>" alt="<?php esc_attr_e( 'Grandhaven Thermal Spa Pool', 'grandhaven-hotel' ); ?>" loading="lazy" decoding="async">
				</figure>
			</div>
			<div class="gh-split__content">
				<p class="gh-eyebrow"><?php esc_html_e( 'Hydrotherapy & Botanicals', 'grandhaven-hotel' ); ?></p>
				<h2 class="gh-section-title"><?php esc_html_e( 'Restorative Rituals in Quiet Stone', 'grandhaven-hotel' ); ?></h2>
				<p class="gh-lead"><?php esc_html_e( 'Bathed in diffused clerestory sunlight, our vaulted spa pairs mineral thermal bathing with wild coastal botanicals.', 'grandhaven-hotel' ); ?></p>
				<ul class="gh-amenities-list">
					<li><?php esc_html_e( 'Heated Indoor Limestone Thermal Pool (34°C)', 'grandhaven-hotel' ); ?></li>
					<li><?php esc_html_e( 'Cedar Dry Sauna & Eucalyptus Steam Hammam', 'grandhaven-hotel' ); ?></li>
					<li><?php esc_html_e( 'Four Private Botanical Treatment Suites', 'grandhaven-hotel' ); ?></li>
					<li><?php esc_html_e( 'Sea-Salt & Warm Basalt Restoration Rituals', 'grandhaven-hotel' ); ?></li>
				</ul>
				<div class="gh-mt-md">
					<a href="<?php echo esc_url( $booking_url ); ?>" class="gh-btn gh-btn--primary">
						<?php esc_html_e( 'Enquire About Spa Retreats', 'grandhaven-hotel' ); ?>
					</a>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
