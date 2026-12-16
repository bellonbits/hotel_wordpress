<?php
/**
 * Custom Meta Boxes for Grandhaven Hotel CPTs
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register meta boxes.
 */
function grandhaven_register_meta_boxes(): void {
	add_meta_box(
		'gh_room_details',
		__( 'Room Specifications & Gallery', 'grandhaven-hotel' ),
		'grandhaven_render_room_meta_box',
		'gh_room',
		'normal',
		'high'
	);

	add_meta_box(
		'gh_experience_details',
		__( 'Experience Details', 'grandhaven-hotel' ),
		'grandhaven_render_experience_meta_box',
		'gh_experience',
		'normal',
		'default'
	);

	add_meta_box(
		'gh_dining_details',
		__( 'Dining Venue Details', 'grandhaven-hotel' ),
		'grandhaven_render_dining_meta_box',
		'gh_dining',
		'normal',
		'default'
	);

	add_meta_box(
		'gh_offer_details',
		__( 'Special Offer Details', 'grandhaven-hotel' ),
		'grandhaven_render_offer_meta_box',
		'gh_offer',
		'normal',
		'default'
	);

	add_meta_box(
		'gh_testimonial_details',
		__( 'Guest Attribution (Demo / Fictional Note)', 'grandhaven-hotel' ),
		'grandhaven_render_testimonial_meta_box',
		'gh_testimonial',
		'normal',
		'default'
	);

	add_meta_box(
		'gh_event_details',
		__( 'Event Space Specifications', 'grandhaven-hotel' ),
		'grandhaven_render_event_meta_box',
		'gh_event',
		'normal',
		'default'
	);

	add_meta_box(
		'gh_enquiry_details',
		__( 'Booking Enquiry Details (Not a Confirmed Reservation)', 'grandhaven-hotel' ),
		'grandhaven_render_enquiry_meta_box',
		'gh_enquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'grandhaven_register_meta_boxes' );

/**
 * Room Meta Box Callback.
 */
function grandhaven_render_room_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'grandhaven_save_meta', 'grandhaven_meta_nonce' );

	$occupancy = get_post_meta( $post->ID, '_gh_room_occupancy', true );
	$bed       = get_post_meta( $post->ID, '_gh_room_bed', true );
	$size      = get_post_meta( $post->ID, '_gh_room_size', true );
	$view      = get_post_meta( $post->ID, '_gh_room_view', true );
	$price     = get_post_meta( $post->ID, '_gh_room_price', true );
	$amenities = get_post_meta( $post->ID, '_gh_room_amenities', true );
	$gallery   = get_post_meta( $post->ID, '_gh_room_gallery', true );
	$featured  = get_post_meta( $post->ID, '_gh_room_featured', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="gh_room_occupancy"><?php esc_html_e( 'Maximum Occupancy', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_room_occupancy" name="gh_room_occupancy" value="<?php echo esc_attr( (string) $occupancy ); ?>" class="regular-text" placeholder="e.g., 2 Adults, 1 Child"></td>
		</tr>
		<tr>
			<th><label for="gh_room_bed"><?php esc_html_e( 'Bed Configuration', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_room_bed" name="gh_room_bed" value="<?php echo esc_attr( (string) $bed ); ?>" class="regular-text" placeholder="e.g., 1 Emperor King Bed"></td>
		</tr>
		<tr>
			<th><label for="gh_room_size"><?php esc_html_e( 'Room Size', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_room_size" name="gh_room_size" value="<?php echo esc_attr( (string) $size ); ?>" class="regular-text" placeholder="e.g., 72 m² / 775 sq ft"></td>
		</tr>
		<tr>
			<th><label for="gh_room_view"><?php esc_html_e( 'View Type', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_room_view" name="gh_room_view" value="<?php echo esc_attr( (string) $view ); ?>" class="regular-text" placeholder="e.g., Panoramic Coastal Horizon"></td>
		</tr>
		<tr>
			<th><label for="gh_room_price"><?php esc_html_e( 'Indicative Starting Rate (per night, optional)', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="number" min="0" step="1" id="gh_room_price" name="gh_room_price" value="<?php echo esc_attr( (string) $price ); ?>" class="small-text" placeholder="680"></td>
		</tr>
		<tr>
			<th><label for="gh_room_amenities"><?php esc_html_e( 'In-Room Amenities (one per line)', 'grandhaven-hotel' ); ?></label></th>
			<td><textarea id="gh_room_amenities" name="gh_room_amenities" rows="5" class="large-text"><?php echo esc_textarea( (string) $amenities ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="gh_room_gallery"><?php esc_html_e( 'Gallery Attachment IDs (comma-separated)', 'grandhaven-hotel' ); ?></label></th>
			<td>
				<input type="text" id="gh_room_gallery" name="gh_room_gallery" value="<?php echo esc_attr( (string) $gallery ); ?>" class="regular-text" placeholder="e.g., 42, 43, 44">
				<p class="description"><?php esc_html_e( 'Enter WordPress Media Library attachment IDs separated by commas.', 'grandhaven-hotel' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="gh_room_featured"><?php esc_html_e( 'Feature on Homepage', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="checkbox" id="gh_room_featured" name="gh_room_featured" value="1" <?php checked( $featured, '1' ); ?>> <?php esc_html_e( 'Display in Featured Rooms & Suites section', 'grandhaven-hotel' ); ?></td>
		</tr>
	</table>
	<?php
}

/**
 * Experience Meta Box.
 */
function grandhaven_render_experience_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'grandhaven_save_meta', 'grandhaven_meta_nonce' );
	$duration = get_post_meta( $post->ID, '_gh_exp_duration', true );
	$season   = get_post_meta( $post->ID, '_gh_exp_season', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="gh_exp_duration"><?php esc_html_e( 'Duration', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_exp_duration" name="gh_exp_duration" value="<?php echo esc_attr( (string) $duration ); ?>" class="regular-text" placeholder="e.g., Half-Day · 4 Hours"></td>
		</tr>
		<tr>
			<th><label for="gh_exp_season"><?php esc_html_e( 'Availability / Season', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_exp_season" name="gh_exp_season" value="<?php echo esc_attr( (string) $season ); ?>" class="regular-text" placeholder="e.g., Year-Round · By Private Arrangement"></td>
		</tr>
	</table>
	<?php
}

/**
 * Dining Meta Box.
 */
function grandhaven_render_dining_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'grandhaven_save_meta', 'grandhaven_meta_nonce' );
	$cuisine = get_post_meta( $post->ID, '_gh_dining_cuisine', true );
	$hours   = get_post_meta( $post->ID, '_gh_dining_hours', true );
	$dress   = get_post_meta( $post->ID, '_gh_dining_dress', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="gh_dining_cuisine"><?php esc_html_e( 'Culinary Style', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_dining_cuisine" name="gh_dining_cuisine" value="<?php echo esc_attr( (string) $cuisine ); ?>" class="regular-text" placeholder="e.g., Coastal Mediterranean Tasting"></td>
		</tr>
		<tr>
			<th><label for="gh_dining_hours"><?php esc_html_e( 'Opening Hours', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_dining_hours" name="gh_dining_hours" value="<?php echo esc_attr( (string) $hours ); ?>" class="regular-text" placeholder="e.g., Dinner Daily · 18:30 – 23:00"></td>
		</tr>
		<tr>
			<th><label for="gh_dining_dress"><?php esc_html_e( 'Dress Code', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_dining_dress" name="gh_dining_dress" value="<?php echo esc_attr( (string) $dress ); ?>" class="regular-text" placeholder="e.g., Smart Resort Elegant"></td>
		</tr>
	</table>
	<?php
}

/**
 * Special Offer Meta Box.
 */
function grandhaven_render_offer_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'grandhaven_save_meta', 'grandhaven_meta_nonce' );
	$badge    = get_post_meta( $post->ID, '_gh_offer_badge', true );
	$validity = get_post_meta( $post->ID, '_gh_offer_validity', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="gh_offer_badge"><?php esc_html_e( 'Offer Highlight Label', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_offer_badge" name="gh_offer_badge" value="<?php echo esc_attr( (string) $badge ); ?>" class="regular-text" placeholder="e.g., Complimentary 4th Night"></td>
		</tr>
		<tr>
			<th><label for="gh_offer_validity"><?php esc_html_e( 'Validity Window', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_offer_validity" name="gh_offer_validity" value="<?php echo esc_attr( (string) $validity ); ?>" class="regular-text" placeholder="e.g., Valid for stays through October"></td>
		</tr>
	</table>
	<?php
}

/**
 * Testimonial Meta Box.
 */
function grandhaven_render_testimonial_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'grandhaven_save_meta', 'grandhaven_meta_nonce' );
	$guest  = get_post_meta( $post->ID, '_gh_testimonial_guest', true );
	$origin = get_post_meta( $post->ID, '_gh_testimonial_origin', true );
	$stay   = get_post_meta( $post->ID, '_gh_testimonial_stay', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="gh_testimonial_guest"><?php esc_html_e( 'Guest Name', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_testimonial_guest" name="gh_testimonial_guest" value="<?php echo esc_attr( (string) $guest ); ?>" class="regular-text"></td>
		</tr>
		<tr>
			<th><label for="gh_testimonial_origin"><?php esc_html_e( 'Origin / Context', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_testimonial_origin" name="gh_testimonial_origin" value="<?php echo esc_attr( (string) $origin ); ?>" class="regular-text" placeholder="e.g., Zurich · Fictional Demo Guest"></td>
		</tr>
		<tr>
			<th><label for="gh_testimonial_stay"><?php esc_html_e( 'Suite / Stay Type', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_testimonial_stay" name="gh_testimonial_stay" value="<?php echo esc_attr( (string) $stay ); ?>" class="regular-text"></td>
		</tr>
	</table>
	<?php
}

/**
 * Event Space Meta Box.
 */
function grandhaven_render_event_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'grandhaven_save_meta', 'grandhaven_meta_nonce' );
	$capacity = get_post_meta( $post->ID, '_gh_event_capacity', true );
	$area     = get_post_meta( $post->ID, '_gh_event_area', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="gh_event_capacity"><?php esc_html_e( 'Guest Capacity', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_event_capacity" name="gh_event_capacity" value="<?php echo esc_attr( (string) $capacity ); ?>" class="regular-text" placeholder="e.g., Up to 120 Guests Seated"></td>
		</tr>
		<tr>
			<th><label for="gh_event_area"><?php esc_html_e( 'Space Dimensions', 'grandhaven-hotel' ); ?></label></th>
			<td><input type="text" id="gh_event_area" name="gh_event_area" value="<?php echo esc_attr( (string) $area ); ?>" class="regular-text" placeholder="e.g., 240 m² + Private Terrace"></td>
		</tr>
	</table>
	<?php
}

/**
 * Booking Enquiry Meta Box (Admin inspection & status update).
 */
function grandhaven_render_enquiry_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'grandhaven_save_meta', 'grandhaven_meta_nonce' );

	$fields = array(
		'_gh_enquiry_checkin'  => __( 'Check-in Date', 'grandhaven-hotel' ),
		'_gh_enquiry_checkout' => __( 'Check-out Date', 'grandhaven-hotel' ),
		'_gh_enquiry_adults'   => __( 'Adults', 'grandhaven-hotel' ),
		'_gh_enquiry_children' => __( 'Children', 'grandhaven-hotel' ),
		'_gh_enquiry_room'     => __( 'Preferred Room / Suite', 'grandhaven-hotel' ),
		'_gh_enquiry_name'     => __( 'Guest Name', 'grandhaven-hotel' ),
		'_gh_enquiry_email'    => __( 'Email Address', 'grandhaven-hotel' ),
		'_gh_enquiry_phone'    => __( 'Phone Number', 'grandhaven-hotel' ),
		'_gh_enquiry_notes'    => __( 'Special Requests', 'grandhaven-hotel' ),
	);
	$status = get_post_meta( $post->ID, '_gh_enquiry_status', true ) ?: 'pending_review';
	?>
	<p><strong><?php esc_html_e( 'Note:', 'grandhaven-hotel' ); ?></strong> <?php esc_html_e( 'This record is a guest booking enquiry pending concierge review, not a confirmed reservation.', 'grandhaven-hotel' ); ?></p>
	<table class="form-table">
		<?php foreach ( $fields as $key => $label ) : ?>
			<tr>
				<th><?php echo esc_html( $label ); ?></th>
				<td><?php echo esc_html( (string) get_post_meta( $post->ID, $key, true ) ); ?></td>
			</tr>
		<?php endforeach; ?>
		<tr>
			<th><label for="gh_enquiry_status"><?php esc_html_e( 'Enquiry Status', 'grandhaven-hotel' ); ?></label></th>
			<td>
				<select id="gh_enquiry_status" name="gh_enquiry_status">
					<option value="pending_review" <?php selected( $status, 'pending_review' ); ?>><?php esc_html_e( 'Pending Concierge Review', 'grandhaven-hotel' ); ?></option>
					<option value="contacted" <?php selected( $status, 'contacted' ); ?>><?php esc_html_e( 'Guest Contacted', 'grandhaven-hotel' ); ?></option>
					<option value="archived" <?php selected( $status, 'archived' ); ?>><?php esc_html_e( 'Archived', 'grandhaven-hotel' ); ?></option>
				</select>
			</td>
		</tr>
	</table>
	<?php
}

/**
 * Save Meta Box Data with nonce, capability, and autosave checks.
 */
function grandhaven_save_meta_boxes( int $post_id ): void {
	if ( ! isset( $_POST['grandhaven_meta_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['grandhaven_meta_nonce'] ) ), 'grandhaven_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'gh_room_occupancy'     => '_gh_room_occupancy',
		'gh_room_bed'           => '_gh_room_bed',
		'gh_room_size'          => '_gh_room_size',
		'gh_room_view'          => '_gh_room_view',
		'gh_room_gallery'       => '_gh_room_gallery',
		'gh_exp_duration'       => '_gh_exp_duration',
		'gh_exp_season'         => '_gh_exp_season',
		'gh_dining_cuisine'     => '_gh_dining_cuisine',
		'gh_dining_hours'       => '_gh_dining_hours',
		'gh_dining_dress'       => '_gh_dining_dress',
		'gh_offer_badge'        => '_gh_offer_badge',
		'gh_offer_validity'     => '_gh_offer_validity',
		'gh_testimonial_guest'  => '_gh_testimonial_guest',
		'gh_testimonial_origin' => '_gh_testimonial_origin',
		'gh_testimonial_stay'   => '_gh_testimonial_stay',
		'gh_event_capacity'     => '_gh_event_capacity',
		'gh_event_area'         => '_gh_event_area',
		'gh_enquiry_status'     => '_gh_enquiry_status',
	);

	foreach ( $text_fields as $post_key => $meta_key ) {
		if ( isset( $_POST[ $post_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) );
		}
	}

	if ( isset( $_POST['gh_room_price'] ) ) {
		$price = absint( $_POST['gh_room_price'] );
		update_post_meta( $post_id, '_gh_room_price', $price > 0 ? (string) $price : '' );
	}

	if ( isset( $_POST['gh_room_amenities'] ) ) {
		update_post_meta( $post_id, '_gh_room_amenities', sanitize_textarea_field( wp_unslash( $_POST['gh_room_amenities'] ) ) );
	}

	if ( 'gh_room' === get_post_type( $post_id ) ) {
		$featured = isset( $_POST['gh_room_featured'] ) ? '1' : '0';
		update_post_meta( $post_id, '_gh_room_featured', $featured );
	}
}
add_action( 'save_post', 'grandhaven_save_meta_boxes' );
