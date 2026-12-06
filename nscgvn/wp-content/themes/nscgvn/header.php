<?php
/**
 * Header.
 *
 * @package nscgvn
 */

defined( 'ABSPATH' ) || exit;
$phone = nscgvn_opt( 'nsc_hotline' ) ?: nscgvn_opt( 'nsc_phone' );
$wc    = class_exists( 'WooCommerce' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#7a1f2b">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Chuyển tới nội dung', 'nscgvn' ); ?></a>

<?php if ( $topbar = nscgvn_opt( 'nsc_topbar' ) ) : ?>
<div class="topbar">
	<div class="container topbar__inner">
		<span><?php echo esc_html( $topbar ); ?></span>
		<?php if ( $phone ) : ?>
			<a href="tel:<?php echo esc_attr( nscgvn_tel( $phone ) ); ?>"><?php echo nscgvn_icon( 'phone' ); // phpcs:ignore ?> <?php echo esc_html( $phone ); ?></a>
		<?php endif; ?>
	</div>
</div>
<?php endif; ?>

<header class="site-header">
	<div class="container site-header__inner">
		<button class="nav-toggle" aria-controls="primary-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Mở menu', 'nscgvn' ); ?>">
			<?php echo nscgvn_icon( 'menu' ); // phpcs:ignore ?>
		</button>

		<div class="brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="brand__text" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="brand__mark"><?php echo nscgvn_icon( 'cross' ); // phpcs:ignore ?></span>
					<span>
						<strong><?php bloginfo( 'name' ); ?></strong>
						<small>nscgvn.com</small>
					</span>
				</a>
			<?php endif; ?>
		</div>

		<form class="header-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="hs"><?php esc_html_e( 'Tìm sách', 'nscgvn' ); ?></label>
			<input id="hs" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Tìm tên sách, tác giả…', 'nscgvn' ); ?>">
			<?php if ( $wc ) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
			<button type="submit" aria-label="<?php esc_attr_e( 'Tìm', 'nscgvn' ); ?>"><?php echo nscgvn_icon( 'search' ); // phpcs:ignore ?></button>
		</form>

		<div class="header-actions">
			<?php if ( $wc ) : ?>
				<a class="header-action" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="<?php esc_attr_e( 'Tài khoản', 'nscgvn' ); ?>">
					<?php echo nscgvn_icon( 'user' ); // phpcs:ignore ?>
				</a>
				<a class="header-action header-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Giỏ hàng', 'nscgvn' ); ?>">
					<?php echo nscgvn_icon( 'cart' ); // phpcs:ignore ?>
					<span class="cart-count" data-count="<?php echo esc_attr( nscgvn_cart_count() ); ?>"><?php echo esc_html( nscgvn_cart_count() ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>

	<nav id="primary-nav" class="primary-nav" aria-label="<?php esc_attr_e( 'Menu chính', 'nscgvn' ); ?>">
		<div class="container">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'fallback_cb'    => 'wp_page_menu',
					'depth'          => 2,
				)
			);
			?>
		</div>
	</nav>
</header>

<main id="main" class="site-main">
