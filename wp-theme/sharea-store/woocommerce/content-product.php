<?php
/**
 * Product card in loops (v21 card): the whole card opens the product page; there is no add-to-cart button.
 * Loop hooks still fire (woocommerce_before/after_shop_loop_item) so plugins can add output,
 * but the theme removes woocommerce_template_loop_add_to_cart.
 *
 * @package sharea-store
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

/* Loop hooks for plugins (the theme unhooks WooCommerce's own link / add-to-cart output from them). */
ob_start();
do_action( 'woocommerce_before_shop_loop_item' );
do_action( 'woocommerce_after_shop_loop_item' );
$sharea_hook_out = trim( (string) ob_get_clean() );

$sharea_card = sharea_product_card( $product );
if ( '' !== $sharea_hook_out ) {
	$sharea_card = preg_replace( '#</article>$#', '<div class="card-extra">' . $sharea_hook_out . '</div></article>', $sharea_card );
}
echo $sharea_card; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
