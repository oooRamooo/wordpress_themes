<?php
/**
 * Theme functions.
 *
 * @package Tokidoki_Komeko
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TOKIDOKI_KOMEKO_VERSION', '1.0.31' );

function tokidoki_komeko_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'automatic-feed-links' );
	remove_theme_support( 'core-block-patterns' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'tokidoki-komeko' ),
			'footer'  => __( 'Footer Menu', 'tokidoki-komeko' ),
		)
	);
}
add_action( 'after_setup_theme', 'tokidoki_komeko_setup' );

function tokidoki_komeko_assets() {
	wp_enqueue_style(
		'tokidoki-komeko-swiper',
		'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
		array(),
		'11.2.10'
	);

	wp_enqueue_style(
		'tokidoki-komeko-main',
		get_theme_file_uri( '/assets/css/main.css' ),
		array( 'tokidoki-komeko-swiper' ),
		TOKIDOKI_KOMEKO_VERSION
	);

	wp_enqueue_script(
		'tokidoki-komeko-swiper',
		'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
		array(),
		'11.2.10',
		true
	);

	wp_enqueue_script(
		'tokidoki-komeko-gsap',
		'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js',
		array(),
		'3.12.5',
		true
	);

	wp_enqueue_script(
		'tokidoki-komeko-scrolltrigger',
		'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js',
		array( 'tokidoki-komeko-gsap' ),
		'3.12.5',
		true
	);

	wp_enqueue_script(
		'tokidoki-komeko-main',
		get_theme_file_uri( '/assets/js/main.js' ),
		array( 'tokidoki-komeko-swiper', 'tokidoki-komeko-gsap', 'tokidoki-komeko-scrolltrigger' ),
		TOKIDOKI_KOMEKO_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'tokidoki_komeko_assets' );

function tokidoki_komeko_excerpt_length() {
	return 42;
}
add_filter( 'excerpt_length', 'tokidoki_komeko_excerpt_length' );

function tokidoki_komeko_excerpt_more() {
	return '...';
}
add_filter( 'excerpt_more', 'tokidoki_komeko_excerpt_more' );

function tokidoki_komeko_asset( $path ) {
	return esc_url( get_theme_file_uri( '/assets/' . ltrim( $path, '/' ) ) );
}

function tokidoki_komeko_blog_caption( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$caption = function_exists( 'get_field' ) ? get_field( 'blog_caption', $post_id ) : get_post_meta( $post_id, 'blog_caption', true );

	if ( is_string( $caption ) && '' !== trim( $caption ) ) {
		return wp_strip_all_tags( $caption );
	}

	// Fall back to the post body so the front card stays useful without an ACF caption.
	$content = get_post_field( 'post_content', $post_id );
	$content = strip_shortcodes( $content );
	$content = wp_strip_all_tags( $content );

	return wp_trim_words( $content, tokidoki_komeko_excerpt_length(), tokidoki_komeko_excerpt_more() );
}

function tokidoki_komeko_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_tokidoki_blog_caption',
			'title'    => 'ブログ表示設定',
			'fields'   => array(
				array(
					'key'           => 'field_tokidoki_blog_caption',
					'label'         => 'フロント表示キャプション',
					'name'          => 'blog_caption',
					'type'          => 'textarea',
					'instructions'  => 'トップページやブログ一覧に表示する短い説明文です。未入力の場合は本文から自動で表示します。',
					'required'      => 0,
					'rows'          => 3,
					'new_lines'     => '',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'post',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'tokidoki_komeko_register_acf_fields' );

function tokidoki_komeko_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'tokidoki-komeko',
			array( 'label' => 'ときどき' )
		);
	}

	register_block_pattern(
		'tokidoki-komeko/post-note-box',
		array(
			'title'       => '補足ボックス',
			'description' => '営業日や注意事項などを薄い背景の囲みで表示します。',
			'categories'  => array( 'tokidoki-komeko', 'text' ),
			'keywords'    => array( '補足', 'ボックス', '営業日', 'お知らせ' ),
			'content'     => '<!-- wp:group {"className":"post-note-box","layout":{"type":"constrained"}} --><div class="wp-block-group post-note-box"><!-- wp:list --><ul><li>定休日：水・日曜日</li><li>臨時休業日：5月18日（土）</li><li>営業時間：10:00〜17:00（売り切れ次第終了）</li></ul><!-- /wp:list --></div><!-- /wp:group -->',
		)
	);

	register_block_pattern(
		'tokidoki-komeko/post-intro',
		array(
			'title'       => '投稿導入文',
			'description' => 'お知らせ記事の冒頭に使いやすい短い導入文です。',
			'categories'  => array( 'tokidoki-komeko' ),
			'keywords'    => array( '導入', '本文', 'あいさつ' ),
			'content'     => '<!-- wp:paragraph --><p>いつもときどき米粉の時間をご利用いただき、ありがとうございます。<br>〇月の営業日についてお知らせいたします。</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>今月は、通常の定休日に加え、イベント出店のため一部日程でお休みをいただきます。</p><!-- /wp:paragraph -->',
		)
	);

	register_block_pattern(
		'tokidoki-komeko/business-days-news',
		array(
			'title'       => '営業日のお知らせ',
			'description' => '営業日カレンダーや臨時休業のお知らせに使う構成です。',
			'categories'  => array( 'tokidoki-komeko' ),
			'keywords'    => array( '営業日', '休業', 'カレンダー' ),
			'content'     => '<!-- wp:paragraph --><p>いつもときどき米粉の時間をご利用いただき、ありがとうございます。<br>〇月の営業日についてお知らせいたします。</p><!-- /wp:paragraph --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">〇月の営業カレンダー</h3><!-- /wp:heading --><!-- wp:group {"className":"post-note-box","layout":{"type":"constrained"}} --><div class="wp-block-group post-note-box"><!-- wp:list --><ul><li>定休日：水・日曜日</li><li>臨時休業日：〇月〇日（〇）</li><li>営業時間：10:00〜17:00（売り切れ次第終了）</li></ul><!-- /wp:list --></div><!-- /wp:group --><!-- wp:paragraph --><p>ご来店の際は、営業日をご確認のうえお越しくださいませ。</p><!-- /wp:paragraph -->',
		)
	);

	register_block_pattern(
		'tokidoki-komeko/new-item-news',
		array(
			'title'       => '新商品のお知らせ',
			'description' => '季節商品や新商品の告知に使う構成です。',
			'categories'  => array( 'tokidoki-komeko' ),
			'keywords'    => array( '新商品', '季節商品', '販売' ),
			'content'     => '<!-- wp:paragraph --><p>季節の素材を使った新しいシフォンケーキができました。</p><!-- /wp:paragraph --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">〇〇のシフォン</h3><!-- /wp:heading --><!-- wp:paragraph --><p>ふんわり軽い米粉の生地に、〇〇のやさしい香りを合わせました。期間限定での販売です。</p><!-- /wp:paragraph --><!-- wp:group {"className":"post-note-box","layout":{"type":"constrained"}} --><div class="wp-block-group post-note-box"><!-- wp:list --><ul><li>販売期間：〇月〇日〜〇月〇日</li><li>価格：〇〇円</li><li>数量限定のため、売り切れ次第終了です</li></ul><!-- /wp:list --></div><!-- /wp:group -->',
		)
	);

	register_block_pattern(
		'tokidoki-komeko/daily-news',
		array(
			'title'       => '日々のこと',
			'description' => 'お店の日常や小さなお知らせに使う構成です。',
			'categories'  => array( 'tokidoki-komeko' ),
			'keywords'    => array( '日記', '日々', 'お店' ),
			'content'     => '<!-- wp:paragraph --><p>今日は工房で〇〇をしました。</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>季節の空気を感じながら、ひとつひとつ丁寧に焼き上げています。お近くにお越しの際は、ぜひお立ち寄りください。</p><!-- /wp:paragraph -->',
		)
	);
}
add_action( 'init', 'tokidoki_komeko_register_block_patterns' );

function tokidoki_komeko_news_url() {
	$posts_page_id = (int) get_option( 'page_for_posts' );

	if ( $posts_page_id > 0 ) {
		return get_permalink( $posts_page_id );
	}

	$page = get_page_by_path( 'news' );

	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}

	return home_url( '/' );
}

function tokidoki_komeko_products_url() {
	$template_pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template',
			'meta_value' => 'page-products.php',
			'number'     => 1,
		)
	);

	if ( ! empty( $template_pages ) ) {
		return get_permalink( $template_pages[0] );
	}

	$page = get_page_by_path( 'products' );

	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}

	return home_url( '/products/' );
}

function tokidoki_komeko_products() {
	return array(
		array( 'プレーンのシフォン', 'やさしい甘さの定番', '¥1,800', 'product-plain.svg', 'シンプルだからこそ、素材の良さが引き立つプレーン。きめ細かく、ふわっと軽い食感をお楽しみください。', 'basic', '佐賀県産米粉・九州産卵・九州産牛乳・てんさい糖' ),
		array( '紅茶のシフォン', '香り高いアールグレイ', '¥1,900', 'product-tea.svg', 'アールグレイの華やかな香りが広がる、上品な味わいのシフォンケーキです。', 'basic', '佐賀県産米粉・九州産卵・九州産牛乳・てんさい糖・アールグレイ' ),
		array( '抹茶あずきのシフォン', 'ほろ苦い抹茶と小豆', '¥2,100', 'product-matcha.svg', '嬉野産の抹茶を使用したほろ苦い生地に、やさしい甘さの小豆を合わせました。和の風味が楽しめる人気の一品です。', 'basic', '佐賀県産米粉・九州産卵・九州産牛乳・てんさい糖・嬉野抹茶・小豆' ),
		array( 'いちごのシフォン', '旬のいちごをたっぷりと', '¥2,200', 'product-strawberry.svg', '旬のいちごを生地にたっぷり練り込みました。甘酸っぱい香りとやさしいピンク色が春を感じさせます。', 'seasonal', '佐賀県産米粉・九州産卵・九州産牛乳・てんさい糖・いちご' ),
		array( 'かぼちゃのシフォン', '甘くてほっこり', '¥2,000', 'product-pumpkin.svg', '佐賀県産のかぼちゃをたっぷり使用した、やさしい甘さのシフォンケーキ。ほっこりとした味わいをお楽しみください。', 'seasonal', '佐賀県産米粉・九州産卵・九州産牛乳・てんさい糖・かぼちゃ' ),
		array( 'レモンのシフォン', '爽やかな香りと酸味', '¥2,000', 'product-lemon.svg', '軽やかなレモンの香りが広がる、後味のよいシフォンです。', 'seasonal', '佐賀県産米粉・九州産卵・九州産牛乳・てんさい糖・レモン' ),
	);
}

function tokidoki_komeko_default_menu() {
	$items = array(
		'home'      => array( home_url( '/' ), 'HOME', 'ホーム' ),
		'story'     => array( home_url( '/#story' ), 'STORY', 'ときどきの想い' ),
		'products'  => array( tokidoki_komeko_products_url(), 'LINEUP', '商品一覧' ),
		'news'      => array( tokidoki_komeko_news_url(), 'NEWS', 'お知らせ' ),
		'instagram' => array( home_url( '/#instagram' ), 'INSTAGRAM', 'インスタグラム' ),
		'access'    => array( home_url( '/#access' ), 'ACCESS', 'アクセス' ),
	);
	echo '<ul class="site-nav__list">';
	foreach ( $items as $key => $item ) {
		$is_current = false;

		if ( 'home' === $key ) {
			$is_current = is_front_page();
		} elseif ( 'products' === $key ) {
			$is_current = is_page_template( 'page-products.php' ) || is_page( 'products' );
		} elseif ( 'news' === $key ) {
			$is_current = is_home() || is_archive() || is_singular( 'post' ) || is_page( 'news' );
		}

		printf(
			'<li><a class="%4$s" href="%1$s"%5$s><span class="site-nav__en">%2$s</span><span class="site-nav__jp">%3$s</span></a></li>',
			esc_url( $item[0] ),
			esc_html( $item[1] ),
			esc_html( $item[2] ),
			$is_current ? 'is-current' : '',
			$is_current ? ' aria-current="page"' : ''
		);
	}
	echo '</ul>';
}

function tokidoki_komeko_breadcrumb() {
	if ( is_front_page() || ! function_exists( 'bcn_display' ) ) {
		return;
	}

	if ( is_singular( 'post' ) ) {
		echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'tokidoki-komeko' ) . '">';
		echo '<a href="' . esc_url( home_url( '/' ) ) . '">ホーム</a>';
		echo ' &gt; ';
		echo '<a href="' . esc_url( tokidoki_komeko_news_url() ) . '">お知らせ</a>';
		echo ' &gt; ';
		echo '<span>' . esc_html( get_the_title() ) . '</span>';
		echo '</nav>';
		return;
	}

	echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'tokidoki-komeko' ) . '">';
	bcn_display();
	echo '</nav>';
}

function tokidoki_komeko_breadcrumb_home_label( $title, $type ) {
	if ( is_array( $type ) && ( in_array( 'home', $type, true ) || in_array( 'main-home', $type, true ) ) ) {
		return 'ホーム';
	}

	return $title;
}
add_filter( 'bcn_breadcrumb_title', 'tokidoki_komeko_breadcrumb_home_label', 10, 2 );
