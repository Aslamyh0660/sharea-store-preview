<?php
/**
 * Template tags: brand lockup, icons, navigation, page header, product card.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline SVG icons used by the footer / FAB / support page (from v21 app.js).
 *
 * @param string $name ig | tg | wa.
 */
function sharea_svg( string $name ): string {
	$icons = array(
		'ig' => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.3" cy="6.7" r="1.2" fill="currentColor"/></svg>',
		'tg' => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M21.5 4.2 2.9 11.4c-1 .4-1 1.6.1 1.9l4.6 1.4 1.8 5.5c.3.8 1.3 1 1.9.4l2.6-2.5 4.8 3.5c.7.5 1.7.1 1.9-.8l3-14.8c.2-1-.8-1.8-1.9-1.4Zm-3.6 3.6-8.4 7.6-.4 3.3-1.3-4.1 10-6.8Z" fill="currentColor"/></svg>',
		'wa' => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M12 2.5a9.4 9.4 0 0 0-8.1 14.2L2.6 21.5l4.9-1.3A9.4 9.4 0 1 0 12 2.5Zm0 17.1c-1.5 0-2.9-.4-4.1-1.1l-.3-.2-2.9.8.8-2.8-.2-.3A7.7 7.7 0 1 1 12 19.6Zm4.3-5.8c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.5.1l-.7.9c-.1.2-.3.2-.5.1a6.3 6.3 0 0 1-3.1-2.7c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.7-1.7c-.2-.4-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3-.2.2-.8.8-.8 2s.8 2.3 1 2.5c.1.2 1.6 2.5 4 3.5 1.5.6 2 .7 2.8.6.4-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.7-.5Z" fill="currentColor"/></svg>',
	);
	return $icons[ $name ] ?? '';
}

/**
 * Material Symbols icon span. translate="no" + data-no-translation + .notranslate keep TranslatePress / browser
 * translators from turning the ligature name (e.g. «search») into words, which breaks the icon.
 *
 * @param string $name  Ligature name.
 * @param string $extra Extra classes.
 */
function sharea_ms( string $name, string $extra = '' ): string {
	return '<span class="ms notranslate' . ( $extra ? ' ' . esc_attr( $extra ) : '' ) . '" translate="no" data-no-translation aria-hidden="true">' . esc_html( $name ) . '</span>';
}

/**
 * Brand name text that translators must leave alone (TranslatePress turned «الشارع» into «خیابان»).
 * Only for visible text — never inside attributes (alt / title / aria-label / meta).
 *
 * @param string $text  Brand text («الشارع» or «SHAREA»).
 * @param string $class Extra classes.
 */
function sharea_brand( string $text = '', string $class = '' ): string {
	$text = '' !== $text ? $text : __( 'الشارع', 'sharea-store' );
	return '<span class="notranslate' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '" translate="no" data-no-translation>' . esc_html( $text ) . '</span>';
}

/**
 * Words that are the brand and must never be translated (TranslatePress turned «الشارع» into «خیابانی»).
 *
 * @return string[]
 */
function sharea_brand_words(): array {
	return (array) apply_filters( 'sharea_brand_words', array( 'الشارع', 'SHAREA' ) );
}

/**
 * Wrap every visible occurrence of the brand («الشارع», «SHAREA») in already-escaped HTML with
 * <span class="notranslate" translate="no" data-no-translation>…</span>, so TranslatePress / browser translators
 * keep the name while the rest of the sentence is still translated.
 *
 * Escape FIRST, then call this (e.g. sharea_protect_brand( esc_html__( '…' ) )). Only text between tags is touched:
 * attributes, tags, and text that is already inside a notranslate / translate="no" / data-no-translation element
 * (or inside <script>, <style>, <textarea>, <title>, <option>) are left as they are, so it never double-wraps.
 *
 * @param string $html Escaped text or trusted HTML.
 */
function sharea_protect_brand( $html ): string {
	$html  = (string) $html;
	$words = array_filter( array_map( 'strval', sharea_brand_words() ) );
	if ( '' === $html || ! $words ) {
		return $html;
	}
	$re = '/(' . implode( '|', array_map( static fn( $w ) => preg_quote( $w, '/' ), $words ) ) . ')/u';
	if ( ! preg_match( $re, $html ) ) {
		return $html;
	}
	$parts = preg_split( '/(<!--.*?-->|<[^>]*>)/su', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( ! is_array( $parts ) ) {
		return $html;
	}
	$void  = array( 'area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'source', 'track', 'wbr' );
	$raw   = array( 'script', 'style', 'textarea', 'title', 'option' );
	$stack = array(); // One bool per open element: is the text inside it protected?
	$out   = '';
	foreach ( $parts as $part ) {
		if ( '' === $part ) {
			continue;
		}
		if ( '<' === $part[0] ) {
			$out .= $part;
			if ( str_starts_with( $part, '<!--' ) || str_starts_with( $part, '<!' ) || str_starts_with( $part, '<?' ) ) {
				continue;
			}
			if ( preg_match( '#^</\s*([a-z0-9-]+)#i', $part ) ) {
				array_pop( $stack );
				continue;
			}
			if ( ! preg_match( '#^<\s*([a-z0-9-]+)#i', $part, $m ) ) {
				continue;
			}
			$tag = strtolower( $m[1] );
			if ( in_array( $tag, $void, true ) || str_ends_with( rtrim( $part, " \t\n>" ) . '>', '/>' ) ) {
				continue;
			}
			$inside  = $stack ? (bool) end( $stack ) : false;
			$stack[] = $inside || in_array( $tag, $raw, true ) || (bool) preg_match( '/\bnotranslate\b|\btranslate\s*=\s*["\']?no\b|\bdata-no-translation\b/i', $part );
			continue;
		}
		if ( $stack && end( $stack ) ) {
			$out .= $part;
			continue;
		}
		$out .= preg_replace( $re, '<span class="notranslate" translate="no" data-no-translation>$1</span>', $part );
	}
	return $out;
}

/**
 * Brand lockup «SHAREA / الشارع» (never translated).
 */
function sharea_lockup(): string {
	return '<span class="lockup"><span class="av"><img src="' . esc_url( sharea_logo_url() ) . '" alt="" width="38" height="38"></span><span class="names notranslate" translate="no" data-no-translation><span class="lat">SHAREA</span><span class="ar">' . esc_html__( 'الشارع', 'sharea-store' ) . '</span></span></span>';
}

/**
 * Arabic ↔ Persian switch for the header (TranslatePress). Shows «فارسی» on the Arabic version and «العربية» on
 * the Persian version, linking to the same page in the other language (TranslatePress' current_page_url).
 * Prints nothing when TranslatePress is inactive or only one language is published.
 */
function sharea_language_switcher(): string {
	if ( ! function_exists( 'trp_custom_language_switcher' ) ) {
		return '';
	}
	$langs = trp_custom_language_switcher();
	if ( ! is_array( $langs ) || count( $langs ) < 2 ) {
		return '';
	}
	$is_fa  = sharea_is_persian();
	$target = null;
	foreach ( $langs as $code => $lang ) {
		if ( ! is_array( $lang ) || empty( $lang['current_page_url'] ) ) {
			continue;
		}
		$lc = strtolower( (string) ( $lang['language_code'] ?? $code ) );
		if ( $is_fa ? str_starts_with( $lc, 'ar' ) : str_starts_with( $lc, 'fa' ) ) {
			$target = $lang;
			break;
		}
	}
	if ( null === $target ) {
		return '';
	}
	$label    = $is_fa ? 'العربية' : 'فارسی';
	$hreflang = $is_fa ? 'ar' : 'fa';
	$aria     = $is_fa ? 'التبديل إلى العربية' : 'تغییر زبان به فارسی';
	$html     = '<a class="lang-switch" href="' . esc_url( (string) $target['current_page_url'] ) . '" hreflang="' . esc_attr( $hreflang ) . '" aria-label="' . esc_attr( $aria ) . '" title="' . esc_attr( $aria ) . '" data-no-translation data-no-auto-translation>'
		. sharea_ms( 'translate' ) . '<span class="ls-l">' . esc_html( $label ) . '</span></a>';
	return (string) apply_filters( 'sharea_language_switcher_html', $html, $langs, $is_fa );
}

/**
 * Header links: the 'primary' menu (top-level items) or the four v21 links.
 *
 * @return array<int,array{url:string,label:string,active:bool}>
 */
function sharea_primary_links(): array {
	$links     = array();
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) ) {
		$items = wp_get_nav_menu_items( $locations['primary'] );
		if ( is_array( $items ) ) {
			_wp_menu_item_classes_by_context( $items );
			foreach ( $items as $item ) {
				if ( (int) $item->menu_item_parent ) {
					continue;
				}
				$classes = is_array( $item->classes ) ? $item->classes : array();
				$links[] = array(
					'url'    => (string) $item->url,
					'label'  => (string) $item->title,
					'active' => (bool) array_intersect( array( 'current-menu-item', 'current_page_item' ), $classes ),
				);
			}
			if ( $links ) {
				return $links;
			}
		}
	}
	$page = sharea_current_page();
	return array(
		array( 'url' => home_url( '/' ), 'label' => __( 'الرئيسية', 'sharea-store' ), 'active' => 'home' === $page ),
		array( 'url' => sharea_shop_url(), 'label' => __( 'المتجر', 'sharea-store' ), 'active' => 'shop' === $page ),
		array( 'url' => sharea_page_url( 'services' ), 'label' => __( 'الخدمات', 'sharea-store' ), 'active' => 'services' === $page ),
		array( 'url' => sharea_page_url( 'support' ), 'label' => __( 'الدعم', 'sharea-store' ), 'active' => 'support' === $page ),
	);
}

/**
 * Footer legal links: the 'footer' menu or the six v21 legal pages.
 *
 * @return array<int,array{url:string,label:string,active:bool}>
 */
function sharea_footer_links(): array {
	$links     = array();
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['footer'] ) ) {
		$items = wp_get_nav_menu_items( $locations['footer'] );
		if ( is_array( $items ) ) {
			_wp_menu_item_classes_by_context( $items );
			foreach ( $items as $item ) {
				$classes = is_array( $item->classes ) ? $item->classes : array();
				$links[] = array(
					'url'    => (string) $item->url,
					'label'  => (string) $item->title,
					'active' => in_array( 'current-menu-item', $classes, true ),
				);
			}
			if ( $links ) {
				return $links;
			}
		}
	}
	$legal = array(
		'rules'    => __( 'القوانين والشروط', 'sharea-store' ),
		'privacy'  => __( 'سياسة الخصوصية', 'sharea-store' ),
		'shipping' => __( 'سياسة الشحن', 'sharea-store' ),
		'returns'  => __( 'الإلغاء والإرجاع', 'sharea-store' ),
		'contact'  => __( 'اتصل بنا', 'sharea-store' ),
		'guide'    => __( 'دليل الشراء', 'sharea-store' ),
	);
	foreach ( $legal as $slug => $label ) {
		$links[] = array(
			'url'    => sharea_page_url( $slug ),
			'label'  => $label,
			'active' => is_page( $slug ),
		);
	}
	return $links;
}

/**
 * Sub-page header with breadcrumb (v21 .page-head).
 *
 * @param string               $title  H1.
 * @param string               $intro  Optional intro paragraph.
 * @param array<string,string> $trail  Extra crumbs [label => url] between home and the title.
 */
function sharea_page_head( string $title, string $intro = '', array $trail = array() ): void {
	echo '<section class="wrap page-head"><nav class="crumb" aria-label="' . esc_attr__( 'مسار التنقل', 'sharea-store' ) . '">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'الرئيسية', 'sharea-store' ) . '</a>';
	foreach ( $trail as $label => $url ) {
		echo sharea_ms( 'chevron_left' ) . '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo sharea_ms( 'chevron_left' ) . '<span aria-current="page">' . sharea_protect_brand( esc_html( $title ) ) . '</span></nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<h1>' . sharea_protect_brand( esc_html( $title ) ) . '</h1>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped first, then brand-wrapped.
	if ( '' !== $intro ) {
		echo '<p>' . sharea_protect_brand( esc_html( $intro ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped first, then brand-wrapped.
	}
	echo '</section>';
}

/**
 * Editor content of the current page (shown under the fixed template content when not empty).
 */
function sharea_editor_content(): void {
	while ( have_posts() ) {
		the_post();
		if ( '' !== trim( (string) get_the_content() ) ) {
			echo '<div class="wrap narrow prose legal sharea-editor" style="padding-bottom:48px">';
			the_content();
			echo '</div>';
		}
	}
}

/**
 * The five Telegram bot services (v21 index / services).
 *
 * @return array<int,array{id:string,icon:string,title:string,sub:string,text:string}>
 */
function sharea_services(): array {
	return array(
		array( 'id' => 'students', 'icon' => 'school', 'title' => __( 'خدمات الطلاب', 'sharea-store' ), 'sub' => __( 'التسجيل والسكن', 'sharea-store' ), 'text' => __( 'مساعدة في التسجيل الجامعي والسكن والإقامة.', 'sharea-store' ) ),
		array( 'id' => 'exchange', 'icon' => 'currency_exchange', 'title' => __( 'تحويل العملات', 'sharea-store' ), 'sub' => __( 'الدينار والدولار', 'sharea-store' ), 'text' => __( 'تصريف الدينار والدولار بأسعار يومية تقريبية.', 'sharea-store' ) ),
		array( 'id' => 'city', 'icon' => 'location_city', 'title' => __( 'خدمات داخل المدينة', 'sharea-store' ), 'sub' => __( 'تنقّل وزيارات', 'sharea-store' ), 'text' => __( 'مساعدة في التنقل والزيارات والأسواق والمطاعم داخل المدينة.', 'sharea-store' ) ),
		array( 'id' => 'hotel', 'icon' => 'hotel', 'title' => __( 'حجز الفنادق', 'sharea-store' ), 'sub' => __( 'غرف للعائلات', 'sharea-store' ), 'text' => __( 'فنادق لكل الميزانيات، غرف عائلية وحجوزات للمجموعات.', 'sharea-store' ) ),
		array( 'id' => 'medical', 'icon' => 'medical_services', 'title' => __( 'السياحة والعلاج', 'sharea-store' ), 'sub' => __( 'أطباء ومرافقة', 'sharea-store' ), 'text' => __( 'أطباء ومستشفيات موثوقة، ومرافقة بالعربية.', 'sharea-store' ) ),
	);
}

/**
 * Deep link into the bot: https://t.me/sharea_qombot?start=<id>.
 *
 * @param string $start Start parameter.
 */
function sharea_bot_link( string $start = '' ): string {
	$bot = sharea_opt( 'bot' );
	return $start ? add_query_arg( 'start', rawurlencode( $start ), $bot ) : $bot;
}

/* ---------------------------------------------------------------------------
 * Product card (v21 card(): whole card opens the product; no add-to-cart button)
 * ------------------------------------------------------------------------- */

/**
 * Card price data: lowest in-stock variation for variable products (all variations when everything is out).
 *
 * @param WC_Product $product Product.
 * @return array{price:float,was:float,from:bool}
 */
function sharea_card_price( $product ): array {
	$out = array( 'price' => 0.0, 'was' => 0.0, 'from' => false );
	if ( ! $product instanceof WC_Product ) {
		return $out;
	}
	if ( $product->is_type( 'variable' ) && method_exists( $product, 'get_variation_prices' ) ) {
		$prices = $product->get_variation_prices( true );
		$ids    = array_keys( $prices['price'] ?? array() );
		$in     = array_values( array_filter( $ids, static fn( $id ) => 'outofstock' !== get_post_meta( $id, '_stock_status', true ) ) );
		$list   = $in ? $in : $ids;
		if ( ! $list ) {
			$out['price'] = (float) $product->get_price();
			return $out;
		}
		$min    = null;
		$min_id = 0;
		$set    = array();
		foreach ( $list as $id ) {
			$p                     = (float) $prices['price'][ $id ];
			$set[ (string) $p ]    = true;
			if ( null === $min || $p < $min ) {
				$min    = $p;
				$min_id = $id;
			}
		}
		$reg         = (float) ( $prices['regular_price'][ $min_id ] ?? 0 );
		$out['price'] = (float) $min;
		$out['was']   = $reg > $min ? $reg : 0.0;
		$out['from']  = count( $set ) > 1;
		return $out;
	}
	if ( $product->is_type( 'grouped' ) ) {
		$out['price'] = (float) $product->get_price();
		$out['from']  = true;
		return $out;
	}
	$out['price'] = (float) wc_get_price_to_display( $product );
	if ( $product->is_on_sale() && '' !== $product->get_regular_price() ) {
		$reg        = (float) wc_get_price_to_display( $product, array( 'price' => $product->get_regular_price() ) );
		$out['was'] = $reg > $out['price'] ? $reg : 0.0;
	}
	return $out;
}

/**
 * Are all purchasable options out of stock?
 *
 * @param WC_Product $product Product.
 */
function sharea_all_out( $product ): bool {
	if ( ! $product instanceof WC_Product ) {
		return true;
	}
	if ( $product->is_type( 'variable' ) ) {
		foreach ( $product->get_children() as $id ) {
			if ( 'outofstock' !== get_post_meta( $id, '_stock_status', true ) ) {
				return false;
			}
		}
		return true;
	}
	return ! $product->is_in_stock();
}

/**
 * Card subtitle: the product's «زیرعنوان کارت» field, else the values of its first variation attribute.
 *
 * @param WC_Product $product Product.
 */
function sharea_card_meta( $product ): string {
	$meta = (string) $product->get_meta( '_sharea_subtitle' );
	if ( '' === $meta && $product->is_type( 'variable' ) && method_exists( $product, 'get_variation_attributes' ) ) {
		$attrs = $product->get_variation_attributes();
		if ( $attrs ) {
			$name   = array_key_first( $attrs );
			$values = (array) $attrs[ $name ];
			if ( taxonomy_exists( $name ) ) {
				$labels = array();
				foreach ( wc_get_product_terms( $product->get_id(), $name, array( 'fields' => 'all' ) ) as $term ) {
					if ( in_array( $term->slug, $values, true ) ) {
						$labels[] = $term->name;
					}
				}
				$values = $labels;
			}
			$meta = implode( ' · ', array_slice( $values, 0, 4 ) );
		}
	}
	return (string) apply_filters( 'sharea_card_meta', $meta, $product );
}

/**
 * Price HTML in the v21 card format.
 *
 * @param array{price:float,was:float,from:bool} $pd Price data.
 */
function sharea_card_price_html( array $pd ): string {
	$was  = $pd['was'] > 0;
	$html = '<span class="price">';
	if ( $was ) {
		$html .= '<s class="was">' . esc_html( sharea_num( $pd['was'] ) ) . '</s>';
	}
	$html .= '<span class="' . ( $was ? 'now' : 'p-amt' ) . '"><span class="amt">';
	if ( $pd['from'] ) {
		$html .= '<small class="from">' . esc_html__( 'من', 'sharea-store' ) . ' </small>';
	}
	$html .= '<span class="n">' . esc_html( sharea_num( $pd['price'] ) ) . '</span></span><small>' . esc_html( sharea_currency_label() ) . '</small></span></span>';
	return $html;
}

/**
 * Product card markup.
 *
 * @param WC_Product $product Product.
 * @param array      $args    { reveal: bool, lite: bool, tag: bool }.
 */
function sharea_product_card( $product, array $args = array() ): string {
	if ( ! $product instanceof WC_Product ) {
		return '';
	}
	$args = wp_parse_args( $args, array( 'reveal' => true, 'lite' => false, 'tag' => true ) );
	$url  = $product->get_permalink();
	$name = $product->get_name();
	$pd   = sharea_card_price( $product );
	$was  = $pd['was'] > 0;
	$pct  = $was && $pd['was'] > 0 ? (int) round( ( 1 - $pd['price'] / $pd['was'] ) * 100 ) : 0;

	$classes = array( 'card' );
	if ( $was ) {
		$classes[] = 'sale';
	}
	if ( $args['lite'] ) {
		$classes[] = 'lite';
	}
	if ( $args['reveal'] ) {
		$classes[] = 'rv';
	}
	$classes = array_merge( $classes, array( 'product', 'type-product', 'post-' . $product->get_id() ) );

	$img_id = $product->get_image_id();
	$img    = $img_id ? wp_get_attachment_image(
		$img_id,
		'woocommerce_thumbnail',
		false,
		array(
			'alt'     => '',
			'loading' => 'lazy',
			'sizes'   => '(max-width:600px) 50vw, (max-width:899px) 33vw, 25vw',
		)
	) : '<img src="' . esc_url( wc_placeholder_img_src( 'woocommerce_thumbnail' ) ) . '" alt="" loading="lazy" width="600" height="600">';

	$badge = '';
	if ( $was && $pct > 0 ) {
		/* translators: %s: discount percent in Arabic digits. */
		$badge = '<span class="off" dir="ltr" aria-label="' . esc_attr( sprintf( __( 'خصم %s٪', 'sharea-store' ), sharea_ar_digits( (string) $pct ) ) ) . '">-' . esc_html( sharea_ar_digits( (string) $pct ) ) . '٪</span>';
	} elseif ( $args['tag'] ) {
		$tags = get_the_terms( $product->get_id(), 'product_tag' );
		if ( is_array( $tags ) && $tags ) {
			$badge = '<span class="tag">' . esc_html( $tags[0]->name ) . '</span>';
		}
	}

	$meta = $args['lite'] ? '' : sharea_card_meta( $product );

	$html  = '<article class="' . esc_attr( implode( ' ', $classes ) ) . '">';
	$html .= '<a href="' . esc_url( $url ) . '" class="ph" tabindex="-1" aria-hidden="true">' . $img . $badge . '</a>';
	$html .= '<div class="info"><a href="' . esc_url( $url ) . '" class="card-link"><h3>' . esc_html( $name ) . '</h3></a>';
	$html .= '<span class="meta">' . esc_html( $meta ) . '</span>';
	$html .= '<div class="row">' . sharea_card_price_html( $pd );
	if ( sharea_all_out( $product ) ) {
		$html .= '<span class="add" role="img" aria-disabled="true" aria-label="' . esc_attr__( 'غير متوفر حالياً', 'sharea-store' ) . '" title="' . esc_attr__( 'غير متوفر حالياً', 'sharea-store' ) . '">' . sharea_ms( 'block' ) . '</span>';
	} else {
		/* translators: %s: product name. */
		$html .= '<a class="add is-opt" href="' . esc_url( $url ) . '" aria-label="' . esc_attr( sprintf( __( 'عرض التفاصيل والطلب: %s', 'sharea-store' ), $name ) ) . '" title="' . esc_attr__( 'عرض التفاصيل والطلب', 'sharea-store' ) . '">' . sharea_ms( 'arrow_back' ) . '</a>';
	}
	$html .= '</div></div></article>';

	return (string) apply_filters( 'sharea_product_card_html', $html, $product, $args );
}

/**
 * Query visible, published product IDs (catalog visibility + "hide out of stock" respected).
 *
 * @param array $args WP_Query args to merge.
 * @return int[]
 */
function sharea_product_ids( array $args = array() ): array {
	if ( ! sharea_wc() || ! function_exists( 'wc_get_product_visibility_term_ids' ) ) {
		return array();
	}
	$vis     = wc_get_product_visibility_term_ids();
	$exclude = array();
	if ( ! empty( $vis['exclude-from-catalog'] ) ) {
		$exclude[] = $vis['exclude-from-catalog'];
	}
	if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) && ! empty( $vis['outofstock'] ) ) {
		$exclude[] = $vis['outofstock'];
	}
	$tax = isset( $args['tax_query'] ) && is_array( $args['tax_query'] ) ? $args['tax_query'] : array();
	if ( $exclude ) {
		$tax[] = array(
			'taxonomy' => 'product_visibility',
			'field'    => 'term_taxonomy_id',
			'terms'    => $exclude,
			'operator' => 'NOT IN',
		);
	}
	$q = new WP_Query(
		array_merge(
			array(
				'post_type'           => 'product',
				'post_status'         => 'publish',
				'posts_per_page'      => 10,
				'fields'              => 'ids',
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			),
			$args,
			array( 'tax_query' => $tax ) // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		)
	);
	return array_map( 'intval', $q->posts );
}

/**
 * IDs → WC_Product objects (skips anything that cannot be loaded).
 *
 * @param int[] $ids IDs.
 * @return WC_Product[]
 */
function sharea_products( array $ids ): array {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return array();
	}
	return array_values( array_filter( array_map( 'wc_get_product', $ids ), static fn( $p ) => $p instanceof WC_Product ) );
}

/**
 * Tidy empty state (v21 .empty).
 *
 * @param string $title Heading.
 * @param string $text  Text.
 * @param string $icon  Material icon.
 * @param string $cta   Optional button HTML.
 */
function sharea_empty_state( string $title, string $text, string $icon = 'inventory_2', string $cta = '' ): string {
	return '<div class="empty">' . sharea_ms( $icon ) . '<h2>' . sharea_protect_brand( esc_html( $title ) ) . '</h2><p>' . sharea_protect_brand( esc_html( $text ) ) . '</p>' . sharea_protect_brand( $cta ) . '</div>';
}

/**
 * Legal / info page body (v21 .prose.legal): headings with paragraphs.
 * Each section is [ heading, paragraphs[] ]; paragraphs are trusted theme HTML built with esc_* helpers.
 *
 * @param array<int,array{0:string,1:string[]}> $sections Sections.
 */
function sharea_legal_body( array $sections ): void {
	echo '<section class="wrap narrow prose legal" style="padding-bottom:48px">';
	foreach ( $sections as $section ) {
		echo '<h2>' . sharea_protect_brand( esc_html( $section[0] ) ) . '</h2>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		foreach ( (array) $section[1] as $p ) {
			echo '<p>' . sharea_protect_brand( wp_kses_post( $p ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses first, then brand-wrapped.
		}
	}
	echo '</section>';
}

/**
 * Inline link for legal paragraphs.
 *
 * @param string $url   URL.
 * @param string $label Text.
 * @param bool   $ltr   Mark as LTR (handles, numbers).
 * @param bool   $blank Open in a new tab.
 */
function sharea_a( string $url, string $label, bool $ltr = false, bool $blank = false ): string {
	return '<a href="' . esc_url( $url, array( 'http', 'https', 'tel', 'mailto' ) ) . '"' . ( $ltr ? ' dir="ltr"' : '' ) . ( $blank ? ' target="_blank" rel="noopener"' : '' ) . '>' . esc_html( $label ) . '</a>';
}

/**
 * Arabic product count label (v21 countLabel).
 *
 * @param int $n Count.
 */
function sharea_count_label( int $n ): string {
	if ( 0 === $n ) {
		return __( 'لا توجد منتجات', 'sharea-store' );
	}
	if ( 1 === $n ) {
		return __( 'منتج واحد', 'sharea-store' );
	}
	if ( 2 === $n ) {
		return __( 'منتجان', 'sharea-store' );
	}
	$num = sharea_ar_digits( (string) $n );
	if ( $n >= 100 && 0 === $n % 100 ) {
		return $num . ' ' . __( 'منتج', 'sharea-store' );
	}
	$m = $n % 100;
	if ( $m >= 3 && $m <= 10 ) {
		return $num . ' ' . __( 'منتجات', 'sharea-store' );
	}
	return $num . ' ' . __( 'منتجاً', 'sharea-store' );
}
