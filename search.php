<?php
/**
 * Search results — covers journals, publications, pages and posts.
 * Internal search result pages are noindexed in inc/customizer.php is not
 * the place for this; it's handled via the robots filter below so it works
 * whether or not an SEO plugin is active.
 *
 * @package JIS_UINPalopo
 */

get_header();
?>
<section class="jis-page-header">
	<div class="jis-container">
		<span class="jis-eyebrow"><?php esc_html_e( 'Search Results', 'jis-uinpalopo' ); ?></span>
		<h1>
			<?php
			printf(
				/* translators: %s: search query */
				esc_html__( 'Results for “%s”', 'jis-uinpalopo' ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
	</div>
</section>

<section class="jis-section">
	<div class="jis-container">
		<?php if ( have_posts() ) : ?>
			<div class="jis-journal-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					if ( 'jis_journal' === get_post_type() ) {
						get_template_part( 'template-parts/journal-card' );
					} elseif ( 'jis_publication' === get_post_type() ) {
						get_template_part( 'template-parts/publication-card' );
					} else {
						?>
						<article class="jis-journal-card jis-journal-card--generic">
							<div class="jis-journal-card-body">
								<h3 class="jis-journal-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="jis-journal-card-desc"><?php echo esc_html( jis_short_excerpt( get_the_ID(), 20 ) ); ?></p>
							</div>
						</article>
						<?php
					}
				endwhile;
				?>
			</div>
			<?php jis_pagination(); ?>
		<?php else : ?>
			<p class="jis-empty-state"><?php esc_html_e( 'No results found. Try a different search term.', 'jis-uinpalopo' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
