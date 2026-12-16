<?php
/**
 * Interior Page Header Template Part
 *
 * @package Grandhaven_Hotel
 *
 * @var array $args Optional args: eyebrow, title, subtitle.
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow  = $args['eyebrow'] ?? __( 'Grandhaven Hotel', 'grandhaven-hotel' );
$title    = $args['title'] ?? get_the_title();
$subtitle = $args['subtitle'] ?? '';
?>

<section class="gh-page-header">
	<div class="gh-container">
		<?php grandhaven_breadcrumbs(); ?>
		<p class="gh-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<h1 class="gh-page-header__title"><?php echo esc_html( $title ); ?></h1>
		<?php if ( '' !== $subtitle ) : ?>
			<p class="gh-page-header__subtitle"><?php echo esc_html( $subtitle ); ?></p>
		<?php endif; ?>
	</div>
</section>
