<?php
/**
 * Smartcare Theme Footer Template
 *
 * Scoped under .svf matching html/footer.html
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Global ACF Footer Options
$footer_logo        = function_exists( 'get_field' ) ? get_field( 'footer_logo', 'option' ) : null;
$footer_desc        = function_exists( 'get_field' ) ? get_field( 'footer_description', 'option' ) : '';
$footer_copyright   = function_exists( 'get_field' ) ? get_field( 'footer_copyright', 'option' ) : '';

if ( empty( $footer_logo ) && function_exists( 'get_field' ) ) {
	$footer_logo = get_field( 'header_logo', 'option' );
}
?>

<footer class="svf">

	<?php
	/* ---------------- 1. CONTACT STRIP ---------------- */
	if ( function_exists( 'have_rows' ) && have_rows( 'footer_contact_cards', 'option' ) ) :
	?>
	<div class="svf-contact">
		<div class="wrap">
			<?php
			while ( have_rows( 'footer_contact_cards', 'option' ) ) :
				the_row();
				$icon   = get_sub_field( 'icon' );
				$small  = get_sub_field( 'small_label' );
				$bold   = get_sub_field( 'bold_text' );
				$url    = get_sub_field( 'url' );
				$target = get_sub_field( 'target_blank' );

				if ( empty( $bold ) && empty( $small ) ) {
					continue;
				}
			?>
			<a class="svf-cline" href="<?php echo ! empty( $url ) ? esc_url( $url ) : '#'; ?>"<?php echo $target ? ' target="_blank" rel="noopener"' : ''; ?>>
				<?php if ( 'email' === $icon ) : ?>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
				<?php elseif ( 'map' === $icon ) : ?>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
				<?php else : /* phone */ ?>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
				<?php endif; ?>

				<span>
					<?php if ( ! empty( $small ) ) : ?>
						<small><?php echo esc_html( $small ); ?></small>
					<?php endif; ?>
					<?php if ( ! empty( $bold ) ) : ?>
						<b><?php echo esc_html( $bold ); ?></b>
					<?php endif; ?>
				</span>
			</a>
			<?php endwhile; ?>
		</div>
	</div>
	<?php endif; ?>

	<?php
	/* ---------------- 2. MAIN GRID (BRAND & COLUMNS) ---------------- */
	$has_brand   = ! empty( $footer_logo['url'] ) || ! empty( $footer_desc ) || ( function_exists( 'have_rows' ) && have_rows( 'footer_socials', 'option' ) );
	$has_columns = function_exists( 'have_rows' ) && have_rows( 'footer_columns', 'option' );

	if ( $has_brand || $has_columns ) :
	?>
	<div class="svf-main">
		<div class="wrap">
			<div class="svf-grid">

				<?php if ( $has_brand ) : ?>
				<div class="svf-brand">
					<?php if ( ! empty( $footer_logo['url'] ) ) : ?>
						<img src="<?php echo esc_url( $footer_logo['url'] ); ?>" alt="<?php echo esc_attr( ! empty( $footer_logo['alt'] ) ? $footer_logo['alt'] : get_bloginfo( 'name' ) ); ?>" height="44">
					<?php endif; ?>

					<?php if ( ! empty( $footer_desc ) ) : ?>
						<p><?php echo esc_html( $footer_desc ); ?></p>
					<?php endif; ?>

					<?php if ( function_exists( 'have_rows' ) && have_rows( 'footer_socials', 'option' ) ) : ?>
						<div class="svf-social">
							<?php
							while ( have_rows( 'footer_socials', 'option' ) ) :
								the_row();
								$platform = get_sub_field( 'platform' );
								$url      = get_sub_field( 'url' );
								$aria     = get_sub_field( 'aria_label' );
								if ( empty( $url ) ) continue;
								if ( empty( $aria ) ) $aria = ucfirst( $platform );
							?>
								<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $aria ); ?>">
									<?php if ( 'facebook' === $platform ) : ?>
										<svg viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12z"/></svg>
									<?php elseif ( 'instagram' === $platform ) : ?>
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/></svg>
									<?php elseif ( 'tiktok' === $platform ) : ?>
										<svg viewBox="0 0 24 24" fill="currentColor"><path d="M16 8.2a5.6 5.6 0 0 0 3.3 1.07V6.6a3.2 3.2 0 0 1-3.3-3.1H13.3v10.9a2.3 2.3 0 1 1-2.3-2.3c.2 0 .4 0 .6.07V9.5a5 5 0 1 0 4.4 5V8.2z"/></svg>
									<?php elseif ( 'youtube' === $platform ) : ?>
										<svg viewBox="0 0 24 24" fill="currentColor"><path d="M23 12s0-3.2-.4-4.7a2.5 2.5 0 0 0-1.77-1.77C19.34 5.1 12 5.1 12 5.1s-7.34 0-8.83.43A2.5 2.5 0 0 0 1.4 7.3C1 8.8 1 12 1 12s0 3.2.4 4.7a2.5 2.5 0 0 0 1.77 1.77c1.49.43 8.83.43 8.83.43s7.34 0 8.83-.43a2.5 2.5 0 0 0 1.77-1.77C23 15.2 23 12 23 12zM9.75 15.02V8.98L15.5 12z"/></svg>
									<?php elseif ( 'whatsapp' === $platform ) : ?>
										<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91C21.96 6.45 17.5 2 12.04 2z"/></svg>
									<?php endif; ?>
								</a>
							<?php endwhile; ?>
						</div>
					<?php endif; ?>
				</div>
				<?php endif; ?>

				<?php
				if ( $has_columns ) :
					while ( have_rows( 'footer_columns', 'option' ) ) :
						the_row();
						$col_title = get_sub_field( 'column_title' );
				?>
				<div class="svf-col">
					<?php if ( ! empty( $col_title ) ) : ?>
						<h4><?php echo esc_html( $col_title ); ?></h4>
					<?php endif; ?>

					<?php if ( have_rows( 'column_links' ) ) : ?>
						<ul>
							<?php
							while ( have_rows( 'column_links' ) ) :
								the_row();
								$link   = get_sub_field( 'link' );
								$is_new = get_sub_field( 'is_new' );
								if ( empty( $link['url'] ) ) continue;
							?>
							<li>
								<a href="<?php echo esc_url( $link['url'] ); ?>"<?php echo ! empty( $link['target'] ) ? ' target="' . esc_attr( $link['target'] ) . '" rel="noopener"' : ''; ?>>
									<?php echo esc_html( $link['title'] ); ?>
									<?php if ( $is_new ) : ?>
										<span class="nw"><?php esc_html_e( 'NEW', 'smartcare' ); ?></span>
									<?php endif; ?>
								</a>
							</li>
							<?php endwhile; ?>
						</ul>
					<?php endif; ?>
				</div>
				<?php
					endwhile;
				endif;
				?>

			</div>
		</div>
	</div>
	<?php endif; ?>

	<?php
	/* ---------------- 3. BOTTOM BAR ---------------- */
	$has_legal_menu = has_nav_menu( 'footer_legal' );
	$has_legal_repeater = function_exists( 'have_rows' ) && have_rows( 'footer_bottom_links', 'option' );

	if ( ! empty( $footer_copyright ) || $has_legal_menu || $has_legal_repeater ) :
	?>
	<div class="svf-bottom">
		<div class="wrap">
			<?php if ( ! empty( $footer_copyright ) ) :
				$parsed_copy = str_replace( '{year}', '<span id="svfYear">' . gmdate( 'Y' ) . '</span>', $footer_copyright );
			?>
				<p><?php echo wp_kses_post( $parsed_copy ); ?></p>
			<?php endif; ?>

			<?php if ( $has_legal_repeater ) : ?>
				<nav>
					<?php
					while ( have_rows( 'footer_bottom_links', 'option' ) ) :
						the_row();
						$b_link = get_sub_field( 'link' );
						if ( empty( $b_link['url'] ) ) continue;
					?>
						<a href="<?php echo esc_url( $b_link['url'] ); ?>"<?php echo ! empty( $b_link['target'] ) ? ' target="' . esc_attr( $b_link['target'] ) . '" rel="noopener"' : ''; ?>>
							<?php echo esc_html( $b_link['title'] ); ?>
						</a>
					<?php endwhile; ?>
				</nav>
			<?php elseif ( $has_legal_menu ) : ?>
				<nav>
					<?php
					wp_nav_menu( array(
						'theme_location' => 'footer_legal',
						'container'      => false,
						'items_wrap'     => '%3$s',
						'depth'          => 1,
						'fallback_cb'    => false,
					) );
					?>
				</nav>
			<?php endif; ?>
		</div>
	</div>
	<?php endif; ?>

</footer>

<!-- Go Up / Back to Top Button -->
<button type="button" class="sv-scroll-top" id="svScrollTop" aria-label="<?php esc_attr_e( 'Scroll to top', 'smartcare' ); ?>" title="<?php esc_attr_e( 'Back to top', 'smartcare' ); ?>">
	<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
		<path d="m18 15-6-6-6 6"/>
	</svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
