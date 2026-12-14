<?php
/**
 * Journal Detail Page.
 *
 * @package JIS_UINPalopo
 */

get_header();
while ( have_posts() ) :
	the_post();
	$post_id       = get_the_ID();
	$issn          = jis_journal_field( $post_id, 'jis_issn' );
	$eissn         = jis_journal_field( $post_id, 'jis_eissn' );
	$publisher     = jis_journal_field( $post_id, 'jis_publisher' );
	$frequency     = jis_journal_field( $post_id, 'jis_frequency' );
	$language      = jis_journal_field( $post_id, 'jis_language' );
	$accreditation = jis_journal_field( $post_id, 'jis_accreditation' );
	$indexing      = jis_journal_field( $post_id, 'jis_indexing' );
	$focus_scope   = jis_journal_field( $post_id, 'jis_focus_scope' );
	$editorial_url = jis_journal_field( $post_id, 'jis_editorial_team_url' );
	$ethics_url    = jis_journal_field( $post_id, 'jis_publication_ethics_url' );
	$guidelines    = jis_journal_field( $post_id, 'jis_author_guidelines_url' );
	$journal_url   = jis_journal_field( $post_id, 'jis_journal_url' );
	$issue_url     = jis_journal_field( $post_id, 'jis_current_issue_url' );
	$submit_url    = jis_journal_field( $post_id, 'jis_submit_url' );
	$categories    = get_the_terms( $post_id, 'jis_category' );
	?>
	<article <?php post_class( 'jis-journal-detail' ); ?>>
		<section class="jis-journal-detail-top">
			<div class="jis-container jis-journal-detail-grid">
				<div class="jis-journal-detail-cover">
					<?php jis_journal_cover( $post_id, 'jis-cover-large', true ); ?>
				</div>
				<div class="jis-journal-detail-intro">
					<?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
						<div class="jis-journal-detail-cats">
							<?php foreach ( $categories as $cat ) : ?>
								<a class="jis-chip" href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<h1><?php the_title(); ?></h1>
					<?php if ( get_the_excerpt() ) : ?>
						<p class="jis-journal-detail-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>

					<div class="jis-journal-detail-actions">
						<?php if ( $journal_url ) : ?>
							<a class="jis-btn jis-btn--primary" href="<?php echo esc_url( $journal_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Visit Journal Website', 'jis-uinpalopo' ); ?></a>
						<?php endif; ?>
						<?php if ( $issue_url ) : ?>
							<a class="jis-btn jis-btn--ghost" href="<?php echo esc_url( $issue_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Current Issue', 'jis-uinpalopo' ); ?></a>
						<?php endif; ?>
						<?php if ( $submit_url ) : ?>
							<a class="jis-btn jis-btn--ghost" href="<?php echo esc_url( $submit_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Submit Article', 'jis-uinpalopo' ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<section class="jis-section">
			<div class="jis-container jis-journal-detail-columns">
				<div class="jis-journal-detail-main">
					<?php if ( get_the_content() ) : ?>
						<div class="jis-prose"><?php the_content(); ?></div>
					<?php endif; ?>

					<?php if ( $focus_scope ) : ?>
						<h2><?php esc_html_e( 'Focus and Scope', 'jis-uinpalopo' ); ?></h2>
						<p><?php echo nl2br( esc_html( $focus_scope ) ); ?></p>
					<?php endif; ?>

					<?php if ( $indexing ) : ?>
						<h2><?php esc_html_e( 'Indexing and Abstracting', 'jis-uinpalopo' ); ?></h2>
						<p><?php echo nl2br( esc_html( $indexing ) ); ?></p>
					<?php endif; ?>

					<?php
					$related = new WP_Query( array(
						'post_type'      => 'jis_publication',
						'posts_per_page' => 4,
						'meta_key'       => 'jis_pub_journal_id',
						'meta_value'     => $post_id,
					) );
					if ( $related->have_posts() ) :
						?>
						<h2><?php esc_html_e( 'Recent Publications in This Journal', 'jis-uinpalopo' ); ?></h2>
						<div class="jis-pub-grid">
							<?php
							while ( $related->have_posts() ) :
								$related->the_post();
								get_template_part( 'template-parts/publication-card' );
							endwhile;
							wp_reset_postdata();
							?>
						</div>
					<?php endif; ?>
				</div>

				<aside class="jis-journal-detail-side">
					<h2 class="screen-reader-text"><?php esc_html_e( 'Journal Information', 'jis-uinpalopo' ); ?></h2>
					<div class="jis-info-panel">
						<?php
						jis_meta_row( __( 'P-ISSN', 'jis-uinpalopo' ), $issn );
						jis_meta_row( __( 'E-ISSN', 'jis-uinpalopo' ), $eissn );
						jis_meta_row( __( 'Publisher', 'jis-uinpalopo' ), $publisher );
						jis_meta_row( __( 'Frequency', 'jis-uinpalopo' ), $frequency );
						jis_meta_row( __( 'Language', 'jis-uinpalopo' ), $language );
						jis_meta_row( __( 'Accreditation', 'jis-uinpalopo' ), $accreditation );
						jis_meta_row( __( 'Editorial Team', 'jis-uinpalopo' ), $editorial_url, true );
						jis_meta_row( __( 'Author Guidelines', 'jis-uinpalopo' ), $guidelines, true );
						jis_meta_row( __( 'Publication Ethics', 'jis-uinpalopo' ), $ethics_url, true );
						?>
					</div>
				</aside>
			</div>
		</section>
	</article>
	<?php
endwhile;
get_footer();
