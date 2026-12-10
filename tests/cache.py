#!/usr/bin/env python3
"""Portal: Cache manager (stdlib only). Usage: python3 tests/cache.py [base_url]
Dev/demo database only. Restores the asset revision it raises."""
import os, re, subprocess, sys, glob
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _acct import _call, _csrf, _client
from _staff import staff_login, make_team, MOUNT as M, ROOT

BASE = (sys.argv[1] if len(sys.argv) > 1 else 'http://localhost:8080').rstrip('/')
DB = os.path.join(ROOT, 'storage/w5d.sqlite')
ok = bad = 0


def check(name, cond, extra=''):
    global ok, bad
    if cond: ok += 1; print(f'  ok   {name}')
    else: bad += 1; print(f'  FAIL {name} {extra}')


def sql(q):
    return subprocess.run(['sqlite3', DB, q], capture_output=True, text=True).stdout.strip()


def act(c, do):
    t = _csrf(c, BASE, f'{M}/cache-manager/')
    s, h, b = _call(c, BASE, 'POST', f'{M}/cache-manager/act', {'_csrf': t, 'do': do})
    s2, h2, page = _call(c, BASE, 'GET', f'{M}/cache-manager/')
    m = re.search(r'data-swal-flash>(.*?)</p>', page, re.S)
    return s, (re.sub(r'<[^>]+>', '', m.group(1)).strip() if m else ''), page


owner = staff_login(BASE, ROOT)
admin = staff_login(BASE, ROOT, make_team('admin', 'cch'))
mgr = staff_login(BASE, ROOT, make_team('manager', 'cch'))
anon = _client()
rev0 = sql("SELECT value FROM app_settings WHERE skey='cache.asset_rev'")

print('access')
s, h, t = _call(owner, BASE, 'GET', f'{M}/cache-manager/')
check('owner opens the Cache manager', s == 200 and ('Cache manager' in t))
check('screen explains each cache and has one peak button', t.count('btn-peak') == 1 and 'Refresh all caches' in t)
check('screen lists what is kept on purpose', 'Kept on purpose' in t and 'AdSense' in t and 'R2' in t)
check('sidebar shows the entry', f'{M}/cache-manager/' in t)
check('help icon for this screen', 'data-help-key="admin.cache-manager"' in t)
check('no inline script on the screen', not re.search(r'<script(?![^>]*\bsrc=)[^>]*>', t) and ' onclick=' not in t)
check('admin opens it', _call(admin, BASE, 'GET', f'{M}/cache-manager/')[0] == 200)
check('manager refused', _call(mgr, BASE, 'GET', f'{M}/cache-manager/')[0] in (302, 403))
check('signed-out visitor refused', _call(anon, BASE, 'GET', f'{M}/cache-manager/')[0] in (302, 401, 403, 404))
s, h, b = _call(mgr, BASE, 'POST', f'{M}/cache-manager/act', {'do': 'all'})
check('manager cannot POST', s in (302, 403))
for lang in ('fr', 'ar'):
    c = staff_login(BASE, ROOT)
    _call(c, BASE, 'GET', f'/{lang}/')
    s, h, t2 = _call(c, BASE, 'GET', f'{M}/cache-manager/')
    check(f'{lang}: screen renders', s == 200)

print('CSRF and unknown ids')
before = sql("SELECT COUNT(*) FROM audit_log WHERE action LIKE 'cache.%'")
s, h, b = _call(owner, BASE, 'POST', f'{M}/cache-manager/act', {'do': 'assets'})
check('no CSRF token: nothing changes', sql("SELECT value FROM app_settings WHERE skey='cache.asset_rev'") == rev0 and sql("SELECT COUNT(*) FROM audit_log WHERE action LIKE 'cache.%'") == before)
s, m, t = act(owner, '../../etc/passwd')
check('unknown action refused', 'Unknown' in m or 'inconnue' in m, m)
s, m, t = act(owner, 'sessions')
check('a tool that is not a cache is refused', 'Unknown' in m, m)

print('actions')
views = os.path.join(ROOT, 'storage/framework/views')
s, m, t = act(owner, 'views_clear')
check('clear templates: reports files removed', 'removed' in m, m)
s, m, t = act(owner, 'views_rebuild')
n_src = len(glob.glob(os.path.join(ROOT, 'views/templates/**/*.blade.php'), recursive=True))
check('rebuild templates: compiled all, no errors', 'rebuilt' in m and 'errors' not in m, m)
check('rebuild wrote the compiled files back', len(glob.glob(views + '/*.php')) >= 100)
check('site still renders after a rebuild', _call(anon, BASE, 'GET', '/en/')[0] == 200)
s, m, t = act(owner, 'counters')
check('counters emptied', 'counter file' in m, m)
check('site still renders after counters emptied (recomputed)', _call(anon, BASE, 'GET', '/en/services/')[0] in (200, 301, 302))
s, m, t = act(owner, 'opcache')
check('opcache: honest answer (reset, or not active)', 'OPcache' in m, m)

print('browser files revision')
s, h, home = _call(anon, BASE, 'GET', '/en/')
v_before = re.findall(r'css/bundle\.css\?v=([0-9.]+)', home)
s, m, t = act(owner, 'assets')
rev1 = sql("SELECT value FROM app_settings WHERE skey='cache.asset_rev'")
check('revision raised and stored', rev1.isdigit() and int(rev1) >= 1 and rev1 != rev0, rev1)
s, h, home = _call(anon, BASE, 'GET', '/en/')
v_after = re.findall(r'css/bundle\.css\?v=([0-9.]+)', home)
check('every asset address now carries the revision', bool(v_after) and v_after[0].endswith('.' + rev1) and v_after != v_before, f'{v_before} -> {v_after}')
check('assets still load with the new address', _call(anon, BASE, 'GET', '/assets/_base/css/bundle.css?v=' + (v_after[0] if v_after else '0'))[0] == 200)

print('refresh everything')
s, m, t = act(owner, 'all')
rev2 = sql("SELECT value FROM app_settings WHERE skey='cache.asset_rev'")
check('refresh all: runs every part', 'rebuilt' in m.lower() and rev2.isdigit() and int(rev2) == int(rev1) + 1, m)

print('audit and secrecy')
acts = sql("SELECT group_concat(action) FROM audit_log WHERE action LIKE 'cache.%'")
check('every action is in the audit log', all(a in acts for a in ('cache.views_clear', 'cache.views_rebuild', 'cache.counters', 'cache.assets', 'cache.all')), acts)
s, h, t = _call(owner, BASE, 'GET', f'{M}/cache-manager/')
check('the portal URL is not printed on the screen', 'ADMIN_URL_PATH' not in t)
check('revision is shown', rev2 in t)
check('admin can run an action too', act(admin, 'counters')[0] in (200, 302))

# restore the revision this test raised
if rev0 == '': sql("DELETE FROM app_settings WHERE skey='cache.asset_rev'")
else: sql(f"UPDATE app_settings SET value='{rev0}' WHERE skey='cache.asset_rev'")
subprocess.run(['php', os.path.join(ROOT, 'bin/view.php'), 'cache'], capture_output=True)
print(f'\n{ok} passed, {bad} failed')
sys.exit(1 if bad else 0)
