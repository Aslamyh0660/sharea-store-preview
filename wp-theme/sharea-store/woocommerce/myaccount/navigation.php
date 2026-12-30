<?php
/**
 * My Account navigation with the profile header card: avatar (Google photo via Nextend, Gravatar, or a gold
 * monogram), «أهلًا، name», e-mail / phone chips and member-since. Phones: horizontal pill strip;
 * desktop: sticky sidebar.
 *
 * Copied from WooCommerce templates/myaccount/navigation.php (9.3.0): hooks, menu items, classes and
 * aria-current are unchanged.
 *
 * @package sharea-store
 * @version 9.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sharea_uid = get_current_user_id();
$sharea_sum = sharea_customer_summary( $sharea_uid );
?>
<aside class="acct-side">
	<div class="acct-profile">
		<span class="acct-av" aria-hidden="true"><span class="mono"><?php echo esc_html( sharea_monogram( $sharea_sum['name'] ) ); ?></span><?php echo sharea_user_avatar_html( $sharea_uid, 128 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_avatar() markup. ?></span>
		<div class="acct-who">
			<p class="acct-hi">
				<?php
				/* translators: %s: customer display name. */
				echo esc_html( sprintf( __( 'أهلًا، %s', 'sharea-store' ), $sharea_sum['name'] ) );
				?>
			</p>
			<?php if ( '' !== $sharea_sum['since'] ) : ?>
				<p class="acct-since muted">
					<?php
					/* translators: %s: month and year. */
					echo esc_html( sprintf( __( 'عضو منذ %s', 'sharea-store' ), $sharea_sum['since'] ) );
					?>
				</p>
			<?php endif; ?>
			<div class="acct-chips">
				<?php if ( '' !== $sharea_sum['email'] ) : ?>
					<span class="acct-chip"><?php echo sharea_ms( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><bdi dir="ltr"><?php echo esc_html( $sharea_sum['email'] ); ?></bdi></span>
				<?php endif; ?>
				<?php if ( '' !== $sharea_sum['phone'] ) : ?>
					<span class="acct-chip"><?php echo sharea_ms( 'call' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><bdi dir="ltr"><?php echo esc_html( $sharea_sum['phone'] ); ?></bdi></span>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<?php do_action( 'woocommerce_before_account_navigation' ); ?>

	<nav class="woocommerce-MyAccount-navigation acct-nav" aria-label="<?php esc_attr_e( 'صفحات الحساب', 'sharea-store' ); ?>">
		<ul>
			<?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
				<li class="<?php echo wc_get_account_menu_item_classes( $endpoint ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes the classes. ?>">
					<a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>" <?php echo wc_is_current_account_menu_item( $endpoint ) ? 'aria-current="page"' : ''; ?>>
						<?php echo sharea_ms( sharea_account_icon( (string) $endpoint ), wc_is_current_account_menu_item( $endpoint ) ? 'fill' : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $label ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>

	<?php do_action( 'woocommerce_after_account_navigation' ); ?>
</aside>
