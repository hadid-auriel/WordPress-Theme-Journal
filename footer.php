</main><!-- .jis-main -->

<footer class="jis-site-footer">
	<div class="jis-container jis-footer-grid">
		<div class="jis-footer-col jis-footer-brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php endif; ?>
			<p class="jis-footer-institution"><?php echo esc_html( get_theme_mod( 'jis_institution_name', get_bloginfo( 'name' ) ) ); ?></p>
			<p class="jis-footer-tagline"><?php echo esc_html( get_theme_mod( 'jis_footer_tagline', '' ) ); ?></p>
		</div>

		<div class="jis-footer-col">
			<h3><?php esc_html_e( 'Quick Links', 'jis-uinpalopo' ); ?></h3>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'jis-footer-list' ) );
			} else {
				echo '<ul class="jis-footer-list">';
				echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'jis-uinpalopo' ) . '</a></li>';
				if ( get_post_type_archive_link( 'jis_journal' ) ) {
					echo '<li><a href="' . esc_url( get_post_type_archive_link( 'jis_journal' ) ) . '">' . esc_html__( 'Journals', 'jis-uinpalopo' ) . '</a></li>';
				}
				if ( get_post_type_archive_link( 'jis_publication' ) ) {
					echo '<li><a href="' . esc_url( get_post_type_archive_link( 'jis_publication' ) ) . '">' . esc_html__( 'Latest Publications', 'jis-uinpalopo' ) . '</a></li>';
				}
				echo '</ul>';
			}
			?>
		</div>

		<div class="jis-footer-col">
			<h3><?php esc_html_e( 'Research Categories', 'jis-uinpalopo' ); ?></h3>
			<ul class="jis-footer-list">
				<?php
				$terms = get_terms( array( 'taxonomy' => 'jis_category', 'hide_empty' => false, 'number' => 8 ) );
				if ( ! is_wp_error( $terms ) ) {
					foreach ( $terms as $term ) {
						echo '<li><a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a></li>';
					}
				}
				?>
			</ul>
		</div>

		<div class="jis-footer-col">
			<h3><?php esc_html_e( 'Contact', 'jis-uinpalopo' ); ?></h3>
			<address class="jis-footer-contact">
				<?php
				$address = get_theme_mod( 'jis_contact_address' );
				$phone   = get_theme_mod( 'jis_contact_phone' );
				$email   = get_theme_mod( 'jis_contact_email' );
				if ( $address ) {
					echo '<p>' . nl2br( esc_html( $address ) ) . '</p>';
				}
				if ( $phone ) {
					echo '<p><a href="tel:' . esc_attr( preg_replace( '/\s+/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a></p>';
				}
				if ( $email ) {
					echo '<p><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a></p>';
				}
				?>
			</address>
			<div class="jis-footer-social">
				<?php
				$socials = array(
					'facebook'  => get_theme_mod( 'jis_social_facebook' ),
					'instagram' => get_theme_mod( 'jis_social_instagram' ),
					'youtube'   => get_theme_mod( 'jis_social_youtube' ),
				);
				foreach ( $socials as $label => $url ) {
					if ( $url ) {
						echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( ucfirst( $label ) ) . '">' . esc_html( ucfirst( $label ) ) . '</a>';
					}
				}
				?>
			</div>
		</div>
	</div>

	<div class="jis-container jis-footer-bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_theme_mod( 'jis_institution_name', get_bloginfo( 'name' ) ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'jis-uinpalopo' ); ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
