<?php
/**
 * JSON-LD structured data.
 *
 * Yoast SEO (if active) already outputs an @graph with Organization,
 * WebSite and WebPage nodes, so we never duplicate those — we only add
 * Periodical (for a Journal) and ScholarlyArticle (for a Publication),
 * which Yoast does not know how to generate for custom post types, plus a
 * BreadcrumbList fallback when Yoast is not active.
 *
 * @package JIS_UINPalopo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jis_yoast_active() {
	return defined( 'WPSEO_VERSION' );
}

function jis_output_schema() {
	$graph = array();

	if ( ! jis_yoast_active() ) {
		$graph[] = array(
			'@type' => 'Organization',
			'@id'   => home_url( '/#organization' ),
			'name'  => get_theme_mod( 'jis_institution_name', get_bloginfo( 'name' ) ),
			'url'   => home_url( '/' ),
			'logo'  => get_theme_mod( 'custom_logo' ) ? wp_get_attachment_url( get_theme_mod( 'custom_logo' ) ) : '',
		);
		$graph[] = array(
			'@type' => 'WebSite',
			'@id'   => home_url( '/#website' ),
			'url'   => home_url( '/' ),
			'name'  => get_bloginfo( 'name' ),
			'publisher' => array( '@id' => home_url( '/#organization' ) ),
		);

		if ( ! is_front_page() ) {
			$crumbs = jis_get_breadcrumb_items();
			if ( $crumbs ) {
				$list_items = array();
				foreach ( $crumbs as $i => $crumb ) {
					$item = array(
						'@type'    => 'ListItem',
						'position' => $i + 1,
						'name'     => $crumb['label'],
					);
					if ( ! empty( $crumb['url'] ) ) {
						$item['item'] = $crumb['url'];
					}
					$list_items[] = $item;
				}
				$graph[] = array(
					'@type'           => 'BreadcrumbList',
					'itemListElement' => $list_items,
				);
			}
		}
	}

	if ( is_singular( 'jis_journal' ) ) {
		$post_id = get_the_ID();
		$issn    = jis_journal_field( $post_id, 'jis_issn' );
		$eissn   = jis_journal_field( $post_id, 'jis_eissn' );
		$node    = array(
			'@type' => 'Periodical',
			'name'  => get_the_title( $post_id ),
			'url'   => get_permalink( $post_id ),
		);
		if ( $issn ) {
			$node['issn'] = $issn;
		} elseif ( $eissn ) {
			$node['issn'] = $eissn;
		}
		$publisher = jis_journal_field( $post_id, 'jis_publisher' );
		if ( $publisher ) {
			$node['publisher'] = array( '@type' => 'Organization', 'name' => $publisher );
		}
		if ( has_excerpt( $post_id ) ) {
			$node['description'] = get_the_excerpt( $post_id );
		}
		$graph[] = $node;
	}

	if ( is_singular( 'jis_publication' ) ) {
		$post_id = get_the_ID();
		$node    = array(
			'@type'   => 'ScholarlyArticle',
			'headline' => get_the_title( $post_id ),
			'url'      => get_permalink( $post_id ),
		);
		$authors = jis_journal_field( $post_id, 'jis_pub_authors' );
		if ( $authors ) {
			$node['author'] = array_map( function ( $name ) {
				return array( '@type' => 'Person', 'name' => trim( $name ) );
			}, explode( ',', $authors ) );
		}
		$year = jis_journal_field( $post_id, 'jis_pub_year' );
		if ( $year ) {
			$node['datePublished'] = $year;
		}
		$doi = jis_journal_field( $post_id, 'jis_pub_doi' );
		if ( $doi ) {
			$node['sameAs'] = ( 0 === strpos( $doi, 'http' ) ) ? $doi : 'https://doi.org/' . ltrim( $doi, '/' );
		}
		$journal_id = (int) jis_journal_field( $post_id, 'jis_pub_journal_id' );
		if ( $journal_id ) {
			$node['isPartOf'] = array( '@type' => 'Periodical', 'name' => get_the_title( $journal_id ) );
		}
		$graph[] = $node;
	}

	if ( empty( $graph ) ) {
		return;
	}

	$payload = array( '@context' => 'https://schema.org', '@graph' => $graph );
	echo '<script type="application/ld+json">' . wp_json_encode( $payload ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'wp_head', 'jis_output_schema' );
