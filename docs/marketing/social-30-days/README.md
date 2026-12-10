# W5D — 30-day social calendars (13 networks, en · fr · ar)

Thirty days × 13 networks × 3 pieces to 5 pieces a day, each piece written in English, French and Arabic. Rules and facts: `../00-rules-and-facts.md`. Podcast season: `../podcasts/README.md`. Images: `../05-image-prompts.md` (IMG-D01 … D30).

Every post follows one pattern: **hook → dated fact → conditional future → one ask**. Futures are stated as conditions ("if … could …"), never as promises. Audiences covered across the month: graduates, contributors, managers, clients and partners, observers; locally (Tunisia, governorates) and internationally (diaspora, Francophone Africa, the Gulf, Europe).

## Networks, slots and limits

| Network | Audience | Pieces per day | Slots (Africa/Tunis) | Character limit | Calendar |
|---|---|---|---|---|---|
| Facebook | local | 4–5 | 08:30 post_long, 12:30 reel, 18:30 post_long; extra: 21:00 question, 21:30 recap | 63000 | `facebook.md` |
| Instagram | local | 4–5 | 09:00 carousel, 12:00 reel, 17:30 carousel; extra: 19:00 story, 21:00 aim | 2200 | `instagram.md` |
| TikTok | local | 4 | 11:00 reel, 15:00 reel, 20:00 reel; extra: 18:00 reply | 2200 | `tiktok.md` |
| WhatsApp Channels | local | 4–5 | 08:00 channel, 13:00 channel, 19:00 channel; extra: 09:00 story, 21:00 recap | 1000 | `whatsapp.md` |
| Telegram | local | 4–5 | 08:30 channel, 13:00 channel, 19:30 channel; extra: 20:30 poll, 21:30 recap | 1000 | `telegram.md` |
| YouTube | local | 4 | 10:00 reel, 14:00 reel, 18:00 reel; extra: 19:00 community | 1500 | `youtube.md` |
| LinkedIn | international | 4–5 | 08:00 post_long, 12:00 carousel, 17:00 post_long; extra: 10:00 li_poll, 15:00 recap | 3000 | `linkedin.md` |
| X | international | 4–5 | 09:00 thread, 13:00 post_short, 17:00 thread; extra: 11:00 poll, 20:00 recap | 280 | `x.md` |
| Threads | international | 4–5 | 09:00 post_short, 13:00 post_short, 18:00 post_short; extra: 20:00 question, 21:00 recap | 500 | `threads.md` |
| Reddit | international | 3 | 09:00 reddit, 15:00 reddit_reply, 20:00 reddit_reply | 40000 | `reddit.md` |
| Pinterest | international | 4 | 08:00 pin, 12:00 pin, 20:00 pin; extra: 16:00 aim | 500 | `pinterest.md` |
| Snapchat | local | 4 | 10:00 story, 15:00 story, 20:00 story; extra: 21:30 poll | 250 | `snapchat.md` |
| Bluesky | international | 4–5 | 09:00 post_short, 13:00 post_short, 18:00 post_short; extra: 20:00 question, 21:00 recap | 300 | `bluesky.md` |

Totals: **4950 rows** in `calendar.csv` (13 networks × 30 days × 3 languages × the pieces above).

## Per-network notes

- **Facebook** — Local first: families, parents, graduates, regional pages. Keep the link in the post body, not only in comments.
- **Instagram** — Link lives in the bio and in the story link sticker; captions say “link in bio”. Alt text is mandatory.
- **TikTok** — Captions on, voice in Tunisian-friendly Arabic or French. The reply video answers a real comment; post it only after a real question exists.
- **WhatsApp Channels** — Use *bold* for the hook. One link per message. Status = 3 frames. Never add people to groups without consent.
- **Telegram** — Photo captions are limited to 1,024 characters; each post below fits. Use the native poll for the poll piece.
- **YouTube** — Shorts: put the page link in the description and pinned comment. Add Arabic, French and English subtitle tracks.
- **LinkedIn** — International professionals, institutions, diaspora. Use PDF carousels; keep the link in the first comment if reach drops, but never hide the disclosure.
- **X** — Limit 280 per post with links counted as 23. Every tweet below is checked by the generator. Poll options ≤ 25 characters.
- **Threads** — Limit 500 characters. Conversational tone; answer replies within the day.
- **Reddit** — Publish at most ONE new post a day. The other two pieces are reply templates for threads where the question already exists. Read each community’s rules first, disclose that you work on W5D, never ask for votes.
- **Pinterest** — Vertical 2:3 pins; one board per day theme. Pins live for months, so descriptions are written as evergreen.
- **Snapchat** — Public Stories; 3 frames each. Keep text large and short. Poll options ≤ 2 for the poll sticker.
- **Bluesky** — Limit 300 characters. Alt text on every image. Link cards are generated from the page’s own share image.

## How to use `calendar.csv`

Columns: `day, provider, time_africa_tunis, kind, lang, text, link, image_id, alt_text`. Filter by `provider` and `lang`, sort by `day` then `time_africa_tunis`, and schedule `text` with `link` (language URL). `image_id` points to the matching prompt in `../05-image-prompts.md`; `alt_text` is the accessibility description to attach to the image.

```
python3 - <<'PY'
import csv
rows = [r for r in csv.DictReader(open("docs/marketing/social-30-days/calendar.csv", encoding="utf-8")) if r["provider"] == "LinkedIn" and r["lang"] == "en" and r["day"] == "1"]
for r in rows: print(r["time_africa_tunis"], r["kind"]); print(r["text"]); print()
PY
```

## Rules the generator enforces (it exits non-zero on any failure)

- platform length limits above, with links counted at 23 characters on X and Threads;
- banned wording (investment, investor, dividend, guarantee, leading, largest, best, "#1", "100%", literal years that would date the text);
- the Businesses.group disclosure is appended wherever the platform is mentioned, and the platform is always described as not open yet;
- no member counts, testimonials, rankings or return claims;
- every row has a language URL, an image id and alt text.

## Regenerate

```
python3 tools/gen/marketing/build.py          # 13 calendars + calendar.csv
python3 tools/gen/marketing/build_images.py   # IMG-D01…D30 block in 05-image-prompts.md
python3 tools/gen/marketing/build_readme.py   # this file
python3 tools/gen/marketing/podcheck.py       # podcast length and wording
```

Edit the hand-written content in `tools/gen/marketing/atoms1.py` … `atoms4.py` (days 1–10, 11–20, 21–25, 26–30), never the generated `.md` files.
