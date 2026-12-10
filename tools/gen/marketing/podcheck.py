#!/usr/bin/env python3
"""Count spoken words per podcast script and enforce 4-5 minutes (600-750 words at 150 wpm; Arabic 2.1 wps => same word band is applied, see LANG_BAND)."""
import glob, os, re, sys
ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..', '..'))
BAND = {'en': (600, 750), 'fr': (640, 800), 'ar': (520, 680)}   # fr is wordier, ar is denser
BAD = re.compile(r'investment|investor|dividend|guarantee|\bleading\b|\blargest\b|#1\b|100%|\bbest\b|2027|garanti|investisseur|dividende|استثمار|مستثمر|أرباح', re.I)
def spoken(path):
    t = open(path, encoding='utf-8').read()
    m = re.search(r'^## (Script|Scénario|السيناريو)\s*$(.*?)(?=^## )', t, re.S | re.M)
    body = m.group(2)
    w = 0
    for line in body.splitlines():
        s = line.strip()
        if not s or s.startswith('['): continue
        s = re.sub(r'^(HOST|ANIMATEUR|ANIMATRICE|المقدّم|المقدم)\s*:\s*', '', s)
        w += len(s.split())
    return w, bool(BAD.search(body))
bad = 0; rows = []
BG = {'en': 'W5D TECH is an operator-affiliated member', 'fr': 'membre affilié à l’opérateur', 'ar': 'عضو تابع لمشغّل'}
NOTOPEN = {'en': 'not open yet', 'fr': 'pas encore ouverte', 'ar': 'لم تُفتح بعد'}
def bg_ok(path, lang):
    t = open(path, encoding='utf-8').read()
    return BG[lang] in t and (NOTOPEN[lang] in t or ('غير مفتوحة' in t and lang == 'ar')) and t.count(BG[lang]) >= 1
for lang in ('en', 'fr', 'ar'):
    files = sorted(glob.glob(os.path.join(ROOT, 'docs/marketing/podcasts', lang, 'E*.md'))) + sorted(glob.glob(os.path.join(ROOT, 'docs/marketing/businesses-group/podcasts', lang, 'B*.md')))
    for p in files:
        w, flag = spoken(p); lo, hi = BAND[lang]
        mins = w / (150.0 if lang != 'ar' else 135.0)
        ok = lo <= w <= hi and not flag
        if os.path.basename(p).startswith('B') and not bg_ok(p, lang): ok = False; flag = True
        rows.append((lang, os.path.basename(p), w, round(mins, 1), 'OK' if ok else 'FAIL' + (' wording' if flag else '')))
        if not ok: bad += 1
for r in rows: print('%s %-40s %4d words  ~%.1f min  %s' % r)
print('episodes', len(rows), 'fail', bad); sys.exit(1 if bad else 0)
