<?php
/**
 * WooCommerce integration.
 *
 * @package nscgvn
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	// Theme still works as a plain site without WooCommerce.
	function nscgvn_cart_count() {
		return 0;
	}
	return;
}

/**
 * Remove default WC wrappers; theme's woocommerce.php provides them.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_filter( 'loop_shop_columns', fn() => 4 );
add_filter( 'loop_shop_per_page', fn() => 20 );
add_filter(
	'woocommerce_output_related_products_args',
	function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);

/**
 * Cart count + AJAX fragment for the header badge.
 */
function nscgvn_cart_count() {
	return ( WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
}

function nscgvn_cart_fragment( $fragments ) {
	$fragments['span.cart-count'] = '<span class="cart-count" data-count="' . esc_attr( nscgvn_cart_count() ) . '">' . esc_html( nscgvn_cart_count() ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'nscgvn_cart_fragment' );

/**
 * ===== Thông tin sách (tác giả, NXB, năm, số trang, khổ) =====
 */
function nscgvn_book_fields() {
	return array(
		'_nsc_author'    => __( 'Tác giả / Dịch giả', 'nscgvn' ),
		'_nsc_publisher' => __( 'Nhà xuất bản', 'nscgvn' ),
		'_nsc_year'      => __( 'Năm xuất bản', 'nscgvn' ),
		'_nsc_pages'     => __( 'Số trang', 'nscgvn' ),
		'_nsc_size'      => __( 'Kích thước', 'nscgvn' ),
	);
}

// Admin fields in the "General" product tab.
add_action(
	'woocommerce_product_options_general_product_data',
	function () {
		echo '<div class="options_group"><p class="form-field"><strong>' . esc_html__( 'Thông tin sách', 'nscgvn' ) . '</strong></p>';
		foreach ( nscgvn_book_fields() as $key => $label ) {
			woocommerce_wp_text_input(
				array(
					'id'    => $key,
					'label' => $label,
				)
			);
		}
		echo '</div>';
	}
);

add_action(
	'woocommerce_admin_process_product_object',
	function ( $product ) {
		foreach ( array_keys( nscgvn_book_fields() ) as $key ) {
			if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WC verifies nonce.
				$product->update_meta_data( $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ); // phpcs:ignore
			}
		}
	}
);

function nscgvn_book_info_rows( $product_id ) {
	$rows = array();
	foreach ( nscgvn_book_fields() as $key => $label ) {
		$v = get_post_meta( $product_id, $key, true );
		if ( '' !== $v && null !== $v ) {
			$rows[ $label ] = $v;
		}
	}
	return $rows;
}

// Show author under product title.
add_action(
	'woocommerce_single_product_summary',
	function () {
		$author = get_post_meta( get_the_ID(), '_nsc_author', true );
		if ( $author ) {
			echo '<p class="book-author">' . esc_html__( 'Tác giả:', 'nscgvn' ) . ' <strong>' . esc_html( $author ) . '</strong></p>';
		}
	},
	6
);

add_action(
	'woocommerce_after_shop_loop_item_title',
	function () {
		$author = get_post_meta( get_the_ID(), '_nsc_author', true );
		if ( $author ) {
			echo '<span class="loop-author">' . esc_html( $author ) . '</span>';
		}
	},
	5
);

// "Thông tin sách" tab.
add_filter(
	'woocommerce_product_tabs',
	function ( $tabs ) {
		global $product;
		if ( $product && nscgvn_book_info_rows( $product->get_id() ) ) {
			$tabs['book_info'] = array(
				'title'    => __( 'Thông tin sách', 'nscgvn' ),
				'priority' => 15,
				'callback' => function () {
					global $product;
					echo '<table class="shop_attributes book-info">';
					foreach ( nscgvn_book_info_rows( $product->get_id() ) as $label => $value ) {
						printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html( $label ), esc_html( $value ) );
					}
					echo '</table>';
				},
			);
		}
		return $tabs;
	}
);

// Quick contact box on product page.
add_action(
	'woocommerce_single_product_summary',
	function () {
		$phone = nscgvn_opt( 'nsc_hotline' ) ?: nscgvn_opt( 'nsc_phone' );
		$zalo  = nscgvn_zalo_url();
		if ( ! $phone && ! $zalo ) {
			return;
		}
		echo '<div class="product-quick-contact"><span>' . esc_html__( 'Cần tư vấn hoặc đặt số lượng lớn cho giáo xứ?', 'nscgvn' ) . '</span>';
		if ( $phone ) {
			printf( '<a class="btn btn--outline" href="tel:%s">%s %s</a>', esc_attr( nscgvn_tel( $phone ) ), nscgvn_icon( 'phone' ), esc_html( $phone ) ); // phpcs:ignore
		}
		if ( $zalo ) {
			printf( '<a class="btn btn--zalo" href="%s" target="_blank" rel="noopener">%s Zalo</a>', esc_url( $zalo ), nscgvn_icon( 'zalo' ) ); // phpcs:ignore
		}
		echo '</div>';
	},
	35
);

/**
 * ===== Checkout gọn cho Việt Nam =====
 */
add_filter(
	'woocommerce_checkout_fields',
	function ( $fields ) {
		unset( $fields['billing']['billing_company'], $fields['billing']['billing_postcode'], $fields['billing']['billing_address_2'] );
		unset( $fields['shipping']['shipping_company'], $fields['shipping']['shipping_postcode'], $fields['shipping']['shipping_address_2'] );

		$fields['billing']['billing_last_name']['label']  = __( 'Họ', 'nscgvn' );
		$fields['billing']['billing_first_name']['label'] = __( 'Tên (tên Thánh nếu muốn)', 'nscgvn' );
		$fields['billing']['billing_phone']['required']   = true;
		$fields['billing']['billing_phone']['priority']   = 25;
		$fields['billing']['billing_email']['required']   = false;
		$fields['billing']['billing_address_1']['label']  = __( 'Địa chỉ (số nhà, đường, phường/xã)', 'nscgvn' );
		$fields['billing']['billing_city']['label']       = __( 'Quận/Huyện, Tỉnh/Thành phố', 'nscgvn' );
		if ( isset( $fields['billing']['billing_state'] ) ) {
			$fields['billing']['billing_state']['required'] = false;
		}
		$fields['order']['order_comments']['placeholder'] = __( 'Ghi chú: giờ nhận hàng, giáo xứ, yêu cầu gói quà…', 'nscgvn' );
		return $fields;
	}
);

// Vietnam: last name first.
add_filter(
	'woocommerce_default_address_fields',
	function ( $fields ) {
		$fields['last_name']['priority']  = 10;
		$fields['first_name']['priority'] = 20;
		$fields['last_name']['class']     = array( 'form-row-first' );
		$fields['first_name']['class']    = array( 'form-row-last' );
		unset( $fields['postcode'] );
		return $fields;
	}
);

/**
 * Bank transfer details from Customizer on thank-you page & email.
 */
function nscgvn_bank_info_block( $order_id = 0 ) {
	$info = nscgvn_opt( 'nsc_bank_info' );
	if ( ! $info ) {
		return;
	}
	echo '<section class="bank-info"><h2>' . esc_html__( 'Thông tin chuyển khoản', 'nscgvn' ) . '</h2>';
	echo '<p>' . nl2br( esc_html( $info ) ) . '</p>';
	if ( $order_id ) {
		/* translators: %s: order number */
		echo '<p>' . sprintf( esc_html__( 'Nội dung chuyển khoản: %s', 'nscgvn' ), '<strong>DH' . esc_html( $order_id ) . '</strong>' ) . '</p>';
	}
	echo '</section>';
}
add_action( 'woocommerce_thankyou_bacs', 'nscgvn_bank_info_block', 5 );
add_action(
	'woocommerce_email_before_order_table',
	function ( $order, $sent_to_admin, $plain_text ) {
		if ( ! $sent_to_admin && ! $plain_text && 'bacs' === $order->get_payment_method() && $order->has_status( 'on-hold' ) ) {
			nscgvn_bank_info_block( $order->get_order_number() );
		}
	},
	10,
	3
);
