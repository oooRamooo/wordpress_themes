<?php
/**
 * Single post template.
 *
 * @package Tokidoki_Komeko
 */

get_header();
?>
<main class="site-main page-main">
	<?php tokidoki_komeko_breadcrumb(); ?>
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<header class="single-post__header">
				<div class="post-meta">
					<span><?php echo esc_html( wp_strip_all_tags( get_the_category_list( ', ' ) ) ); ?></span>
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
				</div>
				<h1><?php the_title(); ?></h1>
				<img class="single-post__header-flower" src="<?php echo tokidoki_komeko_asset( 'images/flower_4.png' ); ?>" alt="" aria-hidden="true">
			</header>
			<div class="single-post-layout">
				<div class="single-post-layout__main">
					<article <?php post_class( 'single-post' ); ?>>
						<div class="single-post__body">
							<div class="single-post__content">
								<?php the_content(); ?>
							</div>
							<?php if ( has_post_thumbnail() ) : ?>
								<figure class="single-post__image"><?php the_post_thumbnail( 'large' ); ?></figure>
							<?php else : ?>
								<figure class="single-post__image"><img class="single-post__fallback-image" src="<?php echo tokidoki_komeko_asset( 'images/logo_full_transparent.png' ); ?>" alt=""></figure>
							<?php endif; ?>
						</div>
					</article>
					<nav class="post-navigation">
						<div><?php previous_post_link( '%link', '前の記事へ' ); ?></div>
						<a class="post-navigation__index" href="<?php echo esc_url( tokidoki_komeko_news_url() ); ?>">一覧へ戻る</a>
						<div><?php next_post_link( '%link', '次の記事へ' ); ?></div>
					</nav>
				</div>
			</div>
		<?php endwhile; ?>
	<?php endif; ?>
</main>
<?php
get_footer();
