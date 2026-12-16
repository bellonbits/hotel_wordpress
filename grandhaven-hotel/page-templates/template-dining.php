<?php
/**
 * Template Name: Dining & Restaurant
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'  => __( 'Gastronomy & Cellar', 'grandhaven-hotel' ),
		'title'    => get_the_title(),
		'subtitle' => __( 'Seasonal coastal cooking shaped by local fishermen, organic orchardists, and low-intervention winemakers.', 'grandhaven-hotel' ),
	)
);
?>

<main id="main-content" class="gh-section gh-section--tight-top">
	<div class="gh-container">
		<div class="gh-grid gh-grid--3">
			<?php
			$venues = new WP_Query(
				array(
					'post_type'      => 'gh_dining',
					'posts_per_page' => -1,
				)
			);
			while ( $venues->have_posts() ) :
				$venues->the_post();
				$cuisine = get_post_meta( get_the_ID(), '_gh_dining_cuisine', true );
				$hours   = get_post_meta( get_the_ID(), '_gh_dining_hours', true );
				$dress   = get_post_meta( get_the_ID(), '_gh_dining_dress', true );
				$img_url = grandhaven_get_image_url( get_the_ID(), 'grandhaven-card', 'dining-restaurant.png' );
				?>
				<article class="gh-room-card">
					<div class="gh-room-card__media">
						<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" decoding="async">
					</div>
					<div class="gh-room-card__body">
						<?php if ( $cuisine ) : ?>
							<p class="gh-eyebrow gh-eyebrow--small"><?php echo esc_html( (string) $cuisine ); ?></p>
						<?php endif; ?>
						<h2 class="gh-room-card__title"><?php the_title(); ?></h2>
						<p class="gh-room-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<div class="gh-room-card__meta">
							<?php if ( $hours ) : ?><span><?php echo esc_html( (string) $hours ); ?></span><?php endif; ?>
							<?php if ( $dress ) : ?><span><?php echo esc_html( (string) $dress ); ?></span><?php endif; ?>
						</div>
					</div>
				</article>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</main>

<?php get_footer(); ?>
