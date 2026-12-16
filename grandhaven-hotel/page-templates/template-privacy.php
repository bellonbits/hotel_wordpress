<?php
/**
 * Template Name: Privacy Policy
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow' => __( 'Legal & Data Stewardship', 'grandhaven-hotel' ),
		'title'   => get_the_title(),
	)
);
?>

<main id="main-content" class="gh-section gh-section--tight-top">
	<div class="gh-container gh-prose">
		<div class="gh-entry-content">
			<?php if ( have_posts() && '' !== trim( get_the_content() ) ) : ?>
				<?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
			<?php else : ?>
				<h2><?php esc_html_e( 'Guest Enquiry Data', 'grandhaven-hotel' ); ?></h2>
				<p><?php esc_html_e( 'Information submitted through the Grandhaven Hotel booking enquiry form (including your name, contact details, preferred dates, and special requests) is stored solely to evaluate suite availability and respond to your stay request.', 'grandhaven-hotel' ); ?></p>
				<h2><?php esc_html_e( 'Newsletter Dispatches', 'grandhaven-hotel' ); ?></h2>
				<p><?php esc_html_e( 'Email addresses provided to The Grandhaven Journal are used exclusively for seasonal hotel announcements and may be withdrawn at any time upon request to our concierge.', 'grandhaven-hotel' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php get_footer(); ?>
