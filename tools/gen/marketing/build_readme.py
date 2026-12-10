#!/usr/bin/env python3
"""Write docs/marketing/social-30-days/README.md from build.PROV and calendar.csv."""
import csv, collections, os, sys
HERE = os.path.dirname(os.path.abspath(__file__)); sys.path.insert(0, HERE)
import build
ROOT = os.path.abspath(os.path.join(HERE, '..', '..', '..'))
OUT = os.path.join(ROOT, 'docs/marketing/social-30-days')
rows = list(csv.DictReader(open(os.path.join(OUT, 'calendar.csv'), encoding='utf-8', newline='')))
per = collections.Counter((r['provider'], r['day']) for r in rows if r['lang'] == 'en')
L = []
L.append('# W5D — 30-day social calendars (13 networks, en · fr · ar)\n')
L.append('Thirty days × 13 networks × 3 pieces to 5 pieces a day, each piece written in English, French and Arabic. Rules and facts: `../00-rules-and-facts.md`. Podcast season: `../podcasts/README.md`. Images: `../05-image-prompts.md` (IMG-D01 … D30).\n')
L.append('Every post follows one pattern: **hook → dated fact → conditional future → one ask**. Futures are stated as conditions ("if … could …"), never as promises. Audiences covered across the month: graduates, contributors, managers, clients and partners, observers; locally (Tunisia, governorates) and internationally (diaspora, Francophone Africa, the Gulf, Europe).\n')
L.append('## Networks, slots and limits\n')
L.append('| Network | Audience | Pieces per day | Slots (Africa/Tunis) | Character limit | Calendar |')
L.append('|---|---|---|---|---|---|')
for key, p in build.PROV.items():
    cnts = sorted(set(v for (pv, d), v in per.items() if pv == p['name']))
    rng = '%d' % cnts[0] if len(cnts) == 1 else '%d–%d' % (cnts[0], cnts[-1])
    slots = ', '.join('%s %s' % (t, k) for t, k, s in p['slots'])
    ex = ', '.join('%s %s' % (e[0], e[1]) for e in p['extra'])
    L.append('| %s | %s | %s | %s%s | %s | `%s.md` |' % (p['name'], 'local' if p['aud'] == 'local' else 'international', rng, slots, ('; extra: ' + ex) if ex else '', p['lim'], key))
L.append('')
L.append('Totals: **%d rows** in `calendar.csv` (%d networks × 30 days × 3 languages × the pieces above).\n' % (len(rows), len(build.PROV)))
L.append('## Per-network notes\n')
for key, p in build.PROV.items():
    L.append('- **%s** — %s' % (p['name'], p['note']))
L.append('')
L.append('## How to use `calendar.csv`\n')
L.append('Columns: `day, provider, time_africa_tunis, kind, lang, text, link, image_id, alt_text`. Filter by `provider` and `lang`, sort by `day` then `time_africa_tunis`, and schedule `text` with `link` (language URL). `image_id` points to the matching prompt in `../05-image-prompts.md`; `alt_text` is the accessibility description to attach to the image.\n')
L.append('```\npython3 - <<\'PY\'\nimport csv\nrows = [r for r in csv.DictReader(open("docs/marketing/social-30-days/calendar.csv", encoding="utf-8")) if r["provider"] == "LinkedIn" and r["lang"] == "en" and r["day"] == "1"]\nfor r in rows: print(r["time_africa_tunis"], r["kind"]); print(r["text"]); print()\nPY\n```\n')
L.append('## Rules the generator enforces (it exits non-zero on any failure)\n')
L.append('- platform length limits above, with links counted at 23 characters on X and Threads;\n- banned wording (investment, investor, dividend, guarantee, leading, largest, best, "#1", "100%", literal years that would date the text);\n- the Businesses.group disclosure is appended wherever the platform is mentioned, and the platform is always described as not open yet;\n- no member counts, testimonials, rankings or return claims;\n- every row has a language URL, an image id and alt text.\n')
L.append('## Regenerate\n')
L.append('```\npython3 tools/gen/marketing/build.py          # 13 calendars + calendar.csv\npython3 tools/gen/marketing/build_images.py   # IMG-D01…D30 block in 05-image-prompts.md\npython3 tools/gen/marketing/build_readme.py   # this file\npython3 tools/gen/marketing/podcheck.py       # podcast length and wording\n```\n')
L.append('Edit the hand-written content in `tools/gen/marketing/atoms1.py` … `atoms4.py` (days 1–10, 11–20, 21–25, 26–30), never the generated `.md` files.\n')
open(os.path.join(OUT, 'README.md'), 'w', encoding='utf-8').write('\n'.join(L))
print('README written;', len(rows), 'rows')
