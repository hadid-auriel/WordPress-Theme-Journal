<?php
/**
 * Custom Post Type: Journal (jis_journal)
 * Taxonomy: Research Category (jis_category)
 *
 * Content is fully dynamic and admin-managed — nothing here is hardcoded
 * into templates, and the CPT/taxonomy registration means content survives
 * a theme switch (WordPress keeps custom post type data in wp_posts
 * regardless of which theme is active; only the *display* of it depends on
 * the theme, which is standard and documented behaviour).
 *
 * @package JIS_UINPalopo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jis_register_journal_cpt() {
	$labels = array(
		'name'               => __( 'Journals', 'jis-uinpalopo' ),
		'singular_name'      => __( 'Journal', 'jis-uinpalopo' ),
		'add_new_item'       => __( 'Add New Journal', 'jis-uinpalopo' ),
		'edit_item'          => __( 'Edit Journal', 'jis-uinpalopo' ),
		'new_item'           => __( 'New Journal', 'jis-uinpalopo' ),
		'view_item'          => __( 'View Journal', 'jis-uinpalopo' ),
		'search_items'       => __( 'Search Journals', 'jis-uinpalopo' ),
		'not_found'          => __( 'No journals found.', 'jis-uinpalopo' ),
		'all_items'          => __( 'All Journals', 'jis-uinpalopo' ),
		'menu_name'          => __( 'Journals', 'jis-uinpalopo' ),
	);

	register_post_type( 'jis_journal', array(
		'labels'        => $labels,
		'public'        => true,
		'has_archive'   => 'journals',
		'rewrite'       => array( 'slug' => 'journals', 'with_front' => false ),
		'menu_icon'     => 'dashicons-book-alt',
		'menu_position' => 20,
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
		'show_in_rest'  => true,
		'template'      => array(),
	) );
}
add_action( 'init', 'jis_register_journal_cpt' );

function jis_register_journal_taxonomy() {
	register_taxonomy( 'jis_category', array( 'jis_journal', 'jis_publication' ), array(
		'labels' => array(
			'name'          => __( 'Research Categories', 'jis-uinpalopo' ),
			'singular_name' => __( 'Research Category', 'jis-uinpalopo' ),
			'search_items'  => __( 'Search Research Categories', 'jis-uinpalopo' ),
			'all_items'     => __( 'All Research Categories', 'jis-uinpalopo' ),
			'edit_item'     => __( 'Edit Research Category', 'jis-uinpalopo' ),
			'add_new_item'  => __( 'Add New Research Category', 'jis-uinpalopo' ),
			'menu_name'     => __( 'Research Categories', 'jis-uinpalopo' ),
		),
		'hierarchical'      => true,
		'public'            => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'research', 'with_front' => false ),
	) );
}
add_action( 'init', 'jis_register_journal_taxonomy' );

/**
 * Default Research Categories, created only if they do not already exist.
 * This runs once on theme activation — editors can rename/add/remove freely
 * afterwards via Journals → Research Categories.
 */
function jis_create_default_categories() {
	$defaults = array(
		'Islamic Studies',
		'Islamic Education',
		'Islamic Law',
		'Sharia Economics',
		'Quran and Tafsir',
		'Hadith Studies',
		'Arabic Language',
		'Islamic Communication and Da\'wah',
		'Islamic Social Studies',
		'Islamic Family Law',
	);
	foreach ( $defaults as $name ) {
		if ( ! term_exists( $name, 'jis_category' ) ) {
			wp_insert_term( $name, 'jis_category' );
		}
	}
}
add_action( 'after_switch_theme', 'jis_create_default_categories' );
