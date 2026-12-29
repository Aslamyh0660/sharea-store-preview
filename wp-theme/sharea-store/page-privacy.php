<?php
/**
 * سياسة الخصوصية (v21 privacy.html) + editor content.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

get_header();
sharea_page_head( __( 'سياسة الخصوصية', 'sharea-store' ), __( 'كيف نجمع بياناتك ونستخدمها ونحميها.', 'sharea-store' ) );
sharea_legal_body(
	array(
		array( __( 'البيانات التي نجمعها', 'sharea-store' ), array( esc_html__( 'الاسم، ورقم الجوال، وعنوان الشحن، وتفاصيل الطلب.', 'sharea-store' ) ) ),
		array( __( 'لماذا نجمعها', 'sharea-store' ), array( esc_html__( 'لتسجيل الطلب وشحنه، والتواصل معك بشأنه، وتسجيل الدخول برمز التحقق.', 'sharea-store' ) ) ),
		array( __( 'مدة الاحتفاظ', 'sharea-store' ), array( esc_html__( 'نحتفظ بالبيانات طوال مدة نشاط الحساب وبالقدر الذي تفرضه القوانين المحاسبية، ويمكنك طلب حذفها عبر الدعم.', 'sharea-store' ) ) ),
		array( __( 'مشاركة البيانات', 'sharea-store' ), array( esc_html__( 'لا نبيع بياناتك ولا نشاركها مع أي جهة، إلا شركة الشحن بالقدر اللازم لتوصيل الطلب أو عند طلب جهة قانونية مختصة.', 'sharea-store' ) ) ),
	)
);
sharea_editor_content();
get_footer();
