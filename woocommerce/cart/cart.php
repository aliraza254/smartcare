<?php
/**
 * Cart Page Template
 * Overrides WooCommerce default cart/cart.php with Smartcare 2-column minimalist design.
 *
 * @package Smartcare
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' );
?>

<div class="sv-wc">
	<div class="wrap">

		<!-- Page Hero & Progress Steps -->
		<div class="sv-wc-hero">
			<span class="eyebrow"><?php esc_html_e( 'Review Your Order', 'smartcare' ); ?></span>
			<h1><?php echo wp_kses_post( smartcare_ensure_aura_text( __( 'Shopping Cart', 'smartcare' ) ) ); ?></h1>
			<ul class="sv-wc-steps">
				<li class="active">
					<span class="step-num">1</span>
					<span><?php esc_html_e( 'Cart', 'smartcare' ); ?></span>
				</li>
				<li class="step-sep">&rsaquo;</li>
				<li>
					<span class="step-num">2</span>
					<span><?php esc_html_e( 'Checkout & Delivery', 'smartcare' ); ?></span>
				</li>
				<li class="step-sep">&rsaquo;</li>
				<li>
					<span class="step-num">3</span>
					<span><?php esc_html_e( 'Order Confirmed', 'smartcare' ); ?></span>
				</li>
			</ul>
		</div>

		<form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
			<?php do_action( 'woocommerce_before_cart_table' ); ?>

			<div class="sv-wc-grid">

				<!-- Left Column: Cart Items -->
				<div class="sv-cart-items-wrap">
					<div class="sv-wc-card">
						<div class="sv-wc-card-title">
							<span><?php esc_html_e( 'Selected Systems & Accessories', 'smartcare' ); ?></span>
							<span style="font-size:14px;font-weight:600;color:var(--grey)">
								<?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?> <?php esc_html_e( 'item(s)', 'smartcare' ); ?>
							</span>
						</div>

						<div class="sv-cart-list">
							<?php
							foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
								$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
								$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

								if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
									$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
									$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( array( 300, 300 ) ), $cart_item, $cart_item_key );
									?>
									<div class="sv-cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">
										
										<!-- Thumbnail -->
										<div class="sv-cart-thumb">
											<?php if ( ! $product_permalink ) : ?>
												<?php echo $thumbnail; // PHPCS: XSS ok. ?>
											<?php else : ?>
												<a href="<?php echo esc_url( $product_permalink ); ?>">
													<?php echo $thumbnail; // PHPCS: XSS ok. ?>
												</a>
											<?php endif; ?>
										</div>

										<!-- Product Info -->
										<div class="sv-cart-info">
											<h3>
												<?php if ( ! $product_permalink ) : ?>
													<?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) ); ?>
												<?php else : ?>
													<a href="<?php echo esc_url( $product_permalink ); ?>">
														<?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) ); ?>
													</a>
												<?php endif; ?>
											</h3>

											<!-- Attributes & Variations -->
											<div class="sv-cart-meta">
												<?php echo wc_get_formatted_cart_item_data( $cart_item ); // PHPCS: XSS ok. ?>
											</div>

											<!-- Unit Price -->
											<?php $pricing = function_exists( 'smartcare_get_cart_item_pricing' ) ? smartcare_get_cart_item_pricing( $_product, $cart_item ) : array(); ?>
											<div class="sv-cart-price">
												<span class="sv-cart-price-lbl"><?php esc_html_e( 'Unit:', 'smartcare' ); ?></span>
												<?php if ( ! empty( $pricing['is_sale'] ) ) : ?>
													<del class="sv-price-reg"><?php echo wp_kses_post( $pricing['regular_unit_html'] ); ?></del>
													<ins class="sv-price-sale"><?php echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // PHPCS: XSS ok. ?></ins>
													<span class="sv-save-badge"><?php printf( esc_html__( 'Save %d%%', 'smartcare' ), (int) $pricing['save_pct'] ); ?></span>
												<?php else : ?>
													<?php echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // PHPCS: XSS ok. ?>
												<?php endif; ?>
											</div>
										</div>

										<!-- Quantity Stepper -->
										<div class="sv-cart-qty">
											<div class="sv-qty-stepper">
												<button type="button" class="sv-qty-btn sv-qty-minus" aria-label="<?php esc_attr_e( 'Decrease quantity', 'smartcare' ); ?>">&minus;</button>
												<?php
												if ( $_product->is_sold_individually() ) {
													$min_quantity = 1;
													$max_quantity = 1;
												} else {
													$min_quantity = 0;
													$max_quantity = $_product->get_max_purchase_quantity();
												}

												$product_quantity = woocommerce_quantity_input(
													array(
														'input_name'   => "cart[{$cart_item_key}][qty]",
														'input_value'  => $cart_item['quantity'],
														'max_value'    => $max_quantity,
														'min_value'    => $min_quantity,
														'product_name' => $_product->get_name(),
													),
													$_product,
													false
												);

												echo $product_quantity; // PHPCS: XSS ok.
												?>
												<button type="button" class="sv-qty-btn sv-qty-plus" aria-label="<?php esc_attr_e( 'Increase quantity', 'smartcare' ); ?>">&plus;</button>
											</div>
										</div>

										<!-- Line Subtotal -->
										<div class="sv-cart-subtotal">
											<?php if ( ! empty( $pricing['is_sale'] ) ) : ?>
												<del class="sv-sub-reg"><?php echo wp_kses_post( $pricing['regular_line_html'] ); ?></del>
											<?php endif; ?>
											<span class="sv-sub-sale"><?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // PHPCS: XSS ok. ?></span>
										</div>

										<!-- Remove Action Button -->
										<div class="sv-cart-actions">
											<?php
											echo apply_filters( // PHPCS: XSS ok.
												'woocommerce_cart_item_remove_link',
												sprintf(
													'<a href="%s" class="sv-cart-remove" aria-label="%s" data-product_id="%s" data-product_sku="%s"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18M6 6l12 12"/></svg></a>',
													esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
													/* translators: %s is the product name */
													esc_attr( sprintf( __( 'Remove %s from cart', 'smartcare' ), wp_strip_all_tags( $_product->get_name() ) ) ),
													esc_attr( $product_id ),
													esc_attr( $_product->get_sku() )
												),
												$cart_item_key
											);
											?>
										</div>

									</div>
									<?php
								}
							}
							?>
						</div>

						<!-- Coupon & Update Cart -->
						<div class="sv-coupon-row">
							<?php if ( wc_coupons_enabled() ) { ?>
								<div class="sv-coupon-form-group">
									<input type="text" name="coupon_code" class="input-text sv-coupon-input" id="coupon_code" value="" placeholder="<?php esc_attr_e( 'Enter Promo or Group Buy code', 'smartcare' ); ?>" />
									<button type="submit" class="button sv-coupon-btn" name="apply_coupon" value="<?php esc_attr_e( 'Apply', 'smartcare' ); ?>"><?php esc_html_e( 'Apply Code', 'smartcare' ); ?></button>
								</div>
								<?php do_action( 'woocommerce_cart_coupon' ); ?>
							<?php } ?>

							<button type="submit" class="button sv-wc-btn-update" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'smartcare' ); ?>">
								<?php esc_html_e( 'Update Cart', 'smartcare' ); ?>
							</button>

							<?php do_action( 'woocommerce_cart_actions' ); ?>
							<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
						</div>
					</div>

					<div style="margin-top:20px;text-align:left">
						<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>" style="font-size:14px;font-weight:700;color:var(--grey);display:inline-flex;align-items:center;gap:6px">
							&larr; <?php esc_html_e( 'Continue Shopping', 'smartcare' ); ?>
						</a>
					</div>
				</div>

				<!-- Right Column: Cart Totals & Order Summary (Sticky) -->
				<div class="sv-cart-summary-col">
					<div class="sv-wc-card sv-wc-summary">
						<div class="sv-wc-card-title"><?php esc_html_e( 'Order Summary', 'smartcare' ); ?></div>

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

						<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
							<div class="sv-summary-row">
								<span><?php esc_html_e( 'Delivery & Installation', 'smartcare' ); ?></span>
								<strong style="color:var(--green)"><?php esc_html_e( 'FREE', 'smartcare' ); ?></strong>
							</div>
						<?php endif; ?>

						<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
							<div class="sv-summary-row" style="color:var(--cyan)">
								<span><?php wc_cart_totals_coupon_label( $coupon ); ?></span>
								<span><?php wc_cart_totals_coupon_html( $coupon ); ?></span>
							</div>
						<?php endforeach; ?>

						<?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
							<div class="sv-summary-row">
								<span><?php echo esc_html( $fee->name ); ?></span>
								<span><?php wc_cart_totals_fee_html( $fee ); ?></span>
							</div>
						<?php endforeach; ?>

						<?php if ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) : ?>
							<div class="sv-summary-row">
								<span><?php esc_html_e( 'Estimated GST (9%)', 'smartcare' ); ?></span>
								<span><?php wc_cart_totals_taxes_total_html(); ?></span>
							</div>
						<?php endif; ?>

						<div class="sv-summary-row total">
							<span><?php esc_html_e( 'Total (SGD)', 'smartcare' ); ?></span>
							<span class="price"><?php wc_cart_totals_order_total_html(); ?></span>
						</div>

						<!-- Proceed to Checkout Button -->
						<div style="margin-top:24px">
							<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn btn-dark btn-block checkout-button">
								<?php esc_html_e( 'Proceed to Checkout', 'smartcare' ); ?> &rarr;
							</a>
						</div>

						<!-- Trust Perks -->
						<ul class="sv-trust-perks">
							<li>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
								<span><?php esc_html_e( '2-Year Parts & 5-Year Motor Warranty', 'smartcare' ); ?></span>
							</li>
							<li>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
								<span><?php esc_html_e( 'Flexible Payment: GrabPay & Atome 3x Installments', 'smartcare' ); ?></span>
							</li>
							<li>
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
								<span><?php esc_html_e( 'Installed by Certified Smartvard Specialists', 'smartcare' ); ?></span>
							</li>
						</ul>
					</div>
				</div>

			</div>

			<?php do_action( 'woocommerce_after_cart_table' ); ?>
		</form>

		<!-- 1 Line Cards Row After The Cart -->
		<div class="sv-cart-side-cards">

			<!-- Card 1: Main Offer / Free Standard Installation -->
			<div class="sv-wc-card sv-cart-offer-card">
				<div class="sv-cart-offer-icon">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
						<polyline points="20 6 9 17 4 12"></polyline>
					</svg>
				</div>
				<div class="sv-cart-offer-content">
					<span class="sv-cart-offer-badge"><?php esc_html_e( 'Included Offer', 'smartcare' ); ?></span>
					<h3 class="sv-cart-offer-title"><?php esc_html_e( 'Free Standard Installation', 'smartcare' ); ?></h3>
					<p class="sv-cart-offer-desc"><?php esc_html_e( 'Complimentary standard setup included with all requests.', 'smartcare' ); ?></p>
				</div>
			</div>

			<!-- Card 2: Need Support? WhatsApp Contact -->
			<div class="sv-wc-card sv-cart-support-card">
				<div class="sv-cart-support-content">
					<h3 class="sv-cart-support-title"><?php esc_html_e( 'Need Support?', 'smartcare' ); ?></h3>
					<p class="sv-cart-support-desc"><?php esc_html_e( 'Connect directly with our team for quick responses.', 'smartcare' ); ?></p>
				</div>
				<?php
				$wa_phone = function_exists( 'get_field' ) ? get_field( 'header_phone_number', 'option' ) : '';
				if ( empty( $wa_phone ) && function_exists( 'get_field' ) ) {
					$wa_phone = get_field( 'global_showroom_phone', 'option' );
				}
				if ( empty( $wa_phone ) ) {
					$wa_phone = '88183211';
				}
				$wa_digits = preg_replace( '/[^0-9]/', '', $wa_phone );
				if ( substr( $wa_digits, 0, 2 ) !== '65' && strlen( $wa_digits ) === 8 ) {
					$wa_digits = '65' . $wa_digits;
				}
				$wa_url = 'https://wa.me/' . ( $wa_digits ? $wa_digits : '6588183211' );
				?>
				<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="sv-cart-wa-btn">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
						<path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 15 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67M9.11 7.43C8.93 7.43 8.64 7.5 8.39 7.76C8.15 8.03 7.47 8.66 7.47 9.94C7.47 11.23 8.41 12.47 8.54 12.65C8.67 12.82 10.36 15.58 13.04 16.63C15.26 17.5 15.72 17.33 16.2 17.28C16.68 17.24 17.74 16.65 17.96 16.03C18.18 15.41 18.18 14.88 18.11 14.77C18.05 14.65 17.88 14.59 17.62 14.46C17.36 14.33 16.09 13.7 15.85 13.61C15.62 13.52 15.45 13.48 15.28 13.74C15.11 14 14.62 14.59 14.47 14.76C14.32 14.93 14.17 14.95 13.91 14.82C13.65 14.7 12.81 14.42 11.82 13.54C11.05 12.85 10.53 12 10.38 11.75C10.23 11.49 10.36 11.35 10.5 11.22C10.61 11.1 10.76 10.92 10.89 10.77C11.02 10.62 11.07 10.5 11.15 10.33C11.23 10.16 11.19 10.01 11.13 9.88C11.07 9.75 10.57 8.53 10.36 8.03C10.16 7.54 9.95 7.61 9.79 7.6C9.64 7.6 9.47 7.59 9.3 7.59C9.13 7.59 9.11 7.43 9.11 7.43Z"/>
					</svg>
					<span><?php esc_html_e( 'Chat on WhatsApp', 'smartcare' ); ?></span>
				</a>
			</div>

			<!-- Card 3: Payment Options / We Accept Credit Cards -->
			<div class="sv-wc-card sv-cart-payment-card">
				<div class="sv-cart-payment-header">
					<h3 class="sv-cart-payment-title"><?php esc_html_e( 'We Accept Credit Cards', 'smartcare' ); ?></h3>
				</div>
				<div class="sv-cart-payment-grid">
					<!-- Visa -->
					<div class="sv-cart-pay-tile" title="<?php esc_attr_e( 'Visa', 'smartcare' ); ?>">
						<div class="sv-cart-pay-badge">
							<svg width="34" height="12" viewBox="0 0 40 14" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M14.65 13.5H12.35L13.8 0.5H16.1L14.65 13.5Z" fill="#1434CB"/>
								<path d="M22.8 0.7C22.25 0.45 21.4 0.25 20.35 0.25C17.7 0.25 15.85 1.65 15.85 3.65C15.85 5.15 17.15 6 18.2 6.5C19.25 7 19.6 7.35 19.6 7.9C19.6 8.7 18.65 9.05 17.75 9.05C16.65 9.05 16 8.85 15.25 8.5L14.9 8.35L14.5 10.85C15.2 11.2 16.4 11.5 17.65 11.5C20.45 11.5 22.3 10.1 22.3 7.95C22.3 6.8 21.55 5.8 19.9 5C18.9 4.5 18.35 4.15 18.35 3.6C18.35 3.05 19 2.65 20.1 2.65C20.95 2.65 21.7 2.85 22.25 3.1L22.55 3.25L22.8 0.7Z" fill="#1434CB"/>
								<path d="M26.2 9.5C26.4 8.85 27.25 6.45 27.25 6.45C27.25 6.45 27.45 5.8 27.55 5.35L27.75 6.55C27.75 6.55 28.2 8.75 28.4 9.5H26.2ZM30 0.5H27.95C27.3 0.5 26.75 0.7 26.5 1.35L22.35 13.5H25.2L25.75 11.95H29.15L29.45 13.5H32L30 0.5Z" fill="#1434CB"/>
								<path d="M10.1 0.5L7.4 9.2L7.1 7.65C6.65 6.1 5.2 4.45 3.55 3.55L6.1 13.5H9.1L13.6 0.5H10.1Z" fill="#1434CB"/>
								<path d="M5.35 0.5H0.95L0.85 0.7C3.95 1.5 6.6 3.7 7.45 6.15L6.6 1.65C6.35 0.85 5.95 0.5 5.35 0.5Z" fill="#F7B600"/>
							</svg>
						</div>
					</div>

					<!-- Mastercard -->
					<div class="sv-cart-pay-tile" title="<?php esc_attr_e( 'Mastercard', 'smartcare' ); ?>">
						<div class="sv-cart-pay-badge">
							<svg width="28" height="18" viewBox="0 0 34 22" fill="none" xmlns="http://www.w3.org/2000/svg">
								<circle cx="11" cy="11" r="10" fill="#EB001B"/>
								<circle cx="23" cy="11" r="10" fill="#F79E1B"/>
								<path d="M17 4.25A9.96 9.96 0 0 0 13.43 11c0 2.68 1.05 5.11 2.76 6.9A9.96 9.96 0 0 0 17 17.75c1.47 0 2.85-.32 4.09-.89-1.71-1.79-2.76-4.22-2.76-6.9 0-2.68 1.05-5.11 2.76-6.9A9.9 9.9 0 0 0 17 4.25Z" fill="#FF5F00"/>
							</svg>
						</div>
					</div>

					<!-- AMEX -->
					<div class="sv-cart-pay-tile" title="<?php esc_attr_e( 'American Express', 'smartcare' ); ?>">
						<div class="sv-cart-pay-badge" style="background:#006FCF;border-color:#006FCF;">
							<span style="color:#ffffff;font-weight:900;font-size:9.5px;letter-spacing:0.5px;font-family:'Helvetica Neue', Arial, sans-serif;">AMEX</span>
						</div>
					</div>

					<!-- Discover -->
					<div class="sv-cart-pay-tile" title="<?php esc_attr_e( 'Discover', 'smartcare' ); ?>">
						<div class="sv-cart-pay-badge">
							<svg width="38" height="14" viewBox="0 0 42 16" fill="none" xmlns="http://www.w3.org/2000/svg">
								<text x="1" y="12" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="9" font-weight="900" fill="#111827" letter-spacing="0.2">DISC</text>
								<circle cx="26.5" cy="8.5" r="4.2" fill="#FF6000"/>
								<text x="31" y="12" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="9" font-weight="900" fill="#111827" letter-spacing="0.2">VER</text>
							</svg>
						</div>
					</div>
				</div>
			</div>

		</div>

	</div>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>
