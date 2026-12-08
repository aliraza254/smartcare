<?php
/**
 * Template Part: Virtual Assessment via WhatsApp
 *
 * Displays the 4-step virtual assessment process cards and direct WhatsApp CTA button.
 * Used on Free On-Site Measurement and Installation pages.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args( $args ?? array(), array(
	'css_prefix' => 'svm', // 'svm' or 'svi'
	'eyebrow'    => '',
	'heading'    => '',
	'lead'       => '',
	'cards'      => array(),
	'button'     => array(),
) );

$pfx     = sanitize_html_class( $args['css_prefix'] );
$eyebrow = $args['eyebrow'];
$heading = $args['heading'];
$lead    = $args['lead'];
$cards   = $args['cards'];
$btn     = $args['button'];

if ( empty( $heading ) && empty( $cards ) ) {
	return;
}
?>

<section class="<?php echo esc_attr( $pfx ); ?>-sec dark">
	<div class="wrap">
		<?php if ( ! empty( $eyebrow ) || ! empty( $heading ) || ! empty( $lead ) ) : ?>
			<div class="<?php echo esc_attr( $pfx ); ?>-head reveal">
				<?php if ( ! empty( $eyebrow ) ) : ?>
					<span class="eyebrow" style="color:#9aa0a6"><?php echo esc_html( $eyebrow ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $heading ) ) : ?>
					<h2 style="color:#fff"><?php echo wp_kses_post( $heading ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $lead ) ) : ?>
					<p><?php echo esc_html( $lead ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>
			<div class="<?php echo esc_attr( $pfx ); ?>-virtual">
				<?php
				foreach ( $cards as $idx => $card ) :
					$v_title = ! empty( $card['title'] ) ? $card['title'] : '';
					$v_desc  = ! empty( $card['description'] ) ? $card['description'] : '';
					$v_icon  = ! empty( $card['icon_type'] ) ? $card['icon_type'] : 'camera';

					$v_delay = '';
					if ( $idx % 4 === 1 ) $v_delay = ' d1';
					elseif ( $idx % 4 === 2 ) $v_delay = ' d2';
				?>
					<div class="<?php echo esc_attr( $pfx ); ?>-vcard reveal<?php echo esc_attr( $v_delay ); ?>">
						<div class="<?php echo esc_attr( $pfx ); ?>-vico">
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
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $btn['url'] ) && ! empty( $btn['title'] ) ) :
			$b_target = ! empty( $btn['target'] ) ? ' target="' . esc_attr( $btn['target'] ) . '" rel="noopener"' : '';
		?>
			<div style="text-align:center;margin-top:30px" class="reveal">
				<a class="btn btn-light" href="<?php echo esc_url( $btn['url'] ); ?>"<?php echo $b_target; ?>>
					<?php echo esc_html( $btn['title'] ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>
