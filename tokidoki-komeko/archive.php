<?php
/**
 * Archive template.
 *
 * @package Tokidoki_Komeko
 */

get_header();
?>
<main class="site-main page-main">
	<?php tokidoki_komeko_breadcrumb(); ?>
	<div class="archive-header">
		<p class="eyebrow">NEWS</p>
		<h1><?php the_archive_title(); ?></h1>
		<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
	</div>
	<div class="post-list">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<?php get_template_part( 'template-parts/content', 'summary' ); ?>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p class="empty-text">記事がありません。</p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();

