<?php
/**
 * Template Name: Booking Enquiry
 *
 * Complete validated booking enquiry form with WordPress nonce protection,
 * server-side sanitization, custom DB + CPT storage, and admin notification.
 * Explicitly clarifies that submitting an enquiry does not confirm a reservation.
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

$server_result = null;
if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) && isset( $_POST['gh_booking_submit'] ) ) {
	if ( isset( $_POST['gh_booking_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gh_booking_nonce'] ) ), 'grandhaven_booking_enquiry' ) ) {
		$server_result = grandhaven_process_booking_enquiry( $_POST );
	} else {
		$server_result = array(
			'success' => false,
			'message' => __( 'Security verification failed. Please refresh the page and try again.', 'grandhaven-hotel' ),
		);
	}
}

$today         = gmdate( 'Y-m-d' );
$pre_checkin   = sanitize_text_field( wp_unslash( (string) ( $_GET['checkin'] ?? $today ) ) );
$pre_checkout  = sanitize_text_field( wp_unslash( (string) ( $_GET['checkout'] ?? gmdate( 'Y-m-d', strtotime( '+3 days' ) ) ) ) );
$pre_adults    = absint( $_GET['adults'] ?? 2 ) ?: 2;
$pre_children  = absint( $_GET['children'] ?? 0 );
$pre_room      = sanitize_text_field( wp_unslash( (string) ( $_GET['room'] ?? '' ) ) );
$pre_offer     = sanitize_text_field( wp_unslash( (string) ( $_GET['offer'] ?? '' ) ) );

$rooms = get_posts(
	array(
		'post_type'      => 'gh_room',
		'posts_per_page' => 20,
		'post_status'    => 'publish',
		'orderby'        => 'title',
		'order'          => 'ASC',
	)
);

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'  => __( 'Reservations Concierge', 'grandhaven-hotel' ),
		'title'    => get_the_title(),
		'subtitle' => __( 'Share your preferred dates and suite selection. Our concierge will respond personally with availability and bespoke arrangements.', 'grandhaven-hotel' ),
	)
);
?>

<main id="main-content" class="gh-section gh-section--tight-top">
	<div class="gh-container gh-booking-layout">
		<div class="gh-booking-form-card">
			<?php if ( is_array( $server_result ) ) : ?>
				<div class="gh-alert <?php echo $server_result['success'] ? 'gh-alert--success' : 'gh-alert--error'; ?>" role="alert">
					<?php echo esc_html( $server_result['message'] ); ?>
				</div>
			<?php endif; ?>

			<div class="gh-alert" id="gh-booking-feedback" role="status" aria-live="polite" hidden></div>

			<form class="gh-form" id="gh-booking-enquiry-form" method="post" action="" novalidate>
				<?php wp_nonce_field( 'grandhaven_booking_enquiry', 'gh_booking_nonce' ); ?>

				<div class="gh-form__grid">
					<div class="gh-form__field">
						<label for="gh-checkin"><?php esc_html_e( 'Check-in Date *', 'grandhaven-hotel' ); ?></label>
						<input type="date" id="gh-checkin" name="checkin" min="<?php echo esc_attr( $today ); ?>" value="<?php echo esc_attr( $pre_checkin ); ?>" required>
					</div>

					<div class="gh-form__field">
						<label for="gh-checkout"><?php esc_html_e( 'Check-out Date *', 'grandhaven-hotel' ); ?></label>
						<input type="date" id="gh-checkout" name="checkout" min="<?php echo esc_attr( gmdate( 'Y-m-d', strtotime( '+1 day' ) ) ); ?>" value="<?php echo esc_attr( $pre_checkout ); ?>" required>
					</div>

					<div class="gh-form__field">
						<label for="gh-adults"><?php esc_html_e( 'Adults *', 'grandhaven-hotel' ); ?></label>
						<select id="gh-adults" name="adults" required>
							<?php for ( $i = 1; $i <= 8; $i++ ) : ?>
								<option value="<?php echo esc_attr( (string) $i ); ?>" <?php selected( $pre_adults, $i ); ?>>
									<?php echo esc_html( sprintf( _n( '%d Adult', '%d Adults', $i, 'grandhaven-hotel' ), $i ) ); ?>
								</option>
							<?php endfor; ?>
						</select>
					</div>

					<div class="gh-form__field">
						<label for="gh-children"><?php esc_html_e( 'Children', 'grandhaven-hotel' ); ?></label>
						<select id="gh-children" name="children">
							<?php for ( $i = 0; $i <= 6; $i++ ) : ?>
								<option value="<?php echo esc_attr( (string) $i ); ?>" <?php selected( $pre_children, $i ); ?>>
									<?php echo esc_html( sprintf( _n( '%d Child', '%d Children', $i, 'grandhaven-hotel' ), $i ) ); ?>
								</option>
							<?php endfor; ?>
						</select>
					</div>
				</div>

				<div class="gh-form__field">
					<label for="gh-room"><?php esc_html_e( 'Preferred Suite or Villa', 'grandhaven-hotel' ); ?></label>
					<select id="gh-room" name="room">
						<option value=""><?php esc_html_e( 'Any Available Suite', 'grandhaven-hotel' ); ?></option>
						<?php foreach ( $rooms as $room ) : ?>
							<option value="<?php echo esc_attr( $room->post_title ); ?>" <?php selected( $pre_room, $room->post_title ); ?>>
								<?php echo esc_html( $room->post_title ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="gh-form__grid">
					<div class="gh-form__field">
						<label for="gh-guest-name"><?php esc_html_e( 'Full Name *', 'grandhaven-hotel' ); ?></label>
						<input type="text" id="gh-guest-name" name="guest_name" autocomplete="name" required>
					</div>

					<div class="gh-form__field">
						<label for="gh-guest-email"><?php esc_html_e( 'Email Address *', 'grandhaven-hotel' ); ?></label>
						<input type="email" id="gh-guest-email" name="guest_email" autocomplete="email" required>
					</div>
				</div>

				<div class="gh-form__field">
					<label for="gh-guest-phone"><?php esc_html_e( 'Telephone (Optional)', 'grandhaven-hotel' ); ?></label>
					<input type="tel" id="gh-guest-phone" name="guest_phone" autocomplete="tel">
				</div>

				<div class="gh-form__field">
					<label for="gh-special-requests"><?php esc_html_e( 'Special Requests & Arrival Notes', 'grandhaven-hotel' ); ?></label>
					<textarea id="gh-special-requests" name="special_requests" rows="4" placeholder="<?php esc_attr_e( 'Airport transfers, dietary preferences, spa bookings, or special occasions…', 'grandhaven-hotel' ); ?>"><?php echo $pre_offer ? esc_textarea( sprintf( __( 'Enquiring regarding offer: %s', 'grandhaven-hotel' ), $pre_offer ) ) : ''; ?></textarea>
				</div>

				<p class="gh-form__disclaimer">
					<?php esc_html_e( 'Please note: Submitting this form registers a stay enquiry for personal review by our concierge team. It does not constitute a confirmed reservation or process payment.', 'grandhaven-hotel' ); ?>
				</p>

				<button type="submit" name="gh_booking_submit" value="1" class="gh-btn gh-btn--primary" id="gh-booking-submit-btn">
					<?php esc_html_e( 'Submit Booking Enquiry', 'grandhaven-hotel' ); ?>
				</button>
			</form>
		</div>

		<aside class="gh-room-specs-card">
			<h2 class="gh-room-specs-card__title"><?php esc_html_e( 'Concierge Assistance', 'grandhaven-hotel' ); ?></h2>
			<p><?php esc_html_e( 'Every stay at Grandhaven Hotel is tailored individually. Upon receiving your enquiry, our team verifies real-time suite availability and responds with a bespoke proposal.', 'grandhaven-hotel' ); ?></p>
			<dl class="gh-specs-dl">
				<div>
					<dt><?php esc_html_e( 'Check-in / Check-out', 'grandhaven-hotel' ); ?></dt>
					<dd><?php esc_html_e( '15:00 Arrival · 12:00 Departure', 'grandhaven-hotel' ); ?></dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'Direct Desk', 'grandhaven-hotel' ); ?></dt>
					<dd><?php echo esc_html( get_theme_mod( 'gh_contact_phone', '+30 22860 00000' ) ); ?></dd>
				</div>
			</dl>
		</aside>
	</div>
</main>

<?php get_footer(); ?>
