#!/usr/bin/env python3
"""Contribution benefits (round 10, owner validation 7): a part always carries benefits.
Order -> D17 reference -> owner verifies -> credits granted ONCE -> a credit pays a QCM round fee -> owner screens, ACL, CSRF.
Usage: python3 tests/benefits.py [base_url]   (dev/demo DB, MAIL_DRIVER=log, D17 enabled)."""
import datetime, os, re, sys
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _prog import *

START = (datetime.date.today() + datetime.timedelta(days=2)).isoformat()
made_rules = []
touched_benefits = {}


def benefit_rows():
    return qall('SELECT id, code, active, units_per_part FROM contribution_benefits ORDER BY id')


try:
    section('public: the wizard tells what every part gives')
    c, email, uid = new_user('customer', 'Benefit Buyer', 'bn')
    s, h, b = call(c, 'GET', '/checkout/')
    check('wizard renders with the benefits block', s == 200 and 'data-benefits' in b, s)
    check('credits benefit is described in the wizard', 'QCM round credits' in b or 'Crédits de sessions QCM' in b)
    check('no benefit text promises money', 'dividend' not in b.lower() or 'No return' in b or 'no return' in b.lower())

    section('order -> D17 -> owner verifies -> grants (once)')
    s, h, t = call(c, 'GET', '/checkout/')
    tk = token(c, '/checkout/')
    s, h, t = call(c, 'POST', '/checkout/', {'_csrf': tk, 'full_name': 'Benefit Buyer', 'email': email, 'kind': 'individual', 'parts_per_day': '2', 'days': '3', 'start_on': START,
                                             'cadence': 'daily', 'accept': '1', 'mode': 'checkout', 'payment_method': 'd17', 'phone': '+21622345678'})
    lc = loc(h)
    ref = (re.search(r'(ORD-[A-F0-9]{8})', lc) or [None, None])[1]
    check('order accepted', s == 302 and ref is not None, (s, lc))
    check('nothing is granted before payment', q1('SELECT COUNT(*) FROM benefit_grants WHERE order_ref=?', (ref,)) == 0)
    s, h, t = call(c, 'GET', lc)
    pl = re.search(r'(/pay/' + ref + r'/\?s=[0-9a-f]+)', t)
    check('done page links to the signed pay page', bool(pl), s)
    pay = pl.group(1)
    tk = token(c, pay)
    call(c, 'POST', pay, {'_csrf': tk, 'sender_gsm': '+21622345678', 'txn_ref': 'BEN' + uniq()})
    pid = q1('SELECT id FROM payments WHERE order_ref=? ORDER BY id DESC', (ref,))
    check('payment is pending', q1('SELECT status FROM payments WHERE id=?', (pid,)) == 'pending')
    check('still nothing granted while pending', q1('SELECT COUNT(*) FROM benefit_grants WHERE order_ref=?', (ref,)) == 0)
    o = owner()
    s, h, t = call(o, 'GET', M + '/payments-d17/')
    tk = re.search(r'name="_csrf" value="([0-9a-f]+)"', t).group(1)
    s, h, t = call(o, 'POST', M + '/payments/review', {'_csrf': tk, 'id': pid, 'do': 'verify', 'note': 'ok'})
    check('payment verified', q1('SELECT status FROM payments WHERE id=?', (pid,)) == 'verified')
    g = qall('SELECT * FROM benefit_grants WHERE order_ref=? ORDER BY id', (ref,))
    kinds = {x['kind']: x for x in g}
    check('one grant per active benefit', len(g) == len([r for r in benefit_rows() if r['active']]), len(g))
    check('6 parts (2 x 3 days) -> 6 QCM credits', kinds.get('qcm_credit') and abs(kinds['qcm_credit']['units'] - 6.0) < 1e-6, kinds.get('qcm_credit'))
    check('seat benefit is manual and fractional (0.6)', kinds.get('manual') and abs(kinds['manual']['units'] - 0.6) < 1e-6, kinds.get('manual'))
    check('grants carry an expiry and the buyer e-mail', all(x['expires_at'] and x['email'] == email.lower() for x in g))
    from_n = q1('SELECT COUNT(*) FROM benefit_grants WHERE order_ref=?', (ref,))
    call(o, 'POST', M + '/payments/review', {'_csrf': tk, 'id': pid, 'do': 'verify', 'note': 'again'})
    check('verifying again never grants twice', q1('SELECT COUNT(*) FROM benefit_grants WHERE order_ref=?', (ref,)) == from_n)
    s, h, t = call(c, 'GET', '/account/orders/')
    check('the buyer sees the benefits in the account', s == 200 and 'data-grants' in t and ref in t, s)

    section('a credit pays a QCM round fee; no credit, no free ride')
    rid = run("INSERT INTO qcm_rules (name,name_fr,name_ar,purpose,level,service_slug,question_count,minutes,pass_pct,fee,min_level,min_affiliates,min_tasks,min_practice_pct,cooldown_hours,max_per_day,active,sort) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
              ('TEST credit round', 'TEST credit round', 'TEST credit round', 'certification', 1, 'networking', 5, 5, 60, 7.5, 0, 0, 0, 0, 0, 0, 1, 998))
    made_rules.append(rid)
    s, h, b = post(c, '/account/qcm/service', {'service': 'networking'}, token_from='/account/qcm/')
    s, h, b = call(c, 'GET', '/account/qcm/')
    check('the panel shows the credits', 'data-qcm-credits' in b and '6' in b, s)
    check('the fee round is covered by a credit (shown as such)', 'covered by a contribution credit' in b or 'couvert par un crédit' in b)
    s, h, b = post(c, '/account/qcm/start', {'rule': rid, 'service': 'networking'})
    m = re.search(r'/account/qcm/attempt/(\d+)/', loc(h))
    check('the round starts without paying', bool(m), (s, loc(h)))
    check('one credit is spent (used = 1)', q1("SELECT used FROM benefit_grants WHERE order_ref=? AND kind='qcm_credit'", (ref,)) == 1.0)
    if m:
        a = q1('SELECT questions FROM qcm_attempts WHERE id=?', (int(m.group(1)),))
        check('attempt records it was paid with a credit', '"paid_with":"credit"' in a, a[:120] if a else a)
        run("UPDATE qcm_attempts SET status='submitted', total=5 WHERE id=?", (int(m.group(1)),))
    c2, e2, u2 = new_user('user', 'No Credit', 'nc')
    post(c2, '/account/qcm/service', {'service': 'networking'}, token_from='/account/qcm/')
    s, h, b = post(c2, '/account/qcm/start', {'rule': rid, 'service': 'networking'})
    check('a person without credit or pass cannot start a fee round', not re.search(r'/attempt/\d+/', loc(h)))

    section('owner: benefits screen, ACL, CSRF, tri-lingual')
    s, h, t = call(o, 'GET', M + '/contribution-benefits/')
    check('owner opens the benefits screen', s == 200 and 'qcm-credit' in t, s)
    s, h, t = call(o, 'GET', M + '/contribution-benefits/new/')
    check('the new-benefit form asks for en, fr and ar texts', s == 200 and 'cf-name_en' in t and 'cf-name_fr' in t and 'cf-name_ar' in t and 'cf-body_ar' in t, s)
    s, h, t = call(o, 'POST', M + '/contribution-benefits/save', {'code': 'nocsrf', 'kind': 'manual'})
    check('save without CSRF creates nothing', q1("SELECT COUNT(*) FROM contribution_benefits WHERE code='nocsrf'") == 0)
    s, h, t = post(o, M + '/contribution-benefits/save', {'code': 'half-text', 'kind': 'manual', 'name_en': 'Only English', 'body_en': 'x text'}, token_from=M + '/contribution-benefits/new/')
    check('a benefit with missing fr/ar text is refused', q1("SELECT COUNT(*) FROM contribution_benefits WHERE code='half-text'") == 0)
    adm = staff('admin')
    s, h, t = call(adm, 'GET', M + '/contribution-benefits/')
    check('admin (no contributors permission) cannot open it', s in (302, 403), s)
    s, h, t = call(client_guest := __import__('_acct')._client(), 'GET', M + '/contribution-benefits/')
    check('anonymous cannot open it', s in (302, 403, 404), s)

    section('no benefit, no sale')
    snapshot = benefit_rows()
    run('UPDATE contribution_benefits SET active = 0')
    c3, e3, u3 = new_user('customer', 'Paused Buyer', 'pz')
    s, h, t = call(c3, 'GET', '/checkout/')
    tk = token(c3, '/checkout/')
    s, h, t = call(c3, 'POST', '/checkout/', {'_csrf': tk, 'full_name': 'Paused Buyer', 'email': e3, 'kind': 'individual', 'parts_per_day': '1', 'days': '1', 'start_on': START,
                                              'cadence': 'daily', 'accept': '1', 'mode': 'checkout', 'payment_method': 'd17', 'phone': '+21622345678'})
    check('with no active benefit the order is refused', not re.search(r'/checkout/done/', loc(h)) and q1('SELECT COUNT(*) FROM contributors WHERE email=?', (e3,)) == 0, (s, loc(h)))
    for r in snapshot:
        run('UPDATE contribution_benefits SET active = ? WHERE id = ?', (r['active'], r['id']))
finally:
    for rid in made_rules:
        run('UPDATE qcm_rules SET active = 0 WHERE id = ?', (rid,))
    for r in (touched_benefits or {}).items():
        pass
finish('benefits')
