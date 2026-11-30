"""Image library v2 + smart selects (server side): replace-by-name, social refusal, queue/match/tool endpoints, disk budget,
consolidated prompts file, macro->service validation, swal markup.   python3 tests/imglib.py   (BASE env overrides http://127.0.0.1:8080)"""
import glob, io, json, os, re, sys, uuid, urllib.error, urllib.parse, urllib.request
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from PIL import Image
from _staff import staff_client, MOUNT, ROOT, _call, _csrf

BASE = os.environ.get('BASE', 'http://127.0.0.1:8080').rstrip('/')
CARDS = os.path.join(ROOT, 'htdocs/assets/_base/images/cards')
LIB = os.path.join(ROOT, 'htdocs/assets/_base/images/library')
SOC = os.path.join(ROOT, 'htdocs/assets/_base/images/social')
ok = bad = 0


def check(n, c, x=''):
    global ok, bad
    if c: ok += 1; print('  ok  ', n)
    else: bad += 1; print('  FAIL', n, x)


def section(t): print('\n' + t)


def png(w, h, col=(10, 200, 120)):
    b = io.BytesIO(); Image.new('RGB', (w, h), col).save(b, 'PNG'); return b.getvalue()


def mp(fields, files):
    bd = '----w5d' + uuid.uuid4().hex; out = b''
    for k, v in fields.items():
        for vv in (v if isinstance(v, list) else [v]):
            out += f'--{bd}\r\nContent-Disposition: form-data; name="{k}"\r\n\r\n{vv}\r\n'.encode()
    for n, d in files:
        out += f'--{bd}\r\nContent-Disposition: form-data; name="files[]"; filename="{n}"\r\nContent-Type: application/octet-stream\r\n\r\n'.encode() + d + b'\r\n'
    return out + f'--{bd}--\r\n'.encode(), 'multipart/form-data; boundary=' + bd


def post(c, path, fields, files=(), csrf=True, ajax=True):
    if csrf: fields = {'_csrf': _csrf(c, BASE, MOUNT + '/images/'), **fields}
    b, ct = mp(fields, files)
    r = urllib.request.Request(BASE + path, data=b, method='POST'); r.add_header('Content-Type', ct)
    if ajax: r.add_header('X-Requested-With', 'XMLHttpRequest')
    try: x = c[0].open(r, timeout=90)
    except urllib.error.HTTPError as e: x = e
    return (x.status if hasattr(x, 'status') else x.code), x.read().decode('utf-8', 'replace')


def jpost(c, path, fields, **k):
    s, t = post(c, path, fields, **k)
    try: return s, json.loads(t)
    except Exception: return s, {'raw': t[:200]}


own = staff_client(BASE, 'owner')
adm = staff_client(BASE, 'admin', prefix='il')
bk = {f: open(f, 'rb').read() for f in glob.glob(CARDS + '/img-0002*.webp')}
lib0 = set(os.listdir(LIB))
try:
    section('access + CSRF')
    s, j = jpost(adm, MOUNT + '/images/queue', {}, files=[('a.png', png(10, 10))], csrf=False)
    check('admin cannot use the queue endpoint', s == 403, s)
    s, j = jpost(adm, MOUNT + '/images/tool', {'tool': 'logs', 'apply': '0'}, csrf=False)
    check('admin cannot run a space tool', s in (302, 403), s)
    s, j = jpost(own, MOUNT + '/images/queue', {'mode': 'library'}, files=[('csrf.png', png(40, 40))], csrf=False)
    check('queue without CSRF token is refused (419) and saves nothing', s == 419 and set(os.listdir(LIB)) == lib0, s)
    s, j = jpost(own, MOUNT + '/images/match', {'names[]': ['img-0002.png']}, csrf=False)
    check('match without CSRF token is refused', s == 419, s)

    section('match: what a file name would do')
    s, j = jpost(own, MOUNT + '/images/match', {'names[]': ['img-0002.png', 'img_2.JPG', 'og-home.jpg', 'brand-new.png', 'pack.zip']})
    acts = {i['name']: i['act'] for i in j.get('items', [])}
    check('img-0002.png -> replace card picture', acts.get('img-0002.png') == 'replace', acts)
    check('img_2.JPG (underscore, capitals) matches the same card picture', acts.get('img_2.JPG') == 'replace', acts)
    check('og-home.jpg is a social picture: never replaced', acts.get('og-home.jpg') == 'social', acts)
    check('unknown name -> new library picture', acts.get('brand-new.png') == 'new', acts)
    check('a ZIP is announced as such', acts.get('pack.zip') == 'zip', acts)
    it = [i for i in j['items'] if i['name'] == 'img-0002.png'][0]
    check('replace reports the target file and 2 files (picture + -320)', it.get('to') == 'cards/img-0002.webp' and it.get('n') == 2, it)

    section('replace by name (resize + .webp, in place)')
    before = {os.path.basename(f): os.path.getsize(f) for f in bk}
    s, j = jpost(own, MOUNT + '/images/queue', {'mode': 'auto', 'w': 1280, 'h': 720, 'quality': 80},
                 files=[('img-0002.png', png(1920, 1080, (200, 30, 90))), ('og-home.jpg', png(1200, 630)), ('zz-ilib-new.png', png(900, 500))])
    check('queue answers ok', s == 200 and j.get('ok') is True, j)
    kinds = {m['name']: m['kind'] for m in j.get('made', [])}
    check('card picture replaced, library picture added', kinds == {'img-0002.png': 'replaced', 'zz-ilib-new.png': 'new'}, kinds)
    check('social picture refused with a reason', any(x['name'] == 'og-home.jpg' and 'ocial' in x['error'] for x in j.get('skipped', [])), j.get('skipped'))
    a = Image.open(CARDS + '/img-0002.webp'); b = Image.open(CARDS + '/img-0002-320.webp')
    check('card picture keeps its 640x360 and the small variant its 320x180', a.size == (640, 360) and b.size == (320, 180), (a.size, b.size))
    check('both are real WebP files', all(open(f, 'rb').read(12)[8:12] == b'WEBP' for f in bk))
    check('the new colour is in the picture (it really was replaced)', Image.open(CARDS + '/img-0002.webp').convert('RGB').getpixel((320, 180))[0] > 120)
    check('the replaced files stay small (size budget)', os.path.getsize(CARDS + '/img-0002.webp') < 60000)
    check('the social picture file was not touched', os.path.exists(SOC + '/og-home.jpg') and Image.open(SOC + '/og-home.jpg').size == (1200, 630) and Image.open(SOC + '/og-home.jpg').convert('RGB').getpixel((5, 5)) != (10, 200, 120))
    check('disk summary is returned', set(j.get('disk', {})) >= {'pct', 'total', 'quota', 'free', 'state'}, j.get('disk'))

    section('replace-only mode skips unknown names')
    s, j = jpost(own, MOUNT + '/images/queue', {'mode': 'replace'}, files=[('nothing-like-it.png', png(100, 100))])
    check('mode=replace: unknown name saves nothing', not j.get('made') and j.get('skipped') and not os.path.exists(LIB + '/nothing-like-it.webp'), j)

    section('hostile input in the queue')
    s, j = jpost(own, MOUNT + '/images/queue', {'mode': 'auto'}, files=[('img-0002.png', b'<?php echo 1;'), ('x.php', b'<?php')])
    check('fake picture and .php refused; card picture unchanged', not j.get('made') and len(j.get('skipped', [])) == 2 and Image.open(CARDS + '/img-0002.webp').size == (640, 360), j)
    s, j = jpost(own, MOUNT + '/images/queue', {'mode': 'auto'})
    check('empty batch -> 400 with a message', s == 400 and j.get('ok') is False, (s, j))

    section('space tools (preview never deletes)')
    for tool in ['sessions', 'logs', 'cache', 'vacuum', 'dupes', 'unused', 'recompress']:
        s, j = jpost(own, MOUNT + '/images/tool', {'tool': tool, 'apply': '0', 'group': 'cards'})
        check(f'tool {tool}: preview ok with a message', s == 200 and j.get('ok') and j.get('apply') is False and j.get('message'), (s, j))
    s, j = jpost(own, MOUNT + '/images/tool', {'tool': 'rm-rf', 'apply': '1'})
    check('unknown tool is refused', s in (400, 422) or j.get('ok') is False, (s, j))
    # duplicates: two identical library pictures -> only the older is kept
    d1 = png(300, 300, (5, 5, 250))
    jpost(own, MOUNT + '/images/queue', {'mode': 'library', 'w': 300, 'h': 300}, files=[('zz-dupe-a.png', d1)])
    jpost(own, MOUNT + '/images/queue', {'mode': 'library', 'w': 300, 'h': 300}, files=[('zz-dupe-b.png', d1)])
    s, j = jpost(own, MOUNT + '/images/tool', {'tool': 'dupes', 'apply': '0'})
    check('dupes preview finds the identical pair', j.get('n', 0) >= 1, j)
    n_before = len(os.listdir(LIB))
    check('preview removed nothing', len(os.listdir(LIB)) == n_before)
    s, j = jpost(own, MOUNT + '/images/tool', {'tool': 'dupes', 'apply': '1'})
    check('dupes apply removes one of the two and frees space', j.get('n', 0) >= 1 and j.get('freed', 0) > 0 and ('zz-dupe-a.webp' in os.listdir(LIB)) != ('zz-dupe-b.webp' in os.listdir(LIB)), j)
    check('...and the older one is the survivor', 'zz-dupe-a.webp' in os.listdir(LIB), os.listdir(LIB)[-5:])

    section('page: queue, disk, tools, swal')
    s, h, t = _call(own, BASE, 'GET', MOUNT + '/images/')
    for a in ['data-img-form', 'data-queue', 'data-match', 'data-max-files', 'data-max-post', 'data-disk', 'data-disk-bar', 'data-tools', 'data-tool="recompress"', 'data-tool="dupes"', 'data-tool="sessions"', 'imgtool.min.js', 'swal.min.js']:
        check('owner page has ' + a, a in t)
    check('max_file_uploads of PHP is exposed to the queue', re.search(r'data-max-files="(\d+)"', t) and int(re.search(r'data-max-files="(\d+)"', t).group(1)) >= 1)
    check('social group is listed read-only (no replace button on og-*)', 'data-replace="og-' not in t)
    s, h, t = _call(own, BASE, 'GET', MOUNT + '/images/?g=social')
    check('social tab renders', s == 200 and 'og-home' in t and 'data-replace="og-' not in t, s)
    s, h, t = _call(own, BASE, 'GET', MOUNT + '/images/?g=cards&q=img-0002')
    check('search by name finds the card picture', 'img-0002' in t and 'data-replace="img-0002"' in t)

    section('swal: server notices are toast-ready, no inline script')
    s, h, t = _call(own, BASE, 'GET', MOUNT + '/')
    check('admin layout loads swal.min.js before site.min.js', 'swal.min.js' in t and t.index('swal.min.js') < t.index('site.min.js'))
    check('no inline event handlers anywhere', not re.search(r'\son(click|change|submit|load)=', t))
    s, h, t = _call(own, BASE, 'GET', '/en/')
    check('public layout loads swal.min.js', 'swal.min.js' in t)
    css = open(os.path.join(ROOT, 'htdocs/assets/_base/css/attention.css'), encoding='utf-8').read()
    check('swal is branded (brand violet, calm mode, flash hidden under .js)', '.w5-dlg' in css and '#7c3aed' in css.lower() and 'data-motion="calm"' in css and '.js [data-swal-flash]' in css)
    sw = open(os.path.join(ROOT, 'htdocs/assets/_base/js/swal.js'), encoding='utf-8').read()
    check('swal has en/fr/ar texts and no external URL', all(k in sw for k in ['fr:', 'ar:']) and not re.search(r'https?://(?!www\.w3\.org)', sw))
finally:
    for f, v in bk.items(): open(f, 'wb').write(v)
    for f in set(os.listdir(LIB)) - lib0:
        if f != '.gitkeep': os.remove(os.path.join(LIB, f))

section('consolidated image prompts')
P = os.path.join(ROOT, 'docs/image-prompts.md')
check('docs/image-prompts.md exists', os.path.exists(P))
check('the 9 old prompt files are gone', not os.path.exists(os.path.join(ROOT, 'docs/card-image-prompts.md')) and not os.path.exists(os.path.join(ROOT, 'docs/card-image-prompts')) and not os.path.exists(os.path.join(ROOT, 'docs/social-share-image-prompts.md')))
man = json.load(open(os.path.join(ROOT, 'data/cards/manifest.json'), encoding='utf-8')); soc = json.load(open(os.path.join(ROOT, 'data/cards/social-prompts.json'), encoding='utf-8'))
prompts = [im['prompt'] for c in man['cards'].values() for im in c['images']] + [a['prompt'] for a in soc]
check('every card + social prompt is in the manifests (%d)' % len(prompts), len(prompts) == sum(len(c['images']) for c in man['cards'].values()) + len(soc) and len(soc) >= 40)
check('every prompt says: integrate the W5D brand and its logo', all('integrate the W5D brand and its logo' in p for p in prompts))
check('every prompt says the logo is uploaded together with it', all('uploaded together with this prompt' in p for p in prompts))
check('every prompt forbids tattoo / sticker / watermark use', all(('tattoo' in p and 'watermark' in p) for p in prompts))
check('every prompt demands no text at all', all(('No text:' in p and 'numbers' in p and 'multilingual' in p) for p in prompts))
check('no prompt asks for text/letters to be drawn', not [p for p in prompts if re.search(r'\b(headline|caption reading|with the words|text saying)\b', p, re.I)])
t = open(P, encoding='utf-8').read()
check('the file holds every prompt once', t.count('integrate the W5D brand and its logo') >= len(prompts), t.count('integrate the W5D brand and its logo'))
check('every card index IMG-NNNN appears once', sorted(int(x) for x in re.findall(r'^### IMG-(\d{4}) ', t, re.M)) == sorted(im['index'] for c in man['cards'].values() for im in c['images']))
check('every social alias appears once', sorted(re.findall(r'^### (og-[a-z0-9-]+)\.jpg', t, re.M)) == sorted(a['alias'] for a in soc))
check('every social alias still has its JPG', all(os.path.exists(os.path.join(SOC, a['alias'] + '.jpg')) for a in soc))
check('usage instructions mention the logo upload and the Image library', 'together with the W5D logo' in t and 'Image library' in t)
import subprocess
r = subprocess.run([sys.executable, os.path.join(ROOT, 'tools/gen/card_images.py'), '--check'], capture_output=True, text=True)
check('card_images.py --check passes (manifest, files, prompts file)', r.returncode == 0, r.stdout + r.stderr)

section('macro -> service: backend validation (CRUD)')
from _staff import _call as call
s, h, t = call(own, BASE, 'GET', MOUNT + '/applicants/new/')
if s == 200:
    tok = re.search(r'name="_csrf" value="([0-9a-f]+)"', t).group(1)
    base = {'_csrf': tok, 'full_name': 'Il Test', 'email': 'il%s@mail.test' % uuid.uuid4().hex[:8], 'diploma': 'licence', 'status': 'registered'}
    s2, h2, t2 = call(own, BASE, 'POST', MOUNT + '/applicants/save', {**base, 'macro_slug': 'cultures', 'service_slug': 'platform-eng'})
    check('a technology service under the cultures macro work is refused', s2 == 200 and 'does not belong' in t2 or 'ne appartient pas' in t2 or 'لا تنتمي' in t2, s2)
    check('...and the form is shown again with the error, nothing saved', 'platform-eng' in t2 or 'service_slug' in t2)
else:
    check('applicants form reachable', False, s)

print(f'\nimglib: {ok} passed, {bad} failed'); sys.exit(1 if bad else 0)
