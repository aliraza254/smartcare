<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive.
 * Overrides WooCommerce default archive-product.php with the Smartcare dynamic comparison design.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load the dynamic Smartcare shop & comparison template
require SMARTCARE_DIR . '/templates/page-shop.php';
