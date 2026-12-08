<?php
/**
 * Template Name: Shopping Cart Template
 * Description: Shopping cart template for Smartcare.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( function_exists( 'woocommerce_cart' ) ) {
	woocommerce_cart();
} else {
	echo do_shortcode( '[woocommerce_cart]' );
}

get_footer();

