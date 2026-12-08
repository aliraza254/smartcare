<?php
/**
 * Smartcare Scripts and Styles Enqueue Registry
 *
 * Centralized, declarative asset loader for theme and template-specific files.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', 'smartcare_enqueue_assets' );
function smartcare_enqueue_assets() {
	$theme_dir = defined( 'SMARTCARE_DIR' ) ? SMARTCARE_DIR : get_template_directory();
	$get_ver   = function( $rel_path ) use ( $theme_dir ) {
		$full = $theme_dir . '/' . ltrim( $rel_path, '/' );
		return file_exists( $full ) ? (string) filemtime( $full ) : SMARTCARE_VERSION;
	};

	// 1. Google Font Inter
	wp_enqueue_style(
		'smartcare-font-inter',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	// 2. Global Header and Footer CSS & JS
	wp_enqueue_style(
		'smartcare-header-footer',
		SMARTCARE_URI . '/assets/css/header-footer.css',
		array(),
		$get_ver( '/assets/css/header-footer.css' )
	);

	wp_enqueue_script(
		'smartcare-header-footer-js',
		SMARTCARE_URI . '/assets/js/header-footer.js',
		array(),
		$get_ver( '/assets/js/header-footer.js' ),
		true
	);

	// 3. Homepage Assets
	if ( is_front_page() || is_page_template( 'front-page.php' ) ) {
		wp_enqueue_style(
			'smartcare-home',
			SMARTCARE_URI . '/assets/css/home.css',
			array( 'smartcare-header-footer' ),
			$get_ver( '/assets/css/home.css' )
		);

		wp_enqueue_script(
			'smartcare-home-js',
			SMARTCARE_URI . '/assets/js/home.js',
			array( 'smartcare-header-footer-js' ),
			$get_ver( '/assets/js/home.js' ),
			true
		);
		return;
	}

	// 4. Declarative Template Assets Registry (Prioritize WooCommerce endpoints first)
	$template_assets = array(
		'shop' => array(
			'css'       => 'shop.css',
			'js'        => 'shop.js',
			'slugs'     => array( 'shop', 'comparison', 'compare-models', 'products' ),
			'templates' => array( 'templates/page-shop.php', 'page-shop.php', 'templates/page-comparison.php', 'page-comparison.php' ),
			'wc_shop'   => true,
		),
		'single-product' => array(
			'css'        => 'single-product.css',
			'js'         => 'single-product.js',
			'slugs'      => array( 'single-product' ),
			'templates'  => array( 'templates/page-single-product.php', 'page-single-product.php' ),
			'wc_product' => true,
		),
		'woocommerce-pages' => array(
			'css'       => 'woocommerce-pages.css',
			'js'        => 'woocommerce-pages.js',
			'slugs'     => array( 'cart', 'checkout', 'my-account', 'order-received' ),
			'templates' => array( 'templates/page-cart.php', 'templates/page-checkout.php', 'templates/page-my-account.php', 'page-cart.php', 'page-checkout.php', 'page-my-account.php' ),
			'wc_pages'  => true,
		),
		'articles' => array(
			'css'       => 'article.css',
			'slugs'     => array( 'articles', 'article' ),
			'templates' => array( 'templates/page-articles.php', 'page-articles.php' ),
			'archive'   => true,
		),
		'single-post' => array(
			'css'         => 'single-post.css',
			'js'          => 'single-post.js',
			'single_post' => true,
		),
		'delivery-policy' => array(
			'css'       => 'legal-pages.css',
			'slugs'     => array( 'delivery-policy', 'delivery-and-installation-policy' ),
			'templates' => array( 'templates/page-delivery-policy.php', 'page-delivery-policy.php' ),
		),
		'faqs' => array(
			'css'       => 'faqs.css',
			'slugs'     => array( 'faqs', 'faq' ),
			'templates' => array( 'templates/page-faqs.php', 'page-faqs.php' ),
		),
		'free-measurement' => array(
			'css'       => 'measurement.css',
			'slugs'     => array( 'free-on-site-measurement', 'free-measurement' ),
			'templates' => array( 'templates/page-free-measurement.php', 'page-free-measurement.php' ),
		),
		'group-buy' => array(
			'css'       => 'group-buy.css',
			'js'        => 'group-buy.js',
			'slugs'     => array( 'group-buy-discounts', 'group-buy-deal', 'group-buy' ),
			'templates' => array( 'templates/page-group-buy.php', 'page-group-buy.php' ),
		),
		'installation' => array(
			'css'       => 'installation.css',
			'slugs'     => array( 'installation' ),
			'templates' => array( 'templates/page-installation.php', 'page-installation.php' ),
		),
		'our-story' => array(
			'css'       => 'our-story.css',
			'slugs'     => array( 'our-story' ),
			'templates' => array( 'templates/page-our-story.php', 'page-our-story.php' ),
		),
		'our-technology' => array(
			'css'       => 'our-technology.css',
			'slugs'     => array( 'our-technology' ),
			'templates' => array( 'templates/page-our-technology.php', 'page-our-technology.php' ),
		),
		'warranty-registration' => array(
			'css'       => 'warranty-registration.css',
			'slugs'     => array( 'warranty-registration' ),
			'templates' => array( 'templates/page-warranty-registration.php', 'page-warranty-registration.php' ),
		),
		'refund-returns' => array(
			'css'       => 'legal-pages.css',
			'slugs'     => array( 'refund-returns', 'refund_returns', 'refund-and-returns' ),
			'templates' => array( 'templates/page-refund-returns.php', 'page-refund-returns.php' ),
		),
		'terms-conditions' => array(
			'css'       => 'legal-pages.css',
			'slugs'     => array( 'terms-conditions', 'terms-and-conditions', 'terms' ),
			'templates' => array( 'templates/page-terms-conditions.php', 'page-terms-conditions.php' ),
		),
		'privacy-policy' => array(
			'css'       => 'legal-pages.css',
			'slugs'     => array( 'privacy-policy', 'privacy' ),
			'templates' => array( 'templates/page-privacy-policy.php', 'page-privacy-policy.php' ),
		),
		'warranty' => array(
			'css'       => 'warranty.css',
			'slugs'     => array( 'warranty' ),
			'templates' => array( 'templates/page-warranty.php', 'page-warranty.php' ),
		),
		'get-in-touch' => array(
			'css'       => 'get-in-touch.css',
			'slugs'     => array( 'get-in-touch-with-us', 'get-in-touch', 'contact-us', 'contact' ),
			'templates' => array( 'templates/page-get-in-touch-with-us.php', 'page-get-in-touch-with-us.php' ),
		),
		'smartvard-vs-other-brands' => array(
			'css'       => 'smartvard-vs-other-brands.css',
			'js'        => 'smartvard-vs-other-brands.js',
			'slugs'     => array( 'smartvard-vs-other-brands', 'smartvard-vs-others' ),
			'templates' => array( 'templates/page-smartvard-vs-other-brands.php', 'page-smartvard-vs-other-brands.php' ),
		),
	);

	foreach ( $template_assets as $id => $config ) {
		$matches = false;

		// Match WooCommerce Single Product
		if ( ! empty( $config['wc_product'] ) ) {
			if ( function_exists( 'is_product' ) && is_product() ) {
				$matches = true;
			}
		}

		// Match WooCommerce Shop / Taxonomy
		if ( ! $matches && ! empty( $config['wc_shop'] ) ) {
			if ( ( function_exists( 'is_shop' ) && is_shop() ) || ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) ) {
				$matches = true;
			}
		}

		// Match WooCommerce Cart / Checkout / Account pages
		if ( ! $matches && ! empty( $config['wc_pages'] ) ) {
			if ( ( function_exists( 'is_cart' ) && is_cart() ) ||
			     ( function_exists( 'is_checkout' ) && is_checkout() ) ||
			     ( function_exists( 'is_account_page' ) && is_account_page() ) ) {
				$matches = true;
			}
		}

		// Match page templates
		if ( ! $matches && ! empty( $config['templates'] ) ) {
			foreach ( $config['templates'] as $tpl ) {
				if ( is_page_template( $tpl ) ) {
					$matches = true;
					break;
				}
			}
		}

		// Match page slugs
		if ( ! $matches && ! empty( $config['slugs'] ) && is_page( $config['slugs'] ) ) {
			$matches = true;
		}

		// Match blog archive if enabled (only standard blog post archives, never WooCommerce)
		if ( ! $matches && ! empty( $config['archive'] ) ) {
			$is_wc = ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) ||
			         ( function_exists( 'is_shop' ) && is_shop() ) ||
			         ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) ||
			         ( function_exists( 'is_cart' ) && is_cart() ) ||
			         ( function_exists( 'is_checkout' ) && is_checkout() ) ||
			         ( function_exists( 'is_account_page' ) && is_account_page() );

			if ( ! $is_wc && ( is_home() || ( is_archive() && ! is_post_type_archive( 'product' ) ) ) ) {
				$matches = true;
			}
		}

		// Match standard single post (never WooCommerce product)
		if ( ! $matches && ! empty( $config['single_post'] ) ) {
			if ( is_single() && ! is_singular( 'product' ) ) {
				$matches = true;
			}
		}

		if ( $matches ) {
			// For Single Product, enqueue Tailwind CDN, Model Viewer and variations script
			if ( $id === 'single-product' ) {
				// Enqueue WooCommerce variations script if WooCommerce active
				if ( class_exists( 'WooCommerce' ) ) {
					wp_enqueue_script( 'wc-add-to-cart-variation' );
				}

				// Google Model Viewer script (type=module)
				wp_enqueue_script(
					'google-model-viewer',
					'https://ajax.googleapis.com/ajax/libs/model-viewer/3.4.0/model-viewer.min.js',
					array(),
					'3.4.0',
					false
				);

				wp_enqueue_script(
					'smartcare-tailwind-cdn',
					'https://cdn.tailwindcss.com',
					array(),
					null,
					true
				);

				$tailwind_config = "
				tailwind.config = {
				  darkMode: 'class',
				  theme: {
				    extend: {
				      fontFamily: {
				        sans: ['Inter', 'sans-serif'],
				      },
				      colors: {
				        brand: {
				          50: '#f0f4ff',
				          500: '#6366f1',
				          600: '#4f46e5',
				          900: '#0f172a',
				        },
				        aura: {
				          cyan: '#06b6d4',
				          purple: '#a855f7',
				          pink: '#ec4899',
				        }
				      },
				      animation: {
				        'aura-pulse': 'auraGlow 8s ease-in-out infinite alternate',
				        'float': 'float 6s ease-in-out infinite',
				        'liquid-flow': 'liquidFlow 12s ease-in-out infinite alternate',
				      },
				      keyframes: {
				        auraGlow: {
				          '0%': { opacity: '0.4', transform: 'scale(1) rotate(0deg)' },
				          '50%': { opacity: '0.8', transform: 'scale(1.1) rotate(180deg)' },
				          '100%': { opacity: '0.4', transform: 'scale(1) rotate(360deg)' },
				        },
				        float: {
				          '0%, 100%': { transform: 'translateY(0px)' },
				          '50%': { transform: 'translateY(-12px)' },
				        },
				        liquidFlow: {
				          '0%': { borderRadius: '60% 40% 30% 70% / 60% 30% 70% 40%', transform: 'rotate(0deg) scale(1)' },
				          '50%': { borderRadius: '30% 60% 70% 30% / 50% 60% 30% 60%', transform: 'rotate(180deg) scale(1.05)' },
				          '100%': { borderRadius: '60% 40% 30% 70% / 60% 30% 70% 40%', transform: 'rotate(360deg) scale(1)' },
				        }
				      }
				    }
				  }
				};";
				wp_add_inline_script( 'smartcare-tailwind-cdn', $tailwind_config );
			}

			if ( ! empty( $config['css'] ) ) {
				$deps = array( 'smartcare-header-footer' );
				wp_enqueue_style(
					'smartcare-' . $id,
					SMARTCARE_URI . '/assets/css/' . $config['css'],
					$deps,
					$get_ver( '/assets/css/' . $config['css'] )
				);
			}

			if ( ! empty( $config['js'] ) ) {
				$script_handle = 'smartcare-' . $id . '-js';
				$script_deps   = ( $id === 'single-product' )
					? array( 'jquery', 'smartcare-header-footer-js', 'wc-add-to-cart-variation' )
					: array( 'smartcare-header-footer-js' );

				wp_enqueue_script(
					$script_handle,
					SMARTCARE_URI . '/assets/js/' . $config['js'],
					$script_deps,
					$get_ver( '/assets/js/' . $config['js'] ),
					true
				);

				// Inject dynamic WooCommerce products data
				if ( $id === 'shop' || $id === 'single-product' ) {
					$dynamic_products = smartcare_get_dynamic_products_data();
					if ( ! empty( $dynamic_products ) ) {
						wp_localize_script( $script_handle, 'SMARTCARE_PRODUCTS', $dynamic_products );
					}
					$cta_phone   = function_exists( 'get_field' ) ? get_field( 'header_phone_number', 'option' ) : '+6588183211';
					$clean_phone = preg_replace( '/[^0-9]/', '', $cta_phone ?: '6588183211' );
					wp_localize_script( $script_handle, 'SMARTCARE_PHONE', $clean_phone );
				}
			}
			break;
		}
	}

	// 5. Main Theme Stylesheet (style.css) - Loaded after template CSS so custom styles take effect
	wp_enqueue_style(
		'smartcare-style',
		get_stylesheet_uri(),
		array( 'smartcare-header-footer' ),
		$get_ver( '/style.css' )
	);
}

/**
 * Auto-purge LiteSpeed Cache once when theme 3D viewer assets are updated.
 */
add_action( 'wp_loaded', 'smartcare_maybe_purge_litespeed_cache', 99 );
function smartcare_maybe_purge_litespeed_cache() {
	$purge_ver = '1.0.44';
	if ( get_option( 'smartcare_lscache_purge_ver' ) !== $purge_ver ) {
		update_option( 'smartcare_lscache_purge_ver', $purge_ver, true );
		if ( has_action( 'litespeed_purge_all' ) ) {
			do_action( 'litespeed_purge_all' );
		}
		if ( class_exists( '\LiteSpeed\Purge' ) && method_exists( '\LiteSpeed\Purge', 'purge_all' ) ) {
			\LiteSpeed\Purge::purge_all();
		}
		if ( ! headers_sent() ) {
			header( 'X-LiteSpeed-Purge: *' );
		}
	}
}

/**
 * Filter Google Model Viewer script tag to add type="module" and inject Meshopt decoder support,
 * and exclude single-product.js from LiteSpeed JS combine/delay so 3D viewer is instant.
 */
add_filter( 'script_loader_tag', 'smartcare_filter_model_viewer_module_tag', 10, 3 );
function smartcare_filter_model_viewer_module_tag( $tag, $handle, $src ) {
	if ( 'google-model-viewer' === $handle ) {
		$preload_links = '<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>' . "\n" .
			'<link rel="preload" as="script" href="https://cdn.jsdelivr.net/npm/meshoptimizer@0.22.0/meshopt_decoder.js" crossorigin="anonymous">' . "\n";
		$meshopt_script = '<script data-no-optimize="1" data-no-defer="1" type="module">' .
			'if(window.customElements){' .
			'customElements.whenDefined("model-viewer").then(function(){' .
			'var m=customElements.get("model-viewer");' .
			'if(m){' .
			'if(!m.meshoptDecoderLocation){' .
			'm.meshoptDecoderLocation="https://cdn.jsdelivr.net/npm/meshoptimizer@0.22.0/meshopt_decoder.js";' .
			'}' .
			'm.modelCacheSize=10;' .
			'}' .
			'});' .
			'}' .
			'</script>' . "\n";
		return $preload_links . '<script data-no-optimize="1" data-no-defer="1" type="module" src="' . esc_url( $src ) . '"></script>' . "\n" . $meshopt_script;
	}
	if ( 'smartcare-single-product-js' === $handle ) {
		$ver_file = defined( 'SMARTCARE_DIR' ) ? SMARTCARE_DIR . '/assets/js/single-product.js' : get_template_directory() . '/assets/js/single-product.js';
		$ver_hash = file_exists( $ver_file ) ? (string) filemtime( $ver_file ) : '1035';
		$tag      = str_replace( 'single-product.js"', 'single-product.js?v=' . $ver_hash . '"', $tag );
		$tag      = str_replace( "single-product.js'", "single-product.js?v=" . $ver_hash . "'", $tag );
		return str_replace( '<script ', '<script data-no-optimize="1" data-no-defer="1" ', $tag );
	}
	if ( 'smartcare-tailwind-cdn' === $handle ) {
		return str_replace( '<script ', '<script defer data-no-optimize="1" ', $tag );
	}
	return $tag;
}

add_filter( 'style_loader_tag', 'smartcare_filter_single_product_style_tag', 10, 2 );
function smartcare_filter_single_product_style_tag( $html, $handle ) {
	if ( 'smartcare-single-product' === $handle ) {
		return str_replace( '<link ', '<link data-no-optimize="1" ', $html );
	}
	return $html;
}

/**
 * Helper to build dynamic WooCommerce products data array for comparator and tables.
 */
function smartcare_get_dynamic_products_data() {
	$products_data = array();

	if ( class_exists( 'WooCommerce' ) ) {
		$wc_products = wc_get_products( array(
			'status'  => 'publish',
			'limit'   => -1,
			'orderby' => 'menu_order title',
			'order'   => 'ASC',
		) );

		if ( ! empty( $wc_products ) ) {
			foreach ( $wc_products as $prod ) {
				$p_id   = $prod->get_id();
				$slug   = $prod->get_slug();
				$title  = $prod->get_name();
				$url    = get_permalink( $p_id );
				$img_id = $prod->get_image_id();
				$img    = $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : '';

				if ( empty( $img ) ) {
					$gallery = $prod->get_gallery_image_ids();
					if ( ! empty( $gallery[0] ) ) {
						$img = wp_get_attachment_image_url( $gallery[0], 'large' );
					}
				}

				// Resolve active & regular price accurately for both simple and variable products
				$now_raw = 0.0;
				$reg_raw = 0.0;
				if ( $prod->is_type( 'variable' ) ) {
					$var_prices = $prod->get_variation_prices( true );
					if ( ! empty( $var_prices['price'] ) && is_array( $var_prices['price'] ) ) {
						$min_vid = null;
						$min_val = null;
						foreach ( $var_prices['price'] as $vid => $v_price ) {
							$v_float = floatval( $v_price );
							if ( null === $min_val || $v_float < $min_val ) {
								$min_val = $v_float;
								$min_vid = $vid;
							}
						}
						if ( null !== $min_vid ) {
							$now_raw = $min_val;
							$reg_raw = isset( $var_prices['regular_price'][ $min_vid ] ) ? floatval( $var_prices['regular_price'][ $min_vid ] ) : 0.0;
						}
					}
				} else {
					$now_raw = floatval( $prod->get_price() );
					$reg_raw = floatval( $prod->get_regular_price() );
				}

				$now_price = $now_raw > 0 ? wc_price( $now_raw ) : '';
				$reg_price = ( $reg_raw > $now_raw && $reg_raw > 0 ) ? wc_price( $reg_raw ) : '';

				$tier = function_exists( 'get_field' ) ? (string) get_field( 'product_tier', $p_id ) : '';

				$remote         = function_exists( 'get_field' ) ? (bool) get_field( 'spec_remote', $p_id ) : false;
				$app            = function_exists( 'get_field' ) ? (bool) get_field( 'spec_app', $p_id ) : false;
				$voice          = function_exists( 'get_field' ) ? (bool) get_field( 'spec_voice', $p_id ) : false;
				$onetouch       = function_exists( 'get_field' ) ? (bool) get_field( 'spec_onetouch', $p_id ) : false;
				$obstacle       = function_exists( 'get_field' ) ? (bool) get_field( 'spec_obstacle', $p_id ) : false;
				$led            = function_exists( 'get_field' ) ? (bool) get_field( 'spec_led', $p_id ) : false;
				$indicator      = function_exists( 'get_field' ) ? (bool) get_field( 'spec_indicator', $p_id ) : false;
				$uv             = function_exists( 'get_field' ) ? (bool) get_field( 'spec_uv', $p_id ) : false;
				$ion            = function_exists( 'get_field' ) ? (bool) get_field( 'spec_ion', $p_id ) : false;
				$mite           = function_exists( 'get_field' ) ? (bool) get_field( 'spec_mite', $p_id ) : false;
				$fans           = function_exists( 'get_field' ) ? (string) get_field( 'spec_fans', $p_id ) : '';
				$speed          = function_exists( 'get_field' ) ? (string) get_field( 'spec_speed', $p_id ) : '';
				$heaters        = function_exists( 'get_field' ) ? (string) get_field( 'spec_heaters', $p_id ) : '';
				$temp           = function_exists( 'get_field' ) ? (string) get_field( 'spec_temp', $p_id ) : '';
				$poles          = function_exists( 'get_field' ) ? (string) get_field( 'spec_poles', $p_id ) : '';
				$ext_length     = function_exists( 'get_field' ) ? (string) get_field( 'spec_ext_length', $p_id ) : '';
				$width          = function_exists( 'get_field' ) ? (string) get_field( 'spec_width', $p_id ) : '';
				$dropdown       = function_exists( 'get_field' ) ? (string) get_field( 'spec_dropdown', $p_id ) : '';
				$capacity       = function_exists( 'get_field' ) ? (string) get_field( 'spec_capacity', $p_id ) : '';
				$scissor        = function_exists( 'get_field' ) ? (string) get_field( 'spec_scissor', $p_id ) : '';
				$parts_warranty = function_exists( 'get_field' ) ? (string) get_field( 'spec_parts_warranty', $p_id ) : '';
				$motor_warranty = function_exists( 'get_field' ) ? (string) get_field( 'spec_motor_warranty', $p_id ) : '';

				$products_data[ $slug ] = array(
					'name'       => $title,
					'tier'       => $tier,
					'img'        => $img,
					'price'      => wp_strip_all_tags( $now_price ),
					'was'        => ! empty( $reg_price ) ? wp_strip_all_tags( $reg_price ) : '',
					'url'        => $url,
					'short_desc' => trim( (string) $prod->get_short_description() ),
					'specs'      => array(
						'remote'         => (bool) $remote,
						'app'            => (bool) $app,
						'voice'          => (bool) $voice,
						'onetouch'       => (bool) $onetouch,
						'obstacle'       => (bool) $obstacle,
						'led'            => (bool) $led,
						'indicator'      => (bool) $indicator,
						'uv'             => (bool) $uv,
						'ion'            => (bool) $ion,
						'mite'           => (bool) $mite,
						'fans'           => $fans,
						'speed'          => $speed,
						'heaters'        => $heaters,
						'temp'           => $temp,
						'poles'          => $poles,
						'ext_length'     => $ext_length,
						'width'          => $width,
						'dropdown'       => $dropdown,
						'capacity'       => $capacity,
						'scissor'        => $scissor,
						'parts_warranty' => $parts_warranty,
						'motor_warranty' => $motor_warranty,
					),
				);
			}
		}
	}

	return $products_data;
}
