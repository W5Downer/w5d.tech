# W5D: one consolidated adjustment prompt (v3)

**What this is.** One prompt to give to a coding AI to make four adjustments to the W5D platform and to add the official-document generation in English, French and Arabic.
It is derived from **Prompt A** (platform brief) and **Prompt B** (documentation brief) in `docs/prompts-review-and-refined.md`.

**Assumption to confirm.** The "Prompt joined file" named in the request was not found among the uploaded files (only a PageSpeed report was there). Prompt A and Prompt B of
`docs/prompts-review-and-refined.md` were used as the joined source. If your joined file differs, tell the AI which clauses of it to add; the ground rules below still apply.

**Safe to share outside.** It contains no secret, no `.env` value, no owner-portal address and no pay figure. Do not add any of those before sending it.

Copy everything between the lines into the AI tool.

---

````text
# W5D: ADJUSTMENT BRIEF (v3): mobile menu, Arabic text, owner-managed pay, official documents in EN/FR/AR

Public site: https://w5d.tech. Repository: the W5D web application (PHP 8.4, SQLite, custom Blade-style views, JSON content, English/French/Arabic with right-to-left).
You work inside the repository. You recommend; the Owner decides.

## 0. Ground rules (they override everything below)

0.1  Authority. The W5D Owner has final authority over doctrine, the five macro works, the six-layer ontology, the 130 services, the 25 projects, certification, pricing and legal
     positioning. Never silently rename, reprice, reclassify or publish. For any significant change give: existing situation, proposal, implications, then ask for approval.
0.2  Source of truth is the repository (routes in `src/App.php`, content in `data/content/**`, views in `views/templates/**`, roles in `config/roles.php`, variables in
     `config/variables.php`), not the public sitemap. Audit first; the default for anything that exists is Preserve or Improve, never Rebuild.
0.3  Visibility classes: Public, Account, Customer, Team, Owner-only. Owner-only material is never sent to an outside tool, never put in a sitemap, API, `llms.txt`, navigation,
     page body or public document. The repository is public: anything committed is public. Never write the owner-portal address, any `.env` value, hash, token or key anywhere.
0.4  Honesty (Sidq). Say what is built, partly built, content only, or not built. Real footprint today: 1 developer (the owner), 0 certified experts. 130,000 expert seats is a
     design equation (an estimate), not staffing. No page promises a job, a salary, a return or income. A contribution buys access to a path; it is not an investment offer; a
     Tunisian lawyer has not yet confirmed that. Do not add investment vocabulary.
0.5  Stack and conventions (keep): no framework, no Composer, no CDN, no jQuery; strict CSP (no inline script, no inline handlers, no inline style attributes where avoidable);
     every POST has CSRF; every user-visible string in three languages (`tr3(en, fr, ar)` or `lang/*.php`); no hard-coded price or money amount (write a variable such as
     `{{ money.base_week|money }}`); one primary call to action (`btn-peak`) per content section; never expose secrets.
     Ontology layers are L0-L5; certification levels are L1-L4: always write "ontology layer L3" or "certification level L3".
0.6  Never fill unknown facts. A missing fact is written "Not provided by owner" / "Non fourni par le propriétaire" / "لم يقدّمه المالك".
0.7  One source per number: quote variables, do not retype. If two files disagree, report it.
0.8  Quality gate after every task: `php bin/lint.php` = 0 violations; `python3 tests/i18n.py` green; `python3 tests/help.py` green; view cache compiles
     (`php bin/view.php cache` = 0 errors); then the browser suites for the area you touched. Restart the dev server after adding routes or classes. Rebuild assets only with
     `cd tools && node build.mjs`. Commit each task separately with a clear message. Never force-push or rewrite pushed history.

## 1. Task 1: refine the mobile menu and sub-menu (under 1024 px)

Problems to remove: sub-menus that open off-screen or overlap, tiny targets, nested lists without clear hierarchy, no visible state, background page still scrolling,
and different behaviour in Arabic.
Required behaviour:
- A full-height drawer that opens from the inline-end side (right in English and French, left in Arabic), with a dimmed backdrop, focus moved into it, focus trapped inside, Escape and
  backdrop tap to close, focus returned to the opener, and page scroll locked while open.
- Top level and sub-menus as an **accordion**: one group open at a time, each toggle a real `<button>` with `aria-expanded` and `aria-controls`, a chevron that rotates (mirrored in
  Arabic), and sub-items indented with a visible start-edge line. Every tap target is at least 44 by 44 px, with at least 8 px between targets.
- The current page is marked (`aria-current="page"`) and its parent group is open on load.
- The language switch, theme switch and the main call to action are inside the drawer, in a fixed footer area that does not scroll away.
- Text never truncates: long French and Arabic labels wrap. Long sub-menus scroll inside the drawer only.
- Works with the cookie notice visible (no overlap) and with browser zoom at 200%.
- Respect `prefers-reduced-motion` (no slide animation). No inline script: behaviour lives in `htdocs/assets/_base/js/site.js`, styling in the existing stylesheet.
Acceptance: `python3 tests/nav.py` and `python3 tests/mobile.py` pass at 360, 390 and 768 px in en, fr and ar; add checks for: one accordion group open at a time,
Escape closes, focus trap, 44 px targets, no horizontal overflow, `aria-expanded` toggles, RTL side.

## 2. Task 2: fix Arabic phrases, above all phrases that contain numbers

Known failure classes: digits and Latin codes reordering inside right-to-left text (for example "5 من 26" shown as "26 من 5"); wrong number agreement; Latin punctuation; mixed
numeral systems; units and percentages detached from their number; document IDs and dates broken at a line start.
Required:
- Isolate every number, date, percentage, code, e-mail, URL and Latin name inside Arabic output with Unicode isolates (the `Bidi::isolate()` helper) or `<bdi dir="ltr">` in HTML.
  Never concatenate a number and an Arabic word by hand: use the plural helpers (`Bidi::count`) so 1, 2 (dual), 3-10 (plural), 11+ (singular accusative) agree.
- One numeral system per page (Western digits, as the site uses today) and Arabic punctuation (`،` `؛` `؟`).
- Fix existing strings in `lang/ar.php`, `data/content/**/*.json` and templates: search for every Arabic string that contains a digit, a `{{ token }}`, a `%`, or a Latin word,
  and review each. Keep the project glossary: one Arabic term per English term.
- Extend `tests/i18n.py` with rules that fail on: an unisolated digit run next to Arabic letters in output, a Latin comma or question mark inside an Arabic sentence, and an Arabic
  string whose tokens differ from the English one.
Acceptance: the test additions pass; a list of every string you changed (old, new, reason) is delivered for the Owner to review.

## 3. Task 3: pay figures are owner-managed and hidden

Recruitment pay figures live in the variable group `hr.*`. They are **owner-only**: editable only on the owner's Variables screen, empty for everyone else, hidden from the
public site and from every document, masked in the change log for non-owners, and refused by `php bin/lint.php` (rule `pay`) if a `{{ hr.* }}` token appears in content or in a seed
document. Verify this still holds, keep it, and make sure no page, document, export, API or sitemap exposes a pay figure. No page promises a salary or a job.

## 4. Task 4: the Official Documents system, and generating the documents in English, French and Arabic

### 4.1 What exists (verify, then extend, do not rebuild)
- Storage: Markdown files `<root>/<directory>/<file>.<en|fr|ar>.md`. `storage/documents/` holds what the Owner writes through the owner dashboard (never in git; `.versions/`
  keeps a snapshot before every save). `data/documents/` may hold **public seed** documents only.
- URL: `/documents/<alias>/` (front-matter `alias`, else the directory/file key); `/documents/<alias>.md` returns raw Markdown; `/documents/` is the library index.
- Front matter: id, title, description, alias, status, visibility, roles[], version, date, owner, legal_review (none|required|done + reviewed_by + reviewed_on), superseded_by, updated_by.
- Access (ACL): visibility `public` | `account` | `customer` | `team` | `owner`; unknown means owner (fail closed); `roles` narrows account/customer documents; below team level
  only `approved` and `published` are visible; unreadable gives 404; an account-level document sends a guest to sign in; non-public documents are `noindex`.
- Status: draft, review, owner_approval, approved, published, superseded, archived. Authors may set only the first three; only the Owner approves or publishes; a document with
  `legal_review: required` cannot be approved before the review is recorded.
- Rendering: Markdown is parsed into typed blocks (`src/Markdown.php`) and rendered by Blade **widgets** (`views/templates/w5d/blocks/doc/*`) and **components**
  (`doc-badge`, `doc-meta`, `doc-toc`) in `pages/document.blade.php`. Directive blocks: `::: note|warning|lawyer|owner [Title]`, `::: signature` with lines "Name | Role".
- Catalogue: `tools/docgen/official_documents.py` generates `config/documents.php` and `docs/official-documents-catalogue.md`: 179 documents in 12 groups (commercial, sales, legal and
  contracts, privacy and data, corporate, finance and tax, HR and recruitment, education and certification, operations and quality, security and IT, governance, marketing and communication),
  each with ID, title, description, access level, owner role, review gate, languages and legal basis.
- Owner dashboard menu "Official documents": catalogue list, skeleton creation per language, editor with validation, version history, delete (to history).
- Validation on save: legal gate, no `{{ hr.* }}`, no hard-coded amount, only known variables, unique alias, valid key, CSRF.
- Tests: `python3 tests/documents.py` (57 checks); lint rule 7 for seed documents.

### 4.2 What to do
1. Re-run `python3 tools/docgen/official_documents.py`; read `docs/official-documents-catalogue.md`; propose, never apply silently, any document the catalogue lacks (give
   reason and legal basis).
2. Generate the documents the Owner chooses, **batch by batch** (start with the public and customer-facing legal set: terms of service, privacy notice, cookie notice,
   legal notice, refund and withdrawal policy, acceptable use, accessibility statement, certificate verification and data-retention policy). Per document, write one file per
   language listed in the catalogue.
3. Output each file with its directory path and file name, for example `legal/terms-of-service.ar.md`, so the Owner can paste it into the dashboard editor (or place it under
   `data/documents/` only if it is public and passes lint rule 7).
4. Set `status: draft` (or `owner_approval` when it makes a commitment) and `legal_review: required` where the catalogue says so. **Never** set `approved` or `published`.
5. After each batch deliver: the register (ID, title, languages, status, visibility, review gate), the list of facts the Owner must supply, the legal points a Tunisian lawyer
   must check, and any conflict with the website.

### 4.3 Language rules for every generated document (English, French, Arabic)
- Documents readable by visitors, accounts or customers (visibility public, account, customer) are written in **all three languages**. Team and owner-only documents are in English
  unless the catalogue lists more. One file per language; same headings in the same order, same numbers, same variables; a translation never adds or removes a claim.
- **English:** plain, short sentences; official terms exactly ("Be Creater", "Be More Knowing", "Dyon", "Weekly Work Engine").
- **French:** formal "vous"; Tunisian legal vocabulary where a law is cited; non-breaking space before `: ; ? !` and inside « ».
- **Arabic (Modern Standard, neutral, right-to-left):** Arabic punctuation; correct number agreement; every number, date, ID (`DT-001`), code, e-mail, URL and Latin name isolated left-to-right;
  never mixed-order fragments; the glossary applied; no word-for-word calques. Money only through variables so the filter formats it.
- Legal texts are starting points for a Tunisian lawyer; the translation of a legal text goes to the same reviewer. Legal bases to start from (verify each yourself, cite article numbers
  only when sure): the electronic exchanges and e-commerce law 2000-83, the consumer protection law 92-117, the personal data protection law 2004-63 (and the 2018 draft/organic developments),
  the Startup Act 2018-20, the labour code, the commercial companies code (SARL), the national business register law 2018-52, and the vocational training legislation.
- Self-check before output: same heading count in the three files; every `{{ variable }}` present in all three; no Latin letters inside Arabic sentences except isolated names and codes;
  no digit group split at a line start; no "Not provided by owner" turned into an invented fact.

### 4.4 Technical changes allowed
Add Blade widgets for new block types (with a parser rule) rather than raw HTML in Markdown; extend the catalogue script rather than editing `config/documents.php` by hand; keep the
ACL fail-closed; add the new public documents to the sitemap only when `visibility: public` and `status: published` (that status is set by the Owner).

## 5. Deliverables
1. Task 1 to Task 4 implemented, each in its own commit, each passing the gate in 0.8.
2. A short change report: what changed, files, tests run and results, what was not done and why.
3. The Arabic change list (Task 2), the register and missing-facts list (Task 4).
4. A list of decisions the Owner must take (never decided by you).

## 6. Owner approval gates
Approval is mandatory before: changing macro works, layers, services or projects; changing certification rules; changing pricing or payment terms; publishing any legal claim or
changing a public number; changing a page's visibility class; setting any document to approved or published; any schema change; any production change.

## Final mission
A phone visitor can open and read the whole menu without effort in any of the three languages; Arabic text with numbers reads correctly; pay figures stay with the Owner; and every
official document is a versioned Markdown file in three languages, with an access level, an alias and a recorded review, that says nothing untrue.
````

---

## How to use it

1. Send the block above to the coding AI; ask for Task 1 first, review, then Task 2, and so on.
2. For Task 4 ask for one catalogue group per round; paste the returned files into the owner dashboard (menu "Official documents").
3. Send the catalogue entries marked "lawyer" to a Tunisian lawyer before approving them.
