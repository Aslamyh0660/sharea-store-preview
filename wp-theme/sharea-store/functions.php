<?php
/**
 * Sharea Store theme bootstrap.
 *
 * «الشارع | SHAREA» — Arabic-first RTL WooCommerce theme ported from the approved v21 design.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

define( 'SHAREA_DIR', get_template_directory() );
define( 'SHAREA_URI', get_template_directory_uri() );

require_once SHAREA_DIR . '/inc/helpers.php';
require_once SHAREA_DIR . '/inc/setup.php';
require_once SHAREA_DIR . '/inc/customizer.php';
require_once SHAREA_DIR . '/inc/template-tags.php';
require_once SHAREA_DIR . '/inc/pages.php';
require_once SHAREA_DIR . '/inc/search.php';
require_once SHAREA_DIR . '/inc/woocommerce.php';
