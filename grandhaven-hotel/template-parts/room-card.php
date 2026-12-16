<?php
/**
 * Reusable Room Card Template Part
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$room_id   = get_the_ID();
$size      = get_post_meta( $room_id, '_gh_room_size', true );
$occupancy = get_post_meta( $room_id, '_gh_room_occupancy', true );
$view      = get_post_meta( $room_id, '_gh_room_view', true );
$price     = get_post_meta( $room_id, '_gh_room_price', true );
$terms     = get_the_terms( $room_id, 'gh_room_category' );
$cat_slugs = ! is_wp_error( $terms ) && is_array( $terms ) ? wp_list_pluck( $terms, 'slug' ) : array();
$cat_names = ! is_wp_error( $terms ) && is_array( $terms ) ? wp_list_pluck( $terms, 'name' ) : array();
$img_url   = grandhaven_get_image_url( $room_id, 'grandhaven-card', 'room-suite.png' );
?>

<article class="gh-room-card gh-reveal" data-categories="<?php echo esc_attr( implode( ' ', $cat_slugs ) ); ?>">
	<a href="<?php the_permalink(); ?>" class="gh-room-card__media">
		<img
			src="<?php echo esc_url( $img_url ); ?>"
			alt="<?php echo esc_attr( get_the_title() ); ?>"
			loading="lazy"
			decoding="async"
		>
		<?php if ( ! empty( $cat_names ) ) : ?>
			<span class="gh-room-card__tag"><?php echo esc_html( $cat_names[0] ); ?></span>
		<?php endif; ?>
	</a>

	<div class="gh-room-card__body">
		<div class="gh-room-card__meta">
			<?php if ( $size ) : ?>
				<span><?php echo esc_html( $size ); ?></span>
			<?php endif; ?>
			<?php if ( $occupancy ) : ?>
				<span><?php echo esc_html( $occupancy ); ?></span>
			<?php endif; ?>
			<?php if ( $view ) : ?>
				<span><?php echo esc_html( $view ); ?></span>
			<?php endif; ?>
		</div>

		<h3 class="gh-room-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<p class="gh-room-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>

		<div class="gh-room-card__footer">
			<?php if ( $price ) : ?>
				<span class="gh-room-card__rate"><?php echo esc_html( grandhaven_format_rate( (string) $price ) ); ?></span>
			<?php endif; ?>
			<a href="<?php the_permalink(); ?>" class="gh-link-arrow">
				<?php esc_html_e( 'View Suite', 'grandhaven-hotel' ); ?>
			</a>
		</div>
	</div>
</article>
