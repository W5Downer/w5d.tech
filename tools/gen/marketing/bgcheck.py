#!/usr/bin/env python3
"""Check the Businesses.group marketing pack: banned words, disclosure and 'not open yet' present, every post/script has a disclosure."""
import glob, os, re, sys
ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..', '..'))
D = os.path.join(ROOT, 'docs/marketing/businesses-group')
BAD = re.compile(r'investment|investor|dividend|guarantee|\bleading\b|\blargest\b|#1\b|100%|\bbest\b|\b2027\b|garanti|investisseur|dividende|استثمار|مستثمر|أرباح|thousands of|des milliers de|آلاف', re.I)
DISC = ['operator-affiliated member of Businesses.group', 'membre affilié à l’opérateur de Businesses.group', 'عضو تابع لمشغّل Businesses.group']
NOTOPEN = ['not open yet', 'pas encore ouverte', 'لم تُفتح بعد']
problems = []
def fail(f, m): problems.append('%s: %s' % (os.path.relpath(f, ROOT), m))
for f in ('01-scripts.md', '02-social-posts.md', '03-image-prompts.md', 'README.md'):
    p = os.path.join(D, f)
    if not os.path.exists(p): fail(p, 'missing'); continue
    t = open(p, encoding='utf-8').read()
    # allow the rule lists that name banned words as forbidden
    scan = re.sub(r'(?is)forbidden[^\n]*\n|^.*(never|forbidden|banned|Forbidden|no member counts|No numbers).*$', '', t, flags=re.M)
    for m in BAD.finditer(scan):
        fail(p, 'banned wording %r' % m.group(0))
    if f in ('01-scripts.md', '02-social-posts.md'):
        for d in DISC:
            if d not in t: fail(p, 'disclosure missing: ' + d)
        for n in NOTOPEN:
            if n not in t: fail(p, 'state missing: ' + n)
# every post paragraph ends with " D"
t = open(os.path.join(D, '02-social-posts.md'), encoding='utf-8').read()
posts = re.findall(r'^\*\*(EN|FR|AR)\*\* — (.+)$', t, re.M)
if len(posts) != 24: fail('02-social-posts.md', 'expected 24 posts, found %d' % len(posts))
for lang, body in posts:
    if not body.rstrip().endswith(' D'): fail('02-social-posts.md', '%s post without D: %s' % (lang, body[:40]))
    low = body.lower()
    if not any(n.lower() in low for n in NOTOPEN) and 'قادمة' not in body and 'à venir' not in low and 'coming' not in low:
        fail('02-social-posts.md', '%s post without state: %s' % (lang, body[:40]))
# scripts: 6 scripts, each with EN FR AR blocks
s = open(os.path.join(D, '01-scripts.md'), encoding='utf-8').read()
ids = re.findall(r'^## (BS\d)', s, re.M)
if ids != ['BS1','BS2','BS3','BS4','BS5','BS6']: fail('01-scripts.md', 'script ids %s' % ids)
for blk in re.split(r'^## BS\d', s, flags=re.M)[1:]:
    for h in ('**English**', '**Français**', '**العربية**'):
        if h not in blk: fail('01-scripts.md', 'block lacks ' + h)
# images
i = open(os.path.join(D, '03-image-prompts.md'), encoding='utf-8').read()
for n in range(1, 11):
    if 'IMG-BG%02d' % n not in i: fail('03-image-prompts.md', 'IMG-BG%02d missing' % n)
print('businesses-group pack: posts %d, scripts %d, problems %d' % (len(posts), len(ids), len(problems)))
for p in problems: print('  -', p)
sys.exit(1 if problems else 0)
