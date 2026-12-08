<?php
/**
 * Template Name: Smartvard vs Other Brands Template
 * Description: Comparative analysis page with interactive engineering showcase, feature matrices, split spotlight rows, Google reviews, and CTA.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Fetch Hero Header Fields
$head_badge = function_exists( 'get_field' ) ? get_field( 'cmp_head_badge' ) : '';
$head_title = function_exists( 'get_field' ) ? get_field( 'cmp_head_title' ) : '';
$head_intro = function_exists( 'get_field' ) ? get_field( 'cmp_head_intro' ) : '';
$has_header = ! empty( $head_badge ) || ! empty( $head_title ) || ! empty( $head_intro );

// Fetch Comparison Table Fields
$table_caption = function_exists( 'get_field' ) ? get_field( 'cmp_table_caption' ) : '';
$table_th1     = function_exists( 'get_field' ) ? get_field( 'cmp_th_feature' ) : '';
$table_th2     = function_exists( 'get_field' ) ? get_field( 'cmp_th_traditional' ) : '';
$table_th3     = function_exists( 'get_field' ) ? get_field( 'cmp_th_oem' ) : '';
$table_th4     = function_exists( 'get_field' ) ? get_field( 'cmp_th_smartvard' ) : '';
$table_rows    = function_exists( 'have_rows' ) && have_rows( 'cmp_table_rows' );
$has_table     = $table_rows || ! empty( $table_caption );

// Fetch Detailed Cards Fields
$adv_cards = function_exists( 'have_rows' ) && have_rows( 'cmp_adv_cards' );

// Fetch Interactive Showcase Fields
$showcase_heading = function_exists( 'get_field' ) ? get_field( 'cmp_showcase_heading' ) : '';
$showcase_items   = function_exists( 'have_rows' ) && have_rows( 'cmp_showcase_items' );
$has_showcase     = ! empty( $showcase_heading ) || $showcase_items;

// Fetch Split Rows Fields
$split_rows = function_exists( 'have_rows' ) && have_rows( 'cmp_split_rows' );

// Fetch Google Reviews Fields
$rev_badge     = function_exists( 'get_field' ) ? get_field( 'cmp_reviews_badge' ) : '';
$rev_heading   = function_exists( 'get_field' ) ? get_field( 'cmp_reviews_heading' ) : '';
$rev_sub       = function_exists( 'get_field' ) ? get_field( 'cmp_reviews_sub' ) : '';
$rev_shortcode = function_exists( 'get_field' ) ? get_field( 'cmp_reviews_shortcode' ) : '';
$has_reviews   = ! empty( $rev_badge ) || ! empty( $rev_heading ) || ! empty( $rev_sub ) || ! empty( $rev_shortcode );

// Fetch Final CTA Fields
$cta_title    = function_exists( 'get_field' ) ? get_field( 'cmp_cta_title' ) : '';
$cta_desc     = function_exists( 'get_field' ) ? get_field( 'cmp_cta_desc' ) : '';
$cta_wa_btn   = function_exists( 'get_field' ) ? get_field( 'cmp_cta_wa_btn' ) : null;
$cta_sec_btn  = function_exists( 'get_field' ) ? get_field( 'cmp_cta_sec_btn' ) : null;
$has_final_cta = ! empty( $cta_title ) || ! empty( $cta_desc ) || ! empty( $cta_wa_btn ) || ! empty( $cta_sec_btn );
?>

<main class="svtech">
	<section class="svtech-sec">
		<div class="wrap">

			<?php // 1. Styled Liquid Glass Hero Header ?>
			<?php if ( $has_header ) : ?>
				<header class="svtech-head">
					<?php if ( ! empty( $head_badge ) ) : ?>
						<span class="svtech-head-badge"><?php echo esc_html( $head_badge ); ?></span>
					<?php endif; ?>

					<?php if ( ! empty( $head_title ) ) : ?>
						<h1><?php echo wp_kses_post( smartcare_ensure_aura_text( $head_title ) ); ?></h1>
					<?php endif; ?>

					<?php if ( ! empty( $head_intro ) ) : ?>
						<p><?php echo esc_html( $head_intro ); ?></p>
					<?php endif; ?>
				</header>
			<?php endif; ?>

			<?php // 2. SEO Feature Comparison Table Matrix ?>
			<?php if ( $has_table ) : ?>
				<section class="svtech-table-container" aria-label="<?php esc_attr_e( 'Feature Comparison Matrix', 'smartcare' ); ?>">
					<table class="svtech-table">
						<?php if ( ! empty( $table_caption ) ) : ?>
							<caption><?php echo esc_html( $table_caption ); ?></caption>
						<?php endif; ?>
						<thead>
							<tr>
								<th scope="col"><?php echo ! empty( $table_th1 ) ? esc_html( $table_th1 ) : esc_html__( 'Feature / Specification', 'smartcare' ); ?></th>
								<th scope="col"><?php echo ! empty( $table_th2 ) ? esc_html( $table_th2 ) : esc_html__( 'Traditional Manual Racks', 'smartcare' ); ?></th>
								<th scope="col"><?php echo ! empty( $table_th3 ) ? esc_html( $table_th3 ) : esc_html__( 'Standard OEM Competitor Racks', 'smartcare' ); ?></th>
								<th scope="col"><?php echo ! empty( $table_th4 ) ? esc_html( $table_th4 ) : esc_html__( 'Smartvard Automated System', 'smartcare' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php
							if ( $table_rows ) :
								while ( have_rows( 'cmp_table_rows' ) ) :
									the_row();
									$r_feat     = get_sub_field( 'feature' );
									$r_trad     = get_sub_field( 'traditional_val' );
									$r_oem      = get_sub_field( 'oem_val' );
									$r_smartvard = get_sub_field( 'smartvard_val' );
									?>
									<tr>
										<th scope="row"><?php echo esc_html( $r_feat ); ?></th>
										<td><?php echo esc_html( $r_trad ); ?></td>
										<td><?php echo esc_html( $r_oem ); ?></td>
										<td class="highlight"><?php echo esc_html( $r_smartvard ); ?></td>
									</tr>
									<?php
								endwhile;
							endif;
							?>
						</tbody>
					</table>
				</section>
			<?php endif; ?>

			<?php // 3. Detailed Comparison Cards Breakdown ?>
			<?php if ( $adv_cards ) : ?>
				<section class="svtech-grid" aria-label="<?php esc_attr_e( 'Smartvard Advantages Breakdown', 'smartcare' ); ?>">
					<?php
					while ( have_rows( 'cmp_adv_cards' ) ) :
						the_row();
						$c_title = get_sub_field( 'title' );
						$c_oem   = get_sub_field( 'competitor_text' );
						$c_sv    = get_sub_field( 'smartvard_text' );
						?>
						<article class="svtech-card reveal">
							<?php if ( ! empty( $c_title ) ) : ?>
								<h3><?php echo esc_html( $c_title ); ?></h3>
							<?php endif; ?>

							<?php if ( ! empty( $c_oem ) ) : ?>
								<p><strong><?php esc_html_e( 'The OEM Competitor Approach:', 'smartcare' ); ?></strong> <?php echo wp_kses_post( $c_oem ); ?></p>
							<?php endif; ?>

							<?php if ( ! empty( $c_sv ) ) : ?>
								<p><strong><?php esc_html_e( 'The Smartvard Advantage:', 'smartcare' ); ?></strong> <?php echo wp_kses_post( $c_sv ); ?></p>
							<?php endif; ?>
						</article>
						<?php
					endwhile;
					?>
				</section>
			<?php endif; ?>

			<?php // 4. Interactive Vertical Showcase Section ?>
			<?php if ( $has_showcase ) : ?>
				<?php
				// Export showcase items as JSON payload for JS engine
				$showcase_data = array();
				if ( $showcase_items ) {
					$idx = 1;
					while ( have_rows( 'cmp_showcase_items' ) ) {
						the_row();
						$s_num   = get_sub_field( 'num_id' );
						$s_title = get_sub_field( 'title' );
						$s_desc  = get_sub_field( 'description' );
						$s_type  = get_sub_field( 'media_type' ); // 'video' or 'image'
						$s_src   = get_sub_field( 'src_url' );
						$s_post  = get_sub_field( 'poster_url' );

						$showcase_data[] = array(
							'id'          => ! empty( $s_num ) ? $s_num : sprintf( '%02d', $idx ),
							'title'       => $s_title,
							'description' => $s_desc,
							'type'        => ! empty( $s_type ) ? $s_type : 'video',
							'src'         => $s_src,
							'poster'      => $s_post,
						);
						$idx++;
					}
				}
				?>
				<section class="svtech-interactive-grid" aria-label="<?php esc_attr_e( 'Smartvard Technology Showcase', 'smartcare' ); ?>">
					<div class="svtech-content-col">
						<?php if ( ! empty( $showcase_heading ) ) : ?>
							<h2 style="font-size: 20px; margin-bottom: 20px; color: #33c4ff;"><?php echo esc_html( $showcase_heading ); ?></h2>
						<?php endif; ?>
						<div class="svtech-tabs-list" id="svtechTabsList">
							<!-- Dynamically populated via JS -->
						</div>
					</div>

					<div class="svtech-gallery-col">
						<div class="svtech-gallery-wrapper" id="svtechGalleryWrapper">
							<div id="svtechSlidesContainer">
								<!-- Dynamically rendered via JS -->
							</div>
						</div>
					</div>
				</section>

				<?php if ( ! empty( $showcase_data ) ) : ?>
					<script>
						window.svtechServicesData = <?php echo wp_json_encode( $showcase_data ); ?>;
					</script>
				<?php endif; ?>
			<?php endif; ?>

			<?php // 5. Feature Spotlight Split Rows ?>
			<?php if ( $split_rows ) : ?>
				<?php
				while ( have_rows( 'cmp_split_rows' ) ) :
					the_row();
					$sp_badge = get_sub_field( 'badge' );
					$sp_title = get_sub_field( 'title' );
					$sp_desc  = get_sub_field( 'description' );
					$sp_type  = get_sub_field( 'media_type' ); // 'image' or 'video'
					$sp_img   = get_sub_field( 'image' );
					$sp_vid   = get_sub_field( 'video_url' );
					$sp_flip  = get_sub_field( 'flip_layout' ); // true / false
					$flip_cls = $sp_flip ? ' svtech-flip' : '';
					?>
					<section class="svtech-sec" aria-label="<?php esc_attr_e( 'Smartvard Feature Spotlight', 'smartcare' ); ?>">
						<div class="svtech-split-row<?php echo esc_attr( $flip_cls ); ?>">
							<div class="svtech-split-media">
								<div class="svtech-split-glass-frame reveal">
									<?php if ( 'video' === $sp_type && ! empty( $sp_vid ) ) : ?>
										<video data-smartcare-video="ambient" data-src="<?php echo esc_url( $sp_vid ); ?>" muted loop playsinline webkit-playsinline disablepictureinpicture preload="none"></video>
										<div class="svp-video-loader is-loading" role="status" aria-live="polite" aria-hidden="false">
											<div class="svp-video-loader__shimmer" aria-hidden="true"></div>
											<div class="svp-video-loader__pill">
												<span class="svp-video-loader__spinner" aria-hidden="true"></span>
												<span class="svp-video-loader__text"><?php esc_html_e( 'Loading video…', 'smartcare' ); ?></span>
											</div>
										</div>
									<?php elseif ( is_array( $sp_img ) && ! empty( $sp_img['url'] ) ) : ?>
										<img src="<?php echo esc_url( $sp_img['url'] ); ?>" alt="<?php echo esc_attr( ! empty( $sp_img['alt'] ) ? $sp_img['alt'] : $sp_title ); ?>" loading="lazy">
									<?php elseif ( is_string( $sp_img ) && ! empty( $sp_img ) ) : ?>
										<img src="<?php echo esc_url( $sp_img ); ?>" alt="<?php echo esc_attr( $sp_title ); ?>" loading="lazy">
									<?php endif; ?>
								</div>
							</div>
							<div class="svtech-split-content reveal">
								<?php if ( ! empty( $sp_badge ) ) : ?>
									<span class="svtech-badge"><?php echo esc_html( $sp_badge ); ?></span>
								<?php endif; ?>

								<?php if ( ! empty( $sp_title ) ) : ?>
									<h2><?php echo esc_html( $sp_title ); ?></h2>
								<?php endif; ?>

								<?php if ( ! empty( $sp_desc ) ) : ?>
									<p><?php echo wp_kses_post( $sp_desc ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					</section>
					<?php
				endwhile;
				?>
			<?php endif; ?>

		</div>
	</section>

	<?php // 6. Smartvard vs Other Premium Brands (Flagship Glass Table) ?>
	<?php
	$pb_title       = function_exists( 'get_field' ) ? get_field( 'cmp_pb_title' ) : '';
	$pb_sub         = function_exists( 'get_field' ) ? get_field( 'cmp_pb_subtitle' ) : '';
	$pb_th_feature  = function_exists( 'get_field' ) ? get_field( 'cmp_pb_th_feature' ) : '';
	$pb_th_col1     = function_exists( 'get_field' ) ? get_field( 'cmp_pb_th_col1' ) : '';
	$pb_th_col2     = function_exists( 'get_field' ) ? get_field( 'cmp_pb_th_col2' ) : '';
	$pb_th_col2_bdg = function_exists( 'get_field' ) ? get_field( 'cmp_pb_th_col2_badge' ) : '';
	$pb_th_col3     = function_exists( 'get_field' ) ? get_field( 'cmp_pb_th_col3' ) : '';
	$has_pb_rows    = function_exists( 'have_rows' ) && have_rows( 'cmp_pb_rows' );
	$has_pb_section = ! empty( $pb_title ) || $has_pb_rows;
	?>
	<?php if ( $has_pb_section ) : ?>
		<section class="svtech-sec svtech-premium-brands-sec" aria-label="<?php echo esc_attr( ! empty( $pb_title ) ? $pb_title : __( 'Smartvard vs Other Premium Brands', 'smartcare' ) ); ?>">
			<div class="wrap">
				<div class="smartcare-glass-container reveal">
					<?php if ( ! empty( $pb_title ) || ! empty( $pb_sub ) ) : ?>
						<div class="smartcare-glass-header">
							<?php if ( ! empty( $pb_title ) ) : ?>
								<h3 class="smartcare-title"><?php echo esc_html( $pb_title ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $pb_sub ) ) : ?>
								<p class="smartcare-subtitle"><?php echo esc_html( $pb_sub ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( $has_pb_rows ) : ?>
						<div class="smartcare-table-scroll">
							<table class="smartcare-compare-table">
								<thead>
									<tr>
										<th><?php echo esc_html( $pb_th_feature ); ?></th>
										<th><?php echo esc_html( $pb_th_col1 ); ?></th>
										<th class="featured-header">
											<?php if ( ! empty( $pb_th_col2_bdg ) ) : ?>
												<span class="value-badge"><?php echo esc_html( $pb_th_col2_bdg ); ?></span>
											<?php endif; ?>
											<?php echo esc_html( $pb_th_col2 ); ?>
										</th>
										<th><?php echo esc_html( $pb_th_col3 ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php
									while ( have_rows( 'cmp_pb_rows' ) ) :
										the_row();
										$row_feat = get_sub_field( 'feature' );
										$c1_val   = get_sub_field( 'col1_val' );
										$c1_sub   = get_sub_field( 'col1_sub' );
										$c1_style = get_sub_field( 'col1_style' );
										$c2_val   = get_sub_field( 'col2_val' );
										$c2_sub   = get_sub_field( 'col2_sub' );
										$c2_style = get_sub_field( 'col2_style' );
										$c3_val   = get_sub_field( 'col3_val' );
										$c3_sub   = get_sub_field( 'col3_sub' );
										$c3_style = get_sub_field( 'col3_style' );

										$render_pb_cell = function( $val, $sub, $style ) {
											if ( empty( $val ) && empty( $sub ) ) {
												return '<td></td>';
											}
											$class = '';
											$inner = esc_html( $val );
											if ( 'advantage' === $style ) {
												$inner = '<span class="badge-advantage">' . esc_html( $val ) . '</span>';
											} elseif ( 'subpar' === $style ) {
												$inner = '<span class="badge-subpar">' . esc_html( $val ) . '</span>';
											} elseif ( 'yes' === $style ) {
												$inner = '<span class="badge-yes">' . esc_html( $val ) . '</span>';
											} elseif ( 'price' === $style ) {
												$class = ' class="price-highlight"';
											} elseif ( 'price_higher' === $style ) {
												$class = ' class="price-highlight price-higher"';
											}

											$sub_html = ! empty( $sub ) ? ' <span class="subtext">' . esc_html( $sub ) . '</span>' : '';
											return '<td' . $class . '>' . $inner . $sub_html . '</td>';
										};
										?>
										<tr>
											<td><?php echo esc_html( $row_feat ); ?></td>
											<?php echo $render_pb_cell( $c1_val, $c1_sub, $c1_style ); ?>
											<?php echo $render_pb_cell( $c2_val, $c2_sub, $c2_style ); ?>
											<?php echo $render_pb_cell( $c3_val, $c3_sub, $c3_style ); ?>
										</tr>
									<?php endwhile; ?>
								</tbody>
							</table>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php // 7. Google Reviews Shortcode Section ?>
	<?php if ( $has_reviews ) : ?>
		<section class="svtech-sec svtech-reviews-sec" aria-label="<?php esc_attr_e( 'Customer Reviews', 'smartcare' ); ?>">
			<div class="wrap">
				<div class="svtech-reviews-glass-card reveal">
					<?php if ( ! empty( $rev_badge ) || ! empty( $rev_heading ) || ! empty( $rev_sub ) ) : ?>
						<header class="svtech-shead">
							<?php if ( ! empty( $rev_badge ) ) : ?>
								<span class="svtech-badge"><?php echo esc_html( $rev_badge ); ?></span>
							<?php endif; ?>

							<?php if ( ! empty( $rev_heading ) ) : ?>
								<h2><?php echo esc_html( $rev_heading ); ?></h2>
							<?php endif; ?>

							<?php if ( ! empty( $rev_sub ) ) : ?>
								<p class="svtech-reviews-sub"><?php echo esc_html( $rev_sub ); ?></p>
							<?php endif; ?>
						</header>
					<?php endif; ?>

					<?php if ( ! empty( $rev_shortcode ) ) : ?>
						<div id="svp-google-reviews" class="svp-reviews svtech-reviews-widget-wrapper">
							<?php echo do_shortcode( $rev_shortcode ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php // 8. Final CTA Section ?>
	<?php if ( $has_final_cta ) : ?>
		<section class="svc-cta-sec">
			<div class="wrap">
				<div class="svc-cta-card">
					<?php if ( ! empty( $cta_title ) ) : ?>
						<h2 class="svc-cta-title reveal">
							<?php echo wp_kses_post( $cta_title ); ?>
						</h2>
					<?php endif; ?>

					<?php if ( ! empty( $cta_desc ) ) : ?>
						<p class="svc-cta-desc reveal d1">
							<?php echo esc_html( $cta_desc ); ?>
						</p>
					<?php endif; ?>

					<?php if ( ! empty( $cta_wa_btn ) || ! empty( $cta_sec_btn ) ) : ?>
						<div class="svc-cta-buttons reveal d2">
							<?php if ( is_array( $cta_wa_btn ) && ! empty( $cta_wa_btn['url'] ) && ! empty( $cta_wa_btn['title'] ) ) :
								$wa_target = ! empty( $cta_wa_btn['target'] ) ? ' target="' . esc_attr( $cta_wa_btn['target'] ) . '" rel="noopener"' : '';
								?>
								<a class="svc-btn svc-btn-wa" href="<?php echo esc_url( $cta_wa_btn['url'] ); ?>"<?php echo $wa_target; ?>>
									<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" style="margin-right:8px;"><path d="M12.031 2c-5.514 0-9.999 4.486-9.999 10.002 0 1.763.46 3.483 1.332 5.002l-1.364 4.996 5.118-1.341c1.474.807 3.14 1.233 4.913 1.233 5.515 0 10-4.486 10-10.002 0-5.516-4.485-10.002-10-10.002zm5.799 14.156c-.244.688-1.228 1.31-1.699 1.353-.47.043-1.077.202-3.648-.865-3.085-1.28-5.071-4.435-5.226-4.64-.155-.205-1.248-1.66-1.248-3.167 0-1.507.785-2.248 1.064-2.553.279-.305.611-.381.815-.381.204 0 .408.003.587.011.191.008.445-.072.697.533.26.626.887 2.164.964 2.321.077.157.129.34.026.545-.103.204-.155.331-.309.512-.154.181-.324.404-.463.542-.154.154-.315.322-.135.63.18.308.799 1.319 1.714 2.134 1.177 1.049 2.17 1.374 2.478 1.528.309.154.49.129.67-.077.18-.206.772-.9.977-1.208.205-.308.411-.257.688-.154.277.103 1.761.83 2.067.983.307.154.512.231.587.359.075.128.075.74-.169 1.428z"/></svg>
									<?php echo esc_html( $cta_wa_btn['title'] ); ?>
								</a>
							<?php endif; ?>

							<?php if ( is_array( $cta_sec_btn ) && ! empty( $cta_sec_btn['url'] ) && ! empty( $cta_sec_btn['title'] ) ) :
								$sec_target = ! empty( $cta_sec_btn['target'] ) ? ' target="' . esc_attr( $cta_sec_btn['target'] ) . '" rel="noopener"' : '';
								?>
								<a class="svc-btn svc-btn-glass" href="<?php echo esc_url( $cta_sec_btn['url'] ); ?>"<?php echo $sec_target; ?>>
									<?php echo esc_html( $cta_sec_btn['title'] ); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

</main>

<?php
get_footer();
