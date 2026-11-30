"""Image library queue in a real browser: 45 files (> PHP max_file_uploads 20) are sent in batches with a swal progress dialog,
the page never needs more than one 'Send'; selects: macro->service dependency, search, dark option colours; mega-menu wrapping.
python3 tests/imglib_browser.py [BASE]"""
import io, os, re, sys, glob
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from PIL import Image
from playwright.sync_api import sync_playwright
from _staff import pw_login, MOUNT, ROOT

BASE = (sys.argv[1] if len(sys.argv) > 1 else os.environ.get('BASE', 'http://127.0.0.1:8080')).rstrip('/')
LIB = os.path.join(ROOT, 'htdocs/assets/_base/images/library')
ok = bad = 0


def check(n, c, x=''):
    global ok, bad
    if c: ok += 1; print('  ok  ', n)
    else: bad += 1; print('  FAIL', n, x)


def png(i):
    b = io.BytesIO(); Image.new('RGB', (320, 200), (i * 5 % 255, 90, 200)).save(b, 'PNG'); return b.getvalue()


lib0 = set(os.listdir(LIB))
with sync_playwright() as p:
    br = p.chromium.launch()
    pg = br.new_context(viewport={'width': 1280, 'height': 900}).new_page()
    errs = []; pg.on('pageerror', lambda e: errs.append(str(e)))
    try:
        check('owner signs in', pw_login(pg, BASE))
        pg.goto(BASE + MOUNT + '/images/'); pg.wait_for_load_state('load')
        print('\nupload queue')
        files = [{'name': f'zz-q-{i:02d}.png', 'mimeType': 'image/png', 'buffer': png(i)} for i in range(45)]
        pg.set_input_files('input[name="files[]"]', files)
        pg.wait_for_selector('[data-queue-list] li', timeout=8000)
        check('all 45 files are listed in the queue (not capped at 20)', pg.locator('[data-queue-list] li').count() == 45, pg.locator('[data-queue-list] li').count())
        check('the queue box states how many files', '45' in pg.locator('[data-queue-title]').inner_text())
        pg.select_option('#img-mode', 'library')
        pg.click('[data-queue-go]')
        pg.wait_for_selector('.w5-dlg[open] .w5-prog', timeout=8000)
        check('a branded swal progress dialog opens', pg.locator('.w5-dlg[open] .w5-prog').count() == 1)
        pg.wait_for_selector('.w5-dlg[open].w5-k-ok, .w5-dlg[open].w5-k-warn, .w5-dlg[open].w5-k-error', timeout=60000)
        pg.wait_for_timeout(500)
        made = set(os.listdir(LIB)) - lib0
        check('all 45 pictures were converted to .webp and saved', len([f for f in made if f.startswith('zz-q-') and f.endswith('.webp')]) == 45, len(made))
        txt = pg.locator('.w5-dlg[open]').inner_text()
        check('the result dialog reports the 45 pictures', '45' in txt, txt[:200])
        check('no script error', not errs, errs)
        pg.screenshot(path='/tmp/imglib-result.png')
    finally:
        for f in set(os.listdir(LIB)) - lib0:
            if f != '.gitkeep': os.remove(os.path.join(LIB, f))

    print('\nsmart selects')
    pg.goto(BASE + MOUNT + '/qcm-bank/'); pg.wait_for_load_state('load')
    check('a parent "Macro work" select was added for the service select', pg.locator('#bk-svc-macro').count() == 1)
    pg.select_option('#bk-svc-macro', 'built'); pg.wait_for_timeout(100)
    cur = pg.evaluate("document.querySelector('#bk-svc').selectedOptions[0].dataset.macro")
    check('changing the macro work moves the service select to a service of that macro work', cur == 'built', cur)
    vis = pg.evaluate("[...document.querySelectorAll('#bk-svc option')].filter(o=>!o.hidden&&!o.disabled).map(o=>o.dataset.macro)")
    check('only services of that macro work stay selectable (26)', len(vis) == 26 and set(vis) == {'built'}, (len(vis), set(vis)))
    pg.click('#bk-svc ~ .ss-btn'); pg.fill('.ss.is-open .ss-q', 'housing'); pg.wait_for_timeout(100)
    check('typing in the search box filters the long list', 1 <= pg.locator('.ss.is-open .ss-opt').count() <= 3, pg.locator('.ss.is-open .ss-opt').count())
    pg.keyboard.press('Enter'); pg.wait_for_timeout(100)
    check('Enter picks the first match and the native select follows', 'housing' in pg.input_value('#bk-svc'), pg.input_value('#bk-svc'))
    pg.click('#bk-svc ~ .ss-btn'); pg.keyboard.press('Escape'); pg.wait_for_timeout(100)
    check('Escape closes the list', pg.locator('.ss.is-open').count() == 0)
    pg.evaluate("document.documentElement.classList.add('dark')")
    c = pg.evaluate("(()=>{const s=getComputedStyle(document.querySelector('#bk-lv option:not(:checked)'));return [s.color,s.backgroundColor]})()")
    check('dark mode: option text differs from its background', c[0] != c[1] and c[0] == 'rgb(241, 245, 249)', c)
    pg.evaluate("document.documentElement.classList.remove('dark')")
    c = pg.evaluate("(()=>{const s=getComputedStyle(document.querySelector('#bk-lv option:not(:checked)'));return [s.color,s.backgroundColor]})()")
    check('light mode: option text differs from its background', c[0] != c[1], c)
    pg.goto(BASE + MOUNT + '/certificates/'); pg.wait_for_load_state('load')
    pg.select_option('#ci-s-macro', 'governance'); pg.wait_for_timeout(100)
    check('certificates: the service select follows the macro work too', pg.evaluate("document.querySelector('#ci-s').selectedOptions[0].dataset.macro") == 'governance')

    print('\nmega-menu')
    for lang in ['en', 'fr', 'ar']:
        pg.goto(f'{BASE}/{lang}/'); pg.wait_for_load_state('load')
        t = pg.locator('[data-mega-trigger] > button').first; t.hover(); pg.wait_for_timeout(400)
        r = pg.evaluate("""()=>{const li=document.querySelector('[data-mega-trigger]');const d=[...li.querySelectorAll('[data-mega-panel] li a span.block.text-xs')];
          return {ws:getComputedStyle(d[0]).whiteSpace, wrapped:d.filter(x=>x.getBoundingClientRect().height>(parseFloat(getComputedStyle(x).lineHeight)||16)*1.5).length, over:[...li.querySelectorAll('[data-mega-panel] li a')].filter(a=>a.scrollWidth>a.clientWidth+1).length}}""")
        check(f'{lang}: sub-item text may wrap (white-space normal), nothing overflows', r['ws'] == 'normal' and r['over'] == 0, r)
        check(f'{lang}: long sub-item descriptions do wrap onto several lines', r['wrapped'] >= 1, r)
    br.close()
print(f'\nimglib_browser: {ok} passed, {bad} failed'); sys.exit(1 if bad else 0)
