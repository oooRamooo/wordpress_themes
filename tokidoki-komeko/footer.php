<?php
/**
 * Footer template.
 *
 * @package Tokidoki_Komeko
 */
?>
	<footer class="site-footer">
		<div class="site-footer__brand">
			<img src="<?php echo tokidoki_komeko_asset( 'images/logo_horizontal.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>">
		</div>
		<p class="site-footer__message">オイルフリーの体に優しい<br>米粉シフォンケーキ</p>
		<nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Footer menu', 'tokidoki-komeko' ); ?>">
			<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">プライバシーポリシー</a>
			<a href="<?php echo esc_url( home_url( '/legal/' ) ); ?>">特定商取引法に基づく表記</a>
		</nav>
		<a class="site-footer__instagram" href="https://www.instagram.com/tokidoki_komekonojikan/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
			<img src="<?php echo tokidoki_komeko_asset( 'images/instagram_internet_media_network_social_icon_123258.svg' ); ?>" alt="" aria-hidden="true">
		</a>
	</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
