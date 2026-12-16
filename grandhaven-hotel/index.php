<?php
/**
 * Main Index Fallback Template
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow' => __( 'Journal', 'grandhaven-hotel' ),
		'title'   => is_home() ? __( 'The Grandhaven Journal', 'grandhaven-hotel' ) : wp_get_document_title(),
	)
);
?>

<main id="main-content" class="gh-section">
	<div class="gh-container">
		<?php if ( have_posts() ) : ?>
			<div class="gh-grid gh-grid--3">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'gh-editorial-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="gh-editorial-card__media">
								<?php the_post_thumbnail( 'grandhaven-card' ); ?>
							</a>
						<?php endif; ?>
						<p class="gh-eyebrow gh-eyebrow--small"><?php echo esc_html( get_the_date() ); ?></p>
						<h2 class="gh-editorial-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="gh-editorial-card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
						<a href="<?php the_permalink(); ?>" class="gh-link-arrow"><?php esc_html_e( 'Read Article', 'grandhaven-hotel' ); ?></a>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="gh-pagination">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<p class="gh-lead"><?php esc_html_e( 'No entries found.', 'grandhaven-hotel' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
