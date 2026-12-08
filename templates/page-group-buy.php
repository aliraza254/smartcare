<?php
/**
 * Template Name: Group Buy Template
 * Description: Group Buy & Estate Deals page with postal checker, benefits, steps, and Google Reviews shortcode.
 *
 * @package Smartcare
 */

get_header();

// Hero Section Fields
$hero_eyebrow    = get_field( 'gb_hero_eyebrow' );
$hero_heading    = get_field( 'gb_hero_heading' );
$hero_lead       = get_field( 'gb_hero_lead' );

// Postal Checker Fields
$form_shortcode  = get_field( 'gb_form_shortcode' );
if ( empty( $form_shortcode ) ) {
	$form_shortcode = '[fluentform id="4"]';
}
$zip_label       = get_field( 'gb_zip_label' );
$zip_placeholder = get_field( 'gb_zip_placeholder' );
$phone_label     = get_field( 'gb_phone_label' );
$phone_placeholder = get_field( 'gb_phone_placeholder' );
$check_btn_text  = get_field( 'gb_check_btn_text' );
$promo_message   = get_field( 'gb_promo_message' );
$claim_url       = get_field( 'gb_claim_url' );
$claim_text      = get_field( 'gb_claim_text' );

// Why Group Buy
$why_eyebrow     = get_field( 'gb_why_eyebrow' );
$why_heading     = get_field( 'gb_why_heading' );

// Steps
$steps_eyebrow   = get_field( 'gb_steps_eyebrow' );
$steps_heading   = get_field( 'gb_steps_heading' );

// Google Reviews Shortcode Section
$reviews_eyebrow   = get_field( 'gb_reviews_eyebrow' );
$reviews_heading   = get_field( 'gb_reviews_heading' );
$reviews_shortcode = get_field( 'gb_reviews_shortcode' );

// Final CTA Section
$cta_heading     = get_field( 'gb_cta_heading' );
$cta_lead        = get_field( 'gb_cta_lead' );
?>

<main class="svgb">
	<?php if ( ! empty( $hero_eyebrow ) || ! empty( $hero_heading ) || ! empty( $hero_lead ) ) : ?>
		<section class="svgb-hero">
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

				<div class="svgb-check reveal" id="svgb-form-embed">
					<?php
					if ( ! empty( $form_shortcode ) ) :
						echo do_shortcode( $form_shortcode );
					else :
					?>
						<div class="svgb-field">
							<label for="svgbZip"><?php echo esc_html( ! empty( $zip_label ) ? $zip_label : __( 'Singapore postal code', 'smartcare' ) ); ?></label>
							<input id="svgbZip" type="text" inputmode="numeric" maxlength="6" placeholder="<?php echo esc_attr( ! empty( $zip_placeholder ) ? $zip_placeholder : 'e.g. 415875' ); ?>" aria-label="<?php echo esc_attr( ! empty( $zip_label ) ? $zip_label : 'Singapore postal code' ); ?>">
						</div>
						<div class="svgb-field">
							<label for="svgbPhone"><?php echo esc_html( ! empty( $phone_label ) ? $phone_label : __( 'Mobile number', 'smartcare' ) ); ?></label>
							<input id="svgbPhone" type="tel" inputmode="numeric" maxlength="8" placeholder="<?php echo esc_attr( ! empty( $phone_placeholder ) ? $phone_placeholder : 'e.g. 8123 4567' ); ?>" aria-label="<?php echo esc_attr( ! empty( $phone_label ) ? $phone_label : 'Singapore mobile number' ); ?>">
						</div>
						<button class="btn btn-light" id="svgbBtn" type="button" style="width:100%">
							<?php echo esc_html( ! empty( $check_btn_text ) ? $check_btn_text : __( 'Check my eligibility', 'smartcare' ) ); ?>
						</button>

						<div class="svgb-result" id="svgbResult"
							<?php if ( ! empty( $promo_message ) ) : ?>data-promo-text="<?php echo esc_attr( $promo_message ); ?>"<?php endif; ?>
							<?php if ( ! empty( $claim_url ) ) : ?>data-claim-url="<?php echo esc_url( $claim_url ); ?>"<?php endif; ?>
							<?php if ( ! empty( $claim_text ) ) : ?>data-claim-label="<?php echo esc_attr( $claim_text ); ?>"<?php endif; ?>>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( have_rows( 'gb_why_cards' ) || ! empty( $why_heading ) ) : ?>
		<section class="svgb-sec">
			<div class="wrap">
				<?php if ( ! empty( $why_eyebrow ) || ! empty( $why_heading ) ) : ?>
					<div class="svgb-head reveal">
						<?php if ( ! empty( $why_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $why_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $why_heading ) ) : ?>
							<h2><?php echo wp_kses_post( $why_heading ); ?></h2>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( have_rows( 'gb_why_cards' ) ) : ?>
					<div class="svgb-grid">
						<?php
						$why_idx = 0;
						while ( have_rows( 'gb_why_cards' ) ) :
							the_row();
							$c_title = get_sub_field( 'title' );
							$c_desc  = get_sub_field( 'description' );
							$c_icon  = get_sub_field( 'icon_type' );

							$c_delay = '';
							if ( $why_idx % 3 === 1 ) {
								$c_delay = ' d1';
							} elseif ( $why_idx % 3 === 2 ) {
								$c_delay = ' d2';
							}
						?>
							<div class="svgb-card reveal<?php echo esc_attr( $c_delay ); ?>">
								<div class="svgb-ico">
									<?php if ( $c_icon === 'building' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l8-4 8 4v14M9 9h.01M9 13h.01M9 17h.01"/></svg>
									<?php elseif ( $c_icon === 'check' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
									<?php else : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
									<?php endif; ?>
								</div>

								<?php if ( ! empty( $c_title ) ) : ?>
									<h3><?php echo esc_html( $c_title ); ?></h3>
								<?php endif; ?>

								<?php if ( ! empty( $c_desc ) ) : ?>
									<p><?php echo esc_html( $c_desc ); ?></p>
								<?php endif; ?>
							</div>
						<?php
							$why_idx++;
						endwhile;
						?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( have_rows( 'gb_steps' ) || ! empty( $steps_heading ) ) : ?>
		<section class="svgb-sec mist">
			<div class="wrap">
				<?php if ( ! empty( $steps_eyebrow ) || ! empty( $steps_heading ) ) : ?>
					<div class="svgb-head reveal">
						<?php if ( ! empty( $steps_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $steps_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $steps_heading ) ) : ?>
							<h2><?php echo wp_kses_post( $steps_heading ); ?></h2>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( have_rows( 'gb_steps' ) ) : ?>
					<div class="svgb-steps">
						<?php
						$s_idx = 0;
						while ( have_rows( 'gb_steps' ) ) :
							the_row();
							$step_number = get_sub_field( 'number' );
							$step_title  = get_sub_field( 'title' );
							$step_desc   = get_sub_field( 'description' );

							$s_delay = '';
							if ( $s_idx % 3 === 1 ) {
								$s_delay = ' d1';
							} elseif ( $s_idx % 3 === 2 ) {
								$s_delay = ' d2';
							}

							$num_disp = ! empty( $step_number ) ? $step_number : ( $s_idx + 1 );
						?>
							<div class="svgb-step reveal<?php echo esc_attr( $s_delay ); ?>">
								<div class="svgb-snum"><?php echo esc_html( $num_disp ); ?></div>

								<?php if ( ! empty( $step_title ) ) : ?>
									<h3><?php echo esc_html( $step_title ); ?></h3>
								<?php endif; ?>

								<?php if ( ! empty( $step_desc ) ) : ?>
									<p><?php echo esc_html( $step_desc ); ?></p>
								<?php endif; ?>
							</div>
						<?php
							$s_idx++;
						endwhile;
						?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $reviews_shortcode ) || ! empty( $reviews_heading ) ) : ?>
		<section class="svgb-sec">
			<div class="wrap">
				<?php if ( ! empty( $reviews_eyebrow ) || ! empty( $reviews_heading ) ) : ?>
					<div class="svgb-head reveal">
						<?php if ( ! empty( $reviews_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $reviews_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $reviews_heading ) ) : ?>
							<h2><?php echo wp_kses_post( $reviews_heading ); ?></h2>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $reviews_shortcode ) ) : ?>
					<div class="svgb-reviews-wrap reveal">
						<?php echo do_shortcode( $reviews_shortcode ); ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $cta_heading ) || ! empty( $cta_lead ) || have_rows( 'gb_cta_buttons' ) ) : ?>
		<section class="svgb-cta">
			<div class="wrap">
				<?php if ( ! empty( $cta_heading ) ) : ?>
					<h2><?php echo wp_kses_post( $cta_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $cta_lead ) ) : ?>
					<p><?php echo esc_html( $cta_lead ); ?></p>
				<?php endif; ?>

				<?php if ( have_rows( 'gb_cta_buttons' ) ) : ?>
					<div class="cta-row">
						<?php
						while ( have_rows( 'gb_cta_buttons' ) ) :
							the_row();
							$cta_link  = get_sub_field( 'link' );
							$cta_style = get_sub_field( 'style' );
							$style_cls = ! empty( $cta_style ) ? 'btn-' . sanitize_html_class( $cta_style ) : 'btn-light';

							if ( ! empty( $cta_link['url'] ) && ! empty( $cta_link['title'] ) ) :
								$c_target = ! empty( $cta_link['target'] ) ? ' target="' . esc_attr( $cta_link['target'] ) . '" rel="noopener"' : '';
						?>
								<a class="btn <?php echo esc_attr( $style_cls ); ?>" href="<?php echo esc_url( $cta_link['url'] ); ?>"<?php echo $c_target; ?>>
									<?php echo esc_html( $cta_link['title'] ); ?>
								</a>
						<?php
							endif;
						endwhile;
						?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
get_footer();
