<?php
/**
 * Smartcare Theme Setup & Template Router
 *
 * Handles theme supports, navigation menus, custom walker,
 * WooCommerce fragments, and automatic template discovery in /templates/.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. Theme Setup
 */
add_action( 'after_setup_theme', 'smartcare_setup' );
function smartcare_setup() {
	load_theme_textdomain( 'smartcare', SMARTCARE_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );
	add_theme_support( 'woocommerce' );

	register_nav_menus( array(
		'drawer_menu'  => __( 'Drawer Navigation Menu', 'smartcare' ),
		'footer_legal' => __( 'Footer Legal Menu', 'smartcare' ),
	) );
}

/**
 * 2. Automatic Template Router for /templates/ directory
 *
 * Checks if a matching page template exists inside /templates/page-{$slug}.php
 * so custom templates work automatically by slug without requiring dropdown selection.
 */
add_filter( 'template_include', 'smartcare_template_hierarchy_router', 99 );
function smartcare_template_hierarchy_router( $template ) {
	// Blog / Posts Page (Settings > Reading > Posts page) or is_home()
	if ( is_home() ) {
		$articles_tpl = locate_template( array( 'templates/page-articles.php', 'home.php' ) );
		if ( $articles_tpl ) {
			return $articles_tpl;
		}
	}

	// Blog Category, Tag, and Author Archives (never WooCommerce product archives)
	if ( ( is_category() || is_tag() ) || ( is_archive() && ! is_post_type_archive( 'product' ) && ! ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) ) ) {
		$archive_tpl = locate_template( array( 'templates/page-articles.php', 'archive.php' ) );
		if ( $archive_tpl ) {
			return $archive_tpl;
		}
	}

	// Articles Page directly by slug
	if ( is_page( array( 'articles', 'article', 'blog' ) ) ) {
		$articles_tpl = locate_template( array( 'templates/page-articles.php', 'page-articles.php' ) );
		if ( $articles_tpl ) {
			return $articles_tpl;
		}
	}

	// Comparison Page
	if ( is_page( array( 'comparison', 'compare-models' ) ) ) {
		$comp_tpl = locate_template( array( 'templates/page-comparison.php', 'page-comparison.php' ) );
		if ( $comp_tpl ) {
			return $comp_tpl;
		}
	}

	// WooCommerce Shop & Catalog Archives
	if ( ( function_exists( 'is_shop' ) && is_shop() ) ||
	     ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) ||
	     is_page( array( 'shop', 'products' ) ) ) {
		$shop_tpl = locate_template( array( 'templates/page-shop.php', 'woocommerce/archive-product.php' ) );
		if ( $shop_tpl ) {
			return $shop_tpl;
		}
	}

	// WooCommerce Special Endpoints & Template Routing
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		$cart_tpl = locate_template( array( 'templates/page-cart.php', 'page-cart.php' ) );
		if ( $cart_tpl ) {
			return $cart_tpl;
		}
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() ) {
		$checkout_tpl = locate_template( array( 'templates/page-checkout.php', 'page-checkout.php' ) );
		if ( $checkout_tpl ) {
			return $checkout_tpl;
		}
	}
	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$account_tpl = locate_template( array( 'templates/page-my-account.php', 'page-my-account.php' ) );
		if ( $account_tpl ) {
			return $account_tpl;
		}
	}

	if ( is_page() && ! is_front_page() ) {
		$post = get_post();
		if ( $post ) {
			// Check if a template is explicitly chosen
			$custom_tpl = get_page_template_slug( $post );
			if ( ! empty( $custom_tpl ) ) {
				$found = locate_template( array( $custom_tpl, 'templates/' . $custom_tpl ) );
				if ( $found ) {
					return $found;
				}
			}

			// Check for templates/page-{$slug}.php
			$slug = $post->post_name;
			$slug_tpl = locate_template( "templates/page-{$slug}.php" );
			if ( $slug_tpl ) {
				return $slug_tpl;
			}
		}
	}
	return $template;
}

/**
 * 3. Custom Walker for Drawer Menu (.svh-nav)
 */
class Smartcare_Drawer_Walker extends Walker_Nav_Menu {
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item = $data_object;
		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$url   = ! empty( $item->url ) ? esc_url( $item->url ) : '#';

		$badge_html = '';
		$attr_title = ! empty( $item->attr_title ) ? trim( $item->attr_title ) : '';
		$desc       = ! empty( $item->description ) ? trim( $item->description ) : '';

		if ( ! empty( $attr_title ) ) {
			if ( strtoupper( $attr_title ) === 'NEW' ) {
				$badge_html = '<span class="tag">NEW</span>';
			} elseif ( $attr_title === 'HOME' || $attr_title === 'Home' ) {
				$badge_html = '<span class="arr">Home</span>';
			} else {
				$badge_html = '<span class="arr">' . esc_html( $attr_title ) . '</span>';
			}
		} elseif ( ! empty( $desc ) ) {
			if ( strtoupper( $desc ) === 'NEW' ) {
				$badge_html = '<span class="tag">NEW</span>';
			} else {
				$badge_html = '<span class="arr">' . esc_html( $desc ) . '</span>';
			}
		} else {
			if ( strpos( strtolower( $title ), 'home' ) !== false && $url === home_url( '/' ) ) {
				$badge_html = '<span class="arr">Home</span>';
			} else {
				$badge_html = '<span class="arr">&rsaquo;</span>';
			}
		}

		$output .= '<a href="' . $url . '">' . esc_html( $title ) . ' ' . $badge_html . '</a>';
	}
}

/**
 * 4. Dynamic WooCommerce Cart Count Fragment
 */
add_filter( 'woocommerce_add_to_cart_fragments', 'smartcare_cart_count_fragments' );
function smartcare_cart_count_fragments( $fragments ) {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		$count = WC()->cart->get_cart_contents_count();
		$fragments['span#svhCartCount'] = '<span class="count" id="svhCartCount">' . esc_html( $count ) . '</span>';
	}
	return $fragments;
}

/**
 * 5. Allow Smartcare Shop & Comparison Template to Bypass Coming Soon Intercept
 */
add_filter( 'woocommerce_is_store_coming_soon', 'smartcare_bypass_coming_soon_on_shop', 99 );
function smartcare_bypass_coming_soon_on_shop( $is_coming_soon ) {
	if ( ( function_exists( 'is_shop' ) && is_shop() ) || is_page( array( 'shop', 'products', 'comparison', 'compare-models' ) ) ) {
		return false;
	}
	return $is_coming_soon;
}

/**
 * 6. Intelligent Aura-Text Gradient Wrapper for Headings
 *
 * Ensures an H1 heading contains an aura-text gradient span.
 * If the heading already has <span class="aura-text"> or custom HTML, it preserves it untouched.
 * If it is plain text, it automatically wraps key ending word(s) in <span class="aura-text">.
 *
 * @param string $heading Raw or ACF heading string.
 * @return string Heading with aura-text span.
 */
function smartcare_ensure_aura_text( $heading ) {
	if ( empty( $heading ) ) {
		return '';
	}

	$heading_trimmed = trim( $heading );

	// If already contains aura-text class or custom HTML tags, preserve as-is
	if ( false !== strpos( $heading_trimmed, 'aura-text' ) || false !== strpos( $heading_trimmed, 'text-aura-gradient' ) ) {
		return $heading_trimmed;
	}
	if ( $heading_trimmed !== strip_tags( $heading_trimmed ) ) {
		return $heading_trimmed;
	}

	// Plain text: intelligently wrap the key word(s)
	$words = preg_split( '/\s+/', $heading_trimmed );
	$count = count( $words );

	if ( $count <= 1 ) {
		return '<span class="aura-text">' . $heading_trimmed . '</span>';
	} elseif ( 2 === $count ) {
		return $words[0] . ' <span class="aura-text">' . $words[1] . '</span>';
	} else {
		// Wrap last 2 words for phrases with >= 4 words, or last word for 3-word phrases
		$split_idx  = ( $count >= 4 ) ? ( $count - 2 ) : ( $count - 1 );
		$first_part = implode( ' ', array_slice( $words, 0, $split_idx ) );
		$aura_part  = implode( ' ', array_slice( $words, $split_idx ) );
		return $first_part . ' <span class="aura-text">' . $aura_part . '</span>';
	}
}

/**
 * 6. WooCommerce Checkout Fields Optimization
 * Clean placeholders, labels, and Singapore-specific fields layout
 */
add_filter( 'woocommerce_checkout_fields', 'smartcare_customize_checkout_fields', 999 );
function smartcare_customize_checkout_fields( $fields ) {
	// First Name
	if ( isset( $fields['billing']['billing_first_name'] ) ) {
		$fields['billing']['billing_first_name']['label']       = __( 'First Name', 'smartcare' );
		$fields['billing']['billing_first_name']['placeholder'] = __( 'First name (e.g. John)', 'smartcare' );
		$fields['billing']['billing_first_name']['class']       = array( 'form-row-first' );
	}

	// Last Name
	if ( isset( $fields['billing']['billing_last_name'] ) ) {
		$fields['billing']['billing_last_name']['label']       = __( 'Last Name', 'smartcare' );
		$fields['billing']['billing_last_name']['placeholder'] = __( 'Last name (e.g. Tan)', 'smartcare' );
		$fields['billing']['billing_last_name']['class']       = array( 'form-row-last' );
	}

	// Country: default to SG
	if ( isset( $fields['billing']['billing_country'] ) ) {
		$fields['billing']['billing_country']['default'] = 'SG';
		$fields['billing']['billing_country']['class']   = array( 'form-row-wide' );
	}

	// Street Address 1
	if ( isset( $fields['billing']['billing_address_1'] ) ) {
		$fields['billing']['billing_address_1']['label']       = __( 'Street Address', 'smartcare' );
		$fields['billing']['billing_address_1']['placeholder'] = __( 'House number and street name (e.g. 8 Kaki Bukit Avenue 4)', 'smartcare' );
		$fields['billing']['billing_address_1']['class']       = array( 'form-row-wide' );
	}

	// Street Address 2
	if ( isset( $fields['billing']['billing_address_2'] ) ) {
		$fields['billing']['billing_address_2']['placeholder'] = __( 'Unit / Block / Apartment (e.g. #07-32 Gate 2 Lobby C)', 'smartcare' );
		$fields['billing']['billing_address_2']['class']       = array( 'form-row-wide' );
	}

	// City: for Singapore, provide clean placeholder and default
	if ( isset( $fields['billing']['billing_city'] ) ) {
		$fields['billing']['billing_city']['label']       = __( 'Town / City', 'smartcare' );
		$fields['billing']['billing_city']['placeholder'] = __( 'Singapore', 'smartcare' );
		$fields['billing']['billing_city']['default']     = 'Singapore';
		$fields['billing']['billing_city']['class']       = array( 'form-row-first' );
	}

	// Postcode
	if ( isset( $fields['billing']['billing_postcode'] ) ) {
		$fields['billing']['billing_postcode']['label']       = __( 'Singapore Postal Code', 'smartcare' );
		$fields['billing']['billing_postcode']['placeholder'] = __( '6-digit postal code (e.g. 415875)', 'smartcare' );
		$fields['billing']['billing_postcode']['class']       = array( 'form-row-last' );
	}

	// Phone: Required for delivery & WhatsApp coordination
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['label']       = __( 'Phone / WhatsApp', 'smartcare' );
		$fields['billing']['billing_phone']['placeholder'] = __( 'Mobile number (e.g. +65 8818 3211)', 'smartcare' );
		$fields['billing']['billing_phone']['required']    = true;
		$fields['billing']['billing_phone']['class']       = array( 'form-row-first' );
	}

	// Email
	if ( isset( $fields['billing']['billing_email'] ) ) {
		$fields['billing']['billing_email']['label']       = __( 'Email Address', 'smartcare' );
		$fields['billing']['billing_email']['placeholder'] = __( 'Email address (e.g. name@example.com)', 'smartcare' );
		$fields['billing']['billing_email']['class']       = array( 'form-row-last' );
	}

	// Order Notes
	if ( isset( $fields['order']['order_comments'] ) ) {
		$fields['order']['order_comments']['placeholder'] = __( 'Notes about your order, preferred installation date/time or ceiling height...', 'smartcare' );
	}

	return $fields;
}

add_filter( 'woocommerce_billing_fields', 'smartcare_customize_billing_fields', 999 );
function smartcare_customize_billing_fields( $fields ) {
	if ( isset( $fields['billing_first_name'] ) ) {
		$fields['billing_first_name']['label']       = __( 'First Name', 'smartcare' );
		$fields['billing_first_name']['placeholder'] = __( 'First name (e.g. John)', 'smartcare' );
		$fields['billing_first_name']['class']       = array( 'form-row-first' );
	}
	if ( isset( $fields['billing_last_name'] ) ) {
		$fields['billing_last_name']['label']       = __( 'Last Name', 'smartcare' );
		$fields['billing_last_name']['placeholder'] = __( 'Last name (e.g. Tan)', 'smartcare' );
		$fields['billing_last_name']['class']       = array( 'form-row-last' );
	}
	if ( isset( $fields['billing_country'] ) ) {
		$fields['billing_country']['default'] = 'SG';
		$fields['billing_country']['class']   = array( 'form-row-wide' );
	}
	if ( isset( $fields['billing_address_1'] ) ) {
		$fields['billing_address_1']['label']       = __( 'Street Address', 'smartcare' );
		$fields['billing_address_1']['placeholder'] = __( 'House number and street name (e.g. 8 Kaki Bukit Avenue 4)', 'smartcare' );
		$fields['billing_address_1']['class']       = array( 'form-row-wide' );
	}
	if ( isset( $fields['billing_address_2'] ) ) {
		$fields['billing_address_2']['placeholder'] = __( 'Unit / Block / Apartment (e.g. #07-32 Gate 2 Lobby C)', 'smartcare' );
		$fields['billing_address_2']['class']       = array( 'form-row-wide' );
	}
	if ( isset( $fields['billing_city'] ) ) {
		$fields['billing_city']['label']       = __( 'Town / City', 'smartcare' );
		$fields['billing_city']['placeholder'] = __( 'Singapore', 'smartcare' );
		$fields['billing_city']['default']     = 'Singapore';
		$fields['billing_city']['class']       = array( 'form-row-first' );
	}
	if ( isset( $fields['billing_postcode'] ) ) {
		$fields['billing_postcode']['label']       = __( 'Singapore Postal Code', 'smartcare' );
		$fields['billing_postcode']['placeholder'] = __( '6-digit postal code (e.g. 415875)', 'smartcare' );
		$fields['billing_postcode']['class']       = array( 'form-row-last' );
	}
	if ( isset( $fields['billing_phone'] ) ) {
		$fields['billing_phone']['label']       = __( 'Phone / WhatsApp', 'smartcare' );
		$fields['billing_phone']['placeholder'] = __( 'Mobile number (e.g. +65 8818 3211)', 'smartcare' );
		$fields['billing_phone']['required']    = true;
		$fields['billing_phone']['class']       = array( 'form-row-first' );
	}
	if ( isset( $fields['billing_email'] ) ) {
		$fields['billing_email']['label']       = __( 'Email Address', 'smartcare' );
		$fields['billing_email']['placeholder'] = __( 'Email address (e.g. name@example.com)', 'smartcare' );
		$fields['billing_email']['class']       = array( 'form-row-last' );
	}
	return $fields;
}

add_filter( 'woocommerce_default_address_fields', 'smartcare_customize_default_address_fields', 999 );
function smartcare_customize_default_address_fields( $fields ) {
	if ( isset( $fields['address_1'] ) ) {
		$fields['address_1']['placeholder'] = __( 'House number and street name (e.g. 8 Kaki Bukit Avenue 4)', 'smartcare' );
	}
	if ( isset( $fields['address_2'] ) ) {
		$fields['address_2']['placeholder'] = __( 'Unit / Block / Apartment (e.g. #07-32 Gate 2 Lobby C)', 'smartcare' );
	}
	if ( isset( $fields['city'] ) ) {
		$fields['city']['placeholder'] = __( 'Singapore', 'smartcare' );
	}
	if ( isset( $fields['postcode'] ) ) {
		$fields['postcode']['placeholder'] = __( '6-digit postal code (e.g. 415875)', 'smartcare' );
	}
	return $fields;
}

/**
 * Ensure generic link labels (e.g. "Learn more") include visually hidden descriptive context for SEO & accessibility.
 *
 * @param string $text    Visible link text.
 * @param string $context Target item or topic name.
 * @return string Safe HTML link text.
 */
function smartcare_format_descriptive_link_text( $text, $context = '' ) {
	$clean_text    = trim( (string) $text );
	$clean_context = trim( wp_strip_all_tags( (string) $context ) );
	$generic       = array( 'learn more', 'read more', 'more', 'click here', 'click this', 'here', 'this', 'go', 'start', 'right here', 'details', 'view more' );

	if ( '' !== $clean_context && in_array( strtolower( $clean_text ), $generic, true ) ) {
		return esc_html( $clean_text ) . '<span class="sr-only"> ' . esc_html( sprintf( __( 'about %s', 'smartcare' ), $clean_context ) ) . '</span>';
	}

	return esc_html( $clean_text );
}
