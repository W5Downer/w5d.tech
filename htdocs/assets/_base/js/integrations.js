/* integrations.js — reCAPTCHA, configured by the owner (portal → Integrations). External file: CSP script-src 'self'.
 * Config arrives in the data-w5d-int attribute of this script tag (JSON, public site key only). Nothing here runs unless the owner enabled it.
 * The measurement tags (Google tag, Tag Manager, Google Ads, Meta Pixel) are NOT here: they are in the page <head> (partials/tags-head, js/tags-boot.js).
 *  - reCAPTCHA v3 (invisible) / v2 (checkbox) on every <form> that carries [data-captcha] / [data-captcha-v2]; works for forms injected later (sign-in modal).
 */
(function () {
  'use strict';
  var me = document.currentScript || document.querySelector('script[data-w5d-int]');
  var cfg = {};
  try { cfg = JSON.parse((me && me.getAttribute('data-w5d-int')) || '{}'); } catch (e) { cfg = {}; }
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  function addScript(src, done) {
    var s = document.createElement('script'); s.async = true; s.src = src;
    if (done) s.onload = done;
    document.head.appendChild(s); return s;
  }

  /* ---------------- reCAPTCHA ---------------- */
  var cap = cfg.captcha;
  if (cap) {
    var ready = false, waiting = [], injected = false;
    function load() {
      if (injected) return; injected = true;
      window.w5dCaptchaReady = function () { ready = true; waiting.splice(0).forEach(function (f) { f(); }); };
      addScript('https://' + cap.domain + '/recaptcha/api.js?' + (cap.v === 3 ? 'render=' + encodeURIComponent(cap.key) + '&' : 'render=explicit&') + 'onload=w5dCaptchaReady');
    }
    function whenReady(f) { if (ready && window.grecaptcha) f(); else { waiting.push(f); load(); } }
    function scan(root) {
      if (!$('[data-captcha], [data-captcha-v2]', root || document) && !(root && root.matches && root.matches('[data-captcha],[data-captcha-v2]'))) return;
      load();
      if (cap.v === 2) whenReady(function () {
        $$('[data-captcha-v2]', root || document).forEach(function (el) {
          if (el.getAttribute('data-rendered')) return; el.setAttribute('data-rendered', '1');
          el.__wid = window.grecaptcha.render(el, { sitekey: cap.key, theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light' });
        });
      });
    }
    scan(document);
    if (window.MutationObserver) new MutationObserver(function (m) { m.forEach(function (r) { r.addedNodes.forEach(function (n) { if (n.nodeType === 1) scan(n); }); }); }).observe(document.body || document.documentElement, { childList: true, subtree: true });

    // Capture-phase, document level: runs before any form-specific handler (including the sign-in modal's fetch submit).
    document.addEventListener('submit', function (e) {
      var f = e.target; if (!f || f.tagName !== 'FORM') return;
      var v3 = $('[data-captcha]', f), v2 = $('[data-captcha-v2]', f);
      if (!v3 && !v2) return;
      if (f.getAttribute('data-captcha-pass') === '1') { f.removeAttribute('data-captcha-pass'); if (v2 && v2.__wid !== undefined) setTimeout(function () { try { window.grecaptcha.reset(v2.__wid); } catch (x) {} }, 1500); return; }
      if (v2) {
        var ta = $('textarea[name="g-recaptcha-response"]', f);
        if (!ta || !ta.value) { e.preventDefault(); e.stopImmediatePropagation(); var box = v2.parentNode; var msg = $('[data-captcha-msg]', f); if (msg) msg.hidden = false; v2.setAttribute('data-needs', '1'); v2.scrollIntoView({ block: 'center' }); return; }
        return;
      }
      e.preventDefault(); e.stopImmediatePropagation();
      var sub = e.submitter || null;
      whenReady(function () {
        window.grecaptcha.ready(function () {
          window.grecaptcha.execute(cap.key, { action: 'w5d_form' }).then(function (tok) {
            v3.value = tok; f.setAttribute('data-captcha-pass', '1');
            if (f.requestSubmit) { try { f.requestSubmit(sub && sub.form === f ? sub : undefined); } catch (x) { f.requestSubmit(); } } else f.submit();
          }, function () { f.setAttribute('data-captcha-pass', '1'); v3.value = ''; if (f.requestSubmit) f.requestSubmit(); else f.submit(); });
        });
      });
    }, true);
  }
})();
