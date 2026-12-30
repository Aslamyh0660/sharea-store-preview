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
	$value    = is_string( $value ) ? trim( $value ) : '';
	// Untouched default texts go through gettext so the bundled translations (e.g. fa_IR) apply; customized values stay as typed.
	if ( isset( $defaults[ $key ] ) && $value === $defaults[ $key ] ) {
		$i18n = sharea_default_texts();
		if ( isset( $i18n[ $key ] ) ) {
			return $i18n[ $key ];
		}
	}
	return $value;
}

/**
 * Translatable copies of the default option texts (same Arabic source as sharea_defaults()).
 *
 * @return array<string,string>
 */
function sharea_default_texts(): array {
	return array(
		'hours'         => __( 'كل يوم من ٩ صباحاً حتى ١١ مساءً (بتوقيت طهران).', 'sharea-store' ),
		'ship_note'     => __( 'الشحن حالياً إلى جميع المدن الإيرانية فقط، ولا يوجد شحن إلى خارج إيران.', 'sharea-store' ),
		'shipping_text' => __( 'نشحن إلى جميع المدن الإيرانية خلال ٢ إلى ٥ أيام عمل، وتظهر تكلفة الشحن قبل الدفع. لا يوجد شحن إلى خارج إيران حالياً.', 'sharea-store' ),
	);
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
 * Latin digits to Arabic-Indic (as the v21 design shows prices: ١٬٤٥٠٬٠٠٠); Persian digits (۱۴۵۰۰۰۰) when the
 * current language is Persian (e.g. TranslatePress /fa/), so Persian pages never mix in Arabic-only digit shapes.
 *
 * @param string $s Input.
 */
function sharea_ar_digits( string $s ): string {
	if ( function_exists( 'determine_locale' ) && str_starts_with( (string) determine_locale(), 'fa' ) ) {
		return strtr( $s, array( '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹' ) );
	}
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
		return __( 'ريال', 'sharea-store' );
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

/**
 * Current storefront language code: TranslatePress' current language when it is active, else the WordPress locale.
 */
function sharea_current_language(): string {
	global $TRP_LANGUAGE; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.VariableNotSnakeCase -- TranslatePress global.
	if ( is_string( $TRP_LANGUAGE ) && '' !== $TRP_LANGUAGE ) { // phpcs:ignore WordPress.NamingConventions.ValidVariableName.VariableNotSnakeCase
		return $TRP_LANGUAGE; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.VariableNotSnakeCase
	}
	return (string) get_locale();
}

/**
 * Is the visitor reading the Persian (fa / fa_IR) version?
 */
function sharea_is_persian(): bool {
	return str_starts_with( strtolower( sharea_current_language() ), 'fa' );
}

/**
 * The site tagline (Settings → General), ignoring WordPress' default placeholder text.
 */
function sharea_tagline(): string {
	$tagline = trim( wp_strip_all_tags( (string) get_bloginfo( 'description', 'display' ) ) );
	if ( '' === $tagline || __( 'Just another WordPress site' ) === $tagline || 'Just another WordPress site' === $tagline ) { // phpcs:ignore WordPress.WP.I18n.MissingArgDomain -- core string.
		return '';
	}
	return $tagline;
}

/* ---------------------------------------------------------------------------
 * Phone numbers (v2): Iran (+98, mobile 9xxxxxxxxx) and Iraq (+964, mobile 7xxxxxxxxx).
 * ------------------------------------------------------------------------- */

/**
 * Country codes offered next to phone inputs (strictly Iraq and Iran).
 *
 * @return array<string,array{label:string,pattern:string,example:string}>
 */
function sharea_phone_countries(): array {
	return array(
		'964' => array(
			'label'   => __( 'العراق', 'sharea-store' ),
			'pattern' => '/^7\d{9}$/',
			'example' => '7712345678',
		),
		'98'  => array(
			'label'   => __( 'إيران', 'sharea-store' ),
			'pattern' => '/^9\d{9}$/',
			'example' => '9123456789',
		),
	);
}

/**
 * Default country code of a new phone field: Iran on the Persian version, Iraq on the Arabic version.
 */
function sharea_phone_default_cc(): string {
	return (string) apply_filters( 'sharea_phone_default_cc', sharea_is_persian() ? '98' : '964' );
}

/**
 * Parse a mobile number into country code + national number. Accepts Persian / Arabic digits, spaces,
 * dashes, a leading 0 (Iran 09…, Iraq 07… only when the Iraq code is chosen), +98 / 0098 / +964 / 00964.
 *
 * @param string $raw Typed number.
 * @param string $cc  Country code chosen in the selector ('98' | '964' | '' = detect).
 * @return array{cc:string,national:string,e164:string}|null Null when it is not a valid Iranian / Iraqi mobile.
 */
function sharea_parse_phone( string $raw, string $cc = '' ): ?array {
	$raw = trim( sharea_latin_digits( $raw ) );
	if ( '' === $raw ) {
		return null;
	}
	$intl = str_starts_with( $raw, '+' ) || str_starts_with( preg_replace( '/\D+/', '', $raw ), '00' );
	$d    = preg_replace( '/\D+/', '', $raw );
	if ( str_starts_with( $d, '00' ) ) {
		$d = substr( $d, 2 );
	}
	$countries = sharea_phone_countries();
	if ( $intl || ( strlen( $d ) >= 12 && ( str_starts_with( $d, '98' ) || str_starts_with( $d, '964' ) ) ) ) {
		if ( str_starts_with( $d, '964' ) ) {
			$cc = '964';
			$d  = substr( $d, 3 );
		} elseif ( str_starts_with( $d, '98' ) ) {
			$cc = '98';
			$d  = substr( $d, 2 );
		} else {
			return null;
		}
	} elseif ( '' === $cc ) {
		if ( preg_match( '/^09\d{9}$/', $d ) || preg_match( '/^9\d{9}$/', $d ) ) {
			$cc = '98';
		} else {
			return null;
		}
	}
	if ( ! isset( $countries[ $cc ] ) ) {
		return null;
	}
	$d = ltrim( $d, '0' );
	if ( ! preg_match( $countries[ $cc ]['pattern'], $d ) ) {
		return null;
	}
	return array(
		'cc'       => $cc,
		'national' => $d,
		'e164'     => '+' . $cc . $d,
	);
}

/**
 * Selector + number input (LTR) for Iran / Iraq mobiles.
 *
 * @param array $args { name, id, value (saved number), cc (posted code), required, disabled, describedby }.
 */
function sharea_phone_field_html( array $args ): string {
	$a = wp_parse_args(
		$args,
		array(
			'name'        => 'sharea_phone',
			'id'          => 'sharea_phone',
			'value'       => '',
			'cc'          => '',
			'required'    => false,
			'disabled'    => false,
			'describedby' => '',
		)
	);
	$countries = sharea_phone_countries();
	$cc        = (string) $a['cc'];
	$number    = (string) $a['value'];
	if ( '' !== $number ) {
		$parsed = sharea_parse_phone( $number, isset( $countries[ $cc ] ) ? $cc : '' );
		if ( $parsed ) {
			$cc     = $parsed['cc'];
			$number = $parsed['national'];
		}
	}
	if ( ! isset( $countries[ $cc ] ) ) {
		$cc = sharea_phone_default_cc();
	}
	$dis  = $a['disabled'] ? ' disabled' : '';
	$html = '<span class="ph-field" dir="ltr">';
	$html .= '<select class="ph-cc" name="' . esc_attr( $a['name'] . '_cc' ) . '" id="' . esc_attr( $a['id'] . '_cc' ) . '" aria-label="' . esc_attr__( 'رمز الدولة', 'sharea-store' ) . '"' . $dis . '>';
	foreach ( $countries as $code => $c ) {
		$html .= '<option value="' . esc_attr( $code ) . '" data-example="' . esc_attr( $c['example'] ) . '"' . selected( $cc, $code, false ) . '>+' . esc_html( $code ) . ' ' . esc_html( $c['label'] ) . '</option>';
	}
	$html .= '</select>';
	$html .= '<input type="tel" class="woocommerce-Input input-text ph-num" name="' . esc_attr( $a['name'] ) . '" id="' . esc_attr( $a['id'] ) . '" dir="ltr" inputmode="numeric" autocomplete="tel-national" maxlength="16" placeholder="' . esc_attr( $countries[ $cc ]['example'] ) . '" value="' . esc_attr( $number ) . '"'
		. ( $a['required'] ? ' required aria-required="true"' : '' )
		. ( $a['describedby'] ? ' aria-describedby="' . esc_attr( $a['describedby'] ) . '"' : '' )
		. $dis . ' />';
	$html .= '</span>';
	return $html;
}
