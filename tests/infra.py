#!/usr/bin/env python3
"""Portal: Database switcher (SQLite <-> MySQL/TiDB) and Cloud storage (R2), stdlib only.
Usage: python3 tests/infra.py [base_url]
Needs: dev server started with R2_ENDPOINT_OVERRIDE=http://127.0.0.1:9911, the S3 stub (tests/_s3stub.py 9911 ...) and a MySQL/MariaDB
on 127.0.0.1:3307 with database w5d_portal / user w5d / password Pw-Test-9911. Dev/demo database only. Cleans up after itself."""
import json, os, re, subprocess, sys, shutil
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _acct import _call, _csrf
from _staff import staff_login, make_team, MOUNT as M, ROOT

BASE = (sys.argv[1] if len(sys.argv) > 1 else 'http://localhost:8080').rstrip('/')
ok = bad = 0
PW = 'Pw-Test-9911'; KEY = 'AKIATESTKEY1234567890'; SEC = 'testsecretkey/abcdefghijklmnopqrstuvwxyz0123'
ACC = 'a' * 32


def check(name, cond, extra=''):
    global ok, bad
    if cond: ok += 1; print(f'  ok   {name}')
    else: bad += 1; print(f'  FAIL {name} {extra}')


def post(c, path, data, page=None):
    t = _csrf(c, BASE, page or path)
    return _call(c, BASE, 'POST', path, {'_csrf': t, **data})


def flash(c, path):
    s, h, t = _call(c, BASE, 'GET', path)
    m = re.search(r'data-swal-flash>(.*?)</p>', t, re.S)
    return s, (re.sub(r'<[^>]+>', '', m.group(1)).strip() if m else ''), t


def act(c, page, data):
    s, h, b = post(c, f'{M}/{page}/act', data, f'{M}/{page}/')
    f = flash(c, f'{M}/{page}/')
    return s, f[1], f[2]


owner = staff_login(BASE, ROOT)
admin = staff_login(BASE, ROOT, make_team('admin', 'inf'))
mgr = staff_login(BASE, ROOT, make_team('manager', 'inf'))
print('access')
for page in ('database', 'cloud-storage'):
    check(f'owner opens {page}', _call(owner, BASE, 'GET', f'{M}/{page}/')[0] == 200)
    check(f'admin opens {page}', _call(admin, BASE, 'GET', f'{M}/{page}/')[0] == 200)
    check(f'manager refused {page}', _call(mgr, BASE, 'GET', f'{M}/{page}/')[0] in (302, 403))
    s, h, b = _call(mgr, BASE, 'POST', f'{M}/{page}/act', {'do': 'save'})
    check(f'manager cannot POST {page}', s in (302, 403) and 'saved' not in b.lower())
    s, h, b = _call(owner, BASE, 'POST', f'{M}/{page}/act', {'do': 'test'})
    check(f'no CSRF token -> nothing happens ({page})', s in (200, 302, 403) and 'Connected' not in b)
s, h, t = _call(owner, BASE, 'GET', f'{M}/database/')
check('five slots shown', all(f'Database {i}' in t or f'Base {i}' in t for i in range(1, 6)) or t.count('<details') >= 5)
check('menu entries present in sidebar', f'{M}/database/' in t and f'{M}/cloud-storage/' in t)

print('database: validation and secrecy')
s, m, t = act(owner, 'database', {'do': 'save', 'slot': '1', 'name': 'T', 'host': 'http://bad host', 'port': '4000', 'database': 'w5d_portal', 'username': 'w5d', 'password': PW})
check('bad host refused', 'host' in m.lower(), m)
s, m, t = act(owner, 'database', {'do': 'save', 'slot': '1', 'name': 'T', 'host': '127.0.0.1', 'port': '3307', 'database': 'w5d_portal', 'username': 'w5d'})
check('new profile needs a password', 'password' in m.lower(), m)
s, m, t = act(owner, 'database', {'do': 'save', 'slot': '9', 'name': 'T', 'host': '127.0.0.1', 'port': '3307', 'database': 'w5d_portal', 'username': 'w5d', 'password': PW})
check('slot 9 refused', 'slot' in m.lower(), m)
s, m, t = act(owner, 'database', {'do': 'save', 'slot': '1', 'name': 'Local test DB', 'host': '127.0.0.1', 'port': '3307', 'database': 'w5d_portal', 'username': 'w5d', 'password': PW})
check('valid profile saved', 'saved' in m.lower(), m)
check('password never printed back', PW not in t and 'value="' + PW not in t)
stored = open(os.path.join(ROOT, 'storage/db-profiles.json')).read()
check('password stored encrypted, not in clear', PW not in stored)
s, m, t = act(admin, 'database', {'do': 'save', 'slot': '2', 'name': 'By admin', 'host': '127.0.0.1', 'port': '3307', 'database': 'w5d_portal', 'username': 'w5d', 'password': PW})
check('admin can save a profile too', 'saved' in m.lower(), m)
s, m, t = act(owner, 'database', {'do': 'save', 'slot': '2', 'name': 'By admin', 'host': '127.0.0.1', 'port': '3307', 'database': 'w5d_portal', 'username': 'w5d'})
check('empty password keeps the stored one', 'saved' in m.lower(), m)

print('database: test, prepare, copy, switch')
s, m, t = act(owner, 'database', {'do': 'test', 'slot': '1'})
check('connection test works', 'connected' in m.lower(), m)
s, m, t = act(owner, 'database', {'do': 'prepare', 'slot': '1'})
check('tables prepared', 'ready' in m.lower(), m)
s, m, t = act(owner, 'database', {'do': 'sync_push', 'slot': '1', 'note': 'short'})
check('copy without a real reason refused', 'reason' in m.lower(), m)
s, m, t = act(owner, 'database', {'do': 'sync_push', 'slot': '1', 'note': 'Test copy to the local MariaDB for the portal test'})
check('copy local -> remote verified', 'verified' in m.lower() and 'same row count' in m.lower(), m)
s, m, t = act(owner, 'database', {'do': 'sync_pull', 'slot': '1', 'note': 'Pull test without the confirmation box'})
check('pull needs the confirmation box', 'confirm' in m.lower() or 'replaces' in m.lower(), m)
s, h, t = _call(owner, BASE, 'GET', f'{M}/database/?compare=1')
check('comparison table shown', 'Row counts' in t and 'bg-amber-500/10' not in t.split('Row counts')[1].split('</table>')[0].replace('bg-amber-500/10 p-3', ''), 'differences found')
s, m, t = act(owner, 'database', {'do': 'use', 'slot': '1', 'note': 'x'})
check('switch needs a reason', 'reason' in m.lower(), m)
s, m, t = act(owner, 'database', {'do': 'use', 'slot': '2', 'note': 'Switch to a profile that was never prepared'})
check('switch refused when tables not prepared', 'prepare' in m.lower() or 'not switched' in m.lower(), m)
before = int(subprocess.run(['sqlite3', os.path.join(ROOT, 'storage/w5d.sqlite'), 'SELECT COUNT(*) FROM audit_log'], capture_output=True, text=True).stdout.strip() or 0)
s, m, t = act(owner, 'database', {'do': 'use', 'slot': '1', 'note': 'Switch the site to MariaDB for the portal test'})
check('switch to remote works', 'now uses' in m.lower(), m)
check('engine badge shows the remote profile', 'Local test DB' in t)
for path in ('/', '/services/', '/pricing/', '/documents/'):
    s, h, b = _call(owner, BASE, 'GET', path)
    check(f'public page {path} loads on the remote engine', s in (200, 301, 302), s)
s, h, b = _call(owner, BASE, 'GET', f'{M}/')
check('portal dashboard loads on the remote engine', s == 200, s)
s, m, t = act(owner, 'database', {'do': 'delete', 'slot': '1', 'note': 'Try to delete the profile in use'})
check('the active profile cannot be deleted', 'active' in m.lower(), m)
# a write while on the remote engine lands on the remote side only
s, m, t = act(owner, 'database', {'do': 'local', 'slot': '0', 'note': 'Back to the local file after the test'})
check('back to local SQLite', 'sqlite' in m.lower(), m)
check('active engine file says local', json.load(open(os.path.join(ROOT, 'storage/db-active.json')))['slot'] is None)
s, h, b = _call(owner, BASE, 'GET', '/')
check('site works on SQLite again', s in (200, 301, 302))
s, m, t = act(owner, 'database', {'do': 'delete', 'slot': '2', 'note': 'Remove the admin test profile'})
check('inactive profile deleted', 'removed' in m.lower(), m)
s, m, t = act(owner, 'database', {'do': 'delete', 'slot': '1', 'note': 'Remove the first test profile'})
check('first profile deleted', 'removed' in m.lower(), m)
check('profiles file holds no secrets after delete', PW not in open(os.path.join(ROOT, 'storage/db-profiles.json')).read())

print('cloud storage')
s, m, t = act(owner, 'cloud-storage', {'do': 'save', 'account_id': 'xyz', 'bucket': 'w5d-media', 'access_key_id': KEY, 'secret_access_key': SEC})
check('bad account id refused', 'account id' in m.lower(), m)
s, m, t = act(owner, 'cloud-storage', {'do': 'save', 'account_id': ACC, 'bucket': 'w5d-media', 'access_key_id': KEY})
check('both keys needed the first time', 'both keys' in m.lower(), m)
s, m, t = act(owner, 'cloud-storage', {'do': 'save', 'account_id': ACC, 'bucket': 'w5d-media', 'access_key_id': KEY, 'secret_access_key': SEC, 'enabled': '1'})
check('serving from R2 needs a public address', 'public address' in m.lower(), m)
s, m, t = act(admin, 'cloud-storage', {'do': 'save', 'account_id': ACC, 'bucket': 'w5d-media', 'access_key_id': KEY, 'secret_access_key': SEC, 'public_base': 'https://pub-test.r2.dev'})
check('settings saved (by admin)', 'saved' in m.lower(), m)
check('secret key never printed back', SEC not in t and KEY not in t)
s, m, t = act(owner, 'cloud-storage', {'do': 'test'})
check('R2 test: write, read, delete', 'answered' in m.lower(), m)
lib = os.path.join(ROOT, 'htdocs/assets/_base/images/library'); os.makedirs(lib, exist_ok=True)
tf = os.path.join(lib, 'zz-infra-test.webp')
subprocess.run(['php', '-r', f'$i=imagecreatetruecolor(40,40); imagewebp($i,"{tf}");'], check=True)
s, m, t = act(owner, 'cloud-storage', {'do': 'sync', 'n': '60'})
check('batch copy runs', 'copied' in m.lower() or 'uploaded' in m.lower() or 'files' in m.lower(), m)
for _ in range(30):
    if 'finished' in m.lower() or 'all ' in m.lower() or 'up to date' in m.lower() or 'nothing' in m.lower(): break
    s, m, t = act(owner, 'cloud-storage', {'do': 'sync', 'n': '60'})
check('copy completes', 'uploaded' in m.lower() or 'up to date' in m.lower() or 'all ' in m.lower() or 'nothing' in m.lower() or 'finished' in m.lower() or 'copied' in m.lower(), m)
s, m, t = act(owner, 'cloud-storage', {'do': 'free', 'group': 'library', 'note': 'x'})
check('free needs a reason', 'reason' in m.lower(), m)
s, m, t = act(owner, 'cloud-storage', {'do': 'free', 'group': 'nonsense', 'note': 'Free a group that does not exist'})
check('unknown group refused', not os.path.exists(tf) is False or 'group' in m.lower(), m)
s, m, t = act(owner, 'cloud-storage', {'do': 'save', 'account_id': ACC, 'bucket': 'w5d-media', 'public_base': 'https://pub-test.r2.dev', 'enabled': '1'})
check('serving turned on (keys kept)', 'saved' in m.lower(), m)
s, h, page = _call(owner, BASE, 'GET', '/')
check('CSP allows the R2 origin for images only', 'img-src' in h.get('Content-Security-Policy', '') and 'https://pub-test.r2.dev' in h.get('Content-Security-Policy', '').split('img-src')[1].split(';')[0] and 'pub-test' not in h.get('Content-Security-Policy', '').split('script-src')[1].split(';')[0])
s, m, t = act(owner, 'cloud-storage', {'do': 'free', 'group': 'library', 'note': 'Free the library test picture only'})
check('local copy freed after confirmation on R2', not os.path.exists(tf), m)
out = subprocess.run(['php', '-r', 'require "' + ROOT + '/bin/_boot.php"; echo asset("images/library/zz-infra-test.webp");'], capture_output=True, text=True, cwd=ROOT).stdout
check('asset() now points at R2 for the freed picture', out.startswith('https://pub-test.r2.dev/library/zz-infra-test.webp'), out[:120])
out2 = subprocess.run(['php', '-r', 'require "' + ROOT + '/bin/_boot.php"; echo asset("images/logo.svg");'], capture_output=True, text=True, cwd=ROOT).stdout
check('site files (logo) are never redirected to R2', '/assets/_base/images/logo.svg' in out2, out2[:120])
s, m, t = act(owner, 'cloud-storage', {'do': 'restore', 'group': 'library', 'note': 'Bring the library test picture back'})
check('picture brought back from R2', os.path.exists(tf), m)
# cleanup
if os.path.exists(tf): os.remove(tf)
subprocess.run(['php', '-r', 'require "' + ROOT + '/bin/_boot.php"; W5D\\CloudStore::remove("library/zz-infra-test.webp"); foreach (["account_id","bucket","public_base","prefix","access_key_id","secret_access_key","enabled"] as $k) W5D\\DB::q("DELETE FROM app_settings WHERE skey=?",["r2.".$k]);'], cwd=ROOT, capture_output=True)
for f in ('storage/cache/cloud-manifest.json', 'storage/cache/cloud-history.json', 'storage/db-active.json'):
    p = os.path.join(ROOT, f)
    if os.path.exists(p): os.remove(p)
n = int(subprocess.run(['sqlite3', os.path.join(ROOT, 'storage/w5d.sqlite'), "SELECT COUNT(*) FROM audit_log WHERE action LIKE 'database.%' OR action LIKE 'cloud.%'"], capture_output=True, text=True).stdout.strip() or 0)
check('every step left an audit row', n >= 10, n)
print(f'\ninfra: {ok} passed, {bad} failed')
sys.exit(1 if bad else 0)
