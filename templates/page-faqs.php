<?php
/**
 * Template Name: FAQs Template
 * Description: Template for the Frequently Asked Questions page.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Fetch Hero Fields
$eyebrow      = function_exists( 'get_field' ) ? get_field( 'faq_eyebrow' ) : '';
$heading      = function_exists( 'get_field' ) ? get_field( 'faq_heading' ) : '';
$lead         = function_exists( 'get_field' ) ? get_field( 'faq_lead' ) : '';
$hero_buttons = function_exists( 'have_rows' ) && have_rows( 'faq_hero_buttons' );

// Fetch FAQ Content
$has_faq_groups = function_exists( 'have_rows' ) && have_rows( 'faq_groups' );

// Fetch CTA Fields
$cta_heading = function_exists( 'get_field' ) ? get_field( 'faq_cta_heading' ) : '';
$cta_sub     = function_exists( 'get_field' ) ? get_field( 'faq_cta_sub' ) : '';
$cta_buttons = function_exists( 'have_rows' ) && have_rows( 'faq_cta_buttons' );
$has_cta     = ! empty( $cta_heading ) || ! empty( $cta_sub ) || $cta_buttons;
?>

<main class="svq">

	<?php // 1. Hero Section ?>
	<?php if ( ! empty( $eyebrow ) || ! empty( $heading ) || ! empty( $lead ) || $hero_buttons ) : ?>
		<section class="svq-hero">
			<span class="svq-orb" style="top:-120px;left:-40px"></span>
			<span class="svq-orb" style="bottom:-130px;right:-40px"></span>
			<div class="wrap">
				<?php if ( ! empty( $eyebrow ) ) : ?>
					<span class="eyebrow" style="color:#9aa0a6"><?php echo esc_html( $eyebrow ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $heading ) ) : ?>
					<h1><?php echo wp_kses_post( smartcare_ensure_aura_text( $heading ) ); ?></h1>
				<?php endif; ?>

				<?php if ( ! empty( $lead ) ) : ?>
					<p><?php echo esc_html( $lead ); ?></p>
				<?php endif; ?>

				<?php if ( function_exists( 'have_rows' ) && have_rows( 'faq_hero_buttons' ) ) : ?>
					<div class="cta-row">
						<?php
						while ( have_rows( 'faq_hero_buttons' ) ) :
							the_row();
							$btn_link  = get_sub_field( 'link' );
							$btn_style = get_sub_field( 'style' );
							$btn_class = ! empty( $btn_style ) ? 'btn-' . sanitize_html_class( $btn_style ) : 'btn-light';

							if ( is_array( $btn_link ) && ! empty( $btn_link['url'] ) && ! empty( $btn_link['title'] ) ) :
								$btn_target = ! empty( $btn_link['target'] ) ? ' target="' . esc_attr( $btn_link['target'] ) . '" rel="noopener"' : '';
								?>
								<a class="btn <?php echo esc_attr( $btn_class ); ?>" href="<?php echo esc_url( $btn_link['url'] ); ?>"<?php echo $btn_target; ?>>
									<?php echo esc_html( $btn_link['title'] ); ?>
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

	<?php // 2. FAQ Accordion Section ?>
	<?php if ( $has_faq_groups ) : ?>
		<section class="svq-doc">
			<div class="wrap">
				<?php
				while ( have_rows( 'faq_groups' ) ) :
					the_row();
					$cat_name     = get_sub_field( 'category_name' );
					$has_sub_faqs = have_rows( 'questions' );

					if ( ! empty( $cat_name ) ) :
						?>
						<h3 class="svq-cat"><?php echo esc_html( $cat_name ); ?></h3>
						<?php
					endif;

					if ( $has_sub_faqs ) :
						while ( have_rows( 'questions' ) ) :
							the_row();
							$q = get_sub_field( 'question' );
							$a = get_sub_field( 'answer' );

							if ( ! empty( $q ) && ! empty( $a ) ) :
								?>
								<div class="svq-q reveal">
									<button type="button">
										<?php echo esc_html( $q ); ?>
										<span class="pm"></span>
									</button>
									<div class="ans">
										<p><?php echo wp_kses_post( $a ); ?></p>
									</div>
								</div>
								<?php
							endif;
						endwhile;
					endif;
				endwhile;
				?>
			</div>
		</section>
	<?php endif; ?>

	<?php // 3. Bottom CTA Section ?>
	<?php if ( $has_cta ) : ?>
		<section class="svq-cta">
			<div class="wrap">
				<?php if ( ! empty( $cta_heading ) ) : ?>
					<h2><?php echo wp_kses_post( $cta_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $cta_sub ) ) : ?>
					<p><?php echo esc_html( $cta_sub ); ?></p>
				<?php endif; ?>

				<?php if ( function_exists( 'have_rows' ) && have_rows( 'faq_cta_buttons' ) ) : ?>
					<div class="cta-row">
						<?php
						while ( have_rows( 'faq_cta_buttons' ) ) :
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
