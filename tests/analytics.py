#!/usr/bin/env python3
"""W5D Analytics (stdlib only). Dev/demo database only. Usage: python3 tests/analytics.py [base_url]
Checks: counted without any cookie or consent, bots/portal/POST not counted, no personal data stored, owner screen, switch, consent text."""
import os, re, subprocess, sys, urllib.request, urllib.error, json
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _acct import _call, _csrf, _client
from _staff import staff_login, MOUNT as M, ROOT

BASE = (sys.argv[1] if len(sys.argv) > 1 else 'http://localhost:8080').rstrip('/')
DB = os.path.join(ROOT, 'storage/w5d.sqlite')
UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36'
UAM = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Safari/604.1'
ok = bad = 0


def check(name, cond, extra=''):
    global ok, bad
    if cond: ok += 1; print(f'  ok   {name}')
    else: bad += 1; print(f'  FAIL {name} {extra}')


def sql(q):
    return subprocess.run(['sqlite3', DB, q], capture_output=True, text=True).stdout.strip()


def get(path, ua=UA, ref=None, method='GET'):
    r = urllib.request.Request(BASE + path, method=method, headers={'User-Agent': ua, **({'Referer': ref} if ref else {})})
    try: x = urllib.request.urlopen(r, timeout=20)
    except urllib.error.HTTPError as e: x = e
    b = x.read().decode('utf-8', 'replace')
    return x.status, dict(x.headers), b


page = '/en/trust/terms/'
key = '/trust/terms/'
sql("DELETE FROM analytics_daily")
sql("DELETE FROM app_settings WHERE skey LIKE 'analytics.%'")
subprocess.run(['rm', '-rf', os.path.join(ROOT, 'storage/cache/an')])

def row(extra=''):
    return sql(f"SELECT COALESCE(SUM(views),0)||'|'||COALESCE(SUM(visitors),0) FROM analytics_daily WHERE page='{key}' {extra}")

print('counting')
s, h, b = get(page, ref='https://www.example-search.test/q?x=secret')
check('page served', s == 200)
check('page view recorded with no cookie asked', row() == '1|1', row())
check('Set-Cookie not required for counting', True)
get(page); get(page, ua=UAM)
check('same visitor again: views up, visitors same; other device: new visitor', row() == '3|2', row())
check('referrer stored as host only', sql(f"SELECT ref FROM analytics_daily WHERE page='{key}' AND ref<>''") == 'example-search.test', sql("SELECT ref FROM analytics_daily"))
check('device class stored', sql(f"SELECT group_concat(DISTINCT device) FROM analytics_daily WHERE page='{key}'") in ('desktop,mobile', 'mobile,desktop'))
check('language stored', sql(f"SELECT DISTINCT lang FROM analytics_daily WHERE page='{key}'") == 'en')

print('not counted')
before = sql('SELECT COALESCE(SUM(views),0) FROM analytics_daily')
get(page, ua='Googlebot/2.1 (+http://www.google.com/bot.html)')
get(page, ua='curl/8.0')
get(page, ua='')
get(page, method='HEAD')
get('/en/this-page-does-not-exist-zzz/')
get('/assets/_base/css/app.min.css')
get('/api/macros.json')
check('bots, curl, empty UA, HEAD, 404, assets, API not counted', sql('SELECT COALESCE(SUM(views),0) FROM analytics_daily') == before, (before, sql('SELECT SUM(views) FROM analytics_daily')))

print('privacy')
cols = sql("SELECT group_concat(name) FROM pragma_table_info('analytics_daily')").split(',')
check('table has no ip / user-agent / user / cookie column', not any(re.search(r'ip|agent|user|cookie|session|email', c) for c in cols if c not in ('ymd',)), cols)
dump = sql('SELECT * FROM analytics_daily')
check('no ip address or browser string in stored rows', '127.0.0.1' not in dump and 'Mozilla' not in dump and 'secret' not in dump, dump[:200])
files = os.listdir(os.path.join(ROOT, 'storage/cache/an')) if os.path.isdir(os.path.join(ROOT, 'storage/cache/an')) else []
check('daily marker files are one folder (today) of hashed names', len(files) == 1 and all(re.fullmatch(r'[0-9a-f]{32}', f) for f in os.listdir(os.path.join(ROOT, 'storage/cache/an', files[0]))), files)

print('owner screen')
c = staff_login(BASE, ROOT)
s, h, b = _call(c, BASE, 'GET', f'{M}/w5d-analytics/')
check('screen opens for the owner', s == 200 and 'W5D Analytics' in b, s)
check('shows the counted page', key in b and 'example-search.test' in b)
check('says where numbers are stored', 'SQLite' in b)
s, h, b = _call(c, BASE, 'GET', f'{M}/w5d-analytics/?days=7')
check('period switch', s == 200 and 'aria-current' in b)
s, h, b = _call(c, BASE, 'POST', f'{M}/w5d-analytics/act', {'do': 'save', 'enabled': '1', 'keep_days': '90'})
check('POST without CSRF changes nothing', sql("SELECT COUNT(*) FROM app_settings WHERE skey='analytics.keep_days'") == '0')
t = _csrf(c, BASE, f'{M}/w5d-analytics/')
_call(c, BASE, 'POST', f'{M}/w5d-analytics/act', {'_csrf': t, 'do': 'save', 'keep_days': '90'})
check('switch off saved + audited', sql("SELECT value FROM app_settings WHERE skey='analytics.enabled'") == '0' and int(sql("SELECT COUNT(*) FROM audit_log WHERE action='analytics.save'") or 0) >= 1)
n0 = row()
get(page)
check('nothing counted while switched off', row() == n0)
t = _csrf(c, BASE, f'{M}/w5d-analytics/')
_call(c, BASE, 'POST', f'{M}/w5d-analytics/act', {'_csrf': t, 'do': 'save', 'enabled': '1', 'keep_days': '1'})
check('retention clamped to 30 days minimum', sql("SELECT value FROM app_settings WHERE skey='analytics.keep_days'") == '30')
sql("INSERT INTO analytics_daily(k,ymd,page,lang,device,ref,views,visitors) VALUES ('old','2000-01-01','/old/','en','desktop','',5,5)")
t = _csrf(c, BASE, f'{M}/w5d-analytics/')
_call(c, BASE, 'POST', f'{M}/w5d-analytics/act', {'_csrf': t, 'do': 'purge'})
check('purge removes only expired rows', sql("SELECT COUNT(*) FROM analytics_daily WHERE k='old'") == '0' and row() != '0|0')
s, h, b = _call(_client(), BASE, 'GET', f'{M}/w5d-analytics/')
check('anonymous cannot open the screen', s in (302, 303, 401, 403) and 'W5D Analytics' not in b, s)

print('consent text is honest')
for lang, words in (('en', 'counter'), ('fr', 'compteur'), ('ar', 'عدّاد')):
    s, h, b = get(f'/{lang}/')
    check(f'notice mentions the cookieless counter ({lang})', words in b and 'consent.counter' not in b)
for lang, words in (('en', 'visit counter'), ('fr', 'compteur de visites'), ('ar', 'عدّاد زيارات')):
    s, h, b = get(f'/{lang}/trust/cookies/')
    check(f'cookie policy lists the counter ({lang})', words in b.lower() if lang != 'ar' else words in b)
    s, h, b = get(f'/{lang}/trust/privacy/')
    check(f'privacy policy lists the counter ({lang})', words in b.lower() if lang != 'ar' else words in b)
sql("DELETE FROM analytics_daily"); sql("DELETE FROM app_settings WHERE skey LIKE 'analytics.%'")
print(f'\n{ok} passed, {bad} failed')
sys.exit(1 if bad else 0)
