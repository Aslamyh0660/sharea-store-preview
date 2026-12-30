/* Sharea Store v2.0.4 — Iran (+98) SMS OTP login (Kavenegar). Texts come from SHAREA_OTP.i18n (Arabic / Persian). */
(function () {
	'use strict';
	var C = window.SHAREA_OTP, box = document.getElementById('sharea-otp');
	if (!C || !box) return;
	var T = C.i18n || {};
	var fPhone = box.querySelector('.otp-phone'), fCode = box.querySelector('.otp-code');
	var cc = box.querySelector('.ph-cc'), num = box.querySelector('.ph-num'), code = box.querySelector('.otp-input');
	var bSend = box.querySelector('.otp-send'), bVerify = box.querySelector('.otp-verify'), bResend = box.querySelector('.otp-resend');
	var timer = box.querySelector('.otp-timer'), msg = box.querySelector('.otp-msg'), shown = box.querySelector('.otp-num');
	var iq = box.querySelector('.otp-iq-note'), edit = box.querySelector('.otp-edit');
	var tick = null, busy = false;
	var DIG = C.digits === 'fa' ? '۰۱۲۳۴۵۶۷۸۹' : '٠١٢٣٤٥٦٧٨٩';

	function latin(s) { return String(s || '').replace(/[۰-۹]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d); }).replace(/[٠-٩]/g, function (d) { return '٠١٢٣٤٥٦٧٨٩'.indexOf(d); }); }
	function local(s) { return String(s).replace(/\d/g, function (d) { return DIG[+d]; }); }
	function say(t, kind) { msg.textContent = t || ''; msg.className = 'otp-msg' + (kind ? ' is-' + kind : ''); }
	function normal(raw) {
		var d = latin(raw).replace(/\D+/g, '');
		if (d.indexOf('0098') === 0) d = d.slice(4); else if (d.indexOf('98') === 0 && d.length === 12) d = d.slice(2);
		d = d.replace(/^0+/, '');
		return /^9\d{9}$/.test(d) ? '0' + d : '';
	}
	function isIran() { return !cc || cc.value === '98'; }
	function syncCc() {
		var ir = isIran();
		if (iq) iq.hidden = ir;
		bSend.disabled = !ir;
		if (!ir) say('', '');
	}
	function step(s) {
		box.setAttribute('data-step', s);
		fPhone.hidden = s !== 'phone';
		fCode.hidden = s !== 'code';
		(s === 'code' ? code : num).focus({preventScroll: true});
	}
	function countdown(sec) {
		clearInterval(tick);
		var left = sec;
		bResend.disabled = true;
		var draw = function () { timer.textContent = left > 0 ? '(' + local(left) + ')' : ''; if (left <= 0) { clearInterval(tick); bResend.disabled = false; } left--; };
		draw(); tick = setInterval(draw, 1000);
	}
	function post(action, data) {
		var fd = new FormData();
		fd.append('action', action); fd.append('nonce', C.nonce);
		Object.keys(data).forEach(function (k) { fd.append(k, data[k]); });
		return fetch(C.ajax, {method: 'POST', body: fd, credentials: 'same-origin'}).then(function (r) {
			return r.json().catch(function () { return {success: false, data: {code: r.status === 403 ? 'session' : 'network'}}; });
		});
	}
	function errText(d) {
		var c = d && d.code;
		if (c === 'wait' && d.retry) countdown(d.retry);
		return T[c] || T.network;
	}
	function go() {
		/* reload the page the visitor is on, so /fa/ stays /fa/ and checkout stays checkout */
		location.replace(location.origin + location.pathname + location.search);
	}
	function send(ev) {
		if (ev) ev.preventDefault();
		if (busy) return;
		if (!isIran()) { say(T.iq_soon, 'err'); return; }
		var p = normal(num.value);
		if (!p) { say(T.bad_phone, 'err'); num.focus(); return; }
		busy = true; bSend.disabled = true; bResend.disabled = true; say(T.sending, '');
		post('sharea_otp_send', {phone: p, cc: '98'}).then(function (r) {
			if (r.success && r.data && r.data.redirect) { go(); return; }
			if (r.success) { shown.textContent = p; step('code'); code.value = ''; say(T.sent, 'ok'); countdown(r.data.resend || C.resend); }
			else { say(errText(r.data), 'err'); if (box.getAttribute('data-step') === 'code' && !tick) bResend.disabled = false; }
		}).catch(function () { say(T.network, 'err'); bResend.disabled = false; })
		  .then(function () { busy = false; bSend.disabled = !isIran(); });
	}
	function verify(ev) {
		ev.preventDefault();
		if (busy) return;
		var v = latin(code.value).replace(/\D+/g, '');
		if (v.length !== 6) { say(T.bad_code, 'err'); code.focus(); return; }
		busy = true; bVerify.disabled = true; say(T.checking, '');
		post('sharea_otp_verify', {phone: normal(num.value), cc: '98', code: v}).then(function (r) {
			if (r.success) { say(T.ok, 'ok'); go(); return; }
			var c = r.data && r.data.code;
			say(errText(r.data), 'err');
			if (c === 'expired') { code.value = ''; }
			busy = false; bVerify.disabled = false; code.select();
		}).catch(function () { say(T.network, 'err'); busy = false; bVerify.disabled = false; });
	}
	code.addEventListener('input', function () {
		var v = latin(code.value).replace(/\D+/g, '').slice(0, 6);
		if (code.value !== v) code.value = v;
		if (v.length === 6 && !busy) fCode.requestSubmit ? fCode.requestSubmit() : verify(new Event('submit'));
	});
	num.addEventListener('input', function () { if (/[۰-۹٠-٩]/.test(num.value)) num.value = latin(num.value); });
	if (cc) cc.addEventListener('change', syncCc);
	fPhone.addEventListener('submit', send);
	fCode.addEventListener('submit', verify);
	bResend.addEventListener('click', function () { send(); });
	edit.addEventListener('click', function () { clearInterval(tick); timer.textContent = ''; say('', ''); step('phone'); });
	syncCc();
})();
