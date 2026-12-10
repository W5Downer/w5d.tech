#!/usr/bin/env python3
"""Site messages (stdlib only). Dev/demo database only. Usage: python3 tests/messages.py [base_url]
Checks: each place has its own text, owner override per language, validation, audit, reset, mail footer, group disclosure, access control."""
import os, re, subprocess, sys, glob, time
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _acct import _call, _csrf, _client
from _staff import staff_login, MOUNT as M, ROOT

BASE = (sys.argv[1] if len(sys.argv) > 1 else 'http://localhost:8080').rstrip('/')
DB = os.path.join(ROOT, 'storage/w5d.sqlite')
ok = bad = 0


def check(name, cond, extra=''):
    global ok, bad
    if cond: ok += 1; print(f'  ok   {name}')
    else: bad += 1; print(f'  FAIL {name} {extra}')


def sql(q):
    return subprocess.run(['sqlite3', DB, q], capture_output=True, text=True).stdout.strip()


def php(code):
    return subprocess.run(['php', '-r', "require '" + ROOT + "/bin/_boot.php'; " + code], capture_output=True, text=True, cwd=ROOT).stdout


sql("DELETE FROM app_settings WHERE skey LIKE 'msg.%'")
anon = _client()
OWN = 'ZZ-OWNER-FOOTER-TEXT'

print('defaults')
s, h, b = _call(anon, BASE, 'GET', '/en/')
check('footer box shows the built-in text', 'not a job' in b and 'Declared limits' in b)
s, h, b = _call(anon, BASE, 'GET', '/en/businesses-group/')
check('group page shows the group disclosure', 'data-bg-disclosure' in b and 'operator-affiliated' in b)
m = php("echo W5D\\SiteMessages::mail('email_footer','en');")
check('e-mail footer default is its own sentence (not the site footer one)', 'Tunisia-based programme' in m and 'dividend' not in m, m)

print('owner screen')
c = staff_login(BASE, ROOT)
s, h, b = _call(c, BASE, 'GET', M + '/site-messages/')
check('screen opens for the owner', s == 200 and 'msg-email_footer' in b and 'msg-group_footer' in b and 'msg-site_footer' in b)
check('screen lists every place', all(('msg-' + k) in b for k in ['checkout_note', 'account_note', 'notice_block', 'faq_job']))
t = _csrf(c, BASE, M + '/site-messages/')
post = lambda d: _call(c, BASE, 'POST', M + '/site-messages/act', {'_csrf': t, **d})
s, h, b = post({'slot': 'site_footer', 'do': 'save', 'text_en': OWN, 'text_fr': 'FR-pied', 'text_ar': 'AR-تذييل', 'note': ''})
check('a reason is required', s == 302 and sql("SELECT COUNT(*) FROM app_settings WHERE skey LIKE 'msg.%'") == '0')
s, h, b = post({'slot': 'site_footer', 'do': 'save', 'text_en': '<b>x</b>', 'text_fr': '', 'text_ar': '', 'note': 'test'})
check('HTML is refused', sql("SELECT COUNT(*) FROM app_settings WHERE skey LIKE 'msg.%'") == '0')
s, h, b = post({'slot': 'site_footer', 'do': 'save', 'text_en': 'x {{ no.such_var }}', 'text_fr': '', 'text_ar': '', 'note': 'test'})
check('unknown variable is refused', sql("SELECT COUNT(*) FROM app_settings WHERE skey LIKE 'msg.%'") == '0')
s, h, b = post({'slot': 'site_footer', 'do': 'save', 'text_en': '[x](javascript:alert(1))', 'text_fr': '', 'text_ar': '', 'note': 'test'})
check('javascript: link is refused', sql("SELECT COUNT(*) FROM app_settings WHERE skey LIKE 'msg.%'") == '0')
s, h, b = post({'slot': 'nope', 'do': 'save', 'text_en': 'a', 'note': 'n'})
check('unknown place is refused', s == 302 and sql("SELECT COUNT(*) FROM app_settings WHERE skey LIKE 'msg.%'") == '0')
s, h, b = _call(c, BASE, 'POST', M + '/site-messages/act', {'slot': 'site_footer', 'do': 'save', 'text_en': 'a', 'note': 'n'})
check('CSRF is enforced', sql("SELECT COUNT(*) FROM app_settings WHERE skey LIKE 'msg.%'") == '0')

print('saving')
s, h, b = post({'slot': 'site_footer', 'do': 'save', 'text_en': OWN + ' one\n' + OWN + ' two **bold**', 'text_fr': 'FR-pied', 'text_ar': 'AR-تذييل', 'note': 'wording test'})
check('saved (302)', s == 302)
check('stored per language', sql("SELECT COUNT(*) FROM app_settings WHERE skey LIKE 'msg.site_footer.%'") == '3')
check('audited in settings_audit', int(sql("SELECT COUNT(*) FROM settings_audit WHERE skey LIKE 'msg.site_footer.%' AND note LIKE '%wording test%'") or 0) >= 3)
check('audited in audit_log', int(sql("SELECT COUNT(*) FROM audit_log WHERE action='site-messages.save' AND subject='site_footer'") or 0) >= 1)
for lang, needle in [('en', OWN + ' one'), ('fr', 'FR-pied'), ('ar', 'AR-تذييل')]:
    s, h, b = _call(anon, BASE, 'GET', f'/{lang}/')
    check(f'site footer shows the owner text in {lang}', needle in b)
s, h, b = _call(anon, BASE, 'GET', '/en/')
check('bold markup rendered, items are separate bullets', '<strong>bold</strong>' in b and b.count(OWN) == 2)
check('the old sentence is gone from the footer box', 'does not promise employment' not in b.split('<footer')[-1].split('</aside>')[0])
s, h, b = _call(anon, BASE, 'GET', '/en/businesses-group/')
check('group disclosure is not changed by the site footer edit', 'operator-affiliated' in b)
m = php("echo W5D\\SiteMessages::mail('email_footer','en');")
check('e-mail footer untouched by the site footer edit', OWN not in m)

print('other places')
s, h, b = post({'slot': 'email_footer', 'do': 'save', 'text_en': 'MAILFOOT see [limits](/trust/statement/)', 'text_fr': '', 'text_ar': '', 'note': 'mail'})
m = php("echo W5D\\SiteMessages::mail('email_footer','en');")
check('e-mail footer override, links made absolute', 'MAILFOOT' in m and 'href="http' in m, m)
mf = php("echo W5D\\SiteMessages::mail('email_footer','fr');")
check('language not edited keeps the default', 'programme basé en Tunisie' in mf, mf)
s, h, b = post({'slot': 'group_footer', 'do': 'save', 'text_en': 'GROUPNOTE only here', 'text_fr': '', 'text_ar': '', 'note': 'group'})
s, h, b = _call(anon, BASE, 'GET', '/en/businesses-group/')
check('group pages show their own text', 'GROUPNOTE only here' in b)
s, h, b = _call(anon, BASE, 'GET', '/en/')
check('home page does not show the group text', 'GROUPNOTE' not in b)
s, h, b = post({'slot': 'faq_job', 'do': 'save', 'text_en': 'FAQJOB answer', 'text_fr': '', 'text_ar': '', 'note': 'faq'})
s, h, b = _call(anon, BASE, 'GET', '/en/services/heritage-digitisation/')
check('FAQ answer follows its slot', 'FAQJOB answer' in b)

print('reset')
for slot in ['site_footer', 'email_footer', 'group_footer', 'faq_job']:
    post({'slot': slot, 'do': 'reset', 'note': 'x'})
check('reset removes every override', sql("SELECT COUNT(*) FROM app_settings WHERE skey LIKE 'msg.%'") == '0')
s, h, b = _call(anon, BASE, 'GET', '/en/')
check('footer back to the built-in text', OWN not in b and 'not a job' in b)
s, h, b = post({'slot': 'site_footer', 'do': 'save', 'text_en': 'A\nB', 'text_fr': '', 'text_ar': '', 'note': 'same'})
s, h, b = post({'slot': 'site_footer', 'do': 'save', 'text_en': php("echo implode(\"\\n\", W5D\\SiteMessages::defaults('site_footer','en'));"), 'text_fr': '', 'text_ar': '', 'note': 'same as default'})
check('saving the default text again clears the override', sql("SELECT COUNT(*) FROM app_settings WHERE skey='msg.site_footer.en'") == '0')

print('access')
s, h, b = _call(anon, BASE, 'GET', M + '/site-messages/')
check('anonymous cannot open the screen', s in (302, 401, 403, 404) and 'msg-site_footer' not in b)
s, h, b = _call(anon, BASE, 'POST', M + '/site-messages/act', {'slot': 'site_footer', 'text_en': 'hack', 'note': 'x'})
check('anonymous cannot save', sql("SELECT COUNT(*) FROM app_settings WHERE skey LIKE 'msg.%'") == '0')

sql("DELETE FROM app_settings WHERE skey LIKE 'msg.%'")
print(f'\nmessages: {ok} passed, {bad} failed')
sys.exit(1 if bad else 0)
