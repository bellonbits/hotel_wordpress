<?php
/**
 * Theme Setup & Asset Enqueueing
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function grandhaven_theme_setup(): void {
	load_theme_textdomain( 'grandhaven-hotel', GRANDHAVEN_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );

	add_editor_style( 'assets/css/editor-style.css' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 260,
			'flex-height' => true,
			'flex-width'  => true,
			'header-text' => array( 'site-title', 'site-description' ),
		)
	);

	// Custom image sizes for editorial hospitality photography.
	add_image_size( 'grandhaven-hero', 1920, 1080, true );
	add_image_size( 'grandhaven-card', 800, 600, true );
	add_image_size( 'grandhaven-portrait', 720, 900, true );
	add_image_size( 'grandhaven-gallery', 1200, 800, true );

	register_nav_menus(
		array(
			'primary'        => esc_html__( 'Primary Navigation', 'grandhaven-hotel' ),
			'footer_explore' => esc_html__( 'Footer Explore Menu', 'grandhaven-hotel' ),
			'footer_legal'   => esc_html__( 'Footer Legal Menu', 'grandhaven-hotel' ),
		)
	);
}
add_action( 'after_setup_theme', 'grandhaven_theme_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 */
function grandhaven_content_width(): void {
	$GLOBALS['content_width'] = apply_filters( 'grandhaven_content_width', 1280 );
}
add_action( 'after_setup_theme', 'grandhaven_content_width', 0 );

/**
 * Register widget areas for dynamic footer and sidebar customization.
 */
function grandhaven_widgets_init(): void {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer Concierge Column', 'grandhaven-hotel' ),
			'id'            => 'footer-concierge',
			'description'   => esc_html__( 'Optional widget area displayed in the footer concierge column.', 'grandhaven-hotel' ),
			'before_widget' => '<div id="%1$s" class="gh-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="gh-footer__heading">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Editorial Sidebar', 'grandhaven-hotel' ),
			'id'            => 'sidebar-editorial',
			'description'   => esc_html__( 'Displayed on standard blog posts and search results.', 'grandhaven-hotel' ),
			'before_widget' => '<aside id="%1$s" class="gh-widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h3 class="gh-widget__title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'grandhaven_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function grandhaven_enqueue_assets(): void {
	// Editorial typography: Cormorant Garamond (serif) & Plus Jakarta Sans (sans-serif).
	// Loaded via Google Fonts with font-display=swap; system fallbacks ensure instant FCP even offline.
	wp_enqueue_style(
		'grandhaven-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'grandhaven-style',
		get_stylesheet_uri(),
		array(),
		GRANDHAVEN_VERSION
	);

	wp_enqueue_style(
		'grandhaven-main',
		GRANDHAVEN_URI . '/assets/css/main.css',
		array( 'grandhaven-style' ),
		GRANDHAVEN_VERSION
	);

	// Dynamic Customizer CSS variables.
	$ivory    = sanitize_hex_color( get_theme_mod( 'gh_color_ivory', '#F8F5F0' ) ) ?: '#F8F5F0';
	$charcoal = sanitize_hex_color( get_theme_mod( 'gh_color_charcoal', '#1E1D1B' ) ) ?: '#1E1D1B';
	$gold     = sanitize_hex_color( get_theme_mod( 'gh_color_gold', '#B59A6B' ) ) ?: '#B59A6B';

	$custom_css = sprintf(
		':root { --gh-ivory: %1$s; --gh-charcoal: %2$s; --gh-gold: %3$s; }',
		esc_attr( $ivory ),
		esc_attr( $charcoal ),
		esc_attr( $gold )
	);
	wp_add_inline_style( 'grandhaven-main', $custom_css );

	wp_enqueue_script(
		'grandhaven-main',
		GRANDHAVEN_URI . '/assets/js/main.js',
		array(),
		GRANDHAVEN_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'grandhaven-main',
		'grandhavenConfig',
		array(
			'ajaxUrl'          => esc_url( admin_url( 'admin-ajax.php' ) ),
			'bookingNonce'     => wp_create_nonce( 'grandhaven_booking_enquiry' ),
			'newsletterNonce'  => wp_create_nonce( 'grandhaven_newsletter_subscribe' ),
			'bookingPageUrl'   => esc_url( grandhaven_get_page_url_by_template( 'page-templates/template-booking.php', '/booking-enquiry/' ) ),
			'i18n'             => array(
				'invalidDates'     => esc_html__( 'Check-out date must be at least one night after check-in.', 'grandhaven-hotel' ),
				'pastDate'         => esc_html__( 'Please select a check-in date from today onwards.', 'grandhaven-hotel' ),
				'invalidGuests'    => esc_html__( 'Please select at least 1 adult guest.', 'grandhaven-hotel' ),
				'submitting'       => esc_html__( 'Submitting enquiry…', 'grandhaven-hotel' ),
				'submitBooking'    => esc_html__( 'Submit Booking Enquiry', 'grandhaven-hotel' ),
				'networkError'     => esc_html__( 'A network error occurred. Please try again or contact our concierge directly.', 'grandhaven-hotel' ),
				'closeLightbox'    => esc_html__( 'Close gallery preview', 'grandhaven-hotel' ),
				'previousImage'    => esc_html__( 'Previous image', 'grandhaven-hotel' ),
				'nextImage'        => esc_html__( 'Next image', 'grandhaven-hotel' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'grandhaven_enqueue_assets' );
