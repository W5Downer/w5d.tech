#!/usr/bin/env python3
"""Generates docs/missing-posts-and-document-types.md (single source: the lists below)."""
import pathlib
ROOT = pathlib.Path(__file__).resolve().parents[2]

# (title, description, wave, assessment/path, depends)
COMMERCIAL = [
 ("Chief Commercial Officer (Head of Sales & Growth)", "Owns revenue targets, pricing policy use, pipeline and the commercial team. Sits above POS-038 to POS-042. Reports to the Executive Director.", "RW5", "PL-Commercial + Leadership", "Funding and legal gates"),
 ("Lead Qualification Representative (inbound)", "Answers enquiries from the contact and quote forms, applies the ideal-customer rules, books calls. Never quotes a price by hand.", "RW5", "PL-Commercial", "Ideal customer profile, qualification criteria"),
 ("Account Executive", "Runs a deal from first call to signed order form using the published pricing function and approved contract templates.", "RW5", "PL-Commercial", "Proposal, order form and contract templates"),
 ("Pre-Sales Solutions Consultant", "Maps a client need to services in the 130-service catalogue, drafts the scope, checks feasibility with the service director. Honest about which services have 0 certified experts today.", "RW5", "PL-Commercial + service path", "Service sheets, roll-up status"),
 ("Customer Success Manager", "Onboards active clients, tracks delivery against the work statement, runs quarterly reviews, collects feedback.", "RW5", "PL-Commercial + Operations", "Client onboarding checklist, satisfaction survey"),
 ("Pricing & Offer Manager", "Maintains the pricing function, plan definitions, discount rules and the public price page tokens. Never hard-codes an amount.", "RW5", "PL-Finance + Commercial", "Pricing policy, accountant rules"),
 ("Affiliate & Reseller Programme Manager", "Runs the affiliate programme (the platform already has affiliates and a tier ladder): recruitment, terms, payouts, abuse checks.", "RW5", "PL-Commercial + Compliance", "Affiliate terms, payout rules, accountant"),
 ("Partnerships Manager, Training Providers & Universities", "Agrees recognition of W5D paths with schools and training centres; distinct from POS-039, which covers ministries and associations.", "RW5", "PL-Commercial", "Partnership agreement template"),
 ("Tender & Grant Writer (Bid Manager)", "Prepares public tenders, grant and Startup Act applications using verified facts only. Owns the bid library.", "RW5", "PL-Commercial + Compliance", "Tender response template, claim register"),
 ("Public Procurement Specialist", "Knows Tunisian procurement rules, prepares compliant files, tracks deadlines and guarantees. External expert at first.", "RW5", "PL-Compliance", "Lawyer review"),
 ("International Market Manager (MENA and Africa)", "Opens one export market at a time, with local legal and payment checks and language review.", "RW5+", "PL-Commercial", "Legal form decided, payment provider"),
 ("Marketing Manager", "Plans campaigns inside the ads and funding policies: no hype, no promise of income, no invented numbers. Uses the `campaigns` table and UTM rules.", "RW5", "PL-Commercial + Communications", "Ads policy, brand guidelines"),
 ("Content & SEO Editor", "Maintains public pages, guides and articles, source-checked, three languages, Approved-only.", "RW5", "PL-Quality + Communications", "Editorial and corrections policies"),
 ("Paid Media & Campaign Analyst", "Runs paid channels within quota and budget, reports cost per application and per lead honestly.", "RW5", "PL-Commercial", "Budget, tracking policy"),
 ("Community & Social Media Manager", "Moderates community channels, answers questions, escalates complaints, never states unapproved facts.", "RW5", "PL-Communications", "Social media policy, moderation guide"),
 ("Webinar & Event Coordinator", "Organises information sessions for candidates, clients and institutions.", "RW5", "PL-Communications", "Event checklist"),
 ("Brand & Visual Designer", "Keeps one visual identity across the site, documents and certificates. Owns the image library rules.", "RW1 to RW5", "PL-Communications", "Brand guidelines"),
 ("Translator & Localisation Reviewer (English, French, Arabic)", "Reviews all public text, certificates and exam questions in the three languages, including right-to-left layout checks.", "RW1 onward", "PL-Learning + Quality", "Glossary, style guide"),
 ("Customer Support Agent (Tier 1)", "Answers customers, candidates and members; routes issues; follows the complaint procedure.", "RW5", "PL-Operations", "Support playbook, complaint procedure"),
 ("Support Escalation Lead (Tier 2)", "Handles complex cases, refunds (once the workflow exists), exam appeals.", "RW5", "PL-Operations + Compliance", "Refund workflow (not built), appeal procedure"),
 ("Sales Operations & CRM Administrator", "Maintains pipeline stages, lead sources, reports, data quality and consent records.", "RW5", "PL-Commercial + Compliance", "Pipeline stage definitions"),
 ("Contract Manager", "Tracks contract versions, renewals, signatures and obligations; works with counsel.", "RW5", "PL-Compliance", "Contract register"),
 ("Collections & Receivables Officer", "Follows unpaid invoices politely and within the law.", "RW5", "PL-Finance", "Collections policy, accountant"),
 ("Sponsor & Pre-sale Contract Administrator", "Administers the sponsorship and pre-sale contracts (documents F2 and F4) after counsel approval; keeps the obligations register.", "RW5", "PL-Finance + Compliance", "Counsel confirmation of contract terms"),
]

OTHER = [
 ("Chief Financial Officer (or fractional CFO)", "Budget, cash-flow, payroll affordability, funding gates; the person who says whether a position can be opened.", "RW1 (fractional)", "PL-Finance + Leadership", "Accountant, bank account"),
 ("Payroll & Social Security Officer", "Monthly payroll, CNSS declarations, withholding tax, payslips. Usually outsourced to the accountant at first.", "RW1 (outsourced)", "PL-Finance", "Employment model decided (RD3)"),
 ("Human Resources & People Operations Manager", "Contracts, onboarding, leave, conduct, offboarding, and the position terms register.", "RW1", "PL-Recruitment + Compliance", "Employment model, lawyer"),
 ("Talent Sourcing & Employer Brand Specialist", "Finds candidates for senior positions, runs the careers pages and interview logistics.", "RW1", "PL-Recruitment", "Careers strategy"),
 ("Legal Counsel (external retainer)", "Company form, contracts, terms, privacy, funding wording. Not an employee at first.", "RW1", "PL-Compliance", "Company status checklist"),
 ("Data Protection Officer (DPO)", "Privacy notices, data rights, retention, breach handling.", "RW1", "PL-Compliance", "Counsel list of obligations"),
 ("Security Engineer", "Hardening, secrets handling, access reviews, penetration-test follow-up.", "RW1", "PL-Platform", "Security policy"),
 ("DevOps & Site Reliability Engineer", "Deployment, backups, monitoring, restore tests.", "RW1", "PL-Platform", "Runbooks"),
 ("QA & Test Automation Engineer", "Keeps lint, i18n and production-copy tests green; adds tests for every new feature.", "RW1", "PL-Platform + Quality", "Test plan"),
 ("Accessibility & Localisation Specialist", "Checks pages and exams for accessibility, right-to-left layout and exam accommodation.", "RW1 to RW3", "PL-Learning + Quality", "Accessibility statement"),
 ("Trust & Safety / Fraud Analyst", "Detects exam cheating, fake applications, affiliate abuse and duplicate identities.", "RW3", "PL-Compliance + Learning", "Integrity rules, B7, B11"),
 ("Psychometrician (assessment analyst, contract)", "Item statistics, pass-mark review, difficulty balance, bias checks on the question banks.", "RW3", "PL-Learning", "Enough attempts to analyse"),
 ("Exam Proctor / Interview Panelist (contract)", "Observes live practical exams and interviews with a scorecard.", "RW3", "PL-Recruitment", "Scorecard, panel independence rule"),
 ("Technical Writer (documentation)", "Writes runbooks, guides and the documents in the documentation list.", "RW1", "PL-Quality", "Documentation standard"),
 ("Knowledge Manager (library of 302 documents)", "Owns document IDs, versions, approval status and the claim register.", "RW1", "PL-Quality", "Document register"),
 ("Product Owner (platform)", "Prioritises the backlog (B0 to B12 and later), accepts work.", "RW1", "PL-Platform + Leadership", "Backlog"),
 ("UX Researcher", "Tests the candidate, expert and customer journeys with real users.", "RW3", "PL-Quality", "Research plan"),
 ("Internal Auditor", "Independent check of finance, exams and access; reports to the owner.", "RW5", "PL-Compliance", "Audit plan"),
 ("Advisory Board Members (unpaid, not employees)", "Independent advice on method, ethics and assessment quality. Not a pay position; listed so it is not confused with one.", "RW3", "Charter", "Advisory board charter"),
]

# (title, description, visibility, owner, legal review)
DOCS = {
"A. Commercial and sales": [
 ("Ideal customer profile", "Who W5D serves first, by sector, size and need; who it does not serve.", "Team", "Chief Commercial Officer", "No"),
 ("Lead qualification criteria", "Score and rules deciding which enquiries get a call; includes disqualifiers.", "Team", "Lead Qualification Rep.", "No"),
 ("Sales pipeline stage definitions", "Stages, entry and exit criteria, probability rule (none invented), required evidence per stage.", "Team", "Sales Operations", "No"),
 ("Sales playbook", "Call flow, discovery questions, honest-answer rules (what we cannot yet deliver).", "Team", "Account Executive lead", "No"),
 ("Objection and honest-answer guide", "Approved answers about 1 developer, 0 certified experts, design capacity versus real capacity.", "Team", "Chief Commercial Officer", "Yes"),
 ("Service sheet (one-pager) per service, template", "Standard sheet for each of the 130 services: scope, inputs, outputs, evidence level, status of expert coverage.", "Public after approval", "Pre-Sales Consultant", "No"),
 ("Quote template", "Uses the published pricing function; amounts come from variables; validity period; assumptions.", "Customer", "Pricing & Offer Manager", "Yes"),
 ("Proposal template", "Problem, approach, deliverables, team, schedule, price tokens, acceptance.", "Customer", "Commercial Proposal Manager", "Yes"),
 ("Statement of work template", "Deliverables, acceptance criteria, change control, assumptions, client duties.", "Customer", "Account Executive", "Yes"),
 ("Master services agreement", "General commercial terms for repeat clients.", "Customer", "Contract Manager", "Yes (mandatory)"),
 ("Service level agreement", "Response and delivery targets that the platform can actually measure.", "Customer", "Customer Success Manager", "Yes (mandatory)"),
 ("Order form", "Short signed form linking a quote to the master agreement.", "Customer", "Contract Manager", "Yes"),
 ("Non-disclosure agreement (mutual)", "For clients, partners and candidates in sensitive stages.", "Team and Customer", "Legal Counsel", "Yes (mandatory)"),
 ("Pricing policy", "How prices and plans are set, who may change them, how public tokens are updated.", "Team", "Pricing & Offer Manager", "Yes"),
 ("Discount and promotion policy", "Who may discount, limits, record keeping, no misleading offers.", "Team", "Pricing & Offer Manager", "Yes"),
 ("Refund and cancellation policy", "Conditions and timing; needs the refund workflow that is not built yet.", "Public", "Customer Success Manager", "Yes (mandatory)"),
 ("Invoice, credit note and receipt templates", "Fiscal format set by the accountant (tax identifier, numbering, stamps).", "Customer", "Finance Officer", "Accountant"),
 ("Client onboarding checklist", "Information, access and contacts to collect, kickoff agenda.", "Customer", "Customer Success Manager", "No"),
 ("Client satisfaction survey and NPS method", "Questions, timing, how results are reported without selection bias.", "Team", "Customer Success Manager", "No"),
 ("Complaint handling procedure", "Channels, deadlines, escalation, record, correction link.", "Public", "Support Escalation Lead", "Yes"),
 ("Quarterly business review template", "Delivery against statement of work, issues, next plan.", "Customer", "Customer Success Manager", "No"),
 ("Case study template and consent form", "Facts-only structure; written client consent; no invented outcomes.", "Public after approval", "Marketing Manager", "Yes"),
 ("Testimonial and reference consent form", "Permission, scope, withdrawal right.", "Team", "Marketing Manager", "Yes"),
 ("Tender response template and bid library", "Verified company facts, references, standard annexes.", "Team", "Tender & Grant Writer", "Yes"),
 ("Grant and Startup Act application pack", "Company facts, plan, budget, evidence index.", "Team", "Tender & Grant Writer", "Yes"),
 ("Public procurement compliance pack", "Checklist of administrative documents, guarantees, deadlines.", "Team", "Procurement Specialist", "Yes (mandatory)"),
 ("Partner and reseller agreement", "Rights, duties, branding, data, termination.", "Customer/Partner", "Partnerships Manager", "Yes (mandatory)"),
 ("Affiliate programme terms", "Eligibility, tiers, payouts, prohibited practices, clawback.", "Public", "Affiliate Programme Manager", "Yes (mandatory)"),
 ("Sponsorship and pre-sale contract administration guide", "How documents F2 and F4 are issued, tracked and reported (wording unchanged without counsel).", "Team", "Contract Administrator", "Yes"),
 ("Pitch deck and one-page overview", "Eight to ten slides built from verified facts; every number sourced.", "Public after approval", "Executive Director", "Yes"),
 ("Press kit and media kit", "Logo, boilerplate, fact sheet, contacts, approved quotes.", "Public", "Communications Manager", "No"),
 ("Brand guidelines", "Colours, type, tone (Sidq), image rules, certificate look.", "Team", "Brand & Visual Designer", "No"),
 ("Email and message templates", "Application receipts, invitations, results, rejections, reminders, in three languages.", "Team", "Talent Sourcing Specialist", "No"),
 ("Social media and community policy", "What may be posted, moderation, escalation.", "Public", "Community Manager", "No"),
],
"B. Recruitment, HR and certification": [
 ("Position card template (job description)", "Title, POS number, purpose, duties, required learning path, score gate, wave, status. No salary text unless terms are Open.", "Public if Open", "HR Manager", "No"),
 ("Position register export", "Owner-only list of all POS numbers with status, wave, gate and holder.", "Owner", "HR Manager", "No"),
 ("Position terms record", "Per position: gross monthly amount, basis, benefits, probation, approved by, valid from. Owner-only; shown to a candidate only at the offer stage.", "Owner", "Owner and CFO", "Yes (mandatory)"),
 ("Compensation policy and grade structure", "How pay bands are set around the owner's average, how reviews work, how changes are approved.", "Owner", "Owner and CFO", "Yes (mandatory)"),
 ("Employment contract templates", "Fixed-term, permanent, independent professional, volunteer, contractor, as decided in RD3.", "Candidate (offer stage)", "HR Manager", "Yes (mandatory)"),
 ("Offer letter template", "Position, terms from the record, start conditions, acceptance deadline.", "Candidate (offer stage)", "HR Manager", "Yes"),
 ("Candidate privacy notice for recruitment", "Data collected, purposes, retention, rights; consent for score publication to the owner.", "Public", "DPO", "Yes (mandatory)"),
 ("Application form specification per position family", "Fields, uploads, verification evidence, accessibility.", "Team", "Talent Sourcing Specialist", "No"),
 ("Interview scorecard and structured question set", "Competencies, 1 to 5 anchors, independent scoring by two panelists.", "Team", "Recruitment & Verification Officer", "No"),
 ("Practical case library", "One unique, time-boxed case per position family, with a marking guide; versions retired after use.", "Team (restricted)", "Learning & Certification Director", "No"),
 ("Reference and background check procedure", "What is checked, with whose consent, how long it is kept.", "Team", "Recruitment & Verification Officer", "Yes"),
 ("Identity and diploma verification procedure", "Accepted evidence, redaction, storage, deletion.", "Team", "Recruitment & Verification Officer", "Yes"),
 ("Candidate score report template", "Composite score, component scores, topic feedback, next step. Contains no answers of graded rounds.", "Candidate", "QCM & Assessment Specialist", "No"),
 ("Owner contact invitation template", "What a candidate receives when the score gate is met; states clearly it is not an offer.", "Candidate", "HR Manager", "Yes"),
 ("Probation and onboarding plan", "30/60/90-day goals, learning path completion, sign-off.", "Team", "HR Manager", "Yes"),
 ("Performance review framework", "Annual and probation reviews tied to path scores and delivery evidence.", "Team", "HR Manager", "No"),
 ("Code of conduct and ethics (Sidq)", "Honesty, conflicts, gifts, harassment, reporting.", "Public", "Executive Director", "Yes"),
 ("Conflict of interest declaration", "Annual and per-exam; supports the independence rules (B7).", "Team", "Internal Compliance Manager", "Yes"),
 ("Confidentiality and intellectual property assignment", "Ownership of work, question banks and documents.", "Team", "Legal Counsel", "Yes (mandatory)"),
 ("Remote work, leave and working-time policy", "Hours, leave, equipment, expenses.", "Team", "HR Manager", "Yes (mandatory)"),
 ("Whistleblowing and grievance procedure", "Safe channel, no retaliation, record.", "Team", "Internal Compliance Manager", "Yes"),
 ("Offboarding checklist", "Access removal, knowledge handover, final pay.", "Team", "HR Manager", "Yes"),
 ("Candidate handbook (certification)", "How rounds work, timing, retakes, accommodations, appeals.", "Public", "Examination Coordinator", "No"),
 ("Certification scheme document", "Levels, criteria, validity, recertification, revocation, who decides.", "Public", "Learning & Certification Director", "Yes"),
 ("Exam blueprint per service and level", "Topics, weights, question types, pass mark rationale.", "Team", "QCM & Assessment Specialist", "No"),
 ("Question writing standard and reviewer checklist", "Format, three languages, one correct answer or exact set, explanation, source.", "Team", "QCM & Assessment Specialist", "No"),
 ("Question bank security policy", "Private storage, access list, rotation, leak response (B11).", "Owner", "Learning & Certification Director", "No"),
 ("Exam integrity and misconduct procedure", "What counts as cheating, evidence, sanction, appeal.", "Public", "Examination Coordinator", "Yes"),
 ("Accommodation request form and rule", "Extra time with a recorded reason (B10).", "Candidate", "Examination Coordinator", "Yes"),
 ("Appeal and re-mark procedure", "Deadlines, independent reviewer, outcome record.", "Public", "Examination Coordinator", "Yes"),
 ("Item analysis report template", "Difficulty, discrimination, retired items, drift.", "Team", "Psychometrician", "No"),
 ("Recertification and re-sit policy", "24-month validity, reminders, grace, cooldown.", "Public", "Professional Development Coordinator", "No"),
 ("Digital badge and certificate verification statement", "Wording of what a certificate does and does not mean (not a licence).", "Public", "Learning & Certification Director", "Yes"),
 ("Learning unit template (document #150)", "Five-minute unit: objective, content, example, check questions, source version, owner.", "Team", "Instructional Designer", "No"),
],
"C. Finance, legal and governance": [
 ("Annual budget and cash-flow forecast", "Month-by-month cash, committed and planned costs, with funding assumptions marked as assumptions.", "Owner", "CFO", "Accountant"),
 ("Payroll cost model", "Gross, employer contributions, other levies, per position and total; drives the funding gate.", "Owner", "CFO", "Accountant"),
 ("Funding register", "Money received or promised, by contract, with status; no sums shown publicly except through tokens.", "Owner", "Funding Relations Manager", "Yes"),
 ("Expense and procurement policy", "Approvals, limits, receipts.", "Team", "CFO", "Accountant"),
 ("Tax and social security calendar", "Filing and payment dates, owner of each.", "Owner", "Payroll Officer", "Accountant"),
 ("Company registration pack", "Statutes, registry extract, tax identifier, bank letter (the Company status checklist).", "Owner", "Owner", "Yes (mandatory)"),
 ("Terms of service, privacy policy, cookie notice", "Public legal texts matching how the platform really works.", "Public", "Legal Counsel", "Yes (mandatory)"),
 ("Data processing agreement and sub-processor list", "Providers that handle personal data, with purpose and location.", "Customer", "DPO", "Yes (mandatory)"),
 ("Data retention schedule", "How long each data type is kept and when it is deleted.", "Team", "DPO", "Yes"),
 ("Data subject request procedure", "Access, correction, deletion: steps and deadlines.", "Public", "DPO", "Yes"),
 ("Incident response and breach notification plan", "Roles, contact list, notification rules.", "Team", "Security Engineer", "Yes"),
 ("Business continuity and disaster recovery plan", "Backups, restore test results, fallback hosting.", "Team", "DevOps Engineer", "No"),
 ("Risk register", "Risks, owner, mitigation, status; starts from the Master Plan risk table.", "Team", "Internal Compliance Manager", "No"),
 ("Vendor and tool register", "Providers, contracts, cost, data shared.", "Team", "COO", "No"),
 ("Insurance schedule", "Cover held and needed; professional liability.", "Owner", "CFO", "Broker"),
 ("Advisory board charter", "Purpose, independence, term, no pay.", "Public", "Executive Director", "Yes"),
 ("Decision log", "Dated decisions (D1 to D15, RD1 to RD15 and later) with owner and reason.", "Team", "Executive Director", "No"),
 ("Meeting minutes template", "Decisions, actions, owner, due date.", "Team", "COO", "No"),
 ("Objectives and key results template", "Targets read from the platform, never typed.", "Team", "COO", "No"),
 ("Annual transparency and impact report", "Facts, corrections, finances at the level counsel allows.", "Public", "Executive Director", "Yes"),
 ("Corrections log", "Public record of corrected claims.", "Public", "Quality Officer", "No"),
],
"D. Operations and platform": [
 ("Runbooks (deploy, rollback, backup restore, key rotation)", "Step-by-step with owner and last-tested date.", "Team", "DevOps Engineer", "No"),
 ("Release notes and change log", "What changed, who approved, which tests ran.", "Team", "Product Owner", "No"),
 ("Architecture decision records", "One page per decision with alternatives.", "Team", "CTO", "No"),
 ("Access control matrix", "Roles, menus and data each role can reach; review log.", "Owner", "Security Engineer", "No"),
 ("Security policy and secrets handling rules", "No secrets in repository or prompts; rotation.", "Owner", "Security Engineer", "No"),
 ("Weekly expert report template", "Fixed format for expert teams (B6).", "Team", "Project & Operations Coordinator", "No"),
 ("Sampling and audit method", "How delivered work is sampled and scored (Trust page promises it; not built).", "Public", "Certification Quality Auditor", "No"),
 ("Service delivery standard per macro work", "Common template for the 26 services of each macro work.", "Team", "Service Portfolio Manager", "No"),
 ("Support playbook and macro replies", "First-line answers in three languages.", "Team", "Support Agent lead", "No"),
 ("Status and uptime report", "Measured availability, never estimated.", "Public", "DevOps Engineer", "No"),
],
}

def main():
    out = []
    w = out.append
    w("# W5D Missing Posts and Document Types (reference list for prompts)\n")
    w("| Field | Value |\n|---|---|")
    w("| Document ID | #151 (proposed) |\n| Version | 0.1 |\n| Date | 2026-11-30 |")
    w("| Status | **Draft. Owner Approval Required.** A list of candidates, not a decision to open any position or publish any document |")
    w("| Visibility class | Team. Holds no secret, no owner-portal address, no personal data. The repository is public, so treat it as public |")
    w("| Responsible owner | W5D Owner |\n| Generated from | `tools/docgen/missing_items.py` (edit the lists there, then run `python3 tools/docgen/missing_items.py`) |")
    w("| Builds on | `docs/recruitment-certification-master-plan.md` (POS-001 to POS-050, RW1 to RW5), `docs/prompts-review-and-refined.md` (Prompt A and B, documents #1 to #150) |\n")
    w("## 1. How to use this file in a prompt\n")
    w("1. Paste the table row (or rows) you need together with the **rules in section 2**. Do not paste the whole file.")
    w("2. Tell the AI the item number (for example `POS-051` or `DT-014`), the language(s) wanted, and the visibility class.")
    w("3. Always add: *use only facts present in the repository or marked \"Not provided by owner\"; write amounts as variables; mark the output Draft, Owner Approval Required*.")
    w("4. Items marked **Yes (mandatory)** under legal review must not be used before a Tunisian lawyer or accountant has read them.\n")
    w("## 2. Rules every item follows\n")
    w("- **Honest facts today:** 1 developer (the owner), 0 certified experts, 130,000 experts is a design equation, 130 services exist as designs. No item may say or imply otherwise.")
    w("- **No hard-coded money.** Prices, salaries and fees are tokens or owner-only records. The site lint rejects a typed amount in content.")
    w("- **No promise** of a job, pay, income, return or certification result.")
    w("- **Three languages** (en, fr, ar with right-to-left) for anything public or candidate-facing.")
    w("- **Visibility classes:** Public, Public after approval, Candidate, Customer, Team, Owner. Owner and Team items never go to an outside AI with secrets, the owner-portal address or `.env` values.")
    w("- **Status of every item:** Proposed until the owner approves; positions follow the status list Proposed, Open, Filled, Held by owner, Combined, Outsourced, Closed.\n")
    w("## 3. Overview of what is missing\n")
    w("The Master Plan lists 50 positions. Its commercial group (POS-038 to POS-047) has ten managers but **no head of sales, no sales representatives, no pre-sales, no customer success, no marketing, no support and no tender writers**. It also has **no finance head, no HR, no legal, no data protection, no security or reliability engineers**. On the document side, the 150 numbered documents cover the platform and the ontology but **almost no contracts, commercial templates, HR documents, exam-governance documents or finance models**.\n")
    n = 51
    w("## 4. Missing commercial posts (POS-051 onward)\n")
    w("*Proposed.* Numbering continues the register in the Master Plan. All commercial posts open no earlier than **RW5**, after the RW4b exit gate, legal form, lawyer and accountant review, and the funding gate in the strategy document.\n")
    w("| POS | Title | Description | Wave | Learning path | Depends on |\n|---|---|---|---|---|---|")
    for t, d, wv, p, dep in COMMERCIAL:
        w(f"| POS-{n:03d} | {t} | {d} | {wv} | {p} | {dep} |"); n += 1
    w(f"\n**{len(COMMERCIAL)} commercial posts.** Most can be combined into 4 to 6 people at first (a head, one sales, one marketing, one customer success, one support, one bids). Combining is recorded as status *Combined*, not as deleting a position.\n")
    w("## 5. Missing non-commercial posts\n")
    w("| POS | Title | Description | Wave | Learning path | Depends on |\n|---|---|---|---|---|---|")
    for t, d, wv, p, dep in OTHER:
        w(f"| POS-{n:03d} | {t} | {d} | {wv} | {p} | {dep} |"); n += 1
    w(f"\n**{len(OTHER)} other posts.** Several (legal counsel, DPO, payroll, advisory board) are external or unpaid at first. The advisory board is listed so nobody mistakes it for a salaried post.\n")
    total_posts = len(COMMERCIAL) + len(OTHER)
    w(f"With these, the register grows from 50 to **{50 + total_posts} candidate positions** (POS-001 to POS-{n-1:03d}). Not all will exist. The strategy document shows how many the funding gate can allow.\n")
    d = 1; sec = 6
    total_docs = 0
    for group, items in DOCS.items():
        w(f"## {sec}. Missing document types: {group}\n"); sec += 1
        w("*Proposed.* IDs are candidates (`DT-nnn`); they receive official numbers when the owner approves the list.\n")
        w("| ID | Document | Description | Visibility | Owner (position) | Legal review |\n|---|---|---|---|---|---|")
        for t, desc, vis, own, leg in items:
            w(f"| DT-{d:03d} | {t} | {desc} | {vis} | {own} | {leg} |"); d += 1
        w("")
    total_docs = d - 1
    w(f"**{total_docs} document types in total.**\n")
    w(f"## {sec}. Suggested order of writing\n"); sec += 1
    w("1. **Before any pay:** company registration pack, payroll cost model, employment contract templates, position terms record, candidate privacy notice, compensation policy (all need counsel or the accountant).")
    w("2. **Before the first exam counts:** question bank security policy, exam integrity procedure, certification scheme document, appeal procedure, accommodation rule.")
    w("3. **Before recruitment pages open:** position card template, score report template, interview scorecard, practical case library, owner contact invitation, email templates.")
    w("4. **Before the first client:** service sheet template, quote, proposal, statement of work, master services agreement, refund policy, terms of service.")
    w("5. **Then** governance, operations and marketing documents.\n")
    w(f"## {sec}. Prompt skeletons\n"); sec += 1
    w("**Position card:** `Write the position card for POS-0xx using the Position card template (DT-0xx). Use only facts in the repository. Salary: write \"Terms are given at the offer stage\". Three languages. Status Draft, Owner Approval Required.`\n")
    w("**Legal document:** `Draft DT-0xx as a starting text for a Tunisian lawyer to review. Mark every clause that depends on the company's legal form, on tax rules or on the employment model as [LAWYER TO CONFIRM]. Do not invent registration numbers, addresses or amounts.`\n")
    w("**Commercial template:** `Write DT-0xx. Every price is a token such as {{money.base_week}}. State that the service is a design until certified experts exist when the roll-up says 0. No promise of results.`\n")
    w(f"## {sec}. Revision history\n"); 
    w("| Version | Date | Change |\n|---|---|---|\n| 0.1 | 2026-11-30 | First list: commercial posts, other posts, document types |\n")
    (ROOT / "docs" / "missing-posts-and-document-types.md").write_text("\n".join(out), encoding="utf-8")
    print("posts", total_posts, "docs", total_docs)
if __name__ == '__main__':
    main()
