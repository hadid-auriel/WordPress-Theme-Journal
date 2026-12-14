<?php
/**
 * 404 Not Found.
 *
 * @package JIS_UINPalopo
 */

get_header();
?>
<section class="jis-section jis-404">
	<div class="jis-container jis-404-inner">
		<span class="jis-eyebrow">404</span>
		<h1><?php esc_html_e( 'Page Not Found', 'jis-uinpalopo' ); ?></h1>
		<p><?php esc_html_e( 'The page you are looking for may have been moved or no longer exists.', 'jis-uinpalopo' ); ?></p>
		<div class="jis-hero-actions">
			<a class="jis-btn jis-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to Homepage', 'jis-uinpalopo' ); ?></a>
			<?php if ( get_post_type_archive_link( 'jis_journal' ) ) : ?>
				<a class="jis-btn jis-btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'jis_journal' ) ); ?>"><?php esc_html_e( 'Browse Journals', 'jis-uinpalopo' ); ?></a>
			<?php endif; ?>
		</div>
		<form role="search" method="get" class="jis-search-form jis-404-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="jis-404-search"><?php esc_html_e( 'Search', 'jis-uinpalopo' ); ?></label>
			<input type="search" id="jis-404-search" name="s" placeholder="<?php esc_attr_e( 'Search journals, articles, authors…', 'jis-uinpalopo' ); ?>">
			<button type="submit"><?php esc_html_e( 'Search', 'jis-uinpalopo' ); ?></button>
		</form>
	</div>
</section>
<?php get_footer(); ?>
