<?php
/**
 * Smartcare ACF Options Page & Local JSON Settings
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 1. Setup ACF Local JSON save/load directory
add_filter( 'acf/settings/save_json', 'smartcare_acf_json_save_point' );
function smartcare_acf_json_save_point( $path ) {
	return defined( 'SMARTCARE_DIR' ) ? SMARTCARE_DIR . '/acf-json' : get_template_directory() . '/acf-json';
}

add_filter( 'acf/settings/load_json', 'smartcare_acf_json_load_point' );
function smartcare_acf_json_load_point( $paths ) {
	$json_dir = defined( 'SMARTCARE_DIR' ) ? SMARTCARE_DIR . '/acf-json' : get_template_directory() . '/acf-json';
	$paths[]  = $json_dir;
	return array_unique( $paths );
}

// 2. Register ACF Options Page on acf/init hook
add_action( 'acf/init', 'smartcare_register_acf_options_page', 5 );
function smartcare_register_acf_options_page() {
	if ( function_exists( 'acf_add_options_page' ) ) {
		acf_add_options_page( array(
			'page_title'      => __( 'Smartcare Theme Settings', 'smartcare' ),
			'menu_title'      => __( 'Theme Settings', 'smartcare' ),
			'menu_slug'       => 'smartcare-theme-settings',
			'capability'      => 'edit_posts',
			'redirect'        => false,
			'icon_url'        => 'dashicons-admin-generic',
			'position'        => 59,
			'update_button'   => __( 'Save Changes', 'smartcare' ),
			'updated_message' => __( 'Theme Settings Saved', 'smartcare' ),
		) );
	}
}
