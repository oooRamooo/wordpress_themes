<?php
/**
 * News page template.
 *
 * @package Tokidoki_Komeko
 */

get_header();

$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$current_category = isset( $_GET['category_name'] ) ? sanitize_key( wp_unslash( $_GET['category_name'] ) ) : '';
$news_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => (int) get_option( 'posts_per_page' ),
		'paged'               => $paged,
		'category_name'       => $current_category,
		'ignore_sticky_posts' => true,
	)
);
?>
<main class="site-main page-main news-archive-page">
	<?php tokidoki_komeko_breadcrumb(); ?>
	<div class="archive-header news-archive-header">
		<h1>お知らせ</h1>
		<p class="eyebrow">News</p>
		<img class="news-archive-header__flower" src="<?php echo tokidoki_komeko_asset( 'images/flower_4.png' ); ?>" alt="" aria-hidden="true">
	</div>
	<nav class="news-category-nav" aria-label="お知らせカテゴリ">
		<a class="<?php echo $current_category ? '' : 'is-current'; ?>" href="<?php echo esc_url( tokidoki_komeko_news_url() ); ?>"<?php echo $current_category ? '' : ' aria-current="page"'; ?>>すべて</a>
		<?php
		$news_categories = array(
			'notice'   => 'お知らせ',
			'new_item' => '新商品',
			'daily'    => '日々のこと',
		);
		?>
		<?php foreach ( $news_categories as $slug => $label ) : ?>
			<a class="<?php echo $current_category === $slug ? 'is-current' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'category_name', $slug, tokidoki_komeko_news_url() ) ); ?>"<?php echo $current_category === $slug ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
	</nav>
	<div class="post-list news-card-list">
		<?php if ( $news_query->have_posts() ) : ?>
			<?php while ( $news_query->have_posts() ) : ?>
				<?php $news_query->the_post(); ?>
				<article <?php post_class( 'post-card news-card' ); ?>>
					<a href="<?php the_permalink(); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'medium_large' ); ?>
						<?php else : ?>
							<img class="post-card__fallback-image" src="<?php echo tokidoki_komeko_asset( 'images/logo_full_transparent.png' ); ?>" alt="">
						<?php endif; ?>
						<div class="post-card__body">
							<div class="news-card__meta">
								<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
								<span><?php echo esc_html( get_the_category_list( ', ' ) ? wp_strip_all_tags( get_the_category_list( ', ' ) ) : 'お知らせ' ); ?></span>
							</div>
							<h2><?php the_title(); ?></h2>
							<p><?php echo esc_html( tokidoki_komeko_blog_caption() ); ?></p>
							<span class="news-card__more">READ MORE</span>
						</div>
					</a>
				</article>
			<?php endwhile; ?>
			<?php
			$pagination = paginate_links(
				array(
					'current'   => $paged,
					'total'     => $news_query->max_num_pages,
					'prev_text' => '‹',
					'next_text' => '›',
					'add_args'  => $current_category ? array( 'category_name' => $current_category ) : false,
				)
			);
			?>
			<?php if ( $pagination ) : ?>
				<nav class="pagination" aria-label="<?php esc_attr_e( 'Posts pagination', 'tokidoki-komeko' ); ?>">
					<?php echo wp_kses_post( $pagination ); ?>
				</nav>
			<?php endif; ?>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p class="empty-text">記事がありません。</p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
