<?php
/**
 * Secure Booking Enquiry & Newsletter Handlers
 *
 * Stores enquiries in both a custom database table (for future PMS/booking engine
 * integration) and the `gh_enquiry` custom post type for immediate dashboard review.
 * Never claims a booking is confirmed upon enquiry submission.
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create custom database table for booking enquiries on theme activation.
 */
function grandhaven_create_enquiries_table(): void {
	global $wpdb;

	$table_name      = $wpdb->prefix . 'gh_enquiries';
	$charset_collate = $wpdb->get_charset_collate();

	$sql = "CREATE TABLE {$table_name} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		enquiry_ref varchar(32) NOT NULL,
		checkin_date date NOT NULL,
		checkout_date date NOT NULL,
		adults smallint(5) unsigned NOT NULL DEFAULT 2,
		children smallint(5) unsigned NOT NULL DEFAULT 0,
		room_preference varchar(255) NOT NULL DEFAULT '',
		guest_name varchar(190) NOT NULL,
		guest_email varchar(190) NOT NULL,
		guest_phone varchar(64) NOT NULL DEFAULT '',
		special_requests text NULL,
		status varchar(32) NOT NULL DEFAULT 'pending_review',
		created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		KEY enquiry_ref (enquiry_ref),
		KEY status (status)
	) {$charset_collate};";

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql );
}
add_action( 'after_switch_theme', 'grandhaven_create_enquiries_table' );

/**
 * Validate and process a booking enquiry submission.
 *
 * @return array{success:bool, message:string, reference?:string}
 */
function grandhaven_process_booking_enquiry( array $raw ): array {
	$checkin  = sanitize_text_field( wp_unslash( (string) ( $raw['checkin'] ?? '' ) ) );
	$checkout = sanitize_text_field( wp_unslash( (string) ( $raw['checkout'] ?? '' ) ) );
	$adults   = absint( $raw['adults'] ?? 0 );
	$children = absint( $raw['children'] ?? 0 );
	$room     = sanitize_text_field( wp_unslash( (string) ( $raw['room'] ?? '' ) ) );
	$name     = sanitize_text_field( wp_unslash( (string) ( $raw['guest_name'] ?? '' ) ) );
	$email    = sanitize_email( wp_unslash( (string) ( $raw['guest_email'] ?? '' ) ) );
	$phone    = sanitize_text_field( wp_unslash( (string) ( $raw['guest_phone'] ?? '' ) ) );
	$notes    = sanitize_textarea_field( wp_unslash( (string) ( $raw['special_requests'] ?? '' ) ) );

	// Date validation.
	$dt_in  = DateTimeImmutable::createFromFormat( 'Y-m-d', $checkin );
	$dt_out = DateTimeImmutable::createFromFormat( 'Y-m-d', $checkout );
	$today  = new DateTimeImmutable( 'today' );

	if ( ! $dt_in || $dt_in->format( 'Y-m-d' ) !== $checkin ) {
		return array(
			'success' => false,
			'message' => __( 'Please enter a valid check-in date.', 'grandhaven-hotel' ),
		);
	}
	if ( $dt_in < $today ) {
		return array(
			'success' => false,
			'message' => __( 'Check-in date cannot be in the past.', 'grandhaven-hotel' ),
		);
	}
	if ( ! $dt_out || $dt_out->format( 'Y-m-d' ) !== $checkout || $dt_out <= $dt_in ) {
		return array(
			'success' => false,
			'message' => __( 'Check-out date must be at least one night after check-in.', 'grandhaven-hotel' ),
		);
	}

	if ( $adults < 1 || $adults > 12 ) {
		return array(
			'success' => false,
			'message' => __( 'Please select between 1 and 12 adult guests.', 'grandhaven-hotel' ),
		);
	}
	if ( '' === $name ) {
		return array(
			'success' => false,
			'message' => __( 'Please provide your full name.', 'grandhaven-hotel' ),
		);
	}
	if ( ! is_email( $email ) ) {
		return array(
			'success' => false,
			'message' => __( 'Please provide a valid email address.', 'grandhaven-hotel' ),
		);
	}

	$reference = 'GH-' . strtoupper( wp_generate_password( 6, false, false ) );

	// 1. Save to custom database table (using prepared query via $wpdb->insert).
	global $wpdb;
	$table_name = $wpdb->prefix . 'gh_enquiries';
	// Ensure table exists if theme was activated without hook in edge environments.
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) === $table_name ) {
		$wpdb->insert(
			$table_name,
			array(
				'enquiry_ref'      => $reference,
				'checkin_date'     => $checkin,
				'checkout_date'    => $checkout,
				'adults'           => $adults,
				'children'         => $children,
				'room_preference'  => $room ?: __( 'Any Available Suite', 'grandhaven-hotel' ),
				'guest_name'       => $name,
				'guest_email'      => $email,
				'guest_phone'      => $phone,
				'special_requests' => $notes,
				'status'           => 'pending_review',
			),
			array( '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s' )
		);
	}

	// 2. Save as gh_enquiry CPT for native WordPress Dashboard visibility.
	$post_id = wp_insert_post(
		array(
			'post_type'   => 'gh_enquiry',
			'post_status' => 'publish',
			'post_title'  => sprintf( '%s — %s (%s to %s)', $reference, $name, $checkin, $checkout ),
		)
	);

	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_gh_enquiry_ref', $reference );
		update_post_meta( $post_id, '_gh_enquiry_checkin', $checkin );
		update_post_meta( $post_id, '_gh_enquiry_checkout', $checkout );
		update_post_meta( $post_id, '_gh_enquiry_adults', (string) $adults );
		update_post_meta( $post_id, '_gh_enquiry_children', (string) $children );
		update_post_meta( $post_id, '_gh_enquiry_room', $room ?: __( 'Any Available Suite', 'grandhaven-hotel' ) );
		update_post_meta( $post_id, '_gh_enquiry_name', $name );
		update_post_meta( $post_id, '_gh_enquiry_email', $email );
		update_post_meta( $post_id, '_gh_enquiry_phone', $phone );
		update_post_meta( $post_id, '_gh_enquiry_notes', $notes );
		update_post_meta( $post_id, '_gh_enquiry_status', 'pending_review' );
	}

	// 3. Notify hotel administrator / concierge.
	$admin_email = sanitize_email( (string) get_theme_mod( 'gh_concierge_email', get_option( 'admin_email' ) ) );
	if ( is_email( $admin_email ) ) {
		$subject = sprintf( '[Grandhaven Hotel] New Booking Enquiry %s from %s', $reference, $name );
		$body    = sprintf(
			"A new booking enquiry has been received (this is an enquiry, not a confirmed reservation).\n\n" .
			"Reference: %s\nGuest: %s\nEmail: %s\nPhone: %s\nCheck-in: %s\nCheck-out: %s\nGuests: %d Adults, %d Children\nRoom Preference: %s\nSpecial Requests:\n%s\n",
			$reference,
			$name,
			$email,
			$phone ?: 'N/A',
			$checkin,
			$checkout,
			$adults,
			$children,
			$room ?: 'Any Available Suite',
			$notes ?: 'None'
		);
		$headers = array(
			'Content-Type: text/plain; charset=UTF-8',
			sprintf( 'Reply-To: %s <%s>', $name, $email ),
		);
		wp_mail( $admin_email, $subject, $body, $headers );
	}

	return array(
		'success'   => true,
		'reference' => $reference,
		'message'   => sprintf(
			/* translators: %s: Enquiry reference number */
			__( 'Thank you. Your booking enquiry (%s) has been received by our concierge team. Please note this is an availability enquiry and not a confirmed reservation; we will respond personally within 24 hours.', 'grandhaven-hotel' ),
			$reference
		),
	);
}

/**
 * AJAX endpoint for booking enquiry submission.
 */
function grandhaven_ajax_booking_enquiry(): void {
	check_ajax_referer( 'grandhaven_booking_enquiry', 'nonce' );

	$result = grandhaven_process_booking_enquiry( $_POST );
	if ( $result['success'] ) {
		wp_send_json_success( $result );
	} else {
		wp_send_json_error( $result, 400 );
	}
}
add_action( 'wp_ajax_grandhaven_booking_enquiry', 'grandhaven_ajax_booking_enquiry' );
add_action( 'wp_ajax_nopriv_grandhaven_booking_enquiry', 'grandhaven_ajax_booking_enquiry' );

/**
 * AJAX endpoint for newsletter subscription.
 */
function grandhaven_ajax_newsletter_subscribe(): void {
	check_ajax_referer( 'grandhaven_newsletter_subscribe', 'nonce' );

	$email = sanitize_email( wp_unslash( (string) ( $_POST['email'] ?? '' ) ) );
	if ( ! is_email( $email ) ) {
		wp_send_json_error(
			array( 'message' => __( 'Please enter a valid email address.', 'grandhaven-hotel' ) ),
			400
		);
	}

	$subscribers = get_option( 'grandhaven_newsletter_subscribers', array() );
	if ( ! is_array( $subscribers ) ) {
		$subscribers = array();
	}
	if ( ! in_array( $email, $subscribers, true ) ) {
		$subscribers[] = $email;
		update_option( 'grandhaven_newsletter_subscribers', $subscribers, false );
	}

	wp_send_json_success(
		array( 'message' => __( 'Thank you for subscribing to The Grandhaven Journal.', 'grandhaven-hotel' ) )
	);
}
add_action( 'wp_ajax_grandhaven_newsletter_subscribe', 'grandhaven_ajax_newsletter_subscribe' );
add_action( 'wp_ajax_nopriv_grandhaven_newsletter_subscribe', 'grandhaven_ajax_newsletter_subscribe' );
