<?php
/**
 * Single product wrapper (v21 product.html).
 *
 * Based on WooCommerce templates/single-product.php — core hooks kept.
 *
 * @package sharea-store
 * @version 1.6.4
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

/**
 * Hook: woocommerce_before_main_content (theme removes WooCommerce's wrapper + breadcrumb).
 */
do_action( 'woocommerce_before_main_content' );
?>
<section class="wrap sharea-product" style="padding-bottom:120px">
	<?php
	while ( have_posts() ) {
		the_post();
		wc_get_template_part( 'content', 'single-product' );
	}
	?>
</section>
<?php
/**
 * Hook: woocommerce_after_main_content.
 */
do_action( 'woocommerce_after_main_content' );

/**
 * Hook: woocommerce_sidebar (no sidebar in this theme; kept for plugins).
 */
do_action( 'woocommerce_sidebar' );

get_footer( 'shop' );
