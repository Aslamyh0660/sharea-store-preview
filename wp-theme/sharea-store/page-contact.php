<?php
/**
 * اتصل بنا (v21 contact.html). Values come from the Customizer; the landline shows only when set.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

get_header();
sharea_page_head( __( 'اتصل بنا', 'sharea-store' ), __( 'طرق التواصل مع متجر الشارع.', 'sharea-store' ) );

$sharea_phone    = sharea_opt( 'phone' );
$sharea_landline = sharea_opt( 'landline' );
$sharea_wa       = sharea_whatsapp_url();
$sharea_phone_p  = array();
if ( $sharea_landline ) {
	$sharea_phone_p[] = esc_html__( 'الهاتف الثابت:', 'sharea-store' ) . ' ' . sharea_a( sharea_tel_href( $sharea_landline ), $sharea_landline, true );
}
if ( $sharea_phone ) {
	$sharea_phone_p[] = esc_html__( 'الجوال:', 'sharea-store' ) . ' ' . sharea_a( sharea_tel_href( $sharea_phone ), $sharea_phone, true );
}
$sharea_other = array();
if ( sharea_opt( 'bot' ) ) {
	$sharea_other[] = esc_html__( 'بوت تلغرام:', 'sharea-store' ) . ' ' . sharea_a( sharea_opt( 'bot' ), sharea_handle( sharea_opt( 'bot' ) ), true, true );
}
if ( sharea_opt( 'telegram' ) ) {
	$sharea_other[] = esc_html__( 'قناة تلغرام:', 'sharea-store' ) . ' ' . sharea_a( sharea_opt( 'telegram' ), sharea_handle( sharea_opt( 'telegram' ) ), true, true );
}
if ( sharea_opt( 'instagram' ) ) {
	$sharea_other[] = esc_html__( 'إنستغرام:', 'sharea-store' ) . ' ' . sharea_a( sharea_opt( 'instagram' ), sharea_handle( sharea_opt( 'instagram' ) ), true, true );
}
if ( $sharea_wa && $sharea_phone ) {
	$sharea_other[] = esc_html__( 'واتساب:', 'sharea-store' ) . ' ' . sharea_a( $sharea_wa, $sharea_phone, true, true );
}

$sharea_sections = array(
	array(
		__( 'العنوان', 'sharea-store' ),
		array_filter(
			array(
				esc_html( sharea_opt( 'address' ) ),
				sharea_opt( 'postcode' ) ? esc_html__( 'الرمز البريدي:', 'sharea-store' ) . ' <span dir="ltr">' . esc_html( sharea_opt( 'postcode' ) ) . '</span>' : '',
			)
		),
	),
);
if ( $sharea_phone_p ) {
	$sharea_sections[] = array( __( 'الهاتف', 'sharea-store' ), $sharea_phone_p );
}
$sharea_sections[] = array( __( 'ساعات الرد', 'sharea-store' ), array( esc_html( sharea_opt( 'hours' ) ) ) );
if ( $sharea_other ) {
	$sharea_sections[] = array( __( 'قنوات أخرى', 'sharea-store' ), $sharea_other );
}
sharea_legal_body( $sharea_sections );
sharea_editor_content();
get_footer();
