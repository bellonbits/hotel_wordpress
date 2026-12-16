<?php
/**
 * Individual Room Detail Template
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();

while ( have_posts() ) :
	the_post();
	$room_id     = get_the_ID();
	$occupancy   = get_post_meta( $room_id, '_gh_room_occupancy', true );
	$bed         = get_post_meta( $room_id, '_gh_room_bed', true );
	$size        = get_post_meta( $room_id, '_gh_room_size', true );
	$view        = get_post_meta( $room_id, '_gh_room_view', true );
	$price       = get_post_meta( $room_id, '_gh_room_price', true );
	$amenities   = get_post_meta( $room_id, '_gh_room_amenities', true );
	$gallery_ids = get_post_meta( $room_id, '_gh_room_gallery', true );
	$hero_url    = grandhaven_get_image_url( $room_id, 'grandhaven-hero', 'room-suite.png' );
	$booking_url = add_query_arg(
		'room',
		rawurlencode( get_the_title() ),
		grandhaven_get_page_url_by_template( 'page-templates/template-booking.php', '/booking-enquiry/' )
	);

	$terms     = get_the_terms( $room_id, 'gh_room_category' );
	$cat_label = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : __( 'Suite', 'grandhaven-hotel' );

	get_template_part(
		'template-parts/page-header',
		null,
		array(
			'eyebrow'  => $cat_label,
			'title'    => get_the_title(),
			'subtitle' => get_the_excerpt(),
		)
	);
	?>

	<main id="main-content">
		<section class="gh-section gh-section--tight-top">
			<div class="gh-container">
				<figure class="gh-room-hero">
					<img src="<?php echo esc_url( $hero_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" fetchpriority="high" decoding="async">
				</figure>

				<div class="gh-room-layout">
					<div class="gh-room-layout__main">
						<h2 class="gh-subsection-title"><?php esc_html_e( 'Suite Overview', 'grandhaven-hotel' ); ?></h2>
						<div class="gh-entry-content">
							<?php the_content(); ?>
						</div>

						<?php if ( ! empty( $amenities ) ) : ?>
							<h3 class="gh-subsection-title gh-mt-lg"><?php esc_html_e( 'In-Suite Amenities', 'grandhaven-hotel' ); ?></h3>
							<ul class="gh-amenities-list">
								<?php
								$lines = array_filter( array_map( 'trim', explode( "\n", (string) $amenities ) ) );
								foreach ( $lines as $item ) :
									?>
									<li><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<?php if ( ! empty( $gallery_ids ) ) : ?>
							<h3 class="gh-subsection-title gh-mt-lg"><?php esc_html_e( 'Suite Gallery', 'grandhaven-hotel' ); ?></h3>
							<div class="gh-grid gh-grid--2">
								<?php
								$ids = array_filter( array_map( 'absint', explode( ',', (string) $gallery_ids ) ) );
								foreach ( $ids as $att_id ) :
									$src = wp_get_attachment_image_url( $att_id, 'grandhaven-gallery' );
									if ( $src ) :
										?>
										<button
											type="button"
											class="gh-gallery-tile"
											data-lightbox-src="<?php echo esc_url( $src ); ?>"
											data-lightbox-caption="<?php echo esc_attr( get_the_title() ); ?>"
										>
											<img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" decoding="async">
										</button>
									<?php endif; ?>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

					<aside class="gh-room-specs-card">
						<h3 class="gh-room-specs-card__title"><?php esc_html_e( 'Specifications', 'grandhaven-hotel' ); ?></h3>
						<dl class="gh-specs-dl">
							<?php if ( $size ) : ?>
								<div><dt><?php esc_html_e( 'Dimensions', 'grandhaven-hotel' ); ?></dt><dd><?php echo esc_html( (string) $size ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $occupancy ) : ?>
								<div><dt><?php esc_html_e( 'Max Occupancy', 'grandhaven-hotel' ); ?></dt><dd><?php echo esc_html( (string) $occupancy ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $bed ) : ?>
								<div><dt><?php esc_html_e( 'Bedding', 'grandhaven-hotel' ); ?></dt><dd><?php echo esc_html( (string) $bed ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $view ) : ?>
								<div><dt><?php esc_html_e( 'Aspect & View', 'grandhaven-hotel' ); ?></dt><dd><?php echo esc_html( (string) $view ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $price ) : ?>
								<div><dt><?php esc_html_e( 'Indicative Rate', 'grandhaven-hotel' ); ?></dt><dd><?php echo esc_html( grandhaven_format_rate( (string) $price ) ); ?></dd></div>
							<?php endif; ?>
						</dl>

						<a href="<?php echo esc_url( $booking_url ); ?>" class="gh-btn gh-btn--primary gh-btn--full">
							<?php esc_html_e( 'Enquire for This Suite', 'grandhaven-hotel' ); ?>
						</a>
						<p class="gh-specs-note"><?php esc_html_e( 'Rates are indicative; final availability is confirmed personally by our concierge.', 'grandhaven-hotel' ); ?></p>
					</aside>
				</div>
			</div>
		</section>

		<!-- Related Rooms -->
		<section class="gh-section gh-section--tinted">
			<div class="gh-container">
				<div class="gh-section-head">
					<div>
						<p class="gh-eyebrow"><?php esc_html_e( 'Continue Exploring', 'grandhaven-hotel' ); ?></p>
						<h2 class="gh-section-title"><?php esc_html_e( 'Other Suites & Residences', 'grandhaven-hotel' ); ?></h2>
					</div>
				</div>
				<div class="gh-grid gh-grid--3">
					<?php
					$related = new WP_Query(
						array(
							'post_type'      => 'gh_room',
							'posts_per_page' => 3,
							'post__not_in'   => array( $room_id ),
						)
					);
					while ( $related->have_posts() ) :
						$related->the_post();
						get_template_part( 'template-parts/room-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	</main>

	<dialog class="gh-lightbox" id="gh-lightbox" aria-label="<?php esc_attr_e( 'Suite Gallery Preview', 'grandhaven-hotel' ); ?>">
		<button type="button" class="gh-lightbox__close" aria-label="<?php esc_attr_e( 'Close gallery preview', 'grandhaven-hotel' ); ?>">&times;</button>
		<figure class="gh-lightbox__figure">
			<img src="" alt="" id="gh-lightbox-img">
			<figcaption id="gh-lightbox-caption"></figcaption>
		</figure>
	</dialog>

<?php endwhile; get_footer(); ?>
