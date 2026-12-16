<?php
/**
 * Rooms & Suites Archive Template
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'  => __( 'Accommodations', 'grandhaven-hotel' ),
		'title'    => __( 'Rooms, Suites & Villas', 'grandhaven-hotel' ),
		'subtitle' => __( 'Forty-two limestone suites and private coastal residences designed for quiet contemplation and unhurried living.', 'grandhaven-hotel' ),
	)
);

$categories = get_terms(
	array(
		'taxonomy'   => 'gh_room_category',
		'hide_empty' => true,
	)
);
?>

<main id="main-content" class="gh-section">
	<div class="gh-container">
		<?php if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) : ?>
			<div class="gh-filter-bar" role="group" aria-label="<?php esc_attr_e( 'Filter rooms by category', 'grandhaven-hotel' ); ?>">
				<button type="button" class="gh-filter-btn is-active" data-filter="all">
					<?php esc_html_e( 'All Accommodations', 'grandhaven-hotel' ); ?>
				</button>
				<?php foreach ( $categories as $cat ) : ?>
					<button type="button" class="gh-filter-btn" data-filter="<?php echo esc_attr( $cat->slug ); ?>">
						<?php echo esc_html( $cat->name ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="gh-grid gh-grid--3" id="gh-rooms-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/room-card' );
				endwhile;
				?>
			</div>
			<div class="gh-pagination">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<p class="gh-lead"><?php esc_html_e( 'No rooms are currently listed.', 'grandhaven-hotel' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
