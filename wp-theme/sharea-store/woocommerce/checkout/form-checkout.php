<?php
/**
 * Checkout form (v21 checkout.html look): steps + shipping note + customer details on one side,
 * order summary + payment methods on the other.
 *
 * WooCommerce's checkout template is checkout/form-checkout.php (the spec's "checkout/checkout.php").
 * Copied from WooCommerce templates/checkout/form-checkout.php (9.4.0): the form, every hook, #customer_details,
 * #order_review and the payment section are unchanged, so coupons, the terms checkbox and gateways
 * (e.g. Zarinpal plugins) keep working. No fake login is forced; guest / account rules come from WooCommerce settings.
 *
 * @package sharea-store
 * @version 9.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_checkout_form', $checkout );

// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}

?>

<form name="checkout" method="post" class="checkout woocommerce-checkout two" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__( 'Checkout', 'woocommerce' ); ?>">

	<div class="co-main">
		<ol class="flow-steps" aria-label="<?php esc_attr_e( 'مراحل الطلب', 'sharea-store' ); ?>">
			<li class="on cur" aria-current="step"><span><?php echo esc_html( sharea_ar_digits( '1' ) ); ?></span><b><?php esc_html_e( 'البيانات', 'sharea-store' ); ?></b></li>
			<li><span><?php echo esc_html( sharea_ar_digits( '2' ) ); ?></span><b><?php esc_html_e( 'الدفع', 'sharea-store' ); ?></b></li>
			<li><span><?php echo esc_html( sharea_ar_digits( '3' ) ); ?></span><b><?php esc_html_e( 'التأكيد', 'sharea-store' ); ?></b></li>
		</ol>
		<p class="ship-note"><?php echo sharea_ms( 'local_shipping' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo sharea_protect_brand( esc_html( sharea_opt( 'ship_note' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>

		<?php if ( $checkout->get_checkout_fields() ) : ?>

			<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

			<div class="col2-set form sum" id="customer_details">
				<div class="col-1">
					<?php do_action( 'woocommerce_checkout_billing' ); ?>
				</div>

				<div class="col-2">
					<?php do_action( 'woocommerce_checkout_shipping' ); ?>
				</div>
			</div>

			<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

		<?php endif; ?>
	</div>

	<div class="co-side">
		<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>

		<div class="sec-head" style="margin:22px 0 10px"><h2 id="order_review_heading"><?php esc_html_e( 'ملخص الطلب', 'sharea-store' ); ?></h2></div>

		<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

		<div id="order_review" class="woocommerce-checkout-review-order sum">
			<?php do_action( 'woocommerce_checkout_order_review' ); ?>
		</div>

		<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
	</div>

</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
