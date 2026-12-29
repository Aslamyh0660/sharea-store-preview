<?php
/**
 * Product search: SKU matches + title matches first; ?sale=1 filter on the shop.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is this the main front-end product search query?
 *
 * @param WP_Query $q Query.
 */
function sharea_is_product_search( WP_Query $q ): bool {
	if ( is_admin() || ! $q->is_main_query() || ! $q->is_search() ) {
		return false;
	}
	$pt = $q->get( 'post_type' );
	return 'product' === $pt || ( is_array( $pt ) && array( 'product' ) === $pt );
}

/**
 * Also match products whose SKU (or a variation's SKU) contains the search term.
 *
 * @param string   $search SQL.
 * @param WP_Query $q      Query.
 */
function sharea_posts_search( string $search, WP_Query $q ): string {
	if ( '' === $search || ! sharea_is_product_search( $q ) ) {
		return $search;
	}
	global $wpdb;
	$term = trim( sharea_latin_digits( (string) $q->get( 's' ) ) );
	if ( '' === $term ) {
		return $search;
	}
	$like = '%' . $wpdb->esc_like( $term ) . '%';
	$sku  = $wpdb->prepare(
		"{$wpdb->posts}.ID IN ( SELECT pm.post_id FROM {$wpdb->postmeta} pm WHERE pm.meta_key = '_sku' AND pm.meta_value LIKE %s
		 UNION SELECT p2.post_parent FROM {$wpdb->posts} p2 INNER JOIN {$wpdb->postmeta} pm2 ON pm2.post_id = p2.ID
		 WHERE p2.post_type = 'product_variation' AND pm2.meta_key = '_sku' AND pm2.meta_value LIKE %s ) OR ",
		$like,
		$like
	);
	$count = 0;
	$new   = preg_replace( '/^\s*AND\s*\(/', ' AND ( ' . $sku, $search, 1, $count );
	return ( $count && is_string( $new ) ) ? $new : $search;
}
add_filter( 'posts_search', 'sharea_posts_search', 20, 2 );

/**
 * Title matches always come first, whatever sort the shopper picked.
 *
 * @param string   $orderby SQL ORDER BY.
 * @param WP_Query $q       Query.
 */
function sharea_posts_orderby( string $orderby, WP_Query $q ): string {
	if ( ! sharea_is_product_search( $q ) ) {
		return $orderby;
	}
	global $wpdb;
	$term = trim( (string) $q->get( 's' ) );
	if ( '' === $term ) {
		return $orderby;
	}
	$like  = '%' . $wpdb->esc_like( $term ) . '%';
	$start = $wpdb->esc_like( $term ) . '%';
	$first = $wpdb->prepare(
		"CASE WHEN {$wpdb->posts}.post_title LIKE %s THEN 0 WHEN {$wpdb->posts}.post_title LIKE %s THEN 1 ELSE 2 END ASC",
		$start,
		$like
	);
	return $orderby ? $first . ', ' . $orderby : $first;
}
add_filter( 'posts_orderby', 'sharea_posts_orderby', 20, 2 );

/**
 * Shop «عروض» filter: /shop/?sale=1 lists products on sale only.
 *
 * @param WP_Query $q Query.
 */
function sharea_sale_filter( WP_Query $q ): void {
	if ( is_admin() || ! $q->is_main_query() || empty( $_GET['sale'] ) || ! function_exists( 'wc_get_product_ids_on_sale' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	if ( ! ( $q->is_post_type_archive( 'product' ) || $q->is_tax( get_object_taxonomies( 'product' ) ) || sharea_is_product_search( $q ) ) ) {
		return;
	}
	$ids = array_map( 'intval', wc_get_product_ids_on_sale() );
	$q->set( 'post__in', $ids ? $ids : array( 0 ) );
}
add_action( 'pre_get_posts', 'sharea_sale_filter', 20 );
