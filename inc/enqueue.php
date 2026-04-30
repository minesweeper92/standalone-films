<?php
/**
 * Enqueue styles and scripts.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	// Google Fonts — Anton (display), Caveat (hand-drawn accent), Inter (body).
	wp_enqueue_style(
		'sf-google-fonts',
		'https://fonts.googleapis.com/css2?family=Anton&family=Caveat:wght@500;700&family=Inter:wght@300;400;500;600;700&display=swap',
		[],
		null
	);

	wp_enqueue_style(
		'sf-main',
		SF_THEME_URI . '/assets/css/main.css',
		[ 'sf-google-fonts' ],
		SF_THEME_VERSION
	);

	wp_enqueue_script(
		'sf-main',
		SF_THEME_URI . '/assets/js/main.js',
		[],
		SF_THEME_VERSION,
		true
	);
} );
