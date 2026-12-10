# Google Ads readiness audit (Round 14)

Scope: what Google's crawlers (Googlebot, AdsBot-Google, AdsBot-Google-Mobile) and policy reviewers see on the public site.
Re-run this list before every new ad account or after a large content change. Dates in the live checks are not promises.

## 1. Tag detection (fixed this round)
- Cause of "Your Google tag wasn't detected": the tag was injected by JavaScript only after the visitor clicked Accept, so the server HTML never contained a Google URL.
- Fix: public pages now carry `js/tags-boot.js` (Consent Mode v2, all four signals `denied`) and the `googletagmanager.com` loaders (`gtag/js?id=`, `gtm.js?id=`) in the static `<head>`; GTM also writes its `<noscript>` frame as the first element of `<body>`. All external files, so the strict CSP stays free of `unsafe-inline`.
- CSP gained `frame-src https://www.googletagmanager.com https://td.doubleclick.net`, `*.g.doubleclick.net`, `googleadservices.com`, `*.google-analytics.com`, `*.analytics.google.com`.
- Check after upload: `curl -s https://w5d.tech/en/ | grep -o 'googletagmanager.com/[a-z/.]*?id=[A-Z0-9-]*'` must print your container; then run Tag Assistant or the Ads "Test tag" again.
- Not detected on: owner portal, account area, payment, unsubscribe, certificate, API (by design: private pages).

## 2. Other integrations
| Item | Finding | Action |
|---|---|---|
| Search-engine verification tags | Needed an On/Off switch plus a strict token pattern, so a pasted `<meta>` tag or a lower-case Bing token silently produced nothing (live HTML had none) | No switch: a valid token is published as soon as it is saved; whole `<meta>` tag, `content="…"` or the bare token are all accepted |
| GA4 / GTM / Ads / Meta IDs | Lower case, spaces and the Ads `send_to` value (`AW-…/label`) were rejected | Cleaned on save and on read; label split off automatically |
| Meta Pixel | Was injected only after consent | Loader in HTML, consent `revoke` until acceptance |
| reCAPTCHA | Worked | Unchanged (server verification, public key only on pages) |
| Withdrawal | Page reloaded but Google cookies stayed | `tags-boot.js` deletes `_ga*`, `_gcl_*`, `_fbp`, `_fbc` when the stored choice is "refused" |

## 3. Consent (EU user consent policy, Consent Mode v2)
- Default `denied` for ad_storage, ad_user_data, ad_personalization, analytics_storage, set before any Google script runs; `ads_data_redaction` on.
- "Essential only" is now the same button style as "Accept all" (it was a ghost button).
- Notice, cookie policy, privacy policy, advertising policy and imprint were rewritten (en/fr/ar) to say exactly what happens: tags are in the page, restricted, the provider still sees the IP address when the script is fetched, no cookie before acceptance.

## 4. Misrepresentation / unreliable claims / financial wording
- Replaced every remaining "investment in a path" with "contribution to a path" (UI, API text, docs, 130 QCM answers, generator sources) and the labels "Invest" / "Investir" / "استثمر" (tab, menu, quick path) with Contribute / Contribuer / ساهم.
- Still true and visible: no job, no income, no return, no dividend, no resale value (declared limits). Banned marketing words are still enforced by lint.
- Remaining internal-only vocabulary (not shown to visitors): `/invest` and `/investors` redirect routes, `investor_id` database column names, `/for/investor` redirect, document templates for startup funding (owner portal, private).
- Business plan / term-sheet documents under the owner's document library stay private; do not link them from ad landing pages.

## 5. Destination requirements
- Home, pricing, contribute, join, FAQ, trust pages: HTTP 200 for Googlebot, AdsBot-Google and AdsBot-Google-Mobile user agents (checked live, no cloaking, same HTML for all agents).
- `http://` and `www.` answer 200 on the live host; canonical is `https://w5d.tech/<lang>/`. Ask the host to 301 `http` and `www` to the canonical origin (Apache rule or hosting panel); the app already sets HSTS in production.
- Landing pages for ads: use `/en/contribute/`, `/en/pricing/`, `/en/join/` (public). **Do not use `/checkout/`**: it redirects anonymous visitors to the sign-in page, which Google treats as a login wall.
- robots.txt allows `*`; disallow list contains only private paths. No AdsBot-specific block. `ads.txt` is absent (only needed if you sell ad inventory; AdSense is closed).
- Contact, imprint, privacy, terms, refunds, cookies, accessibility, advertising policy are linked from the footer in all three languages.

## 6. Link text (Lighthouse "Links do not have descriptive text")
- `/for/` link in the mobile tab bar read "Start" / "Démarrer" / "ابدأ": now "Paths" / "Parcours" / "المسارات".
- Two hero buttons that read only "Start" (checkout, eligibility) now say what they start.

## 7. Things only the owner can do (cannot be done in code)
1. Company registration number and legal form on the imprint once issued (Google compares the business name and address with the ad account).
2. Payment page prices must match the ad copy on the day you run ads; a "free" or "30 seconds" claim in an ad must be true on the landing page.
3. Verify the domain in Google Search Console and in the Ads account (Admin > Business details) with the token field in the owner portal.
4. Keep the Ads conversion label only on the confirmation pages (the code already limits it).
5. If ads target Tunisia, France and Arabic markets, create one campaign per language and send each to `/<lang>/…`.
6. Have a lawyer confirm the Consent Mode wording (listed in docs/LEGAL-REVIEW.md).
