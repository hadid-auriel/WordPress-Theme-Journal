<?php
/**
 * Fallback template — the standard "post" archive, used for Academic
 * Announcements and any content type without a more specific template.
 *
 * @package JIS_UINPalopo
 */

get_header();
?>
<section class="jis-page-header">
	<div class="jis-container">
		<h1><?php esc_html_e( 'Announcements', 'jis-uinpalopo' ); ?></h1>
	</div>
</section>

<section class="jis-section">
	<div class="jis-container">
		<?php if ( have_posts() ) : ?>
			<div class="jis-announcement-list jis-announcement-list--page">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<a class="jis-announcement" href="<?php the_permalink(); ?>">
						<span class="jis-announcement-date"><?php echo esc_html( get_the_date() ); ?></span>
						<span class="jis-announcement-title"><?php the_title(); ?></span>
						<span class="jis-announcement-excerpt"><?php echo esc_html( jis_short_excerpt( get_the_ID(), 28 ) ); ?></span>
					</a>
					<?php
				endwhile;
				?>
			</div>
			<?php jis_pagination(); ?>
		<?php else : ?>
			<p class="jis-empty-state"><?php esc_html_e( 'Nothing to show yet.', 'jis-uinpalopo' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
