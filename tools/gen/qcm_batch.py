#!/usr/bin/env python3
"""One-command production line for the QCM bank (docs/qcm-generation-prompt.md).

  python3 tools/gen/qcm_batch.py --service cold-chain --dry-run          show the filled prompt, call nothing
  python3 tools/gen/qcm_batch.py --service cold-chain --count 80         write 80 questions (needs a funded LLM key)
  python3 tools/gen/qcm_batch.py --all --count 80 --max-services 5       several services, resumable

For each run it: fills the prompt (service JSON, level split, start index per level, existing stems), calls an
OpenAI-compatible endpoint (OPENAI_API_KEY / OPENAI_BASE_URL or ~/.genspark_llm.yaml), saves the raw reply under
storage/qcm-batches/, validates it with bin/qcm-validate.php and merges only if everything is valid.

It refuses to merge anything the validator rejects, and it stops at once when the endpoint answers with a credit
wall (HTTP 200 with x_genspark.code, or header x-genspark-credit-wall) instead of pretending a question was written.
Progress is measured by `php bin/qcm-coverage.php`: only imported questions count as written.
"""
import argparse, json, os, re, subprocess, sys, time, urllib.request
ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
FOCUS = 'deliverables, evidence, risk-mitigation, thresholds, dependencies, boundary, ethics, tooling, regulation, reporting'

def php(*a):
    p = subprocess.run(['php'] + list(a), cwd=ROOT, capture_output=True, text=True, timeout=300)
    return p.returncode, (p.stdout + p.stderr)

def prompt_template():
    t = open(os.path.join(ROOT, 'docs/qcm-generation-prompt.md'), encoding='utf-8').read()
    parts = re.split(r'^=====\s*$', t, flags=re.M)
    if len(parts) < 3: sys.exit('prompt block (between two ===== lines) not found')
    return parts[1].strip()

def bank(slug):
    f = os.path.join(ROOT, 'data/qcm/%s.json' % slug)
    return json.load(open(f, encoding='utf-8')).get('questions', []) if os.path.isfile(f) else []

def split(count):
    w = {1: .25, 2: .30, 3: .25, 4: .20}; s = {l: int(count * x) for l, x in w.items()}
    s[2] += count - sum(s.values()); return s

def build(slug, count, focus):
    svc = json.load(open(os.path.join(ROOT, 'data/content/services/%s.json' % slug), encoding='utf-8'))
    b = bank(slug); sp = split(count)
    start = {l: max([int(re.search(r'\.(\d+)$', q['id']).group(1)) for q in b if q['level'] == l] + [10]) + 1 for l in sp}
    stems = [q['q']['en'] for q in b][-150:]
    vals = {'SERVICE_SLUG': slug, 'SPECIALITY': '', 'SERVICE_JSON': json.dumps(svc, ensure_ascii=False, indent=1)[:14000],
            'X': str(count), 'LEVEL_SPLIT': ', '.join('L%d: %d' % (l, n) for l, n in sp.items()),
            'START_INDEX': ', '.join('L%d from %03d' % (l, start[l]) for l in sp), 'FOCUS_TAGS': focus,
            'EXISTING_QUESTION_STEMS': json.dumps(stems, ensure_ascii=False) if stems else 'none'}
    p = prompt_template()
    for k, v in vals.items(): p = p.replace('{{' + k + '}}', v)
    return p

def creds():
    k, u = os.environ.get('OPENAI_API_KEY'), os.environ.get('OPENAI_BASE_URL')
    if not k:
        y = os.path.expanduser('~/.genspark_llm.yaml')
        if os.path.isfile(y):
            t = open(y).read(); m = re.search(r'api_key:\s*(\S+)', t); n = re.search(r'base_url:\s*(\S+)', t)
            k = m and m.group(1); u = u or (n and n.group(1))
    return k, (u or 'https://www.genspark.ai/api/llm_proxy/v1').rstrip('/')

def call(prompt, model):
    k, u = creds()
    if not k: sys.exit('no LLM key: set OPENAI_API_KEY (and OPENAI_BASE_URL)')
    req = urllib.request.Request(u + '/chat/completions', json.dumps({'model': model, 'messages': [{'role': 'user', 'content': prompt}], 'max_tokens': 60000}).encode(),
                                 {'Authorization': 'Bearer ' + k, 'Content-Type': 'application/json'})
    with urllib.request.urlopen(req, timeout=900) as r:
        wall = r.headers.get('x-genspark-credit-wall'); body = json.loads(r.read())
    if wall or body.get('x_genspark', {}).get('code'):
        sys.exit('STOP: the endpoint refused (credit wall: %s). Nothing was written. Fund the key and run again.' % (wall or body['x_genspark']['code']))
    return body['choices'][0]['message']['content']

def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--service'); ap.add_argument('--all', action='store_true'); ap.add_argument('--count', type=int, default=80)
    ap.add_argument('--model', default='claude-sonnet-5-5'); ap.add_argument('--dry-run', action='store_true')
    ap.add_argument('--max-services', type=int, default=0); ap.add_argument('--focus', default=FOCUS)
    a = ap.parse_args()
    if a.count > 100: sys.exit('at most 100 questions per run (the prompt says so: models drift after that)')
    if a.all:
        rc, out = php('bin/qcm-coverage.php', '--json'); cov = json.loads(out)
        todo = [s['slug'] for s in sorted(cov['services'], key=lambda s: s['stored']) if s['missing'] > 0]
    elif a.service: todo = [a.service]
    else: sys.exit('--service SLUG or --all')
    if a.max_services: todo = todo[:a.max_services]
    os.makedirs(os.path.join(ROOT, 'storage/qcm-batches'), exist_ok=True)
    for slug in todo:
        p = build(slug, a.count, a.focus)
        if a.dry_run: print(p); print('\n[dry run] prompt chars: %d, service: %s' % (len(p), slug)); continue
        raw = call(p, a.model); raw = re.sub(r'^```(?:json)?\s*|\s*```$', '', raw.strip())
        f = os.path.join(ROOT, 'storage/qcm-batches/%s-%d.json' % (slug, int(time.time())))
        open(f, 'w', encoding='utf-8').write(raw)
        rc, out = php('bin/qcm-validate.php', f, '--merge', '--service=' + slug)
        print(slug, 'MERGED' if rc == 0 else 'REJECTED (kept in %s)' % f); print(out.strip()[:600])
    if not a.dry_run:
        print(php('bin/qcm-coverage.php')[1].splitlines()[-3:])
main()
