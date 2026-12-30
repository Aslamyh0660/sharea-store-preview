<?php
/**
 * "Order received" line (Arabic default text; the core filter still lets plugins change it).
 *
 * Copied from WooCommerce templates/checkout/order-received.php (8.8.0).
 *
 * @package sharea-store
 * @version 8.8.0
 */

defined( 'ABSPATH' ) || exit;
?>

<p class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received">
	<?php
	/**
	 * Filter the message shown after a checkout is complete.
	 *
	 * @since 2.2.0
	 *
	 * @param string         $message The message.
	 * @param WC_Order|false $order   The order created during checkout, or false if order data is not available.
	 */
	$message = apply_filters(
		'woocommerce_thankyou_order_received_text',
		esc_html__( 'تم تسجيل طلبك بنجاح. احتفظ برقم الطلب لمتابعته مع فريق الدعم.', 'sharea-store' ),
		$order
	);

	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo $message;
	?>
</p>
