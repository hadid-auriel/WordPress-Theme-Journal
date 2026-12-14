<?php
/**
 * JIS UIN Palopo Theme functions and definitions.
 *
 * @package JIS_UINPalopo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'JIS_THEME_VERSION', '1.0.0' );
define( 'JIS_THEME_DIR', get_template_directory() );
define( 'JIS_THEME_URI', get_template_directory_uri() );

/**
 * Theme setup: supports, menus, image sizes.
 */
function jis_setup() {
	load_theme_textdomain( 'jis-uinpalopo', JIS_THEME_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );

	// Journal cover image sizes — object-fit:contain is handled in CSS, these
	// sizes exist so WordPress generates reasonably sized source files.
	add_image_size( 'jis-cover-card', 480, 640, false );
	add_image_size( 'jis-cover-large', 800, 1120, false );
	add_image_size( 'jis-article-thumb', 320, 200, true );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'jis-uinpalopo' ),
		'footer'  => __( 'Footer Quick Links', 'jis-uinpalopo' ),
	) );
}
add_action( 'after_setup_theme', 'jis_setup' );

/**
 * Width used by wp_get_attachment_image / oEmbed etc.
 */
function jis_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'jis_content_width', 1200 );
}
add_action( 'after_setup_theme', 'jis_content_width', 0 );

/**
 * Enqueue styles and scripts.
 */
function jis_scripts() {
	// Preconnect to Google Fonts if used (we self-host system font stack by
	// default so there is no external font request, keeping LCP/CLS low).
	wp_enqueue_style( 'jis-style', JIS_THEME_URI . '/assets/css/style.css', array(), JIS_THEME_VERSION );
	wp_style_add_data( 'jis-style', 'rtl', 'replace' );

	wp_enqueue_script( 'jis-main', JIS_THEME_URI . '/assets/js/main.js', array(), JIS_THEME_VERSION, true );
	wp_script_add_data( 'jis-main', 'defer', true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'jis_scripts' );

/**
 * Preload the hero/LCP image on the front page only (never lazy-load it).
 */
function jis_preload_hero() {
	if ( ! is_front_page() ) {
		return;
	}
	$hero_image = get_theme_mod( 'jis_hero_image' );
	if ( $hero_image ) {
		printf( '<link rel="preload" as="image" href="%s" fetchpriority="high" />' . "\n", esc_url( $hero_image ) );
	}
}
add_action( 'wp_head', 'jis_preload_hero', 1 );

/** Remove emoji scripts/styles — unused weight, hurts performance. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );

/** Disable self-pingbacks and XML-RPC pingback methods (security/perf hygiene). */
function jis_disable_self_pingbacks( &$links ) {
	$home = home_url();
	foreach ( $links as $l => $link ) {
		if ( 0 === strpos( $link, $home ) ) {
			unset( $links[ $l ] );
		}
	}
}
add_action( 'pre_ping', 'jis_disable_self_pingbacks' );

/** Register widget areas (used sparingly, per spec "if required"). */
function jis_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Footer Widgets', 'jis-uinpalopo' ),
		'id'            => 'footer-1',
		'description'   => __( 'Optional widgets shown in the footer.', 'jis-uinpalopo' ),
		'before_widget' => '<div class="footer-widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="footer-widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'jis_widgets_init' );

/** Load theme modules. */
require JIS_THEME_DIR . '/inc/helpers.php';
require JIS_THEME_DIR . '/inc/cpt-journal.php';
require JIS_THEME_DIR . '/inc/cpt-publication.php';
require JIS_THEME_DIR . '/inc/meta-boxes.php';
require JIS_THEME_DIR . '/inc/admin-columns.php';
require JIS_THEME_DIR . '/inc/customizer.php';
require JIS_THEME_DIR . '/inc/seo-schema.php';
require JIS_THEME_DIR . '/inc/seo-technical.php';
require JIS_THEME_DIR . '/inc/breadcrumbs.php';
require JIS_THEME_DIR . '/inc/sample-data.php';
require JIS_THEME_DIR . '/inc/security.php';
