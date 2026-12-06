<?php
/**
 * Nhập/cập nhật sản phẩm từ CSV (khớp theo SKU).
 * Chạy: wp eval-file scripts/import-products.php data/products.csv
 *
 * Cột CSV (dòng đầu là tiêu đề, xem data/products-template.csv):
 * sku, ten, danh_muc (slug, ngăn cách bằng |), gia, gia_khuyen_mai, ton_kho,
 * tac_gia, nha_xuat_ban, nam_xuat_ban, so_trang, kich_thuoc, mo_ta_ngan, mo_ta, anh (URL, ngăn cách |), noi_bat (1/0)
 */

if ( ! defined( 'ABSPATH' ) || ! class_exists( 'WooCommerce' ) ) {
	fwrite( STDERR, "Cần chạy qua WP-CLI với WooCommerce đã kích hoạt.\n" );
	return;
}

$file = $args[0] ?? '';
if ( ! $file || ! is_readable( $file ) ) {
	WP_CLI::error( "Không đọc được file CSV: $file" );
}

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$fh     = fopen( $file, 'r' );
$header = fgetcsv( $fh );
$header[0] = preg_replace( '/^\xEF\xBB\xBF/', '', $header[0] ); // bỏ BOM của Excel
$header = array_map( 'trim', $header );

$created = $updated = $skipped = 0;
$line    = 1;

while ( ( $row = fgetcsv( $fh ) ) !== false ) {
	$line++;
	if ( count( array_filter( $row, 'strlen' ) ) === 0 ) {
		continue;
	}
	$d = array_combine( $header, array_pad( $row, count( $header ), '' ) );
	$d = array_map( 'trim', $d );

	if ( '' === $d['ten'] ) {
		WP_CLI::warning( "Dòng $line: thiếu tên, bỏ qua." );
		$skipped++;
		continue;
	}

	$id      = $d['sku'] ? wc_get_product_id_by_sku( $d['sku'] ) : 0;
	$product = $id ? wc_get_product( $id ) : new WC_Product_Simple();
	$is_new  = ! $id;

	$product->set_name( $d['ten'] );
	$product->set_status( 'publish' );
	if ( $d['sku'] ) {
		$product->set_sku( $d['sku'] );
	}
	$product->set_regular_price( preg_replace( '/[^\d]/', '', $d['gia'] ) );
	$sale = preg_replace( '/[^\d]/', '', $d['gia_khuyen_mai'] ?? '' );
	$product->set_sale_price( $sale );
	if ( '' !== ( $d['ton_kho'] ?? '' ) ) {
		$product->set_manage_stock( true );
		$product->set_stock_quantity( (int) $d['ton_kho'] );
	}
	$product->set_short_description( $d['mo_ta_ngan'] ?? '' );
	$product->set_description( $d['mo_ta'] ?? '' );
	$product->set_featured( ! empty( $d['noi_bat'] ) && '0' !== $d['noi_bat'] );

	// Danh mục
	$cat_ids = array();
	foreach ( array_filter( array_map( 'trim', explode( '|', $d['danh_muc'] ?? '' ) ) ) as $slug ) {
		$term = get_term_by( 'slug', sanitize_title( $slug ), 'product_cat' );
		if ( $term ) {
			$cat_ids[] = $term->term_id;
		} else {
			WP_CLI::warning( "Dòng $line: không có danh mục '$slug'." );
		}
	}
	if ( $cat_ids ) {
		$product->set_category_ids( $cat_ids );
	}

	$product_id = $product->save();

	// Thông tin sách (meta, hiển thị trong tab "Thông tin sách")
	$meta_map = array(
		'tac_gia'      => '_nsc_author',
		'nha_xuat_ban' => '_nsc_publisher',
		'nam_xuat_ban' => '_nsc_year',
		'so_trang'     => '_nsc_pages',
		'kich_thuoc'   => '_nsc_size',
	);
	foreach ( $meta_map as $col => $key ) {
		if ( isset( $d[ $col ] ) ) {
			update_post_meta( $product_id, $key, sanitize_text_field( $d[ $col ] ) );
		}
	}

	// Ảnh: chỉ tải khi sản phẩm chưa có ảnh
	$urls = array_filter( array_map( 'trim', explode( '|', $d['anh'] ?? '' ) ) );
	if ( $urls && ! $product->get_image_id() ) {
		$gallery = array();
		foreach ( $urls as $i => $url ) {
			$att = media_sideload_image( esc_url_raw( $url ), $product_id, $d['ten'], 'id' );
			if ( is_wp_error( $att ) ) {
				WP_CLI::warning( "Dòng $line: lỗi tải ảnh $url – " . $att->get_error_message() );
				continue;
			}
			if ( 0 === $i ) {
				$product->set_image_id( $att );
			} else {
				$gallery[] = $att;
			}
		}
		$product->set_gallery_image_ids( $gallery );
		$product->save();
	}

	$is_new ? $created++ : $updated++;
}
fclose( $fh );

WP_CLI::success( "Tạo mới: $created, cập nhật: $updated, bỏ qua: $skipped" );
