# Businesses.group pre-launch page — W5D OS integration

## Files
| File | Role |
|---|---|
| `site/index.html` | Responsive page (EN / FR / AR, RTL) |
| `site/bg.css` | **Compiled Tailwind CSS** (~24 KB, ~6 KB gzipped). No Tailwind CDN at runtime. |
| `site/site.js` | Carousel, charts, scroll reveals, campaign grid, optional live refresh |
| `bg-config.js` | **Only file to edit**: launch date, endpoints, milestones, campaign |
| `bg-i18n.js` | UI text in EN / FR / AR |
| `bg-core.js` | Language, data provider, request helper (base URL, timeout, CSRF) |
| `bg-widgets.js` | Countdown + interest form |
| `site/build/` | Tailwind source (`input.css`, `tailwind.config.js`, `package.json`) |

## Rebuild CSS (after changing classes in index.html or site.js)
```
cd site/build
npm install
npm run build      # writes ../bg.css
```

## Settings in `bg-config.js`
```js
api:  { baseUrl: "", timeoutMs: 8000, credentials: "same-origin",
        csrfMeta: "csrf-token", csrfHeader: "X-CSRF-Token" },
form: { endpoint: "" },                       // "" = demo mode (nothing sent)
data: { provider: "static", endpoint: "", refreshSeconds: 0 },
launch: { date: "2027-03-01T09:00:00+00:00", approved: false }   // placeholder
```
Serve the page from W5D OS (same origin) and render the session token into
`<meta name="csrf-token" content="...">` in `index.html`.

## Endpoint contracts

### POST interest — `form.endpoint` (e.g. `/api/bg/interest`)
Request JSON: `{ email, lang, source:"bg-prelaunch", elapsedMs, consent:false }`
plus header `X-CSRF-Token` when the meta tag is filled.

| Status | Page shows |
|---|---|
| 2xx | Thank-you message |
| 409 already registered | Same thank-you message (does not reveal whether the email is already registered) |
| 422 | "Email doesn't look complete" |
| 429 | "Please wait a moment" |
| other / timeout | "Couldn't send, try again" |

The server must re-validate the email, rate-limit by IP and email, check the
CSRF token and record consent according to its privacy policy. Registering
interest is **not** a membership application or subscription.

### GET public stats — `data.endpoint` (e.g. `/api/bg/public-stats.json`)
Called with `?lang=en|fr|ar`. Aggregates only, never member records:
```json
{ "validatedSubscriptions": 0,
  "campaign": { "allocated": 0, "verified": false },
  "launch":   { "date": "2027-03-01T09:00:00+00:00", "approved": false } }
```
- `validatedSubscriptions` = activated **and** validated subscriptions only.
- Campaign allocations display as 0 unless `verified` is `true`.
- `launch` is optional; when present it overrides the config date.
- Any error or invalid payload falls back to the static values in `bg-config.js`.

## Tested
- Widths 320 / 375 / 430 / 768 / 1024 / 1366 / 1920 px, in EN and AR: no horizontal overflow.
  Carousel shows 1 / 1 / 1 / 2 / 2 / 3 / 3 cards.
- Mock backend: the stats GET drives the milestone badges (1 validated → VALIDATED / IN PROGRESS / GOAL),
  and the POST sent the CSRF header. Responses 200, 409, 422, 429 and 500 each showed the right message.
- Page speed has not been measured yet.
