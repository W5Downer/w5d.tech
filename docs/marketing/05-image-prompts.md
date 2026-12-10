# W5D — social post image prompts

IDs match `03-social-posts.md`. Paste the **STYLE BLOCK** first, then the per-image line. Output sizes: 1080×1350 (Instagram/LinkedIn portrait), 1200×630 (link card), 1080×1920 (story/reel cover). Arabic versions: mirror the layout right-to-left and render Arabic text natively.

## STYLE BLOCK (prefix for every image)

```
Flat editorial illustration with soft paper texture, calm palette: deep teal, warm sand, ink navy, one accent of signal orange used once. Generous empty space. Clean sans-serif lettering, large and legible, maximum 8 words of text in the image, in {EN|FR|AR}. Process imagery only: hands, desks, pages, calendars, clocks, scales, stamps, timelines.
FORBIDDEN: fake logos, fake charts with numbers, fake certificates, fake press badges, fake testimonials, photographs of people presented as members or customers, stock-photo handshakes, rockets, trophies, money piles, "100%" or "#1" marks, any promise of a job or income.
```

## Campaign A — The Zero

- **IMG-P01** — A plain page with one huge numeral "0" in ink navy, small caption under it: "certified experts today". A single orange dot beside the caption. Text: "0 certified experts today".
- **IMG-P02** — A hand drawing a clean line through an inflated claim on a printed page; below it, a short sentence left intact. Text: "No page asserts more than its evidence".
- **IMG-P03** — A correction slip pinned over a page, the old line struck through, the new line written beneath with a date stamp (no real date digits, use "{date}" placeholder box). Text: "Corrected in public".
- **IMG-P04** — A full-screen question card with four neutral options and a thin timer ring; a small padlock icon at the screen edge. No question text readable. Text: "Practise first".
- **IMG-P05** — Three speech-bubble shapes side by side, each holding one script sample (Latin, Latin with accents, Arabic) drawn as abstract lines, Arabic bubble right-aligned. Text: "EN · FR · عربي".
- **IMG-P06** — A grid of small service cards, each with a tiny "limit" box at the bottom corner highlighted in orange. Text: "Every service declares its limit".
- **IMG-P07** — Three labelled tags on a project folder: "Concept", "Beta", "Live", only the first lit; a date stamp box. Text: "Concept means concept".

## Campaign B — Friday 12:00

- **IMG-P08** — A week strip (Mon–Sun) with Monday and Friday highlighted, a round clock at 12:00 on Friday. Text: "Friday 12:00".
- **IMG-P09** — A reviewer's desk seen from above: rubric sheet, pencil, report pages, mug. No faces. Text: "Reviewed against a rubric".
- **IMG-P10** — A certificate outline with a blank record-number field and a magnifier over it. No name, no real number. Text: "A record anyone can check".
- **IMG-P11** — Four stair steps labelled L1 L2 L3 L4, the first lit. Text: "Four levels, one record".
- **IMG-P12** — A die resting on a stack of folders, one folder pulled out. Text: "Random audit".
- **IMG-P13** — A short checklist with four empty tick boxes and a pencil. Text: "Check eligibility".

## Campaign C — A part is a position

- **IMG-P14** — A path drawn as a dotted line with one marked stop and a pause symbol beside it. Text: "A position in the path".
- **IMG-P15** — A transparent price formula drawn as two sliders labelled "progress" and "time" (no numbers). Text: "Price is a public formula".
- **IMG-P16** — A single page with three short lines and a highlighted "pause / stop" line; a small D17 card icon without digits. Text: "Rules before you pay".
- **IMG-P17** — A ledger book open, one column "required", one "achieved", one "gap", all drawn as bars without numbers. Text: "From the ledger, not hope".

## Campaign D — Neighbours and the pyramid

- **IMG-P18** — A map with a centre node and four satellite nodes tagged "separate site · beta". Text: "Neighbours, described fairly".
- **IMG-P19** — A learner's notebook with four habit icons (check mark, question mark, boundary line, pencil-eraser). Text: "Habits you can check".
- **IMG-P20** — A four-tier pyramid, flat and plain, labelled Member, Leader, Partner, Founder; a small "not open yet" tag on the base. Text: "Not open yet".
- **IMG-P21** — The same pyramid with one small marker on the lowest step and a faint dashed route upward. Text: "A goal, not a status".

## Evergreen

- **IMG-E01** — A list of words crossed out in light ink (blurred, unreadable) beside one clean sentence. Text: "Words we do not use".
- **IMG-E02** — Keyboard, arrow-left/right toggle, motion-off icon. Text: "Accessibility we can test".
- **IMG-E03** — A closed folder with a padlock and one open public sheet beside it. Text: "Private stays private".
- **IMG-E04** — One small desk lamp lighting one desk, a long wall of blank shelves behind. Text: "Small on purpose".
- **IMG-E05** — A door ajar with a pause icon on the handle. Text: "You can leave".

## Variants

- **Story/reel cover:** same scene, text top-third only, 1080×1920.
- **Arabic:** re-prompt with "mirror layout right-to-left; Arabic lettering rendered natively; Latin brand names stay Latin".
- **Dark mode:** replace paper with ink navy, keep the single orange accent.

## Quality gate (human)

1. Under 9 words of text? 2. No numbers inside charts? 3. No people as "members"? 4. No logos? 5. Orange used once? 6. Arabic lettering correct and connected? 7. File name `w5d-{ID}-{lang}.jpg`.

---

<!-- 30D:BEGIN (generated by tools/gen/marketing/build_images.py — do not edit by hand) -->

## 30-day calendar — image prompts (IMG-D01…D30)

Every piece in `social-30-days/*.md` names an image ID. `IMG-Dnn-A/B/C` = the scene of atom 1/2/3 of that day; `IMG-Dnn-R` = the day card (theme + day number). Paste the **STYLE BLOCK** first, then the line below. Overlay text is at most 8 words and is given in the three languages; render Arabic right-to-left natively. Sizes per format are listed in each calendar file; generate once at 1080×1350 and crop for 1080×1080, 1080×1920, 1000×1500 (pins) and 1200×630 (cards), keeping the subject inside the central 60%.

Shared clause for every prompt: *no faces, no fake logos, no readable body text, no numbers other than the overlay, the W5D mark only as a small integrated detail, one orange accent used once.*

### Day 01 — The zero

- **IMG-D01-A** — Scene: a plain wall with one large lit numeral zero on a brass plate, a small desk lamp beside it, long soft shadow. Overlay — EN: “0 certified experts today” · FR: “0 expert certifié aujourd’hui” · AR: «صفر خبير معتمد اليوم». Link target: `/`.
- **IMG-D01-B** — Scene: an open workshop table seen from above with blueprint sheets, a compass and a glowing five-sided emblem, one chair. Overlay — EN: “A company that publishes its own limits” · FR: “Une entreprise qui publie ses propres limites” · AR: «شركة تنشر حدودها بنفسها». Link target: `/about/`.
- **IMG-D01-C** — Scene: a transparent glass shield on a desk with a written sheet beneath it, calm morning light. Overlay — EN: “Read the limits before the offer” · FR: “Lisez les limites avant l’offre” · AR: «اقرأ الحدود قبل العرض». Link target: `/trust/statement/`.
- **IMG-D01-R** — Day card: a calm paper-textured card with a large numeral 1 at one corner and a single motif taken from scene A of the day, theme line — EN: “The zero” · FR: “Le zéro” · AR: «الصفر».

### Day 02 — Five macro works

- **IMG-D02-A** — Scene: five tall luminous pillars of different colours standing in a row like a skyline, each topped with a small symbol. Overlay — EN: “Five macro works, one standard” · FR: “Cinq macro-travaux, une seule exigence” · AR: «خمسة أعمال كبرى، معيار واحد». Link target: `/macro-works/`.
- **IMG-D02-B** — Scene: a humble city skyline of bridges, water towers and green roofs under a cyan dusk, a small inspector silhouette. Overlay — EN: “Built Environment: housing, water, upkeep” · FR: “Environnement bâti : logement, eau, entretien” · AR: «البيئة المبنية: السكن والمياه والصيانة». Link target: `/macro-works/built/`.
- **IMG-D02-C** — Scene: an ancient stone arch and an open book releasing a soft pink-violet light, a translator desk with three pens. Overlay — EN: “Culture is work too” · FR: “La culture aussi, c’est du travail” · AR: «الثقافة عمل أيضًا». Link target: `/macro-works/cultures/`.
- **IMG-D02-R** — Day card: a calm paper-textured card with a large numeral 2 at one corner and a single motif taken from scene A of the day, theme line — EN: “Five macro works” · FR: “Cinq macro-travaux” · AR: «خمسة أعمال كبرى».

### Day 03 — 130 services

- **IMG-D03-A** — Scene: a tidy honeycomb of small glowing hexagons grouped in five colours, one hexagon lifted like a package box. Overlay — EN: “One hundred thirty services, each with its limit” · FR: “Cent trente services, chacun avec sa limite” · AR: «مئة وثلاثون خدمة، ولكل واحدة حدّها». Link target: `/services/`.
- **IMG-D03-B** — Scene: a friendly checklist card with three ticks and a graduation cap beside a lantern, soft violet glow. Overlay — EN: “Three questions, one suggestion” · FR: “Trois questions, une suggestion” · AR: «ثلاثة أسئلة، واقتراح واحد». Link target: `/join/eligibility/`.
- **IMG-D03-C** — Scene: ten sketched hexagons drawn in dotted lines beside the solid ones, each with a small pause symbol. Overlay — EN: “Draft services stay labelled draft” · FR: “Un service en brouillon reste étiqueté brouillon” · AR: «الخدمة المسوّدة تبقى موسومة مسوّدة». Link target: `/services/`.
- **IMG-D03-R** — Day card: a calm paper-textured card with a large numeral 3 at one corner and a single motif taken from scene A of the day, theme line — EN: “130 services” · FR: “130 services” · AR: «130 خدمة».

### Day 04 — The weekly cycle

- **IMG-D04-A** — Scene: a week strip Monday to Sunday with Monday and Friday highlighted and a round clock showing noon on Friday. Overlay — EN: “Monday to Sunday, in public” · FR: “Du lundi au dimanche, en public” · AR: «من الاثنين إلى الأحد، علنًا». Link target: `/how-it-works/`.
- **IMG-D04-B** — Scene: a calm control desk with five small panels showing directive, report, approval, lock and rollup as icons. Overlay — EN: “The weekly work engine” · FR: “Le moteur de travail hebdomadaire” · AR: «محرّك العمل الأسبوعي». Link target: `/projects/weekly-work-engine/`.
- **IMG-D04-C** — Scene: a padlock closing on a stack of dated pages, a thin correction slip pinned beside it. Overlay — EN: “After the lock, edits become corrections” · FR: “Après le verrouillage, une modification devient une correction” · AR: «بعد الإقفال يصبح التعديل تصحيحًا». Link target: `/how-it-works/`.
- **IMG-D04-R** — Day card: a calm paper-textured card with a large numeral 4 at one corner and a single motif taken from scene A of the day, theme line — EN: “The weekly cycle” · FR: “Le cycle hebdomadaire” · AR: «الدورة الأسبوعية».

### Day 05 — Four levels

- **IMG-D05-A** — Scene: four stair steps of glowing glass, the first lit, a small learner silhouette standing on it. Overlay — EN: “Four levels, one record” · FR: “Quatre niveaux, un seul dossier” · AR: «أربعة مستويات، سجل واحد». Link target: `/certification/`.
- **IMG-D05-B** — Scene: a certificate outline with an empty record field under a large magnifier, no name, no number. Overlay — EN: “A certificate anyone can check” · FR: “Un certificat que chacun peut vérifier” · AR: «شهادة يستطيع أي أحد التحقق منها». Link target: `/certification/verify/`.
- **IMG-D05-C** — Scene: a quiet practice desk with a laptop showing four neutral answer cards and a thin timer ring. Overlay — EN: “Practice is free” · FR: “S’entraîner est gratuit” · AR: «التدرّب مجاني». Link target: `/certification/`.
- **IMG-D05-R** — Day card: a calm paper-textured card with a large numeral 5 at one corner and a single motif taken from scene A of the day, theme line — EN: “Four levels” · FR: “Quatre niveaux” · AR: «أربعة مستويات».

### Day 06 — Random audit

- **IMG-D06-A** — Scene: a die resting on a stack of folders, one folder pulled out and opened under a lamp. Overlay — EN: “A random sample, re-checked” · FR: “Un échantillon aléatoire, revérifié” · AR: «عيّنة عشوائية تُعاد مراجعتها». Link target: `/how-it-works/`.
- **IMG-D06-B** — Scene: a reviewer’s desk from above: a rubric sheet, a pencil, report pages and a mug, no faces. Overlay — EN: “Editorial policy, in writing” · FR: “Une politique éditoriale, par écrit” · AR: «سياسة تحريرية مكتوبة». Link target: `/trust/editorial/`.
- **IMG-D06-C** — Scene: a correction slip pinned over a page, the old line struck through and the new line written beneath with a stamp box. Overlay — EN: “Corrections are published, not hidden” · FR: “Les corrections sont publiées, pas cachées” · AR: «التصحيحات تُنشر ولا تُخفى». Link target: `/trust/corrections/`.
- **IMG-D06-R** — Day card: a calm paper-textured card with a large numeral 6 at one corner and a single motif taken from scene A of the day, theme line — EN: “Random audit” · FR: “Audit aléatoire” · AR: «تدقيق عشوائي».

### Day 07 — The gap list

- **IMG-D07-A** — Scene: a long wall of blank shelves with one small desk lamp lighting one desk, quiet and honest. Overlay — EN: “Every long page ends with what is missing” · FR: “Chaque longue page se termine par ce qui” · AR: «كل صفحة طويلة تنتهي بما ينقص». Link target: `/`.
- **IMG-D07-B** — Scene: a clean reading page with an empty framed slot marked by a dotted outline and a small no-entry sign. Overlay — EN: “No ads today” · FR: “Pas de publicité aujourd’hui” · AR: «لا إعلانات اليوم». Link target: `/trust/ads-policy/`.
- **IMG-D07-C** — Scene: a paper plane leaving an envelope trailing a gentle weekly calendar, nothing else on the page. Overlay — EN: “Updates only when something real changes” · FR: “Des nouvelles seulement quand quelque chose change vraiment” · AR: «تحديثات فقط حين يتغيّر شيء حقيقي». Link target: `/newsletter/`.
- **IMG-D07-R** — Day card: a calm paper-textured card with a large numeral 7 at one corner and a single motif taken from scene A of the day, theme line — EN: “The gap list” · FR: “La liste des manques” · AR: «قائمة النواقص».

### Day 08 — Practice rounds

- **IMG-D08-A** — Scene: a learner at a window desk with a laptop, four answer cards floating above, a soft morning glow. Overlay — EN: “Practise before you sit anything” · FR: “Entraînez-vous avant de passer quoi que ce soit” · AR: «تدرّب قبل أن تجلس لأي اختبار». Link target: `/certification/`.
- **IMG-D08-B** — Scene: a stack of index cards with a small honest label “draft” on the top card, a brass scale beside it. Overlay — EN: “The question bank is still small. We say” · FR: “La banque de questions est encore petite. Nous” · AR: «بنك الأسئلة ما زال صغيرًا. ونحن نقول ذلك». Link target: `/certification/`.
- **IMG-D08-C** — Scene: a timer ring closing around a saved answer sheet, calm lighting, no panic. Overlay — EN: “If the timer ends, your answers are kept” · FR: “Si le temps s’écoule, vos réponses sont conservées” · AR: «إذا انتهى الوقت تُحفظ إجاباتك». Link target: `/certification/`.
- **IMG-D08-R** — Day card: a calm paper-textured card with a large numeral 8 at one corner and a single motif taken from scene A of the day, theme line — EN: “Practice rounds” · FR: “Tours d’entraînement” · AR: «جولات التدريب».

### Day 09 — Graded rounds

- **IMG-D09-A** — Scene: a short checklist of six small tiles: level, score, task, referral, fee, waiting time, drawn as icons without text. Overlay — EN: “What a graded round can ask of you” · FR: “Ce qu’un tour noté peut vous demander” · AR: «ما قد تطلبه منك جولة مُقيَّمة». Link target: `/certification/`.
- **IMG-D09-B** — Scene: a staircase with a hand on the rail, the next step lit, a certificate outline waiting on the landing. Overlay — EN: “Upgrade means the next level, not a shortcut” · FR: “Monter en niveau, ce n’est pas un raccourci” · AR: «الترقية تعني المستوى التالي لا اختصارًا». Link target: `/certification/`.
- **IMG-D09-C** — Scene: a magnifier hovering over a masked name line on a public record page, a withdrawal stamp resting beside it. Overlay — EN: “A certificate can be withdrawn, and the record” · FR: “Un certificat peut être retiré, et le registre” · AR: «يمكن سحب الشهادة، ويقول السجل ذلك». Link target: `/certification/verify/`.
- **IMG-D09-R** — Day card: a calm paper-textured card with a large numeral 9 at one corner and a single motif taken from scene A of the day, theme line — EN: “Graded rounds” · FR: “Tours notés” · AR: «الجولات المُقيَّمة».

### Day 10 — Start here

- **IMG-D10-A** — Scene: an open door of light with five different silhouettes walking toward it, hopeful and unhurried. Overlay — EN: “An account is free” · FR: “Un compte est gratuit” · AR: «الحساب مجاني». Link target: `/join/`.
- **IMG-D10-B** — Scene: a curious visitor with a lantern at a crossroads with five signposts, evening blue light. Overlay — EN: “New here? Start with the facts” · FR: “Nouveau ici ? Commencez par les faits” · AR: «جديد هنا؟ ابدأ بالوقائع». Link target: `/for/user/`.
- **IMG-D10-C** — Scene: seven doors of light in a curved corridor, each a different colour, welcoming and calm. Overlay — EN: “Seven doors, one standard of evidence” · FR: “Sept portes, une seule exigence de preuve” · AR: «سبعة أبواب، معيار واحد للدليل». Link target: `/for/`.
- **IMG-D10-R** — Day card: a calm paper-textured card with a large numeral 10 at one corner and a single motif taken from scene A of the day, theme line — EN: “Start here” · FR: “Commencer ici” · AR: «ابدأ من هنا».

### Day 11 — A part is a position

- **IMG-D11-A** — Scene: a dotted path with one marked stop and a small pause symbol beside it, warm paper light. Overlay — EN: “A part is a position in the path” · FR: “Une part est une position dans le parcours” · AR: «الحصة موقع في المسار». Link target: `/contribute/`.
- **IMG-D11-B** — Scene: two sliders labelled only by icons for progress and time, a flat cap line above them, no numbers. Overlay — EN: “One public price function” · FR: “Une seule fonction de prix, publique” · AR: «دالة سعر واحدة وعلنية». Link target: `/pricing/`.
- **IMG-D11-C** — Scene: a door ajar with a pause icon on the handle, soft evening light. Overlay — EN: “Pause or stop, whenever you want” · FR: “Pause ou arrêt, quand vous voulez” · AR: «إيقاف مؤقت أو نهائي متى شئت». Link target: `/contribute/`.
- **IMG-D11-R** — Day card: a calm paper-textured card with a large numeral 11 at one corner and a single motif taken from scene A of the day, theme line — EN: “A part is a position” · FR: “Une part est une position” · AR: «الحصة موقع في المسار».

### Day 12 — Money, plainly

- **IMG-D12-A** — Scene: a transparent page with three struck-through promises and one plain sentence left intact. Overlay — EN: “No return is promised” · FR: “Aucun rendement n’est promis” · AR: «لا عائد موعود». Link target: `/trust/statement/`.
- **IMG-D12-B** — Scene: a small D17 card icon without digits beside a ledger page with one highlighted line. Overlay — EN: “D17 in Tunisia, checked by a person” · FR: “D17 en Tunisie, vérifié par une personne” · AR: «D17 في تونس، يتحقق منه شخص». Link target: `/contribute/`.
- **IMG-D12-C** — Scene: a refund slip with three short lines and a stamp box, a pen resting on it. Overlay — EN: “Refunds, in writing, before you pay” · FR: “Remboursements, par écrit, avant de payer” · AR: «الاسترداد مكتوب قبل أن تدفع». Link target: `/trust/refunds/`.
- **IMG-D12-R** — Day card: a calm paper-textured card with a large numeral 12 at one corner and a single motif taken from scene A of the day, theme line — EN: “Money, plainly” · FR: “L’argent, simplement” · AR: «المال بوضوح».

### Day 13 — Affiliate

- **IMG-D13-A** — Scene: a hand passing a glowing link-chain to another hand across a table, a small hourglass between them. Overlay — EN: “Share a link. Wait for the hold” · FR: “Partagez un lien. Attendez la période de retenue” · AR: «شارك رابطًا. وانتظر فترة التجميد». Link target: `/affiliate/`.
- **IMG-D13-B** — Scene: a small scrambled marker icon beside a link, a closed padlock, no faces. Overlay — EN: “Clicks are counted, people are not tracked” · FR: “On compte les clics, on ne piste pas” · AR: «تُحصى النقرات ولا يُتتبَّع الناس». Link target: `/affiliate/`.
- **IMG-D13-C** — Scene: a staircase of four steps with a small link icon beside the second step, no numbers. Overlay — EN: “Referrals can unlock a round” · FR: “Les parrainages peuvent débloquer un tour” · AR: «قد تفتح الإحالات جولة». Link target: `/certification/`.
- **IMG-D13-R** — Day card: a calm paper-textured card with a large numeral 13 at one corner and a single motif taken from scene A of the day, theme line — EN: “Affiliate” · FR: “Affiliation” · AR: «الإحالة».

### Day 14 — Lead a team

- **IMG-D14-A** — Scene: a leader silhouette on a small hill overlooking a long table of empty seats, warm dawn. Overlay — EN: “A manager signs the report” · FR: “Un responsable signe le rapport” · AR: «المسؤول يوقّع التقرير». Link target: `/careers/`.
- **IMG-D14-B** — Scene: four connected stepping stones across a river: apply, score, interview, pilot. Overlay — EN: “Four steps to lead” · FR: “Quatre étapes pour diriger” · AR: «أربع خطوات للقيادة». Link target: `/careers/`.
- **IMG-D14-C** — Scene: a closed door with a small honest note pinned to it and no promise written on it. Overlay — EN: “What we promise managers, and what we don’t” · FR: “Ce que nous promettons aux responsables, et ce” · AR: «ما نعد به المسؤولين وما لا نعد به». Link target: `/careers/`.
- **IMG-D14-R** — Day card: a calm paper-textured card with a large numeral 14 at one corner and a single motif taken from scene A of the day, theme line — EN: “Lead a team” · FR: “Diriger une équipe” · AR: «قيادة فريق».

### Day 15 — Commission work

- **IMG-D15-A** — Scene: a scoped work package box on a table with a rubric sheet and a pen beside it, calm daylight. Overlay — EN: “Commission a reviewed package” · FR: “Commandez un lot revu” · AR: «اطلب حزمة مراجَعة». Link target: `/partners/`.
- **IMG-D15-B** — Scene: a client at a counter receiving a package box with a ribbon, a named beneficiary tag on it. Overlay — EN: “A named beneficiary, or no project” · FR: “Un bénéficiaire nommé, sinon pas de projet” · AR: «مستفيد مسمّى أو لا مشروع». Link target: `/for/customer/`.
- **IMG-D15-C** — Scene: an envelope opening into five desk icons: contributors, partners, press, support, security. Overlay — EN: “Write to the right desk” · FR: “Écrivez au bon bureau” · AR: «اكتب إلى المكتب المناسب». Link target: `/contact/`.
- **IMG-D15-R** — Day card: a calm paper-textured card with a large numeral 15 at one corner and a single motif taken from scene A of the day, theme line — EN: “Commission work” · FR: “Commander un travail” · AR: «اطلب عملًا».

### Day 16 — Tunisia first

- **IMG-D16-A** — Scene: an abstract map of Tunisia outlined by glowing dots on a Mediterranean-blue gradient, no names. Overlay — EN: “Why Tunisia first” · FR: “Pourquoi la Tunisie d’abord” · AR: «لماذا تونس أولًا». Link target: `/countries/tunisia/`.
- **IMG-D16-B** — Scene: a single highlighted governorate outline on a dark Tunisia map with a soft pin. Overlay — EN: “Twenty-four governorates, one standard” · FR: “Vingt-quatre gouvernorats, une seule exigence” · AR: «أربع وعشرون ولاية، معيار واحد». Link target: `/tn/tunis/`.
- **IMG-D16-C** — Scene: three speech bubbles holding script samples in Latin, accented Latin and Arabic, the Arabic bubble right-aligned. Overlay — EN: “Arabic, French, English — written, not flipped” · FR: “Arabe, français, anglais — écrits, pas retournés” · AR: «العربية والفرنسية والإنجليزية — مكتوبة لا مقلوبة». Link target: `/trust/accessibility/`.
- **IMG-D16-R** — Day card: a calm paper-textured card with a large numeral 16 at one corner and a single motif taken from scene A of the day, theme line — EN: “Tunisia first” · FR: “La Tunisie d’abord” · AR: «تونس أولًا».

### Day 17 — The graduate’s future

- **IMG-D17-A** — Scene: a graduate on a quiet balcony desk with a laptop, a lit trail of four steps drawn on the wall behind. Overlay — EN: “Locally: from a diploma to a record” · FR: “En local : du diplôme à un dossier” · AR: «محليًا: من الشهادة إلى سجل». Link target: `/for/member/`.
- **IMG-D17-B** — Scene: a certificate outline crossing a map from one side of a sea to another, no names, no numbers. Overlay — EN: “Internationally: a record anyone can verify” · FR: “À l’international : un dossier que chacun peut” · AR: «دوليًا: سجل يستطيع أي أحد التحقق منه». Link target: `/certification/verify/`.
- **IMG-D17-C** — Scene: a short four-step path of light across a table: check, register, certify, deliver, no figures. Overlay — EN: “What must be true first” · FR: “Ce qui doit être vrai d’abord” · AR: «ما يجب أن يتحقق أولًا». Link target: `/join/`.
- **IMG-D17-R** — Day card: a calm paper-textured card with a large numeral 17 at one corner and a single motif taken from scene A of the day, theme line — EN: “The graduate’s future” · FR: “L’avenir du diplômé” · AR: «مستقبل الخريج».

### Day 18 — The contributor’s future

- **IMG-D18-A** — Scene: a ledger book open on a desk with one column each for required, achieved and gap, drawn as bars. Overlay — EN: “Locally: see where each part goes” · FR: “En local : voir où va chaque part” · AR: «محليًا: انظر أين تذهب كل حصة». Link target: `/for/contributor/`.
- **IMG-D18-B** — Scene: a world map with a thin path from a home city to a glowing node, no currency symbols. Overlay — EN: “Internationally: a diaspora can take part” · FR: “À l’international : la diaspora peut participer” · AR: «دوليًا: يستطيع أبناء الجالية المشاركة». Link target: `/pricing/`.
- **IMG-D18-C** — Scene: a calm scale with a published price curve on one side and a declared-limits page on the other. Overlay — EN: “What a contributor can hold us to” · FR: “Ce qu’un contributeur peut exiger de nous” · AR: «ما يستطيع المساهم أن يحاسبنا عليه». Link target: `/trust/statement/`.
- **IMG-D18-R** — Day card: a calm paper-textured card with a large numeral 18 at one corner and a single motif taken from scene A of the day, theme line — EN: “The contributor’s future” · FR: “L’avenir du contributeur” · AR: «مستقبل المساهم».

### Day 19 — The manager’s future

- **IMG-D19-A** — Scene: a leader at a long workbench with a team of empty seats and a rubric sheet pinned above. Overlay — EN: “Locally: lead where you live” · FR: “En local : diriger là où l’on vit” · AR: «محليًا: قُد من حيث تعيش». Link target: `/careers/`.
- **IMG-D19-B** — Scene: bridges linking five districts across a calm river, a leader walking over one of them. Overlay — EN: “Internationally: the method travels” · FR: “À l’international : la méthode voyage” · AR: «دوليًا: المنهج يسافر». Link target: `/for/`.
- **IMG-D19-C** — Scene: a leader’s desk with a signed report, a rubric and an hourglass showing Friday noon. Overlay — EN: “What a manager needs to be true” · FR: “Ce qui doit être vrai pour un responsable” · AR: «ما يجب أن يتحقق للمسؤول». Link target: `/how-it-works/`.
- **IMG-D19-R** — Day card: a calm paper-textured card with a large numeral 19 at one corner and a single motif taken from scene A of the day, theme line — EN: “The manager’s future” · FR: “L’avenir du responsable” · AR: «مستقبل المسؤول».

### Day 20 — The client’s future

- **IMG-D20-A** — Scene: a municipal office desk with a work package box, a map and a rubric sheet, calm daylight. Overlay — EN: “Locally: a municipality, a school, a small firm” · FR: “En local : une commune, une école, une” · AR: «محليًا: بلدية أو مدرسة أو شركة صغيرة». Link target: `/partners/`.
- **IMG-D20-B** — Scene: two interlocking rings of light, one violet one cyan, on a small platform, a thin bridge to a dim skyline. Overlay — EN: “Internationally: through a shared platform” · FR: “À l’international : par une plateforme partagée” · AR: «دوليًا: عبر منصة مشتركة». Link target: `/businesses-group/partner/`.
- **IMG-D20-C** — Scene: a signpost with three arrows labelled only by icons: scope, calendar, limits. Overlay — EN: “What a client can hold us to” · FR: “Ce qu’un client peut exiger de nous” · AR: «ما يستطيع العميل أن يحاسبنا عليه». Link target: `/partners/`.
- **IMG-D20-R** — Day card: a calm paper-textured card with a large numeral 20 at one corner and a single motif taken from scene A of the day, theme line — EN: “The client’s future” · FR: “L’avenir du client” · AR: «مستقبل العميل».

### Day 21 — The observer’s future

- **IMG-D21-A** — Scene: a reading room with a long table, a magnifier and three open dossiers lit by a single lamp. Overlay — EN: “Locally: a journalist, a student, an official can” · FR: “En local : un journaliste, un étudiant, un” · AR: «محليًا: صحفي أو طالب أو موظف عام يستطيع». Link target: `/trust/`.
- **IMG-D21-B** — Scene: a world map with three small reading lamps lit over different regions, no labels. Overlay — EN: “Internationally: written to be read abroad” · FR: “À l’international : écrit pour être lu ailleurs” · AR: «دوليًا: مكتوب ليُقرأ في الخارج». Link target: `/trust/imprint/`.
- **IMG-D21-C** — Scene: a six-row table drawn as six small tiles, each with a limit symbol, calm paper light. Overlay — EN: “Six limits at a glance” · FR: “Six limites d’un coup d’œil” · AR: «ست حدود في لمحة». Link target: `/trust/statement/`.
- **IMG-D21-R** — Day card: a calm paper-textured card with a large numeral 21 at one corner and a single motif taken from scene A of the day, theme line — EN: “The observer’s future” · FR: “L’avenir de l’observateur” · AR: «مستقبل المراقب».

### Day 22 — Neighbours, described fairly

- **IMG-D22-A** — Scene: a centre node with four satellite nodes joined by thin bridges, each satellite wearing a small beta flag. Overlay — EN: “Neighbours, each separate, each beta” · FR: “Des voisins distincts, chacun en bêta” · AR: «جيران منفصلون، وكل منهم تجريبي». Link target: `/ecosystem/`.
- **IMG-D22-B** — Scene: ten small book spines in a row with ten small project flags above them, no titles. Overlay — EN: “2030B: ten projects, thirty books” · FR: “2030B : dix projets, trente livres” · AR: «2030B: عشرة مشاريع وثلاثون كتابًا». Link target: `/ecosystem/2030b/`.
- **IMG-D22-C** — Scene: a phone showing a plain local ledger page with no account icon and no cloud, a closed padlock beside it. Overlay — EN: “Dyon: a commitments ledger that stays on your” · FR: “Dyon : un registre d’engagements qui reste sur” · AR: «Dyon: دفتر التزامات يبقى على جهازك». Link target: `/ecosystem/dyon/`.
- **IMG-D22-R** — Day card: a calm paper-textured card with a large numeral 22 at one corner and a single motif taken from scene A of the day, theme line — EN: “Neighbours, described fairly” · FR: “Voisins, décrits avec justesse” · AR: «جيران موصوفون بإنصاف».

### Day 23 — The pyramid

- **IMG-D23-A** — Scene: a four-step pyramid of small glowing blocks on a platform, a faint dashed route climbing it. Overlay — EN: “Member, Leader, Partner, Founder” · FR: “Membre, Leader, Partenaire, Fondateur” · AR: «عضو وقائد وشريك ومؤسس». Link target: `/businesses-group/pyramid/`.
- **IMG-D23-B** — Scene: a small disclosure card pinned to a platform railing, calm daylight, no logos. Overlay — EN: “Affiliated, disclosed” · FR: “Affilié, déclaré” · AR: «منتسبون ومعلَنون». Link target: `/businesses-group/limits/`.
- **IMG-D23-C** — Scene: two lists side by side joined by thin lines, one marked by a W5D icon and one by a pyramid icon, no text. Overlay — EN: “Services map to the pyramid” · FR: “Les services s’alignent sur la pyramide” · AR: «الخدمات تُقابل الهرم». Link target: `/businesses-group/services/`.
- **IMG-D23-R** — Day card: a calm paper-textured card with a large numeral 23 at one corner and a single motif taken from scene A of the day, theme line — EN: “The pyramid” · FR: “La pyramide” · AR: «الهرم».

### Day 24 — Usable by everyone

- **IMG-D24-A** — Scene: a keyboard, a left-right toggle and a motion-off icon laid on a desk, a focus ring drawn around one key. Overlay — EN: “Keyboard first, and tested” · FR: “Le clavier d’abord, et testé” · AR: «لوحة المفاتيح أولًا، ومُختبَرة». Link target: `/trust/accessibility/`.
- **IMG-D24-B** — Scene: a light page and a dark page side by side with the same text, a small theme toggle between them. Overlay — EN: “Light, dark, and your choice stays” · FR: “Clair, sombre, et votre choix reste” · AR: «فاتح وداكن، واختيارك يبقى». Link target: `/trust/accessibility/`.
- **IMG-D24-C** — Scene: a large-print page and a plain-text page lying side by side on a desk, no readable text. Overlay — EN: “Another form on request” · FR: “Une autre forme sur demande” · AR: «صيغة أخرى عند الطلب». Link target: `/trust/accessibility/`.
- **IMG-D24-R** — Day card: a calm paper-textured card with a large numeral 24 at one corner and a single motif taken from scene A of the day, theme line — EN: “Usable by everyone” · FR: “Utilisable par tous” · AR: «متاح للجميع».

### Day 25 — Your data

- **IMG-D25-A** — Scene: a closed folder with a padlock and one open public sheet beside it, calm light. Overlay — EN: “We collect what a form asks for, and” · FR: “Nous collectons ce que demande un formulaire, rien” · AR: «نجمع ما يطلبه النموذج ولا شيء غيره». Link target: `/trust/privacy/`.
- **IMG-D25-B** — Scene: four small icons for see, correct, copy and delete arranged around a single envelope. Overlay — EN: “See, correct, copy, delete” · FR: “Voir, corriger, copier, supprimer” · AR: «اطّلع وصحّح وانسخ واحذف». Link target: `/trust/data-rights/`.
- **IMG-D25-C** — Scene: a magnifier over a page source with a few highlighted lines and a small shield, no readable code. Overlay — EN: “Security you can check yourself” · FR: “Une sécurité que vous pouvez vérifier vous-même” · AR: «أمان تستطيع التحقق منه بنفسك». Link target: `/trust/security/`.
- **IMG-D25-R** — Day card: a calm paper-textured card with a large numeral 25 at one corner and a single motif taken from scene A of the day, theme line — EN: “Your data” · FR: “Vos données” · AR: «بياناتك».

### Day 26 — Documents in three languages

- **IMG-D26-A** — Scene: three identical paper folders in three different colours on one shelf, each with a small language tab, no readable text. Overlay — EN: “One document, three languages” · FR: “Un document, trois langues” · AR: «وثيقة واحدة بثلاث لغات». Link target: `/documents/`.
- **IMG-D26-B** — Scene: a certificate sheet with a small round seal and a magnifier hovering over a code strip, soft daylight. Overlay — EN: “A certificate anyone can check” · FR: “Un certificat que chacun peut vérifier” · AR: «شهادة يستطيع أي شخص التحقق منها». Link target: `/certification/verify/`.
- **IMG-D26-C** — Scene: a hand holding a small key above a drawer of folders, one folder pulled halfway out, warm light. Overlay — EN: “You can ask for your own file” · FR: “Vous pouvez demander votre propre dossier” · AR: «يمكنك أن تطلب ملفك الخاص». Link target: `/trust/data-rights/`.
- **IMG-D26-R** — Day card: a calm paper-textured card with a large numeral 26 at one corner and a single motif taken from scene A of the day, theme line — EN: “Documents in three languages” · FR: “Documents en trois langues” · AR: «وثائق بثلاث لغات».

### Day 27 — Francophone Africa and the Gulf

- **IMG-D27-A** — Scene: a long horizontal map strip from the Atlantic to the Gulf with five small lit desks along it, no labels. Overlay — EN: “From Dakar to Doha, one method” · FR: “De Dakar à Doha, une seule méthode” · AR: «من داكار إلى الدوحة، منهج واحد». Link target: `/how-it-works/`.
- **IMG-D27-B** — Scene: a handshake between two hands over a table with a small contract sheet and two pens, balanced composition, no logos. Overlay — EN: “A client abroad, a Tunisian team” · FR: “Un client à l’étranger, une équipe tunisienne” · AR: «عميل في الخارج وفريق تونسي». Link target: `/partners/`.
- **IMG-D27-C** — Scene: a small scale holding a coin on one side and a folded schedule sheet on the other, a currency-free neutral background. Overlay — EN: “Prices in one currency, stated” · FR: “Des prix dans une seule devise, énoncés” · AR: «أسعار بعملة واحدة ومعلنة». Link target: `/pricing/`.
- **IMG-D27-R** — Day card: a calm paper-textured card with a large numeral 27 at one corner and a single motif taken from scene A of the day, theme line — EN: “Francophone Africa and the Gulf” · FR: “Afrique francophone et Golfe” · AR: «أفريقيا الفرنكوفونية والخليج».

### Day 28 — The diaspora and the regions

- **IMG-D28-A** — Scene: a map of a coastal capital with a ring of small hubs drawn lightly around it, one lit window, no text. Overlay — EN: “Regions listed when confirmed” · FR: “Des régions listées une fois confirmées” · AR: «جهات تُدرج بعد التأكيد». Link target: `/tn/tunis/`.
- **IMG-D28-B** — Scene: an airplane window showing a coastline below and a laptop open on the tray, evening light. Overlay — EN: “Abroad, still connected” · FR: “À l’étranger, toujours connecté” · AR: «في الخارج وما زلت متصلًا». Link target: `/countries/tunisia/`.
- **IMG-D28-C** — Scene: a hand holding a small part-shaped token above a path of stones leading to a lit doorway, no currency symbols. Overlay — EN: “A part from afar” · FR: “Une part, de loin” · AR: «حصة من بعيد». Link target: `/contribute/`.
- **IMG-D28-R** — Day card: a calm paper-textured card with a large numeral 28 at one corner and a single motif taken from scene A of the day, theme line — EN: “The diaspora and the regions” · FR: “La diaspora et les régions” · AR: «الجالية والجهات».

### Day 29 — How the site stays honest

- **IMG-D29-A** — Scene: a margin of a printed page with a small pencil correction and a date stamp, no readable text. Overlay — EN: “Corrections have a public page” · FR: “Les corrections ont une page publique” · AR: «للتصحيحات صفحة عامة». Link target: `/trust/corrections/`.
- **IMG-D29-B** — Scene: an editor’s desk with two sheets pinned side by side, one marked draft one marked dated, no readable text. Overlay — EN: “One text, many screens” · FR: “Un texte, plusieurs écrans” · AR: «نص واحد وشاشات كثيرة». Link target: `/trust/editorial/`.
- **IMG-D29-C** — Scene: a single envelope with a small calendar leaf peeking out, resting on a quiet desk, no logos. Overlay — EN: “Dated updates only” · FR: “Des mises à jour datées, rien d’autre” · AR: «تحديثات مؤرّخة فقط». Link target: `/newsletter/`.
- **IMG-D29-R** — Day card: a calm paper-textured card with a large numeral 29 at one corner and a single motif taken from scene A of the day, theme line — EN: “How the site stays honest” · FR: “Comment le site reste honnête” · AR: «كيف يبقى الموقع صادقًا».

### Day 30 — Day 30: where this goes

- **IMG-D30-A** — Scene: a winding path across thirty small stepping stones ending at a lit doorway, morning light, no text. Overlay — EN: “Thirty days, one method” · FR: “Trente jours, une méthode” · AR: «ثلاثون يومًا ومنهج واحد». Link target: `/how-it-works/`.
- **IMG-D30-B** — Scene: a short checklist card with three ticks and a pencil beside a laptop, sunrise through a window. Overlay — EN: “Thirty seconds to start” · FR: “Trente secondes pour commencer” · AR: «ثلاثون ثانية للبدء». Link target: `/join/eligibility/`.
- **IMG-D30-C** — Scene: a table with a notebook, a cup and an open door showing a quiet street, warm late light. Overlay — EN: “Tell us what is wrong” · FR: “Dites-nous ce qui ne va pas” · AR: «أخبرنا بما هو خاطئ». Link target: `/contact/`.
- **IMG-D30-R** — Day card: a calm paper-textured card with a large numeral 30 at one corner and a single motif taken from scene A of the day, theme line — EN: “Day 30: where this goes” · FR: “Jour 30 : où cela mène” · AR: «اليوم 30: إلى أين يمضي هذا».

## Page coverage — which share image each public page uses

Audit of 2026-12-06 over the public pages (English URLs; fr/ar use the same file). Every page resolves to a dedicated `og-*` alias; **no page falls back to `og-default`**. The prompts for each file are in `../image-prompts.md` (section “Social share pictures”), and the card images for in-page cards are `IMG-0001…0440` in the same file.

| Page | Share image |
|---|---|
| `/` | `og-home.jpg` |
| `/how-it-works/` | `og-how-it-works.jpg` |
| `/certification/` | `og-certification.jpg` |
| `/certification/verify/` | `og-certification.jpg` |
| `/affiliate/` | `og-affiliate.jpg` |
| `/contribute/` | `og-contribute.jpg` |
| `/pricing/` | `og-pricing.jpg` |
| `/plans/` | `og-plans.jpg` |
| `/about/` | `og-about.jpg` |
| `/team/` | `og-team.jpg` |
| `/faq/` | `og-faq.jpg` |
| `/contact/` | `og-contact.jpg` |
| `/newsletter/` | `og-newsletter.jpg` |
| `/partners/` | `og-partners.jpg` |
| `/careers/` | `og-careers.jpg` |
| `/join/` | `og-join.jpg` |
| `/join/eligibility/` | `og-join-eligibility.jpg` |
| `/for/` | `og-for.jpg` |
| `/for/user/` | `og-for-user.jpg` |
| `/for/member/` | `og-for-member.jpg` |
| `/for/contributor/` | `og-for-contributor.jpg` |
| `/for/customer/` | `og-for-customer.jpg` |
| `/services/` | `og-services.jpg` |
| `/macro-works/` | `og-macro-works.jpg` |
| `/projects/` | `og-projects.jpg` |
| `/projects/dyon/` | `og-project.jpg` |
| `/projects/weekly-work-engine/` | `og-project.jpg` |
| `/projects/webbooks/` | `og-project.jpg` |
| `/countries/tunisia/` | `og-countries-tunisia.jpg` |
| `/tn/tunis/` | `og-tunisia-governorate.jpg` |
| `/sitemap/` | `og-sitemap.jpg` |
| `/ecosystem/` | `og-ecosystem.jpg` |
| `/ecosystem/2030b/` | `og-ecosystem.jpg` |
| `/ecosystem/metax-academy/` | `og-ecosystem.jpg` |
| `/ecosystem/metax-expert-path/` | `og-ecosystem.jpg` |
| `/ecosystem/dyon/` | `og-ecosystem.jpg` |
| `/businesses-group/` | `og-businesses-group.jpg` |
| `/businesses-group/pyramid/` | `og-businesses-group.jpg` |
| `/businesses-group/founder/` | `og-businesses-group.jpg` |
| `/businesses-group/partner/` | `og-businesses-group.jpg` |
| `/businesses-group/member/` | `og-businesses-group.jpg` |
| `/businesses-group/limits/` | `og-businesses-group.jpg` |
| `/businesses-group/services/` | `og-businesses-group.jpg` |
| `/trust/` | `og-trust.jpg` |
| `/trust/statement/` | `og-trust.jpg` |
| `/trust/privacy/` | `og-trust.jpg` |
| `/trust/terms/` | `og-trust.jpg` |
| `/trust/security/` | `og-trust.jpg` |
| `/trust/corrections/` | `og-trust.jpg` |
| `/trust/editorial/` | `og-trust.jpg` |
| `/trust/accessibility/` | `og-trust.jpg` |
| `/trust/data-rights/` | `og-trust.jpg` |
| `/trust/cookies/` | `og-trust.jpg` |
| `/trust/refunds/` | `og-trust.jpg` |
| `/trust/ads-policy/` | `og-trust.jpg` |
| `/trust/imprint/` | `og-trust.jpg` |
| `/documents/` | `og-documents.jpg` |
| `/services/web-platform-delivery/` | `og-service.jpg` |

Rule for new pages: add the alias in `tools/gen/brand_assets.py`, map the path in `config/social.php` (or a prefix rule in `src/Social.php`), re-run `python3 tools/gen/brand_assets.py` and `python3 tools/gen/image_prompts.py`, then re-run this script.

<!-- 30D:END -->
