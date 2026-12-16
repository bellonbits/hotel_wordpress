<?php
/**
 * Template Name: Experiences
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'  => __( 'Curated Discovery', 'grandhaven-hotel' ),
		'title'    => get_the_title(),
		'subtitle' => __( 'Private yacht charters, coastal foraging, and restorative cultural encounters arranged by our concierge.', 'grandhaven-hotel' ),
	)
);
$booking_url = grandhaven_get_page_url_by_template( 'page-templates/template-booking.php', '/booking-enquiry/' );
?>

<main id="main-content" class="gh-section gh-section--tight-top">
	<div class="gh-container">
		<div class="gh-grid gh-grid--2">
			<?php
			$experiences = new WP_Query(
				array(
					'post_type'      => 'gh_experience',
					'posts_per_page' => -1,
				)
			);
			while ( $experiences->have_posts() ) :
				$experiences->the_post();
				$duration = get_post_meta( get_the_ID(), '_gh_exp_duration', true );
				$season   = get_post_meta( get_the_ID(), '_gh_exp_season', true );
				$img_url  = grandhaven_get_image_url( get_the_ID(), 'grandhaven-gallery', 'hero-hotel.png' );
				?>
				<article class="gh-room-card">
					<div class="gh-room-card__media">
						<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" decoding="async">
					</div>
					<div class="gh-room-card__body">
						<div class="gh-room-card__meta">
							<?php if ( $duration ) : ?><span><?php echo esc_html( (string) $duration ); ?></span><?php endif; ?>
							<?php if ( $season ) : ?><span><?php echo esc_html( (string) $season ); ?></span><?php endif; ?>
						</div>
						<h2 class="gh-room-card__title"><?php the_title(); ?></h2>
						<p class="gh-room-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<a href="<?php echo esc_url( $booking_url ); ?>" class="gh-link-arrow"><?php esc_html_e( 'Arrange with Concierge', 'grandhaven-hotel' ); ?></a>
					</div>
				</article>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</main>

<?php get_footer(); ?>
