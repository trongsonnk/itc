<?php
/**
 * Template helpers.
 *
 * @package nscgvn
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline SVG icons.
 */
function nscgvn_icon( $name ) {
	$icons = array(
		'phone'    => '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1z"/>',
		'mail'     => '<path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"/>',
		'pin'      => '<path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/>',
		'clock'    => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 10.4 3.5 2.1-.75 1.23L11.5 13V7H13z"/>',
		'cart'     => '<path d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm10 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM7.2 14.8h9.9a2 2 0 0 0 1.8-1.1L22 7H6.2L5.3 5H2v2h2l3.6 7.6L6.2 17H19v-2H7.4z"/>',
		'user'     => '<path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/>',
		'search'   => '<path d="M15.5 14h-.8l-.3-.3A6.5 6.5 0 1 0 14 15.5l.3.3v.8l5 5 1.5-1.5zm-6 0a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9z"/>',
		'menu'     => '<path d="M3 6h18v2H3zm0 5h18v2H3zm0 5h18v2H3z"/>',
		'facebook' => '<path d="M14 9V7c0-.9.2-1.4 1.6-1.4H17V2.2C16.6 2.1 15.3 2 13.9 2 11 2 9.8 3.7 9.8 6.6V9H7v3.5h2.8V22H14v-9.5h2.8L17.2 9z"/>',
		'youtube'  => '<path d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.8 3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8zM9.7 15V9l5.8 3z"/>',
		'zalo'     => '<path d="M12 2.5C6.2 2.5 1.5 6.5 1.5 11.4c0 2.8 1.5 5.3 3.9 6.9-.2 1.3-.8 2.5-1.8 3.4 2.2.1 4-.8 5.2-1.7 1 .3 2.1.4 3.2.4 5.8 0 10.5-4 10.5-9S17.8 2.5 12 2.5z"/><text x="12" y="14.6" font-size="7.2" font-weight="700" text-anchor="middle" fill="#fff" font-family="Arial,sans-serif">Zalo</text>',
		'chat'     => '<path d="M12 2C6.4 2 2 6.1 2 11.3c0 2.9 1.4 5.5 3.7 7.2V22l3.4-1.9c.9.3 1.9.4 2.9.4 5.6 0 10-4.1 10-9.2S17.6 2 12 2zm1 12.4-2.5-2.7-5 2.7 5.5-5.8 2.6 2.7 4.9-2.7z"/>',
		'cross'    => '<path d="M10.5 2h3v6h5.5v3h-5.5v11h-3V11H5V8h5.5z"/>',
	);
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon icon-' . esc_attr( $name ) . '" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true">' . $icons[ $name ] . '</svg>';
}

/**
 * Digits only, for tel: links.
 */
function nscgvn_tel( $phone ) {
	return preg_replace( '/[^\d+]/', '', (string) $phone );
}

function nscgvn_zalo_url() {
	$z = nscgvn_tel( nscgvn_opt( 'nsc_zalo' ) );
	return $z ? 'https://zalo.me/' . $z : '';
}

function nscgvn_messenger_url() {
	$m = trim( nscgvn_opt( 'nsc_messenger' ) );
	return $m ? 'https://m.me/' . rawurlencode( $m ) : '';
}

/**
 * Floating contact buttons (Zalo / Messenger / Call).
 */
function nscgvn_floating_contact() {
	$phone = nscgvn_opt( 'nsc_hotline' ) ?: nscgvn_opt( 'nsc_phone' );
	$zalo  = nscgvn_zalo_url();
	$mess  = nscgvn_messenger_url();
	if ( ! $phone && ! $zalo && ! $mess ) {
		return;
	}
	echo '<div class="float-contact" aria-label="' . esc_attr__( 'Liên hệ nhanh', 'nscgvn' ) . '">';
	if ( $zalo ) {
		printf( '<a class="fc-zalo" href="%s" target="_blank" rel="noopener" title="Zalo">%s<span>Zalo</span></a>', esc_url( $zalo ), nscgvn_icon( 'zalo' ) ); // phpcs:ignore
	}
	if ( $mess ) {
		printf( '<a class="fc-mess" href="%s" target="_blank" rel="noopener" title="Messenger">%s<span>Messenger</span></a>', esc_url( $mess ), nscgvn_icon( 'chat' ) ); // phpcs:ignore
	}
	if ( $phone ) {
		printf( '<a class="fc-call" href="tel:%s" title="%s">%s<span>%s</span></a>', esc_attr( nscgvn_tel( $phone ) ), esc_attr__( 'Gọi ngay', 'nscgvn' ), nscgvn_icon( 'phone' ), esc_html( $phone ) ); // phpcs:ignore
	}
	echo '</div>';
}

/**
 * Contact list (used in footer + contact page).
 */
function nscgvn_contact_list() {
	$items = array();
	if ( $a = nscgvn_opt( 'nsc_address' ) ) {
		$items[] = array( 'pin', nl2br( esc_html( $a ) ) );
	}
	foreach ( array( 'nsc_phone', 'nsc_hotline' ) as $k ) {
		if ( $p = nscgvn_opt( $k ) ) {
			$items[] = array( 'phone', sprintf( '<a href="tel:%s">%s</a>', esc_attr( nscgvn_tel( $p ) ), esc_html( $p ) ) );
		}
	}
	if ( $z = nscgvn_zalo_url() ) {
		$items[] = array( 'zalo', sprintf( '<a href="%s" target="_blank" rel="noopener">Zalo: %s</a>', esc_url( $z ), esc_html( nscgvn_opt( 'nsc_zalo' ) ) ) );
	}
	if ( $e = nscgvn_opt( 'nsc_email' ) ) {
		$items[] = array( 'mail', sprintf( '<a href="mailto:%1$s">%1$s</a>', esc_html( antispambot( $e ) ) ) );
	}
	if ( $h = nscgvn_opt( 'nsc_hours' ) ) {
		$items[] = array( 'clock', nl2br( esc_html( $h ) ) );
	}
	if ( ! $items ) {
		return;
	}
	echo '<ul class="contact-list">';
	foreach ( $items as $it ) {
		echo '<li>' . nscgvn_icon( $it[0] ) . '<span>' . $it[1] . '</span></li>'; // phpcs:ignore -- escaped above
	}
	echo '</ul>';
}

function nscgvn_social_links() {
	$links = array(
		'facebook' => nscgvn_opt( 'nsc_facebook' ),
		'youtube'  => nscgvn_opt( 'nsc_youtube' ),
		'zalo'     => nscgvn_zalo_url(),
	);
	$links = array_filter( $links );
	if ( ! $links ) {
		return;
	}
	echo '<div class="social">';
	foreach ( $links as $icon => $url ) {
		printf( '<a href="%s" target="_blank" rel="noopener" aria-label="%s">%s</a>', esc_url( $url ), esc_attr( ucfirst( $icon ) ), nscgvn_icon( $icon ) ); // phpcs:ignore
	}
	echo '</div>';
}

/**
 * Post meta line.
 */
function nscgvn_post_meta() {
	printf(
		'<div class="post-meta"><time datetime="%s">%s</time>%s</div>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() ),
		get_the_category_list( ', ' ) ? ' · ' . get_the_category_list( ', ' ) : '' // phpcs:ignore
	);
}

/**
 * Post card.
 */
function nscgvn_post_card() {
	?>
	<article <?php post_class( 'post-card' ); ?>>
		<a class="post-card__thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'nscgvn-card', array( 'loading' => 'lazy' ) );
			} else {
				echo '<span class="thumb-placeholder">' . nscgvn_icon( 'cross' ) . '</span>'; // phpcs:ignore
			}
			?>
		</a>
		<div class="post-card__body">
			<?php nscgvn_post_meta(); ?>
			<h3 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<p><?php echo esc_html( get_the_excerpt() ); ?></p>
		</div>
	</article>
	<?php
}
