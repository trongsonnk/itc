<?php
/**
 * Customizer: thông tin nhà sách (SĐT, Zalo, địa chỉ, bản đồ…) và nội dung trang chủ.
 * Quản trị: Giao diện > Tùy biến > Thông tin nhà sách / Trang chủ.
 *
 * @package nscgvn
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values (placeholders — replace in Customizer).
 */
function nscgvn_defaults() {
	return array(
		'nsc_phone'       => '',
		'nsc_hotline'     => '',
		'nsc_zalo'        => '',
		'nsc_messenger'   => '',
		'nsc_facebook'    => '',
		'nsc_youtube'     => '',
		'nsc_email'       => 'lienhe@nscgvn.com',
		'nsc_address'     => '',
		'nsc_hours'       => 'Thứ Hai – Thứ Bảy: 7:30 – 20:00 · Chúa Nhật: 7:00 – 12:00',
		'nsc_map_embed'   => '',
		'nsc_bank_info'   => '',
		'nsc_topbar'      => 'Giao hàng toàn quốc · Miễn phí giao hàng cho đơn từ 500.000₫',
		'nsc_hero_title'  => 'Lời Chúa là ngọn đèn soi bước chân con',
		'nsc_hero_verse'  => 'Thánh Vịnh 119,105',
		'nsc_hero_text'   => 'Kinh Thánh, sách Giáo lý, Phụng vụ, Linh đạo và vật phẩm đạo đức – đồng hành cùng đời sống đức tin của mọi gia đình Công Giáo.',
		'nsc_hero_button' => 'Khám phá sách',
		'nsc_hero_image'  => '',
		'nsc_footer_about' => 'Nhà Sách Công Giáo Việt Nam – phát hành sách và vật phẩm Công Giáo, phục vụ cộng đoàn Dân Chúa.',
	);
}

/**
 * Get a theme option with default.
 */
function nscgvn_opt( $key ) {
	$defaults = nscgvn_defaults();
	return get_theme_mod( $key, $defaults[ $key ] ?? '' );
}

function nscgvn_customize_register( WP_Customize_Manager $wp_customize ) {
	$d = nscgvn_defaults();

	// ===== Thông tin nhà sách =====
	$wp_customize->add_section(
		'nscgvn_contact',
		array(
			'title'    => __( 'Thông tin nhà sách', 'nscgvn' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'nsc_phone'     => array( __( 'Số điện thoại cửa hàng', 'nscgvn' ), 'text', 'sanitize_text_field' ),
		'nsc_hotline'   => array( __( 'Hotline đặt hàng', 'nscgvn' ), 'text', 'sanitize_text_field' ),
		'nsc_zalo'      => array( __( 'Số Zalo (VD: 0901234567)', 'nscgvn' ), 'text', 'sanitize_text_field' ),
		'nsc_messenger' => array( __( 'Username Facebook Page cho Messenger (VD: nscgvn)', 'nscgvn' ), 'text', 'sanitize_text_field' ),
		'nsc_facebook'  => array( __( 'Link Facebook', 'nscgvn' ), 'url', 'esc_url_raw' ),
		'nsc_youtube'   => array( __( 'Link YouTube', 'nscgvn' ), 'url', 'esc_url_raw' ),
		'nsc_email'     => array( __( 'Email', 'nscgvn' ), 'email', 'sanitize_email' ),
		'nsc_address'   => array( __( 'Địa chỉ', 'nscgvn' ), 'textarea', 'sanitize_textarea_field' ),
		'nsc_hours'     => array( __( 'Giờ mở cửa', 'nscgvn' ), 'textarea', 'sanitize_textarea_field' ),
		'nsc_map_embed' => array( __( 'Mã nhúng Google Maps (dán cả thẻ iframe hoặc link https://www.google.com/maps/embed?pb=...)', 'nscgvn' ), 'textarea', 'nscgvn_sanitize_map' ),
		'nsc_bank_info' => array( __( 'Thông tin chuyển khoản (ngân hàng, số TK, chủ TK)', 'nscgvn' ), 'textarea', 'sanitize_textarea_field' ),
		'nsc_topbar'    => array( __( 'Dòng thông báo trên cùng', 'nscgvn' ), 'text', 'sanitize_text_field' ),
		'nsc_footer_about' => array( __( 'Giới thiệu ngắn ở chân trang', 'nscgvn' ), 'textarea', 'sanitize_textarea_field' ),
	);

	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $d[ $id ],
				'sanitize_callback' => $f[2],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $f[0],
				'section' => 'nscgvn_contact',
				'type'    => $f[1],
			)
		);
	}

	// ===== Trang chủ =====
	$wp_customize->add_section(
		'nscgvn_home',
		array(
			'title'    => __( 'Trang chủ', 'nscgvn' ),
			'priority' => 31,
		)
	);
	$home = array(
		'nsc_hero_title'  => array( __( 'Tiêu đề banner', 'nscgvn' ), 'text' ),
		'nsc_hero_verse'  => array( __( 'Trích dẫn (sách, chương, câu)', 'nscgvn' ), 'text' ),
		'nsc_hero_text'   => array( __( 'Mô tả banner', 'nscgvn' ), 'textarea' ),
		'nsc_hero_button' => array( __( 'Chữ trên nút', 'nscgvn' ), 'text' ),
	);
	foreach ( $home as $id => $f ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $d[ $id ],
				'sanitize_callback' => 'sanitize_textarea_field',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $f[0],
				'section' => 'nscgvn_home',
				'type'    => $f[1],
			)
		);
	}
	$wp_customize->add_setting(
		'nsc_hero_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'nsc_hero_image',
			array(
				'label'     => __( 'Ảnh banner', 'nscgvn' ),
				'section'   => 'nscgvn_home',
				'mime_type' => 'image',
			)
		)
	);
}
add_action( 'customize_register', 'nscgvn_customize_register' );

/**
 * Only allow Google Maps embed URLs.
 */
function nscgvn_sanitize_map( $value ) {
	// Accept a full <iframe> paste too: extract src.
	if ( preg_match( '/src=["\']([^"\']+)["\']/', $value, $m ) ) {
		$value = html_entity_decode( $m[1] );
	}
	$value = esc_url_raw( trim( $value ) );
	return preg_match( '#^https://(www\.)?google\.[a-z.]+/maps/embed#', $value ) ? $value : '';
}
