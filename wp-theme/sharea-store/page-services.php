<?php
/**
 * الخدمات (v21 services.html): five Telegram bot services as an accordion.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

get_header();
sharea_page_head( __( 'الخدمات', 'sharea-store' ), __( 'الهدايا والتذكارات تُطلب من المتجر، وباقي الخدمات عبر بوت الشارع على تلغرام. لا يتم الحجز أو الدفع تلقائياً؛ المختص ينسّق معك.', 'sharea-store' ) );
?>
<section class="wrap" style="padding-bottom:40px"><div class="svc-list">
	<?php foreach ( sharea_services() as $sharea_svc ) : ?>
		<details class="svc-row rv" id="<?php echo esc_attr( $sharea_svc['id'] ); ?>"><summary><span class="ic"><?php echo sharea_ms( $sharea_svc['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><h2 class="t"><?php echo esc_html( $sharea_svc['title'] ); ?></h2><?php echo sharea_ms( 'expand_more', 'chev' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
			<div class="panel"><p><?php echo sharea_protect_brand( esc_html( $sharea_svc['text'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p><a class="btn btn-gold btn-sm" href="<?php echo esc_url( sharea_bot_link( $sharea_svc['id'] ) ); ?>" target="_blank" rel="noopener"><?php echo sharea_ms( 'send' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo sharea_protect_brand( esc_html__( 'افتح في بوت الشارع', 'sharea-store' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></div></details>
	<?php endforeach; ?>
</div>
<p class="svc-more"><?php esc_html_e( 'لأي سؤال آخر:', 'sharea-store' ); ?> <a href="<?php echo esc_url( sharea_page_url( 'support' ) ); ?>"><?php esc_html_e( 'صفحة الدعم', 'sharea-store' ); ?></a></p></section>
<?php
sharea_editor_content();
get_footer();
