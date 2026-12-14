<?php
/**
 * Publication / article card — editorial style, used on the homepage
 * Latest Publications section and the Publications archive.
 *
 * @package JIS_UINPalopo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id    = get_the_ID();
$authors    = jis_journal_field( $post_id, 'jis_pub_authors' );
$doi        = jis_journal_field( $post_id, 'jis_pub_doi' );
$article_url = jis_journal_field( $post_id, 'jis_pub_article_url' );
$journal_id = (int) jis_journal_field( $post_id, 'jis_pub_journal_id' );
$citation   = jis_publication_citation( $post_id );
?>
<article class="jis-pub-card">
	<?php if ( has_post_thumbnail( $post_id ) ) : ?>
		<a class="jis-pub-card-media" href="<?php the_permalink(); ?>">
			<?php echo get_the_post_thumbnail( $post_id, 'jis-article-thumb', array( 'loading' => 'lazy', 'alt' => get_the_title( $post_id ) ) ); // phpcs:ignore ?>
		</a>
	<?php endif; ?>
	<div class="jis-pub-card-body">
		<?php if ( $journal_id ) : ?>
			<a class="jis-pub-card-journal" href="<?php echo esc_url( get_permalink( $journal_id ) ); ?>"><?php echo esc_html( get_the_title( $journal_id ) ); ?></a>
		<?php endif; ?>
		<h3 class="jis-pub-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( $authors ) : ?>
			<p class="jis-pub-card-authors"><?php echo esc_html( $authors ); ?></p>
		<?php endif; ?>
		<?php if ( $citation ) : ?>
			<p class="jis-pub-card-citation"><?php echo esc_html( $citation ); ?></p>
		<?php endif; ?>
		<p class="jis-pub-card-abstract"><?php echo esc_html( jis_short_excerpt( $post_id, 22 ) ); ?></p>
		<div class="jis-pub-card-actions">
			<?php if ( $article_url ) : ?>
				<a class="jis-link" href="<?php echo esc_url( $article_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Read Article', 'jis-uinpalopo' ); ?> →</a>
			<?php else : ?>
				<a class="jis-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'jis-uinpalopo' ); ?> →</a>
			<?php endif; ?>
			<?php if ( $doi ) : ?>
				<span class="jis-pub-card-doi"><?php esc_html_e( 'DOI:', 'jis-uinpalopo' ); ?> <?php echo esc_html( $doi ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</article>
