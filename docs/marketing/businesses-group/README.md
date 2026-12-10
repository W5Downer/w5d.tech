# Businesses.group — marketing pack (premium edition, 2026-12-06)

Everything needed to talk about **Businesses.group** from W5D's channels, in English, French and Arabic. Read `../00-rules-and-facts.md` first (sections 3, 4, 6, 9 and 11); this folder adds the rules that are specific to a platform that **does not exist yet**.

## The five non-negotiables

1. **Not open yet.** Say it in every asset, until `bg.site_state` is `open` and a human has re-checked the pages. No "join now", no "sign up", no link to the domain while the state says coming.
2. **Disclosure.** Every asset carries: *W5D TECH is an operator-affiliated member of Businesses.group. No preferential treatment.* (FR and AR wording in `01-scripts.md`.)
3. **No numbers that do not exist.** No member counts, testimonials, exchanges, levels awarded, rankings, "first", "leading", "largest", returns or income.
4. **The pyramid is standing, not sorting.** Member → Leader → Partner → Founder. Money, fees, affiliation and age of account give no points. No leaderboard. W5D starts at Member 1; Founder is a stated **goal**, never a status. Founder tier and founding seat are different things: never mix them.
5. **Futures are conditions.** "If the platform opens and members join under the published rules … could …", with the gap named in the same asset.

Slogan: **Businesses complete businesses.** (FR *Les entreprises complètent les entreprises.* · AR *المؤسسات تُكمِّل المؤسسات.*) Supporting line: *Independent. Complementary. Interconnected.*

## Files

| File | What it holds |
|---|---|
| `01-scripts.md` | six short video and audio scripts (BS1–BS6) × en/fr/ar; disclosure and slogan cards |
| `02-social-posts.md` | eight core posts (BP1–BP8) × en/fr/ar and the network adaptation table |
| `03-image-prompts.md` | ten image prompts (IMG-BG01 … BG10), per-language text lines, alt text |
| `podcasts/en/B01–B03`, `fr/`, `ar/` | three episodes of 4–5 minutes in the "Zero, Dated" format (Businesses.group edition) |
| this file | rules, episode map, podcast prompts, publishing checklist |

Check everything with `python3 tools/gen/marketing/bgcheck.py` and `python3 tools/gen/marketing/podcheck.py`.

## Episode map

| Episode | Title | One idea | One limit | One gap | Audience future (conditional) |
|---|---|---|---|---|---|
| B01 | Businesses complete businesses | needs and capabilities, written down and confirmed, let businesses complete each other | no internal currency; recording is not a contract and not a tax exemption | not open, operator undecided, no members, no exchanges | local: a neighbour in another governorate; international: a shared page instead of an email thread |
| B02 | The pyramid: standing, not sorting | standing comes from confirmed evidence | no ranking list; points are not a currency | no members, no evidence, no levels awarded | a dated evidence summary instead of a slogan, readable in three languages |
| B03 | What is missing, and how you can check it | a published gap list lets anyone check the project | pages describe the relationship; no operator named, no members claimed | operator, members, rules under load, legal reading | three conditions, each a line on the gap list |

## Podcast prompts

Use the show-wide prompts in `../podcasts/README.md` (P-A script, P-B voice, P-C music, P-D cover, P-E show notes, P-F chapters, P-G cover variants). Additions for this edition:

**P-BG1 — script prompt (add to P-A)**

> Write a 4–5 minute single-host script (English 600–750 words, French 640–800, Arabic 520–680) for "Zero, Dated — Businesses.group edition". The first 30 seconds state three facts: a separate platform, not open yet, and "W5D TECH is an operator-affiliated member of Businesses.group, with no preferential treatment". The same disclosure closes the episode. One idea, one limit, one gap. Conditional futures only ("if … could …"). Forbidden: member counts, testimonials, rankings, first/leading/largest, returns, income, investment wording. Use "contribution", never "investment". Do not name an operator. Do not mention any real business.

**P-BG2 — cover variant (add to P-G)**

> Square 3000×3000. The same "Zero, Dated" cover system; add a small four-step pyramid outline, empty, in the lower third; top-left tag "Businesses.group edition"; foot line "not open yet". Warm paper, ink navy, one orange rule. No people, no logos, no numbers other than the episode number.

**P-BG3 — voice direction**

> Same host voice as season 1: calm, warm, unhurried. Slow down by about ten percent on the disclosure sentence at the start and at the end. Do not smile the word "not". Pause one beat after "not open yet".

## Publishing checklist (before anything goes out)

- [ ] `bg.site_state` read today; if `coming`, every asset says "not open yet"; no domain link.
- [ ] Disclosure present in the asset and in the first frame or first line of the post.
- [ ] No number about members, exchanges, levels or reach.
- [ ] One call to action; it points to a w5d.tech page, never to the platform domain.
- [ ] Alt text and three languages present.
- [ ] `python3 tools/gen/marketing/bgcheck.py` and `podcheck.py` return 0.
- [ ] A person other than the author has read the Arabic and French versions.
- [ ] If the platform's own documents changed since 2026-12-05, re-read `docs/businesses-group/00-pyramid-and-decisions-v1.2.md` and update the asset before posting.

## What "propaganda" means in this folder

Short, repeatable public-interest messages that a hostile fact-checker can verify line by line: BS3 (the honest link), BS6 (ask for the date), BP6 and BP7. They never pressure, never frighten, never claim an audience.
