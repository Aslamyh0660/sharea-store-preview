<?php
/**
 * Customizer: store contact data, shipping text, eNamad / Zarinpal seal code.
 * (Admin labels are Persian for the shop owner; storefront output stays Arabic.)
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitize a trust-seal embed (eNamad / Zarinpal). Users with unfiltered_html keep the exact
 * code the provider gives (it can contain referrerpolicy / script); others get wp_kses_post.
 *
 * @param string $value Raw value.
 */
function sharea_sanitize_embed( $value ): string {
	$value = is_string( $value ) ? trim( $value ) : '';
	if ( current_user_can( 'unfiltered_html' ) ) {
		return $value;
	}
	return wp_kses_post( $value );
}

/**
 * Sanitize a phone-like value (digits, +, spaces, dashes).
 *
 * @param string $value Raw value.
 */
function sharea_sanitize_phone( $value ): string {
	$value = sharea_latin_digits( is_string( $value ) ? $value : '' );
	return trim( preg_replace( '/[^0-9+\-\s]/', '', $value ) );
}

/**
 * Register the «الشارع» Customizer panel.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function sharea_customize_register( WP_Customize_Manager $wp_customize ): void {
	$d = sharea_defaults();

	$wp_customize->add_section(
		'sharea_store',
		array(
			'title'       => __( 'اطلاعات فروشگاه الشارع', 'sharea-store' ),
			'description' => __( 'این مقادیر در فوتر، صفحه‌ی «اتصل بنا»، «الدعم» و دکمه‌ی شناور نمایش داده می‌شوند (متن‌ها به عربی نوشته شوند).', 'sharea-store' ),
			'priority'    => 30,
		)
	);

	$fields = array(
		'phone'         => array( __( 'شماره موبایل / واتساپ نمایشی', 'sharea-store' ), 'text', 'sharea_sanitize_phone' ),
		'landline'      => array( __( 'شماره تلفن ثابت (خالی = نمایش داده نمی‌شود)', 'sharea-store' ), 'text', 'sharea_sanitize_phone' ),
		'whatsapp'      => array( __( 'شماره واتساپ بین‌المللی (مثل 989112197022)', 'sharea-store' ), 'text', 'sharea_sanitize_phone' ),
		'address'       => array( __( 'نشانی (عربی)', 'sharea-store' ), 'text', 'sanitize_text_field' ),
		'postcode'      => array( __( 'کد پستی', 'sharea-store' ), 'text', 'sanitize_text_field' ),
		'instagram'     => array( __( 'لینک اینستاگرام', 'sharea-store' ), 'url', 'esc_url_raw' ),
		'telegram'      => array( __( 'لینک کانال تلگرام', 'sharea-store' ), 'url', 'esc_url_raw' ),
		'bot'           => array( __( 'لینک ربات تلگرام', 'sharea-store' ), 'url', 'esc_url_raw' ),
		'hours'         => array( __( 'ساعات پاسخ‌گویی (عربی)', 'sharea-store' ), 'text', 'sanitize_text_field' ),
		'ship_note'     => array( __( 'نوار اطلاع‌رسانی ارسال در سبد خرید و تسویه (عربی)', 'sharea-store' ), 'textarea', 'sanitize_textarea_field' ),
		'shipping_text' => array( __( 'متن تب «الشحن والتوصيل» در صفحه محصول (عربی)', 'sharea-store' ), 'textarea', 'sanitize_textarea_field' ),
		'enamad'        => array( __( 'کد نماد اینماد (HTML کامل که سایت اینماد می‌دهد)', 'sharea-store' ), 'textarea', 'sharea_sanitize_embed' ),
		'zarinpal'      => array( __( 'کد نشان اعتماد زرین‌پال (اختیاری)', 'sharea-store' ), 'textarea', 'sharea_sanitize_embed' ),
	);

	$wp_customize->add_setting(
		'sharea_phone_login_slot',
		array(
			'default'           => true,
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => 'wp_validate_boolean',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'sharea_phone_login_slot',
		array(
			'label'       => __( 'نمایش بخش «ورود با شماره موبایل» (غیرفعال، با برچسب «به‌زودی») در کارت ورود', 'sharea-store' ),
			'description' => __( 'تا وقتی درگاه پیامک وصل نشده، این بخش فقط اطلاع‌رسانی است و کدی ارسال نمی‌کند.', 'sharea-store' ),
			'section'     => 'sharea_store',
			'type'        => 'checkbox',
		)
	);

	foreach ( $fields as $key => $f ) {
		$wp_customize->add_setting(
			'sharea_' . $key,
			array(
				'default'           => $d[ $key ] ?? '',
				'type'              => 'theme_mod',
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => $f[2],
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			'sharea_' . $key,
			array(
				'label'   => $f[0],
				'section' => 'sharea_store',
				'type'    => $f[1],
			)
		);
	}
}
add_action( 'customize_register', 'sharea_customize_register' );
