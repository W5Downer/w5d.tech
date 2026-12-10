# W5D podcast — "Zero, Dated" · season 1

Thirty-six scripts: **12 episodes × 3 languages** (`en/`, `fr/`, `ar/`). Every episode runs **4–5 minutes** (about 600–750 spoken words in English, 640–800 in French, 520–680 in Arabic). Record in Arabic or French; publish the English script as notes. Rules: `../00-rules-and-facts.md`.

Check lengths and wording at any time:

```
python3 tools/gen/marketing/podcheck.py     # expected: episodes 36 fail 0
```

Format of every episode: one idea, one limit, one gap. Each script ends with a task for the listener, then `Limit · Gap · Call to action`.

## Episode map

| # | English title | Audience focus | Features covered | Futures (local / international) |
|---|---|---|---|---|
| E01 | The zero | everyone | home, about, declared limits | observer can still quote a page a year later |
| E02 | A week at W5D | graduate, manager, observer | directives, Friday noon, review, lock, dated correction, random audit, daily rollup | one governorate team → many; method readable abroad |
| E03 | Four levels and the question engine | graduate, observer | levels 1–4, free practice, graded and upgrade rounds, verify page, revocation, eligibility check | Level 3 as independent check; acceptance abroad is the employer's choice |
| E04 | A part is a position | contributor, families | part definition, public price function, TND, D17 / transfer / Flouci / Konnect / Paymee, management key, rollup, refunds | Tunisia via D17; diaspora via open routes; wider routes if opened |
| E05 | The graduate's future | graduate | eligibility → account → practice → graded round → record; affiliate requirement | weekly reviewed work in own governorate; certificate shown abroad |
| E06 | Lead a team, commission a job | manager, client / partner | four-stage manager path, one-to-ten span, scoped packages, acceptance rubric, contact desks | regional team lead; written scope with a partner abroad |
| E07 | Tunisia first, and the world | everyone, diaspora | country hub, 24 governorates, city page, three languages, dinar, remote units | diaspora units; foreign client; partner country (after agreement) |
| E08 | Documents, accessibility and the back-office | partner, manager, observer, assistive-tech users | en/fr/ar markdown documents, private documents, one place for static details, WCAG 2.2 AA target, plain-text and large-print on request | same document in three languages; dated revisions |
| E09 | Neighbours, described fairly | researcher, partner, graduate | ecosystem hub, 2030B, MetaX.academy, Dyon, correction record of 2026-12-05 | dated quotations a reader can compare |
| E10 | The pyramid you cannot buy | business, partner, observer | Businesses.group pyramid (Member, Leader, Partner, Founder), slogan, services crosswalk, disclosure, not open yet | exchange within limits if the platform opens |
| E11 | Community, referrals and the newsletter | graduate, contributor, observer | affiliate rules, hold, first link wins, newsletter, privacy, data rights, cookies | confirmed referrals meet a round requirement without payment |
| E12 | What is missing and how to help | everyone | eight-line gap list, corrections desk, contact desks, ads policy, private back-office | a list that shrinks only with dated evidence |

Disclosure for E09 and E10 (spoken at the top of E10): *W5D TECH is an operator-affiliated member of Businesses.group and receives no preferential treatment. The Businesses.group site is not open yet.*

## Files

| Language | Folder | Show name | Host label |
|---|---|---|---|
| English | `en/` | Zero, Dated | `HOST:` |
| French | `fr/` | Zéro, daté | `ANIMATEUR :` |
| Arabic | `ar/` | صفر، مؤرَّخ | `المقدّم :` |

Cue lines start with `[` and are not spoken (`[MUSIC]`, `[beat]`, `[MUSIQUE]`, `[pause]`, `[موسيقى]`, `[وقفة]`). Figures that can change (prices, rates, days) are never spoken as numbers except the facts listed in `../00-rules-and-facts.md`; say "see the page" instead.

## Publishing checklist

1. Run `podcheck.py`; fix any length or wording failure.
2. Re-read each fact against the live page and update the "as published" date in the notes.
3. Record. One take per paragraph; pause one beat before every number and after every limit.
4. Publish the transcript on the site with the notes; link to the corrections desk.
5. One call to action per episode; no ad read that contradicts `/trust/ads-policy/`.
6. Do not name member counts, listeners, downloads or testimonials.
7. Tag the episode with its language; do not machine-translate between languages: the three scripts are written separately.

## Prompts

### P-A. New episode script (same house style)
```
You write a 4–5 minute podcast script for "Zero, Dated", the show of W5D (w5d.tech).
Rules: no promise of job, income or return; never the words investment, investor, dividend, guarantee, leading, largest, best, "#1", "100%"; write "contribution/contributor". Future statements are conditions ("if … could …"), never promises.
Structure: cold open line; welcome; one idea; what exists today; what does not exist; the future for each relevant audience (graduate, contributor, manager, client/partner, observer; local in Tunisia and international) as conditions; one task for the listener; close with Limit and Gap.
Length: {600-750 English | 640-800 French | 520-680 Arabic} spoken words. Cue lines start with "[". Episode topic: {TOPIC}. Facts allowed: {PASTE FACTS FROM 00-rules-and-facts.md}.
Output the script, then show notes (60 words) and a three-line Limit · Gap · Call to action.
```

### P-B. Guest interview (12 questions)
```
Write 12 interview questions for a guest who is a {graduate | manager | partner | researcher | accessibility reviewer}. Every question must be answerable without claiming any W5D result. Include two questions that invite criticism and one about what the guest would remove from the site. Keep each under 25 words. Language: {ar | fr | en}.
```

### P-C. Show notes and chapters
```
From this transcript: {TRANSCRIPT}, produce a 60-word description, chapter markers with times, five links using language URLs (https://w5d.tech/{lang}/…), and a "what is missing" paragraph. Add no claim that is not in the transcript.
```

### P-D. Voice direction (human or text-to-speech)
```
Calm, warm, unhurried; mid-low pitch; a slight smile on the opening line; no hype and no sales rhythm; one beat of silence before every number and after every limit. English: neutral international. French: clear metropolitan or Tunisian-neutral. Arabic: Modern Standard with a light Tunisian warmth; read Latin names (W5D, Businesses.group, ML-2.3) as spelled letters or in English, then continue in Arabic. Pace about 150 words per minute (Arabic about 135).
```

### P-E. Season cover art (3000 × 3000)
```
Square 3000×3000 podcast cover. Flat editorial illustration with paper texture; deep teal and warm sand; ink-navy lettering "Zero, Dated" (Arabic edition: "صفر، مؤرَّخ"; French edition: "Zéro, daté"); one large numeral 0 with a small orange dot like a calendar mark. No people, no logos, no numbers other than 0, no stars, no medals.
```

### P-F. Thirty-second teaser (per episode)
```
Write a 30-second teaser from this transcript: {TRANSCRIPT}. Use the most surprising verifiable sentence as the hook, one dated fact, one limit, one call to action. No superlatives. Output EN, FR and AR versions, each about 75 words (AR about 65).
```

### P-G. Per-episode cover variants
```
Use the P-E cover. Replace the big numeral with a single object that stands for the episode, drawn flat: E01 a lone 0; E02 a week strip with Friday circled; E03 four stacked steps; E04 an open ledger with a pause mark; E05 a graduation cap beside a path of stepping stones; E06 a clipboard and a handshake outline; E07 a map outline with 24 small dots, no names; E08 three overlapping pages with one shared line; E09 three small houses with a fence between; E10 a four-tier pyramid with the top step empty; E11 an envelope with a one-click unsubscribe tab; E12 a checklist with every box empty and one pencil. No text except the show name and "E##".
```
