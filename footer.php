<?php
/**
 * Site footer.
 */
?>
</main>

<footer class="sf-footer">
	<div class="sf-container sf-footer__inner">
		<div class="sf-footer__brand">
			<?php sf_wordmark(); ?>
			<p class="sf-footer__tagline">Independent stories, told well.</p>
		</div>

		<nav class="sf-footer__nav" aria-label="<?php esc_attr_e( 'Footer', 'standalone-films' ); ?>">
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu( [
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'sf-footer__list',
					'depth'          => 1,
					'fallback_cb'    => 'sf_default_primary_menu',
				] );
			} else {
				sf_default_primary_menu();
			}
			?>
		</nav>

		<div class="sf-footer__meta">
			<p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> Standalone Films. All rights reserved.</p>
			<ul class="sf-footer__social" aria-label="Social links">
				<li><a href="#" aria-label="Instagram">Instagram</a></li>
				<li><a href="#" aria-label="YouTube">YouTube</a></li>
				<li><a href="#" aria-label="Vimeo">Vimeo</a></li>
				<li><a href="#" aria-label="LinkedIn">LinkedIn</a></li>
			</ul>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
