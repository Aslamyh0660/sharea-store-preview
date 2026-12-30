<?php
/**
 * Header: top app bar (v21 shell()). No hamburger, no splash. v2: Arabic ↔ Persian switch (TranslatePress) in .tb-end.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

$sharea_page  = sharea_current_page();
$sharea_count = sharea_cart_count();
$sharea_shop  = sharea_shop_url();
$sharea_cart  = sharea_cart_url();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> data-page="<?php echo esc_attr( $sharea_page ); ?>">
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'تخطَّ إلى المحتوى', 'sharea-store' ); ?></a>
<?php get_template_part( 'parts/clip-defs' ); ?>
<header class="topbar" id="topbar"><div class="wrap in">
	<div class="tb-start">
		<button type="button" class="icon-btn back-btn" id="backBtn" aria-label="<?php esc_attr_e( 'رجوع', 'sharea-store' ); ?>" data-fallback="<?php echo esc_url( $sharea_shop ); ?>"><?php echo sharea_ms( 'arrow_forward' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'الشارع، الصفحة الرئيسية', 'sharea-store' ); ?>"><?php echo sharea_lockup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
	</div>
	<nav class="desk-links" aria-label="<?php esc_attr_e( 'الروابط الرئيسية', 'sharea-store' ); ?>">
		<?php foreach ( sharea_primary_links() as $sharea_link ) : ?>
			<a href="<?php echo esc_url( $sharea_link['url'] ); ?>" class="<?php echo $sharea_link['active'] ? 'active' : ''; ?>"<?php echo $sharea_link['active'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $sharea_link['label'] ); ?></a>
		<?php endforeach; ?>
	</nav>
	<div class="tb-end">
		<?php echo sharea_language_switcher(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_* in inc/template-tags.php. ?>
		<a class="icon-btn" id="searchBtn" href="<?php echo esc_url( add_query_arg( 'focus', '1', $sharea_shop ) ); ?>" aria-label="<?php esc_attr_e( 'بحث', 'sharea-store' ); ?>"><?php echo sharea_ms( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<a class="icon-btn" id="accountBtn" href="<?php echo esc_url( sharea_account_url() ); ?>" aria-label="<?php esc_attr_e( 'حسابي', 'sharea-store' ); ?>" title="<?php esc_attr_e( 'حسابي', 'sharea-store' ); ?>"><?php echo sharea_ms( 'person' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<a class="icon-btn desk-only" href="<?php echo esc_url( $sharea_cart ); ?>" aria-label="<?php esc_attr_e( 'السلة', 'sharea-store' ); ?>"><?php echo sharea_ms( 'shopping_bag' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="badge cartCount"<?php echo $sharea_count ? '' : ' style="display:none"'; ?>><?php echo esc_html( sharea_ar_digits( (string) $sharea_count ) ); ?></span></a>
	</div>
</div></header>
<main id="main">
