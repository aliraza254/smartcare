<?php
/**
 * Smartcare Blog / Articles Index Template
 *
 * Automatically loaded by WordPress when a page is set as the "Posts page"
 * in Settings > Reading, or when viewing the blog index.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$articles_template = locate_template( array( 'templates/page-articles.php', 'page-articles.php' ) );
if ( $articles_template ) {
	load_template( $articles_template );
} else {
	get_template_part( 'templates/page-articles' );
}
