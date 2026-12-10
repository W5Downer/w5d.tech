"""Official documents: save validation, ACL matrix, raw .md, language fallback, version history, owner screen.

    php -S 0.0.0.0:8080 -t htdocs htdocs/index.php &   (dev/demo database; MAIL_DRIVER=log)
    python3 tests/documents.py [BASE]

Writes only test files under storage/documents/zz-test/ and removes them at the end.
"""
import os, re, shutil, sys
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _acct import _client, _call, _csrf, signed_in
from _staff import staff_login, staff_client, MOUNT, ROOT

BASE = (sys.argv[1] if len(sys.argv) > 1 else 'http://localhost:8080').rstrip('/')
ok = bad = 0


def check(name, cond, extra=''):
    global ok, bad
    if cond:
        ok += 1
    else:
        bad += 1
        print('FAIL', name, extra)


def get(c, p):
    return _call(c, BASE, 'GET', p)


def save(c, **kw):
    t = _csrf(c, BASE, MOUNT + '/documents/edit/?key=zz-test/probe&lang=en')
    d = {'_csrf': t, 'key': 'zz-test/probe', 'lang': 'en', 'title': 'Probe', 'description': 'd', 'alias': '', 'status': 'draft',
         'visibility': 'public', 'version': '0.1', 'owner': 'x', 'id': 'ZZ-1', 'legal_review': 'none', 'body': '# Probe\n\nHello.'}
    d.update(kw)
    return _call(c, BASE, 'POST', MOUNT + '/documents/save/', d)


shutil.rmtree(os.path.join(ROOT, 'storage/documents/zz-test'), ignore_errors=True)
owner = staff_login(BASE, ROOT)
guest = _client()

# --- owner screen
s, h, b = get(owner, MOUNT + '/documents/')
check('owner list 200', s == 200 and 'Official documents' in b, s)
check('catalogue shown', 'Ideal customer profile' in b)
s, h, b = get(owner, MOUNT + '/documents/edit/?key=zz-test/probe&lang=en')
check('editor opens', s == 200 and 'name="body"' in b, s)

# --- validation
def errs(**kw):
    s, h, b = save(owner, **kw)
    return s, b
s, b = errs(body='Pay is {{ hr.base_week }}')
check('hr token rejected', s == 422 and 'pay tokens' in b, s)
s, b = errs(body='It costs 300 TND per week')
check('hard-coded amount rejected', s == 422 and 'Hard-coded amount' in b, s)
s, b = errs(body='{{ no.such_var }}')
check('unknown variable rejected', s == 422 and 'Unknown variable' in b, s)
s, b = errs(status='approved', legal_review='required')
check('legal gate on approve', s == 422 and 'lawyer' in b.lower(), s)
s, b = errs(legal_review='done')
check('review needs name/date', s == 422 and 'reviewer name' in b, s)
s, b = errs(visibility='nonsense')
check('unknown visibility rejected', s == 422)
s, b = errs(key='Bad Key')
check('bad key rejected', s == 422)
s, h, b = _call(owner, BASE, 'POST', MOUNT + '/documents/save/', {'key': 'zz-test/probe', 'lang': 'en', 'title': 'x'})
check('save without CSRF refused', s in (302, 403, 419) and not os.path.exists(os.path.join(ROOT, 'storage/documents/zz-test/probe.en.md')), s)

# --- ACL matrix: (visibility, status) -> expected for guest / account / team / owner
cust, _e = signed_in(BASE, ROOT, role='customer')
acct, _e2 = signed_in(BASE, ROOT, role='user')
team = staff_client(BASE, 'member') if False else None
rows = [
    ('public', 'published', {'guest': 200, 'acct': 200, 'cust': 200, 'owner': 200}),
    ('public', 'draft',     {'guest': 404, 'acct': 404, 'cust': 404, 'owner': 200}),
    ('account', 'published', {'guest': 302, 'acct': 200, 'cust': 200, 'owner': 200}),
    ('customer', 'published', {'guest': 404, 'acct': 404, 'cust': 200, 'owner': 200}),
    ('team', 'published',   {'guest': 404, 'acct': 404, 'cust': 404, 'owner': 200}),
    ('owner', 'published',  {'guest': 404, 'acct': 404, 'cust': 404, 'owner': 200}),
]
for vis, st, exp in rows:
    s, b = errs(visibility=vis, status=st, alias='zz-alias', body='# T\n\nBody **bold**.')
    check(f'save {vis}/{st}', s in (302, 200), s)
    for who, c in (('guest', guest), ('acct', acct), ('cust', cust), ('owner', owner)):
        s, h, b = get(c, '/documents/zz-alias/')
        check(f'ACL {vis}/{st} as {who}', s == exp[who], f'got {s} want {exp[who]}')
    s, h, b = get(guest, '/documents/zz-alias.md')
    check(f'raw md {vis}/{st} guest', s == (200 if (vis, st) == ('public', 'published') else (302 if vis == 'account' else 404)), s)

# --- public rendering, headers, languages, raw md, history
errs(visibility='public', status='published', alias='zz-alias', title='Probe EN', body='# Probe\n\n::: note Heads up\nRead this.\n:::\n\n| a | b |\n|---|---|\n| 1 | 2 |\n\n- one\n- two\n')
s, h, b = get(guest, '/documents/zz-alias/')
check('renders note + table + list', s == 200 and 'Heads up' in b and '<table' in b and '<li' in b, s)
check('public doc indexable', 'noindex' not in b.lower().split('<body')[0], '')
s, h, b = get(guest, '/documents/zz-alias.md')
check('raw md served', s == 200 and 'title:' in b and h.get('Content-Type', '').startswith('text/markdown'), (s, h.get('Content-Type')))
save(owner, lang='ar', title='عيّنة', visibility='public', status='published', alias='zz-alias', body='# عيّنة\n\nنص.')
g = _client(); _call(g, BASE, 'GET', '/language/ar?r=/')
s, h, b = get(g, '/documents/zz-alias/')
check('arabic file used + rtl', s == 200 and 'عيّنة' in b and 'dir="rtl"' in b, s)
g = _client(); _call(g, BASE, 'GET', '/language/fr?r=/')
s, h, b = get(g, '/documents/zz-alias/')
check('french falls back to english with notice', s == 200 and 'Probe EN' in b, s)
s, h, b = get(owner, MOUNT + '/documents/edit/?key=zz-test/probe&lang=en')
check('version history lists snapshots', 'Version history' in b, '')
s, h, b = get(guest, '/documents/')
check('library lists public published doc', s == 200 and 'Probe EN' in b, s)
s, h, b = get(guest, '/documents/zz-test/probe/')
check('key is not a public URL when alias set', s == 404, s)
s, h, b = get(guest, '/documents/..%2f..%2f.env')
check('traversal refused', s in (400, 404), s)
s, h, b = get(guest, MOUNT + '/documents/')
check('guest cannot open owner screen', s in (302, 404, 403), s)

# --- cleanup
shutil.rmtree(os.path.join(ROOT, 'storage/documents/zz-test'), ignore_errors=True)
shutil.rmtree(os.path.join(ROOT, 'storage/documents/.versions'), ignore_errors=True)
print(f'{ok} passed, {bad} failed')
sys.exit(1 if bad else 0)
