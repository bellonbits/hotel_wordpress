<?php
/**
 * Default Page Template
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
			'eyebrow' => __( 'Grandhaven Hotel', 'grandhaven-hotel' ),
			'title'   => get_the_title(),
		)
	);
	?>
	<main id="main-content" class="gh-section">
		<div class="gh-container gh-prose">
			<div class="gh-entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	</main>
<?php endwhile; get_footer(); ?>
