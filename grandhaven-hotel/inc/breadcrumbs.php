<?php
/**
 * Accessible Breadcrumbs Navigation
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render accessible breadcrumb trail.
 */
function grandhaven_breadcrumbs(): void {
	if ( is_front_page() ) {
		return;
	}

	$separator = '<span class="gh-breadcrumbs__sep" aria-hidden="true">/</span>';
	echo '<nav class="gh-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'grandhaven-hotel' ) . '">';
	echo '<ol class="gh-breadcrumbs__list">';
	echo '<li class="gh-breadcrumbs__item"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'grandhaven-hotel' ) . '</a></li>';

	if ( is_post_type_archive( 'gh_room' ) ) {
		echo '<li class="gh-breadcrumbs__item" aria-current="page">' . $separator . '<span>' . esc_html__( 'Rooms & Suites', 'grandhaven-hotel' ) . '</span></li>';
	} elseif ( is_singular( 'gh_room' ) ) {
		$archive_link = get_post_type_archive_link( 'gh_room' ) ?: grandhaven_get_page_url_by_template( 'page-templates/template-rooms.php', '/rooms/' );
		echo '<li class="gh-breadcrumbs__item">' . $separator . '<a href="' . esc_url( $archive_link ) . '">' . esc_html__( 'Rooms & Suites', 'grandhaven-hotel' ) . '</a></li>';
		echo '<li class="gh-breadcrumbs__item" aria-current="page">' . $separator . '<span>' . esc_html( get_the_title() ) . '</span></li>';
	} elseif ( is_tax( 'gh_room_category' ) ) {
		$archive_link = get_post_type_archive_link( 'gh_room' ) ?: home_url( '/rooms/' );
		echo '<li class="gh-breadcrumbs__item">' . $separator . '<a href="' . esc_url( $archive_link ) . '">' . esc_html__( 'Rooms & Suites', 'grandhaven-hotel' ) . '</a></li>';
		echo '<li class="gh-breadcrumbs__item" aria-current="page">' . $separator . '<span>' . esc_html( single_term_title( '', false ) ) . '</span></li>';
	} elseif ( is_singular() ) {
		echo '<li class="gh-breadcrumbs__item" aria-current="page">' . $separator . '<span>' . esc_html( get_the_title() ) . '</span></li>';
	} elseif ( is_search() ) {
		echo '<li class="gh-breadcrumbs__item" aria-current="page">' . $separator . '<span>' . esc_html__( 'Search Results', 'grandhaven-hotel' ) . '</span></li>';
	} elseif ( is_404() ) {
		echo '<li class="gh-breadcrumbs__item" aria-current="page">' . $separator . '<span>' . esc_html__( 'Page Not Found', 'grandhaven-hotel' ) . '</span></li>';
	} else {
		echo '<li class="gh-breadcrumbs__item" aria-current="page">' . $separator . '<span>' . esc_html( wp_get_document_title() ) . '</span></li>';
	}

	echo '</ol>';
	echo '</nav>';
}
