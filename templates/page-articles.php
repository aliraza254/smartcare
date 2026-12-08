<?php
/**
 * Template Name: Articles Template
 * Description: Dynamic articles collection and blog archive template with ACF controls.
 *
 * @package Smartcare
 */

get_header();

// Determine the page ID for ACF fields (handles both is_home() posts page and standard page)
$page_id = get_queried_object_id();
if ( ! $page_id || is_home() ) {
	$posts_page_id = (int) get_option( 'page_for_posts' );
	if ( $posts_page_id > 0 ) {
		$page_id = $posts_page_id;
	} else {
		$articles_page = get_page_by_path( 'articles' );
		if ( $articles_page ) {
			$page_id = $articles_page->ID;
		}
	}
}

// ACF Fields - Zero Fallback Policy
$hero_eyebrow    = get_field( 'article_hero_eyebrow', $page_id );
$hero_heading    = get_field( 'article_hero_heading', $page_id );
$hero_lead       = get_field( 'article_hero_lead', $page_id );

// Fallbacks for category/tag archive or if heading is empty
if ( is_category() ) {
	$cat_title    = single_cat_title( '', false );
	$hero_eyebrow = __( 'Category', 'smartcare' );
	$hero_heading = $cat_title;
} elseif ( is_tag() ) {
	$tag_title    = single_tag_title( '', false );
	$hero_eyebrow = __( 'Tag', 'smartcare' );
	$hero_heading = $tag_title;
} elseif ( empty( $hero_heading ) ) {
	$hero_eyebrow = ! empty( $hero_eyebrow ) ? $hero_eyebrow : __( 'Articles', 'smartcare' );
	$hero_heading = ( $page_id && get_the_title( $page_id ) ) ? get_the_title( $page_id ) : __( 'Smart laundry tips & guides', 'smartcare' );
}

$posts_per_page  = get_field( 'article_posts_per_page', $page_id );
$posts_per_page  = ! empty( $posts_per_page ) ? intval( $posts_per_page ) : 12;
$category_filter = get_field( 'article_category_filter', $page_id );
$order_by        = get_field( 'article_order_by', $page_id );
$order_by        = ! empty( $order_by ) ? $order_by : 'date';
$order_dir       = get_field( 'article_order_direction', $page_id );
$order_dir       = ! empty( $order_dir ) ? $order_dir : 'DESC';

$news_heading    = get_field( 'article_news_heading', $page_id );
$news_lead       = get_field( 'article_news_lead', $page_id );
$news_shortcode  = get_field( 'article_news_shortcode', $page_id );
$news_note       = get_field( 'article_news_note', $page_id );
?>

<main class="sva">
	<?php if ( ! empty( $hero_eyebrow ) || ! empty( $hero_heading ) || ! empty( $hero_lead ) ) : ?>
		<section class="sva-hero">
			<span class="sva-orb" style="top:-120px;left:-40px"></span>
			<span class="sva-orb" style="bottom:-130px;right:-40px"></span>
			<div class="wrap">
				<?php if ( ! empty( $hero_eyebrow ) ) : ?>
					<span class="eyebrow"><?php echo esc_html( $hero_eyebrow ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $hero_heading ) ) : ?>
					<h1><?php echo wp_kses_post( smartcare_ensure_aura_text( $hero_heading ) ); ?></h1>
				<?php endif; ?>

				<?php if ( ! empty( $hero_lead ) ) : ?>
					<p><?php echo esc_html( $hero_lead ); ?></p>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
	// Query posts dynamically
	$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : ( ( get_query_var( 'page' ) ) ? get_query_var( 'page' ) : 1 );
	$args  = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => $posts_per_page,
		'paged'          => $paged,
		'orderby'        => $order_by,
		'order'          => $order_dir,
	);

	if ( is_category() ) {
		$args['cat'] = get_queried_object_id();
	} elseif ( is_tag() ) {
		$args['tag_id'] = get_queried_object_id();
	} elseif ( ! empty( $category_filter ) && is_array( $category_filter ) ) {
		$args['category__in'] = $category_filter;
	}

	$query = new WP_Query( $args );

	if ( $query->have_posts() ) :
	?>
		<section class="sva-sec">
			<div class="wrap">
				<div class="sva-grid">
					<?php
					$idx = 0;
					while ( $query->have_posts() ) :
						$query->the_post();
						$delay_class = '';
						$mod         = $idx % 3;
						if ( $mod === 1 ) {
							$delay_class = ' d1';
						} elseif ( $mod === 2 ) {
							$delay_class = ' d2';
						}

						// Post categories
						$categories = get_the_category();
						$cat_name   = ! empty( $categories ) ? $categories[0]->name : '';

						// Excerpt or trimmed content
						$excerpt = get_the_excerpt();
						if ( empty( $excerpt ) ) {
							$excerpt = wp_trim_words( get_the_content(), 22, '...' );
						}
					?>
						<a class="sva-card reveal<?php echo esc_attr( $delay_class ); ?>" href="<?php the_permalink(); ?>">
							<div class="sva-ph">
								<?php if ( ! empty( $cat_name ) ) : ?>
									<span class="sva-tag"><?php echo esc_html( $cat_name ); ?></span>
								<?php endif; ?>

								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ) ); ?>
								<?php else : ?>
									<div style="width:100%;height:100%;background:linear-gradient(135deg,#e8e8ec,#f4f4f6)"></div>
								<?php endif; ?>
							</div>

							<div class="sva-body">
								<?php if ( ! empty( $cat_name ) ) : ?>
									<div class="sva-meta"><?php echo esc_html( $cat_name ); ?></div>
								<?php endif; ?>

								<h3><?php the_title(); ?></h3>

								<?php if ( ! empty( $excerpt ) ) : ?>
									<p><?php echo esc_html( $excerpt ); ?></p>
								<?php endif; ?>

								<span class="sva-read"><?php esc_html_e( 'Read more', 'smartcare' ); ?> &rsaquo;</span>
							</div>
						</a>
					<?php
						$idx++;
					endwhile;
					wp_reset_postdata();
					?>
				</div>

				<?php
				$total_pages = $query->max_num_pages;
				if ( $total_pages > 1 ) :
				?>
					<div class="sva-pagination" style="display:flex;justify-content:center;gap:10px;margin-top:40px;">
						<?php
						echo paginate_links( array(
							'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
							'format'    => '?paged=%#%',
							'current'   => max( 1, $paged ),
							'total'     => $total_pages,
							'prev_text' => '&lsaquo; ' . __( 'Previous', 'smartcare' ),
							'next_text' => __( 'Next', 'smartcare' ) . ' &rsaquo;',
							'type'      => 'plain',
						) );
						?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $news_heading ) || ! empty( $news_lead ) || ! empty( $news_shortcode ) ) : ?>
		<section class="sva-sec dark">
			<div class="wrap">
				<div class="sva-news reveal">
					<?php if ( ! empty( $news_heading ) ) : ?>
						<h2><?php echo wp_kses_post( $news_heading ); ?></h2>
					<?php endif; ?>

					<?php if ( ! empty( $news_lead ) ) : ?>
						<p><?php echo esc_html( $news_lead ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $news_shortcode ) ) : ?>
						<div class="sva-form-shortcode">
							<?php echo do_shortcode( $news_shortcode ); ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $news_note ) ) : ?>
						<small><?php echo esc_html( $news_note ); ?></small>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
get_footer();
