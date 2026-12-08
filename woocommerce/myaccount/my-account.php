<?php
/**
 * My Account Page Template
 * Overrides WooCommerce default myaccount/my-account.php with Smartcare portal layout.
 *
 * @package Smartcare
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="sv-wc">
	<div class="wrap">

		<div class="sv-wc-hero" style="text-align:left;margin-bottom:28px">
			<span class="eyebrow"><?php esc_html_e( 'Customer Portal', 'smartcare' ); ?></span>
			<h1><?php echo wp_kses_post( smartcare_ensure_aura_text( __( 'My Account', 'smartcare' ) ) ); ?></h1>
		</div>

		<div class="sv-account-grid">
			
			<!-- Left Column: Navigation Sidebar -->
			<div class="sv-account-sidebar">
				<?php do_action( 'woocommerce_account_navigation' ); ?>
			</div>

			<!-- Right Column: Active Content Panel -->
			<div class="sv-account-content">
				<div class="sv-wc-card">
					<?php do_action( 'woocommerce_account_content' ); ?>
				</div>
			</div>

		</div>

	</div>
</div>
