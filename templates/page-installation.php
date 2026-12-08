<?php
/**
 * Template Name: Installation Template
 * Description: Certified electrician installation guide, pricing comparisons, power requirements, and FAQs.
 *
 * @package Smartcare
 */

get_header();

// Hero Fields
$hero_eyebrow = get_field( 'inst_hero_eyebrow' );
$hero_heading = get_field( 'inst_hero_heading' );
$hero_lead    = get_field( 'inst_hero_lead' );

// Where We Install Fields
$where_eyebrow = get_field( 'inst_where_eyebrow' );
$where_heading = get_field( 'inst_where_heading' );
$where_lead    = get_field( 'inst_where_lead' );

// Cost Panels (Free vs Non-standard)
$cost_eyebrow  = get_field( 'inst_cost_eyebrow' );
$cost_heading  = get_field( 'inst_cost_heading' );
$free_tag      = get_field( 'inst_free_tag' );
$free_heading  = get_field( 'inst_free_heading' );
$paid_tag      = get_field( 'inst_paid_tag' );
$paid_heading  = get_field( 'inst_paid_heading' );
$consult_text  = get_field( 'inst_consult_text' );
$consult_url   = get_field( 'inst_consult_url' );

// Electrical & Included Specs
$elec_kicker  = get_field( 'inst_elec_kicker' );
$elec_heading = get_field( 'inst_elec_heading' );
$elec_desc    = get_field( 'inst_elec_desc' );
$old_kicker   = get_field( 'inst_old_kicker' );
$old_heading  = get_field( 'inst_old_heading' );
$old_desc     = get_field( 'inst_old_desc' );
$old_note     = get_field( 'inst_old_note' );

// Virtual Assessment
$virt_eyebrow = get_field( 'inst_virt_eyebrow' );
$virt_heading = get_field( 'inst_virt_heading' );
$virt_lead    = get_field( 'inst_virt_lead' );
$virt_btn     = get_field( 'inst_virt_btn' );

// Showroom & Map (Inherits from Theme Settings if empty)
$map_eyebrow = get_field( 'inst_map_eyebrow' );
$map_heading = get_field( 'inst_map_heading' );
$map_lead    = get_field( 'inst_map_lead' );
$map_embed   = get_field( 'inst_map_embed' );
if ( empty( $map_embed ) ) {
	$map_embed = get_field( 'global_showroom_map', 'option' );
}

// FAQs
$faq_eyebrow = get_field( 'inst_faq_eyebrow' );
$faq_heading = get_field( 'inst_faq_heading' );

// Bottom CTA
$cta_heading = get_field( 'inst_cta_heading' );
$cta_lead    = get_field( 'inst_cta_lead' );
?>

<main class="svi">
	<?php if ( ! empty( $hero_eyebrow ) || ! empty( $hero_heading ) || ! empty( $hero_lead ) || have_rows( 'inst_hero_buttons' ) ) : ?>
		<section class="svi-hero">
			<span class="svi-orb" style="top:-120px;left:-40px"></span>
			<span class="svi-orb" style="bottom:-130px;right:-40px"></span>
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

				<?php if ( have_rows( 'inst_hero_buttons' ) ) : ?>
					<div class="cta-row">
						<?php
						while ( have_rows( 'inst_hero_buttons' ) ) :
							the_row();
							$h_link  = get_sub_field( 'link' );
							$h_style = get_sub_field( 'style' );
							$h_cls   = ! empty( $h_style ) ? 'btn-' . sanitize_html_class( $h_style ) : 'btn-light';

							if ( ! empty( $h_link['url'] ) && ! empty( $h_link['title'] ) ) :
								$h_target = ! empty( $h_link['target'] ) ? ' target="' . esc_attr( $h_link['target'] ) . '" rel="noopener"' : '';
						?>
								<a class="btn <?php echo esc_attr( $h_cls ); ?>" href="<?php echo esc_url( $h_link['url'] ); ?>"<?php echo $h_target; ?>>
									<?php echo esc_html( $h_link['title'] ); ?>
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

	<?php if ( have_rows( 'inst_where_cards' ) || ! empty( $where_heading ) ) : ?>
		<section class="svi-sec">
			<div class="wrap">
				<?php if ( ! empty( $where_eyebrow ) || ! empty( $where_heading ) || ! empty( $where_lead ) ) : ?>
					<div class="svi-head reveal">
						<?php if ( ! empty( $where_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $where_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $where_heading ) ) : ?>
							<h2><?php echo wp_kses_post( $where_heading ); ?></h2>
						<?php endif; ?>

						<?php if ( ! empty( $where_lead ) ) : ?>
							<p><?php echo esc_html( $where_lead ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( have_rows( 'inst_where_cards' ) ) : ?>
					<div class="svi-where">
						<?php
						$w_idx = 0;
						while ( have_rows( 'inst_where_cards' ) ) :
							the_row();
							$w_title = get_sub_field( 'title' );
							$w_desc  = get_sub_field( 'description' );
							$w_icon  = get_sub_field( 'icon_type' );

							$w_delay = '';
							if ( $w_idx % 3 === 1 ) {
								$w_delay = ' d1';
							} elseif ( $w_idx % 3 === 2 ) {
								$w_delay = ' d2';
							}
						?>
							<div class="svi-card reveal<?php echo esc_attr( $w_delay ); ?>">
								<div class="svi-ico">
									<?php if ( $w_icon === 'false_ceiling' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18"/></svg>
									<?php elseif ( $w_icon === 'balcony' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 21V9l8-5 8 5v12M9 21v-6h6v6"/></svg>
									<?php else : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V8l7-4 7 4v13"/></svg>
									<?php endif; ?>
								</div>

								<?php if ( ! empty( $w_title ) ) : ?>
									<h3><?php echo esc_html( $w_title ); ?></h3>
								<?php endif; ?>

								<?php if ( ! empty( $w_desc ) ) : ?>
									<p><?php echo esc_html( $w_desc ); ?></p>
								<?php endif; ?>
							</div>
						<?php
							$w_idx++;
						endwhile;
						?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( have_rows( 'inst_free_items' ) || have_rows( 'inst_paid_items' ) || ! empty( $cost_heading ) ) : ?>
		<section class="svi-sec mist">
			<div class="wrap">
				<?php if ( ! empty( $cost_eyebrow ) || ! empty( $cost_heading ) ) : ?>
					<div class="svi-head reveal">
						<?php if ( ! empty( $cost_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $cost_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $cost_heading ) ) : ?>
							<h2><?php echo wp_kses_post( $cost_heading ); ?></h2>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="svi-two">
					<?php if ( have_rows( 'inst_free_items' ) || ! empty( $free_heading ) ) : ?>
						<div class="svi-panel free reveal">
							<?php if ( ! empty( $free_tag ) ) : ?>
								<span class="tt"><?php echo esc_html( $free_tag ); ?></span>
							<?php endif; ?>

							<?php if ( ! empty( $free_heading ) ) : ?>
								<h3><?php echo esc_html( $free_heading ); ?></h3>
							<?php endif; ?>

							<?php if ( have_rows( 'inst_free_items' ) ) : ?>
								<ul class="svi-list">
									<?php
									while ( have_rows( 'inst_free_items' ) ) :
										the_row();
										$item_text = get_sub_field( 'text' );
										if ( empty( $item_text ) ) continue;
									?>
										<li>
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
											<span><?php echo esc_html( $item_text ); ?></span>
										</li>
									<?php endwhile; ?>
								</ul>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( have_rows( 'inst_paid_items' ) || ! empty( $paid_heading ) ) : ?>
						<div class="svi-panel paid reveal d1">
							<?php if ( ! empty( $paid_tag ) ) : ?>
								<span class="tt"><?php echo esc_html( $paid_tag ); ?></span>
							<?php endif; ?>

							<?php if ( ! empty( $paid_heading ) ) : ?>
								<h3><?php echo esc_html( $paid_heading ); ?></h3>
							<?php endif; ?>

							<?php if ( have_rows( 'inst_paid_items' ) ) : ?>
								<ul class="svi-list">
									<?php
									while ( have_rows( 'inst_paid_items' ) ) :
										the_row();
										$service_name = get_sub_field( 'service_name' );
										$price_label  = get_sub_field( 'price_label' );
										if ( empty( $service_name ) ) continue;
									?>
										<li>
											<span><?php echo esc_html( $service_name ); ?></span>
											<?php if ( ! empty( $price_label ) ) : ?>
												<span class="price"><?php echo esc_html( $price_label ); ?></span>
											<?php endif; ?>
										</li>
									<?php endwhile; ?>
								</ul>
							<?php endif; ?>

							<?php if ( ! empty( $consult_text ) || ! empty( $consult_url ) ) : ?>
								<p class="svi-mini">
									<?php if ( ! empty( $consult_url ) ) : ?>
										<a href="<?php echo esc_url( $consult_url ); ?>">
											<?php echo esc_html( ! empty( $consult_text ) ? $consult_text : __( 'Contact us for a free consultation.', 'smartcare' ) ); ?>
										</a>
									<?php else : ?>
										<?php echo esc_html( $consult_text ); ?>
									<?php endif; ?>
								</p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $elec_heading ) || ! empty( $old_heading ) || have_rows( 'inst_elec_amps' ) ) : ?>
		<section class="svi-sec">
			<div class="wrap">
				<div class="svi-eg">
					<?php if ( ! empty( $elec_heading ) || ! empty( $elec_desc ) ) : ?>
						<div class="svi-block reveal">
							<?php if ( ! empty( $elec_kicker ) ) : ?>
								<div class="k"><?php echo esc_html( $elec_kicker ); ?></div>
							<?php endif; ?>

							<?php if ( ! empty( $elec_heading ) ) : ?>
								<h3><?php echo esc_html( $elec_heading ); ?></h3>
							<?php endif; ?>

							<?php if ( ! empty( $elec_desc ) ) : ?>
								<p><?php echo esc_html( $elec_desc ); ?></p>
							<?php endif; ?>

							<?php if ( have_rows( 'inst_elec_amps' ) ) : ?>
								<div class="svi-amp">
									<?php
									while ( have_rows( 'inst_elec_amps' ) ) :
										the_row();
										$amp_tag = get_sub_field( 'tag_label' );
										if ( ! empty( $amp_tag ) ) :
									?>
										<span><?php echo esc_html( $amp_tag ); ?></span>
									<?php
										endif;
									endwhile;
									?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $old_heading ) || ! empty( $old_desc ) ) : ?>
						<div class="svi-block reveal d1">
							<?php if ( ! empty( $old_kicker ) ) : ?>
								<div class="k"><?php echo esc_html( $old_kicker ); ?></div>
							<?php endif; ?>

							<?php if ( ! empty( $old_heading ) ) : ?>
								<h3><?php echo esc_html( $old_heading ); ?></h3>
							<?php endif; ?>

							<?php if ( ! empty( $old_desc ) ) : ?>
								<p><?php echo esc_html( $old_desc ); ?></p>
							<?php endif; ?>

							<?php if ( ! empty( $old_note ) ) : ?>
								<p style="color:var(--grey);font-size:13.5px"><?php echo esc_html( $old_note ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( have_rows( 'inst_virt_cards' ) || ! empty( $virt_heading ) ) : ?>
		<section class="svi-sec dark">
			<div class="wrap">
				<?php if ( ! empty( $virt_eyebrow ) || ! empty( $virt_heading ) || ! empty( $virt_lead ) ) : ?>
					<div class="svi-head reveal">
						<?php if ( ! empty( $virt_eyebrow ) ) : ?>
							<span class="eyebrow" style="color:#9aa0a6"><?php echo esc_html( $virt_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $virt_heading ) ) : ?>
							<h2 style="color:#fff"><?php echo wp_kses_post( $virt_heading ); ?></h2>
						<?php endif; ?>

						<?php if ( ! empty( $virt_lead ) ) : ?>
							<p><?php echo esc_html( $virt_lead ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( have_rows( 'inst_virt_cards' ) ) : ?>
					<div class="svi-virtual">
						<?php
						$vi_idx = 0;
						while ( have_rows( 'inst_virt_cards' ) ) :
							the_row();
							$vi_title = get_sub_field( 'title' );
							$vi_desc  = get_sub_field( 'description' );
							$vi_icon  = get_sub_field( 'icon_type' );

							$vi_delay = '';
							if ( $vi_idx % 4 === 1 ) {
								$vi_delay = ' d1';
							} elseif ( $vi_idx % 4 === 2 ) {
								$vi_delay = ' d2';
							}
						?>
							<div class="svi-vcard reveal<?php echo esc_attr( $vi_delay ); ?>">
								<div class="svi-vico">
									<?php if ( $vi_icon === 'whatsapp' ) : ?>
										<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22C17.5 21.84 22 17.39 22 11.93 22 6.45 17.5 2 12.04 2z"/></svg>
									<?php elseif ( $vi_icon === 'evaluate' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3 8-8"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
									<?php elseif ( $vi_icon === 'recommend' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2z"/><path d="M9 21h6"/></svg>
									<?php else : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="12" cy="12" r="3"/></svg>
									<?php endif; ?>
								</div>

								<?php if ( ! empty( $vi_title ) ) : ?>
									<b><?php echo esc_html( $vi_title ); ?></b>
								<?php endif; ?>

								<?php if ( ! empty( $vi_desc ) ) : ?>
									<span><?php echo esc_html( $vi_desc ); ?></span>
								<?php endif; ?>
							</div>
						<?php
							$vi_idx++;
						endwhile;
						?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $virt_btn['url'] ) && ! empty( $virt_btn['title'] ) ) :
					$v_targ = ! empty( $virt_btn['target'] ) ? ' target="' . esc_attr( $virt_btn['target'] ) . '" rel="noopener"' : '';
				?>
					<div style="text-align:center;margin-top:28px" class="reveal">
						<a class="btn btn-light" href="<?php echo esc_url( $virt_btn['url'] ); ?>"<?php echo $v_targ; ?>>
							<?php echo esc_html( $virt_btn['title'] ); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
	// 6. Showroom & Map via reusable template part
	get_template_part( 'template-parts/showroom-map', null, array(
		'layout'     => 'card',
		'css_prefix' => 'svi',
		'eyebrow'    => $map_eyebrow,
		'heading'    => $map_heading,
		'lead'       => $map_lead,
		'map_embed'  => $map_embed,
	) );
	?>

	<?php if ( have_rows( 'inst_faq_items' ) || ! empty( $faq_heading ) ) : ?>
		<section class="svi-sec">
			<div class="wrap">
				<?php if ( ! empty( $faq_eyebrow ) || ! empty( $faq_heading ) ) : ?>
					<div class="svi-head reveal">
						<?php if ( ! empty( $faq_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $faq_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $faq_heading ) ) : ?>
							<h2><?php echo wp_kses_post( $faq_heading ); ?></h2>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( have_rows( 'inst_faq_items' ) ) : ?>
					<div class="svi-faq">
						<?php
						while ( have_rows( 'inst_faq_items' ) ) :
							the_row();
							$fq = get_sub_field( 'question' );
							$fa = get_sub_field( 'answer' );
							if ( empty( $fq ) || empty( $fa ) ) continue;
						?>
							<div class="svi-q reveal">
								<button type="button">
									<?php echo esc_html( $fq ); ?>
									<span class="pm"></span>
								</button>
								<div class="ans">
									<p><?php echo wp_kses_post( $fa ); ?></p>
								</div>
							</div>
						<?php endwhile; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $cta_heading ) || ! empty( $cta_lead ) || have_rows( 'inst_cta_buttons' ) ) : ?>
		<section class="svi-cta">
			<div class="wrap">
				<?php if ( ! empty( $cta_heading ) ) : ?>
					<h2><?php echo wp_kses_post( $cta_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $cta_lead ) ) : ?>
					<p><?php echo esc_html( $cta_lead ); ?></p>
				<?php endif; ?>

				<?php if ( have_rows( 'inst_cta_buttons' ) ) : ?>
					<div class="cta-row">
						<?php
						while ( have_rows( 'inst_cta_buttons' ) ) :
							the_row();
							$c_link  = get_sub_field( 'link' );
							$c_style = get_sub_field( 'style' );
							$c_cls   = ! empty( $c_style ) ? 'btn-' . sanitize_html_class( $c_style ) : 'btn-light';

							if ( ! empty( $c_link['url'] ) && ! empty( $c_link['title'] ) ) :
								$c_targ = ! empty( $c_link['target'] ) ? ' target="' . esc_attr( $c_link['target'] ) . '" rel="noopener"' : '';
						?>
								<a class="btn <?php echo esc_attr( $c_cls ); ?>" href="<?php echo esc_url( $c_link['url'] ); ?>"<?php echo $c_targ; ?>>
									<?php echo esc_html( $c_link['title'] ); ?>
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
