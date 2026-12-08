<?php
/**
 * Template Part: FAQ Accordion
 *
 * Renders an accordion of questions and answers.
 *
 * Usage:
 * get_template_part( 'template-parts/faq-accordion', null, array(
 *     'css_prefix' => 'svi', // 'svp', 'svs', 'svtech', 'svi', 'svf', etc.
 *     'eyebrow'    => 'FAQs',
 *     'heading'    => 'Frequently asked questions',
 *     'items'      => array( array( 'question' => '...', 'answer' => '...' ) ),
 * ) );
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args( $args ?? array(), array(
	'css_prefix' => 'svi',
	'eyebrow'    => '',
	'heading'    => '',
	'items'      => array(),
) );

$pfx     = sanitize_html_class( $args['css_prefix'] );
$eyebrow = $args['eyebrow'];
$heading = $args['heading'];
$items   = $args['items'];

if ( empty( $items ) && empty( $heading ) ) {
	return;
}
?>

<section class="<?php echo esc_attr( $pfx ); ?>-sec">
	<div class="wrap">
		<?php if ( ! empty( $eyebrow ) || ! empty( $heading ) ) : ?>
			<div class="<?php echo esc_attr( $pfx ); ?>-head reveal">
				<?php if ( ! empty( $eyebrow ) ) : ?>
					<span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $heading ) ) : ?>
					<h2><?php echo wp_kses_post( $heading ); ?></h2>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
			<div class="<?php echo esc_attr( $pfx ); ?>-faq">
				<?php
				foreach ( $items as $item ) :
					$q = ! empty( $item['question'] ) ? $item['question'] : '';
					$a = ! empty( $item['answer'] ) ? $item['answer'] : '';
					if ( empty( $q ) || empty( $a ) ) continue;
				?>
					<div class="<?php echo esc_attr( $pfx ); ?>-q reveal">
						<button type="button">
							<?php echo esc_html( $q ); ?>
							<span class="pm"></span>
						</button>
						<div class="ans">
							<p><?php echo wp_kses_post( $a ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
