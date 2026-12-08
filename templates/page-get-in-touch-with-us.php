<?php
/**
 * Template Name: Contact Us Template
 * Description: Template for Get In Touch With Us page with contact methods, form embed, showroom map, and FAQs.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Fetch Hero Fields
$hero_eyebrow = function_exists( 'get_field' ) ? get_field( 'ct_hero_eyebrow' ) : '';
$hero_heading = function_exists( 'get_field' ) ? get_field( 'ct_hero_heading' ) : '';
$hero_lead    = function_exists( 'get_field' ) ? get_field( 'ct_hero_lead' ) : '';
$hero_buttons = function_exists( 'have_rows' ) && have_rows( 'ct_hero_buttons' );
$has_hero     = ! empty( $hero_eyebrow ) || ! empty( $hero_heading ) || ! empty( $hero_lead ) || $hero_buttons;

// Fetch Contact Methods Fields
$methods_eyebrow = function_exists( 'get_field' ) ? get_field( 'ct_methods_eyebrow' ) : '';
$methods_heading = function_exists( 'get_field' ) ? get_field( 'ct_methods_heading' ) : '';
$methods_cards   = function_exists( 'have_rows' ) && have_rows( 'ct_methods_cards' );
$has_methods     = ! empty( $methods_eyebrow ) || ! empty( $methods_heading ) || $methods_cards;

// Fetch Form & Showroom Side Fields
$form_heading   = function_exists( 'get_field' ) ? get_field( 'ct_form_heading' ) : '';
$form_sub       = function_exists( 'get_field' ) ? get_field( 'ct_form_sub' ) : '';
$form_shortcode = function_exists( 'get_field' ) ? get_field( 'ct_form_shortcode' ) : '';
$map_embed_url  = function_exists( 'get_field' ) ? get_field( 'ct_map_embed_url' ) : '';
$side_title     = function_exists( 'get_field' ) ? get_field( 'ct_side_title' ) : '';
$side_items     = function_exists( 'have_rows' ) && have_rows( 'ct_side_items' );

// Global Showroom fallbacks from Theme Settings > 12. Showroom & Map
$global_title   = function_exists( 'get_field' ) ? get_field( 'global_showroom_title', 'option' ) : '';
$global_address = function_exists( 'get_field' ) ? get_field( 'global_showroom_address', 'option' ) : '';
$global_hours   = function_exists( 'get_field' ) ? get_field( 'global_showroom_hours', 'option' ) : '';
$global_phone   = function_exists( 'get_field' ) ? get_field( 'global_showroom_phone', 'option' ) : '';
$global_embed   = function_exists( 'get_field' ) ? get_field( 'global_showroom_map_embed', 'option' ) : '';

if ( empty( $side_title ) && ! empty( $global_title ) ) {
	$side_title = $global_title;
}

$has_form_sec   = ! empty( $form_heading ) || ! empty( $form_sub ) || ! empty( $form_shortcode ) || ! empty( $map_embed_url ) || ! empty( $global_embed ) || $side_items || ! empty( $global_address );

// Fetch Areas We Serve Fields
$areas_eyebrow = function_exists( 'get_field' ) ? get_field( 'ct_areas_eyebrow' ) : '';
$areas_heading = function_exists( 'get_field' ) ? get_field( 'ct_areas_heading' ) : '';
$areas_sub     = function_exists( 'get_field' ) ? get_field( 'ct_areas_sub' ) : '';
$areas_text    = function_exists( 'get_field' ) ? get_field( 'ct_areas_text' ) : '';
$has_areas     = ! empty( $areas_eyebrow ) || ! empty( $areas_heading ) || ! empty( $areas_sub ) || ! empty( $areas_text );

// Fetch FAQs Fields
$faq_eyebrow = function_exists( 'get_field' ) ? get_field( 'ct_faq_eyebrow' ) : '';
$faq_heading = function_exists( 'get_field' ) ? get_field( 'ct_faq_heading' ) : '';
$faq_items   = function_exists( 'have_rows' ) && have_rows( 'ct_faq_items' );
$has_faq     = ! empty( $faq_eyebrow ) || ! empty( $faq_heading ) || $faq_items;

// Fetch Final CTA Fields
$cta_heading = function_exists( 'get_field' ) ? get_field( 'ct_cta_heading' ) : '';
$cta_sub     = function_exists( 'get_field' ) ? get_field( 'ct_cta_sub' ) : '';
$cta_buttons = function_exists( 'have_rows' ) && have_rows( 'ct_cta_buttons' );
$has_cta     = ! empty( $cta_heading ) || ! empty( $cta_sub ) || $cta_buttons;
?>

<main class="svct">

	<?php // 1. Hero Section ?>
	<?php if ( $has_hero ) : ?>
		<section class="svct-hero">
			<span class="svct-orb" style="top:-120px;left:-50px"></span>
			<span class="svct-orb" style="bottom:-140px;right:-50px"></span>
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

				<?php if ( $hero_buttons ) : ?>
					<div class="cta-row">
						<?php
						while ( have_rows( 'ct_hero_buttons' ) ) :
							the_row();
							$hbtn_link  = get_sub_field( 'link' );
							$hbtn_style = get_sub_field( 'style' );
							$hbtn_class = ! empty( $hbtn_style ) ? 'btn-' . sanitize_html_class( $hbtn_style ) : 'btn-light';

							if ( is_array( $hbtn_link ) && ! empty( $hbtn_link['url'] ) && ! empty( $hbtn_link['title'] ) ) :
								$hbtn_target = ! empty( $hbtn_link['target'] ) ? ' target="' . esc_attr( $hbtn_link['target'] ) . '" rel="noopener"' : '';
								?>
								<a class="btn <?php echo esc_attr( $hbtn_class ); ?>" href="<?php echo esc_url( $hbtn_link['url'] ); ?>"<?php echo $hbtn_target; ?>>
									<?php echo esc_html( $hbtn_link['title'] ); ?>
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

	<?php // 2. Contact Methods Section ?>
	<?php if ( $has_methods ) : ?>
		<section class="svct-sec">
			<div class="wrap">
				<?php if ( ! empty( $methods_eyebrow ) || ! empty( $methods_heading ) ) : ?>
					<div class="svct-head reveal">
						<?php if ( ! empty( $methods_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $methods_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $methods_heading ) ) : ?>
							<h2><?php echo esc_html( $methods_heading ); ?></h2>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( $methods_cards ) : ?>
					<div class="svct-methods">
						<?php
						$card_i = 0;
						while ( have_rows( 'ct_methods_cards' ) ) :
							the_row();
							$m_icon   = get_sub_field( 'icon_type' ); // whatsapp, phone, email, map
							$m_title  = get_sub_field( 'title' );
							$m_sub    = get_sub_field( 'sub' );
							$m_link   = get_sub_field( 'link' );
							$d_class  = $card_i > 0 ? ' d' . min( $card_i, 3 ) : '';
							?>
							<div class="svct-mcard reveal<?php echo esc_attr( $d_class ); ?>">
								<div class="svct-mico">
									<?php if ( 'whatsapp' === $m_icon ) : ?>
										<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91C21.96 6.45 17.5 2 12.04 2z"/></svg>
									<?php elseif ( 'phone' === $m_icon ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
									<?php elseif ( 'email' === $m_icon ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
									<?php else : // map ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
									<?php endif; ?>
								</div>

								<?php if ( ! empty( $m_title ) ) : ?>
									<h3><?php echo esc_html( $m_title ); ?></h3>
								<?php endif; ?>

								<?php if ( ! empty( $m_sub ) ) : ?>
									<p><?php echo esc_html( $m_sub ); ?></p>
								<?php endif; ?>

								<?php if ( is_array( $m_link ) && ! empty( $m_link['url'] ) && ! empty( $m_link['title'] ) ) :
									$m_target = ! empty( $m_link['target'] ) ? ' target="' . esc_attr( $m_link['target'] ) . '" rel="noopener"' : '';
									?>
									<a class="btn btn-dark" href="<?php echo esc_url( $m_link['url'] ); ?>"<?php echo $m_target; ?>>
										<?php echo esc_html( $m_link['title'] ); ?>
									</a>
								<?php endif; ?>
							</div>
							<?php
							$card_i++;
						endwhile;
						?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php // 3. Form & Showroom Details Grid Section ?>
	<?php if ( $has_form_sec ) : ?>
		<section class="svct-sec mist">
			<div class="wrap">
				<div class="svct-grid">
					<?php // Left Column: Form Card ?>
					<div class="svct-formcard reveal">
						<?php if ( ! empty( $form_heading ) ) : ?>
							<h2><?php echo esc_html( $form_heading ); ?></h2>
						<?php endif; ?>

						<?php if ( ! empty( $form_sub ) ) : ?>
							<p class="sub"><?php echo esc_html( $form_sub ); ?></p>
						<?php endif; ?>

						<div id="svct-form-embed">
							<?php
							if ( ! empty( $form_shortcode ) ) :
								echo do_shortcode( $form_shortcode );
							else :
								// Fallback interactive form if shortcode is not configured yet
							?>
								<form id="svctForm" action="#" method="post" novalidate>
									<div class="svct-field">
										<label for="svct-name"><?php esc_html_e( 'Name', 'smartcare' ); ?></label>
										<input id="svct-name" name="name" type="text" autocomplete="name" required>
									</div>
									<div class="svct-field">
										<label for="svct-email"><?php esc_html_e( 'Email', 'smartcare' ); ?></label>
										<input id="svct-email" name="email" type="email" autocomplete="email" required>
									</div>
									<div class="svct-field">
										<label for="svct-phone"><?php esc_html_e( 'Phone / WhatsApp', 'smartcare' ); ?></label>
										<input id="svct-phone" name="phone" type="tel" autocomplete="tel">
									</div>
									<div class="svct-field">
										<label for="svct-msg"><?php esc_html_e( 'Message', 'smartcare' ); ?></label>
										<textarea id="svct-msg" name="message" placeholder="<?php esc_attr_e( 'Which model are you interested in? Any questions?', 'smartcare' ); ?>"></textarea>
									</div>
									<label class="svct-consent">
										<input type="checkbox" id="svct-consent" required>
										<span><?php esc_html_e( 'I agree to be contacted by 178 Smartcare and accept the', 'smartcare' ); ?> <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'smartcare' ); ?></a>.</span>
									</label>
									<button type="submit" class="btn btn-dark"><?php esc_html_e( 'Send message', 'smartcare' ); ?></button>
									<div class="svct-ok" id="svctOk"><?php esc_html_e( 'Thanks! Connect this form to your email tool to start receiving messages.', 'smartcare' ); ?></div>
								</form>
							<?php endif; ?>
						</div>
					</div>

					<?php // Right Column: Showroom Map & Details ?>
					<div class="svct-side">
						<div class="svct-map reveal">
							<?php
							$default_map = 'https://www.google.com/maps?q=178+Smartcare-+Automated+Laundry+System+8+Kaki+Bukit+Avenue+4+%2307-32+Singapore+415875&output=embed';
							$embed_src   = $default_map;
							if ( ! empty( $map_embed_url ) ) {
								$embed_src = $map_embed_url;
							} elseif ( ! empty( $global_embed ) ) {
								if ( preg_match( '/src=["\']([^"\']+)["\']/i', $global_embed, $m ) ) {
									$embed_src = $m[1];
								} else {
									$embed_src = $global_embed;
								}
							}
							?>
							<iframe
								title="<?php esc_attr_e( '178 Smartcare - Automated Laundry System Showroom', 'smartcare' ); ?>"
								src="<?php echo esc_url( $embed_src ); ?>"
								width="100%"
								height="450"
								style="border:0;"
								allowfullscreen=""
								loading="lazy"
								referrerpolicy="no-referrer-when-downgrade">
							</iframe>
						</div>

						<div class="svct-detail reveal d1">
							<?php if ( ! empty( $side_title ) ) : ?>
								<h3><?php echo esc_html( $side_title ); ?></h3>
							<?php endif; ?>

							<?php if ( $side_items ) : ?>
								<ul class="svct-info">
									<?php
									while ( have_rows( 'ct_side_items' ) ) :
										the_row();
										$s_icon  = get_sub_field( 'icon_type' ); // map, hours, phone, email
										$s_label = get_sub_field( 'label' );
										$s_val   = get_sub_field( 'value' );
										?>
										<li>
											<?php if ( 'hours' === $s_icon ) : ?>
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
											<?php elseif ( 'phone' === $s_icon ) : ?>
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
											<?php elseif ( 'email' === $s_icon ) : ?>
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
											<?php else : // map ?>
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
											<?php endif; ?>

											<div>
												<?php if ( ! empty( $s_label ) ) : ?>
													<b><?php echo esc_html( $s_label ); ?></b>
												<?php endif; ?>
												<?php if ( ! empty( $s_val ) ) : ?>
													<span><?php echo wp_kses_post( $s_val ); ?></span>
												<?php endif; ?>
											</div>
										</li>
										<?php
									endwhile;
									?>
								</ul>
							<?php elseif ( ! empty( $global_address ) || ! empty( $global_hours ) || ! empty( $global_phone ) ) : ?>
								<ul class="svct-info">
									<?php if ( ! empty( $global_address ) ) : ?>
										<li>
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
											<div>
												<b><?php esc_html_e( 'Showroom Location', 'smartcare' ); ?></b>
												<span><?php echo esc_html( $global_address ); ?></span>
											</div>
										</li>
									<?php endif; ?>

									<?php if ( ! empty( $global_hours ) ) : ?>
										<li>
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
											<div>
												<b><?php esc_html_e( 'Opening Hours', 'smartcare' ); ?></b>
												<span><?php echo esc_html( $global_hours ); ?></span>
											</div>
										</li>
									<?php endif; ?>

									<?php if ( ! empty( $global_phone ) ) : ?>
										<li>
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
											<div>
												<b><?php esc_html_e( 'Phone / WhatsApp', 'smartcare' ); ?></b>
												<span><a href="https://wa.me/<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $global_phone ) ); ?>" target="_blank" rel="noopener noreferrer" style="color:inherit"><?php echo esc_html( $global_phone ); ?></a></span>
											</div>
										</li>
									<?php endif; ?>
								</ul>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php // 4. Island-Wide Service Areas Section ?>
	<?php if ( $has_areas ) : ?>
		<section class="svct-sec">
			<div class="wrap">
				<div class="svct-head reveal">
					<?php if ( ! empty( $areas_eyebrow ) ) : ?>
						<span class="eyebrow"><?php echo esc_html( $areas_eyebrow ); ?></span>
					<?php endif; ?>

					<?php if ( ! empty( $areas_heading ) ) : ?>
						<h2><?php echo esc_html( $areas_heading ); ?></h2>
					<?php endif; ?>

					<?php if ( ! empty( $areas_sub ) ) : ?>
						<p><?php echo esc_html( $areas_sub ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $areas_text ) ) : ?>
					<p class="reveal" style="text-align:center;max-width:920px;margin:0 auto;color:var(--grey);font-size:15.5px">
						<?php echo wp_kses_post( $areas_text ); ?>
					</p>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php // 5. FAQs Section ?>
	<?php if ( $has_faq ) : ?>
		<section class="svct-sec mist">
			<div class="wrap">
				<?php if ( ! empty( $faq_eyebrow ) || ! empty( $faq_heading ) ) : ?>
					<div class="svct-head reveal">
						<?php if ( ! empty( $faq_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $faq_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $faq_heading ) ) : ?>
							<h2><?php echo esc_html( $faq_heading ); ?></h2>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( $faq_items ) : ?>
					<div class="svct-faq">
						<?php
						while ( have_rows( 'ct_faq_items' ) ) :
							the_row();
							$q_title = get_sub_field( 'question' );
							$q_ans   = get_sub_field( 'answer' );
							if ( ! empty( $q_title ) && ! empty( $q_ans ) ) :
								?>
								<div class="svct-q reveal">
									<button type="button">
										<?php echo esc_html( $q_title ); ?>
										<span class="pm"></span>
									</button>
									<div class="ans">
										<p><?php echo wp_kses_post( $q_ans ); ?></p>
									</div>
								</div>
								<?php
							endif;
						endwhile;
						?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php // 6. Final CTA Section ?>
	<?php if ( $has_cta ) : ?>
		<section class="svct-cta">
			<div class="wrap">
				<?php if ( ! empty( $cta_heading ) ) : ?>
					<h2 class="reveal"><?php echo wp_kses_post( $cta_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $cta_sub ) ) : ?>
					<p class="reveal d1"><?php echo esc_html( $cta_sub ); ?></p>
				<?php endif; ?>

				<?php if ( $cta_buttons ) : ?>
					<div class="cta-row reveal d2">
						<?php
						while ( have_rows( 'ct_cta_buttons' ) ) :
							the_row();
							$cbtn_link  = get_sub_field( 'link' );
							$cbtn_style = get_sub_field( 'style' );
							$cbtn_class = ! empty( $cbtn_style ) ? 'btn-' . sanitize_html_class( $cbtn_style ) : 'btn-light';

							if ( is_array( $cbtn_link ) && ! empty( $cbtn_link['url'] ) && ! empty( $cbtn_link['title'] ) ) :
								$cbtn_target = ! empty( $cbtn_link['target'] ) ? ' target="' . esc_attr( $cbtn_link['target'] ) . '" rel="noopener"' : '';
								?>
								<a class="btn <?php echo esc_attr( $cbtn_class ); ?>" href="<?php echo esc_url( $cbtn_link['url'] ); ?>"<?php echo $cbtn_target; ?>>
									<?php echo esc_html( $cbtn_link['title'] ); ?>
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
