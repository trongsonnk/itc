<?php
/**
 * Front page: hero, categories, featured / new / sale products, latest news, contact strip.
 *
 * @package nscgvn
 */

defined( 'ABSPATH' ) || exit;
get_header();

$wc       = class_exists( 'WooCommerce' );
$shop_url = $wc ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$hero_img = nscgvn_opt( 'nsc_hero_image' ) ? wp_get_attachment_image_url( (int) nscgvn_opt( 'nsc_hero_image' ), 'full' ) : '';
?>

<section class="hero"<?php echo $hero_img ? ' style="--hero-img:url(' . esc_url( $hero_img ) . ')"' : ''; ?>>
	<div class="container hero__inner">
		<blockquote class="hero__quote">
			<h1><?php echo esc_html( nscgvn_opt( 'nsc_hero_title' ) ); ?></h1>
			<cite><?php echo esc_html( nscgvn_opt( 'nsc_hero_verse' ) ); ?></cite>
		</blockquote>
		<p class="hero__text"><?php echo esc_html( nscgvn_opt( 'nsc_hero_text' ) ); ?></p>
		<a class="btn btn--gold" href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html( nscgvn_opt( 'nsc_hero_button' ) ); ?></a>
	</div>
</section>

<section class="features container">
	<div class="feature"><strong><?php esc_html_e( 'Giao hàng toàn quốc', 'nscgvn' ); ?></strong><span><?php esc_html_e( 'Đóng gói cẩn thận', 'nscgvn' ); ?></span></div>
	<div class="feature"><strong><?php esc_html_e( 'Thanh toán khi nhận', 'nscgvn' ); ?></strong><span><?php esc_html_e( 'COD hoặc chuyển khoản', 'nscgvn' ); ?></span></div>
	<div class="feature"><strong><?php esc_html_e( 'Giá ưu đãi cho giáo xứ', 'nscgvn' ); ?></strong><span><?php esc_html_e( 'Đặt số lượng lớn', 'nscgvn' ); ?></span></div>
	<div class="feature"><strong><?php esc_html_e( 'Sách có Imprimatur', 'nscgvn' ); ?></strong><span><?php esc_html_e( 'Nguồn phát hành chính thức', 'nscgvn' ); ?></span></div>
</section>

<?php if ( $wc ) : ?>
	<?php
	$cats = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => false,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			'number'     => 12,
		)
	);
	?>
	<?php if ( $cats && ! is_wp_error( $cats ) ) : ?>
	<section class="section container">
		<header class="section__head">
			<h2><?php esc_html_e( 'Danh mục', 'nscgvn' ); ?></h2>
		</header>
		<div class="cat-grid">
			<?php foreach ( $cats as $cat ) : ?>
				<?php $thumb_id = (int) get_term_meta( $cat->term_id, 'thumbnail_id', true ); ?>
				<a class="cat-card" href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
					<span class="cat-card__img">
						<?php
						if ( $thumb_id ) {
							echo wp_get_attachment_image( $thumb_id, 'thumbnail', false, array( 'loading' => 'lazy' ) );
						} else {
							echo nscgvn_icon( 'cross' ); // phpcs:ignore
						}
						?>
					</span>
					<span class="cat-card__name"><?php echo esc_html( $cat->name ); ?></span>
					<?php if ( $cat->count ) : ?>
						<small><?php echo esc_html( sprintf( _n( '%d sản phẩm', '%d sản phẩm', $cat->count, 'nscgvn' ), $cat->count ) ); ?></small>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php
	$blocks = array(
		array( __( 'Sách nổi bật', 'nscgvn' ), '[products limit="8" columns="4" visibility="featured"]', $shop_url ),
		array( __( 'Sách mới', 'nscgvn' ), '[products limit="8" columns="4" orderby="date" order="DESC"]', $shop_url . '?orderby=date' ),
		array( __( 'Đang khuyến mãi', 'nscgvn' ), '[products limit="4" columns="4" on_sale="true"]', $shop_url ),
	);
	foreach ( $blocks as $b ) :
		$html = do_shortcode( $b[1] );
		if ( false === strpos( $html, '<li' ) ) {
			continue; // skip empty block
		}
		?>
		<section class="section container">
			<header class="section__head">
				<h2><?php echo esc_html( $b[0] ); ?></h2>
				<a href="<?php echo esc_url( $b[2] ); ?>"><?php esc_html_e( 'Xem tất cả →', 'nscgvn' ); ?></a>
			</header>
			<?php echo $html; // phpcs:ignore -- WooCommerce output ?>
		</section>
	<?php endforeach; ?>
<?php endif; ?>

<?php
$news = new WP_Query(
	array(
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( $news->have_posts() ) :
	?>
	<section class="section section--alt">
		<div class="container">
			<header class="section__head">
				<h2><?php esc_html_e( 'Tin tức & Suy niệm', 'nscgvn' ); ?></h2>
				<?php if ( get_option( 'page_for_posts' ) ) : ?>
					<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'Xem tất cả →', 'nscgvn' ); ?></a>
				<?php endif; ?>
			</header>
			<div class="post-grid">
				<?php
				while ( $news->have_posts() ) :
					$news->the_post();
					nscgvn_post_card();
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
// Optional: content of the static front page (editable in admin) shown at the bottom.
while ( have_posts() ) :
	the_post();
	if ( trim( get_the_content() ) ) :
		?>
		<section class="section container entry-content"><?php the_content(); ?></section>
		<?php
	endif;
endwhile;
?>

<section class="contact-strip">
	<div class="container contact-strip__inner">
		<div>
			<h2><?php esc_html_e( 'Ghé thăm nhà sách', 'nscgvn' ); ?></h2>
			<?php nscgvn_contact_list(); ?>
		</div>
		<?php if ( $map = nscgvn_opt( 'nsc_map_embed' ) ) : ?>
			<iframe class="map" src="<?php echo esc_url( $map ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?php esc_attr_e( 'Bản đồ', 'nscgvn' ); ?>"></iframe>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
