/* swal.js — W5D animated dialogs and toasts (first-party, no library, CSP-safe: no inline script, no inline handler).
 *
 *   W5Swal.toast('ok'|'error'|'warn'|'info', message, {title, ms})   small corner message, closes itself (pauses on hover/focus)
 *   W5Swal.alert({kind, title, text, node, ok})                       centred dialog, one button            -> Promise
 *   W5Swal.confirm({title, text, ok, cancel, danger})                 centred dialog, two buttons           -> Promise<boolean>
 *   W5Swal.progress({title, text})                                    centred dialog with a bar (no close until done) -> controller
 *   W5Swal.flashes(root)                                              turns server-rendered [data-swal-flash] notices into toasts
 *
 * Every server notice is still rendered as a plain <p data-swal-flash> (so it works without JavaScript); this script hides it and
 * shows the same text as a toast. Confirmations: any form or submit button carrying data-confirm="…" asks first.
 * Texts of the buttons follow <html lang>; the layout follows <html dir>. Animations stop only when the visitor chose "Reduce animations". */
(function () {
  'use strict';
  var doc = document, root = doc.documentElement;
  var me = doc.currentScript, src = me && me.src ? me.src : '';
  var base = src ? src.replace(/js\/swal(\.min)?\.js.*$/, '') : '/assets/_base/';
  var L = {
    en: { ok: 'OK', cancel: 'Cancel', close: 'Close', confirm: 'Please confirm', success: 'Done', error: 'Something went wrong', warn: 'Please check', info: 'Notice', working: 'Working…' },
    fr: { ok: 'OK', cancel: 'Annuler', close: 'Fermer', confirm: 'Veuillez confirmer', success: 'Terminé', error: 'Une erreur est survenue', warn: 'À vérifier', info: 'Information', working: 'Traitement en cours…' },
    ar: { ok: 'حسنا', cancel: 'إلغاء', close: 'إغلاق', confirm: 'يرجى التأكيد', success: 'تم', error: 'حدث خطأ', warn: 'يرجى التحقق', info: 'إشعار', working: 'جارٍ العمل…' }
  };
  function tx(k) { var l = (root.lang || 'en').slice(0, 2); return (L[l] || L.en)[k] || L.en[k] || ''; }

  var ICON = {
    ok: '<svg viewBox="0 0 52 52" aria-hidden="true"><circle class="w5-ring" cx="26" cy="26" r="23"/><path class="w5-tick" d="M15 27l8 8 15-17"/></svg>',
    error: '<svg viewBox="0 0 52 52" aria-hidden="true"><circle class="w5-ring" cx="26" cy="26" r="23"/><path class="w5-tick" d="M18 18l16 16M34 18L18 34"/></svg>',
    warn: '<svg viewBox="0 0 52 52" aria-hidden="true"><path class="w5-ring" d="M26 5L49 45H3z"/><path class="w5-tick" d="M26 20v12M26 38v1"/></svg>',
    info: '<svg viewBox="0 0 52 52" aria-hidden="true"><circle class="w5-ring" cx="26" cy="26" r="23"/><path class="w5-tick" d="M26 23v14M26 15v1"/></svg>',
    question: '<svg viewBox="0 0 52 52" aria-hidden="true"><circle class="w5-ring" cx="26" cy="26" r="23"/><path class="w5-tick" d="M19 20c0-4 3-6 7-6s7 2 7 6c0 5-7 5-7 10M26 38v1"/></svg>'
  };
  function kindOf(k) { k = String(k || 'info'); return k === 'success' ? 'ok' : (ICON[k] ? k : 'info'); }
  function el(tag, cls, html) { var e = doc.createElement(tag); if (cls) e.className = cls; if (html != null) e.innerHTML = html; return e; }
  function txt(tag, cls, s) { var e = doc.createElement(tag); if (cls) e.className = cls; e.textContent = s; return e; }

  /* ---------- toasts ---------- */
  var host = null;
  function getHost() {
    if (host && host.isConnected) return host;
    host = el('div', 'w5-toasts'); host.setAttribute('popover', 'manual'); host.setAttribute('aria-live', 'polite');
    doc.body.appendChild(host);
    return host;
  }
  function raise(h) { /* the popover layer sits above an open <dialog>, so a toast is never hidden behind a modal */
    if (!h.showPopover) return;
    try { if (h.matches(':popover-open')) h.hidePopover(); h.showPopover(); } catch (e) {}
  }
  function toast(kind, message, o) {
    o = o || {}; kind = kindOf(kind);
    var h = getHost(), ms = o.ms || (kind === 'ok' || kind === 'info' ? 5200 : 9000);
    var t = el('div', 'w5-toast w5-k-' + kind); t.setAttribute('role', kind === 'error' || kind === 'warn' ? 'alert' : 'status');
    t.style.setProperty('--w5-ms', ms + 'ms');
    t.appendChild(el('span', 'w5-ico', ICON[kind]));
    var b = el('div', 'w5-body'); b.appendChild(txt('p', 'w5-t', o.title || tx(kind === 'ok' ? 'success' : kind))); b.appendChild(txt('p', 'w5-m', String(message == null ? '' : message)));
    t.appendChild(b);
    var x = el('button', 'w5-x', '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>'); x.type = 'button'; x.setAttribute('aria-label', tx('close'));
    t.appendChild(x); t.appendChild(el('i', 'w5-bar'));
    h.insertBefore(t, h.firstChild); raise(h);
    var timer, left = ms, t0 = Date.now(), gone = false;
    function close() {
      if (gone) return; gone = true; clearTimeout(timer); t.classList.add('is-out');
      setTimeout(function () { if (t.parentNode) t.parentNode.removeChild(t); if (!h.children.length && h.hidePopover) { try { h.hidePopover(); } catch (e) {} } }, 260);
    }
    function arm() { t0 = Date.now(); timer = setTimeout(close, left); t.classList.remove('is-paused'); }
    function pause() { clearTimeout(timer); left -= Date.now() - t0; t.classList.add('is-paused'); }
    t.addEventListener('mouseenter', pause); t.addEventListener('mouseleave', function () { if (!gone) arm(); });
    t.addEventListener('focusin', pause); t.addEventListener('focusout', function () { if (!gone) arm(); });
    x.addEventListener('click', close);
    arm();
    while (h.children.length > 4) { var last = h.lastElementChild; if (last) h.removeChild(last); }
    return { close: close };
  }

  /* ---------- dialogs ---------- */
  function build(o) {
    var kind = kindOf(o.kind), d = el('dialog', 'w5-dlg w5-k-' + kind);
    d.setAttribute('aria-labelledby', 'w5-dt'); if (o.text) d.setAttribute('aria-describedby', 'w5-dd');
    var card = el('div', 'w5-card');
    var brand = el('div', 'w5-brand'); var img = el('img'); img.src = base + 'images/favicon.svg'; img.alt = ''; img.width = 22; img.height = 22; brand.appendChild(img); brand.appendChild(txt('span', '', 'W5D'));
    card.appendChild(brand);
    card.appendChild(el('div', 'w5-ico w5-ico-lg', o.noIcon ? '' : ICON[o.icon || kind]));
    var h = txt('h2', 'w5-title', o.title || tx(kind === 'ok' ? 'success' : kind)); h.id = 'w5-dt'; card.appendChild(h);
    if (o.text) { var p = txt('p', 'w5-text', o.text); p.id = 'w5-dd'; card.appendChild(p); }
    if (o.node) card.appendChild(o.node);
    var row = el('div', 'w5-actions'); card.appendChild(row);
    d.appendChild(card);
    return { d: d, row: row, title: h, card: card };
  }
  function show(d, locked) {
    doc.body.appendChild(d);
    if (d.showModal) d.showModal(); else d.setAttribute('open', '');
    requestAnimationFrame(function () { d.classList.add('is-in'); });
    if (!locked) d.addEventListener('click', function (e) { if (e.target === d) d.close(); });
  }
  function dispose(d) { d.classList.remove('is-in'); setTimeout(function () { if (d.parentNode) d.parentNode.removeChild(d); }, 220); }
  function btn(label, cls, onClick) { var b = txt('button', cls, label); b.type = 'button'; b.addEventListener('click', onClick); return b; }

  function alertBox(o) {
    o = o || {};
    return new Promise(function (resolve) {
      var u = build(o), ok = btn(o.ok || tx('ok'), 'w5-btn w5-btn-main', function () { u.d.close(); });
      u.row.appendChild(ok);
      u.d.addEventListener('close', function () { dispose(u.d); resolve(); });
      show(u.d); ok.focus();
    });
  }
  function confirmBox(o) {
    o = o || {};
    return new Promise(function (resolve) {
      var yes = false, u = build({ kind: o.danger ? 'warn' : 'question', title: o.title || tx('confirm'), text: o.text, node: o.node });
      var cancel = btn(o.cancel || tx('cancel'), 'w5-btn w5-btn-ghost', function () { u.d.close(); });
      var ok = btn(o.ok || tx('ok'), 'w5-btn w5-btn-main' + (o.danger ? ' is-danger' : ''), function () { yes = true; u.d.close(); });
      u.row.appendChild(cancel); u.row.appendChild(ok);
      u.d.addEventListener('close', function () { dispose(u.d); resolve(yes); });
      show(u.d); (o.danger ? cancel : ok).focus();
    });
  }
  /* A dialog with a bar. controller: set(percent, text), done(kind, title, text, {node}), close() */
  function progress(o) {
    o = o || {};
    var bar = el('div', 'w5-prog'); bar.setAttribute('role', 'progressbar'); bar.setAttribute('aria-valuemin', '0'); bar.setAttribute('aria-valuemax', '100'); bar.setAttribute('aria-valuenow', '0');
    var fill = el('i'); bar.appendChild(fill);
    var line = txt('p', 'w5-prog-line', ''); var wrap = el('div', 'w5-prog-wrap'); wrap.appendChild(bar); wrap.appendChild(line);
    var u = build({ kind: 'info', icon: 'info', noIcon: true, title: o.title || tx('working'), text: o.text, node: wrap });
    u.card.classList.add('is-working'); var spin = el('div', 'w5-spin'); u.card.insertBefore(spin, u.title);
    var closed = false;
    u.d.addEventListener('cancel', function (e) { if (!closed && !u.d.hasAttribute('data-done')) e.preventDefault(); });
    show(u.d, true);
    return {
      set: function (pct, text) { pct = Math.max(0, Math.min(100, pct)); fill.style.transform = 'scaleX(' + (pct / 100) + ')'; bar.setAttribute('aria-valuenow', String(Math.round(pct))); if (text != null) line.textContent = text; },
      done: function (kind, title, text, extra) {
        kind = kindOf(kind); u.d.setAttribute('data-done', '1'); u.d.className = 'w5-dlg is-in w5-k-' + kind; u.card.classList.remove('is-working');
        if (spin.parentNode) spin.parentNode.removeChild(spin);
        var ico = u.card.querySelector('.w5-ico-lg'); if (ico) ico.innerHTML = ICON[kind];
        u.title.textContent = title || tx(kind === 'ok' ? 'success' : kind);
        wrap.textContent = ''; if (text) wrap.appendChild(txt('p', 'w5-text', text)); if (extra && extra.node) wrap.appendChild(extra.node);
        u.row.textContent = '';
        var okb = btn((extra && extra.ok) || tx('ok'), 'w5-btn w5-btn-main', function () { u.d.close(); });
        u.row.appendChild(okb); okb.focus();
        return new Promise(function (res) { u.d.addEventListener('close', function () { closed = true; dispose(u.d); res(); }); });
      },
      close: function () { closed = true; u.d.setAttribute('data-done', '1'); try { u.d.close(); } catch (e) {} dispose(u.d); }
    };
  }

  /* ---------- server notices -> toasts ---------- */
  function flashes(scope) {
    var list = Array.prototype.slice.call((scope || doc).querySelectorAll('[data-swal-flash]'));
    list.forEach(function (n, i) {
      var msg = (n.textContent || '').replace(/\s+/g, ' ').trim(), kind = n.getAttribute('data-kind') || 'info';
      n.parentNode && n.parentNode.removeChild(n);
      if (msg) setTimeout(function () { toast(kind, msg); }, 120 + i * 220);
    });
  }

  /* ---------- confirmations: data-confirm on a form or on its submit button ---------- */
  doc.addEventListener('submit', function (e) {
    var f = e.target; if (!f || f.tagName !== 'FORM' || f._w5ok) return;
    var s = e.submitter, text = (s && s.getAttribute && s.getAttribute('data-confirm')) || f.getAttribute('data-confirm');
    if (!text) return;
    e.preventDefault();
    confirmBox({ text: text, danger: true, ok: (s && s.getAttribute('data-confirm-ok')) || f.getAttribute('data-confirm-ok') || undefined }).then(function (yes) {
      if (!yes) return;
      f._w5ok = true;
      try { if (f.requestSubmit) f.requestSubmit(s || undefined); else f.submit(); } catch (x) { f.submit(); }
      setTimeout(function () { f._w5ok = false; }, 400);
    });
  }, true);

  window.W5Swal = { toast: toast, alert: alertBox, confirm: confirmBox, progress: progress, flashes: flashes, t: tx };
  function ready() { flashes(doc); }
  if (doc.readyState === 'loading') doc.addEventListener('DOMContentLoaded', ready); else ready();
  doc.addEventListener('w5d:enhance', function (e) { flashes(e.target || doc); });
})();
