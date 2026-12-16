<?php
/**
 * Grandhaven Hotel Theme Functions & Definitions
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GRANDHAVEN_VERSION', '1.0.0' );
define( 'GRANDHAVEN_DIR', get_template_directory() );
define( 'GRANDHAVEN_URI', get_template_directory_uri() );

$grandhaven_includes = array(
	'/inc/template-tags.php',
	'/inc/theme-setup.php',
	'/inc/custom-post-types.php',
	'/inc/meta-boxes.php',
	'/inc/booking-handler.php',
	'/inc/customizer.php',
	'/inc/breadcrumbs.php',
	'/inc/block-patterns.php',
	'/inc/demo-content.php',
);

foreach ( $grandhaven_includes as $file ) {
	$filepath = GRANDHAVEN_DIR . $file;
	if ( file_exists( $filepath ) ) {
		require_once $filepath;
	}
}
