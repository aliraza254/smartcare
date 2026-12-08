<?php
/**
 * Template Name: Our Technology Template
 * Description: Smartvard engineering, motor specs, heating, IonHalo & DustHalo, video feature demonstrations, and FAQs.
 *
 * @package Smartcare
 */

get_header();

// Hero Fields
$hero_eyebrow = get_field( 'tech_hero_eyebrow' );
$hero_heading = get_field( 'tech_hero_heading' );
$hero_lead    = get_field( 'tech_hero_lead' );

// Tech Grid Fields
$grid_eyebrow = get_field( 'tech_grid_eyebrow' );
$grid_heading = get_field( 'tech_grid_heading' );

// Smart & Energy 2-Block Fields
$app_kicker    = get_field( 'tech_app_kicker' );
$app_heading   = get_field( 'tech_app_heading' );
$app_desc      = get_field( 'tech_app_desc' );
$energy_kicker = get_field( 'tech_energy_kicker' );
$energy_heading= get_field( 'tech_energy_heading' );
$energy_desc   = get_field( 'tech_energy_desc' );

// FAQs
$faq_eyebrow = get_field( 'tech_faq_eyebrow' );
$faq_heading = get_field( 'tech_faq_heading' );

// Bottom CTA
$cta_heading = get_field( 'tech_cta_heading' );
$cta_lead    = get_field( 'tech_cta_lead' );
?>

<main class="svtech">
	<?php if ( ! empty( $hero_eyebrow ) || ! empty( $hero_heading ) || ! empty( $hero_lead ) || have_rows( 'tech_hero_buttons' ) ) : ?>
		<section class="svtech-hero">
			<span class="svtech-orb" style="top:-120px;left:-50px"></span>
			<span class="svtech-orb" style="bottom:-140px;right:-50px"></span>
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

				<?php if ( have_rows( 'tech_hero_buttons' ) ) : ?>
					<div class="cta-row">
						<?php
						while ( have_rows( 'tech_hero_buttons' ) ) :
							the_row();
							$th_link  = get_sub_field( 'link' );
							$th_style = get_sub_field( 'style' );
							$th_cls   = ! empty( $th_style ) ? 'btn-' . sanitize_html_class( $th_style ) : 'btn-light';

							if ( ! empty( $th_link['url'] ) && ! empty( $th_link['title'] ) ) :
								$th_targ = ! empty( $th_link['target'] ) ? ' target="' . esc_attr( $th_link['target'] ) . '" rel="noopener"' : '';
						?>
								<a class="btn <?php echo esc_attr( $th_cls ); ?>" href="<?php echo esc_url( $th_link['url'] ); ?>"<?php echo $th_targ; ?>>
									<?php echo esc_html( $th_link['title'] ); ?>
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

	<?php if ( have_rows( 'tech_pillars' ) ) : ?>
		<section class="svtech-sec dark" style="padding:50px 0">
			<div class="wrap">
				<div class="svtech-pillars reveal">
					<?php
					while ( have_rows( 'tech_pillars' ) ) :
						the_row();
						$p_title = get_sub_field( 'title' );
						$p_sub   = get_sub_field( 'subtitle' );
						if ( empty( $p_title ) ) continue;
					?>
						<div class="svtech-pill">
							<b><?php echo esc_html( $p_title ); ?></b>
							<?php if ( ! empty( $p_sub ) ) : ?>
								<span><?php echo esc_html( $p_sub ); ?></span>
							<?php endif; ?>
						</div>
					<?php endwhile; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( have_rows( 'tech_grid_cards' ) || ! empty( $grid_heading ) ) : ?>
		<section class="svtech-sec">
			<div class="wrap">
				<?php if ( ! empty( $grid_eyebrow ) || ! empty( $grid_heading ) ) : ?>
					<div class="svtech-head reveal">
						<?php if ( ! empty( $grid_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $grid_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $grid_heading ) ) : ?>
							<h2><?php echo wp_kses_post( $grid_heading ); ?></h2>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( have_rows( 'tech_grid_cards' ) ) : ?>
					<div class="svtech-grid">
						<?php
						$g_idx = 0;
						while ( have_rows( 'tech_grid_cards' ) ) :
							the_row();
							$c_title  = get_sub_field( 'title' );
							$c_desc   = get_sub_field( 'description' );
							$c_icon   = get_sub_field( 'icon_type' );
							$is_new   = get_sub_field( 'is_new' );

							$c_del = '';
							if ( $g_idx % 3 === 1 ) $c_del = ' d1';
							elseif ( $g_idx % 3 === 2 ) $c_del = ' d2';
						?>
							<div class="svtech-card reveal<?php echo esc_attr( $c_del ); ?>">
								<div class="svtech-ico">
									<?php if ( $c_icon === 'cable' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18M12 3v18"/><circle cx="12" cy="12" r="9"/></svg>
									<?php elseif ( $c_icon === 'heat' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2s5 4 5 9a5 5 0 0 1-10 0c0-5 5-9 5-9z"/></svg>
									<?php elseif ( $c_icon === 'wind' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 8h13a3 3 0 1 0-3-3M3 12h17a3 3 0 1 1-3 3M3 16h11a3 3 0 1 1-3 3"/></svg>
									<?php elseif ( $c_icon === 'ion' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 3v18M3 12h18"/></svg>
									<?php elseif ( $c_icon === 'shield' || $c_icon === 'dust' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7z"/><path d="M9 9h6"/></svg>
									<?php elseif ( $c_icon === 'stop' || $c_icon === 'safety' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
									<?php elseif ( $c_icon === 'light' ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/></svg>
									<?php else : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/></svg>
									<?php endif; ?>
								</div>

								<?php if ( ! empty( $c_title ) ) : ?>
									<h3>
										<?php echo esc_html( $c_title ); ?>
										<?php if ( ! empty( $is_new ) ) : ?>
											<span class="tag"><?php esc_html_e( 'NEW', 'smartcare' ); ?></span>
										<?php endif; ?>
									</h3>
								<?php endif; ?>

								<?php if ( ! empty( $c_desc ) ) : ?>
									<p><?php echo esc_html( $c_desc ); ?></p>
								<?php endif; ?>
							</div>
						<?php
							$g_idx++;
						endwhile;
						?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
	// Video Feature Showcase Sections
	if ( have_rows( 'tech_features' ) ) :
		$feat_count = 0;
		while ( have_rows( 'tech_features' ) ) :
			the_row();
			$f_video  = get_sub_field( 'video_url' );
			$f_poster = get_sub_field( 'poster_image' );
			$f_chip   = get_sub_field( 'chip_label' );
			$f_eyeb   = get_sub_field( 'eyebrow' );
			$f_head   = get_sub_field( 'heading' );
			$f_desc   = get_sub_field( 'description' );
			$f_btn    = get_sub_field( 'button' );
			$f_rev    = get_sub_field( 'layout_reversed' );

			if ( empty( $f_video ) && empty( $f_head ) ) continue;

			// Alternating mist vs white backgrounds
			$sec_cls = ( $feat_count % 2 === 0 ) ? ' mist' : '';
			// Layout reverse class
			$feat_cls = ! empty( $f_rev ) ? ' rev' : '';
	?>
		<section class="svtech-sec<?php echo esc_attr( $sec_cls ); ?>">
			<div class="wrap">
				<div class="svtech-feat<?php echo esc_attr( $feat_cls ); ?>">
					<?php if ( ! empty( $f_video ) ) : ?>
						<div class="media reveal">
							<?php if ( ! empty( $f_chip ) ) : ?>
								<span class="chip"><?php echo esc_html( $f_chip ); ?></span>
							<?php endif; ?>

							<video data-smartcare-video="ambient" muted loop playsinline webkit-playsinline disablepictureinpicture preload="none"<?php if ( ! empty( $f_poster['url'] ) ) : ?> poster="<?php echo esc_url( $f_poster['url'] ); ?>"<?php endif; ?>>
								<source data-src="<?php echo esc_url( $f_video ); ?>" type="video/mp4">
							</video>
							<div class="svp-video-loader is-loading" role="status" aria-live="polite" aria-hidden="false">
								<div class="svp-video-loader__shimmer" aria-hidden="true"></div>
								<div class="svp-video-loader__pill">
									<span class="svp-video-loader__spinner" aria-hidden="true"></span>
									<span class="svp-video-loader__text"><?php esc_html_e( 'Loading video…', 'smartcare' ); ?></span>
								</div>
							</div>
						</div>
					<?php endif; ?>

					<div class="txt reveal d1">
						<?php if ( ! empty( $f_eyeb ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $f_eyeb ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $f_head ) ) : ?>
							<h2><?php echo wp_kses_post( $f_head ); ?></h2>
						<?php endif; ?>

						<?php if ( ! empty( $f_desc ) ) : ?>
							<p><?php echo esc_html( $f_desc ); ?></p>
						<?php endif; ?>

						<?php if ( have_rows( 'bullet_points' ) ) : ?>
							<ul>
								<?php
								while ( have_rows( 'bullet_points' ) ) :
									the_row();
									$bp = get_sub_field( 'text' );
									if ( empty( $bp ) ) continue;
								?>
									<li><?php echo esc_html( $bp ); ?></li>
								<?php endwhile; ?>
							</ul>
						<?php endif; ?>

						<?php if ( ! empty( $f_btn['url'] ) && ! empty( $f_btn['title'] ) ) :
							$fb_targ = ! empty( $f_btn['target'] ) ? ' target="' . esc_attr( $f_btn['target'] ) . '" rel="noopener"' : '';
						?>
							<a class="btn btn-outline" href="<?php echo esc_url( $f_btn['url'] ); ?>"<?php echo $fb_targ; ?>>
								<?php echo esc_html( $f_btn['title'] ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
	<?php
			$feat_count++;
		endwhile;
	endif;
	?>

	<?php if ( ! empty( $app_heading ) || ! empty( $energy_heading ) ) : ?>
		<section class="svtech-sec dark">
			<div class="wrap">
				<div class="svtech-head reveal">
					<span class="eyebrow" style="color:#9aa0a6"><?php esc_html_e( 'Smart & sustainable', 'smartcare' ); ?></span>
					<h2 style="color:#fff"><?php esc_html_e( 'Control in your pocket, kinder on power', 'smartcare' ); ?></h2>
				</div>
				<div class="svtech-two">
					<?php if ( ! empty( $app_heading ) || ! empty( $app_desc ) ) : ?>
						<div class="svtech-block reveal">
							<?php if ( ! empty( $app_kicker ) ) : ?>
								<div class="k"><?php echo esc_html( $app_kicker ); ?></div>
							<?php endif; ?>

							<?php if ( ! empty( $app_heading ) ) : ?>
								<h3><?php echo esc_html( $app_heading ); ?></h3>
							<?php endif; ?>

							<?php if ( ! empty( $app_desc ) ) : ?>
								<p><?php echo esc_html( $app_desc ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $energy_heading ) || ! empty( $energy_desc ) ) : ?>
						<div class="svtech-block reveal d1">
							<?php if ( ! empty( $energy_kicker ) ) : ?>
								<div class="k"><?php echo esc_html( $energy_kicker ); ?></div>
							<?php endif; ?>

							<?php if ( ! empty( $energy_heading ) ) : ?>
								<h3><?php echo esc_html( $energy_heading ); ?></h3>
							<?php endif; ?>

							<?php if ( ! empty( $energy_desc ) ) : ?>
								<p><?php echo esc_html( $energy_desc ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( have_rows( 'tech_faq_items' ) || ! empty( $faq_heading ) ) : ?>
		<section class="svtech-sec mist">
			<div class="wrap">
				<?php if ( ! empty( $faq_eyebrow ) || ! empty( $faq_heading ) ) : ?>
					<div class="svtech-head reveal">
						<?php if ( ! empty( $faq_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $faq_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $faq_heading ) ) : ?>
							<h2><?php echo wp_kses_post( $faq_heading ); ?></h2>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( have_rows( 'tech_faq_items' ) ) : ?>
					<div class="svtech-faq">
						<?php
						while ( have_rows( 'tech_faq_items' ) ) :
							the_row();
							$tq = get_sub_field( 'question' );
							$ta = get_sub_field( 'answer' );
							if ( empty( $tq ) || empty( $ta ) ) continue;
						?>
							<div class="svtech-q reveal">
								<button type="button">
									<?php echo esc_html( $tq ); ?>
									<span class="pm"></span>
								</button>
								<div class="ans">
									<p><?php echo wp_kses_post( $ta ); ?></p>
								</div>
							</div>
						<?php endwhile; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $cta_heading ) || ! empty( $cta_lead ) || have_rows( 'tech_cta_buttons' ) ) : ?>
		<section class="svtech-cta">
			<div class="wrap">
				<?php if ( ! empty( $cta_heading ) ) : ?>
					<h2 class="reveal"><?php echo wp_kses_post( $cta_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $cta_lead ) ) : ?>
					<p class="reveal"><?php echo esc_html( $cta_lead ); ?></p>
				<?php endif; ?>

				<?php if ( have_rows( 'tech_cta_buttons' ) ) : ?>
					<div class="cta-row reveal">
						<?php
						while ( have_rows( 'tech_cta_buttons' ) ) :
							the_row();
							$tc_link  = get_sub_field( 'link' );
							$tc_style = get_sub_field( 'style' );
							$tc_cls   = ! empty( $tc_style ) ? 'btn-' . sanitize_html_class( $tc_style ) : 'btn-light';

							if ( ! empty( $tc_link['url'] ) && ! empty( $tc_link['title'] ) ) :
								$tc_targ = ! empty( $tc_link['target'] ) ? ' target="' . esc_attr( $tc_link['target'] ) . '" rel="noopener"' : '';
						?>
								<a class="btn <?php echo esc_attr( $tc_cls ); ?>" href="<?php echo esc_url( $tc_link['url'] ); ?>"<?php echo $tc_targ; ?>>
									<?php echo esc_html( $tc_link['title'] ); ?>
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
