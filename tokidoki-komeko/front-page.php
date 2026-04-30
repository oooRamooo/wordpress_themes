<?php
/**
 * Front page template.
 *
 * @package Tokidoki_Komeko
 */

get_header();
?>
<main class="site-main">
	<section class="hero" aria-label="ときどき 米粉の時間">
		<div class="hero__copy">
			<p class="eyebrow">Rice flour chiffon cake</p>
			<h1><span>とろける優しさ、</span><span>米粉のシフォンケーキ。</span></h1>
			<p>ふわふわの食感と、やさしい甘さ。<br>その時間が、あなたの暮らしをそっと包み込みますように。</p>
			<div class="hero__actions">
				<a class="button hero__button" href="<?php echo esc_url( home_url( '/#story' ) ); ?>">ときどきの想いへ</a>
				<img class="flower-decoration hero__flower" src="<?php echo tokidoki_komeko_asset( 'images/flower_1.png' ); ?>" alt="" aria-hidden="true">
			</div>
		</div>
		<div class="hero__slider swiper">
			<div class="swiper-wrapper">
				<?php
				$hero_images = array( 'firstview1.png', 'firstview2.png' );
				foreach ( $hero_images as $image ) :
					?>
					<div class="swiper-slide">
						<img src="<?php echo tokidoki_komeko_asset( 'images/' . $image ); ?>" alt="">
					</div>
				<?php endforeach; ?>
			</div>
			<div class="swiper-pagination"></div>
		</div>
	</section>

	<section id="story" class="section story">
		<div class="story__grid">
			<div class="story__intro">
				<div class="section__heading">
					<p class="eyebrow">STORY</p>
					<h2>素材のやさしさを、まっすぐに。</h2>
				</div>
				<div class="story__text">
					<p>オイルフリーの体に優しい米粉シフォンケーキ。すべての食材の産地を明記し、安心をお届けします。</p>
					<p>自宅横の小さな工房で、ひとつひとつ丁寧に。あなたの「ほっとする時間」になりますように。</p>
				</div>
			</div>
			<div class="story__ingredients" aria-label="主な素材">
				<img src="<?php echo tokidoki_komeko_asset( 'images/story_section.png' ); ?>" alt="佐賀県産米粉、九州産卵、九州産牛乳、北海道産てんさい糖、オイルフリー">
			</div>
			<img class="story__photo" src="<?php echo tokidoki_komeko_asset( 'images/story_store.png' ); ?>" alt="小さな工房の外観">
			<div class="story__note">
				<img class="story__subtitle" src="<?php echo tokidoki_komeko_asset( 'images/subtitle_text_only.png' ); ?>" alt="小さな工房から、やさしさを。">
				<p>2026年5月、佐賀市の自宅横に小さなシフォンケーキ屋さんをオープンします。旬のフルーツや野菜を使った、ここでしか味わえない美味しさをお楽しみに。</p>
				<img class="flower-decoration story__flower" src="<?php echo tokidoki_komeko_asset( 'images/flower_8.png' ); ?>" alt="" aria-hidden="true">
			</div>
		</div>
	</section>

	<section id="lineup" class="section lineup">
		<div class="section__heading">
			<p class="eyebrow">LINEUP</p>
			<h2>季節を味わう、しっとりふわふわのシフォン。</h2>
		</div>
		<div class="product-grid product-grid--preview">
			<?php
			$item_query = new WP_Query(
				array(
					'post_type'      => 'item',
					'posts_per_page' => 5,
					'meta_key'       => 'item_id',
					'orderby'        => 'meta_value_num',
					'order'          => 'ASC',
				)
			);

			if ( $item_query->have_posts() ) :
				while ( $item_query->have_posts() ) :
					$item_query->the_post();
					$item_sub_title = function_exists( 'get_field' ) ? get_field( 'item_sub_title' ) : get_post_meta( get_the_ID(), 'item_sub_title', true );
				?>
				<article class="product-card product-card--lineup">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'medium_large' ); ?>
					<?php else : ?>
						<img src="<?php echo tokidoki_komeko_asset( 'images/product-plain.svg' ); ?>" alt="">
					<?php endif; ?>
					<div class="product-card__body">
						<h3><?php the_title(); ?></h3>
						<?php if ( $item_sub_title ) : ?>
							<p class="product-card__subtitle"><?php echo esc_html( $item_sub_title ); ?></p>
						<?php endif; ?>
					</div>
				</article>
				<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p class="empty-text">現在、商品は準備中です。</p>
			<?php endif; ?>
		</div>
		<p class="section__action"><a class="button" href="<?php echo esc_url( tokidoki_komeko_products_url() ); ?>">商品ページを見る</a></p>
	</section>

	<section id="news" class="section news-instagram">
		<?php
		// Blog cards use the post thumbnail first, then the site logo when no image is set.
		$news_fallback_image = tokidoki_komeko_asset( 'images/logo_full_transparent.png' );
		$instagram_images = array(
			array( esc_url( content_url( '/uploads/2026/04/stroberry_cake-300x200.png' ) ), '季節のいちごシフォン' ),
			array( esc_url( content_url( '/uploads/2026/04/plan_cake-300x200.png' ) ), '焼き上がったプレーンシフォン' ),
			array( tokidoki_komeko_asset( 'images/story_store.png' ), 'ときどき米粉のシフォンケーキ屋さんの店先' ),
			array( esc_url( content_url( '/uploads/2026/04/tea_cake-300x200.png' ) ), '紅茶のシフォンといちご' ),
			array( esc_url( content_url( '/uploads/2026/04/panpkin_cake-300x200.png' ) ), 'かぼちゃのシフォン' ),
			array( esc_url( content_url( '/uploads/2026/04/maccha_cake-300x200.png' ) ), '抹茶のシフォン' ),
		);
		?>
		<div class="news-panel">
			<div class="section__heading">
				<p class="eyebrow">NEWS</p>
			</div>
			<div class="news-list">
				<?php
				$news_query = new WP_Query(
					array(
						'post_type'           => 'post',
						'posts_per_page'      => 3,
						'ignore_sticky_posts' => true,
					)
				);
				if ( $news_query->have_posts() ) :
					while ( $news_query->have_posts() ) :
						$news_query->the_post();
						?>
						<article class="news-item">
							<a href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'thumbnail' ); ?>
								<?php else : ?>
									<img class="news-item__fallback-image" src="<?php echo esc_url( $news_fallback_image ); ?>" alt="">
								<?php endif; ?>
								<span class="news-item__body">
									<span class="news-item__meta">
										<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
										<span class="news-item__category"><?php echo esc_html( get_the_category_list( ', ' ) ? wp_strip_all_tags( get_the_category_list( ', ' ) ) : 'NEWS' ); ?></span>
									</span>
									<strong><?php the_title(); ?></strong>
									<span><?php echo esc_html( tokidoki_komeko_blog_caption() ); ?></span>
								</span>
							</a>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<p class="empty-text">現在、お知らせはありません。</p>
				<?php endif; ?>
			</div>
			<a class="button" href="<?php echo esc_url( tokidoki_komeko_news_url() ); ?>">お知らせ一覧を見る</a>
		</div>

		<div id="instagram" class="instagram-panel">
			<div class="section__heading">
				<p class="eyebrow">INSTAGRAM</p>
				<p class="instagram-panel__lead">最新情報はInstagramで更新しています</p>
				<img class="flower-decoration instagram-panel__flower" src="<?php echo tokidoki_komeko_asset( 'images/flower_4.png' ); ?>" alt="" aria-hidden="true">
			</div>
			<div class="instagram-grid">
				<?php foreach ( $instagram_images as $image ) : ?>
					<img src="<?php echo esc_url( $image[0] ); ?>" alt="<?php echo esc_attr( $image[1] ); ?>">
				<?php endforeach; ?>
			</div>
			<a class="button instagram-button" href="https://www.instagram.com/tokidoki_komekonojikan/" target="_blank" rel="noopener noreferrer" aria-label="Instagramをフォローする">
				<img class="instagram-button__icon" src="<?php echo tokidoki_komeko_asset( 'images/instagram_internet_media_network_social_icon_123258.svg' ); ?>" alt="" aria-hidden="true">
				<span>Instagramをフォローする</span>
			</a>
		</div>
	</section>

	<section id="access" class="section access">
		<div class="access__grid">
			<div class="access__content">
				<div class="section__heading access__heading">
					<p class="eyebrow">ACCESS</p>
					<img class="access__heading-icon" src="<?php echo tokidoki_komeko_asset( 'images/icon_5.png' ); ?>" alt="" aria-hidden="true">
				</div>
				<dl class="access__info">
					<div class="access__row">
						<dt>
							<img class="access__icon" src="<?php echo tokidoki_komeko_asset( 'images/icon_1.png' ); ?>" alt="" aria-hidden="true">
							住所
						</dt>
						<dd>〒840-xxxx<br>佐賀県佐賀市○○町○丁目123-4</dd>
					</div>
					<div class="access__row">
						<dt>
							<img class="access__icon" src="<?php echo tokidoki_komeko_asset( 'images/icon_2.png' ); ?>" alt="" aria-hidden="true">
							営業時間
						</dt>
						<dd>10:00 - 17:00</dd>
					</div>
					<div class="access__row">
						<dt>
							<img class="access__icon" src="<?php echo tokidoki_komeko_asset( 'images/icon_3.png' ); ?>" alt="" aria-hidden="true">
							営業日
						</dt>
						<dd>木・金・土曜日</dd>
					</div>
					<div class="access__row">
						<dt>
							<img class="access__icon" src="<?php echo tokidoki_komeko_asset( 'images/icon_4.png' ); ?>" alt="" aria-hidden="true">
							駐車場
						</dt>
						<dd>2台（店舗横）</dd>
					</div>
				</dl>
			</div>
			<div class="access__map-wrap">
				<a class="access__map-link" href="https://maps.app.goo.gl/NWagR48ZUupmEnSg9" target="_blank" rel="noopener noreferrer" aria-label="Google マップで店舗周辺を見る">
					<iframe class="access__map access__map-frame" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3336.256259488773!2d130.2911666!3d33.2597829!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3541cb884e2918a7%3A0x2c1ff707028e4b6e!2zQVRUUkFFTlRFIOOCouODiOODqeOCqOODs-ODhg!5e0!3m2!1sja!2sjp!4v1777452852938!5m2!1sja!2sjp" title="店舗周辺地図" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
				</a>
				<p class="access__note">※ナビでお越しの際は「佐賀市○○町○丁目123-4」とご入力ください。</p>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
