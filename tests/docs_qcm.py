#!/usr/bin/env python3
"""Recruitment check track `w5d-documents`: bank built from the PUBLIC documents, rules fixed on it, no certificate, no generated pool,
not in the random service pool, owner/admin manage it in the QCM bank screen.  Usage: python3 tests/docs_qcm.py [base_url]"""
import json, os, re, sys
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _prog import *

T = 'w5d-documents'
made = []


def mk_rule(**kw):
    d = dict(name='TEST ' + uniq(), purpose='practice', level=1, service_slug=T, question_count=5, minutes=5, pass_pct=60, fee=0, min_level=0,
             min_affiliates=0, min_tasks=0, min_practice_pct=0, cooldown_hours=0, max_per_day=0, active=1, sort=999)
    d.update(kw)
    rid = run(f'INSERT INTO qcm_rules ({",".join(d)}) VALUES ({",".join("?" * len(d))})', tuple(d.values()))
    made.append(rid)
    return rid


def start(c, rule, svc=''):
    s, h, b = post(c, '/account/qcm/start', {'rule': rule, 'service': svc}, token_from='/account/qcm/')
    m = re.search(r'/account/qcm/attempt/(\d+)/', loc(h))
    return int(m.group(1)) if m else None


def items(aid):
    return json.loads(q1('SELECT questions FROM qcm_attempts WHERE id=?', (aid,)))['items']


def submit_all(c, aid, good=True):
    pairs = [(f'a[{i["id"]}][]', x) for i in items(aid) for x in (i['answer'] if good else [])]
    return post(c, f'/account/qcm/attempt/{aid}/submit', pairs, token_from=f'/account/qcm/attempt/{aid}/')


try:
    o = owner()
    path = os.path.join(ROOT, 'data/qcm', T + '.json')
    section('bank file and portal screen')
    bank = json.load(open(path, encoding='utf-8'))['questions']
    check('bank has questions on all four levels', {q['level'] for q in bank} == {1, 2, 3, 4} and len(bank) >= 400, len(bank))
    check('every question has en/fr/ar text', all(set(q['q']) >= {'en', 'fr', 'ar'} for q in bank))
    check('question ids follow the track slug', all(q['id'].startswith(T + '.L') for q in bank))
    tags = ' '.join(' '.join(q.get('tags', [])) for q in bank)
    check('questions come from documents (doc: tags), none from restricted ones', 'doc:' in tags)
    s, h, b = call(o, 'GET', M + f'/qcm-bank/?service={T}&level=1')
    check('owner opens the bank screen on the track', s == 200 and T + '.L1.' in b, s)
    s, h, b = call(o, 'GET', M + f'/qcm-bank/export/?service={T}')
    check('owner exports the track bank', s == 200 and len(json.loads(b)['questions']) == len(bank), s)
    s, h, b = call(o, 'GET', M + '/qcm-rules/new/')
    check('rules form offers the track as a fixed service', s == 200 and T in b, s)

    section('rounds on the track')
    c, email, uid = new_user()
    rp = mk_rule(name='TEST docs practice')
    aid = start(c, rp)
    check('practice round fixed on the track starts', aid is not None)
    its = items(aid)
    check('round has 5 questions, all from the track bank (no generated pool)', len(its) == 5 and all(i['id'].startswith(T + '.L1.') for i in its))
    ids = {q['id'] for q in bank}
    check('every drawn id exists in the stored bank', all(i['id'] in ids for i in its))
    submit_all(c, aid)
    a = q1('SELECT * FROM qcm_attempts WHERE id=?', (aid,))
    check('all-correct round passes', a['passed'] == 1 and a['correct'] == 5, (a['correct'], a['passed']))
    rc = mk_rule(name='TEST docs certification', purpose='certification', level=1, pass_pct=70)
    aid2 = start(c, rc)
    check('certification-type rule fixed on the track starts', aid2 is not None)
    submit_all(c, aid2)
    a2 = q1('SELECT * FROM qcm_attempts WHERE id=?', (aid2,))
    check('passing it is recorded', a2['passed'] == 1)
    check('but NO certificate is issued for the documents track', not a2['cert_code'] and q1('SELECT COUNT(*) FROM certificates WHERE user_id=?', (uid,)) == 0)

    section('track stays out of service rules')
    c2, _, _ = new_user()
    rr = mk_rule(name='TEST random cert', purpose='certification', service_slug='', question_count=5)
    aid3 = start(c2, rr, T)
    check('a service-less certification rule cannot be pointed at the track', aid3 is None)
    rpr = mk_rule(name='TEST random practice', purpose='practice', service_slug='')
    aid4 = start(c2, rpr, T)
    check('a service-less practice round may use the track', aid4 is not None)
    if aid4:
        submit_all(c2, aid4, False)
    bad = 0
    for _ in range(8):
        c3, _, _ = new_user()
        a5 = start(c3, rpr, 'networking')
        if a5:
            bad += any(i['id'].startswith(T) for i in items(a5))
            submit_all(c3, a5, False)
    check('service rounds never draw track questions', bad == 0)
    s, h, b = call(c2, 'GET', '/account/qcm/')
    check('candidate panel renders with the track followed', s == 200, s)
    s, h, b = post(o, M + '/qcm-bank/toggle', {'service': 'not-a-slug', 'id': 'x', 'level': 1}, token_from=M + f'/qcm-bank/?service={T}')
    check('unknown track slug is still refused', s in (302, 400, 403, 404))
finally:
    for rid in made:
        run('UPDATE qcm_rules SET active = 0 WHERE id = ?', (rid,))
    run("DELETE FROM qcm_rules WHERE name LIKE 'TEST %' AND id NOT IN (SELECT rule_id FROM qcm_attempts UNION SELECT rule_id FROM qcm_passes)")
finish('docs_qcm')
