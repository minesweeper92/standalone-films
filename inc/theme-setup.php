<?php
/**
 * Theme setup — supports, menus, image sizes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'custom-logo', [
		'height'      => 200,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	] );

	register_nav_menus( [
		'primary' => __( 'Primary Menu', 'standalone-films' ),
		'footer'  => __( 'Footer Menu', 'standalone-films' ),
	] );

	add_image_size( 'sf-poster', 720, 1080, true );
	add_image_size( 'sf-still', 1600, 900, true );
	add_image_size( 'sf-still-sm', 800, 450, true );
} );

add_filter( 'document_title_separator', fn() => '·' );

// Cleaner head.
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
