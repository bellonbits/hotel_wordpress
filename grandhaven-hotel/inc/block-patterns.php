<?php
/**
 * Reusable Gutenberg Block Patterns
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Grandhaven Hotel block pattern category and patterns.
 */
function grandhaven_register_block_patterns(): void {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}

	register_block_pattern_category(
		'grandhaven-editorial',
		array( 'label' => __( 'Grandhaven Editorial', 'grandhaven-hotel' ) )
	);

	register_block_pattern(
		'grandhaven/editorial-split',
		array(
			'title'       => __( 'Editorial Split Feature', 'grandhaven-hotel' ),
			'categories'  => array( 'grandhaven-editorial' ),
			'description' => __( 'Asymmetric two-column luxury editorial story with photography and serif heading.', 'grandhaven-hotel' ),
			'content'     => '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"4rem"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.18em","fontSize":"0.75rem"}}} -->
<p style="font-size:0.75rem;letter-spacing:0.18em;text-transform:uppercase">Editorial Story</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Crafted for Quiet Contemplation</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Natural limestone, hand-loomed linens, and unobstructed views of the horizon compose an atmosphere of effortless warmth.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="' . esc_url( GRANDHAVEN_URI . '/assets/images/room-suite.png' ) . '" alt="Grandhaven Suite Interior"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->',
		)
	);

	register_block_pattern(
		'grandhaven/concierge-cta',
		array(
			'title'       => __( 'Private Concierge Callout', 'grandhaven-hotel' ),
			'categories'  => array( 'grandhaven-editorial' ),
			'description' => __( 'Minimalist call-to-action banner inviting guests to submit a stay enquiry.', 'grandhaven-hotel' ),
			'content'     => '<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem","left":"3rem","right":"3rem"}}},"backgroundColor":"ivory"} -->
<div class="wp-block-group alignwide has-ivory-background-color has-background" style="padding-top:4rem;padding-right:3rem;padding-bottom:4rem;padding-left:3rem"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Plan Your Stay at Grandhaven</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Our concierge team personally tailors every itinerary, from private coastal transfers to bespoke dining.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( home_url( '/booking-enquiry/' ) ) . '">Submit Booking Enquiry</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->',
		)
	);
}
add_action( 'init', 'grandhaven_register_block_patterns' );
