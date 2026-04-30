<?php
/**
 * Products page template.
 *
 * Template Name: 商品ページ
 * Template Post Type: page
 *
 * @package Tokidoki_Komeko
 */

get_header();
?>
<main class="site-main page-main products-page">
	<header class="products-hero">
		<?php tokidoki_komeko_breadcrumb(); ?>
		<div>
			<p class="eyebrow">LINEUP</p>
			<h1>商品一覧</h1>
		</div>
		<p>季節を味わう、しっとりふわふわのシフォンケーキ。<br>素材にこだわり、ひとつひとつ丁寧に焼き上げています。</p>
		<img src="<?php echo tokidoki_komeko_asset( 'images/flower_4.png' ); ?>" alt="" aria-hidden="true">
	</header>

	<section class="products-list" aria-label="商品一覧">
		<?php
		$item_query = new WP_Query(
			array(
				'post_type'      => 'item',
				'posts_per_page' => -1,
				'meta_key'       => 'item_id',
				'orderby'        => 'meta_value_num',
				'order'          => 'ASC',
			)
		);

		if ( $item_query->have_posts() ) :
			while ( $item_query->have_posts() ) :
				$item_query->the_post();
				$item_id        = function_exists( 'get_field' ) ? get_field( 'item_id' ) : get_post_meta( get_the_ID(), 'item_id', true );
				$item_sub_title = function_exists( 'get_field' ) ? get_field( 'item_sub_title' ) : get_post_meta( get_the_ID(), 'item_sub_title', true );
				$item_caption   = function_exists( 'get_field' ) ? get_field( 'item_caption' ) : get_post_meta( get_the_ID(), 'item_caption', true );
				$item_price     = function_exists( 'get_field' ) ? get_field( 'item_price' ) : get_post_meta( get_the_ID(), 'item_price', true );
				$ingredient     = function_exists( 'get_field' ) ? get_field( 'ingredient' ) : get_post_meta( get_the_ID(), 'ingredient', true );
				$product_id     = $item_id ? 'product-' . sanitize_title( $item_id ) : 'product-' . get_the_ID();
				?>
				<article id="<?php echo esc_attr( $product_id ); ?>" class="product-row">
					<div class="product-row__text">
						<?php if ( $item_id ) : ?>
							<span class="product-row__label"><?php echo esc_html( sprintf( 'No. %s', $item_id ) ); ?></span>
						<?php endif; ?>
						<h2><?php the_title(); ?></h2>
						<?php if ( $item_sub_title ) : ?>
							<p class="product-row__lead"><?php echo esc_html( $item_sub_title ); ?></p>
						<?php endif; ?>
						<?php if ( $item_caption ) : ?>
							<p><?php echo nl2br( esc_html( preg_replace( '/。(?!\s*(?:\r?\n|$))/u', "。\n", trim( $item_caption ) ) ) ); ?></p>
						<?php endif; ?>
						<?php if ( $ingredient ) : ?>
							<div class="product-row__ingredients">
								<p>主な材料</p>
								<p><?php echo esc_html( $ingredient ); ?></p>
							</div>
						<?php endif; ?>
						<?php if ( is_numeric( $item_price ) ) : ?>
							<p class="product-row__price"><?php echo esc_html( number_format( (float) $item_price ) . '円' ); ?></p>
						<?php elseif ( $item_price ) : ?>
							<p class="product-row__price"><?php echo esc_html( $item_price ); ?></p>
						<?php endif; ?>
					</div>
					<figure class="product-row__image">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'large' ); ?>
						<?php else : ?>
							<img src="<?php echo tokidoki_komeko_asset( 'images/product-plain.svg' ); ?>" alt="">
						<?php endif; ?>
					</figure>
				</article>
				<?php
			endwhile;
			wp_reset_postdata();
		else :
			?>
			<p class="empty-text">現在、商品は準備中です。</p>
		<?php endif; ?>
	</section>

	<div class="products-page__note">
		<img class="products-page__note-flower products-page__note-flower--left" src="<?php echo tokidoki_komeko_asset( 'images/flower_8.png' ); ?>" alt="" aria-hidden="true">
		<p>季節限定商品は、その時期の素材を使用しているため、販売期間が限られております。<br>詳しい販売スケジュールは「NEWS」ページをご確認ください。</p>
		<img class="products-page__note-flower products-page__note-flower--right" src="<?php echo tokidoki_komeko_asset( 'images/flower_8.png' ); ?>" alt="" aria-hidden="true">
	</div>

	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<?php if ( trim( get_the_content() ) ) : ?>
				<section class="single-post__content products-page__content">
					<?php the_content(); ?>
				</section>
			<?php endif; ?>
		<?php endwhile; ?>
	<?php endif; ?>
</main>
<?php
get_footer();
