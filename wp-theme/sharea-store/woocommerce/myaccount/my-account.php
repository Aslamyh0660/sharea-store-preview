<?php
/**
 * My Account layout: profile header + navigation (sidebar on desktop, pill strip on phones) and the content card.
 *
 * Copied from WooCommerce templates/myaccount/my-account.php (3.5.0): both hooks are unchanged.
 *
 * @package sharea-store
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="acct">
	<?php
	/**
	 * My Account navigation (theme: woocommerce/myaccount/navigation.php).
	 *
	 * @since 2.6.0
	 */
	do_action( 'woocommerce_account_navigation' );
	?>

	<div class="woocommerce-MyAccount-content acct-main">
		<?php
		/**
		 * My Account content.
		 *
		 * @since 2.6.0
		 */
		do_action( 'woocommerce_account_content' );
		?>
	</div>
</div>
