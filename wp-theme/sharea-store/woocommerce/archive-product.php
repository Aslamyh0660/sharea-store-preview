<?php
/**
 * Shop / category / product search (v21 shop.html look).
 * Real WooCommerce query, category chips as real product_cat links, real product search.
 *
 * Based on WooCommerce templates/archive-product.php — all core hooks kept.
 *
 * @package sharea-store
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

$sharea_shop    = sharea_shop_url();
$sharea_term    = is_product_category() ? get_queried_object() : null;
$sharea_top_id  = 0;
if ( $sharea_term instanceof WP_Term ) {
	$sharea_anc    = get_ancestors( $sharea_term->term_id, 'product_cat', 'taxonomy' );
	$sharea_top_id = $sharea_anc ? (int) end( $sharea_anc ) : (int) $sharea_term->term_id;
}
$sharea_sale_on = ! empty( $_GET['sale'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$sharea_cats    = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'hide_empty' => true,
		'orderby'    => 'menu_order',
		'exclude'    => array_filter( array( (int) get_option( 'default_product_cat' ) ) ),
	)
);
$sharea_cats    = is_array( $sharea_cats ) ? $sharea_cats : array();
$sharea_q       = get_search_query();

/**
 * Hook: woocommerce_before_main_content.
 * (Theme removes WooCommerce's wrapper + breadcrumb; structured data etc. still run.)
 */
do_action( 'woocommerce_before_main_content' );

if ( $sharea_term instanceof WP_Term ) {
	sharea_page_head( $sharea_term->name, '', array( __( 'المتجر', 'sharea-store' ) => $sharea_shop ) );
} elseif ( is_search() ) {
	/* translators: %s: search query. */
	sharea_page_head( __( 'المتجر', 'sharea-store' ), sprintf( __( 'نتائج البحث عن: %s', 'sharea-store' ), $sharea_q ) );
} else {
	sharea_page_head( __( 'المتجر', 'sharea-store' ), __( 'مأكولات وتذكارات وملابس مختارة من كل إيران.', 'sharea-store' ) );
}
?>
<div class="toolbar"><div class="wrap">
	<form class="search" role="search" id="searchForm" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<button type="submit" class="search-go" id="qGo" aria-label="<?php esc_attr_e( 'بحث', 'sharea-store' ); ?>"><?php echo sharea_ms( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<input id="q" name="s" type="search" enterkeyhint="search" value="<?php echo esc_attr( $sharea_q ); ?>" placeholder="<?php esc_attr_e( 'ابحث باسم المنتج أو الوصف أو الرمز…', 'sharea-store' ); ?>" autocomplete="off" aria-label="<?php esc_attr_e( 'ابحث في المتجر', 'sharea-store' ); ?>">
		<input type="hidden" name="post_type" value="product">
		<?php if ( $sharea_term instanceof WP_Term ) : ?>
			<input type="hidden" name="product_cat" value="<?php echo esc_attr( $sharea_term->slug ); ?>">
		<?php endif; ?>
	</form>
	<nav class="chips" id="chips" aria-label="<?php esc_attr_e( 'الأقسام', 'sharea-store' ); ?>">
		<a class="chip<?php echo ( ! $sharea_term && ! $sharea_sale_on ) ? ' on' : ''; ?>" href="<?php echo esc_url( $sharea_shop ); ?>"<?php echo ( ! $sharea_term && ! $sharea_sale_on ) ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'الكل', 'sharea-store' ); ?></a>
		<?php
		foreach ( $sharea_cats as $sharea_cat ) :
			$sharea_link = get_term_link( $sharea_cat );
			if ( is_wp_error( $sharea_link ) ) {
				continue;
			}
			$sharea_on = (int) $sharea_cat->term_id === $sharea_top_id;
			?>
			<a class="chip<?php echo $sharea_on ? ' on' : ''; ?>" href="<?php echo esc_url( $sharea_link ); ?>"<?php echo $sharea_on ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $sharea_cat->name ); ?></a>
		<?php endforeach; ?>
		<?php if ( $sharea_sale_on ) : ?>
			<a class="chip on" href="<?php echo esc_url( remove_query_arg( array( 'sale', 'paged' ) ) ); ?>" aria-label="<?php esc_attr_e( 'إلغاء فلتر العروض', 'sharea-store' ); ?>"><?php esc_html_e( 'عروض', 'sharea-store' ); ?> <?php echo sharea_ms( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php endif; ?>
	</nav>
</div></div>

<section class="wrap sharea-shop" style="padding-bottom:40px">
	<?php
	/**
	 * Hook: woocommerce_shop_loop_header (taxonomy header removed by the theme; kept for plugins).
	 */
	do_action( 'woocommerce_shop_loop_header' );

	if ( $sharea_term instanceof WP_Term && '' !== trim( (string) $sharea_term->description ) ) {
		echo '<div class="term-description muted">' . wp_kses_post( wpautop( $sharea_term->description ) ) . '</div>';
	}

	if ( woocommerce_product_loop() ) :
		?>
		<div class="sortbar"><span id="count" aria-live="polite"><?php echo esc_html( sharea_count_label( (int) wc_get_loop_prop( 'total' ) ) ); ?></span><?php woocommerce_catalog_ordering(); ?></div>
		<h2 class="sr-only"><?php esc_html_e( 'المنتجات', 'sharea-store' ); ?></h2>
		<?php
		/**
		 * Hook: woocommerce_before_shop_loop.
		 *
		 * @hooked woocommerce_output_all_notices - 10
		 */
		do_action( 'woocommerce_before_shop_loop' );

		woocommerce_product_loop_start();

		if ( wc_get_loop_prop( 'total' ) ) {
			while ( have_posts() ) {
				the_post();
				/**
				 * Hook: woocommerce_shop_loop.
				 */
				do_action( 'woocommerce_shop_loop' );
				wc_get_template_part( 'content', 'product' );
			}
		}

		woocommerce_product_loop_end();

		/**
		 * Hook: woocommerce_after_shop_loop.
		 *
		 * @hooked woocommerce_pagination - 10
		 */
		do_action( 'woocommerce_after_shop_loop' );
	else :
		/**
		 * Hook: woocommerce_no_products_found.
		 *
		 * @hooked wc_no_products_found - 10 (template overridden by the theme: v21 empty state)
		 */
		do_action( 'woocommerce_no_products_found' );
	endif;
	?>
</section>
<?php
/**
 * Hook: woocommerce_after_main_content.
 */
do_action( 'woocommerce_after_main_content' );

/**
 * Hook: woocommerce_sidebar (theme has no sidebar; kept for plugins).
 */
do_action( 'woocommerce_sidebar' );

get_footer( 'shop' );
