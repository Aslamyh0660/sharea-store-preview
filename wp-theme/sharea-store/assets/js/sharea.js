/* Sharea Store theme — behaviour adapted from the approved v21 app.js.
   Kept: ripple, scroll reveal, accordions, top bar + bottom nav, contact FAB (no blinking), featured morph slider,
   shop search focus, quantity steppers, variation chips (WooCommerce selects stay the source of truth).
   Removed: sample catalogue, browser-stored preview cart / preview coupons, language switch, chat, fake forms. */
(function () {
'use strict';
window.SHAREA_OK = true;
document.documentElement.classList.add('js');
var CFG = window.SHAREA_CFG || {i18n: {}};
var T = CFG.i18n || {};
/* any script error: never leave content invisible */
addEventListener('error', function () { document.querySelectorAll('.rv').forEach(function (e) { e.classList.add('in'); }); });

var RM = function () { return matchMedia('(prefers-reduced-motion: reduce)').matches; };
var tok = function (v) { return parseFloat(getComputedStyle(document.documentElement).getPropertyValue(v)) || 260; };
var STD = 'cubic-bezier(.2,0,0,1)';
var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); };

function toast(t) {
	var e = document.getElementById('toast'); if (!e) return;
	e.textContent = t; e.classList.add('show'); clearTimeout(e._t);
	e._t = setTimeout(function () { e.classList.remove('show'); }, 2200);
}
function popEl(el) { if (!el) return; el.classList.remove('pop'); void el.offsetWidth; el.classList.add('pop'); }

/* ---- popups (FAB menu): Escape, outside click, focus return ---- */
function popup(panel, btn) {
	var last = null, tm = 0;
	var open = function () { clearTimeout(tm); last = document.activeElement; panel.hidden = false; requestAnimationFrame(function () { panel.classList.add('open'); }); btn.setAttribute('aria-expanded', 'true'); };
	var close = function () { if (panel.hidden) return; panel.classList.remove('open'); btn.setAttribute('aria-expanded', 'false'); clearTimeout(tm); tm = setTimeout(function () { panel.hidden = true; }, 260); (last || btn).focus(); };
	btn.addEventListener('click', function (e) { e.stopPropagation(); (panel.hidden || !panel.classList.contains('open')) ? open() : close(); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) close(); });
	document.addEventListener('click', function (e) { if (!panel.hidden && !panel.contains(e.target) && !btn.contains(e.target)) close(); });
	return {open: open, close: close};
}

/* ---- accordions: smooth height + fade (services rows, FAQ, product info) ---- */
function accordions() {
	var tog = function (d, open) {
		if (d._a) { d._a.cancel(); d._a = null; }
		var s = d.querySelector('summary'), body = [].filter.call(d.children, function (c) { return c !== s; }), h0 = d.offsetHeight, o = {duration: tok('--t-med'), easing: STD};
		d.style.overflow = 'hidden';
		if (open) {
			if (d.classList.contains('svc-row')) document.querySelectorAll('details.svc-row[open]').forEach(function (x) { if (x !== d && !x.classList.contains('closing')) tog(x, false); });
			d.classList.remove('closing'); d.open = true; var h1 = d.offsetHeight;
			d._a = d.animate({height: [h0 + 'px', h1 + 'px']}, o); body.forEach(function (c) { c.animate([{opacity: 0}, {opacity: 1}], o); });
			d._a.onfinish = function () { d.style.overflow = ''; d._a = null; };
		} else {
			d.classList.add('closing'); var h2 = s.offsetHeight + (d.offsetHeight - d.clientHeight);
			d._a = d.animate({height: [h0 + 'px', h2 + 'px']}, o); body.forEach(function (c) { c.animate([{opacity: 1}, {opacity: 0}], o); });
			d._a.onfinish = function () { d.open = false; d.classList.remove('closing'); d.style.overflow = ''; d._a = null; };
		}
	};
	document.querySelectorAll('details.svc-row, .acc details').forEach(function (d) {
		var s = d.querySelector('summary'); if (!s) return;
		s.addEventListener('click', function (e) { if (RM()) return; e.preventDefault(); tog(d, !(d.open && !d.classList.contains('closing'))); });
	});
	/* services: one row open at a time, #hash opens + highlights a row */
	var rows = [].slice.call(document.querySelectorAll('details.svc-row'));
	if (rows.length) {
		rows.forEach(function (d) { d.addEventListener('toggle', function () { if (d.open) rows.forEach(function (o) { if (o !== d && o.open && !o.classList.contains('closing')) o.open = false; }); }); });
		var go = function () {
			if (!location.hash) return; var e = null;
			try { e = document.getElementById(decodeURIComponent(location.hash.slice(1))); } catch (err) {}
			if (e && e.matches('details.svc-row')) { rows.forEach(function (o) { o.classList.remove('hl'); }); e.open = true; e.classList.add('in', 'hl'); setTimeout(function () { e.scrollIntoView({behavior: 'smooth', block: 'center'}); }, 200); }
		};
		go(); addEventListener('hashchange', go);
	}
}

/* ---- scroll reveal: 24px + scale, soft stagger ---- */
function observeReveal(root) {
	root = root || document;
	if (!('IntersectionObserver' in window)) { root.querySelectorAll('.rv').forEach(function (el) { el.classList.add('in'); }); return; }
	var io = new IntersectionObserver(function (es) {
		var n = 0;
		es.forEach(function (en) { if (en.isIntersecting) { var d = Math.min(n++ * 55, 220); setTimeout(function () { en.target.classList.add('in'); }, d); io.unobserve(en.target); } });
	}, {threshold: .08, rootMargin: '0px 0px -30px 0px'});
	root.querySelectorAll('.rv:not(.in)').forEach(function (el) { io.observe(el); });
}

/* ---- M3 ripple from the exact touch point ---- */
document.addEventListener('pointerdown', function (e) {
	var el = e.target.closest && e.target.closest('.btn,.chip,.add,.fab-btn,.search-go,.f-btn,.stepper button,.icon-btn,.soc,.rm,.svc-tile,.channel,.navpill a,.desk-links a,.fab-menu a');
	if (!el || el.disabled || el.classList.contains('out') || el.getAttribute('aria-disabled') === 'true' || RM()) return;
	if (getComputedStyle(el).position === 'static') el.style.position = 'relative';
	var h = el.querySelector(':scope>.rpl-host');
	if (!h) { h = document.createElement('span'); h.className = 'rpl-host'; h.setAttribute('aria-hidden', 'true'); el.append(h); }
	var r = el.getBoundingClientRect(), d = Math.max(r.width, r.height), s = document.createElement('span'); s.className = 'rpl';
	s.style.width = s.style.height = d + 'px'; s.style.left = (e.clientX - r.left - d / 2) + 'px'; s.style.top = (e.clientY - r.top - d / 2) + 'px'; h.appendChild(s);
	s.addEventListener('animationend', function () { s.remove(); });
}, {passive: true});

/* ---- featured morph slider (2–5 featured products) ---- */
function featured() {
	var fb = document.getElementById('feat'); if (!fb || !fb.dataset.slides) return;
	var feats; try { feats = JSON.parse(fb.dataset.slides); } catch (e) { return; }
	if (!feats || feats.length < 2) return;
	var FS = ['sh-scallop', 'sh-clover', 'sh-arch'], cur = fb.dataset.cur || '';
	fb.setAttribute('role', 'region'); fb.setAttribute('aria-roledescription', 'carousel'); fb.setAttribute('aria-label', 'عروض خاصة'); fb.tabIndex = 0;
	var idx = 0, art = fb.querySelector('.f-img'), use = fb.querySelector('.f-ring use'), tx = fb.querySelector('.f-tx'), bar = fb.querySelector('.f-timer i');
	var kicker = tx.querySelector('.kicker') ? tx.querySelector('.kicker').outerHTML : '';
	var cta = tx.querySelector('.f-row .btn') ? tx.querySelector('.f-row .btn').innerHTML : '';
	var ftx = function (f) {
		return kicker + '<h2>' + esc(f.n) + '</h2><p>' + esc(f.short) + '</p><div class="f-row"><span class="price">' + (f.was ? '<s class="was">' + esc(f.was) + '</s> ' : '') + (f.from ? '<small class="from">' + esc(T.from || 'من') + ' </small>' : '') + esc(f.price) + '<small>' + esc(cur) + '</small></span><a class="btn btn-gold" href="' + esc(f.url) + '">' + cta + '</a></div>';
	};
	var restart = function () { if (!bar) return; bar.style.animation = 'none'; void bar.offsetWidth; bar.style.animation = ''; };
	var show = function (d) {
		idx = (idx + d + feats.length) % feats.length; var f = feats[idx], sh = FS[idx % FS.length], rm = RM();
		art.href = f.url; art.setAttribute('aria-label', f.n); art.style.clipPath = 'url(#' + sh + ')'; if (use) use.setAttribute('href', '#fRing-' + sh);
		var old = art.querySelector('img'), im = new Image(); im.src = f.img; im.alt = f.n; im.width = im.height = 800; im.className = 'f-new'; art.appendChild(im);
		tx.innerHTML = ftx(f);
		if (!rm && art.animate) {
			var o = {duration: tok('--t-slow'), easing: STD};
			art.animate([{transform: 'scale(.92) rotate(-4deg)'}, {transform: 'none'}], o);
			var ring = fb.querySelector('.f-ring'); if (ring) ring.animate([{transform: 'scale(.92) rotate(-4deg)', opacity: .2}, {transform: 'none', opacity: .55}], o);
			im.animate([{opacity: 0, transform: 'scale(1.08)'}, {opacity: 1, transform: 'none'}], o);
			if (old) old.animate([{opacity: 1, transform: 'none'}, {opacity: 0, transform: 'scale(.96)'}], o).onfinish = function () { old.remove(); };
			[].forEach.call(tx.children, function (c) { c.animate([{opacity: 0, transform: 'translateY(8px)'}, {opacity: 1, transform: 'none'}], o); });
		} else if (old) old.remove();
		im.classList.remove('f-new'); restart();
	};
	if (bar) bar.addEventListener('animationend', function () { show(1); });
	var held = false, pp = fb.querySelector('.f-pp');
	var pause = function (v) { fb.classList.toggle('paused', v || held); };
	var nav = fb.querySelector('.f-nav');
	if (nav) nav.addEventListener('click', function (e) {
		var b = e.target.closest('.f-btn'); if (!b) return;
		if (b === pp) { held = !held; pp.setAttribute('aria-pressed', held); pp.setAttribute('aria-label', held ? (T.play || '') : (T.pause || '')); pp.querySelector('.ms').textContent = held ? 'play_arrow' : 'pause'; pause(held); return; }
		show(+b.dataset.d);
	});
	fb.addEventListener('mouseenter', function () { pause(true); });
	fb.addEventListener('mouseleave', function () { if (!fb.contains(document.activeElement)) pause(false); });
	fb.addEventListener('focusin', function () { pause(true); });
	fb.addEventListener('focusout', function (e) { if (!fb.contains(e.relatedTarget) && !fb.matches(':hover')) pause(false); });
	fb.addEventListener('keydown', function (e) { if (e.key === 'ArrowLeft') { e.preventDefault(); show(1); } else if (e.key === 'ArrowRight') { e.preventDefault(); show(-1); } });
	var sx = null, sy = 0;
	fb.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; sy = e.touches[0].clientY; pause(true); }, {passive: true});
	fb.addEventListener('touchend', function (e) { if (sx !== null) { var dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy; if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) show(dx > 0 ? 1 : -1); } sx = null; pause(false); }, {passive: true});
	document.addEventListener('visibilitychange', function () { pause(document.hidden); });
}

/* ---- quantity steppers around WooCommerce's input.qty (product + cart) ---- */
function steppers(root) {
	(root || document).querySelectorAll('.quantity').forEach(function (q) {
		var inp = q.querySelector('input.qty'); if (!inp || q.dataset.stepper || inp.type === 'hidden') return;
		q.dataset.stepper = '1'; q.classList.add('stepper');
		var mk = function (ic, lbl) { var b = document.createElement('button'); b.type = 'button'; b.setAttribute('aria-label', lbl); b.innerHTML = '<span class="ms notranslate" translate="no" data-no-translation aria-hidden="true">' + ic + '</span>'; return b; };
		var minus = mk('remove', T.decrease || ''), plus = mk('add', T.increase || '');
		q.insertBefore(minus, q.firstChild); q.appendChild(plus);
		var num = function (v, d) { v = parseFloat(v); return isNaN(v) ? d : v; };
		var sync = function () {
			var v = num(inp.value, 1), mn = num(inp.min, 0), mx = num(inp.max, Infinity);
			minus.disabled = inp.disabled || v <= Math.max(mn, q.closest('.woocommerce-cart-form') ? 0 : 1);
			plus.disabled = inp.disabled || v >= mx;
		};
		var step = function (d) {
			var st = num(inp.step, 1) || 1, v = num(inp.value, 1) + d * st, mn = num(inp.min, 0), mx = num(inp.max, Infinity);
			v = Math.max(mn, Math.min(mx, v)); if (String(v) === inp.value) return;
			inp.value = v; inp.dispatchEvent(new Event('input', {bubbles: true})); inp.dispatchEvent(new Event('change', {bubbles: true}));
			if (window.jQuery) window.jQuery(inp).trigger('change');
			popEl(inp); sync();
		};
		minus.addEventListener('click', function () { step(-1); });
		plus.addEventListener('click', function () { step(1); });
		inp.addEventListener('input', sync); inp.addEventListener('change', sync); sync();
	});
}

/* ---- cart: quantity change → WooCommerce "update cart" (keeps WC's own AJAX + hooks) ---- */
function cartAutoUpdate() {
	var t = 0;
	document.addEventListener('change', function (e) {
		var inp = e.target; if (!inp.matches || !inp.matches('.woocommerce-cart-form input.qty')) return;
		clearTimeout(t);
		t = setTimeout(function () {
			var b = document.querySelector('.woocommerce-cart-form [name="update_cart"]');
			if (b) { b.disabled = false; b.setAttribute('clicked', 'true'); b.click(); }
		}, 450);
	});
	if (window.jQuery) window.jQuery(document.body).on('updated_wc_div updated_cart_totals', function () { steppers(document); });
}

/* ---- product page: variation chips (WooCommerce <select>s stay in the form and in sync) ---- */
function variationChips() {
	var form = document.querySelector('.pd form.variations_form'); if (!form || !window.jQuery) return;
	var $ = window.jQuery, $form = $(form);
	var selects = [].slice.call(form.querySelectorAll('table.variations select, .variations select'));
	if (!selects.length) return;
	var V = null;
	try { var raw = form.getAttribute('data-product_variations'); V = raw && raw !== 'false' ? JSON.parse(raw) : null; } catch (e) { V = null; }
	var nameOf = function (s) { return s.getAttribute('data-attribute_name') || s.name; };
	/* full option list captured before WooCommerce prunes it */
	var OPTS = selects.map(function (s) {
		var full = $(s).data('attribute_html'), opts = s.options;
		if (full) { var tmp = document.createElement('select'); tmp.innerHTML = full; opts = tmp.options; }
		return [].slice.call(opts).filter(function (o) { return o.value !== ''; }).map(function (o) { return {v: o.value, t: o.textContent.trim()}; });
	});
	var ok = function (v) { return v && v.is_in_stock && v.is_purchasable !== false && v.variation_is_active !== false && v.variation_is_visible !== false; };
	var cur = function () { var s = {}; selects.forEach(function (x) { s[nameOf(x)] = x.value || ''; }); return s; };
	var fits = function (v, name, val, sel) {
		return selects.every(function (x) { var n = nameOf(x), want = n === name ? val : sel[n], have = v.attributes[n]; return !want || !have || have === want; });
	};
	var avail = function (name, val, sel) { return !V || V.some(function (v) { return ok(v) && fits(v, name, val, sel); }); };
	var anyStock = function (name, val) { return !V || V.some(function (v) { return ok(v) && (!v.attributes[name] || v.attributes[name] === val); }); };
	var setAll = function (sel) {
		/* clear, then set in order so WooCommerce never prunes the value we need */
		selects.forEach(function (x) { x.value = ''; });
		$(selects[0]).trigger('change');
		selects.forEach(function (x) { var n = nameOf(x); if (sel[n]) { $(x).val(sel[n]).trigger('change'); } });
	};
	var nearest = function (name, val) {
		if (!V) return null; var s = cur(), best = null, bs = 1e9;
		V.forEach(function (v) {
			if (!ok(v) || (v.attributes[name] && v.attributes[name] !== val)) return;
			var sc = 0; selects.forEach(function (x, i) { var n = nameOf(x); if (n !== name && v.attributes[n] && v.attributes[n] !== s[n]) sc += (selects.length - i) * 100; });
			if (sc < bs) { bs = sc; best = v; }
		});
		if (!best) return null;
		var out = {}; selects.forEach(function (x) { var n = nameOf(x); out[n] = n === name ? val : (best.attributes[n] || s[n] || (OPTS[selects.indexOf(x)][0] || {}).v || ''); });
		return out;
	};
	var note = document.createElement('p'); note.className = 'opt-note muted'; note.hidden = true; note.textContent = T.outNote || '';
	var rows = selects.map(function (s, i) {
		var row = document.createElement('div'); row.className = 'chips opt-row'; row.setAttribute('role', 'group');
		var lab = s.closest('tr') ? s.closest('tr').querySelector('th label, td.label label, label') : null;
		if (lab) { if (!lab.id) lab.id = 'optL' + i; row.setAttribute('aria-labelledby', lab.id); }
		row.innerHTML = OPTS[i].map(function (o) { var lat = /^[A-Za-z0-9 .\-]+$/.test(o.t); return '<button type="button" class="chip" data-v="' + esc(o.v) + '"' + (lat ? ' dir="ltr" lang="en"' : '') + '>' + esc(o.t) + '</button>'; }).join('');
		s.classList.add('sharea-hidden-select'); s.setAttribute('tabindex', '-1'); s.setAttribute('aria-hidden', 'true');
		s.parentNode.insertBefore(row, s);
		row.addEventListener('click', function (e) {
			var b = e.target.closest('.chip'); if (!b || b.disabled) return;
			var name = nameOf(s), val = b.dataset.v; if (s.value === val) return;
			var before = cur(), sel = cur(); sel[name] = val;
			if (V && !avail(name, val, before)) { var nb = nearest(name, val); if (nb) sel = nb; }
			setAll(sel);
			var changed = selects.filter(function (x) { var n = nameOf(x); return n !== name && before[n] && before[n] !== x.value; }).map(function (x) {
				var lb = x.closest('tr') ? (x.closest('tr').querySelector('label') || {}).textContent : ''; var o = x.options[x.selectedIndex];
				return (lb || '').trim() + ' ' + (T.to || '') + ' ' + (o ? o.textContent.trim() : '');
			});
			if (changed.length) toast((T.changed || '') + ' ' + changed.join(' ' + (T.and || '') + ' '));
			draw();
		});
		return row;
	});
	var lastRow = rows[rows.length - 1]; lastRow.parentNode.appendChild(note);
	var draw = function () {
		var sel = cur(), anyOut = false;
		rows.forEach(function (row, i) {
			var s = selects[i], name = nameOf(s);
			row.querySelectorAll('.chip').forEach(function (b) {
				var val = b.dataset.v, on = s.value === val, out = !avail(name, val, sel), dead = out && !anyStock(name, val);
				if (!V) { var op = [].find.call(s.options, function (o) { return o.value === val; }); out = !op || op.disabled; dead = out; }
				b.classList.toggle('on', on); b.setAttribute('aria-pressed', on ? 'true' : 'false');
				b.classList.toggle('out', out && !on); b.classList.toggle('alt', out && !on);
				b.disabled = dead && !on;
				if (out && !on) { anyOut = true; b.title = dead ? (T.outTitle || '') : (T.altTitle || ''); b.setAttribute('aria-disabled', dead ? 'true' : 'false'); }
				else { b.removeAttribute('title'); b.removeAttribute('aria-disabled'); }
			});
		});
		note.hidden = !anyOut;
	};
	/* default: WooCommerce default attributes, else the first in-stock variation */
	if (V && selects.some(function (s) { return !s.value; })) {
		var first = V.filter(ok)[0];
		if (first) { var sel0 = cur(); selects.forEach(function (x, i) { var n = nameOf(x); if (!sel0[n]) sel0[n] = first.attributes[n] || (OPTS[i][0] || {}).v || ''; }); setAll(sel0); }
	}
	$form.on('woocommerce_update_variation_values reset_data found_variation', function () { setTimeout(draw, 0); });
	draw();
}

/* ---- product page: price + buy bar follow the selected variation ---- */
function productPage() {
	var pd = document.querySelector('.pd'); if (!pd) return;
	var bb = document.getElementById('buybar'), pr = document.getElementById('pr'), skuCell = document.getElementById('skuCell');
	var form = pd.querySelector('form.cart'), real = form ? form.querySelector('.single_add_to_cart_button') : null;
	var base = pr ? pr.innerHTML : '', baseSku = skuCell ? skuCell.textContent : '';
	var bbP = bb ? bb.querySelector('.p') : null, bbBtn = bb ? bb.querySelector('#addBtn') : null;
	var baseBb = bbP ? bbP.innerHTML : '';
	if (bb && real && bbBtn) {
		document.body.classList.add('has-buybar');
		bbBtn.addEventListener('click', function () { real.click(); });
		var syncBtn = function () {
			var dis = real.disabled || real.classList.contains('disabled');
			bbBtn.classList.toggle('is-disabled', dis);
			bbBtn.setAttribute('aria-disabled', real.classList.contains('wc-variation-is-unavailable') ? 'true' : 'false');
		};
		new MutationObserver(syncBtn).observe(real, {attributes: true, attributeFilter: ['class', 'disabled']}); syncBtn();
	}
	if (window.jQuery && form && form.classList.contains('variations_form')) {
		window.jQuery(form).on('found_variation', function (e, v) {
			var html = v.price_html || '';
			if (pr) { pr.innerHTML = html || base; popEl(pr); }
			if (bbP) bbP.innerHTML = (html || baseBb) + (v.is_in_stock ? '' : '<span class="na">' + esc(T.unavailable || '') + '</span>');
			if (skuCell) skuCell.textContent = v.sku || baseSku;
		}).on('reset_data', function () {
			if (pr) pr.innerHTML = base; if (bbP) bbP.innerHTML = baseBb; if (skuCell) skuCell.textContent = baseSku;
		});
	}
	/* desktop: buy bar sits in the summary column (sticky); phones: fixed at the bottom */
	if (bb) {
		var mq = matchMedia('(min-width:900px)'), home = bb.parentNode, col = pd.querySelector('.pd-sum');
		var place = function () { if (mq.matches && col) col.appendChild(bb); else home.appendChild(bb); };
		place(); if (mq.addEventListener) mq.addEventListener('change', place);
	}
}


/* ---- v2: account — login / register switch (both forms stay in the page; no-JS shows them stacked) ---- */
function authTabs() {
	var card = document.querySelector('.auth-card.has-tabs'); if (!card) return;
	var seg = card.querySelector('.auth-seg'), tabs = [].slice.call(card.querySelectorAll('.auth-seg [data-tab]')), panes = [].slice.call(card.querySelectorAll('.auth-pane[data-pane]'));
	if (!seg || !tabs.length) return;
	var show = function (name, focus) {
		tabs.forEach(function (t) { var on = t.dataset.tab === name; t.classList.toggle('on', on); t.setAttribute('aria-selected', on ? 'true' : 'false'); t.tabIndex = on ? 0 : -1; });
		panes.forEach(function (p) { p.classList.toggle('is-on', p.dataset.pane === name); });
		seg.setAttribute('data-on', name);
		if (focus) { var f = card.querySelector('.auth-pane.is-on input:not([type=hidden])'); if (f) f.focus({preventScroll: true}); }
	};
	var start = /register/.test(location.hash) ? 'register' : (card.dataset.start || 'login');
	show(start, false);
	tabs.forEach(function (t, i) {
		t.addEventListener('click', function (e) { e.preventDefault(); show(t.dataset.tab, true); try { history.replaceState(null, '', t.dataset.tab === 'register' ? '#register' : location.pathname + location.search); } catch (x) {} });
		t.addEventListener('keydown', function (e) {
			if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return; e.preventDefault();
			var n = tabs[(i + 1) % tabs.length]; show(n.dataset.tab, false); n.focus();
		});
	});
}

/* ---- v2: account nav strip on phones — keep the active pill in view; checkout login toggle aria ---- */
function accountBits() {
	var act = document.querySelector('.acct-nav li.is-active a');
	if (act && matchMedia('(max-width:899px)').matches) { var ul = act.closest('ul'); if (ul && ul.scrollWidth > ul.clientWidth) { var r = act.getBoundingClientRect(), u = ul.getBoundingClientRect(); ul.scrollLeft += (r.left + r.width / 2) - (u.left + u.width / 2); } }
	/* phone fields: example number follows the chosen country code */
	document.querySelectorAll('.ph-field select.ph-cc').forEach(function (sel) {
		var inp = sel.parentNode.querySelector('input.ph-num'); if (!inp) return;
		sel.addEventListener('change', function () { var o = sel.options[sel.selectedIndex]; if (o && o.dataset.example) inp.placeholder = o.dataset.example; });
	});
	document.querySelectorAll('a.showlogin').forEach(function (a) {
		a.setAttribute('aria-expanded', 'false');
		a.addEventListener('click', function () { setTimeout(function () { var f = document.querySelector('form.woocommerce-form-login'); a.setAttribute('aria-expanded', f && f.offsetParent !== null ? 'true' : 'false'); }, 450); });
	});
}

document.addEventListener('DOMContentLoaded', function () {
	var body = document.body;
	/* back button: history when coming from this site, else the shop */
	var back = document.getElementById('backBtn');
	if (back) back.addEventListener('click', function () {
		var same = false; try { same = !!document.referrer && new URL(document.referrer).origin === location.origin; } catch (e) {}
		if (same && history.length > 1) history.back(); else location.href = back.dataset.fallback || CFG.shopUrl || CFG.homeUrl || location.href;
	});
	/* header search: on the shop page focus the field instead of reloading */
	var sb = document.getElementById('searchBtn'), q = document.getElementById('q');
	if (sb && q) sb.addEventListener('click', function (e) { e.preventDefault(); q.scrollIntoView({block: 'center', behavior: 'smooth'}); q.focus({preventScroll: true}); });
	if (q && /[?&]focus=1/.test(location.search)) { var f = function () { q.focus({preventScroll: true}); q.scrollIntoView({block: 'center', behavior: 'instant'}); }; f(); setTimeout(f, 60); }
	/* sort select: submit on change (works even without WooCommerce's script) */
	document.querySelectorAll('.sortbar select.orderby').forEach(function (s) { s.addEventListener('change', function () { if (s.form) s.form.submit(); }); });

	/* contact FAB: menu + hide while scrolling down on phones (no blinking) */
	var fabMenu = document.getElementById('fabMenu'), fabBtn = document.getElementById('fabBtn'), fab = document.getElementById('fab');
	if (fabMenu && fabBtn) popup(fabMenu, fabBtn);
	if (fab && fabBtn) {
		var ly = Math.max(0, scrollY);
		addEventListener('scroll', function () {
			var y = Math.max(0, scrollY), dy = y - ly;
			if (fabBtn.getAttribute('aria-expanded') === 'true') { fab.classList.add('menu-open'); fab.classList.remove('is-scrolling'); ly = y; return; }
			fab.classList.remove('menu-open');
			if (y <= 80 || dy < -6) { fab.classList.remove('is-scrolling'); ly = y; }
			else if (dy > 8 && y > 80) { fab.classList.add('is-scrolling'); ly = y; }
		}, {passive: true});
		new MutationObserver(function () { var o = fabBtn.getAttribute('aria-expanded') === 'true'; fab.classList.toggle('menu-open', o); if (o) fab.classList.remove('is-scrolling'); }).observe(fabBtn, {attributes: true, attributeFilter: ['aria-expanded']});
	}

	/* bottom nav: indicator glides from the previous tab */
	var nav = document.getElementById('nav'), ind = document.getElementById('ind');
	if (nav && ind) {
		var links = [].slice.call(nav.querySelectorAll('a[data-i]'));
		var curI = links.findIndex(function (a) { return a.classList.contains('on'); });
		var from = null; try { from = sessionStorage.getItem('sharea-nav-from'); sessionStorage.removeItem('sharea-nav-from'); } catch (e) {}
		var fi = from === null ? -1 : parseInt(from, 10);
		if (fi >= 0 && fi <= 3 && curI >= 0 && fi !== curI && !RM()) { ind.style.transition = 'none'; ind.style.setProperty('--i', fi); void ind.offsetWidth; requestAnimationFrame(function () { ind.style.transition = ''; ind.style.setProperty('--i', curI); }); }
		links.forEach(function (a) {
			a.addEventListener('click', function (ev) {
				if (a.classList.contains('on')) { ev.preventDefault(); scrollTo({top: 0, behavior: 'smooth'}); return; }
				if (curI >= 0) try { sessionStorage.setItem('sharea-nav-from', String(curI)); } catch (e) {}
				links.forEach(function (x) { x.classList.remove('on'); }); a.classList.add('on'); ind.style.opacity = 1; ind.style.setProperty('--i', a.dataset.i);
			});
		});
	}
	/* top bar: solid after scrolling (always on sub pages), hides while scrolling down */
	var tb = document.getElementById('topbar'), lastY = 0;
	if (tb) {
		/* v2.0.2: rAF-throttled, with hysteresis, so thumb jitter and overscroll bounce never flip the state */
		var collapsed = false, ticking = false, hasToolbar = !!document.querySelector('.toolbar');
		lastY = Math.max(0, scrollY);
		var setC = function (c) {
			if (c === collapsed) return; collapsed = c;
			tb.classList.toggle('hide', c && !hasToolbar);
			if (nav) nav.classList.toggle('mini', c);
		};
		var onS = function () {
			ticking = false;
			var max = Math.max(0, document.documentElement.scrollHeight - innerHeight);
			var y = Math.min(Math.max(0, scrollY), max);
			tb.classList.toggle('scrolled', y > 40 || body.classList.contains('sub'));
			if (y <= 120) { setC(false); lastY = y; return; }
			/* lastY = turning point: lowest y while expanded, highest y while collapsed.
			   Collapse after 14px+ of real downward travel past 220px; expand after 10px+ upward. */
			if (!collapsed) { if (y < lastY) lastY = y; else if (y - lastY > 14 && y > 220) { setC(true); lastY = y; } }
			else { if (y > lastY) lastY = y; else if (lastY - y > 10) { setC(false); lastY = y; } }
		};
		addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onS); } }, {passive: true});
		onS();
	}
	/* skip link: move focus into main */
	var sk = document.querySelector('.skip');
	if (sk) sk.addEventListener('click', function (e) { var m = document.getElementById('main'); if (m) { e.preventDefault(); if (!m.hasAttribute('tabindex')) m.tabIndex = -1; m.focus(); m.scrollIntoView({behavior: 'auto'}); } });

	try { featured(); steppers(document); cartAutoUpdate(); variationChips(); productPage(); authTabs(); accountBits(); }
	finally { observeReveal(document); accordions(); }
});
})();
