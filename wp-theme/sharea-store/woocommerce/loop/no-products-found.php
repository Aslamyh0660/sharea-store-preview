<?php
/**
 * No products found (v21 shop empty state).
 *
 * @package sharea-store
 * @version 7.8.0
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="woocommerce-no-products-found empty" id="empty">
	<?php echo sharea_ms( 'search_off' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<h2><?php esc_html_e( 'لم نجد نتائج', 'sharea-store' ); ?></h2>
	<p><?php esc_html_e( 'جرّب كلمة أخرى أو اختر قسماً آخر.', 'sharea-store' ); ?></p>
	<a class="btn btn-line" href="<?php echo esc_url( sharea_shop_url() ); ?>"><?php echo sharea_ms( 'restart_alt' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'عرض كل المنتجات', 'sharea-store' ); ?></a>
</div>
