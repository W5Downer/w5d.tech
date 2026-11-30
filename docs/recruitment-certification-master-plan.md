# W5D Recruitment & Certification Master Plan

| Field | Value |
|---|---|
| Document ID | #148 (added to the documentation list by the second review of the master prompts) |
| Version | 0.1 |
| Date | 2026-11-29 |
| Status | **Draft. Owner Approval Required.** Not published. Employment, fee and contract terms also need review by a Tunisian lawyer and accountant |
| Visibility class | Team (draft). It holds no secret, owner-portal address or personal data. The GitHub repository is public, so treat it as public |
| Responsible owner | W5D Owner |
| Approval authority | W5D Owner |
| Language | English. Section 20 (public announcement) is given in English, French and Arabic |
| Evidence classes | *Verified fact* (cites the file), *Proposed policy*, *Future objective*, *Estimate or assumption*. Every table says which one it is |
| Sources | `config/variables.php`, `config/certification.php`, `config/roles.php`, `src/Qcm.php`, `src/Certificate.php`, `db/migrations/*.sql`, `data/content/pages/{careers,certification}.json`, `docs/prompts-review-and-refined.md` |
| Origin | The owner's idea (read 5 minutes, take a 10-question QCM, repeat, certify) and an AI answer that proposed five recruitment waves. Both are reviewed in section 2 |

Terms used throughout: **ontology layer L0 to L5** and **certification level L1 to L4** are different scales. **RW1 to RW5** are the recruitment waves in this plan. They are not the gate cohorts `W0 to W2` in `config/variables.php`. Position numbers start with **POS-** so they do not clash with certificate codes (`W5D-XXXX-XXXX-XXXX`).

---

## 1. Summary

The owner's idea is sound and fits the platform: **short reading units, a 10-question check after each, an 80% gate to unlock the next unit, then a cumulative exam and a verifiable certificate.** The platform already has the exam and certificate half. It does not have the *reading-unit* half (sequence, unlock, progress, question pools tied to a unit). That part has to be built (section 18).

Seven corrections to the proposal matter most:

1. **"302 documents for every candidate" is not workable.** 302 is 147 numbered documents + 130 service specifications + 25 project charters. None is Approved yet, and many are not learning material. Use three learning categories instead: Common Foundation, Position-Specific, Service-Specific (section 5).
2. **The time estimate is right for its assumptions, but those assumptions are the best case.** 302 units at 5 + 5 minutes is 50 h 20 min, which is 6.29 working days of 8 hours (not 6.25). With the platform's 10-minute round limit, retries and realistic study hours it is 2 to 5 weeks (section 6).
3. **Fifty positions cannot be recruited into an organisation that today has one developer, no certified expert and a legal form still pending.** (The proposal's 47, plus a question author, a question reviewer and a quality reviewer.) The waves are therefore **gate-driven, not calendar-driven**, exactly as `config/variables.php` already says of its own cohorts. Each wave has an entry and exit gate (section 9).
4. **The proposal puts company executives first, but the public Careers page says "we recruit expert team managers first".** One of the two must change. That is decision RD1.
5. **The order has a circular dependency.** Certification needs expert-written question banks, banks need subject experts, and experts are recruited only after certification. This plan adds subject question authors (POS-049) and reviewers (POS-048) before the first expert seats.
6. **Some titles imply things that do not exist or are legally unconfirmed.** "Investor Relations Manager" adds investment vocabulary. "Director of Governance" and the other macro directors have no portal role. "Independent Assessment Reviewer" has no enforced independence in the code.
7. **The first certified professional must be a real outside candidate who passed a graded round.** It must not be the owner, a hand-issued certificate, or a result from the generated placeholder question pool (section 8).

---

## 2. Review of the proposal

| Claim in the proposal | Verdict | What this plan does |
|---|---|---|
| Read 5 minutes, then a 10-question QCM, then the next unit | **Good, partly built.** The 10-question timed QCM is built. Units, sequence and unlock are not | Section 5 and 18 |
| Minimum pass 80%, 8 out of 10 | **Good for unit checks.** But today's certification round for L1 passes at 70%, so a unit gate stricter than the certificate is odd. Random guessing at 8 of 10 with four choices has a probability of about 0.04% (computed), so 8/10 is a real filter | Section 7; decision RD6 |
| "Failed assessment: feedback and retry" | **Needs a rule.** Graded rounds deliberately do not reveal answers, to keep the bank fair. Practice rounds do | Unit checks use topic-level feedback and a fresh random draw (section 7) |
| 302 documents x 5 min = 1,510 min; x 2 = 3,020 min; 50 h 20 min; 6.25 days | **Arithmetic is right; the last step is 6.29 days, not 6.25.** The proposal's own answer already notes this | Section 6 recomputes four scenarios |
| 302 is the document inventory | **Unconfirmed, and not a learning inventory.** It is 147 + 130 + 25 | Section 5.2 |
| Three learning categories (foundation, position, service) | **Good. Adopted** | Section 5 and 16 |
| First certified W5D "post"/professional as a milestone | **Good.** Needs identity, consent and a "who counts" rule | Section 8 |
| Five waves, 47 positions with POS numbers | **Good structure; needs gates, honest status and fixes.** Position numbers P001 to P047 are kept so the owner's references still work | Sections 9 to 14 |
| Wave 4: ten "Expert Team Manager 001 to 010", 100 seats | **One position with ten seats, not ten titles.** 10 managers x span 10 = 100 seats; the span cap is 12. Two reviewers are needed for 100 seats at the 1:50 ratio, which the proposal omits | Section 13 |
| 130 service leaders, 13,000 managers, 130,000 seats | **Correct as design targets** (variables: `leaders_target`, `managers_target`, `experts_target`). Not hiring requirements | Section 15 |
| "Investor Relations Manager" | **Risky vocabulary.** The site says a contribution buys access to a path, not a return, and a lawyer has not confirmed that | Renamed "Funding Relations Manager (title pending legal review)" |
| Announcement text | **Mostly good, but incomplete.** It must say what is true today and that no post is promised | Section 20, three languages |
| "Next: the official Master Plan" | **This document** | |

---

## 3. Facts today

*Verified fact.* Each row cites its source. Quote these from the variable, not from this table.

| Fact | Value | Source |
|---|---|---|
| Services | 130 (5 macro works x 26) | `config/variables.php` `experts.meta_services`, `data/content/services/` |
| Delivery team in Tunisia | **1 developer** (the owner, who also manages the team) | `experts.developers_today = 1`; `/team/` |
| Certified experts | **0** (overridden by the daily roll-up when data exists) | `experts.current` |
| Design equation | 130,000 expert seats (5 x 26 x 1,000), about one manager per 10 seats (design) | `experts.per_service`, `experts.span_design` |
| Span of control | design 10, hard cap 12 | `experts.span_design`, `experts.span_cap` |
| Reviewer load | 1 reviewer per 50 experts | `experts.reviewer_ratio` |
| Gate cohorts | `w0` 5 pilot managers; `w1` 1,000 posts; `w2` 10,000 posts | `waves.*` |
| Legal form | `pending` | `company.legal_form` |
| Certification levels | 4. Public page: L1 Foundations, L2 Practice, L3 Review, L4 Lead. `config/certification.php`: Foundation, Practitioner, Specialist, Lead expert | `data/content/pages/certification.json`, `config/certification.php` |
| QCM rules | per rule: purpose (practice, certification, upgrade), level, question count, minutes, pass %, fee, minimum level, minimum approved tasks, minimum practice score, cooldown, daily limit | `qcm_rules` (owner edits in the portal) |
| Seed pass marks | practice 60%; certification L1 70%; upgrade to L2 75%, L3 80%, L4 85% (all 10 questions, 10 minutes) | `db/migrations/006_affiliate_certification_qcm.sql` (the owner may have changed them) |
| Practice daily cap | 20 rounds per day in the seed rules | same |
| Scoring | one right answer scores; multiple-choice needs the exact set; server-side timer; graded rounds do not reveal answers; practice rounds do (variable `qcm.show_answers_practice`) | `src/Qcm.php` |
| Question banks | 130 files x 40 demo questions (10 per level), plus a generated pool. **Placeholders.** Production target 1,000 per service, to be written by subject experts. Every question needs en, fr and ar text | `data/qcm/`, `docs/qcm-generation-prompt.md`, `Qcm::validate()` |
| Certificates | issued by a passed certification or upgrade round, or by hand by the owner; code `W5D-XXXX-XXXX-XXXX`; valid 24 months; public verification masks the holder's name; revocation exists; one valid certificate per user, service and level | `src/Certificate.php`, `cert.validity_months` |
| Practical evidence | task submissions with approve or reject; rules can require approved tasks | `qcm_tasks`, `min_tasks` |
| Manager selection (public) | apply (10 min), score against a published rubric (5 days), interview (45 min), one-month pilot | `data/content/pages/careers.json` |
| Applicant statuses | received, shortlisted, interview, accepted, declined | `config/resources.php` |
| Portal roles | owner, admin, leader, manager, member, investor, customer, user. Four use the portal; four use account panels | `config/roles.php` |
| Company status checklist | 13 tasks, including registration, tax identifier, bank account, accountant, lawyer, provider contract | `src/CompanyTasks.php` (owner-only) |

*Not built (verified by search):* reading units and unlock sequence; a service-free certificate; any code that sets an applicant to `certified` (the roll-up counts that status, so `experts.current` stays 0 after a certificate unless edited by hand); a macro-scoped role; reviewer independence enforced in data; an exam accommodation rule (for example extra time); the weekly-report approval flow and the 5% sampler.

---

## 4. Design principles

1. **Honest about today.** One developer, zero certified. Positions are *proposed* until the gate opens. No post, salary or income is promised for a seat that does not exist (the Careers page already says this).
2. **Gate-driven, not calendar-driven.** A wave opens when its evidence exists, not on a date.
3. **Reuse before build.** The QCM engine, certificates, verification, manager selection and the Company status checklist already exist. Build only what section 18 lists.
4. **One source for every number.** Seats, ratios and validity come from `config/variables.php`. Pass marks come from `qcm_rules`.
5. **Knowledge is not competence.** A QCM shows what someone knows about a document. Competence needs a practical task and a named reviewer (section 7).
6. **Learn only what is Approved.** A Draft or Proposed policy is never taught as how W5D works.
7. **Independence.** Whoever writes a question or a unit does not approve the exam that uses it. Whoever signs a weekly report is not its only reviewer.
8. **Fair access.** Unit checks and recruitment-linked rounds should not charge candidates (RD8). Exams need an accommodation rule (RD12).

---

## 5. The learning system

### 5.1 One learning cycle

| Step | What happens | Today |
|---|---|---|
| 1 | The candidate opens the next **unit**: one idea, about 1,000 words, about 5 minutes | not built |
| 2 | **Unit check**: 10 random questions from that unit's pool | QCM exists; unit-bound pool not built |
| 3 | **Pass mark 80%** (8 of 10) | rule field exists (`pass_pct`) |
| 4 | Pass: the next unit unlocks. Fail: topic-level feedback, a fresh random draw on retry | unlock and feedback not built |
| 5 | After about every 10 units, a **module test** (20 questions, 80%) | not built as a type; configurable as a rule |
| 6 | **Final cumulative exam** for the path (for example 40 questions, timed) at the pass mark of the level | rule fields exist; the question count and minutes are owner settings |
| 7 | **Practical task** where the position or service needs one (reviewed by a named reviewer) | `qcm_tasks` exists |
| 8 | **Certificate** after every applicable requirement is met | built |

### 5.2 What the "302 documents" really are

*Verified arithmetic.* 147 numbered documents (Prompt B) + 130 service specifications + 25 project charters = **302**. The 130 question-bank specifications (another 130, making 432) are specifications for question writers, not material to read.

| Part | Count | Can it be a learning unit? |
|---|---|---|
| Numbered documents | 147 | Only those that are **Approved** and class Public, Account or Team and describe how W5D works. Legal drafts, financial models, registers, owner-only and Tier 3 "no data yet" reports are not learning material |
| Service specifications | 130 | Yes: each becomes the **first unit of that service's L1 path** (130 units) once Approved |
| Project charters | 25 | Yes: project onboarding units (25), once Approved |

So no candidate needs all 302. A software developer should not study cultural-heritage practice before applying.

### 5.3 Three learning categories (*Proposed policy*)

| Category | Content | Who | Size budget (proposal, owner sets) |
|---|---|---|---|
| **Common Foundation (CF)** | W5D doctrine, ontology, ethics, methodology, trust and honesty rules, how weekly work and certification run | everyone | up to 40 units |
| **Position-Specific (PS)** | what this position does, the tools and procedures it uses | one position family (section 16) | 10 to 30 units |
| **Service-Specific (SS)** | professional knowledge of one service, certification levels L1 to L4, practical tasks | experts, managers, service roles | per service and level (L1 starts with the specification unit) |

A candidate is eligible for a position when **CF is complete, the position's PS path is complete, and any required SS certification is valid.**

### 5.4 The unit standard (*Proposed policy*, becomes document #150)

| Rule | Standard |
|---|---|
| Length | about 1,000 words (5 minutes at 200 words per minute) of one coherent idea; not necessarily a whole document |
| Source | built from an Approved document; the unit records the document and version it came from |
| Languages | en, fr and ar (the QCM validator already requires all three for every question). Three languages triple the writing and review work |
| Questions | a pool of at least **30 per unit** (three times the check) so a retry is not the same ten; each has one explanation |
| Review | written by an author, checked by a different reviewer for accuracy and by a third for clarity |
| Accessibility | plain language, headings, no information carried by colour alone (the site's accessibility page applies) |
| Withdrawal | a unit built from a document that is later Superseded is flagged and re-checked before further use |

Volume for 302 units at 30 questions each: **9,060 questions, each in three languages.** That is the real cost of the design and the reason to build in tiers (CF first).

---

## 6. Time calculation

*Estimate or assumption.* All figures are computed from 302 units. Change the assumptions, not the arithmetic.

| Scenario | Per unit | Total hours | Days at 8 h | Days at 4 focused h |
|---|---|---|---|---|
| A. Owner's assumption: 5 min read + 5 min check, no retries | 10 min | 50.3 h (50 h 20 min) | 6.3 | 12.6 |
| B. As A, with 25% extra time for retries and review | 12.5 min | 62.9 h | 7.9 | 15.7 |
| C. 5 min read + the platform's 10-minute round limit | 15 min | 75.5 h | 9.4 | 18.9 |
| D. As C, with 50% extra time for retries and review | 22.5 min | 113.2 h | 14.2 | 28.3 |

Notes:

- The platform's 10 minutes (`minutes` on each rule) is a **time limit**, not the expected duration. A ten-question check may take less. So A is plausible for the check itself, and C is the safe upper bound.
- A person with other work will not study 8 hours a day for weeks. Four focused hours is more realistic, so plan **2 to 5 weeks** for the whole 302, not 6 days.
- The seed rules cap practice at 20 rounds per day. At 302 checks that alone is at least 15.1 days. Unit checks therefore need their own rule type (section 18).
- A realistic recruit does **not** do all 302. Examples at scenario C (15 minutes a unit), using the size budgets in 5.3:

| Path | Units | Hours | Days at 4 h |
|---|---|---|---|
| CF only (40) | 40 | 10 h | 2.5 |
| Staff position: CF + PS (40 + 20) | 60 | 15 h | 3.8 |
| Manager: CF + manager PS (30) + SS for one service, levels L1 to L2 (40) | 110 | 27.5 h | 6.9 |
| Expert seat: CF + SS for one service, level L1 (20) | 60 | 15 h | 3.8 |

These budgets are proposals. They become real only when the units exist.

---

## 7. Assessment rules and integrity

### 7.1 Rules (*Proposed policy*; the first column is the proposal, the second what the platform does today)

| Rule | Proposal | Today |
|---|---|---|
| Unit check | 10 questions, 80% (8 of 10), a fresh random draw on each attempt | 10-question rounds exist; unit-bound pools and an 80% rule must be configured or built |
| Module test | about every 10 units, 20 questions, 80% | not a rule type yet |
| Final exam for a path | cumulative, timed; pass mark at least the level's certification mark | `qcm_rules` rows for certification and upgrade, marks 70 to 85 in the seed |
| Failed attempt | topic-level feedback ("review the units on X"), cooldown from the rule, a new draw | cooldown and daily limit exist; topic feedback not built |
| Answers shown | practice only, never in graded rounds | built (`qcm.show_answers_practice`) |
| Question types | single answer and exact-set multiple answer; both count as one point | built |
| Practical evidence | required where the position or service needs it, reviewed by a named reviewer, evidence kept | `qcm_tasks` and `min_tasks` exist |
| Higher bar | safety-critical or regulated services (for example structural inspection, clinical, legal advice) need a higher mark, a practical task and human review before any certificate | the owner sets `pass_pct` and `min_tasks` per rule |
| Certificate | only after all applicable requirements are met; never for registration or reading alone | built for a passed certification or upgrade round |

A short QCM shows knowledge of the material. It does not show professional competence, and no certificate may be described as a job guarantee, a diploma or a licence (the platform's own certificate text already says this).

### 7.2 Integrity findings that must be fixed before any graded round counts

*Verified fact.*

1. **The question banks, with answer keys, are in the public repository.** `data/qcm/*.json` has an `answer` field for every question, 130 files are tracked in git, and `raw.githubusercontent.com/.../data/qcm/<service>.json` returns HTTP 200. Today the files are placeholders, so little is lost. **Production banks written by experts must never be committed to a public repository**, and a graded round must not draw from a bank whose answers are public. The site itself does not serve the folder (404). Decision RD9: make the repository private, or keep production banks outside it.
2. **The generated pool is derived from public code and public service files.** Anyone can reproduce its questions and answers. It is a practice aid, not an assessment. Do not use it for the first certified professional (section 8).
3. **Unit pools need the same protection.** Units are public-facing text but their question pools and answers are not.
4. **A certificate currently needs a service.** `certificates.service_slug` is required, so "W5D Foundation" (Common Foundation completed, no service) cannot be issued. Decision RD4.
5. **Nothing records that a certificate means "certified expert".** The roll-up counts `applicants.status = certified`, which no code sets. Decision RD10.
6. **No accommodation rule.** The server timer has a 15-second grace and nothing else. A person needing extra time (disability, language) has no recorded path. Decision RD12.

### 7.3 Question quality (*Proposed policy*)

Each question is written by an author, checked for accuracy by a second person who did not write it, and tagged to one unit. The author must not be on the panel that signs the exam that uses it. Every question has en, fr and ar text (the validator enforces this) and an explanation. A question that more than a set share of candidates miss is reviewed for ambiguity. Banks are versioned, and a change never alters a round already in progress (the engine snapshots questions into the attempt).

---

## 8. Milestone: the first certified W5D professional

### 8.1 Definition (*Proposed policy*; owner approves, RD11)

The **First Certified Professional** is the first person **other than the owner or an employee of W5D with a stake in the result**, who:

1. verifies their identity through the platform's applicant verification;
2. completes the Common Foundation path;
3. passes a **graded** certification round from a bank whose answers are **not public** (section 7.2);
4. completes any required practical task, reviewed by a named reviewer;
5. receives a certificate issued by the platform (not by hand);
6. has **given written consent** to be named.

A certificate issued by hand by the owner, or a pass in the placeholder or generated pool, **does not count**. If it were counted, the first public proof of the certification system would be a result nobody could verify.

### 8.2 What the record holds

Verified identity, certification level (use "certification level L1" until RD5 settles the names), the learning path completed, the result, certificate code, date, expiry (24 months), and the reviewer's name. The public verification page already shows only a masked name, the service, the level and the dates.

### 8.3 Announcement

Publish only after the certificate is issued, verified by someone other than the issuer, and consent is on file. The statement says what happened and what it does not mean: it is a certificate of a tested level of knowledge; it is not a job, a salary or a promise of work. Update the `experts.current` figure only through the roll-up, never by hand.

---

## 9. Wave principles and gates

*Proposed policy.* A wave is **a group of positions that opens when its entry gate is met and is judged complete by its exit gate.** There are no dates. The platform's own gate cohorts (`waves.w0`, `w1`, `w2`) are the same idea for expert seats; RW4 and RW5 connect to them (section 13).

| Gate type | Rule |
|---|---|
| **Entry gate** | evidence that the previous wave worked, and that the roles can be paid or contracted lawfully |
| **Exit gate** | what must exist, and be tested, before the next wave opens |
| **Status of every position** | *Proposed* until the owner opens it. Then *Open*, *Filled*, *Held by owner*, *Combined*, *Outsourced*, or *Closed*. Nothing else |
| **Employment terms** | "Not provided by owner" until decided (RD3). The plan never states salary, fee, income or a guarantee |
| **Company readiness** | no position involving pay is opened until the Company status checklist shows the legal registration, tax identifier, bank account, accountant and lawyer as confirmed (these are owner-only tasks in the portal) |
| **Public wording** | public pages say "we are recruiting for X" only when X is *Open*, and always "we do not promise a post" (the Careers page already says it) |

Conflict with the live Careers page: it says **expert team managers are recruited first**. This plan opens staff and leadership positions earlier. Both can be true only if the early positions are filled by the owner's appointment, contract or volunteers, not public recruitment. Decision RD1.

---

## 10. RW1: Founding and platform team

*Proposed.* **Objective:** the core team that builds the learning units and question banks, runs certification and prepares recruitment.

**Entry gate.** The owner approves this plan; the Company status checklist is understood (which tasks are open); the owner decides RD3 (employment model).
**Exit gate.** Common Foundation units exist and are Approved; unit-check and final-exam rules work end to end in a sandbox; a production question bank for Common Foundation exists outside the public repository; the owner can run a graded round.
**Minimum start (proposal):** four roles do the work of the whole wave: Learning & Certification Director (POS-006), Instructional Designer (POS-007), QCM & Assessment Specialist (POS-008), Software Developer (POS-005, today the owner). The other eight positions follow when their work exists.

| Position | Title | Purpose (one line) | Portal role today | Learning path |
|---|---|---|---|---|
| POS-001 | Executive Director | Accountable for strategy, approvals and external representation. Held by the owner today | owner | CF |
| POS-002 | Chief Operating Officer | Runs weekly operations, hiring flow and reporting | admin | CF + Operations |
| POS-003 | Chief Technology Officer | Owns the platform, security, backups and releases. Held by the owner today | owner or admin | CF + Platform |
| POS-004 | Senior Software Developer | Builds and reviews platform changes under the quality gate | none yet (developer is not a portal role) | CF + Platform |
| POS-005 | Software Developer | Builds platform features and tests | none yet | CF + Platform |
| POS-006 | Learning & Certification Director | Owns units, banks, rules, exams and certificate integrity | admin | CF + Learning |
| POS-007 | Instructional Designer | Turns Approved documents into five-minute units | admin (content) | CF + Learning |
| POS-008 | QCM & Assessment Specialist | Writes and checks question pools, analyses results, protects banks | admin (QCM) | CF + Learning |
| POS-009 | Expert Recruitment & Verification Officer | Runs applications, identity and diploma checks, interviews | admin (applicants, verification) | CF + Recruitment |
| POS-010 | Project & Operations Coordinator | Tracks work, deadlines and weekly reports | admin or leader | CF + Operations |
| POS-011 | Quality Assurance & Documentation Officer | Maintains the document library and checks claims against sources | admin | CF + Quality |
| POS-012 | Finance & Administration Officer | Invoices, payments, records. Needs the accountant's rules first | admin (billing) | CF + Finance |

Several titles can be one person or an outside provider at first. A person who writes a question (POS-008) must not be the only person who signs the exam (POS-006 or an independent reviewer).

---

## 11. RW2: Five-domain leadership

*Proposed.* **Objective:** one accountable lead for each macro work to set professional requirements and propose the first pilot services.

**Entry gate.** RW1 exit gate met; the layer assignment and the service lists per macro work are confirmed by the owner.
**Exit gate.** For each macro work: a short professional-requirements note for each pilot service and an Approved SS path outline.
**Platform note.** No role is scoped to a macro work today. A director can use the existing `leader` role, but it sees every macro work. Scoping is a build item (section 18, B8) and a decision (RD13).

| Position | Title | Purpose | Macro work (services) |
|---|---|---|---|
| POS-013 | Director of Cultures & Humanities | Sets requirements for the 26 services, proposes pilots | Cultures / Humanities (#001 to #026) |
| POS-014 | Director of Built Environment | same | Built Environment (#027 to #052) |
| POS-015 | Director of Sciences | same | Sciences (#053 to #078) |
| POS-016 | Director of Governance | same | Governance (#079 to #104) |
| POS-017 | Director of Technology | same | Technology (#105 to #130) |

---

## 12. RW3: Service portfolio, certification and question authors

*Proposed.* **Objective:** prepare selected pilot services for real delivery and make certification trustworthy before experts are recruited. The original proposal had no authors or subject reviewers; without them the question banks stay placeholders (the circular dependency in section 1). POS-048 and POS-049 are added here.

**Entry gate.** RW2 exit gate met; at least one pilot service chosen per macro work that has a director.
**Exit gate.** For each pilot service: an Approved specification unit, a reviewed production question bank for at least certification level L1 (kept outside the public repository), an Approved practical task, and a named independent reviewer.

| Position | Title | Purpose | Portal role today |
|---|---|---|---|
| POS-018 | Service Portfolio Manager, Cultures & Humanities | Prepares pilot services for delivery, tracks readiness | leader |
| POS-019 | Service Portfolio Manager, Built Environment | same | leader |
| POS-020 | Service Portfolio Manager, Sciences | same | leader |
| POS-021 | Service Portfolio Manager, Governance | same | leader |
| POS-022 | Service Portfolio Manager, Technology | same | leader |
| POS-023 | Certification Examination Coordinator | Schedules and runs graded rounds, handles accommodations | admin |
| POS-024 | Independent Assessment Reviewer | Reviews practical evidence. Independent means not the author or the candidate's manager (not enforced in code, B7) | none yet |
| POS-025 | Certification Quality Auditor | Audits samples of certified results and banks. Must not be in the exam chain | none yet |
| POS-026 | Expert Onboarding Coordinator | Takes certified people into teams | admin or leader |
| POS-027 | Professional Development Coordinator | Maintains paths, recertification and re-sits | admin |
| POS-048 | Subject Question Reviewer (per service, contract) | Checks accuracy of questions written by an author. Not the author | none yet |
| POS-049 | Subject Question Author (per service, contract) | Writes questions and explanations in the subject. Qualified in the subject | none yet |

Dedicated service leaders (up to 130) are recruited only when a service is ready to operate.

---

## 13. RW4: First certified expert teams

*Proposed.* **Objective:** the first working teams that deliver supervised work.

**One position, ten seats.** The original proposal listed "Expert Team Manager 001 to 010" as ten titles. It is **one position (Expert Team Manager) with numbered seats POS-028 to POS-037.** Each manager leads about 10 experts (variable `experts.team_size`, design 10, hard cap 12).

**Two steps, tied to the platform's own pilot cohort:**

| Step | Managers | Expert seats at span 10 | Reviewers needed at 1:50 |
|---|---|---|---|
| RW4a (the variable `waves.w0`) | 5 pilot managers | 50 | 1 |
| RW4b | 10 managers | 100 | 2 |

The proposal's figure of 100 seats corresponds to RW4b. Decision RD2 confirms whether RW4a comes first. **Gate** for the larger step: the pilot month (the Careers page process) was reviewed.

**Entry gate (RW4a).** RW3 exit gate met for at least one pilot service; the weekly-report approval flow and the independent-review rule are built (they are not today, section 18, B6 and B7); the first certified professional (section 8) exists.
**Exit gate (RW4b).** At least 4 consecutive weekly reports submitted and approved by someone other than the signer; a sampled quality check completed; no certificate issued from a public bank.

| Position | Title | Purpose | Portal role |
|---|---|---|---|
| POS-028 to POS-037 | Expert Team Manager (seat 001 to 010) | Turns the service rubric into weekly work, reviews and signs the report | manager |
| POS-050 | Quality Reviewer (about 1 per 50 experts; added by this review) | Independent review of delivered units | none yet |

**Targets, not hires.** 10 managers and 100 expert seats are recruitment **targets**. Today there are zero. Seats are distributed across the pilot services by real project demand, and the platform's existing rule applies: a post is created as certified headcount and funded capacity grow.

---

## 14. RW5: Commercial and institutional expansion

*Proposed.* **Objective:** turn the first teams into a sustainable service network.

**Entry gate.** RW4b exit gate met; the legal form is decided (`company.legal_form` no longer `pending`); the lawyer and accountant have reviewed the commercial, subscription and refund terms (the platform has no order refund workflow, and the funding wording is not yet confirmed by counsel).
**Exit gate.** A repeatable path from client request to contract, milestones and acceptance, using the engagements, milestones and contracts that exist; first verified revenue entered by the owner.

| Position | Title | Purpose | Note |
|---|---|---|---|
| POS-038 | Director of Business Development | Owns the client pipeline | |
| POS-039 | Institutional Partnerships Manager | Universities, ministries, associations | |
| POS-040 | Client Relations Manager | Looks after active clients | uses customer panel |
| POS-041 | Project Acquisition Manager | Wins projects | |
| POS-042 | Commercial Proposal Manager | Writes quotes with the published pricing function | no hard-coded prices |
| POS-043 | **Funding Relations Manager** (title pending legal review) | Sponsorship and pre-sale relations | **renamed from "Investor Relations Manager"**; the site says a contribution buys access to a path, not a return, and counsel has not confirmed it (RD7) |
| POS-044 | Subscription & Financial Operations Manager | Plans, invoices, reconciliation | needs the refund workflow (not built) and the accountant's rules |
| POS-045 | Communications & Public Relations Manager | Public statements, corrections | follows the editorial and corrections policies |
| POS-046 | Data & Performance Analyst | Roll-ups, KPI definitions | must report "no data" where there is none |
| POS-047 | Internal Compliance Manager | Policies, audits, data rights | needs counsel's list of obligations |

These roles are recruited only as the related workflow is lawful and ready.

---

## 15. Long-term expansion (design capacity, not hiring)

*Verified fact* for the equation, *Future objective* for everything else. These come from `config/variables.php` and the API's `design_targets`. Quote them from the variable.

| Level | Design capacity | How it is derived |
|---|---|---|
| Macro works | 5 | fixed |
| Services | 130 | 5 x 26 |
| Dedicated service leaders | up to 130 | one per service (`leaders_target`) |
| Expert team managers | up to 13,000 | 100 per service (`managers_per_service`) x 130 |
| Expert seats | up to 130,000 | 1,000 per service (`per_service`) x 130 |
| Reviewers | up to 2,600 | 1 per 50 experts (`reviewer_ratio`) |

Not a staffing figure, not a promise of a post. Today: 1 developer, 0 certified experts. The public gate cohorts are `w0` (5 pilot managers), `w1` (1,000 posts) and `w2` (10,000 posts). Each is opened by evidence (certified headcount and funded capacity), not by date, and the same rule governs later recruitment. RW4a and RW4b in this plan sit **inside `w0`**: after RW4b the next step is the `w1` cohort.

---

## 16. Learning paths by position family

*Proposed policy.* Every path starts with Common Foundation (CF). The size budgets are proposals until the units exist (section 5.4).

| Path code | Applies to | Contents beyond CF | Practical evidence | Final exam |
|---|---|---|---|---|
| **CF** | everyone | doctrine, ontology (the public parts), ethics, methodology, trust and honesty rules, how weekly work and certification run | none | 40 questions across CF, 80% |
| **PL-Platform** | POS-003 to POS-005 | security rules, quality gate (lint, i18n, tests), content model, deployment, backups | a reviewed change merged under the gate | 20 questions, 80% |
| **PL-Learning** | POS-006 to POS-008, POS-027, POS-048, POS-049 | unit standard, question-writing standard, bank protection, accessibility, exam rules | write and have reviewed one unit and a 30-question pool | 20 questions, 80% |
| **PL-Operations** | POS-002, POS-010, POS-023, POS-026 | weekly cycle, reports, exceptions, sampling method (when built), reviewer independence | run one simulated weekly cycle | 20 questions, 80% |
| **PL-Recruitment** | POS-009 | application scoring rubric, identity and diploma verification, data rights | score three sample applications against the rubric | 20 questions, 80% |
| **PL-Quality** | POS-011, POS-025, POS-050 | claim register, corrections policy, audit sampling | audit one page against its sources | 20 questions, 80% |
| **PL-Finance** | POS-012, POS-044 | invoicing, payments, plans, refund rules (only after the accountant sets them) | reconcile a test month | 20 questions, 80% |
| **PL-Commercial** | POS-038 to POS-043, POS-045 | published pricing function, funding wording limits, proposals, client journey | write one quote with the published pricing function and no hard-coded price | 20 questions, 80% |
| **PL-Compliance** | POS-046, POS-047 | privacy and data rights, ads policy, record keeping | produce one data-rights response | 20 questions, 80% |
| **PL-Leadership** | POS-001, POS-013 to POS-022 | portfolio, approval gates, decisions the owner keeps | write a one-page requirements note for one service | 20 questions, 80% |
| **PL-Manager** | POS-028 to POS-037 | rubric to weekly assignments, review and sign-off, span of control, the honest-report rule | the pilot month (Careers page process) | 30 questions, 80% |
| **SS-L1 to SS-L4** | experts, managers, service roles | one service at a time: L1 Foundations (vocabulary, evidence rules, boundary) up to L4 Lead (method, risk, sign-off) | tasks per level (`min_tasks`) | the platform's certification or upgrade rule for that level |

Certification levels use the platform's pass marks: the seed rules are 70% for L1 certification and 75, 80, 85% for upgrades to L2, L3, L4. The owner sets them in the portal. The plan never lowers a mark below the platform's.

---

## 17. Certification criteria and recruitment targets

### 17.1 Eligibility for a position (*Proposed policy*)

| Position kind | Requirements |
|---|---|
| Staff and leadership (RW1, RW2, RW3, RW5) | verified identity; CF complete; the position's PL path complete; the interview or practical task named in the position; reference checks as the owner decides; conflict-of-interest declaration |
| Expert Team Manager | the public selection process (apply, score against the rubric, 45-minute interview, one-month pilot) **plus** CF, PL-Manager and a valid certification level L2 or above in the service the team will deliver (RD5 settles the name) |
| Expert seat | verified identity and diploma where the service requires it (the eligibility check already uses diploma level and field); CF; SS-L1 certificate valid in that service; then L2 to L4 as the work demands |
| Question author or reviewer | proven subject qualification; PL-Learning; a declaration that they are not a candidate in the same service |

A certificate or a completed path **never creates a right to a post.** It makes the person eligible when a seat exists and is funded.

### 17.2 Recruitment targets (design and gates, not hires)

| Wave | Positions | Seats or heads (proposal) | Gate to open |
|---|---|---|---|
| RW1 | POS-001 to POS-012 | 12 positions. Start with 4 roles, some held by the owner or outsourced | plan approved; employment model decided |
| RW2 | POS-013 to POS-017 | 5 directors | RW1 exit gate |
| RW3 | POS-018 to POS-027, POS-048, POS-049 | 12 positions (authors and reviewers per pilot service, on contract) | RW2 exit gate |
| RW4a | POS-028 to POS-032 | 5 managers, about 50 expert seats | RW3 exit gate; weekly-report approval and independence rule built; first certified professional exists |
| RW4b | POS-033 to POS-037, POS-050 | 10 managers in total, about 100 expert seats, 2 quality reviewers | RW4a pilot month reviewed |
| RW5 | POS-038 to POS-047 | 10 positions | RW4b exit gate; legal form decided; lawyer and accountant review |

**Totals:** 50 numbered positions (POS-001 to POS-050), of which the proposal listed 47. The count of people is lower because several are combined, outsourced, held by the owner or on contract.

### 17.3 How the plan is measured (*Proposed*; every figure is read from the platform, never typed)

Learning: units published, units Approved, share of units with a 30-question reviewed pool, average first-attempt pass rate per unit, share of units over a "too hard" threshold set by the owner.
Certification: graded rounds taken, passes, certificates issued, revoked, expiring in 60 days (the account page already prompts), accommodation requests granted.
Recruitment: applications per position, scored, interviewed, accepted, pilots started, and reasons declined.
Honest reporting: any metric with no data is shown as "No data yet", never as zero.

---

## 18. What has to be built (and what does not)

*Verified against the repository on 2026-11-29.* Items marked **reuse** need configuration only.

| # | Item | Status | Notes |
|---|---|---|---|
| B0 | 10-question timed QCM, pass mark, cooldown, daily limit, fee, minimum requirements | **reuse** | `qcm_rules`, `Qcm.php` |
| B0 | Certificates, masked public verification, revocation, 24-month validity, re-certification prompt | **reuse** | `Certificate.php` |
| B0 | Manager application form and scoring, applicant statuses, campaigns table, Company status checklist | **reuse** | `manager_applications`, `campaigns`, `CompanyTasks.php` |
| B1 | Learning unit content type (id, source document and version, language texts, status, owner) | not built | new table or content folder; trilingual; Approved-only |
| B2 | Progress and unlock sequence per candidate and path | not built | new table; server-side, not browser-side |
| B3 | Unit-bound question pools and a "unit check" rule type (10 of at least 30, 80%, own daily limit, free) | not built | the engine draws by service and level, not by unit |
| B4 | Module test, final cumulative exam by path, topic-level feedback after a fail | not built | graded rounds must still not reveal answers |
| B5 | Define "certified expert" and connect certificates to `applicants.status` and the roll-up; optional service-free Foundation certificate | not built | RD4 and RD10; legal wording of the certificate unchanged |
| B6 | Weekly-report submit and approve | not built | needed before RW4a |
| B7 | Independence rules in the data layer (author is not the approver; reviewer is not the signer; exam author is not on its panel) | not built | needed before RW4a |
| B8 | Macro-scoped portal role | not built | RD13; today the `leader` role sees all five |
| B9 | Position register screen (POS number, wave, gate, status Proposed/Open/Filled/Held/Combined/Outsourced/Closed) | not built | owner-only; the `campaigns` table does not hold this |
| B10 | Exam accommodation (extra time, recorded reason) | not built | RD12 |
| B11 | Private storage for production question banks (outside the public repository, or a private repository) | not built | RD9 |
| B12 | Public Careers page text updated to match the approved wave order | content | only after RD1 |

Every build item follows the standing rules: tri-lingual strings, CSRF on every POST, no hard-coded prices, one primary button per section, `php bin/lint.php` at 0 violations, `python3 tests/i18n.py` green, `bash tests/production.sh` ALL GREEN.

Suggested build order, each step independently useful: **B11 and B1** (protect and write the content), then **B2 and B3** (the learning loop), then **B5 and B9** (make a certificate count and track the positions), then **B4**, then **B6 and B7 and B10** (before any RW4a seat), then **B8**.

---

## 19. Recruitment process (reuse the public one)

*Verified fact* for the manager process on the Careers page; *Proposed* for the rest.

1. **Apply** (about 10 minutes): the existing form for managers; a short equivalent for other positions once they are Open.
2. **Score** against a published rubric within 5 days; the score is shown to the reviewer and not hidden from the candidate.
3. **Learn and pass**: CF, the position's path, and the exam.
4. **Interview** (45 minutes) about one real weekly report the person would sign (managers) or a work sample (others).
5. **Pilot**: one month with a small team, reviewed before any larger responsibility.
6. **Decide**: accepted, declined or held, with the reason recorded. **No post is promised** and no salary is stated for a seat that does not exist (the Careers page already says so).

Data handling: the existing privacy and data-rights pages apply; identity documents are verified, not published; the first certified professional is named only with written consent.

---

## 20. Public announcement: draft

*Draft. Publish only when RW1 positions are Open, and only after the owner approves the wording. Do not publish before the legal and funding wording is confirmed where it applies.*

**English**

> **W5D: first recruitment wave**
> W5D is preparing a structured programme of 130 professional services in five macro works: Cultures & Humanities, Built Environment, Sciences, Governance and Technology.
> We are starting small and in order. Today W5D is run by its founder in Tunisia, with one developer and no certified expert yet. Our first step is to build the learning units, the question banks and the certification process, and to recruit the few people who will help build them.
> Candidates will learn through short reading units, each followed by a ten-question check, then a final assessment. A certificate shows a tested level of knowledge. It is not a job, a salary or a promise of work, and we do not promise a post.
> The design capacity of up to 130,000 expert seats is a target for the future, not a statement of current staffing.

**Français**

> **W5D : première vague de recrutement**
> W5D prépare un programme structuré de 130 services professionnels répartis en cinq macro-œuvres : Cultures et Humanités, Environnement bâti, Sciences, Gouvernance et Technologie.
> Nous commençons modestement et par étapes. Aujourd’hui, W5D est dirigée par son fondateur en Tunisie, avec un développeur et aucun expert certifié pour l’instant. Notre première étape consiste à construire les unités d’apprentissage, les banques de questions et le processus de certification, et à recruter les quelques personnes qui nous aideront à le faire.
> Les candidats apprendront par de courtes unités de lecture, chacune suivie d’un contrôle de dix questions, puis d’une évaluation finale. Un certificat atteste un niveau de connaissances vérifié. Il ne constitue ni un emploi, ni un salaire, ni une promesse de travail, et nous ne garantissons aucun poste.
> La capacité de conception de 130 000 postes d’experts au maximum est un objectif futur, et non une description des effectifs actuels.

**العربية**

> **W5D: موجة التوظيف الأولى**
> تُعدّ W5D برنامجًا منظّمًا من 130 خدمة مهنية ضمن خمسة أعمال كبرى: الثقافات والإنسانيات، والبيئة المبنية، والعلوم، والحوكمة، والتكنولوجيا.
> نبدأ بخطوات صغيرة ومتتابعة. اليوم يديرها مؤسسها في تونس، بمطوّر واحد ودون أي خبير معتمد حتى الآن. خطوتنا الأولى بناء وحدات التعلّم وبنوك الأسئلة وعملية الاعتماد، واستقطاب القلّة الذين سيساعدون في ذلك.
> سيتعلّم المرشحون عبر وحدات قراءة قصيرة، تتبع كلًّا منها مراجعة من عشرة أسئلة، ثم تقييم نهائي. تُثبت الشهادة مستوى معرفة جرى اختباره. وهي ليست وظيفة ولا راتبًا ولا وعدًا بعمل، ولا نَعِد بمنصب.
> إن الطاقة التصميمية البالغة حتى 130,000 مقعد للخبراء هدفٌ مستقبلي، وليست وصفًا للعاملين اليوم.

Before publishing, the numbers in the text (one developer, no certified expert) must be read from the variables on the day, because they change.

---

## 21. Risks

| Risk | Why it matters | Control |
|---|---|---|
| Question banks with answers in a public repository | Graded results become meaningless | B11, RD9; no first-certified claim until fixed |
| Recruiting before the company can lawfully pay or contract | Obligations without a legal entity | Company readiness gate (section 9) |
| Candidates read a wave list as a job offer | Misleading, possible complaints | "Proposed" status, "we do not promise a post", Position Register |
| A QCM taken as proof of competence | Over-claiming | practical task, named reviewer, certificate wording unchanged |
| Writing 9,060 questions in three languages | Volume exceeds capacity | build Common Foundation first, then pilot services only |
| Conflicts of interest in exam chain | Weak assurance | B7 and the author-is-not-approver rule |
| Dependence on the owner for every role | Single point of failure (today the owner is the whole delivery team) | RW1 gate; document handover; named deputies |
| Investment vocabulary in titles or announcement | The site's own position is that a contribution is access to a path, not a return | RD7; counsel's review |
| Gate cohorts and recruitment waves confused | Two scales with similar names | RW names; section 15 explains |
| Accessibility of exams | Excludes capable candidates | B10, RD12 |

---

## 22. Decisions the owner needs to make

| # | Decision | Recommendation |
|---|---|---|
| RD1 | The public Careers page says managers are recruited first. Do RW1 to RW3 positions open publicly, or are they filled by appointment, contract or volunteers first? | Fill RW1 to RW3 by appointment or contract; keep public recruitment for managers; change the Careers wording only when a position is Open (B12) |
| RD2 | Does RW4 start with 5 pilot managers (the existing `w0` cohort) before 10? | Yes: RW4a (5) then RW4b (10) |
| RD3 | Employment model per wave: employee, independent professional, volunteer, contractor | Decide with the lawyer and accountant before any position is Open; the plan states no pay |
| RD4 | Create a service-free "Foundation" certificate? | Yes, with clear wording that it is not a licence; build B5 |
| RD5 | Which certification level names are official: Foundations / Practice / Review / Lead (public page) or Foundation / Practitioner / Specialist / Lead expert (config)? | One set everywhere; the public page is what readers see, so use it and update the config |
| RD6 | Unit-check pass mark: 80% (proposal) against the platform's 70% L1 certification mark | Keep 80% for unit checks and the platform's marks for certification; the unit check is a learning gate |
| RD7 | Title of POS-043 and any wording that suggests investment | Keep "Funding Relations Manager" until counsel confirms terminology |
| RD8 | Are unit checks and recruitment-linked rounds free for candidates? | Free, so cost does not decide who may apply; fees (if any) only for later levels, and the maximum price rule applies |
| RD9 | Public repository and question banks | Make the repository private, or keep production banks in a private repository and load them at deploy time |
| RD10 | Definition of "certified expert" for `experts.current` | Valid certification level L1 or above in at least one service **and** a verified identity; counted through the roll-up only |
| RD11 | First Certified Professional definition (section 8.1) | Adopt as written |
| RD12 | Exam accommodation rule | Documented extra-time option with a recorded reason, granted by the examination coordinator |
| RD13 | Macro-scoped role for directors | Build a macro scope on the existing `leader` role (B8) |
| RD14 | Common Foundation unit budget (up to 40) and the per-position budgets (10 to 30) | Start with 20 CF units and expand |
| RD15 | Languages for units | en, fr, ar for Common Foundation and public paths; English first for staff paths if the owner accepts a staged translation |

---

## 23. Revision history and next documents

| Version | Date | Change | Status |
|---|---|---|---|
| 0.1 | 2026-11-29 | First draft from the owner's idea and the AI answer, reviewed against the repository | Draft; Owner Approval Required |

Next, in this order: **#150 Learning Unit Standard** (from section 5.4), **#149 Position Register** (generated from sections 10 to 14), the **Common Foundation unit list** (owner chooses the first 20 units from Approved documents), and the **job descriptions** for the first four RW1 roles. Job descriptions are not included here on purpose: duties, pay and contract terms depend on RD3 and need the lawyer and the accountant. Do not publish this plan as a job offer.
