<?php
/**
 * الدعم (v21 support.html): contact channels + FAQ. No support form, no chat widget.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

get_header();
sharea_page_head( __( 'الدعم', 'sharea-store' ), sprintf( /* translators: %s: support hours text. */ __( 'فريقنا يجيبك بالعربية، %s', 'sharea-store' ), sharea_opt( 'hours' ) ) );

$sharea_phone = sharea_opt( 'phone' );
$sharea_chan  = array();
if ( sharea_opt( 'bot' ) ) {
	$sharea_chan[] = array( sharea_opt( 'bot' ), sharea_ms( 'smart_toy' ), __( 'بوت الشارع', 'sharea-store' ), sharea_handle( sharea_opt( 'bot' ) ), true );
}
if ( sharea_opt( 'telegram' ) ) {
	$sharea_chan[] = array( sharea_opt( 'telegram' ), sharea_ms( 'campaign' ), __( 'قناة الشارع على تلغرام', 'sharea-store' ), sharea_handle( sharea_opt( 'telegram' ) ), true );
}
if ( sharea_whatsapp_url() ) {
	$sharea_chan[] = array( sharea_whatsapp_url(), sharea_ms( 'chat' ), __( 'واتساب', 'sharea-store' ), $sharea_phone, true );
}
if ( sharea_opt( 'instagram' ) ) {
	$sharea_chan[] = array( sharea_opt( 'instagram' ), sharea_svg( 'ig' ), __( 'إنستغرام', 'sharea-store' ), sharea_handle( sharea_opt( 'instagram' ) ), true );
}
if ( $sharea_phone ) {
	$sharea_chan[] = array( sharea_tel_href( $sharea_phone ), sharea_ms( 'phone_in_talk' ), __( 'اتصال هاتفي', 'sharea-store' ), $sharea_phone, false );
}
if ( sharea_opt( 'landline' ) ) {
	$sharea_chan[] = array( sharea_tel_href( sharea_opt( 'landline' ) ), sharea_ms( 'call' ), __( 'الهاتف الثابت', 'sharea-store' ), sharea_opt( 'landline' ), false );
}
$sharea_faq = array(
	array( __( 'هل المنتجات أصلية؟', 'sharea-store' ), esc_html__( 'نعم، نختار كل منتج بأنفسنا من مصادر موثوقة في مختلف المدن الإيرانية.', 'sharea-store' ) ),
	array( __( 'إلى أين تشحنون؟', 'sharea-store' ), esc_html__( 'إلى جميع المدن الإيرانية فقط، ولا يوجد شحن إلى خارج إيران حالياً.', 'sharea-store' ) ),
	array( __( 'كم يستغرق الشحن؟', 'sharea-store' ), esc_html__( 'عادةً من ٢ إلى ٥ أيام عمل، وتظهر تكلفة الشحن قبل الدفع.', 'sharea-store' ) ),
	array( __( 'كيف أدفع؟', 'sharea-store' ), esc_html__( 'بالبطاقة البنكية الإيرانية عبر بوابة دفع آمنة.', 'sharea-store' ) ),
	array( __( 'هل يمكنني إرجاع الطلب؟', 'sharea-store' ), esc_html__( 'نعم خلال ٧ أيام عمل وفق', 'sharea-store' ) . ' ' . sharea_a( sharea_page_url( 'returns' ), __( 'شروط الإلغاء والإرجاع', 'sharea-store' ) ) . '.' ),
);
?>
<section class="wrap sup-main" style="padding-bottom:40px">
	<div>
		<div class="channels">
			<?php foreach ( $sharea_chan as $sharea_c ) : ?>
				<a class="channel rv" href="<?php echo esc_url( $sharea_c[0], array( 'http', 'https', 'tel' ) ); ?>"<?php echo $sharea_c[4] ? ' target="_blank" rel="noopener"' : ''; ?>><span class="ic"><?php echo $sharea_c[1]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span><b><?php echo sharea_protect_brand( esc_html( $sharea_c[2] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></b><small dir="ltr"><?php echo esc_html( $sharea_c[3] ); ?></small></span><?php echo sharea_ms( 'chevron_left', 'go' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endforeach; ?>
		</div>
		<div class="sec-head" style="margin-top:32px" id="faq"><h2><?php esc_html_e( 'الأسئلة الشائعة', 'sharea-store' ); ?></h2></div>
		<div class="acc">
			<?php foreach ( $sharea_faq as $sharea_q ) : ?>
				<details><summary><?php echo sharea_protect_brand( esc_html( $sharea_q[0] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo sharea_ms( 'expand_more' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary><p><?php echo sharea_protect_brand( wp_kses_post( $sharea_q[1] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p></details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
sharea_editor_content();
get_footer();
