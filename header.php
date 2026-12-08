<?php
/**
 * Smartcare Theme Header Template
 *
 * Scoped under .svh matching html/header.html
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Global ACF Header Options
$enable_preloader    = function_exists( 'get_field' ) ? get_field( 'enable_preloader', 'option' ) : false;
if ( function_exists( 'wp_is_mobile' ) && wp_is_mobile() ) {
	$enable_preloader = false;
}
$preloader_logo      = function_exists( 'get_field' ) ? get_field( 'preloader_logo', 'option' ) : null;
$header_logo         = function_exists( 'get_field' ) ? get_field( 'header_logo', 'option' ) : null;
$drawer_logo         = function_exists( 'get_field' ) ? get_field( 'drawer_logo', 'option' ) : null;
$phone_label         = function_exists( 'get_field' ) ? get_field( 'header_phone_label', 'option' ) : '';
$phone_number        = function_exists( 'get_field' ) ? get_field( 'header_phone_number', 'option' ) : '';
$cart_url            = function_exists( 'get_field' ) ? get_field( 'header_cart_url', 'option' ) : '';
$header_cta          = function_exists( 'get_field' ) ? get_field( 'header_cta', 'option' ) : null;
$drawer_cta          = function_exists( 'get_field' ) ? get_field( 'drawer_cta', 'option' ) : null;
$drawer_call_text    = function_exists( 'get_field' ) ? get_field( 'drawer_call_text', 'option' ) : '';
$drawer_call_url     = function_exists( 'get_field' ) ? get_field( 'drawer_call_url', 'option' ) : '';
$fb_verification     = function_exists( 'get_field' ) ? get_field( 'fb_domain_verification', 'option' ) : '';

if ( empty( $drawer_logo ) && ! empty( $header_logo ) ) {
	$drawer_logo = $header_logo;
}
if ( empty( $preloader_logo ) && ! empty( $header_logo ) ) {
	$preloader_logo = $header_logo;
}

// Resolve Preloader Logo URL reliably across Array, ID, or String
$preloader_logo_url = '';
if ( is_array( $preloader_logo ) && ! empty( $preloader_logo['url'] ) ) {
	$preloader_logo_url = $preloader_logo['url'];
} elseif ( is_numeric( $preloader_logo ) ) {
	$preloader_logo_url = wp_get_attachment_image_url( $preloader_logo, 'full' );
} elseif ( is_string( $preloader_logo ) && ! empty( $preloader_logo ) ) {
	$preloader_logo_url = $preloader_logo;
}
if ( empty( $preloader_logo_url ) && ! empty( $header_logo ) ) {
	if ( is_array( $header_logo ) && ! empty( $header_logo['url'] ) ) {
		$preloader_logo_url = $header_logo['url'];
	} elseif ( is_string( $header_logo ) ) {
		$preloader_logo_url = $header_logo;
	}
}
if ( empty( $preloader_logo_url ) ) {
	$preloader_logo_url = 'https://178smartcare.sg/wp-content/uploads/2024/10/178c-e1729931627667.webp';
}

// WooCommerce cart count & URL fallback
$cart_count = 0;
if ( function_exists( 'WC' ) && WC()->cart ) {
	$cart_count = WC()->cart->get_cart_contents_count();
	if ( empty( $cart_url ) ) {
		$cart_url = wc_get_cart_url();
	}
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php if ( ! empty( $fb_verification ) ) : ?>
		<meta name="facebook-domain-verification" content="<?php echo esc_attr( $fb_verification ); ?>" />
	<?php endif; ?>

	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=AW-373045273"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', 'AW-373045273');
	</script>

	<style id="smartcare-core-dark-shield">
		html { background-color: #070708 !important; }
		body { background-color: #070708 !important; color: #f1f5f9; }
	</style>
	<?php if ( $enable_preloader ) : ?>
		<style id="smartcare-critical-preloader">
			#svhPre {
				position: fixed !important;
				inset: 0 !important;
				top: 0 !important;
				left: 0 !important;
				width: 100vw !important;
				height: 100vh !important;
				z-index: 2147483647 !important;
				background: radial-gradient(120% 120% at 50% 40%, #141418 0, #070708 72%) !important;
				display: flex !important;
				align-items: center !important;
				justify-content: center !important;
				opacity: 1 !important;
				visibility: visible !important;
				box-sizing: border-box !important;
				transition: opacity 0.7s ease, visibility 0.7s ease !important;
			}
			#svhPre.done {
				opacity: 0 !important;
				visibility: hidden !important;
				pointer-events: none !important;
			}
			#svhPre .svh-pre-stage {
				position: relative !important;
				width: 240px !important;
				height: 240px !important;
				display: flex !important;
				align-items: center !important;
				justify-content: center !important;
				perspective: 900px !important;
			}
			#svhPre .svh-pre-ring {
				position: absolute !important;
				width: 198px !important;
				height: 198px !important;
				border-radius: 50% !important;
				background: conic-gradient(from 0deg, #ff3b3b, #ff8a2c, #ffe53b, #37d67a, #33c4ff, #5b6bff, #b15bff, #ff3b3b) !important;
				-webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 6px), #000 calc(100% - 5px)) !important;
				mask: radial-gradient(farthest-side, transparent calc(100% - 6px), #000 calc(100% - 5px)) !important;
				filter: drop-shadow(0 0 18px rgba(255, 255, 255, 0.22)) !important;
				opacity: 0.95 !important;
				animation: svh-pre-spin 2.4s linear infinite !important;
				box-sizing: border-box !important;
			}
			#svhPre .svh-pre-glow {
				position: absolute !important;
				width: 220px !important;
				height: 220px !important;
				border-radius: 50% !important;
				filter: blur(50px) !important;
				opacity: 0.5 !important;
				background: conic-gradient(from 0deg, #ff3b3b, #ffe53b, #33c4ff, #b15bff, #ff3b3b) !important;
				animation: svh-pre-spin 6s linear infinite reverse !important;
			}
			#svhPre .svh-pre-logo {
				position: relative !important;
				z-index: 2 !important;
				width: 120px !important;
				height: auto !important;
				display: block !important;
				filter: brightness(0) invert(1) drop-shadow(0 6px 22px rgba(0, 0, 0, 0.6)) !important;
				animation: svh-pre-in 1.15s cubic-bezier(0.2, 0.7, 0.2, 1) both !important;
			}
			#svhPre .svh-pre-bar {
				position: absolute !important;
				bottom: -44px !important;
				left: 50% !important;
				transform: translateX(-50%) !important;
				width: 140px !important;
				height: 3px !important;
				border-radius: 999px !important;
				background: rgba(255, 255, 255, 0.15) !important;
				overflow: hidden !important;
			}
			#svhPre .svh-pre-bar i {
				position: absolute !important;
				top: 0 !important;
				bottom: 0 !important;
				width: 40% !important;
				border-radius: 999px !important;
				background: #fff !important;
				animation: svh-pre-load 1.15s ease-in-out infinite !important;
			}
			@keyframes svh-pre-spin { to { transform: rotate(360deg); } }
			@keyframes svh-pre-in { 0% { opacity: 0; transform: rotateY(-90deg) scale(0.7); } 60% { opacity: 1; } 100% { opacity: 1; transform: rotateY(0) scale(1); } }
			@keyframes svh-pre-load { 0% { left: -40%; } 100% { left: 100%; } }
			@media (prefers-reduced-motion: reduce) { #svhPre .svh-pre-ring, #svhPre .svh-pre-glow, #svhPre .svh-pre-logo, #svhPre .svh-pre-bar i { animation: none !important; } }
			@media (max-width: 768px) { #svhPre { display: none !important; opacity: 0 !important; visibility: hidden !important; pointer-events: none !important; } }
		</style>
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
/* ---------------- 3D LOGO PRELOADER ---------------- */
if ( $enable_preloader ) :
?>
<div class="svh-pre" id="svhPre" role="status" aria-label="<?php esc_attr_e( 'Loading Smartvard', 'smartcare' ); ?>" style="position:fixed;inset:0;width:100vw;height:100vh;z-index:2147483647;background:radial-gradient(120% 120% at 50% 40%, #141418 0, #070708 72%);display:flex;align-items:center;justify-content:center;">
	<div class="svh-pre-stage">
		<div class="svh-pre-glow"></div>
		<div class="svh-pre-ring"></div>
		<?php if ( ! empty( $preloader_logo_url ) ) : ?>
			<img class="svh-pre-logo skip-lazy no-lazy" src="<?php echo esc_url( $preloader_logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="120" height="44" loading="eager" decoding="sync" fetchpriority="high" data-no-lazy="1" data-skip-lazy="1" data-litespeed-no-opt="1" style="width:120px;height:auto;display:block;">
		<?php endif; ?>
		<div class="svh-pre-bar"><i></i></div>
	</div>
</div>
<?php endif; ?>

<div class="svh">

	<?php
	/* ---------------- MOVING ANNOUNCEMENT MARQUEE ---------------- */
	if ( function_exists( 'have_rows' ) && have_rows( 'header_marquee_items', 'option' ) ) :
		$marquee_messages = array();
		while ( have_rows( 'header_marquee_items', 'option' ) ) {
			the_row();
			$text = get_sub_field( 'text' );
			if ( ! empty( $text ) ) {
				$marquee_messages[] = $text;
			}
		}

		if ( ! empty( $marquee_messages ) ) :
	?>
	<div class="svh-marquee" aria-label="<?php esc_attr_e( 'Announcements', 'smartcare' ); ?>">
		<div class="svh-track">
			<?php for ( $i = 0; $i < 2; $i++ ) : ?>
				<?php foreach ( $marquee_messages as $msg ) : ?>
					<span><?php echo wp_kses_post( $msg ); ?></span>
				<?php endforeach; ?>
			<?php endfor; ?>
		</div>
	</div>
	<?php
		endif;
	endif;
	?>

	<?php
	/* ---------------- STICKY SOLID BAR ---------------- */
	?>
	<div class="svh-bar-placeholder" id="svhPlaceholder" aria-hidden="true" style="display:none;"></div>
	<div class="svh-barwrap" id="svhBar">
		<header class="svh-bar">
			<button class="svh-burger" id="svhOpen" aria-label="<?php esc_attr_e( 'Open menu', 'smartcare' ); ?>" aria-controls="svhDrawer" aria-expanded="false">
				<span></span><span></span><span></span>
			</button>

			<?php if ( ! empty( $header_logo['url'] ) ) : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="svh-logo" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<img src="<?php echo esc_url( $header_logo['url'] ); ?>" alt="<?php echo esc_attr( ! empty( $header_logo['alt'] ) ? $header_logo['alt'] : get_bloginfo( 'name' ) ); ?>" height="44">
				</a>
			<?php endif; ?>

			<div class="svh-spacer"></div>

			<?php if ( ! empty( $phone_number ) || ! empty( $phone_label ) ) : ?>
				<a class="svh-phone" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', ! empty( $phone_number ) ? $phone_number : $phone_label ) ); ?>" aria-label="<?php esc_attr_e( 'Call Smartcare', 'smartcare' ); ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
					<?php echo esc_html( ! empty( $phone_label ) ? $phone_label : $phone_number ); ?>
				</a>
			<?php endif; ?>

			<?php if ( ! empty( $cart_url ) ) : ?>
				<a class="svh-cart" href="<?php echo esc_url( $cart_url ); ?>" aria-label="<?php esc_attr_e( 'View cart', 'smartcare' ); ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
					<span class="count" id="svhCartCount"><?php echo esc_html( $cart_count ); ?></span>
				</a>
			<?php endif; ?>

			<?php if ( ! empty( $header_cta['url'] ) ) : ?>
				<a class="svh-cta" href="<?php echo esc_url( $header_cta['url'] ); ?>"<?php echo ! empty( $header_cta['target'] ) ? ' target="' . esc_attr( $header_cta['target'] ) . '" rel="noopener"' : ''; ?> aria-label="<?php echo esc_attr( $header_cta['title'] ); ?>">
					<svg viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91C21.96 6.45 17.5 2 12.04 2zm5.8 14.16c-.24.68-1.41 1.3-1.95 1.34-.5.04-.97.22-3.27-.68-2.76-1.09-4.54-3.88-4.68-4.06-.14-.18-1.12-1.49-1.12-2.84 0-1.35.71-2.01.96-2.29.25-.27.55-.34.73-.34.18 0 .37 0 .53.01.17.01.4-.06.62.48.24.57.81 1.96.88 2.1.07.14.12.3.02.48-.09.18-.14.3-.27.46-.14.16-.29.36-.41.48-.14.14-.28.29-.12.57.16.27.71 1.17 1.53 1.9 1.05.94 1.94 1.23 2.21 1.37.27.14.43.12.59-.07.16-.18.68-.79.86-1.07.18-.27.36-.23.61-.14.25.09 1.62.76 1.9.9.27.14.46.2.53.32.07.11.07.66-.17 1.34z"/></svg>
					<span><?php echo esc_html( ! empty( $header_cta['title'] ) ? $header_cta['title'] : __( 'Enquire', 'smartcare' ) ); ?></span>
				</a>
			<?php endif; ?>
		</header>
	</div>

	<?php
	/* ---------------- OVERLAY + LEFT DRAWER ---------------- */
	?>
	<div class="svh-overlay" id="svhOverlay"></div>
	<aside class="svh-drawer" id="svhDrawer" aria-hidden="true" aria-label="<?php esc_attr_e( 'Main menu', 'smartcare' ); ?>">
		<div class="svh-drawer-top">
			<?php if ( ! empty( $drawer_logo['url'] ) ) : ?>
				<img src="<?php echo esc_url( $drawer_logo['url'] ); ?>" alt="<?php echo esc_attr( ! empty( $drawer_logo['alt'] ) ? $drawer_logo['alt'] : get_bloginfo( 'name' ) ); ?>" height="34">
			<?php endif; ?>
			<button class="svh-close" id="svhClose" aria-label="<?php esc_attr_e( 'Close menu', 'smartcare' ); ?>">&times;</button>
		</div>

		<nav class="svh-nav">
			<?php
			if ( has_nav_menu( 'drawer_menu' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'drawer_menu',
					'container'      => false,
					'items_wrap'     => '%3$s',
					'walker'         => new Smartcare_Drawer_Walker(),
					'fallback_cb'    => false,
				) );
			}
			?>
		</nav>

		<?php if ( ! empty( $drawer_cta['url'] ) || ! empty( $drawer_call_text ) ) : ?>
		<div class="svh-drawer-foot">
			<?php if ( ! empty( $drawer_cta['url'] ) ) : ?>
				<a class="svh-cta" href="<?php echo esc_url( $drawer_cta['url'] ); ?>"<?php echo ! empty( $drawer_cta['target'] ) ? ' target="' . esc_attr( $drawer_cta['target'] ) . '" rel="noopener"' : ''; ?>>
					<?php echo esc_html( ! empty( $drawer_cta['title'] ) ? $drawer_cta['title'] : __( 'Chat on WhatsApp', 'smartcare' ) ); ?>
				</a>
			<?php endif; ?>

			<?php if ( ! empty( $drawer_call_text ) ) : ?>
				<a class="svh-call" href="<?php echo ! empty( $drawer_call_url ) ? esc_url( $drawer_call_url ) : '#'; ?>">
					<?php echo esc_html( $drawer_call_text ); ?>
				</a>
			<?php endif; ?>
		</div>
		<?php endif; ?>
	</aside>

</div>
