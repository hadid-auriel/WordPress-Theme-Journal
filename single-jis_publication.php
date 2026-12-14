<?php
/**
 * Publication / article detail page.
 *
 * @package JIS_UINPalopo
 */

get_header();
while ( have_posts() ) :
	the_post();
	$post_id     = get_the_ID();
	$authors     = jis_journal_field( $post_id, 'jis_pub_authors' );
	$doi         = jis_journal_field( $post_id, 'jis_pub_doi' );
	$article_url = jis_journal_field( $post_id, 'jis_pub_article_url' );
	$journal_id  = (int) jis_journal_field( $post_id, 'jis_pub_journal_id' );
	$citation    = jis_publication_citation( $post_id );
	?>
	<article <?php post_class( 'jis-pub-detail' ); ?>>
		<header class="jis-page-header">
			<div class="jis-container jis-pub-detail-header">
				<?php if ( $journal_id ) : ?>
					<a class="jis-eyebrow" href="<?php echo esc_url( get_permalink( $journal_id ) ); ?>"><?php echo esc_html( get_the_title( $journal_id ) ); ?></a>
				<?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( $authors ) : ?>
					<p class="jis-pub-detail-authors"><?php echo esc_html( $authors ); ?></p>
				<?php endif; ?>
				<?php if ( $citation ) : ?>
					<p class="jis-pub-detail-citation"><?php echo esc_html( $citation ); ?><?php echo $doi ? ' · DOI: ' . esc_html( $doi ) : ''; ?></p>
				<?php endif; ?>
			</div>
		</header>

		<section class="jis-section">
			<div class="jis-container jis-pub-detail-body">
				<?php if ( has_excerpt() ) : ?>
					<h2><?php esc_html_e( 'Abstract', 'jis-uinpalopo' ); ?></h2>
					<p class="jis-prose"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<?php if ( get_the_content() ) : ?>
					<div class="jis-prose"><?php the_content(); ?></div>
				<?php endif; ?>

				<?php if ( $article_url ) : ?>
					<p><a class="jis-btn jis-btn--primary" href="<?php echo esc_url( $article_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Read Full Article', 'jis-uinpalopo' ); ?></a></p>
				<?php endif; ?>
			</div>
		</section>
	</article>
	<?php
endwhile;
get_footer();
