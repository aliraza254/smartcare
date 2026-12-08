<?php
/**
 * Template Name: Comparison Template
 * Description: High-impact comparison and catalog template with interactive 3-column comparator, full range table, buying guide, FAQs, showroom, and CTA.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// 1. Fetch Dynamic Products Data from WooCommerce
$display_products = function_exists( 'smartcare_get_dynamic_products_data' ) ? smartcare_get_dynamic_products_data() : array();
$product_keys     = ! empty( $display_products ) ? array_keys( $display_products ) : array();
$product_count    = count( $product_keys );

if ( ! function_exists( 'smartcare_render_shop_col_html' ) ) {
	function smartcare_render_shop_col_html( $current_id, $all_products, $cta_phone ) {
		if ( empty( $all_products[ $current_id ] ) ) {
			$keys = array_keys( $all_products );
			$current_id = ! empty( $keys[0] ) ? $keys[0] : '';
		}
		if ( empty( $current_id ) || empty( $all_products[ $current_id ] ) ) {
			return '';
		}

		$p = $all_products[ $current_id ];

		$rows_def = array(
			array( 'k' => 'remote',         'l' => __( 'Remote control', 'smartcare' ),                  't' => 'bool' ),
			array( 'k' => 'app',            'l' => __( 'App control (Smart Life / Tuya)', 'smartcare' ), 't' => 'bool' ),
			array( 'k' => 'voice',          'l' => __( 'Voice control', 'smartcare' ),                   't' => 'bool' ),
			array( 'k' => 'onetouch',       'l' => __( 'Lift to Stop and Raise', 'smartcare' ),          't' => 'bool' ),
			array( 'k' => 'obstacle',       'l' => __( 'Obstacle encountered', 'smartcare' ),            't' => 'bool' ),
			array( 'k' => 'led',            'l' => __( 'LED Light', 'smartcare' ),                       't' => 'bool' ),
			array( 'k' => 'indicator',      'l' => __( 'Aura Beam Light', 'smartcare' ),                 't' => 'bool' ),
			array( 'k' => 'uv',             'l' => __( 'UV sterilisation', 'smartcare' ),                't' => 'bool' ),
			array( 'k' => 'ion',            'l' => __( 'IonHalo', 'smartcare' ),                         't' => 'bool' ),
			array( 'k' => 'mite',           'l' => __( 'DustHalo', 'smartcare' ),                        't' => 'bool' ),
			array( 'k' => 'fans',           'l' => __( 'Turbo fans', 'smartcare' ),                      't' => 'text' ),
			array( 'k' => 'speed',          'l' => __( 'Airflow speed', 'smartcare' ),                   't' => 'text' ),
			array( 'k' => 'heaters',        'l' => __( 'Heaters', 'smartcare' ),                         't' => 'text' ),
			array( 'k' => 'temp',           'l' => __( 'Hot air temp', 'smartcare' ),                    't' => 'text' ),
			array( 'k' => 'poles',          'l' => __( 'Drying poles', 'smartcare' ),                    't' => 'text' ),
			array( 'k' => 'ext_length',     'l' => __( 'Extendable poles length', 'smartcare' ),         't' => 'text' ),
			array( 'k' => 'width',          'l' => __( 'Width', 'smartcare' ),                           't' => 'text' ),
			array( 'k' => 'dropdown',       'l' => __( 'Drop down', 'smartcare' ),                       't' => 'text' ),
			array( 'k' => 'capacity',       'l' => __( 'Lifting capacity', 'smartcare' ),                't' => 'text' ),
			array( 'k' => 'scissor',        'l' => __( 'Scissor mechanism', 'smartcare' ),               't' => 'text' ),
			array( 'k' => 'parts_warranty', 'l' => __( 'Parts warranty', 'smartcare' ),                  't' => 'text' ),
			array( 'k' => 'motor_warranty', 'l' => __( 'Motor warranty', 'smartcare' ),                  't' => 'text' ),
		);

		$yes_icon = '<span class="yes"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6 9 17l-5-5"/></svg></span>';
		$no_icon  = '<span class="no"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M18 6 6 18M6 6l12 12"/></svg></span>';

		$opts = '';
		foreach ( $all_products as $key => $prod ) {
			$selected = ( $key === $current_id ) ? ' selected' : '';
			$opts .= '<option value="' . esc_attr( $key ) . '"' . $selected . '>' . esc_html( $prod['name'] ) . '</option>';
		}

		$rows_html = '';
		foreach ( $rows_def as $r ) {
			$k = $r['k'];
			$v = isset( $p['specs'][ $k ] ) ? $p['specs'][ $k ] : null;
			if ( $r['t'] !== 'bool' && ( $v === '' || $v === null ) ) {
				continue; // Hide spec row instead of showing "-" if no value
			}
			$cell = '';
			if ( $r['t'] === 'bool' ) {
				$cell = ! empty( $v ) ? $yes_icon : $no_icon;
			} else {
				$cell = '<span class="svc-val">' . esc_html( $v ) . '</span>';
			}
			$rows_html .= '<div class="svc-row"><span class="svc-rl">' . esc_html( $r['l'] ) . '</span><span class="svc-rv">' . $cell . '</span></div>';
		}

		$clean_phone = ! empty( $cta_phone ) ? preg_replace( '/[^0-9]/', '', $cta_phone ) : '';
		$wa_text     = rawurlencode( 'Hi, I would like to enquire about the ' . $p['name'] . ' automated laundry system.' );
		$enquire_url = ! empty( $clean_phone ) ? ( 'https://wa.me/' . $clean_phone . '?text=' . $wa_text ) : '#';
		$was_html    = ! empty( $p['was'] ) ? '<span class="svc-was">' . esc_html( $p['was'] ) . '</span>' : '';
		$tier_html   = ! empty( $p['tier'] ) ? '<div class="svc-badge">' . esc_html( $p['tier'] ) . '</div>' : '';
		$img_html    = ! empty( $p['img'] ) ? '<div class="svc-pimg"><img src="' . esc_url( $p['img'] ) . '" alt="' . esc_attr( 'Smartvard ' . $p['name'] . ' automated laundry system' ) . '" loading="lazy"></div>' : '';

		$output  = '<div class="svc-chead">';
		$output .= '<select class="svc-select" aria-label="' . esc_attr__( 'Choose a model to compare', 'smartcare' ) . '">' . $opts . '</select>';
		$output .= $img_html;
		$output .= $tier_html;
		$output .= '<h3 class="svc-model-name">' . esc_html( $p['name'] ) . '</h3>';
		$output .= '<div class="svc-price"><span class="svc-now">' . esc_html( $p['price'] ) . '</span>' . $was_html . '</div>';
		$output .= '<div class="svc-acts">';
		$output .= '<a class="btn btn-dark" href="' . esc_url( $p['url'] ) . '">' . esc_html__( 'Buy', 'smartcare' ) . '</a>';
		if ( ! empty( $clean_phone ) ) {
			$output .= '<a class="btn btn-outline" href="' . esc_url( $enquire_url ) . '" target="_blank" rel="noopener">' . esc_html__( 'Enquire', 'smartcare' ) . '</a>';
		}
		$output .= '</div>';
		$output .= '</div>';
		$output .= '<div class="svc-rows">' . $rows_html . '</div>';

		return $output;
	}
}

// 2. Fetch Dedicated Comparison ACF Fields (Strict Zero-Fallback Policy - No Hardcoded or Legacy Fallbacks)
$comp_page_id = (int) get_queried_object_id();
$acf_post_id  = $comp_page_id > 0 ? $comp_page_id : false;

$hero_eyebrow = function_exists( 'get_field' ) ? (string) get_field( 'comp_hero_eyebrow', $acf_post_id ) : '';
$hero_heading = function_exists( 'get_field' ) ? (string) get_field( 'comp_hero_heading', $acf_post_id ) : '';
$hero_lead    = function_exists( 'get_field' ) ? (string) get_field( 'comp_hero_lead', $acf_post_id ) : '';
$hero_buttons = function_exists( 'have_rows' ) && have_rows( 'comp_hero_buttons', $acf_post_id );

$comp_eyebrow = function_exists( 'get_field' ) ? (string) get_field( 'comp_tool_eyebrow', $acf_post_id ) : '';
$comp_heading = function_exists( 'get_field' ) ? (string) get_field( 'comp_tool_heading', $acf_post_id ) : '';
$comp_lead    = function_exists( 'get_field' ) ? (string) get_field( 'comp_tool_lead', $acf_post_id ) : '';

$table_eyebrow = function_exists( 'get_field' ) ? (string) get_field( 'comp_table_eyebrow', $acf_post_id ) : '';
$table_heading = function_exists( 'get_field' ) ? (string) get_field( 'comp_table_heading', $acf_post_id ) : '';
$table_lead    = function_exists( 'get_field' ) ? (string) get_field( 'comp_table_subtitle', $acf_post_id ) : '';

$guide_eyebrow   = function_exists( 'get_field' ) ? (string) get_field( 'comp_guide_eyebrow', $acf_post_id ) : '';
$guide_heading   = function_exists( 'get_field' ) ? (string) get_field( 'comp_guide_heading', $acf_post_id ) : '';
$has_guide_cards = function_exists( 'have_rows' ) && have_rows( 'comp_guide_cards', $acf_post_id );

$faq_eyebrow = function_exists( 'get_field' ) ? (string) get_field( 'comp_faq_eyebrow', $acf_post_id ) : '';
$faq_heading = function_exists( 'get_field' ) ? (string) get_field( 'comp_faq_heading', $acf_post_id ) : '';
$has_faqs    = function_exists( 'have_rows' ) && have_rows( 'comp_faqs', $acf_post_id );

$cta_heading = function_exists( 'get_field' ) ? (string) get_field( 'comp_cta_heading', $acf_post_id ) : '';
$cta_desc    = function_exists( 'get_field' ) ? (string) get_field( 'comp_cta_desc', $acf_post_id ) : '';
$cta_phone   = function_exists( 'get_field' ) ? (string) get_field( 'comp_cta_phone', $acf_post_id ) : '';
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
				while ( have_rows( 'comp_hero_buttons', $acf_post_id ) ) :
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

	<!-- 2. COMPARE TOOL (Interactive All-Models Dropdown Selector) -->
	<?php if ( ! empty( $display_products ) && ( ! empty( $comp_heading ) || ! empty( $comp_eyebrow ) || ! empty( $comp_lead ) ) ) : ?>
	<section class="svc-sec svc-comparator-sec w-full" id="svc-tool">
		<div class="wrap w-full max-w-none">
			<div class="svc-head reveal">
				<?php if ( ! empty( $comp_eyebrow ) ) : ?><span class="eyebrow"><?php echo esc_html( $comp_eyebrow ); ?></span><?php endif; ?>
				<?php if ( ! empty( $comp_heading ) ) : ?><h2><?php echo esc_html( $comp_heading ); ?></h2><?php endif; ?>
				<?php if ( ! empty( $comp_lead ) ) : ?><p><?php echo esc_html( $comp_lead ); ?></p><?php endif; ?>
			</div>

			<div class="svc-compare" id="svcCompare" style="--svc-cols:<?php echo esc_attr( max( 1, min( 6, $product_count ) ) ); ?>">
				<?php foreach ( $product_keys as $col_idx => $col_key ) :
					$delay_cls = $col_idx > 0 ? ' d' . min( $col_idx, 3 ) : '';
				?>
					<div class="svc-col reveal<?php echo esc_attr( $delay_cls ); ?>" data-default="<?php echo esc_attr( $col_key ); ?>">
						<?php echo smartcare_render_shop_col_html( $col_key, $display_products, $cta_phone ); ?>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="svc-mobile-swipe-hint">
				<span><?php esc_html_e( 'Swipe horizontally to compare models', 'smartcare' ); ?></span>
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="swipe-arrow"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 3. STATIC CRAWLABLE TABLE (All Models at a Glance for SEO) -->
	<?php if ( ! empty( $display_products ) && ( ! empty( $table_heading ) || ! empty( $table_eyebrow ) || ! empty( $table_lead ) ) ) : ?>
	<section class="svc-sec mist">
		<div class="wrap">
			<div class="svc-head reveal">
				<?php if ( ! empty( $table_eyebrow ) ) : ?><span class="eyebrow"><?php echo esc_html( $table_eyebrow ); ?></span><?php endif; ?>
				<?php if ( ! empty( $table_heading ) ) : ?><h2><?php echo esc_html( $table_heading ); ?></h2><?php endif; ?>
				<?php if ( ! empty( $table_lead ) ) : ?><p><?php echo esc_html( $table_lead ); ?></p><?php endif; ?>
			</div>

			<div class="svc-tablewrap reveal">
				<table class="svc-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Model', 'smartcare' ); ?></th>
							<th><?php esc_html_e( 'Price', 'smartcare' ); ?></th>
							<th><?php esc_html_e( 'Turbo fans', 'smartcare' ); ?></th>
							<th><?php esc_html_e( 'Heaters', 'smartcare' ); ?></th>
							<th><?php esc_html_e( 'IonHalo', 'smartcare' ); ?></th>
							<th><?php esc_html_e( 'DustHalo', 'smartcare' ); ?></th>
							<th><?php esc_html_e( 'App+VC', 'smartcare' ); ?></th>
							<th><?php esc_html_e( 'Load', 'smartcare' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $display_products as $key => $p ) : 
							$fans_txt   = ! empty( $p['specs']['fans'] ) ? $p['specs']['fans'] : '';
							$heat_txt   = ! empty( $p['specs']['heaters'] ) ? $p['specs']['heaters'] : '';
							$temp_txt   = ! empty( $p['specs']['temp'] ) ? ( ( ! empty( $heat_txt ) ? ', ' : '' ) . $p['specs']['temp'] ) : '';
							$ion_txt    = ! empty( $p['specs']['ion'] ) ? 'Yes' : 'No';
							$mite_txt   = ! empty( $p['specs']['mite'] ) ? 'Yes' : 'No';
							$app_vc_txt = ( ! empty( $p['specs']['app'] ) || ! empty( $p['specs']['voice'] ) ) ? 'Yes' : 'No';
							$load_txt   = ! empty( $p['specs']['capacity'] ) ? $p['specs']['capacity'] : '';
						?>
							<tr>
								<td><a href="<?php echo esc_url( $p['url'] ); ?>" style="color:inherit;font-weight:700"><?php echo esc_html( $p['name'] ); ?></a></td>
								<td class="p"><?php echo esc_html( $p['price'] ); ?></td>
								<td><?php echo esc_html( $fans_txt ); ?></td>
								<td><?php echo esc_html( $heat_txt . $temp_txt ); ?></td>
								<td><?php echo esc_html( $ion_txt ); ?></td>
								<td><?php echo esc_html( $mite_txt ); ?></td>
								<td><?php echo esc_html( $app_vc_txt ); ?></td>
								<td><?php echo esc_html( $load_txt ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 4. BUYING GUIDE -->
	<?php if ( $has_guide_cards ) : ?>
	<section class="svc-sec">
		<div class="wrap">
			<div class="svc-head reveal">
				<?php if ( ! empty( $guide_eyebrow ) ) : ?><span class="eyebrow"><?php echo esc_html( $guide_eyebrow ); ?></span><?php endif; ?>
				<?php if ( ! empty( $guide_heading ) ) : ?><h2><?php echo esc_html( $guide_heading ); ?></h2><?php endif; ?>
			</div>

			<div class="svc-how">
				<?php
				$g_idx = 0;
				while ( have_rows( 'comp_guide_cards', $acf_post_id ) ) :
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
				<?php endwhile; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 5. FAQS SECTION -->
	<?php if ( $has_faqs ) : ?>
	<section class="svc-sec mist">
		<div class="wrap">
			<div class="svc-head reveal">
				<?php if ( ! empty( $faq_eyebrow ) ) : ?><span class="eyebrow"><?php echo esc_html( $faq_eyebrow ); ?></span><?php endif; ?>
				<?php if ( ! empty( $faq_heading ) ) : ?><h2><?php echo esc_html( $faq_heading ); ?></h2><?php endif; ?>
			</div>

			<div class="svc-faq">
				<?php
				while ( have_rows( 'comp_faqs', $acf_post_id ) ) :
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
