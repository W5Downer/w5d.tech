#!/usr/bin/env python3
"""Businesses.group + ecosystem pages: status, disclosure on every page, honest counts, no investment wording, beta labels, 404 for unknown sub.
Usage: python3 tests/bg.py [base_url]"""
import os, re, sys, urllib.request
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _prog import *


def get(p):
    try:
        x = urllib.request.urlopen(urllib.request.Request(BASE + p), timeout=30)
        return x.status, x.read().decode('utf-8', 'replace')
    except urllib.error.HTTPError as e:
        return e.code, e.read().decode('utf-8', 'replace')


BG = ['', 'founder', 'partner', 'member', 'services', 'limits', 'pyramid']
EC = ['', '2030b', 'metax-academy', 'metax-expert-path', 'dyon']
section('Businesses.group pages')
for l in ['en', 'fr', 'ar']:
    for sub in BG:
        p = f'/{l}/businesses-group/' + (sub + '/' if sub else '')
        s, h = get(p)
        check(f'{p} 200', s == 200, s)
        if s != 200: continue
        check(f'{p} has the disclosure', 'data-bg-disclosure' in h)
        check(f'{p} one peak CTA per section', all(b.count('btn-peak') <= 1 for b in h.split('<section')))
        txt = re.sub(r'<[^>]+>', ' ', h).lower()
        if l == 'en': check(f'{p} no investment wording', not re.search(r'\b(investors?|roi|guaranteed return)\b', txt))
        check(f'{p} no unresolved tokens', '{{' not in h)
s, _ = get('/en/businesses-group/nope/'); check('unknown BG sub is 404', s == 404, s)
s, h = get('/en/businesses-group/services/')
check('crosswalk shows 80 touched of 165', '80' in h and '165' in h)
check('crosswalk shows 16 regulated', '16' in h)
s, h = get('/en/businesses-group/pyramid/')
for w in ['Member', 'Leader', 'Partner', 'Founder']: check(f'pyramid names {w}', w in h)
s, h = get('/en/partners/')
check('/partners/ carries the Businesses.group block', 'data-bg-disclosure' in h)

section('ecosystem pages')
for l in ['en', 'fr', 'ar']:
    for sub in EC:
        p = f'/{l}/ecosystem/' + (sub + '/' if sub else '')
        s, h = get(p)
        check(f'{p} 200', s == 200, s)
        if s != 200: continue
        check(f'{p} says beta', re.search(r'beta|bêta|تجريبي', h, re.I) is not None)
        check(f'{p} lists what is missing', re.search(r'missing|manque|ناقص|ينقص', h, re.I) is not None)
        check(f'{p} no unresolved tokens', '{{' not in h)
s, _ = get('/en/ecosystem/nope/'); check('unknown ecosystem sub is 404', s == 404, s)
s, h = get('/en/ecosystem/dyon/')
check('Dyon page says no account', re.search(r'no account', h, re.I) is not None)
s, h = get('/en/projects/dyon/'); check('project dyon states local-first', 'local-first' in h.lower())
s, h = get('/en/projects/meta-x-academy/'); check('project MetaX is no longer labelled live', 'Live' not in re.findall(r'tier-badge[^>]*>([^<]+)<', h) and 'Beta' in h)
s, h = get('/en/services/software-eng/'); check('services no longer say Dyon-linked', 'Dyon-linked' not in h)
for p in ['/en/', '/en/sitemap/']:
    s, h = get(p); check(f'{p} links to ecosystem', '/ecosystem/' in h)
finish('bg')
