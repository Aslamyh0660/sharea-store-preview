<?php
/**
 * Error notices: crimson Sharea alert card with an icon (drawn in CSS).
 *
 * Copied from WooCommerce templates/notices/error.php (8.6.0): the <ul class="woocommerce-error" role="alert">
 * list, each <li> with its data-id (checkout.js uses it to focus the matching field) and wc_kses_notice() are kept.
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
<ul class="woocommerce-error sharea-alert sharea-alert--error" role="alert">
	<?php foreach ( $notices as $notice ) : ?>
		<li<?php echo wc_get_notice_data_attr( $notice ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php echo wc_kses_notice( $notice['notice'] ); ?>
		</li>
	<?php endforeach; ?>
</ul>
