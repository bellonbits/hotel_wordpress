<?php
/**
 * Search Results Template
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow' => __( 'Search', 'grandhaven-hotel' ),
		/* translators: %s: search query */
		'title'   => sprintf( __( 'Results for “%s”', 'grandhaven-hotel' ), get_search_query() ),
	)
);
?>

<main id="main-content" class="gh-section">
	<div class="gh-container gh-prose">
		<div class="gh-mb-lg">
			<?php get_search_form(); ?>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="gh-search-results">
				<?php while ( have_posts() ) : the_post(); ?>
					<article class="gh-search-item">
						<p class="gh-eyebrow gh-eyebrow--small"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? '' ); ?></p>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p class="gh-lead"><?php esc_html_e( 'No suites, experiences, or pages matched your search. Please try another term.', 'grandhaven-hotel' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
