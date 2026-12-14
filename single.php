<?php
/**
 * Single standard post (announcement).
 *
 * @package JIS_UINPalopo
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'jis-post' ); ?>>
		<header class="jis-page-header">
			<div class="jis-container">
				<h1><?php the_title(); ?></h1>
				<p class="jis-post-meta"><?php echo esc_html( get_the_date() ); ?></p>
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
	if ( comments_open() || get_comments_number() ) :
		?>
		<section class="jis-section jis-section--muted">
			<div class="jis-container jis-prose-wrap">
				<?php comments_template(); ?>
			</div>
		</section>
		<?php
	endif;
endwhile;
get_footer();
