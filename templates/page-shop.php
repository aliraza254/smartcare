<?php
/**
 * Template Name: Shop Template
 * Description: Premium showcase and catalog template with modern models carousel, full range specifications table, buying guide, FAQs, showroom, and CTA.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// 1. Fetch Dynamic Products Data directly from WooCommerce (No hardcoded fixed products)
$display_products = function_exists( 'smartcare_get_dynamic_products_data' ) ? smartcare_get_dynamic_products_data() : array();

/**
 * Helper to derive 4 clean bullet highlights for each model in the carousel.
 */
if ( ! function_exists( 'smartcare_get_shop_card_highlights' ) ) {
	function smartcare_get_shop_card_highlights( $p ) {
		$highlights = array();
		$s = ! empty( $p['specs'] ) ? $p['specs'] : array();

		// 1. Airflow / Turbo Fans
		if ( ! empty( $s['speed'] ) ) {
			$highlights[] = 'Turbo fans – ' . $s['speed'];
		} elseif ( ! empty( $s['fans'] ) ) {
			$highlights[] = $s['fans'];
		}

		// 2. Heating / Temperature
		if ( ! empty( $s['temp'] ) && $s['temp'] !== 'Fan only' ) {
			$highlights[] = $s['temp'] . ' heaters';
		} elseif ( ! empty( $s['heaters'] ) && $s['heaters'] !== 'Fan only' ) {
			$highlights[] = $s['heaters'];
		}

		// 3. Poles
		if ( ! empty( $s['poles'] ) ) {
			$highlights[] = $s['poles'];
		} elseif ( ! empty( $s['capacity'] ) ) {
			$highlights[] = $s['capacity'];
		}

		// 4. Sterilisation / Smart Tech
		if ( ! empty( $s['ion'] ) && ! empty( $s['mite'] ) ) {
			$highlights[] = 'DustHalo + IonHalo';
		} elseif ( ! empty( $s['ion'] ) ) {
			$highlights[] = 'IonHalo sterilisation';
		} elseif ( ! empty( $s['app'] ) || ! empty( $s['voice'] ) ) {
			$highlights[] = 'Smart App & Voice control';
		} elseif ( ! empty( $s['uv'] ) ) {
			$highlights[] = 'UV sterilisation';
		} elseif ( ! empty( $s['remote'] ) ) {
			$highlights[] = 'Wireless RF remote control';
		}

		return array_slice( $highlights, 0, 4 );
	}
}

// 2. Resolve the Shop / Products Page ID (handles WooCommerce is_shop() / taxonomy archives & direct page routes)
$shop_page_id = 0;
if ( ( function_exists( 'is_shop' ) && is_shop() ) || ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) ) {
	$shop_page_id = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;
}
if ( $shop_page_id <= 0 ) {
	$shop_page_id = (int) get_queried_object_id();
}
if ( $shop_page_id <= 0 ) {
	$wc_shop_id = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;
	if ( $wc_shop_id > 0 ) {
		$shop_page_id = $wc_shop_id;
	} else {
		$shop_page_obj = get_page_by_path( 'products' );
		if ( ! $shop_page_obj ) {
			$shop_page_obj = get_page_by_path( 'shop' );
		}
		$shop_page_id = $shop_page_obj ? (int) $shop_page_obj->ID : 0;
	}
}
$acf_post_id = $shop_page_id > 0 ? $shop_page_id : false;

// 3. Fetch ACF Fields (Strict Zero-Fallback Policy - No Hardcoded Dummy Values)
$hero_eyebrow = function_exists( 'get_field' ) ? (string) get_field( 'shop_hero_eyebrow', $acf_post_id ) : '';
$hero_heading = function_exists( 'get_field' ) ? (string) get_field( 'shop_hero_heading', $acf_post_id ) : '';
$hero_lead    = function_exists( 'get_field' ) ? (string) get_field( 'shop_hero_lead', $acf_post_id ) : '';
$hero_buttons = function_exists( 'have_rows' ) && have_rows( 'shop_hero_buttons', $acf_post_id );

$comp_eyebrow = function_exists( 'get_field' ) ? (string) get_field( 'shop_comp_eyebrow', $acf_post_id ) : '';
$comp_heading = function_exists( 'get_field' ) ? (string) get_field( 'shop_comp_heading', $acf_post_id ) : '';
$comp_lead    = function_exists( 'get_field' ) ? (string) get_field( 'shop_comp_lead', $acf_post_id ) : '';

$compare_eyebrow  = function_exists( 'get_field' ) ? (string) get_field( 'shop_compare_eyebrow', $acf_post_id ) : '';
$compare_heading  = function_exists( 'get_field' ) ? (string) get_field( 'shop_compare_heading', $acf_post_id ) : '';
$compare_subtitle = function_exists( 'get_field' ) ? (string) get_field( 'shop_compare_subtitle', $acf_post_id ) : '';

$guide_eyebrow   = function_exists( 'get_field' ) ? (string) get_field( 'shop_guide_eyebrow', $acf_post_id ) : '';
$guide_heading   = function_exists( 'get_field' ) ? (string) get_field( 'shop_guide_heading', $acf_post_id ) : '';
$has_guide_cards = function_exists( 'have_rows' ) && have_rows( 'shop_guide_cards', $acf_post_id );

$faq_eyebrow = function_exists( 'get_field' ) ? (string) get_field( 'shop_faq_eyebrow', $acf_post_id ) : '';
$faq_heading = function_exists( 'get_field' ) ? (string) get_field( 'shop_faq_heading', $acf_post_id ) : '';
$has_faqs    = function_exists( 'have_rows' ) && have_rows( 'shop_faqs', $acf_post_id );

$cta_heading = function_exists( 'get_field' ) ? (string) get_field( 'shop_cta_heading', $acf_post_id ) : '';
$cta_desc    = function_exists( 'get_field' ) ? (string) get_field( 'shop_cta_desc', $acf_post_id ) : '';
$cta_phone   = function_exists( 'get_field' ) ? (string) get_field( 'shop_cta_phone', $acf_post_id ) : '';
if ( empty( $cta_phone ) ) {
	$cta_phone = function_exists( 'get_field' ) ? (string) get_field( 'header_phone_number', 'option' ) : '';
}
$clean_phone = ! empty( $cta_phone ) ? preg_replace( '/[^0-9]/', '', $cta_phone ) : '';
?>

<main class="svc">

	<!-- 1. HERO SECTION -->
	<?php if ( ! empty( $hero_heading ) || ! empty( $hero_lead ) || ! empty( $hero_eyebrow ) || $hero_buttons ) : ?>
	<section class="svc-hero">
		<span class="svc-orb" style="top:-120px;left:-60px"></span>
		<span class="svc-orb" style="bottom:-140px;right:-60px"></span>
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
				while ( have_rows( 'shop_hero_buttons', $acf_post_id ) ) :
					the_row();
					$b_link  = get_sub_field( 'link' );
					$b_style = get_sub_field( 'style' );
					if ( empty( $b_link['url'] ) ) continue;
					$btn_cls = 'btn btn-' . ( ! empty( $b_style ) ? esc_attr( $b_style ) : 'light' );
				?>
					<a class="<?php echo esc_attr( $btn_cls ); ?>" href="<?php echo esc_url( $b_link['url'] ); ?>"<?php echo ! empty( $b_link['target'] ) ? ' target="' . esc_attr( $b_link['target'] ) . '" rel="noopener"' : ''; ?>>
						<?php echo esc_html( $b_link['title'] ); ?>
					</a>
				<?php endwhile; ?>
			</div>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- 2. MODELS CAROUSEL SECTION (Full Width) -->
	<?php if ( ! empty( $display_products ) && ( ! empty( $comp_heading ) || ! empty( $comp_eyebrow ) || ! empty( $comp_lead ) ) ) : ?>
	<section class="svc-sec svc-carousel-sec" id="shop-models">
		<div class="wrap">
			<div class="svc-head reveal">
				<?php if ( ! empty( $comp_eyebrow ) ) : ?><span class="eyebrow"><?php echo esc_html( $comp_eyebrow ); ?></span><?php endif; ?>
				<?php if ( ! empty( $comp_heading ) ) : ?><h2><?php echo esc_html( $comp_heading ); ?></h2><?php endif; ?>
				<?php if ( ! empty( $comp_lead ) ) : ?><p><?php echo esc_html( $comp_lead ); ?></p><?php endif; ?>
			</div>
		</div>

		<div class="svc-carousel" id="svcCarousel">
			<div class="svc-carousel-track" id="svcCarouselTrack">
				<?php foreach ( $display_products as $key => $p ) : 
					$short_desc = ! empty( $p['short_desc'] ) ? trim( (string) $p['short_desc'] ) : '';
					$highlights = empty( $short_desc ) ? smartcare_get_shop_card_highlights( $p ) : array();
					$card_img   = ! empty( $p['img'] ) ? $p['img'] : '';
				?>
					<div class="svc-model-card reveal" data-model="<?php echo esc_attr( $key ); ?>">
						<?php if ( ! empty( $card_img ) ) : ?>
							<div class="svc-model-img">
								<a href="<?php echo esc_url( $p['url'] ); ?>" tabindex="-1" aria-hidden="true">
									<img src="<?php echo esc_url( $card_img ); ?>" alt="<?php echo esc_attr( 'Smartvard ' . $p['name'] . ' automated laundry system' ); ?>" loading="lazy">
								</a>
							</div>
						<?php endif; ?>

						<h3 class="svc-model-title">
							<a href="<?php echo esc_url( $p['url'] ); ?>"><?php echo esc_html( $p['name'] ); ?></a>
						</h3>

						<?php if ( ! empty( $short_desc ) ) : ?>
							<div class="svc-model-short-desc">
								<?php echo wp_kses_post( wpautop( $short_desc ) ); ?>
							</div>
						<?php elseif ( ! empty( $highlights ) ) : ?>
							<ul class="svc-model-bullets">
								<?php foreach ( $highlights as $h ) : ?>
									<li><?php echo esc_html( $h ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<div class="svc-model-actions">
							<a class="svc-card-learn" href="<?php echo esc_url( $p['url'] ); ?>"><?php echo function_exists( 'smartcare_format_descriptive_link_text' ) ? smartcare_format_descriptive_link_text( __( 'Learn more', 'smartcare' ), $p['name'] ) : esc_html__( 'Learn more', 'smartcare' ); ?></a>
							<a class="svc-card-buy" href="<?php echo esc_url( $p['url'] ); ?>"><?php esc_html_e( 'Buy Now', 'smartcare' ); ?></a>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="svc-carousel-footer">
				<div class="svc-carousel-navs">
					<button type="button" class="svc-carousel-btn prev" id="svcPrevBtn" aria-label="<?php esc_attr_e( 'Previous models', 'smartcare' ); ?>">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
					</button>
					<button type="button" class="svc-carousel-btn next" id="svcNextBtn" aria-label="<?php esc_attr_e( 'Next models', 'smartcare' ); ?>">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
					</button>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 3. DYNAMIC SIDE-BY-SIDE MODEL COMPARATOR SECTION (#svc-tool) -->
	<?php if ( ! empty( $display_products ) ) : ?>
	<section class="svc-sec svc-comparator-sec w-full" id="svc-tool" aria-labelledby="compare-heading">
		<div class="wrap w-full max-w-none">
			<?php if ( ! empty( $compare_eyebrow ) || ! empty( $compare_heading ) || ! empty( $compare_subtitle ) ) : ?>
			<div class="svc-head reveal">
				<?php if ( ! empty( $compare_eyebrow ) ) : ?><span class="eyebrow"><?php echo esc_html( $compare_eyebrow ); ?></span><?php endif; ?>
				<?php if ( ! empty( $compare_heading ) ) : ?><h2 id="compare-heading"><?php echo esc_html( $compare_heading ); ?></h2><?php endif; ?>
				<?php if ( ! empty( $compare_subtitle ) ) : ?><p><?php echo esc_html( $compare_subtitle ); ?></p><?php endif; ?>
			</div>
			<?php endif; ?>
			
			<?php
			$cmp_keys  = ! empty( $display_products ) ? array_keys( $display_products ) : array();
			$cmp_count = count( $cmp_keys );
			?>
			<div class="svc-compare" id="svcCompare" style="--svc-cols:<?php echo esc_attr( max( 1, min( 6, $cmp_count ) ) ); ?>">
				<?php foreach ( $cmp_keys as $cmp_idx => $cmp_key ) :
					$delay_cls = $cmp_idx > 0 ? ' d' . min( $cmp_idx, 3 ) : '';
				?>
					<div class="svc-col reveal<?php echo esc_attr( $delay_cls ); ?>" data-default="<?php echo esc_attr( $cmp_key ); ?>"></div>
				<?php endforeach; ?>
			</div>

			<div class="svc-mobile-swipe-hint">
				<span><?php esc_html_e( 'Swipe horizontally to compare models', 'smartcare' ); ?></span>
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="swipe-arrow"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 4. BUYING GUIDE -->
	<?php if ( $has_guide_cards ) : ?>
	<section class="svc-sec">
		<div class="wrap">
			<?php if ( ! empty( $guide_eyebrow ) || ! empty( $guide_heading ) ) : ?>
			<div class="svc-head reveal">
				<?php if ( ! empty( $guide_eyebrow ) ) : ?><span class="eyebrow"><?php echo esc_html( $guide_eyebrow ); ?></span><?php endif; ?>
				<?php if ( ! empty( $guide_heading ) ) : ?><h2><?php echo esc_html( $guide_heading ); ?></h2><?php endif; ?>
			</div>
			<?php endif; ?>

			<div class="svc-how">
				<?php
				$g_idx = 0;
					while ( have_rows( 'shop_guide_cards', $acf_post_id ) ) :
						the_row();
						$icon  = get_sub_field( 'icon' );
						$title = get_sub_field( 'title' );
						$desc  = get_sub_field( 'description' );
						$delay = $g_idx > 0 ? ' d' . min( $g_idx, 3 ) : '';
						$g_idx++;
					?>
						<div class="svc-card reveal<?php echo esc_attr( $delay ); ?>">
							<div class="svc-ico">
								<?php if ( $icon === 'budget' ) : ?>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
								<?php elseif ( $icon === 'features' ) : ?>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></svg>
								<?php else : ?>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
								<?php endif; ?>
							</div>
							<?php if ( ! empty( $title ) ) : ?><h3><?php echo esc_html( $title ); ?></h3><?php endif; ?>
							<?php if ( ! empty( $desc ) ) : ?><p><?php echo esc_html( $desc ); ?></p><?php endif; ?>
						</div>
					<?php
					endwhile;
				?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 5. FAQS SECTION -->
	<?php if ( $has_faqs ) : ?>
	<section class="svc-sec mist">
		<div class="wrap">
			<?php if ( ! empty( $faq_eyebrow ) || ! empty( $faq_heading ) ) : ?>
			<div class="svc-head reveal">
				<?php if ( ! empty( $faq_eyebrow ) ) : ?><span class="eyebrow"><?php echo esc_html( $faq_eyebrow ); ?></span><?php endif; ?>
				<?php if ( ! empty( $faq_heading ) ) : ?><h2><?php echo esc_html( $faq_heading ); ?></h2><?php endif; ?>
			</div>
			<?php endif; ?>

			<div class="svc-faq">
				<?php
				while ( have_rows( 'shop_faqs', $acf_post_id ) ) :
					the_row();
					$fq = get_sub_field( 'question' );
					$fa = get_sub_field( 'answer' );
					if ( empty( $fq ) ) continue;
				?>
					<div class="svc-q reveal">
						<button type="button"><?php echo esc_html( $fq ); ?><span class="pm"></span></button>
						<div class="ans"><p><?php echo wp_kses_post( $fa ); ?></p></div>
					</div>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 6. SHOWROOM & MAP SECTION (Local Presence) -->
	<?php
	get_template_part( 'template-parts/showroom-map', null, array(
		'layout'         => 'panel',
		'css_prefix'     => 'svc',
		'eyebrow'        => __( 'See them in person', 'smartcare' ),
		'heading'        => __( 'Compare live at our showroom', 'smartcare' ),
		'lead'           => __( 'Try every Smartvard automated laundry system at our Kaki Bukit showroom. Feel the airflow, test the remote and let a specialist help you choose.', 'smartcare' ),
		'note'           => __( '<strong>Island-wide service:</strong> free delivery &amp; installation across Singapore, Tampines, Bedok, Punggol, Sengkang, Ang Mo Kio, Bishan, Jurong, Clementi, Woodlands, Yishun and the Central region.', 'smartcare' ),
		'map_embed'      => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.7297908623495!2d103.90321457569584!3d1.3384157616109935!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31da17af032c5173%3A0xd745bf4a791f3368!2s178%20Smartcare-%20Automated%20Laundry%20System!5e0!3m2!1sen!2slk!4v1783333796933!5m2!1sen!2slk',
		'address'        => '8 Kaki Bukit Avenue 4, #07-32 Gate 2 Lobby C, Singapore 415875 Nearest MRT DT28 (Exit A)',
		'hours'          => 'Mon - Fri: 11:00am to 7:00pm Sat & Sun: 12pm-6pm',
		'phone'          => '+65 8818 3211',
		'directions_url' => 'https://maps.app.goo.gl/tGn4ofnbm468pooX7',
		'contact_url'    => home_url( '/free-on-site-measurement/' ),
	) );
	?>

	<!-- 7. FINAL CTA -->
	<?php if ( ! empty( $cta_heading ) || ! empty( $cta_desc ) ) : ?>
	<section class="svc-cta">
		<div class="wrap">
			<?php if ( ! empty( $cta_heading ) ) : ?><h2 class="reveal"><?php echo wp_kses_post( $cta_heading ); ?></h2><?php endif; ?>
			<?php if ( ! empty( $cta_desc ) ) : ?><p class="reveal d1"><?php echo esc_html( $cta_desc ); ?></p><?php endif; ?>
			<div class="cta-row reveal d2">
				<?php if ( ! empty( $clean_phone ) ) : ?>
					<a class="btn btn-light" href="https://wa.me/<?php echo esc_attr( $clean_phone ); ?>" target="_blank" rel="noopener">
						<?php esc_html_e( 'Chat on WhatsApp', 'smartcare' ); ?>
					</a>
				<?php endif; ?>
				<a class="btn btn-glass" href="<?php echo esc_url( home_url( '/free-on-site-measurement/' ) ); ?>">
					<?php esc_html_e( 'Book Free Measurement', 'smartcare' ); ?>
				</a>
			</div>
		</div>
	</section>
	<?php endif; ?>

</main>

<?php
get_footer();
