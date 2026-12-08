<?php
/**
 * Template Name: Checkout Template
 * Description: Secure checkout template for Smartcare.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( function_exists( 'woocommerce_checkout' ) ) {
	woocommerce_checkout();
} else {
	echo do_shortcode( '[woocommerce_checkout]' );
}

get_footer();

