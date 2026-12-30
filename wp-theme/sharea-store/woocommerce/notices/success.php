<?php
/**
 * Success notices: emerald Sharea alert card with a check icon (drawn in CSS).
 *
 * Copied from WooCommerce templates/notices/success.php (8.6.0): class woocommerce-message, data attributes,
 * role="alert" and wc_kses_notice() are kept.
 *
 * @package sharea-store
 * @version 8.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! $notices ) {
	return;
}

?>
<?php foreach ( $notices as $notice ) : ?>
	<div class="woocommerce-message sharea-alert sharea-alert--success"<?php echo wc_get_notice_data_attr( $notice ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> role="alert">
		<?php echo wc_kses_notice( $notice['notice'] ); ?>
	</div>
<?php endforeach; ?>
