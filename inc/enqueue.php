<?php
/**
 * Enqueue styles and scripts.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	// Google Fonts.
	wp_enqueue_style(
		'sf-google-fonts',
		'https://fonts.googleapis.com/css2?family=Anton&family=Caveat:wght@500;700&family=Inter:wght@300;400;500;600;700;800;900&family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,800&display=swap',
		[],
		null
	);

	wp_enqueue_style(
		'sf-main',
		SF_THEME_URI . '/assets/css/main.css',
		[ 'sf-google-fonts' ],
		SF_THEME_VERSION
	);

	// GSAP + ScrollTrigger (animation engine).
	wp_enqueue_script(
		'sf-gsap',
		'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js',
		[],
		'3.12.5',
		true
	);
	wp_enqueue_script(
		'sf-gsap-scrolltrigger',
		'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js',
		[ 'sf-gsap' ],
		'3.12.5',
		true
	);

	// Lenis smooth-scroll.
	wp_enqueue_script(
		'sf-lenis',
		'https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js',
		[],
		'1.1.13',
		true
	);

	// Theme JS (loads after libs).
	wp_enqueue_script(
		'sf-main',
		SF_THEME_URI . '/assets/js/main.js',
		[ 'sf-gsap', 'sf-gsap-scrolltrigger', 'sf-lenis' ],
		SF_THEME_VERSION,
		true
	);
} );

/**
 * Add preloading hint and DNS prefetch for asset CDNs.
 */
add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	echo '<link rel="dns-prefetch" href="https://cdn.jsdelivr.net">' . "\n";
	echo '<link rel="dns-prefetch" href="https://commondatastorage.googleapis.com">' . "\n";
	echo '<link rel="dns-prefetch" href="https://images.pexels.com">' . "\n";
}, 1 );
