<?php
/**
 * 404 Not Found Template
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'  => __( '404', 'grandhaven-hotel' ),
		'title'    => __( 'Page Not Found', 'grandhaven-hotel' ),
		'subtitle' => __( 'The page you are looking for may have moved or is no longer available.', 'grandhaven-hotel' ),
	)
);
?>

<main id="main-content" class="gh-section">
	<div class="gh-container gh-prose">
		<p class="gh-lead"><?php esc_html_e( 'Return to our sanctuary homepage, explore our suites, or search below.', 'grandhaven-hotel' ); ?></p>
		<div class="gh-mb-lg">
			<?php get_search_form(); ?>
		</div>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="gh-btn gh-btn--primary">
			<?php esc_html_e( 'Return Home', 'grandhaven-hotel' ); ?>
		</a>
	</div>
</main>

<?php get_footer(); ?>
