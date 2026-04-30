<?php
/**
 * Site header.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#0A0A0A">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'sf-loading' ); ?>>
<?php wp_body_open(); ?>

<a class="sf-skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'standalone-films' ); ?></a>

<!-- Preloader -->
<div class="sf-preloader" data-sf-preloader>
	<svg class="sf-preloader__mark" viewBox="0 0 800 220" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
		<text x="400" y="135" text-anchor="middle"
			font-family="'Caveat', cursive" font-weight="700" font-size="170"
			fill="none" stroke="#F4EFE6" stroke-width="2"
			class="sf-preloader__text">Standalone</text>
		<text x="700" y="180" text-anchor="middle"
			font-family="'Inter', sans-serif" font-size="28" letter-spacing="6"
			fill="#B7331C" class="sf-preloader__sub">FILMS</text>
	</svg>
	<div class="sf-preloader__bar" aria-hidden="true"><span></span></div>
</div>

<!-- Film grain overlay -->
<div class="sf-grain" aria-hidden="true"></div>

<!-- Custom cursor -->
<div class="sf-cursor" data-sf-cursor aria-hidden="true">
	<span class="sf-cursor__dot"></span>
	<span class="sf-cursor__ring"></span>
	<span class="sf-cursor__label" data-sf-cursor-label>Watch</span>
</div>

<!-- Page transition curtain -->
<div class="sf-curtain" data-sf-curtain aria-hidden="true"></div>

<header class="sf-header" data-sf-header>
	<div class="sf-container sf-header__inner">
		<div class="sf-header__brand">
			<?php sf_wordmark(); ?>
		</div>

		<button class="sf-header__toggle" aria-expanded="false" aria-controls="sf-primary-nav" data-sf-nav-toggle>
			<span class="sf-header__toggle-bar"></span>
			<span class="sf-header__toggle-bar"></span>
			<span class="sf-header__toggle-bar"></span>
			<span class="sf-sr-only"><?php esc_html_e( 'Toggle navigation', 'standalone-films' ); ?></span>
		</button>

		<nav class="sf-nav" id="sf-primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'standalone-films' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( [
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'sf-nav__list',
					'fallback_cb'    => 'sf_default_primary_menu',
				] );
			} else {
				sf_default_primary_menu();
			}
			?>
			<a class="sf-nav__cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Pitch us</a>
		</nav>
	</div>
</header>

<main id="main" class="sf-main" role="main">
