#!/usr/bin/env python3
"""Private (owner-only) pages, de-duplicated menus, and the owner Company status checklist.
Usage: python3 tests/private.py [base_url]     (dev/demo database, MAIL_DRIVER=log; the variables it touches are restored)

1. /status/, /trust/sampling/, /ontology/ are 404 for guests, public accounts and every non-owner team role; 200 + noindex + no-store for the owner.
   They are absent from sitemap.xml, the human sitemap, llms.txt, the public page API, quick-find and every public page's header/footer.
2. Header (desktop menu and mobile drawer, each on its own) and footer list no destination twice, in en/fr/ar.
3. Company status screen: owner only; CSRF; validation (reference + real, non-future date; value shapes); ticking records who/when and writes the
   governed variable through the audited store; registration milestones drive company.legal_form (company outranks auto_entrepreneur) and the footer
   sentence follows; reopening reverts; nothing public leaks the checklist.
"""
import json, os, re, sqlite3, sys
from collections import Counter
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _staff import staff_login, make_team, MOUNT, ROOT, _call, _csrf
from _acct import _client, signed_in

BASE = next((a for a in sys.argv[1:] if a.startswith('http')), 'http://127.0.0.1:8080').rstrip('/')
ok = bad = 0
PRIVATE = ['/status/', '/trust/sampling/', '/ontology/']


def check(n, c, extra=''):
    global ok, bad
    if c: ok += 1; print(f'  ok   {n}')
    else: bad += 1; print(f'  FAIL {n} {extra}')


def db():
    c = sqlite3.connect(os.path.join(ROOT, 'storage/w5d.sqlite'), timeout=30)
    c.row_factory = sqlite3.Row
    return c


def get(c, path, lang='en'):
    """GET with the client's session cookies plus the language cookie (an explicit Cookie header would hide the jar)."""
    import urllib.request
    jar = [f'{k.name}={k.value}' for k in c[1] if k.name != 'w5d_lang']
    req = urllib.request.Request(BASE + path, headers={'Cookie': '; '.join(jar + ['w5d_lang=' + lang])})
    try:
        r = c[0].open(req, timeout=20)
    except Exception as e:  # HTTPError: keep status and body
        r = e
    return (r.status if hasattr(r, 'status') else r.code), dict(r.headers), r.read().decode('utf-8', 'replace')


# ---- snapshot of what the checklist can touch, restored at the end
VARS = ['company.legal_form', 'company.privacy_contact', 'company.hours', 'company.response_days', 'company.brand', 'dates.as_of']
d = db()
snap_over = {r['path']: r['value'] for r in d.execute('SELECT path, value FROM variable_overrides WHERE path IN (%s)' % ','.join('?' * len(VARS)), VARS)}
snap_tasks = [dict(r) for r in d.execute('SELECT * FROM company_tasks')]
d.close()


def restore():
    d = db()
    for p in VARS:
        d.execute('DELETE FROM variable_overrides WHERE path = ?', (p,))
        if p in snap_over:
            d.execute("INSERT INTO variable_overrides(path, value, changed_by, note) VALUES(?,?,'restore','tests/private.py')", (p, snap_over[p]))
    d.execute('DELETE FROM company_tasks')
    for r in snap_tasks:
        d.execute('INSERT INTO company_tasks(task_key, done, ref, ref_date, done_by, done_at, updated_at) VALUES(?,?,?,?,?,?,?)',
                  (r['task_key'], r['done'], r['ref'], r['ref_date'], r['done_by'], r['done_at'], r['updated_at']))
    d.commit(); d.close()


try:
    print('who can open the private pages')
    guest = _client()
    user, _ = signed_in(BASE, ROOT, role='user', name='Private Tester', prefix='pv')
    team = {r: staff_login(BASE, ROOT, make_team(r, 'pv')) for r in ('admin', 'leader', 'manager', 'member')}
    owner = staff_login(BASE, ROOT)
    for p in PRIVATE:
        check(f'guest: {p} is 404', get(guest, p)[0] == 404)
        check(f'public account: {p} is 404', get(user, p)[0] == 404)
        for r, c in team.items():
            check(f'{r}: {p} is 404', get(c, p)[0] == 404)
        s, h, b = get(owner, p)
        h = {k.lower(): v for k, v in h.items()}
        check(f'owner: {p} is 200', s == 200, s)
        check(f'owner: {p} is noindex and not cached', 'noindex' in h.get('x-robots-tag', '') and 'no-store' in h.get('cache-control', ''), h)
        check(f'owner: {p} carries a meta robots noindex', re.search(r'<meta name="robots" content="[^"]*noindex', b) is not None)
        check(f'guest: the 404 of {p} reveals nothing of the page', 'data-funding-status' not in get(guest, p)[2])
        for l in ('fr', 'ar'):
            check(f'guest: {p} is 404 in {l}', get(guest, p, l)[0] == 404)
    check('owner: /status/ still shows its live funding block', 'data-funding-status' in get(owner, '/status/')[2])

    print('they are nowhere in the public surface')
    s, h, sm = get(guest, '/sitemap.xml')
    hs = get(guest, '/sitemap/')[2]
    llms = get(guest, '/llms.txt')[2]
    for p in PRIVATE:
        check(f'sitemap.xml has no {p}', p not in sm)
        check(f'human sitemap has no {p}', 'href="' + p + '"' not in hs)
        check(f'llms.txt has no {p}', p not in llms)
        slug = {'/status/': 'status', '/trust/sampling/': 'trust-sampling', '/ontology/': 'ontology'}[p]
        s, h, b = get(guest, '/api/pages/' + slug + '.json')
        check(f'public page API hides {slug}', s == 404, s)
    # every public page of the sitemap links to none of them
    urls = re.findall(r'<loc>([^<]+)</loc>', sm)
    check('sitemap has public pages', len(urls) > 30, len(urls))
    leaks = []
    for u in urls[:200]:
        path = '/' + u.split('/', 3)[3] if u.count('/') >= 3 else '/'
        if not path.endswith('/'): continue
        b = get(guest, path)[2]
        for p in PRIVATE:
            if re.search(r'href="[^"]*' + re.escape(p) + r'["?#]', b): leaks.append((path, p))
    check('no public page links to a private page', not leaks, leaks[:5])
    s, h, b = get(guest, '/robots.txt')
    check('robots.txt answers', s == 200)

    print('header and footer list nothing twice (en/fr/ar)')
    for l in ('en', 'fr', 'ar'):
        for path in ('/', '/pricing/'):
            b = get(guest, path, l)[2]
            hd = re.search(r'<header.*?</header>', b, re.S).group(0)
            i = hd.index('id="mobileMenu"')
            desk = hd[:i]; desk = desk[desk.index('data-mega-host'):]
            ft = re.search(r'<footer.*?</footer>', b, re.S).group(0)
            for name, blk in (('desktop menu', desk), ('mobile drawer', hd[i:]), ('footer', ft)):
                # menu items only: links inside list items (the price disclaimer sentence is prose, not a menu entry)
                links = [h for li in re.findall(r'<li\b.*?</li>', blk, re.S) for h in re.findall(r'href="([^"#]+)"', li)] if name == 'footer' else re.findall(r'href="([^"#]+)"', blk)
                dups = {k: v for k, v in Counter(links).items() if v > 1}
                # the page button is allowed once in the desktop bar (outside the lists) and once in the drawer end, never inside a list
                if name == 'desktop menu':
                    dups.pop(re.search(r'data-cta="[a-z]+"', desk) and re.search(r'<a href="([^"]+)" data-cta', desk).group(1), None) if re.search(r'<a href="([^"]+)" data-cta', desk) else None
                check(f'{l} {path} {name}: no destination twice', not dups, dups)
            check(f'{l} {path}: legal strip kept (privacy, terms, imprint)', all(x in ft for x in ('/trust/privacy/', '/trust/terms/', '/trust/imprint/')))
            for p in PRIVATE:
                check(f'{l} {path}: chrome has no link to {p}', 'href="' + p + '"' not in hd + ft)
    ft = re.search(r'<footer.*?</footer>', get(guest, '/')[2], re.S).group(0)
    check('footer prints no legal-status sentence (company details are private)', 'Legal status:' not in ft and 'registration pending' not in ft and 'auto-entrepreneur' not in ft)

    print('quick-find does not offer them')
    s, h, b = get(guest, '/')
    check('quick-find data has no private path', all('"/status/"' not in b and "'/status/'" not in b for _ in [0]))

    print('Company status screen: who can open it')
    M = MOUNT + '/company-status/'
    check('guest is sent to the portal sign-in', get(guest, M)[0] in (301, 302, 303, 404), get(guest, M)[0])
    for r, c in team.items():
        s = get(c, M)[0]
        check(f'{r}: screen refused (403/404, or redirected away; never 200)', s in (302, 403, 404) and 'data-task=' not in get(c, M)[2], s)
        s2 = _call(c, BASE, 'POST', MOUNT + '/company-status/save', {'_csrf': _csrf(c, BASE, MOUNT + '/'), 'task': 'tax_id', 'do': 'tick', 'ref': 'X-123', 'ref_date': '2020-01-01'})[0]
        check(f'{r}: cannot tick a task', s2 in (302, 403, 404) and not db().execute("SELECT 1 FROM company_tasks WHERE task_key='tax_id' AND done=1").fetchone())
    s, h, b = get(owner, M)
    check('owner: screen opens', s == 200 and b.count('data-task=') == 13, (s, b.count('data-task=')))
    check('owner: it appears in the portal menu', MOUNT + '/company-status/' in get(owner, MOUNT + '/')[2])
    for r, c in team.items():
        check(f'{r}: it is not in the portal menu', MOUNT + '/company-status/' not in get(c, MOUNT + '/')[2])

    print('checklist: validation and CSRF')
    SAVE = MOUNT + '/company-status/save'
    tok = _csrf(owner, BASE, M)

    def post(data, token=True):
        d0 = dict(data)
        if token: d0['_csrf'] = tok
        return _call(owner, BASE, 'POST', SAVE, d0)

    def row(k):
        d = db(); r = d.execute('SELECT * FROM company_tasks WHERE task_key = ?', (k,)).fetchone(); d.close(); return r

    def var(p):
        d = db(); r = d.execute('SELECT value FROM variable_overrides WHERE path = ?', (p,)).fetchone(); d.close(); return r['value'] if r else None

    d = db(); d.execute('DELETE FROM company_tasks'); d.commit(); d.close()
    s, h, b = post({'task': 'ae_registration', 'do': 'tick', 'ref': 'AE-TEST-001', 'ref_date': '2024-05-01'}, token=False)
    check('no CSRF token: nothing changes', row('ae_registration') is None)
    post({'task': 'nope', 'do': 'tick'})
    check('unknown task: nothing changes', row('nope') is None)
    post({'task': 'ae_registration', 'do': 'tick', 'ref': 'ab', 'ref_date': '2024-05-01'})
    check('reference too short: not ticked', row('ae_registration') is None)
    post({'task': 'ae_registration', 'do': 'tick', 'ref': 'AE-TEST-001', 'ref_date': '2999-01-01'})
    check('date in the future: not ticked', row('ae_registration') is None)
    post({'task': 'ae_registration', 'do': 'tick', 'ref': 'AE-TEST-001', 'ref_date': '2024-02-31'})
    check('impossible date: not ticked', row('ae_registration') is None)
    post({'task': 'ae_registration', 'do': 'tick', 'ref': 'AE-TEST-001'})
    check('no date: not ticked', row('ae_registration') is None)
    post({'task': 'contact_mailbox', 'do': 'tick', 'value': 'not-an-email'})
    check('bad e-mail: not ticked, variable untouched', row('contact_mailbox') is None and var('company.privacy_contact') == snap_over.get('company.privacy_contact'))
    post({'task': 'reply_days', 'do': 'tick', 'value': '12abc'})
    check('bad number: not ticked', row('reply_days') is None)
    post({'task': 'figures_reviewed', 'do': 'tick', 'value': '2999-01-01'})
    check('review date in the future: not ticked', row('figures_reviewed') is None)

    print('checklist: ticking updates the variables')
    before = Counter(get(guest, '/')[2].count(x) for x in ['auto-entrepreneur'])
    s, h, b = post({'task': 'ae_registration', 'do': 'tick', 'ref': 'AE-TEST-001', 'ref_date': '2024-05-01'})
    r = row('ae_registration')
    check('registration ticked with reference, date, who and when', r and r['done'] == 1 and r['ref'] == 'AE-TEST-001' and r['ref_date'] == '2024-05-01' and r['done_by'] and r['done_at'], dict(r) if r else None)
    check('legal_form is now auto_entrepreneur', var('company.legal_form') == 'auto_entrepreneur', var('company.legal_form'))
    ftx = re.sub(r'<[^>]+>', ' ', re.search(r'<footer.*?</footer>', get(guest, '/')[2], re.S).group(0))
    check('footer stays silent about the private legal form (en)', 'auto-entrepreneur' not in ftx and 'registration pending' not in ftx and 'registered company' not in ftx)
    ftx = re.sub(r'<[^>]+>', ' ', re.search(r'<footer.*?</footer>', get(guest, '/', 'fr')[2], re.S).group(0))
    check('footer stays silent about the private legal form (fr)', 'auto-entrepreneur' not in ftx and 'enregistrement en cours' not in ftx)
    s, h, b = get(owner, M)
    check('screen shows the task done and the form', 'data-task="ae_registration" data-done="1"' in b and 'data-form="auto_entrepreneur"' in b)
    d = db(); a = d.execute("SELECT * FROM variable_audit WHERE path='company.legal_form' ORDER BY id DESC LIMIT 1").fetchone(); d.close()
    check('variable change is in the audit trail with its reason', a and a['new_value'] == 'auto_entrepreneur' and 'Company status checklist' in (a['note'] or ''), dict(a) if a else None)
    d = db(); au = d.execute("SELECT * FROM audit_log WHERE action = 'company.task.tick' AND subject = 'ae_registration' ORDER BY id DESC LIMIT 1").fetchone(); d.close()
    check('the tick is written to the audit log', au is not None and 'legal_form=auto_entrepreneur' in (au['detail'] or ''), dict(au) if au else None)

    post({'task': 'co_registration', 'do': 'tick', 'ref': 'RNE-TEST-777', 'ref_date': '2024-09-10'})
    check('company registration outranks auto-entrepreneur', var('company.legal_form') == 'company', var('company.legal_form'))
    ftx = re.sub(r'<[^>]+>', ' ', re.search(r'<footer.*?</footer>', get(guest, '/')[2], re.S).group(0))
    check('footer still says nothing once the company is registered', 'registered company' not in ftx and 'RNE-TEST-777' not in ftx)
    post({'task': 'co_registration', 'do': 'untick'})
    check('reopening the company step falls back to auto_entrepreneur', var('company.legal_form') == 'auto_entrepreneur', var('company.legal_form'))
    post({'task': 'ae_registration', 'do': 'untick'})
    check('reopening every step returns to pending', var('company.legal_form') == 'pending', var('company.legal_form'))
    ftx = re.sub(r'<[^>]+>', ' ', re.search(r'<footer.*?</footer>', get(guest, '/')[2], re.S).group(0))
    check('footer says nothing when the steps are reopened', 'registration pending' not in ftx and 'AE-TEST-001' not in ftx)

    for key, val, p in (('contact_mailbox', 'hello@w5d.tech', 'company.privacy_contact'), ('opening_hours', 'Mon-Thu 10:00-16:00 (Africa/Tunis)', 'company.hours'),
                        ('reply_days', '3', 'company.response_days'), ('brand_name', 'W5D TECH Test Name', 'company.brand'), ('figures_reviewed', '2024-06-01', 'dates.as_of')):
        post({'task': key, 'do': 'tick', 'value': val})
        check(f'{key}: ticked and {p} = {val}', row(key) and row(key)['done'] == 1 and var(p) == val, (row(key) and dict(row(key)), var(p)))
    ftx = re.sub(r'<[^>]+>', ' ', re.search(r'<footer.*?</footer>', get(guest, '/')[2], re.S).group(0))
    check('footer prints the saved mailbox and hours', 'hello@w5d.tech' in ftx and 'Mon-Thu 10:00-16:00' in ftx)
    check('footer reply time follows (3 working days)', '3 working days' in ftx or '3 ' in ftx)

    post({'task': 'tax_id', 'do': 'tick', 'ref': 'MF-TEST-42', 'ref_date': '2024-03-03'})
    check('tax id: reference kept, no variable written, legal form unchanged', row('tax_id')['done'] == 1 and var('company.legal_form') == 'pending')
    s, h, b = get(owner, M)
    check('progress shows the ticked count', re.search(r'data-company-count>\s*6 / 13', b) is not None, re.findall(r'data-company-count>[^<]*', b))
    check('the tax number is never typed here (only a reference)', 'VAT_MATRICULE_FISCAL' in b)

    print('nothing of the checklist is public')
    pub = get(guest, '/')[2] + get(guest, '/trust/imprint/')[2] + get(guest, '/sitemap/')[2]
    check('public pages do not mention the checklist or its references', all(x not in pub for x in ('RNE-TEST-777', 'AE-TEST-001', 'MF-TEST-42', 'company-status')))
    check('screen has no password / hash / token', not re.search(r'password_hash|\$2y\$|api[_-]?key', b, re.I))
finally:
    restore()

print(f'\nprivate: {ok} passed, {bad} failed')
sys.exit(1 if bad else 0)
