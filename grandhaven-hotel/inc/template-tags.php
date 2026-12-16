<?php
/**
 * Template Helper Functions & Schema Markup
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the URL of a page using a specific page template, with a fallback path.
 */
function grandhaven_get_page_url_by_template( string $template, string $fallback_slug = '/' ): string {
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_page_template',
			'meta_value'     => $template,
			'post_status'    => 'publish',
		)
	);

	if ( ! empty( $pages ) ) {
		return get_permalink( $pages[0]->ID ) ?: home_url( $fallback_slug );
	}

	return home_url( $fallback_slug );
}

/**
 * Render a post's featured image or a curated local theme asset fallback.
 */
function grandhaven_get_image_url( int $post_id, string $size = 'grandhaven-card', string $fallback_asset = 'hero-hotel.png' ): string {
	if ( has_post_thumbnail( $post_id ) ) {
		$url = get_the_post_thumbnail_url( $post_id, $size );
		if ( $url ) {
			return $url;
		}
	}

	$demo_asset = get_post_meta( $post_id, '_gh_demo_image', true );
	if ( is_string( $demo_asset ) && '' !== $demo_asset ) {
		$asset_path = GRANDHAVEN_DIR . '/assets/images/' . basename( $demo_asset );
		if ( file_exists( $asset_path ) ) {
			return GRANDHAVEN_URI . '/assets/images/' . basename( $demo_asset );
		}
	}

	return GRANDHAVEN_URI . '/assets/images/' . basename( $fallback_asset );
}

/**
 * Format indicative nightly rate using Customizer currency symbol.
 */
function grandhaven_format_rate( string $price ): string {
	if ( '' === $price || ! is_numeric( $price ) ) {
		return '';
	}
	$currency = get_theme_mod( 'gh_currency_symbol', '€' );
	return sprintf(
		/* translators: 1: Currency symbol, 2: Nightly rate */
		esc_html__( 'From %1$s%2$s / night', 'grandhaven-hotel' ),
		esc_html( $currency ),
		esc_html( number_format_i18n( (float) $price ) )
	);
}

/**
 * Output Hotel / Room JSON-LD Schema.org markup in wp_head.
 */
function grandhaven_output_schema_markup(): void {
	$hotel_name = get_bloginfo( 'name' ) ?: 'Grandhaven Hotel';
	$schema     = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Hotel',
		'name'        => $hotel_name,
		'description' => get_bloginfo( 'description' ),
		'url'         => home_url( '/' ),
		'telephone'   => get_theme_mod( 'gh_contact_phone', '+30 22860 00000' ),
		'email'       => get_theme_mod( 'gh_contact_email', 'concierge@grandhaven-example.com' ),
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => get_theme_mod( 'gh_contact_address', '14 Coastal Promenade, Grandhaven Bay' ),
			'addressLocality' => get_theme_mod( 'gh_contact_city', 'Grandhaven Coast' ),
			'addressCountry'  => get_theme_mod( 'gh_contact_country', 'GR' ),
		),
	);

	if ( is_singular( 'gh_room' ) ) {
		$room_id = get_the_ID();
		if ( $room_id ) {
			$schema = array(
				'@context'    => 'https://schema.org',
				'@type'       => 'HotelRoom',
				'name'        => get_the_title( $room_id ),
				'description' => wp_strip_all_tags( get_the_excerpt( $room_id ) ),
				'url'         => get_permalink( $room_id ),
				'image'       => grandhaven_get_image_url( $room_id, 'grandhaven-hero', 'room-suite.png' ),
				'bed'         => get_post_meta( $room_id, '_gh_room_bed', true ),
			);
		}
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'grandhaven_output_schema_markup' );
