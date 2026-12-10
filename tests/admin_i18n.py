#!/usr/bin/env python3
"""Every visible string in the owner-portal views must go through tr3() (en/fr/ar).
Static scan of views/templates/w5d/admin/*.blade.php: text nodes and
placeholder/title/aria-label/data-confirm attributes that still hold bare English fail.
Code-like text (paths, commands, tokens, product names) is allowed."""
import re, sys, glob, os
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
TR = r"(?:'(?:[^'\\]|\\.)*'|\"[^\"]*\")"
ALLOW = {'SQLite', 'MySQL', 'JSON', 'terms', 'affiliate', 'questions', 'generated', 'Offline — W5D'}
SKIP_FILES = {'offline'}  # standalone page, already carries en/fr/ar side by side
def code_like(x):
    return bool(re.search(r'[/\\$_*\.]|^\W', x)) or x in ALLOW or x.startswith('e.g.')
def scan(path):
    raw = open(path, encoding='utf-8').read()
    raw = re.sub(r'\{\{--.*?--\}\}', '', raw, flags=re.S)
    raw = re.sub(r'tr3\(' + TR + r'\s*,\s*' + TR + r'\s*,\s*' + TR + r'\)', 'TR', raw)
    out = []
    for i, l in enumerate(raw.split('\n'), 1):
        nodes = re.findall(r'>([^<>{}@]*[A-Za-z]{3,}[^<>{}]*)<', l)
        attrs = re.findall(r'(?:placeholder|title|aria-label|data-confirm)="([^"{}]*[A-Za-z]{3,}[^"{}]*)"', l)
        for x in nodes + attrs:
            x = x.strip()
            if x and x != 'TR' and not code_like(x):
                out.append((i, x))
    return out
ok = bad = 0
for f in sorted(glob.glob(ROOT + '/views/templates/w5d/admin/*.blade.php')):
    n = os.path.basename(f)[:-10]
    if n in SKIP_FILES: continue
    r = scan(f)
    if r:
        bad += 1
        print('FAIL', n)
        for i, x in r[:8]: print('   %d: %s' % (i, x[:100]))
    else:
        ok += 1
print('admin views clean: %d, with bare English: %d' % (ok, bad))
sys.exit(1 if bad else 0)
