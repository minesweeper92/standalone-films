<?php
/**
 * Small helper functions used across templates.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the wordmark — uses custom logo if set, otherwise SVG fallback.
 */
function sf_wordmark( $variant = 'light' ) {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$color = ( 'dark' === $variant ) ? '#0E0E0E' : '#F4EFE6';
	?>
	<a class="sf-wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Standalone Films home">
		<span class="sf-wordmark__main" style="color: <?php echo esc_attr( $color ); ?>">Standalone</span>
		<span class="sf-wordmark__sub">films</span>
	</a>
	<?php
}

/**
 * Default primary nav fallback when no menu is assigned.
 */
function sf_default_primary_menu() {
	$items = [
		'/'         => 'Home',
		'/about/'   => 'About',
		'/films/'   => 'Films',
		'/services/'=> 'Services',
		'/contact/' => 'Contact',
	];
	echo '<ul class="sf-nav__list">';
	foreach ( $items as $url => $label ) {
		printf(
			'<li class="sf-nav__item"><a class="sf-nav__link" href="%s">%s</a></li>',
			esc_url( home_url( $url ) ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}
