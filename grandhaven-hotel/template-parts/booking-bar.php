<?php
/**
 * Homepage Booking Enquiry Search Bar
 *
 * Validates dates & guest counts client-side and passes selections cleanly
 * to the Booking Enquiry page (never fabricates live availability).
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$booking_url = grandhaven_get_page_url_by_template( 'page-templates/template-booking.php', '/booking-enquiry/' );
$today       = gmdate( 'Y-m-d' );
$tomorrow    = gmdate( 'Y-m-d', strtotime( '+1 day' ) );
$rooms       = get_posts(
	array(
		'post_type'      => 'gh_room',
		'posts_per_page' => 20,
		'post_status'    => 'publish',
		'orderby'        => 'title',
		'order'          => 'ASC',
	)
);
?>

<section class="gh-booking-bar-wrap" id="booking-search" aria-label="<?php esc_attr_e( 'Stay Availability Enquiry', 'grandhaven-hotel' ); ?>">
	<div class="gh-container">
		<form class="gh-booking-bar" id="gh-quick-booking-form" action="<?php echo esc_url( $booking_url ); ?>" method="get" novalidate>
			<div class="gh-booking-bar__field">
				<label for="qb-checkin"><?php esc_html_e( 'Check-in', 'grandhaven-hotel' ); ?></label>
				<input type="date" id="qb-checkin" name="checkin" min="<?php echo esc_attr( $today ); ?>" value="<?php echo esc_attr( $today ); ?>" required>
			</div>

			<div class="gh-booking-bar__field">
				<label for="qb-checkout"><?php esc_html_e( 'Check-out', 'grandhaven-hotel' ); ?></label>
				<input type="date" id="qb-checkout" name="checkout" min="<?php echo esc_attr( $tomorrow ); ?>" value="<?php echo esc_attr( gmdate( 'Y-m-d', strtotime( '+3 days' ) ) ); ?>" required>
			</div>

			<div class="gh-booking-bar__field">
				<label for="qb-adults"><?php esc_html_e( 'Adults', 'grandhaven-hotel' ); ?></label>
				<select id="qb-adults" name="adults">
					<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
						<option value="<?php echo esc_attr( (string) $i ); ?>" <?php selected( $i, 2 ); ?>>
							<?php echo esc_html( sprintf( _n( '%d Adult', '%d Adults', $i, 'grandhaven-hotel' ), $i ) ); ?>
						</option>
					<?php endfor; ?>
				</select>
			</div>

			<div class="gh-booking-bar__field">
				<label for="qb-children"><?php esc_html_e( 'Children', 'grandhaven-hotel' ); ?></label>
				<select id="qb-children" name="children">
					<?php for ( $i = 0; $i <= 4; $i++ ) : ?>
						<option value="<?php echo esc_attr( (string) $i ); ?>">
							<?php echo esc_html( sprintf( _n( '%d Child', '%d Children', $i, 'grandhaven-hotel' ), $i ) ); ?>
						</option>
					<?php endfor; ?>
				</select>
			</div>

			<div class="gh-booking-bar__field gh-booking-bar__field--room">
				<label for="qb-room"><?php esc_html_e( 'Suite / Room', 'grandhaven-hotel' ); ?></label>
				<select id="qb-room" name="room">
					<option value=""><?php esc_html_e( 'Any Available Suite', 'grandhaven-hotel' ); ?></option>
					<?php foreach ( $rooms as $room ) : ?>
						<option value="<?php echo esc_attr( $room->post_title ); ?>">
							<?php echo esc_html( $room->post_title ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="gh-booking-bar__submit">
				<button type="submit" class="gh-btn gh-btn--primary gh-btn--full">
					<?php esc_html_e( 'Search Availability', 'grandhaven-hotel' ); ?>
				</button>
			</div>

			<p class="gh-booking-bar__error" id="qb-error" role="alert" aria-live="polite" hidden></p>
		</form>
	</div>
</section>
