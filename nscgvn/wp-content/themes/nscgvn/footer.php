<?php
/**
 * Footer.
 *
 * @package nscgvn
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="site-footer">
	<div class="container site-footer__grid">
		<div>
			<h3 class="footer-title"><?php bloginfo( 'name' ); ?></h3>
			<p><?php echo esc_html( nscgvn_opt( 'nsc_footer_about' ) ); ?></p>
			<?php nscgvn_social_links(); ?>
		</div>
		<div>
			<h3 class="footer-title"><?php esc_html_e( 'Liên hệ', 'nscgvn' ); ?></h3>
			<?php nscgvn_contact_list(); ?>
		</div>
		<div>
			<h3 class="footer-title"><?php esc_html_e( 'Thông tin', 'nscgvn' ); ?></h3>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
	</div>
	<div class="site-footer__bottom">
		<div class="container">
			&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> · nscgvn.com
			<span class="ad-majorem">Ad Majorem Dei Gloriam</span>
		</div>
	</div>
</footer>

<?php nscgvn_floating_contact(); ?>
<?php wp_footer(); ?>
</body>
</html>
