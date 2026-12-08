<?php
/**
 * Template Name: Home Page
 *
 * Front Page template for Smartcare, matching html/home.html
 * Zero-fallback: every section and element only renders when populated.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Helper function for ACF button styles
function smartcare_get_btn_class( $style ) {
	switch ( $style ) {
		case 'light_aura':
		case 'light':
			return 'btn btn-light';
		case 'glass_aura':
			return 'btn btn-glass';
		case 'blue':
			return 'btn btn-blue';
		case 'outline':
			return 'btn btn-outline';
		case 'ghost':
		default:
			return 'btn btn-ghost';
	}
}
?>

<main class="svp">

	<?php
	/* ==========================================================================
	   1. 3D TILTED CYLINDRICAL GRID HERO SECTION (.svp-hero-tilted)
	   Strict Zero-Fallback: nothing renders if empty in WP Admin.
	   ========================================================================== */
	$hero_brand      = function_exists( 'get_field' ) ? get_field( 'hero_brandline' ) : '';
	$hero_heading    = function_exists( 'get_field' ) ? get_field( 'hero_heading' ) : '';
	$hero_highlight  = function_exists( 'get_field' ) ? get_field( 'hero_heading_highlight' ) : '';
	$hero_style      = function_exists( 'get_field' ) ? get_field( 'hero_heading_style' ) : '';
	$hero_tagline    = function_exists( 'get_field' ) ? get_field( 'hero_tagline' ) : '';
	$hero_lead       = function_exists( 'get_field' ) ? get_field( 'hero_lead' ) : '';
	$hero_bottom_txt = function_exists( 'get_field' ) ? get_field( 'hero_bottom_text' ) : '';
	$hero_note       = function_exists( 'get_field' ) ? get_field( 'hero_scroll_note' ) : '';
	$reel_speed      = function_exists( 'get_field' ) ? get_field( 'hero_reel_speed' ) : '';
	$reel_curve      = function_exists( 'get_field' ) ? get_field( 'hero_reel_curve' ) : '';
	$reel_height     = function_exists( 'get_field' ) ? get_field( 'hero_reel_tile_height' ) : '';
	$has_reel_items  = function_exists( 'have_rows' ) && have_rows( 'hero_reel_items' );
	$has_hero_cta    = function_exists( 'have_rows' ) && have_rows( 'hero_cta_buttons' );

	$has_hero_heading = ! empty( $hero_heading ) || ! empty( $hero_highlight );
	$has_hero_top     = ! empty( $hero_brand ) || $has_hero_heading || ! empty( $hero_tagline ) || ! empty( $hero_lead );

	// Process reel items strictly
	$reel_data = array();
	if ( $has_reel_items ) {
		while ( have_rows( 'hero_reel_items' ) ) {
			the_row();
			$img = get_sub_field( 'image' );
			$img_url = is_array( $img ) ? ( $img['url'] ?? '' ) : ( is_numeric( $img ) ? wp_get_attachment_url( $img ) : (string) $img );
			if ( empty( $img_url ) ) {
				continue;
			}
			$raw_item_link = get_sub_field( 'link' );
			$item_link_url = '';
			if ( is_array( $raw_item_link ) && ! empty( $raw_item_link['url'] ) ) {
				$item_link_url = (string) $raw_item_link['url'];
			} elseif ( is_string( $raw_item_link ) && ! empty( $raw_item_link ) ) {
				$item_link_url = trim( $raw_item_link );
			}

			$reel_data[] = array(
				'src'   => $img_url,
				'title' => get_sub_field( 'title' ) ? (string) get_sub_field( 'title' ) : '',
				'badge' => get_sub_field( 'badge' ) ? (string) get_sub_field( 'badge' ) : '',
				'link'  => $item_link_url,
				'alt'   => is_array( $img ) && ! empty( $img['alt'] ) ? $img['alt'] : ( get_sub_field( 'title' ) ? (string) get_sub_field( 'title' ) : '' ),
			);
		}
	}
	$has_reel = ! empty( $reel_data );

	// Process CTA buttons strictly
	$cta_buttons = array();
	if ( $has_hero_cta ) {
		while ( have_rows( 'hero_cta_buttons' ) ) {
			the_row();
			$btn_link  = get_sub_field( 'link' );
			$btn_style = get_sub_field( 'style' );
			if ( empty( $btn_link ) ) {
				continue;
			}
			$b_url    = is_array( $btn_link ) ? ( $btn_link['url'] ?? '' ) : (string) $btn_link;
			$b_title  = is_array( $btn_link ) ? ( $btn_link['title'] ?? '' ) : '';
			$b_target = is_array( $btn_link ) ? ( $btn_link['target'] ?? '' ) : '';
			if ( empty( $b_url ) || empty( $b_title ) ) {
				continue;
			}
			$cta_buttons[] = array(
				'url'    => $b_url,
				'title'  => $b_title,
				'target' => $b_target,
				'style'  => $btn_style ? (string) $btn_style : 'light',
			);
		}
	}
	$has_valid_cta   = ! empty( $cta_buttons );
	$has_hero_bottom = ! empty( $hero_bottom_txt ) || $has_valid_cta || ! empty( $hero_note );

	// Render section ONLY if at least one hero component has content entered by admin
	if ( $has_hero_top || $has_reel || $has_hero_bottom ) :
	?>
	<section class="svp-hero-tilted" id="svpHeroSection">
		<div class="grad-radial"></div>

		<?php if ( $has_hero_top ) : ?>
		<div class="hero-top">
			<?php if ( ! empty( $hero_brand ) ) : ?>
				<span class="brandline">
					<span><?php echo esc_html( $hero_brand ); ?></span>
				</span>
			<?php endif; ?>

			<?php if ( $has_hero_heading ) : ?>
				<h1>
					<?php if ( ! empty( $hero_heading ) ) : ?>
						<?php echo esc_html( $hero_heading ); ?>
					<?php endif; ?>
					<?php if ( ! empty( $hero_highlight ) ) : ?>
						<?php
						$hl_cls = 'aura-text';
						if ( 'gradient' === $hero_style ) {
							$hl_cls = 'tgh-title-gradient';
						} elseif ( 'blue' === $hero_style ) {
							$hl_cls = 'tgh-title-blue';
						} elseif ( 'plain' === $hero_style ) {
							$hl_cls = 'tgh-title-plain';
						}
						?>
						<?php if ( ! empty( $hero_heading ) ) : ?><br><?php endif; ?>
						<span class="<?php echo esc_attr( $hl_cls ); ?>"><?php echo esc_html( $hero_highlight ); ?></span>
					<?php endif; ?>
				</h1>
			<?php endif; ?>

			<?php if ( ! empty( $hero_tagline ) ) : ?>
				<div class="tag"><?php echo esc_html( $hero_tagline ); ?></div>
			<?php endif; ?>

			<?php if ( ! empty( $hero_lead ) ) : ?>
				<p class="lead"><?php echo nl2br( esc_html( $hero_lead ) ); ?></p>
			<?php endif; ?>
		</div>
		<?php endif; ?>

		<?php if ( $has_reel ) : ?>
			<div class="sv-tilted-reel-wrapper" id="svTiltedReel"
				data-speed="<?php echo esc_attr( ! empty( $reel_speed ) ? floatval( $reel_speed ) : 4.5 ); ?>"
				data-curve="<?php echo esc_attr( ! empty( $reel_curve ) ? floatval( $reel_curve ) : 75 ); ?>"
				data-tile-height="<?php echo esc_attr( ! empty( $reel_height ) ? floatval( $reel_height ) : 65 ); ?>"
				data-items="<?php echo esc_attr( wp_json_encode( $reel_data ) ); ?>">
				<div class="sv-tilted-stage" id="svTiltedStage" aria-hidden="true"></div>
				<div class="tgh-card-tooltip" id="tghCardTooltip">
					<span class="tt-dot"></span>
					<span class="tt-title" id="ttTitle"></span>
					<span class="tt-badge" id="ttBadge"></span>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( $has_hero_bottom ) : ?>
		<div class="hero-bottom">
			<?php if ( ! empty( $hero_bottom_txt ) ) : ?>
				<div class="hero-bottom-text"><?php echo wp_kses_post( $hero_bottom_txt ); ?></div>
			<?php endif; ?>

			<?php if ( $has_valid_cta ) : ?>
				<div class="cta-row">
					<?php foreach ( $cta_buttons as $btn ) :
						$is_ghost = ( 'ghost' === $btn['style'] );
					?>
						<a class="<?php echo esc_attr( smartcare_get_btn_class( $btn['style'] ) ); ?>" href="<?php echo esc_url( $btn['url'] ); ?>"<?php echo ! empty( $btn['target'] ) ? ' target="' . esc_attr( $btn['target'] ) . '" rel="noopener"' : ''; ?>>
							<span><?php echo esc_html( $btn['title'] ); ?></span>
							<?php if ( $is_ghost ) : ?><span class="chev">&rsaquo;</span><?php endif; ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $hero_note ) ) : ?>
				<div class="scroll-price">
					<span><?php echo esc_html( $hero_note ); ?></span>
				</div>
			<?php endif; ?>
		</div>
		<?php endif; ?>
	</section>
	<?php endif; ?>


	<?php
	/* ==========================================================================
	   2. HIGHLIGHTS TICKER (.svp-hl)
	   ========================================================================== */
	$hl_kicker  = function_exists( 'get_field' ) ? get_field( 'highlights_kicker' ) : '';
	$hl_heading = function_exists( 'get_field' ) ? get_field( 'highlights_heading' ) : '';
	$hl_sub     = function_exists( 'get_field' ) ? get_field( 'highlights_sub' ) : '';
	$has_hl     = function_exists( 'have_rows' ) && have_rows( 'highlights' );
	$hl_video   = function_exists( 'get_field' ) ? get_field( 'highlights_video' ) : '';
	if ( is_array( $hl_video ) ) {
		$hl_video = $hl_video['url'] ?? '';
	} elseif ( is_numeric( $hl_video ) ) {
		$hl_video = wp_get_attachment_url( (int) $hl_video );
	}
	$hl_video = is_string( $hl_video ) ? trim( $hl_video ) : '';

	if ( $has_hl || ! empty( $hl_heading ) || ! empty( $hl_video ) ) :
	?>
	<section class="svp-hl">
		<div class="wrap">
			<?php if ( ! empty( $hl_heading ) || ! empty( $hl_kicker ) ) : ?>
				<div class="svp-shead rv">
					<?php if ( ! empty( $hl_kicker ) ) : ?><span class="kicker"><?php echo esc_html( $hl_kicker ); ?></span><?php endif; ?>
					<?php if ( ! empty( $hl_heading ) ) : ?><h2><?php echo esc_html( $hl_heading ); ?></h2><?php endif; ?>
					<?php if ( ! empty( $hl_sub ) ) : ?><p><?php echo esc_html( $hl_sub ); ?></p><?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $has_hl ) : ?>
				<div class="band">
					<?php
					while ( have_rows( 'highlights' ) ) :
						the_row();
						$val   = get_sub_field( 'value' );
						$label = get_sub_field( 'label' );
						if ( empty( $val ) && empty( $label ) ) continue;
					?>
						<div class="hi">
							<?php if ( ! empty( $val ) ) : ?><b><?php echo wp_kses_post( $val ); ?></b><?php endif; ?>
							<?php if ( ! empty( $label ) ) : ?><span class="u"><?php echo esc_html( $label ); ?></span><?php endif; ?>
						</div>
					<?php endwhile; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $hl_video ) ) :
				$hl_video_mime = wp_check_filetype( $hl_video );
				$hl_video_type = ! empty( $hl_video_mime['type'] ) ? $hl_video_mime['type'] : 'video/mp4';
			?>
				<div class="svp-hl-video rv">
					<video
						data-smartcare-video="ambient"
						muted
						loop
						playsinline
						webkit-playsinline
						disablepictureinpicture
						preload="none"
						aria-hidden="true"
						tabindex="-1">
						<source data-src="<?php echo esc_url( $hl_video ); ?>" type="<?php echo esc_attr( $hl_video_type ); ?>">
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
		</div>
	</section>
	<?php endif; ?>


	<?php
	/* ==========================================================================
	   3. STICKY STORY BLOCKS (.svp-story)
	   ========================================================================== */
	if ( function_exists( 'have_rows' ) && have_rows( 'story_blocks' ) ) :
		while ( have_rows( 'story_blocks' ) ) :
			the_row();
			$s_img   = get_sub_field( 'image' );
			$s_kick  = get_sub_field( 'kicker' );
			$s_head  = get_sub_field( 'heading' );
			$s_desc  = get_sub_field( 'description' );
			$img_url = ! empty( $s_img['url'] ) ? esc_url( $s_img['url'] ) : '';
			$img_alt = ! empty( $s_img['alt'] ) ? esc_attr( $s_img['alt'] ) : esc_attr( strip_tags( $s_head ) );
	?>
	<section class="svp-story">
		<div class="stack">
			<?php if ( ! empty( $img_url ) ) : ?>
			<div class="media">
				<img
					class="svp-story-img"
					src="<?php echo $img_url; ?>"
					alt="<?php echo $img_alt; ?>"
					loading="eager"
					data-no-lazy="1"
					skip-lazy>
			</div>
			<?php endif; ?>

			<div class="steps">
				<div class="step is-active"<?php if ( ! empty( $img_url ) ) : ?> data-img="<?php echo $img_url; ?>"<?php endif; ?>>
					<?php if ( ! empty( $s_kick ) ) : ?>
						<span class="kicker"><?php echo esc_html( $s_kick ); ?></span>
					<?php endif; ?>

					<?php if ( ! empty( $s_head ) ) : ?>
						<div class="big"><?php echo wp_kses_post( $s_head ); ?></div>
					<?php endif; ?>

					<?php if ( ! empty( $s_desc ) ) : ?>
						<p><?php echo esc_html( $s_desc ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
		endwhile;
	endif;
	?>


	<?php
	/* ==========================================================================
	   4. BIG SPEC NUMERALS (.svp-nums)
	   ========================================================================== */
	$specs_kick = function_exists( 'get_field' ) ? get_field( 'specs_kicker' ) : '';
	$specs_head = function_exists( 'get_field' ) ? get_field( 'specs_heading' ) : '';
	$has_nums   = function_exists( 'have_rows' ) && have_rows( 'spec_numerals' );

	if ( $has_nums || ! empty( $specs_head ) ) :
	?>
	<section class="svp-sec plain tight">
		<div class="wrap">
			<?php if ( ! empty( $specs_head ) || ! empty( $specs_kick ) ) : ?>
				<div class="svp-shead rv">
					<?php if ( ! empty( $specs_kick ) ) : ?><span class="kicker"><?php echo esc_html( $specs_kick ); ?></span><?php endif; ?>
					<?php if ( ! empty( $specs_head ) ) : ?><h2><?php echo esc_html( $specs_head ); ?></h2><?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $has_nums ) : ?>
				<div class="svp-nums">
					<?php
					$d_idx = 0;
					while ( have_rows( 'spec_numerals' ) ) :
						the_row();
						$count  = get_sub_field( 'number' );
						$suffix = get_sub_field( 'suffix' );
						$nlabel = get_sub_field( 'label' );
						$delay_class = $d_idx > 0 ? ' d' . min( $d_idx, 3 ) : '';
						$d_idx++;
					?>
						<div class="n rv<?php echo esc_attr( $delay_class ); ?>">
							<div class="big">
								<?php if ( '' !== $count && null !== $count ) : ?>
									<span data-count="<?php echo esc_attr( $count ); ?>"><?php echo esc_html( $count ); ?></span>
								<?php endif; ?>
								<?php
								if ( ! empty( $suffix ) ) {
									$sfx_clean = trim( $suffix );
									if ( preg_match( '/^[a-zA-Z]{3,}/', $sfx_clean ) && false === strpos( $sfx_clean, '<br' ) ) {
										echo '<span class="sfx-word">' . esc_html( $sfx_clean ) . '</span>';
									} else {
										echo '&nbsp;' . wp_kses_post( $sfx_clean );
									}
								}
								?>
							</div>
							<?php if ( ! empty( $nlabel ) ) : ?>
								<div class="u"><?php echo esc_html( $nlabel ); ?></div>
							<?php endif; ?>
						</div>
					<?php endwhile; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>


	<?php
	/* ==========================================================================
	   5. NEW MODELS SHOWCASE (.svp-new)
	   ========================================================================== */
	$m_kicker  = function_exists( 'get_field' ) ? get_field( 'models_kicker' ) : '';
	$m_heading = function_exists( 'get_field' ) ? get_field( 'models_heading' ) : '';
	$m_sub     = function_exists( 'get_field' ) ? get_field( 'models_sub' ) : '';
	$m_compare = function_exists( 'get_field' ) ? get_field( 'models_compare_link' ) : null;
	$has_models = function_exists( 'have_rows' ) && have_rows( 'new_models' );

	if ( $has_models || ! empty( $m_heading ) ) :
	?>
	<section class="svp-sec plain">
		<div class="wrap">
			<?php if ( ! empty( $m_heading ) || ! empty( $m_kicker ) ) : ?>
				<div class="svp-shead rv">
					<?php if ( ! empty( $m_kicker ) ) : ?><span class="kicker"><?php echo esc_html( $m_kicker ); ?></span><?php endif; ?>
					<?php if ( ! empty( $m_heading ) ) : ?><h2><?php echo esc_html( $m_heading ); ?></h2><?php endif; ?>
					<?php if ( ! empty( $m_sub ) ) : ?><p><?php echo esc_html( $m_sub ); ?></p><?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $has_models ) : ?>
				<div class="svp-new">
					<?php
					$m_idx = 0;
					while ( have_rows( 'new_models' ) ) :
						the_row();
						$badge   = get_sub_field( 'badge' );
						$aura    = get_sub_field( 'aura_border' );
						$m_img   = get_sub_field( 'image' );
						$title   = get_sub_field( 'title' );
						$sub     = get_sub_field( 'subtitle' );
						$delay_class = $m_idx > 0 ? ' d' . min( $m_idx, 3 ) : '';
						$m_idx++;
					?>
						<article class="svp-newcard<?php echo $aura ? ' aura' : ''; ?> rv<?php echo esc_attr( $delay_class ); ?>">
							<?php if ( ! empty( $m_img['url'] ) || ! empty( $badge ) ) : ?>
								<div class="nm-media">
									<?php if ( ! empty( $badge ) ) : ?>
										<span class="nb"><?php echo esc_html( $badge ); ?></span>
									<?php endif; ?>
									<?php if ( ! empty( $m_img['url'] ) ) : ?>
										<img src="<?php echo esc_url( $m_img['url'] ); ?>" alt="<?php echo esc_attr( ! empty( $m_img['alt'] ) ? $m_img['alt'] : $title ); ?>" loading="lazy">
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<div class="nm-body">
								<?php if ( ! empty( $title ) ) : ?><h3><?php echo esc_html( $title ); ?></h3><?php endif; ?>
								<?php if ( ! empty( $sub ) ) : ?><div class="sub"><?php echo esc_html( $sub ); ?></div><?php endif; ?>

								<?php if ( have_rows( 'specs' ) ) : ?>
									<div class="specs">
										<?php
										while ( have_rows( 'specs' ) ) :
											the_row();
											$pill = get_sub_field( 'text' );
											if ( empty( $pill ) ) continue;
										?>
											<span><?php echo esc_html( $pill ); ?></span>
										<?php endwhile; ?>
									</div>
								<?php endif; ?>

								<?php if ( have_rows( 'buttons' ) ) : ?>
									<div class="acts">
										<?php
										while ( have_rows( 'buttons' ) ) :
											the_row();
											$b_link  = get_sub_field( 'link' );
											$b_style = get_sub_field( 'style' );
											if ( empty( $b_link['url'] ) ) continue;
										?>
											<a class="<?php echo esc_attr( smartcare_get_btn_class( $b_style ) ); ?>" href="<?php echo esc_url( $b_link['url'] ); ?>"<?php echo ! empty( $b_link['target'] ) ? ' target="' . esc_attr( $b_link['target'] ) . '" rel="noopener"' : ''; ?>>
												<?php echo function_exists( 'smartcare_format_descriptive_link_text' ) ? smartcare_format_descriptive_link_text( $b_link['title'], $title ) : esc_html( $b_link['title'] ); ?>
											</a>
										<?php endwhile; ?>
									</div>
								<?php endif; ?>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $m_compare['url'] ) ) : ?>
				<div style="text-align:center;margin-top:40px" class="rv">
					<a class="btn btn-ghost" href="<?php echo esc_url( $m_compare['url'] ); ?>"<?php echo ! empty( $m_compare['target'] ) ? ' target="' . esc_attr( $m_compare['target'] ) . '" rel="noopener"' : ''; ?>>
						<?php echo esc_html( $m_compare['title'] ); ?> <span class="chev">&rsaquo;</span>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>


	<?php
	/* ==========================================================================
	   6. TAKE A CLOSER LOOK (.svp-look)
	   ========================================================================== */
	$look_kick = function_exists( 'get_field' ) ? get_field( 'look_kicker' ) : '';
	$look_head = function_exists( 'get_field' ) ? get_field( 'look_heading' ) : '';
	$look_sub  = function_exists( 'get_field' ) ? get_field( 'look_sub' ) : '';
	$has_looks = function_exists( 'have_rows' ) && have_rows( 'look_finishes' );

	if ( $has_looks ) :
		$finishes = array();
		while ( have_rows( 'look_finishes' ) ) {
			the_row();
			$f_slug = get_sub_field( 'slug' );
			$f_img  = get_sub_field( 'image' );
			if ( empty( $f_slug ) || empty( $f_img['url'] ) ) continue;
			$finishes[] = array(
				'slug'       => $f_slug,
				'label'      => get_sub_field( 'label' ),
				'image'      => $f_img,
				'color'      => get_sub_field( 'color' ),
				'caption'    => get_sub_field( 'caption' ),
				'is_default' => get_sub_field( 'is_default' ),
			);
		}

		if ( ! empty( $finishes ) ) :
			$default_cap = $finishes[0]['caption'];
	?>
	<section class="svp-sec plain svp-look">
		<div class="wrap">
			<?php if ( ! empty( $look_head ) || ! empty( $look_kick ) ) : ?>
				<div class="svp-shead rv">
					<?php if ( ! empty( $look_kick ) ) : ?><span class="kicker"><?php echo esc_html( $look_kick ); ?></span><?php endif; ?>
					<?php if ( ! empty( $look_head ) ) : ?><h2><?php echo esc_html( $look_head ); ?></h2><?php endif; ?>
					<?php if ( ! empty( $look_sub ) ) : ?><p><?php echo esc_html( $look_sub ); ?></p><?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="stage rv">
				<?php foreach ( $finishes as $idx => $fin ) :
					$is_active = ( 0 === $idx );
					if ( $fin['is_default'] ) {
						$is_active = true;
						$default_cap = $fin['caption'];
					}
				?>
					<img
						class="look-img<?php echo $is_active ? '' : ' hide'; ?>"
						data-look="<?php echo esc_attr( $fin['slug'] ); ?>"
						src="<?php echo esc_url( $fin['image']['url'] ); ?>"
						alt="<?php echo esc_attr( ! empty( $fin['image']['alt'] ) ? $fin['image']['alt'] : $fin['label'] ); ?>">
				<?php endforeach; ?>
			</div>

			<?php if ( ! empty( $default_cap ) ) : ?>
				<div class="caption" id="svpLookCap"><?php echo wp_kses_post( $default_cap ); ?></div>
			<?php endif; ?>

			<div class="swatches">
				<?php foreach ( $finishes as $idx => $fin ) :
					$is_active = ( 0 === $idx );
					if ( $fin['is_default'] ) $is_active = true;
				?>
					<button
						class="sw<?php echo $is_active ? ' on' : ''; ?>"
						data-target="<?php echo esc_attr( $fin['slug'] ); ?>"
						data-cap="<?php echo esc_attr( $fin['caption'] ); ?>">
						<span class="dot" style="background:<?php echo esc_attr( ! empty( $fin['color'] ) ? $fin['color'] : '#3a3a3e' ); ?>"></span>
						<span class="lb"><?php echo esc_html( $fin['label'] ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
		endif;
	endif;
	?>


	<?php
	/* ==========================================================================
	   7. VIDEO FEATURE BANNERS (.svp-feature)
	   ========================================================================== */
	if ( function_exists( 'have_rows' ) && have_rows( 'video_features' ) ) :
		while ( have_rows( 'video_features' ) ) :
			the_row();
			$vf_mod   = get_sub_field( 'modifier_class' );
			$vf_video = get_sub_field( 'video_url' );
			$vf_post  = get_sub_field( 'poster' );
			$vf_kick  = get_sub_field( 'kicker' );
			$vf_head  = get_sub_field( 'heading' );
			$vf_desc  = get_sub_field( 'description' );
			$vf_btn   = get_sub_field( 'button' );

			if ( empty( $vf_video ) && empty( $vf_head ) ) continue;
	?>
	<section class="svp-feature<?php echo ! empty( $vf_mod ) ? ' ' . esc_attr( $vf_mod ) : ''; ?>">
		<?php if ( ! empty( $vf_video ) ) : ?>
			<video
				class="svp-feature__video"
				data-smartcare-video="ambient"
				muted
				loop
				playsinline
				webkit-playsinline
				disablepictureinpicture
				preload="none"
				<?php if ( ! empty( $vf_post['url'] ) ) : ?>poster="<?php echo esc_url( $vf_post['url'] ); ?>"<?php endif; ?>
				aria-hidden="true"
				tabindex="-1">
				<source data-src="<?php echo esc_url( $vf_video ); ?>" type="video/mp4">
			</video>
			<div class="svp-video-loader svp-video-loader--feature is-loading" role="status" aria-live="polite" aria-hidden="false">
				<div class="svp-video-loader__shimmer" aria-hidden="true"></div>
				<div class="svp-video-loader__pill">
					<span class="svp-video-loader__spinner" aria-hidden="true"></span>
					<span class="svp-video-loader__text"><?php esc_html_e( 'Loading video…', 'smartcare' ); ?></span>
				</div>
			</div>
		<?php endif; ?>

		<div class="svp-feature__overlay"></div>

		<div class="svp-feature__content">
			<?php if ( ! empty( $vf_kick ) ) : ?>
				<span class="svp-feature__kicker"><?php echo esc_html( $vf_kick ); ?></span>
			<?php endif; ?>

			<?php if ( ! empty( $vf_head ) ) : ?>
				<h2><?php echo esc_html( $vf_head ); ?></h2>
			<?php endif; ?>

			<?php if ( ! empty( $vf_desc ) ) : ?>
				<p><?php echo esc_html( $vf_desc ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $vf_btn['url'] ) ) : ?>
				<a class="svp-feature__btn" href="<?php echo esc_url( $vf_btn['url'] ); ?>"<?php echo ! empty( $vf_btn['target'] ) ? ' target="' . esc_attr( $vf_btn['target'] ) . '" rel="noopener"' : ''; ?>>
					<?php echo function_exists( 'smartcare_format_descriptive_link_text' ) ? smartcare_format_descriptive_link_text( $vf_btn['title'], $vf_head ) : esc_html( $vf_btn['title'] ); ?>
				</a>
			<?php endif; ?>
		</div>
	</section>
	<?php
		endwhile;
	endif;
	?>


	<?php
	/* ==========================================================================
	   8. SMART FEATURES GRID (.svp-smart)
	   ========================================================================== */
	$sm_kicker  = function_exists( 'get_field' ) ? get_field( 'smart_kicker' ) : '';
	$sm_heading = function_exists( 'get_field' ) ? get_field( 'smart_heading' ) : '';
	$has_smart  = function_exists( 'have_rows' ) && have_rows( 'smart_items' );

	if ( $has_smart || ! empty( $sm_heading ) ) :
	?>
	<section class="svp-sec plain">
		<div class="wrap">
			<?php if ( ! empty( $sm_heading ) || ! empty( $sm_kicker ) ) : ?>
				<div class="svp-shead rv">
					<?php if ( ! empty( $sm_kicker ) ) : ?><span class="kicker"><?php echo esc_html( $sm_kicker ); ?></span><?php endif; ?>
					<?php if ( ! empty( $sm_heading ) ) : ?><h2><?php echo esc_html( $sm_heading ); ?></h2><?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $has_smart ) : ?>
				<div class="svp-smart">
					<?php
					$s_idx = 0;
					while ( have_rows( 'smart_items' ) ) :
						the_row();
						$kicker = get_sub_field( 'kicker' );
						$title  = get_sub_field( 'title' );
						$desc   = get_sub_field( 'description' );
						$delay_class = $s_idx > 0 ? ' d' . min( $s_idx, 3 ) : '';
						$s_idx++;
					?>
						<div class="it rv<?php echo esc_attr( $delay_class ); ?>">
							<?php if ( ! empty( $kicker ) ) : ?><div class="k"><?php echo esc_html( $kicker ); ?></div><?php endif; ?>
							<?php if ( ! empty( $title ) ) : ?><h3><?php echo esc_html( $title ); ?></h3><?php endif; ?>
							<?php if ( ! empty( $desc ) ) : ?><p><?php echo esc_html( $desc ); ?></p><?php endif; ?>
						</div>
					<?php endwhile; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>


	<?php
	/* ==========================================================================
	   9. VIDEO SHOWCASE (IN MOTION)
	   ========================================================================== */
	$mot_kick  = function_exists( 'get_field' ) ? get_field( 'motion_kicker' ) : '';
	$mot_head  = function_exists( 'get_field' ) ? get_field( 'motion_heading' ) : '';
	$mot_video = function_exists( 'get_field' ) ? get_field( 'motion_video_url' ) : '';
	$mot_post  = function_exists( 'get_field' ) ? get_field( 'motion_poster' ) : null;

	if ( ! empty( $mot_video ) ) :
	?>
	<section class="svp-sec plain tight">
		<div class="wrap">
			<?php if ( ! empty( $mot_head ) || ! empty( $mot_kick ) ) : ?>
				<div class="svp-shead rv">
					<?php if ( ! empty( $mot_kick ) ) : ?><span class="kicker"><?php echo esc_html( $mot_kick ); ?></span><?php endif; ?>
					<?php if ( ! empty( $mot_head ) ) : ?><h2><?php echo esc_html( $mot_head ); ?></h2><?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="rv" style="position:relative;max-width:1000px;margin:0 auto;border-radius:24px;overflow:hidden;aspect-ratio:16/9;border:1px solid rgba(255,255,255,.12)">
				<video
					data-smartcare-video="ambient"
					muted
					loop
					playsinline
					webkit-playsinline
					disablepictureinpicture
					preload="none"
					style="width:100%;height:100%;object-fit:cover;display:block"
					<?php if ( ! empty( $mot_post['url'] ) ) : ?>poster="<?php echo esc_url( $mot_post['url'] ); ?>"<?php endif; ?>>
					<source data-src="<?php echo esc_url( $mot_video ); ?>" type="video/mp4">
				</video>
				<div class="svp-video-loader is-loading" role="status" aria-live="polite" aria-hidden="false">
					<div class="svp-video-loader__shimmer" aria-hidden="true"></div>
					<div class="svp-video-loader__pill">
						<span class="svp-video-loader__spinner" aria-hidden="true"></span>
						<span class="svp-video-loader__text"><?php esc_html_e( 'Loading video…', 'smartcare' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>


	<?php
	/* ==========================================================================
	   10. GOOGLE REVIEWS SECTION (#svp-google-reviews)
	   ========================================================================== */
	$rev_kick = function_exists( 'get_field' ) ? get_field( 'reviews_kicker' ) : '';
	$rev_head = function_exists( 'get_field' ) ? get_field( 'reviews_heading' ) : '';
	$rev_code = function_exists( 'get_field' ) ? get_field( 'reviews_shortcode' ) : '';

	if ( ! empty( $rev_code ) ) :
	?>
	<section class="svp-sec panel tight">
		<div class="wrap">
			<?php if ( ! empty( $rev_head ) || ! empty( $rev_kick ) ) : ?>
				<div class="svp-shead rv">
					<?php if ( ! empty( $rev_kick ) ) : ?><span class="kicker"><?php echo esc_html( $rev_kick ); ?></span><?php endif; ?>
					<?php if ( ! empty( $rev_head ) ) : ?><h2><?php echo esc_html( $rev_head ); ?></h2><?php endif; ?>
				</div>
			<?php endif; ?>

			<div id="svp-google-reviews" class="svp-reviews rv">
				<?php echo do_shortcode( $rev_code ); ?>
			</div>
		</div>
	</section>
	<?php endif; ?>


	<?php
	/* ==========================================================================
	   11. FAQ ACCORDION (.svp-faq)
	   ========================================================================== */
	$faq_kick = function_exists( 'get_field' ) ? get_field( 'faq_kicker' ) : '';
	$faq_head = function_exists( 'get_field' ) ? get_field( 'faq_heading' ) : '';
	$has_faq  = function_exists( 'have_rows' ) && have_rows( 'faq_items' );

	if ( $has_faq ) :
	?>
	<section class="svp-sec plain">
		<div class="wrap">
			<?php if ( ! empty( $faq_head ) || ! empty( $faq_kick ) ) : ?>
				<div class="svp-shead rv">
					<?php if ( ! empty( $faq_kick ) ) : ?><span class="kicker"><?php echo esc_html( $faq_kick ); ?></span><?php endif; ?>
					<?php if ( ! empty( $faq_head ) ) : ?><h2><?php echo esc_html( $faq_head ); ?></h2><?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="svp-faq">
				<?php
				while ( have_rows( 'faq_items' ) ) :
					the_row();
					$q = get_sub_field( 'question' );
					$a = get_sub_field( 'answer' );
					if ( empty( $q ) || empty( $a ) ) continue;
				?>
					<div class="svp-q rv">
						<button>
							<?php echo esc_html( $q ); ?>
							<span class="pm"></span>
						</button>
						<div class="ans">
							<p><?php echo wp_kses_post( $a ); ?></p>
						</div>
					</div>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>


	<?php
	/* ==========================================================================
	   12. SHOWROOM + MAP SECTION (.svp-showroom)
	   ========================================================================== */
	$sr_map     = function_exists( 'get_field' ) ? get_field( 'showroom_map_url' ) : '';
	$sr_kick    = function_exists( 'get_field' ) ? get_field( 'showroom_kicker' ) : '';
	$sr_head    = function_exists( 'get_field' ) ? get_field( 'showroom_heading' ) : '';
	$sr_intro   = function_exists( 'get_field' ) ? get_field( 'showroom_intro' ) : '';
	$sr_note    = function_exists( 'get_field' ) ? get_field( 'showroom_service_note' ) : '';
	$has_sr_info = function_exists( 'have_rows' ) && have_rows( 'showroom_info_list' );
	$has_sr_btns = function_exists( 'have_rows' ) && have_rows( 'showroom_buttons' );

	if ( ! empty( $sr_map ) || ! empty( $sr_head ) ) :
	?>
	<section class="svp-sec panel">
		<div class="wrap">
			<div class="svp-showroom">
				<?php if ( ! empty( $sr_map ) ) : ?>
					<div class="map rv">
						<iframe
							title="<?php echo esc_attr( ! empty( $sr_head ) ? $sr_head : __( 'Showroom Map', 'smartcare' ) ); ?>"
							src="<?php echo esc_url( $sr_map ); ?>"
							loading="lazy"
							referrerpolicy="no-referrer-when-downgrade"></iframe>
					</div>
				<?php endif; ?>

				<div class="panel rv d1">
					<?php if ( ! empty( $sr_kick ) ) : ?><span class="kicker"><?php echo esc_html( $sr_kick ); ?></span><?php endif; ?>
					<?php if ( ! empty( $sr_head ) ) : ?><h2><?php echo esc_html( $sr_head ); ?></h2><?php endif; ?>
					<?php if ( ! empty( $sr_intro ) ) : ?><p><?php echo esc_html( $sr_intro ); ?></p><?php endif; ?>
					<?php if ( ! empty( $sr_note ) ) : ?><p style="font-size:14.5px"><?php echo wp_kses_post( $sr_note ); ?></p><?php endif; ?>

					<?php if ( $has_sr_info ) : ?>
						<ul class="svp-info">
							<?php
							while ( have_rows( 'showroom_info_list' ) ) :
								the_row();
								$icon  = get_sub_field( 'icon' );
								$title = get_sub_field( 'title' );
								$text  = get_sub_field( 'text' );
							?>
								<li>
									<?php if ( 'clock' === $icon ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
									<?php elseif ( 'email' === $icon ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
									<?php elseif ( 'phone' === $icon ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
									<?php else : /* pin */ ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
									<?php endif; ?>
									<div>
										<?php if ( ! empty( $title ) ) : ?><b><?php echo esc_html( $title ); ?></b><?php endif; ?>
										<?php if ( ! empty( $text ) ) : ?><span><?php echo esc_html( $text ); ?></span><?php endif; ?>
									</div>
								</li>
							<?php endwhile; ?>
						</ul>
					<?php endif; ?>

					<?php if ( $has_sr_btns ) : ?>
						<div style="display:flex;gap:12px;flex-wrap:wrap">
							<?php
							while ( have_rows( 'showroom_buttons' ) ) :
								the_row();
								$sb_link  = get_sub_field( 'link' );
								$sb_style = get_sub_field( 'style' );
								if ( empty( $sb_link['url'] ) ) continue;
							?>
								<a class="<?php echo esc_attr( smartcare_get_btn_class( $sb_style ) ); ?>" href="<?php echo esc_url( $sb_link['url'] ); ?>"<?php echo ! empty( $sb_link['target'] ) ? ' target="' . esc_attr( $sb_link['target'] ) . '" rel="noopener"' : ''; ?>>
									<?php echo esc_html( $sb_link['title'] ); ?>
								</a>
							<?php endwhile; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>


	<?php
	/* ==========================================================================
	   13. FINAL CTA SECTION (.svp-cta)
	   ========================================================================== */
	$cta_head = function_exists( 'get_field' ) ? get_field( 'cta_heading' ) : '';
	$cta_sub  = function_exists( 'get_field' ) ? get_field( 'cta_sub' ) : '';
	$has_cta  = function_exists( 'have_rows' ) && have_rows( 'cta_buttons' );

	if ( ! empty( $cta_head ) || $has_cta ) :
	?>
	<section class="svp-cta">
		<div class="wrap">
			<?php if ( ! empty( $cta_head ) ) : ?>
				<h2 class="rv"><?php echo esc_html( $cta_head ); ?></h2>
			<?php endif; ?>

			<?php if ( ! empty( $cta_sub ) ) : ?>
				<p class="rv d1"><?php echo esc_html( $cta_sub ); ?></p>
			<?php endif; ?>

			<?php if ( $has_cta ) : ?>
				<div class="cta-row rv d2">
					<?php
					while ( have_rows( 'cta_buttons' ) ) :
						the_row();
						$c_link  = get_sub_field( 'link' );
						$c_style = get_sub_field( 'style' );
						if ( empty( $c_link['url'] ) ) continue;
					?>
						<a class="<?php echo esc_attr( smartcare_get_btn_class( $c_style ) ); ?>" href="<?php echo esc_url( $c_link['url'] ); ?>"<?php echo ! empty( $c_link['target'] ) ? ' target="' . esc_attr( $c_link['target'] ) . '" rel="noopener"' : ''; ?>>
							<?php echo esc_html( $c_link['title'] ); ?>
						</a>
					<?php endwhile; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>


	<?php
	/* ==========================================================================
	   14. NEWSLETTER SECTION (.svnl)
	   ========================================================================== */
	$nl_head    = function_exists( 'get_field' ) ? get_field( 'nl_heading' ) : '';
	$nl_sub     = function_exists( 'get_field' ) ? get_field( 'nl_sub' ) : '';
	$nl_code    = function_exists( 'get_field' ) ? get_field( 'nl_shortcode' ) : '';
	$nl_place   = function_exists( 'get_field' ) ? get_field( 'nl_placeholder' ) : '';
	$nl_btn     = function_exists( 'get_field' ) ? get_field( 'nl_button_text' ) : '';
	$nl_consent = function_exists( 'get_field' ) ? get_field( 'nl_consent_html' ) : '';

	if ( ! empty( $nl_head ) || ! empty( $nl_code ) ) :
	?>
	<section class="svnl">
		<div class="wrap">
			<div class="card rv">
				<?php if ( ! empty( $nl_head ) ) : ?>
					<h2><?php echo esc_html( $nl_head ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $nl_sub ) ) : ?>
					<p class="sub"><?php echo esc_html( $nl_sub ); ?></p>
				<?php endif; ?>

				<div id="svnl-embed">
					<?php if ( ! empty( $nl_code ) ) : ?>
						<?php echo do_shortcode( $nl_code ); ?>
					<?php else : ?>
						<form id="svnlForm" action="#" method="post" novalidate>
							<input
								type="email"
								name="email"
								placeholder="<?php echo esc_attr( ! empty( $nl_place ) ? $nl_place : __( 'Your email address', 'smartcare' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Email address', 'smartcare' ); ?>"
								required>
							<button type="submit"><?php echo esc_html( ! empty( $nl_btn ) ? $nl_btn : __( 'Subscribe', 'smartcare' ) ); ?></button>
						</form>

						<?php if ( ! empty( $nl_consent ) ) : ?>
							<label class="consent">
								<input type="checkbox" id="svnlConsent" required>
								<span><?php echo wp_kses_post( $nl_consent ); ?></span>
							</label>
						<?php endif; ?>

						<div class="ok" id="svnlOk">
							<?php esc_html_e( 'Thanks! Please connect this form to your email tool to start collecting subscribers.', 'smartcare' ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

</main>

<?php get_footer(); ?>
