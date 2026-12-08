<?php
/**
 * Template Name: Single Product Preview Template
 * Description: Preview page template for the Apple-style Smartvard Single Product landing page.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( function_exists( 'wc_get_template_part' ) ) {
	wc_get_template_part( 'content', 'single-product' );
} else {
	require SMARTCARE_DIR . '/woocommerce/content-single-product.php';
}

get_footer();
