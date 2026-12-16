<?php
/**
 * Template Name: Rooms & Suites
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
		'title'    => get_the_title(),
		'subtitle' => __( 'Explore our collection of coastal rooms, signature suites, and private cliffside villas.', 'grandhaven-hotel' ),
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

		<div class="gh-grid gh-grid--3" id="gh-rooms-grid">
			<?php
			$rooms = new WP_Query(
				array(
					'post_type'      => 'gh_room',
					'posts_per_page' => -1,
					'orderby'        => 'menu_order date',
					'order'          => 'ASC',
				)
			);
			while ( $rooms->have_posts() ) :
				$rooms->the_post();
				get_template_part( 'template-parts/room-card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</main>

<?php get_footer(); ?>
