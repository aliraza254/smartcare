<?php
/**
 * Template Name: Our Story Template
 * Description: 178 Smartcare journey, milestones, company values, showroom details, and FAQs.
 *
 * @package Smartcare
 */

get_header();

// Hero Fields
$hero_eyebrow = get_field( 'story_hero_eyebrow' );
$hero_heading = get_field( 'story_hero_heading' );
$hero_lead    = get_field( 'story_hero_lead' );

// Intro Story Fields
$intro_eyebrow = get_field( 'story_intro_eyebrow' );
$intro_heading = get_field( 'story_intro_heading' );
$intro_content = get_field( 'story_intro_content' );
$intro_image   = get_field( 'story_intro_image' );

// Timeline Fields
$time_eyebrow = get_field( 'story_time_eyebrow' );
$time_heading = get_field( 'story_time_heading' );

// Values Fields
$vals_eyebrow = get_field( 'story_vals_eyebrow' );
$vals_heading = get_field( 'story_vals_heading' );

// Showroom Fields (with Global Options Fallbacks)
$show_eyebrow  = get_field( 'story_show_eyebrow' );
$show_heading  = get_field( 'story_show_heading' );
$show_lead     = get_field( 'story_show_lead' );
$show_note     = get_field( 'story_show_note' );
$show_map      = get_field( 'story_show_map' );
$show_addr     = get_field( 'story_show_addr' );
$show_hours    = get_field( 'story_show_hours' );
$show_phone    = get_field( 'story_show_phone' );
$show_dirs_url = get_field( 'story_show_dirs_url' );
$show_c_url    = get_field( 'story_show_contact_url' );

// Fallbacks from Theme Settings
if ( empty( $show_map ) ) {
	$show_map = get_field( 'global_showroom_map', 'option' );
}
if ( empty( $show_addr ) ) {
	$show_addr = get_field( 'global_showroom_address', 'option' );
}
if ( empty( $show_hours ) ) {
	$show_hours = get_field( 'global_showroom_hours', 'option' );
}
if ( empty( $show_phone ) ) {
	$show_phone = get_field( 'global_showroom_phone', 'option' );
}
if ( empty( $show_dirs_url ) ) {
	$show_dirs_url = get_field( 'global_showroom_directions', 'option' );
}

// FAQs
$faq_eyebrow = get_field( 'story_faq_eyebrow' );
$faq_heading = get_field( 'story_faq_heading' );

// Bottom CTA
$cta_heading = get_field( 'story_cta_heading' );
$cta_lead    = get_field( 'story_cta_lead' );
?>

<main class="svs">
	<?php if ( ! empty( $hero_eyebrow ) || ! empty( $hero_heading ) || ! empty( $hero_lead ) || have_rows( 'story_hero_buttons' ) ) : ?>
		<section class="svs-hero">
			<span class="svs-orb" style="top:-120px;left:-50px"></span>
			<span class="svs-orb" style="bottom:-140px;right:-50px"></span>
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

				<?php if ( have_rows( 'story_hero_buttons' ) ) : ?>
					<div class="cta-row">
						<?php
						while ( have_rows( 'story_hero_buttons' ) ) :
							the_row();
							$sh_link  = get_sub_field( 'link' );
							$sh_style = get_sub_field( 'style' );
							$sh_cls   = ! empty( $sh_style ) ? 'btn-' . sanitize_html_class( $sh_style ) : 'btn-light';

							if ( ! empty( $sh_link['url'] ) && ! empty( $sh_link['title'] ) ) :
								$sh_targ = ! empty( $sh_link['target'] ) ? ' target="' . esc_attr( $sh_link['target'] ) . '" rel="noopener"' : '';
						?>
								<a class="btn <?php echo esc_attr( $sh_cls ); ?>" href="<?php echo esc_url( $sh_link['url'] ); ?>"<?php echo $sh_targ; ?>>
									<?php echo esc_html( $sh_link['title'] ); ?>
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

	<?php if ( ! empty( $intro_heading ) || ! empty( $intro_content ) || ! empty( $intro_image ) ) : ?>
		<section class="svs-sec">
			<div class="wrap">
				<div class="svs-intro">
					<div class="reveal">
						<?php if ( ! empty( $intro_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $intro_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $intro_heading ) ) : ?>
							<h2 class="lead-q"><?php echo wp_kses_post( $intro_heading ); ?></h2>
						<?php endif; ?>

						<?php if ( ! empty( $intro_content ) ) : ?>
							<div><?php echo wp_kses_post( $intro_content ); ?></div>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $intro_image['url'] ) ) : ?>
						<div class="media reveal d1">
							<img src="<?php echo esc_url( $intro_image['url'] ); ?>" alt="<?php echo esc_attr( ! empty( $intro_image['alt'] ) ? $intro_image['alt'] : '178 Smartcare automated laundry system' ); ?>" loading="lazy">
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( have_rows( 'story_stats' ) ) : ?>
		<section class="svs-sec dark" style="padding:54px 0">
			<div class="wrap">
				<div class="svs-stats reveal">
					<?php
					while ( have_rows( 'story_stats' ) ) :
						the_row();
						$st_num = get_sub_field( 'number' );
						$st_lbl = get_sub_field( 'label' );
						if ( empty( $st_num ) ) continue;
					?>
						<div class="cell">
							<div class="n"><?php echo esc_html( $st_num ); ?></div>
							<?php if ( ! empty( $st_lbl ) ) : ?>
								<div class="t"><?php echo esc_html( $st_lbl ); ?></div>
							<?php endif; ?>
						</div>
					<?php endwhile; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( have_rows( 'story_timeline' ) || ! empty( $time_heading ) ) : ?>
		<section class="svs-sec mist">
			<div class="wrap">
				<?php if ( ! empty( $time_eyebrow ) || ! empty( $time_heading ) ) : ?>
					<div class="svs-head reveal">
						<?php if ( ! empty( $time_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $time_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $time_heading ) ) : ?>
							<h2><?php echo wp_kses_post( $time_heading ); ?></h2>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( have_rows( 'story_timeline' ) ) : ?>
					<div class="svs-time">
						<?php
						while ( have_rows( 'story_timeline' ) ) :
							the_row();
							$tl_yr   = get_sub_field( 'year' );
							$tl_titl = get_sub_field( 'title' );
							$tl_desc = get_sub_field( 'description' );
						?>
							<div class="svs-step reveal">
								<span class="svs-dot"></span>
								<?php if ( ! empty( $tl_yr ) ) : ?>
									<span class="yr"><?php echo esc_html( $tl_yr ); ?></span>
								<?php endif; ?>

								<?php if ( ! empty( $tl_titl ) ) : ?>
									<h3><?php echo esc_html( $tl_titl ); ?></h3>
								<?php endif; ?>

								<?php if ( ! empty( $tl_desc ) ) : ?>
									<p><?php echo esc_html( $tl_desc ); ?></p>
								<?php endif; ?>
							</div>
						<?php endwhile; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( have_rows( 'story_values' ) || ! empty( $vals_heading ) ) : ?>
		<section class="svs-sec">
			<div class="wrap">
				<?php if ( ! empty( $vals_eyebrow ) || ! empty( $vals_heading ) ) : ?>
					<div class="svs-head reveal">
						<?php if ( ! empty( $vals_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $vals_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $vals_heading ) ) : ?>
							<h2><?php echo wp_kses_post( $vals_heading ); ?></h2>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( have_rows( 'story_values' ) ) : ?>
					<div class="svs-vals">
						<?php
						$vl_idx = 0;
						while ( have_rows( 'story_values' ) ) :
							the_row();
							$v_titl = get_sub_field( 'title' );
							$v_desc = get_sub_field( 'description' );
							$v_icon = get_sub_field( 'icon_type' );

							$v_del = '';
							if ( $vl_idx % 4 === 1 ) $v_del = ' d1';
							elseif ( $vl_idx % 4 === 2 ) $v_del = ' d2';
							elseif ( $vl_idx % 4 === 3 ) $v_del = ' d3';
						?>
							<div class="svs-card reveal<?php echo esc_attr( $v_del ); ?>">
								<div class="svs-ico">
									<?php if ( $v_icon === 'leaf' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 4 13c0-5 7-11 7-11s7 6 7 11a7 7 0 0 1-7 7z"/></svg>
									<?php elseif ( $v_icon === 'building' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l8-4 8 4v14M9 9h.01M9 13h.01M9 17h.01"/></svg>
									<?php elseif ( $v_icon === 'heart' || $v_icon === 'check' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
									<?php else : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2z"/><path d="M9 21h6M10 17v4M14 17v4"/></svg>
									<?php endif; ?>
								</div>

								<?php if ( ! empty( $v_titl ) ) : ?>
									<h3><?php echo esc_html( $v_titl ); ?></h3>
								<?php endif; ?>

								<?php if ( ! empty( $v_desc ) ) : ?>
									<p><?php echo esc_html( $v_desc ); ?></p>
								<?php endif; ?>
							</div>
						<?php
							$vl_idx++;
						endwhile;
						?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
	// 6. Showroom & Map Section via reusable template part
	get_template_part( 'template-parts/showroom-map', null, array(
		'layout'         => 'panel',
		'css_prefix'     => 'svs',
		'eyebrow'        => $show_eyebrow,
		'heading'        => $show_heading,
		'lead'           => $show_lead,
		'note'           => $show_note,
		'map_embed'      => $show_map,
		'address'        => $show_addr,
		'hours'          => $show_hours,
		'phone'          => $show_phone,
		'directions_url' => $show_dirs_url,
		'contact_url'    => $show_c_url,
	) );
	?>

	<?php if ( have_rows( 'story_faq_items' ) || ! empty( $faq_heading ) ) : ?>
		<section class="svs-sec">
			<div class="wrap">
				<?php if ( ! empty( $faq_eyebrow ) || ! empty( $faq_heading ) ) : ?>
					<div class="svs-head reveal">
						<?php if ( ! empty( $faq_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $faq_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $faq_heading ) ) : ?>
							<h2><?php echo wp_kses_post( $faq_heading ); ?></h2>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( have_rows( 'story_faq_items' ) ) : ?>
					<div class="svs-faq">
						<?php
						while ( have_rows( 'story_faq_items' ) ) :
							the_row();
							$sq = get_sub_field( 'question' );
							$sa = get_sub_field( 'answer' );
							if ( empty( $sq ) || empty( $sa ) ) continue;
						?>
							<div class="svs-q reveal">
								<button type="button">
									<?php echo esc_html( $sq ); ?>
									<span class="pm"></span>
								</button>
								<div class="ans">
									<p><?php echo wp_kses_post( $sa ); ?></p>
								</div>
							</div>
						<?php endwhile; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $cta_heading ) || ! empty( $cta_lead ) || have_rows( 'story_cta_buttons' ) ) : ?>
		<section class="svs-cta">
			<div class="wrap">
				<?php if ( ! empty( $cta_heading ) ) : ?>
					<h2 class="reveal"><?php echo wp_kses_post( $cta_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $cta_lead ) ) : ?>
					<p class="reveal d1"><?php echo esc_html( $cta_lead ); ?></p>
				<?php endif; ?>

				<?php if ( have_rows( 'story_cta_buttons' ) ) : ?>
					<div class="cta-row reveal d2">
						<?php
						while ( have_rows( 'story_cta_buttons' ) ) :
							the_row();
							$sc_link  = get_sub_field( 'link' );
							$sc_style = get_sub_field( 'style' );
							$sc_cls   = ! empty( $sc_style ) ? 'btn-' . sanitize_html_class( $sc_style ) : 'btn-light';

							if ( ! empty( $sc_link['url'] ) && ! empty( $sc_link['title'] ) ) :
								$sc_targ = ! empty( $sc_link['target'] ) ? ' target="' . esc_attr( $sc_link['target'] ) . '" rel="noopener"' : '';
						?>
								<a class="btn <?php echo esc_attr( $sc_cls ); ?>" href="<?php echo esc_url( $sc_link['url'] ); ?>"<?php echo $sc_targ; ?>>
									<?php echo esc_html( $sc_link['title'] ); ?>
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
