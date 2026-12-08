<?php
/**
 * Login & Registration Form Template
 * Overrides WooCommerce default myaccount/form-login.php with Smartcare styled cards.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_customer_login_form' );
?>

<div class="sv-wc">
	<div class="wrap">

		<div class="sv-wc-hero">
			<span class="eyebrow"><?php esc_html_e( 'Customer Portal', 'smartcare' ); ?></span>
			<h1><?php echo wp_kses_post( smartcare_ensure_aura_text( __( 'Sign In to Your Account', 'smartcare' ) ) ); ?></h1>
			<p style="color:var(--grey);font-size:15px;max-width:480px;margin:0 auto">
				<?php esc_html_e( 'Access your order tracking, download invoices, and manage warranty coverage.', 'smartcare' ); ?>
			</p>
		</div>

		<div class="sv-auth-split" id="customer_login">

			<!-- Login Card -->
			<div class="sv-wc-card">
				<div class="sv-wc-card-title"><?php esc_html_e( 'Sign In', 'smartcare' ); ?></div>

				<form class="woocommerce-form woocommerce-form-login login sv-checkout-form" method="post">

					<?php do_action( 'woocommerce_login_form_start' ); ?>

					<div class="form-row">
						<label for="username"><?php esc_html_e( 'Username or email address', 'smartcare' ); ?>&nbsp;<span class="required">*</span></label>
						<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required />
					</div>

					<div class="form-row">
						<label for="password"><?php esc_html_e( 'Password', 'smartcare' ); ?>&nbsp;<span class="required">*</span></label>
						<div style="position:relative">
							<input class="woocommerce-Input woocommerce-Input--text input-text" type="password" name="password" id="password" autocomplete="current-password" required />
							<button type="button" class="sv-toggle-password" data-target="password" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--ash);cursor:pointer;font-size:12px;font-weight:700">
								SHOW
							</button>
						</div>
					</div>

					<?php do_action( 'woocommerce_login_form' ); ?>

					<div style="display:flex;justify-content:space-between;align-items:center;margin:18px 0">
						<label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme" style="display:inline-flex;align-items:center;gap:8px;font-weight:500;margin:0;cursor:pointer">
							<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" />
							<span><?php esc_html_e( 'Remember me', 'smartcare' ); ?></span>
						</label>

						<a class="woocommerce-LostPassword lost_password" href="<?php echo esc_url( wp_lostpassword_url() ); ?>" style="font-size:13.5px;color:var(--grey);text-decoration:underline">
							<?php esc_html_e( 'Lost your password?', 'smartcare' ); ?>
						</a>
					</div>

					<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
					
					<button type="submit" class="woocommerce-button button woocommerce-form-login__submit btn btn-dark btn-block" name="login" value="<?php esc_attr_e( 'Log in', 'smartcare' ); ?>">
						<?php esc_html_e( 'Sign In', 'smartcare' ); ?>
					</button>

					<?php do_action( 'woocommerce_login_form_end' ); ?>

				</form>
			</div>

			<!-- Registration Card (if enabled) -->
			<?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>
				<div class="sv-wc-card">
					<div class="sv-wc-card-title"><?php esc_html_e( 'Create New Account', 'smartcare' ); ?></div>

					<form method="post" class="woocommerce-form woocommerce-form-register register sv-checkout-form" <?php do_action( 'woocommerce_register_form_tag' ); ?>>

						<?php do_action( 'woocommerce_register_form_start' ); ?>

						<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
							<div class="form-row">
								<label for="reg_username"><?php esc_html_e( 'Username', 'smartcare' ); ?>&nbsp;<span class="required">*</span></label>
								<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="reg_username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required />
							</div>
						<?php endif; ?>

						<div class="form-row">
							<label for="reg_email"><?php esc_html_e( 'Email address', 'smartcare' ); ?>&nbsp;<span class="required">*</span></label>
							<input type="email" class="woocommerce-Input woocommerce-Input--text input-text" name="email" id="reg_email" autocomplete="email" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>" required />
						</div>

						<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
							<div class="form-row">
								<label for="reg_password"><?php esc_html_e( 'Password', 'smartcare' ); ?>&nbsp;<span class="required">*</span></label>
								<input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password" id="reg_password" autocomplete="new-password" required />
							</div>
						<?php else : ?>
							<p style="font-size:13px;color:var(--grey);margin-bottom:18px">
								<?php esc_html_e( 'A link to set a new password will be sent to your email address.', 'smartcare' ); ?>
							</p>
						<?php endif; ?>

						<?php do_action( 'woocommerce_register_form' ); ?>

						<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
						
						<button type="submit" class="woocommerce-Button woocommerce-button button woocommerce-form-register__submit btn btn-dark btn-block" name="register" value="<?php esc_attr_e( 'Register', 'smartcare' ); ?>">
							<?php esc_html_e( 'Create Account', 'smartcare' ); ?>
						</button>

						<?php do_action( 'woocommerce_register_form_end' ); ?>

					</form>
				</div>
			<?php endif; ?>

		</div>

	</div>
</div>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
