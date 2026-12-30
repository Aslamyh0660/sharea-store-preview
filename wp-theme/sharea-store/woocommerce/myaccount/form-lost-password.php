<?php
/**
 * Lost password: same centred navy & gold card as the login form.
 *
 * Copied from WooCommerce templates/myaccount/form-lost-password.php (9.2.0): field, hooks and nonce unchanged.
 *
 * @package sharea-store
 * @version 9.2.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_lost_password_form' );
?>
<div class="auth-wrap">
<div class="auth-card">
	<div class="auth-brand">
		<span class="auth-ic" aria-hidden="true"><?php echo sharea_ms( 'lock_reset' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<h2 class="auth-h"><?php esc_html_e( 'نسيت كلمة المرور؟', 'sharea-store' ); ?></h2>
	</div>

	<form method="post" class="woocommerce-ResetPassword lost_reset_password">

		<p class="auth-sub muted"><?php echo apply_filters( 'woocommerce_lost_password_message', esc_html__( 'أدخل بريدك الإلكتروني أو اسم المستخدم، وسنرسل إليك رابطاً لتعيين كلمة مرور جديدة.', 'sharea-store' ) ); ?></p><?php // @codingStandardsIgnoreLine ?>

		<p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-first">
			<label for="user_login"><?php esc_html_e( 'البريد الإلكتروني أو اسم المستخدم', 'sharea-store' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
			<input class="woocommerce-Input woocommerce-Input--text input-text" type="text" name="user_login" id="user_login" autocomplete="username" dir="auto" required aria-required="true" />
		</p>

		<div class="clear"></div>

		<?php do_action( 'woocommerce_lostpassword_form' ); ?>

		<p class="woocommerce-form-row form-row auth-submit">
			<input type="hidden" name="wc_reset_password" value="true" />
			<button type="submit" class="woocommerce-Button button alt<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" value="<?php esc_attr_e( 'Reset password', 'woocommerce' ); ?>"><?php echo sharea_ms( 'send' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'إرسال رابط الاستعادة', 'sharea-store' ); ?></button>
		</p>

		<?php wp_nonce_field( 'lost_password', 'woocommerce-lost-password-nonce' ); ?>

	</form>

	<p class="auth-alt"><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo sharea_ms( 'arrow_forward' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'العودة لتسجيل الدخول', 'sharea-store' ); ?></a></p>
</div>
</div>
<?php
do_action( 'woocommerce_after_lost_password_form' );
