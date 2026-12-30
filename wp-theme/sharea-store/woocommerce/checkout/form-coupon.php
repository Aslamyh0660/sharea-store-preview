<?php
/**
 * Checkout coupon: a collapsible Sharea card («لديك رمز خصم؟») instead of WooCommerce's grey notice bar.
 * WooCommerce's checkout.js opens it through a.showcoupon (aria-expanded kept in sync) and applies it by AJAX.
 *
 * Copied from WooCommerce templates/checkout/form-coupon.php (9.8.0): the message filter, form id/classes,
 * field and button names are unchanged.
 *
 * @package sharea-store
 * @version 9.8.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! wc_coupons_enabled() ) { // @codingStandardsIgnoreLine.
	return;
}

?>
<div class="woocommerce-form-coupon-toggle co-toggle">
	<span class="co-t-ic" aria-hidden="true"><?php echo sharea_ms( 'sell' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
	<?php
		/**
		 * Filter checkout coupon message.
		 *
		 * @param string $message coupon message.
		 * @return string Filtered message.
		 *
		 * @since 1.0.0
		 */
		echo wp_kses_post( apply_filters( 'woocommerce_checkout_coupon_message', '<span class="co-t-tx">' . esc_html__( 'لديك رمز خصم؟', 'sharea-store' ) . '</span> <a href="#" role="button" aria-label="' . esc_attr__( 'أدخل رمز الخصم', 'sharea-store' ) . '" aria-controls="woocommerce-checkout-form-coupon" aria-expanded="false" class="showcoupon co-t-btn">' . esc_html__( 'أدخل الرمز', 'sharea-store' ) . '</a>' ) );
	?>
</div>

<form class="checkout_coupon woocommerce-form-coupon co-coupon" method="post" style="display:none" id="woocommerce-checkout-form-coupon">

	<p class="form-row form-row-first">
		<label for="coupon_code" class="screen-reader-text"><?php esc_html_e( 'رمز الخصم:', 'sharea-store' ); ?></label>
		<input type="text" name="coupon_code" class="input-text" placeholder="<?php esc_attr_e( 'رمز الخصم', 'sharea-store' ); ?>" id="coupon_code" value="" dir="ltr" autocomplete="off" spellcheck="false" />
	</p>

	<p class="form-row form-row-last">
		<button type="submit" class="button<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'woocommerce' ); ?>"><?php esc_html_e( 'تطبيق', 'sharea-store' ); ?></button>
	</p>

	<div class="clear"></div>
</form>
