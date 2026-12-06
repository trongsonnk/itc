<?php
/**
 * Blog sidebar.
 *
 * @package nscgvn
 */

defined( 'ABSPATH' ) || exit;
?>
<aside class="sidebar">
	<?php if ( is_active_sidebar( 'sidebar-blog' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-blog' ); ?>
	<?php else : ?>
		<section class="widget">
			<h3 class="widget-title"><?php esc_html_e( 'Tìm kiếm', 'nscgvn' ); ?></h3>
			<?php get_search_form(); ?>
		</section>
		<section class="widget">
			<h3 class="widget-title"><?php esc_html_e( 'Chuyên mục', 'nscgvn' ); ?></h3>
			<ul><?php wp_list_categories( array( 'title_li' => '', 'hide_empty' => false ) ); ?></ul>
		</section>
	<?php endif; ?>
</aside>
