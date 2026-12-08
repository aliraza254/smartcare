<?php
/**
 * Template Name: Free Measurement Template
 * Description: Free On-Site & Virtual Measurement page with interactive steps, showroom map, and CTA.
 *
 * @package Smartcare
 */

get_header();

// Hero Section Fields
$hero_eyebrow = get_field( 'meas_hero_eyebrow' );
$hero_heading = get_field( 'meas_hero_heading' );
$hero_lead    = get_field( 'meas_hero_lead' );

// On-Site Assessment Steps
$steps_eyebrow = get_field( 'meas_steps_eyebrow' );
$steps_heading = get_field( 'meas_steps_heading' );
$steps_lead    = get_field( 'meas_steps_lead' );

// WhatsApp Virtual Assessment
$virt_eyebrow = get_field( 'meas_virt_eyebrow' );
$virt_heading = get_field( 'meas_virt_heading' );
$virt_lead    = get_field( 'meas_virt_lead' );
$virt_btn     = get_field( 'meas_virt_btn' );

// Showroom Map Section
$map_eyebrow = get_field( 'meas_map_eyebrow' );
$map_heading = get_field( 'meas_map_heading' );
$map_lead    = get_field( 'meas_map_lead' );
$map_embed   = get_field( 'meas_map_embed' );

// Final CTA Section
$cta_heading = get_field( 'meas_cta_heading' );
$cta_lead    = get_field( 'meas_cta_lead' );
?>

<main class="svm">
	<?php if ( ! empty( $hero_eyebrow ) || ! empty( $hero_heading ) || ! empty( $hero_lead ) || have_rows( 'meas_hero_buttons' ) ) : ?>
		<section class="svm-hero">
			<span class="svm-orb" style="top:-120px;left:-40px"></span>
			<span class="svm-orb" style="bottom:-130px;right:-40px"></span>
			<div class="wrap">
				<?php if ( ! empty( $hero_eyebrow ) ) : ?>
					<span class="eyebrow"><?php echo esc_html( $hero_eyebrow ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $hero_heading ) ) : ?>
					<h1><?php echo wp_kses_post( smartcare_ensure_aura_text( $hero_heading ) ); ?></h1>
				<?php endif; ?>

				<?php if ( ! empty( $hero_lead ) ) : ?>
					<p><?php echo esc_html( $hero_lead ); ?></p>
				<?php endif; ?>

				<?php if ( have_rows( 'meas_hero_buttons' ) ) : ?>
					<div class="cta-row">
						<?php
						while ( have_rows( 'meas_hero_buttons' ) ) :
							the_row();
							$btn_link  = get_sub_field( 'link' );
							$btn_style = get_sub_field( 'style' );
							$style_cls = ! empty( $btn_style ) ? 'btn-' . sanitize_html_class( $btn_style ) : 'btn-light';

							if ( ! empty( $btn_link['url'] ) && ! empty( $btn_link['title'] ) ) :
								$target = ! empty( $btn_link['target'] ) ? ' target="' . esc_attr( $btn_link['target'] ) . '" rel="noopener"' : '';
						?>
								<a class="btn <?php echo esc_attr( $style_cls ); ?>" href="<?php echo esc_url( $btn_link['url'] ); ?>"<?php echo $target; ?>>
									<?php echo esc_html( $btn_link['title'] ); ?>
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

	<?php if ( have_rows( 'meas_steps' ) || ! empty( $steps_heading ) ) : ?>
		<section class="svm-sec">
			<div class="wrap">
				<?php if ( ! empty( $steps_eyebrow ) || ! empty( $steps_heading ) || ! empty( $steps_lead ) ) : ?>
					<div class="svm-head reveal">
						<?php if ( ! empty( $steps_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $steps_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $steps_heading ) ) : ?>
							<h2><?php echo wp_kses_post( $steps_heading ); ?></h2>
						<?php endif; ?>

						<?php if ( ! empty( $steps_lead ) ) : ?>
							<p><?php echo esc_html( $steps_lead ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( have_rows( 'meas_steps' ) ) : ?>
					<div class="svm-steps">
						<?php
						$step_idx = 0;
						while ( have_rows( 'meas_steps' ) ) :
							the_row();
							$step_num   = get_sub_field( 'number' );
							$step_title = get_sub_field( 'title' );
							$step_desc  = get_sub_field( 'description' );
							$delay_cls  = ( $step_idx % 2 === 1 ) ? ' d1' : '';
							$num_label  = ! empty( $step_num ) ? $step_num : ( $step_idx + 1 );
						?>
							<div class="svm-step reveal<?php echo esc_attr( $delay_cls ); ?>">
								<div class="svm-num"><?php echo esc_html( $num_label ); ?></div>
								<div>
									<?php if ( ! empty( $step_title ) ) : ?>
										<h3><?php echo esc_html( $step_title ); ?></h3>
									<?php endif; ?>

									<?php if ( ! empty( $step_desc ) ) : ?>
										<p><?php echo esc_html( $step_desc ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						<?php
							$step_idx++;
						endwhile;
						?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( have_rows( 'meas_virtual_cards' ) || ! empty( $virt_heading ) ) : ?>
		<section class="svm-sec dark">
			<div class="wrap">
				<?php if ( ! empty( $virt_eyebrow ) || ! empty( $virt_heading ) || ! empty( $virt_lead ) ) : ?>
					<div class="svm-head reveal">
						<?php if ( ! empty( $virt_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $virt_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $virt_heading ) ) : ?>
							<h2 style="color:#fff"><?php echo wp_kses_post( $virt_heading ); ?></h2>
						<?php endif; ?>

						<?php if ( ! empty( $virt_lead ) ) : ?>
							<p><?php echo esc_html( $virt_lead ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( have_rows( 'meas_virtual_cards' ) ) : ?>
					<div class="svm-virtual">
						<?php
						$v_idx = 0;
						while ( have_rows( 'meas_virtual_cards' ) ) :
							the_row();
							$v_title = get_sub_field( 'title' );
							$v_desc  = get_sub_field( 'description' );
							$v_icon  = get_sub_field( 'icon_type' );

							$v_delay = '';
							if ( $v_idx % 4 === 1 ) {
								$v_delay = ' d1';
							} elseif ( $v_idx % 4 === 2 ) {
								$v_delay = ' d2';
							}
						?>
							<div class="svm-vcard reveal<?php echo esc_attr( $v_delay ); ?>">
								<div class="svm-vico">
									<?php if ( $v_icon === 'whatsapp' ) : ?>
										<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22C17.5 21.84 22 17.39 22 11.93 22 6.45 17.5 2 12.04 2z"/></svg>
									<?php elseif ( $v_icon === 'evaluate' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3 8-8"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
									<?php elseif ( $v_icon === 'recommend' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2z"/><path d="M9 21h6"/></svg>
									<?php else : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="12" cy="12" r="3"/></svg>
									<?php endif; ?>
								</div>

								<?php if ( ! empty( $v_title ) ) : ?>
									<b><?php echo esc_html( $v_title ); ?></b>
								<?php endif; ?>

								<?php if ( ! empty( $v_desc ) ) : ?>
									<span><?php echo esc_html( $v_desc ); ?></span>
								<?php endif; ?>
							</div>
						<?php
							$v_idx++;
						endwhile;
						?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $virt_btn['url'] ) && ! empty( $virt_btn['title'] ) ) :
					$v_target = ! empty( $virt_btn['target'] ) ? ' target="' . esc_attr( $virt_btn['target'] ) . '" rel="noopener"' : '';
				?>
					<div style="text-align:center;margin-top:30px" class="reveal">
						<a class="btn btn-light" href="<?php echo esc_url( $virt_btn['url'] ); ?>"<?php echo $v_target; ?>>
							<?php echo esc_html( $virt_btn['title'] ); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
	// 4. Showroom & Map via reusable template part
	get_template_part( 'template-parts/showroom-map', null, array(
		'layout'     => 'card',
		'css_prefix' => 'svm',
		'eyebrow'    => $map_eyebrow,
		'heading'    => $map_heading,
		'lead'       => $map_lead,
		'map_embed'  => $map_embed,
	) );
	?>

	<?php if ( ! empty( $cta_heading ) || ! empty( $cta_lead ) || have_rows( 'meas_cta_buttons' ) ) : ?>
		<section class="svm-cta">
			<div class="wrap">
				<?php if ( ! empty( $cta_heading ) ) : ?>
					<h2><?php echo wp_kses_post( $cta_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $cta_lead ) ) : ?>
					<p><?php echo esc_html( $cta_lead ); ?></p>
				<?php endif; ?>

				<?php if ( have_rows( 'meas_cta_buttons' ) ) : ?>
					<div class="cta-row">
						<?php
						while ( have_rows( 'meas_cta_buttons' ) ) :
							the_row();
							$cta_btn_link  = get_sub_field( 'link' );
							$cta_btn_style = get_sub_field( 'style' );
							$cstyle_cls    = ! empty( $cta_btn_style ) ? 'btn-' . sanitize_html_class( $cta_btn_style ) : 'btn-light';

							if ( ! empty( $cta_btn_link['url'] ) && ! empty( $cta_btn_link['title'] ) ) :
								$c_target = ! empty( $cta_btn_link['target'] ) ? ' target="' . esc_attr( $cta_btn_link['target'] ) . '" rel="noopener"' : '';
						?>
								<a class="btn <?php echo esc_attr( $cstyle_cls ); ?>" href="<?php echo esc_url( $cta_btn_link['url'] ); ?>"<?php echo $c_target; ?>>
									<?php echo esc_html( $cta_btn_link['title'] ); ?>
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
