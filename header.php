<?php
/**
 * Site header.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#0E0E0E">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="sf-skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'standalone-films' ); ?></a>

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
		</nav>
	</div>
</header>

<main id="main" class="sf-main" role="main">
