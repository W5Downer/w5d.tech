/* forms.js — smart, dependency-free inputs (CSP: external file, no inline handlers).
 * Every enhancement is progressive: without JS the plain <input> keeps working and the server validates again.
 *  - phone  : input[type=tel] -> flag picker (searchable, keyboard) + national number, E.164 value, country auto-detected,
 *             remembered on this device (localStorage w5d-phone) so it is asked once
 *  - email  : trim/lowercase + "did you mean gmail.com?" hint
 *  - draft  : form[data-draft] is auto-saved locally (never passwords, codes, keys, references) and offered back
 *  - password: show/hide + strength meter (new-password fields)
 *  - selects: macro work -> service dependency (all service selects follow), search box on long lists
 *  - number : +/- steppers (input[data-stepper]);  date chips (input[data-date-chips]);  data-format="upper|words|digits"
 */
(function () {
  'use strict';
  var doc = document, lang = (doc.documentElement.lang || 'en').slice(0, 2);
  var $ = function (s, r) { return (r || doc).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || doc).querySelectorAll(s)); };
  var T = {
    en: { bad: 'Enter a valid phone number for this country.', dym: 'Did you mean', show: 'Show', hide: 'Hide', restored: 'We restored what you had typed.', clear: 'Start over', country: 'Country code', weak: 'Weak', fair: 'Fair', good: 'Good', strong: 'Strong', plus: 'Increase', minus: 'Decrease', today: 'Today', tomorrow: 'Tomorrow', monday: 'Next Monday', next: 'Next month' },
    fr: { bad: 'Saisissez un numéro valide pour ce pays.', dym: 'Vouliez-vous dire', show: 'Afficher', hide: 'Masquer', restored: 'Nous avons restauré votre saisie.', clear: 'Recommencer', country: 'Indicatif du pays', weak: 'Faible', fair: 'Moyen', good: 'Bon', strong: 'Fort', plus: 'Augmenter', minus: 'Diminuer', today: 'Aujourd’hui', tomorrow: 'Demain', monday: 'Lundi prochain', next: 'Mois prochain' },
    ar: { bad: 'أدخل رقم هاتف صالحا لهذه الدولة.', dym: 'هل تقصد', show: 'إظهار', hide: 'إخفاء', restored: 'استعدنا ما كتبته.', clear: 'ابدأ من جديد', country: 'رمز الدولة', weak: 'ضعيفة', fair: 'متوسطة', good: 'جيدة', strong: 'قوية', plus: 'زيادة', minus: 'إنقاص', today: 'اليوم', tomorrow: 'غدا', monday: 'الاثنين القادم', next: 'الشهر القادم' }
  };
  var L = T[lang] || T.en;

  /* ---------- phone ---------- */
  // iso, dial code, min/max national digits, grouping
  var C = [['TN', '216', 8, 8, [2, 3, 3]], ['FR', '33', 9, 9, [1, 2, 2, 2, 2]], ['DZ', '213', 9, 9, [3, 2, 2, 2]], ['MA', '212', 9, 9, [3, 2, 2, 2]], ['LY', '218', 9, 10, [2, 3, 4]], ['EG', '20', 10, 10, [3, 3, 4]],
    ['SA', '966', 9, 9, [2, 3, 4]], ['AE', '971', 9, 9, [2, 3, 4]], ['QA', '974', 8, 8, [4, 4]], ['KW', '965', 8, 8, [4, 4]], ['BH', '973', 8, 8, [4, 4]], ['OM', '968', 8, 8, [4, 4]], ['JO', '962', 9, 9, [1, 4, 4]],
    ['LB', '961', 7, 8, [2, 3, 3]], ['TR', '90', 10, 10, [3, 3, 4]], ['DE', '49', 10, 11, [3, 4, 4]], ['IT', '39', 9, 10, [3, 3, 4]], ['ES', '34', 9, 9, [3, 3, 3]], ['PT', '351', 9, 9, [3, 3, 3]], ['BE', '32', 8, 9, [3, 2, 2, 2]],
    ['NL', '31', 9, 9, [1, 4, 4]], ['CH', '41', 9, 9, [2, 3, 2, 2]], ['SE', '46', 9, 9, [2, 3, 2, 2]], ['GB', '44', 10, 10, [4, 6]], ['IE', '353', 8, 9, [2, 3, 4]], ['US', '1', 10, 10, [3, 3, 4]], ['CA', '1', 10, 10, [3, 3, 4]],
    ['SN', '221', 9, 9, [2, 3, 2, 2]], ['CI', '225', 10, 10, [2, 2, 2, 2, 2]], ['ML', '223', 8, 8, [2, 2, 2, 2]], ['MR', '222', 8, 8, [2, 2, 2, 2]], ['SD', '249', 9, 9, [2, 3, 4]], ['PS', '970', 9, 9, [3, 3, 3]], ['IQ', '964', 10, 10, [3, 3, 4]], ['IN', '91', 10, 10, [5, 5]], ['CN', '86', 11, 11, [3, 4, 4]], ['BR', '55', 10, 11, [2, 5, 4]]];
  var byIso = {}; C.forEach(function (c) { byIso[c[0]] = c; });
  var TZ = { 'Africa/Tunis': 'TN', 'Europe/Paris': 'FR', 'Africa/Algiers': 'DZ', 'Africa/Casablanca': 'MA', 'Africa/Tripoli': 'LY', 'Africa/Cairo': 'EG', 'Asia/Riyadh': 'SA', 'Asia/Dubai': 'AE', 'Asia/Qatar': 'QA', 'Asia/Kuwait': 'KW', 'Asia/Bahrain': 'BH', 'Asia/Muscat': 'OM', 'Asia/Amman': 'JO', 'Asia/Beirut': 'LB', 'Europe/Istanbul': 'TR', 'Europe/Berlin': 'DE', 'Europe/Rome': 'IT', 'Europe/Madrid': 'ES', 'Europe/Lisbon': 'PT', 'Europe/Brussels': 'BE', 'Europe/Amsterdam': 'NL', 'Europe/Zurich': 'CH', 'Europe/Stockholm': 'SE', 'Europe/London': 'GB', 'Europe/Dublin': 'IE', 'America/New_York': 'US', 'America/Chicago': 'US', 'America/Los_Angeles': 'US', 'America/Toronto': 'CA', 'Africa/Dakar': 'SN', 'Africa/Abidjan': 'CI', 'Africa/Khartoum': 'SD', 'Asia/Baghdad': 'IQ', 'Asia/Kolkata': 'IN', 'Asia/Shanghai': 'CN', 'America/Sao_Paulo': 'BR' };
  function detectIso(def) {
    var tz = ''; try { tz = Intl.DateTimeFormat().resolvedOptions().timeZone || ''; } catch (e) {}
    if (TZ[tz]) return TZ[tz];
    var loc = (navigator.languages && navigator.languages[0]) || navigator.language || '', m = loc.match(/[-_]([A-Za-z]{2})$/);
    if (m && byIso[m[1].toUpperCase()]) return m[1].toUpperCase();
    return byIso[def] ? def : 'TN';
  }
  function byDial(digits) { // longest dial-code prefix; +1 prefers US
    for (var n = 3; n >= 1; n--) { var p = digits.slice(0, n); for (var i = 0; i < C.length; i++) if (C[i][1] === p) return C[i]; }
    return null;
  }
  function regionName(iso) { try { return new Intl.DisplayNames([lang], { type: 'region' }).of(iso) || iso; } catch (e) { return iso; } }
  function group(d, pat) { var out = [], i = 0; for (var k = 0; k < pat.length && i < d.length; k++) { out.push(d.substr(i, pat[k])); i += pat[k]; } if (i < d.length) out.push(d.slice(i)); return out.join(' '); }

  var PH = ({
    en: { search: 'Search a country', none: 'No country found', saved: 'Filled in from this device.', forget: 'Not mine: remove it' },
    fr: { search: 'Rechercher un pays', none: 'Aucun pays trouvé', saved: 'Rempli depuis cet appareil.', forget: 'Ce n’est pas moi : l’effacer' },
    ar: { search: 'ابحث عن دولة', none: 'لا توجد دولة مطابقة', saved: 'مُلئ من هذا الجهاز.', forget: 'ليس رقمي: احذفه' }
  })[lang] || null;
  PH = PH || { search: 'Search a country', none: 'No country found', saved: 'Filled in from this device.', forget: 'Not mine: remove it' };
  var PHKEY = 'w5d-phone', phSeq = 0;

  function phone(src) {
    if (src.getAttribute('data-phone-ready')) return;
    src.setAttribute('data-phone-ready', '1');
    var def = src.getAttribute('data-phone-default') || 'TN', flags = (src.getAttribute('data-flags') || '').replace(/\/$/, ''), id = 'ph-' + (++phSeq);
    var flagUrl = function (iso) { return flags + '/' + iso.toLowerCase() + '.svg'; };
    var wrap = doc.createElement('div'); wrap.className = 'ph-wrap'; wrap.setAttribute('dir', 'ltr');
    var box = doc.createElement('div'); box.className = 'ph-cc';
    var btn = doc.createElement('button'); btn.type = 'button'; btn.className = 'field ph-btn'; btn.setAttribute('aria-haspopup', 'listbox'); btn.setAttribute('aria-expanded', 'false'); btn.setAttribute('aria-controls', id + '-pop');
    var bimg = doc.createElement('img'); bimg.className = 'ph-flag'; bimg.alt = ''; bimg.width = 24; bimg.height = 18; bimg.decoding = 'async';
    var chev = doc.createElement('span'); chev.className = 'ph-chev'; chev.setAttribute('aria-hidden', 'true');
    btn.appendChild(bimg); btn.appendChild(chev);
    var pop = doc.createElement('div'); pop.className = 'ph-pop'; pop.id = id + '-pop'; pop.hidden = true; pop.setAttribute('dir', doc.documentElement.getAttribute('dir') || 'ltr');
    var q = doc.createElement('input'); q.type = 'search'; q.className = 'ph-q'; q.placeholder = PH.search; q.setAttribute('aria-label', PH.search); q.setAttribute('autocomplete', 'off'); q.setAttribute('role', 'combobox'); q.setAttribute('aria-expanded', 'true'); q.setAttribute('aria-controls', id + '-list'); q.setAttribute('enterkeyhint', 'done');
    var ul = doc.createElement('ul'); ul.className = 'ph-list'; ul.id = id + '-list'; ul.setAttribute('role', 'listbox'); ul.setAttribute('aria-label', L.country);
    var none = doc.createElement('li'); none.className = 'ph-none'; none.setAttribute('role', 'presentation'); none.textContent = PH.none; none.hidden = true;
    var items = C.slice().sort(function (a, b) { return a[0] === def ? -1 : b[0] === def ? 1 : regionName(a[0]).localeCompare(regionName(b[0]), lang); }).map(function (c) {
      var li = doc.createElement('li'); li.className = 'ph-opt'; li.id = id + '-' + c[0]; li.setAttribute('role', 'option'); li.setAttribute('data-iso', c[0]); li.setAttribute('aria-selected', 'false');
      var im = doc.createElement('img'); im.className = 'ph-flag'; im.alt = ''; im.width = 24; im.height = 18; im.loading = 'lazy'; im.decoding = 'async'; im.src = flagUrl(c[0]);
      var nm = doc.createElement('span'); nm.textContent = regionName(c[0]);
      var dl = doc.createElement('span'); dl.className = 'ph-dial'; dl.textContent = '+' + c[1];
      li.appendChild(im); li.appendChild(nm); li.appendChild(dl);
      li._k = (regionName(c[0]) + ' ' + c[0] + ' ' + c[1]).toLowerCase();
      ul.appendChild(li); return li;
    });
    ul.appendChild(none);
    pop.appendChild(q); pop.appendChild(ul); box.appendChild(btn); box.appendChild(pop);
    var vis = doc.createElement('input'); vis.type = 'tel'; vis.className = 'field ph-num'; vis.id = src.id; vis.setAttribute('inputmode', 'tel'); vis.setAttribute('autocomplete', 'tel-national'); vis.setAttribute('dir', 'ltr');
    if (src.required) vis.required = true;
    if (src.readOnly) { vis.readOnly = true; btn.disabled = true; }
    src.removeAttribute('id'); src.removeAttribute('required'); src.type = 'hidden';
    src.parentNode.insertBefore(wrap, src); wrap.appendChild(box); wrap.appendChild(vis); wrap.appendChild(src);
    var cur = byIso[detectIso(def)], active = null;
    function digits(s) { return (s || '').replace(/\D+/g, ''); }
    function sync() {
      var d = digits(vis.value);
      if (d.length) src.value = '+' + cur[1] + d; else src.value = '';
      var ok = !d.length || (d.length >= cur[2] && d.length <= cur[3]);
      vis.setCustomValidity(ok ? '' : L.bad); vis.setAttribute('aria-invalid', ok ? 'false' : 'true');
      src.dispatchEvent(new Event('change', { bubbles: true }));
    }
    function setCountry(c) {
      cur = c; bimg.src = flagUrl(c[0]); btn.setAttribute('data-iso', c[0]);
      var label = regionName(c[0]) + ' +' + c[1];
      btn.setAttribute('aria-label', L.country + ': ' + label); btn.title = label;
      vis.placeholder = group(('2012345678901').slice(0, c[2]), c[4]);
      items.forEach(function (li) { li.setAttribute('aria-selected', li.getAttribute('data-iso') === c[0] ? 'true' : 'false'); });
    }
    function visible() { return items.filter(function (li) { return !li.hidden; }); }
    function setActive(li) {
      if (active) active.classList.remove('is-active');
      active = li; if (li) { li.classList.add('is-active'); q.setAttribute('aria-activedescendant', li.id); li.scrollIntoView({ block: 'nearest' }); } else q.removeAttribute('aria-activedescendant');
    }
    function filter() {
      var t = q.value.trim().toLowerCase().replace(/^\+/, ''), n = 0;
      items.forEach(function (li) { var show = !t || li._k.indexOf(t) >= 0; li.hidden = !show; if (show) n++; });
      none.hidden = n > 0; setActive(visible()[0] || null);
    }
    function open() {
      if (btn.disabled) return;
      pop.hidden = false; btn.setAttribute('aria-expanded', 'true'); q.value = ''; filter();
      setActive(items.filter(function (li) { return li.getAttribute('data-iso') === cur[0]; })[0]); q.focus();
      try { pop.scrollIntoView({ block: 'nearest' }); } catch (e) { /* old browser: the list still works */ }
    }
    function close(back) { if (pop.hidden) return; pop.hidden = true; btn.setAttribute('aria-expanded', 'false'); if (back) btn.focus(); }
    function choose(li) { if (!li) return; setCountry(byIso[li.getAttribute('data-iso')]); close(false); take(vis.value); vis.focus(); }
    function take(raw) { // a typed/pasted number: + or 00 prefix selects the country, leading trunk 0 is dropped
      var s = (raw || '').trim(), intl = /^(\+|00)/.test(s), d = digits(s);
      if (intl) { d = s.charAt(0) === '+' ? d : d.slice(2); var c = byDial(d); if (c) { setCountry(c); d = d.slice(c[1].length); } }
      else d = d.replace(/^0+/, '');
      d = d.slice(0, cur[3]); vis.value = group(d, cur[4]); sync();
    }
    btn.setAttribute('aria-expanded', 'false');
    btn.addEventListener('click', function () { if (pop.hidden) open(); else close(true); });
    btn.addEventListener('keydown', function (e) { if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); open(); } });
    q.addEventListener('input', filter);
    q.addEventListener('keydown', function (e) {
      var v = visible(), i = v.indexOf(active);
      if (e.key === 'ArrowDown') { e.preventDefault(); setActive(v[Math.min(v.length - 1, i + 1)] || null); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(v[Math.max(0, i - 1)] || null); }
      else if (e.key === 'Home') { e.preventDefault(); setActive(v[0] || null); }
      else if (e.key === 'End') { e.preventDefault(); setActive(v[v.length - 1] || null); }
      else if (e.key === 'Enter') { e.preventDefault(); choose(active); }
      else if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); close(true); }
      else if (e.key === 'Tab') close(false);
    });
    ul.addEventListener('click', function (e) { var li = e.target.closest ? e.target.closest('.ph-opt') : null; if (li) choose(li); });
    ul.addEventListener('mousemove', function (e) { var li = e.target.closest ? e.target.closest('.ph-opt') : null; if (li && li !== active) setActive(li); });
    doc.addEventListener('click', function (e) { if (!pop.hidden && !box.contains(e.target)) close(false); });

    // Ask once: a number typed in one form is offered, editable, in the next one (this device only; never sent anywhere by this script).
    var initial = src.value || src.getAttribute('value') || '', fromStore = false;
    if (!initial && !src.readOnly) {
      try { initial = localStorage.getItem(PHKEY) || ''; } catch (e) { initial = ''; }
      if (initial && /gsm/.test(src.name || '') && !/^\+216/.test(initial)) initial = ''; // wallet fields are Tunisian numbers only
      fromStore = !!initial;
    }
    if (initial) take(initial); else setCountry(cur);
    if (fromStore && src.value) {
      var note = doc.createElement('p'); note.className = 'fld-hint ph-note'; note.setAttribute('role', 'status'); note.textContent = PH.saved + ' ';
      var fb = doc.createElement('button'); fb.type = 'button'; fb.className = 'btn-link'; fb.textContent = PH.forget; note.appendChild(fb);
      wrap.parentNode.insertBefore(note, wrap.nextSibling);
      fb.addEventListener('click', function () { try { localStorage.removeItem(PHKEY); } catch (e) {} vis.value = ''; take(''); note.hidden = true; vis.focus(); });
      vis.addEventListener('input', function () { note.hidden = true; });
    }
    if (src.form && !src.readOnly) src.form.addEventListener('submit', function () {
      if (src.value && !vis.validationMessage) { try { localStorage.setItem(PHKEY, src.value); } catch (e) {} }
    });
    vis.addEventListener('input', function () { take(vis.value); });
    vis.addEventListener('paste', function (e) { var t = (e.clipboardData || window.clipboardData); if (!t) return; e.preventDefault(); take(t.getData('text')); });
    src.addEventListener('w5d:set', function () { take(src.value); });
  }

  /* ---------- email ---------- */
  var DOM = ['gmail.com', 'yahoo.com', 'yahoo.fr', 'hotmail.com', 'hotmail.fr', 'outlook.com', 'outlook.fr', 'live.com', 'icloud.com', 'topnet.tn', 'planet.tn', 'gnet.tn', 'w5d.tech'];
  function lev(a, b) { var m = [], i, j; for (i = 0; i <= a.length; i++) m[i] = [i]; for (j = 0; j <= b.length; j++) m[0][j] = j; for (i = 1; i <= a.length; i++) for (j = 1; j <= b.length; j++) m[i][j] = Math.min(m[i - 1][j] + 1, m[i][j - 1] + 1, m[i - 1][j - 1] + (a[i - 1] === b[j - 1] ? 0 : 1)); return m[a.length][b.length]; }
  function email(inp) {
    if (inp.getAttribute('data-email-ready') || inp.readOnly) return;
    inp.setAttribute('data-email-ready', '1');
    inp.setAttribute('autocapitalize', 'off'); inp.setAttribute('spellcheck', 'false');
    var hint = doc.createElement('p'); hint.className = 'fld-hint'; hint.hidden = true; hint.setAttribute('role', 'status'); inp.parentNode.appendChild(hint);
    inp.addEventListener('blur', function () {
      inp.value = inp.value.trim().toLowerCase(); hint.hidden = true;
      var at = inp.value.lastIndexOf('@'); if (at < 1) return;
      var d = inp.value.slice(at + 1), best = null, bd = 3;
      if (!d || DOM.indexOf(d) >= 0) return;
      DOM.forEach(function (x) { var k = lev(d, x); if (k < bd && k > 0) { bd = k; best = x; } });
      if (best && bd <= 2) {
        var fix = inp.value.slice(0, at + 1) + best;
        hint.textContent = L.dym + ' '; var b = doc.createElement('button'); b.type = 'button'; b.className = 'btn-link'; b.textContent = fix + ' ?'; hint.appendChild(b); hint.hidden = false;
        b.addEventListener('click', function () { inp.value = fix; hint.hidden = true; inp.dispatchEvent(new Event('input', { bubbles: true })); inp.focus(); });
      }
    });
  }

  /* ---------- password ---------- */
  function score(p) { var s = 0; if (p.length >= 10) s++; if (p.length >= 14) s++; if (/[a-z]/.test(p) && /[A-Z]/.test(p)) s++; if (/\d/.test(p)) s++; if (/[^A-Za-z0-9]/.test(p)) s++; return Math.min(4, Math.max(p.length ? 1 : 0, s - (p.length < 8 ? 1 : 0))); }
  function password(inp) {
    if (inp.getAttribute('data-pw-ready')) return; inp.setAttribute('data-pw-ready', '1');
    var wrap = doc.createElement('div'); wrap.className = 'pw-wrap'; inp.parentNode.insertBefore(wrap, inp); wrap.appendChild(inp);
    var b = doc.createElement('button'); b.type = 'button'; b.className = 'pw-toggle'; b.textContent = L.show; b.setAttribute('aria-pressed', 'false'); wrap.appendChild(b);
    b.addEventListener('click', function () { var show = inp.type === 'password'; inp.type = show ? 'text' : 'password'; b.textContent = show ? L.hide : L.show; b.setAttribute('aria-pressed', show ? 'true' : 'false'); });
    if ((inp.getAttribute('autocomplete') || '') === 'new-password') {
      var m = doc.createElement('div'); m.className = 'pw-meter'; m.setAttribute('aria-live', 'polite'); m.innerHTML = '<i></i><i></i><i></i><i></i><span></span>'; wrap.parentNode.insertBefore(m, wrap.nextSibling);
      var names = [, L.weak, L.fair, L.good, L.strong];
      inp.addEventListener('input', function () { var s = score(inp.value); m.setAttribute('data-s', s); m.lastChild.textContent = s ? names[s] : ''; });
    }
  }

  /* ---------- number stepper / date chips / formatting ---------- */
  function stepper(inp) {
    if (inp.getAttribute('data-step-ready')) return; inp.setAttribute('data-step-ready', '1');
    var w = doc.createElement('div'); w.className = 'stp-wrap'; inp.parentNode.insertBefore(w, inp);
    var mk = function (t, label, d) { var b = doc.createElement('button'); b.type = 'button'; b.className = 'stp-btn'; b.textContent = t; b.setAttribute('aria-label', label); b.addEventListener('click', function () { if (inp.readOnly) return; var v = parseFloat(inp.value || inp.min || '0') + d * (parseFloat(inp.step) || 1), lo = inp.min !== '' ? parseFloat(inp.min) : -Infinity, hi = inp.max !== '' ? parseFloat(inp.max) : Infinity; inp.value = Math.max(lo, Math.min(hi, v)); inp.dispatchEvent(new Event('input', { bubbles: true })); }); return b; };
    w.appendChild(mk('−', L.minus, -1)); w.appendChild(inp); w.appendChild(mk('+', L.plus, 1));
  }
  function ymd(d) { var z = function (n) { return (n < 10 ? '0' : '') + n; }; return d.getFullYear() + '-' + z(d.getMonth() + 1) + '-' + z(d.getDate()); }
  function dateChips(inp) {
    if (inp.getAttribute('data-chips-ready')) return; inp.setAttribute('data-chips-ready', '1');
    var box = doc.createElement('div'); box.className = 'chips'; var t = new Date(); t.setHours(12, 0, 0, 0);
    var mon = new Date(t); mon.setDate(t.getDate() + ((8 - t.getDay()) % 7 || 7)); var nm = new Date(t.getFullYear(), t.getMonth() + 1, 1, 12);
    [[L.today, t], [L.tomorrow, new Date(t.getTime() + 864e5)], [L.monday, mon], [L.next, nm]].forEach(function (x) {
      if (inp.min && ymd(x[1]) < inp.min) return;
      var b = doc.createElement('button'); b.type = 'button'; b.className = 'chip'; b.textContent = x[0]; b.addEventListener('click', function () { inp.value = ymd(x[1]); inp.dispatchEvent(new Event('input', { bubbles: true })); mark(); }); box.appendChild(b);
    });
    function mark() { $$('.chip', box).forEach(function (b, i) { b.setAttribute('aria-pressed', 'false'); }); }
    inp.parentNode.appendChild(box);
  }
  function fmt(inp) {
    var k = inp.getAttribute('data-format');
    inp.addEventListener('input', function () {
      var v = inp.value, s = inp.selectionStart;
      if (k === 'upper') v = v.toUpperCase().replace(/\s+/g, '');
      else if (k === 'digits') v = v.replace(/\D+/g, '');
      else if (k === 'words') v = v.replace(/(^|[\s'’-])(\p{L})/gu, function (m, a, b) { return a + b.toUpperCase(); });
      if (v !== inp.value) { inp.value = v; try { inp.setSelectionRange(s, s); } catch (e) {} }
    });
  }

  /* ---------- drafts ---------- */
  var SKIP = /pass|token|csrf|key|txn|code|secret|iban|card|captcha|website|^ref$|_ref$|^current$/i;
  function draft(form) {
    if (form.getAttribute('data-draft-ready')) return; form.setAttribute('data-draft-ready', '1');
    var key = 'w5d-draft:' + location.pathname + ':' + (form.getAttribute('data-draft') || form.id || 'f'), ttl = 7 * 864e5, store;
    try { store = window.localStorage; store.getItem(key); } catch (e) { return; }
    var fields = function () { return $$('input,select,textarea', form).filter(function (f) { return f.name && !SKIP.test(f.name) && ['password', 'file', 'submit', 'button', 'hidden'].indexOf(f.type) < 0 || (f.type === 'hidden' && f.hasAttribute('data-phone-ready') && !SKIP.test(f.name)); }); };
    function save() {
      var o = {}; fields().forEach(function (f) { if (f.type === 'checkbox') o[f.name] = f.checked ? '1' : ''; else if (f.type === 'radio') { if (f.checked) o[f.name] = f.value; } else o[f.name] = f.value; });
      try { store.setItem(key, JSON.stringify({ t: Date.now(), v: o, s: form.getAttribute('data-step') || '' })); } catch (e) {}
    }
    var raw = null; try { raw = JSON.parse(store.getItem(key) || 'null'); } catch (e) {}
    if (raw && Date.now() - raw.t < ttl && raw.v) {
      var restored = 0;
      fields().forEach(function (f) {
        var v = raw.v[f.name]; if (v === undefined) return;
        if (f.type === 'checkbox') { if (!f.checked && v === '1') { f.checked = true; restored++; } return; }
        if (f.type === 'radio') { if (f.value === v && !f.checked && !$$('input[name="' + f.name + '"]:checked', form).length) { f.checked = true; restored++; } return; }
        if (f.readOnly || (f.value && f.value !== f.defaultValue) || (f.value && f.type !== 'select-one')) return;
        if (f.type === 'select-one') { if (f.selectedIndex > 0 || !v) return; }
        f.value = v; restored++;
        f.dispatchEvent(new Event(f.hasAttribute('data-phone-ready') ? 'w5d:set' : 'input', { bubbles: true }));
      });
      if (restored) {
        var bar = doc.createElement('p'); bar.className = 'draft-bar'; bar.setAttribute('role', 'status'); bar.textContent = L.restored + ' ';
        var b = doc.createElement('button'); b.type = 'button'; b.className = 'btn-link'; b.textContent = L.clear; bar.appendChild(b); form.insertBefore(bar, form.firstChild);
        b.addEventListener('click', function () { try { store.removeItem(key); } catch (e) {} location.reload(); });
      }
    }
    var t; form.addEventListener('input', function () { clearTimeout(t); t = setTimeout(save, 400); }); form.addEventListener('change', function () { clearTimeout(t); t = setTimeout(save, 400); });
    form.addEventListener('submit', function () { try { store.removeItem(key); } catch (e) {} });
  }

  /* ---------- image tool: drag-drop zone, size presets, click-to-select address fields (owner image library) ---------- */
  function dropzone(zone) {
    var input = $('[data-drop-input]', zone), list = $('[data-drop-list]', zone);
    if (!input) return;
    var show = function () {
      var f = input.files || [], n = f.length, kb = 0, i;
      for (i = 0; i < n; i++) kb += f[i].size;
      list.textContent = n ? n + ' · ' + (kb > 1048576 ? (kb / 1048576).toFixed(1) + ' MB' : Math.round(kb / 1024) + ' KB') + (n <= 4 ? ' · ' + Array.prototype.map.call(f, function (x) { return x.name; }).join(', ') : '') : '';
      zone.classList.toggle('has-files', !!n);
    };
    input.addEventListener('change', show);
    ['dragenter', 'dragover'].forEach(function (ev) { zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('is-over'); }); });
    ['dragleave', 'dragend', 'drop'].forEach(function (ev) { zone.addEventListener(ev, function () { zone.classList.remove('is-over'); }); });
    zone.addEventListener('drop', function (e) {
      e.preventDefault();
      var dt = e.dataTransfer; if (!dt || !dt.files || !dt.files.length) return;
      try { input.files = dt.files; } catch (x) { return; }   // very old browsers: the click-to-choose path still works
      show();
    });
    zone.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); } });
  }
  $$('[data-dropzone]').forEach(dropzone);
  $$('[data-preset]').forEach(function (b) {
    b.addEventListener('click', function () {
      var p = b.getAttribute('data-preset').split('x'), f = b.form || b.closest('form'); if (!f) return;
      var w = $('[data-size=w]', f), h = $('[data-size=h]', f); if (w) w.value = p[0]; if (h) h.value = p[1];
    });
  });
  $$('input[data-select-all]').forEach(function (i) { i.addEventListener('focus', function () { i.select(); }); });

  /* ---------- smart selects: dependent macro -> service + searchable long lists ---------- */
  var S = {
    en: { search: 'Search…', none: 'No match', macro: 'Macro work', any: 'All macro works', n: ' results', open: 'Open the list' },
    fr: { search: 'Rechercher…', none: 'Aucun résultat', macro: 'Macro-œuvre', any: 'Toutes les macro-œuvres', n: ' résultats', open: 'Ouvrir la liste' },
    ar: { search: 'ابحث…', none: 'لا توجد نتيجة', macro: 'العمل الكبير', any: 'كل الأعمال الكبرى', n: ' نتيجة', open: 'افتح القائمة' }
  };
  var SL = S[lang] || S.en;
  function norm(x) { x = String(x || '').toLowerCase(); try { x = x.normalize('NFD').replace(/[\u0300-\u036f\u064b-\u065f\u0640]/g, ''); } catch (e) {} return x.replace(/[أإآ]/g, 'ا').replace(/ى/g, 'ي').replace(/ة/g, 'ه'); }
  function fire(el, type) { el.dispatchEvent(new Event(type, { bubbles: true })); }
  function macroSelOf(scope) { return $('select[name="macro"], select[name="macro_slug"]', scope); }

  // Show only the services of the chosen macro work in EVERY service select of the form; keep a still-valid choice, else clear it.
  function filterServices(scope, macro) {
    $$('select[data-svc-select]', scope).forEach(function (sel) {
      var cur = sel.value, ok = false, first = null;
      $$('option', sel).forEach(function (o) {
        var m = o.getAttribute('data-macro');
        var show = !m || !macro || m === macro;      // options without data-macro (the blank "—") always stay
        o.hidden = !show; o.disabled = !show;
        if (show && o.value === cur) ok = true;
        if (show && !first && o.value !== '') first = o;
      });
      if (!ok) {
        var blank = $('option[value=""]', sel);
        sel.value = blank ? '' : (first ? first.value : '');
        fire(sel, 'change');
      }
      fire(sel, 'w5d:refresh');
    });
  }

  function dependent(scope) {
    if (scope.getAttribute('data-dep-ready')) return; scope.setAttribute('data-dep-ready', '1');
    var svcs = $$('select[data-svc-select]', scope); if (!svcs.length) return;
    var macroSel = macroSelOf(scope);
    if (!macroSel) {                                   // a service list alone: add its parent "Macro work" select (not submitted)
      var first = svcs[0], list; try { list = JSON.parse(first.getAttribute('data-macros') || '[]'); } catch (e) { list = []; }
      if (!list.length) return;
      var host = first.parentElement, wrap = doc.createElement('div'), id = (first.id || 'svc') + '-macro';
      wrap.className = (host && host.className || '').replace(/\bhas-error\b/, '').trim();
      var lab = doc.createElement('label'); lab.className = (host.querySelector('label') || {}).className || 'block text-sm font-medium mb-1'; lab.htmlFor = id; lab.textContent = SL.macro;
      macroSel = doc.createElement('select'); macroSel.className = 'field'; macroSel.id = id; macroSel.setAttribute('data-macro-parent', '1');
      var o0 = doc.createElement('option'); o0.value = ''; o0.textContent = SL.any; macroSel.appendChild(o0);
      list.forEach(function (m) { var o = doc.createElement('option'); o.value = m.slug; o.textContent = m.name; macroSel.appendChild(o); });
      var cm = (first.options[first.selectedIndex] || {}).getAttribute && first.options[first.selectedIndex].getAttribute('data-macro');
      if (cm) macroSel.value = cm;
      wrap.appendChild(lab); wrap.appendChild(macroSel); host.parentNode.insertBefore(wrap, host);
    }
    var sync = function () { filterServices(scope, macroSel.value); };
    macroSel.addEventListener('change', sync); macroSel.addEventListener('input', sync);
    svcs.forEach(function (sel) {                      // picking a service also settles the parent macro work (never the other way round silently)
      sel.addEventListener('change', function () {
        var o = sel.options[sel.selectedIndex], m = o && o.getAttribute('data-macro');
        if (m && macroSel.value !== m) { macroSel.value = m; fire(macroSel, 'w5d:refresh'); filterServices(scope, m); }
      });
    });
    sync();
  }

  // Long lists get a search box. The native <select> stays in the form (value, validation, draft); a small combobox drives it.
  var ssN = 0;
  function searchable(sel) {
    if (sel.getAttribute('data-ss-ready') || sel.multiple || sel.hasAttribute('data-nosearch') || sel.classList.contains('ph-cc')) return;
    if (sel.options.length <= 8 && !sel.hasAttribute('data-svc-select')) return;
    sel.setAttribute('data-ss-ready', '1'); var uid = 'ss' + (++ssN);
    var wrap = doc.createElement('div'); wrap.className = 'ss';
    var btn = doc.createElement('button'); btn.type = 'button'; btn.className = sel.className + ' ss-btn'; btn.id = uid + '-b';
    btn.setAttribute('aria-haspopup', 'listbox'); btn.setAttribute('aria-expanded', 'false'); btn.setAttribute('aria-controls', uid + '-l');
    var txt = doc.createElement('span'); txt.className = 'ss-val'; btn.appendChild(txt);
    var pan = doc.createElement('div'); pan.className = 'ss-panel'; pan.hidden = true;
    var q = doc.createElement('input'); q.type = 'search'; q.className = 'ss-q'; q.placeholder = SL.search; q.setAttribute('aria-label', SL.search); q.setAttribute('autocomplete', 'off'); q.setAttribute('autocapitalize', 'off'); q.spellcheck = false; q.setAttribute('role', 'combobox'); q.setAttribute('aria-controls', uid + '-l'); q.setAttribute('aria-expanded', 'true');
    var ul = doc.createElement('ul'); ul.className = 'ss-list'; ul.id = uid + '-l'; ul.setAttribute('role', 'listbox');
    var live = doc.createElement('p'); live.className = 'ss-live'; live.setAttribute('aria-live', 'polite');
    pan.appendChild(q); pan.appendChild(ul); pan.appendChild(live);
    sel.parentNode.insertBefore(wrap, sel); wrap.appendChild(sel); wrap.appendChild(btn); wrap.appendChild(pan);
    sel.classList.add('ss-native'); sel.tabIndex = -1; sel.setAttribute('aria-hidden', 'true');
    var items = [], cur = -1, isOpen = false;
    function label() { var o = sel.options[sel.selectedIndex]; txt.textContent = o ? o.textContent.trim() : ''; btn.classList.toggle('is-empty', !sel.value); }
    function build() {
      var term = norm(q.value).split(/\s+/).filter(Boolean); ul.textContent = ''; items = [];
      var rows = $$('option', sel).filter(function (o) { return !o.hidden && !o.disabled; }).map(function (o) { return { o: o, t: o.textContent.trim(), n: norm(o.textContent) }; });
      if (term.length) {
        rows = rows.filter(function (r) { return term.every(function (w) { return r.n.indexOf(w) >= 0; }); });
        rows.sort(function (a, b) { return (a.n.indexOf(term[0]) === 0 ? 0 : 1) - (b.n.indexOf(term[0]) === 0 ? 0 : 1); });
      }
      rows.slice(0, 300).forEach(function (r, i) {
        var li = doc.createElement('li'); li.setAttribute('role', 'option'); li.id = uid + '-o' + i; li.textContent = r.t; li.className = 'ss-opt'; li._o = r.o;
        if (r.o.value === sel.value) { li.setAttribute('aria-selected', 'true'); li.classList.add('is-on'); }
        li.addEventListener('mousedown', function (e) { e.preventDefault(); });
        li.addEventListener('click', function () { pick(r.o); });
        ul.appendChild(li); items.push(li);
      });
      live.textContent = rows.length ? (term.length ? rows.length + SL.n : '') : SL.none;
      if (!rows.length) { var e = doc.createElement('li'); e.className = 'ss-none'; e.textContent = SL.none; e.setAttribute('role', 'presentation'); ul.appendChild(e); }
      var on = items.findIndex(function (li) { return li.classList.contains('is-on'); });
      mark(on >= 0 && !term.length ? on : (items.length ? 0 : -1), true);
    }
    function mark(i, scroll) {
      if (items[cur]) items[cur].classList.remove('is-cur');
      cur = i; var li = items[i];
      if (li) { li.classList.add('is-cur'); q.setAttribute('aria-activedescendant', li.id); if (scroll) li.scrollIntoView({ block: 'nearest' }); } else q.removeAttribute('aria-activedescendant');
    }
    function pick(o) { sel.value = o.value; close(true); fire(sel, 'input'); fire(sel, 'change'); }
    function open() {
      if (isOpen || sel.disabled) return; isOpen = true; q.value = ''; build();
      pan.hidden = false; btn.setAttribute('aria-expanded', 'true'); wrap.classList.add('is-open');
      var r = btn.getBoundingClientRect(); wrap.classList.toggle('is-up', innerHeight - r.bottom < 280 && r.top > innerHeight - r.bottom);
      q.focus({ preventScroll: true }); var on = ul.querySelector('.is-on'); if (on) on.scrollIntoView({ block: 'nearest' });
      doc.addEventListener('mousedown', away, true);
    }
    function close(back) { if (!isOpen) return; isOpen = false; pan.hidden = true; btn.setAttribute('aria-expanded', 'false'); wrap.classList.remove('is-open'); doc.removeEventListener('mousedown', away, true); label(); if (back) btn.focus({ preventScroll: true }); }
    function away(e) { if (!wrap.contains(e.target)) close(false); }
    btn.addEventListener('click', function () { isOpen ? close(true) : open(); });
    btn.addEventListener('keydown', function (e) { if (e.key === 'ArrowDown' || e.key === 'ArrowUp' || e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); } else if (e.key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey) { open(); q.value = e.key; build(); e.preventDefault(); } });
    q.addEventListener('input', build);
    q.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown') { e.preventDefault(); if (items.length) mark((cur + 1) % items.length, true); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); if (items.length) mark((cur - 1 + items.length) % items.length, true); }
      else if (e.key === 'Home' && e.ctrlKey) { e.preventDefault(); mark(0, true); }
      else if (e.key === 'End' && e.ctrlKey) { e.preventDefault(); mark(items.length - 1, true); }
      else if (e.key === 'Enter') { e.preventDefault(); if (items[cur]) pick(items[cur]._o); }
      else if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); close(true); }
      else if (e.key === 'Tab') close(false);
    });
    sel.addEventListener('change', label); sel.addEventListener('input', label); sel.addEventListener('w5d:refresh', function () { label(); if (isOpen) build(); });
    sel.addEventListener('focus', function () { btn.focus(); });
    if (sel.id) { var lb = $('label[for="' + sel.id + '"]'); if (lb) { btn.setAttribute('aria-labelledby', lb.id || (lb.id = uid + '-t')); } }
    if (sel.required) btn.setAttribute('aria-required', 'true');
    label();
  }

  function smart(root) {
    var forms = $$('form', root); if (root.tagName === 'FORM') forms.push(root);
    forms.forEach(dependent);
    if (!forms.length || $$('select[data-svc-select]', root).some(function (s) { return !s.closest('form'); })) dependent(root === doc ? doc.body : root);
    $$('select.field', root).forEach(searchable);
  }

  function init(root) {
    $$('input[type=tel][data-phone]', root).forEach(phone);
    $$('input[type=email]', root).forEach(email);
    $$('input[type=password]', root).forEach(password);
    $$('input[data-stepper]', root).forEach(stepper);
    $$('input[data-date-chips]', root).forEach(dateChips);
    $$('input[data-format]', root).forEach(fmt);
    smart(root);
    $$('form[data-draft]', root).forEach(draft);
  }
  init(doc);
  doc.addEventListener('w5d:enhance', function (e) { init(e.target || doc); });
})();
