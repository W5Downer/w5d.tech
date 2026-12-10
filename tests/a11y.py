#!/usr/bin/env python3
"""Whole-site structure audit (Playwright). Usage: python3 tests/a11y.py [base_url] [--langs en,fr,ar] [--limit N] [--report f.json]
Every public page in the sitemap, per language: one h1, no skipped heading level, every field has a label, every button and
link has a name, images have alt, no duplicate ids, <title> and meta description present, a phone has no horizontal scroll,
phone touch targets of 32px or more, no text smaller than 11px. Failures are real findings: fix the template, not this list."""
import json, os, re, sys, urllib.request
from playwright.sync_api import sync_playwright

args = sys.argv[1:]
BASE = (next((a for a in args if a.startswith('http')), 'http://127.0.0.1:8080')).rstrip('/')
LANGS = (args[args.index('--langs') + 1] if '--langs' in args else 'en').split(',')
LIMIT = int(args[args.index('--limit') + 1]) if '--limit' in args else 0
REPORT = args[args.index('--report') + 1] if '--report' in args else ''
SKIP = re.compile(r'^/(api|cron|pay|install|panel|account|checkout|subscription|invoice|certificate|unsubscribe|language|lang|assets)(/|$)|\.(xml|txt|json|webmanifest)$')

JS = r"""() => {
  const out = [], vis = e => { const cs = getComputedStyle(e); const r = e.getBoundingClientRect(); return cs.display !== 'none' && cs.visibility !== 'hidden' && r.width > 0 && r.height > 0; };
  const name = e => (e.getAttribute('aria-label') || e.getAttribute('aria-labelledby') && [...e.getAttribute('aria-labelledby').split(' ')].map(i => (document.getElementById(i) || {}).textContent || '').join(' ') || e.textContent || e.getAttribute('title') || (e.querySelector('img[alt]') || {}).alt || '').trim();
  const h1 = [...document.querySelectorAll('h1')].filter(vis);
  if (h1.length !== 1) out.push(['h1', h1.length + ' visible h1']);
  let prev = 0; for (const h of document.querySelectorAll('h1,h2,h3,h4,h5,h6')) { if (!vis(h) || h.closest('[aria-hidden=true],.sr-only')) continue; const l = +h.tagName[1]; if (prev && l > prev + 1) { out.push(['heading-skip', 'h' + prev + ' -> h' + l + ': ' + h.textContent.trim().slice(0, 40)]); } prev = l; }
  for (const f of document.querySelectorAll('input:not([type=hidden]):not([type=submit]):not([type=button]),select,textarea')) {
    if (f.closest('[hidden],[aria-hidden=true]') || f.name === 'website') continue;
    const has = f.getAttribute('aria-label') || f.getAttribute('aria-labelledby') || (f.id && document.querySelector('label[for="' + CSS.escape(f.id) + '"]')) || f.closest('label') || f.getAttribute('title');
    if (!has) out.push(['field-label', (f.name || f.type) + ' has no label']);
  }
  for (const b of document.querySelectorAll('button,[role=button],a[href]')) { if (!vis(b) && !b.closest('.sr-only')) continue; if (b.closest('[aria-hidden=true]')) continue; if (!name(b)) out.push(['no-name', b.tagName.toLowerCase() + ' ' + (b.getAttribute('href') || b.className).toString().slice(0, 50)]); }
  for (const i of document.images) if (!i.hasAttribute('alt')) out.push(['img-alt', (i.getAttribute('src') || '').slice(-50)]);
  const ids = {}; for (const e of document.querySelectorAll('[id]')) ids[e.id] = (ids[e.id] || 0) + 1;
  for (const k in ids) if (ids[k] > 1) out.push(['dup-id', k + ' x' + ids[k]]);
  if (!document.title.trim()) out.push(['title', 'empty title']);
  const md = document.querySelector('meta[name=description]'); if (!md || !md.content.trim()) out.push(['meta-desc', 'missing']);
  if (!document.documentElement.lang) out.push(['lang', 'missing lang']);
  const w = document.documentElement.clientWidth; if (document.documentElement.scrollWidth > w + 1) out.push(['overflow', 'scrollWidth ' + document.documentElement.scrollWidth + ' > ' + w]);
  const small = [];
  for (const e of document.querySelectorAll('p,li,span,a,td,th,label,button,small')) { if (!e.childNodes.length || ![...e.childNodes].some(n => n.nodeType === 3 && n.textContent.trim())) continue; if (!vis(e) || e.closest('[aria-hidden=true],.sr-only,svg')) continue; const fs = parseFloat(getComputedStyle(e).fontSize); if (fs < 11) small.push(e.textContent.trim().slice(0, 24) + ' ' + fs + 'px'); }
  if (small.length) out.push(['tiny-text', small.slice(0, 3).join('; ')]);
  return out;
}"""
JS_TAP = r"""() => { const bad = [];
  for (const el of document.querySelectorAll('a[href],button,input:not([type=hidden]),select,textarea,[role=button]')) {
    const r = el.getBoundingClientRect(); if (r.width === 0 || r.height === 0) continue;
    if (el.closest('[aria-hidden=true],.sr-only,.menu-panel,.w5d-aside,.skip-link,[hidden],.w5-slider')) continue; const cs = getComputedStyle(el); if (cs.visibility === 'hidden' || cs.display === 'none') continue;
    if (el.matches('input[type=checkbox],input[type=radio]') && el.closest('label')) continue; if (el.matches('.w5-dot')) continue;
    if (el.matches('a') && cs.display === 'inline' && el.closest('p,li,dd,span,td')) continue;
    if (Math.min(r.width, r.height) < 32) bad.push((el.getAttribute('aria-label') || el.textContent || el.tagName).trim().slice(0, 22) + ' ' + Math.round(r.width) + 'x' + Math.round(r.height)); }
  return bad.slice(0, 4); }"""

xml = urllib.request.urlopen(BASE + '/sitemap.xml', timeout=30).read().decode('utf-8', 'replace')
paths = []
for u in re.findall(r'<loc>([^<]+)</loc>', xml):
    p = re.sub(r'^https?://[^/]+', '', u)
    p = re.sub(r'^/(en|fr|ar)(?=/|$)', '', p) or '/'
    if not SKIP.search(p) and p not in paths: paths.append(p)
if LIMIT: paths = paths[:LIMIT]
F = []
with sync_playwright() as pw:
    br = pw.chromium.launch()
    for lang in LANGS:
        for vpn, vp in (('desktop', dict(width=1366, height=800)), ('phone', dict(width=390, height=800))):
            ctx = br.new_context(viewport=vp, has_touch=(vpn == 'phone'), is_mobile=(vpn == 'phone'), ignore_https_errors=True, service_workers='block')
            ctx.add_cookies([{'name': 'w5d_lang', 'value': lang, 'url': BASE}])
            pg = ctx.new_page()
            for n, path in enumerate(paths):
                if n % 25 == 0: print(f'  ... {lang}/{vpn} {n}/{len(paths)}', flush=True)
                try: pg.goto(BASE + path, wait_until='load', timeout=30000)
                except Exception as e: F.append((path, vpn, lang, 'load', str(e)[:80])); continue
                for rule, msg in pg.evaluate(JS):
                    if vpn == 'phone' and rule in ('h1', 'heading-skip', 'title', 'meta-desc', 'lang', 'dup-id', 'img-alt', 'field-label', 'no-name'): continue  # same markup as desktop
                    F.append((path, vpn, lang, rule, msg))
                if vpn == 'phone':
                    for m in pg.evaluate(JS_TAP)[:1]: F.append((path, vpn, lang, 'tap-target', m))
            ctx.close()
    br.close()
by = {}
for f in F: by.setdefault(f[3], []).append(f)
for rule, items in sorted(by.items(), key=lambda x: -len(x[1])):
    print(f'[{rule}] x{len(items)}')
    for p, vpn, lang, _, msg in items[:6]: print(f'   {p} ({vpn}/{lang}): {msg}')
print(f'a11y: {len(F)} finding(s) over {len(paths)} pages x {len(LANGS)} language(s)')
if REPORT: json.dump(F, open(REPORT, 'w'), ensure_ascii=False, indent=1)
sys.exit(1 if F else 0)
