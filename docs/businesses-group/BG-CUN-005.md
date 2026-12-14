# BG-CUN-005 — Prospect Acquisition Pipeline

**Organization:** Businesses.group  
**Project:** Centre Urbain Nord Business Acquisition Initiative  
**Document ID:** BG-CUN-005  
**Version:** 1.0  
**Status:** Ready for Implementation  
**Classification:** Internal / Confidential  
**Document Owner:** Businesses.group Owner  
**Geographical Scope:** Centre Urbain Nord, Tunis, Tunisia

---

# 1. Mission

Establish the complete operational pipeline for converting identified businesses into active Businesses.group members.

The pipeline must coordinate:

- Prospect discovery.
- Business verification.
- Business classification.
- Prospect qualification.
- Category allocation.
- Invitation.
- Follow-up.
- Meetings.
- Membership applications.
- Approval.
- Agreement acceptance.
- Membership activation.
- Post-activation engagement.

The system must be measurable, traceable, scalable and compatible with future geographic expansion.

# 2. Strategic Objectives

The acquisition pipeline has eight primary objectives:

1. Build a verified database of potential members.
2. Prioritize prospects according to ecosystem value.
3. Recruit businesses across complementary sectors.
4. Support the initial 163-category welcome membership campaign.
5. Minimize manual acquisition administration.
6. Maintain a complete history of prospect interactions.
7. Convert qualified prospects into active members.
8. Establish a repeatable acquisition process for other Tunisian and international markets.

# 3. Pipeline Architecture

The acquisition pipeline contains twelve principal stages.

| Stage | Name | Responsible Outcome |
|---|---|---|
| P01 | Discovery | Business identified |
| P02 | Registration | Prospect record created |
| P03 | Verification | Evidence reviewed |
| P04 | Classification | Primary category assigned |
| P05 | Qualification | Prospect evaluated |
| P06 | Prioritization | Acquisition priority assigned |
| P07 | Category Allocation | Potential category position identified |
| P08 | Invitation | Membership opportunity communicated |
| P09 | Engagement | Interest and objections recorded |
| P10 | Application | Membership application submitted |
| P11 | Approval | Membership decision completed |
| P12 | Activation | Membership becomes active |

Every stage must have entry conditions, completion conditions, an assigned responsible person and a recorded timestamp.

# 4. Stage P01 — Business Discovery

**Objective:** Identify potentially suitable businesses.

Activities:

- Identify buildings and business locations.
- Research companies operating in CUN.
- Discover business activities.
- Identify official business websites and public contacts.
- Identify potential strategic businesses.
- Record the source of every discovery.

Entry condition: An acquisition research campaign exists.

Completion condition: A preliminary business discovery record is available.

Output:

- Discovery record.
- Building reference.
- Preliminary company identity.
- Research source.

# 5. Stage P02 — Prospect Registration

**Objective:** Create the authoritative prospect record.

Activities:

- Search for existing records.
- Check for duplicates.
- Assign a unique prospect identifier.
- Register the legal and commercial names separately.
- Register location and available contact channels.
- Link the research record.

Identifier:

BG-CUN-P-000001

Entry condition: A business discovery record exists.

Completion condition: A unique prospect record is created or matched with an existing company.

# 6. Stage P03 — Verification

**Objective:** Establish the reliability of prospect information.

Activities:

- Verify business existence.
- Verify legal identity where possible.
- Verify operational status.
- Review available evidence.
- Validate geographic relevance.
- Check contact information.

Verification levels:

- V0: Discovered.
- V1: Existence verified.
- V2: Identity verified.
- V3: Operationally verified.

Entry condition: A prospect record exists.

Completion condition: Verification status and supporting evidence are recorded.

Only prospects satisfying the applicable mandatory verification gates can proceed to membership approval.

# 7. Stage P04 — Business Classification

**Objective:** Determine the prospect's primary and secondary business categories.

Activities:

- Identify principal activity.
- Review products and services.
- Assign one primary category.
- Assign relevant secondary categories.
- Check the 163-category welcome catalogue.
- Identify missing classifications.

Entry condition: Sufficient business activity information is available.

Completion condition: A classification record exists.

Classification reference: BG-CUN-003.

# 8. Stage P05 — Prospect Qualification

**Objective:** Measure potential value to Businesses.group.

Apply the eight BG-CUN-002 qualification criteria:

| Criterion | Maximum |
|---|---:|
| Business Legitimacy & Reliability | 15 |
| Products, Services & Expertise | 15 |
| Ecosystem Contribution Potential | 20 |
| Demand for Other Members' Services | 10 |
| Business Complementarity | 15 |
| Collaboration Readiness | 10 |
| Growth & Expansion Potential | 10 |
| Strategic Importance | 5 |
| Total | 100 |

Output:

- Qualification score.
- Confidence level.
- Priority class.
- Evaluation notes.
- Qualification decision.

A prospect may be retained in the database without being qualified.

# 9. Stage P06 — Acquisition Prioritization

**Objective:** Determine the order in which prospects should receive acquisition attention.

Priority classes:

- A+: 85–100.
- A: 75–84.
- B: 65–74.
- C: 50–64.
- D: 35–49.
- E: 0–34.

Additional considerations:

- Missing strategic sectors.
- Category availability.
- Potential member relationships.
- Geographic concentration.
- Acquisition cost.
- Decision-maker accessibility.
- Current campaign objectives.

A priority score does not automatically guarantee membership.

Output: An ordered acquisition work queue.

# 10. Stage P07 — Category Allocation

**Objective:** Manage the initial 163-category welcome membership opportunity.

Each category has an allocation status:

- AVAILABLE.
- UNDER_REVIEW.
- RESERVED.
- OFFERED.
- ACCEPTED.
- DECLINED.
- EXPIRED.
- ACTIVATED.

Rules:

1. A business can have multiple secondary categories.
2. The welcome campaign assigns one primary category position to each selected business.
3. A category cannot have two simultaneous active welcome allocations.
4. A reservation is not a membership.
5. An invitation is not an accepted allocation.
6. An accepted allocation is not an activated membership.
7. All category allocation changes must be recorded.
8. Expired or declined positions may be offered to other prospects.

The campaign must support the Business-tier welcome opportunity before 2027, subject to published terms and eligibility.

Output: A category allocation record.

# 11. Stage P08 — Invitation

**Objective:** Present a personalized Businesses.group membership opportunity.

Invitation content must communicate:

- What Businesses.group is.
- Why the business was selected.
- The ecosystem's business-to-business model.
- Opportunities for cooperation.
- Business-tier membership.
- Welcome membership conditions.
- The applicable deadline.
- The next step to express interest.

Invitation channels:

- Official business email.
- Website contact form.
- Authorized direct business communication.
- Professional meetings.
- Other lawful business communication channels.

Each invitation must have:

- Invitation_ID.
- Prospect_ID.
- Invitation_Date.
- Channel.
- Message_Version.
- Category_Offered.
- Response_Deadline.
- Delivery_Status.

Output: Invitation history.

# 12. Stage P09 — Engagement

**Objective:** Establish whether the prospect is interested.

Track:

- Invitation delivered.
- Invitation opened, if legitimately available.
- Response received.
- Interest expressed.
- Questions received.
- Objections raised.
- Meeting requested.
- Follow-up required.
- Decline received.

Engagement statuses:

- NO_RESPONSE.
- DELIVERY_FAILED.
- INTERESTED.
- NEEDS_INFORMATION.
- MEETING_REQUESTED.
- NOT_INTERESTED.
- FOLLOW_UP_REQUIRED.

Follow-up policy:

- First follow-up: approximately 3 business days after delivery.
- Second follow-up: approximately 7 business days later.
- Final follow-up: approximately 14 business days after the second follow-up.

These are suggested operational intervals. Respect any response, opt-out or contact restrictions immediately.

Output: Engagement history and next action.

# 13. Stage P10 — Membership Application

**Objective:** Collect the necessary information and agreement from the prospective member.

Application information:

- Legal business identity.
- Commercial name.
- Registration information, where applicable.
- Principal business category.
- Additional business activities.
- Authorized representative.
- Official business contact.
- Website.
- Membership tier.
- Business profile.
- Services and products offered.
- Services and products needed.
- Collaboration interests.
- Acceptance of membership terms.
- Required supporting documentation.

Application statuses:

- DRAFT.
- SUBMITTED.
- INCOMPLETE.
- INFORMATION_REQUESTED.
- RESUBMITTED.
- UNDER_REVIEW.

Output: Complete membership application.

# 14. Stage P11 — Membership Approval

**Objective:** Determine whether the applicant satisfies the applicable membership requirements.

Review:

- Identity verification.
- Authority of the representative.
- Application completeness.
- Eligibility.
- Membership terms.
- Category allocation.
- Relevant legal requirements.

Approval statuses:

- PENDING.
- APPROVED.
- REJECTED.
- MORE_INFORMATION_REQUIRED.
- WITHDRAWN.

Every decision must include:

- Decision_ID.
- Applicant_ID.
- Reviewer_ID.
- Decision_Date.
- Decision_Status.
- Decision_Reason.
- Supporting references.

Membership approval must not be automated solely from a prospect score.

# 15. Stage P12 — Membership Activation

**Objective:** Convert an approved applicant into an active member.

Activation checklist:

1. Membership application approved.
2. Authorized representative confirmed.
3. Membership terms accepted.
4. Applicable payment or welcome entitlement confirmed.
5. Business profile completed.
6. Primary category assigned.
7. Member account created.
8. Account credentials securely established.
9. Member access permissions assigned.
10. Welcome communication delivered.
11. Member onboarding instructions provided.
12. Member status changed to ACTIVE.

Output:

- Member_ID.
- Membership_Start_Date.
- Membership_Tier.
- Membership_Status.
- Primary_Category.
- Account_Status.

The first 163 welcome businesses should receive the applicable Business-tier entitlement according to the campaign terms. No payment should be assumed or recorded as received when the membership is provided free.

# 16. Post-Activation Stage — Member Development

Activation is not the end of acquisition.

The system should continue monitoring:

- Profile completion.
- Business offers.
- Business needs.
- Member-to-member introductions.
- Potential exchanges.
- Confirmed business exchanges.
- Member engagement.
- Renewal eligibility.
- Member satisfaction.
- Membership status.

The objective is to turn membership into practical business cooperation.

# 17. Pipeline Status Management

The system must distinguish:

A. Research status.

B. Verification status.

C. Qualification status.

D. Acquisition pipeline status.

E. Category allocation status.

F. Application status.

G. Membership status.

These are independent lifecycle dimensions.

For example, a business may be:

- Verification: V3.
- Qualification: A.
- Acquisition: INVITED.
- Category allocation: OFFERED.
- Application: NOT_SUBMITTED.
- Membership: NOT_ACTIVE.

Do not force these independent states into one overloaded status field.

# 18. Rejection, Withdrawal and Re-entry

A prospect may:

- Decline an invitation.
- Withdraw an application.
- Fail verification.
- Become inactive.
- Request no further contact.
- Become ineligible under applicable membership rules.

The system must preserve historical information.

A prospect may be reconsidered when circumstances change, provided there is no outstanding restriction against further contact.

Never delete historical membership or acquisition decisions merely to make reporting appear better.

# 19. Acquisition Roles

## Research Operator

Discovers businesses and maintains research records.

## Verification Operator

Reviews identity, evidence and business activities.

## Qualification Operator

Evaluates prospects using BG-CUN-002.

## Acquisition Manager

Controls priorities, invitations, meetings and follow-ups.

## Membership Reviewer

Reviews applications and eligibility.

## Onboarding Operator

Creates accounts and activates approved members.

## Businesses.group Owner

Maintains overall authority, governance and policy approval.

These responsibilities may initially be performed by one person or a small team.

# 20. Database Integration

Recommended operational tables:

## bg_acquisition_pipeline

- pipeline_id
- prospect_id
- current_stage
- stage_status
- assigned_operator_id
- priority_class
- next_action
- next_action_date
- created_at
- updated_at

## bg_pipeline_history

- history_id
- pipeline_id
- previous_stage
- new_stage
- previous_status
- new_status
- changed_by
- change_reason
- changed_at

## bg_invitations

- invitation_id
- prospect_id
- category_id
- message_version
- channel
- sent_at
- delivery_status
- response_deadline

## bg_engagements

- engagement_id
- prospect_id
- interaction_type
- channel
- interaction_date
- interaction_summary
- outcome
- next_action

## bg_membership_applications

- application_id
- prospect_id
- submitted_at
- application_status
- review_status
- decision_id

## bg_category_allocations

- allocation_id
- prospect_id
- category_id
- allocation_status
- allocated_at
- expiration_date
- released_at

## bg_memberships

- membership_id
- prospect_id
- member_id
- membership_tier
- membership_status
- start_date
- end_date
- entitlement_type

# 21. Automation Requirements

The acquisition platform should support:

- Automatic prospect ID generation.
- Duplicate warnings.
- Automatic qualification calculations.
- Automatic priority classification.
- Category availability checking.
- Follow-up reminders.
- Invitation templates.
- Application notifications.
- Approval notifications.
- Membership activation workflows.
- Audit logs.
- Acquisition dashboard updates.

Automation must never independently approve a business without the required human review.

# 22. Acquisition Dashboard

The dashboard should display:

**Research**
- Businesses discovered.
- Unique prospects.
- Verified prospects.
- Prospects by location.

**Qualification**
- Prospects by score.
- A+ and A prospects.
- Qualified prospects by sector.

**Campaign**
- Invitations sent.
- Invitations delivered.
- Interested businesses.
- Meetings scheduled.
- Applications submitted.

**Membership**
- Approved members.
- Activated members.
- Welcome category positions.
- Available categories.
- Membership conversion rate.

**Business Ecosystem**
- Offers registered.
- Needs registered.
- Potential matches.
- Confirmed exchanges.

# 23. Performance Indicators

Calculate:

Prospect verification rate:

Verified prospects / Total discovered prospects × 100.

Qualification rate:

Qualified prospects / Verified prospects × 100.

Invitation rate:

Invited prospects / Qualified prospects × 100.

Application rate:

Submitted applications / Invited prospects × 100.

Membership conversion rate:

Activated members / Invited prospects × 100.

Category activation rate:

Activated welcome categories / 163 × 100.

Also track average time between each pipeline stage.

# 24. Operating Governance

- Every stage transition must be traceable.
- No invitation should be represented as a membership.
- No reserved category should be represented as occupied by an active member.
- No applicant should be activated before approval.
- All follow-up activities must respect communication preferences.
- All category allocations must be auditable.
- All membership decisions must be documented.
- All active member records must be linked to their originating prospect records.

# 25. Completion Criteria

BG-CUN-005 is operational when:

1. All twelve pipeline stages are implemented.
2. Stage transitions are controlled.
3. Historical pipeline changes are preserved.
4. Category allocation is connected.
5. Invitations and follow-ups are recorded.
6. Membership applications are supported.
7. Approval procedures are implemented.
8. Membership activation is connected to the member database.
9. Automation and notifications are operational.
10. Acquisition reporting is available.

# 26. Final Principle

Businesses.group must not operate as a static directory or a collection of invitation emails.

It must operate as a structured business acquisition and relationship-development system.

Every prospect must have a traceable journey.

Every member must have an approved membership.

Every category allocation must be accountable.

Every business relationship must be based on mutual value and explicit agreement.

**The objective is not merely to acquire 163 businesses. It is to establish the first 163 complementary businesses in a functioning business ecosystem.**