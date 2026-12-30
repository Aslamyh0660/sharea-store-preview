<?php
/**
 * Footer (compact v21 footer), contact FAB and the mobile bottom navigation.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

$sharea_page     = sharea_current_page();
$sharea_phone    = sharea_opt( 'phone' );
$sharea_landline = sharea_opt( 'landline' );
$sharea_address  = sharea_opt( 'address' );
$sharea_postcode = sharea_opt( 'postcode' );
$sharea_ig       = sharea_opt( 'instagram' );
$sharea_tg       = sharea_opt( 'telegram' );
$sharea_bot      = sharea_opt( 'bot' );
$sharea_wa       = sharea_whatsapp_url();
$sharea_enamad   = sharea_opt( 'enamad' );
$sharea_zarinpal = sharea_opt( 'zarinpal' );
$sharea_count    = sharea_cart_count();

$sharea_nav = array(
	array( 'home', home_url( '/' ), 'home', __( 'الرئيسية', 'sharea-store' ) ),
	array( 'shop', sharea_shop_url(), 'storefront', __( 'المتجر', 'sharea-store' ) ),
	array( 'services', sharea_page_url( 'services' ), 'support_agent', __( 'الخدمات', 'sharea-store' ) ),
	array( 'cart', sharea_cart_url(), 'shopping_bag', __( 'السلة', 'sharea-store' ) ),
);
$sharea_map = array(
	'home'     => 0,
	'shop'     => 1,
	'product'  => 1,
	'services' => 2,
	'cart'     => 3,
	'checkout' => 3,
);
$sharea_i   = $sharea_map[ $sharea_page ] ?? -1;
?>
</main>
<footer><div class="wrap">
	<div class="f-top"><?php echo sharea_lockup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="slog"><?php echo sharea_protect_brand( esc_html( '' !== sharea_tagline() ? sharea_tagline() : __( 'كل احتياجاتك في مكان واحد', 'sharea-store' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped first, then brand-wrapped. ?></span></div>
	<nav class="f-links" aria-label="<?php esc_attr_e( 'الصفحات القانونية', 'sharea-store' ); ?>">
		<?php foreach ( sharea_footer_links() as $sharea_link ) : ?>
			<a href="<?php echo esc_url( $sharea_link['url'] ); ?>"<?php echo $sharea_link['active'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $sharea_link['label'] ); ?></a>
		<?php endforeach; ?>
	</nav>
	<div class="f-social">
		<?php if ( $sharea_ig ) : ?>
			<a class="soc" href="<?php echo esc_url( $sharea_ig ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'إنستغرام الشارع', 'sharea-store' ); ?>"><?php echo sharea_svg( 'ig' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php endif; ?>
		<?php if ( $sharea_tg ) : ?>
			<a class="soc" href="<?php echo esc_url( $sharea_tg ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'قناة الشارع على تلغرام', 'sharea-store' ); ?>"><?php echo sharea_svg( 'tg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php endif; ?>
		<?php if ( $sharea_wa ) : ?>
			<a class="soc" href="<?php echo esc_url( $sharea_wa ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'واتساب الشارع', 'sharea-store' ); ?>"><?php echo sharea_svg( 'wa' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php endif; ?>
	</div>
	<div class="f-contact">
		<?php if ( $sharea_phone ) : ?>
			<a href="<?php echo esc_url( sharea_tel_href( $sharea_phone ), array( 'tel' ) ); ?>"><?php echo sharea_ms( 'call' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span dir="ltr" lang="en"><?php echo esc_html( $sharea_phone ); ?></span></a>
		<?php endif; ?>
		<?php if ( $sharea_landline ) : ?>
			<a href="<?php echo esc_url( sharea_tel_href( $sharea_landline ), array( 'tel' ) ); ?>"><?php echo sharea_ms( 'phone_in_talk' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span dir="ltr" lang="en"><?php echo esc_html( $sharea_landline ); ?></span></a>
		<?php endif; ?>
		<?php if ( $sharea_address ) : ?>
			<span><?php echo sharea_ms( 'location_on' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo sharea_protect_brand( esc_html( $sharea_address ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<?php endif; ?>
		<?php if ( $sharea_postcode ) : ?>
			<span><?php echo sharea_ms( 'inventory_2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'الرمز البريدي:', 'sharea-store' ); ?>&nbsp;<span dir="ltr" lang="en"><?php echo esc_html( $sharea_postcode ); ?></span></span>
		<?php endif; ?>
		<?php if ( $sharea_bot ) : ?>
			<a href="<?php echo esc_url( $sharea_bot ); ?>" target="_blank" rel="noopener"><?php echo sharea_ms( 'send' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span dir="ltr"><?php echo esc_html( sharea_handle( $sharea_bot ) ); ?></span></a>
		<?php endif; ?>
	</div>
	<div class="f-bottom">
		<div class="badges">
			<?php if ( $sharea_enamad ) : ?>
				<span class="ph-box seal seal-enamad"><?php echo $sharea_enamad; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trust-seal code saved by an admin (sanitized on save). ?></span>
			<?php else : ?>
				<span class="ph-box" aria-hidden="true"></span>
			<?php endif; ?>
			<?php if ( $sharea_zarinpal ) : ?>
				<span class="ph-box seal seal-zarinpal"><?php echo $sharea_zarinpal; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trust-seal code saved by an admin (sanitized on save). ?></span>
			<?php else : ?>
				<span class="ph-box" aria-hidden="true"></span>
			<?php endif; ?>
		</div>
		<span class="copy">© <?php echo sharea_brand(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( sharea_ar_digits( wp_date( 'Y' ) ) ); ?></span>
	</div>
</div></footer>

<div class="fab" id="fab">
	<div class="fab-menu" id="fabMenu" role="menu" aria-label="<?php esc_attr_e( 'تواصل معنا', 'sharea-store' ); ?>" hidden>
		<a role="menuitem" href="<?php echo esc_url( sharea_page_url( 'support' ) ); ?>"><?php echo sharea_ms( 'support_agent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'الدعم', 'sharea-store' ); ?></a>
		<?php if ( $sharea_bot ) : ?>
			<a role="menuitem" href="<?php echo esc_url( $sharea_bot ); ?>" target="_blank" rel="noopener"><?php echo sharea_ms( 'smart_toy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'بوت تلغرام', 'sharea-store' ); ?></a>
		<?php endif; ?>
		<?php if ( $sharea_wa ) : ?>
			<a role="menuitem" href="<?php echo esc_url( $sharea_wa ); ?>" target="_blank" rel="noopener"><?php echo sharea_svg( 'wa' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'واتساب', 'sharea-store' ); ?></a>
		<?php endif; ?>
		<?php if ( $sharea_phone ) : ?>
			<a role="menuitem" href="<?php echo esc_url( sharea_tel_href( $sharea_phone ), array( 'tel' ) ); ?>"><?php echo sharea_ms( 'call' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'اتصال', 'sharea-store' ); ?></a>
		<?php endif; ?>
	</div>
	<button type="button" class="fab-btn" id="fabBtn" aria-label="<?php esc_attr_e( 'تواصل معنا', 'sharea-store' ); ?>" aria-expanded="false" aria-controls="fabMenu"><span class="ms notranslate fill ic-open" translate="no" data-no-translation aria-hidden="true">chat</span><span class="ms notranslate ic-close" translate="no" data-no-translation aria-hidden="true">close</span></button>
</div>

<nav class="navpill" id="nav" aria-label="<?php esc_attr_e( 'التنقل', 'sharea-store' ); ?>"><span class="ind" id="ind" style="--i:<?php echo esc_attr( (string) max( $sharea_i, 0 ) ); ?>;<?php echo $sharea_i < 0 ? 'opacity:0' : ''; ?>"></span>
	<?php foreach ( $sharea_nav as $sharea_k => $sharea_n ) : $sharea_on = $sharea_k === $sharea_i; ?>
		<a href="<?php echo esc_url( $sharea_n[1] ); ?>" class="<?php echo $sharea_on ? 'on' : ''; ?>" data-i="<?php echo esc_attr( (string) $sharea_k ); ?>"<?php echo $sharea_on ? ' aria-current="page"' : ''; ?>><span class="ms notranslate<?php echo $sharea_on ? ' fill' : ''; ?>" translate="no" data-no-translation aria-hidden="true"><?php echo esc_html( $sharea_n[2] ); ?></span><span class="lbl"><?php echo esc_html( $sharea_n[3] ); ?></span><?php if ( 'cart' === $sharea_n[0] ) : ?><span class="badge cartCount"<?php echo $sharea_count ? '' : ' style="display:none"'; ?>><?php echo esc_html( sharea_ar_digits( (string) $sharea_count ) ); ?></span><?php endif; ?></a>
	<?php endforeach; ?>
</nav>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<?php wp_footer(); ?>
</body>
</html>
