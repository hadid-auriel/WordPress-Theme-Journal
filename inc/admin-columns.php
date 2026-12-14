<?php
/**
 * Admin list table customisation for Journals, so editors can see key
 * metadata (ISSN, accreditation, featured flag, order) without opening
 * each post.
 *
 * @package JIS_UINPalopo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jis_journal_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['jis_issn']     = __( 'ISSN / E-ISSN', 'jis-uinpalopo' );
			$new['jis_featured'] = __( 'Featured', 'jis-uinpalopo' );
			$new['jis_order']    = __( 'Order', 'jis-uinpalopo' );
		}
	}
	return $new;
}
add_filter( 'manage_jis_journal_posts_columns', 'jis_journal_columns' );

function jis_journal_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'jis_issn':
			$p = jis_journal_field( $post_id, 'jis_issn' );
			$e = jis_journal_field( $post_id, 'jis_eissn' );
			echo esc_html( trim( ( $p ? 'P: ' . $p . ' ' : '' ) . ( $e ? 'E: ' . $e : '' ) ) );
			if ( ! $p && ! $e ) {
				echo '<span class="description">' . esc_html__( '— not verified —', 'jis-uinpalopo' ) . '</span>';
			}
			break;
		case 'jis_featured':
			echo get_post_meta( $post_id, 'jis_featured', true ) ? '★' : '—';
			break;
		case 'jis_order':
			echo (int) get_post_meta( $post_id, 'jis_display_order', true );
			break;
	}
}
add_action( 'manage_jis_journal_posts_custom_column', 'jis_journal_column_content', 10, 2 );

function jis_journal_sortable_columns( $columns ) {
	$columns['jis_order'] = 'jis_order';
	return $columns;
}
add_filter( 'manage_edit-jis_journal_sortable_columns', 'jis_journal_sortable_columns' );

function jis_journal_order_orderby( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( 'jis_order' === $query->get( 'orderby' ) ) {
		$query->set( 'meta_key', 'jis_display_order' );
		$query->set( 'orderby', 'meta_value_num' );
	}
}
add_action( 'pre_get_posts', 'jis_journal_order_orderby' );
