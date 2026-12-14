<?php
/**
 * Journal Archive — "Journals" / "Explore Journals".
 *
 * @package JIS_UINPalopo
 */

get_header();
?>
<section class="jis-page-header">
	<div class="jis-container">
		<h1><?php post_type_archive_title(); ?></h1>
		<p><?php esc_html_e( 'Browse the full collection of Islamic Studies journals published across UIN Palopo.', 'jis-uinpalopo' ); ?></p>
	</div>
</section>

<section class="jis-section">
	<div class="jis-container">
		<?php if ( have_posts() ) : ?>
			<div class="jis-journal-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/journal-card' );
				endwhile;
				?>
			</div>
			<?php jis_pagination(); ?>
		<?php else : ?>
			<p class="jis-empty-state"><?php esc_html_e( 'No journals found yet.', 'jis-uinpalopo' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
