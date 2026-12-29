<?php
/**
 * دليل الشراء (v21 guide.html) + editor content.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

get_header();
sharea_page_head( __( 'دليل الشراء', 'sharea-store' ), __( 'خطوات الشراء من متجر الشارع.', 'sharea-store' ) );
sharea_legal_body(
	array(
		array( __( '١. اختيار المنتج', 'sharea-store' ), array( esc_html__( 'تصفّح المتجر أو ابحث عن المنتج، واختر الوزن أو المقاس والكمية.', 'sharea-store' ) ) ),
		array( __( '٢. السلة', 'sharea-store' ), array( esc_html__( 'أضف المنتج إلى السلة وراجع المنتجات والمجموع.', 'sharea-store' ) ) ),
		array( __( '٣. إدخال البيانات', 'sharea-store' ), array( esc_html__( 'أدخل الاسم ورقم الجوال وعنوان الشحن داخل إيران.', 'sharea-store' ) ) ),
		array( __( '٤. الدفع', 'sharea-store' ), array( esc_html__( 'راجع تكلفة الشحن والمبلغ الإجمالي، ثم ادفع عبر بوابة الدفع البنكية.', 'sharea-store' ) ) ),
		array( __( '٥. التأكيد والتتبع', 'sharea-store' ), array( esc_html__( 'يظهر رقم الطلب بحالة بانتظار الدفع، ويتأكد الطلب فور إتمام الدفع، ثم يصلك رمز التتبع بعد الشحن.', 'sharea-store' ) ) ),
	)
);
sharea_editor_content();
get_footer();
