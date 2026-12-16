<?php
/**
 * Template Name: About the Hotel
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'  => __( 'Our Story', 'grandhaven-hotel' ),
		'title'    => get_the_title(),
		'subtitle' => __( 'An architectural coastal sanctuary shaped by warm limestone, quiet proportion, and unhurried hospitality.', 'grandhaven-hotel' ),
	)
);
?>

<main id="main-content">
	<section class="gh-section gh-section--tight-top">
		<div class="gh-container gh-split">
			<div class="gh-split__content">
				<p class="gh-eyebrow"><?php esc_html_e( 'Architecture & Heritage', 'grandhaven-hotel' ); ?></p>
				<h2 class="gh-section-title"><?php esc_html_e( 'Designed to Belong to the Headland', 'grandhaven-hotel' ); ?></h2>
				<p class="gh-lead"><?php esc_html_e( 'Grandhaven Hotel was conceived around a simple architectural conviction: that true luxury is experienced through light, silence, and honest natural materials.', 'grandhaven-hotel' ); ?></p>
				<p><?php esc_html_e( 'Constructed from locally quarried travertine, bleached cedar, and brushed bronze, the forty-two suites step gently down the coastal bluff so every terrace frames an uninterrupted horizon.', 'grandhaven-hotel' ); ?></p>
				<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
					<div class="gh-entry-content"><?php the_content(); ?></div>
				<?php endwhile; endif; ?>
			</div>
			<div class="gh-split__media">
				<figure class="gh-editorial-frame">
					<img src="<?php echo esc_url( GRANDHAVEN_URI . '/assets/images/hero-hotel.png' ); ?>" alt="<?php esc_attr_e( 'Grandhaven Hotel coastal architecture at dusk', 'grandhaven-hotel' ); ?>" loading="lazy" decoding="async">
				</figure>
			</div>
		</div>
	</section>

	<section class="gh-section gh-section--tinted">
		<div class="gh-container gh-amenities-grid">
			<div class="gh-amenity-item">
				<span class="gh-amenity-item__num">42</span>
				<h3><?php esc_html_e( 'Suites & Villas', 'grandhaven-hotel' ); ?></h3>
				<p><?php esc_html_e( 'Intimate scale ensuring unhurried, personal service throughout every season.', 'grandhaven-hotel' ); ?></p>
			</div>
			<div class="gh-amenity-item">
				<span class="gh-amenity-item__num">03</span>
				<h3><?php esc_html_e( 'Culinary Spaces', 'grandhaven-hotel' ); ?></h3>
				<p><?php esc_html_e( 'Seasonal Mediterranean kitchens, raw bar terrace, and evening champagne salon.', 'grandhaven-hotel' ); ?></p>
			</div>
			<div class="gh-amenity-item">
				<span class="gh-amenity-item__num">01</span>
				<h3><?php esc_html_e( 'Thermal Sanctuary', 'grandhaven-hotel' ); ?></h3>
				<p><?php esc_html_e( 'Vaulted limestone indoor pool, hammam, and botanical treatment suites.', 'grandhaven-hotel' ); ?></p>
			</div>
			<div class="gh-amenity-item">
				<span class="gh-amenity-item__num">24/7</span>
				<h3><?php esc_html_e( 'Private Concierge', 'grandhaven-hotel' ); ?></h3>
				<p><?php esc_html_e( 'Bespoke coastal itineraries, private boat charters, and chauffeur transfers.', 'grandhaven-hotel' ); ?></p>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
