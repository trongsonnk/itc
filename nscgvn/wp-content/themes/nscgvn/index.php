<?php
/**
 * Blog index, archives, search.
 *
 * @package nscgvn
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="container page-wrap has-sidebar">
	<div class="content">
		<header class="page-header">
			<?php if ( is_search() ) : ?>
				<h1><?php printf( esc_html__( 'Kết quả tìm kiếm: “%s”', 'nscgvn' ), esc_html( get_search_query() ) ); ?></h1>
			<?php elseif ( is_archive() ) : ?>
				<?php the_archive_title( '<h1>', '</h1>' ); ?>
				<?php the_archive_description( '<div class="archive-desc">', '</div>' ); ?>
			<?php else : ?>
				<h1><?php echo esc_html( get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Tin tức', 'nscgvn' ) ); ?></h1>
			<?php endif; ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					nscgvn_post_card();
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'prev_text' => '‹',
					'next_text' => '›',
				)
			);
			?>
		<?php else : ?>
			<p><?php esc_html_e( 'Chưa có nội dung phù hợp.', 'nscgvn' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
