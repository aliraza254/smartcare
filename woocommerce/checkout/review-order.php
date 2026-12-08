<?php
/**
 * Review Order Table Template
 * Overrides WooCommerce default checkout/review-order.php with Smartcare design.
 *
 * @package Smartcare
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="sv-checkout-order-review-table">

	<!-- Cart Items List in Summary -->
	<div class="sv-checkout-mini-items">
		<?php
		do_action( 'woocommerce_review_order_before_cart_contents' );

		foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
			$_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );

			if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_checkout_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
				$pricing = function_exists( 'smartcare_get_cart_item_pricing' ) ? smartcare_get_cart_item_pricing( $_product, $cart_item ) : array();
				?>
				<div class="sv-checkout-item">
					<div class="sv-checkout-item-thumb">
						<?php echo $_product->get_image( array( 150, 150 ) ); ?>
					</div>
					<div class="sv-checkout-item-details">
						<div class="sv-checkout-item-header">
							<strong class="sv-checkout-item-name">
								<?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) ); ?>
							</strong>
							<span class="sv-checkout-item-qty">
								&times; <?php echo esc_html( $cart_item['quantity'] ); ?>
							</span>
						</div>
						<?php if ( ! empty( $pricing['is_sale'] ) ) : ?>
							<div class="sv-checkout-item-savings">
								<span class="sv-save-badge"><?php printf( esc_html__( 'Save %d%%', 'smartcare' ), (int) $pricing['save_pct'] ); ?></span>
							</div>
						<?php endif; ?>
						<div class="sv-checkout-item-meta">
							<?php echo wc_get_formatted_cart_item_data( $cart_item ); ?>
						</div>
					</div>
					<div class="sv-checkout-item-price">
						<?php if ( ! empty( $pricing['is_sale'] ) ) : ?>
							<del class="sv-price-reg"><?php echo wp_kses_post( $pricing['regular_line_html'] ); ?></del>
						<?php endif; ?>
						<span class="sv-checkout-sale-price"><?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); ?></span>
					</div>
				</div>
				<?php
			}
		}

		do_action( 'woocommerce_review_order_after_cart_contents' );
		?>
	</div>

	<!-- Totals -->
	<div class="sv-summary-row">
		<span><?php esc_html_e( 'Subtotal', 'smartcare' ); ?></span>
		<strong><?php wc_cart_totals_subtotal_html(); ?></strong>
	</div>

	<?php
	$cart_savings = function_exists( 'smartcare_get_cart_total_savings' ) ? smartcare_get_cart_total_savings() : array();
	if ( ! empty( $cart_savings['has_savings'] ) ) :
		?>
		<div class="sv-summary-row sv-summary-savings">
			<span><?php esc_html_e( 'You Save', 'smartcare' ); ?></span>
			<span class="sv-summary-savings-val">
				<span class="sv-save-badge"><?php printf( esc_html__( '%d%% OFF', 'smartcare' ), (int) $cart_savings['save_pct'] ); ?></span>
				<strong>&minus;<?php echo wp_kses_post( wc_price( $cart_savings['total_savings'] ) ); ?></strong>
			</span>
		</div>
	<?php endif; ?>

	<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
		<div class="sv-summary-row" style="color:var(--cyan)">
			<span><?php wc_cart_totals_coupon_label( $coupon ); ?></span>
			<span><?php wc_cart_totals_coupon_html( $coupon ); ?></span>
		</div>
	<?php endforeach; ?>

	<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
		<?php do_action( 'woocommerce_review_order_before_shipping' ); ?>
		<div class="sv-summary-row">
			<span><?php esc_html_e( 'Island-Wide Delivery & Installation', 'smartcare' ); ?></span>
			<strong style="color:var(--green)"><?php esc_html_e( 'FREE', 'smartcare' ); ?></strong>
		</div>
		<?php do_action( 'woocommerce_review_order_after_shipping' ); ?>
	<?php endif; ?>

	<?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
		<div class="sv-summary-row">
			<span><?php echo esc_html( $fee->name ); ?></span>
			<span><?php wc_cart_totals_fee_html( $fee ); ?></span>
		</div>
	<?php endforeach; ?>

	<?php if ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) : ?>
		<div class="sv-summary-row">
			<span><?php esc_html_e( 'GST (9%)', 'smartcare' ); ?></span>
			<span><?php wc_cart_totals_taxes_total_html(); ?></span>
		</div>
	<?php endif; ?>

	<?php do_action( 'woocommerce_review_order_before_order_total' ); ?>

	<div class="sv-summary-row total">
		<span><?php esc_html_e( 'Total (SGD)', 'smartcare' ); ?></span>
		<span class="price"><?php wc_cart_totals_order_total_html(); ?></span>
	</div>

	<?php do_action( 'woocommerce_review_order_after_order_total' ); ?>

</div>
