<?php
/**
 * View order: summary card (number, date, status pill, total, payment), customer updates, then WooCommerce's
 * order details (items + totals receipt + address cards, see woocommerce/order/).
 *
 * Copied from WooCommerce templates/myaccount/view-order.php (10.6.0): the woocommerce_order_details_status filter,
 * order notes and the woocommerce_view_order hook are unchanged.
 *
 * @package sharea-store
 * @version 10.6.0
 */

defined( 'ABSPATH' ) || exit;

$notes = $order->get_customer_order_notes();
?>
<section class="acct-card ord-sum" aria-label="<?php esc_attr_e( 'ملخص الطلب', 'sharea-store' ); ?>">
	<div class="acct-card-h">
		<h2>
			<?php
			/* translators: %s: order number. */
			echo esc_html( sprintf( __( 'طلب رقم %s', 'sharea-store' ), sharea_ar_digits( (string) $order->get_order_number() ) ) );
			?>
		</h2>
		<?php echo sharea_status_pill( $order ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
	<p class="ord-status-line muted">
	<?php
	echo wp_kses_post(
		/**
		 * Filter to modify order detiails status text.
		 *
		 * @param string $order_status The order status text.
		 *
		 * @since 10.1.0
		 */
		apply_filters(
			'woocommerce_order_details_status',
			sprintf(
				/* translators: 1: order number 2: order date 3: order status */
				esc_html__( 'الطلب رقم %1$s تم بتاريخ %2$s وحالته الآن: %3$s.', 'sharea-store' ),
				'<mark class="order-number">' . sharea_ar_digits( (string) $order->get_order_number() ) . '</mark>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				'<mark class="order-date">' . wc_format_datetime( $order->get_date_created() ) . '</mark>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				'<mark class="order-status">' . sharea_status_label( (string) $order->get_status() ) . '</mark>' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			),
			$order
		)
	);
	?>
	</p>
	<ul class="ord-facts">
		<li><span class="muted"><?php esc_html_e( 'المنتجات', 'sharea-store' ); ?></span><strong><?php echo esc_html( sharea_items_label( (int) $order->get_item_count() ) ); ?></strong></li>
		<li><span class="muted"><?php esc_html_e( 'الإجمالي', 'sharea-store' ); ?></span><strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong></li>
		<?php if ( $order->get_payment_method_title() ) : ?>
			<li><span class="muted"><?php esc_html_e( 'الدفع', 'sharea-store' ); ?></span><strong><?php echo wp_kses_post( $order->get_payment_method_title() ); ?></strong><span class="pay-st <?php echo $order->is_paid() ? 'is-paid' : 'is-unpaid'; ?>"><?php echo $order->is_paid() ? esc_html__( 'مدفوع', 'sharea-store' ) : esc_html__( 'غير مدفوع بعد', 'sharea-store' ); ?></span></li>
		<?php endif; ?>
	</ul>
</section>

<?php if ( $notes ) : ?>
	<section class="acct-card">
		<h2><?php esc_html_e( 'تحديثات الطلب', 'sharea-store' ); ?></h2>
		<ol class="woocommerce-OrderUpdates commentlist notes">
			<?php foreach ( $notes as $note ) : ?>
			<li class="woocommerce-OrderUpdate comment note">
				<div class="woocommerce-OrderUpdate-inner comment_container">
					<div class="woocommerce-OrderUpdate-text comment-text">
						<p class="woocommerce-OrderUpdate-meta meta"><?php echo date_i18n( esc_html__( 'l jS \o\f F Y, h:ia', 'woocommerce' ), strtotime( $note->comment_date ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
						<div class="woocommerce-OrderUpdate-description description">
							<?php echo wp_kses_post( wpautop( wptexturize( $note->comment_content ) ) ); ?>
						</div>
						<div class="clear"></div>
					</div>
					<div class="clear"></div>
				</div>
			</li>
			<?php endforeach; ?>
		</ol>
	</section>
<?php endif; ?>

<?php do_action( 'woocommerce_view_order', $order_id ); ?>
