#!/usr/bin/env python3
"""bin/qcm-validate.php and bin/qcm-coverage.php: the production line for hand-written questions."""
import json, os, subprocess, sys, tempfile
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
ok = bad = 0
def check(name, cond, extra=''):
    global ok, bad
    if cond: ok += 1
    else: bad += 1; print('FAIL', name, extra)
def php(*a):
    p = subprocess.run(['php'] + list(a), cwd=ROOT, capture_output=True, text=True, timeout=120)
    return p.returncode, p.stdout + p.stderr
def tri(t): return {'en': t, 'fr': t + ' (fr)', 'ar': t + ' (ar)'}
def q(n, level=2, **kw):
    d = {'id': 'cold-chain.L%d.%03d' % (level, n), 'level': level, 'type': 'single', 'active': True, 'tags': ['t'],
         'q': tri('Stem number %d about the cold chain' % n),
         'choices': [{'id': c, 't': tri('Choice %s %d' % (c, n))} for c in 'abcd'],
         'answer': ['abcd'[n % 4]], 'explain': tri('Because %d' % n)}
    d.update(kw); return d
def run(batch, *flags):
    with tempfile.NamedTemporaryFile('w', suffix='.json', delete=False, encoding='utf-8') as f:
        json.dump({'schema': 1, 'service': 'cold-chain', 'questions': batch}, f, ensure_ascii=False); p = f.name
    try: return php('bin/qcm-validate.php', p, *flags)
    finally: os.unlink(p)

rc, out = run([q(n) for n in range(500, 530)]);               check('good batch validates', rc == 0 and 'OK: 30' in out, out)
rc, out = run([q(500), q(500)]);                              check('duplicate id rejected', rc == 1 and 'duplicate id' in out, out)
b = q(501); b['answer'] = ['z'];                              rc, out = run([b]); check('unknown answer id rejected', rc == 1, out)
b = q(502); del b['explain'];                                 rc, out = run([b]); check('missing explain rejected', rc == 1 and 'explain' in out, out)
b = q(503); b['q']['ar'] = '';                                rc, out = run([b]); check('missing Arabic rejected', rc == 1, out)
b = q(504); b['q']['en'] = 'Delivery in 2027 is guaranteed'; rc, out = run([b]); check('year / promise wording rejected', rc == 1 and ('year' in out or 'promise' in out), out)
b = q(505, level=3); b['id'] = 'cold-chain.L2.505';           rc, out = run([b]); check('id level mismatch rejected', rc == 1, out)
b = q(506); b['id'] = 'other-service.L2.506';                 rc, out = run([b]); check('foreign id prefix rejected', rc == 1, out)
rc, out = run([q(n, answer=['a']) for n in range(600, 640)]); check('answer letter clustering rejected', rc == 1 and 'one letter' in out, out)
before = open(os.path.join(ROOT, 'data/qcm/cold-chain.json'), 'rb').read()
rc, out = run([q(500), q(500)], '--merge');                   check('invalid batch never merges', rc == 1 and open(os.path.join(ROOT, 'data/qcm/cold-chain.json'), 'rb').read() == before)
rc, out = php('bin/qcm-coverage.php', '--json')
try: j = json.loads(out)
except Exception: j = {}
import glob
core_n = sum(1 for f in glob.glob(os.path.join(ROOT, 'data/content/services/*.json')) if json.load(open(f, encoding='utf-8')).get('tier') != 'extension')
check('coverage json: core services only (%d)' % core_n, len(j.get('services', [])) == core_n and core_n == 130, out[:200])
t = j.get('totals', {})
check('coverage separates demo / imported / generated', {'stored', 'demo', 'written', 'gen'} <= set(t), str(t))
check('coverage: stored = demo + imported', t.get('stored') == t.get('demo', 0) + t.get('written', 0), str(t))
print('qcm_tools: %d passed, %d failed' % (ok, bad)); sys.exit(1 if bad else 0)
