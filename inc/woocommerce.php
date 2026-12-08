<?php
/**
 * WooCommerce Theme Integrations & Add-on Cart Modifiers
 *
 * Handles WooCommerce theme support, attribute add-on pricing (e.g. false ceiling +$120),
 * 3D model upload support (.glb/.gltf), cart subtotal recalculations, and variation failsafes.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Declare WooCommerce Support
 */
add_action( 'after_setup_theme', 'smartcare_woocommerce_theme_support' );
function smartcare_woocommerce_theme_support() {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}

/**
 * Remove Default WooCommerce Breadcrumbs & Content Wrappers
 * The Smartcare theme provides its own full-width custom layout containers.
 */
add_action( 'init', 'smartcare_remove_default_wc_breadcrumbs_and_wrappers' );
function smartcare_remove_default_wc_breadcrumbs_and_wrappers() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
}

/**
 * Enable .glb and .gltf 3D Model Uploads in WordPress Media Library
 */
add_filter( 'upload_mimes', 'smartcare_allow_3d_model_uploads', 10, 1 );
function smartcare_allow_3d_model_uploads( $mime_types ) {
	$mime_types['glb']  = 'model/gltf-binary';
	$mime_types['gltf'] = 'model/gltf+json';
	return $mime_types;
}

add_filter( 'wp_check_filetype_and_ext', 'smartcare_check_glb_filetype_and_ext', 10, 5 );
function smartcare_check_glb_filetype_and_ext( $data, $file, $filename, $mimes, $real_mime = '' ) {
	if ( empty( $data['ext'] ) || empty( $data['type'] ) ) {
		$ext = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
		if ( 'glb' === $ext ) {
			$data['ext']             = 'glb';
			$data['type']            = 'model/gltf-binary';
			$data['proper_filename'] = $filename;
		} elseif ( 'gltf' === $ext ) {
			$data['ext']             = 'gltf';
			$data['type']            = 'model/gltf+json';
			$data['proper_filename'] = $filename;
		}
	}
	return $data;
}

/**
 * Helper to extract price modifier from attribute option string
 * e.g. "6 poles (20 clips) (+$40.00)" => 40
 * e.g. "False ceiling with existing lighting point not more then 3m Additional $120" => 120
 * e.g. "3 pin Plug Wire and Pvc Casing 3m $50" => 50
 * e.g. "On/off Switch Wire and Pvc Casing 3m $60" => 60
 */
if ( ! function_exists( 'smartcare_extract_option_price' ) ) {
	function smartcare_extract_option_price( $text ) {
		if ( empty( $text ) || ! is_string( $text ) ) {
			return 0;
		}
		// Match (+$40.00), (+$40), (+ $40.00)
		if ( preg_match( '/\(\+\s*\$?([0-9]+(?:\.[0-9]{1,2})?)\)/i', $text, $m ) ) {
			return floatval( $m[1] );
		}
		// Match Additional $120, +$40
		if ( preg_match( '/(?:Additional|\+)\s*\$?([0-9]+(?:\.[0-9]{1,2})?)/i', $text, $m ) ) {
			return floatval( $m[1] );
		}
		// Match $50, $60 at end or preceded by space
		if ( preg_match( '/(?:\s|^)\$([0-9]+(?:\.[0-9]{1,2})?)/', $text, $m ) ) {
			return floatval( $m[1] );
		}
		return 0;
	}
}

/**
 * Add custom add-on option prices and metadata to WooCommerce cart item
 */
add_filter( 'woocommerce_add_cart_item_data', 'smartcare_add_addon_cart_item_data', 10, 3 );
function smartcare_add_addon_cart_item_data( $cart_item_data, $product_id, $variation_id ) {
	$addon_total = 0;
	$addons      = array();

	if ( ! empty( $_POST ) ) {
		foreach ( $_POST as $key => $val ) {
			if ( 0 === strpos( $key, 'attribute_' ) && ! empty( $val ) ) {
				$attr_val   = sanitize_text_field( wp_unslash( $val ) );
				$raw_key    = str_replace( 'attribute_', '', $key );
				$attr_label = wc_attribute_label( $raw_key );
				$opt_name   = $attr_val;

				// If attribute is a taxonomy term slug, resolve the full term name
				if ( taxonomy_exists( $raw_key ) ) {
					$term = get_term_by( 'slug', $attr_val, $raw_key );
					if ( $term && ! is_wp_error( $term ) ) {
						$opt_name = $term->name;
					}
				}

				$price = smartcare_extract_option_price( $opt_name );
				if ( ! $price ) {
					$price = smartcare_extract_option_price( $attr_val );
				}

				if ( $price > 0 ) {
					$addon_total += $price;
				}
				$addons[ $attr_label ] = array(
					'name'  => $attr_label,
					'value' => $opt_name,
					'price' => $price,
				);
			}
		}
	}

	if ( $addon_total > 0 || ! empty( $addons ) ) {
		$cart_item_data['smartcare_addon_price'] = $addon_total;
		$cart_item_data['smartcare_addons']      = $addons;
		$cart_item_data['unique_key']            = md5( microtime() . wp_json_encode( $addons ) );
	}

	return $cart_item_data;
}

/**
 * Adjust cart item price when add-ons are selected (adds modifier to line item price)
 */
add_action( 'woocommerce_before_calculate_totals', 'smartcare_calculate_addon_cart_totals', 20, 1 );
function smartcare_calculate_addon_cart_totals( $cart ) {
	if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
		return;
	}

	foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) {
		if ( isset( $cart_item['smartcare_addon_price'] ) && $cart_item['smartcare_addon_price'] > 0 ) {
			$extra = floatval( $cart_item['smartcare_addon_price'] );
			$base  = floatval( $cart_item['data']->get_regular_price() );
			if ( $cart_item['data']->is_on_sale() && $cart_item['data']->get_sale_price() ) {
				$base = floatval( $cart_item['data']->get_sale_price() );
			}
			if ( ! $base ) {
				$base = floatval( $cart_item['data']->get_price() );
			}
			$cart_item['data']->set_price( $base + $extra );
		}
	}
}

/**
 * Display selected add-on options in Cart & Checkout item meta
 */
add_filter( 'woocommerce_get_item_data', 'smartcare_display_addon_cart_item_data', 10, 2 );
function smartcare_display_addon_cart_item_data( $item_data, $cart_item ) {
	if ( ! empty( $cart_item['smartcare_addons'] ) && is_array( $cart_item['smartcare_addons'] ) ) {
		foreach ( $cart_item['smartcare_addons'] as $label => $addon ) {
			$item_data[] = array(
				'key'     => esc_html( $addon['name'] ),
				'value'   => esc_html( $addon['value'] ),
				'display' => esc_html( $addon['value'] ),
			);
		}
	}
	return $item_data;
}

/**
 * Save selected add-ons to Order line item meta for Admin and Customer invoice
 */
add_action( 'woocommerce_checkout_create_order_line_item', 'smartcare_save_addon_order_line_item_meta', 10, 4 );
function smartcare_save_addon_order_line_item_meta( $item, $cart_item_key, $values, $order ) {
	if ( ! empty( $values['smartcare_addons'] ) && is_array( $values['smartcare_addons'] ) ) {
		foreach ( $values['smartcare_addons'] as $label => $addon ) {
			$item->add_meta_data( $addon['name'], $addon['value'], true );
		}
	}
}

/**
 * Server-Side Failsafe: Ensure variation_id is always resolved for variable products
 */
add_action( 'woocommerce_add_to_cart_handler_variable', 'smartcare_ensure_variation_id_on_add_to_cart', 5, 2 );
function smartcare_ensure_variation_id_on_add_to_cart( $product_id, $data = array() ) {
	if ( empty( $_POST['variation_id'] ) || 0 === intval( $_POST['variation_id'] ) ) {
		$product = wc_get_product( $product_id );
		if ( $product && $product->is_type( 'variable' ) ) {
			$data_store       = WC_Data_Store::load( 'product' );
			$match_attributes = array();
			foreach ( $_POST as $key => $val ) {
				if ( 0 === strpos( $key, 'attribute_' ) ) {
					$match_attributes[ $key ] = sanitize_title( wp_unslash( $val ) );
				}
			}
			$variation_id = $data_store->find_matching_product_variation( $product, $match_attributes );
			if ( ! $variation_id ) {
				$var_attrs   = $product->get_variation_attributes();
				$clean_match = array();
				foreach ( $var_attrs as $attr_name => $opts ) {
					$k = 'attribute_' . sanitize_title( $attr_name );
					if ( isset( $_POST[ $k ] ) ) {
						$clean_match[ $k ] = sanitize_title( wp_unslash( $_POST[ $k ] ) );
					}
				}
				if ( ! empty( $clean_match ) ) {
					$variation_id = $data_store->find_matching_product_variation( $product, $clean_match );
				}
			}
			if ( $variation_id ) {
				$_POST['variation_id'] = $variation_id;
			}
		}
	}
}

/**
 * Compute regular price, active sale price, savings amount, and savings percentage for a cart item.
 *
 * @param WC_Product $product   Cart item product or variation.
 * @param array      $cart_item WooCommerce cart item array.
 * @return array
 */
if ( ! function_exists( 'smartcare_get_cart_item_pricing' ) ) {
	function smartcare_get_cart_item_pricing( $product, $cart_item ) {
		$qty          = max( 1, intval( $cart_item['quantity'] ?? 1 ) );
		$extra        = ! empty( $cart_item['smartcare_addon_price'] ) ? floatval( $cart_item['smartcare_addon_price'] ) : 0.0;
		$reg_base     = floatval( $product->get_regular_price() );
		$sale_base    = floatval( $product->get_sale_price() );
		$active_unit  = floatval( $product->get_price() );
		$regular_unit = $active_unit;

		if ( $reg_base > 0 && $sale_base > 0 && $reg_base > $sale_base ) {
			$regular_unit = $reg_base + $extra;
		} elseif ( $reg_base > 0 && ( $reg_base + $extra ) > $active_unit ) {
			$regular_unit = $reg_base + $extra;
		}

		$reg_unit_disp    = floatval( wc_get_price_to_display( $product, array( 'price' => $regular_unit ) ) );
		$active_unit_disp = floatval( wc_get_price_to_display( $product, array( 'price' => $active_unit ) ) );
		$reg_line_disp    = floatval( wc_get_price_to_display( $product, array( 'price' => $regular_unit, 'qty' => $qty ) ) );
		$active_line_disp = floatval( wc_get_price_to_display( $product, array( 'price' => $active_unit, 'qty' => $qty ) ) );

		$save_unit = max( 0.0, $reg_unit_disp - $active_unit_disp );
		$save_line = max( 0.0, $reg_line_disp - $active_line_disp );
		$is_sale   = ( $save_unit > 0.01 && $reg_unit_disp > 0 );
		$save_pct  = $is_sale ? (int) round( ( $save_unit / $reg_unit_disp ) * 100 ) : 0;

		return array(
			'is_sale'          => $is_sale,
			'regular_unit'     => $reg_unit_disp,
			'active_unit'      => $active_unit_disp,
			'regular_line'     => $reg_line_disp,
			'active_line'      => $active_line_disp,
			'save_unit'        => $save_unit,
			'save_line'        => $save_line,
			'save_pct'         => $save_pct,
			'regular_unit_html'=> wc_price( $reg_unit_disp ),
			'active_unit_html' => wc_price( $active_unit_disp ),
			'regular_line_html'=> wc_price( $reg_line_disp ),
			'active_line_html' => wc_price( $active_line_disp ),
		);
	}
}

/**
 * Compute aggregate regular total and sale savings across all items currently in the cart.
 *
 * @return array
 */
if ( ! function_exists( 'smartcare_get_cart_total_savings' ) ) {
	function smartcare_get_cart_total_savings() {
		$total_regular = 0.0;
		$total_savings = 0.0;

		if ( function_exists( 'WC' ) && WC()->cart ) {
			foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
				$_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
				if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 ) {
					$pricing        = smartcare_get_cart_item_pricing( $_product, $cart_item );
					$total_regular += $pricing['regular_line'];
					$total_savings += $pricing['save_line'];
				}
			}
		}

		$has_savings = ( $total_savings > 0.01 && $total_regular > 0 );
		$save_pct    = $has_savings ? (int) round( ( $total_savings / $total_regular ) * 100 ) : 0;

		return array(
			'has_savings'   => $has_savings,
			'total_regular' => $total_regular,
			'total_savings' => $total_savings,
			'save_pct'      => $save_pct,
		);
	}
}
