<?php
/**
 * Info notices: navy Sharea alert card with a gold info icon (drawn in CSS).
 *
 * Copied from WooCommerce templates/notices/notice.php (10.4.0): class woocommerce-info, data attributes,
 * role="status" and wc_kses_notice() are kept.
 *
 * @package sharea-store
 * @version 10.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $notices ) {
	return;
}

?>
<?php foreach ( $notices as $notice ) : ?>
	<div class="woocommerce-info sharea-alert sharea-alert--info"<?php echo wc_get_notice_data_attr( $notice ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> role="status">
		<?php echo wc_kses_notice( $notice['notice'] ); ?>
	</div>
<?php endforeach; ?>
