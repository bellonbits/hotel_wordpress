<?php
/**
 * Template Name: Special Offers
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'  => __( 'Seasonal Privileges', 'grandhaven-hotel' ),
		'title'    => get_the_title(),
		'subtitle' => __( 'Thoughtfully composed stays including extended-night privileges, wellness retreats, and culinary pairings.', 'grandhaven-hotel' ),
	)
);
$booking_url = grandhaven_get_page_url_by_template( 'page-templates/template-booking.php', '/booking-enquiry/' );
?>

<main id="main-content" class="gh-section gh-section--tight-top">
	<div class="gh-container">
		<div class="gh-grid gh-grid--3">
			<?php
			$offers = new WP_Query(
				array(
					'post_type'      => 'gh_offer',
					'posts_per_page' => -1,
				)
			);
			while ( $offers->have_posts() ) :
				$offers->the_post();
				$badge    = get_post_meta( get_the_ID(), '_gh_offer_badge', true );
				$validity = get_post_meta( get_the_ID(), '_gh_offer_validity', true );
				$img_url  = grandhaven_get_image_url( get_the_ID(), 'grandhaven-card', 'room-suite.png' );
				?>
				<article class="gh-offer-card">
					<div class="gh-offer-card__media">
						<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" decoding="async">
					</div>
					<div class="gh-offer-card__body">
						<?php if ( $badge ) : ?><span class="gh-eyebrow gh-eyebrow--small"><?php echo esc_html( (string) $badge ); ?></span><?php endif; ?>
						<h2><?php the_title(); ?></h2>
						<p><?php echo esc_html( get_the_excerpt() ); ?></p>
						<?php if ( $validity ) : ?><p class="gh-offer-card__validity"><?php echo esc_html( (string) $validity ); ?></p><?php endif; ?>
						<a href="<?php echo esc_url( add_query_arg( 'offer', rawurlencode( get_the_title() ), $booking_url ) ); ?>" class="gh-link-arrow">
							<?php esc_html_e( 'Enquire About Offer', 'grandhaven-hotel' ); ?>
						</a>
					</div>
				</article>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</main>

<?php get_footer(); ?>
