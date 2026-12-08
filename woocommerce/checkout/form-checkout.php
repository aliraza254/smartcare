<?php
/**
 * Checkout Form Template
 * Overrides WooCommerce default checkout/form-checkout.php with Smartcare 2-column minimalist design.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// If checkout registration is disabled and not logged in, the user cannot checkout
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'smartcare' ) ) );
	return;
}
?>

<style>
/* Smartcare Checkout Form Responsive Grid */
.woocommerce-billing-fields__field-wrapper {
	display: flex !important;
	flex-wrap: wrap !important;
	justify-content: space-between !important;
	row-gap: 20px !important;
	width: 100% !important;
}
.woocommerce-billing-fields__field-wrapper .form-row {
	margin: 0 !important;
	padding: 0 !important;
	float: none !important;
	box-sizing: border-box !important;
}
#billing_first_name_field,
#billing_last_name_field,
#billing_city_field,
#billing_postcode_field,
#billing_phone_field,
#billing_email_field,
.woocommerce-billing-fields__field-wrapper .form-row-first,
.woocommerce-billing-fields__field-wrapper .form-row-last {
	width: 48% !important;
	flex: 0 0 48% !important;
	max-width: 48% !important;
}
#billing_country_field,
#billing_address_1_field,
#billing_address_2_field,
.woocommerce-billing-fields__field-wrapper .form-row-wide {
	width: 100% !important;
	flex: 0 0 100% !important;
	max-width: 100% !important;
}
@media (max-width: 640px) {
	#billing_first_name_field,
	#billing_last_name_field,
	#billing_city_field,
	#billing_postcode_field,
	#billing_phone_field,
	#billing_email_field,
	.woocommerce-billing-fields__field-wrapper .form-row-first,
	.woocommerce-billing-fields__field-wrapper .form-row-last {
		width: 100% !important;
		flex: 0 0 100% !important;
		max-width: 100% !important;
	}
}
.woocommerce-billing-fields__field-wrapper label {
	display: block !important;
	font-size: 13px !important;
	font-weight: 600 !important;
	color: #94a3b8 !important;
	margin-bottom: 6px !important;
}
.woocommerce-billing-fields__field-wrapper input.input-text,
.woocommerce-billing-fields__field-wrapper select {
	width: 100% !important;
	height: 48px !important;
	background: #0b1120 !important;
	border: 1px solid rgba(255, 255, 255, 0.12) !important;
	border-radius: 10px !important;
	padding: 0 16px !important;
	color: #ffffff !important;
	font-size: 14px !important;
	box-sizing: border-box !important;
	transition: all 0.2s ease !important;
}
.woocommerce-billing-fields__field-wrapper input.input-text:focus,
.woocommerce-billing-fields__field-wrapper select:focus {
	outline: none !important;
	border-color: #38bdf8 !important;
	box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18) !important;
}
.woocommerce-billing-fields__field-wrapper input::placeholder {
	color: #64748b !important;
	opacity: 1 !important;
}
</style>

<div class="sv-wc">
	<div class="wrap">

		<!-- Page Hero & Progress Steps -->
		<div class="sv-wc-hero">
			<span class="eyebrow"><?php esc_html_e( 'Secure Checkout', 'smartcare' ); ?></span>
			<h1><?php echo wp_kses_post( smartcare_ensure_aura_text( __( 'Delivery & Payment', 'smartcare' ) ) ); ?></h1>
			<ul class="sv-wc-steps">
				<li>
					<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" style="color:inherit;display:flex;align-items:center;gap:8px">
						<span class="step-num">&#10003;</span>
						<span><?php esc_html_e( 'Cart', 'smartcare' ); ?></span>
					</a>
				</li>
				<li class="step-sep">&rsaquo;</li>
				<li class="active">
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

		<?php do_action( 'woocommerce_before_checkout_form', $checkout ); ?>

		<form name="checkout" method="post" class="checkout woocommerce-checkout sv-checkout-form" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">

			<div class="sv-wc-grid">

				<!-- Left Column: Customer Details (Billing, Delivery, Notes) -->
				<div class="sv-checkout-customer-col">
					
					<?php if ( $checkout->get_checkout_fields() ) : ?>
						<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

						<div class="sv-wc-card" id="customer_details">
							<!-- Billing Details -->
							<div class="sv-wc-card-title"><?php esc_html_e( 'Contact & Delivery Address', 'smartcare' ); ?></div>
							
							<?php do_action( 'woocommerce_checkout_billing' ); ?>

							<!-- Shipping Details (if separate) -->
							<?php do_action( 'woocommerce_checkout_shipping' ); ?>

							<!-- Installation & Delivery Notes Advice -->
							<div class="sv-checkout-schedule-note">
								<strong class="sv-schedule-note-title">
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
									<?php esc_html_e( 'Installation Appointment Scheduling', 'smartcare' ); ?>
								</strong>
								<p class="sv-schedule-note-text">
									<?php esc_html_e( 'Our coordination team will contact you via WhatsApp / Phone to confirm your ceiling height, preferred date, and time slot right after payment.', 'smartcare' ); ?>
								</p>
							</div>
						</div>

						<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
					<?php endif; ?>

				</div>

				<!-- Right Column: Order Review & Payment Options (Sticky) -->
				<div class="sv-checkout-review-col">
					<div class="sv-wc-card sv-wc-summary">
						
						<div class="sv-wc-card-title"><?php esc_html_e( 'Your Order Summary', 'smartcare' ); ?></div>

						<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
						<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

						<div id="order_review" class="woocommerce-checkout-review-order">
							<?php do_action( 'woocommerce_checkout_order_review' ); ?>
						</div>

						<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>

						<!-- Trust & Security Badges -->
						<ul class="sv-trust-perks">
							<li>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
								<span><?php esc_html_e( '256-Bit SSL Encrypted & Secure Checkout', 'smartcare' ); ?></span>
							</li>
							<li>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
								<span><?php esc_html_e( 'GrabPay, Atome 3x, PayNow & Cards Accepted', 'smartcare' ); ?></span>
							</li>
							<li>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
								<span><?php esc_html_e( 'Official 178 Smartcare Warranty Included', 'smartcare' ); ?></span>
							</li>
						</ul>

					</div>
				</div>

			</div>

		</form>

		<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>

	</div>
</div>
