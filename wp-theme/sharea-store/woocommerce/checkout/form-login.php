<?php
/**
 * Checkout login: a collapsible Sharea card («لديك حساب؟») instead of WooCommerce's grey notice bar.
 * WooCommerce's checkout.js opens / closes the form through a.showlogin, exactly as before.
 *
 * Copied from WooCommerce templates/checkout/form-login.php (10.0.0): conditions, filters and the
 * woocommerce_login_form() call (redirect back to checkout, hidden until opened) are unchanged.
 *
 * @package sharea-store
 * @version 10.0.0
 */

defined( 'ABSPATH' ) || exit;

$registration_at_checkout   = WC_Checkout::instance()->is_registration_enabled();
$login_reminder_at_checkout = 'yes' === get_option( 'woocommerce_enable_checkout_login_reminder' );

if ( is_user_logged_in() ) {
	return;
}

if ( $login_reminder_at_checkout ) : ?>
	<div class="woocommerce-form-login-toggle co-toggle">
		<span class="co-t-ic" aria-hidden="true"><?php echo sharea_ms( 'person' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<span class="co-t-tx"><?php echo sharea_protect_brand( wp_kses_post( apply_filters( 'woocommerce_checkout_login_message', esc_html__( 'لديك حساب في الشارع؟', 'sharea-store' ) ) ) ); // phpcs:ignore WooCommerce.Commenting.CommentHooks.MissingHookComment, WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<a href="#" class="showlogin co-t-btn" role="button" aria-controls="sharea-co-login"><?php esc_html_e( 'سجّل الدخول', 'sharea-store' ); ?><?php echo sharea_ms( 'expand_more' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
	</div>
	<?php
endif;

if ( $registration_at_checkout || $login_reminder_at_checkout ) :

	// Always show the form after a login attempt.
	$show_form = isset( $_POST['login'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing

	echo '<div class="co-login-wrap" id="sharea-co-login">';
	woocommerce_login_form(
		array(
			'message'  => esc_html__( 'إذا اشتريت منا من قبل، أدخل بياناتك هنا. وإن كنت عميلاً جديداً فتابع إلى قسم البيانات.', 'sharea-store' ),
			'redirect' => wc_get_checkout_url(),
			'hidden'   => ! $show_form,
		)
	);
	echo '</div>';
endif;
