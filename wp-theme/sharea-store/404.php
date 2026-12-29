<?php
/**
 * 404 (v21 404.html).
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="wrap narrow nf" style="padding-top:120px;padding-bottom:60px;display:grid;gap:14px;justify-items:center;text-align:center">
	<?php echo sharea_ms( 'explore_off' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<h1><?php esc_html_e( 'الصفحة غير موجودة', 'sharea-store' ); ?></h1>
	<p class="muted"><?php esc_html_e( 'ربما تغيّر الرابط أو حُذفت الصفحة.', 'sharea-store' ); ?></p>
	<a class="btn btn-gold" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo sharea_ms( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'العودة إلى الرئيسية', 'sharea-store' ); ?></a>
</section>
<?php
get_footer();
