<?php
/**
 * Homepage Full-Screen Hero Section
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow   = get_theme_mod( 'gh_hero_eyebrow', 'Grandhaven Coast · Sanctuary of Calm' );
$headline  = get_theme_mod( 'gh_hero_headline', 'Where Architecture Meets the Quiet Sea' );
$intro     = get_theme_mod( 'gh_hero_intro', 'An intimate coastal sanctuary of forty-two suites, limestone courtyards, and unhurried Mediterranean hospitality.' );
$cta_text  = get_theme_mod( 'gh_hero_cta_text', 'Book Your Stay' );
$hero_img  = get_theme_mod( 'gh_hero_image', '' ) ?: GRANDHAVEN_URI . '/assets/images/hero-hotel.png';
$video_url = get_theme_mod( 'gh_hero_video', '' );
$book_url  = grandhaven_get_page_url_by_template( 'page-templates/template-booking.php', '/booking-enquiry/' );
?>

<section class="gh-hero" aria-label="<?php esc_attr_e( 'Grandhaven Hotel Hero', 'grandhaven-hotel' ); ?>">
	<div class="gh-hero__media">
		<?php if ( ! empty( $video_url ) ) : ?>
			<video class="gh-hero__video" autoplay muted loop playsinline poster="<?php echo esc_url( $hero_img ); ?>">
				<source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4">
			</video>
		<?php endif; ?>
		<img
			src="<?php echo esc_url( $hero_img ); ?>"
			alt="<?php echo esc_attr( $headline ); ?>"
			class="gh-hero__image"
			fetchpriority="high"
			decoding="async"
		>
		<div class="gh-hero__scrim" aria-hidden="true"></div>
	</div>

	<div class="gh-container gh-hero__content">
		<p class="gh-eyebrow gh-eyebrow--light"><?php echo esc_html( $eyebrow ); ?></p>
		<h1 class="gh-hero__title"><?php echo esc_html( $headline ); ?></h1>
		<p class="gh-hero__intro"><?php echo esc_html( $intro ); ?></p>
		<div class="gh-hero__actions">
			<a href="<?php echo esc_url( $book_url ); ?>" class="gh-btn gh-btn--gold">
				<?php echo esc_html( $cta_text ); ?>
			</a>
			<a href="#sanctuary-intro" class="gh-btn gh-btn--ghost-light">
				<?php esc_html_e( 'Explore the Sanctuary', 'grandhaven-hotel' ); ?>
			</a>
		</div>
	</div>

	<a href="#booking-search" class="gh-hero__scroll" aria-label="<?php esc_attr_e( 'Scroll to booking search', 'grandhaven-hotel' ); ?>">
		<span class="gh-hero__scroll-label"><?php esc_html_e( 'Scroll', 'grandhaven-hotel' ); ?></span>
		<span class="gh-hero__scroll-line" aria-hidden="true"></span>
	</a>
</section>
