# Businesses.group — image prompts (IMG-BG01 … IMG-BG10)

Paste the **STYLE BLOCK** from `../05-image-prompts.md` first, then the per-image line. Sizes: 1080×1350 (carousel and portrait), 1200×630 (link card), 1080×1920 (story/reel cover). Arabic versions: compose right-to-left from scratch and render Arabic text natively.

Extra FORBIDDEN lines for this set (append to the style block's own list):

```
FORBIDDEN (Businesses.group set): handshakes, globes covered in glowing lines, stacks of coins, rocket or trophy icons, podium or ranking lists, member counts, avatars presented as members, logos of real companies, any "open now / join now" button, any number of members, any claim of being first, leading or largest.
```

Every image in this set ends with the same footer strip: a thin line of text "W5D TECH · operator-affiliated member · no preferential treatment" in the image language (maximum 9 words), small, at the foot.

| ID | Used by | Subject | Text in image (max 8 words) |
|---|---|---|---|
| IMG-BG01 | BP1, BS1 | Two index cards on a wooden table: one reads "needs", one reads "offers"; a dotted line joins them. A baker's apron corner and a laptop corner at the edges, no faces. | Businesses complete businesses |
| IMG-BG02 | BP2, BS4 | Four numbered cards in a row, each with a minimal line drawing: two crossing arrows; a ring of four dots; a split arrow (half solid, half dashed); a single arrow with a small payment slip. | Four ways to work together |
| IMG-BG03 | BP3, BS2 | A four-step pyramid drawn in ink on warm paper, empty; a coin bouncing off the side with a small tag "no points for money". Steps labelled Member, Leader, Partner, Founder. | You cannot buy the pyramid |
| IMG-BG04 | BP4 | Left: ten arrows from one dot make one thin line. Right: ten arrows from ten dots make one thick line. No numbers. | Ten from ten counts more |
| IMG-BG05 | BP5, BS5 | One empty chair at a long table with a small card on the seat; a second image area shows the chair pushed back. No people. | A seat, not a crown |
| IMG-BG06 | BP6, BS3 | A grey disabled button labelled "link off" next to a drawn switch set to "coming". A magnifier hovers over the switch. | State: coming |
| IMG-BG07 | BP7 | A checklist with four items, all unticked: operator, members, rules tested, legal reading. A pencil rests on the page. | What is missing today |
| IMG-BG08 | BP8 | A map outline of Tunisia with four small dots (governorates, unnamed) and one dotted line leaving the map toward a second, empty outline. Everything faint, dashed. | On conditions, reviewed in public |
| IMG-BG09 | BS6, evergreen | A date stamp pressed onto a blank sheet next to a question mark drawn in ink. | Ask for the date |
| IMG-BG10 | all (disclosure card) | A plain card, centred text only, warm paper background, one thin orange rule. Text in the image: the full short disclosure, in the image language. | W5D TECH · operator-affiliated member |

## Per-language text lines (copy into the prompt as the "Text:" value)

| ID | EN | FR | AR |
|---|---|---|---|
| BG01 | Businesses complete businesses | Les entreprises complètent les entreprises | المؤسسات تُكمِّل المؤسسات |
| BG02 | Four ways to work together | Quatre façons de travailler ensemble | أربع طرق للعمل معاً |
| BG03 | You cannot buy the pyramid | On n’achète pas la pyramide | لا يُشترى الهرم |
| BG04 | Ten from ten counts more | Dix de dix comptent plus | عشرة من عشرة تُحتسب أكثر |
| BG05 | A seat, not a crown | Un siège, pas une couronne | مقعد لا تاج |
| BG06 | State: coming | État : à venir | الحالة: قادمة |
| BG07 | What is missing today | Ce qui manque aujourd’hui | ما ينقص اليوم |
| BG08 | On conditions, reviewed in public | Sous conditions, bilan public | بشروط، ومراجعة علنية |
| BG09 | Ask for the date | Demandez la date | اسأل عن التاريخ |
| BG10 | W5D TECH · operator-affiliated member | W5D TECH · membre affilié à l’opérateur | W5D TECH · عضو تابع للمشغّل |

## Alt text (attach to every upload; language-matched)

| ID | EN |
|---|---|
| BG01 | Two index cards, one marked needs and one marked offers, joined by a dotted line. |
| BG02 | Four numbered cards showing four ways businesses can work together. |
| BG03 | An empty four-step pyramid; a coin bounces off it. |
| BG04 | Two diagrams: ten arrows from one source make a thin line; ten arrows from ten sources make a thick line. |
| BG05 | An empty chair at a long table with a card on the seat. |
| BG06 | A disabled link button beside a switch set to coming. |
| BG07 | A checklist of four unticked gaps: operator, members, tested rules, legal reading. |
| BG08 | An outline map of Tunisia with a dotted line toward a second empty outline. |
| BG09 | A date stamp on a blank sheet beside a hand-drawn question mark. |
| BG10 | A card stating that W5D TECH is an operator-affiliated member with no preferential treatment. |

French and Arabic alt text: translate the line above; keep "Businesses.group" and "W5D TECH" in Latin script inside Arabic text.

## Use with the website

When the Businesses.group pages on w5d.tech need card or og images, `config/social.php` already routes them to `og-businesses-group`. The images above are for social posts and scripts; they are not website card images.
