<?php
/**
 * Empty cart (v21 empty state). Kept inside .wc-empty-cart-message so WooCommerce's cart.js can swap it in
 * after the last item is removed via AJAX.
 *
 * Based on WooCommerce templates/cart/cart-empty.php.
 *
 * @package sharea-store
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

/*
 * @hooked wc_empty_cart_message - 10 (unhooked by the theme; this template prints the message)
 */
do_action( 'woocommerce_cart_is_empty' );
?>
<div class="wc-empty-cart-message">
	<div class="cart-empty empty" role="status">
		<?php echo sharea_ms( 'shopping_bag' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<h2><?php esc_html_e( 'سلتك فارغة', 'sharea-store' ); ?></h2>
		<p><?php esc_html_e( 'لم تضف أي منتج بعد. تصفّح المتجر واختر ما يعجبك.', 'sharea-store' ); ?></p>
		<?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
			<p class="return-to-shop"><a class="btn btn-gold wc-backward" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>"><?php echo sharea_ms( 'storefront' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'تسوّق الآن', 'sharea-store' ); ?></a></p>
		<?php endif; ?>
	</div>
</div>
