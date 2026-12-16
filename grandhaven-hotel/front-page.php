<?php
/**
 * Homepage Template (Front Page)
 *
 * Renders the complete Grandhaven Hotel editorial homepage with 12+ dynamic
 * WordPress-managed sections.
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();

$intro_eyebrow = get_theme_mod( 'gh_intro_eyebrow', 'The Sanctuary' );
$intro_heading = get_theme_mod( 'gh_intro_heading', 'A study in light, stone, and restorative stillness.' );
$intro_body    = get_theme_mod( 'gh_intro_body', 'Carved into a sun-warmed limestone headland above the bay, Grandhaven Hotel pairs timeless architectural restraint with deeply personal service. Every suite opens to private terraces, sea air, and unhurried days.' );

$rooms_url       = grandhaven_get_page_url_by_template( 'page-templates/template-rooms.php', '/rooms/' );
$experiences_url = grandhaven_get_page_url_by_template( 'page-templates/template-experiences.php', '/experiences/' );
$dining_url      = grandhaven_get_page_url_by_template( 'page-templates/template-dining.php', '/dining/' );
$gallery_url     = grandhaven_get_page_url_by_template( 'page-templates/template-gallery.php', '/gallery/' );
$offers_url      = grandhaven_get_page_url_by_template( 'page-templates/template-offers.php', '/special-offers/' );
$booking_url     = grandhaven_get_page_url_by_template( 'page-templates/template-booking.php', '/booking-enquiry/' );
$about_url       = grandhaven_get_page_url_by_template( 'page-templates/template-about.php', '/about/' );
?>

<main id="main-content">
	<?php get_template_part( 'template-parts/hero' ); ?>
	<?php get_template_part( 'template-parts/booking-bar' ); ?>

	<!-- 1. Hotel Introduction -->
	<section class="gh-section gh-intro" id="sanctuary-intro">
		<div class="gh-container gh-split">
			<div class="gh-split__content gh-reveal">
				<p class="gh-eyebrow"><?php echo esc_html( $intro_eyebrow ); ?></p>
				<h2 class="gh-section-title"><?php echo esc_html( $intro_heading ); ?></h2>
				<p class="gh-lead"><?php echo esc_html( $intro_body ); ?></p>
				<a href="<?php echo esc_url( $about_url ); ?>" class="gh-link-arrow">
					<?php esc_html_e( 'Discover Our Philosophy', 'grandhaven-hotel' ); ?>
				</a>
			</div>
			<div class="gh-split__media gh-reveal">
				<figure class="gh-editorial-frame">
					<img
						src="<?php echo esc_url( GRANDHAVEN_URI . '/assets/images/spa-wellness.png' ); ?>"
						alt="<?php esc_attr_e( 'Grandhaven Hotel limestone colonnade and tranquil water court', 'grandhaven-hotel' ); ?>"
						loading="lazy"
						decoding="async"
					>
				</figure>
			</div>
		</div>
	</section>

	<!-- 2. Featured Rooms & Suites -->
	<section class="gh-section gh-section--tinted" id="featured-rooms">
		<div class="gh-container">
			<div class="gh-section-head gh-reveal">
				<div>
					<p class="gh-eyebrow"><?php esc_html_e( 'Accommodations', 'grandhaven-hotel' ); ?></p>
					<h2 class="gh-section-title"><?php esc_html_e( 'Rooms, Suites & Residences', 'grandhaven-hotel' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( $rooms_url ); ?>" class="gh-link-arrow">
					<?php esc_html_e( 'Explore All Suites', 'grandhaven-hotel' ); ?>
				</a>
			</div>

			<div class="gh-grid gh-grid--3">
				<?php
				$featured_rooms = new WP_Query(
					array(
						'post_type'      => 'gh_room',
						'posts_per_page' => 3,
						'meta_key'       => '_gh_room_featured',
						'meta_value'     => '1',
					)
				);
				if ( ! $featured_rooms->have_posts() ) {
					$featured_rooms = new WP_Query(
						array(
							'post_type'      => 'gh_room',
							'posts_per_page' => 3,
						)
					);
				}
				while ( $featured_rooms->have_posts() ) :
					$featured_rooms->the_post();
					get_template_part( 'template-parts/room-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>

	<!-- 3. Signature Experiences -->
	<section class="gh-section" id="experiences">
		<div class="gh-container">
			<div class="gh-section-head gh-reveal">
				<div>
					<p class="gh-eyebrow"><?php esc_html_e( 'Curated Moments', 'grandhaven-hotel' ); ?></p>
					<h2 class="gh-section-title"><?php esc_html_e( 'Signature Experiences', 'grandhaven-hotel' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( $experiences_url ); ?>" class="gh-link-arrow">
					<?php esc_html_e( 'All Experiences', 'grandhaven-hotel' ); ?>
				</a>
			</div>

			<div class="gh-grid gh-grid--4">
				<?php
				$experiences = new WP_Query(
					array(
						'post_type'      => 'gh_experience',
						'posts_per_page' => 4,
					)
				);
				while ( $experiences->have_posts() ) :
					$experiences->the_post();
					$duration = get_post_meta( get_the_ID(), '_gh_exp_duration', true );
					$img_url  = grandhaven_get_image_url( get_the_ID(), 'grandhaven-portrait', 'hero-hotel.png' );
					?>
					<article class="gh-editorial-card gh-reveal">
						<div class="gh-editorial-card__media">
							<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" decoding="async">
						</div>
						<?php if ( $duration ) : ?>
							<p class="gh-eyebrow gh-eyebrow--small"><?php echo esc_html( $duration ); ?></p>
						<?php endif; ?>
						<h3 class="gh-editorial-card__title"><?php the_title(); ?></h3>
						<p class="gh-editorial-card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
					</article>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</div>
	</section>

	<!-- 4. Dining & Restaurant -->
	<section class="gh-section gh-section--dark" id="dining">
		<div class="gh-container">
			<div class="gh-split gh-split--reverse">
				<div class="gh-split__media gh-reveal">
					<figure class="gh-editorial-frame">
						<img
							src="<?php echo esc_url( GRANDHAVEN_URI . '/assets/images/dining-restaurant.png' ); ?>"
							alt="<?php esc_attr_e( 'L’Orangerie candlelit dining room at Grandhaven Hotel', 'grandhaven-hotel' ); ?>"
							loading="lazy"
							decoding="async"
						>
					</figure>
				</div>
				<div class="gh-split__content gh-reveal">
					<p class="gh-eyebrow gh-eyebrow--gold"><?php esc_html_e( 'Culinary Craft', 'grandhaven-hotel' ); ?></p>
					<h2 class="gh-section-title"><?php esc_html_e( 'Dining & Coastal Cellar', 'grandhaven-hotel' ); ?></h2>
					<p class="gh-lead"><?php esc_html_e( 'Rooted in coastal harvests, line-caught seafood, and low-intervention vintages, our kitchens honour the rhythm of the surrounding sea.', 'grandhaven-hotel' ); ?></p>

					<ul class="gh-dining-list">
						<?php
						$dining = new WP_Query(
							array(
								'post_type'      => 'gh_dining',
								'posts_per_page' => 3,
							)
						);
						while ( $dining->have_posts() ) :
							$dining->the_post();
							$hours = get_post_meta( get_the_ID(), '_gh_dining_hours', true );
							?>
							<li class="gh-dining-list__item">
								<strong><?php the_title(); ?></strong>
								<?php if ( $hours ) : ?>
									<span><?php echo esc_html( $hours ); ?></span>
								<?php endif; ?>
							</li>
						<?php endwhile; wp_reset_postdata(); ?>
					</ul>

					<a href="<?php echo esc_url( $dining_url ); ?>" class="gh-btn gh-btn--gold">
						<?php esc_html_e( 'Explore Dining Venues', 'grandhaven-hotel' ); ?>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- 5. Hotel Amenities -->
	<section class="gh-section" id="amenities">
		<div class="gh-container">
			<div class="gh-section-head gh-section-head--center gh-reveal">
				<p class="gh-eyebrow"><?php esc_html_e( 'The House', 'grandhaven-hotel' ); ?></p>
				<h2 class="gh-section-title"><?php esc_html_e( 'Thoughtful Sanctuary Amenities', 'grandhaven-hotel' ); ?></h2>
			</div>

			<div class="gh-amenities-grid gh-reveal">
				<div class="gh-amenity-item">
					<span class="gh-amenity-item__num">01</span>
					<h3><?php esc_html_e( 'Vaulted Thermal Spa', 'grandhaven-hotel' ); ?></h3>
					<p><?php esc_html_e( 'Heated mineral pool, cedar hammam, and private botanical treatment suites.', 'grandhaven-hotel' ); ?></p>
				</div>
				<div class="gh-amenity-item">
					<span class="gh-amenity-item__num">02</span>
					<h3><?php esc_html_e( 'Infinity Reflection Pool', 'grandhaven-hotel' ); ?></h3>
					<p><?php esc_html_e( 'Saltwater horizon pool framed by travertine daybeds and shaded cabanas.', 'grandhaven-hotel' ); ?></p>
				</div>
				<div class="gh-amenity-item">
					<span class="gh-amenity-item__num">03</span>
					<h3><?php esc_html_e( 'Private Sea Jetty', 'grandhaven-hotel' ); ?></h3>
					<p><?php esc_html_e( 'Direct cove swimming access and departures for private coastal yacht charters.', 'grandhaven-hotel' ); ?></p>
				</div>
				<div class="gh-amenity-item">
					<span class="gh-amenity-item__num">04</span>
					<h3><?php esc_html_e( '24-Hour Concierge', 'grandhaven-hotel' ); ?></h3>
					<p><?php esc_html_e( 'Bespoke itineraries, private transfers, and unhurried personal attention.', 'grandhaven-hotel' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<!-- 6. Architectural & Property Gallery -->
	<section class="gh-section gh-section--tinted" id="gallery">
		<div class="gh-container">
			<div class="gh-section-head gh-reveal">
				<div>
					<p class="gh-eyebrow"><?php esc_html_e( 'Visual Essay', 'grandhaven-hotel' ); ?></p>
					<h2 class="gh-section-title"><?php esc_html_e( 'Architecture & Atmosphere', 'grandhaven-hotel' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( $gallery_url ); ?>" class="gh-link-arrow">
					<?php esc_html_e( 'View Full Gallery', 'grandhaven-hotel' ); ?>
				</a>
			</div>

			<div class="gh-gallery-mosaic gh-reveal">
				<?php
				$gallery_items = array(
					array( 'hero-hotel.png', __( 'Dusk limestone facade and infinity reflection pool', 'grandhaven-hotel' ) ),
					array( 'room-suite.png', __( 'Penthouse suite bedroom with sea-facing windows', 'grandhaven-hotel' ) ),
					array( 'dining-restaurant.png', __( 'Candlelit evening service at L’Orangerie', 'grandhaven-hotel' ) ),
					array( 'spa-wellness.png', __( 'Clerestory-lit indoor thermal spa pool', 'grandhaven-hotel' ) ),
				);
				foreach ( $gallery_items as $index => list( $file, $caption ) ) :
					$src = GRANDHAVEN_URI . '/assets/images/' . $file;
					?>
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
	</section>

	<!-- 7. Guest Testimonials (Fictional Demo Content) -->
	<section class="gh-section" id="testimonials">
		<div class="gh-container">
			<div class="gh-section-head gh-section-head--center gh-reveal">
				<p class="gh-eyebrow"><?php esc_html_e( 'Guest Impressions · Fictional Demo Content', 'grandhaven-hotel' ); ?></p>
				<h2 class="gh-section-title"><?php esc_html_e( 'Reflections on Stillness', 'grandhaven-hotel' ); ?></h2>
			</div>

			<div class="gh-grid gh-grid--2">
				<?php
				$testimonials = new WP_Query(
					array(
						'post_type'      => 'gh_testimonial',
						'posts_per_page' => 4,
					)
				);
				while ( $testimonials->have_posts() ) :
					$testimonials->the_post();
					$guest  = get_post_meta( get_the_ID(), '_gh_testimonial_guest', true );
					$origin = get_post_meta( get_the_ID(), '_gh_testimonial_origin', true );
					?>
					<blockquote class="gh-testimonial gh-reveal">
						<p class="gh-testimonial__quote">“<?php echo esc_html( wp_strip_all_tags( get_the_content() ) ); ?>”</p>
						<footer class="gh-testimonial__author">
							<strong><?php echo esc_html( (string) $guest ); ?></strong>
							<span><?php echo esc_html( (string) $origin ); ?></span>
						</footer>
					</blockquote>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</div>
	</section>

	<!-- 8. Special Offers -->
	<section class="gh-section gh-section--tinted" id="offers">
		<div class="gh-container">
			<div class="gh-section-head gh-reveal">
				<div>
					<p class="gh-eyebrow"><?php esc_html_e( 'Seasonal Privileges', 'grandhaven-hotel' ); ?></p>
					<h2 class="gh-section-title"><?php esc_html_e( 'Curated Stay Offers', 'grandhaven-hotel' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( $offers_url ); ?>" class="gh-link-arrow">
					<?php esc_html_e( 'All Special Offers', 'grandhaven-hotel' ); ?>
				</a>
			</div>

			<div class="gh-grid gh-grid--3">
				<?php
				$offers = new WP_Query(
					array(
						'post_type'      => 'gh_offer',
						'posts_per_page' => 3,
					)
				);
				while ( $offers->have_posts() ) :
					$offers->the_post();
					$badge    = get_post_meta( get_the_ID(), '_gh_offer_badge', true );
					$validity = get_post_meta( get_the_ID(), '_gh_offer_validity', true );
					$img_url  = grandhaven_get_image_url( get_the_ID(), 'grandhaven-card', 'room-suite.png' );
					?>
					<article class="gh-offer-card gh-reveal">
						<div class="gh-offer-card__media">
							<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" decoding="async">
						</div>
						<div class="gh-offer-card__body">
							<?php if ( $badge ) : ?>
								<span class="gh-eyebrow gh-eyebrow--small"><?php echo esc_html( $badge ); ?></span>
							<?php endif; ?>
							<h3><?php the_title(); ?></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
							<?php if ( $validity ) : ?>
								<p class="gh-offer-card__validity"><?php echo esc_html( $validity ); ?></p>
							<?php endif; ?>
							<a href="<?php echo esc_url( add_query_arg( 'offer', rawurlencode( get_the_title() ), $booking_url ) ); ?>" class="gh-link-arrow">
								<?php esc_html_e( 'Enquire About Offer', 'grandhaven-hotel' ); ?>
							</a>
						</div>
					</article>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</div>
	</section>

	<!-- 9. Location & Surroundings -->
	<section class="gh-section" id="location">
		<div class="gh-container gh-split">
			<div class="gh-split__content gh-reveal">
				<p class="gh-eyebrow"><?php esc_html_e( 'Location & Arrival', 'grandhaven-hotel' ); ?></p>
				<h2 class="gh-section-title"><?php esc_html_e( 'Set Above Grandhaven Bay', 'grandhaven-hotel' ); ?></h2>
				<p class="gh-lead"><?php esc_html_e( 'Twenty minutes by private coastal transfer from the regional airfield, yet worlds removed from the pace of the harbour.', 'grandhaven-hotel' ); ?></p>
				<dl class="gh-location-specs">
					<div>
						<dt><?php esc_html_e( 'Address', 'grandhaven-hotel' ); ?></dt>
						<dd><?php echo esc_html( get_theme_mod( 'gh_contact_address', '14 Coastal Promenade, Grandhaven Bay' ) ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'Private Transfers', 'grandhaven-hotel' ); ?></dt>
						<dd><?php esc_html_e( 'Chauffeur sedan or Riva boat arrival arranged upon request', 'grandhaven-hotel' ); ?></dd>
					</div>
				</dl>
			</div>
			<div class="gh-split__media gh-reveal">
				<figure class="gh-editorial-frame">
					<img
						src="<?php echo esc_url( GRANDHAVEN_URI . '/assets/images/hero-hotel.png' ); ?>"
						alt="<?php esc_attr_e( 'Grandhaven Hotel headland view at dusk', 'grandhaven-hotel' ); ?>"
						loading="lazy"
						decoding="async"
					>
				</figure>
			</div>
		</div>
	</section>

	<!-- 10. Newsletter Subscription -->
	<section class="gh-section gh-section--tinted gh-newsletter" id="newsletter">
		<div class="gh-container gh-newsletter__inner gh-reveal">
			<p class="gh-eyebrow"><?php esc_html_e( 'The Grandhaven Journal', 'grandhaven-hotel' ); ?></p>
			<h2 class="gh-section-title"><?php esc_html_e( 'Seasonal Letters & Private Invitations', 'grandhaven-hotel' ); ?></h2>
			<p class="gh-lead"><?php esc_html_e( 'Receive quiet dispatches on seasonal menus, architectural residencies, and early-season privileges.', 'grandhaven-hotel' ); ?></p>
			<form class="gh-newsletter__form" id="gh-newsletter-form" novalidate>
				<label for="gh-newsletter-email" class="screen-reader-text"><?php esc_html_e( 'Email address', 'grandhaven-hotel' ); ?></label>
				<input type="email" id="gh-newsletter-email" name="email" placeholder="<?php esc_attr_e( 'Your email address', 'grandhaven-hotel' ); ?>" required>
				<button type="submit" class="gh-btn gh-btn--primary"><?php esc_html_e( 'Subscribe', 'grandhaven-hotel' ); ?></button>
			</form>
			<p class="gh-form-feedback" id="gh-newsletter-feedback" role="status" aria-live="polite" hidden></p>
		</div>
	</section>

	<!-- 11. Final Booking CTA -->
	<section class="gh-section gh-final-cta">
		<div class="gh-container gh-final-cta__inner gh-reveal">
			<p class="gh-eyebrow"><?php esc_html_e( 'Reservations & Concierge', 'grandhaven-hotel' ); ?></p>
			<h2 class="gh-section-title"><?php esc_html_e( 'Begin Your Stay at Grandhaven', 'grandhaven-hotel' ); ?></h2>
			<p class="gh-lead"><?php esc_html_e( 'Submit a personal booking enquiry and our concierge team will respond with tailored suite availability.', 'grandhaven-hotel' ); ?></p>
			<a href="<?php echo esc_url( $booking_url ); ?>" class="gh-btn gh-btn--gold">
				<?php esc_html_e( 'Request Stay Availability', 'grandhaven-hotel' ); ?>
			</a>
		</div>
	</section>
</main>

<!-- Accessible Lightbox Dialog -->
<dialog class="gh-lightbox" id="gh-lightbox" aria-label="<?php esc_attr_e( 'Image Gallery Preview', 'grandhaven-hotel' ); ?>">
	<button type="button" class="gh-lightbox__close" aria-label="<?php esc_attr_e( 'Close gallery preview', 'grandhaven-hotel' ); ?>">&times;</button>
	<figure class="gh-lightbox__figure">
		<img src="" alt="" id="gh-lightbox-img">
		<figcaption id="gh-lightbox-caption"></figcaption>
	</figure>
</dialog>

<?php get_footer(); ?>
