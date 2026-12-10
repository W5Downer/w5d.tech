# W5D — adjustments, recruitment waves, services and page content

**Status: DRAFT — OWNER APPROVAL REQUIRED.** Prepared 2026-12-03 for the owner of w5d.tech. Everything here is a proposal. Nothing in this file has been built, and no service, page or position has been added, changed or deleted.

**Scope.** This file answers the first half of the round-9 request: everything about **W5D**. Everything about **businesses.group** is in the companion file `docs/businesses-group-website-build-prompt.md`.

**Source checked.** The pasted reply of the outside AI (called "the joined file" below): four recorded decisions, Prompt 1 (taxonomy and service catalogue), Prompt 2 (website audit), File 1 (classification framework v1.1), File 2 (documentation register v1.1), File 3 (platform description v1.1) and "What remains open". Every claim about W5D in it was checked against this repository and the live site. Section 1 gives the results.

**How to read labels.** *Fact* = verified in the repository or on the live site on 2026-12-03. *Proposal* = my recommendation. *Decision* = the owner must choose. *Unverified* = I could not check it.

**Rules kept throughout** (standing rules of the project): no price or amount is typed anywhere (variables only, for example `money.license_hour`); no page promises a job, a salary or a return; 1 developer, 0 certified experts today; 130,000 is a design equation; every new string exists in English, French and Arabic; the owner-portal address never appears in any document.

---

## Contents

1. [What the joined file says, and what is true](#1-what-the-joined-file-says-and-what-is-true)
2. [W5D adjustments and refinements, by priority](#2-w5d-adjustments-and-refinements-by-priority)
3. [Recruitment waves: public pages and the owner "Recruitment waves" manager](#3-recruitment-waves)
4. [Services to add, adjust and retire](#4-services-to-add-adjust-and-retire)
5. [Page content: outlines in English, French and Arabic](#5-page-content-english-french-arabic)
6. [Image prompts for every new page and service](#6-image-prompts)
7. [Order of work, and what to do before the documents mission](#7-order-of-work)
8. [Decisions the owner has to make](#8-decisions-the-owner-has-to-make)
9. [Unverified assumptions](#9-unverified-assumptions)

---

## 1. What the joined file says, and what is true

### 1.1 Summary of the file

| Part | Content | Use for W5D |
|---|---|---|
| Opening | Four owner decisions recorded; **refusal** to remove all registration wording | Section 2, items A1 and A2 |
| Prompt 1 | Add Businesses.group taxonomy to the service catalogue and change the "130 fixed" rule | Section 4 |
| Prompt 2 | Website audit with approved decisions, nine checks (a to i) | Section 2 |
| File 1 | Classification framework v1.1: 15 sectors, 165 categories (verified by script), 15 business types BT-010..028, dimensions A to P, boundary rules, database tables | Companion file; crosswalk in section 4 |
| File 2 | Documentation register: BG-001..064 approved, BG-065..067 proposed, 7 phases | Companion file |
| File 3 | Platform description, 20 feature areas, V1 to V4, information architecture | Companion file |
| End | Open points: BG-065..067, subcategories, languages, dashboard assumption, registration wording | Section 8 |

The four recorded decisions are: (1) W5D's primary Businesses.group category is **C01 Software Development**; secondary C02, J04, J06, J09. (2) W5D is a **disclosed operator-affiliated member**. (3) "Investment / investor" becomes **"contribution / contributor"**. (4) Services are managed from the owner dashboard, so counts must come from one dated source.

### 1.2 Verification of the file's claims about W5D

| # | Claim in the file | Result | Evidence |
|---|---|---|---|
| 1 | The owner dashboard can add, edit, retire and status-label services | **False as assumed.** The dashboard's "Macro Works & Services" screen (menu 7) only manages the country switchboard: active flag, seats, leader. Service **text** is JSON in `data/content/services/` (130 files). There is **no service status** field and no catalogue manager | `config/resources.php` (services_country), `src/controllers/Admin.php`, `data/content/services/*.json` |
| 2 | Counts can be generated from one source | **True for counts, partly.** `Variables::all()` derives `counts.services` from `Content::count('services')`, then `experts_target = services x per_service`, then `reviews_per_week = round(experts_target x quality.sampling_percent)`. But `meta_services` (130) is a typed variable that lint forces to equal the file count, so the rule "130 = 5 x 26" is hard-wired | `config/variables.php`, `src/Variables.php` |
| 3 | The site says "5 macro works, 130 services, 26 each" | **True.** 5 macro works x 26 services, ids 1 to 130 | counted by script, 26 per macro |
| 4 | Registration wording is repeated across pages | **True.** About 32 English leaves in 14 content files mention registration, legal form or entity (the heaviest: status page, imprint, app-register page, join page, for-member page, refunds, terms, statement). The footer carries a "pending" sentence | script count over `data/content` |
| 5 | The footer / imprint use one record | **Partly.** There is one switch (`company.legal_form`: pending, auto_entrepreneur, company) and the Company status checklist (owner only), but no single component renders the record; the sentences are typed in many files | `config/variables.php`, `src/CompanyTasks.php`, `lang/en.php` |
| 6 | Fonts, scripts or images load from an external host such as sspark.genspark.ai | **Not found.** No external host in the live home page or in the repository; fonts and scripts are first-party. Probably a false alarm from the auditing tool. The imprint claim of no third-party request holds until the owner enables analytics (consent-gated) | live home HTML, `grep` in `views`, `htdocs` |
| 7 | A "limits page" carries unrelated promotional text | **No such page exists** on W5D. (The "Declared limits" page belongs to the Businesses.group architecture, not W5D.) The pricing unit question is real (item A9) | `data/content/pages` list |
| 8 | "Be Honester", "Be Creater" are grammar errors | **They are official project names.** The standing rule is to change them only with owner approval (decision D9) | `data/content/projects/be-honester.json`, `be-creater.json` |
| 9 | Investor wording is everywhere | **True.** Audience pages, role `investor`, tables and permissions `investors.*`, route `/investors/` with `/invest` redirecting, nav, footer, status and statement pages, sitemap, social-card map. Counts of the words in content: investor 66 files-lines, invest 101, investment 44, dividend 9 (all in disclaimers) | `config/roles.php`, `config/social.php`, `src/App.php`, `data/content` |
| 10 | Programme clock ends 2026-12-31 | **True.** `dates.deadline` is 2026-12-31. That is **28 days from today**. `src/Pricing.php` clamps the elapsed share, so prices do not break, but the wording after that date is undefined (item A5) | `config/variables.php`, `src/Pricing.php` |
| 11 | PageSpeed issues | **Real.** The uploaded report lists: render-blocking requests (110 ms), cache lifetimes (127 KiB), image delivery (110 KiB, 640x360 images shown at 287x161), unused CSS (39 KiB), minify CSS and JS (3 KiB each), one non-composited animation, one long task, a "tablist" without tab children, a `dl` with non-direct children (the home figures list), and an owner note: "Make website name under logo in the navbar" on mobile | `/home/user/uploaded_files/PageSpeed-Insights-25-11-2026.txt` |
| 12 | BG-046 belongs to the operator-affiliated rule | **Inconsistent inside the file.** The rule says BG-016, 027, 030, 032, 033 and 047 must apply it; BG-046 (roles and permissions) is missing from that list although access control is where preferential treatment would hide. Add it | File 2, "Operator-affiliated member rule" |
| 13 | The file is a complete record of the 95 earlier items | **No.** It states itself that the 95-item inventory is a reconstruction | File 2, section 7 |
| 14 | Refusal to remove all registration wording | **I agree with the refusal in substance.** W5D takes payments in daily parts; a payer who sees no registration information may assume a registered, tax-identified business. See A1 | the site's own imprint rule: an empty field that looks complete is worse than a missing one |

**What this means.** Prompt 1 as written cannot be executed through the dashboard, because the dashboard has no service catalogue manager. Section 4 therefore designs one, and section 3 designs the matching manager for recruitment waves.

---

## 2. W5D adjustments and refinements, by priority

Priority scale: **P0** = do before anything is published or paid; **P1** = next release; **P2** = planned improvement. Each item says what, where, and how it is tested.

### P0

**A1. One legal-record component (registration wording).** *Proposal.*
- Treat registration as **one data record**: status, registry number, tax identifier, date of last review. Store it with the Company status checklist (owner only); numbers are shown only when confirmed, never as placeholders.
- Render it with **one Blade component** `<x-legal-record mode="full|line|footer" />`.
  - `full`: imprint only.
  - `line`: one sentence, on terms, checkout, receipts and refunds (everywhere a payer relies on it).
  - `footer`: trading name and a link to the legal notice.
- **Remove** the repeated registration mentions, explanations and apologies from: home, about, team, macro-work pages, service pages, project pages, FAQ, contribution pages, join, app-register, for-member, for-user, countries-tunisia, status, trust (hub), editorial, privacy, data-rights and ads-policy. Keep every non-registration "awaiting / Be the first" status.
- While registration is pending, the one sentence (to confirm with counsel) is:
  - EN: "W5D TECH's legal registration is pending. No registration or tax number is shown yet."
  - FR: « L'immatriculation de W5D TECH est en cours. Aucun numéro d'immatriculation ni d'identifiant fiscal n'est encore affiché. »
  - AR: «تسجيل W5D TECH القانوني قيد الإنجاز. لا يُعرض بعدُ أي رقم تسجيل أو رقم جبائي.»
- When registration is completed: only the record changes; every page updates; the change is logged with its date.
- **Deviation to note for the owner.** The owner asked earlier to remove all mention. The outside AI declined and kept one statement; I recommend the same, because removal would let a payer infer a registered business. This is **Decision D1**; the owner can still choose otherwise, but not on the payment pages without counsel's written opinion.
- Tests: `php bin/lint.php` new rule 8 (the words "registered", "registration", "legal form", "tax" are allowed only in the legal-record component, the imprint, terms, refunds, checkout and the Company status screen); `tests/trust.php` extended; i18n test for the new keys.

**A2. Rename "investment / investor" to "contribution / contributor".** *Proposal, in two phases.*
- **Phase 1 (public words and URLs, safe).** Labels, buttons, headings, metadata, e-mails, receipts, nav, footer, sitemap, social map. New page `/contribute/` (was `/investors/`), audience page `for-contributor`. Keep `/investors/` and `/invest` as **301** to `/contribute/`. Add `contributor` as a role label shown to people while the stored slug `investor` stays.
- **Phase 2 (internal names, optional).** Role slug, permission names `investors.*`, table names. Needs a migration with an alias layer and a backup; do it only if the owner wants one vocabulary in code. The risk is breaking sessions, ACL and tests, for no public benefit.
- Keep the sentence "a part is not a share, loan, deposit or financial product, and no return is promised".
- Flag to Tunisian counsel: renaming does not change the legal characterisation by itself (open question; I do not assert a legal conclusion).
- Existing planned title "Funding Relations Manager" (POS-043) stays, pending counsel (RD7).
- Lint rule 9: the words investor, invest, investment are refused in public content except in the redirect map and in negated disclaimers listed in an allow-list file.

**A3. Counts from one dated catalogue.** Section 4.4 (derived counts, "core" and "extension" services, dated).

**A4. Capacity honesty on Partners.** The Partners page must stop saying any of the 130 services can be commissioned. Show only services whose lifecycle status permits commissioning (section 4.2). Today: 1 developer, 0 certified experts, so almost every service is "Planned" or "Available on request (not yet available)".

**A5. Programme clock after 2026-12-31.** *Fact:* the deadline is 28 days away. *Proposal:* add `dates.state` (running | ended | extended) to the programme clock; the owner chooses.
- If extended: the owner sets new `dates.start` and `dates.deadline`; nothing else changes.
- If ended, the pricing page and checkout show (EN) "The first programme ended on {{ dates.deadline_pretty }}. Prices below follow the published function from that date. The owner will publish the next programme dates here." (FR and AR in section 5.8).
- No hard-coded year anywhere; `offer_year` stays a variable. A lint rule already blocks typed years in prose.

### P1

**A6. Pricing unit.** Define the unit in one sentence near the first price on `/pricing/`: "one hour of work" and what a part is, using variables (`money.license_hour`). Do not retype the figure.

**A7. Partners page rewrite.** Per-service status chips, a short "how to commission" path only for services marked Available on request, and a Businesses.group paragraph (companion file, page P4).

**A8. Home information architecture.** Reduce audience overload: three entry tiles (Learn and get certified; Contribute to a path; Commission work) and one `btn-peak` per section; move the "Sign in with Google and image policy" block to the privacy page. Keep the five macro works and the figures strip.

**A9. Accessibility and performance** (from the uploaded PageSpeed report; WCAG 2.2 AA).
- Home figures list: make `<dl>` contain only `dt/dd` pairs (wrap pairs in `div` if needed).
- Tabs: `role="tablist"` must contain `role="tab"` children, or remove the role.
- Images: use the 320-wide variant with a correct `sizes` attribute where the card is displayed at about 287 px.
- Render-blocking: inline critical CSS or preload the bundle; defer non-critical CSS.
- Cache lifetime: long `Cache-Control` for versioned assets (`immutable`), with the build hash already in file names.
- Unused CSS (39 KiB): split the page-type bundles (the build already makes `bundle` and `bundle-ar`).
- Animation: animate `transform` and `opacity` only. Long task: find the script by profile; unverified.
- Mobile navbar (owner note): show the site name **under** the logo.
- Re-run `tests/mobile.py`, `tests/nav.py`, `tests/ui.py` after the change.

**A10. Payment mechanics consistency.** Check escrow wording, pre-paid parts, refunds and closed channels across terms, refunds, checkout and subscription pages. *Fact:* the platform has no order refund workflow (stated in the recruitment plan). Do not promise one. Counsel decides which identification details must appear at checkout and on the legal notice (open question).

**A11. Service page honesty strip.** Every service page gets a status badge, date and evidence line from the catalogue (section 4.2). "At full, resourced capacity" sentences stay but are preceded by the status.

**A12. Recruitment pages and manager.** Section 3.

### P2

**A13. Project-name grammar.** Only after decision D9. Options: keep (official terms), or add a short note "names are deliberate" in the project hub, or change with owner approval. Do not change silently.

**A14. Structured data and SEO.** Add `Organization`, `BreadcrumbList` and, for open positions only, `JobPosting`-like data **only if** pay terms are published (they are not, so skip `JobPosting`). Sitemap: add waves and positions pages (open ones indexable, others `noindex`).

**A15. Security headers and cookies.** Already strict CSP and consent-gated tracking; re-verify after A9 inline-CSS choice (a nonce or hash is needed for any inline style).

**A16. Businesses.group alignment.** Companion file, Part A (pages P1 to P6).

### Not to do

- Do not remove all registration mentions.
- Do not delete services (section 4.5).
- Do not introduce an internal currency; do not change the price function or "parts".
- Do not change "Be Creater" and similar official terms without approval.

---

## 3. Recruitment waves

**Fact.** The plan `docs/recruitment-certification-master-plan.md` defines five waves (RW1 to RW5), 50 numbered positions (POS-001 to POS-050), gates and 15 owner decisions (RD1 to RD15). **No waves table, positions table or manager screen exists.** The public site has only `/careers/` and `/careers/managers/` (the expert team manager application). So today the waves exist only as a document.

**Proposal.** Turn the plan into data: one owner screen **"Recruitment waves"** and a small set of public pages that read from it. The pages may say "we are recruiting for X" only when X is *Open*.

### 3.1 The waves (from the plan; counts are read from the tables, never typed)

| Wave | Objective (one line) | Positions | Entry gate | Exit gate |
|---|---|---|---|---|
| **RW1** Founding and platform team | The core team that builds learning units and question banks and runs certification | POS-001..012 (start with 4 roles: POS-006, 007, 008, 005) | Owner approves the plan; Company status checklist understood; employment model decided (RD3) | Common Foundation units Approved; unit-check and final-exam rules work in a sandbox; private question bank exists; owner can run a graded round |
| **RW2** Five-domain leadership | One accountable lead per macro work | POS-013..017 | RW1 exit met; layer and service lists confirmed | Per macro work: requirements note per pilot service and an Approved path outline |
| **RW3** Service portfolio, certification, authors | Prepare pilot services; make certification trustworthy before recruiting experts | POS-018..027, 048, 049 | RW2 exit met; one pilot service per macro work with a director | Per pilot service: Approved specification unit, reviewed private question bank (level L1), Approved practical task, named independent reviewer |
| **RW4** First certified expert teams (RW4a = `waves.w0`, RW4b) | First working teams that deliver supervised work | POS-028..037 (seats), POS-050 | RW3 exit met; weekly-report approval and independence rule built; first certified professional exists | Pilot month reviewed; reports signed; sampling run |
| **RW5** Commercial and institutional expansion | A repeatable path from client request to acceptance | POS-038..047 | RW4b exit met; legal form decided; lawyer and accountant have reviewed | One request-to-acceptance path; first verified revenue entered by the owner |

### 3.2 Statuses (fixed lists, nothing else)

- **Wave status:** Planned, Gate pending, Open, Exit review, Complete, Paused.
- **Position status:** Proposed (default), Open, Filled, Held by owner, Combined, Outsourced, Closed. (Exactly the plan's list.)
- **Gate item status:** Not met, Evidence attached, Met (owner confirms), Waived (owner writes the reason; shown publicly as "waived").

### 3.3 Public pages (all en/fr/ar, all built from the existing section types)

| # | URL | Content | Indexed |
|---|---|---|---|
| R1 | `/careers/` (existing, edited) | Hub: how W5D recruits, link to waves, link to the managers page, "we do not promise a post", process steps | yes |
| R2 | `/careers/waves/` | Timeline of RW1 to RW5 with status chip and dated gate state; counts of positions by status, computed | yes |
| R3 | `/careers/waves/{rw1..rw5}/` | One page per wave: objective, entry gate checklist, exit gate checklist, position list with status chips | yes |
| R4 | `/careers/positions/{POS-id}/` | One page per position: title, purpose, family, learning path, status, what the position does not offer ("Employment terms: not provided by owner" until decided). *Open* positions show the apply button; others show "Not open" | only Open and Filled |
| R5 | `/careers/apply/{POS-id}/` | Application form (CSRF, rate limit, consent, data-rights notice). Exists only for Open positions; any other id answers 404 | no |
| R6 | `/careers/managers/` (existing) | Stays: it is the application for RW4 team managers; link it to POS-028..037 | yes |
| R7 | `/careers/status/` | One dated table: every position and its status (the "evidence rule" applied to recruitment) | yes |

Do not create 50 hand-written pages. R4 is **one template** rendering a database row; seeds supply the text.

### 3.4 Owner screen "Recruitment waves" (menu n = 55, slug `recruitment-waves`, perm `waves`)

`config/roles.php` entry (next free number is 55):
`['n' => 55, 'slug' => 'recruitment-waves', 'icon' => 'layers', 'perm' => 'waves', 'label' => ['en' => 'Recruitment waves', 'fr' => 'Vagues de recrutement', 'ar' => 'موجات التوظيف']]`

**Tabs of the screen**

1. **Overview.** The five waves as cards: status, gate state (for example "3 of 5 entry items met"), count of positions by status, last change date.
2. **Waves.** Edit title, objective, description, order, wave status; public text in en/fr/ar.
3. **Gates.** Per wave: list of entry and exit items, each with status, evidence reference (a link to an official document alias, a test result or a platform figure), date, who confirmed. Some items are **computed** (read-only, with a "refresh" action): for example "Company status checklist: legal registration confirmed" reads `CompanyTasks`; "Common Foundation units Approved" reads the documents system (count of documents in status published in the learning group); "First certified professional exists" reads the certificate table.
4. **Positions.** Table POS-001 to POS-050 with filters (wave, family, status). Edit: title, purpose, family, learning path, portal role, seats, employment terms (a fixed list: Not provided by owner, Employee, Independent professional, Volunteer, Contractor), status, public text.
5. **Applications.** Applications per position (name, e-mail, status New / Screened / Interview / Offered / Declined / Withdrawn), notes (owner and admin only), export, delete on request (data right). Links to the existing `applicants` and `manager_applications` screens for experts and managers.
6. **History.** Append-only change log (who, when, what, old value, new value).

**Rules enforced in code (not by habit)**

| Rule | How |
|---|---|
| A position cannot become *Open* unless its wave is *Open* | server check; error shown |
| A wave cannot become *Open* unless all entry items are Met or Waived | server check |
| A position that involves pay cannot become *Open* unless the Company status checklist shows registration, tax identifier, bank account, accountant and lawyer **confirmed** | reads `CompanyTasks`; blocks and says which task is missing |
| Employment terms must be set (even to "Not provided by owner") before Open | required field |
| No amount, salary, fee or income field exists in the screen or the public pages | there is nothing to type; lint also refuses such words in waves content |
| Only the owner can set Open, Filled, Held by owner, Waived and Met; admins can draft text and attach evidence | permissions `waves.update` (owner), `waves.draft` (admin) |
| Every change is logged and visible in History | append-only table |
| The public status table (R7) and wave pages read the same rows | one source |

**Data model (migration 013, SQLite first; the project's DB layer already supports mysql and pgsql)**

| Table | Main columns |
|---|---|
| `recruitment_waves` | id, code (RW1..), title_en/fr/ar, objective_en/fr/ar, sort, status, status_date, updated_by |
| `wave_gates` | id, wave_id, kind (entry/exit), text_en/fr/ar, source (manual/computed), compute_key, status, evidence_ref, confirmed_by, confirmed_at |
| `recruitment_positions` | id, code (POS-001..), wave_id, step (for example RW4a), title_en/fr/ar, purpose_en/fr/ar, family, learning_path, portal_role, seats, terms, status, status_date, involves_pay (0/1), public_text_en/fr/ar |
| `position_applications` | id, position_id, name, email, message, consent_at, status, notes, created_at, deleted_at |
| `wave_events` | id, entity, entity_id, field, old, new, by, at |

**Seed files.** `data/waves/waves.json` and `data/waves/positions.json` (public seed text for POS-001..050, en/fr/ar, produced from the master plan); `bin/sync-waves.php` loads them idempotently, as `bin/sync-content.php` does. Owner edits live in the database and are never overwritten by a re-sync (the seed only fills missing rows).

**Other pieces**
- New Blade block types: `wave-timeline`, `position-list`, `gate-checklist`, `position-detail`; each reads the tables through one class `src/Waves.php`.
- `config/help.php`: a help entry for the screen (the help test enforces coverage in en/fr/ar).
- Variables: `waves.w0/w1/w2` stay as the expert-seat cohorts; RW4a is *linked* to `waves.w0` (shown, not retyped).
- Lint rule 10: public content may contain the words "recruiting" or "open position" only through the position-list widget; the sentence "we do not promise a post" must appear on R1, R3, R4.
- Tests: `tests/waves.py` (statuses, gate blocks, pay block, permissions, CSRF, 404 for non-open apply, public pages indexability, History log, tri-lingual completeness).
- Sitemap: add R2, R3, R7, and R4 for Open and Filled positions.
- Social map: `og-careers-waves` for R2, R3, R7.

**Conflict to settle first (RD1).** The live Careers page says managers are recruited first, while the plan opens RW1 to RW3 earlier. Both are true only if RW1 to RW3 are filled by appointment, contract or volunteers and public recruitment stays for managers. Until the owner decides, set RW1 to RW3 positions to *Held by owner*, *Outsourced* or *Proposed*, and keep the Careers wording.

---

## 4. Services to add, adjust and retire

### 4.1 Facts

- 130 services, 26 per macro work, ids 1 to 130, one JSON file each. There is no status, evidence reference or review date on a service.
- The joined file's Prompt 1 asks to extend the catalogue so that "every category with no suitable service" gets a new service. **I recommend against doing this as written.** The Businesses.group categories describe the businesses of its **members** (farms, banks, hospitals, hotels). W5D is a software and learning organisation with one developer; creating a service for each of 165 categories would invent capacity that does not exist, against the site's own evidence rule.
- My crosswalk (file `docs/businesses-group/services-crosswalk-draft.csv`) maps each of the 130 services to one primary and up to two secondary categories. It touches **80 of the 165 categories**. The other 85 are mostly outside W5D's business (primary production, manufacturing, finance, hospitals, transport, hospitality, personal services). Those are for *members*, not W5D services.
- **16 services are flagged regulated** (a licensed provider is required in Tunisia and, I assume, elsewhere; *unverified, counsel must confirm*): #27, 53, 54, 65, 70, 77, 78, 80, 86, 87, 89, 91, 96, 97, 104, 126 (housing delivery, clinical research and public health, chemical safety, forensic support, clinical trial data, environmental impact assessment, legal drafting, rule of law, tax administration, social protection, public finance, security governance, health governance, treaty cooperation, medical devices). The crosswalk marks them "referral or coordination only" as a conservative default. The owner and counsel decide.

### 4.2 Lifecycle and status (one per service, with a date and evidence)

| Status | Meaning | May a page offer it? |
|---|---|---|
| **Draft** | Proposed, not approved. Visible only in the owner screen | no |
| **Planned** | Approved as part of the catalogue, no delivery capacity yet | page visible, labelled "Planned"; cannot be commissioned |
| **Available on request** | Certified experts exist and the owner enables requests | yes, on request only |
| **Delivered with evidence** | At least one accepted delivery with an evidence reference | yes |
| **Paused** | Temporarily not offered | page visible, labelled |
| **Retired** | Not offered; page stays with a notice and links to the nearest service | page visible, labelled |

Two **attributes** (not statuses): `delivery_mode` = delivered by W5D / referral or coordination only / regulated, licensed provider required; and `tier` = core / extension.

**Default for all 130 today: Planned.** *Fact:* there are 0 certified experts and 1 developer, so I cannot cite evidence of delivery for any service. If the owner has accepted deliveries (for example software work for #105), attach the evidence reference and set that service to *Delivered with evidence*; otherwise leave Planned. "Available on request" needs certified experts first.

### 4.3 Owner screen "Service catalogue" (menu n = 56, slug `service-catalogue`, perm `catalogue`)

- Table of all services: id, title, macro, tier, status, status date, delivery mode, Businesses.group category, evidence, last updated. Filters by macro, status, tier.
- **Edit a service:** status, evidence reference (document alias, test, contract id), review date, delivery mode, categories (primary, secondary), regulated flag and note. Text of the service stays in the content JSON (a later step can move text into the screen; not needed now).
- **Add a service:** creates a *Draft* with required fields: macro work, title (en/fr/ar), deliverable unit, declared boundary, acceptance rubric, evidence format, regulated flag, category. Id is assigned only on approval (131 and following; ids never reused).
- **Retire a service:** sets *Retired*; never deletes the file.
- **Change control:** the owner approves; admins may draft. Every change goes to the append-only log. The public pages show "Last updated {date}" from the log. A regulated-flag service cannot become *Available on request* unless `legal_review` is recorded.
- **Tables (migration 014):** `service_catalogue` (service_id, tier, status, status_date, delivery_mode, evidence_ref, review_date, regulated, regulated_note, updated_by), `service_categories` (service_id, category_id, is_primary, status), `service_events` (log). Seeds from the crosswalk CSV.
- **Schema of the exchange files** (as the joined file asked): CSV and JSON with `service_id, category_id, subcategory_id, status, evidence_ref, review_date`. The CSV in `docs/businesses-group/` already has these columns plus title, macro, flag and mapping status (`proposed`: the owner must confirm each mapping).

### 4.4 Counts derived from one dated catalogue

*Fact:* `meta_services` is typed (130) and lint forces it to equal the file count; `experts_target`, `leaders_target`, `managers_target` and `reviews_per_week` derive from it.

*Proposal:*
- Remove the typed `meta_services`; `counts.services_core` = services with tier core and status not Draft or Retired; `counts.services_extension` likewise; `counts.services_total` = both. Keep `services_per_macro` as a computed figure per macro.
- The design equation becomes a formula computed from the catalogue: **core services x experts per service** (variable `experts.per_service`), always labelled "design ceiling, not a headcount". Extension services are shown beside it, not inside it, until the owner approves them into core (**Decision D4**).
- Every count shows its date: "as of {{ catalogue.updated }}".
- `reviews_per_week` keeps its definition (ceiling x sampling percent, locked at the current value) and updates automatically.
- Replace the fixed sentence "5 macro works and 130 services, 26 per macro" with **Option A (recommended):** "5 macro works. {{ counts.services_core }} core services ({{ counts.per_macro }} per macro work) and {{ counts.services_extension }} extension services." The "26 each" claim is kept as the core design and not asserted for extensions. **Option B:** retire "26 each" entirely and say only the totals. A is more honest and keeps the structure readers know.
- Pages affected (about 20): home, how-it-works, about, team, statement, status, ontology, macro-works hub and five macro pages, services hub, partners, certification, pricing, join, FAQ, and the `/api/services.json` meta fields. Lint: a rule that refuses the literal numbers 130, 26 and 130,000 in prose (partly existing).

### 4.5 What to add, adjust and retire

**Delete: nothing.** Deleting would break links, certificates, the question banks (`data/qcm/{service}.json`) and the sitemap. The only permitted end state is *Retired*.

**Retire now: none.** I found no service that duplicates another one exactly; I list overlaps for the owner's review:

| Pair | Overlap | Suggested handling |
|---|---|---|
| #105 Software Engineering Teams and #112 Platform Engineering | both software delivery | keep both; sharpen boundaries in the text |
| #31 Construction Tech & Modular and #118 Construction Technology Deployment | same domain in two macro works | keep; add "see also" links |
| #124 Energy Efficiency Audits and #36 Energy-Efficient Retrofits | audit versus works | keep |
| #35 Water & Sanitation Infrastructure and #120 Water Treatment Technology | infrastructure versus treatment technology | keep |
| #81 Anti-Corruption & Integrity and #82 Public Procurement Reform | partial | keep |

**Adjust (all 130):** add the status strip (status, date, delivery mode, evidence line) from the catalogue to every service page; set the 16 regulated services to "referral or coordination only" pending counsel; add Businesses.group category chips from the crosswalk once the owner confirms the mappings. No change to the deliverable, boundary or KPI text.

**Add (extension services, all Draft, ids assigned only on approval):** only where W5D has a real, evidence-capable competence or a stated mission. Ten proposals:

| Draft | Proposed macro | Title | Deliverable unit (per weekly package) | Boundary | BG category | Why |
|---|---|---|---|---|---|---|
| X01 | Technology | Web Platform Delivery | accepted web releases | production release needs staging, tests and a rollback plan | C02 (primary of W5D's own site) | W5D's own platform is the evidence |
| X02 | Technology | Mobile Application Delivery | accepted app builds | store release needs signed build and privacy review | C03 | secondary of #105 today |
| X03 | Technology | Educational Technology Product Design | learning-product specifications and prototypes | no claim of learning outcome without assessment data | J06 | W5D's learning platform |
| X04 | Governance | Assessment and Certification Design | item banks, rubrics, validity reports | an assessment is not a licence | J09 | W5D certification system |
| X05 | Technology | Digital Presence and Search Visibility | audited site and structured-data packages | no ranking guarantee | C14 | uncovered, mapped to page-speed and SEO work |
| X06 | Technology | E-commerce Technology Integration | shop configurations and payment-integration reports | **technical integration only; W5D does not hold, move or settle funds** | C15 | gateways already integrated |
| X07 | Cultures | Visual Identity and Design Systems | design-system packages | brand usage rules stay with the owner of the brand | K08 | `docs/design.md` exists |
| X08 | Cultures | Game-Based and Interactive Learning | prototypes and playtest reports | no claim of effect without a study | K10, J06 | links to learning paths |
| X09 | Governance | Customer Support Operations Design | support playbooks and service-level definitions | no staffing of contact centres | D13 | W5D's own support standards |
| X10 | Technology | Learning Content and Educational Publishing | structured learning units and WebBooks | copyright cleared before publication | J10 | overlaps #9 and #17; may be merged into #9 instead |

Each draft needs the full set of fields listed in 4.3 and a pilot rubric before approval. They are proposals only; the owner may approve fewer or none (**Decision D5**).

**Do not claim (referral, partnership or exclusion only):** primary production (A01 to A04, A10), manufacturing (B01 to B10), banking, insurance, brokerage, leasing, microfinance and payments as a service (E01 to E04, E06, E08 to E10, E02 as a service), hospitals, clinics, dental, nursing, rehabilitation, mental health and medical laboratories (I01 to I04, I06, I09 to I11), transport operations (G01 to G04, G07 to G09, G11), hotels and restaurants (L01, L04, L05), personal and household services (N01 to N08), legal representation (D09), accountancy and tax advice as licensed work (D07, D08), private security (M04), telecom operators (C17). These stay available to *members* on Businesses.group, where they belong.

**Subcategories.** The joined file's Part 1 asks for 3 to 8 subcategories for each of 165 categories (about 800 entries). That is a taxonomy task for Businesses.group, not W5D. The classification framework already contains a seed for the six categories W5D uses. Complete the rest with an outside AI under the companion file's prompt standard, not by guessing here.

---

## 5. Page content: English, French, Arabic

Conventions: every page is a JSON file or a database-driven template built from the existing block types (`hero`, `steps`, `table`, `cards`, `prose`, `faq`, `notice`, `timeline`, `cta`, plus the four new waves blocks). Each section carries one reading tier (e, i, x) and one focus level; **one `btn-peak` per section**. Variables are written `{{ path }}`; nothing is typed that a variable can supply. Strings below are the **page content outline**: titles, leads and key sentences in the three languages. Long body text follows the same pattern and is produced when the page is built.

### 5.1 R1 `/careers/` (edit the existing page)

| Section | EN | FR | AR |
|---|---|---|---|
| Hero title | Careers at W5D. **Open only when the evidence is there.** | Carrières chez W5D. **Ouvert seulement quand les preuves sont là.** | الوظائف في W5D. **لا تُفتح إلا حين تتوافر الأدلة.** |
| Lead | We recruit in waves. A position opens only after the wave before it passed its gate. We do not promise a post. | Nous recrutons par vagues. Un poste ne s'ouvre qu'après le passage de la porte de la vague précédente. Nous ne promettons aucun poste. | نستقطب على موجات. لا يُفتح منصب إلا بعد أن تجتاز الموجة السابقة بوابتها. لا نعد بأي منصب. |
| Steps | 1 Read the waves. 2 Find a position that is Open. 3 Apply. 4 We reply with a status. | 1 Lisez les vagues. 2 Trouvez un poste Ouvert. 3 Postulez. 4 Nous répondons avec un statut. | ١ اقرأ الموجات. ٢ اختر منصبًا مفتوحًا. ٣ قدّم طلبك. ٤ نرد عليك بحالة طلبك. |
| Notice | Employment terms are not provided by the owner until decided. No page here states a salary, a fee or an income. | Les conditions d'emploi ne sont pas fournies par le propriétaire tant qu'elles ne sont pas décidées. Aucune page n'indique de salaire, de rémunération ni de revenu. | شروط التوظيف غير مُقدَّمة من المالك إلى أن تُحسم. لا تذكر أي صفحة هنا راتبًا ولا أجرًا ولا دخلًا. |
| CTAs | See the waves (peak) · Team managers | Voir les vagues · Responsables d'équipe | شاهد الموجات · مديرو الفرق |

### 5.2 R2 `/careers/waves/`

- **Hero:** "Five waves. One gate each." / « Cinq vagues. Une porte chacune. » / «خمس موجات. لكل موجة بوابة.»
- **Lead:** "Each wave is a group of positions. It opens when its entry gate is met and closes when its exit gate is met. Today the state of each wave is shown below with its date." / « Chaque vague est un groupe de postes. Elle s'ouvre quand sa porte d'entrée est franchie et se termine quand sa porte de sortie l'est. L'état de chaque vague est indiqué ci-dessous avec sa date. » / «كل موجة مجموعة مناصب. تُفتح حين تتحقق بوابة دخولها وتنتهي حين تتحقق بوابة خروجها. تظهر حالة كل موجة أدناه مع تاريخها.»
- **Block `wave-timeline`:** five rows (code, title, status chip, gate count "x of y met", positions by status, "as of {date}"). All figures computed.
- **Notice:** "Dates are not promised. A wave opens when its gate is met." / « Aucune date n'est promise. Une vague s'ouvre quand sa porte est franchie. » / «لا نَعِد بمواعيد. تُفتح الموجة حين تتحقق بوابتها.»
- **FAQ (3):** Why waves? Who decides? What does "Held by owner" mean? (answers: the order follows the dependency "certification needs question authors, authors need subject experts"; the owner decides and records evidence; the owner holds the role personally at present).

### 5.3 R3 `/careers/waves/{code}/` (one template, five rows)

Sections: hero (wave title and objective), `gate-checklist` (entry), `position-list` (status chips, link to R4), `gate-checklist` (exit), notice "we do not promise a post", cta (back to waves; apply only if an Open position exists, otherwise "Follow the status").

Wave titles and objectives (seed; en/fr/ar):

| Code | EN title | FR title | AR title |
|---|---|---|---|
| RW1 | Founding and platform team | Équipe fondatrice et plateforme | الفريق المؤسس والمنصة |
| RW2 | Five-domain leadership | Direction des cinq domaines | قيادة المجالات الخمسة |
| RW3 | Service portfolio, certification and question authors | Portefeuille de services, certification et auteurs de questions | محفظة الخدمات والاعتماد وكتّاب الأسئلة |
| RW4 | First certified expert teams | Premières équipes d'experts certifiés | أول فرق الخبراء المعتمدين |
| RW5 | Commercial and institutional expansion | Expansion commerciale et institutionnelle | التوسع التجاري والمؤسسي |

Objective sentences are taken verbatim from the master plan sections 10 to 14 (already vetted for tone), translated into fr and ar when seeded.

### 5.4 R4 `/careers/positions/{POS-id}/`

Fixed layout so 50 pages stay consistent:

| Block | EN | FR | AR |
|---|---|---|---|
| Hero | {{ title }}, position {{ code }} | {{ title }}, poste {{ code }} | {{ title }}، المنصب {{ code }} |
| Status line | Status: {{ status }} since {{ date }} | Statut : {{ statut }} depuis le {{ date }} | الحالة: {{ status }} منذ {{ date }} |
| Purpose | one line from the plan | une ligne du plan | سطر واحد من الخطة |
| What you learn | the learning path name and a link to the certification page | le parcours d'apprentissage | مسار التعلم |
| Terms | Employment terms: {{ terms }} | Conditions d'emploi : {{ terms }} | شروط التوظيف: {{ terms }} |
| Not open notice | This position is not open. Do not send a speculative application; follow the status page. | Ce poste n'est pas ouvert. N'envoyez pas de candidature spontanée ; suivez la page des statuts. | هذا المنصب غير مفتوح. لا ترسل طلبًا استباقيًا؛ تابع صفحة الحالات. |
| CTA (Open only) | Apply for this position | Postuler à ce poste | قدّم طلبًا لهذا المنصب |

Positions that are *Held by owner* say "Held by the owner for now"; *Outsourced* says "Done by an outside provider for now". Never "vacant", "hiring now" or "urgent".

### 5.5 R5 apply form and R7 status

- **R5 fields:** name, e-mail, message (limited), consent checkbox with data-rights link; rate limit; CSRF; reply text "Thank you. Your application is recorded as New. We will write to you with a status. This is not an offer." / « Merci. Votre candidature est enregistrée avec le statut Nouveau. Nous vous écrirons avec un statut. Ce n'est pas une offre. » / «شكرًا. سُجّل طلبك بحالة جديد. سنراسلك بحالة الطلب. هذه ليست عرضًا.»
- **R7 hero:** "Every position, one dated table." / « Chaque poste, un seul tableau daté. » / «كل منصب في جدول واحد مؤرَّخ.» Columns: code, title, wave, status, date.

### 5.6 Service status strip (on all service pages, from the catalogue)

| Part | EN | FR | AR |
|---|---|---|---|
| Label | Service status | Statut du service | حالة الخدمة |
| Planned | Planned. Cannot be commissioned yet. As of {{ date }}. | Prévu. Ne peut pas encore être commandé. Au {{ date }}. | مخطَّطة. لا يمكن طلبها بعد. حتى {{ date }}. |
| Available on request | Available on request through certified experts. As of {{ date }}. | Disponible sur demande par des experts certifiés. Au {{ date }}. | متاحة عند الطلب عبر خبراء معتمدين. حتى {{ date }}. |
| Delivered with evidence | Delivered. Evidence: {{ ref }}. As of {{ date }}. | Livré. Preuve : {{ ref }}. Au {{ date }}. | أُنجزت. الدليل: {{ ref }}. حتى {{ date }}. |
| Paused / Retired | Paused / Retired. See {{ nearest }}. | En pause / Retiré. Voir {{ nearest }}. | متوقفة / مسحوبة. انظر {{ nearest }}. |
| Referral | Referral or coordination only. | Orientation ou coordination seulement. | إحالة أو تنسيق فقط. |
| Regulated | Regulated work. A licensed provider is required; W5D does not deliver it. | Activité réglementée. Un prestataire agréé est requis ; W5D ne la réalise pas. | نشاط منظَّم. يلزم مزوّد مرخَّص؛ W5D لا تنفّذه. |

### 5.7 Contribute page (renamed from `/investors/`)

- **Hero:** "Contribute to a path. **Not a share, not a loan.**" / « Contribuez à un parcours. **Ni une part, ni un prêt.** » / «ساهم في مسار. **ليس حصة ولا قرضًا.**»
- **Key sentence kept:** A part gives access to a path. It is not a share, loan, deposit or financial product, and no return is promised.
- **Terms:** contribution, contributor, contribute everywhere; the role label "contributor" replaces "investor"; button "Contribute a part" replaces "Take a part" only if the owner agrees (the home og text is "Take a part. Fund a path."; **Decision D8**).
- **Redirects:** `/investors/` and `/invest` answer 301 to `/contribute/`.

### 5.8 Programme clock wording after the deadline (pricing, checkout, home strip)

| State | EN | FR | AR |
|---|---|---|---|
| Running | The programme runs until {{ dates.deadline_pretty }}. | Le programme dure jusqu'au {{ dates.deadline_pretty }}. | يستمر البرنامج حتى {{ dates.deadline_pretty }}. |
| Ended | The first programme ended on {{ dates.deadline_pretty }}. Prices follow the published function from that date. The next programme dates will be published here. | Le premier programme s'est terminé le {{ dates.deadline_pretty }}. Les prix suivent la fonction publiée à partir de cette date. Les dates du prochain programme seront publiées ici. | انتهى البرنامج الأول في {{ dates.deadline_pretty }}. تتبع الأسعار الدالة المنشورة منذ ذلك التاريخ. ستُنشر هنا مواعيد البرنامج التالي. |
| Extended | The programme was extended to {{ dates.deadline_pretty }}. | Le programme a été prolongé jusqu'au {{ dates.deadline_pretty }}. | مُدِّد البرنامج حتى {{ dates.deadline_pretty }}. |

(Variable `dates.deadline_pretty` is a new derived field, formatted per language, Arabic digits per the existing bidi rules.)

### 5.9 Extension service pages (X01 to X10, Draft)

A draft has **no public page**. After approval it uses the same service template with: title (en/fr/ar), short, abstract, deliverable table, evidence, KPI, boundary, status strip (starts as Planned), and Businesses.group category chips. Title translations are produced when the owner approves a draft; the working titles are in section 4.5.

### 5.10 Partners page (edit)

- **Hero:** "Commission work **when it is available.**" / « Commandez du travail **quand il est disponible.** » / «اطلب العمل **حين يكون متاحًا.**»
- **Body:** three blocks: (1) status table of services that may be commissioned (empty today, with the sentence "No service is available on request yet. As of {{ date }}."), (2) how a request becomes a contract, milestones and acceptance (existing engagement flow), (3) a Businesses.group paragraph (companion file P4).
- **Removed:** "any of the 130 services".

---

## 6. Image prompts
Prompts follow the repository format of `docs/image-prompts.md`: give each prompt to the image generator **together with the W5D logo image**, never add words, and save under the shown name. Card pictures are 640x360 WebP (briefed at 16:9, 1280x720) uploaded in the owner portal Image library, which replaces `img-NNNN` by file name; social pictures are 1200x630 JPEG copied to `htdocs/assets/_base/images/social/`. The ids start at **img-0369** because the last used card is img-0368; **the build step must register the new ids** (`tools/gen/image_prompts.py` and `tools/gen/card_images.py`) before upload, otherwise the Image library has nothing to replace. After the Image library accepts them, regenerate `docs/image-prompts.md`.

The one important wording change: the existing social prompts say "investing in a path". Under decision A2, every regenerated prompt says "a path, not a job, no promised returns" (as the social prompts below already do).

### 6.1 Cards for the new waves and pages

#### img-0369 — Careers hub (R1)

- File: `htdocs/assets/_base/images/cards/img-0369.webp` (640x360, plus a 320x180 variant made for you)
- Key: `careers-hub`

```text
Illustration for the card "Careers hub (R1)": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Recruitment in waves: five stepping platforms rising like stairs, each with a small closed gate; the first gate is slightly ajar; a clear path continues upward. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0370 — Waves timeline (R2)

- File: `htdocs/assets/_base/images/cards/img-0370.webp` (640x360, plus a 320x180 variant made for you)
- Key: `waves-timeline`

```text
Illustration for the card "Waves timeline (R2)": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A horizontal timeline made of five glowing rings of increasing size, linked by a thin line; the first ring is lit, the others are dim; small gate arches between rings. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0371 — Wave RW1: Founding and platform team (R3)

- File: `htdocs/assets/_base/images/cards/img-0371.webp` (640x360, plus a 320x180 variant made for you)
- Key: `rw1`

```text
Illustration for the card "Wave RW1: Founding and platform team (R3)": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A workshop table seen from above where four abstract tools (a code window, a learning card, a question card, a gear) are being assembled into one foundation block. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0372 — Wave RW2: Five-domain leadership (R3)

- File: `htdocs/assets/_base/images/cards/img-0372.webp` (640x360, plus a 320x180 variant made for you)
- Key: `rw2`

```text
Illustration for the card "Wave RW2: Five-domain leadership (R3)": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Five towers in violet, indigo, cyan, pink and teal standing in a circle around a small central lantern, each tower topped with a compass. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0373 — Wave RW3: Service portfolio, certification and question authors (R3)

- File: `htdocs/assets/_base/images/cards/img-0373.webp` (640x360, plus a 320x180 variant made for you)
- Key: `rw3`

```text
Illustration for the card "Wave RW3: Service portfolio, certification and question authors (R3)": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A bookshelf of five coloured binders with an exam sheet, a magnifying glass and a ribbon seal being checked by two abstract hands. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0374 — Wave RW4: First certified expert teams (R3)

- File: `htdocs/assets/_base/images/cards/img-0374.webp` (640x360, plus a 320x180 variant made for you)
- Key: `rw4`

```text
Illustration for the card "Wave RW4: First certified expert teams (R3)": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Two small teams of abstract figures with neutral faces forming rings around a manager lantern; a gentle sunrise disc behind; no faces recognisable. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0375 — Wave RW5: Commercial and institutional expansion (R3)

- File: `htdocs/assets/_base/images/cards/img-0375.webp` (640x360, plus a 320x180 variant made for you)
- Key: `rw5`

```text
Illustration for the card "Wave RW5: Commercial and institutional expansion (R3)": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A bridge made of five segments connecting a small workshop island to a wider archipelago of institutions (buildings, a university arch, a town hall). Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0376 — Position page template (R4)

- File: `htdocs/assets/_base/images/cards/img-0376.webp` (640x360, plus a 320x180 variant made for you)
- Key: `position`

```text
Illustration for the card "Position page template (R4)": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A single door in a wall with a nameplate-shaped panel beside it and a path leading to it; the door is closed with a lamp above it; calm neutral light. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0377 — Application form (R5)

- File: `htdocs/assets/_base/images/cards/img-0377.webp` (640x360, plus a 320x180 variant made for you)
- Key: `apply`

```text
Illustration for the card "Application form (R5)": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: An open notebook with a pen and an envelope being placed into a slot in a wall; a small checkmark badge floating above; no readable writing. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0378 — Dated status table (R7)

- File: `htdocs/assets/_base/images/cards/img-0378.webp` (640x360, plus a 320x180 variant made for you)
- Key: `status-table`

```text
Illustration for the card "Dated status table (R7)": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A calendar-like grid of rounded tiles, each tile a different state shown by shape and colour only (filled, outlined, half, dashed); a small clock above the grid. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0379 — Service status strip

- File: `htdocs/assets/_base/images/cards/img-0379.webp` (640x360, plus a 320x180 variant made for you)
- Key: `service-status`

```text
Illustration for the card "Service status strip": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Six small badges in a row, each a simple pictogram state (draft pencil, planned compass, ready hand, evidence stamp-less seal, pause bars, closed book), on a quiet ground. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0380 — Contribute page (renamed from investors)

- File: `htdocs/assets/_base/images/cards/img-0380.webp` (640x360, plus a 320x180 variant made for you)
- Key: `contribute`

```text
Illustration for the card "Contribute page (renamed from investors)": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Hands (abstract, no faces) placing a glowing part into a larger path made of stepping stones; no coins, no charts; a seed motif for contribution. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0381 — Legal record component

- File: `htdocs/assets/_base/images/cards/img-0381.webp` (640x360, plus a 320x180 variant made for you)
- Key: `legal-record`

```text
Illustration for the card "Legal record component": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A neat folder with a blank ruled card and a clock beside it, a ribbon bookmark; the card is intentionally empty to express pending information, no numbers, no stamps. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0382 — Programme dates state

- File: `htdocs/assets/_base/images/cards/img-0382.webp` (640x360, plus a 320x180 variant made for you)
- Key: `programme-state`

```text
Illustration for the card "Programme dates state": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A calendar page being turned over to reveal a fresh blank page, sunrise disc behind; no dates or numerals drawn. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### 6.2 Cards for the ten draft extension services (use only if the owner approves the draft; ids are reserved now so artwork can be commissioned early)

#### img-0383 — Web Platform Delivery (X01)

- File: `htdocs/assets/_base/images/cards/img-0383.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the service card "Web Platform Delivery": an editorial scene that explains the service in one clear visual metaphor. Context: A browser frame (no text) assembled from stacked blocks with a safety net underneath it and a small rollback arrow. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0384 — Mobile Application Delivery (X02)

- File: `htdocs/assets/_base/images/cards/img-0384.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the service card "Mobile Application Delivery": an editorial scene that explains the service in one clear visual metaphor. Context: A phone silhouette with layered app screens fanning out like cards, a tiny shield for privacy review. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0385 — Educational Technology Product Design (X03)

- File: `htdocs/assets/_base/images/cards/img-0385.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the service card "Educational Technology Product Design": an editorial scene that explains the service in one clear visual metaphor. Context: A tablet showing a path of connected learning nodes, a pencil and a prototype wireframe beside it. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0386 — Assessment and Certification Design (X04)

- File: `htdocs/assets/_base/images/cards/img-0386.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the service card "Assessment and Certification Design": an editorial scene that explains the service in one clear visual metaphor. Context: A balance with an exam sheet on one side and a ribbon seal on the other, ruler and rubric grid between. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0387 — Digital Presence and Search Visibility (X05)

- File: `htdocs/assets/_base/images/cards/img-0387.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the service card "Digital Presence and Search Visibility": an editorial scene that explains the service in one clear visual metaphor. Context: A magnifying glass over a site map made of linked tiles, a speed gauge, no ranking numbers. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0388 — E-commerce Technology Integration (X06)

- File: `htdocs/assets/_base/images/cards/img-0388.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the service card "E-commerce Technology Integration": an editorial scene that explains the service in one clear visual metaphor. Context: A shopfront awning connected by cables to a payment terminal and a gateway cube; the cables only connect, nothing flows out. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0389 — Visual Identity and Design Systems (X07)

- File: `htdocs/assets/_base/images/cards/img-0389.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the service card "Visual Identity and Design Systems": an editorial scene that explains the service in one clear visual metaphor. Context: A palette fan, a grid of components (buttons, cards, icons shapes without text) and a type specimen shown as abstract strokes. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0390 — Game-Based and Interactive Learning (X08)

- File: `htdocs/assets/_base/images/cards/img-0390.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the service card "Game-Based and Interactive Learning": an editorial scene that explains the service in one clear visual metaphor. Context: A game controller morphing into a book, with a path of levels as stepping stones. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0391 — Customer Support Operations Design (X09)

- File: `htdocs/assets/_base/images/cards/img-0391.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the service card "Customer Support Operations Design": an editorial scene that explains the service in one clear visual metaphor. Context: A headset on a stand beside a flowchart of simple shapes and a clock; no people. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### img-0392 — Learning Content and Educational Publishing (X10)

- File: `htdocs/assets/_base/images/cards/img-0392.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the service card "Learning Content and Educational Publishing": an editorial scene that explains the service in one clear visual metaphor. Context: An open book whose pages turn into small learning-unit cards flowing into a tablet. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### 6.3 Social share pictures

#### og-careers-waves.jpg

- Used on: `/careers/waves/ , /careers/waves/{code}/ , /careers/status/`
- File: `htdocs/assets/_base/images/social/og-careers-waves.jpg`

```text
Social-share illustration for the W5D website: Careers in waves: five dim rings in a rising arc with only the first lit, small gate arches between them, a thin path of light across the space. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

#### og-contribute.jpg

- Used on: `/contribute/ (replaces og-investors.jpg; add the 301 note in config/social.php)`
- File: `htdocs/assets/_base/images/social/og-contribute.jpg`

```text
Social-share illustration for the W5D website: Contribute to a path: a luminous path of stepping stones leading to five glowing macro-work orbs around a central daily-sunrise disc, a single glowing part being placed on the path. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

Totals: 14 page cards (img-0369 to img-0382), 10 reserved service cards (img-0383 to img-0392), 2 social pictures. The 130 existing service cards are not changed.

---

## 7. Order of work

**Question asked: what to do before the W5D documents-generation mission.** The mission produces the 179-document catalogue (`docs/official-documents-catalogue.md`). Many of those documents quote counts, statuses, registration wording and recruitment gates. If they are written first, they will quote numbers and words that this file then changes. So a small set of adjustments comes first, and the rest can run in parallel.

### 7.1 Before the documents mission (blocking, about five working steps)

| Step | Work | Why it blocks the documents |
|---|---|---|
| 1 | Owner decisions D1 to D6 (section 8) | Documents quote the registration sentence, the vocabulary (contribution), the service counts and the programme-clock state |
| 2 | A1 legal-record component and its one sentence | Every document template links to it instead of repeating registration text |
| 3 | A2 phase 1 vocabulary (contribution / contributor) and the 301 redirects | Documents must never contain "investor / investment" |
| 4 | Service catalogue manager (4.3) with all 130 services set to *Planned*, and counts derived (4.4) | Documents quote "core services" and the design ceiling from variables |
| 5 | Programme clock state (A5), because the deadline is 2026-12-31 | Documents dated after that day need the wording of 5.8 |

### 7.2 In parallel with the documents mission (not blocking)

- Recruitment waves tables, manager and pages (section 3). The documents mission includes the recruitment documents; they can reference position codes, and the pages read the same codes.
- Performance and accessibility fixes (A9), Partners page (A7), home IA (A8), pricing unit (A6).
- Images (section 6).

### 7.3 After

- Extension service drafts (X01 to X10), only the ones the owner approves.
- Phase 2 of the vocabulary rename (internal names), only if wanted.
- Businesses.group alignment on W5D (companion file, pages P1 to P6) once Businesses.group has its own legal and operating documents (BG-001 to BG-016 approved first).

### 7.4 Build rules for every step (the project's standing checks)

`php bin/lint.php` with zero violations; `python3 tests/i18n.py` green; add the new tests (`tests/waves.py`, `tests/catalogue.py`, `tests/legal_record.py`); `php bin/view.php cache` after template edits; `cd tools && node build.mjs` only when CSS or JS changed; delete `drop-*.webp` before commit; commit each step; try the push once and say plainly if it fails.

---

## 8. Decisions the owner has to make

| # | Decision | My recommendation |
|---|---|---|
| D1 | Registration wording: keep one factual sentence at imprint, terms, checkout, refunds and receipts (the outside AI's approach), or remove all mention? | Keep one sentence; removing it on payment pages invites a false inference. Ask counsel what must appear at checkout |
| D2 | Rename scope: public words and URLs only (phase 1), or also internal names (phase 2)? | Phase 1 now; phase 2 only if one code vocabulary is worth a migration |
| D3 | Does "contribution" need a counsel opinion before launch? | Yes: renaming does not change the legal nature. Ask Tunisian counsel |
| D4 | Do extension services count inside the 130,000 design ceiling? | No. Show them beside it until approved into core |
| D5 | Which of X01 to X10 to approve as drafts (none is also valid)? | X01, X03, X04 (evidence exists in W5D's own platform); defer the rest |
| D6 | Programme after 2026-12-31: extend or end? | Owner choice; either has ready wording (5.8) |
| D7 | RD1 to RD15 of the recruitment plan | As recommended in that plan; RD1 and RD3 first, because they decide who may be Open |
| D8 | Rename the button "Take a part" and the home social line "Take a part. Fund a path." | Keep "part" (it is the site's own unit); change only "Fund" to "Take a part. Walk a path." if the owner agrees; wording is the owner's brand choice |
| D9 | Project names such as "Be Creater", "Be Honester": keep, annotate or correct? | Keep; they are official terms; add a one-line note in the project hub |
| D10 | Regulated services (16): "referral or coordination only" by default, or hide? | Referral only, never hide (hiding breaks the 5 x 26 structure) |
| D11 | Menu numbers 55 (waves) and 56 (catalogue), permission names `waves`, `catalogue` | As written |
| D12 | Is a position that is *Held by owner* shown publicly? | Yes, as "Held by the owner for now"; honesty is the site's rule |

---

## 9. Unverified assumptions

1. **The 16 regulated-service flags.** My reading of which services need a licensed provider is a working judgement, not legal advice. Counsel must confirm.
2. **The crosswalk mappings (130 rows).** I made them from titles and abstracts; every row is `proposed`. The owner must confirm each; a wrong mapping is a public claim.
3. **That no service has an accepted delivery.** I know of none, so all 130 default to *Planned*. If the owner has evidence for any, it changes that service's status only.
4. **External hosts.** I found none in the live home page and the repository, but I did not crawl every page after JavaScript runs. Re-check with the browser test (`tests/audit_browser.py`) after any change.
5. **Long main-thread task and non-composited animation** in the PageSpeed report: I did not identify the script or element.
6. **The outside AI's counts of the taxonomy** (15 sectors, 165 categories): I verified them by script on the pasted text, not against any external standard.
7. **That a micro-site can be built in the stated menu numbers.** Menu numbers 55 and 56 are free in `config/roles.php` today; a parallel branch could take them.
8. **Counts of investor words** (66, 101, 44, 9) come from an earlier round and were not recounted after round 8 additions.

## Owner validations (round 10)

Decisions taken as owner on the seven points raised in round 10. Each line says what is DONE in code, and what is still OPEN.

1. **Company details are private.** Company status, registry and classified documents are shown only in the owner-only Company status screen and in documents with a non-public visibility. Public pages, footer and trust pages no longer state registry or company-status facts. DONE (public wording removed). OPEN: counsel must confirm what Tunisian law requires on the public legal notice and on invoices before launch; nothing is asserted here.
2. **Registry gates only dynamic-API online payments.** An online gateway is offered only when it is ready AND a registration milestone is recorded. Manual methods that need only a phone number (D17, Flouci) are never gated. Their details are owner-only. The owner sees a "held" hint on the payment-methods screen. DONE, covered by `tests/gateways.py`.
3. **Static details must be managed from the back office.** Variables (`config/variables.php` + owner/admin overrides) already carry prices, years and targets. DONE: a page-text override store (`content_text` table, `src/ContentText.php`, applied inside `Content::all('pages')`) with lint-equivalent validation (`ContentText::problems`). OPEN: the portal editor screen (list, en/fr/ar inputs, reason, audit, CSRF) is not built yet, so page text is still edited in the JSON files. Further static facts still to move into variables.
4. **Duplicated and technical content.** OPEN: the page-by-page de-duplication and pruning audit has not been done in this round.
5. **QCM by service.** DONE: a user chooses the services to practise; each has its own score in the dashboard; the next level opens only after the minimum score of the previous level (owner-managed level gates, seeded 2: 60, 3: 70, 4: 75); price tiers are managed by owner/admin (the first two practice rounds are free; later rounds follow tiers or the rule fee); contribution credits can cover fee rounds. Covered by `tests/qcm.py`.
6. **Languages in back-office inputs.** DONE for QCM rules, certificate fees, plans, price tiers and benefits (en/fr/ar fields, shown through `col3`). OPEN: audit of the remaining dashboards (affiliates, campaigns, academies, etc.).
7. **No part without benefits.** DONE: `contribution_benefits` and `benefit_grants`; a benefit is granted when a payment is verified; an order is refused if no active benefit exists; the wizard and the account show the benefits. OPEN: public rename of "investment" to "contribution" (`/contribute/` with 301 redirects) and non-financial wording on the investors page, which still says "Take a part" and "Investor dossier".

## Round 11 status (what was completed, what is still open)

**Done in code and covered by tests**
- **P1/P2 residuals.** The legal form stays private: the setup guide and the Company status help no longer say it is shown in the footer or imprint; it only decides which online-payment channels may open.
- **P3 page-text editor.** Static page text is managed from the portal (`content_text`, menu "Page text"); `tests/static_edit.py` (43 checks) covers update, delete (revert to the file text) and add, including variables, and the numbers shown on the public pages.
- **P7 contribution rename.** `/investors/` is now `/contribute/` (page file `contribute.json`, social card `og-contribute`, nav, footer, sitemap, SEO, llms.txt). `/investors`, `/investors/` and `/invest` answer 301 to `/contribute/`. Public content in en/fr/ar says contribution / contributor; the only remaining uses of "investment" or "dividend" are negated disclaimers ("not an investment", "no dividend"). The stored role slug `investor`, the tables `investors*` and the permission names are unchanged (phase 2, internal, optional). The audience page keeps the address `/for/investor/`.
- **Database switcher.** SQLite or MySQL/TiDB, five profile slots (`storage/db-profiles.json`, never in git), copy of data between engines, CLI `php bin/db-switch.php use|status|test|sync`. Portal screen "Database" (menu 58).
- **Cloudflare R2 storage.** SigV4 client (`src/CloudStore.php`), portal screen "Cloud storage" (menu 59) for the media files.
- **Official documents.** 179 catalogue documents written in en/fr/ar as Markdown. 42 public documents (126 files) are in git under `data/documents`; 137 restricted documents (411 files) are in `storage/documents-seed` (git-ignored, shipped in the server zip only). All are managed from the owner/admin Library (menu 54) with the status flow draft > review > owner approval > approved > published, and the legal gate. They are working drafts written as a Tunisian-law-oriented template set, not legal advice: a Tunisian lawyer must review them before they are approved.
- **Recruitment QCM on the rules.** Virtual track `w5d-documents` ("W5D rules and documents (recruitment check)"), 611 questions built from the public documents only (`php bin/docs-qcm.php`), managed in the QCM bank screen, usable by a QCM rule fixed on it, no certificate, no generated pool, not drawn in service rounds. `tests/docs_qcm.py` (19 checks).

**Honest limits**
- **QCM volume per service.** The stored, expert-written bank is 40 questions per service (5,200 in total). The owner-managed virtual pool adds `qcm.generated_per_level` (default 1,000) generated questions per level and service, so a round can draw from about 1,000 questions per level. Those are generated from templates, so the number of distinct ideas is lower: measured minimum of distinct question signatures per service and level L1 825, L2 777, L3 314, L4 455. The target "1,000+ expert-written questions per service, 25% per level" is therefore NOT met in the sense of hand-written questions. Tooling to reach it: bank import (up to 5,000 questions per import) and `docs/qcm-generation-prompt.md`.
- **TiDB Cloud and Cloudflare R2** were verified against a local MariaDB and an S3-compatible stub only, never against the real services (TLS to TiDB, real R2 endpoint). Test them with the "Test connection" button before switching.
- The whole test suites were run on SQLite only.

**Still to do**
- P4: the page-by-page de-duplication and pruning of technical details visitors do not care about.
- P6: tri-lingual audit of the remaining dashboards (affiliates, campaigns, academies and similar); an optional `tri` field type.
- Phase 2 of the rename (internal names) only if the owner wants one vocabulary in code.
- Counsel review of the 179 documents and of the contribution wording (decision D3).
- Expert-authored QCM volume (see above).

*End of file.*

## Round 12 status

Done
- Internal rename investor -> contributor (role slug, tables, columns, permissions, variable group, contact desk, page-text keys): migration 014; old URLs (/investors, /invest, /for/investor) answer 301. Verified on SQLite and on MariaDB (RENAME COLUMN is translated to CHANGE COLUMN for engines without it; tests/infra.py 59/0).
- QCM rounds in full screen and in the same window (migration 015: columns fullscreen, exits, nofs on qcm_attempts):
  - Questions stay behind a "Begin in full screen" gate until the Fullscreen API is entered by a click (the browser requires a gesture).
  - While a round is open: no outbound links, window.open is neutralised, no footer, language panel or cookie panel, brand not a link, reload/close asks first.
  - Leaving full screen, hiding the tab or reloading re-shows the gate and is recorded (POST /account/qcm/guard, CSRF, rate limited). A graded round closes after more than `qcm.max_exits` exits and is scored with what was saved; practice rounds only record.
  - Owner variables: `qcm.require_fullscreen` (1/0) and `qcm.max_exits` (default 3, 0 = record only).
  - Browsers without the API (e.g. iPhone Safari) get an honest "continue without full screen" option and the round is flagged. Staff see an integrity table in QCM review. The counters never change a score. Wording says this is a deterrent, not proof.
  - Tests: tests/qcm_fullscreen.py (38 checks, real chromium).
- tests/mobile.py clean: 516/0.

Round 13 (this round)
- P4 done: plain wording instead of technical detail and distinct role-page notes/CTAs instead of the repeated contributor disclaimer (21 content files; i18n, contract, static_edit, sitemap, private, nav green).
- P6 done: every owner-portal view (dashboard, funding, QCM bank, QCM review, certificates, affiliates, payments/variables/pricing in the menu view, layout, sign-in dev note) is tri-lingual; tests/admin_i18n.py guards it (20 views, 0 bare English). `config/resources.php` was already tri-lingual. An optional `tri` field type for the CRUD engine was NOT built (not needed: labels were already tri-lingual; stored values stay single-language by design).
- QCM volume, honest status: the stored bank is still 40 per service (5,200 in total, all demo). 130 x 1,000 = 130,000 hand-written, reviewed trilingual questions cannot be produced by one developer in one round, and the LLM endpoint refuses this account (free-plan credit wall; checked again this round, HTTP 200 with `x_genspark.code=free_plan_block`). What now exists instead: `bin/qcm-coverage.php` (truthful counts), `bin/qcm-validate.php` (strict validator and merger), `tools/gen/qcm_batch.py` (prompt filler, resumable, stops at the credit wall), `tests/qcm_tools.py` (13 checks). With a funded key: `python3 tools/gen/qcm_batch.py --all --count 80`, about 12 runs per service; subject experts must review at least 10 % of each batch before it stays active. The generated pool keeps rounds fresh in the meantime and is labelled as template-built everywhere.

Still open
- 1,000 reviewed questions per service (124,800 still missing against the target; see above).
- Businesses.group website: built into `businesses.group/` after this round (see the build prompt in docs/).

### Round 13 status (final)

Done
- SEO upgrade, language URLs `/en|fr|ar/…`, sitemap with language URLs (tests/seo.py, tests/sitemap.py).
- Ten draft extension services X01–X10; owner portal grouped menu; Macro Works and Services pages with full CRUD and enable/disable.
- Businesses.group: docs v1.2 (pyramid Member → Leader → Partner → Founder × 10 levels, evidence-based promotion, W5D goal = Founder tier, decisions recorded, launch gates, architecture = latest W5D); eight W5D pages with the disclosure component; computed counts; lint rule 11.
- Ecosystem pages for 2030B, MetaX.academy (plus the expert path) and Dyon, all beta, each with an honest "what is missing" list.
- Correction of a wrong claim: W5D does not use Dyon for identity; removed from 130 services, nav, careers, layers, dossier, README.
- 25 project pages rebuilt homepage-style; dyon / meta-x-academy / 2030b reconciled with their real sites (beta, 2026-12-05).
- HTML sitemap and quick-find include Businesses.group and ecosystem pages.
- Marketing packs (W5D and Businesses.group) in `docs/marketing/`.
- Test state at the end of the round: i18n 29/0, admin_i18n clean, nav 78/0, help 436/0, sitemap 41/0, catalog 28/0, crud 77/0, private 144/0, contract 77/0, qcm_tools 13/0, documents 57/0, dash 142/0, staff 110/0, seo 189/0, bg 166/0, qcmgen 18/0, funding 86/0, mobile 516/0, lint 0 violations; the full production-mode run (`bash tests/production.sh --quick`) had 2 failing steps (an Arabic bidi-mark comparison in funding and a core-vs-all service count in qcmgen); both were test-side and are fixed.

Not done, stated plainly
- 1,000 reviewed questions per service: the generator stopped at the LLM credit wall (`free_plan_block`) and wrote nothing; the stored bank is still 40 per service (all demo). 124,800 are still missing against the target.
- The `businesses.group/` website folder is not built (the spec is ready).
- `git push` to GitHub fails here for lack of credentials; the work is committed on the local branch.
