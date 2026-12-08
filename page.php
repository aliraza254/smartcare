<?php
/**
 * Smartcare Standard Page Template
 *
 * @package Smartcare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main class="svp">
	<div class="wrap" style="padding: 120px 22px 80px; min-height: 60vh;">
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="page-<?php the_ID(); ?>" <?php post_class(); ?>>
				<h1 style="font-size: clamp(32px, 5vw, 48px); margin-bottom: 24px; font-weight: 700;"><?php echo wp_kses_post( smartcare_ensure_aura_text( get_the_title() ) ); ?></h1>
				<div class="entry-content" style="color: #d6d6d8; font-size: 17px; line-height: 1.8;">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer(); ?>
