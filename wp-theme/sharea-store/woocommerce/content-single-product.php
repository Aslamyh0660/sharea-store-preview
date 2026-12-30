<?php
/**
 * Single product content in the v21 layout: gallery | title, price, short description, real WooCommerce
 * add-to-cart / variation form (woocommerce_template_single_add_to_cart stays on its hook), accordion tabs
 * الوصف / معلومات إضافية / الشحن والتوصيل, buy bar, then upsells + related products.
 *
 * Based on WooCommerce templates/content-single-product.php — all core hooks kept.
 *
 * @package sharea-store
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked woocommerce_output_all_notices - 10
 */
echo '<div class="sharea-notices">';
do_action( 'woocommerce_before_single_product' );
echo '</div>';

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}

if ( ! $product instanceof WC_Product ) {
	return;
}

$sharea_cats     = get_the_terms( $product->get_id(), 'product_cat' );
$sharea_cat      = is_array( $sharea_cats ) && $sharea_cats ? $sharea_cats[0] : null;
$sharea_pd       = sharea_card_price( $product );
$sharea_all_out  = sharea_all_out( $product );
$sharea_buyable  = $product->is_purchasable() && in_array( $product->get_type(), array( 'simple', 'variable' ), true );
$sharea_tags     = get_the_terms( $product->get_id(), 'product_tag' );
$sharea_was      = $sharea_pd['was'] > 0;
$sharea_pct      = $sharea_was ? (int) round( ( 1 - $sharea_pd['price'] / $sharea_pd['was'] ) * 100 ) : 0;

/* Price block: variable → «من» + lowest in-stock price (JS swaps in the chosen variation); others → WooCommerce price HTML. */
if ( $sharea_all_out ) {
	$sharea_price_html = '<span class="na">' . esc_html__( 'غير متوفر حالياً', 'sharea-store' ) . '</span>';
} elseif ( $product->is_type( 'variable' ) ) {
	$sharea_price_html = ( $sharea_was ? '<s class="was">' . esc_html( sharea_num( $sharea_pd['was'] ) ) . '</s> <span class="off-pill" dir="ltr">-' . esc_html( sharea_ar_digits( (string) $sharea_pct ) ) . '٪</span> ' : '' )
		. ( $sharea_pd['from'] ? '<small class="from">' . esc_html__( 'من', 'sharea-store' ) . '</small> ' : '' )
		. esc_html( sharea_num( $sharea_pd['price'] ) ) . ' <small>' . esc_html( sharea_currency_label() ) . '</small>';
} else {
	$sharea_price_html = $product->get_price_html();
}

/* SKU row for the «معلومات إضافية» table (follows the chosen variation via JS). */
$sharea_sku_filter = static function ( $attrs ) use ( $product ) {
	$attrs['sharea_sku'] = array(
		'label' => __( 'رمز المنتج', 'sharea-store' ),
		'value' => '<span dir="ltr" lang="en" id="skuCell">' . esc_html( $product->get_sku() ? $product->get_sku() : '—' ) . '</span>',
	);
	return $attrs;
};
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'pd', $product ); ?>>

	<div class="pd-gal">
		<?php if ( $sharea_was && $sharea_pct > 0 ) : ?>
			<span class="off-pill pd-badge" dir="ltr">-<?php echo esc_html( sharea_ar_digits( (string) $sharea_pct ) ); ?>٪</span>
		<?php elseif ( is_array( $sharea_tags ) && $sharea_tags ) : ?>
			<span class="tag"><?php echo esc_html( $sharea_tags[0]->name ); ?></span>
		<?php endif; ?>
		<?php
		/**
		 * Hook: woocommerce_before_single_product_summary.
		 *
		 * @hooked woocommerce_show_product_images - 20 (zoom, lightbox, slider)
		 */
		do_action( 'woocommerce_before_single_product_summary' );
		?>
	</div>

	<div class="pd-sum summary entry-summary">
		<div class="crumb"><a href="<?php echo esc_url( sharea_shop_url() ); ?>"><?php esc_html_e( 'المتجر', 'sharea-store' ); ?></a><?php if ( $sharea_cat instanceof WP_Term ) : ?> · <a href="<?php echo esc_url( (string) get_term_link( $sharea_cat ) ); ?>"><?php echo esc_html( $sharea_cat->name ); ?></a><?php endif; ?></div>
		<h1 class="product_title entry-title"><?php the_title(); ?></h1>
		<div class="pr<?php echo $sharea_all_out ? ' is-out' : ''; ?>" id="pr"><?php echo wp_kses_post( $sharea_price_html ); ?></div>
		<?php if ( $product->get_short_description() ) : ?>
			<div class="lead woocommerce-product-details__short-description"><?php echo wp_kses_post( apply_filters( 'woocommerce_short_description', $product->get_short_description() ) ); // phpcs:ignore WooCommerce.Commenting.CommentHooks.MissingHookComment ?></div>
		<?php endif; ?>

		<?php
		/**
		 * Hook: woocommerce_single_product_summary.
		 *
		 * @hooked woocommerce_template_single_rating - 10
		 * @hooked woocommerce_template_single_add_to_cart - 30 (real variation form / add to cart)
		 * @hooked woocommerce_template_single_sharing - 50
		 * @hooked WC_Structured_Data::generate_product_data() - 60
		 */
		do_action( 'woocommerce_single_product_summary' );
		?>

		<p class="ship-note"><?php echo sharea_ms( 'local_shipping' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'الشحن داخل إيران فقط.', 'sharea-store' ); ?></p>

		<div class="acc">
			<details open><summary><?php esc_html_e( 'الوصف', 'sharea-store' ); ?><?php echo sharea_ms( 'expand_more' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
				<div class="acc-body sharea-desc"><?php the_content(); ?></div>
			</details>
			<details><summary><?php esc_html_e( 'معلومات إضافية', 'sharea-store' ); ?><?php echo sharea_ms( 'expand_more' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
				<div class="acc-body attrs-wrap">
					<?php
					add_filter( 'woocommerce_display_product_attributes', $sharea_sku_filter, 99 );
					wc_display_product_attributes( $product );
					remove_filter( 'woocommerce_display_product_attributes', $sharea_sku_filter, 99 );
					?>
				</div>
			</details>
			<details><summary><?php esc_html_e( 'الشحن والتوصيل', 'sharea-store' ); ?><?php echo sharea_ms( 'expand_more' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
				<p><?php echo sharea_protect_brand( esc_html( sharea_opt( 'shipping_text' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <a href="<?php echo esc_url( sharea_page_url( 'shipping' ) ); ?>"><?php esc_html_e( 'سياسة الشحن', 'sharea-store' ); ?></a></p>
			</details>
		</div>
	</div>
</div>

<?php if ( $sharea_buyable ) : ?>
	<div class="buybar" id="buybar">
		<?php if ( $sharea_all_out ) : ?>
			<span class="p na"><?php esc_html_e( 'غير متوفر حالياً', 'sharea-store' ); ?></span><button type="button" class="btn btn-gold" id="addBtn" disabled aria-disabled="true"><?php echo sharea_ms( 'block' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'غير متوفر', 'sharea-store' ); ?></button>
		<?php else : ?>
			<span class="p"><?php echo wp_kses_post( $sharea_price_html ); ?></span><button type="button" class="btn btn-gold" id="addBtn"><?php echo sharea_ms( 'add_shopping_cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'أضف إلى السلة', 'sharea-store' ); ?></button>
		<?php endif; ?>
	</div>
<?php endif; ?>

<div class="pd-after">
	<?php
	/**
	 * Hook: woocommerce_after_single_product_summary.
	 *
	 * @hooked woocommerce_upsell_display - 15
	 * @hooked woocommerce_output_related_products - 20
	 */
	do_action( 'woocommerce_after_single_product_summary' );
	?>
</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
