<?php
/**
 * One-time theme activation setup.
 *
 * Runs after the theme is switched on. Idempotent — safe to re-run.
 * Creates the standard pages, assigns templates, sets the static
 * homepage, and builds the primary + footer menus.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_switch_theme', 'sf_setup_pages_and_menus', 20 );

function sf_setup_pages_and_menus() {
	$pages = [
		'home' => [
			'title'    => 'Home',
			'template' => '', // Default — front-page.php takes over via Reading settings.
		],
		'about' => [
			'title'    => 'About',
			'template' => 'page-about.php',
		],
		'films' => [
			'title'    => 'Films',
			'template' => 'page-films.php',
		],
		'services' => [
			'title'    => 'Services',
			'template' => 'page-services.php',
		],
		'contact' => [
			'title'    => 'Contact',
			'template' => 'page-contact.php',
		],
	];

	$ids = [];

	foreach ( $pages as $slug => $config ) {
		$existing = get_page_by_path( $slug );
		if ( $existing && 'page' === $existing->post_type ) {
			$page_id = $existing->ID;
		} else {
			$page_id = wp_insert_post( [
				'post_title'     => $config['title'],
				'post_name'      => $slug,
				'post_status'    => 'publish',
				'post_type'      => 'page',
				'post_content'   => '',
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			] );
		}

		if ( is_wp_error( $page_id ) || ! $page_id ) {
			continue;
		}

		if ( ! empty( $config['template'] ) ) {
			update_post_meta( $page_id, '_wp_page_template', $config['template'] );
		} else {
			delete_post_meta( $page_id, '_wp_page_template' );
		}

		$ids[ $slug ] = $page_id;
	}

	// Set static homepage.
	if ( ! empty( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $ids['home'] );
	}

	// Build primary + footer menus.
	sf_build_menu( 'Primary', 'primary', $ids );
	sf_build_menu( 'Footer', 'footer', $ids );

	// Site identity.
	if ( '' === get_option( 'blogdescription' ) || 'Just another WordPress site' === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Independent stories, told well.' );
	}
	if ( 'standalonefilms' === strtolower( (string) get_option( 'blogname' ) ) || '' === get_option( 'blogname' ) ) {
		update_option( 'blogname', 'Standalone Films' );
	}

	// Flush rewrite rules so /films/ etc resolve.
	flush_rewrite_rules();
}

/**
 * Create or refresh a nav menu, assign to a theme location.
 */
function sf_build_menu( $name, $location, $page_ids ) {
	$order = [ 'home', 'about', 'films', 'services', 'contact' ];

	$menu = wp_get_nav_menu_object( $name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $name );
	} else {
		$menu_id = $menu->term_id;
	}

	if ( is_wp_error( $menu_id ) || ! $menu_id ) {
		return;
	}

	// Wipe existing items so re-running cleanly rebuilds the menu.
	$existing_items = wp_get_nav_menu_items( $menu_id, [ 'update_post_term_cache' => false ] );
	if ( is_array( $existing_items ) ) {
		foreach ( $existing_items as $item ) {
			wp_delete_post( $item->ID, true );
		}
	}

	foreach ( $order as $slug ) {
		if ( empty( $page_ids[ $slug ] ) ) {
			continue;
		}
		wp_update_nav_menu_item( $menu_id, 0, [
			'menu-item-title'     => get_the_title( $page_ids[ $slug ] ),
			'menu-item-object'    => 'page',
			'menu-item-object-id' => (int) $page_ids[ $slug ],
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
		] );
	}

	// Assign location.
	$locations = get_theme_mod( 'nav_menu_locations', [] );
	if ( ! is_array( $locations ) ) {
		$locations = [];
	}
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}
