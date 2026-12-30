<?php
/**
 * My Account (v2): Arabic menu labels + icons, customer summary helpers, Google sign-in (Nextend) inside the
 * login card, optional billing phone on «إعدادات الحساب», order status pills.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

/**
 * Arabic labels for WooCommerce's own account endpoints (custom endpoints added by plugins keep their label).
 *
 * @param array<string,string> $items Endpoint => label.
 * @return array<string,string>
 */
function sharea_account_menu_items( $items ) {
	if ( ! is_array( $items ) || is_admin() ) {
		return $items;
	}
	$ar = array(
		'dashboard'       => __( 'نظرة عامة', 'sharea-store' ),
		'orders'          => __( 'طلباتي', 'sharea-store' ),
		'downloads'       => __( 'التنزيلات', 'sharea-store' ),
		'edit-address'    => __( 'العناوين', 'sharea-store' ),
		'payment-methods' => __( 'طرق الدفع', 'sharea-store' ),
		'edit-account'    => __( 'إعدادات الحساب', 'sharea-store' ),
		'customer-logout' => __( 'تسجيل الخروج', 'sharea-store' ),
	);
	foreach ( $items as $endpoint => $label ) {
		if ( isset( $ar[ $endpoint ] ) ) {
			$items[ $endpoint ] = $ar[ $endpoint ];
		}
	}
	return $items;
}
add_filter( 'woocommerce_account_menu_items', 'sharea_account_menu_items', 20 );

/**
 * Material Symbols icon for an account endpoint.
 *
 * @param string $endpoint Endpoint key.
 */
function sharea_account_icon( string $endpoint ): string {
	$map = array(
		'dashboard'       => 'dashboard',
		'orders'          => 'shopping_bag',
		'downloads'       => 'download',
		'edit-address'    => 'location_on',
		'payment-methods' => 'credit_card',
		'edit-account'    => 'manage_accounts',
		'customer-logout' => 'logout',
	);
	return $map[ $endpoint ] ?? 'chevron_left';
}

/**
 * First letter of a name for the avatar monogram (multibyte safe).
 *
 * @param string $name Name.
 */
function sharea_monogram( string $name ): string {
	$name = trim( $name );
	if ( '' === $name ) {
		return '؟';
	}
	return function_exists( 'mb_substr' ) ? mb_strtoupper( mb_substr( $name, 0, 1 ) ) : strtoupper( substr( $name, 0, 1 ) );
}

/**
 * Avatar <img> (Nextend's synced Google photo, an uploaded avatar or Gravatar). Gravatar is asked with d=404 and
 * the image removes itself on error, so the gold monogram underneath shows when there is no photo.
 *
 * @param int $user_id User.
 * @param int $size    Size in px.
 */
function sharea_user_avatar_html( int $user_id, int $size = 72 ): string {
	$html = get_avatar(
		$user_id,
		$size,
		'404',
		'',
		array(
			'class'         => 'acct-av-img',
			'force_display' => true,
			'loading'       => 'lazy',
			'extra_attr'    => 'onerror="this.remove()"',
		)
	);
	return is_string( $html ) ? $html : '';
}

/**
 * Small summary of a customer for the account header and dashboard.
 *
 * @param int $user_id User.
 * @return array{name:string,email:string,phone:string,since:string,city:string,address_ok:bool,orders:int,active:int,latest:?WC_Order}
 */
function sharea_customer_summary( int $user_id ): array {
	$user = get_userdata( $user_id );
	$out  = array(
		'name'       => '',
		'email'      => '',
		'phone'      => '',
		'since'      => '',
		'city'       => '',
		'address_ok' => false,
		'orders'     => 0,
		'active'     => 0,
		'latest'     => null,
	);
	if ( ! $user instanceof WP_User ) {
		return $out;
	}
	$out['name']  = $user->display_name ? $user->display_name : $user->user_login;
	$out['email'] = (string) $user->user_email;
	if ( $user->user_registered ) {
		$ts = strtotime( $user->user_registered . ' UTC' );
		if ( $ts ) {
			$out['since'] = wp_date( 'F Y', $ts );
		}
	}
	if ( ! sharea_wc() ) {
		return $out;
	}
	$customer          = new WC_Customer( $user_id );
	$out['phone']      = (string) $customer->get_billing_phone();
	$city              = (string) ( $customer->get_shipping_city() ? $customer->get_shipping_city() : $customer->get_billing_city() );
	$out['city']       = $city;
	$out['address_ok'] = '' !== trim( (string) $customer->get_billing_address_1() ) || '' !== trim( (string) $customer->get_shipping_address_1() );

	$statuses = array_keys( wc_get_order_statuses() );
	$all      = wc_get_orders(
		array(
			'customer_id' => $user_id,
			'status'      => $statuses,
			'limit'       => -1,
			'return'      => 'ids',
			'type'        => 'shop_order',
		)
	);
	$out['orders'] = is_array( $all ) ? count( $all ) : 0;

	$active = wc_get_orders(
		array(
			'customer_id' => $user_id,
			'status'      => array( 'wc-processing', 'wc-on-hold' ),
			'limit'       => -1,
			'return'      => 'ids',
			'type'        => 'shop_order',
		)
	);
	$out['active'] = is_array( $active ) ? count( $active ) : 0;

	if ( $out['orders'] ) {
		$latest = wc_get_orders(
			array(
				'customer_id' => $user_id,
				'status'      => $statuses,
				'limit'       => 1,
				'orderby'     => 'date',
				'order'       => 'DESC',
				'type'        => 'shop_order',
			)
		);
		$out['latest'] = ( is_array( $latest ) && isset( $latest[0] ) && $latest[0] instanceof WC_Order ) ? $latest[0] : null;
	}
	return $out;
}

/**
 * Colour family of an order status (pill styling): ok / run / wait / bad / mute.
 *
 * @param string $status Status without wc- prefix.
 */
function sharea_status_tone( string $status ): string {
	$map = array(
		'completed'      => 'ok',
		'processing'     => 'run',
		'on-hold'        => 'wait',
		'pending'        => 'wait',
		'checkout-draft' => 'mute',
		'cancelled'      => 'bad',
		'failed'         => 'bad',
		'refunded'       => 'mute',
	);
	return $map[ $status ] ?? 'mute';
}

/**
 * Arabic name of an order status (WooCommerce's name for custom statuses).
 *
 * @param string $status Status without wc- prefix.
 */
function sharea_status_label( string $status ): string {
	$ar = array(
		'completed'  => __( 'مكتمل', 'sharea-store' ),
		'processing' => __( 'قيد التجهيز', 'sharea-store' ),
		'on-hold'    => __( 'بانتظار التأكيد', 'sharea-store' ),
		'pending'    => __( 'بانتظار الدفع', 'sharea-store' ),
		'cancelled'  => __( 'ملغى', 'sharea-store' ),
		'failed'     => __( 'فشل الدفع', 'sharea-store' ),
		'refunded'   => __( 'مسترجع', 'sharea-store' ),
	);
	return $ar[ $status ] ?? (string) wc_get_order_status_name( $status );
}

/**
 * Status pill markup.
 *
 * @param WC_Order $order Order.
 */
function sharea_status_pill( $order ): string {
	if ( ! $order instanceof WC_Order ) {
		return '';
	}
	$status = (string) $order->get_status();
	return '<span class="st-pill st-' . esc_attr( sharea_status_tone( $status ) ) . '">' . esc_html( sharea_status_label( $status ) ) . '</span>';
}

/**
 * Order date in the store's format.
 *
 * @param WC_Order $order Order.
 */
function sharea_order_date( $order ): string {
	if ( ! $order instanceof WC_Order || ! $order->get_date_created() ) {
		return '';
	}
	return (string) wc_format_datetime( $order->get_date_created() );
}

/**
 * Arabic item-count label for an order.
 *
 * @param int $n Items.
 */
function sharea_items_label( int $n ): string {
	if ( 1 === $n ) {
		return __( 'منتج واحد', 'sharea-store' );
	}
	if ( 2 === $n ) {
		return __( 'منتجان', 'sharea-store' );
	}
	$num = sharea_ar_digits( (string) $n );
	$m   = $n % 100;
	if ( $m >= 3 && $m <= 10 ) {
		return $num . ' ' . __( 'منتجات', 'sharea-store' );
	}
	return $num . ' ' . __( 'منتجاً', 'sharea-store' );
}

/* ---------------------------------------------------------------------------
 * Google sign-in (Nextend Social Login) inside the login / register card.
 * ------------------------------------------------------------------------- */

/**
 * Is Nextend Social Login active with its shortcode registered?
 */
function sharea_has_social_login(): bool {
	return ( class_exists( 'NextendSocialLogin', false ) || shortcode_exists( 'nextend_social_login' ) ) && shortcode_exists( 'nextend_social_login' );
}

/**
 * Google button (Nextend) for logged-out visitors, wrapped in .sharea-social-login. Empty when Nextend is
 * inactive, so the raw shortcode text can never reach the page.
 */
function sharea_social_login_html(): string {
	if ( is_user_logged_in() || ! sharea_has_social_login() ) {
		return '';
	}
	$redirect = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' );
	$button   = do_shortcode( '[nextend_social_login provider="google" redirect="' . esc_url( $redirect ) . '"]' );
	if ( ! is_string( $button ) || '' === trim( $button ) || str_contains( $button, '[nextend_social_login' ) ) {
		return '';
	}
	return (string) apply_filters( 'sharea_social_login_html', '<div class="sharea-social-login">' . $button . '</div>' );
}

/**
 * Everything under the «أو» divider in the login card: Google (Nextend) and the phone login slot.
 * The divider is printed only when something follows it.
 */
function sharea_alt_login_html(): string {
	$social = sharea_social_login_html();
	ob_start();
	do_action( 'sharea_myaccount_phone_login' );
	$phone = trim( (string) ob_get_clean() );
	if ( '' === $social && '' === $phone ) {
		return '';
	}
	return '<div class="sharea-alt-login"><div class="auth-or" role="separator"><span>' . esc_html__( 'أو', 'sharea-store' ) . '</span></div>' . $social . $phone . '</div>';
}

/* ---------------------------------------------------------------------------
 * Phone numbers on «إنشاء حساب» and «إعدادات الحساب»: optional, Iran (+98) or Iraq (+964), saved to the
 * customer's billing phone in E.164 (+98912…, +96477…). WooCommerce verifies each form's own nonce
 * (woocommerce-register-nonce / save-account-details-nonce) before these hooks run.
 * ------------------------------------------------------------------------- */

/**
 * Read a posted phone + country code.
 *
 * @param string $name Field name (the code is posted as {name}_cc).
 * @return array{raw:string,cc:string,parsed:?array}|null Null when the field was not part of the request.
 */
function sharea_posted_phone( string $name ): ?array {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- verified by WC_Form_Handler before the calling hooks fire.
	if ( ! isset( $_POST[ $name ] ) ) {
		return null;
	}
	$raw = trim( sanitize_text_field( wp_unslash( $_POST[ $name ] ) ) );
	$cc  = isset( $_POST[ $name . '_cc' ] ) ? preg_replace( '/\D+/', '', sanitize_text_field( wp_unslash( $_POST[ $name . '_cc' ] ) ) ) : '';
	// phpcs:enable
	return array(
		'raw'    => $raw,
		'cc'     => (string) $cc,
		'parsed' => '' === $raw ? null : sharea_parse_phone( $raw, (string) $cc ),
	);
}

/**
 * Arabic error for an invalid optional phone.
 */
function sharea_phone_error_text(): string {
	return __( 'رقم الجوال غير صحيح. للعراق (+964) أدخل ١٠ أرقام تبدأ بـ 7، ولإيران (+98) أدخل ١٠ أرقام تبدأ بـ 9 (بدون الصفر في البداية).', 'sharea-store' );
}

/**
 * Save a phone in E.164 to the customer's billing phone.
 *
 * @param int    $user_id User.
 * @param string $e164    Number ('' clears it).
 */
function sharea_save_billing_phone( int $user_id, string $e164 ): void {
	if ( ! $user_id ) {
		return;
	}
	if ( sharea_wc() ) {
		$customer = new WC_Customer( $user_id );
		$customer->set_billing_phone( $e164 );
		$customer->save();
	} else {
		update_user_meta( $user_id, 'billing_phone', $e164 );
	}
}

/**
 * «إعدادات الحساب»: validate the optional phone.
 *
 * @param WP_Error $errors Errors.
 */
function sharea_validate_account_phone( $errors ): void {
	$p = sharea_posted_phone( 'account_billing_phone' );
	if ( null === $p || '' === $p['raw'] || ! $errors instanceof WP_Error ) {
		return;
	}
	if ( null === $p['parsed'] ) {
		$errors->add( 'account_billing_phone', sharea_phone_error_text() );
	}
}
add_action( 'woocommerce_save_account_details_errors', 'sharea_validate_account_phone', 10, 1 );

/**
 * «إعدادات الحساب»: save the phone (empty clears it).
 *
 * @param int $user_id User.
 */
function sharea_save_account_phone( $user_id ): void {
	$p = sharea_posted_phone( 'account_billing_phone' );
	if ( null === $p || ( '' !== $p['raw'] && null === $p['parsed'] ) ) {
		return;
	}
	sharea_save_billing_phone( (int) $user_id, $p['parsed'] ? $p['parsed']['e164'] : '' );
}
add_action( 'woocommerce_save_account_details', 'sharea_save_account_phone', 10, 1 );

/**
 * «إنشاء حساب»: optional phone field inside the register form.
 */
function sharea_register_phone_field(): void {
	$p = sharea_posted_phone( 'sharea_phone' );
	echo '<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide sharea-phone-row">';
	echo '<label for="reg_sharea_phone">' . esc_html__( 'رقم الجوال', 'sharea-store' ) . '&nbsp;<span class="optional">' . esc_html__( '(اختياري)', 'sharea-store' ) . '</span></label>';
	echo sharea_phone_field_html( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in sharea_phone_field_html().
		array(
			'name'        => 'sharea_phone',
			'id'          => 'reg_sharea_phone',
			'value'       => $p ? $p['raw'] : '',
			'cc'          => $p ? $p['cc'] : '',
			'describedby' => 'reg_sharea_phone_hint',
		)
	);
	echo '<span id="reg_sharea_phone_hint" class="field-hint">' . esc_html__( 'بدون الصفر في البداية. يُملأ تلقائياً عند إتمام الطلب.', 'sharea-store' ) . '</span>';
	echo '</p>';
}
add_action( 'woocommerce_register_form', 'sharea_register_phone_field', 5 );

/**
 * «إنشاء حساب»: validate the optional phone (also runs for checkout sign-ups, where the field is absent).
 *
 * @param string   $username Username.
 * @param string   $email    E-mail.
 * @param WP_Error $errors   Errors.
 */
function sharea_validate_register_phone( $username, $email, $errors ): void {
	$p = sharea_posted_phone( 'sharea_phone' );
	if ( null === $p || '' === $p['raw'] || ! $errors instanceof WP_Error ) {
		return;
	}
	if ( null === $p['parsed'] ) {
		$errors->add( 'sharea_phone', sharea_phone_error_text() );
	}
}
add_action( 'woocommerce_register_post', 'sharea_validate_register_phone', 10, 3 );

/**
 * «إنشاء حساب»: save the phone on the new customer.
 *
 * @param int $customer_id New customer.
 */
function sharea_save_register_phone( $customer_id ): void {
	$p = sharea_posted_phone( 'sharea_phone' );
	if ( null === $p || null === $p['parsed'] ) {
		return;
	}
	sharea_save_billing_phone( (int) $customer_id, $p['parsed']['e164'] );
}
add_action( 'woocommerce_created_customer', 'sharea_save_register_phone', 10, 1 );

/**
 * Normalise the phone typed on «تعديل العنوان» too (same rules as checkout).
 */
add_filter( 'woocommerce_process_myaccount_field_billing_phone', 'sharea_process_phone' );

/* ---------------------------------------------------------------------------
 * Phone login slot («الدخول برقم الجوال») — honest placeholder until an SMS gateway exists.
 * Printed through do_action( 'sharea_myaccount_phone_login' ); an SMS / OTP plugin can
 * remove_action( 'sharea_myaccount_phone_login', 'sharea_phone_login_slot' ) and hook its own form.
 * Shown only while Customizer → «اطلاعات فروشگاه الشارع» → sharea_phone_login_slot is on (default on).
 * ------------------------------------------------------------------------- */

/**
 * Default (disabled) phone login slot.
 */
function sharea_phone_login_slot(): void {
	if ( is_user_logged_in() || ! get_theme_mod( 'sharea_phone_login_slot', true ) ) {
		return;
	}
	echo '<div class="phone-login is-soon" aria-disabled="true">';
	echo '<p class="pl-h">' . sharea_ms( 'smartphone' ) . '<span>' . esc_html__( 'الدخول برقم الجوال', 'sharea-store' ) . '</span><span class="soon-badge">' . esc_html__( 'قريبًا', 'sharea-store' ) . '</span></p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<fieldset disabled class="pl-fs"><legend class="screen-reader-text">' . esc_html__( 'الدخول برقم الجوال (غير متاح حالياً)', 'sharea-store' ) . '</legend>';
	echo sharea_phone_field_html( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in sharea_phone_field_html().
		array(
			'name'        => 'sharea_login_phone',
			'id'          => 'sharea_login_phone',
			'disabled'    => true,
			'describedby' => 'sharea_login_phone_note',
		)
	);
	echo '</fieldset>';
	echo '<p class="pl-note" id="sharea_login_phone_note">' . esc_html__( 'قريبًا — الدخول برمز SMS، يمكنك الآن استخدام Google أو البريد الإلكتروني', 'sharea-store' ) . '</p>';
	echo '</div>';
}
add_action( 'sharea_myaccount_phone_login', 'sharea_phone_login_slot', 10 );

/**
 * Account page: Arabic heading of the current endpoint (used by page.php).
 */
function sharea_account_title(): string {
	if ( ! is_user_logged_in() ) {
		if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'lost-password' ) ) {
			return __( 'استعادة كلمة المرور', 'sharea-store' );
		}
		return __( 'حسابي', 'sharea-store' );
	}
	if ( function_exists( 'is_wc_endpoint_url' ) ) {
		if ( is_wc_endpoint_url( 'view-order' ) ) {
			return __( 'تفاصيل الطلب', 'sharea-store' );
		}
		foreach ( array( 'orders', 'edit-address', 'edit-account', 'downloads', 'payment-methods', 'add-payment-method' ) as $ep ) {
			if ( is_wc_endpoint_url( $ep ) ) {
				$items = wc_get_account_menu_items();
				if ( 'add-payment-method' === $ep ) {
					return __( 'إضافة طريقة دفع', 'sharea-store' );
				}
				return isset( $items[ $ep ] ) ? wp_strip_all_tags( (string) $items[ $ep ] ) : __( 'حسابي', 'sharea-store' );
			}
		}
	}
	return __( 'حسابي', 'sharea-store' );
}

/**
 * A leftover [nextend_social_login] in the «لوحة حسابي» page content prints as raw text when Nextend is
 * deactivated. Remove the tag from that page's content only while the shortcode is not registered.
 *
 * @param string $content Content.
 */
function sharea_strip_orphan_nextend( $content ) {
	if ( ! is_string( $content ) || shortcode_exists( 'nextend_social_login' ) || ! str_contains( $content, '[nextend_social_login' ) ) {
		return $content;
	}
	if ( ! function_exists( 'is_account_page' ) || ! is_account_page() ) {
		return $content;
	}
	return (string) preg_replace( '/\[nextend_social_login[^\]]*\]/', '', $content );
}
add_filter( 'the_content', 'sharea_strip_orphan_nextend', 9 );
