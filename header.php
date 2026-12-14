<?php
/**
 * The header for our theme.
 *
 * @package JIS_UINPalopo
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#087A5B">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="jis-skip-link screen-reader-text" href="#jis-main-content"><?php esc_html_e( 'Skip to content', 'jis-uinpalopo' ); ?></a>

<header class="jis-site-header" id="jis-site-header">
	<div class="jis-container jis-header-inner">
		<a class="jis-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="jis-brand-mark" aria-hidden="true">J</span>
			<?php endif; ?>
			<span class="jis-brand-text">
				<span class="jis-brand-name"><?php echo esc_html( get_theme_mod( 'jis_institution_name', get_bloginfo( 'name' ) ) ); ?></span>
				<span class="jis-brand-sub"><?php esc_html_e( 'Journal of Islamic Studies', 'jis-uinpalopo' ); ?></span>
			</span>
		</a>

		<nav class="jis-primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'jis-uinpalopo' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'jis-nav-list',
				'fallback_cb'    => 'jis_default_primary_menu',
			) );
			?>
		</nav>

		<div class="jis-header-actions">
			<button class="jis-search-toggle" type="button" aria-expanded="false" aria-controls="jis-header-search" aria-label="<?php esc_attr_e( 'Search', 'jis-uinpalopo' ); ?>">
				<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="9" cy="9" r="6.5" stroke="currentColor" stroke-width="1.6"/><line x1="13.6" y1="13.6" x2="18" y2="18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
			</button>
			<button class="jis-menu-toggle" type="button" aria-expanded="false" aria-controls="jis-mobile-nav" aria-label="<?php esc_attr_e( 'Open menu', 'jis-uinpalopo' ); ?>">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>

	<div class="jis-header-search" id="jis-header-search" hidden>
		<form role="search" method="get" class="jis-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="jis-search-input"><?php esc_html_e( 'Search journals and publications', 'jis-uinpalopo' ); ?></label>
			<input type="search" id="jis-search-input" name="s" placeholder="<?php esc_attr_e( 'Search journals, articles, authors…', 'jis-uinpalopo' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
			<button type="submit"><?php esc_html_e( 'Search', 'jis-uinpalopo' ); ?></button>
		</form>
	</div>

	<nav class="jis-mobile-nav" id="jis-mobile-nav" aria-label="<?php esc_attr_e( 'Mobile', 'jis-uinpalopo' ); ?>" hidden>
		<?php
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'jis-mobile-nav-list',
			'fallback_cb'    => 'jis_default_primary_menu',
		) );
		?>
	</nav>
</header>

<?php if ( ! is_front_page() ) : ?>
	<div class="jis-container jis-breadcrumb-wrap">
		<?php jis_breadcrumbs(); ?>
	</div>
<?php endif; ?>

<main id="jis-main-content" class="jis-main">
