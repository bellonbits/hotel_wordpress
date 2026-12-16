<?php
/**
 * Custom Post Types and Taxonomies
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register all Grandhaven Hotel custom post types and taxonomies.
 */
function grandhaven_register_post_types(): void {

	// 1. Rooms & Suites
	register_post_type(
		'gh_room',
		array(
			'labels'       => array(
				'name'               => _x( 'Rooms & Suites', 'post type general name', 'grandhaven-hotel' ),
				'singular_name'      => _x( 'Room', 'post type singular name', 'grandhaven-hotel' ),
				'add_new'            => __( 'Add New Room', 'grandhaven-hotel' ),
				'add_new_item'       => __( 'Add New Room', 'grandhaven-hotel' ),
				'edit_item'          => __( 'Edit Room', 'grandhaven-hotel' ),
				'new_item'           => __( 'New Room', 'grandhaven-hotel' ),
				'view_item'          => __( 'View Room', 'grandhaven-hotel' ),
				'search_items'       => __( 'Search Rooms', 'grandhaven-hotel' ),
				'not_found'          => __( 'No rooms found', 'grandhaven-hotel' ),
				'menu_name'          => __( 'Rooms & Suites', 'grandhaven-hotel' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'rooms', 'with_front' => false ),
			'menu_icon'    => 'dashicons-building',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'show_in_rest' => true,
		)
	);

	// Room Category Taxonomy
	register_taxonomy(
		'gh_room_category',
		array( 'gh_room' ),
		array(
			'labels'            => array(
				'name'          => _x( 'Room Categories', 'taxonomy general name', 'grandhaven-hotel' ),
				'singular_name' => _x( 'Room Category', 'taxonomy singular name', 'grandhaven-hotel' ),
				'search_items'  => __( 'Search Room Categories', 'grandhaven-hotel' ),
				'all_items'     => __( 'All Room Categories', 'grandhaven-hotel' ),
				'edit_item'     => __( 'Edit Room Category', 'grandhaven-hotel' ),
				'add_new_item'  => __( 'Add New Room Category', 'grandhaven-hotel' ),
				'menu_name'     => __( 'Categories', 'grandhaven-hotel' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'room-category' ),
		)
	);

	// 2. Signature Experiences
	register_post_type(
		'gh_experience',
		array(
			'labels'       => array(
				'name'          => _x( 'Experiences', 'post type general name', 'grandhaven-hotel' ),
				'singular_name' => _x( 'Experience', 'post type singular name', 'grandhaven-hotel' ),
				'add_new_item'  => __( 'Add New Experience', 'grandhaven-hotel' ),
				'edit_item'     => __( 'Edit Experience', 'grandhaven-hotel' ),
				'menu_name'     => __( 'Experiences', 'grandhaven-hotel' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'experience', 'with_front' => false ),
			'menu_icon'    => 'dashicons-palmtree',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'show_in_rest' => true,
		)
	);

	// 3. Dining & Culinary Venues
	register_post_type(
		'gh_dining',
		array(
			'labels'       => array(
				'name'          => _x( 'Dining Venues', 'post type general name', 'grandhaven-hotel' ),
				'singular_name' => _x( 'Dining Venue', 'post type singular name', 'grandhaven-hotel' ),
				'add_new_item'  => __( 'Add New Venue', 'grandhaven-hotel' ),
				'edit_item'     => __( 'Edit Venue', 'grandhaven-hotel' ),
				'menu_name'     => __( 'Dining', 'grandhaven-hotel' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'dining-venue', 'with_front' => false ),
			'menu_icon'    => 'dashicons-food',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'show_in_rest' => true,
		)
	);

	// 4. Special Offers
	register_post_type(
		'gh_offer',
		array(
			'labels'       => array(
				'name'          => _x( 'Special Offers', 'post type general name', 'grandhaven-hotel' ),
				'singular_name' => _x( 'Special Offer', 'post type singular name', 'grandhaven-hotel' ),
				'add_new_item'  => __( 'Add New Offer', 'grandhaven-hotel' ),
				'edit_item'     => __( 'Edit Offer', 'grandhaven-hotel' ),
				'menu_name'     => __( 'Special Offers', 'grandhaven-hotel' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'offer', 'with_front' => false ),
			'menu_icon'    => 'dashicons-tickets-alt',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'show_in_rest' => true,
		)
	);

	// 5. Guest Testimonials (clearly marked as fictional demo content when seeded)
	register_post_type(
		'gh_testimonial',
		array(
			'labels'       => array(
				'name'          => _x( 'Testimonials', 'post type general name', 'grandhaven-hotel' ),
				'singular_name' => _x( 'Testimonial', 'post type singular name', 'grandhaven-hotel' ),
				'add_new_item'  => __( 'Add New Testimonial', 'grandhaven-hotel' ),
				'edit_item'     => __( 'Edit Testimonial', 'grandhaven-hotel' ),
				'menu_name'     => __( 'Testimonials', 'grandhaven-hotel' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'exclude_from_search' => true,
			'menu_icon'           => 'dashicons-format-quote',
			'supports'            => array( 'title', 'editor' ),
			'show_in_rest'        => true,
		)
	);

	// 6. Events & Celebrations
	register_post_type(
		'gh_event',
		array(
			'labels'       => array(
				'name'          => _x( 'Events & Venues', 'post type general name', 'grandhaven-hotel' ),
				'singular_name' => _x( 'Event Venue', 'post type singular name', 'grandhaven-hotel' ),
				'add_new_item'  => __( 'Add New Event Venue', 'grandhaven-hotel' ),
				'edit_item'     => __( 'Edit Event Venue', 'grandhaven-hotel' ),
				'menu_name'     => __( 'Events', 'grandhaven-hotel' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'event-venue', 'with_front' => false ),
			'menu_icon'    => 'dashicons-calendar-alt',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'show_in_rest' => true,
		)
	);

	// 7. Booking Enquiries (Internal Admin Records - Not Confirmed Reservations)
	register_post_type(
		'gh_enquiry',
		array(
			'labels'          => array(
				'name'          => _x( 'Booking Enquiries', 'post type general name', 'grandhaven-hotel' ),
				'singular_name' => _x( 'Booking Enquiry', 'post type singular name', 'grandhaven-hotel' ),
				'edit_item'     => __( 'View Booking Enquiry', 'grandhaven-hotel' ),
				'menu_name'     => __( 'Booking Enquiries', 'grandhaven-hotel' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'capability_type' => 'post',
			'capabilities'    => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'    => true,
			'menu_icon'       => 'dashicons-email-alt',
			'supports'        => array( 'title' ),
		)
	);
}
add_action( 'init', 'grandhaven_register_post_types' );

/**
 * Flush rewrite rules on theme activation so CPT permalinks work immediately.
 */
function grandhaven_flush_rewrite_rules(): void {
	grandhaven_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'grandhaven_flush_rewrite_rules' );
