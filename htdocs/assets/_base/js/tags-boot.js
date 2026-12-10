/* tags-boot.js — runs synchronously in <head>, BEFORE the Google / Meta loader scripts that follow it in the HTML.
 * External file (CSP script-src 'self'); its configuration (public IDs only, no secrets) is in the data-w5d-tags attribute.
 *  - Google Consent Mode v2: every storage type starts "denied". The Google tag, Tag Manager and Google Ads tag are in the page HTML
 *    (so Tag Assistant and Google's tag checkers can see them) but write no cookie and read no advertising identifier until the
 *    visitor accepts the cookie notice; then "consent update" grants analytics (and advertising only if the owner allowed it).
 *  - A choice already made on a previous visit is applied here, BEFORE the first "config"/page_view is queued, so the very first
 *    hit of a returning, consenting visitor is sent as granted (gcs=G111) and counted as a visit.
 *  - A visitor who accepts on this page gets one page_view sent right after the "consent update". The page_view queued at load was
 *    sent while analytics_storage was denied (cookieless ping): GA4 does not report those as visitors, only models them once the
 *    property has enough data, so without this second hit a small site shows 0 visitors.
 *  - Meta Pixel: consent is "revoked" until the visitor accepts, so it sends nothing and sets no cookie before then.
 *  - If the visitor withdraws, the tracking cookies already on this device are deleted (the page reloads from cookies.js).
 * Storage: localStorage "w5d-cookies" {v:1,m:0|1,t:ms}, legacy "w5d-consent" {v:1,a:0|1,t:ms} (written by js/cookies.js). */
(function () {
  'use strict';
  var me = document.currentScript, t = {}, w = window;
  try { t = JSON.parse((me && me.getAttribute('data-w5d-tags')) || '{}'); } catch (e) { t = {}; }
  var TTL = 183 * 864e5, sig = !!t.sig, granted = false;

  function stored() {
    try {
      var j = JSON.parse(localStorage.getItem('w5d-cookies') || 'null');
      if (j && j.v === 1 && Date.now() - j.t < TTL) return !!j.m;
      var o = JSON.parse(localStorage.getItem('w5d-consent') || 'null');
      if (o && o.v === 1 && Date.now() - o.t < TTL) return !!o.a;
    } catch (e) {}
    return null;
  }

  w.dataLayer = w.dataLayer || [];
  function gtag() { w.dataLayer.push(arguments); }
  w.gtag = w.gtag || gtag;

  var google = !!(t.ga4 || (t.ads && t.ads.id) || t.gtm);
  if (google) {
    gtag('consent', 'default', { ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'denied' });
    gtag('set', 'ads_data_redaction', true);
  }
  var before = true; // true while this script is still queuing the page's first commands
  function grant() {
    if (granted) return; granted = true;
    if (google) {
      var ad = sig ? 'granted' : 'denied';
      gtag('consent', 'update', { analytics_storage: 'granted', ad_storage: ad, ad_user_data: ad, ad_personalization: ad });
      if (!before) {
        // accepted on this page: the load-time page_view went out cookieless, so send one that can be counted
        w.dataLayer.push({ event: 'w5d_consent_granted' });
        if (t.ga4) gtag('event', 'page_view', Object.assign({ page_title: document.title }, t.loc ? { page_location: location.origin + t.loc, page_path: t.loc } : {}));
      }
    }
    if (t.meta && w.fbq) w.fbq('consent', 'grant');
  }
  var s = stored();
  if (s === true) grant(); // returning visitor who already accepted: consent is granted BEFORE config / page_view

  var loc = t.loc ? { page_location: location.origin + t.loc, page_path: t.loc } : {};
  if (t.ga4 || (t.ads && t.ads.id)) {
    gtag('js', new Date());
    if (t.ga4) gtag('config', t.ga4, Object.assign({ allow_google_signals: sig, allow_ad_personalization_signals: sig }, loc));
    if (t.ads && t.ads.id) gtag('config', t.ads.id, Object.assign({ allow_ad_personalization_signals: sig }, loc));
    if (t.conv && t.ads && t.ads.id && t.ads.label) gtag('event', 'conversion', { send_to: t.ads.id + '/' + t.ads.label });
    if (t.conv && t.ga4) gtag('event', 'generate_lead', {});
  }
  if (t.gtm) w.dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' });

  if (t.meta) {
    var n = w.fbq = function () { n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments); };
    if (!w._fbq) w._fbq = n;
    n.push = n; n.loaded = true; n.version = '2.0'; n.queue = [];
    n('consent', 'revoke'); n('init', t.meta); n('track', 'PageView'); if (t.conv) n('track', 'Lead');
  }

  before = false;
  if (s === false) {
    // withdrawn or refused: remove first-party measurement cookies left by an earlier "yes"
    var host = location.hostname, parts = host.split('.'), doms = [host, '.' + host];
    if (parts.length > 2) doms.push('.' + parts.slice(-2).join('.'));
    document.cookie.split(';').forEach(function (c) {
      var k = c.split('=')[0].replace(/^\s+/, '');
      if (!/^(_ga|_gid|_gat|_gcl_|_dc_gtm|_fbp|_fbc)/.test(k)) return;
      doms.forEach(function (d) { document.cookie = k + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; domain=' + d; });
      document.cookie = k + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
    });
  }
  document.addEventListener('w5d:consent', function (e) { if (e.detail && e.detail.measure) grant(); });
})();
