<?php
/**
 * Account settings: «البيانات الشخصية» card (first / last / display name, e-mail and an optional mobile number
 * with an Iraq / Iran code selector, saved to the billing phone in E.164) and «كلمة المرور» card (optional — Google sign-in users can leave it empty).
 *
 * Copied from WooCommerce templates/myaccount/form-edit-account.php (11.0.0): field names, hooks and the
 * save-account-details nonce are unchanged. The phone is validated / saved in inc/account.php through
 * woocommerce_save_account_details_errors / woocommerce_save_account_details (after WooCommerce checks the nonce).
 *
 * @package sharea-store
 * @version 11.0.0
 */

defined( 'ABSPATH' ) || exit;

$sharea_posted = sharea_posted_phone( 'account_billing_phone' ); // Re-fills the field after a failed save.
$sharea_phone  = $sharea_posted ? $sharea_posted['raw'] : ( sharea_wc() ? (string) ( new WC_Customer( $user->ID ) )->get_billing_phone() : '' );
$sharea_cc     = $sharea_posted ? $sharea_posted['cc'] : '';

/**
 * Hook - woocommerce_before_edit_account_form.
 *
 * @since 2.6.0
 */
do_action( 'woocommerce_before_edit_account_form' );
?>

<form class="woocommerce-EditAccountForm edit-account acct-form" action="" method="post" <?php do_action( 'woocommerce_edit_account_form_tag' ); ?> >

	<?php do_action( 'woocommerce_edit_account_form_start' ); ?>

	<section class="acct-card">
		<div class="acct-card-h"><h2><?php echo sharea_ms( 'person' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'البيانات الشخصية', 'sharea-store' ); ?></h2></div>

		<div class="acct-grid">
			<p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-first">
				<label for="account_first_name"><?php esc_html_e( 'الاسم', 'sharea-store' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_first_name" id="account_first_name" autocomplete="given-name" value="<?php echo esc_attr( $user->first_name ); ?>" aria-required="true" />
			</p>
			<p class="woocommerce-form-row woocommerce-form-row--last form-row form-row-last">
				<label for="account_last_name"><?php esc_html_e( 'اسم العائلة', 'sharea-store' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_last_name" id="account_last_name" autocomplete="family-name" value="<?php echo esc_attr( $user->last_name ); ?>" aria-required="true" />
			</p>
			<div class="clear"></div>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="account_display_name"><?php esc_html_e( 'الاسم الظاهر', 'sharea-store' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_display_name" id="account_display_name" aria-describedby="account_display_name_description" value="<?php echo esc_attr( $user->display_name ); ?>" aria-required="true" />
				<span id="account_display_name_description" class="field-hint"><?php echo wc_reviews_enabled() ? esc_html__( 'هكذا سيظهر اسمك في حسابك وفي التقييمات.', 'sharea-store' ) : esc_html__( 'هكذا سيظهر اسمك في حسابك.', 'sharea-store' ); ?></span>
			</p>
			<div class="clear"></div>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="account_email"><?php esc_html_e( 'البريد الإلكتروني', 'sharea-store' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="email" class="woocommerce-Input woocommerce-Input--email input-text" name="account_email" id="account_email" autocomplete="email" dir="ltr" value="<?php echo esc_attr( $user->user_email ); ?>" aria-required="true" />
			</p>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="account_billing_phone"><?php esc_html_e( 'رقم الجوال', 'sharea-store' ); ?>&nbsp;<span class="optional"><?php esc_html_e( '(اختياري)', 'sharea-store' ); ?></span></label>
				<?php
				echo sharea_phone_field_html( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in sharea_phone_field_html().
					array(
						'name'        => 'account_billing_phone',
						'id'          => 'account_billing_phone',
						'value'       => $sharea_phone,
						'cc'          => $sharea_cc,
						'describedby' => 'account_billing_phone_description',
					)
				);
				?>
				<span id="account_billing_phone_description" class="field-hint"><?php esc_html_e( 'اختر رمز الدولة (العراق +964 أو إيران +98) واكتب الرقم بدون الصفر في البداية. يُستخدم للتواصل بشأن طلباتك ويُملأ تلقائياً عند إتمام الطلب.', 'sharea-store' ); ?></span>
			</p>

			<?php
				/**
				 * Hook where additional fields should be rendered.
				 *
				 * @since 8.7.0
				 */
				do_action( 'woocommerce_edit_account_form_fields' );
			?>
		</div>
	</section>

	<section class="acct-card">
		<fieldset>
			<legend><?php echo sharea_ms( 'lock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'تغيير كلمة المرور', 'sharea-store' ); ?></legend>
			<p class="field-hint pw-note"><?php esc_html_e( 'اختياري: اترك الحقول فارغة إن لم ترد التغيير. إذا كنت تدخل بحساب Google يمكنك تركها فارغة، أو تعيين كلمة مرور في أي وقت.', 'sharea-store' ); ?></p>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="password_current"><?php esc_html_e( 'كلمة المرور الحالية', 'sharea-store' ); ?></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_current" id="password_current" autocomplete="current-password" />
			</p>
			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="password_1"><?php esc_html_e( 'كلمة المرور الجديدة', 'sharea-store' ); ?></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_1" id="password_1" autocomplete="new-password" />
			</p>
			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="password_2"><?php esc_html_e( 'تأكيد كلمة المرور الجديدة', 'sharea-store' ); ?></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_2" id="password_2" autocomplete="new-password" />
			</p>
		</fieldset>
		<div class="clear"></div>
	</section>

	<?php
		/**
		 * My Account edit account form.
		 *
		 * @since 2.6.0
		 */
		do_action( 'woocommerce_edit_account_form' );
	?>

	<p class="acct-save">
		<?php wp_nonce_field( 'save_account_details', 'save-account-details-nonce' ); ?>
		<button type="submit" class="woocommerce-Button button alt<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" name="save_account_details" value="<?php esc_attr_e( 'Save changes', 'woocommerce' ); ?>"><?php echo sharea_ms( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'حفظ التغييرات', 'sharea-store' ); ?></button>
		<input type="hidden" name="action" value="save_account_details" />
	</p>

	<?php do_action( 'woocommerce_edit_account_form_end' ); ?>
</form>

<?php do_action( 'woocommerce_after_edit_account_form' ); ?>
