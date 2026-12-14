<?php
/**
 * Light security hardening appropriate for a theme to own (anything
 * server/host-level, like disabling XML-RPC entirely, belongs in
 * wp-config.php or the hosting panel, not here).
 *
 * @package JIS_UINPalopo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Remove the X-Pingback header and the pingback XML-RPC method. */
function jis_remove_x_pingback( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
}
add_filter( 'wp_headers', 'jis_remove_x_pingback' );

function jis_disable_pingback_method( $methods ) {
	unset( $methods['pingback.ping'] );
	return $methods;
}
add_filter( 'xmlrpc_methods', 'jis_disable_pingback_method' );

/** Never trust raw request data in search — WP core already escapes the
 *  output of get_search_query(), this just documents the expectation for
 *  anyone extending search.php. */
function jis_sanitize_search_query( $query ) {
	return is_string( $query ) ? sanitize_text_field( $query ) : $query;
}
add_filter( 'get_search_query', 'jis_sanitize_search_query' );
