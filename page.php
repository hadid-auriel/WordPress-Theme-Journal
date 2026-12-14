<?php
/**
 * Static page template (About, Contact, Archives, etc.).
 *
 * @package JIS_UINPalopo
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'jis-page' ); ?>>
		<header class="jis-page-header">
			<div class="jis-container">
				<h1><?php the_title(); ?></h1>
			</div>
		</header>
		<section class="jis-section">
			<div class="jis-container jis-prose-wrap">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy', 'class' => 'jis-post-thumb' ) ); ?>
				<?php endif; ?>
				<div class="jis-prose"><?php the_content(); ?></div>
			</div>
		</section>
	</article>
	<?php
endwhile;
get_footer();
