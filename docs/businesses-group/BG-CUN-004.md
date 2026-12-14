# BG-CUN-004 — Prospect Research & Verification Protocol

**Organization:** Businesses.group  
**Project:** Centre Urbain Nord Business Acquisition Initiative  
**Document ID:** BG-CUN-004  
**Version:** 1.0  
**Status:** Ready for Implementation  
**Classification:** Internal / Confidential  
**Document Owner:** Businesses.group Owner  
**Geographical Scope:** Centre Urbain Nord, Tunis, Tunisia

---

# 1. Mission

Establish the official research and verification procedure for identifying businesses operating in Centre Urbain Nord.

The protocol must ensure that every registered prospect is:

- Based on an identifiable business entity or independently identifiable commercial operation.
- Associated with a traceable information source.
- Classified according to its actual business activities.
- Supported by an appropriate level of evidence.
- Protected against duplicate registration.
- Ready for qualification and potential membership acquisition.

The objective is to create a reliable business intelligence database for Businesses.group.

# 2. Research Principles

All research activities must respect the following principles:

1. Accuracy over quantity.
2. Verifiable evidence over assumptions.
3. Original sources over copied directory listings.
4. Clear distinction between verified and unverified information.
5. No invented business identities, contacts or activities.
6. No duplicate prospect records.
7. Respect for applicable Tunisian privacy and data protection requirements.
8. Documented research history.
9. Regular information updates.
10. Human review for consequential verification decisions.

# 3. Geographic Research Scope

The research target is Centre Urbain Nord, Tunis.

The acquisition team must maintain a geographic register covering:

- Office buildings.
- Commercial buildings.
- Business centers.
- Professional complexes.
- Commercial premises.
- Coworking facilities.
- Other identifiable business locations.

Each location must receive a unique Building ID.

Recommended identifier:

BG-CUN-BLD-000001

Every discovered business should reference its principal operating location.

Businesses with multiple branches may have one company record and several location records.

# 4. Research Sources

## 4.1 Primary Sources

Give priority to:

- Official company websites.
- Official company contact pages.
- Official social media accounts.
- Direct company communications.
- Publicly accessible business registration information.
- Official institutional business directories.
- Information voluntarily provided by authorized business representatives.

## 4.2 Secondary Sources

Use these for discovery and corroboration:

- Google Maps business listings.
- Public commercial directories.
- Professional networking platforms.
- Industry directories.
- Public trade association listings.
- Public building directories.
- Business center tenant listings.
- Publicly available commercial publications.

Secondary sources must not automatically be considered proof of legal identity.

## 4.3 Physical Research

When appropriate, the acquisition team may conduct physical research:

- Visit commercial buildings.
- Observe publicly displayed company names.
- Consult building directories.
- Identify publicly accessible company signage.
- Confirm the existence of commercial premises.
- Contact companies through official channels.

Do not enter restricted premises or collect private information without authorization.

# 5. Research Workflow

The standard workflow contains twelve stages.

## Stage 1 — Geographic Discovery

Identify a building or business location within CUN.

Create its building record.

Required information:

- Building_ID.
- Building_Name.
- Address.
- Geographic coordinates, when available.
- Building_Type.
- Research_Source.
- Verification_Status.
- Discovery_Date.

## Stage 2 — Building Research

Determine:

- Whether the building is operational.
- Whether it contains commercial premises.
- Whether a public tenant directory exists.
- Whether business names are available.
- Whether management contact information is publicly available.

Register unknown information as unknown rather than estimating it.

## Stage 3 — Business Discovery

Identify businesses associated with the building through:

- Official building directories.
- Company websites.
- Public business listings.
- Physical signage.
- Direct communications.
- Other traceable sources.

Create a preliminary discovery record for every potentially distinct business.

## Stage 4 — Duplicate Detection

Before creating a new company record, search the existing database.

Compare:

- Legal name.
- Commercial name.
- Website domain.
- Public telephone number.
- Registration identifier, where available.
- Address.
- Branch information.

Use a duplicate review process.

Possible results:

- NEW_BUSINESS.
- EXISTING_BUSINESS.
- POSSIBLE_DUPLICATE.
- MULTIPLE_BRANCHES.
- INSUFFICIENT_INFORMATION.

Do not automatically merge records based solely on similar names.

## Stage 5 — Business Identity Verification

Collect available evidence to establish the business identity.

Potential evidence:

- Official registration extract.
- Publicly accessible registry information.
- Official legal documents supplied by the company.
- Official website identifying the business.
- Direct confirmation from an authorized representative.

Distinguish between:

- Legal existence verified.
- Commercial operation verified.
- Public identity partially verified.
- Identity not yet verified.

A website or social media page alone does not prove legal registration.

## Stage 6 — Operational Verification

Determine whether the business is currently operating.

Possible evidence:

- Current company announcements.
- Active official website.
- Recent official publications.
- Direct confirmation.
- Current business premises.
- Recent commercial activity.

Assign one of these statuses:

- ACTIVE_CONFIRMED.
- ACTIVE_INDICATED.
- INACTIVE_CONFIRMED.
- CLOSED_CONFIRMED.
- UNKNOWN.

Do not equate an inactive website with a closed business.

## Stage 7 — Business Activity Verification

Identify the company's actual activities.

Record:

- Main products.
- Main services.
- Target customers.
- Main market.
- Business specialization.
- Additional activities.

Assign one primary BG category and any appropriate secondary categories according to BG-CUN-003.

## Stage 8 — Contact Information Verification

Collect official business contact channels.

Preferred information:

- Official business email.
- Official telephone number.
- Official website.
- Public business address.
- Official contact form.
- Authorized business representative.

Record:

- Contact_Type.
- Contact_Value.
- Contact_Source.
- Verification_Date.
- Verification_Method.
- Contact_Status.

Contact status:

- VERIFIED.
- SOURCE_CONFIRMED.
- UNVERIFIED.
- INVALID.
- OUTDATED.

Do not treat a publicly displayed contact detail as proof that a particular individual controls the business.

## Stage 9 — Decision-Maker Identification

Identify an appropriate business representative when possible.

Examples:

- Owner.
- Founder.
- Managing director.
- General manager.
- Commercial director.
- Authorized partnership representative.

Record only information relevant to legitimate business communication.

Do not guess personal email addresses or collect unnecessary private information.

## Stage 10 — Evidence Registration

Every material finding must have an evidence record.

Evidence fields:

- Evidence_ID.
- Prospect_ID.
- Evidence_Type.
- Source_Name.
- Source_URL.
- Source_Date.
- Research_Date.
- Information_Supported.
- Reliability_Level.
- Researcher_ID.
- Verification_Notes.

Preserve the original source reference and retrieval date.

## Stage 11 — Verification Review

A reviewer evaluates the available information.

Possible decisions:

- VERIFIED.
- PARTIALLY_VERIFIED.
- VERIFICATION_PENDING.
- REJECTED.
- INSUFFICIENT_EVIDENCE.

A reviewer must be able to identify which evidence supports each decision.

## Stage 12 — Prospect Registration

After duplicate review, create or update the authoritative prospect record in BG-CUN-001.

Assign:

BG-CUN-P-000001

The identifier must be generated sequentially and never reused.

The record becomes available for BG-CUN-002 qualification.

# 6. Verification Levels

Use the following four levels.

## V0 — Discovered

A business name or possible commercial operation has been identified.

No sufficient verification has been completed.

## V1 — Existence Verified

There is credible evidence that the business or commercial operation exists.

## V2 — Identity Verified

The business identity has been corroborated using appropriate official or reliable evidence.

## V3 — Operationally Verified

The business identity, principal activity and current operation have been sufficiently verified.

Important distinction: V3 does not automatically mean that all legal, financial or regulatory aspects of the business have been audited.

# 7. Confidence and Evidence Reliability

Evidence reliability must be recorded separately from verification level.

| Reliability | Definition |
|---|---|
| R1 | Official primary source |
| R2 | Direct company confirmation |
| R3 | Credible independent source |
| R4 | Secondary directory or listing |
| R5 | Unconfirmed observation or lead |

Multiple independent sources should be used for important claims whenever practical.

Copied information across multiple directories does not count as independent corroboration.

# 8. Research Quality Control

Every research record must undergo:

- Duplicate screening.
- Source review.
- Business identity review.
- Geographic relevance review.
- Classification review.
- Contact information review.
- Evidence completeness review.

High-priority prospects must receive additional review before an invitation is issued.

# 9. Research Team Responsibilities

## Research Operator

Responsible for:

- Discovering businesses.
- Collecting public business information.
- Recording sources.
- Creating preliminary records.
- Identifying potential duplicates.

## Verification Operator

Responsible for:

- Reviewing evidence.
- Confirming identity.
- Checking operational information.
- Updating verification levels.
- Reporting inconsistencies.

## Classification Operator

Responsible for:

- Assigning primary categories.
- Registering secondary activities.
- Identifying category gaps.
- Maintaining classification consistency.

## Acquisition Manager

Responsible for:

- Reviewing completed prospect records.
- Coordinating qualification.
- Approving invitation readiness.
- Assigning follow-up responsibilities.

## Businesses.group Owner

Retains ultimate governance and policy authority.

One person may initially perform multiple roles, but the database must preserve role attribution.

# 10. Database Requirements

The research system should use the following tables.

## bg_research_records

- research_id
- building_id
- researcher_id
- discovery_date
- research_status
- research_method
- research_notes

## bg_evidence

- evidence_id
- prospect_id
- research_id
- evidence_type
- source_name
- source_url
- source_date
- retrieval_date
- information_supported
- reliability_level
- verification_status

## bg_verification_records

- verification_id
- prospect_id
- verification_level
- identity_status
- operational_status
- activity_status
- reviewer_id
- verification_date
- review_notes

## bg_business_contacts

- contact_id
- prospect_id
- contact_type
- contact_value
- contact_source
- verification_status
- last_verified_at

## bg_research_duplicates

- duplicate_id
- prospect_id
- matched_prospect_id
- matching_reason
- review_status
- resolution
- reviewer_id

## bg_buildings

- building_id
- building_name
- address
- latitude
- longitude
- building_type
- verification_status
- research_status

# 11. Data Protection and Security

Businesses.group must:

1. Collect only information relevant to legitimate business acquisition.
2. Prefer company-level contact information.
3. Respect applicable Tunisian personal data protection law and other applicable requirements.
4. Establish an appropriate lawful basis before processing personal information.
5. Apply access controls to confidential information.
6. Maintain retention and correction procedures.
7. Avoid unauthorized data sharing.
8. Provide appropriate contact preferences and opt-out handling.
9. Protect research records from unauthorized modification.
10. Review external data sources for applicable usage restrictions.

Public availability does not mean unrestricted permission to republish or process personal data.

# 12. Research Performance Indicators

Track:

- Buildings discovered.
- Buildings verified.
- Companies discovered.
- Unique companies identified.
- Duplicate records detected.
- V0 prospects.
- V1 prospects.
- V2 prospects.
- V3 prospects.
- Primary categories assigned.
- Verified business contacts.
- Research completion rate.
- Average verification time.
- Researcher productivity.
- Verification rejection rate.
- Information freshness rate.

Quality must be measured alongside quantity.

# 13. Research Completion Conditions

A prospect is ready for qualification when:

- A unique prospect record exists.
- Geographic relevance is established.
- Duplicate screening is complete.
- Business activity is sufficiently understood.
- Primary category is assigned provisionally or confirmed.
- Supporting evidence is recorded.
- Verification status is explicitly documented.

A prospect may remain in the database even when it does not meet qualification readiness.

# 14. Research Operating Rules

- Never invent missing information.
- Never assign an unsupported verification status.
- Never confuse a building with a business.
- Never confuse a commercial brand with its legal entity without recording the distinction.
- Never merge branches into separate companies without checking ownership and legal identity.
- Never issue membership approval based solely on research data.
- Never treat an invitation as membership acceptance.
- Preserve historical research and verification decisions.
- Record corrections and their sources.

# 15. Completion Criteria

BG-CUN-004 is operational when:

1. Research workflows are documented.
2. Geographic building discovery is implemented.
3. Business discovery procedures are available.
4. Duplicate detection is implemented.
5. Evidence records are supported.
6. Verification levels are controlled.
7. Contact information is traceable.
8. Classification is connected to BG-CUN-003.
9. Research results feed BG-CUN-001.
10. Quality-control reporting is available.

**Final principle:**

Businesses.group must know the difference between a business that has merely been discovered, one that has been identified, one that has been verified and one that is ready for a business relationship.

Trustworthy acquisition begins with trustworthy information.
