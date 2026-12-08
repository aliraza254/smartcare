<?php
/**
 * Thank You / Order Confirmation Template
 * Overrides WooCommerce default checkout/thankyou.php with Smartcare design.
 *
 * @package Smartcare
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="sv-wc sv-thankyou-page">
	<div class="wrap">

		<!-- Page Hero & Progress Steps -->
		<div class="sv-wc-hero">
			<span class="eyebrow" style="color:var(--green)"><?php esc_html_e( 'Order Confirmed', 'smartcare' ); ?></span>
			<h1><?php echo wp_kses_post( smartcare_ensure_aura_text( __( 'Thank You for Your Order!', 'smartcare' ) ) ); ?></h1>
			<ul class="sv-wc-steps">
				<li>
					<span class="step-num">&#10003;</span>
					<span><?php esc_html_e( 'Cart', 'smartcare' ); ?></span>
				</li>
				<li class="step-sep">&rsaquo;</li>
				<li>
					<span class="step-num">&#10003;</span>
					<span><?php esc_html_e( 'Checkout', 'smartcare' ); ?></span>
				</li>
				<li class="step-sep">&rsaquo;</li>
				<li class="active">
					<span class="step-num">3</span>
					<span><?php esc_html_e( 'Order Confirmed', 'smartcare' ); ?></span>
				</li>
			</ul>
		</div>

		<?php if ( $order ) : 
			do_action( 'woocommerce_before_thankyou', $order->get_id() );

			$phone = function_exists( 'get_field' ) ? get_field( 'header_phone_number', 'option' ) : '+6588183211';
			$clean_phone = preg_replace( '/[^0-9]/', '', $phone ?: '6588183211' );
			$wa_order_url = 'https://wa.me/' . $clean_phone . '?text=' . rawurlencode( 'Hi 178 Smartcare, I just placed order #' . $order->get_order_number() . ' and would like to confirm my installation appointment.' );
		?>

			<?php if ( $order->has_status( 'failed' ) ) : ?>
				<div class="sv-thankyou-card is-failed">
					<div class="sv-thankyou-icon is-failed">
						<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6M9 9l6 6"/></svg>
					</div>
					<h2 class="sv-thankyou-title"><?php esc_html_e( 'Payment Failed', 'smartcare' ); ?></h2>
					<p class="sv-thankyou-subtitle"><?php esc_html_e( 'Unfortunately your order cannot be processed as the bank declined the transaction. Please attempt your purchase again or choose another payment method.', 'smartcare' ); ?></p>
					<div class="sv-thankyou-actions">
						<a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="btn btn-dark">
							<?php esc_html_e( 'Retry Payment', 'smartcare' ); ?>
						</a>
					</div>
				</div>
			<?php else : ?>

				<div class="sv-thankyou-card">
					<div class="sv-thankyou-icon">
						<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
					</div>

					<h2 class="sv-thankyou-title">
						<?php esc_html_e( 'Order Successfully Placed', 'smartcare' ); ?>
					</h2>
					<p class="sv-thankyou-subtitle">
						<?php printf( esc_html__( 'We have received your order #%s and sent a confirmation receipt to your email.', 'smartcare' ), esc_html( $order->get_order_number() ) ); ?>
					</p>

					<!-- Order Highlights -->
					<div class="sv-order-overview">
						<div class="col-item">
							<span class="col-label"><?php esc_html_e( 'Order Number', 'smartcare' ); ?></span>
							<strong class="col-val">#<?php echo esc_html( $order->get_order_number() ); ?></strong>
						</div>
						<div class="col-item">
							<span class="col-label"><?php esc_html_e( 'Date', 'smartcare' ); ?></span>
							<strong class="col-val"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></strong>
						</div>
						<div class="col-item">
							<span class="col-label"><?php esc_html_e( 'Total Paid', 'smartcare' ); ?></span>
							<strong class="col-val sv-price-accent"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong>
						</div>
						<div class="col-item">
							<span class="col-label"><?php esc_html_e( 'Payment Method', 'smartcare' ); ?></span>
							<strong class="col-val"><?php echo wp_kses_post( $order->get_payment_method_title() ); ?></strong>
						</div>
					</div>

					<!-- Fast Track WhatsApp Installation Scheduling Callout -->
					<div class="sv-thankyou-wa-box">
						<div class="sv-thankyou-wa-badge">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
							<span><?php esc_html_e( 'Immediate Next Step', 'smartcare' ); ?></span>
						</div>
						<h3 class="sv-thankyou-wa-title">
							<?php esc_html_e( 'Fast-Track Your Free Installation Appointment', 'smartcare' ); ?>
						</h3>
						<p class="sv-thankyou-wa-desc">
							<?php esc_html_e( 'Skip the wait! Click below to send your order number directly to our Singapore installation team on WhatsApp to secure your preferred date & time slot.', 'smartcare' ); ?>
						</p>
						<a href="<?php echo esc_url( $wa_order_url ); ?>" target="_blank" rel="noopener" class="btn btn-wa-schedule">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
							<span><?php esc_html_e( 'Schedule Installation on WhatsApp', 'smartcare' ); ?></span>
						</a>
					</div>

					<!-- Order Details Table & Addresses -->
					<div class="sv-thankyou-details-wrap">
						<?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>
						<?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>
					</div>

					<div class="sv-thankyou-actions">
						<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>" class="btn btn-outline">
							<?php esc_html_e( 'Return to Shop', 'smartcare' ); ?>
						</a>
						<?php if ( is_user_logged_in() ) : ?>
							<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>" class="btn btn-outline">
								<?php esc_html_e( 'View Your Orders', 'smartcare' ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>

			<?php endif; ?>

		<?php else : ?>
			<div class="sv-thankyou-card">
				<h2 class="sv-thankyou-title"><?php esc_html_e( 'Thank you. Your order has been received.', 'smartcare' ); ?></h2>
				<div class="sv-thankyou-actions">
					<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>" class="btn btn-dark">
						<?php esc_html_e( 'Return to Shop', 'smartcare' ); ?>
					</a>
				</div>
			</div>
		<?php endif; ?>

	</div>
</div>
