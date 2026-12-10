#!/usr/bin/env python3
"""Single source of the official-document catalogue.

Generates   config/documents.php                 (read by src/Documents.php and the owner dashboard)
            docs/official-documents-catalogue.md (the human list: description, visibility, owner, review, languages)

Edit the lists here, then run:  python3 tools/docgen/official_documents.py
Groups A-D are the 99 candidates of docs/missing-posts-and-document-types.md (IDs DT-001 to DT-099, unchanged).
Groups E-K are new in round 8 (commercial law, juridical, tax, data protection, Startup Act, training body, HR law, language).
No entry holds a secret, a registration number, an amount or a promise: those live in variables or in the owner's private records.
"""
import pathlib, re, sys, json
HERE = pathlib.Path(__file__).resolve().parent
sys.path.insert(0, str(HERE))
ROOT = HERE.parents[1]
import missing_items as M  # groups A-D (module-level DOCS; main() is guarded)

# basis codes: short names of the laws found in the round-8 research. Every one needs counsel's confirmation before use.
BASIS = {
    'ECOM': 'Law 2000-83 on electronic exchanges and commerce (seller information, confirmation, withdrawal, e-signature)',
    'CONS': 'Law 92-117 on consumer protection (loyalty of transactions, information, warranty)',
    'DATA': 'Organic Law 2004-63 on personal data protection (INPDP declaration or authorisation, transfers abroad, destruction after retention)',
    'TRAIN': 'Law 2008-10 on vocational training and the cahier des charges for private training structures',
    'RNE': 'Law 2018-52 on the National Register of Enterprises',
    'STARTUP': 'Startup Act (Law 2018-20) label application',
    'LABOUR': 'Labour Code and the collective agreement that applies to the activity',
    'SARL': 'Commercial Companies Code (SARL formation file: statutes, bank deposit certificate, partner and manager identity)',
}

# (title, description, visibility, owner, review, langs, basis)  review: none | lawyer | lawyer! (mandatory) | accountant | broker | dpo
E = [  # juridical and corporate
 ("Company statutes (SARL or chosen form)", "Signed statutes of the chosen legal form; the owner supplies the registry facts, counsel drafts. Kept in the registration pack.", "owner", "Owner", "lawyer!", "en,fr", "SARL"),
 ("Shareholders' agreement and cap table", "Who owns what, decision rights, transfer and exit rules. The cap table is a record, not a forecast.", "owner", "Owner", "lawyer!", "en,fr", "SARL"),
 ("General assembly and board minutes", "Dated decisions of the owners and managers (accounts approval, appointments, borrowing), numbered and signed.", "owner", "Owner", "lawyer", "en,fr", "SARL"),
 ("Power of attorney and signing authority", "Who may sign what, up to which limit, for how long; one register, revoked when it ends.", "owner", "Owner", "lawyer!", "en,fr", ""),
 ("Trademark, domain and brand registration file", "Proof of ownership of the W5D name, logo and domain; renewal dates; licence terms for partners.", "owner", "Legal Counsel", "lawyer", "en,fr", ""),
 ("Intellectual property policy", "Who owns code, question banks, documents and certificates; licences granted to clients and partners; open-source use.", "team", "Legal Counsel", "lawyer!", "en,fr", ""),
 ("Corporate register of documents and deadlines", "Registry extract, tax identifier, filings and renewals with owner and due date; the calendar behind the Company status checklist.", "owner", "Owner", "lawyer", "en", "RNE"),
 ("Delegation of authority matrix", "Approval limits per role for spending, contracts, hiring and publishing.", "team", "COO", "lawyer", "en", ""),
 ("Conflict-of-interest and related-party register", "Declared interests of owners, managers, examiners and advisers; reviewed yearly.", "owner", "Internal Compliance Manager", "lawyer", "en", ""),
 ("Anti-fraud, anti-corruption and gifts policy", "What may be accepted or offered, how suspicious sponsors or payments are escalated, and how reports are handled.", "public", "Internal Compliance Manager", "lawyer!", "en,fr,ar", ""),
 ("Sponsor and large-donor due-diligence procedure", "Identity and source-of-funds checks before accepting a large sponsorship or pre-sale; counsel decides the thresholds.", "owner", "Legal Counsel", "lawyer!", "en,fr", ""),
 ("Dispute resolution and mediation procedure", "Steps before a court: written notice, mediation, competent court; matches the contract templates.", "public", "Legal Counsel", "lawyer!", "en,fr,ar", ""),
 ("Litigation and legal-claim log", "Open claims, deadlines, counsel and outcome. Never public.", "owner", "Legal Counsel", "lawyer", "en", ""),
 ("Legal notices (imprint) text", "Registered name, form, address, registry and tax identifiers, publication director: only facts that exist; mirrors the imprint page.", "public", "Owner", "lawyer!", "en,fr,ar", "RNE"),
]
F = [  # commercial law and consumer protection
 ("General terms of sale (online)", "Terms that apply to every online purchase of parts, plans, exams and fees: price tokens, payment, delivery, warranty, complaints, governing law.", "public", "Legal Counsel", "lawyer!", "en,fr,ar", "CONS"),
 ("Pre-contract information sheet (electronic sale)", "What the buyer sees before paying: seller identity, product, price, taxes, delivery, withdrawal right, duration. The seller must be able to prove it was shown.", "public", "Legal Counsel", "lawyer!", "en,fr,ar", "ECOM"),
 ("Order confirmation and receipt template", "E-mail and page shown after payment that repeat the information and give the order reference; stored as proof.", "customer", "Customer Success Manager", "lawyer", "en,fr,ar", "ECOM"),
 ("Right of withdrawal notice and form", "Who has it, how long, how to use it, what is refunded, exceptions for digital content; text is counsel's, days are variables.", "public", "Legal Counsel", "lawyer!", "en,fr,ar", "ECOM"),
 ("Warranty and non-conformity procedure", "What is repaired, redone or refunded when a delivered service does not match the statement of work.", "customer", "Customer Success Manager", "lawyer", "en,fr,ar", "CONS"),
 ("Proforma invoice and purchase order templates", "Pre-invoice and order forms for business clients, numbered, with price tokens and validity.", "customer", "Finance Officer", "accountant", "en,fr,ar", ""),
 ("Delivery and acceptance certificate", "Signed record that a milestone or project was delivered and accepted; triggers the invoice.", "customer", "Account Executive", "lawyer", "en,fr,ar", ""),
 ("Reseller and distributor agreement (international)", "Territory, exclusivity (none by default), pricing, data, compliance, termination, governing law.", "customer", "International Market Manager", "lawyer!", "en,fr,ar", ""),
 ("Referral and affiliate disclosure rules", "How referrers must disclose the link, forbidden claims, tracking, payout clawback.", "public", "Affiliate Programme Manager", "lawyer", "en,fr,ar", "CONS"),
 ("Advertising and claims standard", "Rules for ads and posts: no promise of jobs, pay or returns; proof for every number; comparison rules.", "public", "Marketing Manager", "lawyer", "en,fr,ar", "CONS"),
 ("Public tender administrative file checklist", "Registry, tax and social-security certificates, guarantees, declarations; deadlines tracked per tender.", "team", "Public Procurement Specialist", "lawyer!", "en,fr", ""),
 ("Memorandum of understanding (partners)", "Non-binding intent with ministries, schools and associations: scope, contacts, review date, what is not promised.", "team", "Partnerships Manager", "lawyer", "en,fr,ar", ""),
 ("Service-credit and incident compensation rule", "Only if the SLA promises it: how credits are computed from measured downtime.", "customer", "Customer Success Manager", "lawyer!", "en,fr,ar", ""),
 ("Customer data export and termination procedure", "How a client leaves: export format, deadlines, deletion certificate.", "customer", "Customer Success Manager", "lawyer", "en,fr,ar", "DATA"),
]
G = [  # tax, accounting, social security
 ("Tax registration and VAT regime memo", "Tax identifier, VAT regime, filing frequency; written by the accountant, never guessed.", "owner", "CFO", "accountant", "en,fr", ""),
 ("Invoicing rules and numbering policy", "Mandatory mentions, sequential numbering, stamps and currency handling; matches the invoice templates.", "team", "Finance Officer", "accountant", "en,fr", ""),
 ("Withholding-tax and foreign-payment procedure", "How foreign clients and providers are paid or invoiced; certificates collected; the accountant owns the rules.", "owner", "CFO", "accountant", "en,fr", ""),
 ("Accounting books and year-end closing checklist", "Journals, ledgers, inventory, closing steps, who signs, where the originals are kept.", "owner", "Finance Officer", "accountant", "en,fr", ""),
 ("Annual financial statements pack", "Statements, notes and approval minutes assembled for filing and for funders.", "owner", "CFO", "accountant", "en,fr", ""),
 ("Social-security (CNSS) employer file", "Employer affiliation, employee declarations, contribution calendar.", "owner", "Payroll Officer", "accountant", "en,fr", "LABOUR"),
 ("Payslip template and payroll calendar", "Fixed layout set by the accountant; payroll dates; the amounts come from the owner-only pay records.", "owner", "Payroll Officer", "accountant", "en,fr", "LABOUR"),
 ("Expense claim form and travel policy", "What is reimbursed, receipts, limits, approval.", "team", "Finance Officer", "accountant", "en", ""),
 ("Fixed-asset and equipment register", "Laptops, phones, licences: owner, date, serial reference, return rule.", "team", "COO", "none", "en", ""),
 ("Bank, payment-gateway and reconciliation procedure", "Daily and monthly matching of gateway payouts with orders and invoices; who may approve a refund.", "team", "Finance Officer", "accountant", "en", ""),
]
H = [  # data protection and security
 ("Record of processing activities", "One line per processing: purpose, data, recipients, location, retention, security; basis for the INPDP declaration.", "team", "DPO", "dpo", "en,fr", "DATA"),
 ("INPDP declaration or authorisation file", "Prepared with counsel: which processing needs a declaration, which an authorisation; copy of what was filed and the receipt.", "owner", "DPO", "lawyer!", "en,fr", "DATA"),
 ("Request to transfer personal data abroad", "Authorisation file when data leaves Tunisia (hosting, mail, payment, analytics providers).", "owner", "DPO", "lawyer!", "en,fr", "DATA"),
 ("Data protection impact assessment (exam proctoring and scoring)", "Risks of identity checks, score storage and owner contact; mitigations; reviewed before launch of each wave.", "team", "DPO", "dpo", "en,fr", "DATA"),
 ("Data subject request form and register", "Form for access, correction and deletion, and the log with dates; matches the public data-rights page.", "account", "DPO", "dpo", "en,fr,ar", "DATA"),
 ("Data-breach register and notification templates", "Log of incidents, decision record, templates for the authority and for the people concerned.", "team", "Security Engineer", "dpo", "en,fr", "DATA"),
 ("Destruction certificate template", "Proof that data was destroyed after its retention period (accounts, applicant files, exports).", "team", "DPO", "dpo", "en,fr", "DATA"),
 ("Sub-processor list (public)", "Hosting, mail, payment and analytics providers with purpose and country; updated before a change.", "public", "DPO", "dpo", "en,fr,ar", "DATA"),
 ("Cookie and tracking inventory", "Every cookie and script, purpose, lifetime, consent category; checked against the live site.", "public", "DPO", "dpo", "en,fr,ar", "DATA"),
 ("Access review and joiner-mover-leaver procedure", "Quarterly review of who can reach which menu and data; removal on the last day.", "team", "Security Engineer", "none", "en", ""),
 ("Backup, restore and retention test record", "Dated restore tests with result and fixes; backs the continuity plan.", "team", "DevOps Engineer", "none", "en", ""),
 ("Acceptable use policy (platform)", "What users, experts and clients must not do on the platform; consequences.", "public", "Legal Counsel", "lawyer!", "en,fr,ar", ""),
]
I = [  # Startup Act, funding, public programmes
 ("Startup label application dossier", "Company facts, innovation case, team, market, evidence index, as the open labelling session requires; counsel and the owner verify every fact.", "team", "Tender & Grant Writer", "lawyer!", "en,fr", "STARTUP"),
 ("Business plan (investor and funder version)", "Plan built only from verified facts and labelled assumptions; figures come from variables; no promise of return.", "team", "Executive Director", "lawyer", "en,fr", ""),
 ("Funding agreement register and reporting calendar", "Each grant or funder: obligations, reports due, evidence, status.", "owner", "Funding Relations Manager", "lawyer", "en", ""),
 ("Grant progress and final report template", "Fixed format: activities, results with evidence, spending against budget, deviations.", "team", "Funding Relations Manager", "accountant", "en,fr", ""),
 ("Investor data-room index", "What an investor may request, where each file is, access log; contains no secret itself.", "owner", "Executive Director", "lawyer", "en", ""),
 ("Term sheet and investment agreement checklist", "Questions counsel must answer before any equity or convertible instrument: valuation basis, rights, exit.", "owner", "Legal Counsel", "lawyer!", "en,fr", ""),
 ("Impact measurement method", "What is measured (certified experts, delivered units, corrections), how, by whom; no estimate presented as a result.", "public", "Quality Officer", "none", "en,fr,ar", ""),
 ("Public statement of accounts and funding use", "Plain-language summary of how funds were used, at the level counsel and the accountant approve.", "public", "CFO", "accountant", "en,fr,ar", ""),
]
J = [  # training and certification body
 ("Private training structure declaration file", "Declaration and cahier des charges compliance for a private training structure; counsel confirms whether declaration, authorisation or none applies to W5D.", "owner", "Learning & Certification Director", "lawyer!", "en,fr", "TRAIN"),
 ("Training agreement (learner or sponsor)", "Programme, duration, price token, attendance, certificate meaning, cancellation.", "account", "Examination Coordinator", "lawyer!", "en,fr,ar", "TRAIN"),
 ("Attendance sheet and training attestation templates", "Session register and the attestation of attendance, distinct from a certificate of competence.", "account", "Professional Development Coordinator", "none", "en,fr,ar", "TRAIN"),
 ("Course syllabus template (per service and level)", "Objectives, units, hours, prerequisites, assessment, resources, version.", "public", "Instructional Designer", "none", "en,fr,ar", ""),
 ("Trainer and examiner engagement terms", "Independence, confidentiality, conflicts, fees as variables, termination.", "team", "Learning & Certification Director", "lawyer!", "en,fr", ""),
 ("Personnel-certification alignment memo", "How the scheme maps to the international standard for bodies certifying persons (ISO/IEC 17024) and what is not yet met; no claim of accreditation.", "team", "Learning & Certification Director", "lawyer", "en", ""),
 ("Certificate verification and revocation notice", "Public wording: what the QR or code proves, how to verify, what revocation means.", "public", "Learning & Certification Director", "lawyer", "en,fr,ar", ""),
 ("Learner conduct and exam rules (public)", "Rules on identity, devices, behaviour, sanctions, appeal; short version for the candidate page.", "public", "Examination Coordinator", "lawyer", "en,fr,ar", ""),
]
K = [  # HR law, labour, internship, freelancers
 ("Internal regulations (règlement intérieur)", "Working hours, discipline, health and safety, remote work; counsel confirms what the Labour Code requires for the headcount.", "team", "HR Manager", "lawyer!", "en,fr,ar", "LABOUR"),
 ("Internship agreement template", "Tripartite agreement with a school or university: goals, tutor, duration, no replacement of a post.", "account", "HR Manager", "lawyer!", "en,fr,ar", "LABOUR"),
 ("Freelancer and consultant services agreement", "Scope, deliverables, independence, IP assignment, payment in variables, confidentiality, termination.", "team", "HR Manager", "lawyer!", "en,fr,ar", ""),
 ("Volunteer agreement", "Unpaid contribution: tasks, hours, no promise of a job, confidentiality, data.", "account", "HR Manager", "lawyer!", "en,fr,ar", ""),
 ("Certificate of employment and end-of-contract file", "Attestation, final account, return of equipment, access removal evidence.", "team", "HR Manager", "lawyer", "en,fr,ar", "LABOUR"),
 ("Disciplinary and dismissal procedure", "Steps, hearing, written notice, appeal; counsel's text only.", "team", "HR Manager", "lawyer!", "en,fr", "LABOUR"),
 ("Health, safety and remote-work risk checklist", "Workstation, ergonomics, incident report, insurance question for counsel.", "team", "HR Manager", "lawyer", "en,fr,ar", "LABOUR"),
 ("Employee data privacy notice", "What the employer holds about staff, why, for how long; separate from the candidate notice.", "team", "DPO", "dpo", "en,fr,ar", "DATA"),
 ("Anti-harassment and equal-opportunity policy", "Standards, reporting channel, protection from retaliation, accommodations.", "public", "HR Manager", "lawyer", "en,fr,ar", ""),
]
L = [  # language, localisation, documentation system
 ("Trilingual document standard (EN, FR, AR)", "Which documents exist in which languages, who reviews each language, how right-to-left, numbers and dates are handled.", "public", "Translator & Localisation Reviewer", "none", "en,fr,ar", ""),
 ("W5D glossary (EN, FR, AR)", "Approved terms: macro work, service, part, expert, certified, design equation, wave; one translation each.", "public", "Translator & Localisation Reviewer", "none", "en,fr,ar", ""),
 ("Arabic style and numbers guide", "Plural and dual rules, number-noun agreement, Latin runs inside Arabic (isolation), date and currency forms, Tunisian usage.", "team", "Translator & Localisation Reviewer", "none", "en,ar", ""),
 ("Official-document authoring guide", "Markdown conventions, front matter, directive blocks, tokens, statuses and review gates for people who write documents in the dashboard.", "team", "Knowledge Manager", "none", "en", ""),
 ("Document register and numbering rules", "How IDs, versions, aliases and statuses are assigned and retired; where the register is exported.", "team", "Knowledge Manager", "none", "en", ""),
]

NEW = {
    "E. Juridical and corporate": E,
    "F. Commercial law and consumer protection": F,
    "G. Tax, accounting and social security": G,
    "H. Data protection and security": H,
    "I. Startup Act, funding and public programmes": I,
    "J. Training and certification body": J,
    "K. Employment law, internships and contractors": K,
    "L. Language and documentation system": L,
}

VIS = {'public': 'public', 'public after approval': 'public', 'candidate': 'account', 'candidate (offer stage)': 'account', 'customer': 'customer',
       'team and customer': 'customer', 'customer/partner': 'customer', 'team': 'team', 'team (restricted)': 'team', 'owner': 'owner', 'account': 'account'}
REV = {'no': 'none', 'yes': 'lawyer', 'yes (mandatory)': 'lawyer!', 'accountant': 'accountant', 'broker': 'broker'}


def slug(s, n=58):
    s = re.sub(r'\(.*?\)', ' ', s.lower())
    s = re.sub(r'[^a-z0-9]+', '-', s).strip('-')
    if len(s) > n: s = s[:n].rsplit('-', 1)[0]
    return s or 'document'


def gslug(g):
    return re.sub(r'^[a-z]\.\s*', '', g.lower()).split(' and ')[0].split(',')[0].strip().replace(' ', '-')


def entries():
    out, i = [], 1
    seen = set()
    for g, items in M.DOCS.items():
        for t, d, vis, own, leg in items:
            v = VIS.get(vis.lower(), 'team')
            langs = 'en,fr,ar' if v in ('public', 'account', 'customer') else 'en'
            out.append(dict(id=f'DT-{i:03d}', group=g, title=t, desc=d, vis=v, owner=own, review=REV.get(leg.lower(), 'lawyer'), langs=langs, basis=''))
            i += 1
    for g, items in NEW.items():
        for t, d, vis, own, rev, langs, basis in items:
            out.append(dict(id=f'DT-{i:03d}', group=g, title=t, desc=d, vis=vis, owner=own, review=rev, langs=langs, basis=basis))
            i += 1
    for e in out:
        base = f"{gslug(e['group'])}/{slug(e['title'])}"
        k, n = base, 2
        while k in seen: k = f'{base}-{n}'; n += 1
        seen.add(k); e['key'] = k
    return out


def php(v, ind=0):
    pad = '    ' * ind
    if isinstance(v, dict):
        return '[\n' + ''.join(f"{pad}    {php(k)} => {php(x, ind + 1)},\n" for k, x in v.items()) + pad + ']'
    if isinstance(v, list):
        return '[' + ', '.join(php(x, ind) for x in v) + ']'
    if isinstance(v, bool): return 'true' if v else 'false'
    if isinstance(v, (int, float)): return str(v)
    return "'" + str(v).replace('\\', '\\\\').replace("'", "\\'") + "'"


def main():
    E_ = entries()
    cat = {}
    for e in E_:
        cat[e['key']] = dict(id=e['id'], group=e['group'], title=e['title'], desc=e['desc'], visibility=e['vis'], owner=e['owner'],
                             review=e['review'], langs=e['langs'].split(','), basis=e['basis'])
    head = "<?php\n// GENERATED by tools/docgen/official_documents.py. Edit the Python lists, then run the script. Do not edit by hand.\n// key (directory/file) => entry. Used by src/Documents.php and the owner dashboard (Official documents).\nreturn "
    (ROOT / 'config' / 'documents.php').write_text(head + php({'entries': cat, 'basis': BASIS}) + ";\n", encoding='utf-8')

    w = []
    A = w.append
    A('# W5D Official Documents Catalogue\n')
    A('| Field | Value |\n|---|---|')
    A('| Document ID | #153 (proposed) |\n| Version | 0.2 |\n| Date | 2026-12-02 |')
    A('| Status | **Draft. Owner Approval Required.** A catalogue of candidates; no document in it is approved, and none may be used before its review gate closes |')
    A('| Visibility class | Team. Holds no secret, no owner-portal address, no personal data, no amount |')
    A('| Generated from | `tools/docgen/official_documents.py` (also writes `config/documents.php`, which feeds the owner dashboard screen *Official documents*) |')
    A('| Replaces | The document-type tables of `docs/missing-posts-and-document-types.md` (sections 6 to 9 stay there for history; IDs DT-001 to DT-099 are unchanged) |\n')
    A('## 1. What this is\n')
    A('The platform stores every official document as **Markdown files in a directory tree**, with a **URL alias** per document, written and managed from the owner dashboard (menu *Official documents*), shown on the site through Blade views, components and widgets, and protected by a per-document **access level**. This catalogue is the list of documents that should exist. In the dashboard each row has a *Create skeleton* button that writes the three language files with the standard headings (Prompt B, section 3).\n')
    A('| Concept | Rule |\n|---|---|')
    A('| File | `storage/documents/<directory>/<file>.<en\\|fr\\|ar>.md`, written by the dashboard, **never in git**. Public seeds (if any) live in `data/documents/` and the lint refuses a restricted document there |')
    A('| URL alias | `/documents/<directory>/<file>/` by default, or the `alias:` of the front matter. A `.md` suffix serves the raw Markdown to people allowed to read it |')
    A('| Languages | `en`, `fr`, `ar` (right-to-left). The site language chooses the file; a missing language falls back to English and says so. Public, account and customer documents need all three; internal documents may be English only (decision D7) |')
    A('| Access levels | **Public**, **Account** (any signed-in account, for example a candidate), **Customer**, **Team** (staff roles), **Owner**. Optional `roles:` narrows it to named roles. Below Team level, only *Approved* or *Published* files are shown; a file the viewer may not read answers 404 (Account level asks to sign in) |')
    A('| Statuses | Draft, Review, Owner Approval Required, Approved, Published, Superseded, Archived. Staff can set the first three; only the owner sets the rest |')
    A('| Review gate | A document marked *lawyer*, *lawyer (mandatory)*, *accountant*, *broker* or *DPO* cannot be Approved until the reviewer name and date are recorded (`legal_review: done`) |')
    A('| Rendering | Markdown to typed blocks (`src/Markdown.php`), then widgets `blocks/doc/*` and components `doc-meta`, `doc-badge`, `doc-toc`. Money is written as a variable such as `{{ money.base_week|money }}`; pay tokens `{{ hr.* }}` are rejected |')
    A('| History | Every save keeps the previous text under `storage/documents/.versions/`; the editor can reload an older version |\n')
    A('## 2. Honesty rules for every document\n')
    A('- Facts today: **1 developer (the owner), 0 certified experts**; 130,000 is a design equation; the 130 services are designs. No document may say or imply otherwise.')
    A('- Use only facts in the repository or the owner\'s records. What is missing is written **"Not provided by owner"** (fr: *Non fourni par le propriétaire*, ar: *لم يقدّمه المالك*). Never invent a registration number, address, date, price, law article or reviewer.')
    A('- Laws named below were found in the round-8 research and are **starting points for counsel**, not legal advice. Each is marked *to be confirmed by counsel*.')
    A('- No promise of a job, pay, income, return or certification result.\n')
    A('## 3. Legal bases named in this catalogue (to be confirmed by counsel)\n')
    A('| Code | Basis |\n|---|---|')
    for k, v in BASIS.items(): A(f'| {k} | {v} |')
    A('')
    rev_label = {'none': 'No', 'lawyer': 'Lawyer', 'lawyer!': '**Lawyer (mandatory)**', 'accountant': 'Accountant', 'broker': 'Broker', 'dpo': 'DPO and lawyer'}
    vis_label = {'public': 'Public', 'account': 'Account', 'customer': 'Customer', 'team': 'Team', 'owner': 'Owner'}
    sec = 4
    cur = None
    for e in E_:
        if e['group'] != cur:
            cur = e['group']
            A(f'\n## {sec}. {cur}\n'); sec += 1
            A('| ID | Document | Description | Access | Owner (position) | Review | Languages | Basis | Path |\n|---|---|---|---|---|---|---|---|---|')
        A(f"| {e['id']} | {e['title']} | {e['desc']} | {vis_label[e['vis']]} | {e['owner']} | {rev_label.get(e['review'], e['review'])} | {e['langs'].upper().replace(',', ' ')} | {e['basis'] or '-'} | `{e['key']}` |")
    n = len(E_)
    by = {}
    for e in E_: by[e['vis']] = by.get(e['vis'], 0) + 1
    A(f"\n**{n} documents in total.** By access level: " + ', '.join(f"{vis_label[k]} {by[k]}" for k in ['public', 'account', 'customer', 'team', 'owner'] if k in by) + '.')
    mand = sum(1 for e in E_ if e['review'] == 'lawyer!')
    A(f"**{mand} need a lawyer's review before use** (marked mandatory); {sum(1 for e in E_ if e['review'] in ('lawyer','accountant','broker','dpo'))} more need a lawyer, accountant, broker or DPO.\n")
    A(f'## {sec}. Order of writing\n'); sec += 1
    A('1. **Before any pay:** company statutes, registration pack, payroll cost model, employment contract templates, internal regulations, candidate and employee privacy notices, CNSS employer file.')
    A('2. **Before the platform takes a payment from the public:** general terms of sale, pre-contract information sheet, withdrawal notice, refund policy, privacy policy, cookie inventory, INPDP declaration, sub-processor list, legal notices.')
    A('3. **Before the first exam counts:** exam integrity, appeal, accommodation, question-bank security, scheme document, certificate verification notice, training-structure declaration check.')
    A('4. **Before the first client:** service sheets, quote, statement of work, master agreement, SLA, acceptance certificate, invoicing rules.')
    A('5. **Before an application:** Startup label dossier, business plan, funding register, data-room index.')
    A('6. **Then** governance, operations, language and marketing documents.\n')
    A(f'## {sec}. Revision history\n'); 
    A('| Version | Date | Change |\n|---|---|---|\n| 0.1 | 2026-11-30 | 99 document types (docs/missing-posts-and-document-types.md) |\n| 0.2 | 2026-12-02 | Added groups E to L (juridical, commercial law, tax, data protection, Startup Act, training body, employment law, language); access levels, languages, legal bases; feeds the owner dashboard |\n')
    (ROOT / 'docs' / 'official-documents-catalogue.md').write_text('\n'.join(w), encoding='utf-8')
    print('documents', n, 'groups', len(set(e['group'] for e in E_)), 'mandatory-lawyer', mand)


if __name__ == '__main__':
    main()
