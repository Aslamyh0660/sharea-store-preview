<?php
/**
 * Iran (+98) SMS OTP login through the Kavenegar REST API (v2.0.4).
 *
 * Configuration: wp-config.php constants win over the admin screen («الشارع SMS / OTP»):
 *   SHAREA_KAVENEGAR_API_KEY   string, never stored in the theme or printed back in full.
 *   SHAREA_KAVENEGAR_MODE      'test_send' (default, sms/send.json) or 'verify_lookup' (verify/lookup.json).
 *   SHAREA_KAVENEGAR_SENDER    line number for test_send (default '2000660110').
 *   SHAREA_KAVENEGAR_TEMPLATE  Verify template name for verify_lookup.
 *   SHAREA_KAVENEGAR_ENABLED   true / false, overrides the «Enable Iran OTP login» toggle.
 *
 * The phone form appears only when a key is set AND the toggle is on; otherwise the honest «قريبًا» slot stays.
 * Codes: 6 digits, stored only as a hash in a 120 s transient, 5 wrong tries max; 1 SMS / 60 s per phone,
 * 5 SMS / 10 min per IP. The code and the key are never written to logs or AJAX responses.
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

const SHAREA_OTP_OPTION   = 'sharea_otp_settings';
const SHAREA_OTP_TTL      = 120;
const SHAREA_OTP_RESEND   = 60;
const SHAREA_OTP_MAX_FAIL = 5;
const SHAREA_OTP_IP_MAX   = 5;
const SHAREA_OTP_IP_WIN   = 600;

/* ---------------------------------------------------------------------------
 * Configuration
 * ------------------------------------------------------------------------- */

/**
 * Saved admin settings merged with defaults.
 *
 * @return array{api_key:string,mode:string,sender:string,template:string,enabled:bool}
 */
function sharea_otp_saved(): array {
	$o = get_option( SHAREA_OTP_OPTION, array() );
	$o = is_array( $o ) ? $o : array();
	return array(
		'api_key'  => isset( $o['api_key'] ) ? (string) $o['api_key'] : '',
		'mode'     => isset( $o['mode'] ) && 'verify_lookup' === $o['mode'] ? 'verify_lookup' : 'test_send',
		'sender'   => isset( $o['sender'] ) && '' !== $o['sender'] ? (string) $o['sender'] : '2000660110',
		'template' => isset( $o['template'] ) ? (string) $o['template'] : '',
		'enabled'  => ! empty( $o['enabled'] ),
	);
}

/**
 * Effective configuration: constants first, then the saved option.
 *
 * @return array{api_key:string,mode:string,sender:string,template:string,enabled:bool,locked:array<string,bool>}
 */
function sharea_otp_config(): array {
	$c      = sharea_otp_saved();
	$locked = array();
	$map    = array(
		'api_key'  => 'SHAREA_KAVENEGAR_API_KEY',
		'mode'     => 'SHAREA_KAVENEGAR_MODE',
		'sender'   => 'SHAREA_KAVENEGAR_SENDER',
		'template' => 'SHAREA_KAVENEGAR_TEMPLATE',
		'enabled'  => 'SHAREA_KAVENEGAR_ENABLED',
	);
	foreach ( $map as $k => $const ) {
		if ( defined( $const ) ) {
			$v = constant( $const );
			if ( 'enabled' === $k ) {
				$c[ $k ] = (bool) $v;
			} elseif ( 'mode' === $k ) {
				$c[ $k ] = 'verify_lookup' === $v ? 'verify_lookup' : 'test_send';
			} else {
				$c[ $k ] = trim( (string) $v );
			}
			$locked[ $k ] = true;
		}
	}
	if ( '' === $c['sender'] ) {
		$c['sender'] = '2000660110';
	}
	$c['locked'] = $locked;
	return $c;
}

/**
 * True when visitors may use the Iran OTP form (key present + enabled + template when needed).
 */
function sharea_otp_active(): bool {
	$c = sharea_otp_config();
	if ( '' === $c['api_key'] || ! $c['enabled'] ) {
		return false;
	}
	return 'verify_lookup' !== $c['mode'] || '' !== $c['template'];
}

/**
 * Masked key for the admin screen («abcd…wxyz»).
 *
 * @param string $key Key.
 */
function sharea_otp_mask( string $key ): string {
	if ( '' === $key ) {
		return '';
	}
	$n = strlen( $key );
	return $n <= 8 ? str_repeat( '•', $n ) : substr( $key, 0, 4 ) . str_repeat( '•', 6 ) . substr( $key, -4 );
}

/**
 * Remove the API key (and its URL-encoded form) from any text shown or logged.
 *
 * @param string $text Text.
 */
function sharea_otp_redact( string $text ): string {
	$key = sharea_otp_config()['api_key'];
	if ( '' !== $key ) {
		$text = str_replace( array( $key, rawurlencode( $key ) ), '[API_KEY]', $text );
	}
	return $text;
}

/* ---------------------------------------------------------------------------
 * Phone helpers
 * ------------------------------------------------------------------------- */

/**
 * Normalise an Iranian mobile (09…, 9…, +989…, 00989…, Persian / Arabic digits).
 *
 * @param string $raw Typed number.
 * @return array{local:string,e164:string}|null local = 09xxxxxxxxx (Kavenegar), e164 = +989xxxxxxxxx (billing_phone).
 */
function sharea_otp_normalize( string $raw ): ?array {
	$p = sharea_parse_phone( $raw, '98' );
	if ( ! $p || '98' !== $p['cc'] ) {
		return null;
	}
	return array(
		'local' => '0' . $p['national'],
		'e164'  => $p['e164'],
	);
}

/**
 * Visitor IP (REMOTE_ADDR only; forwarded headers are spoofable).
 */
function sharea_otp_ip(): string {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '0.0.0.0';
}

/* ---------------------------------------------------------------------------
 * Kavenegar HTTP
 * ------------------------------------------------------------------------- */

/**
 * Call a Kavenegar endpoint: POST first, GET with query parameters when POST returns a WP_Error
 * (some Iranian hosts block outgoing POST).
 *
 * @param string               $endpoint 'sms/send' or 'verify/lookup'.
 * @param array<string,string> $params   Request parameters.
 * @return array{ok:bool,http:int,status:int,message:string,via:string,error:string}
 */
function sharea_kavenegar_request( string $endpoint, array $params ): array {
	$c   = sharea_otp_config();
	$out = array(
		'ok'      => false,
		'http'    => 0,
		'status'  => 0,
		'message' => '',
		'via'     => 'post',
		'error'   => '',
	);
	if ( '' === $c['api_key'] ) {
		$out['error'] = 'no_api_key';
		return $out;
	}
	$url  = 'https://api.kavenegar.com/v1/' . rawurlencode( $c['api_key'] ) . '/' . $endpoint . '.json';
	$args = array(
		'timeout'     => 15,
		'redirection' => 2,
		'headers'     => array( 'Accept' => 'application/json' ),
	);
	$res = wp_remote_post( $url, $args + array( 'body' => $params ) );
	if ( is_wp_error( $res ) ) {
		$post_err   = $res->get_error_message();
		$out['via'] = 'get';
		$res        = wp_remote_get( add_query_arg( array_map( 'rawurlencode', $params ), $url ), $args );
		if ( is_wp_error( $res ) ) {
			$out['error'] = sharea_otp_redact( 'POST: ' . $post_err . ' | GET: ' . $res->get_error_message() );
			return $out;
		}
		$out['error'] = sharea_otp_redact( 'POST failed (' . $post_err . '), GET used' );
	}
	$out['http'] = (int) wp_remote_retrieve_response_code( $res );
	$json        = json_decode( (string) wp_remote_retrieve_body( $res ), true );
	if ( is_array( $json ) && isset( $json['return'] ) && is_array( $json['return'] ) ) {
		$out['status']  = (int) ( $json['return']['status'] ?? 0 );
		$out['message'] = sharea_otp_redact( (string) ( $json['return']['message'] ?? '' ) );
	} else {
		$out['message'] = 'invalid response';
	}
	$out['ok'] = 200 === $out['http'] && 200 === $out['status'];
	return $out;
}

/**
 * Send a login code with the configured mode.
 *
 * @param string $local 09xxxxxxxxx.
 * @param string $code  6-digit code.
 */
function sharea_kavenegar_send_code( string $local, string $code ): array {
	$c = sharea_otp_config();
	if ( 'verify_lookup' === $c['mode'] ) {
		return sharea_kavenegar_request(
			'verify/lookup',
			array(
				'receptor' => $local,
				'template' => $c['template'],
				'token'    => $code,
			)
		);
	}
	/* translators: %s: the 6-digit login code. The SMS text stays Persian for Iranian lines. */
	$message = (string) apply_filters( 'sharea_otp_sms_text', sprintf( 'کد ورود شما به الشارع: %s', $code ), $code );
	return sharea_kavenegar_request(
		'sms/send',
		array(
			'receptor' => $local,
			'sender'   => $c['sender'],
			'message'  => $message,
		)
	);
}

/* ---------------------------------------------------------------------------
 * Front end: the Iran phone form inside the account card
 * ------------------------------------------------------------------------- */

/**
 * Replace the «قريبًا» slot with the live form once the gateway is configured.
 */
function sharea_otp_swap_slot(): void {
	if ( sharea_otp_active() ) {
		remove_action( 'sharea_myaccount_phone_login', 'sharea_phone_login_slot', 10 );
		add_action( 'sharea_myaccount_phone_login', 'sharea_otp_login_form', 10 );
	}
}
add_action( 'init', 'sharea_otp_swap_slot', 20 );

/**
 * Live Iran (+98) OTP form; Iraq (+964) stays honestly marked «قريبًا».
 */
function sharea_otp_login_form(): void {
	if ( is_user_logged_in() ) {
		return;
	}
	wp_enqueue_script( 'sharea-otp' );
	$sms = sharea_ms( 'send' );
	?>
	<div class="phone-login otp-login" id="sharea-otp" data-step="phone">
		<p class="pl-h"><?php echo sharea_ms( 'smartphone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'الدخول برقم الجوال', 'sharea-store' ); ?></span></p>
		<form class="otp-step otp-phone" novalidate>
			<label class="screen-reader-text" for="sharea_otp_phone"><?php esc_html_e( 'رقم الجوال', 'sharea-store' ); ?></label>
			<?php
			echo sharea_phone_field_html( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in sharea_phone_field_html().
				array(
					'name'        => 'sharea_otp_phone',
					'id'          => 'sharea_otp_phone',
					'cc'          => '98',
					'required'    => true,
					'describedby' => 'sharea_otp_msg',
				)
			);
			?>
			<p class="otp-iq-note" hidden><span class="soon-badge"><?php esc_html_e( 'قريبًا', 'sharea-store' ); ?></span> <?php esc_html_e( 'الدخول برقم عراقي (+964) غير متاح بعد. استخدم Google أو البريد الإلكتروني.', 'sharea-store' ); ?></p>
			<button type="submit" class="button btn otp-send"><?php echo $sms; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'إرسال الرمز', 'sharea-store' ); ?></span></button>
		</form>
		<form class="otp-step otp-code" novalidate hidden>
			<p class="otp-sent-to"><?php esc_html_e( 'أرسلنا رمزاً من 6 أرقام إلى', 'sharea-store' ); ?> <bdi dir="ltr" class="otp-num"></bdi> <button type="button" class="otp-edit link-btn"><?php esc_html_e( 'تغيير الرقم', 'sharea-store' ); ?></button></p>
			<label class="screen-reader-text" for="sharea_otp_code"><?php esc_html_e( 'رمز التحقق', 'sharea-store' ); ?></label>
			<input type="text" id="sharea_otp_code" class="input-text otp-input" dir="ltr" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]*" maxlength="6" placeholder="••••••" aria-describedby="sharea_otp_msg" />
			<button type="submit" class="button btn otp-verify"><?php echo sharea_ms( 'login' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'تأكيد والدخول', 'sharea-store' ); ?></span></button>
			<button type="button" class="otp-resend link-btn" disabled><?php esc_html_e( 'إعادة الإرسال', 'sharea-store' ); ?> <span class="otp-timer" dir="ltr"></span></button>
		</form>
		<p class="otp-msg" id="sharea_otp_msg" role="status" aria-live="polite"></p>
	</div>
	<?php
}

/**
 * Register the OTP script with its localized texts (enqueued only when the form prints).
 */
function sharea_otp_register_script(): void {
	$ver = (string) wp_get_theme( get_template() )->get( 'Version' );
	wp_register_script( 'sharea-otp', sharea_asset( 'js/otp.js' ), array(), $ver, array( 'in_footer' => true ) );
	wp_localize_script(
		'sharea-otp',
		'SHAREA_OTP',
		array(
			'ajax'    => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'sharea_otp' ),
			'resend'  => SHAREA_OTP_RESEND,
			'account' => sharea_account_url(),
			'digits'  => ( sharea_is_persian() || str_starts_with( (string) determine_locale(), 'fa' ) ) ? 'fa' : 'ar',
			'i18n'    => array(
				'sending'      => __( 'جارٍ إرسال الرمز…', 'sharea-store' ),
				'sent'         => __( 'تم إرسال الرمز. صالح لمدة دقيقتين.', 'sharea-store' ),
				'checking'     => __( 'جارٍ التحقق…', 'sharea-store' ),
				'ok'           => __( 'تم تسجيل الدخول. جارٍ التحويل…', 'sharea-store' ),
				'bad_phone'    => __( 'أدخل رقم جوال إيراني صحيحاً، مثل 09123456789.', 'sharea-store' ),
				'bad_code'     => __( 'أدخل الرمز المكوّن من 6 أرقام.', 'sharea-store' ),
				'wrong_code'   => __( 'الرمز غير صحيح. حاول مرة أخرى.', 'sharea-store' ),
				'expired'      => __( 'انتهت صلاحية الرمز أو تجاوزت عدد المحاولات. اطلب رمزاً جديداً.', 'sharea-store' ),
				'wait'         => __( 'انتظر قليلاً قبل طلب رمز جديد.', 'sharea-store' ),
				'ip_limit'     => __( 'طلبات كثيرة من هذا الاتصال. حاول بعد 10 دقائق.', 'sharea-store' ),
				'send_failed'  => __( 'تعذّر إرسال الرسالة الآن. حاول لاحقاً أو استخدم Google أو البريد الإلكتروني.', 'sharea-store' ),
				'disabled'     => __( 'الدخول برقم الجوال غير متاح حالياً.', 'sharea-store' ),
				'session'      => __( 'انتهت الجلسة. حدّث الصفحة وحاول مرة أخرى.', 'sharea-store' ),
				'create_error' => __( 'تعذّر إنشاء الحساب. تواصل مع الدعم.', 'sharea-store' ),
				'network'      => __( 'تعذّر الاتصال. تحقق من الإنترنت وحاول مرة أخرى.', 'sharea-store' ),
				'iq_soon'      => __( 'الدخول برقم عراقي (+964) غير متاح بعد.', 'sharea-store' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sharea_otp_register_script', 25 );

/* ---------------------------------------------------------------------------
 * AJAX
 * ------------------------------------------------------------------------- */

/**
 * JSON error with a code the script maps to a translated text.
 *
 * @param string $code Error code.
 * @param int    $http HTTP status.
 * @param array  $extra Extra fields.
 */
function sharea_otp_fail( string $code, int $http = 400, array $extra = array() ): void {
	wp_send_json_error( array( 'code' => $code ) + $extra, $http );
}

/**
 * Common request checks; returns the normalised phone.
 *
 * @return array{local:string,e164:string}
 */
function sharea_otp_request_phone(): array {
	if ( ! check_ajax_referer( 'sharea_otp', 'nonce', false ) ) {
		sharea_otp_fail( 'session', 403 );
	}
	if ( ! sharea_otp_active() ) {
		sharea_otp_fail( 'disabled', 403 );
	}
	$cc = isset( $_POST['cc'] ) ? preg_replace( '/\D+/', '', sanitize_text_field( wp_unslash( $_POST['cc'] ) ) ) : '98';
	if ( '98' !== $cc ) {
		sharea_otp_fail( 'iq_soon' );
	}
	$raw   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$phone = sharea_otp_normalize( $raw );
	if ( ! $phone ) {
		sharea_otp_fail( 'bad_phone' );
	}
	return $phone;
}

/**
 * Send a code.
 */
function sharea_otp_ajax_send(): void {
	if ( is_user_logged_in() ) {
		wp_send_json_success( array( 'redirect' => sharea_account_url() ) );
	}
	$phone = sharea_otp_request_phone();
	$pk    = md5( $phone['local'] );

	$lock = get_transient( 'sharea_otp_lock_' . $pk );
	if ( $lock ) {
		sharea_otp_fail( 'wait', 429, array( 'retry' => max( 1, (int) $lock - time() ) ) );
	}
	$ik = 'sharea_otp_ip_' . md5( sharea_otp_ip() );
	$ip = get_transient( $ik );
	$ip = is_array( $ip ) ? $ip : array( 'n' => 0, 't' => time() );
	if ( (int) $ip['n'] >= SHAREA_OTP_IP_MAX ) {
		sharea_otp_fail( 'ip_limit', 429 );
	}

	$code = (string) wp_rand( 100000, 999999 );
	$res  = sharea_kavenegar_send_code( $phone['local'], $code );

	$ip['n'] = (int) $ip['n'] + 1;
	set_transient( $ik, $ip, max( 1, SHAREA_OTP_IP_WIN - ( time() - (int) $ip['t'] ) ) );

	if ( ! $res['ok'] ) {
		if ( defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
			error_log( 'sharea-otp: send failed http=' . $res['http'] . ' status=' . $res['status'] . ' via=' . $res['via'] . ' ' . $res['message'] . ' ' . $res['error'] ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- redacted, no code.
		}
		sharea_otp_fail( 'send_failed', 502 );
	}
	set_transient( 'sharea_otp_lock_' . $pk, time() + SHAREA_OTP_RESEND, SHAREA_OTP_RESEND );
	set_transient(
		'sharea_otp_' . $pk,
		array(
			'h'   => wp_hash_password( $code ),
			'n'   => 0,
			'exp' => time() + SHAREA_OTP_TTL,
		),
		SHAREA_OTP_TTL
	);
	wp_send_json_success(
		array(
			'resend' => SHAREA_OTP_RESEND,
			'ttl'    => SHAREA_OTP_TTL,
			'local'  => $phone['local'],
		)
	);
}
add_action( 'wp_ajax_nopriv_sharea_otp_send', 'sharea_otp_ajax_send' );
add_action( 'wp_ajax_sharea_otp_send', 'sharea_otp_ajax_send' );

/**
 * Verify a code and sign in (creating the customer when the phone is new).
 */
function sharea_otp_ajax_verify(): void {
	if ( is_user_logged_in() ) {
		wp_send_json_success( array( 'redirect' => sharea_account_url() ) );
	}
	$phone = sharea_otp_request_phone();
	$code  = isset( $_POST['code'] ) ? preg_replace( '/\D+/', '', sharea_latin_digits( sanitize_text_field( wp_unslash( $_POST['code'] ) ) ) ) : '';
	if ( 6 !== strlen( (string) $code ) ) {
		sharea_otp_fail( 'bad_code' );
	}
	$key = 'sharea_otp_' . md5( $phone['local'] );
	$rec = get_transient( $key );
	if ( ! is_array( $rec ) || empty( $rec['h'] ) || (int) $rec['exp'] < time() ) {
		delete_transient( $key );
		sharea_otp_fail( 'expired', 410 );
	}
	if ( ! wp_check_password( $code, (string) $rec['h'] ) ) {
		$rec['n'] = (int) $rec['n'] + 1;
		if ( $rec['n'] >= SHAREA_OTP_MAX_FAIL ) {
			delete_transient( $key );
			sharea_otp_fail( 'expired', 410 );
		}
		set_transient( $key, $rec, max( 1, (int) $rec['exp'] - time() ) );
		sharea_otp_fail( 'wrong_code', 400, array( 'left' => SHAREA_OTP_MAX_FAIL - $rec['n'] ) );
	}
	delete_transient( $key );

	$user_id = sharea_otp_find_user( $phone );
	if ( ! $user_id ) {
		$user_id = sharea_otp_create_user( $phone );
		if ( ! $user_id ) {
			sharea_otp_fail( 'create_error', 500 );
		}
	}
	$user = get_user_by( 'id', $user_id );
	if ( ! $user ) {
		sharea_otp_fail( 'create_error', 500 );
	}
	wp_set_current_user( $user->ID );
	wp_set_auth_cookie( $user->ID, true, is_ssl() );
	do_action( 'wp_login', $user->user_login, $user ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core hook.
	wp_send_json_success( array( 'redirect' => sharea_account_url() ) );
}
add_action( 'wp_ajax_nopriv_sharea_otp_verify', 'sharea_otp_ajax_verify' );
add_action( 'wp_ajax_sharea_otp_verify', 'sharea_otp_ajax_verify' );

/**
 * Existing user whose billing phone matches (+989…, 09…, 989…, 9…).
 *
 * @param array{local:string,e164:string} $phone Phone.
 */
function sharea_otp_find_user( array $phone ): int {
	$national = substr( $phone['local'], 1 );
	$ids      = get_users(
		array(
			'fields'     => 'ID',
			'number'     => 2,
			'orderby'    => 'ID',
			'order'      => 'ASC',
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => 'billing_phone',
					'value'   => array( $phone['e164'], $phone['local'], '98' . $national, $national, '0098' . $national ),
					'compare' => 'IN',
				),
			),
		)
	);
	if ( $ids ) {
		return (int) $ids[0];
	}
	$u = get_user_by( 'login', 'ir_' . $phone['local'] );
	return $u ? (int) $u->ID : 0;
}

/**
 * New customer for a verified phone. No e-mail is invented: the address stays empty until the customer adds one.
 *
 * @param array{local:string,e164:string} $phone Phone.
 */
function sharea_otp_create_user( array $phone ): int {
	$base  = 'ir_' . $phone['local'];
	$login = $base;
	$i     = 2;
	while ( username_exists( $login ) ) {
		$login = $base . '_' . $i++;
	}
	$id = wp_insert_user(
		array(
			'user_login'   => $login,
			'user_pass'    => wp_generate_password( 32, true, true ),
			'user_email'   => '',
			'display_name' => $phone['local'],
			'role'         => get_role( 'customer' ) ? 'customer' : get_option( 'default_role', 'subscriber' ),
		)
	);
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	update_user_meta( $id, 'billing_phone', $phone['e164'] );
	update_user_meta( $id, 'billing_country', 'IR' );
	update_user_meta( $id, 'sharea_phone_verified', time() );
	do_action( 'sharea_otp_customer_created', $id, $phone['e164'] );
	return (int) $id;
}

/* ---------------------------------------------------------------------------
 * Admin: «الشارع SMS / OTP»
 * ------------------------------------------------------------------------- */

/**
 * Menu entry under WooCommerce (or Appearance without WooCommerce).
 */
function sharea_otp_admin_menu(): void {
	$parent = class_exists( 'WooCommerce' ) ? 'woocommerce' : 'themes.php';
	add_submenu_page( $parent, __( 'الشارع SMS / OTP', 'sharea-store' ), __( 'الشارع SMS / OTP', 'sharea-store' ), 'manage_options', 'sharea-otp', 'sharea_otp_admin_page' );
}
add_action( 'admin_menu', 'sharea_otp_admin_menu', 60 );

/**
 * Save settings.
 */
function sharea_otp_admin_save(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'غير مسموح.', 'sharea-store' ), 403 );
	}
	check_admin_referer( 'sharea_otp_save' );
	$old = sharea_otp_saved();
	$new = $old;
	$key = isset( $_POST['api_key'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['api_key'] ) ) ) : '';
	if ( '' !== $key ) {
		$new['api_key'] = $key;
	}
	if ( ! empty( $_POST['clear_key'] ) ) {
		$new['api_key'] = '';
	}
	$new['mode']     = isset( $_POST['mode'] ) && 'verify_lookup' === $_POST['mode'] ? 'verify_lookup' : 'test_send';
	$new['sender']   = isset( $_POST['sender'] ) ? preg_replace( '/\D+/', '', sanitize_text_field( wp_unslash( $_POST['sender'] ) ) ) : '';
	$new['template'] = isset( $_POST['template'] ) ? sanitize_key( wp_unslash( $_POST['template'] ) ) : '';
	$new['enabled']  = ! empty( $_POST['enabled'] );
	update_option( SHAREA_OTP_OPTION, $new, false );
	wp_safe_redirect( add_query_arg( array( 'page' => 'sharea-otp', 'saved' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_post_sharea_otp_save', 'sharea_otp_admin_save' );

/**
 * «Send Test SMS»: sends a sample code with the current mode and shows the redacted result.
 */
function sharea_otp_admin_test(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'غير مسموح.', 'sharea-store' ), 403 );
	}
	check_admin_referer( 'sharea_otp_test' );
	$raw   = isset( $_POST['test_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['test_phone'] ) ) : '';
	$phone = sharea_otp_normalize( $raw );
	if ( ! $phone ) {
		$result = array( 'ok' => false, 'http' => 0, 'status' => 0, 'message' => '', 'via' => '-', 'error' => 'invalid Iran mobile number' );
	} else {
		$result          = sharea_kavenegar_send_code( $phone['local'], (string) wp_rand( 100000, 999999 ) );
		$result['phone'] = $phone['local'];
	}
	set_transient( 'sharea_otp_test_' . get_current_user_id(), $result, 300 );
	wp_safe_redirect( add_query_arg( array( 'page' => 'sharea-otp', 'tested' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_post_sharea_otp_test', 'sharea_otp_admin_test' );

/**
 * Settings screen.
 */
function sharea_otp_admin_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$c      = sharea_otp_config();
	$lk     = $c['locked'];
	$const  = esc_html__( '(محدد في wp-config.php)', 'sharea-store' );
	$result = null;
	if ( isset( $_GET['tested'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
		$result = get_transient( 'sharea_otp_test_' . get_current_user_id() );
		delete_transient( 'sharea_otp_test_' . get_current_user_id() );
	}
	?>
	<div class="wrap" dir="rtl">
		<h1><?php esc_html_e( 'الشارع SMS / OTP', 'sharea-store' ); ?></h1>
		<p><?php esc_html_e( 'الدخول برمز SMS لأرقام إيران (+98) عبر Kavenegar. المفتاح لا يُحفظ في ملفات القالب. يمكن تعريف الإعدادات في wp-config.php بالثوابت SHAREA_KAVENEGAR_API_KEY و SHAREA_KAVENEGAR_MODE و SHAREA_KAVENEGAR_SENDER و SHAREA_KAVENEGAR_TEMPLATE و SHAREA_KAVENEGAR_ENABLED.', 'sharea-store' ); ?></p>
		<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'تم حفظ الإعدادات.', 'sharea-store' ); ?></p></div>
		<?php endif; ?>
		<?php if ( is_array( $result ) ) : ?>
			<div class="notice <?php echo $result['ok'] ? 'notice-success' : 'notice-error'; ?>"><p>
				<strong><?php echo $result['ok'] ? esc_html__( 'تم إرسال الرسالة التجريبية.', 'sharea-store' ) : esc_html__( 'فشل إرسال الرسالة التجريبية.', 'sharea-store' ); ?></strong><br />
				<code dir="ltr"><?php echo esc_html( sprintf( 'to=%s · HTTP %d · Kavenegar status %d · via %s · %s %s', $result['phone'] ?? '-', (int) $result['http'], (int) $result['status'], (string) $result['via'], (string) $result['message'], (string) $result['error'] ) ); ?></code>
			</p></div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'الحالة الحالية', 'sharea-store' ); ?></h2>
		<table class="widefat striped" style="max-width:720px"><tbody>
			<tr><th><?php esc_html_e( 'المفتاح', 'sharea-store' ); ?></th><td><?php echo '' !== $c['api_key'] ? esc_html__( 'نعم', 'sharea-store' ) . ' <code dir="ltr">' . esc_html( sharea_otp_mask( $c['api_key'] ) ) . '</code>' : esc_html__( 'لا', 'sharea-store' ); ?> <?php echo isset( $lk['api_key'] ) ? $const : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td></tr>
			<tr><th><?php esc_html_e( 'طريقة الإرسال', 'sharea-store' ); ?></th><td><code><?php echo esc_html( $c['mode'] ); ?></code></td></tr>
			<tr><th><?php esc_html_e( 'خط الإرسال / القالب', 'sharea-store' ); ?></th><td><code dir="ltr"><?php echo esc_html( 'verify_lookup' === $c['mode'] ? ( '' !== $c['template'] ? $c['template'] : '—' ) : $c['sender'] ); ?></code></td></tr>
			<tr><th><?php esc_html_e( 'الدخول برمز SMS للزوار', 'sharea-store' ); ?></th><td><?php echo sharea_otp_active() ? esc_html__( 'مفعّل', 'sharea-store' ) : esc_html__( 'غير مفعّل', 'sharea-store' ); ?></td></tr>
		</tbody></table>

		<h2><?php esc_html_e( 'الإعدادات', 'sharea-store' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="sharea_otp_save" />
			<?php wp_nonce_field( 'sharea_otp_save' ); ?>
			<table class="form-table" role="presentation">
				<tr><th><label for="so-key"><?php esc_html_e( 'مفتاح API لـ Kavenegar', 'sharea-store' ); ?></label></th><td>
					<input type="password" id="so-key" name="api_key" class="regular-text" dir="ltr" autocomplete="new-password" value="" placeholder="<?php echo esc_attr( sharea_otp_mask( sharea_otp_saved()['api_key'] ) ); ?>" <?php disabled( isset( $lk['api_key'] ) ); ?> />
					<p class="description"><?php esc_html_e( 'اتركه فارغاً للإبقاء على المفتاح الحالي.', 'sharea-store' ); ?></p>
					<label><input type="checkbox" name="clear_key" value="1" /> <?php esc_html_e( 'حذف المفتاح المحفوظ', 'sharea-store' ); ?></label>
				</td></tr>
				<tr><th><?php esc_html_e( 'طريقة الإرسال', 'sharea-store' ); ?></th><td>
					<label><input type="radio" name="mode" value="test_send" <?php checked( 'test_send', sharea_otp_saved()['mode'] ); ?> /> <code>test_send</code> — <?php esc_html_e( 'رسالة عادية عبر الخط (للتجربة)', 'sharea-store' ); ?></label><br />
					<label><input type="radio" name="mode" value="verify_lookup" <?php checked( 'verify_lookup', sharea_otp_saved()['mode'] ); ?> /> <code>verify_lookup</code> — <?php esc_html_e( 'قالب Verify (للتشغيل الفعلي)', 'sharea-store' ); ?></label>
					<?php echo isset( $lk['mode'] ) ? '<p class="description">' . $const . '</p>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</td></tr>
				<tr><th><label for="so-sender"><?php esc_html_e( 'رقم خط الإرسال', 'sharea-store' ); ?></label></th><td><input type="text" id="so-sender" name="sender" dir="ltr" value="<?php echo esc_attr( sharea_otp_saved()['sender'] ); ?>" <?php disabled( isset( $lk['sender'] ) ); ?> /></td></tr>
				<tr><th><label for="so-tpl"><?php esc_html_e( 'اسم قالب Verify', 'sharea-store' ); ?></label></th><td><input type="text" id="so-tpl" name="template" dir="ltr" value="<?php echo esc_attr( sharea_otp_saved()['template'] ); ?>" <?php disabled( isset( $lk['template'] ) ); ?> /></td></tr>
				<tr><th><?php esc_html_e( 'تفعيل الدخول برمز SMS', 'sharea-store' ); ?></th><td><label><input type="checkbox" name="enabled" value="1" <?php checked( sharea_otp_saved()['enabled'] ); ?> <?php disabled( isset( $lk['enabled'] ) ); ?> /> <?php esc_html_e( 'إظهار نموذج الدخول برقم إيراني للزوار (يعمل فقط عند وجود المفتاح)', 'sharea-store' ); ?></label></td></tr>
			</table>
			<?php submit_button( __( 'حفظ الإعدادات', 'sharea-store' ) ); ?>
		</form>

		<h2><?php esc_html_e( 'إرسال رسالة تجريبية', 'sharea-store' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="sharea_otp_test" />
			<?php wp_nonce_field( 'sharea_otp_test' ); ?>
			<input type="tel" name="test_phone" dir="ltr" placeholder="09123456789" required />
			<?php submit_button( __( 'إرسال رسالة تجريبية', 'sharea-store' ), 'secondary', 'submit', false ); ?>
			<p class="description"><?php esc_html_e( 'يُرسل رمزاً تجريبياً بالطريقة الحالية ويعرض رمز HTTP ورسالة Kavenegar (بدون المفتاح).', 'sharea-store' ); ?></p>
		</form>
	</div>
	<?php
}
