<?php
/**
 * Single Post Template
 *
 * @package Grandhaven_Hotel
 */

declare(strict_types=1);

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part(
		'template-parts/page-header',
		null,
		array(
			'eyebrow' => get_the_date(),
			'title'   => get_the_title(),
		)
	);
	?>
	<main id="main-content" class="gh-section">
		<div class="gh-container gh-prose">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="gh-editorial-frame gh-mb-lg">
					<?php the_post_thumbnail( 'grandhaven-gallery' ); ?>
				</figure>
			<?php endif; ?>
			<div class="gh-entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	</main>
<?php endwhile; get_footer(); ?>
