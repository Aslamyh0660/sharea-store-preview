<?php
/**
 * شروط الإلغاء والإرجاع (v21 returns.html) + editor content.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

get_header();
sharea_page_head( __( 'شروط الإلغاء والإرجاع', 'sharea-store' ), __( 'متى وكيف تلغي طلبك أو ترجعه.', 'sharea-store' ) );
sharea_legal_body(
	array(
		array( __( 'المهلة', 'sharea-store' ), array( esc_html__( 'يمكن طلب الإرجاع خلال ٧ أيام عمل من تاريخ الاستلام.', 'sharea-store' ) ) ),
		array( __( 'شروط المنتج', 'sharea-store' ), array( esc_html__( 'أن يكون المنتج سليماً وغير مستخدم ومع تغليفه الأصلي. المأكولات المعبأة تُقبل فقط إذا لم تُفتح.', 'sharea-store' ) ) ),
		array( __( 'خطوات الإرجاع', 'sharea-store' ), array( esc_html__( '١) تواصل مع الدعم واذكر رقم الطلب. ٢) أرسل المنتج إلى العنوان الذي نرسله لك. ٣) بعد فحص المنتج نعيد المبلغ إلى بطاقتك البنكية خلال أيام عمل قليلة.', 'sharea-store' ) ) ),
		array( __( 'إلغاء الطلب', 'sharea-store' ), array( esc_html__( 'يمكن إلغاء الطلب قبل شحنه مجاناً عبر الدعم، ويُعاد المبلغ كاملاً.', 'sharea-store' ) ) ),
	)
);
sharea_editor_content();
get_footer();
