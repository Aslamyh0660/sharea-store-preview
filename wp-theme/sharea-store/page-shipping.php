<?php
/**
 * سياسة الشحن (v21 shipping.html) + editor content.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

get_header();
sharea_page_head( __( 'سياسة الشحن', 'sharea-store' ), __( 'أين نشحن، وكم يستغرق، وكم يكلّف.', 'sharea-store' ) );
sharea_legal_body(
	array(
		array( __( 'نطاق الشحن', 'sharea-store' ), array( esc_html__( 'نشحن إلى جميع المدن الإيرانية فقط. لا يوجد شحن إلى خارج إيران حالياً.', 'sharea-store' ) ) ),
		array( __( 'مدة الشحن', 'sharea-store' ), array( esc_html__( 'من ٢ إلى ٥ أيام عمل تقريباً بعد تأكيد الطلب، حسب المدينة.', 'sharea-store' ) ) ),
		array( __( 'تكلفة الشحن', 'sharea-store' ), array( esc_html__( 'تظهر تكلفة الشحن بوضوح مع المبلغ الإجمالي قبل الدفع.', 'sharea-store' ) ) ),
		array( __( 'التتبع', 'sharea-store' ), array( esc_html__( 'يصلك رمز التتبع برسالة نصية بعد تسليم الطلب لشركة الشحن.', 'sharea-store' ) ) ),
	)
);
sharea_editor_content();
get_footer();
