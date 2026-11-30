#!/usr/bin/env python3
"""One file for every image prompt of the site: docs/image-prompts.md.

Sources: data/cards/manifest.json (card pictures, built by card_images.py) and data/cards/social-prompts.json (share pictures, built by
brand_assets.py). Both generators call write() at the end; this script can also be run alone:  python3 tools/gen/image_prompts.py

Every prompt carries CLAUSE: the W5D brand and logo (the owner uploads the logo image together with the prompt) must be part of the scene,
and the picture must contain no text at all (the site is multilingual; the words are always set by the page).
"""
import json, os, re, sys

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
MANIFEST = f'{ROOT}/data/cards/manifest.json'
SOCIAL = f'{ROOT}/data/cards/social-prompts.json'
OUT = f'{ROOT}/docs/image-prompts.md'

CLAUSE = ('Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, '
          'as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, '
          'with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. '
          'No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), '
          'and no other logo or brand mark; the uploaded logo is the only mark allowed.')


def has_clause(p): return 'integrate the W5D brand and its logo' in p and 'No text:' in p


def md_sections(man, social):
    cards = []
    for key, c in man['cards'].items():
        for k, im in enumerate(c['images']): cards.append((im['index'], key, c, k, len(c['images']), im['prompt']))
    cards.sort(key=lambda r: r[0])
    pages = []
    for r in cards:
        if r[2]['page'] not in pages: pages.append(r[2]['page'])
    return cards, pages


def write(man=None):
    man = man or json.load(open(MANIFEST, encoding='utf8'))
    social = json.load(open(SOCIAL, encoding='utf8')) if os.path.exists(SOCIAL) else []
    cards, pages = md_sections(man, social)
    L = ['# W5D image prompts (one file for the whole site)', '',
         'Every picture of the site is described here: **%d social share pictures** and **%d card pictures** (%d cards). Nothing else is needed to commission the artwork.' % (len(social), len(cards), len(man['cards'])), '',
         '## How to use it', '',
         '1. Pick a prompt below and give it to your image generator **together with the W5D logo image** (`htdocs/assets/_base/images/logo-480.png`, or the original you hold).',
         '2. Every prompt already says the same two things: the brand and logo are part of the scene (never a tattoo, sticker or watermark), and there is **no text** in the picture. Do not add words; the page supplies them in English, French and Arabic.',
         '3. Save the result under the file name shown with the prompt.',
         '   - **Card pictures** (`img-NNNN`): upload the result in the owner portal, **Image library**. The file name decides what is replaced: `img-0042.png` (or `img_42.jpg`) replaces card picture 42 and its small variant, resized and converted to WebP, with no other step. Many files can be sent in one go; the page queues them and shows the progress.',
         '   - **Social share pictures** (`og-*.jpg`, 1200x630 JPEG): the Image library never touches them. Copy the file to `htdocs/assets/_base/images/social/` under the same name.',
         '4. Regenerate this file with `python3 tools/gen/image_prompts.py` (it is also rebuilt by `python3 tools/gen/card_images.py --prompts` and `python3 tools/gen/brand_assets.py`).', '',
         '### The clause carried by every prompt', '', '```text', CLAUSE, '```', '',
         '## Contents', '',
         '- [Social share pictures](#social-share-pictures) (%d)' % len(social)]
    for pg in pages: L.append('- [Cards: %s](#cards-%s) (%d)' % (pg, re.sub(r'[^a-z0-9]+', '-', pg.lower()).strip('-'), sum(1 for r in cards if r[2]['page'] == pg)))
    L += ['- [Other brand files](#other-brand-files)', '']
    L += ['## Social share pictures', '',
          'Size 1200x630 (1.91:1), JPEG, safe area 60 px. Mapping page to file: `config/social.php` and `src/Social.php`; a page without its own file falls back to `og-default.jpg`.', '']
    for a in social:
        L += ['### %s.jpg' % a['alias'], '', '- Used on: `%s`' % a['pages'], '- Alt text: %s' % a['alt'], '- File: `htdocs/assets/_base/images/social/%s.jpg`' % a['alias'], '', '```text', a['prompt'], '```', '']
    for pg in pages:
        L += ['## Cards: %s' % pg, '']
        for idx, key, c, k, n, prompt in [r for r in cards if r[2]['page'] == pg]:
            car = ' (image %d of %d)' % (k + 1, n) if n > 1 else ''
            L += ['### IMG-%04d · %s%s' % (idx, c['title'], car), '', '- Card key: `%s` (%s)' % (key, c['kind']), '- File: `htdocs/assets/_base/images/cards/img-%04d.webp` (640x360, plus a 320x180 variant made for you)' % idx, '', '```text', prompt, '```', '']
    L += ['## Other brand files', '', '| File | Size | Purpose |', '|---|---|---|',
          '| `images/icon-192.png`, `icon-512.png` | 192/512 | PWA manifest, Organization logo (JSON-LD) |', '| `images/icon-maskable-512.png` | 512 | Maskable PWA icon |',
          '| `images/apple-touch-icon.png` | 180 | iOS home screen |', '| `images/favicon.svg`, `favicon-32.png`, `/favicon.ico` | any | Browser tabs |',
          '| `images/team/maher-w5d-owner*.webp` | 576x1024, 360x640, 480x480 | Owner portrait (a real photograph: not generated) |', '']
    os.makedirs(os.path.dirname(OUT), exist_ok=True)
    with open(OUT, 'w', encoding='utf8') as f: f.write('\n'.join(L))
    return OUT


def check(man=None):
    """Every card index and social alias appears once, and every prompt carries the clause."""
    man = man or json.load(open(MANIFEST, encoding='utf8'))
    social = json.load(open(SOCIAL, encoding='utf8')) if os.path.exists(SOCIAL) else []
    if not os.path.exists(OUT): return False
    t = open(OUT, encoding='utf8').read()
    want = sorted(im['index'] for c in man['cards'].values() for im in c['images'])
    got = sorted(int(x) for x in re.findall(r'^### IMG-(\d{4}) ', t, re.M))
    if want != got: return False
    if sorted(re.findall(r'^### (og-[a-z0-9-]+)\.jpg', t, re.M)) != sorted(a['alias'] for a in social): return False
    prompts = [im['prompt'] for c in man['cards'].values() for im in c['images']] + [a['prompt'] for a in social]
    return all(has_clause(p) for p in prompts)


if __name__ == '__main__':
    print(write())
