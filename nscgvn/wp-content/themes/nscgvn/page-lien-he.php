<?php
/**
 * Template Name: Liên hệ
 *
 * @package nscgvn
 */

defined( 'ABSPATH' ) || exit;
get_header();
$phone = nscgvn_opt( 'nsc_hotline' ) ?: nscgvn_opt( 'nsc_phone' );
?>
<div class="container page-wrap">
	<header class="entry-header"><h1><?php the_title(); ?></h1></header>
	<div class="contact-page">
		<div class="contact-card">
			<h2><?php bloginfo( 'name' ); ?></h2>
			<?php nscgvn_contact_list(); ?>
			<div class="contact-buttons">
				<?php if ( $phone ) : ?>
					<a class="btn" href="tel:<?php echo esc_attr( nscgvn_tel( $phone ) ); ?>"><?php echo nscgvn_icon( 'phone' ); // phpcs:ignore ?> <?php esc_html_e( 'Gọi ngay', 'nscgvn' ); ?></a>
				<?php endif; ?>
				<?php if ( $z = nscgvn_zalo_url() ) : ?>
					<a class="btn btn--zalo" href="<?php echo esc_url( $z ); ?>" target="_blank" rel="noopener"><?php echo nscgvn_icon( 'zalo' ); // phpcs:ignore ?> <?php esc_html_e( 'Nhắn Zalo', 'nscgvn' ); ?></a>
				<?php endif; ?>
				<?php if ( $m = nscgvn_messenger_url() ) : ?>
					<a class="btn btn--mess" href="<?php echo esc_url( $m ); ?>" target="_blank" rel="noopener"><?php echo nscgvn_icon( 'chat' ); // phpcs:ignore ?> Messenger</a>
				<?php endif; ?>
			</div>
			<?php
			while ( have_posts() ) :
				the_post();
				echo '<div class="entry-content">';
				the_content(); // Có thể chèn form liên hệ (Contact Form 7, WPForms…) vào nội dung trang.
				echo '</div>';
			endwhile;
			?>
		</div>
		<div class="contact-map">
			<?php if ( $map = nscgvn_opt( 'nsc_map_embed' ) ) : ?>
				<iframe class="map" src="<?php echo esc_url( $map ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?php esc_attr_e( 'Bản đồ', 'nscgvn' ); ?>"></iframe>
			<?php elseif ( current_user_can( 'customize' ) ) : ?>
				<p class="notice"><?php esc_html_e( 'Chưa có bản đồ. Thêm mã nhúng Google Maps tại Giao diện › Tùy biến › Thông tin nhà sách.', 'nscgvn' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php
get_footer();
