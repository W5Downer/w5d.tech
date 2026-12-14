# BG-CUN-006 — CUN Business Intelligence Dashboard

Responsive Tailwind CSS dashboard + reusable JSON data for the Centre Urbain Nord (Tunis) Businesses.group × W5D database. Snapshot 2026-12-13.

## Run
- **Simplest:** open `index.html` in a browser (works from `file://` via the `data/js/*.js` mirrors).
- **Server:** `python -m http.server 8000`, then go to http://localhost:8000
- Needs internet for the Tailwind CDN and Chart.js CDN.

## Pages
index (landing) · dashboard · businesses · people · website_audit · bg_priority · w5d_opportunities · w5d_exchange · buildings · pipeline · sources · assumptions · research_log · data

Each table page has search, dropdown filters, sortable columns, a column picker, pagination, a record detail drawer, mobile card view, and CSV/JSON export.

## Data (for other projects)
`data/json/*.json` — one file per sheet plus `manifest.json` and `dashboard.json`.
Format: `{dataset,title,source_sheet,snapshot_date,count,columns[{key,label}],records[]}`.
`w5d_exchange.json` also contains `totals` and `scenarios`.
Keys: B### business · P### person · W### website audit · BGP-### prospect · OPP-### opportunity · EXC-### exchange · L## building · S### source.

`data/js/*.js` contain the same data assigned to `window.BGDATA[key]`, so the dashboard runs without a server.

## Integrity
Values marked ESTIMATED / PROPOSED are not agreements. PageSpeed was not measured (API quota exceeded), so no PageSpeed scores are included. This is a partial census, not a complete inventory.
