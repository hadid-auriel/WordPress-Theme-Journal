<?php
/**
 * Breadcrumb trail — used both for the visible nav and the BreadcrumbList
 * schema in inc/seo-schema.php so the two never disagree.
 *
 * @package JIS_UINPalopo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jis_get_breadcrumb_items() {
	$items   = array();
	$items[] = array( 'label' => __( 'Home', 'jis-uinpalopo' ), 'url' => home_url( '/' ) );

	if ( is_singular( 'jis_journal' ) ) {
		$items[] = array( 'label' => __( 'Journals', 'jis-uinpalopo' ), 'url' => get_post_type_archive_link( 'jis_journal' ) );
		$items[] = array( 'label' => get_the_title(), 'url' => '' );
	} elseif ( is_post_type_archive( 'jis_journal' ) ) {
		$items[] = array( 'label' => __( 'Journals', 'jis-uinpalopo' ), 'url' => '' );
	} elseif ( is_singular( 'jis_publication' ) ) {
		$items[] = array( 'label' => __( 'Publications', 'jis-uinpalopo' ), 'url' => get_post_type_archive_link( 'jis_publication' ) );
		$items[] = array( 'label' => get_the_title(), 'url' => '' );
	} elseif ( is_post_type_archive( 'jis_publication' ) ) {
		$items[] = array( 'label' => __( 'Publications', 'jis-uinpalopo' ), 'url' => '' );
	} elseif ( is_tax( 'jis_category' ) ) {
		$items[] = array( 'label' => __( 'Research Categories', 'jis-uinpalopo' ), 'url' => '' );
		$items[] = array( 'label' => single_term_title( '', false ), 'url' => '' );
	} elseif ( is_search() ) {
		$items[] = array( 'label' => __( 'Search Results', 'jis-uinpalopo' ), 'url' => '' );
	} elseif ( is_404() ) {
		$items[] = array( 'label' => __( 'Page Not Found', 'jis-uinpalopo' ), 'url' => '' );
	} elseif ( is_page() ) {
		$items[] = array( 'label' => get_the_title(), 'url' => '' );
	} elseif ( is_singular() ) {
		$items[] = array( 'label' => get_the_title(), 'url' => '' );
	}

	return $items;
}

function jis_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	$items = jis_get_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}
	echo '<nav class="jis-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'jis-uinpalopo' ) . '"><ol>';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $item ) {
		echo '<li>';
		if ( ! empty( $item['url'] ) && $i !== $last ) {
			echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a>';
		} else {
			echo '<span aria-current="page">' . esc_html( $item['label'] ) . '</span>';
		}
		echo '</li>';
	}
	echo '</ol></nav>';
}
