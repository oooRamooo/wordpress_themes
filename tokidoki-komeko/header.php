<?php
/**
 * Header template.
 *
 * @package Tokidoki_Komeko
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="site-loader" aria-hidden="true">
	<div class="site-loader__logo">
		<span class="site-loader__mark"><img src="<?php echo tokidoki_komeko_asset( 'images/logo_illust_only.png' ); ?>" alt=""></span>
		<span class="site-loader__text">
			<?php
			$loader_text_svg = file_get_contents( get_theme_file_path( '/assets/images/logo_text_only_transparent.svg' ) );
			$loader_text_svg = preg_replace( '/<\?xml.*?\?>/i', '', $loader_text_svg );
			$loader_text_svg = preg_replace( '/<svg\s/i', '<svg class="site-loader__text-svg" aria-hidden="true" focusable="false" ', $loader_text_svg, 1 );
			echo $loader_text_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</span>
	</div>
</div>
<div id="top" class="site-shell">
	<header class="site-header">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?>">
			<img src="<?php echo tokidoki_komeko_asset( 'images/logo_horizontal.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>">
		</a>
		<button class="menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false">
			<span></span>
			<span></span>
			<span></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'tokidoki-komeko' ); ?></span>
		</button>
		<nav id="primary-menu" class="site-nav" aria-label="<?php esc_attr_e( 'Primary menu', 'tokidoki-komeko' ); ?>">
			<?php tokidoki_komeko_default_menu(); ?>
		</nav>
	</header>
