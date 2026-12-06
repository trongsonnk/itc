<?php
/**
 * Page.
 *
 * @package nscgvn
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="container page-wrap">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'entry' ); ?>>
			<?php if ( ! ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) ) : ?>
				<header class="entry-header"><h1><?php the_title(); ?></h1></header>
			<?php endif; ?>
			<div class="entry-content"><?php the_content(); ?></div>
		</article>
		<?php
	endwhile;
	?>
</div>
<?php
get_footer();
