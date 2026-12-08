<?php
/**
 * Empty Cart Page Template
 * Overrides WooCommerce default cart/cart-empty.php with Smartcare design.
 *
 * @package Smartcare
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="sv-wc">
	<div class="wrap">
		<?php
		/**
		 * @hooked woocommerce_output_all_notices - 10
		 */
		do_action( 'woocommerce_cart_is_empty' );
		?>
		<div class="sv-cart-empty">
			<div class="empty-icon">
				<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
			</div>

			<h2><?php echo wp_kses_post( smartcare_ensure_aura_text( __( 'Your Shopping Cart is Empty', 'smartcare' ) ) ); ?></h2>
			<p><?php esc_html_e( 'Explore our range of Smartvard automated laundry systems and experience hassle-free indoor drying tailored for Singapore homes.', 'smartcare' ); ?></p>

			<div class="sv-empty-cart-actions">
				<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>" class="btn btn-dark">
					<?php esc_html_e( 'Explore All Models', 'smartcare' ); ?> &rarr;
				</a>
				<a href="<?php echo esc_url( home_url( '/free-on-site-measurement/' ) ); ?>" class="btn btn-outline">
					<?php esc_html_e( 'Book Free Measurement', 'smartcare' ); ?>
				</a>
			</div>
		</div>
	</div>
</div>
