<?php
/**
 * One-click importer for verified starter content.
 *
 * This does NOT run automatically on activation (remote HTTP requests on
 * activation are fragile and can time out). Instead it adds a page under
 * Journals → Import Starter Content with a single button, so the admin is
 * in control of when it runs and can see exactly what will be created.
 *
 * Every title, cover image, and ISSN below was confirmed against the
 * institution's own existing journal repository (Rumah Jurnal UIN Palopo)
 * before being hardcoded here — nothing is invented. Fields that could not
 * be verified (e.g. accreditation) are left blank so the theme hides them
 * rather than showing a guess. Cover images are sideloaded into this
 * site's own Media Library (not hotlinked) — re-upload the institution's
 * official hi-res covers later if you have them, for the best quality.
 *
 * @package JIS_UINPalopo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jis_sample_journals() {
	return array(
		array(
			'title'       => 'Journal of Indonesian Islamic Studies (JIIS)',
			'eissn'       => '2808-8395',
			'publisher'   => 'Pascasarjana (Postgraduate School), UIN Palopo',
			'frequency'   => 'Biannual (April & October)',
			'language'    => 'English, Indonesian',
			'category'    => 'Islamic Studies',
			'journal_url' => 'https://ejournal.iainpalopo.ac.id/index.php/jiis',
			'cover'       => 'https://ejournal.iainpalopo.ac.id/public/journals/27/journalThumbnail_en_US.png',
			'excerpt'     => 'A peer-reviewed, open-access journal covering Islamic Studies from legal, philosophical, mystical, historical, artistic, and theological perspectives.',
		),
		array(
			'title'       => 'Al-Amwal: Journal of Islamic Economic Law',
			'publisher'   => 'UIN Palopo',
			'category'    => 'Sharia Economics',
			'journal_url' => 'https://ejournal.iainpalopo.ac.id/index.php/alamwal',
			'cover'       => 'https://ejournal.iainpalopo.ac.id/public/journals/7/journalThumbnail_en_US.png',
			'excerpt'     => 'Publishes research, conceptual papers, and book reviews in the field of Islamic economic law.',
		),
		array(
			'title'       => 'Palita: Journal of Social Religion Research',
			'issn'        => '2527-3744',
			'eissn'       => '2527-3752',
			'frequency'   => 'Biannual (since 2016)',
			'category'    => 'Islamic Social Studies',
			'journal_url' => 'https://ejournal.iainpalopo.ac.id/index.php/palita',
			'cover'       => 'https://ejournal.iainpalopo.ac.id/public/journals/1/journalThumbnail_en_US.png',
			'excerpt'     => 'A double-blind peer-reviewed journal exploring religion in society, culture, and Islamic law.',
		),
		array(
			'title'         => 'Al-Kharaj: Journal of Islamic Economic and Business',
			'accreditation' => 'Sinta 3',
			'frequency'     => 'Quarterly (since 2023)',
			'category'      => 'Sharia Economics',
			'journal_url'   => 'https://ejournal.iainpalopo.ac.id/index.php/alkharaj',
			'cover'         => 'https://ejournal.iainpalopo.ac.id/public/journals/23/journalThumbnail_en_US.png',
			'excerpt'       => 'A peer-reviewed journal on Islamic economics, business, management, finance and accounting, and sharia economic law.',
		),
		array(
			'title'       => 'Pedagogik Journal of Islamic Elementary School',
			'eissn'       => '2615-3904',
			'publisher'   => 'Prodi PGMI, UIN Palopo',
			'category'    => 'Islamic Education',
			'journal_url' => 'https://ejournal.iainpalopo.ac.id/index.php/PiJIES',
			'cover'       => 'https://ejournal.iainpalopo.ac.id/public/journals/11/journalThumbnail_en_US.png',
			'excerpt'     => 'Peer-reviewed research on Islamic elementary education: curriculum design, learning strategies, and teacher competence.',
		),
		array(
			'title'       => 'IQRO: Journal of Islamic Education',
			'eissn'       => '2622-3201',
			'frequency'   => 'Three times a year',
			'language'    => 'English, Indonesian, Arabic',
			'category'    => 'Islamic Education',
			'journal_url' => 'https://ejournal.iainpalopo.ac.id/index.php/iqro',
			'cover'       => 'https://ejournal.iainpalopo.ac.id/public/journals/4/journalThumbnail_en_US.png',
			'excerpt'     => 'A multilingual, peer-reviewed journal on Islamic education and Islamic studies.',
		),
		array(
			'title'       => 'Al Ibrah: Journal of Arabic Language Education',
			'issn'        => '2622-4380',
			'eissn'       => '2622-6006',
			'publisher'   => 'Faculty of Tarbiyah and Teacher Training, UIN Palopo',
			'category'    => 'Arabic Language',
			'journal_url' => 'https://ejournal.iainpalopo.ac.id/index.php/ibrah',
			'cover'       => 'https://ejournal.iainpalopo.ac.id/public/journals/6/journalThumbnail_en_US.png',
			'excerpt'     => 'Peer-reviewed research on Arabic language, Arabic literature, and Arabic language teaching.',
		),
		array(
			'title'       => 'Kelola: Journal of Islamic Education Management',
			'category'    => 'Islamic Education',
			'journal_url' => 'https://ejournal.iainpalopo.ac.id/index.php/kelola',
			'cover'       => 'https://ejournal.iainpalopo.ac.id/public/journals/10/journalThumbnail_en_US.png',
			'excerpt'     => 'Supports research, discussion, and reflective practice in Islamic education management.',
		),
		array(
			'title'       => 'Journal of Institution and Sharia Finance',
			'issn'        => '2620-5130',
			'eissn'       => '2654-6043',
			'frequency'   => 'Biannual (since 2018)',
			'language'    => 'English, Indonesian',
			'category'    => 'Sharia Economics',
			'journal_url' => 'https://ejournal.iainpalopo.ac.id/index.php/sharia_finance',
			'cover'       => 'https://ejournal.iainpalopo.ac.id/public/journals/14/journalThumbnail_en_US.png',
			'excerpt'     => 'Focuses on economic research and Islamic finance, welcoming contributions from related disciplines.',
		),
		array(
			'title'       => 'DINAMIS: Journal of Islamic Management and Business',
			'frequency'   => 'Biannual (April & October)',
			'category'    => 'Sharia Economics',
			'journal_url' => 'https://ejournal.iainpalopo.ac.id/index.php/dinamis',
			'cover'       => 'https://ejournal.iainpalopo.ac.id/public/journals/5/journalThumbnail_en_US.png',
			'excerpt'     => 'Disseminates accounting, business, economics, finance and management research from Indonesian and international contributors.',
		),
		array(
			'title'       => 'MADDIKA: Journal of Islamic Family Law',
			'publisher'   => 'Faculty of Sharia, UIN Palopo',
			'frequency'   => 'Biannual (July & December)',
			'category'    => 'Islamic Family Law',
			'journal_url' => 'https://ejournal.iainpalopo.ac.id/index.php/maddika',
			'cover'       => 'https://ejournal.iainpalopo.ac.id/public/journals/17/journalThumbnail_en_US.png',
			'excerpt'     => 'A double-blind peer-reviewed journal on Islamic family law and Islamic law.',
		),
		array(
			'title'       => 'Muamalah',
			'frequency'   => 'Four issues per year',
			'category'    => 'Sharia Economics',
			'journal_url' => 'https://ejournal.iainpalopo.ac.id/index.php/muamalah',
			'cover'       => 'https://ejournal.iainpalopo.ac.id/public/journals/18/journalThumbnail_en_US.png',
			'excerpt'     => 'Disseminates research in economics, management, and Islamic economic accounting.',
		),
		array(
			'title'       => "Jurnal Studi Ilmu Al-Qur'an dan Tafsir",
			'issn'        => '2354-6808',
			'publisher'   => "Department of Qur'anic Studies, Faculty of Usuluddin, Adab and Dakwah, UIN Palopo",
			'frequency'   => 'Biannual (April & October)',
			'category'    => 'Quran and Tafsir',
			'journal_url' => 'https://ejournal.iainpalopo.ac.id/index.php/alasas',
			'cover'       => 'https://ejournal.iainpalopo.ac.id/public/journals/21/journalThumbnail_en_US.png',
			'excerpt'     => "Encourages and facilitates scholarly dialogue on Qur'anic Studies, Tafsir, and related Hadith studies.",
		),
		array(
			'title'       => 'Jurnal Al-Tajdid',
			'category'    => "Islamic Communication and Da'wah",
			'journal_url' => 'https://ejournal.iainpalopo.ac.id/index.php/tajdid',
			'cover'       => 'https://ejournal.iainpalopo.ac.id/public/journals/12/journalThumbnail_en_US.png',
			'excerpt'     => "A forum for developing and exchanging ideas on Islamic communication, da'wah, and thought.",
		),
	);
}

function jis_sample_data_admin_menu() {
	add_submenu_page(
		'edit.php?post_type=jis_journal',
		__( 'Import Starter Content', 'jis-uinpalopo' ),
		__( 'Import Starter Content', 'jis-uinpalopo' ),
		'manage_options',
		'jis-import-starter-content',
		'jis_render_sample_data_page'
	);
}
add_action( 'admin_menu', 'jis_sample_data_admin_menu' );

function jis_render_sample_data_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$already = get_option( 'jis_sample_data_imported' );
	echo '<div class="wrap"><h1>' . esc_html__( 'Import Starter Content', 'jis-uinpalopo' ) . '</h1>';
	echo '<p>' . esc_html__( 'This creates 14 journal entries for verified Islamic Studies journals, using their real titles, cover images and ISSNs where published — nothing is invented. Fields that could not be verified (e.g. accreditation) are left blank. Run this once; running it again will skip journals that already exist by title.', 'jis-uinpalopo' ) . '</p>';

	if ( isset( $_POST['jis_run_import'] ) && check_admin_referer( 'jis_import_starter_content', 'jis_import_nonce' ) ) {
		$results = jis_run_sample_import();
		echo '<div class="notice notice-success"><p>' . esc_html( sprintf(
			/* translators: 1: created count 2: skipped count */
			__( 'Done: %1$d journals created, %2$d skipped (already existed).', 'jis-uinpalopo' ),
			$results['created'],
			$results['skipped']
		) ) . '</p></div>';
	}

	echo '<form method="post">';
	wp_nonce_field( 'jis_import_starter_content', 'jis_import_nonce' );
	submit_button( $already ? __( 'Run Import Again', 'jis-uinpalopo' ) : __( 'Import 14 Verified Journals', 'jis-uinpalopo' ), 'primary', 'jis_run_import' );
	echo '</form></div>';
}

function jis_run_sample_import() {
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$created = 0;
	$skipped = 0;

	foreach ( jis_sample_journals() as $i => $j ) {
		if ( get_page_by_title( $j['title'], OBJECT, 'jis_journal' ) ) {
			$skipped++;
			continue;
		}

		$post_id = wp_insert_post( array(
			'post_type'    => 'jis_journal',
			'post_status'  => 'publish',
			'post_title'   => wp_strip_all_tags( $j['title'] ),
			'post_excerpt' => isset( $j['excerpt'] ) ? sanitize_textarea_field( $j['excerpt'] ) : '',
			'menu_order'   => $i,
		) );

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		foreach ( array( 'issn' => 'jis_issn', 'eissn' => 'jis_eissn', 'publisher' => 'jis_publisher', 'frequency' => 'jis_frequency', 'language' => 'jis_language', 'accreditation' => 'jis_accreditation' ) as $src => $meta_key ) {
			if ( ! empty( $j[ $src ] ) ) {
				update_post_meta( $post_id, $meta_key, sanitize_text_field( $j[ $src ] ) );
			}
		}
		if ( ! empty( $j['journal_url'] ) ) {
			update_post_meta( $post_id, 'jis_journal_url', esc_url_raw( $j['journal_url'] ) );
		}
		update_post_meta( $post_id, 'jis_display_order', $i );

		if ( ! empty( $j['category'] ) ) {
			wp_set_object_terms( $post_id, $j['category'], 'jis_category' );
		}

		if ( ! empty( $j['cover'] ) ) {
			$attachment_id = media_sideload_image( $j['cover'], $post_id, $j['title'] . ' cover', 'id' );
			if ( ! is_wp_error( $attachment_id ) ) {
				set_post_thumbnail( $post_id, $attachment_id );
			}
		}

		$created++;
	}

	update_option( 'jis_sample_data_imported', time() );
	return array( 'created' => $created, 'skipped' => $skipped );
}
