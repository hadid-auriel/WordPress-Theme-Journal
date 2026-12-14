<?php
/**
 * Journal card — used on the homepage collection, the Journals archive,
 * and category archives. Expects the global post to be set up
 * (the_post()) by the calling template.
 *
 * @package JIS_UINPalopo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id       = get_the_ID();
$issn          = jis_journal_field( $post_id, 'jis_issn' );
$eissn         = jis_journal_field( $post_id, 'jis_eissn' );
$accreditation = jis_journal_field( $post_id, 'jis_accreditation' );
$journal_url   = jis_journal_field( $post_id, 'jis_journal_url' );
$current_issue = jis_journal_field( $post_id, 'jis_current_issue_url' );
$categories    = get_the_terms( $post_id, 'jis_category' );
?>
<article class="jis-journal-card">
	<a class="jis-journal-card-media" href="<?php the_permalink(); ?>">
		<?php jis_journal_cover( $post_id, 'jis-cover-card' ); ?>
	</a>
	<div class="jis-journal-card-body">
		<?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
			<span class="jis-journal-card-category"><?php echo esc_html( $categories[0]->name ); ?></span>
		<?php endif; ?>

		<h3 class="jis-journal-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

		<p class="jis-journal-card-desc"><?php echo esc_html( jis_short_excerpt( $post_id, 20 ) ); ?></p>

		<div class="jis-journal-card-meta">
			<?php if ( $issn || $eissn ) : ?>
				<span class="jis-chip"><?php echo esc_html( trim( ( $issn ? 'p-ISSN ' . $issn : '' ) . ( $issn && $eissn ? ' · ' : '' ) . ( $eissn ? 'e-ISSN ' . $eissn : '' ) ) ); ?></span>
			<?php endif; ?>
			<?php if ( $accreditation ) : ?>
				<span class="jis-chip jis-chip--accent"><?php echo esc_html( $accreditation ); ?></span>
			<?php endif; ?>
		</div>

		<div class="jis-journal-card-actions">
			<a class="jis-btn jis-btn--ghost jis-btn--sm" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Journal Details', 'jis-uinpalopo' ); ?></a>
			<?php if ( $journal_url ) : ?>
				<a class="jis-btn jis-btn--primary jis-btn--sm" href="<?php echo esc_url( $journal_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Journal', 'jis-uinpalopo' ); ?></a>
			<?php endif; ?>
			<?php if ( $current_issue ) : ?>
				<a class="jis-btn jis-btn--ghost jis-btn--sm" href="<?php echo esc_url( $current_issue ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Current Issue', 'jis-uinpalopo' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</article>
