<?php
/**
 * Template Part: Showroom & Map
 *
 * Displays showroom hours, address, phone, directions link, and Google Map embed.
 * Automatically falls back to Global Theme Settings ('smartcare-theme-settings')
 * when template-specific fields are not provided.
 *
 * Usage:
 * get_template_part( 'template-parts/showroom-map', null, array(
 *     'layout'     => 'panel', // 'panel' (2-column side-by-side) or 'card' (centered single card)
 *     'css_prefix' => 'svs',   // 'svs', 'svm', 'svi', etc.
 *     'eyebrow'    => 'Visit us',
 *     'heading'    => 'Our Kaki Bukit showroom',
 *     'lead'       => 'Description...',
 *     'map_embed'  => '<iframe...>',
 * ) );
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args( $args ?? array(), array(
	'layout'       => 'panel',
	'css_prefix'   => 'svs',
	'eyebrow'      => '',
	'heading'      => '',
	'lead'         => '',
	'note'         => '',
	'map_embed'    => '',
	'address'      => '',
	'hours'        => '',
	'phone'        => '',
	'directions_url' => '',
	'contact_url'  => '',
) );

// Resolve fallbacks from Theme Settings (ACF Options)
$map_embed    = ! empty( $args['map_embed'] ) ? $args['map_embed'] : get_field( 'global_showroom_map', 'option' );
$heading      = ! empty( $args['heading'] ) ? $args['heading'] : get_field( 'global_showroom_name', 'option' );
$address      = ! empty( $args['address'] ) ? $args['address'] : get_field( 'global_showroom_address', 'option' );
$hours        = ! empty( $args['hours'] ) ? $args['hours'] : get_field( 'global_showroom_hours', 'option' );
$phone        = ! empty( $args['phone'] ) ? $args['phone'] : get_field( 'global_showroom_phone', 'option' );
$dirs_url     = ! empty( $args['directions_url'] ) ? $args['directions_url'] : get_field( 'global_showroom_directions', 'option' );
$contact_url  = ! empty( $args['contact_url'] ) ? $args['contact_url'] : home_url( '/get-in-touch-with-us/' );

$eyebrow    = $args['eyebrow'];
$lead       = $args['lead'];
$note       = $args['note'];
$pfx        = sanitize_html_class( $args['css_prefix'] );
$layout     = $args['layout'];

if ( empty( $map_embed ) && empty( $heading ) && empty( $address ) ) {
	return;
}
?>

<?php if ( 'panel' === $layout ) : ?>
	<section class="<?php echo esc_attr( $pfx ); ?>-sec mist">
		<div class="wrap">
			<div class="<?php echo esc_attr( $pfx ); ?>-show">
				<?php if ( ! empty( $map_embed ) ) : ?>
					<div class="<?php echo esc_attr( $pfx ); ?>-map reveal">
						<?php
						if ( strpos( $map_embed, '<iframe' ) !== false ) {
							echo wp_kses( $map_embed, array(
								'iframe' => array(
									'src'             => true,
									'width'           => true,
									'height'          => true,
									'style'           => true,
									'frameborder'     => true,
									'allowfullscreen' => true,
									'loading'         => true,
									'referrerpolicy'  => true,
									'title'           => true,
								),
							) );
						} else {
							echo '<iframe title="178 Smartcare Showroom" src="' . esc_url( $map_embed ) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
						}
						?>
					</div>
				<?php endif; ?>

				<div class="<?php echo esc_attr( $pfx ); ?>-panel reveal d1">
					<?php if ( ! empty( $eyebrow ) ) : ?>
						<span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
					<?php endif; ?>

					<?php if ( ! empty( $heading ) ) : ?>
						<h2><?php echo wp_kses_post( $heading ); ?></h2>
					<?php endif; ?>

					<?php if ( ! empty( $lead ) ) : ?>
						<p><?php echo esc_html( $lead ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $note ) ) : ?>
						<p style="font-size:14px;color:var(--grey)"><?php echo wp_kses_post( $note ); ?></p>
					<?php endif; ?>

					<ul class="<?php echo esc_attr( $pfx ); ?>-info">
						<?php if ( ! empty( $address ) ) : ?>
							<li>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
								<div>
									<b><?php esc_html_e( 'Premier @ Kaki Bukit', 'smartcare' ); ?></b>
									<span><?php echo esc_html( $address ); ?></span>
								</div>
							</li>
						<?php endif; ?>

						<?php if ( ! empty( $hours ) ) : ?>
							<li>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
								<div>
									<b><?php esc_html_e( 'Opening hours', 'smartcare' ); ?></b>
									<span><?php echo esc_html( $hours ); ?></span>
								</div>
							</li>
						<?php endif; ?>

						<?php if ( ! empty( $phone ) ) : ?>
							<li>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
								<div>
									<b><?php esc_html_e( 'Call / WhatsApp', 'smartcare' ); ?></b>
									<span><?php echo esc_html( $phone ); ?></span>
								</div>
							</li>
						<?php endif; ?>
					</ul>

					<div style="display:flex;gap:12px;flex-wrap:wrap">
						<?php if ( ! empty( $dirs_url ) ) : ?>
							<a class="btn btn-dark" href="<?php echo esc_url( $dirs_url ); ?>" target="_blank" rel="noopener">
								<?php esc_html_e( 'Get directions', 'smartcare' ); ?>
							</a>
						<?php endif; ?>

						<?php if ( ! empty( $contact_url ) ) : ?>
							<a class="btn btn-outline" href="<?php echo esc_url( $contact_url ); ?>">
								<?php esc_html_e( 'Contact us', 'smartcare' ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php else : ?>
	<section class="<?php echo esc_attr( $pfx ); ?>-sec mist">
		<div class="wrap">
			<?php if ( ! empty( $eyebrow ) || ! empty( $heading ) || ! empty( $lead ) ) : ?>
				<div class="<?php echo esc_attr( $pfx ); ?>-head reveal">
					<?php if ( ! empty( $eyebrow ) ) : ?>
						<span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
					<?php endif; ?>

					<?php if ( ! empty( $heading ) ) : ?>
						<h2><?php echo wp_kses_post( $heading ); ?></h2>
					<?php endif; ?>

					<?php if ( ! empty( $lead ) ) : ?>
						<p><?php echo esc_html( $lead ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $map_embed ) ) : ?>
				<div class="<?php echo esc_attr( $pfx ); ?>-map reveal">
					<?php
					if ( strpos( $map_embed, '<iframe' ) !== false ) {
						echo wp_kses( $map_embed, array(
							'iframe' => array(
								'src'             => true,
								'width'           => true,
								'height'          => true,
								'style'           => true,
								'frameborder'     => true,
								'allowfullscreen' => true,
								'loading'         => true,
								'referrerpolicy'  => true,
								'title'           => true,
							),
						) );
					} else {
						echo '<iframe title="178 Smartcare Showroom" src="' . esc_url( $map_embed ) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
					}
					?>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
