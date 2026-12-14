<?php
/**
 * Meta boxes & custom fields for Journals and Publications.
 * All input is sanitized on save and escaped on output (see template-parts
 * and inc/helpers.php). Nonces guard every save.
 *
 * @package JIS_UINPalopo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------- */
/*  JOURNAL META BOX                                                    */
/* -------------------------------------------------------------------- */

function jis_journal_meta_fields() {
	return array(
		'jis_issn'              => __( 'ISSN (print)', 'jis-uinpalopo' ),
		'jis_eissn'              => __( 'E-ISSN (online)', 'jis-uinpalopo' ),
		'jis_publisher'          => __( 'Publisher / Institution', 'jis-uinpalopo' ),
		'jis_frequency'          => __( 'Publication Frequency', 'jis-uinpalopo' ),
		'jis_language'           => __( 'Language', 'jis-uinpalopo' ),
		'jis_accreditation'      => __( 'Accreditation Status (leave blank if not verified)', 'jis-uinpalopo' ),
		'jis_indexing'           => __( 'Indexing and Abstracting', 'jis-uinpalopo' ),
		'jis_editorial_team_url' => __( 'Editorial Team (URL)', 'jis-uinpalopo' ),
		'jis_author_guidelines_url' => __( 'Author Guidelines (URL)', 'jis-uinpalopo' ),
		'jis_publication_ethics_url' => __( 'Publication Ethics (URL)', 'jis-uinpalopo' ),
		'jis_journal_url'        => __( 'Visit Journal Website (URL)', 'jis-uinpalopo' ),
		'jis_current_issue_url'  => __( 'View Current Issue (URL)', 'jis-uinpalopo' ),
		'jis_submit_url'         => __( 'Submit Article (URL)', 'jis-uinpalopo' ),
		'jis_focus_scope'        => __( 'Focus and Scope', 'jis-uinpalopo' ),
	);
}

function jis_add_journal_meta_box() {
	add_meta_box( 'jis_journal_details', __( 'Journal Details', 'jis-uinpalopo' ), 'jis_render_journal_meta_box', 'jis_journal', 'normal', 'high' );
	add_meta_box( 'jis_journal_flags', __( 'Display Options', 'jis-uinpalopo' ), 'jis_render_journal_flags_box', 'jis_journal', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'jis_add_journal_meta_box' );

function jis_render_journal_meta_box( $post ) {
	wp_nonce_field( 'jis_save_journal_meta', 'jis_journal_meta_nonce' );
	$fields = jis_journal_meta_fields();
	echo '<table class="form-table"><tbody>';
	foreach ( $fields as $key => $label ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( in_array( $key, array( 'jis_indexing', 'jis_focus_scope' ), true ) ) {
			echo '<textarea class="large-text" rows="3" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea>';
		} else {
			$type = ( false !== strpos( $key, '_url' ) ) ? 'url' : 'text';
			echo '<input type="' . esc_attr( $type ) . '" class="large-text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" />';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<p class="description">' . esc_html__( 'Leave ISSN / accreditation blank unless you can confirm it from the official journal page — the theme will simply hide a blank field rather than guess.', 'jis-uinpalopo' ) . '</p>';
}

function jis_render_journal_flags_box( $post ) {
	$featured = get_post_meta( $post->ID, 'jis_featured', true );
	$order    = get_post_meta( $post->ID, 'jis_display_order', true );
	echo '<p><label><input type="checkbox" name="jis_featured" value="1" ' . checked( $featured, '1', false ) . ' /> ' . esc_html__( 'Featured journal', 'jis-uinpalopo' ) . '</label></p>';
	echo '<p><label for="jis_display_order">' . esc_html__( 'Display order (lower = earlier)', 'jis-uinpalopo' ) . '</label><br />';
	echo '<input type="number" id="jis_display_order" name="jis_display_order" value="' . esc_attr( $order ? $order : 0 ) . '" class="small-text" /></p>';
}

function jis_save_journal_meta( $post_id ) {
	if ( ! isset( $_POST['jis_journal_meta_nonce'] ) || ! wp_verify_nonce( $_POST['jis_journal_meta_nonce'], 'jis_save_journal_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( array_keys( jis_journal_meta_fields() ) as $key ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $key ] );
		if ( false !== strpos( $key, '_url' ) ) {
			update_post_meta( $post_id, $key, esc_url_raw( $raw ) );
		} elseif ( in_array( $key, array( 'jis_indexing', 'jis_focus_scope' ), true ) ) {
			update_post_meta( $post_id, $key, sanitize_textarea_field( $raw ) );
		} else {
			update_post_meta( $post_id, $key, sanitize_text_field( $raw ) );
		}
	}

	update_post_meta( $post_id, 'jis_featured', isset( $_POST['jis_featured'] ) ? '1' : '' );
	if ( isset( $_POST['jis_display_order'] ) ) {
		update_post_meta( $post_id, 'jis_display_order', (int) $_POST['jis_display_order'] );
	}
}
add_action( 'save_post_jis_journal', 'jis_save_journal_meta' );

/* -------------------------------------------------------------------- */
/*  PUBLICATION META BOX                                                 */
/* -------------------------------------------------------------------- */

function jis_publication_meta_fields() {
	return array(
		'jis_pub_authors' => __( 'Author(s)', 'jis-uinpalopo' ),
		'jis_pub_year'    => __( 'Publication Year', 'jis-uinpalopo' ),
		'jis_pub_volume'  => __( 'Volume', 'jis-uinpalopo' ),
		'jis_pub_issue'   => __( 'Issue / Number', 'jis-uinpalopo' ),
		'jis_pub_doi'     => __( 'DOI (leave blank if none)', 'jis-uinpalopo' ),
		'jis_pub_article_url' => __( 'Link to Original Article (URL)', 'jis-uinpalopo' ),
	);
}

function jis_add_publication_meta_box() {
	add_meta_box( 'jis_publication_details', __( 'Publication Details', 'jis-uinpalopo' ), 'jis_render_publication_meta_box', 'jis_publication', 'normal', 'high' );
	add_meta_box( 'jis_publication_journal', __( 'Belongs to Journal', 'jis-uinpalopo' ), 'jis_render_publication_journal_box', 'jis_publication', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'jis_add_publication_meta_box' );

function jis_render_publication_meta_box( $post ) {
	wp_nonce_field( 'jis_save_publication_meta', 'jis_publication_meta_nonce' );
	$fields = jis_publication_meta_fields();
	echo '<table class="form-table"><tbody>';
	foreach ( $fields as $key => $label ) {
		$value = get_post_meta( $post->ID, $key, true );
		$type  = ( false !== strpos( $key, '_url' ) ) ? 'url' : 'text';
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
		echo '<input type="' . esc_attr( $type ) . '" class="large-text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" /></td></tr>';
	}
	echo '</tbody></table>';
	echo '<p class="description">' . esc_html__( 'Use the Excerpt box below as the article abstract.', 'jis-uinpalopo' ) . '</p>';
}

function jis_render_publication_journal_box( $post ) {
	$selected = (int) get_post_meta( $post->ID, 'jis_pub_journal_id', true );
	$journals = get_posts( array( 'post_type' => 'jis_journal', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
	echo '<select name="jis_pub_journal_id" id="jis_pub_journal_id" class="widefat">';
	echo '<option value="0">' . esc_html__( '— Select journal —', 'jis-uinpalopo' ) . '</option>';
	foreach ( $journals as $j ) {
		echo '<option value="' . esc_attr( $j->ID ) . '" ' . selected( $selected, $j->ID, false ) . '>' . esc_html( get_the_title( $j ) ) . '</option>';
	}
	echo '</select>';
	echo '<p><label><input type="checkbox" name="jis_pub_most_read" value="1" ' . checked( get_post_meta( $post->ID, 'jis_pub_most_read', true ), '1', false ) . ' /> ' . esc_html__( 'Mark as Most Read', 'jis-uinpalopo' ) . '</label></p>';
}

function jis_save_publication_meta( $post_id ) {
	if ( ! isset( $_POST['jis_publication_meta_nonce'] ) || ! wp_verify_nonce( $_POST['jis_publication_meta_nonce'], 'jis_save_publication_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array_keys( jis_publication_meta_fields() ) as $key ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $key ] );
		update_post_meta( $post_id, $key, ( false !== strpos( $key, '_url' ) ) ? esc_url_raw( $raw ) : sanitize_text_field( $raw ) );
	}
	if ( isset( $_POST['jis_pub_journal_id'] ) ) {
		update_post_meta( $post_id, 'jis_pub_journal_id', (int) $_POST['jis_pub_journal_id'] );
	}
	update_post_meta( $post_id, 'jis_pub_most_read', isset( $_POST['jis_pub_most_read'] ) ? '1' : '' );
}
add_action( 'save_post_jis_publication', 'jis_save_publication_meta' );
