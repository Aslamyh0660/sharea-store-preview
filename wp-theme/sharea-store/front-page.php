<?php
/**
 * Front page: the eight v21 sections, filled from WooCommerce.
 * Works with an empty shop and without WooCommerce (tidy empty states, no PHP errors).
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

get_header();

$sharea_has_wc = sharea_wc();
$sharea_shop   = sharea_shop_url();

/* ---- data ---- */
$sharea_cats = array();
if ( $sharea_has_wc && taxonomy_exists( 'product_cat' ) ) {
	$sharea_terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'orderby'    => 'menu_order',
			'number'     => 7,
			'exclude'    => array_filter( array( (int) get_option( 'default_product_cat' ) ) ),
		)
	);
	if ( is_array( $sharea_terms ) ) {
		$sharea_cats = array_slice( $sharea_terms, 0, 6 );
	}
}

$sharea_best = array();
if ( $sharea_has_wc ) {
	$sharea_best = sharea_product_ids(
		array(
			'posts_per_page' => 10,
			'meta_key'       => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'orderby'        => array( 'meta_value_num' => 'DESC', 'date' => 'DESC' ),
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => 'total_sales',
					'value'   => 0,
					'compare' => '>',
					'type'    => 'NUMERIC',
				),
			),
		)
	);
	if ( ! $sharea_best ) {
		/* New shop without sales yet: random published products. */
		$sharea_best = sharea_product_ids( array( 'posts_per_page' => 10, 'orderby' => 'rand' ) );
	}
}
$sharea_best_products = sharea_products( $sharea_best );

$sharea_feats = array();
if ( $sharea_has_wc && function_exists( 'wc_get_product_visibility_term_ids' ) ) {
	$sharea_vis = wc_get_product_visibility_term_ids();
	if ( ! empty( $sharea_vis['featured'] ) ) {
		$sharea_feats = sharea_products(
			sharea_product_ids(
				array(
					'posts_per_page' => 5,
					'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
					'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
						array(
							'taxonomy' => 'product_visibility',
							'field'    => 'term_taxonomy_id',
							'terms'    => array( $sharea_vis['featured'] ),
						),
					),
				)
			)
		);
	}
	if ( ! $sharea_feats && $sharea_best_products ) {
		$sharea_feats = array( $sharea_best_products[0] );
	}
}

$sharea_new = $sharea_has_wc ? sharea_products( sharea_product_ids( array( 'posts_per_page' => 8, 'orderby' => 'date', 'order' => 'DESC' ) ) ) : array();

$sharea_sale = array();
if ( $sharea_has_wc && function_exists( 'wc_get_product_ids_on_sale' ) ) {
	$sharea_sale_ids = array_map( 'intval', wc_get_product_ids_on_sale() );
	if ( $sharea_sale_ids ) {
		$sharea_sale = sharea_products( sharea_product_ids( array( 'posts_per_page' => 6, 'post__in' => $sharea_sale_ids, 'orderby' => 'date' ) ) );
	}
}

$sharea_shapes = array( 'sh-scallop', 'sh-clover', 'sh-arch' );
?>

<!-- 1 · brand hero -->
<section class="hero" id="top">
	<div class="bg"></div>
	<?php get_template_part( 'parts/hero-star' ); ?>
	<div class="wrap content">
		<span class="eyebrow rv in"><span class="ms notranslate fill" translate="no" data-no-translation aria-hidden="true">redeem</span><?php echo sharea_protect_brand( esc_html__( 'متجر الشارع للهدايا والتذكارات', 'sharea-store' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<h1 class="big rv in"><?php esc_html_e( 'كل احتياجاتك', 'sharea-store' ); ?> <span class="l2"><?php esc_html_e( 'في مكان واحد', 'sharea-store' ); ?></span></h1>
		<span class="wm rv in notranslate" translate="no" data-no-translation aria-hidden="true">SHAREA</span>
		<p class="intro rv in"><?php esc_html_e( 'مأكولات وتذكارات وملابس مختارة من كل إيران، نشحنها إلى أي مدينة إيرانية.', 'sharea-store' ); ?></p>
		<div class="ctas rv in">
			<a class="btn btn-gold" href="<?php echo esc_url( $sharea_shop ); ?>"><?php echo sharea_ms( 'storefront' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'تسوّق الآن', 'sharea-store' ); ?></a>
			<a class="btn btn-out" href="<?php echo esc_url( sharea_page_url( 'services' ) ); ?>"><?php echo sharea_ms( 'support_agent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'الخدمات', 'sharea-store' ); ?></a>
		</div>
	</div>
</section>

<?php if ( $sharea_cats ) : ?>
<!-- 2 · main categories (top-level product_cat with products; frames cycle scallop → clover → arch) -->
<section class="sec" id="explore">
	<div class="wrap">
		<div class="sec-head center rv"><h2><?php esc_html_e( 'تسوّق حسب القسم', 'sharea-store' ); ?></h2></div>
		<ul class="cat-geo rv" id="catStrip" aria-label="<?php esc_attr_e( 'أقسام المتجر', 'sharea-store' ); ?>">
			<?php foreach ( $sharea_cats as $sharea_i => $sharea_cat ) : $sharea_link = get_term_link( $sharea_cat ); if ( is_wp_error( $sharea_link ) ) { continue; } ?>
				<li><a class="geo" href="<?php echo esc_url( $sharea_link ); ?>"><span class="geo-fr" style="clip-path:url(#<?php echo esc_attr( $sharea_shapes[ $sharea_i % 3 ] ); ?>)"><img src="<?php echo esc_url( sharea_category_image( $sharea_cat, $sharea_i ) ); ?>" alt="" width="800" height="800" loading="lazy"></span><span class="cap"><?php echo esc_html( $sharea_cat->name ); ?></span></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php endif; ?>

<!-- 3 · best sellers (total_sales DESC; random while the shop has no sales) -->
<section class="sec bs-sec">
	<div class="wrap">
		<div class="sec-head rv"><h2><?php esc_html_e( 'الأكثر مبيعاً', 'sharea-store' ); ?></h2><?php if ( $sharea_best_products ) : ?><a class="link-more" href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', $sharea_shop ) ); ?>"><?php esc_html_e( 'عرض الكل', 'sharea-store' ); ?><?php echo sharea_ms( 'chevron_left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a><?php endif; ?></div>
		<?php if ( $sharea_best_products ) : ?>
			<div class="bs-track" id="grid" role="list" aria-label="<?php esc_attr_e( 'الأكثر مبيعاً', 'sharea-store' ); ?>">
				<?php foreach ( $sharea_best_products as $sharea_i => $sharea_p ) : $sharea_rank = sharea_ar_digits( (string) ( $sharea_i + 1 ) ); ?>
					<div class="bs-item" role="listitem"><span class="rank" aria-label="<?php echo esc_attr( sprintf( /* translators: %s rank */ __( 'المرتبة %s', 'sharea-store' ), $sharea_rank ) ); ?>"><?php echo esc_html( $sharea_rank ); ?></span><?php echo sharea_product_card( $sharea_p, array( 'reveal' => false ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<?php echo sharea_empty_state( __( 'المنتجات في الطريق', 'sharea-store' ), __( 'نضيف منتجاتنا المختارة قريباً. تابعنا على تلغرام لتعرف أولاً.', 'sharea-store' ), 'inventory_2', '<a class="btn btn-line" href="' . esc_url( sharea_opt( 'telegram' ) ) . '" target="_blank" rel="noopener">' . sharea_ms( 'send' ) . esc_html__( 'قناة الشارع', 'sharea-store' ) . '</a>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
	</div>
</section>

<?php
if ( $sharea_feats ) :
	$sharea_slides = array();
	foreach ( $sharea_feats as $sharea_p ) {
		$sharea_pd       = sharea_card_price( $sharea_p );
		$sharea_img_id   = $sharea_p->get_image_id();
		$sharea_slides[] = array(
			'n'     => $sharea_p->get_name(),
			'url'   => $sharea_p->get_permalink(),
			'img'   => $sharea_img_id ? (string) wp_get_attachment_image_url( $sharea_img_id, 'woocommerce_single' ) : wc_placeholder_img_src( 'woocommerce_single' ),
			'short' => wp_trim_words( wp_strip_all_tags( $sharea_p->get_short_description() ? $sharea_p->get_short_description() : $sharea_p->get_description() ), 28, '…' ),
			'was'   => $sharea_pd['was'] > 0 ? sharea_num( $sharea_pd['was'] ) : '',
			'from'  => $sharea_pd['from'],
			'price' => sharea_num( $sharea_pd['price'] ),
		);
	}
	$sharea_f0    = $sharea_slides[0];
	$sharea_multi = count( $sharea_slides ) > 1;
	?>
<!-- 4 · featured products (★ in WooCommerce): morph slider for 2–5, single card for 1 -->
<section class="sec">
	<div class="wrap"><div class="feat2 rv" id="feat" data-cur="<?php echo esc_attr( sharea_currency_label() ); ?>"<?php if ( $sharea_multi ) : ?> data-slides="<?php echo esc_attr( (string) wp_json_encode( $sharea_slides ) ); ?>"<?php endif; ?>>
		<div class="f-art"><svg class="f-ring" viewBox="0 0 1 1" aria-hidden="true" focusable="false"><use href="#fRing-sh-scallop"/></svg><a class="f-img" href="<?php echo esc_url( $sharea_f0['url'] ); ?>" style="clip-path:url(#sh-scallop)" aria-label="<?php echo esc_attr( $sharea_f0['n'] ); ?>"><img src="<?php echo esc_url( $sharea_f0['img'] ); ?>" alt="<?php echo esc_attr( $sharea_f0['n'] ); ?>" width="800" height="800" loading="lazy"></a></div>
		<div class="f-tx" aria-live="off">
			<span class="kicker"><span class="ms notranslate fill" translate="no" data-no-translation aria-hidden="true">workspace_premium</span><?php esc_html_e( 'مختار هذا الأسبوع', 'sharea-store' ); ?></span>
			<h2><?php echo esc_html( $sharea_f0['n'] ); ?></h2>
			<p><?php echo esc_html( $sharea_f0['short'] ); ?></p>
			<div class="f-row"><span class="price"><?php if ( $sharea_f0['was'] ) : ?><s class="was"><?php echo esc_html( $sharea_f0['was'] ); ?></s> <?php endif; ?><?php if ( $sharea_f0['from'] ) : ?><small class="from"><?php esc_html_e( 'من', 'sharea-store' ); ?> </small><?php endif; ?><?php echo esc_html( $sharea_f0['price'] ); ?><small><?php echo esc_html( sharea_currency_label() ); ?></small></span><a class="btn btn-gold" href="<?php echo esc_url( $sharea_f0['url'] ); ?>"><?php echo sharea_ms( 'arrow_back' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'اطلب الآن', 'sharea-store' ); ?></a></div>
		</div>
		<?php if ( $sharea_multi ) : ?>
			<div class="f-nav"><button type="button" class="f-btn f-pp" aria-label="<?php esc_attr_e( 'إيقاف العرض التلقائي', 'sharea-store' ); ?>" aria-pressed="false"><?php echo sharea_ms( 'pause' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button><button type="button" class="f-btn" data-d="-1" aria-label="<?php esc_attr_e( 'العرض السابق', 'sharea-store' ); ?>"><?php echo sharea_ms( 'chevron_right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button><button type="button" class="f-btn" data-d="1" aria-label="<?php esc_attr_e( 'العرض التالي', 'sharea-store' ); ?>"><?php echo sharea_ms( 'chevron_left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></div><div class="f-timer" aria-hidden="true"><i></i></div>
		<?php endif; ?>
	</div></div>
</section>
<?php endif; ?>

<?php if ( $sharea_new ) : ?>
<!-- 5a · new arrivals (date DESC) -->
<section class="sec">
	<div class="wrap">
		<div class="sec-head rv"><h2><?php esc_html_e( 'وصل حديثاً', 'sharea-store' ); ?></h2><a class="link-more" href="<?php echo esc_url( add_query_arg( 'orderby', 'date', $sharea_shop ) ); ?>"><?php esc_html_e( 'عرض الكل', 'sharea-store' ); ?><?php echo sharea_ms( 'chevron_left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></div>
		<div class="grid new-grid" id="newGrid">
			<?php foreach ( $sharea_new as $sharea_p ) { echo sharea_product_card( $sharea_p, array( 'lite' => true, 'tag' => true ) ); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $sharea_sale ) : ?>
<!-- 5b · on sale (hidden when nothing is on sale) -->
<section class="sec sale-sec" id="saleSec">
	<div class="wrap">
		<div class="sec-head rv"><h2><?php esc_html_e( 'عروض وتخفيضات', 'sharea-store' ); ?></h2><a class="link-more" href="<?php echo esc_url( add_query_arg( 'sale', '1', $sharea_shop ) ); ?>"><?php esc_html_e( 'عرض الكل', 'sharea-store' ); ?><?php echo sharea_ms( 'chevron_left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></div>
		<div class="grid sale-grid" id="saleGrid" data-n="<?php echo esc_attr( (string) count( $sharea_sale ) ); ?>">
			<?php foreach ( $sharea_sale as $sharea_p ) { echo sharea_product_card( $sharea_p, array( 'tag' => false ) ); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- 6 · six brand benefits -->
<section class="sec">
	<div class="wrap">
		<div class="sec-head rv"><h2><?php echo sharea_protect_brand( esc_html__( 'لماذا تشتري من الشارع؟', 'sharea-store' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2></div>
		<ul class="perk-grid rv">
			<?php
			$sharea_perks = array(
				array( 'sh-star', 'workspace_premium', __( 'منتجات أصلية', 'sharea-store' ), __( 'نختار كل منتج من مصدره الموثوق.', 'sharea-store' ) ),
				array( 'sh-clover', 'local_shipping', __( 'شحن إلى كل إيران', 'sharea-store' ), __( 'نوصل طلبك إلى أي مدينة إيرانية.', 'sharea-store' ) ),
				array( 'sh-gem', 'featured_seasonal_and_gifts', __( 'تغليف هدايا', 'sharea-store' ), __( 'تغليف أنيق جاهز للإهداء.', 'sharea-store' ) ),
				array( 'cap', 'shield_lock', __( 'دفع آمن', 'sharea-store' ), __( 'عبر بوابة دفع بنكية مرخّصة.', 'sharea-store' ) ),
				array( 'sh-star', 'forum', __( 'دعم بالعربية', 'sharea-store' ), __( 'فريقنا يجيبك بالعربية كل يوم.', 'sharea-store' ) ),
				array( 'sh-clover', 'verified', __( 'اختيار بعناية', 'sharea-store' ), __( 'منتجات مختارة تليق بأهلك.', 'sharea-store' ) ),
			);
			foreach ( $sharea_perks as $sharea_perk ) :
				?>
				<li class="perk"><span class="pi <?php echo esc_attr( $sharea_perk[0] ); ?>"><?php echo sharea_ms( $sharea_perk[1] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><b><?php echo sharea_protect_brand( esc_html( $sharea_perk[2] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></b><span><?php echo sharea_protect_brand( esc_html( $sharea_perk[3] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<!-- 7 · Telegram bot services (5 cards) -->
<section class="sec">
	<div class="wrap">
		<div class="sec-head rv"><h2><?php esc_html_e( 'خدمات أخرى', 'sharea-store' ); ?></h2><a class="link-more" href="<?php echo esc_url( sharea_page_url( 'services' ) ); ?>"><?php esc_html_e( 'كل الخدمات', 'sharea-store' ); ?><?php echo sharea_ms( 'chevron_left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></div>
		<ul class="svc-grid rv" aria-label="<?php esc_attr_e( 'خدمات الشارع', 'sharea-store' ); ?>">
			<?php foreach ( sharea_services() as $sharea_svc ) : ?>
				<li><a class="svc-tile" href="<?php echo esc_url( sharea_bot_link( $sharea_svc['id'] ) ); ?>" target="_blank" rel="noopener"><span class="pi"><?php echo sharea_ms( $sharea_svc['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="tx"><b><?php echo esc_html( $sharea_svc['title'] ); ?></b><small><?php echo esc_html( $sharea_svc['sub'] ); ?></small></span><?php echo sharea_ms( 'chevron_left', 'go' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php
get_footer();
