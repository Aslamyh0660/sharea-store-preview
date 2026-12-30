<?php
/**
 * Addresses: «عنوان الفوترة» and «عنوان الشحن» as side-by-side cards with edit buttons and tidy empty states.
 *
 * Copied from WooCommerce templates/myaccount/my-address.php (11.4.0): the address filters, the copy-address link
 * and the woocommerce_my_account_after_my_address hook are kept.
 *
 * @package sharea-store
 * @version 11.4.0
 */

defined( 'ABSPATH' ) || exit;

$customer_id = get_current_user_id();

if ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() ) {
	$get_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing'  => __( 'عنوان الفوترة', 'sharea-store' ),
			'shipping' => __( 'عنوان الشحن', 'sharea-store' ),
		),
		$customer_id
	);
} else {
	$get_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing' => __( 'عنوان الفوترة', 'sharea-store' ),
		),
		$customer_id
	);
}

$oldcol = 1;
$col    = 1;
?>

<p class="acct-lead muted">
	<?php echo apply_filters( 'woocommerce_my_account_my_address_description', esc_html__( 'تُستخدم هذه العناوين تلقائياً في صفحة إتمام الطلب.', 'sharea-store' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</p>

<div class="u-columns woocommerce-Addresses col2-set addresses acct-addrs">

<?php
$formatted_addresses = array();
foreach ( array_keys( $get_addresses ) as $name ) {
	$formatted_addresses[ $name ] = wc_get_account_formatted_address( $name );
}
$copyable_from = array(
	'billing'  => 'shipping',
	'shipping' => 'billing',
);
?>

<?php foreach ( $get_addresses as $name => $address_title ) : ?>
	<?php
		$address     = $formatted_addresses[ $name ];
		$copy_source = $copyable_from[ $name ] ?? '';
		$can_copy    = ! $address && $copy_source && ! empty( $formatted_addresses[ $copy_source ] );
		$col         = $col * -1;
		$oldcol      = $oldcol * -1;
	?>

	<div class="u-column<?php echo $col < 0 ? 1 : 2; ?> col-<?php echo $oldcol < 0 ? 1 : 2; ?> woocommerce-Address addr-card<?php echo $address ? '' : ' is-empty'; ?>">
		<header class="woocommerce-Address-title title">
			<span class="addr-ic" aria-hidden="true"><?php echo sharea_ms( 'shipping' === $name ? 'local_shipping' : 'receipt_long' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<h2><?php echo esc_html( $address_title ); ?></h2>
		</header>
		<address>
			<?php
				echo $address ? wp_kses_post( $address ) : '<span class="addr-empty">' . esc_html__( 'لم تُضف هذا العنوان بعد.', 'sharea-store' ) . '</span>';

				/**
				 * Used to output content after core address fields.
				 *
				 * @param string $name Address type.
				 * @since 8.7.0
				 */
				do_action( 'woocommerce_my_account_after_my_address', $name );
			?>
		</address>
		<div class="addr-acts">
			<a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address', $name ) ); ?>" class="edit btn btn-sm <?php echo $address ? 'btn-line' : 'btn-gold'; ?>">
				<?php echo sharea_ms( $address ? 'edit' : 'add' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php echo $address ? esc_html__( 'تعديل', 'sharea-store' ) : esc_html__( 'إضافة العنوان', 'sharea-store' ); ?>
			</a>
			<?php if ( $can_copy ) : ?>
				<span class="woocommerce-Address-copy">
					<a href="<?php echo esc_url( WC_Form_Handler::get_copy_address_url( $name ) ); ?>" class="copy no-prefetch btn btn-sm btn-line" rel="nofollow">
						<?php echo sharea_ms( 'content_copy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php
							/* translators: %s: Address title of the address being copied */
							printf( esc_html__( 'نسخ من %s', 'sharea-store' ), esc_html( $get_addresses[ $copy_source ] ) );
						?>
					</a>
				</span>
			<?php endif; ?>
		</div>
	</div>

<?php endforeach; ?>

</div>
