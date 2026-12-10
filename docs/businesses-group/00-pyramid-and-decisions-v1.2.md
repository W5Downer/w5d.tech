# Businesses.group — Pyramid model and recorded decisions

**Version 1.2 — DECIDED (owner delegation, 2026-12-05).** This file replaces the "DRAFT — OWNER APPROVAL REQUIRED" status of files 01, 02, 03, the crosswalk and the build prompt. **No further verification or validation is needed from the owner to start building.** Where a decision touches the law, money or a third party, this file says what the *build* does by default (the safe choice) and which *launch gate* must be done by a human before the public opens. A launch gate is not a document to approve; it is a task with an owner and a done-test.

Nothing here is a legal opinion. Nothing here claims a member, a count, a testimonial or a result that does not exist.

---

## 1. The idea in one paragraph

Businesses.group is a **pyramid of businesses**. Every business starts at the base as a **Member**. A business climbs because it **resolves other businesses' complex problems, shares ideas and solutions, and exchanges services and tools** — not because it pays, not because it is old, and not because it is affiliated with the operator. The pyramid has four **tiers**, and each tier has **many levels**:

| Tier | Meaning | Levels | What a business at this tier is known for |
|---|---|---|---|
| **Member** | takes part, declares capabilities and needs, completes first exchanges | M1 … M10 | "I can do this, and I need that." |
| **Leader** | repeatedly resolves other members' problems and helps others do the same | L1 … L10 | "I solve problems for others, reliably." |
| **Partner** | co-designs solutions and tools with other businesses; carries shared work across categories | P1 … P10 | "I build solutions with others." |
| **Founder** | shapes a category or the platform's practice; mentors leaders and partners; keeps the commons healthy | F1 … F10 | "I keep a part of the commons alive." |

Forty levels in total, **ten per tier**. The number of levels is a **configuration value** (`pyramid.levels_per_tier`, default 10), not a typed claim on pages: a page that needs the number reads it from the variable.

> The word **Founder** here is a *top tier of the pyramid that any business may reach by evidence*. It is **not** the same as the **Founding Member seat** of the founding programme (one time-limited seat per category, see file 02, BG-061). A business may hold a founding seat and still be a Member-tier business; a business may reach the Founder tier without any founding seat. Pages must never mix the two.

## 2. How a business moves up (the promotion engine)

Promotion is by **evidence of contribution to the commons**, in five evidence kinds. Each recorded item has a date, a counterparty (another business), a category, a short description and a state (*claimed → confirmed by the counterparty → reviewed*). A claim confirmed only by its author does not count.

| Evidence kind | Code | Example | Counts when |
|---|---|---|---|
| **Problem resolved** | EV-PR | a complex problem posted by another member is closed with a delivered solution | the problem owner confirms the resolution |
| **Idea or solution shared** | EV-IS | a reusable method, template, checklist or write-up published in the commons library | at least one other business confirms it was used |
| **Service exchanged** | EV-SX | a service given in a recorded exchange (any of the four models) | both sides confirm delivery |
| **Tool exchanged** | EV-TX | a tool, script, dataset or process handed over for another business to use | the receiver confirms it works for them |
| **Mentoring / stewardship** | EV-MS | helping a lower-level business through a first exchange; moderating a category commons | the helped business confirms; for stewardship, a reviewer of a higher tier confirms |

**Rules of the engine (non-negotiable, build as code and test):**

1. **Level points come only from confirmed evidence.** Points are per evidence kind, weighted by problem complexity (a 1–5 scale set by the problem owner and checked by a reviewer), with diminishing returns per counterparty (ten confirmations from one partner count less than ten different partners).
2. **No purchase.** Money, fees, subscriptions, advertising, affiliation with the operator, age of account and number of logins never give points.
3. **Operator-affiliated members** follow exactly the same rules. A reviewer who is affiliated with a business never reviews that business's evidence (conflict-of-interest block in code).
4. **Gates between tiers.** Moving from M10 to L1, L10 to P1, P10 to F1 needs, besides points, *breadth*: at least a configured number of distinct counterparties, distinct categories, and a minimum span of time. The numbers live in configuration, not in prose.
5. **Review by a higher tier.** Tier-up decisions are made by a reviewer at the target tier or above, from a different business, with a written reason shown to the applicant. The applicant can appeal once to a second reviewer.
6. **Demotion is possible only for cause** (confirmed misconduct, expired verification, suspension), always with a written reason, and never silently.
7. **Public view.** A profile shows its tier, its level, and the **evidence summary behind it** (counts per kind, with the date of the last computation). No ranking list, no "top 10", no leaderboards: the pyramid describes standing, it does not sort people against each other.
8. **No internal currency.** Points are not a currency: they cannot be transferred, sold, exchanged or redeemed. They exist to show standing.
9. **Privacy.** Evidence shows counterparty names only when both sides agreed; otherwise it shows the category only.

### Level names

Level labels are generated: *Member 1 … Member 10*, *Leader 1 …*, *Partner 1 …*, *Founder 1 …*, translated by the language files (en, fr, ar). No decorative titles in V1.

## 3. W5D's goal inside the pyramid

> **W5D goal:** W5D TECH starts at **Member** level (M1) and works, by evidence of resolved problems, shared solutions and exchanged services and tools, toward the **Founder** tier. This is a **stated goal, not a status**.

Rules for how W5D talks about it:

- The W5D site shows the **current level** from a variable (`bg.w5d_level`, today "Member 1 — not yet opened") and the **goal** from another (`bg.w5d_goal_tier`, "Founder"). It never shows the goal as if it were reached.
- W5D receives **no shortcut**. It is an operator-affiliated member (disclosed on every page) and the neutrality rule in section 2.3 applies to it first.
- W5D's path is public on its own page: which problems it resolved, which solutions it shared, which services and tools it exchanged — each with its confirmation state. Until Businesses.group opens, the page says "Nothing recorded yet" and nothing else.
- W5D's early evidence plan (what it will offer, from its catalogue): C01 Software Development primary; C02, J04, J06, J09 secondary. First candidate contributions: open checklists and templates from its own delivery work, tool hand-overs (documented scripts), and problem-solving offers for small businesses in Tunisia. These are **plans**, labelled as plans.

## 4. Decisions recorded (replaces the "Owner must decide" lists)

Recorded **2026-12-05, by owner delegation**. Each line states the decision and the safe default the build uses. "Launch gate" means a human task before public opening, listed in section 5.

### Decisions E1–E9 (Part C of the build prompt)

| # | Decision | Recorded answer | Build default |
|---|---|---|---|
| E1 | What "founder" means on W5D's pages | Two distinct things, always labelled: (a) the **Founder tier** of the pyramid, a **goal** for W5D; (b) the **Founding Member seat** of category C01, a time-limited programme seat. W5D is **not** described as the legal operator unless the legal notice says so. | Pages P1–P7 follow this. Variable `bg.founding_state` for (b), `bg.w5d_goal_tier` for (a). |
| E2 | Operator legal entity of Businesses.group | A **separate legal entity** will operate the platform; its identity is a launch gate (G1). Until its legal notice exists the sites say "Operator: not yet published". | Legal-notice page renders "In preparation" from the documents system; no entity named. |
| E3 | Approve BG-065 (sanctions & AML), BG-066 (operator setup), BG-067 (accessibility & localisation) | **Approved as documents to write.** They are in the register as approved, ranked by launch gate. | Register count becomes **67 approved**. |
| E4 | Interface languages in V1 | **English, French, Arabic (RTL)**, same as W5D. Machine drafts are allowed only as drafts and show "translation under review" until a human reviewer marks them. | Language switch and `/en|fr|ar/` URLs as on W5D. |
| E5 | Membership fees | **None in V1.** Climbing the pyramid is never paid. | No payment code. |
| E6 | Subcategories for the other 159 categories | Seeded **empty**; a business can propose a subcategory; the taxonomy editor in the owner portal adds it with versioning. The build AI must not invent them. | Taxonomy editor + proposal queue. |
| E7 | Hosting | OVH shared/VPS **or any PHP 8.4 host**; the preflight script decides. Domain stays "coming" until it answers. | Preflight + deployment files as in section 17. |
| E8 | Crosswalk of W5D's 130 services | **Accepted as W5D's own declaration** ("W5D proposes this mapping"), shown with the label *declared by W5D*. 16 regulated rows show *Referral or coordination only*. The owner can change any row from the dashboard; nobody must sign off row by row. | P6 renders every row with `declared` state. |
| E9 | Wordmark and colours | **Same family palette as W5D**; placeholder wordmark (text only, no invented logo); a logo can be dropped in later through the image library. | No logo file required. |

### Open questions a–g of the build prompt

| Q | Decision |
|---|---|
| a. Operator entity | = E2 (launch gate G1). |
| b. BG-065 / BG-067 | Approved (E3). |
| c. Interface languages | English, French, Arabic (E4). |
| d. Subcategories | Empty seed + proposal queue (E6). |
| e. Fees | None (E5). |
| f. Counsel view on founding terms, exchange wording, "contribution" vocabulary | **Launch gate G2.** The build uses the safest wording: "contribution/contributor", "recorded exchange (not automatically enforceable)", "founding seat (time-limited)". |
| g. Logo and colours | = E9. |

### Additional decisions created by the pyramid model

| # | Decision | Recorded answer |
|---|---|---|
| E10 | Number of tiers and levels | 4 tiers × 10 levels, configurable. |
| E11 | Who reviews promotions | Reviewers of the target tier or above, from another business; a staff role *Tier reviewer*; appeals once. |
| E12 | Pyramid vs founding programme | Separate concepts (see section 1 note). |
| E13 | Is the pyramid visible publicly | Yes: tier, level and evidence summary per profile; never a ranking list. |
| E14 | W5D's start | Member 1, with the stated goal Founder tier. |
| E15 | Neutrality for affiliated members | Same engine, conflict-of-interest block, disclosure on every view. |

## 5. Launch gates (human tasks, not approvals of documents)

| Gate | Task | Done-test | Needed before |
|---|---|---|---|
| G1 | Choose and register the operating entity; publish its legal notice | legal-notice document is *published* in the documents system | public opening |
| G2 | Counsel reads the founding terms, exchange wording, vocabulary and the pyramid evidence rules | counsel's note stored as a private document | public opening |
| G3 | Preflight passes on the host (PHP 8.4, extensions, HTTPS, mail, cron, backup) | `php bin/preflight.php` prints only "ok" | domain switch |
| G4 | Mail records (SPF, DKIM, DMARC) | preflight mail check passes | account emails |
| G5 | Owner reads the generated "what is not built" list | list stored in the delivery report | none: informational |

The build, the documents and the W5D pages can all proceed **now**; the gates block only **opening to the public**.

## 6. Website architecture = the latest W5D architecture

Businesses.group is built as a **sister site with the same architecture as w5d.tech at its latest round**. The build prompt (Part B) states each item; this table is the checklist.

| Area | Same as W5D |
|---|---|
| Stack | PHP 8.4, SQLite (MySQL/TiDB switch), no framework, no Composer, no CDN, no jQuery, strict CSP, custom Blade-style engine |
| Content | JSON content files + typed sections; DB overrides for pages; **collections** (sectors, categories, pyramid levels, evidence kinds) with a **catalogue overlay** (file records seeded, admin records addable, soft disable, built-in not deletable) |
| URLs | `/en|fr|ar/…` language-prefixed URLs, hreflang cluster, x-default, sitemap with one URL per language |
| SEO | typed JSON-LD per page type, canonical, OG and Twitter cards, robots meta, breadcrumbs |
| Owner portal | secret mount from `.env`, **grouped collapsible sidebar**, one page per entity with **full CRUD** (create / edit / enable-disable / delete when unused), role + permission gates, help text in three languages |
| Documents | official documents system as MD in three languages managed by the dashboard; registers BG-001…BG-067 seeded as stubs |
| Tests & lint | `bin/lint.php`, i18n test, admin_i18n, help, nav, crud, catalog, private, sitemap, SEO, mobile |
| Honest tone | no typed counts, no promises, disclosure component on every affiliated mention |

## 7. Marketing data

The marketing and propaganda pack for Businesses.group is in `docs/marketing/businesses-group/`. It follows the pyramid model and the rules above (no member counts, no "first/leading/largest", no income or return promises).

*End of file.*
