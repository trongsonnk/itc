<?php
/**
 * NSCGVN theme functions.
 *
 * @package nscgvn
 */

defined( 'ABSPATH' ) || exit;

define( 'NSCGVN_VERSION', '1.0.0' );
define( 'NSCGVN_DIR', get_template_directory() );
define( 'NSCGVN_URI', get_template_directory_uri() );

require NSCGVN_DIR . '/inc/customizer.php';
require NSCGVN_DIR . '/inc/template-tags.php';
require NSCGVN_DIR . '/inc/woocommerce.php';

/**
 * Theme setup.
 */
function nscgvn_setup() {
	load_theme_textdomain( 'nscgvn', NSCGVN_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 360,
			'single_image_width'    => 600,
			'product_grid'          => array(
				'default_rows'    => 4,
				'min_rows'        => 1,
				'default_columns' => 4,
				'min_columns'     => 2,
				'max_columns'     => 5,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	add_image_size( 'nscgvn-card', 600, 400, true );

	register_nav_menus(
		array(
			'primary' => __( 'Menu chính', 'nscgvn' ),
			'footer'  => __( 'Menu chân trang', 'nscgvn' ),
		)
	);
}
add_action( 'after_setup_theme', 'nscgvn_setup' );

/**
 * Widget areas.
 */
function nscgvn_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Thanh bên Tin tức', 'nscgvn' ),
			'id'            => 'sidebar-blog',
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
	register_sidebar(
		array(
			'name'          => __( 'Thanh bên Cửa hàng', 'nscgvn' ),
			'id'            => 'sidebar-shop',
			'description'   => __( 'Bộ lọc danh mục, giá… trên trang cửa hàng.', 'nscgvn' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'nscgvn_widgets_init' );

/**
 * Assets.
 */
function nscgvn_assets() {
	wp_enqueue_style(
		'nscgvn-fonts',
		'https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Noto+Serif:wght@600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'nscgvn-main', NSCGVN_URI . '/assets/css/main.css', array(), NSCGVN_VERSION );
	wp_enqueue_script( 'nscgvn-main', NSCGVN_URI . '/assets/js/main.js', array(), NSCGVN_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'nscgvn_assets' );

function nscgvn_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'nscgvn_resource_hints', 10, 2 );

/**
 * Excerpt.
 */
add_filter( 'excerpt_length', fn() => 28 );
add_filter( 'excerpt_more', fn() => '…' );

/**
 * Basic SEO: meta description + Open Graph (skipped if an SEO plugin is active).
 */
function nscgvn_meta_tags() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$desc  = get_bloginfo( 'description' );
	$image = '';
	if ( is_singular() ) {
		$post = get_queried_object();
		$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( $post->post_content ), 30 );
		if ( has_post_thumbnail( $post ) ) {
			$image = get_the_post_thumbnail_url( $post, 'large' );
		}
	} elseif ( is_tax() || is_category() ) {
		$term_desc = term_description();
		if ( $term_desc ) {
			$desc = wp_strip_all_tags( $term_desc );
		}
	}
	$desc = trim( $desc );
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( wp_get_document_title() ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'product' ) ? 'product' : ( is_singular() ? 'article' : 'website' ) );
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}
}
add_action( 'wp_head', 'nscgvn_meta_tags', 1 );
