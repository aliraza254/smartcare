<?php
/**
 * Template Name: My Account Template
 * Description: Customer portal and account management template for Smartcare.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
elseif ( function_exists( 'woocommerce_account_content' ) ) :
	woocommerce_account_content();
else :
	echo do_shortcode( '[woocommerce_my_account]' );
endif;

get_footer();
