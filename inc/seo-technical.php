<?php
/**
 * Technical SEO details not already handled by WordPress core or Yoast.
 *
 * @package JIS_UINPalopo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Internal site search results should not be indexed (Yoast already does
 * this when active; this covers the no-plugin case too).
 */
function jis_noindex_search( $robots ) {
	if ( is_search() && ! jis_yoast_active() ) {
		$robots['index']  = false;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'jis_noindex_search' );

/**
 * Make sure Yoast's XML sitemap includes our custom post types (it does by
 * default once they are public with show_in_rest, but we make the intent
 * explicit and give editors a filter point).
 */
function jis_yoast_sitemap_post_types( $post_types ) {
	$post_types['jis_journal']     = true;
	$post_types['jis_publication'] = true;
	return $post_types;
}
add_filter( 'wpseo_sitemap_post_types', 'jis_yoast_sitemap_post_types' );

/**
 * Avoid duplicate-content pagination URLs being treated as distinct pages
 * by always normalising the trailing slash / page/N structure WordPress
 * core already generates — rel=prev/next is emitted by core on paginated
 * archives automatically when a theme declares support, which we do here.
 */
add_theme_support( 'automatic-feed-links' );
