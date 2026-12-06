<?php
/**
 * 404.
 *
 * @package nscgvn
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="container page-wrap error-404">
	<h1>404</h1>
	<p><?php esc_html_e( '“Hãy tìm thì sẽ thấy” (Mt 7,7) – nhưng trang này không còn nữa. Mời bạn tìm sách khác:', 'nscgvn' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Về trang chủ', 'nscgvn' ); ?></a></p>
</div>
<?php
get_footer();
