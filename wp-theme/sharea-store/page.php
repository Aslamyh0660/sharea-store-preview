<?php
/**
 * Generic page. WooCommerce cart / checkout / account pages get Arabic headings and a wide layout
 * (v2: the account heading follows the current endpoint).
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

get_header();

$sharea_wc_page = '';
if ( function_exists( 'is_cart' ) && is_cart() ) {
	$sharea_wc_page = 'cart';
} elseif ( function_exists( 'is_checkout' ) && is_checkout() ) {
	$sharea_wc_page = 'checkout';
} elseif ( function_exists( 'is_account_page' ) && is_account_page() ) {
	$sharea_wc_page = 'account';
}

if ( 'cart' === $sharea_wc_page ) {
	sharea_page_head( __( 'سلة المشتريات', 'sharea-store' ) );
} elseif ( 'checkout' === $sharea_wc_page ) {
	$sharea_received = function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' );
	$sharea_pay      = function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-pay' );
	if ( $sharea_received ) {
		sharea_page_head( __( 'تم استلام طلبك', 'sharea-store' ), '', array( __( 'السلة', 'sharea-store' ) => sharea_cart_url() ) );
	} elseif ( $sharea_pay ) {
		sharea_page_head( __( 'الدفع', 'sharea-store' ), '', array( __( 'السلة', 'sharea-store' ) => sharea_cart_url() ) );
	} else {
		sharea_page_head( __( 'إتمام الطلب', 'sharea-store' ), '', array( __( 'السلة', 'sharea-store' ) => sharea_cart_url() ) );
	}
} elseif ( 'account' === $sharea_wc_page ) {
	$sharea_acc_title = sharea_account_title();
	$sharea_acc_sub   = __( 'حسابي', 'sharea-store' ) !== $sharea_acc_title && is_user_logged_in();
	sharea_page_head( $sharea_acc_title, '', $sharea_acc_sub ? array( __( 'حسابي', 'sharea-store' ) => sharea_account_url() ) : array() );
} else {
	sharea_page_head( (string) get_the_title() );
}

if ( $sharea_wc_page ) :
	?>
	<section class="wrap sharea-wc sharea-wc-<?php echo esc_attr( $sharea_wc_page ); ?><?php echo ( 'account' === $sharea_wc_page && ! is_user_logged_in() ) ? ' sharea-wc-guest' : ''; ?>" style="padding-bottom:60px">
		<?php
		while ( have_posts() ) {
			the_post();
			the_content();
		}
		?>
	</section>
	<?php
else :
	?>
	<section class="wrap narrow prose legal sharea-editor" style="padding-bottom:48px">
		<?php
		while ( have_posts() ) {
			the_post();
			the_content();
			wp_link_pages();
		}
		?>
	</section>
	<?php
endif;

get_footer();
