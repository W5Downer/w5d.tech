#!/usr/bin/env python3
"""Full-screen QCM round, in a real browser (Playwright + chromium) plus HTTP checks.
Covers: questions hidden behind the gate, full screen entered on click, same window (no popup, links disabled, no outbound chrome),
exit / hidden-tab events recorded and re-gated, graded round closed after too many exits, reload counted, full screen left after submit,
no-API fallback, owner switch (qcm.require_fullscreen), CSRF + auth on the guard endpoint.
Usage: python3 tests/qcm_fullscreen.py [base_url]   (dev server on 127.0.0.1:8080, MAIL_DRIVER=log)"""
import json, os, re, sys
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _prog import *
from _acct import _client
from playwright.sync_api import sync_playwright


def cookies_of(c):
    host = BASE.split('//')[1].split(':')[0]
    return [{'name': k.name, 'value': k.value, 'domain': host, 'path': '/'} for k in c[1]]


def start_round(c, rule=1):
    s, h, b = post(c, '/account/qcm/start', {'rule': rule, 'service': 'networking'}, token_from='/account/qcm/')
    m = re.search(r'/account/qcm/attempt/(\d+)/', loc(h))
    return int(m.group(1)) if m else None


def row(aid):
    return q1('SELECT * FROM qcm_attempts WHERE id=?', (aid,))


c, email, uid = new_user()
s, h, b = post(c, '/account/qcm/service', {'service': 'networking'}, token_from='/account/qcm/')
aid = start_round(c)
check('a practice round starts', aid is not None)

section('server side')
s, h, b = call(c, 'GET', f'/account/qcm/attempt/{aid}/')
check('page carries the full-screen gate with a begin button', 'data-qcm-gate' in b and 'data-qcm-fs' in b, s)
check('the gate explains same window and deterrent honesty', 'in this window' in b.lower() and 'deterrent' in b.lower())
check('no language panel, footer or cookie panel inside an open round', 'aside-lang' not in b and 'data-cookie-notice' not in b and 'footer-mini' not in b)
check('the brand is not a link and there is no back link in an open round', 'data-round-brand' in b and 'class="back"' not in b)
s, h, b = call(c, 'POST', '/account/qcm/guard', {'attempt': aid, 'event': 'exit'})
check('guard without CSRF -> 419', s == 419, s)
s, h, b = call(guest := _client(), 'POST', '/account/qcm/guard', {'attempt': aid, 'event': 'exit'})
check('guard without a session -> 401', s == 401, s)
s, h, b = post(c, '/account/qcm/guard', {'attempt': aid, 'event': 'bogus'}, token_from='/account/qcm/')
check('unknown event -> 409', s == 409, s)
s, h, b = post(c, '/account/qcm/guard', {'attempt': 999999, 'event': 'exit'}, token_from='/account/qcm/')
check('another person\'s / unknown attempt -> 404', s == 404, s)
for lang_code, word in (('fr', 'plein écran'), ('ar', 'ملء الشاشة')):
    c2, _, _ = new_user(prefix='fs' + lang_code)
    call(c2, 'GET', f'/language/{lang_code}?r=/account/qcm/')
    post(c2, '/account/qcm/service', {'service': 'networking'}, token_from='/account/qcm/')
    a2 = start_round(c2)
    s, h, b = call(c2, 'GET', f'/account/qcm/attempt/{a2}/')
    check(f'gate is translated ({lang_code})', word in b, s)
    run('UPDATE qcm_attempts SET status="submitted" WHERE id=?', (a2,))

section('browser: practice round')
with sync_playwright() as pw:
    br = pw.chromium.launch(args=['--use-fake-ui-for-media-stream'])
    errors = []

    def page_for(cookies, **kw):
        x = br.new_context(ignore_https_errors=True, service_workers='block', locale='en-US', viewport={'width': 1100, 'height': 800}, **kw)
        x.add_cookies(cookies)
        p = x.new_page()
        p.on('pageerror', lambda e: errors.append(str(e)))
        popups = []
        x.on('page', lambda pg: popups.append(pg) if pg != p else None)
        return x, p, popups

    x, p, popups = page_for(cookies_of(c))
    p.goto(f'{BASE}/account/qcm/attempt/{aid}/'); p.wait_for_load_state('load')
    check('gate is shown and the first question is not visible', p.locator('[data-qcm-gate]').is_visible() and not p.locator('.qcm-step.is-current').first.is_visible())
    check('the page is not in full screen before the click', not p.evaluate('()=>!!document.fullscreenElement'))
    p.locator('[data-qcm-fs]').click(); p.wait_for_timeout(700)
    inside = p.evaluate('()=>!!document.fullscreenElement')
    check('clicking begin enters full screen', inside)
    check('the gate closes and the question shows', not p.locator('[data-qcm-gate]').is_visible() and p.locator('.qcm-step.is-current').first.is_visible())
    check('entry recorded on the attempt', row(aid)['fullscreen'] == 1, row(aid))
    p.locator('.qcm-step.is-current input').first.check(); p.wait_for_timeout(300)
    p.locator('[data-qcm-next]').click()
    # same window
    before = len(x.pages)
    r = p.evaluate("()=>{var w=window.open('https://example.com/');return w===null}")
    check('window.open is neutralised', r)
    p.evaluate("()=>{var a=document.createElement('a');a.href='/trust/privacy/';a.target='_blank';a.textContent='x';a.id='probe';document.querySelector('[data-qcm-wrap]').appendChild(a)}")
    p.evaluate("()=>document.getElementById('probe').click()"); p.wait_for_timeout(300)
    check('a link click opens no new tab/window and does not navigate', len(x.pages) == before and '/account/qcm/attempt/' in p.url)
    check('a notice tells that links are off', 'disabled' in p.locator('[data-qcm-linknote]').inner_text().lower())
    # leave full screen
    p.evaluate('()=>document.exitFullscreen()'); p.wait_for_timeout(700)
    check('leaving full screen re-shows the gate', p.locator('[data-qcm-gate]').is_visible() and not p.locator('.qcm-step.is-current').first.is_visible())
    check('the gate says the timer did not stop', 'timer did not stop' in p.locator('[data-qcm-gate-msg]').inner_text())
    check('the exit is recorded', row(aid)['exits'] == 1, row(aid))
    p.locator('[data-qcm-fs]').click(); p.wait_for_timeout(700)
    check('begin again returns to full screen and the question', p.evaluate('()=>!!document.fullscreenElement') and p.locator('.qcm-step.is-current').first.is_visible())
    check('the answer given before the exit is still there', p.locator('.qcm-step').first.locator('input:checked').count() == 1)
    # submit
    p.locator('[data-qcm-submit]').click(); p.wait_for_timeout(500)
    if p.locator('.w5-dlg .w5-btn-main').count():
        p.locator('.w5-dlg .w5-btn-main').last.click()
    p.wait_for_url('**/attempt/*/'); p.wait_for_load_state('load'); p.wait_for_timeout(800)
    check('submit lands on the result in the same tab', p.locator('[data-qcm-result]').count() == 1, p.url)
    check('full screen is left after the round', not p.evaluate('()=>!!document.fullscreenElement'))
    check('the result shows the integrity line', p.locator('[data-qcm-integrity]').count() == 1)
    check('no popup was ever opened', len(popups) == 0)
    x.close()

    section('browser: graded round closes after too many exits; reload counted')
    run_pass = None
    c3, e3, u3 = new_user(prefix='fsg')
    post(c3, '/account/qcm/service', {'service': 'networking'}, token_from='/account/qcm/')
    rid = q1("SELECT id FROM qcm_rules WHERE active=1 AND purpose='certification' ORDER BY id LIMIT 1")
    if rid:
        # make the round startable regardless of gates/fee, then hand the person an open graded attempt
        s, h, b = post(c3, '/account/qcm/start', {'rule': rid, 'service': 'networking'}, token_from='/account/qcm/')
    g = q1("SELECT id FROM qcm_attempts WHERE user_id=? AND status='open'", (u3,))
    if not g:
        # fall back: promote a practice round to graded for the test (purpose is what the exit rule reads)
        post(c3, '/account/qcm/start', {'rule': 1, 'service': 'networking'}, token_from='/account/qcm/')
        g = q1("SELECT id FROM qcm_attempts WHERE user_id=? AND status='open'", (u3,))
        run("UPDATE qcm_attempts SET purpose='certification' WHERE id=?", (g,))
    check('a graded round is open', g is not None)
    run("UPDATE qcm_attempts SET purpose='certification' WHERE id=?", (g,))
    mx = 3  # default of qcm.max_exits
    x, p, popups = page_for(cookies_of(c3))
    p.goto(f'{BASE}/account/qcm/attempt/{g}/'); p.wait_for_load_state('load')
    p.locator('[data-qcm-fs]').click(); p.wait_for_timeout(600)
    check('graded gate shows the exit allowance', p.locator('[data-qcm-gate]').get_attribute('data-graded') == '1')
    for i in range(mx + 1):
        if p.locator('[data-qcm-result]').count(): break
        p.evaluate('()=>document.exitFullscreen()'); p.wait_for_timeout(700)
        if i < mx:
            p.locator('[data-qcm-fs]').click(); p.wait_for_timeout(600)
    p.wait_for_load_state('load'); p.wait_for_timeout(900)
    a = row(g)
    check(f'more than {mx} exits close the graded round with what was saved', a['status'] == 'submitted' and a['exits'] == mx + 1, a)
    check('the page shows the result after closing', p.locator('[data-qcm-result]').count() == 1)
    x.close()

    # reload counted (practice round: only recorded)
    c4, e4, u4 = new_user(prefix='fsr')
    post(c4, '/account/qcm/service', {'service': 'networking'}, token_from='/account/qcm/')
    r4 = start_round(c4)
    x, p, popups = page_for(cookies_of(c4))
    p.goto(f'{BASE}/account/qcm/attempt/{r4}/'); p.wait_for_load_state('load')
    p.locator('[data-qcm-fs]').click(); p.wait_for_timeout(600)
    p.once('dialog', lambda d: d.accept())
    p.reload(); p.wait_for_load_state('load'); p.wait_for_timeout(700)
    check('a reload counts as an exit and shows the gate again', row(r4)['exits'] == 1 and p.locator('[data-qcm-gate]').is_visible(), row(r4))
    check('the reload message is shown', 'reloaded' in p.locator('[data-qcm-gate-msg]').inner_text())
    x.close()

    section('browser: no Fullscreen API (iPhone-like) and arabic RTL')
    x, p, popups = page_for(cookies_of(c4))
    x.add_init_script("Element.prototype.requestFullscreen=undefined;Element.prototype.webkitRequestFullscreen=undefined")
    p.goto(f'{BASE}/account/qcm/attempt/{r4}/'); p.wait_for_load_state('load')
    check('without the API the begin button is replaced by an honest continue option', p.locator('[data-qcm-continue]').is_visible() and not p.locator('[data-qcm-fs]').is_visible())
    p.locator('[data-qcm-continue]').click(); p.wait_for_timeout(400)
    check('continuing opens the question and marks the round', p.locator('.qcm-step.is-current').first.is_visible() and row(r4)['nofs'] == 1, row(r4))
    x.close()
    check('no script errors on any round page', not errors, errors[:3])
    br.close()

section('owner switch')
run("UPDATE qcm_attempts SET status='submitted' WHERE user_id IN (?,?)", (uid, u4))
import subprocess
def setvar(v):
    run("DELETE FROM variable_overrides WHERE path='qcm.require_fullscreen'")
    run("INSERT INTO variable_overrides(path,value,changed_by) VALUES('qcm.require_fullscreen',?,'test')", (v,))
c5, e5, u5 = new_user(prefix='fsw')
post(c5, '/account/qcm/service', {'service': 'networking'}, token_from='/account/qcm/')
try:
    setvar('0')
    r5 = start_round(c5)
    s, h, b = call(c5, 'GET', f'/account/qcm/attempt/{r5}/')
    check('with qcm.require_fullscreen = 0 there is no gate and the round still works', s == 200 and 'data-qcm-gate' not in b and 'data-qcm-clock' in b, s)
finally:
    run("DELETE FROM variable_overrides WHERE path='qcm.require_fullscreen'")
    run("UPDATE qcm_attempts SET status='submitted' WHERE user_id=?", (u5,))
finish('qcm_fullscreen')
