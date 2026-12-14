<?php
/**
 * Homepage template.
 *
 * @package JIS_UINPalopo
 */

get_header();

$hero_image     = get_theme_mod( 'jis_hero_image' );
$cta1_url       = get_theme_mod( 'jis_hero_cta1_url' ) ? get_theme_mod( 'jis_hero_cta1_url' ) : get_post_type_archive_link( 'jis_journal' );
$cta2_url       = get_theme_mod( 'jis_hero_cta2_url' ) ? get_theme_mod( 'jis_hero_cta2_url' ) : get_post_type_archive_link( 'jis_publication' );
$journal_count  = wp_count_posts( 'jis_journal' )->publish;
$pub_count      = wp_count_posts( 'jis_publication' )->publish;
$category_count = wp_count_terms( array( 'taxonomy' => 'jis_category', 'hide_empty' => false ) );
?>

<section class="jis-hero">
	<div class="jis-container jis-hero-grid">
		<div class="jis-hero-copy">
			<h1><?php echo esc_html( get_theme_mod( 'jis_hero_title', __( 'Advancing Islamic Scholarship Through Research and Knowledge', 'jis-uinpalopo' ) ) ); ?></h1>
			<p><?php echo esc_html( get_theme_mod( 'jis_hero_subtitle', __( 'Discover scholarly publications, research, and academic contributions in Islamic Studies, Islamic Education, Sharia, and Religious Studies.', 'jis-uinpalopo' ) ) ); ?></p>
			<div class="jis-hero-actions">
				<?php if ( $cta1_url ) : ?>
					<a class="jis-btn jis-btn--primary" href="<?php echo esc_url( $cta1_url ); ?>"><?php echo esc_html( get_theme_mod( 'jis_hero_cta1_label', __( 'Explore Journals', 'jis-uinpalopo' ) ) ); ?></a>
				<?php endif; ?>
				<?php if ( $cta2_url ) : ?>
					<a class="jis-btn jis-btn--ghost" href="<?php echo esc_url( $cta2_url ); ?>"><?php echo esc_html( get_theme_mod( 'jis_hero_cta2_label', __( 'Browse Publications', 'jis-uinpalopo' ) ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<div class="jis-hero-visual" aria-hidden="<?php echo $hero_image ? 'false' : 'true'; ?>">
			<?php if ( $hero_image ) : ?>
				<img src="<?php echo esc_url( $hero_image ); ?>" alt="" loading="eager" fetchpriority="high" width="640" height="640">
			<?php else : ?>
				<svg class="jis-hero-motif" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="<?php esc_attr_e( 'Abstract illustration representing Islamic scholarship', 'jis-uinpalopo' ); ?>">
					<circle cx="200" cy="200" r="150" fill="none" stroke="#087A5B" stroke-width="1.5" opacity="0.25"/>
					<circle cx="200" cy="200" r="110" fill="none" stroke="#087A5B" stroke-width="1.5" opacity="0.35"/>
					<circle cx="200" cy="200" r="70" fill="#087A5B" opacity="0.08"/>
					<path d="M200 90 L222 160 L296 160 L236 204 L258 274 L200 230 L142 274 L164 204 L104 160 L178 160 Z" fill="#087A5B" opacity="0.5"/>
				</svg>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="jis-section" id="journals" aria-labelledby="jis-journals-heading">
	<div class="jis-container">
		<div class="jis-section-head">
			<h2 id="jis-journals-heading"><?php esc_html_e( 'Journal Collection', 'jis-uinpalopo' ); ?></h2>
			<a class="jis-link" href="<?php echo esc_url( get_post_type_archive_link( 'jis_journal' ) ); ?>"><?php esc_html_e( 'View all journals', 'jis-uinpalopo' ); ?> →</a>
		</div>

		<?php
		$journals = new WP_Query( array(
			'post_type'      => 'jis_journal',
			'posts_per_page' => 8,
			'meta_key'       => 'jis_display_order',
			'orderby'        => 'meta_value_num title',
			'order'          => 'ASC',
		) );
		if ( $journals->have_posts() ) :
			echo '<div class="jis-journal-grid">';
			while ( $journals->have_posts() ) :
				$journals->the_post();
				get_template_part( 'template-parts/journal-card' );
			endwhile;
			echo '</div>';
			wp_reset_postdata();
		else :
			echo '<p class="jis-empty-state">' . esc_html__( 'No journals have been added yet. Go to Journals → Import Starter Content, or add one with Journals → Add New.', 'jis-uinpalopo' ) . '</p>';
		endif;
		?>
	</div>
</section>

<section class="jis-section jis-section--muted" aria-labelledby="jis-categories-heading">
	<div class="jis-container">
		<div class="jis-section-head">
			<h2 id="jis-categories-heading"><?php esc_html_e( 'Research Categories', 'jis-uinpalopo' ); ?></h2>
		</div>
		<?php
		$terms = get_terms( array( 'taxonomy' => 'jis_category', 'hide_empty' => false ) );
		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) :
			echo '<div class="jis-category-grid">';
			foreach ( $terms as $term ) {
				printf(
					'<a class="jis-category-tile" href="%s"><span>%s</span><em>%d</em></a>',
					esc_url( get_term_link( $term ) ),
					esc_html( $term->name ),
					(int) $term->count
				);
			}
			echo '</div>';
		endif;
		?>
	</div>
</section>

<section class="jis-section" aria-labelledby="jis-publications-heading">
	<div class="jis-container">
		<div class="jis-section-head">
			<h2 id="jis-publications-heading"><?php esc_html_e( 'Latest Publications', 'jis-uinpalopo' ); ?></h2>
			<a class="jis-link" href="<?php echo esc_url( get_post_type_archive_link( 'jis_publication' ) ); ?>"><?php esc_html_e( 'Browse all publications', 'jis-uinpalopo' ); ?> →</a>
		</div>
		<?php
		$pubs = new WP_Query( array( 'post_type' => 'jis_publication', 'posts_per_page' => 6, 'orderby' => 'date', 'order' => 'DESC' ) );
		if ( $pubs->have_posts() ) :
			echo '<div class="jis-pub-grid">';
			while ( $pubs->have_posts() ) :
				$pubs->the_post();
				get_template_part( 'template-parts/publication-card' );
			endwhile;
			echo '</div>';
			wp_reset_postdata();
		else :
			echo '<p class="jis-empty-state">' . esc_html__( 'No publications yet. Add one under Publications → Add New.', 'jis-uinpalopo' ) . '</p>';
		endif;
		?>
	</div>
</section>

<section class="jis-section jis-section--stats" aria-labelledby="jis-stats-heading">
	<div class="jis-container">
		<h2 id="jis-stats-heading" class="screen-reader-text"><?php esc_html_e( 'Journal Statistics', 'jis-uinpalopo' ); ?></h2>
		<div class="jis-stats-grid">
			<div class="jis-stat"><strong><?php echo esc_html( $journal_count ); ?></strong><span><?php esc_html_e( 'Journals', 'jis-uinpalopo' ); ?></span></div>
			<div class="jis-stat"><strong><?php echo esc_html( $pub_count ); ?></strong><span><?php esc_html_e( 'Publications', 'jis-uinpalopo' ); ?></span></div>
			<div class="jis-stat"><strong><?php echo esc_html( $category_count ); ?></strong><span><?php esc_html_e( 'Research Categories', 'jis-uinpalopo' ); ?></span></div>
		</div>
	</div>
</section>

<?php
$announcements = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'orderby' => 'date', 'order' => 'DESC' ) );
if ( $announcements->have_posts() ) :
	?>
	<section class="jis-section jis-section--muted" aria-labelledby="jis-announcements-heading">
		<div class="jis-container">
			<div class="jis-section-head">
				<h2 id="jis-announcements-heading"><?php esc_html_e( 'Academic Announcements', 'jis-uinpalopo' ); ?></h2>
			</div>
			<div class="jis-announcement-list">
				<?php
				while ( $announcements->have_posts() ) :
					$announcements->the_post();
					?>
					<a class="jis-announcement" href="<?php the_permalink(); ?>">
						<span class="jis-announcement-date"><?php echo esc_html( get_the_date() ); ?></span>
						<span class="jis-announcement-title"><?php the_title(); ?></span>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
	<?php
endif;
?>

<?php get_footer(); ?>
