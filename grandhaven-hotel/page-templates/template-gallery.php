<?php
/**
 * Template Name: Gallery
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'  => __( 'Visual Essay', 'grandhaven-hotel' ),
		'title'    => get_the_title(),
		'subtitle' => __( 'Architectural studies, coastal light, and quiet interiors across Grandhaven Hotel.', 'grandhaven-hotel' ),
	)
);

$gallery_items = array(
	array( 'hero-hotel.png', __( 'Dusk limestone facade and infinity reflection pool', 'grandhaven-hotel' ) ),
	array( 'room-suite.png', __( 'The Limestone Sea Suite bedroom at morning light', 'grandhaven-hotel' ) ),
	array( 'dining-restaurant.png', __( 'Candlelit evening service at L’Orangerie', 'grandhaven-hotel' ) ),
	array( 'spa-wellness.png', __( 'Vaulted limestone thermal spa and indoor pool', 'grandhaven-hotel' ) ),
);
?>

<main id="main-content" class="gh-section gh-section--tight-top">
	<div class="gh-container">
		<div class="gh-gallery-mosaic">
			<?php foreach ( $gallery_items as $index => list( $file, $caption ) ) : ?>
				<?php $src = GRANDHAVEN_URI . '/assets/images/' . $file; ?>
				<button
					type="button"
					class="gh-gallery-tile<?php echo 0 === $index ? ' gh-gallery-tile--wide' : ''; ?>"
					data-lightbox-src="<?php echo esc_url( $src ); ?>"
					data-lightbox-caption="<?php echo esc_attr( $caption ); ?>"
				>
					<img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $caption ); ?>" loading="lazy" decoding="async">
					<span class="gh-gallery-tile__caption"><?php echo esc_html( $caption ); ?></span>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</main>

<dialog class="gh-lightbox" id="gh-lightbox" aria-label="<?php esc_attr_e( 'Image Gallery Preview', 'grandhaven-hotel' ); ?>">
	<button type="button" class="gh-lightbox__close" aria-label="<?php esc_attr_e( 'Close gallery preview', 'grandhaven-hotel' ); ?>">&times;</button>
	<figure class="gh-lightbox__figure">
		<img src="" alt="" id="gh-lightbox-img">
		<figcaption id="gh-lightbox-caption"></figcaption>
	</figure>
</dialog>

<?php get_footer(); ?>
