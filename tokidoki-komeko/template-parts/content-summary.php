<?php
/**
 * Post summary card.
 *
 * @package Tokidoki_Komeko
 */
?>
<article <?php post_class( 'post-card' ); ?>>
	<a href="<?php the_permalink(); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium' ); ?>
		<?php else : ?>
			<img class="post-card__fallback-image" src="<?php echo tokidoki_komeko_asset( 'images/logo_full_transparent.png' ); ?>" alt="">
		<?php endif; ?>
		<div class="post-card__body">
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
			<h2><?php the_title(); ?></h2>
			<p><?php echo esc_html( tokidoki_komeko_blog_caption() ); ?></p>
		</div>
	</a>
</article>
