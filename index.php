<?php
/**
 * Smartcare Main Index Template
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main class="svp">
	<div class="wrap" style="padding: 120px 22px 80px;">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="margin-bottom: 40px;">
					<h1 style="font-size: clamp(32px, 5vw, 48px); margin-bottom: 20px;"><?php echo wp_kses_post( smartcare_ensure_aura_text( get_the_title() ) ); ?></h1>
					<div class="entry-content" style="color: var(--grey); font-size: 17px; line-height: 1.7;">
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No content found.', 'smartcare' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
