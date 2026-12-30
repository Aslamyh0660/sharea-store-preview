<?php
/**
 * Lost password e-mail sent: confirmation card in the login card style.
 *
 * Copied from WooCommerce templates/myaccount/lost-password-confirmation.php (3.9.0): the success notice,
 * both hooks and the confirmation-message filter are unchanged.
 *
 * @package sharea-store
 * @version 3.9.0
 */

defined( 'ABSPATH' ) || exit;

wc_print_notice( esc_html__( 'تم إرسال رسالة استعادة كلمة المرور.', 'sharea-store' ) );
?>
<div class="auth-wrap">
<div class="auth-card auth-done">
	<div class="auth-brand">
		<span class="auth-ic ok" aria-hidden="true"><?php echo sharea_ms( 'mark_email_read' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<h2 class="auth-h"><?php esc_html_e( 'تفقّد بريدك الإلكتروني', 'sharea-store' ); ?></h2>
	</div>

	<?php do_action( 'woocommerce_before_lost_password_confirmation_message' ); ?>

	<p class="auth-sub"><?php echo esc_html( apply_filters( 'woocommerce_lost_password_confirmation_message', esc_html__( 'أرسلنا رابط استعادة كلمة المرور إلى البريد المسجّل في حسابك، وقد يستغرق وصوله عدة دقائق. يُرجى الانتظار ١٠ دقائق على الأقل قبل طلب رابط جديد، وتفقّد مجلد الرسائل غير المرغوب فيها.', 'sharea-store' ) ) ); ?></p>

	<?php do_action( 'woocommerce_after_lost_password_confirmation_message' ); ?>

	<p class="auth-alt"><a class="btn btn-line btn-sm" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo sharea_ms( 'arrow_forward' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'العودة لتسجيل الدخول', 'sharea-store' ); ?></a></p>
</div>
</div>
