<?php
/**
 * Research Category archive — lists journals (and publications) tagged
 * with the given category, SEO-friendly (unique H1, intro text, canonical
 * handled by core/Yoast).
 *
 * @package JIS_UINPalopo
 */

get_header();
$term = get_queried_object();
?>
<section class="jis-page-header">
	<div class="jis-container">
		<span class="jis-eyebrow"><?php esc_html_e( 'Research Category', 'jis-uinpalopo' ); ?></span>
		<h1><?php echo esc_html( $term->name ); ?></h1>
		<?php if ( $term->description ) : ?>
			<p><?php echo esc_html( $term->description ); ?></p>
		<?php endif; ?>
	</div>
</section>

<section class="jis-section">
	<div class="jis-container">
		<?php if ( have_posts() ) : ?>
			<div class="jis-journal-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					if ( 'jis_publication' === get_post_type() ) {
						get_template_part( 'template-parts/publication-card' );
					} else {
						get_template_part( 'template-parts/journal-card' );
					}
				endwhile;
				?>
			</div>
			<?php jis_pagination(); ?>
		<?php else : ?>
			<p class="jis-empty-state"><?php esc_html_e( 'Nothing has been categorised here yet.', 'jis-uinpalopo' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
