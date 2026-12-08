<?php
/**
 * The template for displaying all single posts
 *
 * Scoped dark luxury aesthetic matching Smartcare brand design system.
 *
 * @package Smartcare
 */

get_header();

while ( have_posts() ) :
	the_post();

	// Calculate reading time dynamically
	$raw_content = get_the_content();
	$word_count  = str_word_count( wp_strip_all_tags( $raw_content ) );
	$read_time   = max( 1, (int) ceil( $word_count / 200 ) );

	// Categories & Primary Taxonomy
	$categories  = get_the_category();
	$primary_cat = ! empty( $categories ) ? $categories[0] : null;

	// Post Metadata
	$post_date_iso = get_the_date( 'c' );
	$post_date_fmt = get_the_date( 'F j, Y' );
	$post_url      = get_permalink();
	$post_title    = get_the_title();
	$encoded_url   = rawurlencode( $post_url );
	$encoded_title = rawurlencode( $post_title );

	// Author info
	$author_name = get_the_author();
	if ( empty( $author_name ) || in_array( strtolower( $author_name ), array( 'admin', 'larry wee' ), true ) ) {
		$author_name = 'Smartvard Team';
	}
?>

<!-- Reading Progress Bar -->
<div class="sv-reading-progress" id="svReadingProgress" aria-hidden="true"></div>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'sv-single-post' ); ?>>

	<!-- Header Hero Section -->
	<header class="sv-post-hero">
		<div class="wrap">
			<!-- Top Breadcrumb & Back Bar -->
			<div class="sv-post-topbar">
				<a href="<?php echo esc_url( home_url( '/articles/' ) ); ?>" class="sv-back-link">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<line x1="19" y1="12" x2="5" y2="12"></line>
						<polyline points="12 19 5 12 12 5"></polyline>
					</svg>
					<span><?php esc_html_e( 'All Articles', 'smartcare' ); ?></span>
				</a>

				<?php if ( $primary_cat ) : ?>
					<a href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>" class="sv-cat-pill">
						<span><?php echo esc_html( $primary_cat->name ); ?></span>
					</a>
				<?php endif; ?>
			</div>

			<!-- Main Title -->
			<h1 class="sv-post-title"><?php echo wp_kses_post( smartcare_ensure_aura_text( $post_title ) ); ?></h1>

			<!-- Meta & Action Bar -->
			<div class="sv-post-meta-row">
				<div class="sv-meta-left">
					<div class="sv-author-badge">
						<div class="sv-author-avatar">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
								<circle cx="12" cy="7" r="4"></circle>
							</svg>
						</div>
						<div class="sv-author-text">
							<span class="sv-author-name"><?php echo esc_html( $author_name ); ?></span>
							<span class="sv-author-role"><?php esc_html_e( 'Smart Living Specialist', 'smartcare' ); ?></span>
						</div>
					</div>

					<div class="sv-meta-divider" aria-hidden="true"></div>

					<time class="sv-meta-date" datetime="<?php echo esc_attr( $post_date_iso ); ?>">
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
							<line x1="16" y1="2" x2="16" y2="6"></line>
							<line x1="8" y1="2" x2="8" y2="6"></line>
							<line x1="3" y1="10" x2="21" y2="10"></line>
						</svg>
						<span><?php echo esc_html( $post_date_fmt ); ?></span>
					</time>

					<div class="sv-meta-divider" aria-hidden="true"></div>

					<span class="sv-meta-readtime">
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<circle cx="12" cy="12" r="10"></circle>
							<polyline points="12 6 12 12 16 14"></polyline>
						</svg>
						<span><?php echo esc_html( sprintf( __( '%d min read', 'smartcare' ), $read_time ) ); ?></span>
					</span>
				</div>

				<div class="sv-meta-share">
					<button type="button" class="sv-share-btn sv-copy-btn" data-url="<?php echo esc_url( $post_url ); ?>" aria-label="<?php esc_attr_e( 'Copy article link', 'smartcare' ); ?>">
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
							<path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
						</svg>
						<span class="sv-btn-text"><?php esc_html_e( 'Copy Link', 'smartcare' ); ?></span>
					</button>

					<a href="https://api.whatsapp.com/send?text=<?php echo esc_attr( $encoded_title . '%20' . $encoded_url ); ?>" target="_blank" rel="noopener noreferrer" class="sv-share-btn sv-share-whatsapp" aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'smartcare' ); ?>">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
							<path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"></path>
						</svg>
					</a>
				</div>
			</div>
		</div>
	</header>

	<!-- Featured Image Showcase -->
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="sv-post-media">
			<div class="wrap">
				<div class="sv-media-frame">
					<span class="sv-media-aura" aria-hidden="true"></span>
					<?php the_post_thumbnail( 'full', array(
						'class'   => 'sv-featured-img',
						'loading' => 'eager',
						'alt'     => esc_attr( $post_title ),
					) ); ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<!-- Article Body Typography -->
	<section class="sv-post-body-sec">
		<div class="wrap">
			<div class="sv-post-content-container">
				
				<div class="sv-article-body">
					<?php the_content(); ?>
				</div>

				<!-- Post Tags & Share Footer -->
				<footer class="sv-post-footer-bar">
					<?php
					$tags = get_the_tags();
					if ( ! empty( $tags ) ) :
					?>
						<div class="sv-post-tags">
							<span class="sv-tag-title"><?php esc_html_e( 'Topics:', 'smartcare' ); ?></span>
							<div class="sv-tag-list">
								<?php foreach ( $tags as $tag ) : ?>
									<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="sv-tag-item">
										#<?php echo esc_html( $tag->name ); ?>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>

					<div class="sv-post-share-bottom">
						<span class="sv-share-label"><?php esc_html_e( 'Share this guide:', 'smartcare' ); ?></span>
						<div class="sv-share-actions">
							<button type="button" class="sv-share-btn sv-copy-btn" data-url="<?php echo esc_url( $post_url ); ?>">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
									<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
									<path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
								</svg>
								<span><?php esc_html_e( 'Copy Link', 'smartcare' ); ?></span>
							</button>

							<a href="https://api.whatsapp.com/send?text=<?php echo esc_attr( $encoded_title . '%20' . $encoded_url ); ?>" target="_blank" rel="noopener noreferrer" class="sv-share-btn sv-share-whatsapp" title="<?php esc_attr_e( 'WhatsApp', 'smartcare' ); ?>">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
									<path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"></path>
								</svg>
								<span>WhatsApp</span>
							</a>

							<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $encoded_url ); ?>" target="_blank" rel="noopener noreferrer" class="sv-share-btn" title="<?php esc_attr_e( 'Facebook', 'smartcare' ); ?>">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
									<path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"></path>
								</svg>
							</a>

							<a href="https://www.instagram.com/178smartcare/" target="_blank" rel="noopener noreferrer" class="sv-share-btn sv-share-instagram" title="<?php esc_attr_e( 'Instagram', 'smartcare' ); ?>">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
									<rect x="2" y="2" width="20" height="20" rx="5"></rect>
									<circle cx="12" cy="12" r="4"></circle>
									<line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
								</svg>
							</a>
						</div>
					</div>
				</footer>

				<!-- Author Bio Card -->
				<div class="sv-author-card">
					<div class="sv-author-card-avatar">
						<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
							<circle cx="12" cy="7" r="4"></circle>
						</svg>
					</div>
					<div class="sv-author-card-content">
						<div class="sv-author-card-header">
							<span class="sv-author-card-name"><?php echo esc_html( $author_name ); ?></span>
							<span class="sv-author-card-tag"><?php esc_html_e( 'Smart Living Editorial Team', 'smartcare' ); ?></span>
						</div>
						<p class="sv-author-card-bio">
							<?php esc_html_e( "Written and verified by Smartcare's Singapore-based indoor laundry and home automation specialists. We engineer solar-heat drying systems and provide expert advice for HDB, BTO, and condominium homeowners.", 'smartcare' ); ?>
						</p>
					</div>
				</div>

				<!-- Adjacent Post Navigation -->
				<?php
				$prev_post = get_previous_post();
				$next_post = get_next_post();
				if ( ! empty( $prev_post ) || ! empty( $next_post ) ) :
				?>
					<nav class="sv-adjacent-nav" aria-label="<?php esc_attr_e( 'Article Navigation', 'smartcare' ); ?>">
						<?php if ( ! empty( $prev_post ) ) : ?>
							<a href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>" class="sv-adj-card sv-adj-prev">
								<span class="sv-adj-label">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
									<?php esc_html_e( 'Previous Article', 'smartcare' ); ?>
								</span>
								<span class="sv-adj-title"><?php echo esc_html( get_the_title( $prev_post->ID ) ); ?></span>
							</a>
						<?php else : ?>
							<div class="sv-adj-card sv-adj-empty"></div>
						<?php endif; ?>

						<?php if ( ! empty( $next_post ) ) : ?>
							<a href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>" class="sv-adj-card sv-adj-next">
								<span class="sv-adj-label">
									<?php esc_html_e( 'Next Article', 'smartcare' ); ?>
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
								</span>
								<span class="sv-adj-title"><?php echo esc_html( get_the_title( $next_post->ID ) ); ?></span>
							</a>
						<?php else : ?>
							<div class="sv-adj-card sv-adj-empty"></div>
						<?php endif; ?>
					</nav>
				<?php endif; ?>

			</div>
		</div>
	</section>

</article>

<?php
	// Related Articles Section (Query 3 articles, prefer same category)
	$current_id   = get_the_ID();
	$related_args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'post__not_in'   => array( $current_id ),
	);

	if ( $primary_cat ) {
		$related_args['category__in'] = array( $primary_cat->term_id );
	}

	$related_query = new WP_Query( $related_args );

	// Fallback to recent posts if category has fewer than 3
	if ( $related_query->post_count < 3 ) {
		$fallback_args = array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 3,
			'post__not_in'   => array( $current_id ),
		);
		$related_query = new WP_Query( $fallback_args );
	}

	if ( $related_query->have_posts() ) :
?>
	<section class="sv-related-section">
		<div class="wrap">
			<div class="sv-related-header">
				<span class="sv-related-eyebrow"><?php esc_html_e( 'EXPLORE MORE', 'smartcare' ); ?></span>
				<h2 class="sv-related-title"><?php esc_html_e( 'Related Articles & Guides', 'smartcare' ); ?></h2>
			</div>

			<div class="sva-grid sv-related-grid">
				<?php
				$rel_idx = 0;
				while ( $related_query->have_posts() ) :
					$related_query->the_post();
					$rel_cats     = get_the_category();
					$rel_cat_name = ! empty( $rel_cats ) ? $rel_cats[0]->name : '';
					$rel_excerpt  = get_the_excerpt();
					if ( empty( $rel_excerpt ) ) {
						$rel_excerpt = wp_trim_words( get_the_content(), 20, '...' );
					}
				?>
					<a class="sva-card" href="<?php the_permalink(); ?>">
						<div class="sva-ph">
							<?php if ( ! empty( $rel_cat_name ) ) : ?>
								<span class="sva-tag"><?php echo esc_html( $rel_cat_name ); ?></span>
							<?php endif; ?>

							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ) ); ?>
							<?php else : ?>
								<div style="width:100%;height:100%;background:linear-gradient(135deg,#1f1f1f,#2a2a2a)"></div>
							<?php endif; ?>
						</div>

						<div class="sva-body">
							<?php if ( ! empty( $rel_cat_name ) ) : ?>
								<div class="sva-meta"><?php echo esc_html( $rel_cat_name ); ?></div>
							<?php endif; ?>

							<h3><?php the_title(); ?></h3>

							<?php if ( ! empty( $rel_excerpt ) ) : ?>
								<p><?php echo esc_html( $rel_excerpt ); ?></p>
							<?php endif; ?>

							<span class="sva-read"><?php esc_html_e( 'Read guide', 'smartcare' ); ?> &rsaquo;</span>
						</div>
					</a>
				<?php
					$rel_idx++;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<!-- Copy Link Toast Notification -->
<div class="sv-toast" id="svCopyToast" role="alert" aria-live="polite">
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
		<polyline points="20 6 9 17 4 12"></polyline>
	</svg>
	<span><?php esc_html_e( 'Article link copied to clipboard!', 'smartcare' ); ?></span>
</div>

<?php
endwhile;

get_footer();
