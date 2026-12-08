<?php
/**
 * Smartcare Custom Extra JSON-LD Schema & Head Scripts Generator
 *
 * All standard SEO and Schema (Organization, WebSite, WebPage, Breadcrumbs, OpenGraph)
 * are natively managed by Yoast SEO to prevent duplicate schema validation errors.
 *
 * This file handles:
 * 1. Facebook Domain Verification meta tag (Theme Settings).
 * 2. Per-page "Custom Extra JSON-LD Schema / Meta" entered by the admin.
 * 3. Global custom head scripts (<head>) entered in Theme Settings.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_head', 'smartcare_output_custom_schemas_and_head_tags', 5 );
function smartcare_output_custom_schemas_and_head_tags() {
	if ( ! function_exists( 'get_field' ) ) {
		return;
	}

	// 1. Facebook Domain Verification Tag (Theme Settings)
	$fb_verification = get_field( 'fb_domain_verification', 'option' );
	if ( ! empty( $fb_verification ) ) {
		echo '<meta name="facebook-domain-verification" content="' . esc_attr( trim( $fb_verification ) ) . "\" />\n";
	}

	// 2. Page-Specific Custom Extra JSON-LD Schema / Meta
	$page_schema = '';
	if ( is_front_page() || is_page_template( 'front-page.php' ) ) {
		$page_schema = get_field( 'custom_page_schema' );
	} elseif ( is_page( 'faqs' ) || is_page_template( array( 'templates/page-faqs.php', 'page-faqs.php' ) ) ) {
		$page_schema = get_field( 'custom_faq_schema' );
	} elseif ( is_page( 'delivery-policy' ) || is_page_template( array( 'templates/page-delivery-policy.php', 'page-delivery-policy.php' ) ) ) {
		$page_schema = get_field( 'custom_dp_schema' );
	} elseif ( is_home() || is_page( array( 'articles', 'article' ) ) || is_page_template( array( 'templates/page-articles.php', 'page-articles.php' ) ) ) {
		$posts_page_id = (int) get_option( 'page_for_posts' );
		$page_schema   = get_field( 'custom_article_schema', $posts_page_id ?: null );
	} elseif ( is_page( array( 'free-on-site-measurement', 'free-measurement' ) ) || is_page_template( array( 'templates/page-free-measurement.php', 'page-free-measurement.php' ) ) ) {
		$page_schema = get_field( 'custom_meas_schema' );
	} elseif ( is_page( array( 'group-buy-discounts', 'group-buy-deal', 'group-buy' ) ) || is_page_template( array( 'templates/page-group-buy.php', 'page-group-buy.php' ) ) ) {
		$page_schema = get_field( 'custom_gb_schema' );
	} elseif ( is_page( 'installation' ) || is_page_template( array( 'templates/page-installation.php', 'page-installation.php' ) ) ) {
		$page_schema = get_field( 'custom_inst_schema' );
	} elseif ( is_page( 'our-story' ) || is_page_template( array( 'templates/page-our-story.php', 'page-our-story.php' ) ) ) {
		$page_schema = get_field( 'custom_story_schema' );
	} elseif ( is_page( 'our-technology' ) || is_page_template( array( 'templates/page-our-technology.php', 'page-our-technology.php' ) ) ) {
		$page_schema = get_field( 'custom_tech_schema' );
	} elseif ( is_page( 'warranty-registration' ) || is_page_template( array( 'templates/page-warranty-registration.php', 'page-warranty-registration.php' ) ) ) {
		$page_schema = get_field( 'custom_wr_schema' );
	} elseif ( is_page( array( 'refund-returns', 'refund_returns', 'refund-and-returns' ) ) || is_page_template( array( 'templates/page-refund-returns.php', 'page-refund-returns.php' ) ) ) {
		$page_schema = get_field( 'custom_rr_schema' );
	} elseif ( is_page( array( 'terms-conditions', 'terms-and-conditions', 'terms' ) ) || is_page_template( array( 'templates/page-terms-conditions.php', 'page-terms-conditions.php' ) ) ) {
		$page_schema = get_field( 'custom_tc_schema' );
	} elseif ( is_page( array( 'privacy-policy', 'privacy' ) ) || is_page_template( array( 'templates/page-privacy-policy.php', 'page-privacy-policy.php' ) ) ) {
		$page_schema = get_field( 'custom_pp_schema' );
	} elseif ( is_page( 'warranty' ) || is_page_template( array( 'templates/page-warranty.php', 'page-warranty.php' ) ) ) {
		$page_schema = get_field( 'custom_war_schema' );
	} elseif ( is_page( array( 'get-in-touch-with-us', 'get-in-touch', 'contact-us', 'contact' ) ) || is_page_template( array( 'templates/page-get-in-touch-with-us.php', 'page-get-in-touch-with-us.php' ) ) ) {
		$page_schema = get_field( 'custom_ct_schema' );
	} elseif ( is_page( array( 'smartvard-vs-other-brands', 'smartvard-vs-others' ) ) || is_page_template( array( 'templates/page-smartvard-vs-other-brands.php', 'page-smartvard-vs-other-brands.php' ) ) ) {
		$page_schema = get_field( 'custom_cmp_schema' );
	} elseif ( is_page( array( 'comparison', 'compare-models' ) ) || is_page_template( array( 'templates/page-comparison.php', 'page-comparison.php' ) ) ) {
		$comp_page_id = (int) get_queried_object_id();
		$page_schema  = get_field( 'custom_comp_schema', $comp_page_id ?: false );
	} elseif ( is_page( array( 'shop', 'products' ) ) || is_page_template( array( 'templates/page-shop.php', 'page-shop.php' ) ) || ( function_exists( 'is_shop' ) && is_shop() ) || ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) ) {
		$shop_page_id = 0;
		if ( ( function_exists( 'is_shop' ) && is_shop() ) || ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) ) {
			$shop_page_id = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;
		}
		if ( $shop_page_id <= 0 ) {
			$shop_page_id = (int) get_queried_object_id();
		}
		if ( $shop_page_id <= 0 ) {
			$shop_page_obj = get_page_by_path( 'products' ) ?: get_page_by_path( 'shop' );
			$shop_page_id  = $shop_page_obj ? (int) $shop_page_obj->ID : 0;
		}
		$page_schema = get_field( 'custom_shop_schema', $shop_page_id > 0 ? $shop_page_id : false );
	} elseif ( ( function_exists( 'is_product' ) && is_product() ) || is_page_template( array( 'templates/page-single-product.php', 'page-single-product.php' ) ) ) {
		$page_schema = get_field( 'custom_product_schema' );
	} else {
		$page_schema = get_field( 'custom_page_schema' );
	}

	if ( ! empty( $page_schema ) ) {
		echo trim( $page_schema ) . "\n";
	}

	// 3. Global Custom Head Scripts (<head>) from Theme Settings
	$global_head = get_field( 'custom_head_scripts', 'option' );
	if ( ! empty( $global_head ) ) {
		echo trim( $global_head ) . "\n";
	}
}
