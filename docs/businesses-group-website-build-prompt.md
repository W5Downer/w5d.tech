# Businesses.group — W5D pages and the complete website build prompt

**Status: DECIDED — owner delegation, 2026-12-05 (version 1.2).** The pyramid model (Member → Leader → Partner → Founder, ten levels each) and every decision E1–E15 and a–g are recorded in `docs/businesses-group/00-pyramid-and-decisions-v1.2.md`. **No further verification or validation is needed from the owner to build.** Human launch gates (G1–G5) block only public opening. Nothing in this file is a legal opinion.

**Scope.** This is the second half of the round-9 request: everything about **businesses.group**. Everything about W5D (adjustments, recruitment waves, services) is in `docs/w5d-adjustments-and-refinements.md`.

| Part | Content | Reader |
|---|---|---|
| **A** | The pages W5D must add to say how it relates to Businesses.group as **founder, partner and member**: outlines in English, French and Arabic, and image prompts | the W5D builder |
| **B** | **One complete prompt** to develop the businesses.group website with the same design, backend, authentication and third-party integrations as W5D | an AI developer or a developer |
| **C** | What to attach to the prompt, the recorded decisions, launch gates, and what is unverified | the owner / builder |

**Safety rule for this file.** It is written to be handed to an outside AI. It therefore contains **no secret, no password, no key, no owner-portal address and no `.env` value**. Where the real W5D uses one, the prompt says "the owner-chosen secret mount" and "environment variable".

**Attachments the prompt relies on** (all in `docs/businesses-group/`): `00-pyramid-and-decisions-v1.2.md` (the pyramid model and the decisions), `01-classification-framework-v1.1.md`, `02-documentation-register-v1.1.md`, `03-platform-description-and-feature-catalogue-v1.1.md`, `taxonomy-v1.1.json` (15 sectors, 165 categories, machine-readable, checked by script), `services-crosswalk-draft.csv` (W5D's 130 services against the categories; every row is *declared by W5D*).

---

## Part A — Pages W5D adds for Businesses.group

### A.1 How I read "founder, partner, member"

The pasted decisions say: W5D's primary category is **C01 Software Development**, secondary **C02, J04, J06, J09**; W5D is a **disclosed operator-affiliated member**; the platform has **no internal currency or transferable credits**; Businesses.group documents govern Businesses.group only.

I therefore read the three roles as three **different kinds of statement**, each on its own page, because mixing them is where a reader would be misled:

| Role | What the page says | What it must never say |
|---|---|---|
| **Founder** | W5D's owner is the person behind the Businesses.group idea, and W5D is the **Founding Member for category C01** (a seat any category may have, time-limited, never permanent exclusivity) | That W5D is the legal operator of Businesses.group (the operator's legal entity is **not decided**: document BG-066 is only *proposed*), or that founding gives priority |
| **Partner** | How another business can work with W5D **through** Businesses.group, using only services whose status permits it (W5D page Partners) | That any of the 130 services can be commissioned today (today almost all are *Planned*) |
| **Member** | W5D's own member profile as seen in the directory: categories, capabilities, needs, verification state, operator-affiliated badge | Any ranking, badge or fee advantage; any claim not evidenced |

If the owner meant something different by "founder" (for example: W5D as the **company that builds and operates** the site), that is a different, riskier statement; it needs BG-066 first (decision **E1**).

### A.2 Pages to add on w5d.tech (all three languages, existing block types, one `btn-peak` per section)

| # | URL | Title (EN) | Role | Indexed |
|---|---|---|---|---|
| P1 | `/businesses-group/` | W5D and Businesses.group | hub: the three relations, and the one-sentence disclosure | yes |
| P2 | `/businesses-group/founder/` | W5D, founding member of the Software Development category | **founder** | yes |
| P3 | `/businesses-group/partner/` | Work with W5D through Businesses.group | **partner** | yes |
| P4 | block on `/partners/` | "On Businesses.group" paragraph (not a page) | partner | with Partners |
| P5 | `/businesses-group/member/` | W5D as a member: profile, categories, status | **member** | yes |
| P6 | `/businesses-group/services/` | Which W5D services belong to which category, with their status | crosswalk, member | yes |
| P7 | `/businesses-group/limits/` | What this relationship does not mean | disclosure | yes |

Navigation: one link "Businesses.group" in the footer only (not the main menu: the home page already carries too many audiences, see W5D item A8). `config/social.php`: `og-businesses-group` for all of them. Sitemap: P1, P2, P3, P5, P6, P7. The domain businesses.group is today an OVH placeholder ("site under construction", noindex); **links must say "coming" and must not link until the site answers** (the pages show a "not yet open" note driven by variable `bg.site_state`: coming | open).

New variables (no typed claims): `bg.site_state`, `bg.operator_disclosure` (the sentence below), `bg.w5d_primary` (C01), `bg.w5d_secondary` (C02, J04, J06, J09), `bg.taxonomy_version` (1.1), `bg.founding_state` (not opened | open | closed). New lint rule 11: the words "founder", "partner", "member" must not appear on W5D pages without the disclosure component `<x-bg-disclosure />` in the same page.

### A.3 The disclosure sentence (one component, used on P1 to P7 and wherever Businesses.group is mentioned)

| EN | FR | AR |
|---|---|---|
| W5D TECH is an operator-affiliated member of Businesses.group. It is disclosed as such and receives no preferential ranking, visibility, fees, verification treatment or dispute outcome. | W5D TECH est un membre affilié à l'opérateur de Businesses.group. Elle est déclarée comme telle et ne reçoit aucun classement, visibilité, frais, traitement de vérification ni issue de litige préférentiels. | W5D TECH عضو تابع لمشغّل Businesses.group. يُصرَّح بذلك ولا تحصل على أي أفضلية في الترتيب أو الظهور أو الرسوم أو التحقق أو نتائج النزاعات. |

Note: "operator-affiliated" means *owned or controlled by the platform owner or operator*. The sentence does not name the operator, because the operator entity is undecided (BG-066).

### A.4 P1 — hub `/businesses-group/`

| Section | EN | FR | AR |
|---|---|---|---|
| Hero | W5D and Businesses.group. **Three relations, said plainly.** | W5D et Businesses.group. **Trois liens, dits simplement.** | W5D وBusinesses.group. **ثلاث علاقات بوضوح.** |
| Lead | Businesses.group is a separate platform where businesses complete each other. W5D is one of its members. This page explains how, and what it does not mean. | Businesses.group est une plateforme distincte où les entreprises se complètent. W5D en est un membre. Cette page explique comment, et ce que cela ne signifie pas. | Businesses.group منصة مستقلة تُكمِّل فيها الأعمال بعضها. W5D أحد أعضائها. تشرح هذه الصفحة كيف، وما لا تعنيه العلاقة. |
| Cards (3) | Founding member · Partner · Member | Membre fondateur · Partenaire · Membre | عضو مؤسس · شريك · عضو |
| Notice | `<x-bg-disclosure />` | idem | idem |
| State line | Businesses.group is {{ bg.site_state_label }}. | Businesses.group est {{ bg.site_state_label }}. | حالة Businesses.group: {{ bg.site_state_label }}. |
| CTAs | Read the limits (peak) · See W5D's categories | Lire les limites · Voir les catégories de W5D | اقرأ الحدود · اطّلع على فئات W5D |

### A.5 P2 — founder `/businesses-group/founder/`

- **Hero:** "Founding member for Software Development. **A seat, not a crown.**" / « Membre fondateur du développement logiciel. **Un siège, pas une couronne.** » / «عضو مؤسس لفئة تطوير البرمجيات. **مقعد لا تاج.**»
- **Sections:** (1) What a founding member is: one representative per category; reservation is time-limited; unused seats are released publicly; no permanent exclusivity. (2) W5D's seat: category C01, with the date and state from `bg.founding_state`. (3) What a founding member receives: the founding badge and a number, **and nothing else** (no ranking, no fee, no verification advantage). (4) What W5D commits to: apply the same founding terms as everyone, publish its profile, accept the same verification. (5) Disclosure component.
- **Honesty line:** "Founding member number: assigned by the platform when it opens. Not yet assigned." / « Numéro de membre fondateur : attribué par la plateforme à son ouverture. Pas encore attribué. » / «رقم العضو المؤسس: تمنحه المنصة عند افتتاحها. لم يُمنح بعد.»
- **Not on the page:** the owner's biography as a credential; any claim about the number of members; "first", "leading", "largest".

### A.6 P3 — partner `/businesses-group/partner/`

- **Hero:** "Work with W5D **through Businesses.group.**" / « Travaillez avec W5D **via Businesses.group.** » / «اعمل مع W5D **عبر Businesses.group.**»
- **Sections:** (1) Four ways to transact on Businesses.group (direct reciprocal, multilateral, hybrid, conventional), one sentence each; recording an exchange does not make it enforceable or tax-exempt. (2) What W5D can offer today: a **computed table** from the service catalogue (status *Available on request* or *Delivered with evidence* only; today it is empty, with "No service is available on request yet. As of {{ date }}."). (3) What W5D is looking for (needs) as declared in its profile, if any. (4) How a request starts: through the Businesses.group exchange proposal, or the existing W5D engagement flow; never both for one job. (5) Referral: for activities W5D does not deliver (regulated or outside its business), the page says "ask a member in that category".
- **Notice:** "No internal currency. No transferable credits. W5D's own part, price and payment rules apply to W5D services and are not Businesses.group rules." / « Pas de monnaie interne. Pas de crédits transférables. Les règles de parts, de prix et de paiement de W5D s'appliquent aux services de W5D ; ce ne sont pas des règles de Businesses.group. » / «لا عملة داخلية ولا أرصدة قابلة للتحويل. قواعد W5D للأجزاء والأسعار والدفع تخص خدمات W5D وليست قواعد Businesses.group.»
- This is the scope-separation rule of the register: a member's own policies are not presented as platform instruments.

### A.7 P4 — block on `/partners/`

Title: "On Businesses.group" / « Sur Businesses.group » / «على Businesses.group». Text: "W5D is a member of Businesses.group. Partners may propose an exchange there. Only services whose status permits it can be proposed." (FR: « W5D est membre de Businesses.group. Les partenaires peuvent y proposer un échange. Seuls les services dont le statut le permet peuvent être proposés. » AR: «W5D عضو في Businesses.group. يمكن للشركاء اقتراح تبادل هناك. لا يُقترح إلا ما تسمح به حالة الخدمة.») with the disclosure component and a link to P3.

### A.8 P5 — member `/businesses-group/member/`

The page renders the **same fields as a Businesses.group profile** (so the two sites show the same record), read from the W5D catalogue:

| Field | Value (source) |
|---|---|
| Primary category | C01 Software Development (`bg.w5d_primary`) |
| Secondary categories | C02, J04, J06, J09 (`bg.w5d_secondary`) |
| Business type | Platform business (BT-025) and Consultancy (BT-019): *to confirm by the owner* |
| Capabilities | computed from catalogue rows with status above *Planned* (today none, so the page says "Not yet evidenced") |
| Needs | owner-written (empty until the owner writes them) |
| Verification | state read from Businesses.group when open; until then "Not yet verified" |
| Operator affiliation | "Operator-affiliated member" badge, always shown |
| Languages | English, French, Arabic |
| Location | Tunisia |

- **Hero:** "W5D as a member. **Same fields as everyone.**" / « W5D comme membre. **Les mêmes champs que tous.** » / «W5D كعضو. **الحقول نفسها كغيرها.**»
- **Note:** the date of the last sync and "Reality today: one developer in Tunisia; no certified experts yet" (the standing honest line, from variables).

### A.9 P6 — crosswalk `/businesses-group/services/`

- **Block:** a table built from `service_categories` and `service_catalogue` (W5D item 4.3): service, macro work, primary category, secondary categories, status chip, date. Filters by macro work and by sector (A to O).
- **Rules:** a mapping appears publicly only when the owner marks it *confirmed* (the CSV starts as *proposed*); the 16 services flagged regulated show "Referral or coordination only" or "Regulated: licensed provider required"; no row says "available" unless the status says so.
- **Hero:** "Where each W5D service belongs. **With its status.**" / « Où se place chaque service de W5D. **Avec son statut.** » / «أين تقع كل خدمة من W5D. **مع حالتها.**»
- **Sentence:** "Eighty of the 165 categories are touched by a W5D service; the other categories belong to Businesses.group members, not to W5D." The number 80 is **computed**, never typed (today's value comes from the draft crosswalk, which is unconfirmed).

### A.10 P7 — limits `/businesses-group/limits/`

Bulleted, plain. EN: "W5D is not the legal operator of Businesses.group unless and until a page says so. Membership gives no priority in ranking, visibility, fees, verification or disputes. A recorded exchange is not automatically enforceable or tax-exempt. Businesses.group has no internal currency and no transferable credits. W5D's services follow W5D's status labels. Registration status of any entity is shown in its own legal notice." FR and AR follow the same bullets (to translate at build time with the same terms as the disclosure sentence).

### A.11 Image prompts for the Businesses.group pages (ids continue from the W5D file: img-0369 to img-0392 are reserved there)

The standard clause and style are the repository's. **Brand:** the W5D logo is attached; **do not invent a Businesses.group logo** (none exists in the pasted files); where a "second brand" is needed, depict an abstract two-ring knot, labelled nowhere.
#### Cards

##### img-0393 — Businesses.group: P1 hub

- File: `htdocs/assets/_base/images/cards/img-0393.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Businesses.group: P1 hub": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Two rings of light, one large and one small, linked like chain loops, standing on a platform; a thin bridge to a distant, still-dim city skyline representing a platform that is not yet open. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

##### img-0394 — Businesses.group: P2 founder

- File: `htdocs/assets/_base/images/cards/img-0394.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Businesses.group: P2 founder": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A single reserved seat (a chair with a ribbon, not a throne) at the head of a round table with fifteen identical empty seats around it; a small timer arc above the ribbon to show the reservation is time-limited. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

##### img-0395 — Businesses.group: P3 partner

- File: `htdocs/assets/_base/images/cards/img-0395.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Businesses.group: P3 partner": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Two workshops facing each other across a small canal, a plank bridge between them carrying boxes; four different bridge shapes drawn lightly in the background for the four exchange models, no arrows of money. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

##### img-0396 — Businesses.group: P5 member

- File: `htdocs/assets/_base/images/cards/img-0396.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Businesses.group: P5 member": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A directory wall of fifteen identical doors in different colours; one door stands slightly open with a small lamp, the W5D mark on its nameplate; every door has the same size and light, nothing is larger. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

##### img-0397 — Businesses.group: P6 crosswalk

- File: `htdocs/assets/_base/images/cards/img-0397.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Businesses.group: P6 crosswalk": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A pegboard of 15 columns of small tiles in the five macro-work colours with thin threads linking five tiles to larger category cards; most tiles are dim, a few are lit; no numbers. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

##### img-0398 — Businesses.group: P7 limits

- File: `htdocs/assets/_base/images/cards/img-0398.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Businesses.group: P7 limits": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A transparent glass panel with a horizontal line like a spirit level, and a closed small gate beside it; calm neutral light; the picture expresses boundaries, not prohibition. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

##### img-0399 — Businesses.group: Disclosure component

- File: `htdocs/assets/_base/images/cards/img-0399.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Businesses.group: Disclosure component": an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A clear glass badge on a ribbon placed next to a plain badge of the same size; both equal in weight; a small magnifying glass hovering; no text. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

#### Social share picture

##### og-businesses-group.jpg

- Used on: `/businesses-group/` and its sub-pages
- File: `htdocs/assets/_base/images/social/og-businesses-group.jpg`

```text
Social-share illustration for the W5D website: two interlocking rings of light, one larger and one smaller, resting on a deep ink horizon where a wide dim city of fifteen differently coloured districts waits to light up; a soft cyan thread connects the small ring to one district. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: a relationship, not a promise of advantage. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

Totals: 7 cards (img-0393 to img-0399) and 1 social picture. Register the ids in the image tools before upload (see the W5D file, section 6).

---

## Part B — The complete prompt to build the businesses.group website

**How to use.** Give the text between the two lines `BEGIN PROMPT` and `END PROMPT` to an AI developer, with the five attachments listed at the top. It contains no secret and no owner-portal address. It is long on purpose: the AI should not have to guess. Do not shorten the "Honesty and neutrality rules" or the "Do not build" lists.

```text
BEGIN PROMPT

ROLE
You are a senior full-stack engineer, information architect, accessibility specialist and security reviewer. You will build the website https://businesses.group from scratch, as a sister site of an existing site (w5d.tech) that shares its design language, its architecture and its operating rules. Work in small verified steps. After each step run the checks listed in section 16 and report results honestly (what passed, what failed, what you could not verify). Never invent a fact, a number, a legal requirement, a member, a testimonial or a capability.

STATUS OF THE INPUTS
Every attached document is DECIDED (owner delegation, 2026-12-05); the owner does not need to validate anything before you start. You may build all of it. Two rules remain: (1) a policy page is shown as published only when the documents system marks that document "published" (until then the page shows "In preparation" with its document id); (2) the human launch gates in file 00 (G1 operating entity, G2 counsel reading, G3 preflight, G4 mail records) block only OPENING TO THE PUBLIC, never the build. Do not ask the owner questions: where a choice is not recorded, take the safest default, record it in the delivery report, and build a configuration switch.

ATTACHMENTS
0. 00-pyramid-and-decisions-v1.2.md : THE PYRAMID MODEL (4 tiers x 10 levels, evidence engine, W5D goal) and every recorded decision E1-E15, a-g, launch gates. It overrides any older wording in files 1-5.
1. 01-classification-framework-v1.1.md : the taxonomy (15 sectors, 165 categories, business types BT-010 to BT-028, dimensions A to P, boundary rules, database tables).
2. 02-documentation-register-v1.1.md : the register BG-001 to BG-067 (all approved), phases, metadata standard, document-generation prompt.
3. 03-platform-description-and-feature-catalogue-v1.1.md : 20 feature areas, versions V1 to V4, information architecture.
4. taxonomy-v1.1.json : the same sectors and categories in machine-readable form (15 sectors, 165 categories). Use it as the seed file. Retired ids leave gaps and are never reused.
5. services-crosswalk-draft.csv : a draft mapping of the 130 services of w5d.tech to categories. Every row is "declared by W5D". Import it with that state and show that label on every public row; the owner can edit rows from the dashboard.

1. THE PRODUCT IN ONE PARAGRAPH
Businesses.group is a platform where businesses of many sectors list what they can contribute and what they need, are matched with complementary businesses, and agree structured exchanges. Slogan of the concept: "Businesses complete businesses." A business has one primary category, any number of secondary categories, one or more business types, and declared capabilities and needs. Four exchange models exist: direct reciprocal, multilateral, hybrid (non-cash plus money) and conventional commercial transaction. The platform records proposals, agreements, milestones, delivery and feedback. THE PYRAMID: businesses are organised as a pyramid with four tiers, each with ten levels (configurable): Member, Leader, Partner, Founder. Every business starts as Member 1. A business moves up only by CONFIRMED EVIDENCE of resolving other businesses' complex problems, sharing ideas and solutions, and exchanging services and tools (rules in file 00, section 2). Money, fees, affiliation and age never give points. There is no ranking list. It is NOT a bank, NOT a payment institution, NOT an escrow agent, NOT a broker, NOT a court. It has NO internal currency and NO transferable credits. Recording an exchange does not make it legally enforceable or tax-exempt, and the site must say so where it matters.

2. SIBLING-SITE RULE: WHAT "THE SAME AS W5D" MEANS
Reuse the same decisions, not the same content. Same: design system, repository layout, template engine, content system, authentication model, access control, security posture, integrations framework, internationalisation, documents system, scheduler, quality gates. Different: product, data model, vocabulary, roles, owner-portal menus, and every piece of content. Never copy W5D text, W5D prices, W5D services, W5D team facts or the W5D payment/part model. The W5D logo is not the Businesses.group logo: use a plain wordmark placeholder driven by a setting until the owner supplies a logo, and never draw one.

3. TECHNOLOGY AND ARCHITECTURE (copy the LATEST W5D choices - round 13)
Also copy these latest W5D features, each with its test: language-prefixed URLs /en|fr|ar/... with hreflang cluster and x-default, and a sitemap with one URL per language; typed JSON-LD per page type, canonical, Open Graph and Twitter cards, robots meta, breadcrumbs; collections with a CATALOGUE OVERLAY (file records seeded into tables, admin-added records, soft disable instead of delete, built-in records not deletable, caches reset on save); an owner portal with a GROUPED, collapsible sidebar (the active group open, the selected item visible without scrolling) and ONE PAGE PER ENTITY with FULL CRUD (create, edit, enable/disable, delete when unused), every form field present, notes, role and permission gates, help text in three languages; extension (draft) records kept out of every computed count; a tri-lingual back office; MySQL/TiDB switch and object-storage manager; every controller class imports what it uses.
- PHP 8.4, no framework, no Composer, no CDN, no jQuery, no client-side framework. Strict types. PSR-4-style autoloader written by hand (src/autoload.php).
- A front controller htdocs/index.php, a small Router (get/post/any, path parameters), Request and Response classes, a Config loader, an Env loader reading a .env file kept outside the web root or denied by the server, and a boot file for CLI scripts under bin/.
- Database: SQLite by default (WAL mode, foreign keys on, busy timeout), behind one DB class that also supports MySQL and PostgreSQL by configuration. All SQL goes through prepared statements; no string-built SQL with user data. Migrations as numbered SQL files in db/migrations applied by a Migrator and recorded in a table; every migration is idempotent and has a documented rollback note.
- Template engine: a small Blade-style compiler (src/Blade.php) with a view cache. Directives: echo escaped and raw, comments, extends/section/yield/include, if/elseif/else/unless/isset/empty, foreach/forelse/for/while/switch, php blocks, class helper, csrf, widget, icon, translation. Components as x-tags. Caveat to design in: a literal double-brace sequence inside a translated string must be escaped or built from a variable.
- Content: pages as JSON files (data/content/pages/<slug>.json) made of typed sections (hero, steps, cards, table, prose, faq, notice, timeline, kpis, cta, form, register, roster, stack, status-live, quote, slider, definitions, eligibility, pipeline). Each section carries one reading tier (e, i, x) and one focus level (1 to 5); at most one primary call-to-action button per section. A sync script loads content into the database or serves it from files; owner edits live in the database and are never overwritten by a re-sync.
- Variables: config/variables.php is the single source for every number, date, state and name that appears in prose; strings may contain a token such as variables path in double braces, resolved at render; an unresolved token fails lint. Never type a count, a year, a price or a membership figure in prose. All counts (businesses, categories in use, members, founding seats taken) are computed from the database and shown with their date.
- Assets: Tailwind 3.4 compiled by a Node build script (tools/build.mjs) into page bundles (a normal bundle and an RTL bundle), served from htdocs/assets with content-hashed names and long cache lifetimes. No inline scripts, no inline styles except through a nonce or hash. Self-hosted fonts only (Inter, Space Grotesk, Noto Sans Arabic).
- Scheduler: a Cron class and a Jobs class with per-job locks and three triggers (system cron, web-triggered with a token, or off).
- PWA: only the owner/staff portal is installable; the public site is not a service worker site.
- Installer: a CLI helper and a browser wizard that write the .env file, run migrations, seed taxonomy, build the view cache and run a preflight check. The wizard is disabled after installation.

4. DESIGN (same language as W5D)
- Palette: ink-950 #070711 background family; brand violet #8b5cf6; indigo #6366f1; cyan #06b6d4; pink #ec4899; neutral text scales that pass WCAG 2.2 AA in light and dark. Use a distinct accent for Businesses.group only if the owner asks; otherwise keep the family palette.
- Type: Inter for body, Space Grotesk for headings, Noto Sans Arabic for Arabic. Reading tiers: e (essential, short), i (intermediate), x (expert, detailed); each section declares its tier.
- Focus levels 1 to 5 control visual weight; level 5 is the single primary button of a section (class btn-peak).
- Components: header with mobile menu as an accordion, language switcher (en, fr, ar), footer with legal links, cards, tables that collapse on mobile, chips for status, forms with visible labels, inline errors, and focus rings. Motion: transform and opacity only, with a reduced-motion alternative.
- RTL: use logical utilities (margin-inline, padding-inline, text-start) so Arabic mirrors automatically; numbers, dates and mixed-direction strings go through a bidi helper so that Latin names, ids such as BG-001, and digits stay readable inside Arabic text.
- Images: card pictures 640x360 WebP with a 320x180 variant, social pictures 1200x630 JPEG, every picture described in one prompt file (docs/image-prompts.md) generated by a script; images contain no text. Provide srcset and sizes so that small cards download the small variant.

5. LANGUAGES
English, French and Arabic from the first release (the owner has not confirmed this yet: build it as default, behind a variable so it can be reduced). Every string exists in all three languages, enforced by a test that fails on a missing key. URLs: English at the root, /fr/ and /ar/ prefixes (or the W5D approach of a language cookie plus a query parameter if you can show it is better for SEO: give the reason). hreflang tags on every page. Taxonomy names and descriptions are stored with translation rows; the seed file supplies English; French and Arabic are drafted by you, flagged "machine draft - review required", and shown to visitors only after the owner marks them reviewed (until then the site falls back to English with a visible note).

6. USERS, ROLES AND AUTHENTICATION
Two separate worlds, as on W5D.
(a) Staff and owner: sign in at a secret mount path chosen by the owner and stored only in an environment variable; the path must never appear in HTML, robots.txt, sitemap, JavaScript, error pages or documentation. Staff sign in with an emailed one-time code plus (for the owner) a password hash stored in the environment, never in the database or repository. Roles: owner (all permissions), admin, reviewer (verification), moderator (disputes, reviews), editor (content and documents), analyst (read-only reports). Permissions are strings such as "businesses.read", "businesses.update", "verification.update", "taxonomy.update", "exchanges.read", "documents.review", gated by an ACL class; menus appear only when the role holds the read permission; every write has its own permission.
(b) Public members: accounts with email and password, email verification, password reset, optional sign in with Google through OAuth (client id and secret in environment variables, state and PKCE checked), session cookies HttpOnly, Secure, SameSite=Lax, session id regenerated at sign in, idle and absolute timeouts, rate limiting on sign in, reset, verification and contact forms, and a generic response that does not reveal whether an email is registered. Optional second factor (time-based one-time code) for business administrators in V1.5.
Member roles inside a business: business owner, business administrator, business contributor (can edit capabilities and needs), business viewer. One person may belong to several businesses. A person is never a business: the account and the business profile are different records.
CSRF token on every POST, PUT, PATCH and DELETE, including the portal. Output escaping by default. Passwords hashed with the PHP password API (argon2id if available, bcrypt otherwise). No secret, hash, token or session id is ever logged, displayed or committed.

7. DATA MODEL
Start from section 6 of the classification framework (attachment 1). Implement exactly these groups, with stable ids and no reuse of retired ids, effective dates, version numbers and an audit trail:
- Taxonomy: taxonomy_versions, business_sectors, business_categories, business_subcategories, business_activities, business_external_code_mappings (ISIC, NACE, NAICS, national codes), classification statuses active/inactive/under_review/deprecated, translations table.
- Identity: businesses, business_legal_entities, business_locations, business_markets, business_type_assignments (one primary), business_category_assignments (one primary, many secondary, history kept), business_attribute_assignments (dimensions A to P as controlled values), business_memberships.
- Offer and demand: business_capabilities, business_needs (each with category, description, scope, availability, status, expiry date, visibility), capability and need tags from controlled lists.
- Matching: matches (business pair, score, reasons as structured data, status suggested/viewed/dismissed/converted), match_feedback.
- Exchanges: exchanges (model A direct reciprocal, B multilateral, C hybrid, D conventional), exchange_participants, exchange_items (offered and requested, with description and optional monetary and non-monetary estimates labelled as estimates by the participants), exchange_terms, exchange_versions (negotiation history with counterproposals), exchange_milestones, exchange_deliveries, exchange_confirmations, exchange_cancellations, exchange_feedback. Each model has its own agreement record and history.
- Trust: business_verifications (type, evidence reference, reviewer, result, date, expiry), verification_levels, complaints, disputes, dispute_events, reviews (only from participants of a closed exchange), review_moderation.
- Founding programme: founding_categories (one row per category, state open/reserved/filled/released), founding_reservations (with a stated expiry and automatic public release if unused), founding_members.
- Operator affiliation: business_affiliations (business id, affiliated_with_operator yes/no, basis, disclosed_at). The flag is set only by the owner, can never be hidden by a business, and is displayed on every public view of that business.
- Communication: conversations, messages (attachment scanning hook), notifications, notification_preferences, email_outbox.
- Documents: the official documents system of section 9 plus agreements and attachments per exchange.
- Platform: users, staff_users, roles_permissions, audit_log (append-only: who, when, what, old, new, IP hash), settings, variables_overrides, integrations, jobs, rate_limits, consent_records, data_requests.
Never put all classifications into one wide businesses table. Use foreign keys, unique constraints, check constraints and indexes for every search path. Personal data: store the minimum; each field has a documented purpose and retention.

8. FEATURES BY VERSION (build V1 completely before V1.5; do not start V2)
V1 Foundation (the pyramid's evidence is recorded from the first exchange; the problem board, commons library and tier engine are V1.5): public website (home, about, how it works, declared limits, directory, sectors and categories, founding members, membership, news and events, contact); business registration and onboarding; profiles with the standard public information; categories (one primary, many secondary); capabilities and needs; directory with search and filters by sector, category, country, language, business type, verification level; basic matching (rule-based, explainable: shared category complements, declared need meets declared capability, location and language compatibility; no machine learning); exchange proposals and acceptance with the four models; basic verification (email, registration-data check recorded by a reviewer, documents uploaded by the business); email notifications; operator-affiliation disclosure on every relevant view; administration area; documents system; interface languages.
V1.5 Operational: THE PYRAMID (problem board where members post complex problems with a 1-5 complexity scale; commons library of shared ideas, solutions and tools; evidence ledger with counterparty confirmation; tier and level engine with breadth gates; reviewer queue with appeal; public tier/level badge with evidence summary; no leaderboard), messaging, enhanced verification, document management for agreements, exchange tracking (milestones, delivery, confirmation), membership management, two-factor for business admins.
V2 (design only, do not build): advanced search, multilateral coordination tools, partnerships, analytics, events, full multilingual content.
V3 and V4 (design only): recommendations, automated classification, APIs, mobile apps, integrations.

Information architecture (exactly): public area: Home, About, How it works, Declared limits, Business directory, Sectors and categories, Founding Members, Membership, News and events, Contact. Member area: Dashboard, My business, My capabilities, My needs, Discover businesses, My matches, Exchanges, Partnerships (V1.5), Messages (V1.5), Documents, Membership, Notifications, Settings. Administration area: Overview, Businesses, Members, Applications, Founding categories, Classifications, Verification, Exchanges, Partnerships, Reports, Content, Users and permissions, System settings.

9. OFFICIAL DOCUMENTS SYSTEM (same as W5D)
Implement the register BG-001 to BG-067 as a Markdown document tree, not as hard-coded pages.
- Storage: owner documents in a git-ignored private folder (storage/documents), public seed documents in data/documents. One file per language: <dir>/<file>.<en|fr|ar>.md. Front matter holds the standard metadata of attachment 2 section 5: id (BG-NNN), title, family, version, status, owner, reviewer, approver, legal_review (required yes/no), visibility, alias, language, dated change log.
- Aliases: a document is served at /documents/<alias>/ (rendered) and /documents/<alias>.md (raw). Aliases are stable and never reused.
- Visibility: public, account, member, team, owner. Fail closed: an unknown value is treated as owner-only.
- Lifecycle: draft, in review, approved, published, superseded, withdrawn. The author of a version cannot approve it. A document with legal_review = yes cannot be published without a recorded legal review (who, when, reference); the review record never contains legal advice text, only the reference.
- Versions: every change creates a version row with a diff; published versions are immutable; a superseded document keeps its URL with a notice pointing to the new version.
- Seeds: create all 67 register entries as DRAFT stubs with their metadata. BG-065, BG-066 and BG-067 are approved (2026-12-05) and seeded like the others; their document pages follow the same publish gate.
- Owner screen: a documents dashboard (list, filters by family and status, review queue, version history, publish and withdraw).
- Public pages that depend on documents (Declared limits, Membership terms, Privacy, Terms, Founding programme terms) render the published document or "In preparation".

10. THIRD-PARTY SERVICES AND APIs (all owner-configurable, off by default, no secret in the repository)
A configuration file lists every integration with its fields and validation; each has an Enabled switch; an integration is active only when ON and every required field validates. The Content-Security-Policy gains an integration's domains only while it is active.
- Tracking (consent required, loaded only after the visitor accepts the cookie banner, never on the staff portal, the member area, payment pages or unsubscribe pages): Google Analytics 4 (measurement id pattern G-), Google Tag Manager (GTM-), Google Ads (AW-), Meta Pixel. Default OFF.
- Anti-abuse: Google reCAPTCHA v2 or v3 for registration, contact and password-reset forms, or a self-hosted alternative (honeypot field plus time check plus rate limit) when the integration is OFF.
- Search-engine verification tags (Google, Bing) as a setting.
- Sign-in: Google OAuth (authorization code with PKCE and state; redirect URI fixed in the environment; only verified emails accepted; accounts linked by verified email with explicit confirmation).
- Email: a Mail class with drivers log (writes to a file, default in development), smtp (host, port, security, user, password from environment), and optionally an API driver (Mailgun, SendGrid or Brevo behind the same interface). Send from the outbox by a scheduled job with retries; templates in three languages; unsubscribe link on every non-transactional message; addresses at the reserved example domain are never sent.
- Maps and geocoding (V1.5, optional, off): OpenStreetMap-based, self-hosted tiles or a privacy-reviewed provider; never load a map from a third party without consent.
- Verification data sources (V1.5, optional): national business-registry lookup by manual entry by a reviewer; do not scrape any registry; any automated registry or sanctions-list API must be a configurable adapter and requires the owner's decision and counsel's review (see BG-065 and BG-066, proposed).
- Payments: none in V1. The platform does not take payments between members. If the owner later sells memberships, use a configurable gateway adapter interface (the W5D site already uses adapters for local gateways and bank transfer); do not store card data; do not build it now. No wallet, no balance, no credit, no points, no internal currency.
- File storage: local disk with randomised names outside the web root; type and size checks by content (not by extension); optional antivirus hook; signed, expiring download links; no public listing of uploads.
- Search: SQL full-text (FTS5 on SQLite) with accent-insensitive matching for French and Arabic normalisation; no external search service in V1.
- Monitoring: a health endpoint that reports only ok or degraded; error logging to files without personal data; an optional external uptime check configured by the owner.
- Backups: a CLI backup script (database and uploads, encrypted archive, retention), restore procedure documented and tested.

11. MATCHING AND EXCHANGE RULES (V1)
- Matching is rule-based and explainable. A match shows its reasons in plain language ("You need X in category C07; this business declares X"). No hidden score is shown as a ranking of quality. Ranking inside directory lists is alphabetical or by relevance to the search terms, never by membership age, affiliation, payment or verification level unless the visitor chooses that sort explicitly.
- Operator-affiliated members receive no preferential ranking, visibility, fees, verification treatment or dispute outcome. Enforce in code: affiliation never appears in any ORDER BY, scoring, fee or verification rule; reviewers cannot be affiliated with the business under review; a dispute involving an affiliated business is assigned to a moderator with no affiliation and logged. A test must fail if an affiliation column is referenced in a ranking query.
- Exchange lifecycle: draft, proposed, negotiating, accepted, in progress, delivered, confirmed, closed; or declined, cancelled, expired. Each transition is allowed only for specific participants and is written to the audit log. Estimates of value are entered by participants, labelled "participant estimate", and are never presented as a valuation by the platform. Each exchange page carries the sentence: recording an exchange does not make it legally enforceable or tax-exempt.
- Model B (multilateral) requires three or more participants and the acceptance of every participant. Model C (hybrid) records the non-cash part and the monetary part separately; the platform does not process the monetary part. Model D records an ordinary commercial agreement.
- Reviews: only participants of a closed exchange, one per participant per exchange, moderated, with a right of reply; no anonymous reviews; no deletion by the reviewed business.

12. SECURITY AND PRIVACY
- Strict Content-Security-Policy (default-src 'self'; no unsafe-inline; script and style only from self or by nonce/hash); X-Content-Type-Options nosniff; Referrer-Policy strict-origin-when-cross-origin; Permissions-Policy denying unused features; HSTS; frame-ancestors none; secure cookies.
- CSRF on every state-changing request; same-origin check on top; idempotency keys on exchange transitions.
- Input validation by whitelist; output escaping by default; upload checks; rate limiting by IP hash and by account; progressive delays on sign in; account lockout notices by email.
- Authorization on every object: a member can read or edit a record only if the ACL allows it for that business; test horizontal access (member of business A tries business B) on every endpoint.
- Personal data: consent records, data-access and deletion requests handled in the owner portal with deadlines, retention schedule per table, pseudonymised logs, no personal data in URLs.
- Secrets only in environment variables or the .env file outside the web root; never in the repository, logs, error pages, HTML or this prompt.
- The staff portal path is secret: it must answer 404 to everyone who is not signed in as staff, must not be listed in robots.txt or sitemap, and must not appear in any generated document.
- Dependency posture: no Composer and no npm packages at runtime; the Node build step runs only in development.
- Sanctions, anti-money-laundering and export-control: the register's BG-065 is only proposed. Build the hooks (a "screening status" field on verification, a reviewer checklist) but do not claim that screening exists.

13. HONESTY AND NEUTRALITY RULES (non-negotiable)
1. The site is new. Until the owner publishes figures, it says nothing about size. There are no member counts, no testimonials, no logos of companies, no awards, no "trusted by", no "leading", no "first", no "largest", no "guaranteed", no "secure payment", no "verified by the government".
2. Every number on a public page is computed from the database and shown with its date, or it is absent.
3. A business shown as "verified" must show what was verified, by whom (role, not name), and when. Verification is of identity and registration data at a date; it is not an endorsement.
4. The platform is neutral. It does not promote any member. It is not a party to exchanges. It does not guarantee delivery, quality, legality, enforceability or tax treatment.
5. The platform has no internal currency and no transferable credits.
6. Operator-affiliated members are disclosed, always, on every public view, and receive no advantage (section 11).
7. Registration and legal status of any entity (including the platform operator, which is NOT decided) is stated in one component fed by one data record; never print placeholder numbers; never imply the operator is registered, incorporated, tax-registered or licensed unless the record says so. Show the full record on the legal notice and wherever a counterparty relies on it; the footer carries the trading name and a link to the legal notice. While pending, one plain factual sentence is used.
8. No page promises a job, income, profit or return.
9. Draft documents are never shown as policy (see "Status of the inputs").
10. Unverified assumptions are listed in the delivery report, not hidden.
11. Words: use "contribution/contributor" for any funding relation; never "investment/investor/dividend" for membership or founding programmes.
12. Regulated professions (law, medicine, banking, insurance, accountancy, public procurement advice and others): a member in a regulated category must declare its licence and issuing authority; the platform displays the declaration as the member's own statement unless a reviewer has checked a document; it never gives regulated advice.

14. CONTENT TO PRODUCE (all three languages, using the typed sections)
Home, About, How it works (in six steps: register, classify, declare capabilities and needs, discover and match, propose an exchange, record delivery), Declared limits (what Businesses.group is not, from rule 13), Business directory, Sectors and categories (15 sector pages and a page per category generated from the taxonomy, each with definition, boundary rules from section 1A, and a list of public member profiles), Founding Members (programme page driven by the founding tables), Membership (terms from documents; "In preparation" until published), News and events (empty state allowed), Contact (form with anti-abuse, rate limit and CSRF), Privacy, Terms, Cookies, Accessibility statement, Legal notice, Sitemap, 404, status page. Plain-language reading tiers. One primary button per section. No stock claims. Each page has structured data only for what is true (Organization with the operator unnamed until decided; BreadcrumbList; no review stars).
Each category page lists its boundary rule when one exists, for example: choose the primary category by main revenue-generating or mission-defining activity; a business may declare secondary categories.

15. OWNER PORTAL (menus, each with a permission and a help text in three languages)
Overview; Businesses (list, edit, merge duplicates, suspend, affiliation flag); Members (accounts, roles, sessions); Applications (queue with status); Founding categories (state, reservation expiry, release); Classifications (taxonomy editor with versioning, subcategory and activity editor, external code mappings, translation review queue); Verification (queue, evidence viewer, checklists, expiry); Exchanges (read, intervene only on complaints, audit); Partnerships (V1.5); Complaints and disputes; Reviews moderation; Reports (computed, dated, exportable CSV without personal data by default); Content (pages, news, events); Official documents (section 9); Users and permissions (staff roles); Integrations (section 10); Variables (owner overrides, with history); Image library (replace cards by file name, as on W5D); Audit log (read-only); System settings (languages, site state, maintenance mode); Company status (a checklist of the operator's setup tasks, owner only); Data requests; Backups and health.
Every list has filters, pagination, CSV export with permission, and a safe delete (soft delete with a purge job).

16. QUALITY GATES (run after every step; report the results)
- A lint script (php bin/lint.php) that fails on: an unresolved variable token; a typed count, year or price in prose; a missing translation key in any of en, fr, ar; more than one primary button in a section; a section without tier and focus; the words "investment", "investor", "dividend" in public content; the words "registered", "licensed", "certified", "verified" outside their allowed components; a reference to the staff portal path anywhere in tracked files; a hard-coded secret pattern.
- Tests (Python or PHP scripts, no external services): i18n completeness; routes and 404s; ACL matrix (every role against every menu and write); CSRF on every POST; horizontal access; rate limits; sign-in and reset flows with the log mail driver; OAuth flow with a stub; taxonomy integrity (15 sectors, 165 categories, unique ids, retired ids never reused, every category has one sector); assignment rules (exactly one primary category per business); affiliation neutrality (no ranking query references affiliation); exchange state machine; documents lifecycle (author cannot approve, legal review gate, fail-closed visibility); sitemap and hreflang; security headers; mobile layout at 360, 390, 768 and 1280 px in LTR and RTL; accessibility checks (names, roles, contrast, focus order, keyboard use, WCAG 2.2 AA); performance budget (no render-blocking third-party request; images sized by srcset; cache lifetimes).
- Every test prints a count of passes and failures. A step is done only when the failures are zero or each failure is explained in the report.

17. DEPLOYMENT (OVH shared or VPS hosting; the domain currently shows a placeholder page)
- Document-root layout: only htdocs is public; the application, data, storage and .env sit above it. Provide an .htaccess (and an nginx snippet) that routes everything to the front controller, denies dotfiles, denies direct access to data and storage, sets cache headers for hashed assets, and redirects http to https and www to the apex (or the reverse, state the choice).
- PHP 8.4 with extensions pdo_sqlite (and pdo_mysql optional), mbstring, intl, openssl, gd or imagick for image resizing; state any fallback if one is missing.
- Preflight script that checks versions, extensions, writable folders, .env completeness, HTTPS, mail driver, cron, backup, and prints only ok or a plain reason; it never prints a secret.
- First go-live checklist: placeholder page replaced only after the checks pass; robots allow only the public area; sitemap lists only public pages; maintenance-mode switch; backup tested; email deliverability records (SPF, DKIM, DMARC) documented as owner tasks; a rollback plan.

18. DO NOT BUILD (V1)
An internal currency or credit system; wallets, balances or points; escrow; payment processing between members; automatic legal agreements presented as enforceable; AI recommendations or automated classification; a mobile app; public APIs; a social feed; advertising; member rankings or "top" lists; paid placement; a members map showing exact addresses; scraping of any registry; any feature that treats an operator-affiliated business better than another.

19. DELIVERY
Work in this order, committing after each step with a clear message and never rewriting pushed history: (1) skeleton, router, config, env, DB, migrator, lint, test harness; (2) design system and layout, three languages, RTL; (3) taxonomy tables and seed from taxonomy-v1.1.json with a verification script that counts 15 and 165; (4) staff authentication, ACL, owner portal shell with menus; (5) public accounts and email flows; (6) business profiles, categories, capabilities, needs, directory and search; (7) basic matching with reasons; (8) exchange proposals for the four models; (9) basic verification; (10) documents system with the 67 register stubs; (11) integrations framework; (12) content pages in three languages; (13) quality gates, accessibility and performance pass; (14) installer, preflight, backup, deployment files.
At the end give a delivery report: what was built per step; test counts; what could not be verified; every assumption; every open question for the owner (see list below); and the list of files. Do not claim completeness beyond the tests.

DECISIONS ALREADY RECORDED (do not ask the owner; build the switches)
a. Operating entity: a separate legal entity, not named until its legal notice is published (launch gate G1). Build a legal-notice document slot and a setting "operator_published" (false).
b. BG-065, BG-066, BG-067: approved as documents to write.
c. Interface languages: English, French, Arabic.
d. Subcategories for the 159 categories without seeds: seed empty; build the proposal queue and the taxonomy editor with versioning.
e. Membership fees: none. Build no payment code.
f. Counsel's reading of founding terms, exchange wording, the pyramid evidence rules and vocabulary: launch gate G2; use the safest wording meanwhile.
g. Logo and colours: the W5D family palette and a text wordmark placeholder driven by a setting.
h. The pyramid: 4 tiers x 10 levels (settings pyramid.tiers, pyramid.levels_per_tier), evidence kinds EV-PR, EV-IS, EV-SX, EV-TX, EV-MS, complexity scale 1-5, breadth gates in settings, reviewer of the target tier or above from another business, one appeal, demotion only for cause, no leaderboard, points are not a currency.
i. W5D: starts at Member 1; its stated goal is the Founder tier; it gets no shortcut; the conflict-of-interest block applies to its reviewers first.

END PROMPT` to an AI developer, with the five attachments listed at the top. It contains no secret and no owner-portal address. It is long on purpose: the AI should not have to guess. Do not shorten the "Honesty and neutrality rules" or the "Do not build" lists.

```text
BEGIN PROMPT

ROLE
You are a senior full-stack engineer, information architect, accessibility specialist and security reviewer. You will build the website https://businesses.group from scratch, as a sister site of an existing site (w5d.tech) that shares its design language, its architecture and its operating rules. Work in small verified steps. After each step run the checks listed in section 16 and report results honestly (what passed, what failed, what you could not verify). Never invent a fact, a number, a legal requirement, a member, a testimonial or a capability.

STATUS OF THE INPUTS
Every attached document is DECIDED (owner delegation, 2026-12-05); the owner does not need to validate anything before you start. You may build all of it. Two rules remain: (1) a policy page is shown as published only when the documents system marks that document "published" (until then the page shows "In preparation" with its document id); (2) the human launch gates in file 00 (G1 operating entity, G2 counsel reading, G3 preflight, G4 mail records) block only OPENING TO THE PUBLIC, never the build. Do not ask the owner questions: where a choice is not recorded, take the safest default, record it in the delivery report, and build a configuration switch.

ATTACHMENTS
0. 00-pyramid-and-decisions-v1.2.md : THE PYRAMID MODEL (4 tiers x 10 levels, evidence engine, W5D goal) and every recorded decision E1-E15, a-g, launch gates. It overrides any older wording in files 1-5.
1. 01-classification-framework-v1.1.md : the taxonomy (15 sectors, 165 categories, business types BT-010 to BT-028, dimensions A to P, boundary rules, database tables).
2. 02-documentation-register-v1.1.md : the register BG-001 to BG-067 (all approved), phases, metadata standard, document-generation prompt.
3. 03-platform-description-and-feature-catalogue-v1.1.md : 20 feature areas, versions V1 to V4, information architecture.
4. taxonomy-v1.1.json : the same sectors and categories in machine-readable form (15 sectors, 165 categories). Use it as the seed file. Retired ids leave gaps and are never reused.
5. services-crosswalk-draft.csv : a draft mapping of the 130 services of w5d.tech to categories. Every row is "declared by W5D". Import it with that state and show that label on every public row; the owner can edit rows from the dashboard.

1. THE PRODUCT IN ONE PARAGRAPH
Businesses.group is a platform where businesses of many sectors list what they can contribute and what they need, are matched with complementary businesses, and agree structured exchanges. Slogan of the concept: "Businesses complete businesses." A business has one primary category, any number of secondary categories, one or more business types, and declared capabilities and needs. Four exchange models exist: direct reciprocal, multilateral, hybrid (non-cash plus money) and conventional commercial transaction. The platform records proposals, agreements, milestones, delivery and feedback. THE PYRAMID: businesses are organised as a pyramid with four tiers, each with ten levels (configurable): Member, Leader, Partner, Founder. Every business starts as Member 1. A business moves up only by CONFIRMED EVIDENCE of resolving other businesses' complex problems, sharing ideas and solutions, and exchanging services and tools (rules in file 00, section 2). Money, fees, affiliation and age never give points. There is no ranking list. It is NOT a bank, NOT a payment institution, NOT an escrow agent, NOT a broker, NOT a court. It has NO internal currency and NO transferable credits. Recording an exchange does not make it legally enforceable or tax-exempt, and the site must say so where it matters.

2. SIBLING-SITE RULE: WHAT "THE SAME AS W5D" MEANS
Reuse the same decisions, not the same content. Same: design system, repository layout, template engine, content system, authentication model, access control, security posture, integrations framework, internationalisation, documents system, scheduler, quality gates. Different: product, data model, vocabulary, roles, owner-portal menus, and every piece of content. Never copy W5D text, W5D prices, W5D services, W5D team facts or the W5D payment/part model. The W5D logo is not the Businesses.group logo: use a plain wordmark placeholder driven by a setting until the owner supplies a logo, and never draw one.

3. TECHNOLOGY AND ARCHITECTURE (copy the LATEST W5D choices - round 13)
Also copy these latest W5D features, each with its test: language-prefixed URLs /en|fr|ar/... with hreflang cluster and x-default, and a sitemap with one URL per language; typed JSON-LD per page type, canonical, Open Graph and Twitter cards, robots meta, breadcrumbs; collections with a CATALOGUE OVERLAY (file records seeded into tables, admin-added records, soft disable instead of delete, built-in records not deletable, caches reset on save); an owner portal with a GROUPED, collapsible sidebar (the active group open, the selected item visible without scrolling) and ONE PAGE PER ENTITY with FULL CRUD (create, edit, enable/disable, delete when unused), every form field present, notes, role and permission gates, help text in three languages; extension (draft) records kept out of every computed count; a tri-lingual back office; MySQL/TiDB switch and object-storage manager; every controller class imports what it uses.
- PHP 8.4, no framework, no Composer, no CDN, no jQuery, no client-side framework. Strict types. PSR-4-style autoloader written by hand (src/autoload.php).
- A front controller htdocs/index.php, a small Router (get/post/any, path parameters), Request and Response classes, a Config loader, an Env loader reading a .env file kept outside the web root or denied by the server, and a boot file for CLI scripts under bin/.
- Database: SQLite by default (WAL mode, foreign keys on, busy timeout), behind one DB class that also supports MySQL and PostgreSQL by configuration. All SQL goes through prepared statements; no string-built SQL with user data. Migrations as numbered SQL files in db/migrations applied by a Migrator and recorded in a table; every migration is idempotent and has a documented rollback note.
- Template engine: a small Blade-style compiler (src/Blade.php) with a view cache. Directives: echo escaped and raw, comments, extends/section/yield/include, if/elseif/else/unless/isset/empty, foreach/forelse/for/while/switch, php blocks, class helper, csrf, widget, icon, translation. Components as x-tags. Caveat to design in: a literal double-brace sequence inside a translated string must be escaped or built from a variable.
- Content: pages as JSON files (data/content/pages/<slug>.json) made of typed sections (hero, steps, cards, table, prose, faq, notice, timeline, kpis, cta, form, register, roster, stack, status-live, quote, slider, definitions, eligibility, pipeline). Each section carries one reading tier (e, i, x) and one focus level (1 to 5); at most one primary call-to-action button per section. A sync script loads content into the database or serves it from files; owner edits live in the database and are never overwritten by a re-sync.
- Variables: config/variables.php is the single source for every number, date, state and name that appears in prose; strings may contain a token such as variables path in double braces, resolved at render; an unresolved token fails lint. Never type a count, a year, a price or a membership figure in prose. All counts (businesses, categories in use, members, founding seats taken) are computed from the database and shown with their date.
- Assets: Tailwind 3.4 compiled by a Node build script (tools/build.mjs) into page bundles (a normal bundle and an RTL bundle), served from htdocs/assets with content-hashed names and long cache lifetimes. No inline scripts, no inline styles except through a nonce or hash. Self-hosted fonts only (Inter, Space Grotesk, Noto Sans Arabic).
- Scheduler: a Cron class and a Jobs class with per-job locks and three triggers (system cron, web-triggered with a token, or off).
- PWA: only the owner/staff portal is installable; the public site is not a service worker site.
- Installer: a CLI helper and a browser wizard that write the .env file, run migrations, seed taxonomy, build the view cache and run a preflight check. The wizard is disabled after installation.

4. DESIGN (same language as W5D)
- Palette: ink-950 #070711 background family; brand violet #8b5cf6; indigo #6366f1; cyan #06b6d4; pink #ec4899; neutral text scales that pass WCAG 2.2 AA in light and dark. Use a distinct accent for Businesses.group only if the owner asks; otherwise keep the family palette.
- Type: Inter for body, Space Grotesk for headings, Noto Sans Arabic for Arabic. Reading tiers: e (essential, short), i (intermediate), x (expert, detailed); each section declares its tier.
- Focus levels 1 to 5 control visual weight; level 5 is the single primary button of a section (class btn-peak).
- Components: header with mobile menu as an accordion, language switcher (en, fr, ar), footer with legal links, cards, tables that collapse on mobile, chips for status, forms with visible labels, inline errors, and focus rings. Motion: transform and opacity only, with a reduced-motion alternative.
- RTL: use logical utilities (margin-inline, padding-inline, text-start) so Arabic mirrors automatically; numbers, dates and mixed-direction strings go through a bidi helper so that Latin names, ids such as BG-001, and digits stay readable inside Arabic text.
- Images: card pictures 640x360 WebP with a 320x180 variant, social pictures 1200x630 JPEG, every picture described in one prompt file (docs/image-prompts.md) generated by a script; images contain no text. Provide srcset and sizes so that small cards download the small variant.

5. LANGUAGES
English, French and Arabic from the first release (the owner has not confirmed this yet: build it as default, behind a variable so it can be reduced). Every string exists in all three languages, enforced by a test that fails on a missing key. URLs: English at the root, /fr/ and /ar/ prefixes (or the W5D approach of a language cookie plus a query parameter if you can show it is better for SEO: give the reason). hreflang tags on every page. Taxonomy names and descriptions are stored with translation rows; the seed file supplies English; French and Arabic are drafted by you, flagged "machine draft - review required", and shown to visitors only after the owner marks them reviewed (until then the site falls back to English with a visible note).

6. USERS, ROLES AND AUTHENTICATION
Two separate worlds, as on W5D.
(a) Staff and owner: sign in at a secret mount path chosen by the owner and stored only in an environment variable; the path must never appear in HTML, robots.txt, sitemap, JavaScript, error pages or documentation. Staff sign in with an emailed one-time code plus (for the owner) a password hash stored in the environment, never in the database or repository. Roles: owner (all permissions), admin, reviewer (verification), moderator (disputes, reviews), editor (content and documents), analyst (read-only reports). Permissions are strings such as "businesses.read", "businesses.update", "verification.update", "taxonomy.update", "exchanges.read", "documents.review", gated by an ACL class; menus appear only when the role holds the read permission; every write has its own permission.
(b) Public members: accounts with email and password, email verification, password reset, optional sign in with Google through OAuth (client id and secret in environment variables, state and PKCE checked), session cookies HttpOnly, Secure, SameSite=Lax, session id regenerated at sign in, idle and absolute timeouts, rate limiting on sign in, reset, verification and contact forms, and a generic response that does not reveal whether an email is registered. Optional second factor (time-based one-time code) for business administrators in V1.5.
Member roles inside a business: business owner, business administrator, business contributor (can edit capabilities and needs), business viewer. One person may belong to several businesses. A person is never a business: the account and the business profile are different records.
CSRF token on every POST, PUT, PATCH and DELETE, including the portal. Output escaping by default. Passwords hashed with the PHP password API (argon2id if available, bcrypt otherwise). No secret, hash, token or session id is ever logged, displayed or committed.

7. DATA MODEL
Start from section 6 of the classification framework (attachment 1). Implement exactly these groups, with stable ids and no reuse of retired ids, effective dates, version numbers and an audit trail:
- Taxonomy: taxonomy_versions, business_sectors, business_categories, business_subcategories, business_activities, business_external_code_mappings (ISIC, NACE, NAICS, national codes), classification statuses active/inactive/under_review/deprecated, translations table.
- Identity: businesses, business_legal_entities, business_locations, business_markets, business_type_assignments (one primary), business_category_assignments (one primary, many secondary, history kept), business_attribute_assignments (dimensions A to P as controlled values), business_memberships.
- Offer and demand: business_capabilities, business_needs (each with category, description, scope, availability, status, expiry date, visibility), capability and need tags from controlled lists.
- Matching: matches (business pair, score, reasons as structured data, status suggested/viewed/dismissed/converted), match_feedback.
- Exchanges: exchanges (model A direct reciprocal, B multilateral, C hybrid, D conventional), exchange_participants, exchange_items (offered and requested, with description and optional monetary and non-monetary estimates labelled as estimates by the participants), exchange_terms, exchange_versions (negotiation history with counterproposals), exchange_milestones, exchange_deliveries, exchange_confirmations, exchange_cancellations, exchange_feedback. Each model has its own agreement record and history.
- Trust: business_verifications (type, evidence reference, reviewer, result, date, expiry), verification_levels, complaints, disputes, dispute_events, reviews (only from participants of a closed exchange), review_moderation.
- Founding programme: founding_categories (one row per category, state open/reserved/filled/released), founding_reservations (with a stated expiry and automatic public release if unused), founding_members.
- Operator affiliation: business_affiliations (business id, affiliated_with_operator yes/no, basis, disclosed_at). The flag is set only by the owner, can never be hidden by a business, and is displayed on every public view of that business.
- Communication: conversations, messages (attachment scanning hook), notifications, notification_preferences, email_outbox.
- Documents: the official documents system of section 9 plus agreements and attachments per exchange.
- Platform: users, staff_users, roles_permissions, audit_log (append-only: who, when, what, old, new, IP hash), settings, variables_overrides, integrations, jobs, rate_limits, consent_records, data_requests.
Never put all classifications into one wide businesses table. Use foreign keys, unique constraints, check constraints and indexes for every search path. Personal data: store the minimum; each field has a documented purpose and retention.

8. FEATURES BY VERSION (build V1 completely before V1.5; do not start V2)
V1 Foundation (the pyramid's evidence is recorded from the first exchange; the problem board, commons library and tier engine are V1.5): public website (home, about, how it works, declared limits, directory, sectors and categories, founding members, membership, news and events, contact); business registration and onboarding; profiles with the standard public information; categories (one primary, many secondary); capabilities and needs; directory with search and filters by sector, category, country, language, business type, verification level; basic matching (rule-based, explainable: shared category complements, declared need meets declared capability, location and language compatibility; no machine learning); exchange proposals and acceptance with the four models; basic verification (email, registration-data check recorded by a reviewer, documents uploaded by the business); email notifications; operator-affiliation disclosure on every relevant view; administration area; documents system; interface languages.
V1.5 Operational: THE PYRAMID (problem board where members post complex problems with a 1-5 complexity scale; commons library of shared ideas, solutions and tools; evidence ledger with counterparty confirmation; tier and level engine with breadth gates; reviewer queue with appeal; public tier/level badge with evidence summary; no leaderboard), messaging, enhanced verification, document management for agreements, exchange tracking (milestones, delivery, confirmation), membership management, two-factor for business admins.
V2 (design only, do not build): advanced search, multilateral coordination tools, partnerships, analytics, events, full multilingual content.
V3 and V4 (design only): recommendations, automated classification, APIs, mobile apps, integrations.

Information architecture (exactly): public area: Home, About, How it works, Declared limits, Business directory, Sectors and categories, Founding Members, Membership, News and events, Contact. Member area: Dashboard, My business, My capabilities, My needs, Discover businesses, My matches, Exchanges, Partnerships (V1.5), Messages (V1.5), Documents, Membership, Notifications, Settings. Administration area: Overview, Businesses, Members, Applications, Founding categories, Classifications, Verification, Exchanges, Partnerships, Reports, Content, Users and permissions, System settings.

9. OFFICIAL DOCUMENTS SYSTEM (same as W5D)
Implement the register BG-001 to BG-067 as a Markdown document tree, not as hard-coded pages.
- Storage: owner documents in a git-ignored private folder (storage/documents), public seed documents in data/documents. One file per language: <dir>/<file>.<en|fr|ar>.md. Front matter holds the standard metadata of attachment 2 section 5: id (BG-NNN), title, family, version, status, owner, reviewer, approver, legal_review (required yes/no), visibility, alias, language, dated change log.
- Aliases: a document is served at /documents/<alias>/ (rendered) and /documents/<alias>.md (raw). Aliases are stable and never reused.
- Visibility: public, account, member, team, owner. Fail closed: an unknown value is treated as owner-only.
- Lifecycle: draft, in review, approved, published, superseded, withdrawn. The author of a version cannot approve it. A document with legal_review = yes cannot be published without a recorded legal review (who, when, reference); the review record never contains legal advice text, only the reference.
- Versions: every change creates a version row with a diff; published versions are immutable; a superseded document keeps its URL with a notice pointing to the new version.
- Seeds: create all 67 register entries as DRAFT stubs with their metadata. BG-065, BG-066 and BG-067 are approved (2026-12-05) and seeded like the others; their document pages follow the same publish gate.
- Owner screen: a documents dashboard (list, filters by family and status, review queue, version history, publish and withdraw).
- Public pages that depend on documents (Declared limits, Membership terms, Privacy, Terms, Founding programme terms) render the published document or "In preparation".

10. THIRD-PARTY SERVICES AND APIs (all owner-configurable, off by default, no secret in the repository)
A configuration file lists every integration with its fields and validation; each has an Enabled switch; an integration is active only when ON and every required field validates. The Content-Security-Policy gains an integration's domains only while it is active.
- Tracking (consent required, loaded only after the visitor accepts the cookie banner, never on the staff portal, the member area, payment pages or unsubscribe pages): Google Analytics 4 (measurement id pattern G-), Google Tag Manager (GTM-), Google Ads (AW-), Meta Pixel. Default OFF.
- Anti-abuse: Google reCAPTCHA v2 or v3 for registration, contact and password-reset forms, or a self-hosted alternative (honeypot field plus time check plus rate limit) when the integration is OFF.
- Search-engine verification tags (Google, Bing) as a setting.
- Sign-in: Google OAuth (authorization code with PKCE and state; redirect URI fixed in the environment; only verified emails accepted; accounts linked by verified email with explicit confirmation).
- Email: a Mail class with drivers log (writes to a file, default in development), smtp (host, port, security, user, password from environment), and optionally an API driver (Mailgun, SendGrid or Brevo behind the same interface). Send from the outbox by a scheduled job with retries; templates in three languages; unsubscribe link on every non-transactional message; addresses at the reserved example domain are never sent.
- Maps and geocoding (V1.5, optional, off): OpenStreetMap-based, self-hosted tiles or a privacy-reviewed provider; never load a map from a third party without consent.
- Verification data sources (V1.5, optional): national business-registry lookup by manual entry by a reviewer; do not scrape any registry; any automated registry or sanctions-list API must be a configurable adapter and requires the owner's decision and counsel's review (see BG-065 and BG-066, proposed).
- Payments: none in V1. The platform does not take payments between members. If the owner later sells memberships, use a configurable gateway adapter interface (the W5D site already uses adapters for local gateways and bank transfer); do not store card data; do not build it now. No wallet, no balance, no credit, no points, no internal currency.
- File storage: local disk with randomised names outside the web root; type and size checks by content (not by extension); optional antivirus hook; signed, expiring download links; no public listing of uploads.
- Search: SQL full-text (FTS5 on SQLite) with accent-insensitive matching for French and Arabic normalisation; no external search service in V1.
- Monitoring: a health endpoint that reports only ok or degraded; error logging to files without personal data; an optional external uptime check configured by the owner.
- Backups: a CLI backup script (database and uploads, encrypted archive, retention), restore procedure documented and tested.

11. MATCHING AND EXCHANGE RULES (V1)
- Matching is rule-based and explainable. A match shows its reasons in plain language ("You need X in category C07; this business declares X"). No hidden score is shown as a ranking of quality. Ranking inside directory lists is alphabetical or by relevance to the search terms, never by membership age, affiliation, payment or verification level unless the visitor chooses that sort explicitly.
- Operator-affiliated members receive no preferential ranking, visibility, fees, verification treatment or dispute outcome. Enforce in code: affiliation never appears in any ORDER BY, scoring, fee or verification rule; reviewers cannot be affiliated with the business under review; a dispute involving an affiliated business is assigned to a moderator with no affiliation and logged. A test must fail if an affiliation column is referenced in a ranking query.
- Exchange lifecycle: draft, proposed, negotiating, accepted, in progress, delivered, confirmed, closed; or declined, cancelled, expired. Each transition is allowed only for specific participants and is written to the audit log. Estimates of value are entered by participants, labelled "participant estimate", and are never presented as a valuation by the platform. Each exchange page carries the sentence: recording an exchange does not make it legally enforceable or tax-exempt.
- Model B (multilateral) requires three or more participants and the acceptance of every participant. Model C (hybrid) records the non-cash part and the monetary part separately; the platform does not process the monetary part. Model D records an ordinary commercial agreement.
- Reviews: only participants of a closed exchange, one per participant per exchange, moderated, with a right of reply; no anonymous reviews; no deletion by the reviewed business.

12. SECURITY AND PRIVACY
- Strict Content-Security-Policy (default-src 'self'; no unsafe-inline; script and style only from self or by nonce/hash); X-Content-Type-Options nosniff; Referrer-Policy strict-origin-when-cross-origin; Permissions-Policy denying unused features; HSTS; frame-ancestors none; secure cookies.
- CSRF on every state-changing request; same-origin check on top; idempotency keys on exchange transitions.
- Input validation by whitelist; output escaping by default; upload checks; rate limiting by IP hash and by account; progressive delays on sign in; account lockout notices by email.
- Authorization on every object: a member can read or edit a record only if the ACL allows it for that business; test horizontal access (member of business A tries business B) on every endpoint.
- Personal data: consent records, data-access and deletion requests handled in the owner portal with deadlines, retention schedule per table, pseudonymised logs, no personal data in URLs.
- Secrets only in environment variables or the .env file outside the web root; never in the repository, logs, error pages, HTML or this prompt.
- The staff portal path is secret: it must answer 404 to everyone who is not signed in as staff, must not be listed in robots.txt or sitemap, and must not appear in any generated document.
- Dependency posture: no Composer and no npm packages at runtime; the Node build step runs only in development.
- Sanctions, anti-money-laundering and export-control: the register's BG-065 is only proposed. Build the hooks (a "screening status" field on verification, a reviewer checklist) but do not claim that screening exists.

13. HONESTY AND NEUTRALITY RULES (non-negotiable)
1. The site is new. Until the owner publishes figures, it says nothing about size. There are no member counts, no testimonials, no logos of companies, no awards, no "trusted by", no "leading", no "first", no "largest", no "guaranteed", no "secure payment", no "verified by the government".
2. Every number on a public page is computed from the database and shown with its date, or it is absent.
3. A business shown as "verified" must show what was verified, by whom (role, not name), and when. Verification is of identity and registration data at a date; it is not an endorsement.
4. The platform is neutral. It does not promote any member. It is not a party to exchanges. It does not guarantee delivery, quality, legality, enforceability or tax treatment.
5. The platform has no internal currency and no transferable credits.
6. Operator-affiliated members are disclosed, always, on every public view, and receive no advantage (section 11).
7. Registration and legal status of any entity (including the platform operator, which is NOT decided) is stated in one component fed by one data record; never print placeholder numbers; never imply the operator is registered, incorporated, tax-registered or licensed unless the record says so. Show the full record on the legal notice and wherever a counterparty relies on it; the footer carries the trading name and a link to the legal notice. While pending, one plain factual sentence is used.
8. No page promises a job, income, profit or return.
9. Draft documents are never shown as policy (see "Status of the inputs").
10. Unverified assumptions are listed in the delivery report, not hidden.
11. Words: use "contribution/contributor" for any funding relation; never "investment/investor/dividend" for membership or founding programmes.
12. Regulated professions (law, medicine, banking, insurance, accountancy, public procurement advice and others): a member in a regulated category must declare its licence and issuing authority; the platform displays the declaration as the member's own statement unless a reviewer has checked a document; it never gives regulated advice.

14. CONTENT TO PRODUCE (all three languages, using the typed sections)
Home, About, How it works (in six steps: register, classify, declare capabilities and needs, discover and match, propose an exchange, record delivery), Declared limits (what Businesses.group is not, from rule 13), Business directory, Sectors and categories (15 sector pages and a page per category generated from the taxonomy, each with definition, boundary rules from section 1A, and a list of public member profiles), Founding Members (programme page driven by the founding tables), Membership (terms from documents; "In preparation" until published), News and events (empty state allowed), Contact (form with anti-abuse, rate limit and CSRF), Privacy, Terms, Cookies, Accessibility statement, Legal notice, Sitemap, 404, status page. Plain-language reading tiers. One primary button per section. No stock claims. Each page has structured data only for what is true (Organization with the operator unnamed until decided; BreadcrumbList; no review stars).
Each category page lists its boundary rule when one exists, for example: choose the primary category by main revenue-generating or mission-defining activity; a business may declare secondary categories.

15. OWNER PORTAL (menus, each with a permission and a help text in three languages)
Overview; Businesses (list, edit, merge duplicates, suspend, affiliation flag); Members (accounts, roles, sessions); Applications (queue with status); Founding categories (state, reservation expiry, release); Classifications (taxonomy editor with versioning, subcategory and activity editor, external code mappings, translation review queue); Verification (queue, evidence viewer, checklists, expiry); Exchanges (read, intervene only on complaints, audit); Partnerships (V1.5); Complaints and disputes; Reviews moderation; Reports (computed, dated, exportable CSV without personal data by default); Content (pages, news, events); Official documents (section 9); Users and permissions (staff roles); Integrations (section 10); Variables (owner overrides, with history); Image library (replace cards by file name, as on W5D); Audit log (read-only); System settings (languages, site state, maintenance mode); Company status (a checklist of the operator's setup tasks, owner only); Data requests; Backups and health.
Every list has filters, pagination, CSV export with permission, and a safe delete (soft delete with a purge job).

16. QUALITY GATES (run after every step; report the results)
- A lint script (php bin/lint.php) that fails on: an unresolved variable token; a typed count, year or price in prose; a missing translation key in any of en, fr, ar; more than one primary button in a section; a section without tier and focus; the words "investment", "investor", "dividend" in public content; the words "registered", "licensed", "certified", "verified" outside their allowed components; a reference to the staff portal path anywhere in tracked files; a hard-coded secret pattern.
- Tests (Python or PHP scripts, no external services): i18n completeness; routes and 404s; ACL matrix (every role against every menu and write); CSRF on every POST; horizontal access; rate limits; sign-in and reset flows with the log mail driver; OAuth flow with a stub; taxonomy integrity (15 sectors, 165 categories, unique ids, retired ids never reused, every category has one sector); assignment rules (exactly one primary category per business); affiliation neutrality (no ranking query references affiliation); exchange state machine; documents lifecycle (author cannot approve, legal review gate, fail-closed visibility); sitemap and hreflang; security headers; mobile layout at 360, 390, 768 and 1280 px in LTR and RTL; accessibility checks (names, roles, contrast, focus order, keyboard use, WCAG 2.2 AA); performance budget (no render-blocking third-party request; images sized by srcset; cache lifetimes).
- Every test prints a count of passes and failures. A step is done only when the failures are zero or each failure is explained in the report.

17. DEPLOYMENT (OVH shared or VPS hosting; the domain currently shows a placeholder page)
- Document-root layout: only htdocs is public; the application, data, storage and .env sit above it. Provide an .htaccess (and an nginx snippet) that routes everything to the front controller, denies dotfiles, denies direct access to data and storage, sets cache headers for hashed assets, and redirects http to https and www to the apex (or the reverse, state the choice).
- PHP 8.4 with extensions pdo_sqlite (and pdo_mysql optional), mbstring, intl, openssl, gd or imagick for image resizing; state any fallback if one is missing.
- Preflight script that checks versions, extensions, writable folders, .env completeness, HTTPS, mail driver, cron, backup, and prints only ok or a plain reason; it never prints a secret.
- First go-live checklist: placeholder page replaced only after the checks pass; robots allow only the public area; sitemap lists only public pages; maintenance-mode switch; backup tested; email deliverability records (SPF, DKIM, DMARC) documented as owner tasks; a rollback plan.

18. DO NOT BUILD (V1)
An internal currency or credit system; wallets, balances or points; escrow; payment processing between members; automatic legal agreements presented as enforceable; AI recommendations or automated classification; a mobile app; public APIs; a social feed; advertising; member rankings or "top" lists; paid placement; a members map showing exact addresses; scraping of any registry; any feature that treats an operator-affiliated business better than another.

19. DELIVERY
Work in this order, committing after each step with a clear message and never rewriting pushed history: (1) skeleton, router, config, env, DB, migrator, lint, test harness; (2) design system and layout, three languages, RTL; (3) taxonomy tables and seed from taxonomy-v1.1.json with a verification script that counts 15 and 165; (4) staff authentication, ACL, owner portal shell with menus; (5) public accounts and email flows; (6) business profiles, categories, capabilities, needs, directory and search; (7) basic matching with reasons; (8) exchange proposals for the four models; (9) basic verification; (10) documents system with the 67 register stubs; (11) integrations framework; (12) content pages in three languages; (13) quality gates, accessibility and performance pass; (14) installer, preflight, backup, deployment files.
At the end give a delivery report: what was built per step; test counts; what could not be verified; every assumption; every open question for the owner (see list below); and the list of files. Do not claim completeness beyond the tests.

OPEN QUESTIONS YOU MUST NOT ANSWER YOURSELF (list them in the report and build the switch for each)
a. The legal entity that operates Businesses.group (BG-066 is only proposed).
b. Whether BG-065 (sanctions and anti-money-laundering) and BG-067 (accessibility and localisation) are approved.
c. The final set of interface languages.
d. The subcategory list for the 159 categories that have no seed subcategories (only the categories used by W5D have a seed).
e. Which membership fees, if any, exist (build none).
f. Counsel's view on the founding programme terms, the exchange wording and the "contribution" vocabulary.
g. The Businesses.group logo, name styling and colours beyond the shared family palette.

END PROMPT
```

---

## Part C — For the owner: attachments, decisions, what is unverified

### C.1 What to give the outside AI together with the prompt

| File | Purpose | Note |
|---|---|---|
| `docs/businesses-group/01-classification-framework-v1.1.md` | taxonomy and rules | extracted unchanged from the pasted reply |
| `docs/businesses-group/02-documentation-register-v1.1.md` | register BG-001 to BG-067 | extracted unchanged; see the BG-046 note below |
| `docs/businesses-group/03-platform-description-and-feature-catalogue-v1.1.md` | features and versions | extracted unchanged |
| `docs/businesses-group/taxonomy-v1.1.json` | seed file | built by script from file 01; checked: 15 sectors, 165 categories |
| `docs/businesses-group/services-crosswalk-draft.csv` | W5D services against categories | **proposed only**; 130 rows; 80 of 165 categories touched; 16 services flagged regulated |
| the prompt (Part B) | the build instruction | contains no secret and no owner-portal address |

Do **not** attach: the `.env` file, any password hash, the owner-portal address, `storage/`, the W5D recruitment documents marked private, the pay annex.

### C.2 Corrections applied (2026-12-05)

1. **BG-046 (roles and permissions)** is added to the operator-affiliated rule's list (BG-016, 027, 030, 032, 033, 046, 047) and the build enforces neutrality in access and ranking code.
2. The register is a **reconstruction** of an earlier 95-item inventory; it says so itself. It is not called complete.
3. BG-065 to BG-067 are **approved** as documents to write; they appear in the register (67 in total).
4. The register's earlier "approved" label is now backed by the 2026-12-05 owner delegation recorded in file 00.

### C.3 Decisions (E = Businesses.group)

All decisions E1–E15 and a–g are **recorded in `docs/businesses-group/00-pyramid-and-decisions-v1.2.md`** (section 4). Summary:

| # | Recorded decision |
|---|---|
| E1 | "Founder" has two labelled meanings: the Founder **tier** of the pyramid (a W5D goal) and the Founding Member **seat** of C01 (time-limited); never mixed; W5D is not called the legal operator |
| E2 | A separate legal entity will operate the platform; named only when its legal notice is published (gate G1) |
| E3 | BG-065, BG-066, BG-067 approved |
| E4 | English, French, Arabic |
| E5 | No fees in V1 |
| E6 | Empty subcategory seed + proposal queue |
| E7 | OVH or any PHP 8.4 host; preflight decides |
| E8 | The 130-row crosswalk is W5D's own declaration, labelled "declared by W5D", editable from the dashboard |
| E9 | W5D family palette, text wordmark placeholder |
| E10–E15 | Pyramid: 4 tiers × 10 levels; reviewers; separate from founding seat; public tier + evidence, no ranking; W5D starts at Member 1 with goal Founder; neutrality for affiliated members |

### C.3b Launch gates (human tasks that block only public opening)

G1 operating entity and legal notice; G2 counsel reading; G3 preflight on the host; G4 mail records; G5 read the "not built" list.

### C.4 Unverified (stated plainly)

- The businesses.group domain: a placeholder page was seen with HTTP 200 and a noindex marker; DNS, mail records and hosting plan were not checked.
- That the OVH plan supports PHP 8.4, SQLite, Node-free production and cron: not checked (gate G3 checks it).
- Any legal characterisation (founder, operator, contribution wording, exchange enforceability, tax, the pyramid's evidence rules): not assessed (gate G2).
- The prompt itself was not run by any AI. It is long and may need to be split by step: Part B section 19 gives the step order.
- The crosswalk was built from titles and abstracts; some secondary categories may be arguable; it is labelled "declared by W5D".
- Image prompts assume no Businesses.group logo exists.

*End of file.*
