<?php
/**
 * Template Name: Terms & Conditions Template
 * Description: Template for the Terms and Conditions legal policy page.
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Fetch Hero Fields
$eyebrow = function_exists( 'get_field' ) ? get_field( 'tc_eyebrow' ) : '';
$heading = function_exists( 'get_field' ) ? get_field( 'tc_heading' ) : '';
$updated = function_exists( 'get_field' ) ? get_field( 'tc_updated' ) : '';

// Fetch Terms Document Fields
$callout_note    = function_exists( 'get_field' ) ? get_field( 'tc_callout_note' ) : '';
$lead_intro      = function_exists( 'get_field' ) ? get_field( 'tc_lead' ) : '';
$enable_toc      = function_exists( 'get_field' ) ? get_field( 'tc_enable_toc' ) : true;
$has_sections    = function_exists( 'have_rows' ) && have_rows( 'tc_sections' );
$has_doc_content = ! empty( $callout_note ) || ! empty( $lead_intro ) || $has_sections;

// Fetch Contact Fields
$contact_heading = function_exists( 'get_field' ) ? get_field( 'tc_contact_heading' ) : '';
$contact_sub     = function_exists( 'get_field' ) ? get_field( 'tc_contact_sub' ) : '';
$contact_buttons = function_exists( 'have_rows' ) && have_rows( 'tc_contact_buttons' );
$has_contact     = ! empty( $contact_heading ) || ! empty( $contact_sub ) || $contact_buttons;
?>

<main class="svl">

	<?php // 1. Hero Section ?>
	<?php if ( ! empty( $eyebrow ) || ! empty( $heading ) || ! empty( $updated ) ) : ?>
		<section class="svl-hero">
			<span class="svl-orb" style="top:-120px;right:-40px"></span>
			<div class="wrap">
				<?php if ( ! empty( $eyebrow ) ) : ?>
					<span class="eyebrow" style="color:#9aa0a6"><?php echo esc_html( $eyebrow ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $heading ) ) : ?>
					<h1><?php echo wp_kses_post( smartcare_ensure_aura_text( $heading ) ); ?></h1>
				<?php endif; ?>

				<?php if ( ! empty( $updated ) ) : ?>
					<div class="updated"><?php echo wp_kses_post( $updated ); ?></div>
				<?php endif; ?>

				<div class="acc"></div>
			</div>
		</section>
	<?php endif; ?>

	<?php // 2. Document & Policy Sections ?>
	<?php if ( $has_doc_content ) : ?>
		<section class="svl-doc">
			<div class="wrap">
				<?php if ( ! empty( $callout_note ) ) : ?>
					<div class="svl-note"><?php echo wp_kses_post( $callout_note ); ?></div>
				<?php endif; ?>

				<?php if ( ! empty( $lead_intro ) ) : ?>
					<p style="color:#333;font-size:15.5px;margin-bottom:26px"><?php echo esc_html( $lead_intro ); ?></p>
				<?php endif; ?>

				<?php // Table of Contents (Auto-Generated from Sections) ?>
				<?php if ( $enable_toc && $has_sections ) : ?>
					<div class="svl-toc">
						<b><?php esc_html_e( 'On this page', 'smartcare' ); ?></b>
						<ol>
							<?php
							$toc_index = 1;
							while ( have_rows( 'tc_sections' ) ) :
								the_row();
								$sec_title = get_sub_field( 'title' );
								if ( ! empty( $sec_title ) ) :
									?>
									<li><a href="#s<?php echo $toc_index; ?>"><?php echo esc_html( $sec_title ); ?></a></li>
									<?php
								endif;
								$toc_index++;
							endwhile;
							?>
						</ol>
					</div>
				<?php endif; ?>

				<?php // Policy Section Items ?>
				<?php
				if ( $has_sections ) :
					$sec_index = 1;
					while ( have_rows( 'tc_sections' ) ) :
						the_row();
						$sec_title   = get_sub_field( 'title' );
						$sec_content = get_sub_field( 'content' );

						if ( ! empty( $sec_title ) || ! empty( $sec_content ) ) :
							?>
							<section class="svl-sec" id="s<?php echo $sec_index; ?>">
								<?php if ( ! empty( $sec_title ) ) : ?>
									<h2><span class="num"><?php echo $sec_index; ?>.</span><?php echo esc_html( $sec_title ); ?></h2>
								<?php endif; ?>

								<?php if ( ! empty( $sec_content ) ) : ?>
									<?php echo wp_kses_post( $sec_content ); ?>
								<?php endif; ?>
							</section>
							<?php
						endif;
						$sec_index++;
					endwhile;
				endif;
				?>
			</div>
		</section>
	<?php endif; ?>

	<?php // 3. Questions & Contact Card ?>
	<?php if ( $has_contact ) : ?>
		<section class="svl-contact">
			<div class="wrap">
				<div class="card">
					<?php if ( ! empty( $contact_heading ) ) : ?>
						<h2><?php echo esc_html( $contact_heading ); ?></h2>
					<?php endif; ?>

					<?php if ( ! empty( $contact_sub ) ) : ?>
						<p><?php echo esc_html( $contact_sub ); ?></p>
					<?php endif; ?>

					<?php if ( function_exists( 'have_rows' ) && have_rows( 'tc_contact_buttons' ) ) : ?>
						<div class="row">
							<?php
							while ( have_rows( 'tc_contact_buttons' ) ) :
								the_row();
								$cbtn_link  = get_sub_field( 'link' );
								$cbtn_style = get_sub_field( 'style' );
								$cbtn_class = ! empty( $cbtn_style ) ? 'btn-' . sanitize_html_class( $cbtn_style ) : 'btn-dark';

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
			</div>
		</section>
	<?php endif; ?>

</main>

<?php
get_footer();
