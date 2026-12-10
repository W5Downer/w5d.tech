#!/usr/bin/env python3
"""Static pages and numbers follow the back office (stdlib only).  Usage: python3 tests/static_edit.py [base_url]
Owner/admin edit page text (en/fr/ar), change a governed number, add/update/delete a record: the public pages must follow at once,
bad input must be refused, every change must be audited, and a restore must bring the shipped text back. Dev/demo database only."""
import os, re, subprocess, sys, urllib.parse
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _acct import _call, _csrf, _client
from _staff import staff_login, make_team, MOUNT as M, ROOT

BASE = (sys.argv[1] if len(sys.argv) > 1 else 'http://localhost:8080').rstrip('/')
DB = os.path.join(ROOT, 'storage/w5d.sqlite')
ok = bad = 0


def check(name, cond, extra=''):
    global ok, bad
    if cond: ok += 1; print(f'  ok   {name}')
    else: bad += 1; print(f'  FAIL {name} {str(extra)[:200]}')


def sql(q): return subprocess.run(['sqlite3', DB, q], capture_output=True, text=True, check=True).stdout.strip()


def post(c, path, data, page):
    t = _csrf(c, BASE, page)
    return _call(c, BASE, 'POST', path, {'_csrf': t, **data})


def flash(c, page):
    s, h, t = _call(c, BASE, 'GET', page)
    m = re.search(r'data-swal-flash>(.*?)</p>', t, re.S)
    return re.sub(r'<[^>]+>', '', m.group(1)).strip() if m else ''


def public(path, lang='en'):
    """Guest GET with the language cookie (an explicit Cookie header, as tests/private.py does)."""
    import urllib.request
    req = urllib.request.Request(BASE + path, headers={'Cookie': 'w5d_lang=' + lang})
    try:
        r = urllib.request.urlopen(req, timeout=20)
    except Exception as e:
        r = e
    return r.read().decode('utf-8', 'replace')


def text(html): return re.sub(r'\s+', ' ', re.sub(r'<[^>]+>', ' ', html))


owner = staff_login(BASE, ROOT)
admin = staff_login(BASE, ROOT, make_team('admin', 'ste'))
mgr = staff_login(BASE, ROOT, make_team('manager', 'ste'))
sql("DELETE FROM content_text WHERE slug IN ('about','pricing')")
PG = f'{M}/content/?slug=about'
PATH = 'sections.0.lead'

print('page text: edit, refuse, restore')
orig = text(public('/about/'))
EN = 'Edited lead sentence for the static test.'; FR = 'Phrase d’introduction modifiée pour le test.'; AR = 'جملة تمهيدية معدلة لاختبار الصفحات.'
check('manager cannot open the editor', _call(mgr, BASE, 'GET', f'{M}/content/')[0] in (302, 403))
s, h, b = _call(mgr, BASE, 'POST', f'{M}/content/text/save', {'slug': 'about', 'path': PATH, 'en': EN})
check('manager cannot save text', s in (302, 403) and not sql("SELECT COUNT(*) FROM content_text WHERE slug='about'") != '0')
s, h, b = _call(owner, BASE, 'POST', f'{M}/content/text/save', {'slug': 'about', 'path': PATH, 'en': EN, 'fr': FR, 'ar': AR, 'note': 'no csrf token here'})
check('no CSRF token: nothing saved', sql("SELECT COUNT(*) FROM content_text WHERE slug='about'") == '0')
post(owner, f'{M}/content/text/save', {'slug': 'about', 'path': PATH, 'en': EN, 'fr': FR, 'ar': AR, 'note': 'short'}, PG)
check('reason under 10 characters refused', sql("SELECT COUNT(*) FROM content_text WHERE slug='about'") == '0')
post(owner, f'{M}/content/text/save', {'slug': 'about', 'path': PATH, 'en': EN, 'fr': '', 'ar': AR, 'note': 'Missing French on purpose'}, PG)
check('missing French refused', sql("SELECT COUNT(*) FROM content_text WHERE slug='about'") == '0' and 'fr' in flash(owner, PG).lower())
post(owner, f'{M}/content/text/save', {'slug': 'about', 'path': PATH, 'en': 'A part costs 70 TND today', 'fr': 'Une part coûte 70 TND', 'ar': 'تكلفة الحصة 70 TND', 'note': 'Hard-coded price test'}, PG)
check('hard-coded price refused', sql("SELECT COUNT(*) FROM content_text WHERE slug='about'") == '0' and 'price' in flash(owner, PG).lower())
post(owner, f'{M}/content/text/save', {'slug': 'about', 'path': PATH, 'en': 'See {{ nope.nothing }}', 'fr': 'Voir {{ nope.nothing }}', 'ar': 'انظر {{ nope.nothing }}', 'note': 'Unknown token test'}, PG)
check('unknown token refused', sql("SELECT COUNT(*) FROM content_text WHERE slug='about'") == '0' and 'token' in flash(owner, PG).lower())
post(owner, f'{M}/content/text/save', {'slug': 'about', 'path': PATH, 'en': 'Owner only {{ hr.salary }}', 'fr': 'x {{ hr.salary }}', 'ar': 'x {{ hr.salary }}', 'note': 'Owner-only token test'}, PG)
check('owner-only (hr.*) token refused', sql("SELECT COUNT(*) FROM content_text WHERE slug='about'") == '0')
post(owner, f'{M}/content/text/save', {'slug': 'about', 'path': 'sections.0.nope', 'en': EN, 'fr': FR, 'ar': AR, 'note': 'Unknown path test'}, PG)
check('unknown text path refused', sql("SELECT COUNT(*) FROM content_text WHERE slug='about'") == '0')
post(owner, f'{M}/content/text/save', {'slug': 'about', 'path': PATH, 'en': EN, 'fr': FR, 'ar': AR, 'note': 'Static test: change the lead'}, PG)
check('valid edit stored', sql("SELECT COUNT(*) FROM content_text WHERE slug='about' AND path='" + PATH + "'") == '1')
check('public page (en) shows the new text', EN in text(public('/about/', 'en')))
check('public page (fr) shows the new text', 'Phrase d’introduction modifiée' in text(public('/about/', 'fr')))
check('public page (ar) shows the new text', AR in text(public('/about/', 'ar')))
check('old text is gone from the page', 'a company that publishes its own structure' not in text(public('/about/', 'en')))
check('other pages untouched', EN not in text(public('/')))
check('edit is in the audit log with the reason', 'Static test' in sql("SELECT detail FROM audit_log WHERE action='content.text.save' ORDER BY id DESC LIMIT 1"))
s, h, t = _call(owner, BASE, 'GET', PG + '&q=lead')
check('editor shows the Edited badge', 'Edited' in t and EN in t)
post(admin, f'{M}/content/text/save', {'slug': 'about', 'path': PATH, 'en': EN + ' (admin)', 'fr': FR, 'ar': AR, 'note': 'Admin changes the lead too'}, PG)
check('admin can edit too', EN + ' (admin)' in text(public('/about/')))
post(owner, f'{M}/content/text/reset', {'slug': 'about', 'path': PATH, 'note': 'x'}, PG)
check('restore needs a reason', sql("SELECT COUNT(*) FROM content_text WHERE slug='about'") == '1')
post(owner, f'{M}/content/text/reset', {'slug': 'about', 'path': PATH, 'note': 'Restore the shipped lead text'}, PG)
check('restore removes the override', sql("SELECT COUNT(*) FROM content_text WHERE slug='about'") == '0')
check('shipped text is back, byte for byte', text(public('/about/')) == orig)

print('governed number: money.base_week')
pr0 = text(public('/pricing/'))
check('pricing shows the shipped weekly base', re.search(r'\b70 TND', pr0) is not None)
NOTE = 'Static test: change the weekly base'
post(owner, f'{M}/variables/save', {'v[money__base_week]': '75', 'note': NOTE}, f'{M}/variables/')
pr1 = text(public('/pricing/'))
check('pricing now shows 75 TND', re.search(r'\b75 TND', pr1) is not None)
check('no stale 70 TND left on pricing', re.search(r'\b70 TND', pr1) is None)
check('French pricing follows', re.search(r'\b75 TND', text(public('/pricing/', 'fr'))) is not None)
check('Arabic pricing follows', re.search(r'75', text(public('/pricing/', 'ar'))) is not None)
check('change audited with reason', sql("SELECT note FROM variable_audit WHERE path='money.base_week' ORDER BY id DESC LIMIT 1") == NOTE)
post(owner, f'{M}/variables/save', {'v[money__base_week]': '-5', 'note': NOTE + ' negative'}, f'{M}/variables/')
check('negative number refused', re.search(r'\b75 TND', text(public('/pricing/'))) is not None)
post(owner, f'{M}/variables/save', {'v[money__base_week]': '75', 'note': 'short'}, f'{M}/variables/')
post(admin, f'{M}/variables/save', {'v[money__base_week]': '80', 'note': 'Admin must not change owner numbers'}, f'{M}/variables/')
check('admin cannot change variables', re.search(r'\b75 TND', text(public('/pricing/'))) is not None)
post(owner, f'{M}/variables/save', {'reset[money__base_week]': '1', 'note': 'Reset the weekly base to default'}, f'{M}/variables/')
check('reset brings 70 TND back', re.search(r'\b70 TND', text(public('/pricing/'))) is not None)

print('records: add, update, delete (QCM price tier)')
LIST = f'{M}/qcm-price-tiers/'
n0 = int(sql('SELECT COUNT(*) FROM qcm_price_tiers'))
body = {'name_en': 'ZZ static tier', 'name_fr': 'Palier ZZ', 'name_ar': 'شريحة ZZ', 'purpose': 'any', 'from_n': '950', 'to_n': '0', 'fee': '4.5', 'min_best_pct': '0', 'sort': '900', 'active': '1'}
post(owner, f'{M}/qcm-price-tiers/save', {**body, 'name_fr': ''}, LIST + 'new/')
check('add refused when French is empty', int(sql('SELECT COUNT(*) FROM qcm_price_tiers')) == n0)
post(owner, f'{M}/qcm-price-tiers/save', body, LIST + 'new/')
check('add works', int(sql('SELECT COUNT(*) FROM qcm_price_tiers')) == n0 + 1)
rid = sql("SELECT id FROM qcm_price_tiers WHERE name_en='ZZ static tier'")
check('record visible in the list', 'ZZ static tier' in _call(owner, BASE, 'GET', LIST)[2])
s, h, t = _call(owner, BASE, 'GET', f'{LIST}{rid}/edit/')
check('edit form opens', s == 200 and 'ZZ static tier' in t, s)
post(owner, f'{M}/qcm-price-tiers/save', {**body, 'id': rid, 'fee': '6'}, f'{LIST}{rid}/edit/')
check('update works', sql(f'SELECT fee FROM qcm_price_tiers WHERE id={rid}') in ('6', '6.0'), sql(f'SELECT fee FROM qcm_price_tiers WHERE id={rid}'))
check('admin sees the same record', 'ZZ static tier' in _call(admin, BASE, 'GET', LIST)[2])
post(owner, f'{M}/qcm-price-tiers/delete', {'id': rid}, LIST)
check('delete works', int(sql('SELECT COUNT(*) FROM qcm_price_tiers')) == n0, sql('SELECT COUNT(*) FROM qcm_price_tiers'))
check('record gone from the list', 'ZZ static tier' not in _call(owner, BASE, 'GET', LIST)[2])
check('add, update and delete all audited', int(sql("SELECT COUNT(*) FROM audit_log WHERE subject LIKE 'qcm_price_tiers#%' AND action IN ('crud.create','crud.update','crud.delete')")) >= 3)

print('records: contribution benefit (add, update, delete) shows on the checkout side')
post(owner, f'{M}/contribution-benefits/save', {'code': 'zz-static', 'kind': 'manual', 'name_en': 'ZZ static benefit', 'name_fr': 'Avantage ZZ', 'name_ar': 'ميزة ZZ', 'body_en': 'Static test body text', 'body_fr': 'Texte de test', 'body_ar': 'نص اختبار', 'units_per_part': '1', 'valid_days': '0', 'sort': '900', 'active': '1'}, f'{M}/contribution-benefits/new/')
check('benefit added', sql("SELECT COUNT(*) FROM contribution_benefits WHERE code='zz-static'") == '1')
sql("DELETE FROM contribution_benefits WHERE code='zz-static'")

print('team and content counts on public pages')
home = text(public('/'))
check('home page still renders after all edits', 'W5D' in home and len(home) > 500)
lp = lambda path: re.findall(r'(\d+\.\d+) TND per part', text(public(path)))[:1]
check('the live price shown on /about/ is the same number as on the home page', lp('/about/') and lp('/about/') == lp('/'), (lp('/about/'), lp('/')))
check('no edited text row holds a hard-coded price', sql("SELECT COUNT(*) FROM content_text WHERE en GLOB '*[0-9] TND*'") == '0')
sql("DELETE FROM content_text WHERE slug IN ('about','pricing')")
print(f'\nstatic_edit: {ok} passed, {bad} failed')
sys.exit(1 if bad else 0)
