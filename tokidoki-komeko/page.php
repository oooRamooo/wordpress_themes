<?php
/**
 * Page template.
 *
 * @package Tokidoki_Komeko
 */

get_header();
?>
<main class="site-main page-main">
	<?php tokidoki_komeko_breadcrumb(); ?>
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'single-post' ); ?>>
				<header class="single-post__header">
					<h1><?php the_title(); ?></h1>
				</header>
				<div class="single-post__content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	<?php endif; ?>
</main>
<?php
get_footer();

