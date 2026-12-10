# W5D Strategy: Recruitment Pages, Certifications and QCM Scores to Contact the Owner

| Field | Value |
|---|---|
| Document ID | #152 (proposed) |
| Version | 0.1 |
| Date | 2026-11-30 |
| Status | **Draft. Owner Approval Required.** Pay, contract and funding terms also need a Tunisian lawyer and accountant |
| Visibility class | Team. **This file contains no salary amount** (the repository is public). The amounts are in the private annex `docs/private/recruitment-salary-model.md`, which is git-ignored |
| Responsible owner | W5D Owner |
| Builds on | `docs/recruitment-certification-master-plan.md` (POS, RW1 to RW5, B0 to B12, RD1 to RD15), `docs/missing-posts-and-document-types.md` (POS-051 onward, DT-001 onward) |
| Symbols | `S_avg` = the owner's declared average gross monthly pay per employee (owner-only variable `hr.avg_gross_monthly`, not yet created). `c_er` = employer contribution rate (set by the accountant). `N_open` = number of positions that are Open |

---

## 1. Summary

The owner wants recruitment, certification and QCM scores to lead a qualified candidate to **contact the owner about a post**, at a pay level whose average gross monthly figure is `S_avg`.

This strategy says **yes, on four conditions**:

1. **Pay is a record, not page text.** The amount lives in an owner-only record per position (the *Position terms record*, DT-037 in the missing-documents list), driven by one owner-only variable. No public page, no content file and no repository file carries it. This also satisfies the site lint that rejects typed money amounts.
2. **A position is opened only when it can be paid.** The funding gate (section 5) compares the monthly cost of all Open positions with cash and committed funding. At the declared level the gate allows very few positions at the start; the annex shows how many.
3. **A score opens a conversation, never a job.** Reaching the score gate unlocks a *contact the owner* step. It is not an offer, and every page says so.
4. **Exam integrity comes first.** Question banks are in the public repository today. Until they are private (B11), no score may be used to decide pay-level posts.

The pay level is far above local norms (annex section 2). That is the owner's decision to make, and the strategy supports it, but it raises three honest issues the owner must settle: fairness against other positions and against expert seats paid at the platform rate, how it is funded without breaking the funding policy, and how it is explained to candidates without sounding like a promise.

## 2. Facts today (*Verified fact*, from the repository)

| Fact | Source |
|---|---|
| 1 developer (the owner); 0 certified experts; 130,000 is a design equation | `config/variables.php` |
| The Careers page says managers are recruited first and "we do not promise a salary for a seat that does not exist yet" | `data/content/pages/careers.json` |
| Platform pay rate for an expert post is a separate, much lower variable | `money.salary_monthly` |
| The QCM engine has rules for practice, certification and upgrade; server timer; answers hidden in graded rounds; certificates with 24-month validity | `src/Qcm.php`, `src/Certificate.php` |
| A manager application form with score and statuses exists | `src/controllers/Forms.php`, `manager_applications` |
| No link from a certificate to the applicant status; no unit progress; no position register; no macro-scoped role; banks are public | Master Plan section 7.2 and 18 |
| Company status checklist (registration, tax id, bank, accountant, lawyer) exists, owner-only | `src/CompanyTasks.php` |

## 3. Principles

1. **Sidq (honesty).** No page promises a job, pay, income or a certification result. Facts today are stated.
2. **One source per number.** `S_avg`, band multipliers and `c_er` are variables, never typed.
3. **Merit gate, not purchase gate.** Unit checks and recruitment rounds are free (RD8). Fees never decide who may apply.
4. **Separation of duties.** The person who writes a question does not approve it; the interviewer does not mark the QCM; the owner is the final decision-maker but sees a score sheet, not only a favourite.
5. **Privacy by default.** The candidate sees their own score; the owner sees the sheet for candidates who passed the gate and consented; nothing is public.
6. **Three languages**, right-to-left checked.
7. **Gated by readiness.** Legal form, bank, accountant and lawyer before any paid position (Master Plan section 9).

## 4. Pay architecture (no amounts here)

### 4.1 Average is not a flat salary

`S_avg` is an **average over all paid positions**. A flat figure for every post would pay a receptionist-level post the same as the Executive Director and would break equity. The strategy therefore uses **six pay bands as multipliers of `S_avg`**, chosen so the weighted average over the 50 numbered positions equals `S_avg`:

| Band | Positions (examples) | Multiplier (proposal) |
|---|---|---|
| E Executive | Executive Director, COO, CTO | 1.60 |
| D Director | Learning Director, five domain Directors, Business Development Director | 1.30 |
| M Manager | Expert Team Managers, service portfolio managers, commercial managers, senior developer | 1.08 |
| S Specialist | developer, designer, QCM specialist, verification officer, auditors, analysts, reviewers | 0.75 |
| O Officer | coordinators and administration | 0.50 |
| C Contract | question authors and reviewers, paid per item or per month on contract | 0.40 |

The annex shows the resulting monthly amounts and the weighted mean (it equals 1.00 within 0.3%). The multipliers are a proposal (decision SD3).

### 4.2 Gross, employer cost and what the candidate receives

- **Gross** is what the contract states.
- **Employer cost** = gross x (1 + `c_er`) plus the work-accident contribution; the accountant confirms the rates.
- **Net pay** depends on employee social security and income tax; the accountant produces the payslip model. No page shows a net figure.

### 4.3 Who sees the amount

| Stage | Candidate sees | Owner sees |
|---|---|---|
| Public position page | "Terms are given at the offer stage" | everything |
| After the score gate | the **band letter** only, if the owner chooses (SD5) | score sheet and band |
| Owner conversation | the proposed amount, verbally or in writing | terms record |
| Offer letter | the amount, from the terms record | same |

## 5. Funding gate and affordability

The gate is a single rule shown to the owner on the position register (B9):

> A position can become **Open** only if `cash + committed funding` covers `employer cost of all Open positions x runway months`, and the Company status checklist is complete.

Runway is a variable (`hr.runway_months`, proposal 12). The annex computes, for the declared `S_avg`, the monthly and 12-month cost per wave. In short:

- The twelve founding positions alone cost more per year than the platform's current stated economics can show; they must be funded by owner capital, a sponsor or pre-sale contract, or opened in the **minimum start** form (4 roles, others held by the owner, outsourced or combined).
- **All 50 positions at `S_avg` is a very large annual payroll.** It is a design size, in the same way that 130,000 experts is a design equation. It is not a plan to hire 50 people.
- Funds from sponsorship or pre-sale contracts may be restricted in use; counsel confirms whether they may pay salaries (Funding register DT-071 and the contract administration guide).

## 6. The recruitment page system

### 6.1 Page map (all three languages; routes proposed)

| Page | Purpose | Visibility | Status |
|---|---|---|---|
| Careers hub (existing) | How recruitment works, waves, honesty statement | Public | exists; update after RD1 (B12) |
| Position list | Only positions with status Open, filtered by wave and family | Public | new (B9 data) |
| Position page `/careers/{pos}` | Purpose, duties, required path, score gate, process, "terms at offer stage", apply button (one `btn-peak`) | Public if Open | new |
| Learning path page | Units of the Common Foundation and the position path, progress | Candidate | new (B1, B2) |
| Unit page | Five-minute reading, then 10-question check (80%) | Candidate | new (B1, B3) |
| Path exam page | Cumulative timed exam | Candidate | uses QCM engine (B4) |
| Practical case page | Time-boxed case, upload, reviewer assigned | Candidate | uses `qcm_tasks` |
| My score page | Composite score, component scores, topic feedback, next step | Candidate | new |
| Contact the owner page | Appears only when the gate is met and consent is given; creates a record; states "this is not an offer" | Candidate | new |
| Owner position desk | Register, funding gate, candidates who reached the gate, score sheets, decision | Owner | new (B9) |
| Verification page (existing) | Public masked certificate check | Public | exists |

Every form has CSRF, no inline JavaScript, error messages in the user's language, and an accessible alternative for the timed rounds (B10).

### 6.2 Candidate journey

1. **Discover**: Careers hub, position page, campaign link (UTM).
2. **Register and consent**: identity, language, data notice (DT-041 candidate privacy notice), consent to share the score sheet with the owner.
3. **Verify**: identity and diploma where the position needs them; reference contacts.
4. **Learn**: Common Foundation units, then the position path. Progress is server-side.
5. **Assess**: unit checks, path exam, practical case, structured interview.
6. **Score gate**: composite score is computed (section 7).
7. **Contact the owner**: unlocked only if every condition in section 7.3 holds.
8. **Decision**: owner conversation, terms record, offer letter (lawyer's template), or a respectful decline with feedback.
9. **Onboarding**: probation plan; the certificate is issued or renewed.

## 7. Certification and scoring model

### 7.1 Components (*Proposed policy*)

| Component | What it measures | Instrument | Weight, leadership and specialist posts | Weight, contract authors and reviewers |
|---|---|---|---|---|
| Foundation | Knows W5D method, ethics, platform rules | Common Foundation unit checks, average of best attempts | 10% | 10% |
| Path exam | Knows the position's field | Timed QCM, drawn from a private bank | 30% | 40% |
| Practical case | Can do the work | One unique case marked with a guide by two independent reviewers | 30% | 40% |
| Structured interview | Judgement, communication, integrity | 45-minute interview with scorecard, two panelists | 30% | 10% |
| Verification | Identity, diploma, references | pass or fail, not scored | gate | gate |

`Composite = sum of (component score x weight)`. Each component is 0 to 100.

### 7.2 Thresholds by band

| Band | Minimum composite | Minimum path exam | Minimum practical case | Interview |
|---|---|---|---|---|
| E, D | 85 | 85 | 80 | both panelists at 4 of 5 or above |
| M | 80 | 80 | 75 | 3.5 of 5 |
| S | 75 | 75 | 70 | 3 of 5 |
| O | 70 | 70 | 65 | 3 of 5 |
| C | 75 | 80 | 75 | not required |

A component below its minimum **fails the gate even if the composite is high** (no compensation for a weak core skill). Marks above are proposals and are variables (`qcm_rules.pass_pct`, `hr.gate.*`); the owner sets the final numbers (SD4).

### 7.3 The "contact the owner" gate

All of these must be true, checked by the server when the candidate asks:

- the position status is **Open** and the funding gate is met;
- verification passed; conflict-of-interest declaration signed;
- Common Foundation complete, path complete;
- every component at or above its minimum, composite at or above the band threshold;
- the exam attempt was **not flagged** (timing anomaly, duplicate identity, bank leak);
- the candidate gave consent to share the score sheet.

Then the page shows: *"You have met the conditions for this post. The owner may contact you. This is not an offer and does not promise a job or pay."* The owner receives a card with the score sheet, not the candidate's answers to graded questions.

### 7.4 Certificates

- A **path certificate** is issued when the path exam is passed (existing `Certificate.php`; it needs a service-free Foundation certificate, B5).
- A **position qualification** is not a public certificate: it is an internal record.
- A certificate never states pay, rank or a guarantee. It keeps the existing wording (not a licence, not a diploma).

### 7.5 Anti-fraud and integrity

| Risk | Control |
|---|---|
| Public question banks | B11 first; rotate banks after any leak |
| Impersonation | identity check before the path exam; live webcam or interview with ID at the end |
| Collusion and sharing answers | random draw, shuffled choices, time limits, item analysis for answer clusters |
| Pay-driven fraud (a high pay level attracts fake candidates) | verification gate, rate limits, one application per person per position, disposable-email block, manual review of every candidate who reaches the gate |
| Insider favouritism | scorecards stored; independence rules (B7); owner decision recorded with reason |
| Over-promising | page wording tested; Careers honesty statement on every position page |

## 8. Pay level and the platform's own rules

- **Funding policy**: pay must be funded from lawful sources; no wording that links a contribution to a job or return. Counsel reviews.
- **Honesty**: with 1 developer and 0 certified experts today, the page must not suggest a large team or large revenue. The Careers statement stays.
- **Equity with expert seats**: expert posts use the platform pay variable, far below `S_avg`. Publishing both invites questions; the strategy keeps them separate (staff and leadership posts versus expert seats) and explains the difference as scope of responsibility, never hides it.
- **Market realism**: at this level the owner should expect applications from people with more experience than the position needs; the thresholds use a practical case to avoid score inflation.
- **Taxes and social security**: the accountant sets rates; the platform never computes net pay.

## 9. KPIs (read from the platform, never typed)

| KPI | Definition |
|---|---|
| Applications per Open position | count by position |
| Verification pass rate | passed / started |
| Foundation completion | candidates who finish CF |
| Path exam pass rate by band | compared with the threshold; item analysis |
| Gate-reach rate | candidates who reach the owner gate / registered |
| Time to decision | days from gate to decision |
| Cost per hire | recruitment cost / hires (only from recorded costs) |
| Integrity flags | per 100 attempts |
| Candidate feedback score | optional survey |
| Payroll versus funding | employer cost of Open positions / cash and committed funding |

If a number has no data the page says "no data".

## 10. Build backlog (extends B0 to B12)

| ID | Item | Depends on |
|---|---|---|
| B13 | Owner-only variable `hr.avg_gross_monthly`, `hr.runway_months`, band multipliers, `c_er`; never rendered in public templates; add an `hr.*` lint rule that fails if a number from it appears in content | decision SD1 |
| B14 | Position terms record (owner-only table: position, band, gross, benefits, approved by, valid from) | B9, B13 |
| B15 | Funding gate widget on the position register | B9, B13, B14, Company checklist |
| B16 | Candidate account, consent record, verification workflow | privacy notice |
| B17 | Position page template and Open-position list (no amount) | B9 |
| B18 | Composite score engine with component minimums and per-band thresholds | B3, B4, practical case |
| B19 | Practical case workflow (assign two reviewers, marking guide, independence check) | B7 |
| B20 | Interview scorecard form (two panelists) | none |
| B21 | Score gate and Contact-the-owner request (server check, record, owner notification) | B18, B20 |
| B22 | Owner position desk: candidates at the gate, score sheet, decision log, decline template | B21 |
| B23 | Integrity flags (timing, duplicate identity, answer clustering) | B3 |
| B24 | Pay-band report for the accountant (counts by band, employer cost) | B14 |

Order: **B11, B13, B9, B14, B15, B16, B1, B2, B3, B17, B20, B18, B19, B21, B22, B4, B23, B24, B5, B6, B7, B8, B10**.

## 11. Rollout plan (no dates)

| Phase | Content | Exit gate |
|---|---|---|
| P0 | Decisions SD1 to SD8; counsel and accountant review of pay model; B11 private banks | decisions recorded |
| P1 | Position register, terms record, funding gate (B9, B13 to B15); position pages for **internal** posts only | funding gate shows at least one affordable position |
| P2 | Learning units and unit checks (B1 to B3); Common Foundation | 20 units approved, trilingual |
| P3 | Candidate accounts, verification, scorecards (B16, B20) | privacy notice approved |
| P4 | Scoring and gate (B18, B19, B21, B22) with a **pilot on owner-appointed candidates** (the existing pilot cohort `w0`) | first full run reviewed |
| P5 | Public position pages open for **Open** positions only | integrity review passed |
| P6 | Extend to later waves (RW2 onward), then commercial posts (POS-051 onward) | each wave's exit gate |

## 12. Decisions the owner must make

| ID | Decision | Recommendation |
|---|---|---|
| SD1 | Confirm the figure: is `S_avg` **monthly** gross per employee, in Tunisian dinars? (The annual equivalent is exactly 12 times it, so the figure may have come from an annual number divided by 12.) | Confirm in writing; enter as an owner-only variable |
| SD2 | Employment model per position (employee, independent, contractor, volunteer) | Decide with lawyer and accountant (links RD3) |
| SD3 | Band multipliers (section 4.1) | Adopt as a starting point, review after the first funded wave |
| SD4 | Thresholds (section 7.2) | Adopt; adjust after item analysis |
| SD5 | Show the band letter to candidates at the gate? | Yes, band letter only; amount at offer |
| SD6 | Publish an amount on public position pages? | No; the risk is spam and a reading as a promise |
| SD7 | Runway months for the funding gate | 12 |
| SD8 | Is `S_avg` meant for all 50 positions or only senior posts (E, D, M)? | Senior only is far cheaper and more credible; the annex shows both |
| SD9 | Make the repository private or move banks (RD9) | Before any score counts |

## 13. Risks

| Risk | Effect | Mitigation |
|---|---|---|
| Pay level not funded | Missed payroll, legal exposure | Funding gate; no position opens without it |
| Level read as a promise | Complaints, reputation | wording, no amount on pages, "not an offer" |
| Perceived inequity | Morale | bands, documented policy, review process |
| Public banks | Scores meaningless | B11 |
| High pay attracts fraud | Wasted time | verification, rate limits, manual review |
| Single-person decision | Bias claim | scorecards, two panelists, decision log |
| Tax and social security errors | Penalties | accountant owns the payroll model |

## 14. Revision history

| Version | Date | Change |
|---|---|---|
| 0.1 | 2026-11-30 | First strategy: pay architecture without amounts, page system, scoring, gate, backlog B13 to B24, decisions SD1 to SD9 |
