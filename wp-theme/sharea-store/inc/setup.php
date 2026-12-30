<?php
/**
 * Theme setup: supports, menus, assets, <html> attributes, body classes.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme supports and menu locations.
 */
function sharea_setup(): void {
	load_theme_textdomain( 'sharea-store', SHAREA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-logo', array( 'height' => 512, 'width' => 512, 'flex-height' => true, 'flex-width' => true ) );

	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 900,
			'product_grid'          => array(
				'default_rows'    => 6,
				'min_rows'        => 1,
				'default_columns' => 4,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => __( 'القائمة الرئيسية (الهيدر)', 'sharea-store' ),
			'footer'  => __( 'روابط الفوتر (الصفحات القانونية)', 'sharea-store' ),
		)
	);
}
add_action( 'after_setup_theme', 'sharea_setup' );

/**
 * Content width for embeds.
 */
function sharea_content_width(): void {
	$GLOBALS['content_width'] = 720;
}
add_action( 'after_setup_theme', 'sharea_content_width', 0 );

/**
 * Styles and scripts. Everything is versioned with the theme version (cache busting).
 */
function sharea_assets(): void {
	$ver = (string) wp_get_theme( get_template() )->get( 'Version' );

	wp_enqueue_style( 'sharea-fonts', sharea_asset( 'css/fonts.css' ), array(), $ver );
	wp_enqueue_style( 'sharea-design', sharea_asset( 'css/sharea.css' ), array( 'sharea-fonts' ), $ver );
	$deps = array( 'sharea-design' );
	if ( sharea_wc() ) {
		if ( wp_style_is( 'woocommerce-general', 'registered' ) ) {
			$deps[] = 'woocommerce-general';
		}
		wp_enqueue_style( 'sharea-woocommerce', sharea_asset( 'css/woocommerce.css' ), $deps, $ver );
	}
	wp_enqueue_style( 'sharea-style', get_stylesheet_uri(), array( 'sharea-design' ), $ver );

	wp_enqueue_script( 'sharea-app', sharea_asset( 'js/sharea.js' ), array(), $ver, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script(
		'sharea-app',
		'SHAREA_CFG',
		array(
			'homeUrl' => home_url( '/' ),
			'shopUrl' => sharea_shop_url(),
			'i18n'    => array(
				'changed'     => __( 'تم تغيير', 'sharea-store' ),
				'and'         => __( 'و', 'sharea-store' ),
				'to'          => __( 'إلى', 'sharea-store' ),
				'outNote'     => __( 'الخيارات ذات الإطار المنقّط غير متوفرة حالياً.', 'sharea-store' ),
				'outTitle'    => __( 'غير متوفر حالياً', 'sharea-store' ),
				'altTitle'    => __( 'غير متوفر مع الاختيار الحالي — اضغط للتبديل', 'sharea-store' ),
				'unavailable' => __( 'غير متوفر حالياً', 'sharea-store' ),
				'decrease'    => __( 'إنقاص', 'sharea-store' ),
				'increase'    => __( 'زيادة', 'sharea-store' ),
				'pause'       => __( 'إيقاف العرض التلقائي', 'sharea-store' ),
				'play'        => __( 'تشغيل العرض التلقائي', 'sharea-store' ),
				'from'        => __( 'من', 'sharea-store' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'sharea_assets', 20 );

/**
 * Early <head> output: js class (reveal animations only when JS runs), font + hero preloads, favicon fallback.
 */
function sharea_head_early(): void {
	$sharea_tc = (string) apply_filters( 'sharea_theme_color', '#0B1B30' ); // single theme-color tag; return '' to let a plugin print it instead.
	if ( '' !== $sharea_tc ) {
		printf( "<meta name=\"theme-color\" content=\"%s\">\n", esc_attr( $sharea_tc ) );
	}
	wp_print_inline_script_tag( "document.documentElement.classList.add('js');setTimeout(function(){if(!window.SHAREA_OK)document.documentElement.classList.remove('js')},2000);" );
	echo "<noscript><style>.rv{opacity:1;transform:none}</style></noscript>\n";
	printf( "<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n", esc_url( sharea_asset( 'fonts/NotoKufiArabic-VF-arabic.woff2' ) ) );
	printf( "<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n", esc_url( sharea_asset( 'fonts/ms-rounded.woff2?v=' . SHAREA_VERSION ) ) );
	if ( is_front_page() ) {
		printf( "<link rel=\"preload\" as=\"image\" href=\"%s\" fetchpriority=\"high\">\n", esc_url( sharea_asset( 'images/hero-gifts.webp' ) ) );
	}
	if ( ! has_site_icon() ) {
		printf( "<link rel=\"icon\" href=\"%s\" type=\"image/png\">\n", esc_url( sharea_asset( 'images/favicon.png' ) ) );
		printf( "<link rel=\"apple-touch-icon\" href=\"%s\">\n", esc_url( sharea_asset( 'images/logo-512.png' ) ) );
	}
}
add_action( 'wp_head', 'sharea_head_early', 1 );

/**
 * The storefront is RTL in both languages: lang="ar" for Arabic (default), lang="fa" when TranslatePress serves
 * the Persian version (fonts.css then switches to Vazirmatn / Estedad). Only the <html> attributes on the front
 * end are changed; the site locale is not forced.
 *
 * @param string $output Attributes.
 */
function sharea_language_attributes( string $output ): string {
	if ( is_admin() ) {
		return $output;
	}
	return 'dir="rtl" lang="' . ( sharea_is_persian() ? 'fa' : 'ar' ) . '"';
}
add_filter( 'language_attributes', 'sharea_language_attributes', 20 );

/**
 * Which v21 "page" the current request is (drives nav state and a few CSS hooks).
 */
function sharea_current_page(): string {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		return 'product';
	}
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return 'cart';
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() ) {
		return 'checkout';
	}
	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		return 'account';
	}
	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() || ( is_search() && 'product' === get_query_var( 'post_type' ) ) ) ) {
		return 'shop';
	}
	if ( is_page( 'services' ) ) {
		return 'services';
	}
	if ( is_page( 'support' ) ) {
		return 'support';
	}
	if ( is_page( array( 'rules', 'privacy', 'returns', 'shipping', 'contact', 'guide' ) ) ) {
		return 'legal';
	}
	if ( is_404() ) {
		return '404';
	}
	return 'page';
}

/**
 * Body classes used by the v21 CSS: home / sub / pdp.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function sharea_body_class( array $classes ): array {
	$page = sharea_current_page();
	if ( 'home' !== $page ) {
		$classes[] = 'sub';
		$classes   = array_values( array_diff( $classes, array( 'home' ) ) );
	} elseif ( ! in_array( 'home', $classes, true ) ) {
		$classes[] = 'home';
	}
	if ( 'product' === $page ) {
		$classes[] = 'pdp';
	}
	$classes[] = 'sharea-page-' . $page;
	return $classes;
}
add_filter( 'body_class', 'sharea_body_class' );

/**
 * Excerpt length for the blog fallback.
 */
add_filter( 'excerpt_length', static fn() => 30 );

/**
 * Meta description from the site tagline (front page only, and only when no SEO plugin prints its own).
 */
function sharea_meta_description(): void {
	if ( ! is_front_page() || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) ) {
		return;
	}
	$tagline = sharea_tagline();
	if ( '' !== $tagline ) {
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $tagline ) );
	}
}
add_action( 'wp_head', 'sharea_meta_description', 2 );

/* ---------------------------------------------------------------------------
 * wp-login.php: light Sharea branding (logo, navy / gold). Only CSS + the logo link/text are changed:
 * forms, redirects (Google OAuth via Nextend), password reset and interim login are untouched.
 * ------------------------------------------------------------------------- */

/**
 * Login screen styles.
 */
function sharea_login_styles(): void {
	$logo = sharea_logo_url();
	$css  = 'body.login{background:#091423;color:#F5EEDC}'
		. 'body.login #login h1 a,body.login .wp-login-logo a{background-image:url(' . esc_url( $logo ) . ');background-size:84px 84px;width:84px;height:84px;border-radius:50%;box-shadow:0 0 0 3px rgba(201,162,75,.55)}'
		. 'body.login form{background:#111c2b;border:1px solid #39475e;border-radius:24px;box-shadow:0 18px 50px rgba(0,0,0,.35);color:#F5EEDC}'
		. 'body.login label{color:#b8c7e2}'
		. 'body.login form .input,body.login input[type=text],body.login input[type=password],body.login input[type=email]{background:#16202f;border:1px solid #39475e;color:#F5EEDC;border-radius:14px;min-height:44px}'
		. 'body.login form .input:focus{border-color:#C9A24B;box-shadow:0 0 0 1px #C9A24B}'
		. 'body.login .button-primary{background:#C9A24B;border-color:#C9A24B;color:#1d1400;border-radius:22px;min-height:40px;padding:0 18px;font-weight:600;text-shadow:none;box-shadow:none}'
		. 'body.login .button-primary:hover,body.login .button-primary:focus{background:#E3C36F;border-color:#E3C36F;color:#1d1400}'
		. 'body.login .button.wp-hide-pw .dashicons{color:#E3C36F}'
		. 'body.login #nav a,body.login #backtoblog a,body.login .privacy-policy-page-link a{color:#E3C36F}'
		. 'body.login #nav a:hover,body.login #backtoblog a:hover{color:#F5EEDC}'
		. 'body.login .message,body.login .notice,body.login .success,body.login #login_error{background:#16202f;color:#F5EEDC;border-inline-start:4px solid #C9A24B;border-radius:14px;box-shadow:none}'
		. 'body.login #login_error{border-inline-start-color:#ffb4ab}'
		. 'body.login .language-switcher label .dashicons{color:#b8c7e2}'
		. 'body.login .language-switcher select{background:#16202f;color:#F5EEDC;border-color:#39475e}';
	wp_register_style( 'sharea-login', false, array(), SHAREA_VERSION );
	wp_enqueue_style( 'sharea-login' );
	wp_add_inline_style( 'sharea-login', $css );
}
add_action( 'login_enqueue_scripts', 'sharea_login_styles' );

/**
 * Logo on wp-login.php links to the store, titled with the site name.
 */
add_filter( 'login_headerurl', static fn() => home_url( '/' ) );
add_filter( 'login_headertext', static fn() => get_bloginfo( 'name', 'display' ) );

/**
 * v2.0.3: keep exactly one <meta name="theme-color"> in <head>, even when a plugin or a header snippet prints its own.
 * Buffers wp_head output only and drops every theme-color tag after the first one.
 */
function sharea_theme_color_buffer_start(): void {
	ob_start();
}
function sharea_theme_color_buffer_end(): void {
	$html = (string) ob_get_clean();
	$seen = false;
	$html = (string) preg_replace_callback(
		'/<meta\b[^>]*name=["\']theme-color["\'][^>]*>\s*/i',
		static function ( array $m ) use ( &$seen ): string {
			if ( $seen ) {
				return '';
			}
			$seen = true;
			return $m[0];
		},
		$html
	);
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- already-rendered head markup.
}
add_action( 'wp_head', 'sharea_theme_color_buffer_start', -PHP_INT_MAX );
add_action( 'wp_head', 'sharea_theme_color_buffer_end', PHP_INT_MAX );
