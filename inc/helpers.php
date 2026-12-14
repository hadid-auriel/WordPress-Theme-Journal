<?php
/**
 * Shared template helpers.
 *
 * @package JIS_UINPalopo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output a journal's cover image with correct proportions, object-fit:
 * contain, lazy loading (unless $eager), and a graceful text fallback if no
 * cover has been uploaded yet — so a missing image never breaks layout.
 */
function jis_journal_cover( $post_id, $size = 'jis-cover-card', $eager = false ) {
	if ( has_post_thumbnail( $post_id ) ) {
		$attrs = array(
			'class' => 'jis-cover-img',
			'alt'   => get_the_title( $post_id ) . ' — ' . __( 'journal cover', 'jis-uinpalopo' ),
		);
		if ( $eager ) {
			$attrs['loading']       = 'eager';
			$attrs['fetchpriority'] = 'high';
		} else {
			$attrs['loading'] = 'lazy';
		}
		echo '<div class="jis-cover">' . get_the_post_thumbnail( $post_id, $size, $attrs ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	echo '<div class="jis-cover jis-cover--placeholder" aria-hidden="true"><span>' . esc_html( get_the_title( $post_id ) ) . '</span></div>';
}

/**
 * Get an escaped journal meta value, or empty string.
 */
function jis_journal_field( $post_id, $key ) {
	$value = get_post_meta( $post_id, $key, true );
	return $value ? $value : '';
}

/**
 * Render a labelled meta row only if the value is non-empty — never invents
 * placeholder data for ISSN / accreditation / etc.
 */
function jis_meta_row( $label, $value, $is_url = false ) {
	if ( '' === trim( (string) $value ) ) {
		return;
	}
	echo '<div class="jis-meta-row"><span class="jis-meta-label">' . esc_html( $label ) . '</span> ';
	if ( $is_url ) {
		echo '<a href="' . esc_url( $value ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $value ) . '</a>';
	} else {
		echo '<span class="jis-meta-value">' . esc_html( $value ) . '</span>';
	}
	echo '</div>';
}

/**
 * Accessible pagination, SEO-friendly (rel=prev/next handled by core).
 */
function jis_pagination() {
	$links = paginate_links( array(
		'mid_size'  => 1,
		'prev_text' => __( '← Previous', 'jis-uinpalopo' ),
		'next_text' => __( 'Next →', 'jis-uinpalopo' ),
		'type'      => 'array',
	) );
	if ( empty( $links ) ) {
		return;
	}
	echo '<nav class="jis-pagination" aria-label="' . esc_attr__( 'Pagination', 'jis-uinpalopo' ) . '"><ul>';
	foreach ( $links as $link ) {
		echo '<li>' . wp_kses_post( $link ) . '</li>';
	}
	echo '</ul></nav>';
}

/**
 * Short excerpt with safe fallback and consistent trimming.
 */
function jis_short_excerpt( $post_id, $words = 24 ) {
	$text = get_the_excerpt( $post_id );
	return wp_trim_words( $text, $words, '…' );
}

/**
 * Fallback menu shown until an administrator sets Primary Menu /
 * Footer Quick Links under Appearance → Menus.
 */
function jis_default_primary_menu() {
	$links = array(
		home_url( '/' )                           => __( 'Home', 'jis-uinpalopo' ),
		get_post_type_archive_link( 'jis_journal' )      => __( 'Journals', 'jis-uinpalopo' ),
		get_post_type_archive_link( 'jis_publication' )  => __( 'Current Issues', 'jis-uinpalopo' ),
	);
	echo '<ul class="jis-nav-list">';
	foreach ( $links as $url => $label ) {
		if ( ! $url ) {
			continue;
		}
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Formatted "Vol X, No Y (Year)" citation line for a publication.
 */
function jis_publication_citation( $post_id ) {
	$vol   = jis_journal_field( $post_id, 'jis_pub_volume' );
	$issue = jis_journal_field( $post_id, 'jis_pub_issue' );
	$year  = jis_journal_field( $post_id, 'jis_pub_year' );
	$parts = array();
	if ( $vol ) {
		$parts[] = sprintf( __( 'Vol. %s', 'jis-uinpalopo' ), $vol );
	}
	if ( $issue ) {
		$parts[] = sprintf( __( 'No. %s', 'jis-uinpalopo' ), $issue );
	}
	if ( $year ) {
		$parts[] = '(' . $year . ')';
	}
	return implode( ', ', $parts );
}
