<?php
/**
 * Standalone Films — theme bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SF_THEME_VERSION', '0.1.0' );
define( 'SF_THEME_DIR', get_template_directory() );
define( 'SF_THEME_URI', get_template_directory_uri() );

require_once SF_THEME_DIR . '/inc/theme-setup.php';
require_once SF_THEME_DIR . '/inc/enqueue.php';
require_once SF_THEME_DIR . '/inc/post-types.php';
require_once SF_THEME_DIR . '/inc/template-helpers.php';
require_once SF_THEME_DIR . '/inc/meta-boxes.php';
require_once SF_THEME_DIR . '/inc/theme-activation.php';
require_once SF_THEME_DIR . '/inc/seed-content.php';
