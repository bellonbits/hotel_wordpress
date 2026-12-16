<?php
/**
 * WordPress Customizer Integration
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Grandhaven Hotel Customizer sections, settings, and controls.
 */
function grandhaven_customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_panel(
		'grandhaven_panel',
		array(
			'title'    => __( 'Grandhaven Hotel Options', 'grandhaven-hotel' ),
			'priority' => 30,
		)
	);

	// 1. Brand Colors
	$wp_customize->add_section(
		'gh_colors_section',
		array(
			'title' => __( 'Brand Palette', 'grandhaven-hotel' ),
			'panel' => 'grandhaven_panel',
		)
	);

	$colors = array(
		'gh_color_ivory'    => array( __( 'Warm Ivory Background', 'grandhaven-hotel' ), '#F8F5F0' ),
		'gh_color_charcoal' => array( __( 'Deep Charcoal Ink', 'grandhaven-hotel' ), '#1E1D1B' ),
		'gh_color_gold'     => array( __( 'Champagne Gold Accent', 'grandhaven-hotel' ), '#B59A6B' ),
	);

	foreach ( $colors as $id => list( $label, $default ) ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $default,
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$id,
				array(
					'label'   => $label,
					'section' => 'gh_colors_section',
				)
			)
		);
	}

	// 2. Hero Section
	$wp_customize->add_section(
		'gh_hero_section',
		array(
			'title' => __( 'Homepage Hero', 'grandhaven-hotel' ),
			'panel' => 'grandhaven_panel',
		)
	);

	$hero_fields = array(
		'gh_hero_eyebrow'  => array( __( 'Hero Eyebrow', 'grandhaven-hotel' ), 'Grandhaven Coast · Sanctuary of Calm', 'sanitize_text_field' ),
		'gh_hero_headline' => array( __( 'Hero Editorial Headline', 'grandhaven-hotel' ), 'Where Architecture Meets the Quiet Sea', 'sanitize_text_field' ),
		'gh_hero_intro'    => array( __( 'Hero Introduction', 'grandhaven-hotel' ), 'An intimate coastal sanctuary of forty-two suites, limestone courtyards, and unhurried Mediterranean hospitality.', 'sanitize_textarea_field' ),
		'gh_hero_cta_text' => array( __( 'Primary CTA Label', 'grandhaven-hotel' ), 'Book Your Stay', 'sanitize_text_field' ),
		'gh_hero_video'    => array( __( 'Optional Background Video URL (MP4)', 'grandhaven-hotel' ), '', 'esc_url_raw' ),
	);

	foreach ( $hero_fields as $id => list( $label, $default, $sanitize ) ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $default,
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $label,
				'section' => 'gh_hero_section',
				'type'    => ( 'sanitize_textarea_field' === $sanitize ) ? 'textarea' : 'text',
			)
		);
	}

	$wp_customize->add_setting(
		'gh_hero_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'gh_hero_image',
			array(
				'label'   => __( 'Hero Background Photograph', 'grandhaven-hotel' ),
				'section' => 'gh_hero_section',
			)
		)
	);

	// 3. Homepage Introduction & Editorial Copy
	$wp_customize->add_section(
		'gh_intro_section',
		array(
			'title' => __( 'Homepage Introduction', 'grandhaven-hotel' ),
			'panel' => 'grandhaven_panel',
		)
	);

	$intro_fields = array(
		'gh_intro_eyebrow'  => array( __( 'Introduction Eyebrow', 'grandhaven-hotel' ), 'The Sanctuary', 'sanitize_text_field' ),
		'gh_intro_heading'  => array( __( 'Introduction Heading', 'grandhaven-hotel' ), 'A study in light, stone, and restorative stillness.', 'sanitize_text_field' ),
		'gh_intro_body'     => array( __( 'Introduction Body Copy', 'grandhaven-hotel' ), 'Carved into a sun-warmed limestone headland above the bay, Grandhaven Hotel pairs timeless architectural restraint with deeply personal service. Every suite opens to private terraces, sea air, and unhurried days.', 'sanitize_textarea_field' ),
		'gh_currency_symbol'=> array( __( 'Currency Symbol', 'grandhaven-hotel' ), '€', 'sanitize_text_field' ),
	);

	foreach ( $intro_fields as $id => list( $label, $default, $sanitize ) ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $default,
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $label,
				'section' => 'gh_intro_section',
				'type'    => ( 'sanitize_textarea_field' === $sanitize ) ? 'textarea' : 'text',
			)
		);
	}

	// 4. Contact & Concierge
	$wp_customize->add_section(
		'gh_contact_section',
		array(
			'title' => __( 'Hotel Contact & Location', 'grandhaven-hotel' ),
			'panel' => 'grandhaven_panel',
		)
	);

	$contact_fields = array(
		'gh_contact_address' => array( __( 'Street Address', 'grandhaven-hotel' ), '14 Coastal Promenade, Grandhaven Bay', 'sanitize_text_field' ),
		'gh_contact_city'    => array( __( 'Region / City', 'grandhaven-hotel' ), 'Grandhaven Coast', 'sanitize_text_field' ),
		'gh_contact_country' => array( __( 'Country Code', 'grandhaven-hotel' ), 'GR', 'sanitize_text_field' ),
		'gh_contact_phone'   => array( __( 'Concierge Telephone', 'grandhaven-hotel' ), '+30 22860 00000', 'sanitize_text_field' ),
		'gh_contact_email'   => array( __( 'Public Contact Email', 'grandhaven-hotel' ), 'concierge@grandhaven-example.com', 'sanitize_email' ),
		'gh_concierge_email' => array( __( 'Booking Enquiry Notification Email', 'grandhaven-hotel' ), '', 'sanitize_email' ),
		'gh_footer_tagline'  => array( __( 'Footer Editorial Tagline', 'grandhaven-hotel' ), 'An independent coastal boutique hotel dedicated to quiet architecture, seasonal gastronomy, and restorative living.', 'sanitize_textarea_field' ),
	);

	foreach ( $contact_fields as $id => list( $label, $default, $sanitize ) ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $default,
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $label,
				'section' => 'gh_contact_section',
				'type'    => ( 'sanitize_textarea_field' === $sanitize ) ? 'textarea' : 'text',
			)
		);
	}
}
add_action( 'customize_register', 'grandhaven_customize_register' );
