<?php



/**



 * The template for displaying product content in the single-product.php template.



 * Combines the Top Product Configurator & Purchasing Area from old theme with the Apple-style dark mode landing page.



 *



 * @package Smartcare



 */







if ( ! defined( 'ABSPATH' ) ) {



	exit;



}







global $product, $post;







// Prevent recursive calls if the_content invokes single product template



static $smartcare_rendering = false;



if ( $smartcare_rendering ) {



	return;



}







if ( empty( $product ) || ! is_a( $product, 'WC_Product' ) ) {



	$current_id = get_the_ID();



	if ( wp_is_post_revision( $current_id ) ) {



		$current_id = wp_get_post_parent_id( $current_id );



	}



	if ( empty( $current_id ) && ! empty( $_GET['post'] ) ) {



		$current_id = absint( $_GET['post'] );



	}



	if ( empty( $current_id ) && ! empty( $post->ID ) ) {



		$current_id = $post->ID;



	}



	if ( $current_id ) {



		$product = wc_get_product( $current_id );



	}



}







if ( ! $product ) {



	return;



}







$GLOBALS['product'] = $product;







$product_id      = $product->get_id();



$product_title   = $product->get_name();



$is_variable     = $product->is_type( 'variable' );



$is_in_stock     = $product->is_in_stock();



$currency_symbol = get_woocommerce_currency_symbol();



$currency_code   = get_woocommerce_currency();







// Price determination



$display_price_val = floatval( $product->get_price() );



$regular_price_val = floatval( $product->get_regular_price() );







if ( $is_variable && ( empty( $display_price_val ) || $display_price_val <= 0 ) ) {



	$min_price   = floatval( $product->get_variation_price( 'min' ) );



	$min_regular = floatval( $product->get_variation_regular_price( 'min' ) );



	if ( $min_price > 0 ) {



		$display_price_val = $min_price;



		$regular_price_val = $min_regular ?: $min_price;



	}



}



$has_sale = ( $product->is_on_sale() && $regular_price_val > $display_price_val );







// 3D Model Settings (ACF) - Dynamic Variation Support



if ( ! function_exists( 'smartcare_extract_file_url' ) ) {



	function smartcare_extract_file_url( $val ) {



		if ( empty( $val ) ) return '';



		if ( is_string( $val ) ) {



			if ( is_numeric( $val ) ) {



				$u = wp_get_attachment_url( intval( $val ) );



				if ( $u ) return $u;



			}



			return trim( $val );



		}



		if ( is_array( $val ) && ! empty( $val['url'] ) ) {



			return trim( (string) $val['url'] );



		}



		if ( is_numeric( $val ) ) {



			$u = wp_get_attachment_url( intval( $val ) );



			if ( $u ) return $u;



		}



		return '';



	}



}







$enable_3d_viewer = function_exists( 'get_field' ) ? get_field( 'enable_3d_viewer', $product_id ) : false;



$raw_black        = function_exists( 'get_field' ) ? get_field( 'product_3d_model_file', $product_id ) : '';



if ( empty( $raw_black ) && function_exists( 'get_field' ) ) {



	$raw_black = get_field( 'product_3d_model_file_black', $product_id );



}



$model_file_black = smartcare_extract_file_url( $raw_black );



if ( ! empty( $model_file_black ) && strpos( $model_file_black, 'X6PRO-B-3D-compressed.glb' ) !== false ) {



	$model_file_black = str_replace( 'X6PRO-B-3D-compressed.glb', 'X6PRO-B-3D-ultra.glb', $model_file_black );



}







$raw_white        = function_exists( 'get_field' ) ? get_field( 'product_3d_model_file_white', $product_id ) : '';



$model_file_white = smartcare_extract_file_url( $raw_white );



if ( ! empty( $model_file_white ) && strpos( $model_file_white, 'X6PRO-W-3D-compressed.glb' ) !== false ) {



	$model_file_white = str_replace( 'X6PRO-W-3D-compressed.glb', 'X6PRO-W-3D-ultra.glb', $model_file_white );



}







// Fallback model if none configured



$theme_model_path = get_template_directory() . '/assets/models/helios_glb.glb';



$theme_model_url  = get_template_directory_uri() . '/assets/models/helios_glb.glb';







if ( empty( $model_file_black ) && file_exists( $theme_model_path ) ) {



	$model_file_black = $theme_model_url;



}







if ( empty( $model_file_white ) ) {



	$model_file_white = $model_file_black;



}







// Verify which variation files actually exist



$has_black_model   = ! empty( $model_file_black );



$has_white_model   = ! empty( $model_file_white );



$has_3d_variations = ( $has_black_model && $has_white_model );



$has_3d_model      = ( ! empty( $enable_3d_viewer ) && ( $has_black_model || $has_white_model ) );







if ( $has_black_model ) {



	$default_3d_model_url   = $model_file_black;



	$default_3d_model_color = 'black';



} elseif ( $has_white_model ) {



	$default_3d_model_url   = $model_file_white;



	$default_3d_model_color = 'white';



} else {



	$default_3d_model_url   = '';



	$default_3d_model_color = '';



}







$model_poster_acf = function_exists( 'get_field' ) ? get_field( 'product_3d_poster', $product_id ) : '';







// Installation Guide Field (ACF)



$raw_guide_img            = function_exists( 'get_field' ) ? get_field( 'installation_guide_image', $product_id ) : '';



$installation_guide_image = smartcare_extract_file_url( $raw_guide_img );



if ( empty( $installation_guide_image ) ) {



	$installation_guide_image = 'https://178smartcare.sg/wp-content/uploads/installation-guide-x6pro.jpg';



}







// Payment Methods Popups Settings (ACF Theme Settings Options Page)



$grab_title       = function_exists( 'get_field' ) ? ( get_field( 'grab_title', 'option' ) ?: 'PayLater by Grab' ) : 'PayLater by Grab';



$grab_subtitle    = function_exists( 'get_field' ) ? ( get_field( 'grab_subtitle', 'option' ) ?: 'With PayLater, get what you need now and pay later' ) : 'With PayLater, get what you need now and pay later';



$grab_col1_title  = function_exists( 'get_field' ) ? ( get_field( 'grab_col1_title', 'option' ) ?: 'Spread your bill without interest' ) : 'Spread your bill without interest';



$grab_col1_text   = function_exists( 'get_field' ) ? ( get_field( 'grab_col1_text', 'option' ) ?: 'With 4 monthly interest-free instalments, we give you more time to pay in smaller amounts.' ) : 'With 4 monthly interest-free instalments, we give you more time to pay in smaller amounts.';



$grab_col2_title  = function_exists( 'get_field' ) ? ( get_field( 'grab_col2_title', 'option' ) ?: 'No hidden charges, free to use' ) : 'No hidden charges, free to use';



$grab_col2_text   = function_exists( 'get_field' ) ? ( get_field( 'grab_col2_text', 'option' ) ?: 'Automatic repayments ensures you won\'t miss any payments.' ) : 'Automatic repayments ensures you won\'t miss any payments.';



$grab_col3_title  = function_exists( 'get_field' ) ? ( get_field( 'grab_col3_title', 'option' ) ?: 'Fast and secure Checkout in 2 taps.' ) : 'Fast and secure Checkout in 2 taps.';



$grab_col3_text   = function_exists( 'get_field' ) ? ( get_field( 'grab_col3_text', 'option' ) ?: 'Set up in 2 minutes without having to save card details on multiple shopping sites anymore.' ) : 'Set up in 2 minutes without having to save card details on multiple shopping sites anymore.';



$grab_btn_text    = function_exists( 'get_field' ) ? ( get_field( 'grab_button_text', 'option' ) ?: 'Learn more' ) : 'Learn more';



$grab_btn_link    = function_exists( 'get_field' ) ? ( get_field( 'grab_button_link', 'option' ) ?: 'https://www.grab.com/sg/paylater/' ) : 'https://www.grab.com/sg/paylater/';







$atome_title      = function_exists( 'get_field' ) ? ( get_field( 'atome_title', 'option' ) ?: 'Buy now, pay later with Atome' ) : 'Buy now, pay later with Atome';



$atome_subtitle   = function_exists( 'get_field' ) ? ( get_field( 'atome_subtitle', 'option' ) ?: 'Split your bill into 3 equal zero-interest monthly payments.' ) : 'Split your bill into 3 equal zero-interest monthly payments.';



$atome_col1_title = function_exists( 'get_field' ) ? ( get_field( 'atome_col1_title', 'option' ) ?: '3 Easy Payments' ) : '3 Easy Payments';



$atome_col1_text  = function_exists( 'get_field' ) ? ( get_field( 'atome_col1_text', 'option' ) ?: 'Pay only 1/3 today, and the rest automatically over the next 2 months.' ) : 'Pay only 1/3 today, and the rest automatically over the next 2 months.';



$atome_col2_title = function_exists( 'get_field' ) ? ( get_field( 'atome_col2_title', 'option' ) ?: '0% Interest' ) : '0% Interest';



$atome_col2_text  = function_exists( 'get_field' ) ? ( get_field( 'atome_col2_text', 'option' ) ?: '0% interest and no hidden admin fees whenever you pay on time.' ) : '0% interest and no hidden admin fees whenever you pay on time.';



$atome_col3_title = function_exists( 'get_field' ) ? ( get_field( 'atome_col3_title', 'option' ) ?: 'Fast & Seamless' ) : 'Fast & Seamless';



$atome_col3_text  = function_exists( 'get_field' ) ? ( get_field( 'atome_col3_text', 'option' ) ?: 'Link your debit or credit card for automated hassle-free checkout.' ) : 'Link your debit or credit card for automated hassle-free checkout.';



$atome_btn_text   = function_exists( 'get_field' ) ? ( get_field( 'atome_button_text', 'option' ) ?: 'Learn more' ) : 'Learn more';



$atome_btn_link   = function_exists( 'get_field' ) ? ( get_field( 'atome_button_link', 'option' ) ?: 'https://www.atome.sg/' ) : 'https://www.atome.sg/';







// Images & Gallery (WooCommerce Default)



$featured_img_url  = wp_get_attachment_image_url( $product->get_image_id(), 'full' );



if ( empty( $featured_img_url ) ) {



	$featured_img_url = function_exists( 'wc_placeholder_img_src' ) ? wc_placeholder_img_src( 'woocommerce_single' ) : '';



}



$gallery_image_ids = $product->get_gallery_image_ids();







$all_images = array();



if ( ! empty( $featured_img_url ) ) {



	$all_images[] = array(



		'thumb' => wp_get_attachment_image_url( $product->get_image_id(), 'large' ) ?: wp_get_attachment_image_url( $product->get_image_id(), 'medium' ) ?: $featured_img_url,



		'full'  => $featured_img_url,



		'alt'   => $product_title,



	);



}



if ( ! empty( $gallery_image_ids ) && is_array( $gallery_image_ids ) ) {



	foreach ( $gallery_image_ids as $g_id ) {



		$g_thumb = wp_get_attachment_image_url( $g_id, 'large' ) ?: wp_get_attachment_image_url( $g_id, 'medium' );



		$g_full  = wp_get_attachment_image_url( $g_id, 'full' );



		if ( $g_full ) {



			$all_images[] = array(



				'thumb' => $g_thumb ? $g_thumb : $g_full,



				'full'  => $g_full,



				'alt'   => get_post_meta( $g_id, '_wp_attachment_image_alt', true ) ?: $product_title,



			);



		}



	}



}







// Variations Data



$available_variations = $is_variable ? $product->get_available_variations() : array();



$variations_json      = wp_json_encode( $available_variations );



$variations_attr      = function_exists( 'wc_esc_json' ) ? wc_esc_json( $variations_json ) : _wp_specialchars( $variations_json, ENT_QUOTES, 'UTF-8', true );







// Determine initial default variation ID (Rule: Always prioritize Black if present)
$default_variation_id  = 0;
$default_variation_obj = null;
$default_color_val     = '';

if ( $is_variable && ! empty( $available_variations ) ) {
	// 1. Priority: Find Black variation (Matte Black, Black, Midnight Black, Graphite)
	foreach ( $available_variations as $var_data ) {
		if ( ! empty( $var_data['attributes'] ) ) {
			foreach ( $var_data['attributes'] as $attr_k => $attr_v ) {
				if ( false !== stripos( $attr_k, 'color' ) || false !== stripos( $attr_k, 'colour' ) ) {
					if ( false !== stripos( $attr_v, 'black' ) || false !== stripos( $attr_v, 'graphite' ) ) {
						$default_variation_id  = $var_data['variation_id'];
						$default_variation_obj = $var_data;
						$default_color_val     = $attr_v;
						break 2;
					}
				}
			}
		}
	}

	// 2. If no black variation, check WooCommerce default_attributes
	if ( empty( $default_variation_id ) ) {
		$default_attributes = $product->get_default_attributes();
		if ( ! empty( $default_attributes ) ) {
			foreach ( $available_variations as $var_data ) {
				$match_default = true;
				foreach ( $default_attributes as $d_key => $d_val ) {
					$check_key = 'attribute_' . sanitize_title( $d_key );
					if ( isset( $var_data['attributes'][ $check_key ] ) && $var_data['attributes'][ $check_key ] !== '' && $var_data['attributes'][ $check_key ] !== $d_val ) {
						$match_default = false;
						break;
					}
				}
				if ( $match_default ) {
					$default_variation_id  = $var_data['variation_id'];
					$default_variation_obj = $var_data;
					foreach ( $var_data['attributes'] as $attr_k => $attr_v ) {
					if ( false !== stripos( $attr_k, 'color' ) || false !== stripos( $attr_k, 'colour' ) ) {
							$default_color_val = $attr_v;
							break;
						}
					}
					break;
				}
			}
		}
	}

	// 3. Fallback to first available variation
	if ( empty( $default_variation_id ) && ! empty( $available_variations[0]['variation_id'] ) ) {
		$default_variation_id  = $available_variations[0]['variation_id'];
		$default_variation_obj = $available_variations[0];
		if ( ! empty( $default_variation_obj['attributes'] ) ) {
			foreach ( $default_variation_obj['attributes'] as $attr_k => $attr_v ) {
				if ( false !== stripos( $attr_k, 'color' ) || false !== stripos( $attr_k, 'colour' ) ) {
					$default_color_val = $attr_v;
					break;
				}
			}
		}
	}

	// Sync initial stage featured image with default variation
	if ( ! empty( $default_variation_obj['image']['src'] ) ) {
		$featured_img_url = $default_variation_obj['image']['src'];
	}
}

// Load all assigned product attributes (variation attributes & add-on attributes)



$variation_attributes   = $is_variable ? $product->get_variation_attributes() : array();



$all_product_attributes = $product->get_attributes();



$attributes             = array();







if ( ! empty( $all_product_attributes ) ) {



	foreach ( $all_product_attributes as $attr_key => $attr_obj ) {



		if ( is_a( $attr_obj, 'WC_Product_Attribute' ) ) {



			$attr_name = $attr_obj->get_name();



			if ( $attr_obj->is_taxonomy() ) {



				$terms = wc_get_product_terms(



					$product_id,



					$attr_name,



					array(



						'fields'  => 'all',



						'orderby' => 'menu_order',



						'order'   => 'ASC',



					)



				);



				$term_items = array();



				if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {



					$valid_slugs = isset( $variation_attributes[ $attr_name ] ) ? (array) $variation_attributes[ $attr_name ] : array();



					foreach ( $terms as $t ) {



						if ( empty( $valid_slugs ) || in_array( $t->slug, $valid_slugs, true ) || in_array( $t->name, $valid_slugs, true ) ) {



							$price = function_exists( 'smartcare_extract_option_price' ) ? smartcare_extract_option_price( $t->name ) : 0;



							$term_items[] = array(



								'slug'       => $t->slug,



								'name'       => $t->name,



								'menu_order' => isset( $t->menu_order ) ? intval( $t->menu_order ) : 0,



								'price'      => $price,



							);



						}



					}



					usort( $term_items, function( $a, $b ) {



						if ( $a['menu_order'] !== $b['menu_order'] ) {



							return $a['menu_order'] - $b['menu_order'];



						}



						return $a['price'] - $b['price'];



					});



				}



				$attributes[ $attr_name ] = ! empty( $term_items ) ? $term_items : $attr_obj->get_options();



			} else {



				$raw_opts   = $attr_obj->get_options();



				$term_items = array();



				if ( is_array( $raw_opts ) ) {



					foreach ( $raw_opts as $o ) {



						$price = function_exists( 'smartcare_extract_option_price' ) ? smartcare_extract_option_price( $o ) : 0;



						$term_items[] = array(



							'slug'       => $o,



							'name'       => $o,



							'menu_order' => 0,



							'price'      => $price,



						);



					}



					usort( $term_items, function( $a, $b ) {



						return $a['price'] - $b['price'];



					});



				}



				$attributes[ $attr_name ] = ! empty( $term_items ) ? $term_items : $raw_opts;



			}



		}



	}



}







if ( empty( $attributes ) && ! empty( $variation_attributes ) ) {



	$attributes = $variation_attributes;



}







// Phone / WhatsApp



$global_phone = function_exists( 'get_field' ) ? get_field( 'header_phone_number', 'option' ) : '+6588183211';



$clean_phone  = preg_replace( '/[^0-9]/', '', $global_phone ?: '6588183211' );



$wa_url       = 'https://wa.me/' . $clean_phone . '?text=' . rawurlencode( 'Hi, I am interested in Smartvard ' . $product_title );







// Helper to determine if a color hex is visually light

if ( ! function_exists( 'smartcare_is_light_color' ) ) {

	function smartcare_is_light_color( $hex ) {

		$hex = ltrim( (string) $hex, '#' );

		if ( strlen( $hex ) === 3 ) {

			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];

		}

		if ( strlen( $hex ) !== 6 ) {

			return false;

		}

		$r = hexdec( substr( $hex, 0, 2 ) );

		$g = hexdec( substr( $hex, 2, 2 ) );

		$b = hexdec( substr( $hex, 4, 2 ) );

		$yiq = ( ( $r * 299 ) + ( $g * 587 ) + ( $b * 114 ) ) / 1000;

		return ( $yiq >= 165 );

	}

}



// Helper to determine exact swatch hex color from ACF finishes or smart detection

if ( ! function_exists( 'smartcare_get_swatch_color' ) ) {

	function smartcare_get_swatch_color( $name, $slug, $product_id = 0 ) {

		$name_lower = strtolower( trim( (string) $name ) );

		$slug_lower = strtolower( trim( (string) $slug ) );



		// 1. Look up custom hex from ACF Tab 4 ("4. Finishes & Swatches" - product_finishes repeater)
		if ( $product_id && function_exists( 'get_field' ) ) {
			$finishes_data = get_field( 'product_finishes', $product_id );
			if ( ! empty( $finishes_data ) && is_array( $finishes_data ) ) {
				foreach ( $finishes_data as $f_item ) {
					$f_id   = strtolower( trim( (string) ( isset( $f_item['finish_id'] ) ? $f_item['finish_id'] : '' ) ) );
					$f_name = strtolower( trim( (string) ( isset( $f_item['finish_name'] ) ? $f_item['finish_name'] : '' ) ) );
					$f_hex  = trim( (string) ( isset( $f_item['finish_color_hex'] ) ? $f_item['finish_color_hex'] : '' ) );

					if ( ! empty( $f_hex ) ) {
						if ( ( ! empty( $f_id ) && ( $f_id === $slug_lower || false !== strpos( $slug_lower, $f_id ) ) ) ||
						     ( ! empty( $f_name ) && ( $f_name === $name_lower || false !== strpos( $name_lower, $f_name ) ) ) ) {
							return $f_hex;
						}
					}
				}
			}
		}



		// 2. Intelligent Smart Color Detection

		if ( false !== strpos( $name_lower, 'white' ) || false !== strpos( $slug_lower, 'white' ) ) {

			return '#ffffff';

		}

		if ( false !== strpos( $name_lower, 'black' ) || false !== strpos( $slug_lower, 'black' ) || false !== strpos( $name_lower, 'graphite' ) ) {

			return '#18181b';

		}

		if ( false !== strpos( $name_lower, 'grey' ) || false !== strpos( $name_lower, 'gray' ) || false !== strpos( $slug_lower, 'grey' ) || false !== strpos( $slug_lower, 'gray' ) ) {

			return '#64748b';

		}

		if ( false !== strpos( $name_lower, 'silver' ) || false !== strpos( $slug_lower, 'silver' ) ) {

			return '#94a3b8';

		}

		if ( false !== strpos( $name_lower, 'gold' ) || false !== strpos( $slug_lower, 'gold' ) ) {

			return '#d4af37';

		}

		if ( false !== strpos( $name_lower, 'rose' ) || false !== strpos( $name_lower, 'pink' ) ) {

			return '#b76e79';

		}

		if ( false !== strpos( $name_lower, 'blue' ) || false !== strpos( $slug_lower, 'blue' ) || false !== strpos( $name_lower, 'navy' ) ) {

			return '#1e3a8a';

		}



		return '#1e293b';

	}

}



// Helper to extract YouTube video ID from any format



if ( ! function_exists( 'smartcare_get_youtube_id' ) ) {



	function smartcare_get_youtube_id( $url ) {



		if ( empty( $url ) ) {



			return '';



		}



		$pattern = '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i';



		if ( preg_match( $pattern, $url, $match ) ) {



			return $match[1];



		}



		return '';



	}



}







// Helper for multi-line technical spec values



if ( ! function_exists( 'smartcare_format_spec_value' ) ) {



	function smartcare_format_spec_value( $val ) {



		if ( empty( $val ) ) {



			return '';



		}



		$lines = preg_split( '/\r\n|\r|\n/', trim( $val ) );



		if ( count( $lines ) > 1 ) {



			$output = '<ul class="list-disc list-inside space-y-1.5 font-normal text-sm sm:text-base">';



			foreach ( $lines as $line ) {



				$line = trim( $line );



				if ( empty( $line ) ) continue;



				$line = ltrim( $line, "•*- \t\n\r\0\x0B" );



				$output .= '<li>' . wp_kses_post( $line ) . '</li>';



			}



			$output .= '</ul>';



			return $output;



		}



		return nl2br( wp_kses_post( $val ) );



	}



}







// Tab 1: Modern Design (Hero Overview)



$hero_headline   = function_exists( 'get_field' ) ? get_field( 'hero_headline', $product_id ) : '';



$hero_subhead    = function_exists( 'get_field' ) ? get_field( 'hero_subheadline', $product_id ) : '';



$hero_btn1_text  = function_exists( 'get_field' ) ? get_field( 'hero_btn_explore_text', $product_id ) : '';



$hero_btn1_link  = function_exists( 'get_field' ) ? get_field( 'hero_btn_explore_link', $product_id ) : '#models';



$hero_btn2_text  = function_exists( 'get_field' ) ? get_field( 'hero_btn_finishes_text', $product_id ) : '';



$hero_btn2_link  = function_exists( 'get_field' ) ? get_field( 'hero_btn_finishes_link', $product_id ) : '#finishes';



$hero_img_acf    = function_exists( 'get_field' ) ? get_field( 'hero_custom_image', $product_id ) : null;







$hero_img_url = '';



if ( ! empty( $hero_img_acf['url'] ) ) {



	$hero_img_url = $hero_img_acf['url'];



} elseif ( $product && $product->get_image_id() ) {



	$hero_img_url = wp_get_attachment_image_url( $product->get_image_id(), 'full' );



} elseif ( ! empty( $featured_img_url ) ) {



	$hero_img_url = $featured_img_url;



}







// Tab 2: Smartvard at a glance



$glance_eyebrow = function_exists( 'get_field' ) ? get_field( 'glance_eyebrow', $product_id ) : '';



$glance_heading = function_exists( 'get_field' ) ? get_field( 'glance_heading', $product_id ) : '';



$has_glance     = function_exists( 'have_rows' ) && have_rows( 'glance_stat_cards', $product_id );







// Tab 3: Spotlight Model Card (Classic / Old Layout & Switcher)
$spotlight_layout_mode = function_exists( 'get_field' ) ? (string) get_field( 'spotlight_layout_mode', $product_id ) : 'classic';
if ( empty( $spotlight_layout_mode ) ) {
	$spotlight_layout_mode = 'classic';
}

$spotlight_eyebrow     = function_exists( 'get_field' ) ? (string) get_field( 'spotlight_section_eyebrow', $product_id ) : '';
$spotlight_heading     = function_exists( 'get_field' ) ? (string) get_field( 'spotlight_section_title', $product_id ) : '';
$spotlight_subtitle    = function_exists( 'get_field' ) ? (string) get_field( 'spotlight_section_subtitle', $product_id ) : '';
$spotlight_badge       = function_exists( 'get_field' ) ? (string) get_field( 'spotlight_badge', $product_id ) : '';
$spotlight_tagline     = function_exists( 'get_field' ) ? (string) get_field( 'spotlight_tagline', $product_id ) : '';
$spotlight_enquire_btn = function_exists( 'get_field' ) ? (string) get_field( 'spotlight_enquire_btn_text', $product_id ) : '';
$spotlight_enquire_lnk = function_exists( 'get_field' ) ? (string) get_field( 'spotlight_enquire_btn_link', $product_id ) : '';
$spotlight_compare_btn = function_exists( 'get_field' ) ? (string) get_field( 'spotlight_compare_btn_text', $product_id ) : '';
$has_spotlight_pills   = function_exists( 'have_rows' ) && have_rows( 'spotlight_specs_pills', $product_id );

// Tab 3b: Scroll Expansion Showcase (New Layout)
$expand_media_mode     = function_exists( 'get_field' ) ? (string) get_field( 'expand_media_mode', $product_id ) : 'video';
if ( empty( $expand_media_mode ) ) {
	$expand_media_mode = 'video';
}
$expand_bg_img_raw     = function_exists( 'get_field' ) ? get_field( 'expand_bg_image', $product_id ) : '';
$expand_bg_url         = smartcare_extract_file_url( $expand_bg_img_raw );
$expand_video_file     = function_exists( 'get_field' ) ? get_field( 'expand_video_file', $product_id ) : '';
$expand_video_url      = function_exists( 'get_field' ) ? get_field( 'expand_video_url', $product_id ) : '';
$expand_video_src      = ! empty( $expand_video_file ) ? smartcare_extract_file_url( $expand_video_file ) : smartcare_extract_file_url( $expand_video_url );
$expand_poster_raw     = function_exists( 'get_field' ) ? get_field( 'expand_video_poster', $product_id ) : '';
$expand_poster_url     = smartcare_extract_file_url( $expand_poster_raw );
$expand_center_raw     = function_exists( 'get_field' ) ? get_field( 'expand_center_image', $product_id ) : '';
$expand_center_url     = smartcare_extract_file_url( $expand_center_raw );
$expand_yt_override    = function_exists( 'get_field' ) ? (string) get_field( 'expand_youtube_url', $product_id ) : '';
$expand_video_start    = function_exists( 'get_field' ) ? get_field( 'expand_video_start', $product_id ) : '';
$expand_video_end      = function_exists( 'get_field' ) ? get_field( 'expand_video_end', $product_id ) : '';
$expand_eyebrow        = function_exists( 'get_field' ) ? (string) get_field( 'expand_section_eyebrow', $product_id ) : '';
$expand_split_pre      = function_exists( 'get_field' ) ? (string) get_field( 'expand_split_prefix', $product_id ) : '';
$expand_heading        = function_exists( 'get_field' ) ? (string) get_field( 'expand_section_title', $product_id ) : '';
$expand_tagline        = function_exists( 'get_field' ) ? (string) get_field( 'expand_tagline', $product_id ) : '';
$expand_scroll_hint    = function_exists( 'get_field' ) ? (string) get_field( 'expand_scroll_hint', $product_id ) : '';
$expand_subtitle       = function_exists( 'get_field' ) ? (string) get_field( 'expand_section_subtitle', $product_id ) : '';
$expand_enquire_btn    = function_exists( 'get_field' ) ? (string) get_field( 'expand_enquire_btn_text', $product_id ) : '';
$expand_enquire_lnk    = function_exists( 'get_field' ) ? (string) get_field( 'expand_enquire_btn_link', $product_id ) : '';
$expand_compare_btn    = function_exists( 'get_field' ) ? (string) get_field( 'expand_compare_btn_text', $product_id ) : '';
$expand_custom_bento   = function_exists( 'get_field' ) ? get_field( 'expand_bento_custom_cards', $product_id ) : array();

// Tab 4: Finishes & Swatches



$finishes_eyebrow  = function_exists( 'get_field' ) ? get_field( 'finishes_section_eyebrow', $product_id ) : '';



$finishes_heading  = function_exists( 'get_field' ) ? get_field( 'finishes_section_title', $product_id ) : '';



$finishes_subtitle = function_exists( 'get_field' ) ? get_field( 'finishes_section_subtitle', $product_id ) : '';



$product_finishes  = function_exists( 'get_field' ) ? get_field( 'product_finishes', $product_id ) : array();
$has_finishes      = ! empty( $product_finishes ) && is_array( $product_finishes );







// Tab 5: Inline Technical Specifications & Energy/Dimensions Details + Tab 9 Shared Comparator Specs



$has_tech_specs        = function_exists( 'have_rows' ) && have_rows( 'technical_specifications', $product_id );

$tech_specs_eyebrow    = function_exists( 'get_field' ) ? (string) get_field( 'tech_specs_eyebrow', $product_id ) : '';

$tech_specs_title      = function_exists( 'get_field' ) ? (string) get_field( 'tech_specs_title', $product_id ) : '';

$tech_cta_text         = function_exists( 'get_field' ) ? (string) get_field( 'tech_specs_cta_text', $product_id ) : '';

$tech_cta_btn          = function_exists( 'get_field' ) ? (string) get_field( 'tech_specs_cta_btn_text', $product_id ) : '';

$tech_cta_link         = function_exists( 'get_field' ) ? (string) get_field( 'tech_specs_cta_btn_link', $product_id ) : '';



$spec_clips            = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_clips', $product_id ) ) : '';

$spec_aura_beam_label  = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_aura_beam_label', $product_id ) ) : '';

$spec_poles_label      = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_poles_label', $product_id ) ) : '';

$spec_base_unit        = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_base_unit', $product_id ) ) : '';

$spec_width_rec        = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_width_recommended', $product_id ) ) : '';

$spec_energy_items     = function_exists( 'get_field' ) ? get_field( 'spec_energy_items', $product_id ) : array();

$spec_electrical_opts  = function_exists( 'get_field' ) ? get_field( 'spec_electrical_options', $product_id ) : array();

$legacy_tech_rows      = function_exists( 'get_field' ) ? get_field( 'technical_specifications', $product_id ) : array();



// Shared Tab 9 Comparator Specs (single source of truth across Section 3, #svc-tool, /comparison/, and /shop/)

$shared_remote         = function_exists( 'get_field' ) ? (bool) get_field( 'spec_remote', $product_id ) : false;

$shared_app            = function_exists( 'get_field' ) ? (bool) get_field( 'spec_app', $product_id ) : false;

$shared_voice          = function_exists( 'get_field' ) ? (bool) get_field( 'spec_voice', $product_id ) : false;

$shared_led            = function_exists( 'get_field' ) ? (bool) get_field( 'spec_led', $product_id ) : false;

$shared_indicator      = function_exists( 'get_field' ) ? (bool) get_field( 'spec_indicator', $product_id ) : false;

$shared_uv             = function_exists( 'get_field' ) ? (bool) get_field( 'spec_uv', $product_id ) : false;

$shared_ion            = function_exists( 'get_field' ) ? (bool) get_field( 'spec_ion', $product_id ) : false;

$shared_mite           = function_exists( 'get_field' ) ? (bool) get_field( 'spec_mite', $product_id ) : false;

$shared_fans           = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_fans', $product_id ) ) : '';

$shared_speed          = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_speed', $product_id ) ) : '';

$shared_heaters        = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_heaters', $product_id ) ) : '';

$shared_temp           = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_temp', $product_id ) ) : '';

$shared_poles          = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_poles', $product_id ) ) : '';

$shared_ext_length     = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_ext_length', $product_id ) ) : '';

$shared_width          = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_width', $product_id ) ) : '';

$shared_dropdown       = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_dropdown', $product_id ) ) : '';

$shared_capacity       = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_capacity', $product_id ) ) : '';

$shared_scissor        = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_scissor', $product_id ) ) : '';

$shared_parts_war      = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_parts_warranty', $product_id ) ) : '';

$shared_motor_war      = function_exists( 'get_field' ) ? trim( (string) get_field( 'spec_motor_warranty', $product_id ) ) : '';







// Tab 6: Warranty & Peace of Mind



$warranty_eyebrow   = function_exists( 'get_field' ) ? get_field( 'warranty_section_eyebrow', $product_id ) : '';



$warranty_heading   = function_exists( 'get_field' ) ? get_field( 'warranty_section_title', $product_id ) : '';



$warranty_subtitle  = function_exists( 'get_field' ) ? get_field( 'warranty_section_subtitle', $product_id ) : '';



$has_warranty_cards = function_exists( 'have_rows' ) && have_rows( 'warranty_cards', $product_id );







// Tab 7: Video Showcase
$raw_product_videos = function_exists( 'get_field' ) ? get_field( 'product_videos', $product_id ) : array();
$yt_url             = function_exists( 'get_field' ) ? get_field( 'product_youtube_url', $product_id ) : '';
$raw_poster_img     = function_exists( 'get_field' ) ? get_field( 'video_custom_poster', $product_id ) : '';
$video_poster       = smartcare_extract_file_url( $raw_poster_img );
$video_eyebrow      = function_exists( 'get_field' ) ? get_field( 'video_section_eyebrow', $product_id ) : '';
$video_heading      = function_exists( 'get_field' ) ? get_field( 'video_section_title', $product_id ) : '';
$video_subtitle     = function_exists( 'get_field' ) ? get_field( 'video_section_subtitle', $product_id ) : '';

$video_source_rows = array();
if ( ! empty( $raw_product_videos ) && is_array( $raw_product_videos ) ) {
	$video_source_rows = $raw_product_videos;
} elseif ( ! empty( $yt_url ) ) {
	$video_source_rows = array(
		array(
			'video_title'   => '',
			'youtube_url'   => $yt_url,
			'custom_poster' => $raw_poster_img,
		),
	);
}

$showcase_videos = array();
foreach ( $video_source_rows as $v_row ) {
	if ( ! is_array( $v_row ) ) {
		continue;
	}
	$v_url = isset( $v_row['youtube_url'] ) ? trim( (string) $v_row['youtube_url'] ) : '';
	if ( empty( $v_url ) ) {
		continue;
	}
	$v_yt_id          = smartcare_get_youtube_id( $v_url );
	$v_custom_poster  = ! empty( $v_row['custom_poster'] ) ? smartcare_extract_file_url( $v_row['custom_poster'] ) : '';
	$v_poster_url     = '';
	$v_fallback_poster = '';
	if ( ! empty( $v_custom_poster ) ) {
		$v_poster_url = $v_custom_poster;
	} elseif ( ! empty( $v_yt_id ) ) {
		$v_poster_url      = 'https://img.youtube.com/vi/' . $v_yt_id . '/maxresdefault.jpg';
		$v_fallback_poster = 'https://img.youtube.com/vi/' . $v_yt_id . '/hqdefault.jpg';
	}
	if ( ! empty( $v_yt_id ) ) {
		$v_embed_src = 'https://www.youtube-nocookie.com/embed/' . $v_yt_id . '?autoplay=1&rel=0';
	} else {
		$v_sep       = ( strpos( $v_url, '?' ) !== false ) ? '&' : '?';
		$v_embed_src = $v_url . $v_sep . 'autoplay=1';
	}
	$v_title           = isset( $v_row['video_title'] ) ? trim( (string) $v_row['video_title'] ) : '';
	$showcase_videos[] = array(
		'raw_url'         => $v_url,
		'yt_id'           => $v_yt_id,
		'embed_src'       => $v_embed_src,
		'poster_url'      => $v_poster_url,
		'fallback_poster' => $v_fallback_poster,
		'title'           => $v_title,
		'badge_label'     => ! empty( $v_title ) ? $v_title : 'SmartVard ' . $product_title,
	);
}
if ( empty( $yt_url ) && ! empty( $showcase_videos ) ) {
	$yt_url = $showcase_videos[0]['raw_url'];
}







// Tab 8: Model Comparator & Reviews



$enable_comparator = function_exists( 'get_field' ) ? get_field( 'enable_model_comparator', $product_id ) : true;



$compare_eyebrow   = function_exists( 'get_field' ) ? get_field( 'compare_section_eyebrow', $product_id ) : '';



$compare_heading   = function_exists( 'get_field' ) ? get_field( 'compare_section_title', $product_id ) : '';



$compare_subtitle  = function_exists( 'get_field' ) ? get_field( 'compare_section_subtitle', $product_id ) : '';



$reviews_eyebrow   = function_exists( 'get_field' ) ? get_field( 'reviews_section_eyebrow', $product_id ) : '';



$reviews_heading   = function_exists( 'get_field' ) ? get_field( 'reviews_section_title', $product_id ) : '';



$reviews_subtitle  = function_exists( 'get_field' ) ? get_field( 'reviews_section_subtitle', $product_id ) : '';



$reviews_sc        = function_exists( 'get_field' ) ? get_field( 'product_reviews_shortcode', $product_id ) : '';







// Tab 10: FAQs



$faqs_eyebrow = function_exists( 'get_field' ) ? get_field( 'faqs_section_eyebrow', $product_id ) : '';



$faqs_heading = function_exists( 'get_field' ) ? get_field( 'faqs_section_title', $product_id ) : '';



$has_faqs     = function_exists( 'have_rows' ) && have_rows( 'product_faqs', $product_id );







/**



 * Hook: woocommerce_before_single_product.



 *



 * @hooked woocommerce_output_all_notices - 10



 */



do_action( 'woocommerce_before_single_product' );



?>







<div id="product-<?php echo esc_attr( $product_id ); ?>" <?php wc_product_class( 'svp-single-product-wrap smartcare-product-container antialiased selection:bg-purple-500 selection:text-white', $product ); ?>



     data-price="<?php echo esc_attr( $display_price_val ); ?>"



     data-regular-price="<?php echo esc_attr( $has_sale ? $regular_price_val : $display_price_val ); ?>"



     data-currency-symbol="<?php echo esc_attr( $currency_symbol ); ?>"



     data-currency-code="<?php echo esc_attr( $currency_code ); ?>">







	<?php // Compatibility dummy element for third-party gallery plugins ?>



	<div class="woocommerce-product-gallery" style="display:none !important;" aria-hidden="true">



		<div class="woocommerce-product-gallery__wrapper"></div>



	</div>







	<?php // SECTION 0: TOP PRODUCT PURCHASING & CONFIGURATOR (from Old Astra-Child) ?>



	<main class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-16 pt-8 sm:pt-12 md:pt-14 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">







		<?php // LEFT COLUMN: PRODUCT IMAGE STAGE & THUMBNAILS ?>



		<div class="lg:col-span-7 flex flex-col gap-4">







			<?php // Showcase Stage Container ?>



			<div id="product-stage" class="glass-card glass-card-glow p-4 relative h-[420px] md:h-[500px] flex items-center justify-center overflow-hidden group rounded-3xl">



				



				<?php // Native Product Image (Click to open Lightbox) ?>



				<img id="product-main-image"



				     src="<?php echo esc_url( $featured_img_url ); ?>"



				     alt="<?php echo esc_attr( $product_title ); ?>"



				     class="w-full h-full object-contain p-2 md:p-4 rounded-xl transition duration-300 cursor-zoom-in"



				     onclick="openGalleryLightbox()"



				     title="<?php esc_attr_e( 'Click to enlarge image', 'smartcare' ); ?>">







				<?php // Floating "Open Lightbox / Zoom" Button ?>



				<button type="button"



				        id="open-gallery-lightbox-btn"



				        onclick="openGalleryLightbox()"



				        class="floating-gallery-zoom-btn"



				        title="<?php esc_attr_e( 'Open Gallery Lightbox', 'smartcare' ); ?>"



				        aria-label="<?php esc_attr_e( 'Open Gallery Lightbox', 'smartcare' ); ?>">



					<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="11" y1="8" x2="11" y2="14"></line><line x1="8" y1="11" x2="14" y2="11"></line></svg>



					<span><?php esc_html_e( 'Enlarge', 'smartcare' ); ?></span>



				</button>







				<?php if ( $has_3d_model ) : ?>



					<?php // Floating "View in 3D" Pill Button ?>



					<button type="button"



					        id="open-3d-btn"



					        onclick="open3DModal()"



					        class="floating-3d-btn"



					        aria-label="<?php esc_attr_e( 'View in 3D', 'smartcare' ); ?>">



						<svg class="w-4 h-4 inline-block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>



						<span><?php esc_html_e( 'View in 3D', 'smartcare' ); ?></span>



					</button>



				<?php endif; ?>



			</div>







			<?php // Image Thumbnails Gallery (Enlarged Responsive Carousel) ?>



			<?php if ( ! empty( $all_images ) ) : ?>



				<div class="product-gallery-carousel-wrap relative mt-3 group/carousel">



					<button type="button"



					        class="gallery-carousel-arrow gallery-carousel-prev"



					        onclick="scrollProductGallery(-1)"



					        aria-label="<?php esc_attr_e( 'Previous images', 'smartcare' ); ?>">



						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>



					</button>







					<div id="product-gallery-carousel" class="product-gallery-carousel">



						<?php foreach ( $all_images as $idx => $img ) : ?>



							<?php



							$is_active    = ( 0 === $idx );



							$border_class = $is_active ? 'border-accentBlue active' : 'border-transparent';



							?>



							<button type="button"



							        onclick="switchProductImage('<?php echo esc_url( $img['full'] ); ?>', this)"



							        data-gallery-index="<?php echo (int) $idx; ?>"



							        class="thumb-btn glass-card border-2 <?php echo esc_attr( $border_class ); ?> rounded-2xl flex-shrink-0 flex items-center justify-center transition overflow-hidden group focus:outline-none cursor-pointer hover:border-cyan-400"



							        style="background-color: rgb(14 14 16);">



								<img src="<?php echo esc_url( $img['thumb'] ); ?>"



								     alt="<?php echo esc_attr( $img['alt'] ); ?>"



								     class="w-full h-full object-contain rounded-xl group-hover:scale-105 transition duration-300">



							</button>



						<?php endforeach; ?>



					</div>







					<button type="button"



					        class="gallery-carousel-arrow gallery-carousel-next"



					        onclick="scrollProductGallery(1)"



					        aria-label="<?php esc_attr_e( 'Next images', 'smartcare' ); ?>">



						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>



					</button>



				</div>



			<?php endif; ?>



		</div>







		<?php // RIGHT COLUMN: PRODUCT TITLE & CONFIGURATOR ?>



		<div class="lg:col-span-5 flex flex-col">



			<div class="glass-card p-6 md:p-8 flex-grow rounded-3xl">







				<?php // Product Title ?>



				<h1 class="text-3xl md:text-4xl font-black text-white tracking-tight mb-4">



					<?php echo wp_kses_post( smartcare_ensure_aura_text( $product_title ) ); ?>



				</h1>







				<?php // Total Amount & Price Header ?>



				<div class="mb-5 pb-5 border-b border-white/10">



					<div class="text-xs font-semibold text-slate-400 mb-1">



						<?php esc_html_e( 'Total Amount', 'smartcare' ); ?>



					</div>



					<div class="flex items-baseline gap-3 mb-3">



						<span class="text-3xl md:text-4xl font-extrabold text-white tracking-tight drop-shadow-sm" id="display-price">



							<?php echo esc_html( $currency_symbol . number_format( $display_price_val, 2 ) ); ?>



						</span>



						<span class="text-lg text-slate-500 line-through" id="original-price" <?php if ( ! $has_sale ) echo 'style="display:none;"'; ?>>



							<?php echo esc_html( $currency_symbol . number_format( $regular_price_val, 2 ) ); ?>



						</span>



					</div>







					<?php // Payment Installments: Grab PayLater & Atome (Official Logos) ?>



					<div class="smartcare-bnpl-installments space-y-3 pt-1 text-sm text-slate-300">



						<div class="smartcare-bnpl-row leading-snug">



							<div>



								or <span id="grab-installment-amount" class="text-white font-semibold"><?php echo esc_html( $currency_symbol . number_format( $display_price_val / 4, 2 ) ); ?></span> &times; 4 monthly payments.



							</div>



							<div class="flex items-center gap-1.5 mt-0.5 text-xs sm:text-sm">



								<span>Earn rewards*, 0% interest with</span>



								<span class="smartcare-bnpl-badge smartcare-bnpl-grab" title="Grab">



									<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/payment-grab-white.png' ); ?>" alt="Grab" width="36" height="11">



								</span>



								<button type="button" onclick="openGrabModal()" class="underline font-semibold text-white hover:text-cyan-400 cursor-pointer bg-transparent border-0 p-0 text-xs sm:text-sm transition">



									<?php esc_html_e( 'Info.', 'smartcare' ); ?>



								</button>



							</div>



						</div>







						<div class="smartcare-bnpl-row leading-snug">



							<div>



								or <span id="atome-installment-amount" class="text-white font-semibold"><?php echo esc_html( $currency_symbol . number_format( $display_price_val / 3, 2 ) ); ?></span> &times; 3 monthly payments.



							</div>



							<div class="flex items-center gap-1.5 mt-0.5 text-xs sm:text-sm">



								<span>0% interest with</span>



								<span class="smartcare-bnpl-badge smartcare-bnpl-atome" title="Atome">



									<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/payment-atome-yellow.svg' ); ?>" alt="Atome" width="52" height="10">



								</span>



								<button type="button" onclick="openAtomeModal()" class="underline font-semibold text-white hover:text-cyan-400 cursor-pointer bg-transparent border-0 p-0 text-xs sm:text-sm transition">



									<?php esc_html_e( 'Info.', 'smartcare' ); ?>



								</button>



							</div>



						</div>



					</div>



				</div>







				<?php // Product Form (Variable or Simple) ?>



				<?php if ( $is_variable || ! empty( $attributes ) ) : ?>



					<form class="variations_form cart space-y-4"



					      action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>"



					      method="post"



					      enctype="multipart/form-data"



					      data-product_id="<?php echo absint( $product_id ); ?>"



					      data-product_variations="<?php echo $variations_attr; ?>">







						<?php do_action( 'woocommerce_before_variations_form' ); ?>







						<div class="smartcare-options-wrapper space-y-4">



						<?php



						foreach ( $attributes as $attribute_name => $options ) :



							$attr_slug       = sanitize_title( $attribute_name );



							$attr_input_name = 'attribute_' . $attr_slug;



							$attr_label      = wc_attribute_label( $attribute_name );



							$is_color_attr   = ( false !== stripos( $attribute_name, 'color' ) || false !== stripos( $attribute_name, 'colour' ) );



						?>



							<?php if ( $is_color_attr ) : ?>



								<?php // Colour Option Swatches (Round Circular Swatches with Dynamic Color & Black Default Priority) ?>
								<div style="width: 100%;" class="colour-swatches-section">
									<?php
									// Pre-scan options to determine initial active swatch (Rule: Always prioritize Black)
									$selected_opt_val   = '';
									$selected_opt_label = '';

									foreach ( $options as $check_opt ) {
										$c_val = is_array( $check_opt ) && isset( $check_opt['slug'] ) ? $check_opt['slug'] : ( is_object( $check_opt ) ? $check_opt->slug : (string) $check_opt );
										$c_name = is_array( $check_opt ) && isset( $check_opt['name'] ) ? $check_opt['name'] : ( is_object( $check_opt ) ? $check_opt->name : (string) $check_opt );
										if ( empty( $c_name ) && taxonomy_exists( $attribute_name ) ) {
											$term_obj = get_term_by( 'slug', $c_val, $attribute_name );
											if ( $term_obj && ! is_wp_error( $term_obj ) ) {
												$c_name = $term_obj->name;
											}
										}
										if ( empty( $c_name ) ) $c_name = $c_val;

										if ( ! empty( $default_color_val ) ) {
											if ( 0 === strcasecmp( $c_val, $default_color_val ) || 0 === strcasecmp( $c_name, $default_color_val ) ) {
												$selected_opt_val   = $c_val;
												$selected_opt_label = $c_name;
												break;
											}
										} elseif ( false !== stripos( $c_name, 'black' ) || false !== stripos( $c_val, 'black' ) || false !== stripos( $c_name, 'graphite' ) ) {
											$selected_opt_val   = $c_val;
											$selected_opt_label = $c_name;
											break;
										}
									}

									// Fallback to first option if no black match found
									if ( empty( $selected_opt_val ) && ! empty( $options[0] ) ) {
										$f_opt = $options[0];
										$selected_opt_val = is_array( $f_opt ) && isset( $f_opt['slug'] ) ? $f_opt['slug'] : ( is_object( $f_opt ) ? $f_opt->slug : (string) $f_opt );
										$selected_opt_label = is_array( $f_opt ) && isset( $f_opt['name'] ) ? $f_opt['name'] : ( is_object( $f_opt ) ? $f_opt->name : (string) $f_opt );
										if ( empty( $selected_opt_label ) && taxonomy_exists( $attribute_name ) ) {
											$term_obj = get_term_by( 'slug', $selected_opt_val, $attribute_name );
											if ( $term_obj && ! is_wp_error( $term_obj ) ) {
												$selected_opt_label = $term_obj->name;
											}
										}
										if ( empty( $selected_opt_label ) ) $selected_opt_label = $selected_opt_val;
									}
									?>
									<label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
										<?php esc_html_e( 'Pick your colour', 'smartcare' ); ?>:
										<span id="selected-colour-text" class="text-white font-normal ml-1">
											<?php echo esc_html( $selected_opt_label ); ?>
										</span>
									</label>
									<div class="flex items-center gap-3">
										<?php foreach ( $options as $idx => $opt ) : ?>
											<?php
											$opt_val  = '';
											$opt_name = '';
											if ( is_array( $opt ) ) {
												$opt_val  = isset( $opt['slug'] ) ? $opt['slug'] : ( isset( $opt['name'] ) ? $opt['name'] : '' );
												$opt_name = isset( $opt['name'] ) ? $opt['name'] : ( isset( $opt['slug'] ) ? $opt['slug'] : '' );
											} elseif ( is_object( $opt ) ) {
												$opt_val  = isset( $opt->slug ) ? $opt->slug : ( isset( $opt->name ) ? $opt->name : '' );
												$opt_name = isset( $opt->name ) ? $opt->name : ( isset( $opt->slug ) ? $opt->slug : '' );
											} elseif ( is_string( $opt ) ) {
												$opt_val  = $opt;
												$opt_name = $opt;
												if ( taxonomy_exists( $attribute_name ) ) {
													$t = get_term_by( 'slug', $opt, $attribute_name );
													if ( $t && ! is_wp_error( $t ) ) {
														$opt_name = $t->name;
													}
												}
											}
											if ( empty( $opt_val ) && ! empty( $opt_name ) ) {
												$opt_val = sanitize_title( $opt_name );
											}

											// Determine if this swatch matches the selected default
											$is_selected = ( 0 === strcasecmp( $opt_val, $selected_opt_val ) || 0 === strcasecmp( $opt_name, $selected_opt_label ) );
											$btn_class   = $is_selected ? 'active-swatch' : 'inactive-swatch';

											// Get dynamic swatch color hex (ACF finishes -> smart detection)
											$swatch_hex  = smartcare_get_swatch_color( $opt_name, $opt_val, $product_id );
											$is_light    = smartcare_is_light_color( $swatch_hex );
											$check_color = $is_light ? 'text-slate-900' : 'text-white';
											$border_css  = $is_light ? 'border: 2px solid #cbd5e1 !important;' : 'border: 2px solid #475569 !important;';
											?>
											<button type="button"
											        data-color-type="<?php echo esc_attr( strtolower( $opt_name ) ); ?>"
											        data-color-val="<?php echo esc_attr( $opt_val ); ?>"
											        data-color-name="<?php echo esc_attr( $opt_name ); ?>"
											        data-color-hex="<?php echo esc_attr( $swatch_hex ); ?>"
											        onclick="selectColour('<?php echo esc_js( $opt_val ); ?>', '<?php echo esc_js( $opt_name ); ?>', this, '<?php echo esc_js( $attr_input_name ); ?>')"
											        class="colour-swatch-circle <?php echo esc_attr( $btn_class ); ?>"
											        style="background-color: <?php echo esc_attr( $swatch_hex ); ?> !important; <?php echo esc_attr( $border_css ); ?>"
											        title="<?php echo esc_attr( $opt_name ); ?>"
											        aria-label="<?php echo esc_attr( $opt_name ); ?>">
												<svg class="w-3.5 h-3.5 <?php echo esc_attr( $check_color ); ?>" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" <?php if ( ! $is_selected ) echo 'style="display:none;"'; ?>><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
											</button>
										<?php endforeach; ?>
									</div>
									<?php // Hidden select synced with variation script ?>
									<select name="<?php echo esc_attr( $attr_input_name ); ?>" id="<?php echo esc_attr( $attr_slug ); ?>" class="hidden">
										<?php foreach ( $options as $idx => $opt ) : ?>
											<?php
											$opt_val   = is_array( $opt ) && isset( $opt['slug'] ) ? $opt['slug'] : ( is_object( $opt ) ? $opt->slug : (string) $opt );
											$opt_label = is_array( $opt ) && isset( $opt['name'] ) ? $opt['name'] : ( is_object( $opt ) ? $opt->name : (string) $opt );
											if ( empty( $opt_label ) && taxonomy_exists( $attribute_name ) ) {
												$t = get_term_by( 'slug', $opt_val, $attribute_name );
												if ( $t && ! is_wp_error( $t ) ) {
													$opt_label = $t->name;
												}
											}
											if ( empty( $opt_label ) ) {
												$opt_label = $opt_val;
											}
											$is_opt_selected = ( 0 === strcasecmp( $opt_val, $selected_opt_val ) || 0 === strcasecmp( $opt_label, $selected_opt_label ) );
											$selected = $is_opt_selected ? 'selected="selected"' : '';
											?>
											<option value="<?php echo esc_attr( $opt_val ); ?>" <?php echo $selected; ?>>
												<?php echo esc_html( $opt_label ); ?>
											</option>
										<?php endforeach; ?>
									</select>
								</div>
							<?php else : ?>



								<?php // Dropdown Option (Dark Sleek Glass Style) ?>



								<div style="width: 100%;" class="smartcare-option-group">



									<div class="mb-1.5">



										<label for="<?php echo esc_attr( $attr_slug ); ?>" class="block text-xs font-semibold text-slate-300">



											<?php echo esc_html( $attr_label ); ?>



										</label>



									</div>



									<select name="<?php echo esc_attr( $attr_input_name ); ?>"



									        id="<?php echo esc_attr( $attr_slug ); ?>"



									        class="custom-select smartcare-attribute-select smartcare-addon-select"



									        data-attribute-name="<?php echo esc_attr( $attr_input_name ); ?>"



									        onchange="if(window.smartcareRecalculateTotals) window.smartcareRecalculateTotals(); if(window.smartcareMatchVariation) window.smartcareMatchVariation();">



										<?php foreach ( $options as $idx => $opt ) : ?>



											<?php



											$opt_val   = '';



											$opt_label = '';



											if ( is_array( $opt ) && isset( $opt['slug'] ) ) {



												$opt_val   = $opt['slug'];



												$opt_label = $opt['name'];



											} elseif ( is_object( $opt ) && isset( $opt->slug ) ) {



												$opt_val   = $opt->slug;



												$opt_label = $opt->name;



											} elseif ( is_string( $opt ) ) {



												$opt_val   = $opt;



												$opt_label = $opt;



												if ( taxonomy_exists( $attribute_name ) ) {



													$t = get_term_by( 'slug', $opt, $attribute_name );



													if ( $t && ! is_wp_error( $t ) ) {



														$opt_val   = $t->slug;



														$opt_label = $t->name;



													}



												}



											}



											if ( empty( $opt_val ) && ! empty( $opt_label ) ) {



												$opt_val = sanitize_title( $opt_label );



											}



											$opt_price = function_exists( 'smartcare_extract_option_price' ) ? smartcare_extract_option_price( $opt_label ) : 0;



											?>



											<option value="<?php echo esc_attr( $opt_val ); ?>" data-price-add="<?php echo esc_attr( $opt_price ); ?>" data-label="<?php echo esc_attr( $opt_label ); ?>" <?php selected( 0, $idx ); ?>>



												<?php echo esc_html( $opt_label ); ?>



											</option>



										<?php endforeach; ?>



									</select>



								</div>



							<?php endif; ?>



						<?php endforeach; ?>



						</div>







						<?php do_action( 'woocommerce_before_add_to_cart_button' ); ?>







						<?php // Real-time Subtotal Update Row ?>



						<div class="smartcare-subtotal-container flex items-baseline justify-end gap-2 pt-4 pb-1">



							<span class="smartcare-subtotal-label text-xl md:text-2xl font-bold text-white tracking-tight"><?php esc_html_e( 'Subtotal', 'smartcare' ); ?></span>



							<span id="smartcare-subtotal" class="smartcare-subtotal-value text-xl md:text-2xl font-bold text-white tracking-tight">



								<?php echo esc_html( $currency_symbol . number_format( $display_price_val, 2 ) ); ?>



							</span>



						</div>







						<?php // Full Width White Pill Add to Cart Button ?>



						<div class="pt-2" style="width: 100%;">



							<input type="number" name="quantity" value="1" min="1" class="hidden qty">



							<button type="submit" class="single_add_to_cart_button button alt smartcare-add-to-cart-btn w-full cursor-pointer">



								<?php esc_html_e( 'Add to cart', 'smartcare' ); ?>



							</button>



						</div>







						<?php // Installation Guides Link ?>



						<div class="smartcare-installation-guide-trigger mt-5 pt-1 text-sm text-slate-300 flex items-center justify-center gap-1.5">



							<span><?php esc_html_e( 'Installation Guides', 'smartcare' ); ?></span>



							<button type="button" onclick="openInstallationGuideModal()" class="text-[#00a8ff] underline hover:text-white font-medium ml-1 cursor-pointer bg-transparent border-0 p-0 text-sm transition">



								<?php esc_html_e( 'Click here', 'smartcare' ); ?>



							</button>



						</div>







						<?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>







						<?php // WooCommerce Hidden Fields ?>



						<input type="hidden" name="add-to-cart" value="<?php echo absint( $product_id ); ?>" />



						<input type="hidden" name="product_id" value="<?php echo absint( $product_id ); ?>" />



						<input type="hidden" name="variation_id" class="variation_id" value="<?php echo esc_attr( $default_variation_id ); ?>" />







						<?php do_action( 'woocommerce_after_variations_form' ); ?>



					</form>



				<?php else : ?>



					<?php // Simple Product Form with clean pill button & subtotal ?>



					<form class="cart space-y-4"



					      action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>"



					      method="post"



					      enctype="multipart/form-data">







						<?php do_action( 'woocommerce_before_add_to_cart_button' ); ?>







						<?php // Subtotal Row ?>



						<div class="smartcare-subtotal-container flex items-baseline justify-end gap-2 pt-4 pb-1">



							<span class="smartcare-subtotal-label text-xl md:text-2xl font-bold text-white tracking-tight"><?php esc_html_e( 'Subtotal', 'smartcare' ); ?></span>



							<span id="smartcare-subtotal" class="smartcare-subtotal-value text-xl md:text-2xl font-bold text-white tracking-tight">



								<?php echo esc_html( $currency_symbol . number_format( $display_price_val, 2 ) ); ?>



							</span>



						</div>







						<?php // Full Width White Pill Add to Cart Button ?>



						<div class="pt-2" style="width: 100%;">



							<input type="number" name="quantity" value="1" min="1" class="hidden qty">



							<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product_id ); ?>" class="single_add_to_cart_button button alt smartcare-add-to-cart-btn w-full cursor-pointer">



								<?php esc_html_e( 'Add to cart', 'smartcare' ); ?>



							</button>



						</div>







						<?php // Installation Guides Link ?>



						<div class="smartcare-installation-guide-trigger mt-5 pt-1 text-sm text-slate-300 flex items-center justify-center gap-1.5">



							<span><?php esc_html_e( 'Installation Guides', 'smartcare' ); ?></span>



							<button type="button" onclick="openInstallationGuideModal()" class="text-[#00a8ff] underline hover:text-white font-medium ml-1 cursor-pointer bg-transparent border-0 p-0 text-sm transition">



								<?php esc_html_e( 'Click here', 'smartcare' ); ?>



							</button>



						</div>







						<?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>



					</form>



				<?php endif; ?>







			</div>



		</div>



	</main>







	<?php // MOBILE STICKY BUY BAR ?>



	<div class="lg:hidden fixed bottom-0 left-0 right-0 z-40 p-4 bg-slate-950/90 backdrop-blur-xl border-t border-white/15 flex items-center justify-between gap-4 shadow-2xl">



		<div>



			<span class="text-xs text-slate-400 block uppercase font-semibold"><?php esc_html_e( 'Subtotal', 'smartcare' ); ?></span>



			<span id="mobile-price" class="text-xl font-extrabold text-white">



				<?php echo esc_html( $currency_symbol . number_format( $display_price_val, 2 ) ); ?>



			</span>



		</div>



		<button type="button" onclick="handleAddToCart()" class="smartcare-add-to-cart-btn flex-grow py-3 px-6 text-sm cursor-pointer" style="max-width: 220px;">



			<?php esc_html_e( 'Add to cart', 'smartcare' ); ?>



		</button>



	</div>







	<?php // TOAST NOTIFICATION POPUP ?>



	<div id="smartcare-toast" class="fixed bottom-24 lg:bottom-8 right-6 z-50 bg-slate-900 border border-cyan-400/40 text-white px-5 py-4 rounded-xl shadow-2xl flex items-center gap-3">



		<div class="w-3 h-3 rounded-full bg-cyan-400 animate-ping"></div>



		<span id="toast-msg" class="text-sm font-semibold"><?php esc_html_e( 'Added to cart successfully.', 'smartcare' ); ?></span>



	</div>







	<?php // PRODUCT GALLERY LIGHTBOX MODAL ?>



	<div id="product-gallery-lightbox" 



	     class="product-gallery-lightbox-overlay hidden" 



	     role="dialog" 



	     aria-modal="true" 



	     aria-label="<?php esc_attr_e( 'Product image gallery lightbox', 'smartcare' ); ?>"



	     onclick="closeGalleryLightboxBackdrop(event)">



		



		<div class="product-gallery-lightbox-wrapper" onclick="event.stopPropagation()">



			



			<!-- Top Bar / Controls -->



			<div class="gallery-lightbox-topbar">



				<div class="gallery-lightbox-info">



					<span class="gallery-lightbox-title"><?php echo esc_html( $product_title ); ?></span>



					<span id="gallery-lightbox-counter" class="gallery-lightbox-counter">1 / <?php echo esc_html( max( 1, count( $all_images ) ) ); ?></span>



				</div>



				<div class="gallery-lightbox-actions">



					<!-- Zoom In/Out Toggle -->



					<button type="button" 



					        id="gallery-lightbox-zoom-btn" 



					        class="gallery-lightbox-btn" 



					        onclick="toggleGalleryLightboxZoom()" 



					        title="<?php esc_attr_e( 'Toggle zoom', 'smartcare' ); ?>"



					        aria-label="<?php esc_attr_e( 'Toggle zoom', 'smartcare' ); ?>">



						<svg class="zoom-in-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="11" y1="8" x2="11" y2="14"></line><line x1="8" y1="11" x2="14" y2="11"></line></svg>



						<svg class="zoom-out-icon hidden" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="8" y1="12" x2="14" y2="12"></line></svg>



					</button>







					<!-- Fullscreen Toggle -->



					<button type="button" 



					        id="gallery-lightbox-fs-btn" 



					        class="gallery-lightbox-btn" 



					        onclick="toggleGalleryLightboxFullscreen()" 



					        title="<?php esc_attr_e( 'Toggle fullscreen', 'smartcare' ); ?>"



					        aria-label="<?php esc_attr_e( 'Toggle fullscreen', 'smartcare' ); ?>">



						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path></svg>



					</button>







					<!-- Close Button -->



					<button type="button" 



					        class="gallery-lightbox-btn gallery-lightbox-close" 



					        onclick="closeGalleryLightbox()" 



					        title="<?php esc_attr_e( 'Close (Esc)', 'smartcare' ); ?>"



					        aria-label="<?php esc_attr_e( 'Close', 'smartcare' ); ?>">



						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>



					</button>



				</div>



			</div>







			<!-- Center Stage Area -->



			<div class="gallery-lightbox-stage" id="gallery-lightbox-stage">



				<!-- Prev Button -->



				<button type="button" 



				        id="gallery-lightbox-prev" 



				        class="gallery-lightbox-nav gallery-lightbox-prev <?php echo ( count( $all_images ) <= 1 ) ? 'hidden' : ''; ?>" 



				        onclick="galleryLightboxNavigate(-1)" 



				        aria-label="<?php esc_attr_e( 'Previous image', 'smartcare' ); ?>">



					<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>



				</button>







				<!-- Image Container -->



				<div class="gallery-lightbox-image-wrap" id="gallery-lightbox-img-wrap" onclick="handleLightboxImageClick(event)">



					<div class="gallery-lightbox-spinner" id="gallery-lightbox-spinner">



						<div class="spinner-ring"></div>



					</div>



					<img id="gallery-lightbox-active-img" 



					     src="<?php echo esc_url( $featured_img_url ); ?>" 



					     alt="<?php echo esc_attr( $product_title ); ?>" 



					     class="gallery-lightbox-img" 



					     draggable="false" />



				</div>







				<!-- Next Button -->



				<button type="button" 



				        id="gallery-lightbox-next" 



				        class="gallery-lightbox-nav gallery-lightbox-next <?php echo ( count( $all_images ) <= 1 ) ? 'hidden' : ''; ?>" 



				        onclick="galleryLightboxNavigate(1)" 



				        aria-label="<?php esc_attr_e( 'Next image', 'smartcare' ); ?>">



					<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>



				</button>



			</div>







			<!-- Bottom Thumbnails Carousel -->



			<div class="gallery-lightbox-thumbs-bar <?php echo ( count( $all_images ) <= 1 ) ? 'hidden' : ''; ?>" id="gallery-lightbox-thumbs-bar">



				<div class="gallery-lightbox-thumbs-track" id="gallery-lightbox-thumbs-track">



					<?php foreach ( $all_images as $idx => $img ) : ?>



						<button type="button" 



						        class="gallery-lightbox-thumb <?php echo ( 0 === $idx ) ? 'active' : ''; ?>" 



						        onclick="galleryLightboxGoTo(<?php echo (int) $idx; ?>)" 



						        data-index="<?php echo (int) $idx; ?>"



						        aria-label="<?php echo esc_attr( sprintf( __( 'Image %d', 'smartcare' ), $idx + 1 ) ); ?>">



							<img src="<?php echo esc_url( $img['thumb'] ); ?>" alt="<?php echo esc_attr( $img['alt'] ); ?>" />



						</button>



					<?php endforeach; ?>



				</div>



			</div>







		</div>



	</div>







	<script id="smartcare-product-gallery-data" type="application/json">



		<?php echo wp_json_encode( $all_images ); ?>



	</script>







	<?php // 3D PREVIEW MODAL ?>



	<?php if ( $has_3d_model ) : ?>



		<div id="popup-3d-modal" onclick="close3DModalBackdrop(event)" class="popup-3d-modal-overlay hidden" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( '3D Model Viewer', 'smartcare' ); ?>">



			<div class="popup-3d-modal-container" onclick="event.stopPropagation()">







				<?php // Top Right Controls ?>



				<div class="popup-3d-top-controls">



					<?php if ( $has_3d_variations ) : ?>



						<div class="popup-3d-colors">



							<button type="button"



							        id="modal-dot-black"



							        onclick="switch3DModelColor('black', this)"



							        class="modal-color-circle modal-color-black <?php echo ( 'black' === $default_3d_model_color ) ? 'active' : ''; ?>"



							        title="<?php esc_attr_e( 'Black / Charcoal', 'smartcare' ); ?>"



							        aria-label="<?php esc_attr_e( 'Black Variation', 'smartcare' ); ?>">



								<svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" <?php if ( 'black' !== $default_3d_model_color ) echo 'style="display:none;"'; ?>><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>



							</button>



							<button type="button"



							        id="modal-dot-white"



							        onclick="switch3DModelColor('white', this)"



							        class="modal-color-circle modal-color-white <?php echo ( 'white' === $default_3d_model_color ) ? 'active' : ''; ?>"



							        title="<?php esc_attr_e( 'White', 'smartcare' ); ?>"



							        aria-label="<?php esc_attr_e( 'White Variation', 'smartcare' ); ?>">



								<svg class="w-3.5 h-3.5 text-slate-900" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" <?php if ( 'white' !== $default_3d_model_color ) echo 'style="display:none;"'; ?>><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>



							</button>



						</div>



					<?php endif; ?>







					<button type="button"



					        onclick="close3DModal()"



					        class="popup-3d-close-btn"



					        aria-label="<?php esc_attr_e( 'Close 3D View', 'smartcare' ); ?>">



						<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">



							<line x1="18" y1="6" x2="6" y2="18"></line>



							<line x1="6" y1="6" x2="18" y2="18"></line>



						</svg>



					</button>



				</div>







				<?php // Centered Loading Card ?>



				<div id="popup-3d-loading-card" class="popup-3d-loading-card hidden">



					<div class="popup-3d-spinner-ring"></div>



					<span id="popup-3d-loading-title" class="popup-3d-loading-title"><?php esc_html_e( 'Loading 3D Model...', 'smartcare' ); ?></span>



					<div class="popup-3d-progress-track">



						<div id="popup-3d-progress-bar" class="popup-3d-progress-fill"></div>



					</div>



					<span id="popup-3d-progress-pct" class="popup-3d-progress-pct">0%</span>



				</div>







				<?php // 3D Model Viewport ?>



				<div class="popup-3d-viewport">



					<model-viewer



						id="popup-model-viewer"



						src=""



						crossorigin="anonymous"



						loading="eager"



						data-default-src="<?php echo esc_url( $default_3d_model_url ); ?>"



						data-has-variations="<?php echo $has_3d_variations ? '1' : '0'; ?>"



						data-src-black="<?php echo esc_url( $model_file_black ); ?>"



						data-src-white="<?php echo esc_url( $model_file_white ); ?>"



						alt="<?php echo esc_attr( $product_title ); ?> 3D Model"



						auto-rotate



						camera-controls



						shadow-intensity="1.5"



						camera-orbit="0deg 75deg 105%"



						touch-action="pan-y"



						interaction-prompt="none"



						class="w-full h-full">



					</model-viewer>



				</div>







			</div>



		</div>



	<?php endif; ?>







	<?php // GRAB PAYLATER POPUP MODAL ?>



	<div id="grab-info-modal" onclick="closeGrabModalBackdrop(event)" class="smartcare-modal-overlay hidden" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'PayLater by Grab', 'smartcare' ); ?>">



		<div class="smartcare-white-modal-card" onclick="event.stopPropagation()">



			<button type="button" onclick="closeGrabModal()" class="smartcare-modal-close-dark" aria-label="<?php esc_attr_e( 'Close', 'smartcare' ); ?>">



				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">



					<line x1="18" y1="6" x2="6" y2="18"></line>



					<line x1="6" y1="6" x2="18" y2="18"></line>



				</svg>



			</button>







			<div class="flex items-center gap-2.5 mb-3">



				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/payment-grab.png' ); ?>" alt="Grab" class="h-7 w-auto" style="height:26px!important;width:auto!important;">



				<span class="text-xs uppercase font-extrabold tracking-wider text-[#00b14f] bg-[#dcfce7] px-2.5 py-1 rounded-full"><?php esc_html_e( 'Official Payment Partner', 'smartcare' ); ?></span>



			</div>







			<h2 class="text-2xl sm:text-3xl font-extrabold text-[#0f172a] tracking-tight leading-tight mb-1">



				<?php echo esc_html( $grab_title ); ?>



			</h2>



			<p class="text-sm text-slate-500 mb-6 font-medium">



				<?php echo esc_html( $grab_subtitle ); ?>



			</p>







			<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 text-slate-800">



				<div>



					<div class="w-14 h-14 rounded-full bg-[#dcfce7] flex items-center justify-center mb-3">



						<svg class="w-7 h-7 text-[#00b14f]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>



					</div>



					<h3 class="text-base font-bold text-[#0f172a] mb-1"><?php echo esc_html( $grab_col1_title ); ?></h3>



					<p class="text-xs sm:text-sm text-slate-500 leading-relaxed"><?php echo esc_html( $grab_col1_text ); ?></p>



				</div>



				<div>



					<div class="w-14 h-14 rounded-full bg-[#dcfce7] flex items-center justify-center mb-3">



						<svg class="w-7 h-7 text-[#00b14f]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/></svg>



					</div>



					<h3 class="text-base font-bold text-[#0f172a] mb-1"><?php echo esc_html( $grab_col2_title ); ?></h3>



					<p class="text-xs sm:text-sm text-slate-500 leading-relaxed"><?php echo esc_html( $grab_col2_text ); ?></p>



				</div>



				<div>



					<div class="w-14 h-14 rounded-full bg-[#dcfce7] flex items-center justify-center mb-3">



						<svg class="w-7 h-7 text-[#00b14f]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>



					</div>



					<h3 class="text-base font-bold text-[#0f172a] mb-1"><?php echo esc_html( $grab_col3_title ); ?></h3>



					<p class="text-xs sm:text-sm text-slate-500 leading-relaxed"><?php echo esc_html( $grab_col3_text ); ?></p>



				</div>



			</div>







			<hr class="border-slate-200 mb-6">







			<div>



				<a href="<?php echo esc_url( $grab_btn_link ); ?>" target="_blank" rel="noopener noreferrer" class="block w-full text-center py-3 px-6 rounded-xl font-bold text-white bg-[#00b14f] hover:bg-[#009e46] transition duration-200 shadow-md text-base">



					<?php echo function_exists( 'smartcare_format_descriptive_link_text' ) ? smartcare_format_descriptive_link_text( $grab_btn_text, 'Grab PayLater' ) : esc_html( $grab_btn_text ); ?>



				</a>



			</div>



		</div>



	</div>







	<?php // ATOME BNPL POPUP MODAL ?>



	<div id="atome-info-modal" onclick="closeAtomeModalBackdrop(event)" class="smartcare-modal-overlay hidden" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Buy now, pay later with Atome', 'smartcare' ); ?>">



		<div class="smartcare-white-modal-card" onclick="event.stopPropagation()">



			<button type="button" onclick="closeAtomeModal()" class="smartcare-modal-close-dark" aria-label="<?php esc_attr_e( 'Close', 'smartcare' ); ?>">



				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">



					<line x1="18" y1="6" x2="6" y2="18"></line>



					<line x1="6" y1="6" x2="18" y2="18"></line>



				</svg>



			</button>







			<div class="flex items-center justify-between mb-4 pr-10">



				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/payment-atome-dark.svg' ); ?>" alt="Atome" class="skip-lazy no-lazy" style="height:28px!important;width:auto!important;max-width:140px!important;" loading="eager" decoding="sync" data-no-lazy="1" data-skip-lazy="1" data-litespeed-no-opt="1">



				<span class="text-xs uppercase font-extrabold tracking-wider text-slate-900 bg-[#fef9c3] px-2.5 py-1 rounded-full whitespace-nowrap"><?php esc_html_e( 'Official Payment Partner', 'smartcare' ); ?></span>



			</div>



			<h2 class="text-2xl sm:text-3xl font-extrabold text-[#0f172a] tracking-tight leading-tight mb-1">



				<?php echo esc_html( $atome_title ); ?>



			</h2>



			<p class="text-sm text-slate-500 mb-6 font-medium">



				<?php echo esc_html( $atome_subtitle ); ?>



			</p>







			<div class="space-y-4 md:space-y-0 md:grid md:grid-cols-3 md:gap-6 mb-8 text-slate-800">



				<div class="flex items-start gap-3.5 md:block">



					<div class="w-12 h-12 rounded-full bg-[#fef9c3] flex items-center justify-center flex-shrink-0 md:mb-3">



						<svg class="w-6 h-6 text-[#ca8a04]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>



					</div>



					<div>



						<h3 class="text-base font-bold text-[#0f172a] mb-1"><?php echo esc_html( $atome_col1_title ); ?></h3>



						<p class="text-xs sm:text-sm text-slate-500 leading-relaxed"><?php echo esc_html( $atome_col1_text ); ?></p>



					</div>



				</div>



				<div class="flex items-start gap-3.5 md:block">



					<div class="w-12 h-12 rounded-full bg-[#fef9c3] flex items-center justify-center flex-shrink-0 md:mb-3">



						<svg class="w-6 h-6 text-[#ca8a04]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v14a2 2 0 01-2 2z"/></svg>



					</div>



					<div>



						<h3 class="text-base font-bold text-[#0f172a] mb-1"><?php echo esc_html( $atome_col2_title ); ?></h3>



						<p class="text-xs sm:text-sm text-slate-500 leading-relaxed"><?php echo esc_html( $atome_col2_text ); ?></p>



					</div>



				</div>



				<div class="flex items-start gap-3.5 md:block">



					<div class="w-12 h-12 rounded-full bg-[#fef9c3] flex items-center justify-center flex-shrink-0 md:mb-3">



						<svg class="w-6 h-6 text-[#ca8a04]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>



					</div>



					<div>



						<h3 class="text-base font-bold text-[#0f172a] mb-1"><?php echo esc_html( $atome_col3_title ); ?></h3>



						<p class="text-xs sm:text-sm text-slate-500 leading-relaxed"><?php echo esc_html( $atome_col3_text ); ?></p>



					</div>



				</div>



			</div>







			<hr class="border-slate-200 mb-6">







			<div>



				<a href="<?php echo esc_url( $atome_btn_link ); ?>" target="_blank" rel="noopener noreferrer" class="block w-full text-center py-3 px-6 rounded-xl font-extrabold text-[#0f172a] bg-[#F4ED47] hover:bg-[#eae336] transition duration-200 shadow-md text-base">



					<?php echo function_exists( 'smartcare_format_descriptive_link_text' ) ? smartcare_format_descriptive_link_text( $atome_btn_text, 'Atome' ) : esc_html( $atome_btn_text ); ?>



				</a>



			</div>



		</div>



	</div>







	<?php // INSTALLATION GUIDE POPUP MODAL ?>



	<div id="installation-guide-modal" onclick="closeInstallationGuideModalBackdrop(event)" class="smartcare-modal-overlay hidden" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Installation Clearance Guide', 'smartcare' ); ?>">



		<div class="smartcare-guide-modal-card" onclick="event.stopPropagation()">



			<button type="button" onclick="closeInstallationGuideModal()" class="smartcare-modal-close-dark" aria-label="<?php esc_attr_e( 'Close', 'smartcare' ); ?>">



				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">



					<line x1="18" y1="6" x2="6" y2="18"></line>



					<line x1="6" y1="6" x2="18" y2="18"></line>



				</svg>



			</button>







			<div class="p-2 sm:p-4 text-center">



				<img src="<?php echo esc_url( $installation_guide_image ); ?>"



				     data-no-lazy="1"



				     data-skip-lazy="1"



				     data-litespeed-no-opt="1"



				     loading="eager"



				     decoding="sync"



				     alt="<?php esc_attr_e( 'Installation Clearance Guide', 'smartcare' ); ?>"



				     class="skip-lazy no-lazy w-full h-auto max-h-[82vh] object-contain rounded-xl mx-auto shadow-sm">



			</div>



		</div>



	</div>







	<?php 



	// SECTION 1: MODERN DESIGN (HERO OVERVIEW)



	$has_modern_design = ( ! empty( $hero_headline ) || ! empty( $hero_subhead ) || ! empty( $hero_img_acf ) || $has_3d_model );



	if ( $has_modern_design ) : 



	?>



		<?php // BACKGROUND AMBIENT GLOWS (AURA BEAM EFFECT) ?>



		<div class="fixed top-0 left-1/4 w-[500px] h-[500px] bg-cyan-500/15 aura-bg animate-aura-pulse pointer-events-none"></div>



		<div class="fixed top-1/3 right-1/4 w-[600px] h-[600px] bg-purple-600/15 aura-bg animate-aura-pulse pointer-events-none" style="animation-delay: -3s;"></div>



		<div class="fixed bottom-10 left-1/3 w-[550px] h-[550px] bg-pink-500/10 aura-bg animate-aura-pulse pointer-events-none" style="animation-delay: -5s;"></div>







		<section id="overview" class="relative pt-12 pb-20 md:pt-20 md:pb-32 overflow-hidden">



			<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">







				<?php if ( ! empty( $hero_headline ) ) : ?>



					<h2 class="text-4xl sm:text-6xl md:text-7xl font-extrabold tracking-tight text-white max-w-5xl mx-auto leading-tight">



						<?php echo wp_kses_post( $hero_headline ); ?>



					</h2>



				<?php endif; ?>







				<?php if ( ! empty( $hero_subhead ) ) : ?>



					<p class="mt-6 text-lg sm:text-xl text-gray-400 max-w-3xl mx-auto font-normal leading-relaxed">



						<?php echo esc_html( $hero_subhead ); ?>



					</p>



				<?php endif; ?>







				<?php if ( ! empty( $hero_btn1_text ) || ! empty( $hero_btn2_text ) ) : ?>



					<div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">



						<?php if ( ! empty( $hero_btn1_text ) ) : ?>



							<a href="<?php echo esc_attr( $hero_btn1_link ?: '#models' ); ?>" class="w-full sm:w-auto px-8 py-4 rounded-xl bg-gradient-to-r from-cyan-500 via-purple-600 to-pink-500 text-white font-semibold shadow-lg shadow-purple-500/25 hover:shadow-cyan-500/40 hover:scale-105 transition-all duration-300 text-center">



								<?php echo esc_html( sprintf( $hero_btn1_text, $product_title ) ); ?>



							</a>



						<?php endif; ?>



						<?php if ( ! empty( $hero_btn2_text ) ) : ?>



							<a href="<?php echo esc_attr( $hero_btn2_link ?: '#finishes' ); ?>" class="w-full sm:w-auto px-8 py-4 rounded-xl glass-card text-gray-200 font-semibold hover:bg-white/10 hover:text-white transition-all duration-300 border border-white/10 text-center">



								<?php echo esc_html( $hero_btn2_text ); ?>



							</a>



						<?php endif; ?>



					</div>



				<?php endif; ?>







				<?php if ( $has_3d_model || ! empty( $hero_img_url ) ) : ?>



					<div class="mt-16 relative max-w-4xl mx-auto group" id="modern-design-stage">



						<div class="absolute -inset-1 bg-gradient-to-r from-cyan-500 via-purple-600 to-pink-500 rounded-3xl blur-2xl opacity-40 group-hover:opacity-75 transition duration-1000 group-hover:duration-200"></div>



						<div class="relative liquid-glass-container rounded-3xl p-4 sm:p-8">



							<div class="liquid-glass-blob animate-liquid-flow"></div>



							



							<?php if ( $has_3d_model ) : ?>



								<div class="modern-3d-wrapper relative z-10 w-full h-[360px] sm:h-[440px] md:h-[500px]">



									<div id="modern-3d-loading-card" class="modern-3d-loader absolute inset-0 z-20 flex flex-col items-center justify-center pointer-events-none transition-all duration-500">



										<div class="glass-card border border-white/15 px-6 py-4 rounded-2xl flex flex-col items-center gap-3 backdrop-blur-xl shadow-2xl bg-[#0b0f17]/85 pointer-events-auto">



											<div class="flex items-center gap-3">



												<div class="w-5 h-5 rounded-full border-2 border-cyan-400 border-t-transparent animate-spin"></div>



												<span id="modern-3d-loading-text" class="text-xs sm:text-sm font-semibold tracking-wide text-white"><?php esc_html_e( 'Loading 3D Model...', 'smartcare' ); ?></span>



											</div>



											<div class="w-44 h-1.5 bg-white/10 rounded-full overflow-hidden">



												<div id="modern-3d-progress-bar" class="h-full bg-gradient-to-r from-cyan-400 via-purple-500 to-pink-500 rounded-full transition-all duration-200" style="width: 20%;"></div>



											</div>



										</div>



									</div>







									<model-viewer



										id="modern-design-model-viewer"



										src=""



										crossorigin="anonymous"



										data-src="<?php echo esc_url( ! empty( $model_file_black ) ? $model_file_black : $default_3d_model_url ); ?>"



										data-src-black="<?php echo esc_url( ! empty( $model_file_black ) ? $model_file_black : $default_3d_model_url ); ?>"



										poster="<?php echo esc_url( ! empty( $model_poster_acf ) ? $model_poster_acf : $hero_img_url ); ?>"



										alt="Smartvard <?php echo esc_attr( $product_title ); ?> 3D Model"



										auto-rotate



										camera-controls



										shadow-intensity="1.5"



										camera-orbit="0deg 75deg 105%"



										touch-action="pan-y"



										interaction-prompt="none"



										class="w-full h-full">



									</model-viewer>



									<div class="modern-3d-badge pointer-events-none">



										<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>



										<span><?php esc_html_e( 'Interactive 3D • Drag to rotate', 'smartcare' ); ?></span>



									</div>



								</div>



							<?php elseif ( ! empty( $hero_img_url ) ) : ?>



								<img src="<?php echo esc_url( $hero_img_url ); ?>" 



								     alt="Smartvard <?php echo esc_attr( $product_title ); ?> automated laundry system" 



								     class="relative z-10 w-full h-auto object-contain max-h-[420px] mx-auto animate-float filter drop-shadow-2xl"



								     loading="lazy">



							<?php endif; ?>



						</div>



					</div>



				<?php endif; ?>







			</div>



		</section>



	<?php endif; ?>







	<?php // SECTION 2: SMARTVARD AT A GLANCE (Stat Numerals) ?>



	<?php if ( $has_glance ) : ?>



		<section class="py-16 md:py-24 bg-slate-950/60 border-y border-white/5 relative z-10 overflow-hidden">



			<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">



				



				<?php if ( ! empty( $glance_eyebrow ) || ! empty( $glance_heading ) ) : ?>



					<div class="text-center mb-16">



						<?php if ( ! empty( $glance_eyebrow ) ) : ?>



							<span class="text-xs uppercase tracking-widest text-cyan-400 font-bold"><?php echo esc_html( $glance_eyebrow ); ?></span>



						<?php endif; ?>



						<?php if ( ! empty( $glance_heading ) ) : ?>



							<h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-2"><?php echo esc_html( $glance_heading ); ?></h2>



						<?php endif; ?>



					</div>



				<?php endif; ?>







				<div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">



					<?php 



					while ( have_rows( 'glance_stat_cards', $product_id ) ) :



						the_row();



						$c_num   = get_sub_field( 'stat_number' );



						$c_unt   = get_sub_field( 'stat_unit' );



						$c_lbl   = get_sub_field( 'stat_label' );



						$c_color = get_sub_field( 'stat_color' ) ?: 'cyan_blue';







						if ( empty( $c_num ) && empty( $c_lbl ) ) {



							continue;



						}







						$gradient_class = 'from-cyan-400 to-blue-500';



						$border_hover   = 'hover:border-cyan-500/40';



						$text_hover     = 'group-hover:text-cyan-300';







						if ( 'purple_pink' === $c_color ) {



							$gradient_class = 'from-purple-400 to-pink-500';



							$border_hover   = 'hover:border-purple-500/40';



							$text_hover     = 'group-hover:text-purple-300';



						} elseif ( 'pink_rose' === $c_color ) {



							$gradient_class = 'from-pink-400 to-rose-500';



							$border_hover   = 'hover:border-pink-500/40';



							$text_hover     = 'group-hover:text-pink-300';



						} elseif ( 'amber_orange' === $c_color ) {



							$gradient_class = 'from-amber-400 to-orange-500';



							$border_hover   = 'hover:border-amber-500/40';



							$text_hover     = 'group-hover:text-amber-300';



						}



					?>



						<div class="glass-card rounded-2xl p-6 sm:p-8 text-center <?php echo esc_attr( $border_hover ); ?> transition-custom group">



							<div class="text-4xl sm:text-6xl font-black text-transparent bg-clip-text bg-gradient-to-r <?php echo esc_attr( $gradient_class ); ?> tracking-tight flex items-center justify-center">



								<span class="counter" data-target="<?php echo esc_attr( $c_num ); ?>"><?php echo esc_html( $c_num ); ?></span><?php if ( ! empty( $c_unt ) ) : ?><span class="ml-1 text-2xl sm:text-3xl"><?php echo esc_html( $c_unt ); ?></span><?php endif; ?>



							</div>



							<?php if ( ! empty( $c_lbl ) ) : ?>



								<div class="mt-3 text-sm sm:text-base font-semibold text-gray-300 <?php echo esc_attr( $text_hover ); ?> transition-colors">



									<?php echo esc_html( $c_lbl ); ?>



								</div>



							<?php endif; ?>



						</div>



					<?php endwhile; ?>



				</div>







			</div>



		</section>



	<?php endif; ?>







		<?php
	if ( 'scroll_expansion' !== $spotlight_layout_mode ) :

		// SECTION 3 (CLASSIC / OLD): SPOTLIGHT MODEL CARD (#models)
		$has_spotlight = ( ! empty( $spotlight_heading ) || ! empty( $spotlight_subtitle ) || $has_spotlight_pills || ! empty( $spotlight_tagline ) );

		if ( $has_spotlight ) :
	?>

		<section id="models" class="py-20 md:py-32 relative z-10 overflow-hidden">
			<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

				<?php if ( ! empty( $spotlight_eyebrow ) || ! empty( $spotlight_heading ) || ! empty( $spotlight_subtitle ) ) : ?>
					<div class="text-center max-w-3xl mx-auto mb-16">
						<?php if ( ! empty( $spotlight_eyebrow ) ) : ?>
							<span class="text-xs uppercase tracking-widest text-purple-400 font-bold"><?php echo esc_html( $spotlight_eyebrow ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $spotlight_heading ) ) : ?>
							<h2 class="text-3xl sm:text-5xl font-extrabold text-white mt-2"><?php echo esc_html( sprintf( $spotlight_heading, $product_title ) ); ?></h2>
						<?php endif; ?>
						<?php if ( ! empty( $spotlight_subtitle ) ) : ?>
							<p class="mt-4 text-gray-400 text-base sm:text-lg"><?php echo wp_kses_post( $spotlight_subtitle ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="grid grid-cols-1 max-w-2xl mx-auto gap-8 lg:gap-12">
					<article class="glass-card rounded-3xl overflow-hidden hover:border-cyan-500/50 transition-all duration-500 flex flex-col justify-between group relative">
						<div class="absolute top-0 right-0 w-64 h-64 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none group-hover:bg-cyan-500/20 transition-all"></div>

						<div class="p-6 sm:p-8">
							<?php if ( ! empty( $hero_img_url ) ) : ?>
								<div class="relative liquid-glass-container rounded-2xl p-6 mb-8 text-center min-h-[260px] flex items-center justify-center">
									<div class="liquid-glass-blob animate-liquid-flow"></div>
									<span class="absolute top-4 left-4 z-20 bg-gradient-to-r from-cyan-500 to-blue-600 text-white text-xs font-extrabold px-3 py-1.5 rounded-full tracking-wider shadow-lg">
										<?php echo esc_html( ! empty( $spotlight_badge ) ? sprintf( $spotlight_badge, $product_title ) : $product_title . ' · SMARTVARD' ); ?>
									</span>
									<img src="<?php echo esc_url( $hero_img_url ); ?>"
									     alt="<?php echo esc_attr( $product_title ); ?>"
									     class="relative z-10 max-h-56 w-auto object-contain transition-transform duration-500 group-hover:scale-105 filter drop-shadow-xl max-w-full"
									     loading="lazy">
								</div>
							<?php endif; ?>

							<div class="space-y-4">
								<h3 class="text-2xl sm:text-3xl font-extrabold text-white group-hover:text-cyan-400 transition-colors"><?php echo esc_html( $product_title ); ?></h3>

								<?php if ( ! empty( $spotlight_tagline ) ) : ?>
									<p class="text-sm sm:text-base text-gray-300 font-medium"><?php echo esc_html( $spotlight_tagline ); ?></p>
								<?php endif; ?>

								<?php if ( $has_spotlight_pills ) : ?>
									<div class="flex flex-wrap gap-2 pt-2">
										<?php
										while ( have_rows( 'spotlight_specs_pills', $product_id ) ) :
											the_row();
											$p_txt   = get_sub_field( 'pill_text' );
											$p_style = get_sub_field( 'pill_style' ) ?: 'default';
											if ( empty( $p_txt ) ) continue;

											$pill_class = 'bg-slate-800/80 text-gray-300 border-white/5';
											if ( 'cyan' === $p_style ) {
												$pill_class = 'bg-slate-800/80 text-cyan-300 border-cyan-500/20';
											} elseif ( 'purple' === $p_style ) {
												$pill_class = 'bg-slate-800/80 text-purple-300 border-purple-500/20';
											} elseif ( 'pink' === $p_style ) {
												$pill_class = 'bg-slate-800/80 text-pink-300 border-pink-500/20';
											}
										?>
											<span class="<?php echo esc_attr( $pill_class ); ?> text-xs px-3 py-1.5 rounded-lg border"><?php echo esc_html( $p_txt ); ?></span>
										<?php endwhile; ?>
									</div>
								<?php endif; ?>
							</div>
						</div>

						<?php if ( ! empty( $spotlight_enquire_btn ) ) :
							$enq_target = ! empty( $spotlight_enquire_lnk ) ? $spotlight_enquire_lnk : $wa_url;
						?>
							<div class="p-6 sm:p-8 pt-0 flex items-center gap-4">
								<a href="<?php echo esc_url( $enq_target ); ?>" target="_blank" rel="noopener" class="w-full py-4 px-6 rounded-xl bg-gradient-to-r from-cyan-500 via-purple-600 to-pink-500 text-white font-bold text-base shadow-lg shadow-cyan-500/20 hover:shadow-cyan-500/40 hover:scale-[1.02] transition-all text-center tracking-wide">
									<?php echo esc_html( $spotlight_enquire_btn ); ?>
								</a>
							</div>
						<?php endif; ?>
					</article>
				</div>

				<?php if ( $has_tech_specs ) : ?>
					<div class="mt-12 text-center">
						<button type="button" onclick="openCompareModal()" class="inline-flex items-center gap-2 px-8 py-4 rounded-xl glass-card text-white hover:border-cyan-500/50 transition-all text-base font-bold shadow-lg cursor-pointer">
							<span><?php echo esc_html( ! empty( $spotlight_compare_btn ) ? $spotlight_compare_btn : __( 'View Detailed Specifications', 'smartcare' ) ); ?></span>
							<svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
						</button>
					</div>
				<?php endif; ?>

			</div>
		</section>

	<?php
		endif;
	else :
	// SECTION 3: SCROLL EXPANSION, 4-TILE HARDWARE BENTO & INLINE TECHNICAL SPECS (#models)

	// Normalize Energy Consumption items (new repeater first, legacy Tab 5 repeater fallback)
	$energy_items = array();
	if ( ! empty( $spec_energy_items ) && is_array( $spec_energy_items ) ) {
		foreach ( $spec_energy_items as $e_row ) {
			$c_name = isset( $e_row['component_name'] ) ? trim( (string) $e_row['component_name'] ) : '';
			$c_det  = isset( $e_row['consumption_detail'] ) ? trim( (string) $e_row['consumption_detail'] ) : '';
			if ( '' !== $c_name || '' !== $c_det ) {
				$energy_items[] = array( 'name' => $c_name, 'detail' => $c_det );
			}
		}
	}

	// Normalize Electrical & Installation chips
	$electrical_chips = array();
	if ( ! empty( $spec_electrical_opts ) && is_array( $spec_electrical_opts ) ) {
		foreach ( $spec_electrical_opts as $el_row ) {
			$el_lbl = isset( $el_row['option_label'] ) ? trim( (string) $el_row['option_label'] ) : '';
			if ( '' !== $el_lbl ) {
				$electrical_chips[] = array(
					'label'     => $el_lbl,
					'highlight' => ! empty( $el_row['is_highlighted'] ),
				);
			}
		}
	}

	// Parse legacy technical_specifications repeater cleanly so existing products lose zero data
	$legacy_dims        = array();
	$legacy_extra_rows  = array();
	$redundant_spec_keys = array(
		'model', 'lifting capacity', 'scissor mechanism', 'drying system',
		'air care', 'disinfection', 'control system', 'poles', 'extendable poles',
		'poles width', 'parts warranty', 'motor warranty',
	);

	if ( ! empty( $legacy_tech_rows ) && is_array( $legacy_tech_rows ) ) {
		foreach ( $legacy_tech_rows as $lrow ) {
			$lname = isset( $lrow['feature_name'] ) ? trim( (string) $lrow['feature_name'] ) : '';
			$lval  = isset( $lrow['feature_value'] ) ? trim( (string) $lrow['feature_value'] ) : '';
			$lhl   = isset( $lrow['feature_highlight'] ) ? (string) $lrow['feature_highlight'] : 'default';
			if ( '' === $lname && '' === $lval ) {
				continue;
			}
			$lname_low = strtolower( $lname );
			$lines     = array_values( array_filter( array_map( function( $s ) {
				return trim( ltrim( trim( $s ), "•*- \t\n\r\0\x0B" ) );
			}, preg_split( '/\r\n|\r|\n/', $lval ) ) ) );

			if ( false !== strpos( $lname_low, 'energy' ) ) {
				if ( empty( $energy_items ) ) {
					foreach ( $lines as $line ) {
						$parts = explode( ':', $line, 2 );
						if ( 2 === count( $parts ) ) {
							$energy_items[] = array( 'name' => trim( $parts[0] ), 'detail' => trim( $parts[1] ) );
						} else {
							$energy_items[] = array( 'name' => $line, 'detail' => '' );
						}
					}
				}
			} elseif ( false !== strpos( $lname_low, 'electrical' ) ) {
				if ( empty( $electrical_chips ) ) {
					foreach ( $lines as $line ) {
						if ( 0 === stripos( $line, 'either one' ) ) {
							continue;
						}
						$electrical_chips[] = array(
							'label'     => $line,
							'highlight' => ( false !== stripos( $line, 'free' ) && false !== stripos( $line, 'install' ) ),
						);
					}
				}
			} elseif ( false !== strpos( $lname_low, 'dimension' ) ) {
				if ( empty( $spec_base_unit ) ) {
					foreach ( $lines as $line ) {
						$parts = explode( ':', $line, 2 );
						if ( 2 === count( $parts ) ) {
							$legacy_dims[] = array( 'label' => trim( $parts[0] ), 'value' => trim( $parts[1] ) );
						} else {
							$legacy_dims[] = array( 'label' => __( 'Dimension', 'smartcare' ), 'value' => $line );
						}
					}
				}
			} elseif ( false !== strpos( $lname_low, 'clip' ) ) {
				if ( empty( $spec_clips ) && '' !== $lval ) {
					$spec_clips = $lval;
				}
			} elseif ( false !== strpos( $lname_low, 'aura' ) ) {
				if ( empty( $spec_aura_beam_label ) && '' !== $lval ) {
					$spec_aura_beam_label = $lval;
				}
			} elseif ( ! in_array( $lname_low, $redundant_spec_keys, true ) ) {
				$legacy_extra_rows[] = array(
					'label' => $lname,
					'value' => $lval,
					'hl'    => $lhl,
				);
			}
		}
	}

	// Build shared Core Performance & Structure rows automatically from Tab 9 + Tab 5 additions
	$drying_parts = array_filter( array( $shared_fans, $shared_heaters ) );
	$drying_str   = implode( ' + ', $drying_parts );

	$aircare_parts = array();
	if ( $shared_ion ) {
		$aircare_parts[] = 'IonHalo';
	}
	if ( $shared_mite ) {
		$aircare_parts[] = 'DustHalo';
	}
	$aircare_str = implode( ' + ', $aircare_parts );

	$aura_display = '';
	if ( '' !== $spec_aura_beam_label ) {
		$aura_display = $spec_aura_beam_label;
	} elseif ( $shared_indicator ) {
		$aura_display = 'AuraBeam';
	}

	$ctrl_parts = array();
	if ( $shared_remote ) {
		$ctrl_parts[] = 'Handheld Remote';
	}
	if ( $shared_app ) {
		$ctrl_parts[] = 'App';
	}
	if ( $shared_voice ) {
		$ctrl_parts[] = 'Voice';
	}
	$ctrl_str = implode( ' + ', $ctrl_parts );

	$core_spec_rows = array();
	if ( '' !== $shared_capacity || '' !== $shared_scissor || '' !== $drying_str || '' !== $spec_clips || '' !== $shared_poles ) {
		$core_spec_rows[] = array( 'label' => __( 'Model', 'smartcare' ), 'value' => $product_title, 'hl' => 'cyan' );
	}
	if ( '' !== $shared_capacity ) {
		$core_spec_rows[] = array( 'label' => __( 'Lifting Capacity', 'smartcare' ), 'value' => $shared_capacity, 'hl' => 'default' );
	}
	if ( '' !== $shared_scissor ) {
		$core_spec_rows[] = array( 'label' => __( 'Scissor Mechanism', 'smartcare' ), 'value' => $shared_scissor, 'hl' => 'cyan' );
	}
	if ( '' !== $drying_str ) {
		$core_spec_rows[] = array( 'label' => __( 'Drying System', 'smartcare' ), 'value' => $drying_str, 'hl' => 'default' );
	}
	if ( '' !== $aircare_str ) {
		$core_spec_rows[] = array( 'label' => __( 'Air Care', 'smartcare' ), 'value' => $aircare_str, 'hl' => 'default' );
	}
	if ( $shared_uv ) {
		$core_spec_rows[] = array( 'label' => __( 'Disinfection', 'smartcare' ), 'value' => 'UV Light', 'hl' => 'cyan' );
	}
	if ( '' !== $aura_display ) {
		$core_spec_rows[] = array( 'label' => __( 'AuraBeam', 'smartcare' ), 'value' => $aura_display, 'hl' => 'pink' );
	}
	if ( '' !== $ctrl_str ) {
		$core_spec_rows[] = array( 'label' => __( 'Control System', 'smartcare' ), 'value' => $ctrl_str, 'hl' => 'default' );
	}
	if ( '' !== $spec_clips ) {
		$core_spec_rows[] = array( 'label' => __( 'Inbuilt Clips', 'smartcare' ), 'value' => $spec_clips, 'hl' => 'default' );
	}
	$prod_slug       = $product ? strtolower( (string) $product->get_slug() ) : '';
	$is_fixed_poles  = in_array( $prod_slug, array( 'helios', 'hexagale' ), true );
	$poles_row_label = '' !== $spec_poles_label ? $spec_poles_label : ( $is_fixed_poles ? __( 'Poles', 'smartcare' ) : __( 'Extendable Poles', 'smartcare' ) );
	$poles_len_label = ( 0 === strcasecmp( $poles_row_label, 'Poles' ) ) ? __( 'Poles Length', 'smartcare' ) : __( 'Extendable Poles Length', 'smartcare' );

	if ( '' !== $shared_poles ) {
		$core_spec_rows[] = array( 'label' => $poles_row_label, 'value' => $shared_poles, 'hl' => 'default' );
	}
	foreach ( $legacy_extra_rows as $erow ) {
		$core_spec_rows[] = $erow;
	}

	// Build Dimensions rows from Tab 5 Base Unit + Tab 9 Dimensions
	$dim_spec_rows = array();
	if ( '' !== $spec_base_unit ) {
		$dim_spec_rows[] = array( 'label' => __( 'Base Unit', 'smartcare' ), 'value' => $spec_base_unit );
	}
	if ( '' !== $shared_width ) {
		$width_val = '' !== $spec_width_rec ? trim( $shared_width . ' ' . $spec_width_rec ) : $shared_width;
		$dim_spec_rows[] = array( 'label' => __( 'Poles Width', 'smartcare' ), 'value' => $width_val );
	}
	if ( '' !== $shared_ext_length ) {
		$dim_spec_rows[] = array( 'label' => $poles_len_label, 'value' => $shared_ext_length );
	}
	if ( '' !== $shared_dropdown ) {
		$dim_spec_rows[] = array( 'label' => __( 'Drop Down Distance', 'smartcare' ), 'value' => $shared_dropdown );
	}
	if ( ! empty( $legacy_dims ) ) {
		foreach ( $legacy_dims as $ld ) {
			$dim_spec_rows[] = $ld;
		}
	}

	// Helper to locate wattage details from Energy Consumption for Bento Tiles without re-entry
	$find_energy_detail = function( $keyword ) use ( $energy_items ) {
		foreach ( $energy_items as $ei ) {
			if ( false !== stripos( $ei['name'], $keyword ) ) {
				return trim( $ei['name'] . ( '' !== $ei['detail'] ? ': ' . $ei['detail'] : '' ) );
			}
		}
		return '';
	};

	// Build 4-Tile Hardware Bento Cards (Custom override OR synced cleanly from Tab 9 + Tab 5)
	$bento_tiles = array();
	if ( ! empty( $expand_custom_bento ) && is_array( $expand_custom_bento ) ) {
		foreach ( $expand_custom_bento as $c_tile ) {
			$c_stat  = isset( $c_tile['stat_value'] ) ? trim( (string) $c_tile['stat_value'] ) : '';
			$c_title = isset( $c_tile['title'] ) ? trim( (string) $c_tile['title'] ) : '';
			$c_eye   = isset( $c_tile['eyebrow'] ) ? trim( (string) $c_tile['eyebrow'] ) : '';
			$c_bul   = isset( $c_tile['bullets'] ) ? trim( (string) $c_tile['bullets'] ) : '';
			if ( '' === $c_stat && '' === $c_title && '' === $c_bul ) {
				continue;
			}
			$b_lines = '' !== $c_bul ? array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $c_bul ) ) ) ) : array();
			$bento_tiles[] = array(
				'eyebrow' => $c_eye,
				'stat'    => $c_stat,
				'title'   => $c_title,
				'accent'  => ! empty( $c_tile['accent_color'] ) ? $c_tile['accent_color'] : 'cyan',
				'icon'    => ! empty( $c_tile['icon_type'] ) ? $c_tile['icon_type'] : 'structure',
				'bullets' => $b_lines,
			);
		}
	} else {
		// Tile 1: Structure & Load
		$t1_bullets = array();
		if ( '' !== $shared_capacity ) {
			$t1_bullets[] = $shared_capacity . ' ' . __( 'lifting capacity', 'smartcare' );
		}
		if ( '' !== $shared_poles ) {
			$t1_bullets[] = $shared_poles;
		}
		if ( '' !== $spec_clips ) {
			$t1_bullets[] = $spec_clips;
		}
		if ( '' !== $shared_capacity || '' !== $shared_scissor || ! empty( $t1_bullets ) ) {
			$bento_tiles[] = array(
				'eyebrow' => __( 'Structure & Load', 'smartcare' ),
				'stat'    => $shared_capacity,
				'title'   => '' !== $shared_scissor ? $shared_scissor : '',
				'accent'  => 'cyan',
				'icon'    => 'structure',
				'bullets' => $t1_bullets,
			);
		}

		// Tile 2: Thermal Drying
		$t2_bullets = array();
		$heater_en  = $find_energy_detail( 'heater' );
		$fan_en     = $find_energy_detail( 'fan' );
		if ( '' !== $heater_en ) {
			$t2_bullets[] = $heater_en;
		} elseif ( '' !== $shared_heaters ) {
			$t2_bullets[] = $shared_heaters;
		}
		if ( '' !== $fan_en ) {
			$t2_bullets[] = $fan_en;
		} elseif ( '' !== $shared_fans ) {
			$t2_bullets[] = $shared_fans;
		}
		if ( '' !== $shared_speed && ( '' === $fan_en || false === stripos( $fan_en, $shared_speed ) ) ) {
			$t2_bullets[] = __( 'Airflow Speed:', 'smartcare' ) . ' ' . $shared_speed;
		}
		$t2_stat  = ( '' !== $shared_temp && 'Fan only' !== $shared_temp ) ? $shared_temp : $shared_speed;
		$t2_title = implode( ' · ', array_filter( array( $shared_fans, $shared_heaters ) ) );
		if ( '' !== $t2_stat || '' !== $t2_title || ! empty( $t2_bullets ) ) {
			$bento_tiles[] = array(
				'eyebrow' => __( 'Thermal Drying', 'smartcare' ),
				'stat'    => $t2_stat,
				'title'   => $t2_title,
				'accent'  => 'white',
				'icon'    => 'drying',
				'bullets' => $t2_bullets,
			);
		}

		// Tile 3: Air & Hygiene
		$t3_stat_parts = array();
		$t3_title_parts = array();
		$t3_bullets    = array();
		if ( $shared_uv ) {
			$t3_stat_parts[]  = 'UV';
			$t3_title_parts[] = 'UV Light';
			$t3_bullets[]     = __( 'UV Light active disinfection', 'smartcare' );
		}
		if ( $shared_ion ) {
			$t3_stat_parts[]  = 'Ion';
			$t3_title_parts[] = 'IonHalo';
			$ion_en           = $find_energy_detail( 'ion' );
			$t3_bullets[]     = '' !== $ion_en ? 'IonHalo (' . $ion_en . ')' : __( 'IonHalo active air care', 'smartcare' );
		}
		if ( $shared_mite ) {
			$t3_stat_parts[]  = 'DustHalo';
			$t3_title_parts[] = 'DustHalo';
			$t3_bullets[]     = __( 'DustHalo mite removal', 'smartcare' );
		}
		if ( ! empty( $t3_title_parts ) ) {
			$bento_tiles[] = array(
				'eyebrow' => __( 'Air & Hygiene', 'smartcare' ),
				'stat'    => implode( ' + ', $t3_stat_parts ),
				'title'   => implode( ' · ', $t3_title_parts ),
				'accent'  => 'purple',
				'icon'    => 'hygiene',
				'bullets' => $t3_bullets,
			);
		}

		// Tile 4: Lighting & Smart
		$t4_bullets = array();
		$led_en     = $find_energy_detail( 'led' );
		if ( '' !== $aura_display ) {
			$t4_bullets[] = $aura_display;
		}
		if ( '' !== $led_en ) {
			$t4_bullets[] = $led_en;
		} elseif ( $shared_led ) {
			$t4_bullets[] = __( 'Integrated LED Lighting', 'smartcare' );
		}
		if ( '' !== $ctrl_str ) {
			$t4_bullets[] = $ctrl_str;
		}
		$t4_stat = '';
		if ( '' !== $aura_display && false !== stripos( $aura_display, 'dual' ) ) {
			$t4_stat = __( 'Dual', 'smartcare' );
		} elseif ( '' !== $aura_display ) {
			$t4_stat = 'AuraBeam';
		} elseif ( $shared_led ) {
			$t4_stat = 'LED';
		} elseif ( $shared_app || $shared_voice ) {
			$t4_stat = __( 'Smart', 'smartcare' );
		}
		$t4_title = implode( ' · ', array_filter( array( $aura_display ?: ( $shared_led ? 'LED Light' : '' ), $ctrl_str ) ) );
		if ( '' !== $t4_stat || '' !== $t4_title || ! empty( $t4_bullets ) ) {
			$bento_tiles[] = array(
				'eyebrow' => __( 'Lighting & Smart', 'smartcare' ),
				'stat'    => $t4_stat,
				'title'   => $t4_title,
				'accent'  => 'pink',
				'icon'    => 'lighting',
				'bullets' => $t4_bullets,
			);
		}
	}

	// Determine active media for Section 3 (strict single mode selected by admin)
	$active_video_src   = ( 'video' === $expand_media_mode ) ? $expand_video_src : '';
	$active_video_post  = ! empty( $expand_poster_url ) ? $expand_poster_url : $hero_img_url;
	$active_image_src   = ( 'image' === $expand_media_mode ) ? ( ! empty( $expand_center_url ) ? $expand_center_url : $hero_img_url ) : '';
	$active_yt_raw      = ( 'youtube' === $expand_media_mode ) ? ( ! empty( $expand_yt_override ) ? $expand_yt_override : $yt_url ) : '';
	$active_yt_id       = ! empty( $active_yt_raw ) ? smartcare_get_youtube_id( $active_yt_raw ) : '';
	$active_yt_embed    = '';
	if ( ! empty( $active_yt_id ) ) {
		$active_yt_embed = 'https://www.youtube-nocookie.com/embed/' . $active_yt_id . '?autoplay=1&mute=1&loop=1&controls=0&rel=0&disablekb=1&modestbranding=1&playlist=' . $active_yt_id;
		if ( '' !== $expand_video_start && is_numeric( $expand_video_start ) && intval( $expand_video_start ) >= 0 ) {
			$active_yt_embed .= '&start=' . absint( $expand_video_start );
		}
		if ( '' !== $expand_video_end && is_numeric( $expand_video_end ) && intval( $expand_video_end ) > 0 ) {
			$active_yt_embed .= '&end=' . absint( $expand_video_end );
		}
	}

	$has_stage_media    = ( ! empty( $active_video_src ) || ! empty( $active_image_src ) || ! empty( $active_yt_embed ) );
	$has_power_group    = ( ! empty( $energy_items ) || ! empty( $electrical_chips ) );
	$has_inline_specs   = ( ! empty( $core_spec_rows ) || $has_power_group || ! empty( $dim_spec_rows ) );
	$has_expanded_area  = ( ! empty( $expand_eyebrow ) || ! empty( $expand_heading ) || ! empty( $expand_tagline ) || ! empty( $expand_subtitle ) || ! empty( $bento_tiles ) || $has_inline_specs );
	$split_title_rest   = ! empty( $expand_heading ) ? sprintf( $expand_heading, $product_title ) : '';

	if ( $has_stage_media || $has_expanded_area ) :
	?>

		<section id="models" class="svp-expand-section relative z-10<?php echo $has_stage_media ? '' : ' no-stage-media'; ?>">

			<?php if ( $has_stage_media ) : ?>

				<div id="svpExpandTrack" class="svp-expand-track" data-media-mode="<?php echo esc_attr( $expand_media_mode ); ?>">

					<div id="svpExpandStage" class="svp-expand-stage">

						<?php if ( ! empty( $expand_bg_url ) ) : ?>
							<div id="svpHeroBgLayer" class="svp-expand-bg-layer">
								<img src="<?php echo esc_url( $expand_bg_url ); ?>"
								     alt="<?php echo esc_attr( $product_title ); ?>"
								     class="svp-expand-bg-img"
								     loading="lazy">
								<div class="svp-expand-bg-overlay"></div>
							</div>
						<?php endif; ?>

						<div id="svpMediaCard" class="svp-media-card-wrapper">

							<div class="svp-media-card-inner">

								<?php if ( ! empty( $active_video_src ) ) : ?>
									<div class="w-full h-full relative">
										<video id="svpHeroVideo"
										       data-src="<?php echo esc_url( $active_video_src ); ?>"
										       <?php if ( ! empty( $active_video_post ) ) : ?>poster="<?php echo esc_url( $active_video_post ); ?>"<?php endif; ?>
										       <?php if ( '' !== $expand_video_start && is_numeric( $expand_video_start ) ) : ?>data-clip-start="<?php echo esc_attr( floatval( $expand_video_start ) ); ?>"<?php endif; ?>
										       <?php if ( '' !== $expand_video_end && is_numeric( $expand_video_end ) && floatval( $expand_video_end ) > 0 ) : ?>data-clip-end="<?php echo esc_attr( floatval( $expand_video_end ) ); ?>"<?php endif; ?>
										       muted
										       loop
										       playsinline
										       webkit-playsinline
										       disablepictureinpicture
										       preload="none"
										       class="svp-media-element">
										</video>
										<div id="svpMediaOverlay" class="svp-media-dark-overlay"></div>
										<div id="svpVideoLoader" class="svp-video-loader is-loading" role="status" aria-live="polite" aria-hidden="false">
											<div class="svp-video-loader__shimmer" aria-hidden="true"></div>
											<div class="svp-video-loader__pill">
												<span class="svp-video-loader__spinner" aria-hidden="true"></span>
												<span class="svp-video-loader__text"><?php esc_html_e( 'Loading video…', 'smartcare' ); ?></span>
											</div>
										</div>
									</div>
								<?php elseif ( ! empty( $active_image_src ) ) : ?>
									<div class="w-full h-full relative">
										<img src="<?php echo esc_url( $active_image_src ); ?>"
										     alt="<?php echo esc_attr( $product_title ); ?>"
										     class="svp-media-element"
										     loading="lazy">
										<div id="svpMediaOverlay" class="svp-media-dark-overlay"></div>
									</div>
								<?php elseif ( ! empty( $active_yt_embed ) ) : ?>
									<div class="w-full h-full relative">
										<iframe id="svpHeroYoutube"
										        class="w-full h-full rounded-2xl pointer-events-none"
										        src="about:blank"
										        data-src="<?php echo esc_url( $active_yt_embed ); ?>"
										        title="<?php echo esc_attr( $product_title ); ?>"
										        frameborder="0"
										        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
										        allowfullscreen>
										</iframe>
										<div id="svpMediaOverlay" class="svp-media-dark-overlay"></div>
									</div>
								<?php endif; ?>

							</div>

							<?php if ( ! empty( $expand_split_pre ) || ! empty( $split_title_rest ) ) : ?>
								<div id="svpHeadlineStage" class="svp-headline-stage">
									<?php if ( ! empty( $expand_split_pre ) ) : ?>
										<span id="svpHeadlineFirstWord" class="svp-headline-word accent"><?php echo esc_html( $expand_split_pre ); ?></span>
									<?php endif; ?>
									<?php if ( ! empty( $split_title_rest ) ) : ?>
										<h2 id="svpHeadlineRest" class="svp-headline-word model-title"><?php echo esc_html( $split_title_rest ); ?></h2>
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $expand_tagline ) || ! empty( $expand_scroll_hint ) ) : ?>
								<div class="svp-media-subtext-container">
									<?php if ( ! empty( $expand_tagline ) ) : ?>
										<p id="svpMediaTagline" class="svp-media-date-text"><?php echo esc_html( $expand_tagline ); ?></p>
									<?php endif; ?>
									<?php if ( ! empty( $expand_scroll_hint ) ) : ?>
										<p id="svpExpandHint" class="svp-media-expand-hint">
											<span><?php echo esc_html( $expand_scroll_hint ); ?></span>
											<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
												<path d="M12 5v14M19 12l-7 7-7-7"/>
											</svg>
										</p>
									<?php endif; ?>
								</div>
							<?php endif; ?>

						</div>

					</div>

				</div>

			<?php endif; ?>

			<?php if ( $has_expanded_area ) : ?>
				<div id="svpExpandedContent" class="svp-expanded-content<?php echo $has_stage_media ? '' : ' visible always-visible'; ?>">

					<?php if ( ! empty( $expand_eyebrow ) || ! empty( $expand_tagline ) || ! empty( $split_title_rest ) || ! empty( $expand_subtitle ) || ! empty( $expand_enquire_btn ) || $has_inline_specs ) : ?>
						<div class="svp-editorial-header">
							<div class="max-w-2xl">
								<?php if ( ! empty( $expand_eyebrow ) ) : ?>
									<div class="svp-editorial-eyebrow"><?php echo esc_html( $expand_eyebrow ); ?></div>
								<?php endif; ?>

								<?php if ( ! empty( $expand_tagline ) ) : ?>
									<h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
										<?php echo esc_html( $expand_tagline ); ?>
									</h2>
								<?php elseif ( ! empty( $split_title_rest ) ) : ?>
									<h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
										<?php echo esc_html( $split_title_rest ); ?>
									</h2>
								<?php endif; ?>

								<?php if ( ! empty( $expand_subtitle ) ) : ?>
									<div class="text-neutral-300 text-sm sm:text-base mt-3 leading-relaxed">
										<?php echo wp_kses_post( $expand_subtitle ); ?>
									</div>
								<?php endif; ?>
							</div>

							<?php if ( ! empty( $expand_enquire_btn ) || $has_inline_specs ) : ?>
								<div class="svp-editorial-actions">
									<?php if ( ! empty( $expand_enquire_btn ) ) :
										$enq_target = ! empty( $expand_enquire_lnk ) ? $expand_enquire_lnk : $wa_url;
									?>
										<a href="<?php echo esc_url( $enq_target ); ?>" target="_blank" rel="noopener" class="svp-btn-enquire-modern">
											<span><?php echo esc_html( $expand_enquire_btn ); ?></span>
											<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
												<line x1="5" y1="12" x2="19" y2="12"></line>
												<polyline points="12 5 19 12 12 19"></polyline>
											</svg>
										</a>
									<?php endif; ?>

									<?php if ( $has_inline_specs ) : ?>
										<button type="button" id="btnScrollToSpecs" class="svp-btn-specs-trigger">
											<span><?php echo esc_html( ! empty( $expand_compare_btn ) ? $expand_compare_btn : __( 'View Detailed Specifications', 'smartcare' ) ); ?></span>
											<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="text-cyan-400" aria-hidden="true">
												<polyline points="6 9 12 15 18 9"></polyline>
											</svg>
										</button>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $bento_tiles ) ) :
						$accent_map = array(
							'cyan'   => array( '#38bdf8', 'rgba(56, 189, 248, 0.14)' ),
							'white'  => array( '#f8fafc', 'rgba(255, 255, 255, 0.08)' ),
							'purple' => array( '#c084fc', 'rgba(192, 132, 252, 0.14)' ),
							'pink'   => array( '#f472b6', 'rgba(244, 114, 182, 0.14)' ),
						);
					?>
						<div class="svp-bento-grid">
							<?php foreach ( $bento_tiles as $tile ) :
								$acc_key   = isset( $accent_map[ $tile['accent'] ] ) ? $tile['accent'] : 'cyan';
								$acc_hex   = $accent_map[ $acc_key ][0];
								$acc_glow  = $accent_map[ $acc_key ][1];
								$icon_type = $tile['icon'];
							?>
								<div class="svp-bento-tile" style="--tile-accent: <?php echo esc_attr( $acc_hex ); ?>; --tile-glow: <?php echo esc_attr( $acc_glow ); ?>;">
									<div>
										<div class="svp-bento-tile-head">
											<?php if ( ! empty( $tile['eyebrow'] ) ) : ?>
												<span class="svp-bento-eyebrow"><?php echo esc_html( $tile['eyebrow'] ); ?></span>
											<?php endif; ?>
											<div class="svp-bento-icon" aria-hidden="true">
												<?php if ( 'drying' === $icon_type ) : ?>
													<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2"/><path d="M9.6 4.6A2 2 0 1 1 11 8H2"/><path d="M12.6 19.4A2 2 0 1 0 14 16H2"/></svg>
												<?php elseif ( 'hygiene' === $icon_type ) : ?>
													<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
												<?php elseif ( 'lighting' === $icon_type ) : ?>
													<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/></svg>
												<?php else : ?>
													<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18"/><path d="M5 8l7-5 7 5"/><path d="M5 16l7 5 7-5"/></svg>
												<?php endif; ?>
											</div>
										</div>
										<div class="mt-4">
											<?php if ( ! empty( $tile['stat'] ) ) : ?>
												<div class="svp-bento-stat"><?php echo esc_html( $tile['stat'] ); ?></div>
											<?php endif; ?>
											<?php if ( ! empty( $tile['title'] ) ) : ?>
												<div class="svp-bento-title"><?php echo esc_html( $tile['title'] ); ?></div>
											<?php endif; ?>
										</div>
									</div>

									<?php if ( ! empty( $tile['bullets'] ) ) : ?>
										<div class="svp-bento-meta-list">
											<?php foreach ( $tile['bullets'] as $bullet ) : ?>
												<div class="svp-bento-meta-item">
													<span class="svp-bento-meta-dot"></span>
													<span><?php echo esc_html( $bullet ); ?></span>
												</div>
											<?php endforeach; ?>
										</div>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if ( $has_inline_specs ) :
						$specs_cta_url = ! empty( $tech_cta_link ) ? $tech_cta_link : $wa_url;
						$tab_count = ( ! empty( $core_spec_rows ) ? 1 : 0 ) + ( $has_power_group ? 1 : 0 ) + ( ! empty( $dim_spec_rows ) ? 1 : 0 );
					?>
						<div id="detailedSpecsPanel" class="svp-inline-specs-panel" aria-labelledby="svpSpecsHeading">
							<div class="svp-inline-specs-header">
								<div>
									<?php if ( ! empty( $tech_specs_eyebrow ) ) : ?>
										<span class="text-xs font-bold text-cyan-400 uppercase tracking-widest block mb-1"><?php echo esc_html( $tech_specs_eyebrow ); ?></span>
									<?php endif; ?>
									<h3 id="svpSpecsHeading" class="text-2xl sm:text-3xl font-extrabold text-white">
										<?php echo esc_html( ! empty( $tech_specs_title ) ? sprintf( $tech_specs_title, $product_title ) : $product_title . ' ' . __( 'Details', 'smartcare' ) ); ?>
									</h3>
								</div>

								<?php if ( $tab_count > 1 ) : ?>
									<div class="svp-specs-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Specification Categories', 'smartcare' ); ?>">
										<button type="button" class="svp-specs-tab-btn active" data-filter="all" role="tab" aria-selected="true"><?php esc_html_e( 'All Specifications', 'smartcare' ); ?></button>
										<?php if ( ! empty( $core_spec_rows ) ) : ?>
											<button type="button" class="svp-specs-tab-btn" data-filter="core" role="tab" aria-selected="false"><?php esc_html_e( 'Core & Build', 'smartcare' ); ?></button>
										<?php endif; ?>
										<?php if ( $has_power_group ) : ?>
											<button type="button" class="svp-specs-tab-btn" data-filter="power" role="tab" aria-selected="false"><?php esc_html_e( 'Energy & Electrical', 'smartcare' ); ?></button>
										<?php endif; ?>
										<?php if ( ! empty( $dim_spec_rows ) ) : ?>
											<button type="button" class="svp-specs-tab-btn" data-filter="dimensions" role="tab" aria-selected="false"><?php esc_html_e( 'Dimensions', 'smartcare' ); ?></button>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>

							<?php if ( ! empty( $core_spec_rows ) ) : ?>
								<div class="svp-specs-group" data-group="core">
									<div class="svp-specs-group-title"><?php esc_html_e( 'Core Performance & Structure', 'smartcare' ); ?></div>
									<div class="svp-specs-kv-grid">
										<?php foreach ( $core_spec_rows as $crow ) :
											$val_cls = 'svp-specs-kv-val';
											if ( isset( $crow['hl'] ) && 'cyan' === $crow['hl'] ) {
												$val_cls .= ' text-cyan-400';
											} elseif ( isset( $crow['hl'] ) && 'pink' === $crow['hl'] ) {
												$val_cls .= ' text-pink-400';
											} elseif ( isset( $crow['hl'] ) && 'gradient' === $crow['hl'] ) {
												$val_cls .= ' text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-400';
											}
										?>
											<div class="svp-specs-kv-item">
												<span class="svp-specs-kv-label"><?php echo esc_html( $crow['label'] ); ?></span>
												<span class="<?php echo esc_attr( $val_cls ); ?>"><?php echo smartcare_format_spec_value( $crow['value'] ); ?></span>
											</div>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $energy_items ) ) : ?>
								<div class="svp-specs-group" data-group="power">
									<div class="svp-specs-group-title"><?php esc_html_e( 'Energy Consumption', 'smartcare' ); ?></div>
									<div class="svp-specs-energy-grid">
										<?php foreach ( $energy_items as $ei ) : ?>
											<div class="svp-specs-energy-card">
												<?php if ( '' !== $ei['name'] ) : ?>
													<div class="svp-specs-energy-name"><?php echo esc_html( $ei['name'] ); ?></div>
												<?php endif; ?>
												<?php if ( '' !== $ei['detail'] ) : ?>
													<div class="svp-specs-energy-val"><?php echo esc_html( $ei['detail'] ); ?></div>
												<?php endif; ?>
											</div>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $electrical_chips ) ) : ?>
								<div class="svp-specs-group" data-group="power">
									<div class="svp-specs-group-title"><?php esc_html_e( 'Electrical Requirements (Either One)', 'smartcare' ); ?></div>
									<div class="svp-specs-install-pills">
										<?php foreach ( $electrical_chips as $chip ) : ?>
											<span class="svp-specs-install-chip<?php echo ! empty( $chip['highlight'] ) ? ' highlight' : ''; ?>">
												<?php echo esc_html( $chip['label'] ); ?>
											</span>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $dim_spec_rows ) ) : ?>
								<div class="svp-specs-group" data-group="dimensions">
									<div class="svp-specs-group-title"><?php esc_html_e( 'Dimensions', 'smartcare' ); ?></div>
									<div class="svp-specs-kv-grid">
										<?php foreach ( $dim_spec_rows as $drow ) : ?>
											<div class="svp-specs-kv-item">
												<span class="svp-specs-kv-label"><?php echo esc_html( $drow['label'] ); ?></span>
												<span class="svp-specs-kv-val"><?php echo esc_html( $drow['value'] ); ?></span>
											</div>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $tech_cta_text ) || ! empty( $tech_cta_btn ) ) : ?>
								<div class="svp-specs-panel-footer">
									<?php if ( ! empty( $tech_cta_text ) ) : ?>
										<p class="text-xs sm:text-sm text-neutral-400"><?php echo esc_html( $tech_cta_text ); ?></p>
									<?php endif; ?>

									<?php if ( ! empty( $tech_cta_btn ) ) : ?>
										<a href="<?php echo esc_url( $specs_cta_url ); ?>" target="_blank" rel="noopener" class="svp-btn-enquire-modern py-2.5 px-5 text-xs">
											<span><?php echo esc_html( $tech_cta_btn ); ?></span>
											<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
												<line x1="5" y1="12" x2="19" y2="12"></line>
												<polyline points="12 5 19 12 12 19"></polyline>
											</svg>
										</a>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>

				</div>
			<?php endif; ?>

		</section>

	<?php endif; ?>







		<?php
	endif;
	?>

	<?php // SECTION 4: INTERACTIVE FINISH SELECTOR (#finishes) ?>



	<?php if ( $has_finishes ) : ?>



		<section id="finishes" class="py-20 md:py-32 bg-slate-950/80 border-t border-white/5 relative z-10 overflow-hidden">



			<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">



				



				<?php if ( ! empty( $finishes_eyebrow ) || ! empty( $finishes_heading ) || ! empty( $finishes_subtitle ) ) : ?>



					<div class="text-center max-w-2xl mx-auto mb-12">



						<?php if ( ! empty( $finishes_eyebrow ) ) : ?>



							<span class="text-xs uppercase tracking-widest text-cyan-400 font-bold"><?php echo esc_html( $finishes_eyebrow ); ?></span>



						<?php endif; ?>



						<?php if ( ! empty( $finishes_heading ) ) : ?>



							<h2 class="text-3xl sm:text-5xl font-extrabold text-white mt-2"><?php echo esc_html( $finishes_heading ); ?></h2>



						<?php endif; ?>



						<?php if ( ! empty( $finishes_subtitle ) ) : ?>



							<p class="mt-4 text-gray-400 text-base">



								<?php echo esc_html( $finishes_subtitle ); ?>



							</p>



						<?php endif; ?>



					</div>



				<?php endif; ?>







				<div class="liquid-glass-container rounded-3xl p-4 sm:p-12 relative text-center">



					<div class="liquid-glass-blob animate-liquid-flow"></div>



					<div id="swatchGlow" class="absolute inset-0 bg-cyan-500/10 blur-3xl rounded-full transition-all duration-700 pointer-events-none"></div>







					<div class="relative z-10 h-[300px] sm:h-[400px] flex items-center justify-center p-2">
						<?php 
						$f_idx = 0;
						$first_caption = '';
						foreach ( $product_finishes as $f_row ) :
							$raw_f_id = ! empty( $f_row['finish_id'] ) ? trim( (string) $f_row['finish_id'] ) : '';
							$f_id     = '' !== $raw_f_id ? sanitize_title( $raw_f_id ) : ( ! empty( $f_row['finish_name'] ) ? sanitize_title( $f_row['finish_name'] ) : 'finish-' . $f_idx );
							$f_name   = ! empty( $f_row['finish_name'] ) ? $f_row['finish_name'] : '';
							$f_img  = ! empty( $f_row['finish_image'] ) ? $f_row['finish_image'] : '';
							$f_cap  = ! empty( $f_row['finish_caption'] ) ? $f_row['finish_caption'] : '';

							$img_url = '';
							if ( is_array( $f_img ) && ! empty( $f_img['url'] ) ) {
								$img_url = $f_img['url'];
							} elseif ( is_numeric( $f_img ) ) {
								$img_url = wp_get_attachment_image_url( $f_img, 'full' );
							} elseif ( is_string( $f_img ) && ! empty( $f_img ) ) {
								$img_url = $f_img;
							}

							$is_first = ( $f_idx === 0 );
							if ( $is_first && ! empty( $f_cap ) ) {
								$first_caption = $f_cap;
							}
							$box_id = 'box' . ucfirst( $f_id );
							$f_idx++;
						?>
							<div id="<?php echo esc_attr( $box_id ); ?>" data-finish-box="<?php echo esc_attr( $f_id ); ?>" class="absolute inset-0 max-w-2xl mx-auto flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-md rounded-3xl border border-cyan-500/30 shadow-2xl transition-all duration-500 <?php echo $is_first ? 'opacity-100 scale-100' : 'opacity-0 scale-95 pointer-events-none'; ?>">
								<?php if ( ! empty( $img_url ) ) : ?>
									<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $f_name ); ?>" class="max-h-full max-w-full object-contain rounded-2xl filter drop-shadow-2xl">
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>

					<?php if ( ! empty( $first_caption ) ) : ?>
						<p id="finishCaption" class="relative z-10 mt-8 text-sm sm:text-base text-gray-300 font-medium min-h-[3rem] transition-all">
							<?php echo esc_html( $first_caption ); ?>
						</p>
					<?php else : ?>
						<p id="finishCaption" class="relative z-10 mt-8 text-sm sm:text-base text-gray-300 font-medium min-h-[3rem] transition-all"></p>
					<?php endif; ?>

					<div class="relative z-10 mt-6 flex items-center justify-center gap-4 sm:gap-6 flex-wrap">
						<?php 
						$b_idx = 0;
						foreach ( $product_finishes as $f_row ) :
							$raw_f_id = ! empty( $f_row['finish_id'] ) ? trim( (string) $f_row['finish_id'] ) : '';
							$f_id     = '' !== $raw_f_id ? sanitize_title( $raw_f_id ) : ( ! empty( $f_row['finish_name'] ) ? sanitize_title( $f_row['finish_name'] ) : 'finish-' . $b_idx );
							$f_name   = ! empty( $f_row['finish_name'] ) ? $f_row['finish_name'] : '';
							$f_hex  = ! empty( $f_row['finish_color_hex'] ) ? $f_row['finish_color_hex'] : '';
							$f_cap  = ! empty( $f_row['finish_caption'] ) ? $f_row['finish_caption'] : '';
							$is_first = ( $b_idx === 0 );
							$btn_id = 'btn' . ucfirst( $f_id );
							$b_idx++;
						?>
							<button type="button" onclick="switchFinish('<?php echo esc_js( $f_id ); ?>')" id="<?php echo esc_attr( $btn_id ); ?>" data-finish-btn="<?php echo esc_attr( $f_id ); ?>" data-caption="<?php echo esc_attr( $f_cap ); ?>" class="flex items-center gap-3 px-5 py-3 rounded-2xl glass-card border-2 <?php echo $is_first ? 'border-cyan-400 bg-white/10 text-white' : 'border-transparent text-gray-400 hover:text-white'; ?> transition-all duration-300 shadow-lg cursor-pointer">
								<span class="w-5 h-5 rounded-full inline-block shadow-inner border border-white/30" style="background-color:<?php echo esc_attr( $f_hex ?: '#18181b' ); ?>"></span>
								<span class="font-semibold text-sm"><?php echo esc_html( $f_name ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>







				</div>







			</div>



		</section>



	<?php endif; ?>







	<?php // SECTION 5: WARRANTY & PEACE OF MIND ?>



	<?php if ( $has_warranty_cards || ! empty( $warranty_heading ) ) : ?>



		<section class="py-20 md:py-28 relative z-10 overflow-hidden bg-slate-950/60 border-t border-white/5">



			<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">



				<?php if ( ! empty( $warranty_eyebrow ) || ! empty( $warranty_heading ) || ! empty( $warranty_subtitle ) ) : ?>



					<div class="text-center max-w-3xl mx-auto mb-16">



						<?php if ( ! empty( $warranty_eyebrow ) ) : ?>



							<span class="text-xs uppercase tracking-widest text-cyan-400 font-bold"><?php echo esc_html( $warranty_eyebrow ); ?></span>



						<?php endif; ?>



						<?php if ( ! empty( $warranty_heading ) ) : ?>



							<h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-2"><?php echo esc_html( $warranty_heading ); ?></h2>



						<?php endif; ?>



						<?php if ( ! empty( $warranty_subtitle ) ) : ?>



							<p class="mt-4 text-gray-400 text-sm sm:text-base">



								<?php echo esc_html( $warranty_subtitle ); ?>



							</p>



						<?php endif; ?>



					</div>



				<?php endif; ?>







				<?php if ( $has_warranty_cards ) : ?>



					<div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">



						<?php 



						while ( have_rows( 'warranty_cards', $product_id ) ) :



							the_row();



							$wc_eyebrow = get_sub_field( 'card_eyebrow' );



							$wc_title   = get_sub_field( 'card_title' );



							$wc_desc    = get_sub_field( 'card_desc' );



							$wc_icon    = get_sub_field( 'card_icon' ) ?: 'shield';







							if ( empty( $wc_title ) && empty( $wc_desc ) ) continue;







							$is_motor     = ( 'motor' === $wc_icon );



							$border_hover = $is_motor ? 'hover:border-purple-500/40' : 'hover:border-cyan-500/40';



							$glow_color   = $is_motor ? 'bg-purple-500/10 group-hover:bg-purple-500/20' : 'bg-cyan-500/10 group-hover:bg-cyan-500/20';



							$icon_bg      = $is_motor ? 'from-purple-500/20 to-pink-500/20 border-purple-500/30 text-purple-400' : 'from-cyan-500/20 to-blue-500/20 border-cyan-500/30 text-cyan-400';



							$text_accent  = $is_motor ? 'text-purple-400' : 'text-cyan-400';



						?>



							<div class="glass-card rounded-3xl p-8 <?php echo esc_attr( $border_hover ); ?> transition-custom group relative overflow-hidden flex flex-col justify-between">



								<div class="absolute -top-10 -right-10 w-36 h-36 <?php echo esc_attr( $glow_color ); ?> rounded-full blur-2xl transition-all"></div>



								<div>



									<div class="w-14 h-14 rounded-2xl bg-gradient-to-br <?php echo esc_attr( $icon_bg ); ?> border flex items-center justify-center mb-6 shadow-inner group-hover:scale-110 transition-transform">



										<?php if ( $is_motor ) : ?>



											<svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>



										<?php else : ?>



											<svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>



										<?php endif; ?>



									</div>



									<?php if ( ! empty( $wc_eyebrow ) ) : ?>



										<span class="text-xs font-mono uppercase tracking-wider <?php echo esc_attr( $text_accent ); ?>"><?php echo esc_html( $wc_eyebrow ); ?></span>



									<?php endif; ?>



									<?php if ( ! empty( $wc_title ) ) : ?>



										<h3 class="text-2xl font-extrabold text-white mt-1"><?php echo esc_html( $wc_title ); ?></h3>



									<?php endif; ?>



									<?php if ( ! empty( $wc_desc ) ) : ?>



										<p class="text-sm text-gray-300 mt-3 leading-relaxed">



											<?php echo esc_html( $wc_desc ); ?>



										</p>



									<?php endif; ?>



								</div>



							</div>



						<?php endwhile; ?>



					</div>



				<?php endif; ?>



			</div>



		</section>



	<?php endif; ?>







	<?php // SECTION 6: VIDEO SHOWCASE (High-Definition Facade & Multi-Video Playlist) ?>
	<?php if ( ! empty( $showcase_videos ) ) :
		$video_count      = count( $showcase_videos );
		$first_video      = $showcase_videos[0];
		$wrap_width_class = ( $video_count > 1 ) ? 'max-w-5xl' : 'max-w-4xl';
	?>
		<section class="py-20 md:py-32 relative z-10 bg-slate-950/40 border-t border-white/5 overflow-hidden">
			<div class="<?php echo esc_attr( $wrap_width_class ); ?> mx-auto px-4 sm:px-6 lg:px-8 text-center">
				<div class="mb-12">
					<?php if ( ! empty( $video_eyebrow ) ) : ?>
						<span class="text-xs uppercase tracking-widest text-cyan-400 font-bold"><?php echo esc_html( $video_eyebrow ); ?></span>
					<?php endif; ?>
					<?php if ( ! empty( $video_heading ) ) : ?>
						<h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-2"><?php echo esc_html( sprintf( $video_heading, $product_title ) ); ?></h2>
					<?php endif; ?>
					<?php if ( ! empty( $video_subtitle ) ) : ?>
						<p class="mt-3 text-gray-400 text-sm sm:text-base"><?php echo esc_html( $video_subtitle ); ?></p>
					<?php endif; ?>
				</div>

				<div class="liquid-glass-container rounded-3xl p-3 sm:p-5">
					<div class="liquid-glass-blob animate-liquid-flow"></div>
					<div id="svpShowcaseMainStage" class="relative z-10 w-full aspect-video rounded-2xl overflow-hidden bg-slate-900">
						<?php if ( ! empty( $first_video['poster_url'] ) ) : ?>
							<div class="relative w-full h-full smartcare-video-facade-wrap group cursor-pointer"
							     data-embed-url="<?php echo esc_url( $first_video['embed_src'] ); ?>"
							     data-title="<?php echo esc_attr( $first_video['badge_label'] ); ?>"
							     onclick="playSmartcareVideo(this)"
							     onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();playSmartcareVideo(this);}"
							     role="button"
							     tabindex="0"
							     aria-label="<?php echo esc_attr( sprintf( __( 'Play video: %s', 'smartcare' ), $first_video['badge_label'] ) ); ?>">

								<!-- Crystal-Clear HD Thumbnail Poster -->
								<img src="<?php echo esc_url( $first_video['poster_url'] ); ?>"
								     alt="<?php echo esc_attr( sprintf( __( 'Watch %s in operation', 'smartcare' ), $first_video['badge_label'] ) ); ?>"
								     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500 ease-out"
								     loading="lazy"
								     <?php if ( ! empty( $first_video['fallback_poster'] ) ) : ?>
								     onerror="if(this.src.indexOf('maxresdefault')!==-1){this.src='<?php echo esc_attr( $first_video['fallback_poster'] ); ?>';}"
								     <?php endif; ?> />

								<!-- Ambient Gradient Vignette -->
								<div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-slate-950/40 group-hover:from-slate-950/60 transition-colors duration-300"></div>

								<!-- Centered YouTube Play Button with Glow Aura -->
								<div class="absolute inset-0 flex items-center justify-center">
									<div class="relative flex items-center justify-center">
										<div class="absolute w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-red-600/30 blur-xl group-hover:bg-red-500/50 group-hover:scale-125 transition-all duration-300"></div>
										<div class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-red-600/90 group-hover:bg-red-600 text-white flex items-center justify-center shadow-2xl group-hover:scale-110 transition-transform duration-300">
											<svg class="w-7 h-7 sm:w-9 sm:h-9 translate-x-0.5" fill="currentColor" viewBox="0 0 24 24">
												<path d="M8 5v14l11-7z"/>
											</svg>
										</div>
									</div>
								</div>

								<!-- Top Glass Badge -->
								<div class="absolute top-4 left-4 right-4 flex items-center justify-between pointer-events-none">
									<div class="flex items-center gap-2 bg-slate-950/80 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/10 shadow-lg">
										<span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
										<span class="text-xs font-medium text-white/95 tracking-wide"><?php echo esc_html( $first_video['badge_label'] ); ?></span>
									</div>
								</div>
							</div>
						<?php else : ?>
							<iframe class="absolute top-0 left-0 w-full h-full" src="<?php echo esc_url( $first_video['raw_url'] ); ?>" title="<?php echo esc_attr( $first_video['badge_label'] ); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
						<?php endif; ?>
					</div>
				</div>

				<?php if ( $video_count > 1 ) : ?>
					<div class="svp-video-playlist mt-5 sm:mt-6" role="tablist" aria-label="<?php esc_attr_e( 'Product video playlist', 'smartcare' ); ?>">
						<?php foreach ( $showcase_videos as $vid_idx => $vid_item ) :
							$is_active = ( 0 === $vid_idx );
							$thumb_num = sprintf( '%02d', $vid_idx + 1 );
							$thumb_alt = ! empty( $vid_item['title'] ) ? $vid_item['title'] : sprintf( __( '%s video %d', 'smartcare' ), $product_title, $vid_idx + 1 );
						?>
							<button type="button"
							        class="svp-video-thumb-btn<?php echo $is_active ? ' is-active' : ''; ?>"
							        role="tab"
							        aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
							        data-embed-url="<?php echo esc_url( $vid_item['embed_src'] ); ?>"
							        data-raw-url="<?php echo esc_url( $vid_item['raw_url'] ); ?>"
							        data-title="<?php echo esc_attr( $vid_item['badge_label'] ); ?>"
							        onclick="selectSmartcareShowcaseVideo(this)">
								<span class="svp-video-thumb-media">
									<?php if ( ! empty( $vid_item['poster_url'] ) ) : ?>
										<img src="<?php echo esc_url( $vid_item['poster_url'] ); ?>"
										     alt="<?php echo esc_attr( $thumb_alt ); ?>"
										     loading="lazy"
										     <?php if ( ! empty( $vid_item['fallback_poster'] ) ) : ?>
										     onerror="if(this.src.indexOf('maxresdefault')!==-1){this.src='<?php echo esc_attr( $vid_item['fallback_poster'] ); ?>';}"
										     <?php endif; ?> />
									<?php endif; ?>
									<span class="svp-video-thumb-num"><?php echo esc_html( $thumb_num ); ?></span>
									<span class="svp-video-thumb-play" aria-hidden="true">
										<svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
									</span>
								</span>
								<?php if ( ! empty( $vid_item['title'] ) ) : ?>
									<span class="svp-video-thumb-title"><?php echo esc_html( $vid_item['title'] ); ?></span>
								<?php endif; ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>



	<?php endif; ?>







	<?php // SECTION 7: TECHNICAL SPECIFICATIONS MODAL (#compareModal — Classic Card layout only) ?>
	<?php if ( 'scroll_expansion' !== $spotlight_layout_mode && $has_tech_specs ) :
		$modal_cta_url = ! empty( $tech_cta_link ) ? $tech_cta_link : $wa_url;
	?>
		<div id="compareModal" onclick="closeCompareModalBackdrop(event)" class="smartcare-specs-modal-overlay hidden" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Technical Specifications', 'smartcare' ); ?>">
			<div class="smartcare-specs-modal-card" onclick="event.stopPropagation()">
				<button type="button" onclick="closeCompareModal()" class="smartcare-specs-close-btn" aria-label="<?php esc_attr_e( 'Close', 'smartcare' ); ?>">
					<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"></path></svg>
				</button>

				<div class="mb-6 sm:mb-8 pr-12">
					<?php if ( ! empty( $tech_specs_eyebrow ) ) : ?>
						<span class="text-xs font-bold text-cyan-400 uppercase tracking-widest block mb-1"><?php echo esc_html( $tech_specs_eyebrow ); ?></span>
					<?php endif; ?>
					<h3 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white">
						<?php echo esc_html( ! empty( $tech_specs_title ) ? sprintf( $tech_specs_title, $product_title ) : $product_title . ' ' . __( 'Details', 'smartcare' ) ); ?>
					</h3>
				</div>

				<div class="overflow-x-auto -mx-2 sm:mx-0">
					<table class="smartcare-specs-table w-full text-left text-sm sm:text-base md:text-lg text-gray-200">
						<thead>
							<tr class="border-b-2 border-white/15 text-white">
								<th class="py-4 px-3 sm:py-5 sm:px-4 font-bold text-base sm:text-xl w-2/5 sm:w-1/3"><?php esc_html_e( 'Feature', 'smartcare' ); ?></th>
								<th class="py-4 px-3 sm:py-5 sm:px-4 font-extrabold text-cyan-400 text-base sm:text-xl"><?php echo esc_html( $product_title ); ?></th>
							</tr>
						</thead>
						<tbody class="divide-y divide-white/10">
							<?php
							while ( have_rows( 'technical_specifications', $product_id ) ) :
								the_row();
								$feat_name = get_sub_field( 'feature_name' );
								$feat_val  = get_sub_field( 'feature_value' );
								$feat_hl   = get_sub_field( 'feature_highlight' ) ?: 'default';
								if ( empty( $feat_name ) ) {
									continue;
								}
								$val_class = 'font-medium text-white';
								if ( 'cyan' === $feat_hl ) {
									$val_class = 'font-bold text-cyan-300';
								} elseif ( 'pink' === $feat_hl ) {
									$val_class = 'font-bold text-pink-400';
								} elseif ( 'gradient' === $feat_hl ) {
									$val_class = 'font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-400';
								}
							?>
								<tr>
									<td class="py-4 px-3 sm:py-5 sm:px-4 font-semibold text-gray-300 align-top"><?php echo esc_html( $feat_name ); ?></td>
									<td class="py-4 px-3 sm:py-5 sm:px-4 <?php echo esc_attr( $val_class ); ?> align-top">
										<?php echo smartcare_format_spec_value( $feat_val ); ?>
									</td>
								</tr>
							<?php endwhile; ?>
						</tbody>
					</table>
				</div>

				<?php if ( ! empty( $tech_cta_text ) || ! empty( $tech_cta_btn ) ) : ?>
					<div class="mt-8 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4">
						<?php if ( ! empty( $tech_cta_text ) ) : ?>
							<p class="text-xs sm:text-sm text-gray-300 font-medium"><?php echo esc_html( $tech_cta_text ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $tech_cta_btn ) ) : ?>
							<a href="<?php echo esc_url( $modal_cta_url ); ?>" target="_blank" rel="noopener" class="w-full sm:w-auto px-6 py-3 sm:px-8 sm:py-3.5 rounded-xl bg-gradient-to-r from-cyan-500 to-purple-600 text-white font-bold text-sm sm:text-base text-center shadow-lg hover:scale-105 transition-all">
								<?php echo esc_html( $tech_cta_btn ); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>







	<?php // SECTION 8: SIDE-BY-SIDE MODEL COMPARATOR SECTION (#svc-tool) ?>

	<?php
	$compare_products = function_exists( 'smartcare_get_dynamic_products_data' ) ? smartcare_get_dynamic_products_data() : array();
	if ( ! empty( $enable_comparator ) && ! empty( $compare_products ) ) :
		$cmp_keys  = array_keys( $compare_products );
		$cmp_count = count( $cmp_keys );
	?>

		<section class="svc-sec py-16 md:py-24 bg-slate-950 text-white svc w-full" id="svc-tool" aria-labelledby="compare-heading">

			<div class="wrap w-full max-w-none px-4 sm:px-8 md:px-12 lg:px-16 mx-auto">

				<?php if ( ! empty( $compare_eyebrow ) || ! empty( $compare_heading ) || ! empty( $compare_subtitle ) ) : ?>

					<div class="svc-head reveal mb-12 text-center max-w-2xl mx-auto">

						<?php if ( ! empty( $compare_eyebrow ) ) : ?>

							<span class="eyebrow text-xs uppercase tracking-widest text-cyan-400 font-bold block mb-2"><?php echo esc_html( $compare_eyebrow ); ?></span>

						<?php endif; ?>

						<?php if ( ! empty( $compare_heading ) ) : ?>

							<h2 id="compare-heading" class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white"><?php echo esc_html( $compare_heading ); ?></h2>

						<?php endif; ?>

						<?php if ( ! empty( $compare_subtitle ) ) : ?>

							<p class="mt-3 text-gray-400 text-xs sm:text-sm md:text-base"><?php echo esc_html( $compare_subtitle ); ?></p>

						<?php endif; ?>

					</div>

				<?php endif; ?>

				<div class="svc-compare grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4" id="svcCompare" style="--svc-cols:<?php echo esc_attr( max( 1, min( 6, $cmp_count ) ) ); ?>">

					<?php foreach ( $cmp_keys as $cmp_idx => $cmp_key ) :
						$delay_cls = $cmp_idx > 0 ? ' d' . min( $cmp_idx, 3 ) : '';
					?>
						<div class="svc-col reveal<?php echo esc_attr( $delay_cls ); ?>" data-default="<?php echo esc_attr( $cmp_key ); ?>"></div>
					<?php endforeach; ?>

				</div>







				<div class="svc-mobile-swipe-hint text-center text-xs text-slate-400 mt-4 items-center justify-center gap-1.5 opacity-80">



					<span><?php esc_html_e( 'Swipe horizontally to compare models', 'smartcare' ); ?></span>



					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="inline-block text-cyan-400 animate-pulse"><path d="M5 12h14M12 5l7 7-7 7"/></svg>



				</div>







			</div>



		</section>



	<?php endif; ?>







	<?php // SECTION 9: GOOGLE REVIEWS SECTION ?>



	<?php if ( ! empty( $reviews_sc ) ) : ?>



		<section class="svp-sec panel tight">



			<div class="wrap">



				<div class="svp-shead rv">



					<?php if ( ! empty( $reviews_eyebrow ) ) : ?>



						<span class="kicker"><?php echo esc_html( $reviews_eyebrow ); ?></span>



					<?php endif; ?>



					<?php if ( ! empty( $reviews_heading ) ) : ?>



						<h2><?php echo esc_html( $reviews_heading ); ?></h2>



					<?php endif; ?>



					<?php if ( ! empty( $reviews_subtitle ) ) : ?>



						<p class="sub"><?php echo esc_html( $reviews_subtitle ); ?></p>



					<?php endif; ?>



				</div>







				<div id="svp-google-reviews" class="svp-reviews rv">



					<?php echo do_shortcode( $reviews_sc ); ?>



				</div>



			</div>



		</section>



	<?php endif; ?>







	<?php // SECTION 10: FAQS SECTION ?>



	<?php if ( $has_faqs ) : ?>



		<section class="svp-sec plain">



			<div class="wrap">



				<div class="svp-shead rv">



					<?php if ( ! empty( $faqs_eyebrow ) ) : ?>



						<span class="kicker"><?php echo esc_html( $faqs_eyebrow ); ?></span>



					<?php endif; ?>



					<?php if ( ! empty( $faqs_heading ) ) : ?>



						<h2><?php echo esc_html( $faqs_heading ); ?></h2>



					<?php endif; ?>



				</div>







				<div class="svp-faq">



					<?php 



					while ( have_rows( 'product_faqs', $product_id ) ) :



						the_row();



						$q = get_sub_field( 'question' );



						$a = get_sub_field( 'answer' );



						if ( empty( $q ) ) continue;



					?>



						<div class="svp-q rv">



							<button type="button">



								<span><?php echo esc_html( $q ); ?></span>



								<span class="pm"></span>



							</button>



							<div class="ans">



								<p><?php echo wp_kses_post( $a ); ?></p>



							</div>



						</div>



					<?php endwhile; ?>



				</div>



			</div>



		</section>



	<?php endif; ?>







	<?php



	/**



	 * Hook: woocommerce_after_single_product.



	 */



	do_action( 'woocommerce_after_single_product' );



	?>







</div>



