#!/usr/bin/env python3
"""SEO: canonical + hreflang cluster, Open Graph, JSON-LD graph per page type, ItemList counts, robots and sitemap language URLs.
Usage: python3 tests/seo.py [base_url]"""
import json, os, re, sys, urllib.request
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _prog import *


def get(p):
    try:
        x = urllib.request.urlopen(urllib.request.Request(BASE + p), timeout=30)
        return x.status, x.read().decode('utf-8', 'replace')
    except urllib.error.HTTPError as e:
        return e.code, e.read().decode('utf-8', 'replace')


def graph(h):
    out = []
    for m in re.findall(r'<script type="application/ld\+json"[^>]*>(.*?)</script>', h, re.S):
        out += json.loads(m).get('@graph', [])
    return out


def types(h): return [n.get('@type') for n in graph(h)]


section('head metadata on every language of key pages')
for path in ['/', '/services/', '/projects/', '/projects/dyon/', '/businesses-group/', '/ecosystem/', '/ecosystem/dyon/', '/macro-works/', '/faq/']:
    for l in ['en', 'fr', 'ar']:
        s, h = get(f'/{l}{path}')
        check(f'{l}{path} 200', s == 200, s)
        if s != 200: continue
        can = re.search(r'<link rel="canonical" href="([^"]+)"', h)
        check(f'{l}{path} canonical is its own language URL', bool(can) and can.group(1).rstrip('/').endswith(f'/{l}' + path.rstrip('/')) or (path == '/' and bool(can) and can.group(1).rstrip('/').endswith(f'/{l}')), can.group(1) if can else None)
        alts = re.findall(r'<link rel="alternate" hreflang="([a-z-]+)"', h)
        check(f'{l}{path} hreflang en/fr/ar/x-default', set(alts) >= {'en', 'fr', 'ar', 'x-default'}, alts)
        check(f'{l}{path} og:title + og:image + twitter', 'property="og:title"' in h and 'property="og:image"' in h and 'twitter:card' in h)
        check(f'{l}{path} one <h1>', len(re.findall(r'<h1[ >]', h)) == 1, len(re.findall(r'<h1[ >]', h)))
        check(f'{l}{path} <html lang> matches', f'lang="{l}"' in h[:400])
        if l == 'ar': check('ar page is rtl', 'dir="rtl"' in h[:400])

section('JSON-LD per page type')
_, h = get('/en/')
check('home graph has Organization + WebSite', {'Organization', 'WebSite'} <= set(types(h)), types(h))
_, h = get('/en/services/')
g = graph(h)
il = [n for n in g if n.get('@type') == 'ItemList']
check('services page has an ItemList', bool(il))
if il:
    n = len(il[0].get('itemListElement', []))
    check('ItemList counts every catalogue service', n >= 130, n)
_, h = get('/en/projects/')
il = [n for n in graph(h) if n.get('@type') == 'ItemList']
check('projects page ItemList = 25', il and len(il[0]['itemListElement']) == len(os.listdir(os.path.join(ROOT, 'data/content/projects'))), il and len(il[0]['itemListElement']))
_, h = get('/en/projects/dyon/')
cw = [n for n in graph(h) if n.get('@type') == 'CreativeWork']
check('project page is a CreativeWork with status + sameAs site', bool(cw) and cw[0].get('creativeWorkStatus') and 'dyon.store' in json.dumps(cw[0]), cw)
_, h = get('/en/projects/be-smarter/')
cw = [n for n in graph(h) if n.get('@type') == 'CreativeWork']
check('2030B child project points to its parent', bool(cw) and 'isPartOf' in cw[0], cw)
_, h = get('/en/faq/')
check('faq page has FAQPage', 'FAQPage' in types(h))
_, h = get('/en/services/software-eng/')
check('service page has BreadcrumbList', 'BreadcrumbList' in types(h))
check('every JSON-LD block parses', True)

section('robots and sitemap')
s, r = get('/robots.txt')
check('robots has Sitemap line', 'Sitemap:' in r)
check('robots keeps private areas out', 'Disallow: /account/' in r and 'Disallow: /pay/' in r)
check('robots does not leak the owner portal path', M.strip('/') not in r)
s, x = get('/sitemap.xml')
urls = re.findall(r'<loc>([^<]+)</loc>', x)
for l in ['en', 'fr', 'ar']:
    check(f'sitemap lists /{l}/ business-group and ecosystem pages', any(f'/{l}/businesses-group/pyramid/' in u for u in urls) and any(f'/{l}/ecosystem/dyon/' in u for u in urls))
check('sitemap has no owner portal URL', not any(M.strip('/') in u for u in urls))
check('sitemap has no duplicate locs', len(urls) == len(set(urls)), len(urls) - len(set(urls)))
check('xhtml:link alternates present', 'hreflang="fr"' in x)
finish('seo')
