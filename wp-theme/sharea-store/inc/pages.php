<?php
/**
 * Theme activation: create the v21 pages that are missing (never delete or overwrite).
 * Admin notice when WooCommerce cart / checkout pages still use blocks.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pages the theme ships templates for (slug => Arabic title).
 *
 * @return array<string,string>
 */
function sharea_theme_pages(): array {
	return array(
		'services' => 'الخدمات',
		'support'  => 'الدعم',
		'contact'  => 'اتصل بنا',
		'guide'    => 'دليل الشراء',
		'rules'    => 'القوانين والشروط',
		'privacy'  => 'سياسة الخصوصية',
		'returns'  => 'شروط الإلغاء والإرجاع',
		'shipping' => 'سياسة الشحن',
	);
}

/**
 * Create each page only when no page (any status) with that slug exists yet.
 */
function sharea_create_pages(): void {
	if ( ! current_user_can( 'edit_pages' ) && ! ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}
	foreach ( sharea_theme_pages() as $slug => $title ) {
		$existing = get_posts(
			array(
				'post_type'      => 'page',
				'name'           => $slug,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( $existing || get_page_by_path( $slug ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => '',
			)
		);
	}
}
add_action( 'after_switch_theme', 'sharea_create_pages' );

/**
 * Does a WooCommerce page still contain the Cart / Checkout block?
 *
 * @param string $page cart | checkout.
 */
function sharea_page_uses_block( string $page ): bool {
	if ( ! function_exists( 'wc_get_page_id' ) ) {
		return false;
	}
	$id = wc_get_page_id( $page );
	if ( $id <= 0 ) {
		return false;
	}
	$content = (string) get_post_field( 'post_content', $id );
	return str_contains( $content, '<!-- wp:woocommerce/' . $page );
}

/**
 * Admin notice (Persian, admin only): classic shortcodes are needed for the theme design and Iranian gateways.
 */
function sharea_admin_notice_blocks(): void {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! sharea_wc() ) {
		return;
	}
	$pages = array();
	if ( sharea_page_uses_block( 'cart' ) ) {
		$pages[] = 'سبد خرید ([woocommerce_cart])';
	}
	if ( sharea_page_uses_block( 'checkout' ) ) {
		$pages[] = 'تسویه حساب ([woocommerce_checkout])';
	}
	if ( ! $pages ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>پوسته‌ی الشارع:</strong> ';
	echo esc_html( 'برگه‌های ' . implode( ' و ', $pages ) . ' هنوز با «بلوک» ووکامرس ساخته شده‌اند. برای نمایش طراحی الشارع، اعتبارسنجی شماره موبایل و سازگاری با درگاه‌های ایرانی (مثل زرین‌پال)، محتوای هر برگه را با شورت‌کد داخل پرانتز جایگزین کنید (راهنما: README-INSTALL.md).' );
	echo '</p></div>';
}
add_action( 'admin_notices', 'sharea_admin_notice_blocks' );
