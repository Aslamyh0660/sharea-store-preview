<?php
/**
 * WooCommerce integration: hooks, checkout validation, structured data, cart badge.
 * Everything is guarded so the theme works (with tidy empty states) when WooCommerce is inactive.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the WooCommerce hooks once WooCommerce is loaded.
 */
function sharea_wc_hooks(): void {
	if ( ! sharea_wc() ) {
		return;
	}

	/* Styles: keep WooCommerce general CSS (blockUI, notices, select2, star rating…); our layout replaces
	   the float-based layout sheet and the small-screen sheet. */
	add_filter(
		'woocommerce_enqueue_styles',
		static function ( $styles ) {
			unset( $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'] );
			return $styles;
		}
	);

	/* Wrappers / breadcrumb / sidebar are drawn by our templates. */
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

	/* Shop loop: count + ordering are printed in the v21 sort bar; cards never add to cart. */
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
	remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
	remove_action( 'woocommerce_shop_loop_header', 'woocommerce_product_taxonomy_archive_header', 10 );
	remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
	remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );

	/* Single product: title, price, excerpt, meta and tabs are drawn in the v21 layout;
	   woocommerce_template_single_add_to_cart (variation form) stays on its hook. */
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );

	/* Cart: the theme's cart-empty.php prints the v21 empty state (inside .wc-empty-cart-message). */
	remove_action( 'woocommerce_cart_is_empty', 'wc_empty_cart_message', 10 );
}
add_action( 'after_setup_theme', 'sharea_wc_hooks', 20 );

/**
 * Related products: four cards, v21 heading.
 */
add_filter(
	'woocommerce_output_related_products_args',
	static function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);
/**
 * My Account: no «التنزيلات / دانلودها» tab — the store sells physical goods and services, not files (v2.0.1).
 *
 * @param array<string,string> $items Endpoint => label.
 * @return array<string,string>
 */
function sharea_remove_downloads_tab( $items ) {
	if ( is_array( $items ) ) {
		unset( $items['downloads'] );
	}
	return $items;
}
add_filter( 'woocommerce_account_menu_items', 'sharea_remove_downloads_tab', 30 );

add_filter( 'woocommerce_product_related_products_heading', static fn() => __( 'قد يعجبك أيضاً', 'sharea-store' ) );
add_filter( 'woocommerce_product_upsells_products_heading', static fn() => __( 'قد يعجبك أيضاً', 'sharea-store' ) );

/**
 * Sort options in Arabic (the storefront is Arabic whatever the site language).
 *
 * @param array $options Options.
 */
function sharea_catalog_orderby( $options ) {
	$ar = array(
		'menu_order' => __( 'الترتيب الافتراضي', 'sharea-store' ),
		'popularity' => __( 'الأكثر مبيعاً', 'sharea-store' ),
		'rating'     => __( 'الأعلى تقييماً', 'sharea-store' ),
		'date'       => __( 'الأحدث', 'sharea-store' ),
		'price'      => __( 'السعر: من الأقل', 'sharea-store' ),
		'price-desc' => __( 'السعر: من الأعلى', 'sharea-store' ),
		'relevance'  => __( 'الأكثر صلة', 'sharea-store' ),
	);
	foreach ( $options as $k => $v ) {
		if ( isset( $ar[ $k ] ) ) {
			$options[ $k ] = $ar[ $k ];
		}
	}
	return $options;
}
add_filter( 'woocommerce_catalog_orderby', 'sharea_catalog_orderby', 20 );

/**
 * Arabic-Indic digits in WooCommerce prices on the storefront (matches the v21 cards). Admin, REST and emails untouched.
 *
 * @param string $formatted Formatted number.
 */
function sharea_formatted_price( $formatted, $price = 0, $decimals = 0, $decimal_sep = '.', $thousand_sep = ',' ) {
	if ( ! sharea_storefront_request() || ! apply_filters( 'sharea_arabic_digits', true ) ) {
		return $formatted;
	}
	$formatted = (string) $formatted;
	$map       = array();
	if ( '' !== (string) $thousand_sep ) {
		$map[ (string) $thousand_sep ] = '٬';
	}
	if ( '' !== (string) $decimal_sep && (int) $decimals > 0 ) {
		$map[ (string) $decimal_sep ] = '٫';
	}
	if ( $map ) {
		$formatted = strtr( $formatted, $map );
	}
	return sharea_ar_digits( $formatted );
}
add_filter( 'formatted_woocommerce_price', 'sharea_formatted_price', 20, 5 );

/**
 * Front-end page request (not admin, cron, REST or an email being rendered).
 */
function sharea_storefront_request(): bool {
	return ! ( is_admin() && ! wp_doing_ajax() ) && ! wp_doing_cron() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) && ! did_action( 'woocommerce_email_header' );
}

/**
 * Toman / Rial: amount first, then the currency word (as the v21 design: «٣٥٠٬٠٠٠ تومان»).
 *
 * @param string $format Price format.
 */
function sharea_price_format( $format ) {
	if ( ! sharea_storefront_request() || ! in_array( get_woocommerce_currency(), array( 'IRT', 'IRR' ), true ) ) {
		return $format;
	}
	return '%2$s&nbsp;%1$s';
}
add_filter( 'woocommerce_price_format', 'sharea_price_format', 20 );

/**
 * Header / bottom-nav cart badge kept fresh by WooCommerce cart fragments (when a plugin loads them).
 *
 * @param array $fragments Fragments.
 */
function sharea_cart_fragment( $fragments ) {
	$n                             = sharea_cart_count();
	$fragments['span.cartCount'] = '<span class="badge cartCount"' . ( $n ? '' : ' style="display:none"' ) . '>' . esc_html( sharea_ar_digits( (string) $n ) ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'sharea_cart_fragment' );

/* ---------------------------------------------------------------------------
 * Checkout: Iranian (09xxxxxxxxx / +989…) or Iraqi (+9647…) mobile, saved as E.164, Arabic error, required phone.
 * ------------------------------------------------------------------------- */

/**
 * Phone field: required, tel, LTR, placeholder 09xxxxxxxxx.
 *
 * @param array $fields Billing fields.
 */
function sharea_billing_fields( $fields ) {
	if ( isset( $fields['billing_phone'] ) ) {
		$fields['billing_phone']['required']          = true;
		$fields['billing_phone']['type']              = 'tel';
		$fields['billing_phone']['placeholder']       = '09xxxxxxxxx / +9647xxxxxxxxx';
		$fields['billing_phone']['autocomplete']      = 'tel';
		$fields['billing_phone']['custom_attributes'] = array_merge(
			(array) ( $fields['billing_phone']['custom_attributes'] ?? array() ),
			array(
				'dir'       => 'ltr',
				'inputmode' => 'tel',
				'maxlength' => '18',
			)
		);
	}
	if ( isset( $fields['billing_postcode'] ) ) {
		$fields['billing_postcode']['custom_attributes'] = array_merge(
			(array) ( $fields['billing_postcode']['custom_attributes'] ?? array() ),
			array(
				'dir'       => 'ltr',
				'inputmode' => 'numeric',
			)
		);
	}
	return $fields;
}
add_filter( 'woocommerce_billing_fields', 'sharea_billing_fields', 20 );

/**
 * Same rules on the final checkout field set (WooCommerce applies its phone setting late).
 * A phone field hidden in WooCommerce settings stays hidden.
 *
 * @param array $fields Checkout fields.
 */
function sharea_checkout_fields( $fields ) {
	if ( isset( $fields['billing'] ) && is_array( $fields['billing'] ) ) {
		$fields['billing'] = sharea_billing_fields( $fields['billing'] );
	}
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'sharea_checkout_fields', 999 );

/**
 * WooCommerce's address-i18n script re-applies the phone "required" flag from the country locale;
 * keep it required there too (unless the phone field is hidden in WooCommerce settings).
 *
 * @param array $locale Locale (default / base).
 */
function sharea_locale_phone_required( $locale ) {
	if ( is_array( $locale ) ) {
		$locale['phone']             = is_array( $locale['phone'] ?? null ) ? $locale['phone'] : array();
		$locale['phone']['required'] = true;
	}
	return $locale;
}
add_filter( 'woocommerce_get_country_locale_default', 'sharea_locale_phone_required', 20 );
add_filter( 'woocommerce_get_country_locale_base', 'sharea_locale_phone_required', 20 );

/**
 * Country-specific locales must not make the phone optional again.
 *
 * @param array $locales Locales by country.
 */
function sharea_country_locales_phone( $locales ) {
	if ( is_array( $locales ) ) {
		foreach ( $locales as $cc => $fields ) {
			if ( is_array( $fields ) && isset( $fields['phone'] ) && is_array( $fields['phone'] ) ) {
				$locales[ $cc ]['phone']['required'] = true;
			}
		}
	}
	return $locales;
}
add_filter( 'woocommerce_get_country_locale', 'sharea_country_locales_phone', 20 );

/**
 * Store the phone normalised in E.164 (v2.0.1), exactly like registration / account settings, so every customer
 * billing_phone (order + user meta) has one format for SMS login: Iran +989xxxxxxxxx, Iraq +9647xxxxxxxxx.
 * Accepted input: 09… / 9… / +98… / 0098… / +964… / 00964…, with Persian / Arabic digits, spaces and dashes.
 * Anything that is not a valid Iranian / Iraqi mobile is returned unchanged (sharea_validate_phone() rejects it).
 *
 * @param string $value Posted value.
 */
function sharea_process_phone( $value ) {
	$parsed = sharea_parse_phone( (string) $value );
	return $parsed ? $parsed['e164'] : $value;
}
add_filter( 'woocommerce_process_checkout_field_billing_phone', 'sharea_process_phone' );

/**
 * Validate the billing phone after WooCommerce's own validation: Iranian 09xxxxxxxxx / +989xxxxxxxxx or
 * Iraqi +9647xxxxxxxxx (so a number saved in the account in E.164 is accepted).
 *
 * @param array    $data   Posted data.
 * @param WP_Error $errors Errors.
 */
function sharea_validate_phone( $data, $errors ): void {
	if ( ! is_array( $data ) || ! array_key_exists( 'billing_phone', $data ) ) {
		return;
	}
	$raw = (string) $data['billing_phone'];
	if ( '' === trim( $raw ) ) {
		return; // WooCommerce already reports a missing required phone.
	}
	if ( ! sharea_parse_phone( $raw ) ) {
		$errors->add(
			'billing_phone_validation',
			__( 'رقم الجوال غير صحيح. أدخل رقماً إيرانياً (مثال: 09123456789 أو +989123456789) أو رقماً عراقياً بالرمز الدولي (مثال: +9647712345678).', 'sharea-store' ),
			array( 'id' => 'billing_phone' )
		);
	}
}
add_action( 'woocommerce_after_checkout_validation', 'sharea_validate_phone', 10, 2 );

/* ---------------------------------------------------------------------------
 * Structured data (WooCommerce's own Product JSON-LD, filtered — no duplicate schema).
 * ------------------------------------------------------------------------- */

/**
 * Toman is not an ISO 4217 code: publish IRR (× 10) like the v21 preview did.
 *
 * @param array $offer Offer / AggregateOffer.
 */
function sharea_offer_currency( array $offer ): array {
	if ( 'IRT' !== ( $offer['priceCurrency'] ?? get_woocommerce_currency() ) ) {
		return $offer;
	}
	foreach ( array( 'price', 'lowPrice', 'highPrice' ) as $k ) {
		if ( isset( $offer[ $k ] ) && is_numeric( $offer[ $k ] ) ) {
			$offer[ $k ] = wc_format_decimal( (float) $offer[ $k ] * 10, 0 );
		}
	}
	if ( ! empty( $offer['priceSpecification'] ) && is_array( $offer['priceSpecification'] ) ) {
		foreach ( $offer['priceSpecification'] as $i => $spec ) {
			if ( is_array( $spec ) ) {
				if ( isset( $spec['price'] ) && is_numeric( $spec['price'] ) ) {
					$offer['priceSpecification'][ $i ]['price'] = wc_format_decimal( (float) $spec['price'] * 10, 0 );
				}
				if ( isset( $spec['priceCurrency'] ) ) {
					$offer['priceSpecification'][ $i ]['priceCurrency'] = 'IRR';
				}
			}
		}
	}
	$offer['priceCurrency'] = 'IRR';
	return $offer;
}

/**
 * Variable products: one Offer per variation, each with its own sku and a URL that pre-selects it
 * (permalink + attribute query). Simple products: offer url = permalink. Product sku is the parent SKU.
 *
 * @param array      $markup  Product markup.
 * @param WC_Product $product Product.
 */
function sharea_structured_data_product( $markup, $product ) {
	if ( ! is_array( $markup ) || ! $product instanceof WC_Product ) {
		return $markup;
	}
	if ( empty( $markup['sku'] ) ) {
		$markup['sku'] = $product->get_sku() ? $product->get_sku() : (string) $product->get_id();
	}
	$offers = isset( $markup['offers'] ) && is_array( $markup['offers'] ) ? $markup['offers'] : array();
	$first  = $offers[0] ?? array();

	if ( $product->is_type( 'variable' ) && 'AggregateOffer' === ( $first['@type'] ?? '' ) ) {
		$list = array();
		foreach ( $product->get_children() as $vid ) {
			$v = wc_get_product( $vid );
			if ( ! $v instanceof WC_Product_Variation || ! $v->variation_is_visible() || '' === $v->get_price() ) {
				continue;
			}
			$attrs = array();
			foreach ( $v->get_variation_attributes( false ) as $tax => $value ) {
				if ( '' === $value ) {
					continue;
				}
				$term    = taxonomy_exists( $tax ) ? get_term_by( 'slug', $value, $tax ) : false;
				$attrs[] = $term ? $term->name : $value;
			}
			$list[] = array(
				'@type'           => 'Offer',
				'sku'             => $v->get_sku() ? $v->get_sku() : (string) $v->get_id(),
				'name'            => $attrs ? implode( ' · ', $attrs ) : $v->get_name(),
				'price'           => wc_format_decimal( wc_get_price_to_display( $v ), wc_get_price_decimals() ),
				'priceCurrency'   => get_woocommerce_currency(),
				'priceValidUntil' => $first['priceValidUntil'] ?? gmdate( 'Y-12-31', time() + YEAR_IN_SECONDS ),
				'availability'    => 'https://schema.org/' . ( $v->is_in_stock() ? ( $v->is_on_backorder() ? 'BackOrder' : 'InStock' ) : 'OutOfStock' ),
				'url'             => $v->get_permalink(),
				'seller'          => $first['seller'] ?? array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ), 'url' => home_url() ),
			);
		}
		if ( $list ) {
			$offers = $list;
		}
	} else {
		foreach ( $offers as $i => $offer ) {
			if ( is_array( $offer ) && empty( $offer['url'] ) ) {
				$offers[ $i ]['url'] = $product->get_permalink();
			}
		}
	}

	if ( $offers ) {
		$markup['offers'] = array_map( 'sharea_offer_currency', $offers );
	}
	return $markup;
}
add_filter( 'woocommerce_structured_data_product', 'sharea_structured_data_product', 20, 2 );

/* ---------------------------------------------------------------------------
 * Product admin: optional card subtitle («زیرعنوان کارت»).
 * ------------------------------------------------------------------------- */

/**
 * Field in Product data → General.
 */
function sharea_subtitle_field(): void {
	if ( ! function_exists( 'woocommerce_wp_text_input' ) ) {
		return;
	}
	woocommerce_wp_text_input(
		array(
			'id'          => '_sharea_subtitle',
			'label'       => __( 'زیرعنوان کارت (عربی)', 'sharea-store' ),
			'placeholder' => '٥٠٠ غرام · علبة معدنية',
			'desc_tip'    => true,
			'description' => __( 'یک خط کوتاه زیر نام محصول در کارت‌ها. اگر خالی بماند، مقادیر اولین ویژگی متغیر نشان داده می‌شود.', 'sharea-store' ),
		)
	);
}
add_action( 'woocommerce_product_options_general_product_data', 'sharea_subtitle_field' );

/**
 * Save the subtitle.
 *
 * @param WC_Product $product Product.
 */
function sharea_save_subtitle( $product ): void {
	if ( isset( $_POST['_sharea_subtitle'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce verifies the product save nonce.
		$product->update_meta_data( '_sharea_subtitle', sanitize_text_field( wp_unslash( $_POST['_sharea_subtitle'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	}
}
add_action( 'woocommerce_admin_process_product_object', 'sharea_save_subtitle' );

/**
 * «الكمية» label above the quantity stepper on the product page.
 */
function sharea_qty_label(): void {
	if ( is_product() ) {
		echo '<div class="opt-label qty-label">' . esc_html__( 'الكمية', 'sharea-store' ) . '</div>';
	}
}
add_action( 'woocommerce_before_add_to_cart_quantity', 'sharea_qty_label' );

/**
 * Variation dropdown placeholder in Arabic (the select is hidden behind chips, but stays the source of truth).
 *
 * @param array $args Args.
 */
function sharea_dropdown_args( $args ) {
	$args['show_option_none'] = __( 'اختر', 'sharea-store' );
	return $args;
}
add_filter( 'woocommerce_dropdown_variation_attribute_options_args', 'sharea_dropdown_args' );

/**
 * Category image for the home page frames: term thumbnail → first product image → bundled placeholder.
 *
 * @param WP_Term $term Category.
 * @param int     $i    Position.
 */
function sharea_category_image( WP_Term $term, int $i ): string {
	$thumb = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	if ( $thumb ) {
		$src = wp_get_attachment_image_url( $thumb, 'woocommerce_thumbnail' );
		if ( $src ) {
			return $src;
		}
	}
	$ids = sharea_product_ids(
		array(
			'posts_per_page' => 1,
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'term_id',
					'terms'    => $term->term_id,
				),
			),
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => '_thumbnail_id',
					'compare' => 'EXISTS',
				),
			),
		)
	);
	if ( $ids ) {
		$src = get_the_post_thumbnail_url( $ids[0], 'woocommerce_thumbnail' );
		if ( $src ) {
			return $src;
		}
	}
	$map  = array(
		'food'     => 'p_dates',
		'مأكول'    => 'p_dates',
		'souvenir' => 'p_crafts',
		'تذكار'    => 'p_crafts',
		'cloth'    => 'p_abaya',
		'ملابس'    => 'p_abaya',
	);
	$hay  = urldecode( $term->slug ) . ' ' . $term->name;
	$file = '';
	foreach ( $map as $needle => $img ) {
		if ( str_contains( $hay, $needle ) ) {
			$file = $img;
			break;
		}
	}
	if ( '' === $file ) {
		$file = array( 'p_dates', 'p_crafts', 'p_abaya' )[ $i % 3 ];
	}
	return sharea_asset( 'images/placeholders/' . $file . '.webp' );
}

/**
 * The locale rule above makes "phone" required for every address type; the optional shipping phone
 * («عنوان الشحن» in My Account) must stay optional so saving a shipping address never fails on it.
 *
 * @param array $fields Shipping fields.
 */
function sharea_shipping_phone_optional( $fields ) {
	if ( is_array( $fields ) && isset( $fields['shipping_phone'] ) ) {
		$fields['shipping_phone']['required'] = false;
	}
	return $fields;
}
add_filter( 'woocommerce_shipping_fields', 'sharea_shipping_phone_optional', 999 );
