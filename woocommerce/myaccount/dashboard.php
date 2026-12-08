<?php
/**
 * My Account Dashboard Template
 * Overrides WooCommerce default myaccount/dashboard.php with Smartcare welcome card and quick shortcuts.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$allowed_html = array(
	'a' => array(
		'href' => array(),
	),
);
?>

<div class="sv-account-dashboard">

	<!-- Welcome Banner -->
	<div class="sv-account-banner">
		<div>
			<h2>
				<?php
				printf(
					/* translators: 1: user display name */
					esc_html__( 'Hello, %1$s', 'smartcare' ),
					'<strong>' . esc_html( $current_user->display_name ) . '</strong>'
				);
				?>
			</h2>
			<p>
				<?php
				printf(
					/* translators: 1: logout url */
					wp_kses( __( 'From your account dashboard you can view your <a href="%1$s">recent orders</a>, manage your delivery addresses, and edit your account details.', 'smartcare' ), $allowed_html ),
					esc_url( wc_get_endpoint_url( 'orders' ) )
				);
				?>
			</p>
		</div>
	</div>

	<!-- Quick Action Cards Grid -->
	<div class="sv-dash-grid">
		
		<!-- Orders Card -->
		<a href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>" class="sv-dash-card">
			<div class="sv-dash-card-icon">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
			</div>
			<strong class="sv-dash-card-title"><?php esc_html_e( 'Recent Orders', 'smartcare' ); ?></strong>
			<span class="sv-dash-card-desc"><?php esc_html_e( 'Check status and download receipts', 'smartcare' ); ?></span>
		</a>

		<!-- Addresses Card -->
		<a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address' ) ); ?>" class="sv-dash-card">
			<div class="sv-dash-card-icon">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
			</div>
			<strong class="sv-dash-card-title"><?php esc_html_e( 'Addresses', 'smartcare' ); ?></strong>
			<span class="sv-dash-card-desc"><?php esc_html_e( 'Manage delivery & billing details', 'smartcare' ); ?></span>
		</a>

		<!-- Warranty Registration Link -->
		<a href="<?php echo esc_url( home_url( '/warranty-registration/' ) ); ?>" class="sv-dash-card">
			<div class="sv-dash-card-icon">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
			</div>
			<strong class="sv-dash-card-title"><?php esc_html_e( 'Register Warranty', 'smartcare' ); ?></strong>
			<span class="sv-dash-card-desc"><?php esc_html_e( 'Activate your 5-year coverage', 'smartcare' ); ?></span>
		</a>

		<!-- Customer Support Link -->
		<a href="https://wa.me/6588183211" target="_blank" rel="noopener" class="sv-dash-card">
			<div class="sv-dash-card-icon" style="color:#22c55e">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
			</div>
			<strong class="sv-dash-card-title"><?php esc_html_e( 'WhatsApp Support', 'smartcare' ); ?></strong>
			<span class="sv-dash-card-desc"><?php esc_html_e( 'Chat with a Smartvard specialist', 'smartcare' ); ?></span>
		</a>

	</div>

</div>

<?php
/**
 * My Account dashboard.
 *
 * @since 2.6.0
 */
do_action( 'woocommerce_account_dashboard' );
do_action( 'woocommerce_before_my_account' );
do_action( 'woocommerce_after_my_account' );
?>
