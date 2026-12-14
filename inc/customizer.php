<?php
/**
 * Theme Customizer: hero content, contact & social info, footer text.
 * Colors follow the fixed Apple-inspired emerald palette from the design
 * brief and are defined in assets/css/style.css as CSS custom properties;
 * advanced users can still override them with the Additional CSS panel.
 *
 * @package JIS_UINPalopo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jis_customize_register( $wp_customize ) {
	/* Hero Section */
	$wp_customize->add_section( 'jis_hero', array(
		'title'    => __( 'Hero Section', 'jis-uinpalopo' ),
		'priority' => 30,
	) );

	$wp_customize->add_setting( 'jis_hero_title', array(
		'default'           => __( 'Advancing Islamic Scholarship Through Research and Knowledge', 'jis-uinpalopo' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'jis_hero_title', array(
		'label'   => __( 'Hero Title', 'jis-uinpalopo' ),
		'section' => 'jis_hero',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'jis_hero_subtitle', array(
		'default'           => __( 'Discover scholarly publications, research, and academic contributions in Islamic Studies, Islamic Education, Sharia, and Religious Studies.', 'jis-uinpalopo' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'jis_hero_subtitle', array(
		'label'   => __( 'Hero Subtitle', 'jis-uinpalopo' ),
		'section' => 'jis_hero',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'jis_hero_cta1_label', array( 'default' => __( 'Explore Journals', 'jis-uinpalopo' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'jis_hero_cta1_label', array( 'label' => __( 'Primary Button Label', 'jis-uinpalopo' ), 'section' => 'jis_hero', 'type' => 'text' ) );

	$wp_customize->add_setting( 'jis_hero_cta1_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'jis_hero_cta1_url', array( 'label' => __( 'Primary Button Link (blank = Journal Archive)', 'jis-uinpalopo' ), 'section' => 'jis_hero', 'type' => 'url' ) );

	$wp_customize->add_setting( 'jis_hero_cta2_label', array( 'default' => __( 'Browse Publications', 'jis-uinpalopo' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'jis_hero_cta2_label', array( 'label' => __( 'Secondary Button Label', 'jis-uinpalopo' ), 'section' => 'jis_hero', 'type' => 'text' ) );

	$wp_customize->add_setting( 'jis_hero_cta2_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'jis_hero_cta2_url', array( 'label' => __( 'Secondary Button Link (blank = Publication Archive)', 'jis-uinpalopo' ), 'section' => 'jis_hero', 'type' => 'url' ) );

	$wp_customize->add_setting( 'jis_hero_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'jis_hero_image', array(
		'label'   => __( 'Hero Illustration (abstract Islamic-knowledge motif; never lazy-loaded — this is the LCP element)', 'jis-uinpalopo' ),
		'section' => 'jis_hero',
	) ) );

	/* Institution / Contact */
	$wp_customize->add_section( 'jis_contact', array(
		'title'    => __( 'Institution & Contact', 'jis-uinpalopo' ),
		'priority' => 31,
	) );

	$fields = array(
		'jis_institution_name' => array( __( 'Institution Name', 'jis-uinpalopo' ), 'Universitas Islam Negeri Palopo', 'sanitize_text_field' ),
		'jis_footer_tagline'   => array( __( 'Short Footer Description', 'jis-uinpalopo' ), __( 'A premium academic journal discovery platform for Islamic Studies.', 'jis-uinpalopo' ), 'sanitize_textarea_field' ),
		'jis_contact_address'  => array( __( 'Address', 'jis-uinpalopo' ), '', 'sanitize_textarea_field' ),
		'jis_contact_phone'    => array( __( 'Phone', 'jis-uinpalopo' ), '', 'sanitize_text_field' ),
		'jis_contact_email'    => array( __( 'Email', 'jis-uinpalopo' ), '', 'sanitize_email' ),
		'jis_social_facebook'  => array( __( 'Facebook URL', 'jis-uinpalopo' ), '', 'esc_url_raw' ),
		'jis_social_instagram' => array( __( 'Instagram URL', 'jis-uinpalopo' ), '', 'esc_url_raw' ),
		'jis_social_youtube'   => array( __( 'YouTube URL', 'jis-uinpalopo' ), '', 'esc_url_raw' ),
	);
	foreach ( $fields as $id => $def ) {
		list( $label, $default, $sanitize ) = $def;
		$wp_customize->add_setting( $id, array( 'default' => $default, 'sanitize_callback' => $sanitize ) );
		$wp_customize->add_control( $id, array(
			'label'   => $label,
			'section' => 'jis_contact',
			'type'    => ( false !== strpos( $id, 'address' ) || false !== strpos( $id, 'tagline' ) ) ? 'textarea' : 'text',
		) );
	}
}
add_action( 'customize_register', 'jis_customize_register' );
