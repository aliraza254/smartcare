<?php
/**
 * Template Name: Warranty Page Template
 * Description: Template for the Smartvard Warranty terms and coverage tables page.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Fetch Hero Fields
$hero_eyebrow = function_exists( 'get_field' ) ? get_field( 'war_hero_eyebrow' ) : '';
$hero_heading = function_exists( 'get_field' ) ? get_field( 'war_hero_heading' ) : '';
$hero_lead    = function_exists( 'get_field' ) ? get_field( 'war_hero_lead' ) : '';
$hero_buttons = function_exists( 'have_rows' ) && have_rows( 'war_hero_buttons' );
$has_hero     = ! empty( $hero_eyebrow ) || ! empty( $hero_heading ) || ! empty( $hero_lead ) || $hero_buttons;

// Fetch Coverage Section Fields
$cov_eyebrow   = function_exists( 'get_field' ) ? get_field( 'war_cov_eyebrow' ) : '';
$cov_heading   = function_exists( 'get_field' ) ? get_field( 'war_cov_heading' ) : '';
$cov_sub       = function_exists( 'get_field' ) ? get_field( 'war_cov_sub' ) : '';
$ext_title     = function_exists( 'get_field' ) ? get_field( 'war_ext_title' ) : '';
$ext_sub       = function_exists( 'get_field' ) ? get_field( 'war_ext_subtitle' ) : '';
$has_ext_tiers = function_exists( 'have_rows' ) && have_rows( 'war_ext_tiers' );
$has_ext_card  = ! empty( $ext_title ) || $has_ext_tiers;
$cov_cards     = function_exists( 'have_rows' ) && have_rows( 'war_cov_cards' );
$cov_note      = function_exists( 'get_field' ) ? get_field( 'war_cov_note' ) : '';
$has_cov       = ! empty( $cov_eyebrow ) || ! empty( $cov_heading ) || ! empty( $cov_sub ) || $has_ext_card || $cov_cards || ! empty( $cov_note );

// Fetch Points Section Fields (What is not covered / Important)
$points_blocks     = function_exists( 'have_rows' ) && have_rows( 'war_points_blocks' );
$points_disclaimer = function_exists( 'get_field' ) ? get_field( 'war_points_disclaimer' ) : '';
$has_points        = $points_blocks || ! empty( $points_disclaimer );

// Fetch Final CTA Fields
$cta_heading = function_exists( 'get_field' ) ? get_field( 'war_cta_heading' ) : '';
$cta_sub     = function_exists( 'get_field' ) ? get_field( 'war_cta_sub' ) : '';
$cta_buttons = function_exists( 'have_rows' ) && have_rows( 'war_cta_buttons' );
$has_cta     = ! empty( $cta_heading ) || ! empty( $cta_sub ) || $cta_buttons;
?>

<main class="svw">

	<?php // 1. Hero Section ?>
	<?php if ( $has_hero ) : ?>
		<section class="svw-hero">
			<span class="svw-orb" style="top:-120px;left:-40px"></span>
			<span class="svw-orb" style="bottom:-130px;right:-40px"></span>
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
						while ( have_rows( 'war_hero_buttons' ) ) :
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

	<?php // 2. Coverage Tables Section ?>
	<?php if ( $has_cov ) : ?>
		<section class="svw-sec">
			<div class="wrap">
				<?php if ( ! empty( $cov_eyebrow ) || ! empty( $cov_heading ) || ! empty( $cov_sub ) ) : ?>
					<div class="svw-head reveal">
						<?php if ( ! empty( $cov_eyebrow ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( $cov_eyebrow ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $cov_heading ) ) : ?>
							<h2><?php echo esc_html( $cov_heading ); ?></h2>
						<?php endif; ?>

						<?php if ( ! empty( $cov_sub ) ) : ?>
							<p><?php echo esc_html( $cov_sub ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php // Extended Warranty Tiers Table ?>
				<?php if ( $has_ext_card ) : ?>
					<div class="svw-tables svw-tables-extended">
						<div class="svw-card svw-card-full reveal">
							<?php if ( ! empty( $ext_title ) || ! empty( $ext_sub ) ) : ?>
								<div class="ttl">
									<?php if ( ! empty( $ext_title ) ) : ?>
										<b><?php echo esc_html( $ext_title ); ?></b>
									<?php endif; ?>

									<?php if ( ! empty( $ext_sub ) ) : ?>
										<span><?php echo esc_html( $ext_sub ); ?></span>
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<?php if ( $has_ext_tiers ) : ?>
								<table>
									<tbody>
										<?php
										while ( have_rows( 'war_ext_tiers' ) ) :
											the_row();
											$tier_name   = get_sub_field( 'tier_name' );
											$parts_cov   = get_sub_field( 'parts_coverage' );
											$motor_cov   = get_sub_field( 'motor_coverage' );
											$motor_hi    = get_sub_field( 'motor_highlight' );
											$motor_class = $motor_hi ? ' class="yr5"' : '';
											?>
											<tr>
												<?php if ( ! empty( $tier_name ) ) : ?>
													<td><?php echo esc_html( $tier_name ); ?></td>
												<?php endif; ?>
												<?php if ( ! empty( $parts_cov ) ) : ?>
													<td><?php echo esc_html( $parts_cov ); ?></td>
												<?php endif; ?>
												<?php if ( ! empty( $motor_cov ) ) : ?>
													<td<?php echo $motor_class; ?>><?php echo esc_html( $motor_cov ); ?></td>
												<?php endif; ?>
											</tr>
										<?php endwhile; ?>
									</tbody>
								</table>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $cov_cards ) : ?>
					<div class="svw-tables">
						<?php
						while ( have_rows( 'war_cov_cards' ) ) :
							the_row();
							$card_title = get_sub_field( 'title' );
							$card_sub   = get_sub_field( 'subtitle' );
							$card_rows  = have_rows( 'rows' );
							?>
							<div class="svw-card reveal">
								<?php if ( ! empty( $card_title ) || ! empty( $card_sub ) ) : ?>
									<div class="ttl">
										<?php if ( ! empty( $card_title ) ) : ?>
											<b><?php echo esc_html( $card_title ); ?></b>
										<?php endif; ?>

										<?php if ( ! empty( $card_sub ) ) : ?>
											<span><?php echo esc_html( $card_sub ); ?></span>
										<?php endif; ?>
									</div>
								<?php endif; ?>

								<?php if ( $card_rows ) : ?>
									<table>
										<tbody>
											<?php
											while ( have_rows( 'rows' ) ) :
												the_row();
												$row_comp  = get_sub_field( 'component' );
												$row_dur   = get_sub_field( 'duration' );
												$row_class = get_sub_field( 'highlight_class' ); // 'yr5' or 'yr2'
												$td_class  = ! empty( $row_class ) ? sanitize_html_class( $row_class ) : 'yr2';
												?>
												<tr>
													<td><?php echo esc_html( $row_comp ); ?></td>
													<td class="<?php echo esc_attr( $td_class ); ?>"><?php echo esc_html( $row_dur ); ?></td>
												</tr>
												<?php
											endwhile;
											?>
										</tbody>
									</table>
								<?php endif; ?>
							</div>
							<?php
						endwhile;
						?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $cov_note ) ) : ?>
					<div class="svw-note reveal">
						<?php echo wp_kses_post( $cov_note ); ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php // 3. What is Not Covered & Important Points Section ?>
	<?php if ( $has_points ) : ?>
		<section class="svw-sec mist">
			<div class="wrap">
				<div class="svw-points reveal">
					<?php
					if ( $points_blocks ) :
						while ( have_rows( 'war_points_blocks' ) ) :
							the_row();
							$b_title = get_sub_field( 'title' );
							$b_items = have_rows( 'items' );

							if ( ! empty( $b_title ) ) :
								?>
								<h3><?php echo esc_html( $b_title ); ?></h3>
								<?php
							endif;

							if ( $b_items ) :
								?>
								<ul>
									<?php
									while ( have_rows( 'items' ) ) :
										the_row();
										$item_text = get_sub_field( 'text' );
										if ( ! empty( $item_text ) ) :
											?>
											<li><?php echo wp_kses_post( $item_text ); ?></li>
											<?php
										endif;
									endwhile;
									?>
								</ul>
								<?php
							endif;
						endwhile;
					endif;
					?>

					<?php if ( ! empty( $points_disclaimer ) ) : ?>
						<p style="font-size:13.5px;color:#777;margin-top:18px">
							<?php echo esc_html( $points_disclaimer ); ?>
						</p>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php // 4. Final CTA Section ?>
	<?php if ( $has_cta ) : ?>
		<section class="svw-cta">
			<div class="wrap">
				<?php if ( ! empty( $cta_heading ) ) : ?>
					<h2><?php echo wp_kses_post( $cta_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $cta_sub ) ) : ?>
					<p><?php echo esc_html( $cta_sub ); ?></p>
				<?php endif; ?>

				<?php if ( $cta_buttons ) : ?>
					<div class="cta-row">
						<?php
						while ( have_rows( 'war_cta_buttons' ) ) :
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
