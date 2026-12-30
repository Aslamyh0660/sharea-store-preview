<?php
/**
 * Login / register (logged out): one centred navy & gold card with a «تسجيل الدخول | إنشاء حساب» switch,
 * WooCommerce's show-password toggle, remember me, lost-password link and — when Nextend Social Login is
 * active — the Google button inside the card under an «أو» divider, followed by the «الدخول برقم الجوال» slot
 * (hook sharea_myaccount_phone_login; disabled «قريبًا» state until an SMS gateway exists). The register form
 * gets an optional Iran / Iraq phone field through woocommerce_register_form (inc/account.php).
 *
 * Copied from WooCommerce templates/myaccount/form-login.php (9.9.0): both forms, every hook, field name and
 * nonce are unchanged. Without JavaScript both forms are shown one under the other.
 *
 * @package sharea-store
 * @version 9.9.0
 */

defined( 'ABSPATH' ) || exit;

$sharea_can_register = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
$sharea_start_tab    = ( $sharea_can_register && isset( $_POST['register'] ) ) ? 'register' : 'login'; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- only picks the visible tab after a failed registration.
$sharea_button_class = wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '';

do_action( 'woocommerce_before_customer_login_form' ); ?>

<div class="auth-wrap" id="customer_login">
<div class="auth-card<?php echo $sharea_can_register ? ' has-tabs' : ''; ?>" data-start="<?php echo esc_attr( $sharea_start_tab ); ?>">

	<div class="auth-brand">
		<span class="auth-logo"><img src="<?php echo esc_url( sharea_logo_url() ); ?>" alt="" width="56" height="56"></span>
		<p class="auth-kicker"><?php echo sharea_brand( 'SHAREA', 'auth-lat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> · <?php echo sharea_brand(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
		<p class="auth-sub muted"><?php esc_html_e( 'سجّل دخولك لمتابعة طلباتك وحفظ عناوينك لشراء أسرع.', 'sharea-store' ); ?></p>
	</div>

	<?php if ( $sharea_can_register ) : ?>
		<div class="auth-seg" role="tablist" aria-label="<?php esc_attr_e( 'الدخول أو إنشاء حساب', 'sharea-store' ); ?>">
			<a href="#sharea-pane-login" role="tab" id="sharea-tab-login" aria-controls="sharea-pane-login" aria-selected="<?php echo 'login' === $sharea_start_tab ? 'true' : 'false'; ?>" class="<?php echo 'login' === $sharea_start_tab ? 'on' : ''; ?>" data-tab="login"><?php esc_html_e( 'تسجيل الدخول', 'sharea-store' ); ?></a>
			<a href="#sharea-pane-register" role="tab" id="sharea-tab-register" aria-controls="sharea-pane-register" aria-selected="<?php echo 'register' === $sharea_start_tab ? 'true' : 'false'; ?>" class="<?php echo 'register' === $sharea_start_tab ? 'on' : ''; ?>" data-tab="register"><?php esc_html_e( 'إنشاء حساب جديد', 'sharea-store' ); ?></a>
			<span class="seg-ind" aria-hidden="true"></span>
		</div>
	<?php endif; ?>

	<div class="auth-pane u-column1 col-1<?php echo 'login' === $sharea_start_tab ? ' is-on' : ''; ?>" id="sharea-pane-login" data-pane="login"<?php echo $sharea_can_register ? ' role="tabpanel" aria-labelledby="sharea-tab-login"' : ''; ?>>

		<h2 class="auth-h"><?php esc_html_e( 'تسجيل الدخول', 'sharea-store' ); ?></h2>
		<p class="auth-help muted"><?php esc_html_e( 'لديك حساب؟ أدخل بريدك الإلكتروني وكلمة المرور', 'sharea-store' ); ?></p>

		<form class="woocommerce-form woocommerce-form-login login" method="post" novalidate>

			<?php do_action( 'woocommerce_login_form_start' ); ?>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="username"><?php esc_html_e( 'البريد الإلكتروني أو اسم المستخدم', 'sharea-store' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
				<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="username" autocomplete="username" dir="auto" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine ?>
			</p>
			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="password"><?php esc_html_e( 'كلمة المرور', 'sharea-store' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
				<input class="woocommerce-Input woocommerce-Input--text input-text" type="password" name="password" id="password" autocomplete="current-password" required aria-required="true" />
			</p>

			<?php do_action( 'woocommerce_login_form' ); ?>

			<div class="auth-row">
				<label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
					<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" /> <span><?php esc_html_e( 'تذكّرني', 'sharea-store' ); ?></span>
				</label>
				<p class="woocommerce-LostPassword lost_password">
					<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'نسيت كلمة المرور؟', 'sharea-store' ); ?></a>
				</p>
			</div>

			<p class="form-row auth-submit">
				<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
				<button type="submit" class="woocommerce-button button alt woocommerce-form-login__submit<?php echo esc_attr( $sharea_button_class ); ?>" name="login" value="<?php esc_attr_e( 'Log in', 'woocommerce' ); ?>"><?php echo sharea_ms( 'login' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'دخول', 'sharea-store' ); ?></button>
			</p>

			<?php do_action( 'woocommerce_login_form_end' ); ?>

		</form>

	</div>

	<?php if ( $sharea_can_register ) : ?>

	<div class="auth-pane u-column2 col-2<?php echo 'register' === $sharea_start_tab ? ' is-on' : ''; ?>" id="sharea-pane-register" data-pane="register" role="tabpanel" aria-labelledby="sharea-tab-register">

		<h2 class="auth-h"><?php esc_html_e( 'إنشاء حساب جديد', 'sharea-store' ); ?></h2>
		<p class="auth-help muted"><?php echo sharea_protect_brand( esc_html__( 'جديد في الشارع؟ أنشئ حسابك بالبريد الإلكتروني، ورقم الجوال اختياري.', 'sharea-store' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>

		<form method="post" class="woocommerce-form woocommerce-form-register register" <?php do_action( 'woocommerce_register_form_tag' ); ?> >

			<?php do_action( 'woocommerce_register_form_start' ); ?>

			<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>

				<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
					<label for="reg_username"><?php esc_html_e( 'اسم المستخدم', 'sharea-store' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
					<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="reg_username" autocomplete="username" dir="auto" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine ?>
				</p>

			<?php endif; ?>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="reg_email"><?php esc_html_e( 'البريد الإلكتروني', 'sharea-store' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
				<input type="email" class="woocommerce-Input woocommerce-Input--text input-text" name="email" id="reg_email" autocomplete="email" dir="ltr" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>" required aria-required="true" /><?php // @codingStandardsIgnoreLine ?>
			</p>

			<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>

				<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
					<label for="reg_password"><?php esc_html_e( 'كلمة المرور', 'sharea-store' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
					<input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password" id="reg_password" autocomplete="new-password" required aria-required="true" />
				</p>

			<?php else : ?>

				<p class="auth-note muted"><?php echo sharea_ms( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'سنرسل إلى بريدك رابطاً لتعيين كلمة المرور.', 'sharea-store' ); ?></p>

			<?php endif; ?>

			<?php do_action( 'woocommerce_register_form' ); ?>

			<p class="woocommerce-form-row form-row auth-submit">
				<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
				<button type="submit" class="woocommerce-Button woocommerce-button button alt<?php echo esc_attr( $sharea_button_class ); ?> woocommerce-form-register__submit" name="register" value="<?php esc_attr_e( 'Register', 'woocommerce' ); ?>"><?php echo sharea_ms( 'person_add' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'إنشاء الحساب', 'sharea-store' ); ?></button>
			</p>

			<?php do_action( 'woocommerce_register_form_end' ); ?>

		</form>

	</div>

	<?php endif; ?>

	<?php
	/*
	 * «أو» divider + Google (Nextend Social Login, when active) + the phone login slot
	 * (do_action( 'sharea_myaccount_phone_login' ), see inc/account.php).
	 */
	echo sharea_alt_login_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Nextend's markup + theme markup escaped in inc/account.php.
	?>

</div>
</div>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
