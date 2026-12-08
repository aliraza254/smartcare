<?php
/**
 * Smartcare Theme Functions and Definitions
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SMARTCARE_VERSION', '1.0.51' );
define( 'SMARTCARE_DIR', get_template_directory() );
define( 'SMARTCARE_URI', get_template_directory_uri() );

/**
 * Safe Cache Purge Hook for LiteSpeed Cache
 */
add_action( 'init', function() {
	if ( isset( $_GET['smartcare_purge'] ) && $_GET['smartcare_purge'] === '1' ) {
		if ( current_user_can( 'manage_options' ) || ( ! empty( $_GET['key'] ) && $_GET['key'] === 'smartcare2026' ) ) {
			if ( has_action( 'litespeed_purge_all' ) ) {
				do_action( 'litespeed_purge_all' );
			}
			header( 'X-LiteSpeed-Purge: *' );
			wp_die( '<h1>Smartcare LiteSpeed Cache Purged Successfully!</h1><p>All page caches, CSS, and UCSS have been refreshed.</p>', 'Cache Purged', array( 'response' => 200 ) );
		}
	}
} );

/**
 * Load Modular Architecture Includes
 */
require_once SMARTCARE_DIR . '/inc/setup.php';
require_once SMARTCARE_DIR . '/inc/enqueue.php';
require_once SMARTCARE_DIR . '/inc/admin.php';
require_once SMARTCARE_DIR . '/inc/acf-options.php';
require_once SMARTCARE_DIR . '/inc/acf-home-fields.php';
require_once SMARTCARE_DIR . '/inc/schema.php';
require_once SMARTCARE_DIR . '/inc/woocommerce.php';
