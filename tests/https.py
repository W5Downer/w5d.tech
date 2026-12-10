#!/usr/bin/env python3
"""Force-https redirect (stdlib only). Starts a throw-away PHP server in production mode on a spare port,
sends requests with a public Host header and checks the redirects. Usage: python3 tests/https.py"""
import os, subprocess, sys, time, http.client, socket

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
PORT = 8197
ok = bad = 0


def check(name, cond, extra=''):
    global ok, bad
    if cond: ok += 1; print(f'  ok   {name}')
    else: bad += 1; print(f'  FAIL {name} {extra}')


def req(method, path, host, headers=None):
    c = http.client.HTTPConnection('127.0.0.1', PORT, timeout=15)
    h = {'Host': host}; h.update(headers or {})
    c.request(method, path, headers=h)
    r = c.getresponse(); r.read()
    out = (r.status, r.getheader('Location'))
    c.close()
    return out


env = dict(os.environ, APP_ENV='production', APP_URL='https://example-w5d.test')
srv = subprocess.Popen(['php', '-S', f'127.0.0.1:{PORT}', '-t', os.path.join(ROOT, 'htdocs'), os.path.join(ROOT, 'index.php')],
                       cwd=ROOT, env=env, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
try:
    for _ in range(50):
        try: socket.create_connection(('127.0.0.1', PORT), 1).close(); break
        except OSError: time.sleep(0.2)
    H = 'example-w5d.test'
    s, l = req('GET', '/en/?x=1', H)
    check('http page -> 301 https same path+query', s == 301 and l == f'https://{H}/en/?x=1', (s, l))
    s, l = req('HEAD', '/en/', H)
    check('HEAD -> 301', s == 301, (s, l))
    s, l = req('POST', '/account/login/', H)
    check('POST -> 308 (method kept)', s == 308 and l == f'https://{H}/account/login/', (s, l))
    s, l = req('GET', '/en/', 'www.' + H, {'X-Forwarded-Proto': 'https'})
    check('www over https -> apex', s == 301 and l == f'https://{H}/en/', (s, l))
    s, l = req('GET', '/en/', 'www.' + H)
    check('www over http -> https apex in one hop', s == 301 and l == f'https://{H}/en/', (s, l))
    s, l = req('GET', '/en/', H, {'X-Forwarded-Proto': 'https'})
    check('proxy says https -> no redirect (no loop)', s != 301 and s < 400, (s, l))
    s, l = req('GET', '/en/', H, {'CF-Visitor': '{"scheme":"https"}'})
    check('Cloudflare CF-Visitor https -> no redirect', s != 301 and s < 400, (s, l))
    s, l = req('GET', '/.well-known/acme-challenge/abc', H)
    check('ACME challenge is not sent to https', not (l or '').startswith('https://'), (s, l))
    s, l = req('GET', '/en/', 'localhost')
    check('localhost never redirected', s != 301 and s < 400, (s, l))
    s, l = req('GET', '/en/', '127.0.0.1:8197')
    check('IP host never redirected', s != 301 and s < 400, (s, l))
finally:
    srv.terminate()
print(f'\n{ok} passed, {bad} failed')
sys.exit(1 if bad else 0)
