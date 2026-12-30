<?php
/**
 * Thank-you / order received: celebratory navy & gold card (order number, date, total, payment method, status,
 * «عرض الطلب» / «العودة للمتجر»), then the gateway instructions and WooCommerce's order details
 * (items + totals + addresses). A failed payment gets a calm crimson card with «إعادة الدفع».
 *
 * Copied from WooCommerce templates/checkout/thankyou.php (11.2.0): the failed-text filter, order-received
 * template, overview classes and both thank-you hooks (woocommerce_thankyou_{gateway}, woocommerce_thankyou)
 * are unchanged, so gateways (COD / bank transfer / Zarinpal) keep printing their own notes.
 *
 * @package sharea-store
 * @version 11.2.0
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="woocommerce-order sharea-ty">

	<?php
	if ( $order ) :

		do_action( 'woocommerce_before_thankyou', $order->get_id() );
		?>

		<?php if ( $order->has_status( 'failed' ) ) : ?>

			<?php
			$default_order_failed_text = esc_html__( 'للأسف لم تتم عملية الدفع، فقد رفض البنك أو بوابة الدفع المعاملة. يمكنك المحاولة مرة أخرى.', 'sharea-store' );

			/**
			 * Filters the message shown when an order has failed.
			 *
			 * @param string   $message The failed order message.
			 * @param WC_Order $order   The failed order.
			 *
			 * @since 11.2.0
			 */
			$order_failed_text = apply_filters( 'woocommerce_thankyou_order_failed_text', $default_order_failed_text, $order );
			$order_failed_text = is_string( $order_failed_text ) ? $order_failed_text : $default_order_failed_text;
			?>

			<section class="ty-card ty-failed" aria-labelledby="sharea-ty-h">
				<span class="ty-ic" aria-hidden="true"><?php echo sharea_ms( 'error' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2 id="sharea-ty-h"><?php esc_html_e( 'لم يكتمل الدفع', 'sharea-store' ); ?></h2>

				<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed"><?php echo wp_kses_post( $order_failed_text ); ?></p>

				<p class="ty-no muted">
					<?php
					/* translators: %s: order number. */
					echo esc_html( sprintf( __( 'رقم الطلب: %s', 'sharea-store' ), sharea_ar_digits( (string) $order->get_order_number() ) ) );
					?>
				</p>

				<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed-actions ty-acts">
					<a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="button alt pay"><?php echo sharea_ms( 'refresh' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'إعادة الدفع', 'sharea-store' ); ?></a>
					<?php if ( is_user_logged_in() ) : ?>
						<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="button pay"><?php echo sharea_ms( 'person' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'حسابي', 'sharea-store' ); ?></a>
					<?php endif; ?>
					<a href="<?php echo esc_url( sharea_page_url( 'support' ) ); ?>" class="button"><?php echo sharea_ms( 'support_agent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'الدعم', 'sharea-store' ); ?></a>
				</p>
			</section>

		<?php else : ?>

			<section class="ty-card ty-ok" aria-labelledby="sharea-ty-h">
				<span class="ty-ic" aria-hidden="true"><?php echo sharea_ms( 'check_circle', 'fill' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2 id="sharea-ty-h"><?php esc_html_e( 'شكراً لك! تم استلام طلبك', 'sharea-store' ); ?></h2>

				<?php wc_get_template( 'checkout/order-received.php', array( 'order' => $order ) ); ?>

				<ul class="woocommerce-order-overview woocommerce-thankyou-order-details order_details">

					<li class="woocommerce-order-overview__order order">
						<?php esc_html_e( 'رقم الطلب', 'sharea-store' ); ?>
						<strong><?php echo esc_html( sharea_ar_digits( (string) $order->get_order_number() ) ); ?></strong>
					</li>

					<li class="woocommerce-order-overview__date date">
						<?php esc_html_e( 'التاريخ', 'sharea-store' ); ?>
						<strong><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></strong>
					</li>

					<?php if ( is_user_logged_in() && $order->get_user_id() === get_current_user_id() && $order->get_billing_email() ) : ?>
						<li class="woocommerce-order-overview__email email">
							<?php esc_html_e( 'البريد الإلكتروني', 'sharea-store' ); ?>
							<strong><bdi dir="ltr"><?php echo esc_html( $order->get_billing_email() ); ?></bdi></strong>
						</li>
					<?php endif; ?>

					<li class="woocommerce-order-overview__total total">
						<?php esc_html_e( 'الإجمالي', 'sharea-store' ); ?>
						<strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong>
					</li>

					<?php if ( $order->get_payment_method_title() ) : ?>
						<li class="woocommerce-order-overview__payment-method method">
							<?php esc_html_e( 'طريقة الدفع', 'sharea-store' ); ?>
							<strong><?php echo wp_kses_post( $order->get_payment_method_title() ); ?></strong>
						</li>
					<?php endif; ?>

					<li class="woocommerce-order-overview__status status">
						<?php esc_html_e( 'الحالة', 'sharea-store' ); ?>
						<strong><?php echo sharea_status_pill( $order ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
					</li>

				</ul>

				<div class="ty-acts">
					<?php if ( is_user_logged_in() && $order->get_user_id() === get_current_user_id() ) : ?>
						<a class="btn btn-gold" href="<?php echo esc_url( $order->get_view_order_url() ); ?>"><?php echo sharea_ms( 'receipt_long' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'عرض الطلب', 'sharea-store' ); ?></a>
					<?php endif; ?>
					<a class="btn btn-line" href="<?php echo esc_url( sharea_shop_url() ); ?>"><?php echo sharea_ms( 'storefront' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'العودة للمتجر', 'sharea-store' ); ?></a>
				</div>
			</section>

		<?php endif; ?>

		<div class="ty-details">
			<?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>
			<?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>
		</div>

	<?php else : ?>

		<section class="ty-card ty-ok">
			<span class="ty-ic" aria-hidden="true"><?php echo sharea_ms( 'check_circle', 'fill' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php wc_get_template( 'checkout/order-received.php', array( 'order' => false ) ); ?>
			<div class="ty-acts">
				<a class="btn btn-line" href="<?php echo esc_url( sharea_shop_url() ); ?>"><?php echo sharea_ms( 'storefront' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'العودة للمتجر', 'sharea-store' ); ?></a>
			</div>
		</section>

	<?php endif; ?>

</div>
