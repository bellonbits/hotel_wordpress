<?php
/**
 * Template Name: Events & Celebrations
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'  => __( 'Private Gatherings', 'grandhaven-hotel' ),
		'title'    => get_the_title(),
		'subtitle' => __( 'Intimate weddings, executive retreats, and milestone dinners framed by sea and stone.', 'grandhaven-hotel' ),
	)
);
$booking_url = grandhaven_get_page_url_by_template( 'page-templates/template-booking.php', '/booking-enquiry/' );
?>

<main id="main-content" class="gh-section gh-section--tight-top">
	<div class="gh-container">
		<div class="gh-grid gh-grid--3">
			<?php
			$events = new WP_Query(
				array(
					'post_type'      => 'gh_event',
					'posts_per_page' => -1,
				)
			);
			while ( $events->have_posts() ) :
				$events->the_post();
				$capacity = get_post_meta( get_the_ID(), '_gh_event_capacity', true );
				$area     = get_post_meta( get_the_ID(), '_gh_event_area', true );
				$img_url  = grandhaven_get_image_url( get_the_ID(), 'grandhaven-card', 'hero-hotel.png' );
				?>
				<article class="gh-room-card">
					<div class="gh-room-card__media">
						<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" decoding="async">
					</div>
					<div class="gh-room-card__body">
						<div class="gh-room-card__meta">
							<?php if ( $capacity ) : ?><span><?php echo esc_html( (string) $capacity ); ?></span><?php endif; ?>
							<?php if ( $area ) : ?><span><?php echo esc_html( (string) $area ); ?></span><?php endif; ?>
						</div>
						<h2 class="gh-room-card__title"><?php the_title(); ?></h2>
						<p class="gh-room-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<a href="<?php echo esc_url( $booking_url ); ?>" class="gh-link-arrow"><?php esc_html_e( 'Request Private Event Proposal', 'grandhaven-hotel' ); ?></a>
					</div>
				</article>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</main>

<?php get_footer(); ?>
