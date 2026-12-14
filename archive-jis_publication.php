<?php
/**
 * Publications Archive — "Latest Publications" / "Most Read Articles".
 *
 * @package JIS_UINPalopo
 */

get_header();
?>
<section class="jis-page-header">
	<div class="jis-container">
		<h1><?php post_type_archive_title(); ?></h1>
		<p><?php esc_html_e( 'Recent research articles and scholarly contributions across all journals.', 'jis-uinpalopo' ); ?></p>
	</div>
</section>

<?php
$most_read = new WP_Query( array(
	'post_type'      => 'jis_publication',
	'posts_per_page' => 3,
	'meta_key'       => 'jis_pub_most_read',
	'meta_value'     => '1',
) );
if ( $most_read->have_posts() ) :
	?>
	<section class="jis-section jis-section--muted">
		<div class="jis-container">
			<div class="jis-section-head"><h2><?php esc_html_e( 'Most Read Articles', 'jis-uinpalopo' ); ?></h2></div>
			<div class="jis-pub-grid">
				<?php
				while ( $most_read->have_posts() ) :
					$most_read->the_post();
					get_template_part( 'template-parts/publication-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
	<?php
endif;
?>

<section class="jis-section">
	<div class="jis-container">
		<div class="jis-section-head"><h2><?php esc_html_e( 'All Publications', 'jis-uinpalopo' ); ?></h2></div>
		<?php if ( have_posts() ) : ?>
			<div class="jis-pub-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/publication-card' );
				endwhile;
				?>
			</div>
			<?php jis_pagination(); ?>
		<?php else : ?>
			<p class="jis-empty-state"><?php esc_html_e( 'No publications found yet.', 'jis-uinpalopo' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
