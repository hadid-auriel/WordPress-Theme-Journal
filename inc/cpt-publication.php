<?php
/**
 * Custom Post Type: Publication / Article (jis_publication)
 * Used for "Latest Publications" and "Most Read Articles".
 *
 * @package JIS_UINPalopo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jis_register_publication_cpt() {
	$labels = array(
		'name'          => __( 'Publications', 'jis-uinpalopo' ),
		'singular_name' => __( 'Publication', 'jis-uinpalopo' ),
		'add_new_item'  => __( 'Add New Publication', 'jis-uinpalopo' ),
		'edit_item'     => __( 'Edit Publication', 'jis-uinpalopo' ),
		'new_item'      => __( 'New Publication', 'jis-uinpalopo' ),
		'view_item'     => __( 'View Publication', 'jis-uinpalopo' ),
		'search_items'  => __( 'Search Publications', 'jis-uinpalopo' ),
		'not_found'     => __( 'No publications found.', 'jis-uinpalopo' ),
		'all_items'     => __( 'All Publications', 'jis-uinpalopo' ),
		'menu_name'     => __( 'Publications', 'jis-uinpalopo' ),
	);

	register_post_type( 'jis_publication', array(
		'labels'        => $labels,
		'public'        => true,
		'has_archive'   => 'publications',
		'rewrite'       => array( 'slug' => 'publications', 'with_front' => false ),
		'menu_icon'     => 'dashicons-media-document',
		'menu_position' => 21,
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
		'show_in_rest'  => true,
	) );
}
add_action( 'init', 'jis_register_publication_cpt' );
