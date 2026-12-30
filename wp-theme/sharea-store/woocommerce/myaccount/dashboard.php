<?php
/**
 * My Account dashboard: three stat cards, quick actions, the latest order and — when the phone or address is
 * still missing (typical right after Google sign-in) — a friendly nudge to complete them.
 *
 * Based on WooCommerce templates/myaccount/dashboard.php (4.4.0): the dashboard hooks (including the deprecated
 * before/after ones) still run at the end.
 *
 * @package sharea-store
 * @version 4.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$sharea_sum    = sharea_customer_summary( (int) $current_user->ID );
$sharea_latest = $sharea_sum['latest'];
$sharea_need   = array();
if ( '' === $sharea_sum['phone'] ) {
	$sharea_need[] = __( 'رقم الجوال', 'sharea-store' );
}
if ( ! $sharea_sum['address_ok'] ) {
	$sharea_need[] = __( 'عنوان الشحن', 'sharea-store' );
}
$sharea_support = sharea_page_url( 'support' );
?>

<div class="acct-dash">

	<?php if ( $sharea_need ) : ?>
		<div class="acct-nudge" role="note">
			<span class="nudge-ic" aria-hidden="true"><?php echo sharea_ms( 'bolt' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<div class="nudge-tx">
				<strong><?php esc_html_e( 'أكمل بياناتك ليصبح الشراء أسرع', 'sharea-store' ); ?></strong>
				<p>
					<?php
					/* translators: %s: missing details, e.g. «رقم الجوال و عنوان الشحن». */
					echo esc_html( sprintf( __( 'أضف %s مرة واحدة، وسيتم إتمام طلباتك القادمة خلال ثوانٍ.', 'sharea-store' ), implode( ' ' . __( 'و', 'sharea-store' ) . ' ', $sharea_need ) ) );
					?>
				</p>
				<div class="nudge-acts">
					<?php if ( '' === $sharea_sum['phone'] ) : ?>
						<a class="btn btn-gold btn-sm" href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>"><?php echo sharea_ms( 'call' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'إضافة رقم الجوال', 'sharea-store' ); ?></a>
					<?php endif; ?>
					<?php if ( ! $sharea_sum['address_ok'] ) : ?>
						<a class="btn btn-line btn-sm" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address', wc_shipping_enabled() && ! wc_ship_to_billing_address_only() ? 'shipping' : 'billing', wc_get_page_permalink( 'myaccount' ) ) ); ?>"><?php echo sharea_ms( 'location_on' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'إضافة العنوان', 'sharea-store' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<div class="acct-stats">
		<div class="stat">
			<span class="st-ic" aria-hidden="true"><?php echo sharea_ms( 'receipt_long' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="st-n"><?php echo esc_html( sharea_ar_digits( (string) $sharea_sum['orders'] ) ); ?></span>
			<span class="st-l"><?php esc_html_e( 'إجمالي الطلبات', 'sharea-store' ); ?></span>
		</div>
		<div class="stat">
			<span class="st-ic" aria-hidden="true"><?php echo sharea_ms( 'local_shipping' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="st-n"><?php echo esc_html( sharea_ar_digits( (string) $sharea_sum['active'] ) ); ?></span>
			<span class="st-l"><?php esc_html_e( 'الطلبات الجارية', 'sharea-store' ); ?></span>
		</div>
		<div class="stat">
			<span class="st-ic" aria-hidden="true"><?php echo sharea_ms( 'location_on' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="st-n st-city<?php echo '' === $sharea_sum['city'] ? ' is-empty' : ''; ?>"><?php echo esc_html( '' !== $sharea_sum['city'] ? $sharea_sum['city'] : __( 'لم يُضف بعد', 'sharea-store' ) ); ?></span>
			<span class="st-l"><?php esc_html_e( 'المدينة / العنوان المحفوظ', 'sharea-store' ); ?></span>
		</div>
	</div>

	<?php if ( $sharea_latest instanceof WC_Order ) : ?>
		<section class="acct-card acct-latest" aria-labelledby="sharea-latest-h">
			<div class="acct-card-h">
				<h2 id="sharea-latest-h"><?php esc_html_e( 'آخر طلب', 'sharea-store' ); ?></h2>
				<?php echo sharea_status_pill( $sharea_latest ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div class="lo-row">
				<div class="lo-meta">
					<span class="lo-no">
						<?php
						/* translators: %s: order number. */
						echo esc_html( sprintf( __( 'طلب رقم %s', 'sharea-store' ), sharea_ar_digits( (string) $sharea_latest->get_order_number() ) ) );
						?>
					</span>
					<span class="muted"><?php echo esc_html( sharea_order_date( $sharea_latest ) ); ?> · <?php echo esc_html( sharea_items_label( (int) $sharea_latest->get_item_count() ) ); ?></span>
				</div>
				<span class="lo-total"><?php echo wp_kses_post( $sharea_latest->get_formatted_order_total() ); ?></span>
			</div>
			<a class="btn btn-line btn-sm lo-btn" href="<?php echo esc_url( $sharea_latest->get_view_order_url() ); ?>"><?php esc_html_e( 'عرض الطلب', 'sharea-store' ); ?><?php echo sharea_ms( 'arrow_back' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		</section>
	<?php endif; ?>

	<section class="acct-quick" aria-label="<?php esc_attr_e( 'اختصارات', 'sharea-store' ); ?>">
		<a class="qa" href="<?php echo esc_url( sharea_shop_url() ); ?>"><span class="qa-ic"><?php echo sharea_ms( 'storefront' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="qa-l"><?php esc_html_e( 'تصفح المتجر', 'sharea-store' ); ?></span></a>
		<a class="qa" href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><span class="qa-ic"><?php echo sharea_ms( 'local_shipping' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="qa-l"><?php esc_html_e( 'تتبع طلباتي', 'sharea-store' ); ?></span></a>
		<a class="qa" href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-address' ) ); ?>"><span class="qa-ic"><?php echo sharea_ms( 'location_on' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="qa-l"><?php esc_html_e( 'تعديل العناوين', 'sharea-store' ); ?></span></a>
		<a class="qa" href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>"><span class="qa-ic"><?php echo sharea_ms( 'manage_accounts' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="qa-l"><?php esc_html_e( 'إعدادات الحساب', 'sharea-store' ); ?></span></a>
		<a class="qa" href="<?php echo esc_url( $sharea_support ); ?>"><span class="qa-ic"><?php echo sharea_ms( 'support_agent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="qa-l"><?php esc_html_e( 'تواصل مع الدعم', 'sharea-store' ); ?></span></a>
	</section>

	<p class="acct-out muted">
		<?php
		/* translators: %s: customer display name. */
		echo esc_html( sprintf( __( 'لست %s؟', 'sharea-store' ), $sharea_sum['name'] ) );
		?>
		<a href="<?php echo esc_url( wc_logout_url() ); ?>"><?php esc_html_e( 'تسجيل الخروج', 'sharea-store' ); ?></a>
	</p>

</div>

<?php
	/**
	 * My Account dashboard.
	 *
	 * @since 2.6.0
	 */
	do_action( 'woocommerce_account_dashboard' );

	/**
	 * Deprecated woocommerce_before_my_account action.
	 *
	 * @deprecated 2.6.0
	 */
	do_action( 'woocommerce_before_my_account' );

	/**
	 * Deprecated woocommerce_after_my_account action.
	 *
	 * @deprecated 2.6.0
	 */
	do_action( 'woocommerce_after_my_account' );

/* Omit closing PHP tag at the end of PHP files to avoid "headers already sent" issues. */
