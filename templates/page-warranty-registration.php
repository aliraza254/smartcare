<?php
/**
 * Template Name: Warranty Registration Template
 * Description: Smartvard warranty registration with Fluent Forms integration and instructions sidebar.
 *
 * @package Smartcare
 */

get_header();

// Hero Fields
$hero_eyebrow = get_field( 'wr_hero_eyebrow' );
$hero_heading = get_field( 'wr_hero_heading' );
$hero_lead    = get_field( 'wr_hero_lead' );

// Registration Card Fields
$card_heading = get_field( 'wr_card_heading' );
$card_sub     = get_field( 'wr_card_sub' );
$form_code    = get_field( 'wr_form_shortcode' );

// Sidebar Fields
$side_heading   = get_field( 'wr_side_heading' );
$side_help_text = get_field( 'wr_side_help_text' );
$side_help_url  = get_field( 'wr_side_help_url' );
?>

<main class="svwr">
	<?php if ( ! empty( $hero_eyebrow ) || ! empty( $hero_heading ) || ! empty( $hero_lead ) ) : ?>
		<section class="svwr-hero">
			<span class="svwr-orb" style="top:-120px;left:-40px"></span>
			<span class="svwr-orb" style="bottom:-130px;right:-40px"></span>
			<div class="wrap">
				<?php if ( ! empty( $hero_eyebrow ) ) : ?>
					<span class="eyebrow" style="color:#9aa0a6"><?php echo esc_html( $hero_eyebrow ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $hero_heading ) ) : ?>
					<h1><?php echo wp_kses_post( smartcare_ensure_aura_text( $hero_heading ) ); ?></h1>
				<?php endif; ?>

				<?php if ( ! empty( $hero_lead ) ) : ?>
					<p><?php echo esc_html( $hero_lead ); ?></p>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="svwr-sec">
		<div class="wrap">
			<div class="svwr-grid">
				<div class="svwr-card reveal">
					<?php if ( ! empty( $card_heading ) ) : ?>
						<h2><?php echo esc_html( $card_heading ); ?></h2>
					<?php endif; ?>

					<?php if ( ! empty( $card_sub ) ) : ?>
						<p class="sub"><?php echo esc_html( $card_sub ); ?></p>
					<?php endif; ?>

					<div id="svwr-form-embed">
						<?php
						if ( ! empty( $form_code ) ) :
							echo do_shortcode( $form_code );
						else :
							// Fallback HTML form if shortcode is not configured yet
						?>
							<form id="svwrForm" action="#" method="post" novalidate>
								<div class="svwr-two">
									<div class="svwr-field">
										<label for="wr-name"><?php esc_html_e( 'Full name', 'smartcare' ); ?></label>
										<input id="wr-name" name="name" type="text" autocomplete="name" required>
									</div>
									<div class="svwr-field">
										<label for="wr-phone"><?php esc_html_e( 'Phone / WhatsApp', 'smartcare' ); ?></label>
										<input id="wr-phone" name="phone" type="tel" autocomplete="tel" required>
									</div>
								</div>
								<div class="svwr-field">
									<label for="wr-email"><?php esc_html_e( 'Email', 'smartcare' ); ?></label>
									<input id="wr-email" name="email" type="email" autocomplete="email" required>
								</div>
								<div class="svwr-two">
									<div class="svwr-field">
										<label for="wr-model"><?php esc_html_e( 'Model', 'smartcare' ); ?></label>
										<select id="wr-model" name="model">
											<option value=""><?php esc_html_e( 'Select your model', 'smartcare' ); ?></option>
											<option>Helios</option>
											<option>HexaGale</option>
											<option>X7 Premium</option>
											<option>X6 Pro</option>
											<option>X5 Advance</option>
											<option>X7 Basic</option>
										</select>
									</div>
									<div class="svwr-field">
										<label for="wr-serial"><?php esc_html_e( 'Serial number', 'smartcare' ); ?></label>
										<input id="wr-serial" name="serial" type="text" placeholder="<?php esc_attr_e( 'On the unit / warranty card', 'smartcare' ); ?>">
									</div>
								</div>
								<div class="svwr-two">
									<div class="svwr-field">
										<label for="wr-order"><?php esc_html_e( 'Order / invoice number', 'smartcare' ); ?></label>
										<input id="wr-order" name="order" type="text">
									</div>
									<div class="svwr-field">
										<label for="wr-date"><?php esc_html_e( 'Installation date', 'smartcare' ); ?></label>
										<input id="wr-date" name="install_date" type="date">
									</div>
								</div>
								<div class="svwr-field">
									<label for="wr-addr"><?php esc_html_e( 'Installation address', 'smartcare' ); ?></label>
									<input id="wr-addr" name="address" type="text" placeholder="<?php esc_attr_e( 'Block, street, unit, postal code', 'smartcare' ); ?>">
								</div>
								<label class="svwr-consent">
									<input type="checkbox" id="wr-consent" required>
									<span><?php esc_html_e( 'I confirm the details are correct and accept the warranty terms and privacy policy.', 'smartcare' ); ?></span>
								</label>
								<button type="submit" class="btn btn-dark"><?php esc_html_e( 'Register warranty', 'smartcare' ); ?></button>
								<div class="svwr-ok" id="svwrOk"><?php esc_html_e( 'Thanks! Connect this form via a Fluent Forms shortcode in page settings.', 'smartcare' ); ?></div>
							</form>
						<?php endif; ?>
					</div>
				</div>

				<?php if ( ! empty( $side_heading ) || have_rows( 'wr_side_bullets' ) ) : ?>
					<aside class="svwr-side reveal">
						<?php if ( ! empty( $side_heading ) ) : ?>
							<h3><?php echo esc_html( $side_heading ); ?></h3>
						<?php endif; ?>

						<?php if ( have_rows( 'wr_side_bullets' ) ) : ?>
							<ul>
								<?php
								while ( have_rows( 'wr_side_bullets' ) ) :
									the_row();
									$bullet_text = get_sub_field( 'text' );
									if ( empty( $bullet_text ) ) continue;
								?>
									<li>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
										<span><?php echo esc_html( $bullet_text ); ?></span>
									</li>
								<?php endwhile; ?>
							</ul>
						<?php endif; ?>

						<?php if ( ! empty( $side_help_text ) || ! empty( $side_help_url ) ) : ?>
							<p class="mini">
								<?php if ( ! empty( $side_help_url ) ) : ?>
									<a href="<?php echo esc_url( $side_help_url ); ?>" target="_blank" rel="noopener">
										<?php echo esc_html( ! empty( $side_help_text ) ? $side_help_text : __( 'Need a hand? WhatsApp us.', 'smartcare' ) ); ?>
									</a>
								<?php else : ?>
									<?php echo esc_html( $side_help_text ); ?>
								<?php endif; ?>
							</p>
						<?php endif; ?>
					</aside>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
