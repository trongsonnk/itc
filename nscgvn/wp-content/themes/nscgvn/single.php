<?php
/**
 * Single post.
 *
 * @package nscgvn
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="container page-wrap has-sidebar">
	<div class="content">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'entry' ); ?>>
				<header class="entry-header">
					<h1><?php the_title(); ?></h1>
					<?php nscgvn_post_meta(); ?>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="entry-thumb"><?php the_post_thumbnail( 'large' ); ?></figure>
				<?php endif; ?>
				<div class="entry-content"><?php the_content(); ?></div>
				<?php wp_link_pages(); ?>
				<?php the_tags( '<p class="tags">', ' ', '</p>' ); ?>
			</article>
			<?php
			the_post_navigation(
				array(
					'prev_text' => '‹ %title',
					'next_text' => '%title ›',
				)
			);
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
