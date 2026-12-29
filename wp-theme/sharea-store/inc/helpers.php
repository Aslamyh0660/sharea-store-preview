<?php
/**
 * Small helpers shared by every template.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is WooCommerce active and loaded?
 */
function sharea_wc(): bool {
	return class_exists( 'WooCommerce' ) && function_exists( 'WC' );
}

/**
 * Default values of the theme options (Customizer). Brand data approved for v21.
 *
 * @return array<string,string>
 */
function sharea_defaults(): array {
	return array(
		'phone'         => '09112197022',
		'landline'      => '',
		'whatsapp'      => '989112197022',
		'address'       => 'قم، بلوار أمين، زقاق ١٠، فرعي ٧، رقم ٦',
		'postcode'      => '3716633479',
		'instagram'     => 'https://instagram.com/sharea_org',
		'telegram'      => 'https://t.me/sharea_org',
		'bot'           => 'https://t.me/sharea_qombot',
		'hours'         => 'كل يوم من ٩ صباحاً حتى ١١ مساءً (بتوقيت طهران).',
		'ship_note'     => 'الشحن حالياً إلى جميع المدن الإيرانية فقط، ولا يوجد شحن إلى خارج إيران.',
		'shipping_text' => 'نشحن إلى جميع المدن الإيرانية خلال ٢ إلى ٥ أيام عمل، وتظهر تكلفة الشحن قبل الدفع. لا يوجد شحن إلى خارج إيران حالياً.',
		'enamad'        => '',
		'zarinpal'      => '',
	);
}

/**
 * Read one theme option with its default.
 *
 * @param string $key Option key without prefix.
 */
function sharea_opt( string $key ): string {
	$defaults = sharea_defaults();
	$value    = get_theme_mod( 'sharea_' . $key, $defaults[ $key ] ?? '' );
	return is_string( $value ) ? trim( $value ) : '';
}

/**
 * Persian / Arabic-Indic digits to Latin.
 *
 * @param string $s Input.
 */
function sharea_latin_digits( string $s ): string {
	return strtr(
		$s,
		array(
			'۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
			'٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
		)
	);
}

/**
 * Latin digits to Arabic-Indic (as the v21 design shows prices: ١٬٤٥٠٬٠٠٠).
 *
 * @param string $s Input.
 */
function sharea_ar_digits( string $s ): string {
	return strtr( $s, array( '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩' ) );
}

/**
 * Format a number like the design: Arabic-Indic digits, Arabic thousands separator.
 *
 * @param float|int|string $n Number.
 */
function sharea_num( $n ): string {
	$decimals = sharea_wc() ? wc_get_price_decimals() : 0;
	return sharea_ar_digits( number_format( (float) $n, $decimals, '٫', '٬' ) );
}

/**
 * Currency label shown after prices on cards (تومان for IRT).
 */
function sharea_currency_label(): string {
	if ( ! sharea_wc() ) {
		return 'تومان';
	}
	$code = get_woocommerce_currency();
	if ( 'IRT' === $code ) {
		return 'تومان';
	}
	if ( 'IRR' === $code ) {
		return 'ريال';
	}
	return html_entity_decode( get_woocommerce_currency_symbol( $code ), ENT_QUOTES, 'UTF-8' );
}

/**
 * Normalise an Iranian mobile number to 09xxxxxxxxx (digits only). Returns the cleaned string.
 *
 * @param string $raw Raw input.
 */
function sharea_clean_mobile( string $raw ): string {
	$d = preg_replace( '/\D+/', '', sharea_latin_digits( $raw ) );
	if ( str_starts_with( $d, '0098' ) ) {
		$d = '0' . substr( $d, 4 );
	} elseif ( str_starts_with( $d, '98' ) && strlen( $d ) >= 12 ) {
		$d = '0' . substr( $d, 2 );
	} elseif ( str_starts_with( $d, '9' ) && 10 === strlen( $d ) ) {
		$d = '0' . $d;
	}
	return $d;
}

/**
 * tel: link for an Iranian number (0xxxx → +98xxxx).
 *
 * @param string $num Number as shown.
 */
function sharea_tel_href( string $num ): string {
	$d = preg_replace( '/\D+/', '', sharea_latin_digits( $num ) );
	if ( '' === $d ) {
		return '';
	}
	if ( str_starts_with( $d, '0' ) && ! str_starts_with( $d, '00' ) ) {
		$d = '98' . substr( $d, 1 );
	} elseif ( str_starts_with( $d, '00' ) ) {
		$d = substr( $d, 2 );
	}
	return 'tel:+' . $d;
}

/**
 * WhatsApp link from the option (digits in international format).
 */
function sharea_whatsapp_url(): string {
	$d = preg_replace( '/\D+/', '', sharea_latin_digits( sharea_opt( 'whatsapp' ) ) );
	return $d ? 'https://wa.me/' . $d : '';
}

/**
 * «@handle» from a t.me / instagram URL.
 *
 * @param string $url URL.
 */
function sharea_handle( string $url ): string {
	$path = trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
	$path = explode( '/', $path )[0] ?? '';
	return $path ? '@' . $path : $url;
}

/**
 * Permalink of a page by slug, falling back to /slug/.
 *
 * @param string $slug Page slug.
 */
function sharea_page_url( string $slug ): string {
	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return home_url( '/' . $slug . '/' );
}

/**
 * Shop URL (WooCommerce shop page, or the home page without WooCommerce).
 */
function sharea_shop_url(): string {
	if ( function_exists( 'wc_get_page_permalink' ) && wc_get_page_id( 'shop' ) > 0 ) {
		return wc_get_page_permalink( 'shop' );
	}
	if ( sharea_wc() ) {
		return (string) get_post_type_archive_link( 'product' );
	}
	return home_url( '/' );
}

/**
 * Cart URL.
 */
function sharea_cart_url(): string {
	return function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );
}

/**
 * «حسابي» URL: WooCommerce My Account page, or wp-login.
 */
function sharea_account_url(): string {
	if ( function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'myaccount' ) > 0 ) {
		return wc_get_page_permalink( 'myaccount' );
	}
	return wp_login_url();
}

/**
 * Number of items in the WooCommerce cart (0 without WooCommerce).
 */
function sharea_cart_count(): int {
	if ( ! sharea_wc() || ! did_action( 'wp_loaded' ) ) {
		return 0;
	}
	$cart = WC()->cart;
	return $cart ? (int) $cart->get_cart_contents_count() : 0;
}

/**
 * Asset URL inside the theme.
 *
 * @param string $path Relative path under assets/.
 */
function sharea_asset( string $path ): string {
	return SHAREA_URI . '/assets/' . ltrim( $path, '/' );
}

/**
 * Logo image URL (Custom Logo when set, otherwise the bundled logo).
 */
function sharea_logo_url(): string {
	$id = (int) get_theme_mod( 'custom_logo' );
	if ( $id ) {
		$src = wp_get_attachment_image_url( $id, 'thumbnail' );
		if ( $src ) {
			return $src;
		}
	}
	return sharea_asset( 'images/logo.webp' );
}
