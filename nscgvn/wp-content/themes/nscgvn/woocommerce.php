<?php
/**
 * WooCommerce wrapper (shop, category, product pages).
 *
 * @package nscgvn
 */

defined( 'ABSPATH' ) || exit;
get_header();
$has_sidebar = ! is_product() && is_active_sidebar( 'sidebar-shop' );
?>
<div class="container page-wrap shop-wrap<?php echo $has_sidebar ? ' has-sidebar sidebar-left' : ''; ?>">
	<?php if ( $has_sidebar ) : ?>
		<aside class="sidebar"><?php dynamic_sidebar( 'sidebar-shop' ); ?></aside>
	<?php endif; ?>
	<div class="content">
		<?php woocommerce_content(); ?>
	</div>
</div>
<?php
get_footer();
