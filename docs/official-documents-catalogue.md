# W5D Official Documents Catalogue

| Field | Value |
|---|---|
| Document ID | #153 (proposed) |
| Version | 0.2 |
| Date | 2026-12-02 |
| Status | **Draft. Owner Approval Required.** A catalogue of candidates; no document in it is approved, and none may be used before its review gate closes |
| Visibility class | Team. Holds no secret, no owner-portal address, no personal data, no amount |
| Generated from | `tools/docgen/official_documents.py` (also writes `config/documents.php`, which feeds the owner dashboard screen *Official documents*) |
| Replaces | The document-type tables of `docs/missing-posts-and-document-types.md` (sections 6 to 9 stay there for history; IDs DT-001 to DT-099 are unchanged) |

## 1. What this is

The platform stores every official document as **Markdown files in a directory tree**, with a **URL alias** per document, written and managed from the owner dashboard (menu *Official documents*), shown on the site through Blade views, components and widgets, and protected by a per-document **access level**. This catalogue is the list of documents that should exist. In the dashboard each row has a *Create skeleton* button that writes the three language files with the standard headings (Prompt B, section 3).

| Concept | Rule |
|---|---|
| File | `storage/documents/<directory>/<file>.<en\|fr\|ar>.md`, written by the dashboard, **never in git**. Public seeds (if any) live in `data/documents/` and the lint refuses a restricted document there |
| URL alias | `/documents/<directory>/<file>/` by default, or the `alias:` of the front matter. A `.md` suffix serves the raw Markdown to people allowed to read it |
| Languages | `en`, `fr`, `ar` (right-to-left). The site language chooses the file; a missing language falls back to English and says so. Public, account and customer documents need all three; internal documents may be English only (decision D7) |
| Access levels | **Public**, **Account** (any signed-in account, for example a candidate), **Customer**, **Team** (staff roles), **Owner**. Optional `roles:` narrows it to named roles. Below Team level, only *Approved* or *Published* files are shown; a file the viewer may not read answers 404 (Account level asks to sign in) |
| Statuses | Draft, Review, Owner Approval Required, Approved, Published, Superseded, Archived. Staff can set the first three; only the owner sets the rest |
| Review gate | A document marked *lawyer*, *lawyer (mandatory)*, *accountant*, *broker* or *DPO* cannot be Approved until the reviewer name and date are recorded (`legal_review: done`) |
| Rendering | Markdown to typed blocks (`src/Markdown.php`), then widgets `blocks/doc/*` and components `doc-meta`, `doc-badge`, `doc-toc`. Money is written as a variable such as `{{ money.base_week|money }}`; pay tokens `{{ hr.* }}` are rejected |
| History | Every save keeps the previous text under `storage/documents/.versions/`; the editor can reload an older version |

## 2. Honesty rules for every document

- Facts today: **1 developer (the owner), 0 certified experts**; 130,000 is a design equation; the 130 services are designs. No document may say or imply otherwise.
- Use only facts in the repository or the owner's records. What is missing is written **"Not provided by owner"** (fr: *Non fourni par le propriétaire*, ar: *لم يقدّمه المالك*). Never invent a registration number, address, date, price, law article or reviewer.
- Laws named below were found in the round-8 research and are **starting points for counsel**, not legal advice. Each is marked *to be confirmed by counsel*.
- No promise of a job, pay, income, return or certification result.

## 3. Legal bases named in this catalogue (to be confirmed by counsel)

| Code | Basis |
|---|---|
| ECOM | Law 2000-83 on electronic exchanges and commerce (seller information, confirmation, withdrawal, e-signature) |
| CONS | Law 92-117 on consumer protection (loyalty of transactions, information, warranty) |
| DATA | Organic Law 2004-63 on personal data protection (INPDP declaration or authorisation, transfers abroad, destruction after retention) |
| TRAIN | Law 2008-10 on vocational training and the cahier des charges for private training structures |
| RNE | Law 2018-52 on the National Register of Enterprises |
| STARTUP | Startup Act (Law 2018-20) label application |
| LABOUR | Labour Code and the collective agreement that applies to the activity |
| SARL | Commercial Companies Code (SARL formation file: statutes, bank deposit certificate, partner and manager identity) |


## 4. A. Commercial and sales

| ID | Document | Description | Access | Owner (position) | Review | Languages | Basis | Path |
|---|---|---|---|---|---|---|---|---|
| DT-001 | Ideal customer profile | Who W5D serves first, by sector, size and need; who it does not serve. | Team | Chief Commercial Officer | No | EN | - | `commercial/ideal-customer-profile` |
| DT-002 | Lead qualification criteria | Score and rules deciding which enquiries get a call; includes disqualifiers. | Team | Lead Qualification Rep. | No | EN | - | `commercial/lead-qualification-criteria` |
| DT-003 | Sales pipeline stage definitions | Stages, entry and exit criteria, probability rule (none invented), required evidence per stage. | Team | Sales Operations | No | EN | - | `commercial/sales-pipeline-stage-definitions` |
| DT-004 | Sales playbook | Call flow, discovery questions, honest-answer rules (what we cannot yet deliver). | Team | Account Executive lead | No | EN | - | `commercial/sales-playbook` |
| DT-005 | Objection and honest-answer guide | Approved answers about 1 developer, 0 certified experts, design capacity versus real capacity. | Team | Chief Commercial Officer | Lawyer | EN | - | `commercial/objection-and-honest-answer-guide` |
| DT-006 | Service sheet (one-pager) per service, template | Standard sheet for each of the 130 services: scope, inputs, outputs, evidence level, status of expert coverage. | Public | Pre-Sales Consultant | No | EN FR AR | - | `commercial/service-sheet-per-service-template` |
| DT-007 | Quote template | Uses the published pricing function; amounts come from variables; validity period; assumptions. | Customer | Pricing & Offer Manager | Lawyer | EN FR AR | - | `commercial/quote-template` |
| DT-008 | Proposal template | Problem, approach, deliverables, team, schedule, price tokens, acceptance. | Customer | Commercial Proposal Manager | Lawyer | EN FR AR | - | `commercial/proposal-template` |
| DT-009 | Statement of work template | Deliverables, acceptance criteria, change control, assumptions, client duties. | Customer | Account Executive | Lawyer | EN FR AR | - | `commercial/statement-of-work-template` |
| DT-010 | Master services agreement | General commercial terms for repeat clients. | Customer | Contract Manager | **Lawyer (mandatory)** | EN FR AR | - | `commercial/master-services-agreement` |
| DT-011 | Service level agreement | Response and delivery targets that the platform can actually measure. | Customer | Customer Success Manager | **Lawyer (mandatory)** | EN FR AR | - | `commercial/service-level-agreement` |
| DT-012 | Order form | Short signed form linking a quote to the master agreement. | Customer | Contract Manager | Lawyer | EN FR AR | - | `commercial/order-form` |
| DT-013 | Non-disclosure agreement (mutual) | For clients, partners and candidates in sensitive stages. | Customer | Legal Counsel | **Lawyer (mandatory)** | EN FR AR | - | `commercial/non-disclosure-agreement` |
| DT-014 | Pricing policy | How prices and plans are set, who may change them, how public tokens are updated. | Team | Pricing & Offer Manager | Lawyer | EN | - | `commercial/pricing-policy` |
| DT-015 | Discount and promotion policy | Who may discount, limits, record keeping, no misleading offers. | Team | Pricing & Offer Manager | Lawyer | EN | - | `commercial/discount-and-promotion-policy` |
| DT-016 | Refund and cancellation policy | Conditions and timing; needs the refund workflow that is not built yet. | Public | Customer Success Manager | **Lawyer (mandatory)** | EN FR AR | - | `commercial/refund-and-cancellation-policy` |
| DT-017 | Invoice, credit note and receipt templates | Fiscal format set by the accountant (tax identifier, numbering, stamps). | Customer | Finance Officer | Accountant | EN FR AR | - | `commercial/invoice-credit-note-and-receipt-templates` |
| DT-018 | Client onboarding checklist | Information, access and contacts to collect, kickoff agenda. | Customer | Customer Success Manager | No | EN FR AR | - | `commercial/client-onboarding-checklist` |
| DT-019 | Client satisfaction survey and NPS method | Questions, timing, how results are reported without selection bias. | Team | Customer Success Manager | No | EN | - | `commercial/client-satisfaction-survey-and-nps-method` |
| DT-020 | Complaint handling procedure | Channels, deadlines, escalation, record, correction link. | Public | Support Escalation Lead | Lawyer | EN FR AR | - | `commercial/complaint-handling-procedure` |
| DT-021 | Quarterly business review template | Delivery against statement of work, issues, next plan. | Customer | Customer Success Manager | No | EN FR AR | - | `commercial/quarterly-business-review-template` |
| DT-022 | Case study template and consent form | Facts-only structure; written client consent; no invented outcomes. | Public | Marketing Manager | Lawyer | EN FR AR | - | `commercial/case-study-template-and-consent-form` |
| DT-023 | Testimonial and reference consent form | Permission, scope, withdrawal right. | Team | Marketing Manager | Lawyer | EN | - | `commercial/testimonial-and-reference-consent-form` |
| DT-024 | Tender response template and bid library | Verified company facts, references, standard annexes. | Team | Tender & Grant Writer | Lawyer | EN | - | `commercial/tender-response-template-and-bid-library` |
| DT-025 | Grant and Startup Act application pack | Company facts, plan, budget, evidence index. | Team | Tender & Grant Writer | Lawyer | EN | - | `commercial/grant-and-startup-act-application-pack` |
| DT-026 | Public procurement compliance pack | Checklist of administrative documents, guarantees, deadlines. | Team | Procurement Specialist | **Lawyer (mandatory)** | EN | - | `commercial/public-procurement-compliance-pack` |
| DT-027 | Partner and reseller agreement | Rights, duties, branding, data, termination. | Customer | Partnerships Manager | **Lawyer (mandatory)** | EN FR AR | - | `commercial/partner-and-reseller-agreement` |
| DT-028 | Affiliate programme terms | Eligibility, tiers, payouts, prohibited practices, clawback. | Public | Affiliate Programme Manager | **Lawyer (mandatory)** | EN FR AR | - | `commercial/affiliate-programme-terms` |
| DT-029 | Sponsorship and pre-sale contract administration guide | How documents F2 and F4 are issued, tracked and reported (wording unchanged without counsel). | Team | Contract Administrator | Lawyer | EN | - | `commercial/sponsorship-and-pre-sale-contract-administration-guide` |
| DT-030 | Pitch deck and one-page overview | Eight to ten slides built from verified facts; every number sourced. | Public | Executive Director | Lawyer | EN FR AR | - | `commercial/pitch-deck-and-one-page-overview` |
| DT-031 | Press kit and media kit | Logo, boilerplate, fact sheet, contacts, approved quotes. | Public | Communications Manager | No | EN FR AR | - | `commercial/press-kit-and-media-kit` |
| DT-032 | Brand guidelines | Colours, type, tone (Sidq), image rules, certificate look. | Team | Brand & Visual Designer | No | EN | - | `commercial/brand-guidelines` |
| DT-033 | Email and message templates | Application receipts, invitations, results, rejections, reminders, in three languages. | Team | Talent Sourcing Specialist | No | EN | - | `commercial/email-and-message-templates` |
| DT-034 | Social media and community policy | What may be posted, moderation, escalation. | Public | Community Manager | No | EN FR AR | - | `commercial/social-media-and-community-policy` |

## 5. B. Recruitment, HR and certification

| ID | Document | Description | Access | Owner (position) | Review | Languages | Basis | Path |
|---|---|---|---|---|---|---|---|---|
| DT-035 | Position card template (job description) | Title, POS number, purpose, duties, required learning path, score gate, wave, status. No salary text unless terms are Open. | Team | HR Manager | No | EN | - | `recruitment/position-card-template` |
| DT-036 | Position register export | Owner-only list of all POS numbers with status, wave, gate and holder. | Owner | HR Manager | No | EN | - | `recruitment/position-register-export` |
| DT-037 | Position terms record | Per position: gross monthly amount, basis, benefits, probation, approved by, valid from. Owner-only; shown to a candidate only at the offer stage. | Owner | Owner and CFO | **Lawyer (mandatory)** | EN | - | `recruitment/position-terms-record` |
| DT-038 | Compensation policy and grade structure | How pay bands are set around the owner's average, how reviews work, how changes are approved. | Owner | Owner and CFO | **Lawyer (mandatory)** | EN | - | `recruitment/compensation-policy-and-grade-structure` |
| DT-039 | Employment contract templates | Fixed-term, permanent, independent professional, volunteer, contractor, as decided in RD3. | Account | HR Manager | **Lawyer (mandatory)** | EN FR AR | - | `recruitment/employment-contract-templates` |
| DT-040 | Offer letter template | Position, terms from the record, start conditions, acceptance deadline. | Account | HR Manager | Lawyer | EN FR AR | - | `recruitment/offer-letter-template` |
| DT-041 | Candidate privacy notice for recruitment | Data collected, purposes, retention, rights; consent for score publication to the owner. | Public | DPO | **Lawyer (mandatory)** | EN FR AR | - | `recruitment/candidate-privacy-notice-for-recruitment` |
| DT-042 | Application form specification per position family | Fields, uploads, verification evidence, accessibility. | Team | Talent Sourcing Specialist | No | EN | - | `recruitment/application-form-specification-per-position-family` |
| DT-043 | Interview scorecard and structured question set | Competencies, 1 to 5 anchors, independent scoring by two panelists. | Team | Recruitment & Verification Officer | No | EN | - | `recruitment/interview-scorecard-and-structured-question-set` |
| DT-044 | Practical case library | One unique, time-boxed case per position family, with a marking guide; versions retired after use. | Team | Learning & Certification Director | No | EN | - | `recruitment/practical-case-library` |
| DT-045 | Reference and background check procedure | What is checked, with whose consent, how long it is kept. | Team | Recruitment & Verification Officer | Lawyer | EN | - | `recruitment/reference-and-background-check-procedure` |
| DT-046 | Identity and diploma verification procedure | Accepted evidence, redaction, storage, deletion. | Team | Recruitment & Verification Officer | Lawyer | EN | - | `recruitment/identity-and-diploma-verification-procedure` |
| DT-047 | Candidate score report template | Composite score, component scores, topic feedback, next step. Contains no answers of graded rounds. | Account | QCM & Assessment Specialist | No | EN FR AR | - | `recruitment/candidate-score-report-template` |
| DT-048 | Owner contact invitation template | What a candidate receives when the score gate is met; states clearly it is not an offer. | Account | HR Manager | Lawyer | EN FR AR | - | `recruitment/owner-contact-invitation-template` |
| DT-049 | Probation and onboarding plan | 30/60/90-day goals, learning path completion, sign-off. | Team | HR Manager | Lawyer | EN | - | `recruitment/probation-and-onboarding-plan` |
| DT-050 | Performance review framework | Annual and probation reviews tied to path scores and delivery evidence. | Team | HR Manager | No | EN | - | `recruitment/performance-review-framework` |
| DT-051 | Code of conduct and ethics (Sidq) | Honesty, conflicts, gifts, harassment, reporting. | Public | Executive Director | Lawyer | EN FR AR | - | `recruitment/code-of-conduct-and-ethics` |
| DT-052 | Conflict of interest declaration | Annual and per-exam; supports the independence rules (B7). | Team | Internal Compliance Manager | Lawyer | EN | - | `recruitment/conflict-of-interest-declaration` |
| DT-053 | Confidentiality and intellectual property assignment | Ownership of work, question banks and documents. | Team | Legal Counsel | **Lawyer (mandatory)** | EN | - | `recruitment/confidentiality-and-intellectual-property-assignment` |
| DT-054 | Remote work, leave and working-time policy | Hours, leave, equipment, expenses. | Team | HR Manager | **Lawyer (mandatory)** | EN | - | `recruitment/remote-work-leave-and-working-time-policy` |
| DT-055 | Whistleblowing and grievance procedure | Safe channel, no retaliation, record. | Team | Internal Compliance Manager | Lawyer | EN | - | `recruitment/whistleblowing-and-grievance-procedure` |
| DT-056 | Offboarding checklist | Access removal, knowledge handover, final pay. | Team | HR Manager | Lawyer | EN | - | `recruitment/offboarding-checklist` |
| DT-057 | Candidate handbook (certification) | How rounds work, timing, retakes, accommodations, appeals. | Public | Examination Coordinator | No | EN FR AR | - | `recruitment/candidate-handbook` |
| DT-058 | Certification scheme document | Levels, criteria, validity, recertification, revocation, who decides. | Public | Learning & Certification Director | Lawyer | EN FR AR | - | `recruitment/certification-scheme-document` |
| DT-059 | Exam blueprint per service and level | Topics, weights, question types, pass mark rationale. | Team | QCM & Assessment Specialist | No | EN | - | `recruitment/exam-blueprint-per-service-and-level` |
| DT-060 | Question writing standard and reviewer checklist | Format, three languages, one correct answer or exact set, explanation, source. | Team | QCM & Assessment Specialist | No | EN | - | `recruitment/question-writing-standard-and-reviewer-checklist` |
| DT-061 | Question bank security policy | Private storage, access list, rotation, leak response (B11). | Owner | Learning & Certification Director | No | EN | - | `recruitment/question-bank-security-policy` |
| DT-062 | Exam integrity and misconduct procedure | What counts as cheating, evidence, sanction, appeal. | Public | Examination Coordinator | Lawyer | EN FR AR | - | `recruitment/exam-integrity-and-misconduct-procedure` |
| DT-063 | Accommodation request form and rule | Extra time with a recorded reason (B10). | Account | Examination Coordinator | Lawyer | EN FR AR | - | `recruitment/accommodation-request-form-and-rule` |
| DT-064 | Appeal and re-mark procedure | Deadlines, independent reviewer, outcome record. | Public | Examination Coordinator | Lawyer | EN FR AR | - | `recruitment/appeal-and-re-mark-procedure` |
| DT-065 | Item analysis report template | Difficulty, discrimination, retired items, drift. | Team | Psychometrician | No | EN | - | `recruitment/item-analysis-report-template` |
| DT-066 | Recertification and re-sit policy | 24-month validity, reminders, grace, cooldown. | Public | Professional Development Coordinator | No | EN FR AR | - | `recruitment/recertification-and-re-sit-policy` |
| DT-067 | Digital badge and certificate verification statement | Wording of what a certificate does and does not mean (not a licence). | Public | Learning & Certification Director | Lawyer | EN FR AR | - | `recruitment/digital-badge-and-certificate-verification-statement` |
| DT-068 | Learning unit template (document #150) | Five-minute unit: objective, content, example, check questions, source version, owner. | Team | Instructional Designer | No | EN | - | `recruitment/learning-unit-template` |

## 6. C. Finance, legal and governance

| ID | Document | Description | Access | Owner (position) | Review | Languages | Basis | Path |
|---|---|---|---|---|---|---|---|---|
| DT-069 | Annual budget and cash-flow forecast | Month-by-month cash, committed and planned costs, with funding assumptions marked as assumptions. | Owner | CFO | Accountant | EN | - | `finance/annual-budget-and-cash-flow-forecast` |
| DT-070 | Payroll cost model | Gross, employer contributions, other levies, per position and total; drives the funding gate. | Owner | CFO | Accountant | EN | - | `finance/payroll-cost-model` |
| DT-071 | Funding register | Money received or promised, by contract, with status; no sums shown publicly except through tokens. | Owner | Funding Relations Manager | Lawyer | EN | - | `finance/funding-register` |
| DT-072 | Expense and procurement policy | Approvals, limits, receipts. | Team | CFO | Accountant | EN | - | `finance/expense-and-procurement-policy` |
| DT-073 | Tax and social security calendar | Filing and payment dates, owner of each. | Owner | Payroll Officer | Accountant | EN | - | `finance/tax-and-social-security-calendar` |
| DT-074 | Company registration pack | Statutes, registry extract, tax identifier, bank letter (the Company status checklist). | Owner | Owner | **Lawyer (mandatory)** | EN | - | `finance/company-registration-pack` |
| DT-075 | Terms of service, privacy policy, cookie notice | Public legal texts matching how the platform really works. | Public | Legal Counsel | **Lawyer (mandatory)** | EN FR AR | - | `finance/terms-of-service-privacy-policy-cookie-notice` |
| DT-076 | Data processing agreement and sub-processor list | Providers that handle personal data, with purpose and location. | Customer | DPO | **Lawyer (mandatory)** | EN FR AR | - | `finance/data-processing-agreement-and-sub-processor-list` |
| DT-077 | Data retention schedule | How long each data type is kept and when it is deleted. | Team | DPO | Lawyer | EN | - | `finance/data-retention-schedule` |
| DT-078 | Data subject request procedure | Access, correction, deletion: steps and deadlines. | Public | DPO | Lawyer | EN FR AR | - | `finance/data-subject-request-procedure` |
| DT-079 | Incident response and breach notification plan | Roles, contact list, notification rules. | Team | Security Engineer | Lawyer | EN | - | `finance/incident-response-and-breach-notification-plan` |
| DT-080 | Business continuity and disaster recovery plan | Backups, restore test results, fallback hosting. | Team | DevOps Engineer | No | EN | - | `finance/business-continuity-and-disaster-recovery-plan` |
| DT-081 | Risk register | Risks, owner, mitigation, status; starts from the Master Plan risk table. | Team | Internal Compliance Manager | No | EN | - | `finance/risk-register` |
| DT-082 | Vendor and tool register | Providers, contracts, cost, data shared. | Team | COO | No | EN | - | `finance/vendor-and-tool-register` |
| DT-083 | Insurance schedule | Cover held and needed; professional liability. | Owner | CFO | Broker | EN | - | `finance/insurance-schedule` |
| DT-084 | Advisory board charter | Purpose, independence, term, no pay. | Public | Executive Director | Lawyer | EN FR AR | - | `finance/advisory-board-charter` |
| DT-085 | Decision log | Dated decisions (D1 to D15, RD1 to RD15 and later) with owner and reason. | Team | Executive Director | No | EN | - | `finance/decision-log` |
| DT-086 | Meeting minutes template | Decisions, actions, owner, due date. | Team | COO | No | EN | - | `finance/meeting-minutes-template` |
| DT-087 | Objectives and key results template | Targets read from the platform, never typed. | Team | COO | No | EN | - | `finance/objectives-and-key-results-template` |
| DT-088 | Annual transparency and impact report | Facts, corrections, finances at the level counsel allows. | Public | Executive Director | Lawyer | EN FR AR | - | `finance/annual-transparency-and-impact-report` |
| DT-089 | Corrections log | Public record of corrected claims. | Public | Quality Officer | No | EN FR AR | - | `finance/corrections-log` |

## 7. D. Operations and platform

| ID | Document | Description | Access | Owner (position) | Review | Languages | Basis | Path |
|---|---|---|---|---|---|---|---|---|
| DT-090 | Runbooks (deploy, rollback, backup restore, key rotation) | Step-by-step with owner and last-tested date. | Team | DevOps Engineer | No | EN | - | `operations/runbooks` |
| DT-091 | Release notes and change log | What changed, who approved, which tests ran. | Team | Product Owner | No | EN | - | `operations/release-notes-and-change-log` |
| DT-092 | Architecture decision records | One page per decision with alternatives. | Team | CTO | No | EN | - | `operations/architecture-decision-records` |
| DT-093 | Access control matrix | Roles, menus and data each role can reach; review log. | Owner | Security Engineer | No | EN | - | `operations/access-control-matrix` |
| DT-094 | Security policy and secrets handling rules | No secrets in repository or prompts; rotation. | Owner | Security Engineer | No | EN | - | `operations/security-policy-and-secrets-handling-rules` |
| DT-095 | Weekly expert report template | Fixed format for expert teams (B6). | Team | Project & Operations Coordinator | No | EN | - | `operations/weekly-expert-report-template` |
| DT-096 | Sampling and audit method | How delivered work is sampled and scored (Trust page promises it; not built). | Public | Certification Quality Auditor | No | EN FR AR | - | `operations/sampling-and-audit-method` |
| DT-097 | Service delivery standard per macro work | Common template for the 26 services of each macro work. | Team | Service Portfolio Manager | No | EN | - | `operations/service-delivery-standard-per-macro-work` |
| DT-098 | Support playbook and macro replies | First-line answers in three languages. | Team | Support Agent lead | No | EN | - | `operations/support-playbook-and-macro-replies` |
| DT-099 | Status and uptime report | Measured availability, never estimated. | Public | DevOps Engineer | No | EN FR AR | - | `operations/status-and-uptime-report` |

## 8. E. Juridical and corporate

| ID | Document | Description | Access | Owner (position) | Review | Languages | Basis | Path |
|---|---|---|---|---|---|---|---|---|
| DT-100 | Company statutes (SARL or chosen form) | Signed statutes of the chosen legal form; the owner supplies the registry facts, counsel drafts. Kept in the registration pack. | Owner | Owner | **Lawyer (mandatory)** | EN FR | SARL | `juridical/company-statutes` |
| DT-101 | Shareholders' agreement and cap table | Who owns what, decision rights, transfer and exit rules. The cap table is a record, not a forecast. | Owner | Owner | **Lawyer (mandatory)** | EN FR | SARL | `juridical/shareholders-agreement-and-cap-table` |
| DT-102 | General assembly and board minutes | Dated decisions of the owners and managers (accounts approval, appointments, borrowing), numbered and signed. | Owner | Owner | Lawyer | EN FR | SARL | `juridical/general-assembly-and-board-minutes` |
| DT-103 | Power of attorney and signing authority | Who may sign what, up to which limit, for how long; one register, revoked when it ends. | Owner | Owner | **Lawyer (mandatory)** | EN FR | - | `juridical/power-of-attorney-and-signing-authority` |
| DT-104 | Trademark, domain and brand registration file | Proof of ownership of the W5D name, logo and domain; renewal dates; licence terms for partners. | Owner | Legal Counsel | Lawyer | EN FR | - | `juridical/trademark-domain-and-brand-registration-file` |
| DT-105 | Intellectual property policy | Who owns code, question banks, documents and certificates; licences granted to clients and partners; open-source use. | Team | Legal Counsel | **Lawyer (mandatory)** | EN FR | - | `juridical/intellectual-property-policy` |
| DT-106 | Corporate register of documents and deadlines | Registry extract, tax identifier, filings and renewals with owner and due date; the calendar behind the Company status checklist. | Owner | Owner | Lawyer | EN | RNE | `juridical/corporate-register-of-documents-and-deadlines` |
| DT-107 | Delegation of authority matrix | Approval limits per role for spending, contracts, hiring and publishing. | Team | COO | Lawyer | EN | - | `juridical/delegation-of-authority-matrix` |
| DT-108 | Conflict-of-interest and related-party register | Declared interests of owners, managers, examiners and advisers; reviewed yearly. | Owner | Internal Compliance Manager | Lawyer | EN | - | `juridical/conflict-of-interest-and-related-party-register` |
| DT-109 | Anti-fraud, anti-corruption and gifts policy | What may be accepted or offered, how suspicious sponsors or payments are escalated, and how reports are handled. | Public | Internal Compliance Manager | **Lawyer (mandatory)** | EN FR AR | - | `juridical/anti-fraud-anti-corruption-and-gifts-policy` |
| DT-110 | Sponsor and large-donor due-diligence procedure | Identity and source-of-funds checks before accepting a large sponsorship or pre-sale; counsel decides the thresholds. | Owner | Legal Counsel | **Lawyer (mandatory)** | EN FR | - | `juridical/sponsor-and-large-donor-due-diligence-procedure` |
| DT-111 | Dispute resolution and mediation procedure | Steps before a court: written notice, mediation, competent court; matches the contract templates. | Public | Legal Counsel | **Lawyer (mandatory)** | EN FR AR | - | `juridical/dispute-resolution-and-mediation-procedure` |
| DT-112 | Litigation and legal-claim log | Open claims, deadlines, counsel and outcome. Never public. | Owner | Legal Counsel | Lawyer | EN | - | `juridical/litigation-and-legal-claim-log` |
| DT-113 | Legal notices (imprint) text | Registered name, form, address, registry and tax identifiers, publication director: only facts that exist; mirrors the imprint page. | Public | Owner | **Lawyer (mandatory)** | EN FR AR | RNE | `juridical/legal-notices-text` |

## 9. F. Commercial law and consumer protection

| ID | Document | Description | Access | Owner (position) | Review | Languages | Basis | Path |
|---|---|---|---|---|---|---|---|---|
| DT-114 | General terms of sale (online) | Terms that apply to every online purchase of parts, plans, exams and fees: price tokens, payment, delivery, warranty, complaints, governing law. | Public | Legal Counsel | **Lawyer (mandatory)** | EN FR AR | CONS | `commercial-law/general-terms-of-sale` |
| DT-115 | Pre-contract information sheet (electronic sale) | What the buyer sees before paying: seller identity, product, price, taxes, delivery, withdrawal right, duration. The seller must be able to prove it was shown. | Public | Legal Counsel | **Lawyer (mandatory)** | EN FR AR | ECOM | `commercial-law/pre-contract-information-sheet` |
| DT-116 | Order confirmation and receipt template | E-mail and page shown after payment that repeat the information and give the order reference; stored as proof. | Customer | Customer Success Manager | Lawyer | EN FR AR | ECOM | `commercial-law/order-confirmation-and-receipt-template` |
| DT-117 | Right of withdrawal notice and form | Who has it, how long, how to use it, what is refunded, exceptions for digital content; text is counsel's, days are variables. | Public | Legal Counsel | **Lawyer (mandatory)** | EN FR AR | ECOM | `commercial-law/right-of-withdrawal-notice-and-form` |
| DT-118 | Warranty and non-conformity procedure | What is repaired, redone or refunded when a delivered service does not match the statement of work. | Customer | Customer Success Manager | Lawyer | EN FR AR | CONS | `commercial-law/warranty-and-non-conformity-procedure` |
| DT-119 | Proforma invoice and purchase order templates | Pre-invoice and order forms for business clients, numbered, with price tokens and validity. | Customer | Finance Officer | Accountant | EN FR AR | - | `commercial-law/proforma-invoice-and-purchase-order-templates` |
| DT-120 | Delivery and acceptance certificate | Signed record that a milestone or project was delivered and accepted; triggers the invoice. | Customer | Account Executive | Lawyer | EN FR AR | - | `commercial-law/delivery-and-acceptance-certificate` |
| DT-121 | Reseller and distributor agreement (international) | Territory, exclusivity (none by default), pricing, data, compliance, termination, governing law. | Customer | International Market Manager | **Lawyer (mandatory)** | EN FR AR | - | `commercial-law/reseller-and-distributor-agreement` |
| DT-122 | Referral and affiliate disclosure rules | How referrers must disclose the link, forbidden claims, tracking, payout clawback. | Public | Affiliate Programme Manager | Lawyer | EN FR AR | CONS | `commercial-law/referral-and-affiliate-disclosure-rules` |
| DT-123 | Advertising and claims standard | Rules for ads and posts: no promise of jobs, pay or returns; proof for every number; comparison rules. | Public | Marketing Manager | Lawyer | EN FR AR | CONS | `commercial-law/advertising-and-claims-standard` |
| DT-124 | Public tender administrative file checklist | Registry, tax and social-security certificates, guarantees, declarations; deadlines tracked per tender. | Team | Public Procurement Specialist | **Lawyer (mandatory)** | EN FR | - | `commercial-law/public-tender-administrative-file-checklist` |
| DT-125 | Memorandum of understanding (partners) | Non-binding intent with ministries, schools and associations: scope, contacts, review date, what is not promised. | Team | Partnerships Manager | Lawyer | EN FR AR | - | `commercial-law/memorandum-of-understanding` |
| DT-126 | Service-credit and incident compensation rule | Only if the SLA promises it: how credits are computed from measured downtime. | Customer | Customer Success Manager | **Lawyer (mandatory)** | EN FR AR | - | `commercial-law/service-credit-and-incident-compensation-rule` |
| DT-127 | Customer data export and termination procedure | How a client leaves: export format, deadlines, deletion certificate. | Customer | Customer Success Manager | Lawyer | EN FR AR | DATA | `commercial-law/customer-data-export-and-termination-procedure` |

## 10. G. Tax, accounting and social security

| ID | Document | Description | Access | Owner (position) | Review | Languages | Basis | Path |
|---|---|---|---|---|---|---|---|---|
| DT-128 | Tax registration and VAT regime memo | Tax identifier, VAT regime, filing frequency; written by the accountant, never guessed. | Owner | CFO | Accountant | EN FR | - | `tax/tax-registration-and-vat-regime-memo` |
| DT-129 | Invoicing rules and numbering policy | Mandatory mentions, sequential numbering, stamps and currency handling; matches the invoice templates. | Team | Finance Officer | Accountant | EN FR | - | `tax/invoicing-rules-and-numbering-policy` |
| DT-130 | Withholding-tax and foreign-payment procedure | How foreign clients and providers are paid or invoiced; certificates collected; the accountant owns the rules. | Owner | CFO | Accountant | EN FR | - | `tax/withholding-tax-and-foreign-payment-procedure` |
| DT-131 | Accounting books and year-end closing checklist | Journals, ledgers, inventory, closing steps, who signs, where the originals are kept. | Owner | Finance Officer | Accountant | EN FR | - | `tax/accounting-books-and-year-end-closing-checklist` |
| DT-132 | Annual financial statements pack | Statements, notes and approval minutes assembled for filing and for funders. | Owner | CFO | Accountant | EN FR | - | `tax/annual-financial-statements-pack` |
| DT-133 | Social-security (CNSS) employer file | Employer affiliation, employee declarations, contribution calendar. | Owner | Payroll Officer | Accountant | EN FR | LABOUR | `tax/social-security-employer-file` |
| DT-134 | Payslip template and payroll calendar | Fixed layout set by the accountant; payroll dates; the amounts come from the owner-only pay records. | Owner | Payroll Officer | Accountant | EN FR | LABOUR | `tax/payslip-template-and-payroll-calendar` |
| DT-135 | Expense claim form and travel policy | What is reimbursed, receipts, limits, approval. | Team | Finance Officer | Accountant | EN | - | `tax/expense-claim-form-and-travel-policy` |
| DT-136 | Fixed-asset and equipment register | Laptops, phones, licences: owner, date, serial reference, return rule. | Team | COO | No | EN | - | `tax/fixed-asset-and-equipment-register` |
| DT-137 | Bank, payment-gateway and reconciliation procedure | Daily and monthly matching of gateway payouts with orders and invoices; who may approve a refund. | Team | Finance Officer | Accountant | EN | - | `tax/bank-payment-gateway-and-reconciliation-procedure` |

## 11. H. Data protection and security

| ID | Document | Description | Access | Owner (position) | Review | Languages | Basis | Path |
|---|---|---|---|---|---|---|---|---|
| DT-138 | Record of processing activities | One line per processing: purpose, data, recipients, location, retention, security; basis for the INPDP declaration. | Team | DPO | DPO and lawyer | EN FR | DATA | `data-protection/record-of-processing-activities` |
| DT-139 | INPDP declaration or authorisation file | Prepared with counsel: which processing needs a declaration, which an authorisation; copy of what was filed and the receipt. | Owner | DPO | **Lawyer (mandatory)** | EN FR | DATA | `data-protection/inpdp-declaration-or-authorisation-file` |
| DT-140 | Request to transfer personal data abroad | Authorisation file when data leaves Tunisia (hosting, mail, payment, analytics providers). | Owner | DPO | **Lawyer (mandatory)** | EN FR | DATA | `data-protection/request-to-transfer-personal-data-abroad` |
| DT-141 | Data protection impact assessment (exam proctoring and scoring) | Risks of identity checks, score storage and owner contact; mitigations; reviewed before launch of each wave. | Team | DPO | DPO and lawyer | EN FR | DATA | `data-protection/data-protection-impact-assessment` |
| DT-142 | Data subject request form and register | Form for access, correction and deletion, and the log with dates; matches the public data-rights page. | Account | DPO | DPO and lawyer | EN FR AR | DATA | `data-protection/data-subject-request-form-and-register` |
| DT-143 | Data-breach register and notification templates | Log of incidents, decision record, templates for the authority and for the people concerned. | Team | Security Engineer | DPO and lawyer | EN FR | DATA | `data-protection/data-breach-register-and-notification-templates` |
| DT-144 | Destruction certificate template | Proof that data was destroyed after its retention period (accounts, applicant files, exports). | Team | DPO | DPO and lawyer | EN FR | DATA | `data-protection/destruction-certificate-template` |
| DT-145 | Sub-processor list (public) | Hosting, mail, payment and analytics providers with purpose and country; updated before a change. | Public | DPO | DPO and lawyer | EN FR AR | DATA | `data-protection/sub-processor-list` |
| DT-146 | Cookie and tracking inventory | Every cookie and script, purpose, lifetime, consent category; checked against the live site. | Public | DPO | DPO and lawyer | EN FR AR | DATA | `data-protection/cookie-and-tracking-inventory` |
| DT-147 | Access review and joiner-mover-leaver procedure | Quarterly review of who can reach which menu and data; removal on the last day. | Team | Security Engineer | No | EN | - | `data-protection/access-review-and-joiner-mover-leaver-procedure` |
| DT-148 | Backup, restore and retention test record | Dated restore tests with result and fixes; backs the continuity plan. | Team | DevOps Engineer | No | EN | - | `data-protection/backup-restore-and-retention-test-record` |
| DT-149 | Acceptable use policy (platform) | What users, experts and clients must not do on the platform; consequences. | Public | Legal Counsel | **Lawyer (mandatory)** | EN FR AR | - | `data-protection/acceptable-use-policy` |

## 12. I. Startup Act, funding and public programmes

| ID | Document | Description | Access | Owner (position) | Review | Languages | Basis | Path |
|---|---|---|---|---|---|---|---|---|
| DT-150 | Startup label application dossier | Company facts, innovation case, team, market, evidence index, as the open labelling session requires; counsel and the owner verify every fact. | Team | Tender & Grant Writer | **Lawyer (mandatory)** | EN FR | STARTUP | `startup-act/startup-label-application-dossier` |
| DT-151 | Business plan (investor and funder version) | Plan built only from verified facts and labelled assumptions; figures come from variables; no promise of return. | Team | Executive Director | Lawyer | EN FR | - | `startup-act/business-plan` |
| DT-152 | Funding agreement register and reporting calendar | Each grant or funder: obligations, reports due, evidence, status. | Owner | Funding Relations Manager | Lawyer | EN | - | `startup-act/funding-agreement-register-and-reporting-calendar` |
| DT-153 | Grant progress and final report template | Fixed format: activities, results with evidence, spending against budget, deviations. | Team | Funding Relations Manager | Accountant | EN FR | - | `startup-act/grant-progress-and-final-report-template` |
| DT-154 | Investor data-room index | What an investor may request, where each file is, access log; contains no secret itself. | Owner | Executive Director | Lawyer | EN | - | `startup-act/investor-data-room-index` |
| DT-155 | Term sheet and investment agreement checklist | Questions counsel must answer before any equity or convertible instrument: valuation basis, rights, exit. | Owner | Legal Counsel | **Lawyer (mandatory)** | EN FR | - | `startup-act/term-sheet-and-investment-agreement-checklist` |
| DT-156 | Impact measurement method | What is measured (certified experts, delivered units, corrections), how, by whom; no estimate presented as a result. | Public | Quality Officer | No | EN FR AR | - | `startup-act/impact-measurement-method` |
| DT-157 | Public statement of accounts and funding use | Plain-language summary of how funds were used, at the level counsel and the accountant approve. | Public | CFO | Accountant | EN FR AR | - | `startup-act/public-statement-of-accounts-and-funding-use` |

## 13. J. Training and certification body

| ID | Document | Description | Access | Owner (position) | Review | Languages | Basis | Path |
|---|---|---|---|---|---|---|---|---|
| DT-158 | Private training structure declaration file | Declaration and cahier des charges compliance for a private training structure; counsel confirms whether declaration, authorisation or none applies to W5D. | Owner | Learning & Certification Director | **Lawyer (mandatory)** | EN FR | TRAIN | `training/private-training-structure-declaration-file` |
| DT-159 | Training agreement (learner or sponsor) | Programme, duration, price token, attendance, certificate meaning, cancellation. | Account | Examination Coordinator | **Lawyer (mandatory)** | EN FR AR | TRAIN | `training/training-agreement` |
| DT-160 | Attendance sheet and training attestation templates | Session register and the attestation of attendance, distinct from a certificate of competence. | Account | Professional Development Coordinator | No | EN FR AR | TRAIN | `training/attendance-sheet-and-training-attestation-templates` |
| DT-161 | Course syllabus template (per service and level) | Objectives, units, hours, prerequisites, assessment, resources, version. | Public | Instructional Designer | No | EN FR AR | - | `training/course-syllabus-template` |
| DT-162 | Trainer and examiner engagement terms | Independence, confidentiality, conflicts, fees as variables, termination. | Team | Learning & Certification Director | **Lawyer (mandatory)** | EN FR | - | `training/trainer-and-examiner-engagement-terms` |
| DT-163 | Personnel-certification alignment memo | How the scheme maps to the international standard for bodies certifying persons (ISO/IEC 17024) and what is not yet met; no claim of accreditation. | Team | Learning & Certification Director | Lawyer | EN | - | `training/personnel-certification-alignment-memo` |
| DT-164 | Certificate verification and revocation notice | Public wording: what the QR or code proves, how to verify, what revocation means. | Public | Learning & Certification Director | Lawyer | EN FR AR | - | `training/certificate-verification-and-revocation-notice` |
| DT-165 | Learner conduct and exam rules (public) | Rules on identity, devices, behaviour, sanctions, appeal; short version for the candidate page. | Public | Examination Coordinator | Lawyer | EN FR AR | - | `training/learner-conduct-and-exam-rules` |

## 14. K. Employment law, internships and contractors

| ID | Document | Description | Access | Owner (position) | Review | Languages | Basis | Path |
|---|---|---|---|---|---|---|---|---|
| DT-166 | Internal regulations (règlement intérieur) | Working hours, discipline, health and safety, remote work; counsel confirms what the Labour Code requires for the headcount. | Team | HR Manager | **Lawyer (mandatory)** | EN FR AR | LABOUR | `employment-law/internal-regulations` |
| DT-167 | Internship agreement template | Tripartite agreement with a school or university: goals, tutor, duration, no replacement of a post. | Account | HR Manager | **Lawyer (mandatory)** | EN FR AR | LABOUR | `employment-law/internship-agreement-template` |
| DT-168 | Freelancer and consultant services agreement | Scope, deliverables, independence, IP assignment, payment in variables, confidentiality, termination. | Team | HR Manager | **Lawyer (mandatory)** | EN FR AR | - | `employment-law/freelancer-and-consultant-services-agreement` |
| DT-169 | Volunteer agreement | Unpaid contribution: tasks, hours, no promise of a job, confidentiality, data. | Account | HR Manager | **Lawyer (mandatory)** | EN FR AR | - | `employment-law/volunteer-agreement` |
| DT-170 | Certificate of employment and end-of-contract file | Attestation, final account, return of equipment, access removal evidence. | Team | HR Manager | Lawyer | EN FR AR | LABOUR | `employment-law/certificate-of-employment-and-end-of-contract-file` |
| DT-171 | Disciplinary and dismissal procedure | Steps, hearing, written notice, appeal; counsel's text only. | Team | HR Manager | **Lawyer (mandatory)** | EN FR | LABOUR | `employment-law/disciplinary-and-dismissal-procedure` |
| DT-172 | Health, safety and remote-work risk checklist | Workstation, ergonomics, incident report, insurance question for counsel. | Team | HR Manager | Lawyer | EN FR AR | LABOUR | `employment-law/health-safety-and-remote-work-risk-checklist` |
| DT-173 | Employee data privacy notice | What the employer holds about staff, why, for how long; separate from the candidate notice. | Team | DPO | DPO and lawyer | EN FR AR | DATA | `employment-law/employee-data-privacy-notice` |
| DT-174 | Anti-harassment and equal-opportunity policy | Standards, reporting channel, protection from retaliation, accommodations. | Public | HR Manager | Lawyer | EN FR AR | - | `employment-law/anti-harassment-and-equal-opportunity-policy` |

## 15. L. Language and documentation system

| ID | Document | Description | Access | Owner (position) | Review | Languages | Basis | Path |
|---|---|---|---|---|---|---|---|---|
| DT-175 | Trilingual document standard (EN, FR, AR) | Which documents exist in which languages, who reviews each language, how right-to-left, numbers and dates are handled. | Public | Translator & Localisation Reviewer | No | EN FR AR | - | `language/trilingual-document-standard` |
| DT-176 | W5D glossary (EN, FR, AR) | Approved terms: macro work, service, part, expert, certified, design equation, wave; one translation each. | Public | Translator & Localisation Reviewer | No | EN FR AR | - | `language/w5d-glossary` |
| DT-177 | Arabic style and numbers guide | Plural and dual rules, number-noun agreement, Latin runs inside Arabic (isolation), date and currency forms, Tunisian usage. | Team | Translator & Localisation Reviewer | No | EN AR | - | `language/arabic-style-and-numbers-guide` |
| DT-178 | Official-document authoring guide | Markdown conventions, front matter, directive blocks, tokens, statuses and review gates for people who write documents in the dashboard. | Team | Knowledge Manager | No | EN | - | `language/official-document-authoring-guide` |
| DT-179 | Document register and numbering rules | How IDs, versions, aliases and statuses are assigned and retired; where the register is exported. | Team | Knowledge Manager | No | EN | - | `language/document-register-and-numbering-rules` |

**179 documents in total.** By access level: Public 42, Account 10, Customer 19, Team 75, Owner 33.
**43 need a lawyer's review before use** (marked mandatory); 82 more need a lawyer, accountant, broker or DPO.

## 16. Order of writing

1. **Before any pay:** company statutes, registration pack, payroll cost model, employment contract templates, internal regulations, candidate and employee privacy notices, CNSS employer file.
2. **Before the platform takes a payment from the public:** general terms of sale, pre-contract information sheet, withdrawal notice, refund policy, privacy policy, cookie inventory, INPDP declaration, sub-processor list, legal notices.
3. **Before the first exam counts:** exam integrity, appeal, accommodation, question-bank security, scheme document, certificate verification notice, training-structure declaration check.
4. **Before the first client:** service sheets, quote, statement of work, master agreement, SLA, acceptance certificate, invoicing rules.
5. **Before an application:** Startup label dossier, business plan, funding register, data-room index.
6. **Then** governance, operations, language and marketing documents.

## 17. Revision history

| Version | Date | Change |
|---|---|---|
| 0.1 | 2026-11-30 | 99 document types (docs/missing-posts-and-document-types.md) |
| 0.2 | 2026-12-02 | Added groups E to L (juridical, commercial law, tax, data protection, Startup Act, training body, employment law, language); access levels, languages, legal bases; feeds the owner dashboard |
