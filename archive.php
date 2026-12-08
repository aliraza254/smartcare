<?php
/**
 * Smartcare Blog Archive Template
 *
 * Handles category, tag, and author archives for blog posts.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// If WooCommerce archive, let WooCommerce handle it
if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
	$wc_archive = locate_template( array( 'woocommerce/archive-product.php', 'templates/page-shop.php' ) );
	if ( $wc_archive ) {
		load_template( $wc_archive );
		return;
	}
}

$articles_template = locate_template( array( 'templates/page-articles.php', 'page-articles.php' ) );
if ( $articles_template ) {
	load_template( $articles_template );
} else {
	get_template_part( 'templates/page-articles' );
}
