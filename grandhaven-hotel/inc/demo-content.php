<?php
/**
 * Demo Content Seeder on Theme Activation
 *
 * Seeds fictional luxury hospitality content (6 rooms, 4 experiences, 3 dining venues,
 * 4 fictional demo testimonials, 3 special offers, 3 event venues, and standard pages).
 * Does not invent real awards, certifications, or real guest reviews.
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Seed initial demo content once upon theme activation.
 */
function grandhaven_seed_demo_content(): void {
	if ( get_option( 'grandhaven_demo_seeded' ) ) {
		return;
	}

	// 1. Room Categories
	$categories = array( 'Coastal Rooms', 'Signature Suites', 'Private Villas', 'Penthouse Residences' );
	$term_ids   = array();
	foreach ( $categories as $cat ) {
		$term = wp_insert_term( $cat, 'gh_room_category' );
		if ( ! is_wp_error( $term ) ) {
			$term_ids[ $cat ] = (int) $term['term_id'];
		} elseif ( isset( $term->error_data['term_exists'] ) ) {
			$term_ids[ $cat ] = (int) $term->error_data['term_exists'];
		}
	}

	// 2. Six Fictional Room Types
	$rooms = array(
		array(
			'title'     => 'The Limestone Sea Suite',
			'category'  => 'Signature Suites',
			'excerpt'   => 'Corner coastal suite featuring a wrap-around travertine terrace, floor-to-ceiling sea glass, and bespoke oak joinery.',
			'content'   => 'Designed for unhurried coastal living, The Limestone Sea Suite pairs sunlit architectural proportions with tactile natural materials. Wake to unobstructed horizon views before stepping onto your private travertine terrace.',
			'occupancy' => '2 Adults, 1 Child',
			'bed'       => '1 Emperor King Bed',
			'size'      => '74 m² / 796 sq ft',
			'view'      => 'Panoramic Sea Horizon',
			'price'     => '780',
			'featured'  => '1',
			'image'     => 'room-suite.png',
			'amenities' => "Private sunset travertine terrace\nHand-loomed Egyptian cotton linens\nDeep-soak limestone bathtub\nRain shower with botanical amenities\nBespoke brass minibar & espresso bar\nComplimentary coastal wellness access",
		),
		array(
			'title'     => 'The Grandhaven Penthouse Residence',
			'category'  => 'Penthouse Residences',
			'excerpt'   => 'Elevated top-floor sanctuary with private plunge pool, separate dining salon, and dedicated butler pantry.',
			'content'   => 'Occupying the highest wing of the headland, The Grandhaven Penthouse Residence offers complete privacy, indoor-outdoor entertaining, and sweeping 270-degree views across the bay.',
			'occupancy' => '4 Adults',
			'bed'       => '2 King Beds (Two Bedrooms)',
			'size'      => '165 m² / 1,776 sq ft',
			'view'      => '270° Bay & Headland Panorama',
			'price'     => '1850',
			'featured'  => '1',
			'image'     => 'hero-hotel.png',
			'amenities' => "Heated private infinity plunge pool\nSeparate living & dining salon for six\nDedicated butler pantry & wine fridge\nPrivate elevator foyer\nComplimentary airport chauffeur transfer\nIn-suite private dining setup",
		),
		array(
			'title'     => 'Courtyard Garden Junior Suite',
			'category'  => 'Signature Suites',
			'excerpt'   => 'Serene ground-level suite opening directly onto olive-shaded limestone courtyards and reflective water channels.',
			'content'   => 'Tucked behind fragrant rosemary hedges, the Courtyard Garden Junior Suite offers quiet intimacy, shaded outdoor lounging, and cool stone interiors.',
			'occupancy' => '2 Adults',
			'bed'       => '1 King Bed',
			'size'      => '56 m² / 602 sq ft',
			'view'      => 'Olive Courtyard & Reflection Pool',
			'price'     => '590',
			'featured'  => '1',
			'image'     => 'spa-wellness.png',
			'amenities' => "Private shaded garden loggia\nAcoustic double-glazed cedar shutters\nDual marble vanity & rain shower\nCurated art & architecture library\nEvening turndown ritual",
		),
		array(
			'title'     => 'Headland Cliffside Pool Villa',
			'category'  => 'Private Villas',
			'excerpt'   => 'Standalone two-level coastal villa with cantilevered saltwater pool, outdoor fire pit, and direct sea access path.',
			'content'   => 'Conceived as a private architectural residence, the Cliffside Pool Villa blends indoor minimalism with expansive stone decks suspended above the cove.',
			'occupancy' => '4 Adults, 2 Children',
			'bed'       => '1 Emperor King + 2 Queen Beds',
			'size'      => '210 m² / 2,260 sq ft',
			'view'      => 'Private Cove & Open Sea',
			'price'     => '2400',
			'featured'  => '0',
			'image'     => 'hero-hotel.png',
			'amenities' => "Cantilevered heated saltwater pool\nOutdoor cedar dining pergola\nPrivate wellness & massage alcove\nFull gourmet kitchen & wine cellar\nDedicated villa host",
		),
		array(
			'title'     => 'Atelier Sea-View Deluxe Room',
			'category'  => 'Coastal Rooms',
			'excerpt'   => 'Refined coastal room with custom walnut desk, Juliet balcony, and soft morning light across the water.',
			'content'   => 'Ideal for solo travellers or couples seeking architectural calm, the Atelier Sea-View Deluxe Room balances warm ivory textures with thoughtful craftsmanship.',
			'occupancy' => '2 Adults',
			'bed'       => '1 King or Twin Beds',
			'size'      => '44 m² / 474 sq ft',
			'view'      => 'Eastern Bay & Morning Sun',
			'price'     => '460',
			'featured'  => '0',
			'image'     => 'room-suite.png',
			'amenities' => "Juliet balcony overlooking the bay\nCustom walnut writing desk\nWalk-in travertine rain shower\nOrganic linen bathrobes\nHigh-speed fiber Wi-Fi",
		),
		array(
			'title'     => 'Cypress Terrace Superior Room',
			'category'  => 'Coastal Rooms',
			'excerpt'   => 'Intimate sanctuary framed by Mediterranean cypress trees with a private stone balcony and warm bronze detailing.',
			'content'   => 'A tranquil retreat nestled in the west wing, featuring bespoke bronze reading lamps, quiet garden vistas, and effortless access to the thermal spa.',
			'occupancy' => '2 Adults',
			'bed'       => '1 Queen Bed',
			'size'      => '38 m² / 409 sq ft',
			'view'      => 'Cypress Grove & West Gardens',
			'price'     => '390',
			'featured'  => '0',
			'image'     => 'spa-wellness.png',
			'amenities' => "Private stone balcony\nBrushed bronze architectural lighting\nNespresso & loose-leaf tea service\nPillow menu & blackout drapery\nDaily breakfast included",
		),
	);

	foreach ( $rooms as $room ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'gh_room',
				'post_status'  => 'publish',
				'post_title'   => $room['title'],
				'post_excerpt' => $room['excerpt'],
				'post_content' => $room['content'],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			if ( isset( $term_ids[ $room['category'] ] ) ) {
				wp_set_post_terms( $id, array( $term_ids[ $room['category'] ] ), 'gh_room_category' );
			}
			update_post_meta( $id, '_gh_room_occupancy', $room['occupancy'] );
			update_post_meta( $id, '_gh_room_bed', $room['bed'] );
			update_post_meta( $id, '_gh_room_size', $room['size'] );
			update_post_meta( $id, '_gh_room_view', $room['view'] );
			update_post_meta( $id, '_gh_room_price', $room['price'] );
			update_post_meta( $id, '_gh_room_amenities', $room['amenities'] );
			update_post_meta( $id, '_gh_room_featured', $room['featured'] );
			update_post_meta( $id, '_gh_demo_image', $room['image'] );
		}
	}

	// 3. Four Signature Experiences
	$experiences = array(
		array(
			'title'    => 'Private Twilight Yacht Charter',
			'excerpt'  => 'Sail along the limestone cliffs aboard our classic wooden cruiser with a sommelier-curated coastal aperitif.',
			'duration' => '3.5 Hours · Sunset',
			'season'   => 'May – October',
			'image'    => 'hero-hotel.png',
		),
		array(
			'title'    => 'Thermal Limestone Hydrotherapy Ritual',
			'excerpt'  => 'Guided mineral water circuit, sea-salt exfoliation, and warm basalt stone restoration in our vaulted spa.',
			'duration' => '120 Minutes',
			'season'   => 'Year-Round',
			'image'    => 'spa-wellness.png',
		),
		array(
			'title'    => 'Coastal Foraging & Chef’s Table',
			'excerpt'  => 'Morning walk through wild herb terraces followed by a five-course seasonal tasting prepared over olive wood.',
			'duration' => 'Half-Day · 4 Hours',
			'season'   => 'Spring & Autumn',
			'image'    => 'dining-restaurant.png',
		),
		array(
			'title'    => 'Dawn Architectural Sketch & Coffee Walk',
			'excerpt'  => 'Explore the quiet symmetry of Grandhaven’s travertine colonnades and hidden sea coves at first light.',
			'duration' => '90 Minutes · Morning',
			'season'   => 'Year-Round',
			'image'    => 'room-suite.png',
		),
	);

	foreach ( $experiences as $exp ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'gh_experience',
				'post_status'  => 'publish',
				'post_title'   => $exp['title'],
				'post_excerpt' => $exp['excerpt'],
				'post_content' => $exp['excerpt'],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_gh_exp_duration', $exp['duration'] );
			update_post_meta( $id, '_gh_exp_season', $exp['season'] );
			update_post_meta( $id, '_gh_demo_image', $exp['image'] );
		}
	}

	// 4. Three Dining Highlights
	$dining_venues = array(
		array(
			'title'   => 'L’Orangerie Coastal Dining Room',
			'excerpt' => 'Candlelit Mediterranean tasting menus celebrating line-caught seafood, heirloom produce, and cellar vintages.',
			'cuisine' => 'Seasonal Coastal Gastronomy',
			'hours'   => 'Dinner Daily · 18:30 – 23:00',
			'dress'   => 'Smart Resort Elegant',
			'image'   => 'dining-restaurant.png',
		),
		array(
			'title'   => 'The Limestone Terrace & Raw Bar',
			'excerpt' => 'Sun-drenched seafront lunches featuring wood-fired flatbreads, chilled crudo, and botanical aperitifs.',
			'cuisine' => 'Open-Air Mediterranean',
			'hours'   => 'Lunch · 12:00 – 17:00',
			'dress'   => 'Relaxed Coastal',
			'image'   => 'hero-hotel.png',
		),
		array(
			'title'   => 'The Champagne & Library Salon',
			'excerpt' => 'Intimate evening salon offering rare grower champagnes, artisanal digestifs, and late-night vinyl acoustics.',
			'cuisine' => 'Champagne, Cocktails & Small Plates',
			'hours'   => '17:00 – 01:00',
			'dress'   => 'Evening Attire',
			'image'   => 'room-suite.png',
		),
	);

	foreach ( $dining_venues as $venue ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'gh_dining',
				'post_status'  => 'publish',
				'post_title'   => $venue['title'],
				'post_excerpt' => $venue['excerpt'],
				'post_content' => $venue['excerpt'],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_gh_dining_cuisine', $venue['cuisine'] );
			update_post_meta( $id, '_gh_dining_hours', $venue['hours'] );
			update_post_meta( $id, '_gh_dining_dress', $venue['dress'] );
			update_post_meta( $id, '_gh_demo_image', $venue['image'] );
		}
	}

	// 5. Four Testimonials (Explicitly marked as fictional demo content)
	$testimonials = array(
		array(
			'title'  => 'Unrivalled architectural calm',
			'body'   => 'From the warmth of the limestone courtyards to the quiet attentiveness of the concierge, every hour at Grandhaven felt effortlessly unhurried.',
			'guest'  => 'Claire Beaumont',
			'origin' => 'Geneva · Fictional Demo Content',
			'stay'   => 'The Limestone Sea Suite',
		),
		array(
			'title'  => 'Dinner above the horizon',
			'body'   => 'L’Orangerie delivered one of the most memorable coastal meals we have experienced—restrained, seasonal, and deeply connected to the sea.',
			'guest'  => 'Henrik Lindqvist',
			'origin' => 'Stockholm · Fictional Demo Content',
			'stay'   => 'Grandhaven Penthouse Residence',
		),
		array(
			'title'  => 'A sanctuary of stillness',
			'body'   => 'The indoor thermal spa at dawn, bathed in soft clerestory light, was worth the journey alone. True five-star restraint.',
			'guest'  => 'Amara Okafor',
			'origin' => 'London · Fictional Demo Content',
			'stay'   => 'Courtyard Garden Junior Suite',
		),
		array(
			'title'  => 'Thoughtful hospitality in every detail',
			'body'   => 'Nothing felt rehearsed or overly formal. Our private boat charter and terrace breakfast were arranged with quiet precision.',
			'guest'  => 'Matteo Bellini',
			'origin' => 'Milan · Fictional Demo Content',
			'stay'   => 'Headland Cliffside Pool Villa',
		),
	);

	foreach ( $testimonials as $item ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'gh_testimonial',
				'post_status'  => 'publish',
				'post_title'   => $item['title'],
				'post_content' => $item['body'],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_gh_testimonial_guest', $item['guest'] );
			update_post_meta( $id, '_gh_testimonial_origin', $item['origin'] );
			update_post_meta( $id, '_gh_testimonial_stay', $item['stay'] );
		}
	}

	// 6. Three Special Offers
	$offers = array(
		array(
			'title'    => 'The Extended Coastal Sabbatical',
			'excerpt'  => 'Reserve three consecutive nights in any Signature Suite and enjoy a complimentary fourth night with daily terrace breakfast.',
			'badge'    => 'Complimentary 4th Night',
			'validity' => 'Valid for Stays Through Autumn',
			'image'    => 'room-suite.png',
		),
		array(
			'title'    => 'Sanctuary & Thermal Wellness Retreat',
			'excerpt'  => 'Includes two 90-minute botanical spa rituals, private thermal pool access, and seasonal wellness tasting menu.',
			'badge'    => 'Spa & Gastronomy Inclusion',
			'validity' => 'Available Year-Round',
			'image'    => 'spa-wellness.png',
		),
		array(
			'title'    => 'Early Season Advance Privilege',
			'excerpt'  => 'Enjoy a 15% seasonal privilege on Villa and Penthouse enquiries submitted at least 45 days prior to arrival.',
			'badge'    => '15% Advance Privilege',
			'validity' => 'Subject to Suite Availability',
			'image'    => 'hero-hotel.png',
		),
	);

	foreach ( $offers as $offer ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'gh_offer',
				'post_status'  => 'publish',
				'post_title'   => $offer['title'],
				'post_excerpt' => $offer['excerpt'],
				'post_content' => $offer['excerpt'],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_gh_offer_badge', $offer['badge'] );
			update_post_meta( $id, '_gh_offer_validity', $offer['validity'] );
			update_post_meta( $id, '_gh_demo_image', $offer['image'] );
		}
	}

	// 7. Three Event Venues
	$events = array(
		array(
			'title'    => 'The Cliffside Pavilion',
			'excerpt'  => 'Glass-walled architectural pavilion opening onto a sea-facing stone terrace for milestone celebrations and private dinners.',
			'capacity' => 'Up to 110 Guests Seated',
			'area'     => '240 m² + Ocean Terrace',
			'image'    => 'hero-hotel.png',
		),
		array(
			'title'    => 'The Olive Grove Courtyard',
			'excerpt'  => 'Intimate open-air courtyard framed by century-old olive trees and lantern-lit limestone arches.',
			'capacity' => 'Up to 80 Guests Cocktail',
			'area'     => '190 m² Open Courtyard',
			'image'    => 'dining-restaurant.png',
		),
		array(
			'title'    => 'The Executive Boardroom & Salon',
			'excerpt'  => 'Discreet acoustic-paneled salon with bespoke oak conference table, terrace access, and private culinary service.',
			'capacity' => 'Up to 18 Guests Boardroom',
			'area'     => '75 m² Private Salon',
			'image'    => 'room-suite.png',
		),
	);

	foreach ( $events as $event ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'gh_event',
				'post_status'  => 'publish',
				'post_title'   => $event['title'],
				'post_excerpt' => $event['excerpt'],
				'post_content' => $event['excerpt'],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_gh_event_capacity', $event['capacity'] );
			update_post_meta( $id, '_gh_event_area', $event['area'] );
			update_post_meta( $id, '_gh_demo_image', $event['image'] );
		}
	}

	// 8. Standard Pages & Templates
	$pages = array(
		'home'            => array( 'Home', '' ),
		'rooms'           => array( 'Rooms & Suites', 'page-templates/template-rooms.php' ),
		'experiences'     => array( 'Experiences', 'page-templates/template-experiences.php' ),
		'dining'          => array( 'Dining', 'page-templates/template-dining.php' ),
		'spa-wellness'    => array( 'Spa & Wellness', 'page-templates/template-spa.php' ),
		'events'          => array( 'Events & Celebrations', 'page-templates/template-events.php' ),
		'gallery'         => array( 'Gallery', 'page-templates/template-gallery.php' ),
		'special-offers'  => array( 'Special Offers', 'page-templates/template-offers.php' ),
		'about'           => array( 'About', 'page-templates/template-about.php' ),
		'contact'         => array( 'Contact', 'page-templates/template-contact.php' ),
		'booking-enquiry' => array( 'Booking Enquiry', 'page-templates/template-booking.php' ),
		'privacy-policy'  => array( 'Privacy Policy', 'page-templates/template-privacy.php' ),
	);

	$created_pages = array();
	foreach ( $pages as $slug => list( $title, $template ) ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$created_pages[ $slug ] = (int) $existing->ID;
		} else {
			$pid = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => $title,
					'post_name'   => $slug,
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				if ( '' !== $template ) {
					update_post_meta( $pid, '_wp_page_template', $template );
				}
				$created_pages[ $slug ] = (int) $pid;
			}
		}
	}

	if ( isset( $created_pages['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $created_pages['home'] );
	}

	// 9. Primary Navigation Menu
	$menu_name = 'Grandhaven Primary';
	$menu_obj  = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu_obj ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		if ( ! is_wp_error( $menu_id ) ) {
			$nav_slugs = array( 'rooms', 'experiences', 'dining', 'gallery', 'about', 'contact' );
			foreach ( $nav_slugs as $slug ) {
				if ( isset( $created_pages[ $slug ] ) ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-object-id' => $created_pages[ $slug ],
							'menu-item-object'    => 'page',
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
						)
					);
				}
			}
			$locations            = get_theme_mod( 'nav_menu_locations', array() );
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	update_option( 'grandhaven_demo_seeded', '1', false );
}
add_action( 'after_switch_theme', 'grandhaven_seed_demo_content' );
