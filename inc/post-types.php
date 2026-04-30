<?php
/**
 * Custom post types and taxonomies.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	register_post_type( 'film', [
		'labels'        => [
			'name'               => __( 'Films', 'standalone-films' ),
			'singular_name'      => __( 'Film', 'standalone-films' ),
			'add_new'            => __( 'Add New Film', 'standalone-films' ),
			'add_new_item'       => __( 'Add New Film', 'standalone-films' ),
			'edit_item'          => __( 'Edit Film', 'standalone-films' ),
			'new_item'           => __( 'New Film', 'standalone-films' ),
			'view_item'          => __( 'View Film', 'standalone-films' ),
			'search_items'       => __( 'Search Films', 'standalone-films' ),
			'not_found'          => __( 'No films found', 'standalone-films' ),
			'not_found_in_trash' => __( 'No films in trash', 'standalone-films' ),
			'menu_name'          => __( 'Films', 'standalone-films' ),
		],
		'public'        => true,
		'has_archive'   => 'films',
		'rewrite'       => [ 'slug' => 'films' ],
		'menu_icon'     => 'dashicons-format-video',
		'menu_position' => 5,
		'supports'      => [ 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ],
		'show_in_rest'  => true,
	] );

	register_taxonomy( 'film_category', 'film', [
		'labels'            => [
			'name'          => __( 'Film Categories', 'standalone-films' ),
			'singular_name' => __( 'Film Category', 'standalone-films' ),
			'menu_name'     => __( 'Categories', 'standalone-films' ),
		],
		'public'            => true,
		'hierarchical'      => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => [ 'slug' => 'films/category' ],
	] );
} );

// Seed default categories on theme activation.
add_action( 'after_switch_theme', function () {
	$terms = [
		'reel'        => 'Content & Reels',
		'short-film'  => 'Short Films',
		'series'      => 'Series',
		'feature'     => 'Feature Films',
	];
	foreach ( $terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'film_category' ) ) {
			wp_insert_term( $name, 'film_category', [ 'slug' => $slug ] );
		}
	}
	flush_rewrite_rules();
} );
