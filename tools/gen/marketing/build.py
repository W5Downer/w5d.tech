#!/usr/bin/env python3
"""Build docs/marketing/social-30-days/* from the hand-authored atoms (en/fr/ar).
Run: python3 tools/gen/marketing/build.py   (idempotent; also refreshes the 30D block of 05-image-prompts.md)"""
import csv, os, re, sys
HERE = os.path.dirname(os.path.abspath(__file__)); sys.path.insert(0, HERE)
import atoms1, atoms2, atoms3, atoms4
ROOT = os.path.abspath(os.path.join(HERE, '..', '..', '..'))
OUT = os.path.join(ROOT, 'docs', 'marketing', 'social-30-days')
DAYS = atoms1.DAYS + atoms2.DAYS + atoms3.DAYS + atoms4.DAYS
assert [d['n'] for d in DAYS] == list(range(1, 31))
LANGS = ('en', 'fr', 'ar'); LI = {'en': 0, 'fr': 1, 'ar': 2}
LNAME = {'en': 'EN', 'fr': 'FR', 'ar': 'AR'}
BASE = 'https://w5d.tech/%s/%s'
ABC = 'ABC'

DISC_SHORT = {'en': 'Affiliated, disclosed.', 'fr': 'Affilié, déclaré.', 'ar': 'منتسبون ومعلَنون.'}
DISC_FULL = {'en': 'W5D TECH is an operator-affiliated member of Businesses.group and receives no preferential treatment.',
             'fr': 'W5D TECH est un membre affilié à l’opérateur de Businesses.group et ne reçoit aucun traitement préférentiel.',
             'ar': 'W5D TECH عضو منتسب إلى مشغّل Businesses.group ولا تتلقى معاملة تفضيلية.'}
ALT_PRE = {'en': 'Illustration', 'fr': 'Illustration', 'ar': 'رسم توضيحي'}
OPT_GEN = {'en': ['Yes', 'Not yet', 'Depends', 'Show me the page'], 'fr': ['Oui', 'Pas encore', 'Ça dépend', 'Montrez-moi la page'], 'ar': ['نعم', 'ليس بعد', 'يعتمد', 'أرني الصفحة']}
TOMORROW = {'en': 'Tomorrow on W5D: %s.', 'fr': 'Demain sur W5D : %s.', 'ar': 'غدًا على W5D: %s.'}
LAST = {'en': 'Next: your corrections shape the next thirty days.', 'fr': 'Ensuite : vos corrections façonnent les trente prochains jours.', 'ar': 'بعد ذلك: تصحيحاتكم تشكّل الثلاثين يومًا القادمة.'}
TODAY = {'en': 'Day %d of 30: %s', 'fr': 'Jour %d sur 30 : %s', 'ar': 'اليوم %d من 30: %s'}
BIO = {'en': 'Link in bio', 'fr': 'Lien en bio', 'ar': 'الرابط في السيرة'}
BROAD = {'local': {'en': ['#Tunisia', '#Graduates', '#Maghreb'], 'fr': ['#Tunisie', '#Diplômés', '#Maghreb'], 'ar': ['#تونس', '#خريجون', '#المغرب_العربي']},
         'intl': {'en': ['#Skills', '#RemoteWork', '#MENA'], 'fr': ['#Compétences', '#TravailADistance', '#MENA'], 'ar': ['#مهارات', '#عمل_عن_بعد', '#MENA']}}
CLAIM_BAD = re.compile(r'investment|investor|dividend|guarantee|\bleading\b|\blargest\b|#1\b|100%|\bbest\b|2027', re.I)

# ---------- text helpers ----------
def url(lang, link): return BASE % (lang, link)
def parts(a, lang): return a[lang]
def need_disc(a, d):
    j = ' '.join(a['en']); return 'Businesses.group' in j or a['link'].startswith('businesses-group')
def has_disc(a, lang):
    j = ' '.join(a[lang]); return any(k in j for k in ('Affiliated', 'Affilié', 'منتسب'))
def tags(d, lang, prov):
    t = d['tags'][LI[lang]].split()
    for x in BROAD[prov['aud']][lang][:prov['xt']]:
        if x not in t: t.append(x)
    return ' '.join(t)
def sentences(t):
    return [s for s in re.split(r'(?<=[.!?؟:])\s+', t.strip()) if s]
def pack(t, limit):
    out, cur = [], ''
    for s in sentences(t):
        while len(s) > limit:
            cut = s.rfind(' ', 0, limit); cut = cut if cut > 0 else limit
            if cur: out.append(cur); cur = ''
            out.append(s[:cut]); s = s[cut:].strip()
        if not cur: cur = s
        elif len(cur) + 1 + len(s) <= limit: cur += ' ' + s
        else: out.append(cur); cur = s
    if cur: out.append(cur)
    return out
def fit(cands, limit, urlcount=None):
    for c in cands:
        n = len(c)
        if urlcount is not None: n = len(re.sub(r'https?://\S+', 'x' * urlcount, c))
        if n <= limit: return c
    raise ValueError('nothing fits %d: %r' % (limit, cands[-1]))

# ---------- format builders: return list of (label, text) ----------
def f_post_long(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang)
    body = '\n\n'.join([h, f, u, q, url(lang, a['link'])])
    if need_disc(a, d) and not has_disc(a, lang): body += '\n\n' + DISC_FULL[lang]
    return [(None, body + '\n\n' + tags(d, lang, prov))]

def f_post_short(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang); L = url(lang, a['link']); t = tags(d, lang, prov).split()[0]
    ds = DISC_SHORT[lang] if need_disc(a, d) and not has_disc(a, lang) else ''
    def j(*xs): return '\n\n'.join(x for x in xs if x)
    c = [j(h, f, q, ds, L), j(h, f, ds, L), j(h, f, ds), j(h, u, q, ds, L), j(h, u, ds, L), j(h, q, ds, L)]
    return [(None, fit(c, prov['lim'], prov.get('urlc')))]

def f_thread(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang); lim = prov['lim'] - 8; L = url(lang, a['link'])
    ds = DISC_SHORT[lang] if need_disc(a, d) and not has_disc(a, lang) else ''
    items = [h] + pack(f, lim) + pack(u, lim)
    last = '\n\n'.join(x for x in [q, ds, L, tags(d, lang, prov).split()[0]] if x)
    items.append(last)
    n = len(items)
    return [('%d/%d' % (i + 1, n), t) for i, t in enumerate(items)]

def f_carousel(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang); cta = BIO[lang] if prov['name'] == 'Instagram' else url(lang, a['link'])
    s = [('Slide 1 (cover)', h), ('Slide 2', f), ('Slide 3', u), ('Slide 4 (last)', q + '\n\n' + cta)]
    cap = '\n\n'.join([h, q, (BIO[lang] if prov['name'] == 'Instagram' else url(lang, a['link']))]) + '\n\n' + tags(d, lang, prov)
    if need_disc(a, d) and not has_disc(a, lang): s[3] = (s[3][0], s[3][1] + '\n\n' + DISC_SHORT[lang]); cap += '\n\n' + DISC_FULL[lang]
    return s + [('Caption', cap)]

def _wps(lang): return 2.4 if lang != 'ar' else 2.1
def f_reel(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang); label = prov['reel']
    cta = (BIO[lang] if prov['name'] in ('Instagram', 'TikTok') else url(lang, a['link']))
    tot = sum(len(x.split()) for x in (h, f, u, q)) / _wps(lang)
    it = [('Hook · 0–3 s · voice + on-screen', h), ('Fact · 3–20 s · voice, captions on', f), ('Aim · 20–32 s', u), ('Ask · 32–40 s', q + ' — ' + cta)]
    cap = h + '\n\n' + url(lang, a['link']) + '\n\n' + tags(d, lang, prov)
    if need_disc(a, d) and not has_disc(a, lang): it[3] = (it[3][0], it[3][1] + ' — ' + DISC_SHORT[lang]); cap += '\n\n' + DISC_SHORT[lang]
    it.append(('Caption' if prov['name'] != 'YouTube' else 'Title + pinned comment', cap))
    it.append(('Length check', '≈ %d s spoken at a calm pace (shoot b-roll to 25–35 s; hold the last frame 3 s)' % round(tot)))
    ctx['reel_len'] = max(ctx.get('reel_len', 0), round(tot))
    return it

def f_reply(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang); L = {'en': 'You asked: ', 'fr': 'Vous avez demandé : ', 'ar': 'سألتم: '}[lang]
    return [('Reply video · 0–3 s', L + q), ('Answer · 3–20 s', f), ('Close · 20–28 s', u), ('Caption', h + '\n\n' + tags(d, lang, prov))]

def f_story(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang); fs = sentences(f)[0]
    ds = DISC_SHORT[lang] if need_disc(a, d) and not has_disc(a, lang) else ''
    last = {'en': 'Poll sticker: ', 'fr': 'Sondage : ', 'ar': 'استطلاع: '}[lang] + q + ' [' + ' / '.join(OPT_GEN[lang][:2]) + ']'
    return [('Frame 1', h), ('Frame 2', (fs + ' ' + ds).strip()), ('Frame 3 · interactive', last), ('Link sticker', url(lang, a['link']))]

def f_poll(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang); n = prov.get('opts', 4)
    return [('Question', q), ('Options', ' · '.join(OPT_GEN[lang][:n])), ('Context line', h), ('Link (comment or reply)', url(lang, a['link']))]

def f_question(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang); L = url(lang, a['link'])
    c = [h + '\n\n' + q + '\n\n' + L, q + '\n\n' + L, q]
    return [(None, fit(c, prov.get('lim', 4000), prov.get('urlc')))]

def f_recap(a0, d, lang, prov, ctx):
    hs = ['• ' + a['en' if lang == 'en' else lang][0] for a in d['atoms']]
    nxt = ctx['next']; tm = LAST[lang] if nxt is None else TOMORROW[lang] % nxt['theme'][LI[lang]]
    body = '\n'.join([TODAY[lang] % (d['n'], d['theme'][LI[lang]])] + hs + ['', tm, url(lang, d['atoms'][0]['link'])])
    if any(need_disc(a, d) for a in d['atoms']) and not any(has_disc(a, lang) for a in d['atoms']): body += '\n' + DISC_SHORT[lang]
    cands = [body, body.replace('• ' + d['atoms'][2][lang][0] + '\n', '').replace('• ' + d['atoms'][1][lang][0] + '\n', '')]
    if prov.get('lim'): body = fit(cands + [TODAY[lang] % (d['n'], d['theme'][LI[lang]]) + '\n' + url(lang, d['atoms'][0]['link'])], prov['lim'], prov.get('urlc'))
    return [(None, body)]

def f_aim(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang)
    return [('Card text (≤ 8 words overlay)', d['theme'][LI[lang]]), ('Caption', u + '\n\n' + q + '\n\n' + url(lang, a['link']) + '\n\n' + tags(d, lang, prov))]

def f_channel(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang); b = '*' if prov['name'] == 'WhatsApp Channels' else '**'
    body = '%s%s%s\n\n%s\n\n%s\n\n%s\n\n%s' % (b, h, b, f, u, q, url(lang, a['link']))
    if need_disc(a, d) and not has_disc(a, lang): body += '\n\n' + DISC_FULL[lang]
    return [(None, body)]

def f_pin(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang)
    desc = fit([f + ' ' + u + ' ' + q, f + ' ' + u, f], 480)
    if need_disc(a, d) and not has_disc(a, lang): desc = fit([desc + ' ' + DISC_SHORT[lang]], 500)
    return [('Pin title (≤ 100)', fit([h], 100)), ('Description (≤ 500)', desc), ('Board', 'W5D · ' + d['theme'][LI[lang]]), ('Destination', url(lang, a['link']))]

def f_reddit(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang)
    disc = {'en': 'Disclosure: I am the developer behind W5D.', 'fr': 'Transparence : je suis le développeur de W5D.', 'ar': 'للشفافية: أنا مطوّر W5D.'}[lang]
    body = '\n\n'.join([f, u, q, disc, url(lang, a['link'])])
    if need_disc(a, d) and not has_disc(a, lang): body += '\n\n' + DISC_FULL[lang]
    return [('Title (no link, no hype)', h), ('Body', body)]

def f_reddit_reply(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang)
    disc = {'en': 'Disclosure: I work on W5D.', 'fr': 'Transparence : je travaille sur W5D.', 'ar': 'للشفافية: أعمل على W5D.'}[lang]
    pre = {'en': 'Use only if someone asks about this topic. ', 'fr': 'À utiliser seulement si quelqu’un pose la question. ', 'ar': 'استخدمه فقط إن سأل أحدهم عن الموضوع. '}[lang]
    body = f + ' ' + u + '\n\n' + disc + ' ' + {'en': 'Page, if useful: ', 'fr': 'Page, si utile : ', 'ar': 'الصفحة إن أفادت: '}[lang] + url(lang, a['link'])
    if need_disc(a, d) and not has_disc(a, lang): body += '\n\n' + DISC_FULL[lang]
    return [('When to use', pre.strip()), ('Reply template', body)]

def f_community(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang)
    return [('Community post', h + '\n\n' + q + '\n\n' + url(lang, a['link'])), ('Poll options', ' · '.join(OPT_GEN[lang][:4]))]

def f_li_poll(a, d, lang, prov, ctx):
    h, f, u, q = parts(a, lang)
    return [('Poll question (≤ 140)', fit([q], 140)), ('Options (≤ 30 chars each)', ' · '.join(OPT_GEN[lang])), ('Intro post', h + '\n\n' + f + '\n\n' + url(lang, a['link']))]

FMT = dict(post_long=f_post_long, post_short=f_post_short, thread=f_thread, carousel=f_carousel, reel=f_reel, reply=f_reply, story=f_story,
           poll=f_poll, question=f_question, recap=f_recap, aim=f_aim, channel=f_channel, pin=f_pin, reddit=f_reddit, reddit_reply=f_reddit_reply,
           community=f_community, li_poll=f_li_poll)
KIND_NAME = dict(post_long='Post', post_short='Short post', thread='Thread', carousel='Carousel', reel='Short video', reply='Reply video', story='Story/Status',
                 poll='Poll', question='Conversation starter', recap='Day recap', aim='Aim card', channel='Channel post', pin='Pin', reddit='Discussion post',
                 reddit_reply='Reply template (no new post)', community='Community post + poll', li_poll='Poll + intro')
KIND_IMG = dict(post_long='1080×1350 (4:5) or 1200×630 link card', post_short='1080×1080 or 1200×630', thread='1200×675 on the first post', carousel='1080×1350 ×4 slides, same scene, text overlay per slide',
                reel='1080×1920 cover frame + b-roll built from the scene', reply='1080×1920', story='1080×1920 ×3 frames', poll='no image or day card 1080×1080', question='day card 1080×1080', recap='day card 1080×1080',
                aim='day card 1080×1350', channel='1280×720 photo + caption', pin='1000×1500 (2:3)', reddit='optional 1200×630', reddit_reply='no image', community='1280×720', li_poll='no image')

PROV = {
 'facebook': dict(name='Facebook', aud='local', xt=0, lim=63000, slots=[('08:30', 'post_long', 0), ('12:30', 'reel', 1), ('18:30', 'post_long', 2)], extra=[('21:00', 'question', 'ask'), ('21:30', 'recap', None)], reel='Reel',
    note='Local first: families, parents, graduates, regional pages. Keep the link in the post body, not only in comments.'),
 'instagram': dict(name='Instagram', aud='local', xt=2, lim=2200, slots=[('09:00', 'carousel', 0), ('12:00', 'reel', 1), ('17:30', 'carousel', 2)], extra=[('19:00', 'story', 'ask'), ('21:00', 'aim', None)], reel='Reel',
    note='Link lives in the bio and in the story link sticker; captions say “link in bio”. Alt text is mandatory.'),
 'tiktok': dict(name='TikTok', aud='local', xt=2, lim=2200, slots=[('11:00', 'reel', 0), ('15:00', 'reel', 1), ('20:00', 'reel', 2)], extra=[('18:00', 'reply', 'ask')], reel='TikTok',
    note='Captions on, voice in Tunisian-friendly Arabic or French. The reply video answers a real comment; post it only after a real question exists.'),
 'whatsapp': dict(name='WhatsApp Channels', aud='local', xt=0, lim=1000, slots=[('08:00', 'channel', 0), ('13:00', 'channel', 1), ('19:00', 'channel', 2)], extra=[('09:00', 'story', 'ask'), ('21:00', 'recap', None)], reel='Status',
    note='Use *bold* for the hook. One link per message. Status = 3 frames. Never add people to groups without consent.'),
 'telegram': dict(name='Telegram', aud='local', xt=0, lim=1000, slots=[('08:30', 'channel', 0), ('13:00', 'channel', 1), ('19:30', 'channel', 2)], extra=[('20:30', 'poll', 'ask'), ('21:30', 'recap', None)], reel='Video note', opts=4,
    note='Photo captions are limited to 1,024 characters; each post below fits. Use the native poll for the poll piece.'),
 'youtube': dict(name='YouTube', aud='local', xt=2, lim=1500, slots=[('10:00', 'reel', 0), ('14:00', 'reel', 1), ('18:00', 'reel', 2)], extra=[('19:00', 'community', 'ask')], reel='Short',
    note='Shorts: put the page link in the description and pinned comment. Add Arabic, French and English subtitle tracks.'),
 'linkedin': dict(name='LinkedIn', aud='intl', xt=3, lim=3000, slots=[('08:00', 'post_long', 0), ('12:00', 'carousel', 1), ('17:00', 'post_long', 2)], extra=[('10:00', 'li_poll', 'ask'), ('15:00', 'recap', None)], reel='Video',
    note='International professionals, institutions, diaspora. Use PDF carousels; keep the link in the first comment if reach drops, but never hide the disclosure.'),
 'x': dict(name='X', aud='intl', xt=1, lim=280, urlc=23, slots=[('09:00', 'thread', 0), ('13:00', 'post_short', 1), ('17:00', 'thread', 2)], extra=[('11:00', 'poll', 'ask'), ('20:00', 'recap', None)], reel='Video', opts=4,
    note='Limit 280 per post with links counted as 23. Every tweet below is checked by the generator. Poll options ≤ 25 characters.'),
 'threads': dict(name='Threads', aud='intl', xt=1, lim=500, urlc=23, slots=[('09:00', 'post_short', 0), ('13:00', 'post_short', 1), ('18:00', 'post_short', 2)], extra=[('20:00', 'question', 'ask'), ('21:00', 'recap', None)], reel='Video',
    note='Limit 500 characters. Conversational tone; answer replies within the day.'),
 'reddit': dict(name='Reddit', aud='intl', xt=0, lim=40000, slots=[('09:00', 'reddit', 0), ('15:00', 'reddit_reply', 1), ('20:00', 'reddit_reply', 2)], extra=[], reel='Video',
    note='Publish at most ONE new post a day. The other two pieces are reply templates for threads where the question already exists. Read each community’s rules first, disclose that you work on W5D, never ask for votes.'),
 'pinterest': dict(name='Pinterest', aud='intl', xt=2, lim=500, slots=[('08:00', 'pin', 0), ('12:00', 'pin', 1), ('20:00', 'pin', 2)], extra=[('16:00', 'aim', None)], reel='Idea Pin',
    note='Vertical 2:3 pins; one board per day theme. Pins live for months, so descriptions are written as evergreen.'),
 'snapchat': dict(name='Snapchat', aud='local', xt=0, lim=250, slots=[('10:00', 'story', 0), ('15:00', 'story', 1), ('20:00', 'story', 2)], extra=[('21:30', 'poll', 'ask')], reel='Snap', opts=2,
    note='Public Stories; 3 frames each. Keep text large and short. Poll options ≤ 2 for the poll sticker.'),
 'bluesky': dict(name='Bluesky', aud='intl', xt=1, lim=300, slots=[('09:00', 'post_short', 0), ('13:00', 'post_short', 1), ('18:00', 'post_short', 2)], extra=[('20:00', 'question', 'ask'), ('21:00', 'recap', None)], reel='Video',
    note='Limit 300 characters. Alt text on every image. Link cards are generated from the page’s own share image.'),
}

def pieces_for(prov, d, nxt):
    out = []
    sl = list(prov['slots']); ex = prov['extra']
    for i, (t, k, s) in enumerate(sl): out.append((t, k, s))
    if ex: out.append(ex[0])
    if len(ex) > 1 and d['n'] % 2 == 1: out.append(ex[1])
    out.sort(key=lambda x: x[0])
    return out

def img_id(d, k, s):
    return 'IMG-D%02d-%s' % (d['n'], ABC[s] if isinstance(s, int) else 'R')

def alt(d, a, lang):
    return ALT_PRE[lang] + ' : ' + a[lang][0] if lang == 'fr' else ALT_PRE[lang] + ': ' + a[lang][0]

def block(lang, text):
    q = '\n'.join(('> ' + l if l else '>') for l in text.split('\n'))
    if lang == 'ar': return '<div dir="rtl" lang="ar">\n\n**AR**\n\n' + q + '\n\n</div>'
    return '**%s**\n\n%s' % (LNAME[lang], q)
def render_items(lang, items):
    if len(items) == 1 and items[0][0] is None: return block(lang, items[0][1])
    lines = []
    for lab, t in items:
        t = (t or '').replace('\n', '<br>')
        lines.append('- **%s** — %s' % (lab or '·', t))
    txt = '\n'.join(lines)
    if lang == 'ar': return '<div dir="rtl" lang="ar">\n\n**AR**\n\n' + txt + '\n\n</div>'
    return '**%s**\n\n%s' % (LNAME[lang], txt)

def build():
    os.makedirs(OUT, exist_ok=True)
    rows = []; counts = {}; stats = {}; problems = []; reel_max = 0
    overview = {}
    for key, prov in PROV.items():
        md = []; total = 0; lens = []
        md.append('# W5D — %s · 30-day calendar\n' % prov['name'])
        md.append('| | |\n|---|---|\n| Audience | %s |\n| Languages | English, French, Arabic (RTL) — every piece is written in all three |\n| Pieces per day | %s |\n| Time zone | Africa/Tunis (UTC+1). Shift for other regions; slots are suggestions |\n| Rules | `../00-rules-and-facts.md` · one call to action per piece · futures are aims with a condition, never promises |\n| Platform note | %s |\n' % (
            'Local, regional and diaspora' if prov['aud'] == 'local' else 'International (Francophone Africa, MENA/Gulf, EU diaspora, global readers)',
            '%d or %d (extra pieces on odd days)' % (len(prov['slots']) + (1 if prov['extra'] else 0), len(prov['slots']) + min(2, len(prov['extra']))) if len(prov['extra']) > 1 else str(len(prov['slots']) + len(prov['extra'])),
            prov['note']))
        for di, d in enumerate(DAYS):
            nxt = DAYS[di + 1] if di + 1 < len(DAYS) else None
            md.append('\n## Day %02d — %s · %s · %s\n' % (d['n'], d['theme'][0], d['theme'][1], d['theme'][2]))
            for pi, (t, k, s) in enumerate(pieces_for(prov, d, nxt), 1):
                a = d['atoms'][s] if isinstance(s, int) else d['atoms'][d['n'] % 3] if s == 'ask' else d['atoms'][0]
                iid = img_id(d, k, s)
                kn = KIND_NAME[k]
                if k == 'reel': kn = prov['reel'] + ' (video)' if prov['reel'] not in ('Video',) else 'Short video'
                if prov['name'] == 'WhatsApp Channels' and k == 'story': kn = 'Status (3 frames)'
                md.append('### %02d.%d · %s · %s\n' % (d['n'], pi, t, kn))
                needs_img = KIND_IMG[k] not in ('no image', 'no image or day card 1080×1080', 'optional 1200×630')
                md.append('- Image: `%s` — %s%s' % (iid if k not in ('reddit_reply', 'li_poll') else '—', KIND_IMG[k], '' if needs_img or k == 'poll' else ''))
                md.append('- Link: `/%s`' % ('{lang}/' + a['link']))
                md.append('')
                ctx = {'next': nxt}
                for lang in LANGS:
                    try:
                        items = FMT[k](a, d, lang, prov, ctx)
                    except Exception as e:
                        problems.append((key, d['n'], k, lang, str(e)[:120])); items = [(None, 'ERROR')]
                    md.append(render_items(lang, items) + '\n')
                    flat = '\n\n'.join(((l + ': ' if l else '') + x) for l, x in items)
                    for lab, x in items:
                        n = len(re.sub(r'https?://\S+', 'x' * 23, x))
                        if k == 'thread' and n > 280: problems.append((key, d['n'], k, lang, 'tweet %d > 280' % n))
                        if key == 'telegram' and k == 'channel' and len(x) > 1024: problems.append((key, d['n'], k, lang, 'caption %d > 1024' % len(x)))
                        if key == 'bluesky' and k != 'recap' and len(x) > 300 and k in ('post_short', 'question'): problems.append((key, d['n'], k, lang, 'bsky %d' % len(x)))
                        if key == 'pinterest' and k == 'pin' and lab and lab.startswith('Description') and len(x) > 500: problems.append((key, d['n'], k, lang, 'pin desc %d' % len(x)))
                        if key == 'snapchat' and k == 'story' and lab and lab.startswith('Frame') and len(x) > 250: problems.append((key, d['n'], k, lang, 'snap frame %d' % len(x)))
                        if k in ('poll',) and lab == 'Options' and key == 'x' and any(len(o.strip()) > 25 for o in x.split('·')): problems.append((key, d['n'], k, lang, 'x poll option > 25'))
                    if CLAIM_BAD.search(flat): problems.append((key, d['n'], k, lang, 'forbidden wording: ' + CLAIM_BAD.search(flat).group(0)))
                    rows.append([d['n'], prov['name'], t, kn, lang, flat, url(lang, a['link']), iid if k not in ('reddit_reply', 'li_poll') else '', alt(d, a, lang)])
                if k not in ('reddit_reply', 'li_poll'):
                    md.append('Alt text — EN: %s · FR: %s · AR: %s\n' % (alt(d, a, 'en'), alt(d, a, 'fr'), alt(d, a, 'ar')))
                total += 1
            lens.append(len(pieces_for(prov, d, nxt)))
        counts[key] = (min(lens), max(lens), total)
        open(os.path.join(OUT, key + '.md'), 'w', encoding='utf-8').write('\n'.join(md) + '\n')
    with open(os.path.join(OUT, 'calendar.csv'), 'w', encoding='utf-8', newline='') as fh:
        w = csv.writer(fh); w.writerow(['day', 'provider', 'time_africa_tunis', 'kind', 'lang', 'text', 'link', 'image_id', 'alt_text']); w.writerows(rows)
    return counts, problems, rows

if __name__ == '__main__':
    counts, problems, rows = build()
    for k, v in counts.items(): print(k, v)
    print('rows', len(rows), 'problems', len(problems))
    for p in problems[:30]: print(p)
    sys.exit(1 if problems else 0)
