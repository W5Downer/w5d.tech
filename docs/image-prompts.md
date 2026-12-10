# W5D image prompts (one file for the whole site)

Every picture of the site is described here: **51 social share pictures** and **432 card pictures** (397 cards). Nothing else is needed to commission the artwork.

## How to use it

1. Pick a prompt below and give it to your image generator **together with the W5D logo image** (`htdocs/assets/_base/images/logo-480.png`, or the original you hold).
2. Every prompt already says the same two things: the brand and logo are part of the scene (never a tattoo, sticker or watermark), and there is **no text** in the picture. Do not add words; the page supplies them in English, French and Arabic.
3. Save the result under the file name shown with the prompt.
   - **Card pictures** (`img-NNNN`): upload the result in the owner portal, **Image library**. The file name decides what is replaced: `img-0042.png` (or `img_42.jpg`) replaces card picture 42 and its small variant, resized and converted to WebP, with no other step. Many files can be sent in one go; the page queues them and shows the progress.
   - **Social share pictures** (`og-*.jpg`, 1200x630 JPEG): the Image library never touches them. Copy the file to `htdocs/assets/_base/images/social/` under the same name.
4. Regenerate this file with `python3 tools/gen/image_prompts.py` (it is also rebuilt by `python3 tools/gen/card_images.py --prompts` and `python3 tools/gen/brand_assets.py`).

### The clause carried by every prompt

```text
Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

## Contents

- [Social share pictures](#social-share-pictures) (51)
- [Cards: careers](#cards-careers) (7)
- [Cards: contact](#cards-contact) (6)
- [Cards: for-admin](#cards-for-admin) (6)
- [Cards: for-customer](#cards-for-customer) (6)
- [Cards: for-contributor](#cards-for-contributor) (6)
- [Cards: for-leader](#cards-for-leader) (6)
- [Cards: for-member](#cards-for-member) (6)
- [Cards: for-owner](#cards-for-owner) (6)
- [Cards: for-user](#cards-for-user) (6)
- [Cards: home](#cards-home) (8)
- [Cards: how-it-works](#cards-how-it-works) (8)
- [Cards: contribute](#cards-contribute) (3)
- [Cards: join](#cards-join) (4)
- [Cards: partners](#cards-partners) (4)
- [Cards: team](#cards-team) (4)
- [Cards: macro-works](#cards-macro-works) (15)
- [Cards: projects](#cards-projects) (50)
- [Cards: services](#cards-services) (140)
- [Cards: quick-paths](#cards-quick-paths) (7)
- [Cards: affiliate](#cards-affiliate) (4)
- [Cards: app-register](#cards-app-register) (3)
- [Cards: certification](#cards-certification) (7)
- [Cards: checkout-done](#cards-checkout-done) (3)
- [Cards: join-thanks](#cards-join-thanks) (3)
- [Cards: subscription-manage](#cards-subscription-manage) (3)
- [Cards: trust-accessibility](#cards-trust-accessibility) (5)
- [Cards: trust-ads-policy](#cards-trust-ads-policy) (5)
- [Cards: trust-cookies](#cards-trust-cookies) (4)
- [Cards: trust-corrections](#cards-trust-corrections) (3)
- [Cards: trust-data-rights](#cards-trust-data-rights) (4)
- [Cards: trust-editorial](#cards-trust-editorial) (5)
- [Cards: trust-refunds](#cards-trust-refunds) (4)
- [Cards: trust-sampling](#cards-trust-sampling) (4)
- [Cards: trust-security](#cards-trust-security) (4)
- [Cards: trust](#cards-trust) (12)
- [Cards: businesses-group-founder](#cards-businesses-group-founder) (4)
- [Cards: businesses-group-partner](#cards-businesses-group-partner) (7)
- [Cards: businesses-group-pyramid](#cards-businesses-group-pyramid) (9)
- [Cards: businesses-group](#cards-businesses-group) (4)
- [Cards: ecosystem-2030b](#cards-ecosystem-2030b) (10)
- [Cards: ecosystem-dyon](#cards-ecosystem-dyon) (5)
- [Cards: ecosystem-metax-academy](#cards-ecosystem-metax-academy) (9)
- [Cards: ecosystem-metax-expert-path](#cards-ecosystem-metax-expert-path) (8)
- [Cards: ecosystem](#cards-ecosystem) (5)
- [Other brand files](#other-brand-files)

## Social share pictures

Size 1200x630 (1.91:1), JPEG, safe area 60 px. Mapping page to file: `config/social.php` and `src/Social.php`; a page without its own file falls back to `og-default.jpg`.

### og-default.jpg

- Used on: `Fallback for any page without its own image`
- Alt text: Five macro works. One path. - W5D
- File: `htdocs/assets/_base/images/social/og-default.jpg`

```text
Social-share illustration for the W5D website, theme "Five macro works. One path.": a luminous five-pointed constellation of connected nodes over a deep ink-violet background, subtle grid, cyan and violet light trails. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-home.jpg

- Used on: `/`
- Alt text: Take a part. Fund a path. - W5D
- File: `htdocs/assets/_base/images/social/og-home.jpg`

```text
Social-share illustration for the W5D website, theme "Take a part. Fund a path.": five glowing macro-work orbs (violet, indigo, cyan, pink, teal) orbiting one central daily-sunrise disc, deep ink background, premium fintech-meets-education feel. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-contribute.jpg

- Used on: `/contribute/`
- Alt text: A part every day - W5D
- File: `htdocs/assets/_base/images/social/og-contribute.jpg`

```text
Social-share illustration for the W5D website, theme "A part every day": a calendar strip of thirty small glowing tiles filling up one by one, a single bright tile for today, calm confident mood, no money piles, no charts promising profit. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-pricing.jpg

- Used on: `/pricing/`
- Alt text: One public price function - W5D
- File: `htdocs/assets/_base/images/social/og-pricing.jpg`

```text
Social-share illustration for the W5D website, theme "One public price function": an elegant smooth curve rising gently to a flat cap line, one marked point labelled today, minimal axes, violet-to-cyan gradient line on ink background. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-checkout.jpg

- Used on: `/checkout/`
- Alt text: Take a part today - W5D
- File: `htdocs/assets/_base/images/social/og-checkout.jpg`

```text
Social-share illustration for the W5D website, theme "Take a part today": a clean three-step wizard card (details, parts, review) floating over a soft glow, with a small smartphone showing a payment confirmation. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-subscription.jpg

- Used on: `/subscription/`
- Alt text: A part, every day - W5D
- File: `htdocs/assets/_base/images/social/og-subscription.jpg`

```text
Social-share illustration for the W5D website, theme "A part, every day": a circular arrow loop around a sun icon, daily rhythm, small calendar ticks, glowing indigo. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-how-it-works.jpg

- Used on: `/how-it-works/`
- Alt text: From a part to a certified path - W5D
- File: `htdocs/assets/_base/images/social/og-how-it-works.jpg`

```text
Social-share illustration for the W5D website, theme "From a part to a certified path": four connected stages as stepping stones across a glowing river: fund, assign, work, audit with a random 5 percent magnifier. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-join.jpg

- Used on: `/join/`
- Alt text: Join the path - W5D
- File: `htdocs/assets/_base/images/social/og-join.jpg`

```text
Social-share illustration for the W5D website, theme "Join the path": an open door of light with five silhouettes of different people walking toward it, inclusive and hopeful. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-join-eligibility.jpg

- Used on: `/join/eligibility/`
- Alt text: Check your eligibility - W5D
- File: `htdocs/assets/_base/images/social/og-join-eligibility.jpg`

```text
Social-share illustration for the W5D website, theme "Check your eligibility": a friendly checklist card with ticks and a graduation cap, soft violet glow. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-app-register.jpg

- Used on: `/app/register/`
- Alt text: Register as an applicant - W5D
- File: `htdocs/assets/_base/images/social/og-app-register.jpg`

```text
Social-share illustration for the W5D website, theme "Register as an applicant": a form card with a name field and a verified badge, small laptop, cyan accents. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-careers.jpg

- Used on: `/careers/`
- Alt text: A path, not a job - W5D
- File: `htdocs/assets/_base/images/social/og-careers.jpg`

```text
Social-share illustration for the W5D website, theme "A path, not a job": a branching path of light splitting into five trails, with small briefcase and compass icons, honest and grounded mood. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-careers-managers.jpg

- Used on: `/careers/managers/`
- Alt text: Lead a macro work - W5D
- File: `htdocs/assets/_base/images/social/og-careers-managers.jpg`

```text
Social-share illustration for the W5D website, theme "Lead a macro work": a leader silhouette on a hill overlooking five glowing districts connected by bridges. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-partners.jpg

- Used on: `/partners/`
- Alt text: Build with W5D - W5D
- File: `htdocs/assets/_base/images/social/og-partners.jpg`

```text
Social-share illustration for the W5D website, theme "Build with W5D": two interlocking rings of light, one violet one cyan, with a handshake silhouette, institutional tone. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-businesses-group.jpg

- Used on: `/businesses-group/ (all sub-pages)`
- Alt text: A pyramid climbed by solving problems - W5D
- File: `htdocs/assets/_base/images/social/og-businesses-group.jpg`

```text
Social-share illustration for the W5D website, theme "A pyramid climbed by solving problems": two linked rings of light on a platform and a four-step pyramid of small glowing blocks rising behind them, a thin bridge to a distant dim skyline that is not yet open, calm honest mood, no money piles, no profit promise. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-certification.jpg

- Used on: `/certification/ and /certification/verify/`
- Alt text: Four levels, one public record - W5D
- File: `htdocs/assets/_base/images/social/og-certification.jpg`

```text
Social-share illustration for the W5D website, theme "Four levels, one public record": four stair steps of glowing glass, the first lit, and a certificate outline with an empty record field under a magnifier, calm institutional mood, no real name, no real number. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-affiliate.jpg

- Used on: `/affiliate/`
- Alt text: Share a link, wait for the hold - W5D
- File: `htdocs/assets/_base/images/social/og-affiliate.jpg`

```text
Social-share illustration for the W5D website, theme "Share a link, wait for the hold": a hand passing a glowing link-chain to another hand across a table, a small hourglass between them showing a waiting period, no money piles, no income promise. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-ecosystem.jpg

- Used on: `/ecosystem/ and /ecosystem/{2030b,metax-academy,metax-expert-path,dyon}/`
- Alt text: Neighbours, described fairly - W5D
- File: `htdocs/assets/_base/images/social/og-ecosystem.jpg`

```text
Social-share illustration for the W5D website, theme "Neighbours, described fairly": a centre node with four satellite nodes joined by thin bridges, each satellite wearing a small beta flag, calm map-like composition. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-plans.jpg

- Used on: `/plans/`
- Alt text: Plans, side by side - W5D
- File: `htdocs/assets/_base/images/social/og-plans.jpg`

```text
Social-share illustration for the W5D website, theme "Plans, side by side": three plain plan cards on a table with a ruler laid across them, no numbers, a pause symbol on one card. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-documents.jpg

- Used on: `/documents/ (noindex; used when the page is shared)`
- Alt text: Official documents in three languages - W5D
- File: `htdocs/assets/_base/images/social/og-documents.jpg`

```text
Social-share illustration for the W5D website, theme "Official documents in three languages": a tidy shelf of folders with three coloured tabs for English, French and Arabic, a reader lamp, no readable text. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-team.jpg

- Used on: `/team/`
- Alt text: One owner, one developer, open seats - W5D
- File: `htdocs/assets/_base/images/social/og-team.jpg`

```text
Social-share illustration for the W5D website, theme "One owner, one developer, open seats": a long wooden workbench with one laptop and one chair lit warmly, and several empty chairs waiting in soft shadow. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-about.jpg

- Used on: `/about/`
- Alt text: Who builds W5D - W5D
- File: `htdocs/assets/_base/images/social/og-about.jpg`

```text
Social-share illustration for the W5D website, theme "Who builds W5D": a workshop table seen from above with blueprint sheets, a compass and a glowing five-sided emblem. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-ontology.jpg

- Used on: `/ontology/`
- Alt text: One shared vocabulary - W5D
- File: `htdocs/assets/_base/images/social/og-ontology.jpg`

```text
Social-share illustration for the W5D website, theme "One shared vocabulary": a knowledge graph of labelled nodes forming a brain-like network, cyan and violet edges. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-countries-tunisia.jpg

- Used on: `/countries/tunisia/`
- Alt text: Rooted in Tunisia - W5D
- File: `htdocs/assets/_base/images/social/og-countries-tunisia.jpg`

```text
Social-share illustration for the W5D website, theme "Rooted in Tunisia": abstract map of Tunisia outlined by glowing dots with a Mediterranean-blue gradient, 24 governorate markers. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-faq.jpg

- Used on: `/faq/`
- Alt text: Straight answers - W5D
- File: `htdocs/assets/_base/images/social/og-faq.jpg`

```text
Social-share illustration for the W5D website, theme "Straight answers": stacked speech bubbles with question and answer marks, friendly, glowing indigo. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-contact.jpg

- Used on: `/contact/`
- Alt text: Write to the right desk - W5D
- File: `htdocs/assets/_base/images/social/og-contact.jpg`

```text
Social-share illustration for the W5D website, theme "Write to the right desk": an envelope opening into five coloured desks icons (contributors, partners, press, support, security). Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-newsletter.jpg

- Used on: `/newsletter/`
- Alt text: The weekly note - W5D
- File: `htdocs/assets/_base/images/social/og-newsletter.jpg`

```text
Social-share illustration for the W5D website, theme "The weekly note": a paper plane leaving a glowing envelope trailing a gentle weekly calendar. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-status.jpg

- Used on: `/status/`
- Alt text: Live programme status - W5D
- File: `htdocs/assets/_base/images/social/og-status.jpg`

```text
Social-share illustration for the W5D website, theme "Live programme status": a calm dashboard of five green status lights and a heartbeat line on dark glass. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-macro-works.jpg

- Used on: `/macro-works/`
- Alt text: Five domains - W5D
- File: `htdocs/assets/_base/images/social/og-macro-works.jpg`

```text
Social-share illustration for the W5D website, theme "Five domains": five tall luminous pillars of different colours standing in a row like a skyline, each topped with a small icon. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-services.jpg

- Used on: `/services/`
- Alt text: Services in five domains - W5D
- File: `htdocs/assets/_base/images/social/og-services.jpg`

```text
Social-share illustration for the W5D website, theme "Services in five domains": a dense but tidy honeycomb of small glowing hexagons grouped in five colours. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-projects.jpg

- Used on: `/projects/`
- Alt text: Projects you can follow - W5D
- File: `htdocs/assets/_base/images/social/og-projects.jpg`

```text
Social-share illustration for the W5D website, theme "Projects you can follow": a roadmap timeline with milestone flags and small prototype screens floating above. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-developers.jpg

- Used on: `/developers/`
- Alt text: Open API & OpenAPI - W5D
- File: `htdocs/assets/_base/images/social/og-developers.jpg`

```text
Social-share illustration for the W5D website, theme "Open API & OpenAPI": a code editor window with a JSON response and a glowing endpoint badge, dark theme, cyan syntax colours. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-agents.jpg

- Used on: `/agents/`
- Alt text: Machine-readable by design - W5D
- File: `htdocs/assets/_base/images/social/og-agents.jpg`

```text
Social-share illustration for the W5D website, theme "Machine-readable by design": a friendly abstract robot head made of nodes reading a manifest scroll, violet and cyan. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-sitemap.jpg

- Used on: `/sitemap/`
- Alt text: Every page, one list - W5D
- File: `htdocs/assets/_base/images/social/og-sitemap.jpg`

```text
Social-share illustration for the W5D website, theme "Every page, one list": a tree diagram of connected page cards fanning out from a home icon. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-for.jpg

- Used on: `/for/`
- Alt text: One W5D, seven doors - W5D
- File: `htdocs/assets/_base/images/social/og-for.jpg`

```text
Social-share illustration for the W5D website, theme "One W5D, seven doors": seven doors of light in a curved corridor, each a different colour, welcoming. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-for-owner.jpg

- Used on: `/for/owner/`
- Alt text: W5D for the owner - W5D
- File: `htdocs/assets/_base/images/social/og-for-owner.jpg`

```text
Social-share illustration for the W5D website, theme "W5D for the owner": a captain at the helm of a glowing ship made of five sails. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-for-admin.jpg

- Used on: `/for/admin/`
- Alt text: W5D for the admin - W5D
- File: `htdocs/assets/_base/images/social/og-for-admin.jpg`

```text
Social-share illustration for the W5D website, theme "W5D for the admin": a control panel console with toggles, shields and a calm operator silhouette. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-for-leader.jpg

- Used on: `/for/leader/`
- Alt text: W5D for the leader - W5D
- File: `htdocs/assets/_base/images/social/og-for-leader.jpg`

```text
Social-share illustration for the W5D website, theme "W5D for the leader": a leader figure holding a lantern guiding a small team across a bridge. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-for-member.jpg

- Used on: `/for/member/`
- Alt text: W5D for the member - W5D
- File: `htdocs/assets/_base/images/social/og-for-member.jpg`

```text
Social-share illustration for the W5D website, theme "W5D for the member": a team of people seated around a glowing table, collaborative. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-for-contributor.jpg

- Used on: `/for/contributor/`
- Alt text: W5D for the contributor - W5D
- File: `htdocs/assets/_base/images/social/og-for-contributor.jpg`

```text
Social-share illustration for the W5D website, theme "W5D for the contributor": one bright tile added to a calendar each day, a hand placing it gently. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-for-customer.jpg

- Used on: `/for/customer/`
- Alt text: W5D for the customer - W5D
- File: `htdocs/assets/_base/images/social/og-for-customer.jpg`

```text
Social-share illustration for the W5D website, theme "W5D for the customer": a client at a counter receiving a certified work package box with a ribbon. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-for-user.jpg

- Used on: `/for/user/`
- Alt text: W5D for the user - W5D
- File: `htdocs/assets/_base/images/social/og-for-user.jpg`

```text
Social-share illustration for the W5D website, theme "W5D for the user": a curious visitor with a lantern at a crossroads with five signposts. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-macro-built.jpg

- Used on: `/macro-works/built/`
- Alt text: Built Environment - W5D
- File: `htdocs/assets/_base/images/social/og-macro-built.jpg`

```text
Social-share illustration for the W5D website, theme "Built Environment": a futuristic yet humble city skyline of bridges and green buildings, cyan glow. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-macro-cultures.jpg

- Used on: `/macro-works/cultures/`
- Alt text: Cultures & Humanities - W5D
- File: `htdocs/assets/_base/images/social/og-macro-cultures.jpg`

```text
Social-share illustration for the W5D website, theme "Cultures & Humanities": an ancient arch and an open book releasing pink-violet light. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-macro-governance.jpg

- Used on: `/macro-works/governance/`
- Alt text: Governance - W5D
- File: `htdocs/assets/_base/images/social/og-macro-governance.jpg`

```text
Social-share illustration for the W5D website, theme "Governance": balanced scales above a round table, violet-indigo glow. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-macro-sciences.jpg

- Used on: `/macro-works/sciences/`
- Alt text: Sciences - W5D
- File: `htdocs/assets/_base/images/social/og-macro-sciences.jpg`

```text
Social-share illustration for the W5D website, theme "Sciences": a flask, an atom and a telescope arranged around a glowing beaker, indigo-cyan. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-macro-technology.jpg

- Used on: `/macro-works/technology/`
- Alt text: Technology - W5D
- File: `htdocs/assets/_base/images/social/og-macro-technology.jpg`

```text
Social-share illustration for the W5D website, theme "Technology": a luminous chip with circuit traces fanning out like roots, violet-blue. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-service.jpg

- Used on: `/services/{slug}/ (all 130 services)`
- Alt text: A weekly certified package - W5D
- File: `htdocs/assets/_base/images/social/og-service.jpg`

```text
Social-share illustration for the W5D website, theme "A weekly certified package": a single glowing hexagon package box on a plinth with a ribbon marked with a week calendar. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-project.jpg

- Used on: `/projects/{slug}/ (all 25 projects)`
- Alt text: A published W5D project - W5D
- File: `htdocs/assets/_base/images/social/og-project.jpg`

```text
Social-share illustration for the W5D website, theme "A published W5D project": a prototype screen floating above a blueprint with a status flag, cyan glow. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-tunisia-governorate.jpg

- Used on: `/tn/{governorate}/`
- Alt text: A governorate hub - W5D
- File: `htdocs/assets/_base/images/social/og-tunisia-governorate.jpg`

```text
Social-share illustration for the W5D website, theme "A governorate hub": a single highlighted governorate outline on a dark Tunisia map with a soft pin. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-trust.jpg

- Used on: `/trust/ and /trust/{page}/ (statement, privacy, terms, security, sampling, corrections)`
- Alt text: Declared limits, in writing - W5D
- File: `htdocs/assets/_base/images/social/og-trust.jpg`

```text
Social-share illustration for the W5D website, theme "Declared limits, in writing": a transparent glass shield with a checkmark and a visible 5 percent sample magnifier, serious calm mood. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

### og-account.jpg

- Used on: `/account/* (sign in, register, dashboard; these pages are noindex)`
- Alt text: Your W5D account - W5D
- File: `htdocs/assets/_base/images/social/og-account.jpg`

```text
Social-share illustration for the W5D website, theme "Your W5D account": a rounded avatar badge inside a shield with a lock, soft indigo glow. Wide 1200x630 (1.91:1) social-share illustration, safe area 60 px, deep ink background #070711, violet #7c3aed / indigo #6366f1 / cyan #06b6d4 accents, soft glow, premium flat-3D style, generous empty space on the left for the page title, no photographs of real people, no stock-market charts, no currency symbols or promised numbers. Honest tone: investing in a path, not a job, no promised returns. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed.
```

## Cards: careers

### IMG-0001 · Service leader

- Card key: `roster:car-roles:0` (roster)
- File: `htdocs/assets/_base/images/cards/img-0001.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Service leader" (careers page): a role at work: a stylised silhouette (no face) with the tools of that role around it. Context: Sets the acceptance rubric for one of services and reviews the managers' reports.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0002 · Expert team manager

- Card key: `roster:car-roles:1` (roster)
- File: `htdocs/assets/_base/images/cards/img-0002.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Expert team manager" (careers page): a role at work: a stylised silhouette (no face) with the tools of that role around it. Context: Leads about experts: weekly assignments, review, sign-off. The first role we recruit.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0003 · Certified expert

- Card key: `roster:car-roles:2` (roster)
- File: `htdocs/assets/_base/images/cards/img-0003.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Certified expert" (careers page): a role at work: a stylised silhouette (no face) with the tools of that role around it. Context: Completes task sets L1 to L4, then delivers weekly units with a named reviewer.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0004 · Apply

- Card key: `steps:car-process:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0004.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Apply" (careers page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A short form: experience, largest team led, a scenario answer and a profile link.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0005 · Score

- Card key: `steps:car-process:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0005.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Score" (careers page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: The scenario is scored against a published rubric; the score is shown to the reviewer, not hidden from you.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0006 · Interview

- Card key: `steps:car-process:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0006.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Interview" (careers page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A structured conversation about one real weekly report you would sign.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0007 · Pilot

- Card key: `steps:car-process:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0007.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Pilot" (careers page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A one-month pilot with a small team, reviewed before any larger responsibility.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: contact

### IMG-0008 · Contributors

- Card key: `desks:con-desks:0` (desks)
- File: `htdocs/assets/_base/images/cards/img-0008.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Contributors" (contact page): a service desk with a friendly neutral silhouette, a mail and phone symbol, orderly and calm. Context: Dossier, schedule and legal questions.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0009 · Managers

- Card key: `desks:con-desks:1` (desks)
- File: `htdocs/assets/_base/images/cards/img-0009.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Managers" (contact page): a service desk with a friendly neutral silhouette, a mail and phone symbol, orderly and calm. Context: Application status and scoring.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0010 · Partners

- Card key: `desks:con-desks:2` (desks)
- File: `htdocs/assets/_base/images/cards/img-0010.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Partners" (contact page): a service desk with a friendly neutral silhouette, a mail and phone symbol, orderly and calm. Context: Scoping a delivery.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0011 · Press

- Card key: `desks:con-desks:3` (desks)
- File: `htdocs/assets/_base/images/cards/img-0011.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Press" (contact page): a service desk with a friendly neutral silhouette, a mail and phone symbol, orderly and calm. Context: Facts, dates, figures.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0012 · Corrections

- Card key: `desks:con-desks:4` (desks)
- File: `htdocs/assets/_base/images/cards/img-0012.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Corrections" (contact page): a service desk with a friendly neutral silhouette, a mail and phone symbol, orderly and calm. Context: Report an error. Answered in 14 days.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0013 · Direct

- Card key: `desks:con-desks:5` (desks)
- File: `htdocs/assets/_base/images/cards/img-0013.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Direct" (contact page): a service desk with a friendly neutral silhouette, a mail and phone symbol, orderly and calm. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: for-admin

### IMG-0014 · Payments queue

- Card key: `cards:for-admin-cards:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0014.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Payments queue" (for-admin page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Check the D17 transaction reference, then verify or reject with a note. The contributor is notified by e-mail.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0015 · Applications

- Card key: `cards:for-admin-cards:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0015.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Applications" (for-admin page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Applications are read by people. Ranking only sets the reading order; nothing is rejected automatically.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0016 · Desks & mail

- Card key: `cards:for-admin-cards:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0016.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Desks & mail" (for-admin page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Messages arrive by desk. The outbox shows what was sent, logged or failed.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0017 · Sign in

- Card key: `steps:for-admin-steps:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0017.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Sign in" (for-admin page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Your administrator account is created by the owner.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0018 · Work the queues

- Card key: `steps:for-admin-steps:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0018.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Work the queues" (for-admin page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Payments first, then applications, then messages.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0019 · Leave a trace

- Card key: `steps:for-admin-steps:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0019.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Leave a trace" (for-admin page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Every decision carries a note and a name.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: for-customer

### IMG-0020 · Five macro works

- Card key: `cards:for-customer-cards:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0020.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Five macro works" (for-customer page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Built environment, cultures, governance, sciences and technology.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0021 · Honest scope

- Card key: `cards:for-customer-cards:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0021.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Honest scope" (for-customer page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: We answer with a public source when one exists, and say plainly what we cannot do.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0022 · A real desk

- Card key: `cards:for-customer-cards:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0022.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "A real desk" (for-customer page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Your message reaches a named desk and you get a reference by e-mail.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0023 · Describe the need

- Card key: `steps:for-customer-steps:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0023.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Describe the need" (for-customer page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Tell the partners desk which service or domain you need.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0024 · Get a scoped answer

- Card key: `steps:for-customer-steps:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0024.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Get a scoped answer" (for-customer page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A person answers with scope, calendar and limits.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0025 · Receive weekly packages

- Card key: `steps:for-customer-steps:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0025.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Receive weekly packages" (for-customer page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Each package is reviewed before it reaches you.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: for-contributor

### IMG-0026 · A public price

- Card key: `cards:for-contributor-cards:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0026.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "A public price" (for-contributor page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: The formula, the cap and today’s value are published. Compare before you pledge.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0027 · Pay with D17 in Tunisia

- Card key: `cards:for-contributor-cards:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0027.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Pay with D17 in Tunisia" (for-contributor page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Send the D17 transfer, enter the reference, and an administrator verifies it by hand.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0028 · Daily or one-off

- Card key: `cards:for-contributor-cards:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0028.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Daily or one-off" (for-contributor page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Pledge a schedule of daily parts, or take a single part. You can manage it with your key.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0029 · Verify

- Card key: `steps:for-contributor-steps:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0029.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Verify" (for-contributor page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Read the declared limits and today’s price.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0030 · Pledge

- Card key: `steps:for-contributor-steps:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0030.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Pledge" (for-contributor page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Choose parts per day and number of days; see the full schedule.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0031 · Pay and follow

- Card key: `steps:for-contributor-steps:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0031.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Pay and follow" (for-contributor page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Pay, then follow status and receipts in your account.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: for-leader

### IMG-0032 · Applications read by people

- Card key: `cards:for-leader-cards:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0032.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Applications read by people" (for-leader page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Your application is read in full. Ranking only sets the reading order; no automatic rejection.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0033 · A fixed audit rule

- Card key: `cards:for-leader-cards:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0033.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "A fixed audit rule" (for-leader page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: The sample is % and random. It is not tuned per person.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0034 · A role, not a promise

- Card key: `cards:for-leader-cards:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0034.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "A role, not a promise" (for-leader page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Management is a responsibility inside the programme. It is not an employment contract.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0035 · Apply

- Card key: `steps:for-leader-steps:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0035.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Apply" (for-leader page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Fill the manager form with your largest team led and a scenario answer.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0036 · Be read

- Card key: `steps:for-leader-steps:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0036.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be read" (for-leader page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A human reader reviews your file and may write back.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0037 · Start with a sample

- Card key: `steps:for-leader-steps:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0037.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Start with a sample" (for-leader page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: You review a small, dated sample before anything else.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: for-member

### IMG-0038 · Find your service

- Card key: `cards:for-member-cards:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0038.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Find your service" (for-member page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Diploma level and field give a short list of fitting services.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0039 · Certification tasks

- Card key: `cards:for-member-cards:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0039.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Certification tasks" (for-member page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Registration starts certification. It is not a job offer.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0040 · Follow your file

- Card key: `cards:for-member-cards:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0040.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Follow your file" (for-member page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Your account shows each application status and notifies you of every change.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0041 · Check

- Card key: `steps:for-member-steps:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0041.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Check" (for-member page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Thirty seconds to a short list of services.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0042 · Register

- Card key: `steps:for-member-steps:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0042.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Register" (for-member page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Open your applicant file and confirm your e-mail.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0043 · Certify, then deliver

- Card key: `steps:for-member-steps:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0043.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Certify, then deliver" (for-member page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Complete the tasks, then deliver weekly, reviewed by a leader.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: for-owner

### IMG-0044 · One dashboard

- Card key: `cards:for-owner-cards:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0044.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "One dashboard" (for-owner page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Pledges, payments, applicants, managers, messages and the mail outbox in one place.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0045 · Verify D17 payments by hand

- Card key: `cards:for-owner-cards:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0045.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Verify D17 payments by hand" (for-owner page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Every D17 transfer waits for an explicit human check before a pledge is confirmed.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0046 · Control access

- Card key: `cards:for-owner-cards:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0046.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Control access" (for-owner page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Roles and permissions are declared in one file. Nothing is hidden in code paths.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0047 · Sign in

- Card key: `steps:for-owner-steps:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0047.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Sign in" (for-owner page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Use the owner credentials from the server environment.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0048 · Review the queue

- Card key: `steps:for-owner-steps:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0048.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Review the queue" (for-owner page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Payments to verify, applications to read, messages to answer.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0049 · Publish the facts

- Card key: `steps:for-owner-steps:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0049.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Publish the facts" (for-owner page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Update dated figures and corrections; nothing is promised before evidence.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: for-user

### IMG-0050 · Understand

- Card key: `cards:for-user-cards:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0050.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Understand" (for-user page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: How a part becomes a certified path, in plain words.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0051 · One account, three roles

- Card key: `cards:for-user-cards:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0051.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "One account, three roles" (for-user page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Choose contributor, customer or learner when you register. You can follow everything in one dashboard.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0052 · Your data, your choice

- Card key: `cards:for-user-cards:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0052.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Your data, your choice" (for-user page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Sign in with e-mail or a social account, and unsubscribe from non-essential mail at any time.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0053 · Look around

- Card key: `steps:for-user-steps:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0053.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Look around" (for-user page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Read how it works and the declared limits.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0054 · Create an account

- Card key: `steps:for-user-steps:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0054.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Create an account" (for-user page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Confirm your e-mail to activate it.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0055 · Pick your door

- Card key: `steps:for-user-steps:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0055.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Pick your door" (for-user page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Contribute, apply, or order work, whichever fits you.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: home

### IMG-0056 · I want to contribute

- Card key: `cards:home-fit:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0056.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "I want to contribute" (home page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Take one part today or commit to one every day. See the price function and the full schedule first.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0057 · I can lead a team

- Card key: `cards:home-fit:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0057.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "I can lead a team" (home page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Apply as an expert team manager: about experts, a weekly rubric, a report you sign.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0058 · I hold a diploma

- Card key: `cards:home-fit:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0058.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "I hold a diploma" (home page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Check which of the services fits your field in thirty seconds.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0059 · I need work delivered

- Card key: `cards:home-fit:3` (cards)
- File: `htdocs/assets/_base/images/cards/img-0059.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "I need work delivered" (home page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Commission a scoped delivery from a service team, with a named beneficiary and an acceptance rule.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0060 · Parts are bought

- Card key: `pipeline:home-pipeline:0` (pipeline)
- File: `htdocs/assets/_base/images/cards/img-0060.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Parts are bought" (home page): one stage of a delivery pipeline, tools and artefacts on a clean workbench, a checkpoint marker. Context: Each part is priced by the published function and recorded with its date, price and progress.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0061 · Experts are certified

- Card key: `pipeline:home-pipeline:1` (pipeline)
- File: `htdocs/assets/_base/images/cards/img-0061.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Experts are certified" (home page): one stage of a delivery pipeline, tools and artefacts on a clean workbench, a checkpoint marker. Context: Task sets L1 to L4 are reviewed by a competent reviewer before any delivery.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0062 · Teams deliver weekly

- Card key: `pipeline:home-pipeline:2` (pipeline)
- File: `htdocs/assets/_base/images/cards/img-0062.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Teams deliver weekly" (home page): one stage of a delivery pipeline, tools and artefacts on a clean workbench, a checkpoint marker. Context: About experts per manager; reports are due Friday 12:00.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0063 · Evidence is sampled

- Card key: `pipeline:home-pipeline:3` (pipeline)
- File: `htdocs/assets/_base/images/cards/img-0063.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Evidence is sampled" (home page): one stage of a delivery pipeline, tools and artefacts on a clean workbench, a checkpoint marker. Context: % of reports are re-checked at random and the rollup is public.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: how-it-works

### IMG-0064 · L1 Foundations

- Card key: `steps:how-levels:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0064.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "L1 Foundations" (how-it-works page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Vocabulary, evidence rules and the boundary of your service.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0065 · L2 Practice

- Card key: `steps:how-levels:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0065.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "L2 Practice" (how-it-works page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A supervised case with a real acceptance rubric.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0066 · L3 Delivery

- Card key: `steps:how-levels:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0066.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "L3 Delivery" (how-it-works page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A full weekly unit with a named reviewer.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0067 · L4 Review

- Card key: `steps:how-levels:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0067.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "L4 Review" (how-it-works page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Reviewing others' units; eligibility to be a manager candidate.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0307 · Create an account

- Card key: `steps:how-path:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0307.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Create an account" (how-it-works page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Confirm your e-mail. Your dashboard opens with the panels for your role.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0308 · Practise

- Card key: `steps:how-path:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0308.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Practise" (how-it-works page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Free QCM rounds across the services show you the format and the level.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0309 · Sit a graded round

- Card key: `steps:how-path:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0309.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Sit a graded round" (how-it-works page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: When you meet the requirements, a graded round can issue a certificate valid for months.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0310 · Move up

- Card key: `steps:how-path:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0310.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Move up" (how-it-works page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: An upgrade round at the next level builds on your certificate. Delivery work follows certified headcount and funded capacity.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: contribute

### IMG-0068 · Choose

- Card key: `steps:inv-how:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0068.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Choose" (contribute page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Parts per day, start date, number of days, and optionally a macro work you want to follow.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0069 · Review

- Card key: `steps:inv-how:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0069.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Review" (contribute page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: See the unit price for each day, the total, any payment fee and the declared limits before you confirm.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0070 · Confirm

- Card key: `steps:inv-how:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0070.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Confirm" (contribute page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: You receive a reference and a management key. Pause, resume or cancel from the manage page.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: join

### IMG-0071 · Check

- Card key: `steps:join-steps:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0071.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Check" (join page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Diploma level and field give you a short list of services.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0072 · Register

- Card key: `steps:join-steps:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0072.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Register" (join page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Open an applicant file linked to one verified identity.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0073 · Certify

- Card key: `steps:join-steps:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0073.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Certify" (join page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Complete task sets L1 to L4, reviewed by a competent reviewer.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0074 · Deliver

- Card key: `steps:join-steps:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0074.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Deliver" (join page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Join a team of about and file weekly units.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: partners

### IMG-0075 · Deliverable unit

- Card key: `cards:par-how:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0075.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Deliverable unit" (partners page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: For example capture packages, condition surveys or option briefs, with a weekly target.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0076 · Acceptance rule

- Card key: `cards:par-how:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0076.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Acceptance rule" (partners page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Evidence format, reviewer, version and exception log.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0077 · Named beneficiary

- Card key: `cards:par-how:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0077.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Named beneficiary" (partners page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: An advisory product without a named public-service partner is not assumed to help anyone.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0430 · Work with W5D through Businesses.group

- Card key: `cards:par-bg:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0430.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Work with W5D through Businesses.group" (partners page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: W5D is a member of Businesses.group. Partners may propose an exchange there. Only services whose status permits it can be proposed.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: team

### IMG-0078 · Developer seat

- Card key: `team:team-people:open:0` (team)
- File: `htdocs/assets/_base/images/cards/img-0078.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Developer seat" (team page): an empty seat at a long workbench, softly lit, inviting without promising anything. Context: Today: , managed by the owner. More seats open as supervised work grows.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0079 · Certified expert

- Card key: `team:team-people:open:1` (team)
- File: `htdocs/assets/_base/images/cards/img-0079.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Certified expert" (team page): an empty seat at a long workbench, softly lit, inviting without promising anything. Context: No expert is certified yet. The first certificate is issued after a reviewed delivery, and it can be verified publicly.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0080 · Team manager

- Card key: `team:team-people:open:2` (team)
- File: `htdocs/assets/_base/images/cards/img-0080.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Team manager" (team page): an empty seat at a long workbench, softly lit, inviting without promising anything. Context: Lead a group of experts under the owner. A path, not a job: no salary or return is promised.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0081 · Affiliate partner

- Card key: `team:team-people:open:3` (team)
- File: `htdocs/assets/_base/images/cards/img-0081.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Affiliate partner" (team page): an empty seat at a long workbench, softly lit, inviting without promising anything. Context: Recommend W5D with a personal link and follow clicks and commissions in your dashboard.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: macro-works

### IMG-0088 · Cultures / Humanities (image 1 of 3)

- Card key: `macro:cultures` (macro)
- File: `htdocs/assets/_base/images/cards/img-0088.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Cultures / Humanities" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How societies remember, interpret, translate and transmit meaning.. Frame 1 of 3: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0089 · Cultures / Humanities (image 2 of 3)

- Card key: `macro:cultures` (macro)
- File: `htdocs/assets/_base/images/cards/img-0089.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Cultures / Humanities" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How societies remember, interpret, translate and transmit meaning.. Frame 2 of 3: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0090 · Cultures / Humanities (image 3 of 3)

- Card key: `macro:cultures` (macro)
- File: `htdocs/assets/_base/images/cards/img-0090.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Cultures / Humanities" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How societies remember, interpret, translate and transmit meaning.. Frame 3 of 3: the finished deliverable being reviewed. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0091 · Built Environment (image 1 of 3)

- Card key: `macro:built` (macro)
- File: `htdocs/assets/_base/images/cards/img-0091.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Built Environment" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How shelter, infrastructure and inhabited space are designed, delivered and maintained.. Frame 1 of 3: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0092 · Built Environment (image 2 of 3)

- Card key: `macro:built` (macro)
- File: `htdocs/assets/_base/images/cards/img-0092.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Built Environment" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How shelter, infrastructure and inhabited space are designed, delivered and maintained.. Frame 2 of 3: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0093 · Built Environment (image 3 of 3)

- Card key: `macro:built` (macro)
- File: `htdocs/assets/_base/images/cards/img-0093.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Built Environment" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How shelter, infrastructure and inhabited space are designed, delivered and maintained.. Frame 3 of 3: the finished deliverable being reviewed. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0094 · Sciences (image 1 of 3)

- Card key: `macro:sciences` (macro)
- File: `htdocs/assets/_base/images/cards/img-0094.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Sciences" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How reliable knowledge is produced, measured, validated and turned into decision-grade evidence.. Frame 1 of 3: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0095 · Sciences (image 2 of 3)

- Card key: `macro:sciences` (macro)
- File: `htdocs/assets/_base/images/cards/img-0095.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Sciences" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How reliable knowledge is produced, measured, validated and turned into decision-grade evidence.. Frame 2 of 3: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0096 · Sciences (image 3 of 3)

- Card key: `macro:sciences` (macro)
- File: `htdocs/assets/_base/images/cards/img-0096.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Sciences" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How reliable knowledge is produced, measured, validated and turned into decision-grade evidence.. Frame 3 of 3: the finished deliverable being reviewed. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0097 · Governance (image 1 of 3)

- Card key: `macro:governance` (macro)
- File: `htdocs/assets/_base/images/cards/img-0097.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Governance" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How rules are made, decisions legitimised, public money allocated and accountability maintained.. Frame 1 of 3: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0098 · Governance (image 2 of 3)

- Card key: `macro:governance` (macro)
- File: `htdocs/assets/_base/images/cards/img-0098.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Governance" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How rules are made, decisions legitimised, public money allocated and accountability maintained.. Frame 2 of 3: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0099 · Governance (image 3 of 3)

- Card key: `macro:governance` (macro)
- File: `htdocs/assets/_base/images/cards/img-0099.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Governance" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How rules are made, decisions legitimised, public money allocated and accountability maintained.. Frame 3 of 3: the finished deliverable being reviewed. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0100 · Technology (image 1 of 3)

- Card key: `macro:technology` (macro)
- File: `htdocs/assets/_base/images/cards/img-0100.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Technology" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How deployable technical capabilities are built, secured, integrated and maintained.. Frame 1 of 3: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0101 · Technology (image 2 of 3)

- Card key: `macro:technology` (macro)
- File: `htdocs/assets/_base/images/cards/img-0101.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Technology" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How deployable technical capabilities are built, secured, integrated and maintained.. Frame 2 of 3: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0102 · Technology (image 3 of 3)

- Card key: `macro:technology` (macro)
- File: `htdocs/assets/_base/images/cards/img-0102.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Technology" (macro-works page): a landmark scene for the macro work, built from symbolic objects of its field. Context: How deployable technical capabilities are built, secured, integrated and maintained.. Frame 3 of 3: the finished deliverable being reviewed. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: projects

### IMG-0103 · 2030B (image 1 of 2)

- Card key: `project:2030b` (project)
- File: `htdocs/assets/_base/images/cards/img-0103.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "2030B" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: The strategic horizon: ten projects for the whole human.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0104 · 2030B (image 2 of 2)

- Card key: `project:2030b` (project)
- File: `htdocs/assets/_base/images/cards/img-0104.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "2030B" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: The strategic horizon: ten projects for the whole human.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0105 · MetaX Academy (image 1 of 2)

- Card key: `project:meta-x-academy` (project)
- File: `htdocs/assets/_base/images/cards/img-0105.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "MetaX Academy" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: The academy layer that forms capability for the services.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0106 · MetaX Academy (image 2 of 2)

- Card key: `project:meta-x-academy` (project)
- File: `htdocs/assets/_base/images/cards/img-0106.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "MetaX Academy" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: The academy layer that forms capability for the services.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0107 · KernID (image 1 of 2)

- Card key: `project:kernid` (project)
- File: `htdocs/assets/_base/images/cards/img-0107.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "KernID" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A concept for an identity and credential layer. Not linked to Dyon.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0108 · KernID (image 2 of 2)

- Card key: `project:kernid` (project)
- File: `htdocs/assets/_base/images/cards/img-0108.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "KernID" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A concept for an identity and credential layer. Not linked to Dyon.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0109 · SelfAI (image 1 of 2)

- Card key: `project:selfai` (project)
- File: `htdocs/assets/_base/images/cards/img-0109.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "SelfAI" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A meta-solution for self-training agents. Concept.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0110 · SelfAI (image 2 of 2)

- Card key: `project:selfai` (project)
- File: `htdocs/assets/_base/images/cards/img-0110.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "SelfAI" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A meta-solution for self-training agents. Concept.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0111 · Ontology Department (image 1 of 2)

- Card key: `project:ontology-department` (project)
- File: `htdocs/assets/_base/images/cards/img-0111.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Ontology Department" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: The organisational home of the five macros and 130 services.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0112 · Ontology Department (image 2 of 2)

- Card key: `project:ontology-department` (project)
- File: `htdocs/assets/_base/images/cards/img-0112.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Ontology Department" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: The organisational home of the five macros and 130 services.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0113 · Be More Knowing (image 1 of 2)

- Card key: `project:kun-aalam` (project)
- File: `htdocs/assets/_base/images/cards/img-0113.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be More Knowing" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: The eleventh project: an Arabic-language knowledge programme. Draft.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0114 · Be More Knowing (image 2 of 2)

- Card key: `project:kun-aalam` (project)
- File: `htdocs/assets/_base/images/cards/img-0114.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be More Knowing" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: The eleventh project: an Arabic-language knowledge programme. Draft.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0115 · WebBooks (image 1 of 2)

- Card key: `project:webbooks` (project)
- File: `htdocs/assets/_base/images/cards/img-0115.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "WebBooks" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A publication layer for books that are read on the web.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0116 · WebBooks (image 2 of 2)

- Card key: `project:webbooks` (project)
- File: `htdocs/assets/_base/images/cards/img-0116.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "WebBooks" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A publication layer for books that are read on the web.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0117 · Studio (image 1 of 2)

- Card key: `project:studio` (project)
- File: `htdocs/assets/_base/images/cards/img-0117.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Studio" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: Static-first sites, built to be checked.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0118 · Studio (image 2 of 2)

- Card key: `project:studio` (project)
- File: `htdocs/assets/_base/images/cards/img-0118.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Studio" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: Static-first sites, built to be checked.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0119 · MacroLifeTech L2 programmes (image 1 of 2)

- Card key: `project:macrolifetech-l2` (project)
- File: `htdocs/assets/_base/images/cards/img-0119.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "MacroLifeTech L2 programmes" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: The five macro works presented as five programmes.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0120 · MacroLifeTech L2 programmes (image 2 of 2)

- Card key: `project:macrolifetech-l2` (project)
- File: `htdocs/assets/_base/images/cards/img-0120.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "MacroLifeTech L2 programmes" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: The five macro works presented as five programmes.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0121 · MetaX pillars (image 1 of 2)

- Card key: `project:metax-pillars` (project)
- File: `htdocs/assets/_base/images/cards/img-0121.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "MetaX pillars" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: Nine cross-cutting pillars of the organisation.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0122 · MetaX pillars (image 2 of 2)

- Card key: `project:metax-pillars` (project)
- File: `htdocs/assets/_base/images/cards/img-0122.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "MetaX pillars" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: Nine cross-cutting pillars of the organisation.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0123 · Developers (Tunisia) (image 1 of 2)

- Card key: `project:developers-tunisia` (project)
- File: `htdocs/assets/_base/images/cards/img-0123.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Developers (Tunisia)" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: The real delivery capacity today: .. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0124 · Developers (Tunisia) (image 2 of 2)

- Card key: `project:developers-tunisia` (project)
- File: `htdocs/assets/_base/images/cards/img-0124.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Developers (Tunisia)" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: The real delivery capacity today: .. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0125 · Departments registry (image 1 of 2)

- Card key: `project:departments` (project)
- File: `htdocs/assets/_base/images/cards/img-0125.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Departments registry" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: departments around the ontology.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0126 · Departments registry (image 2 of 2)

- Card key: `project:departments` (project)
- File: `htdocs/assets/_base/images/cards/img-0126.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Departments registry" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: departments around the ontology.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0127 · Dyon — the Commitments Ledger (image 1 of 2)

- Card key: `project:dyon` (project)
- File: `htdocs/assets/_base/images/cards/img-0127.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Dyon — the Commitments Ledger" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A local-first ledger of personal commitments: no account, no servers, no sharing, no interest.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0128 · Dyon — the Commitments Ledger (image 2 of 2)

- Card key: `project:dyon` (project)
- File: `htdocs/assets/_base/images/cards/img-0128.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Dyon — the Commitments Ledger" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A local-first ledger of personal commitments: no account, no servers, no sharing, no interest.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0129 · Weekly work engine (image 1 of 2)

- Card key: `project:weekly-work-engine` (project)
- File: `htdocs/assets/_base/images/cards/img-0129.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Weekly work engine" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: Directives, reports, approvals, lock, rollup and archive, every week.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0130 · Weekly work engine (image 2 of 2)

- Card key: `project:weekly-work-engine` (project)
- File: `htdocs/assets/_base/images/cards/img-0130.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Weekly work engine" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: Directives, reports, approvals, lock, rollup and archive, every week.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0131 · W5D Admin Dashboard (image 1 of 2)

- Card key: `project:admin-dashboard` (project)
- File: `htdocs/assets/_base/images/cards/img-0131.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "W5D Admin Dashboard" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: The owner portal, licensed at per hour of work.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0132 · W5D Admin Dashboard (image 2 of 2)

- Card key: `project:admin-dashboard` (project)
- File: `htdocs/assets/_base/images/cards/img-0132.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "W5D Admin Dashboard" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: The owner portal, licensed at per hour of work.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0133 · Be Smarter (image 1 of 2)

- Card key: `project:be-smarter` (project)
- File: `htdocs/assets/_base/images/cards/img-0133.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Smarter" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: the mind. Concept.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0134 · Be Smarter (image 2 of 2)

- Card key: `project:be-smarter` (project)
- File: `htdocs/assets/_base/images/cards/img-0134.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Smarter" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: the mind. Concept.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0135 · Be Honester (image 1 of 2)

- Card key: `project:be-honester` (project)
- File: `htdocs/assets/_base/images/cards/img-0135.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Honester" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: the conscience. Concept.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0136 · Be Honester (image 2 of 2)

- Card key: `project:be-honester` (project)
- File: `htdocs/assets/_base/images/cards/img-0136.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Honester" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: the conscience. Concept.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0137 · Be Healthier (image 1 of 2)

- Card key: `project:be-healthier` (project)
- File: `htdocs/assets/_base/images/cards/img-0137.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Healthier" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: the body. Concept.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0138 · Be Healthier (image 2 of 2)

- Card key: `project:be-healthier` (project)
- File: `htdocs/assets/_base/images/cards/img-0138.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Healthier" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: the body. Concept.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0139 · Be Creater (image 1 of 2)

- Card key: `project:be-creater` (project)
- File: `htdocs/assets/_base/images/cards/img-0139.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Creater" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: the imagination. Concept.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0140 · Be Creater (image 2 of 2)

- Card key: `project:be-creater` (project)
- File: `htdocs/assets/_base/images/cards/img-0140.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Creater" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: the imagination. Concept.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0141 · Be Kinder (image 1 of 2)

- Card key: `project:be-kinder` (project)
- File: `htdocs/assets/_base/images/cards/img-0141.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Kinder" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: the spirit. Concept.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0142 · Be Kinder (image 2 of 2)

- Card key: `project:be-kinder` (project)
- File: `htdocs/assets/_base/images/cards/img-0142.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Kinder" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: the spirit. Concept.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0143 · Be Braver (image 1 of 2)

- Card key: `project:be-braver` (project)
- File: `htdocs/assets/_base/images/cards/img-0143.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Braver" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: resolve. Concept.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0144 · Be Braver (image 2 of 2)

- Card key: `project:be-braver` (project)
- File: `htdocs/assets/_base/images/cards/img-0144.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Braver" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: resolve. Concept.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0145 · Be Wiser (image 1 of 2)

- Card key: `project:be-wiser` (project)
- File: `htdocs/assets/_base/images/cards/img-0145.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Wiser" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: wisdom. Concept.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0146 · Be Wiser (image 2 of 2)

- Card key: `project:be-wiser` (project)
- File: `htdocs/assets/_base/images/cards/img-0146.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Wiser" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: wisdom. Concept.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0147 · Be Fairer (image 1 of 2)

- Card key: `project:be-fairer` (project)
- File: `htdocs/assets/_base/images/cards/img-0147.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Fairer" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: justice. Concept.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0148 · Be Fairer (image 2 of 2)

- Card key: `project:be-fairer` (project)
- File: `htdocs/assets/_base/images/cards/img-0148.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Fairer" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: justice. Concept.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0149 · Be Freer (image 1 of 2)

- Card key: `project:be-freer` (project)
- File: `htdocs/assets/_base/images/cards/img-0149.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Freer" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: free will. Concept.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0150 · Be Freer (image 2 of 2)

- Card key: `project:be-freer` (project)
- File: `htdocs/assets/_base/images/cards/img-0150.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Freer" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: free will. Concept.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0151 · Be Grateful (image 1 of 2)

- Card key: `project:be-grateful` (project)
- File: `htdocs/assets/_base/images/cards/img-0151.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Grateful" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: grateful hearts. Concept.. Frame 1 of 2: wide establishing view. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0152 · Be Grateful (image 2 of 2)

- Card key: `project:be-grateful` (project)
- File: `htdocs/assets/_base/images/cards/img-0152.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Grateful" (projects page): a project dossier scene: a map, a timeline strip and the main deliverable as an object. Context: A 2030B project for the human dimension: grateful hearts. Concept.. Frame 2 of 2: close-up detail of the work in progress. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: services

### IMG-0153 · Heritage Digitisation

- Card key: `service:heritage-digitisation` (service)
- File: `htdocs/assets/_base/images/cards/img-0153.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Heritage Digitisation" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides 3D scanning, archival metadata, virtual museums.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0154 · Language Preservation

- Card key: `service:language-preservation` (service)
- File: `htdocs/assets/_base/images/cards/img-0154.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Language Preservation" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides corpus building, lexicography, endangered-language tools.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0155 · Cultural Tourism Design

- Card key: `service:cultural-tourism` (service)
- File: `htdocs/assets/_base/images/cards/img-0155.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Cultural Tourism Design" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides interpretive trails, multilingual guides, heritage routes.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0156 · Museum Experience Engineering

- Card key: `service:museum-experience` (service)
- File: `htdocs/assets/_base/images/cards/img-0156.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Museum Experience Engineering" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides interactive exhibits, accessibility, narrative design.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0157 · Oral History Programs

- Card key: `service:oral-history` (service)
- File: `htdocs/assets/_base/images/cards/img-0157.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Oral History Programs" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides recording, transcription, ethical archiving.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0158 · Translation & Localisation Hubs

- Card key: `service:translation-hubs` (service)
- File: `htdocs/assets/_base/images/cards/img-0158.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Translation & Localisation Hubs" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides arabic–French–English professional translation.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0159 · Digital Humanities Labs

- Card key: `service:digital-humanities` (service)
- File: `htdocs/assets/_base/images/cards/img-0159.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Digital Humanities Labs" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides text mining, network analysis, scholarly tooling.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0160 · Arts & Creative Economy

- Card key: `service:arts-economy` (service)
- File: `htdocs/assets/_base/images/cards/img-0160.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Arts & Creative Economy" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides artist residencies, creative entrepreneurship.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0161 · Publishing & WebBooks

- Card key: `service:publishing` (service)
- File: `htdocs/assets/_base/images/cards/img-0161.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Publishing & WebBooks" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides long-form digital publishing, ISBN/DOI.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0162 · Film & Audiovisual Heritage

- Card key: `service:film-heritage` (service)
- File: `htdocs/assets/_base/images/cards/img-0162.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Film & Audiovisual Heritage" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides restoration, subtitling, archival streaming.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0163 · Music & Sound Archives

- Card key: `service:music-archives` (service)
- File: `htdocs/assets/_base/images/cards/img-0163.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Music & Sound Archives" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides recording, rights management, distribution.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0164 · Cultural Policy Advisory

- Card key: `service:cultural-policy` (service)
- File: `htdocs/assets/_base/images/cards/img-0164.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Cultural Policy Advisory" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides mapping, impact assessment, legal frameworks.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0165 · Interfaith & Dialogue Studies

- Card key: `service:interfaith` (service)
- File: `htdocs/assets/_base/images/cards/img-0165.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Interfaith & Dialogue Studies" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides research, facilitation, publication.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0166 · Philosophy & Ethics Clinics

- Card key: `service:philosophy-ethics` (service)
- File: `htdocs/assets/_base/images/cards/img-0166.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Philosophy & Ethics Clinics" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides applied ethics for technology and governance.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0167 · History of Science & Technology

- Card key: `service:history-science` (service)
- File: `htdocs/assets/_base/images/cards/img-0167.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "History of Science & Technology" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides research, exhibits, curriculum.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0168 · Archival Science & Records

- Card key: `service:archival-science` (service)
- File: `htdocs/assets/_base/images/cards/img-0168.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Archival Science & Records" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides appraisal, description, digitisation standards.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0169 · Library Modernisation

- Card key: `service:library-modernisation` (service)
- File: `htdocs/assets/_base/images/cards/img-0169.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Library Modernisation" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides cataloguing, discovery systems, MARC/RDA.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0170 · Cultural Diplomacy Programs

- Card key: `service:cultural-diplomacy` (service)
- File: `htdocs/assets/_base/images/cards/img-0170.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Cultural Diplomacy Programs" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides exchange design, protocol, reporting.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0171 · Indigenous & Minority Studies

- Card key: `service:indigenous-studies` (service)
- File: `htdocs/assets/_base/images/cards/img-0171.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Indigenous & Minority Studies" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides participatory research, language rights.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0172 · Manuscript Studies

- Card key: `service:manuscript-studies` (service)
- File: `htdocs/assets/_base/images/cards/img-0172.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Manuscript Studies" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides codicology, conservation, critical editions.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0173 · Performance & Theatre Archives

- Card key: `service:theatre-archives` (service)
- File: `htdocs/assets/_base/images/cards/img-0173.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Performance & Theatre Archives" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides recording, rights, pedagogy.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0174 · Cultural Impact Assessment

- Card key: `service:cultural-impact` (service)
- File: `htdocs/assets/_base/images/cards/img-0174.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Cultural Impact Assessment" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides SROI, community consultation, reporting.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0175 · Education through Culture

- Card key: `service:education-culture` (service)
- File: `htdocs/assets/_base/images/cards/img-0175.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Education through Culture" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides curriculum design, teacher training.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0176 · Digital Storytelling Studios

- Card key: `service:digital-storytelling` (service)
- File: `htdocs/assets/_base/images/cards/img-0176.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Digital Storytelling Studios" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides podcasts, short-form video, narrative strategy.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0177 · Heritage Conservation Science

- Card key: `service:heritage-conservation` (service)
- File: `htdocs/assets/_base/images/cards/img-0177.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Heritage Conservation Science" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides materials analysis, climate control, restoration.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0178 · Cultural Data Governance

- Card key: `service:cultural-data` (service)
- File: `htdocs/assets/_base/images/cards/img-0178.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Cultural Data Governance" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides consent, provenance, repatriation frameworks.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0179 · Affordable Housing Delivery

- Card key: `service:affordable-housing` (service)
- File: `htdocs/assets/_base/images/cards/img-0179.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Affordable Housing Delivery" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides design, finance structuring, construction management.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0180 · Urban Planning & Zoning

- Card key: `service:urban-planning` (service)
- File: `htdocs/assets/_base/images/cards/img-0180.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Urban Planning & Zoning" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides master plans, GIS, participatory design.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0181 · Infrastructure Rehabilitation

- Card key: `service:infrastructure-rehab` (service)
- File: `htdocs/assets/_base/images/cards/img-0181.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Infrastructure Rehabilitation" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides roads, water, drainage, structural audits.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0182 · Smart Buildings & IoT

- Card key: `service:smart-buildings` (service)
- File: `htdocs/assets/_base/images/cards/img-0182.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Smart Buildings & IoT" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides sensors, BMS, energy dashboards.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0183 · Construction Tech & Modular

- Card key: `service:construction-tech` (service)
- File: `htdocs/assets/_base/images/cards/img-0183.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Construction Tech & Modular" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides prefab, 3D printing, lean construction.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0184 · Green Building Certification

- Card key: `service:green-building` (service)
- File: `htdocs/assets/_base/images/cards/img-0184.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Green Building Certification" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides EDGE/LEED assessment, retrofit plans.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0185 · Heritage Built Environment

- Card key: `service:heritage-built` (service)
- File: `htdocs/assets/_base/images/cards/img-0185.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Heritage Built Environment" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides adaptive reuse, conservation engineering.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0186 · Land-Use & Property Governance

- Card key: `service:land-governance` (service)
- File: `htdocs/assets/_base/images/cards/img-0186.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Land-Use & Property Governance" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides cadastre, titling, dispute resolution.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0187 · Water & Sanitation Infrastructure

- Card key: `service:water-sanitation` (service)
- File: `htdocs/assets/_base/images/cards/img-0187.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Water & Sanitation Infrastructure" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides network design, leak detection, treatment.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0188 · Energy-Efficient Retrofits

- Card key: `service:energy-retrofits` (service)
- File: `htdocs/assets/_base/images/cards/img-0188.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Energy-Efficient Retrofits" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides insulation, HVAC, solar integration.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0189 · Transport & Mobility Planning

- Card key: `service:mobility-planning` (service)
- File: `htdocs/assets/_base/images/cards/img-0189.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Transport & Mobility Planning" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides transit-oriented design, cycling networks.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0190 · Disaster-Resilient Construction

- Card key: `service:disaster-construction` (service)
- File: `htdocs/assets/_base/images/cards/img-0190.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Disaster-Resilient Construction" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides seismic, flood, climate adaptation.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0191 · Construction Workforce Training

- Card key: `service:construction-training` (service)
- File: `htdocs/assets/_base/images/cards/img-0191.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Construction Workforce Training" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides safety, trades, site supervision.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0192 · Building Information Modelling

- Card key: `service:bim` (service)
- File: `htdocs/assets/_base/images/cards/img-0192.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Building Information Modelling" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides coordination, clash detection, asset handover.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0193 · Public Space Design

- Card key: `service:public-space` (service)
- File: `htdocs/assets/_base/images/cards/img-0193.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Public Space Design" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides parks, plazas, accessibility, lighting.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0194 · Waste & Circular Construction

- Card key: `service:circular-construction` (service)
- File: `htdocs/assets/_base/images/cards/img-0194.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Waste & Circular Construction" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides material reuse, demolition auditing.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0195 · Rural Settlements & Housing

- Card key: `service:rural-settlements` (service)
- File: `htdocs/assets/_base/images/cards/img-0195.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Rural Settlements & Housing" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides vernacular design, off-grid systems.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0196 · Facilities Management

- Card key: `service:facilities-mgmt` (service)
- File: `htdocs/assets/_base/images/cards/img-0196.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Facilities Management" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides maintenance planning, KPIs, CMMS.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0197 · Real Estate Market Analysis

- Card key: `service:real-estate` (service)
- File: `htdocs/assets/_base/images/cards/img-0197.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Real Estate Market Analysis" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides valuation, feasibility, regulatory mapping.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0198 · Construction Procurement

- Card key: `service:procurement` (service)
- File: `htdocs/assets/_base/images/cards/img-0198.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Construction Procurement" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides tendering, contract administration.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0199 · Structural Health Monitoring

- Card key: `service:structural-monitoring` (service)
- File: `htdocs/assets/_base/images/cards/img-0199.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Structural Health Monitoring" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides sensors, inspection drones, analytics.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0200 · Coastal & Flood Defence

- Card key: `service:flood-defence` (service)
- File: `htdocs/assets/_base/images/cards/img-0200.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Coastal & Flood Defence" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides breakwaters, dunes, early warning.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0201 · School & Clinic Building Programs

- Card key: `service:school-clinic` (service)
- File: `htdocs/assets/_base/images/cards/img-0201.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "School & Clinic Building Programs" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides standardised designs, fast delivery.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0202 · Construction Waste Logistics

- Card key: `service:construction-waste` (service)
- File: `htdocs/assets/_base/images/cards/img-0202.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Construction Waste Logistics" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides sorting, recycling, landfill diversion.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0203 · Urban Heat Island Mitigation

- Card key: `service:urban-heat` (service)
- File: `htdocs/assets/_base/images/cards/img-0203.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Urban Heat Island Mitigation" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides shading, materials, green corridors.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0204 · Participatory Neighbourhood Upgrading

- Card key: `service:neighbourhood-upgrading` (service)
- File: `htdocs/assets/_base/images/cards/img-0204.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Participatory Neighbourhood Upgrading" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides co-design, tenure, phased works.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0205 · Clinical Research Coordination

- Card key: `service:clinical-research` (service)
- File: `htdocs/assets/_base/images/cards/img-0205.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Clinical Research Coordination" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides protocol design, ethics, site monitoring.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0206 · Public Health Surveillance

- Card key: `service:public-health` (service)
- File: `htdocs/assets/_base/images/cards/img-0206.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Public Health Surveillance" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides epidemiology, dashboards, outbreak response.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0207 · Water & Soil Quality Labs

- Card key: `service:water-soil-labs` (service)
- File: `htdocs/assets/_base/images/cards/img-0207.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Water & Soil Quality Labs" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides sampling, accredited analysis, remediation.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0208 · Agricultural Science & Extension

- Card key: `service:agri-science` (service)
- File: `htdocs/assets/_base/images/cards/img-0208.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Agricultural Science & Extension" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides soil health, seed systems, IPM.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0209 · Marine & Coastal Science

- Card key: `service:marine-science` (service)
- File: `htdocs/assets/_base/images/cards/img-0209.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Marine & Coastal Science" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides biodiversity surveys, blue economy.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0210 · Climate Modelling & Adaptation

- Card key: `service:climate-modelling` (service)
- File: `htdocs/assets/_base/images/cards/img-0210.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Climate Modelling & Adaptation" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides downscaled scenarios, vulnerability maps.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0211 · Materials Science & Testing

- Card key: `service:materials-science` (service)
- File: `htdocs/assets/_base/images/cards/img-0211.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Materials Science & Testing" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides metallurgy, polymers, failure analysis.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0212 · Bioinformatics & Genomics

- Card key: `service:bioinformatics` (service)
- File: `htdocs/assets/_base/images/cards/img-0212.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Bioinformatics & Genomics" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides sequencing pipelines, variant analysis.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0213 · Neuroscience & Cognition Labs

- Card key: `service:neuroscience` (service)
- File: `htdocs/assets/_base/images/cards/img-0213.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Neuroscience & Cognition Labs" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides experimental design, neuroimaging analysis.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0214 · Science Communication

- Card key: `service:science-comm` (service)
- File: `htdocs/assets/_base/images/cards/img-0214.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Science Communication" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides explainers, media training, public engagement.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0215 · Research Data Management

- Card key: `service:research-data` (service)
- File: `htdocs/assets/_base/images/cards/img-0215.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Research Data Management" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides FAIR data, repositories, DMPs.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0216 · Metrology & Standards

- Card key: `service:metrology` (service)
- File: `htdocs/assets/_base/images/cards/img-0216.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Metrology & Standards" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides calibration, conformity assessment.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0217 · Chemical Safety & Toxicology

- Card key: `service:chemical-safety` (service)
- File: `htdocs/assets/_base/images/cards/img-0217.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Chemical Safety & Toxicology" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides risk assessment, SDS authoring.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0218 · Astronomy & Space Science Outreach

- Card key: `service:astronomy` (service)
- File: `htdocs/assets/_base/images/cards/img-0218.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Astronomy & Space Science Outreach" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides observing programs, citizen science.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0219 · Biodiversity & Conservation Science

- Card key: `service:biodiversity` (service)
- File: `htdocs/assets/_base/images/cards/img-0219.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Biodiversity & Conservation Science" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides species monitoring, habitat restoration.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0220 · Renewable Energy Science

- Card key: `service:renewable-science` (service)
- File: `htdocs/assets/_base/images/cards/img-0220.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Renewable Energy Science" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides PV testing, storage chemistry, grid studies.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0221 · Food Safety & Nutrition Science

- Card key: `service:food-safety` (service)
- File: `htdocs/assets/_base/images/cards/img-0221.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Food Safety & Nutrition Science" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides HACCP, labelling, cohort analysis.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0222 · Forensic Science Support

- Card key: `service:forensics` (service)
- File: `htdocs/assets/_base/images/cards/img-0222.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Forensic Science Support" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides DNA, ballistics, digital forensics.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0223 · Ocean & Atmospheric Monitoring

- Card key: `service:ocean-monitoring` (service)
- File: `htdocs/assets/_base/images/cards/img-0223.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Ocean & Atmospheric Monitoring" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides buoys, remote sensing, forecasting.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0224 · Mathematical Modelling & Simulation

- Card key: `service:math-modelling` (service)
- File: `htdocs/assets/_base/images/cards/img-0224.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Mathematical Modelling & Simulation" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides optimisation, stochastic models, HPC.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0225 · Social Science Research Methods

- Card key: `service:social-methods` (service)
- File: `htdocs/assets/_base/images/cards/img-0225.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Social Science Research Methods" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides surveys, qualitative coding, ethics.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0226 · Science Policy & Foresight

- Card key: `service:science-policy` (service)
- File: `htdocs/assets/_base/images/cards/img-0226.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Science Policy & Foresight" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides horizon scanning, evidence synthesis.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0227 · Laboratory Accreditation Support

- Card key: `service:lab-accreditation` (service)
- File: `htdocs/assets/_base/images/cards/img-0227.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Laboratory Accreditation Support" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides ISO 17025, audits, method validation.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0228 · STEM Education & Teacher Training

- Card key: `service:stem-education` (service)
- File: `htdocs/assets/_base/images/cards/img-0228.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "STEM Education & Teacher Training" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides curriculum, kits, assessment.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0229 · Clinical Trials Data Management

- Card key: `service:trial-data` (service)
- File: `htdocs/assets/_base/images/cards/img-0229.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Clinical Trials Data Management" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides EDC, query resolution, reporting.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0230 · Environmental Impact Assessment

- Card key: `service:eia` (service)
- File: `htdocs/assets/_base/images/cards/img-0230.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Environmental Impact Assessment" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides scoping, baseline, mitigation plans.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0231 · Regulatory Impact Assessment

- Card key: `service:regulatory-impact` (service)
- File: `htdocs/assets/_base/images/cards/img-0231.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Regulatory Impact Assessment" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides cost–benefit, stakeholder consultation.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0232 · Legal Drafting & Legislative Review

- Card key: `service:legal-drafting` (service)
- File: `htdocs/assets/_base/images/cards/img-0232.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Legal Drafting & Legislative Review" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides statutes, decrees, plain-language versions.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0233 · Anti-Corruption & Integrity

- Card key: `service:anti-corruption` (service)
- File: `htdocs/assets/_base/images/cards/img-0233.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Anti-Corruption & Integrity" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides risk mapping, whistleblowing channels.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0234 · Public Procurement Reform

- Card key: `service:procurement-reform` (service)
- File: `htdocs/assets/_base/images/cards/img-0234.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Public Procurement Reform" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides transparency, e-tendering, audit.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0235 · Digital Governance & e-Services

- Card key: `service:digital-governance` (service)
- File: `htdocs/assets/_base/images/cards/img-0235.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Digital Governance & e-Services" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides portals, identity, service design.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0236 · Data Protection & Privacy

- Card key: `service:data-protection` (service)
- File: `htdocs/assets/_base/images/cards/img-0236.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Data Protection & Privacy" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides GDPR-style compliance, DPIAs.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0237 · Municipal Capacity Building

- Card key: `service:municipal-capacity` (service)
- File: `htdocs/assets/_base/images/cards/img-0237.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Municipal Capacity Building" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides budgeting, HR, service delivery.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0238 · Rule of Law & Access to Justice

- Card key: `service:rule-of-law` (service)
- File: `htdocs/assets/_base/images/cards/img-0238.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Rule of Law & Access to Justice" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides legal aid, court modernisation.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0239 · Tax Administration Modernisation

- Card key: `service:tax-admin` (service)
- File: `htdocs/assets/_base/images/cards/img-0239.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Tax Administration Modernisation" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides filing, risk scoring, taxpayer services.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0240 · Social Protection Delivery

- Card key: `service:social-protection` (service)
- File: `htdocs/assets/_base/images/cards/img-0240.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Social Protection Delivery" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides targeting, payments, grievance redress.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0241 · Border & Migration Governance

- Card key: `service:border-migration` (service)
- File: `htdocs/assets/_base/images/cards/img-0241.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Border & Migration Governance" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides documentation, screening, rights.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0242 · Climate Governance & NDCs

- Card key: `service:climate-governance` (service)
- File: `htdocs/assets/_base/images/cards/img-0242.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Climate Governance & NDCs" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides MRV, policy alignment, reporting.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0243 · Public Financial Management

- Card key: `service:pfm` (service)
- File: `htdocs/assets/_base/images/cards/img-0243.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Public Financial Management" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides MTEF, cash management, internal audit.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0244 · Elections & Civic Participation

- Card key: `service:elections` (service)
- File: `htdocs/assets/_base/images/cards/img-0244.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Elections & Civic Participation" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides roll management, observation, civic tech.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0245 · Platform & AI Governance

- Card key: `service:platform-ai-governance` (service)
- File: `htdocs/assets/_base/images/cards/img-0245.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Platform & AI Governance" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides transparency, audits, redress mechanisms.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0246 · Labour Market Governance

- Card key: `service:labour-governance` (service)
- File: `htdocs/assets/_base/images/cards/img-0246.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Labour Market Governance" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides inspection, tripartite dialogue, ALMPs.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0247 · Land Governance & Cadastre

- Card key: `service:land-cadastre` (service)
- File: `htdocs/assets/_base/images/cards/img-0247.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Land Governance & Cadastre" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides registration, dispute resolution, GIS.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0248 · Security Sector Governance

- Card key: `service:security-governance` (service)
- File: `htdocs/assets/_base/images/cards/img-0248.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Security Sector Governance" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides oversight, complaints, human rights.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0249 · Health Governance

- Card key: `service:health-governance` (service)
- File: `htdocs/assets/_base/images/cards/img-0249.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Health Governance" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides insurance design, accreditation, quality.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0250 · Education Governance

- Card key: `service:education-governance` (service)
- File: `htdocs/assets/_base/images/cards/img-0250.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Education Governance" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides school mapping, teacher deployment, QA.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0251 · Water & Energy Regulation

- Card key: `service:utility-regulation` (service)
- File: `htdocs/assets/_base/images/cards/img-0251.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Water & Energy Regulation" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides tariffs, licensing, consumer protection.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0252 · Statistics & Official Data

- Card key: `service:official-stats` (service)
- File: `htdocs/assets/_base/images/cards/img-0252.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Statistics & Official Data" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides survey design, dissemination, quality.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0253 · Crisis & Emergency Governance

- Card key: `service:crisis-governance` (service)
- File: `htdocs/assets/_base/images/cards/img-0253.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Crisis & Emergency Governance" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides plans, drills, inter-agency coordination.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0254 · State-Owned Enterprise Oversight

- Card key: `service:soe-oversight` (service)
- File: `htdocs/assets/_base/images/cards/img-0254.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "State-Owned Enterprise Oversight" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides performance contracts, boards.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0255 · Decentralisation & Local Finance

- Card key: `service:decentralisation` (service)
- File: `htdocs/assets/_base/images/cards/img-0255.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Decentralisation & Local Finance" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides own-source revenue, transfers, capacity.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0256 · Treaty & International Cooperation

- Card key: `service:treaty-cooperation` (service)
- File: `htdocs/assets/_base/images/cards/img-0256.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Treaty & International Cooperation" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides negotiation support, compliance reporting.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0257 · Software Engineering Teams

- Card key: `service:software-eng` (service)
- File: `htdocs/assets/_base/images/cards/img-0257.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Software Engineering Teams" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides full-stack, APIs, QA, DevOps.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0258 · Cybersecurity Operations

- Card key: `service:cybersecurity` (service)
- File: `htdocs/assets/_base/images/cards/img-0258.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Cybersecurity Operations" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides SOC, pentesting, incident response.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0259 · Cloud & Infrastructure

- Card key: `service:cloud-infra` (service)
- File: `htdocs/assets/_base/images/cards/img-0259.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Cloud & Infrastructure" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides migration, IaC, cost optimisation.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0260 · Data Engineering & Analytics

- Card key: `service:data-engineering` (service)
- File: `htdocs/assets/_base/images/cards/img-0260.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Data Engineering & Analytics" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides pipelines, warehouses, BI.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0261 · AI & Machine Learning

- Card key: `service:ai-ml` (service)
- File: `htdocs/assets/_base/images/cards/img-0261.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "AI & Machine Learning" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides model development, MLOps, evaluation.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0262 · Network Engineering

- Card key: `service:networking` (service)
- File: `htdocs/assets/_base/images/cards/img-0262.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Network Engineering" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides design, rollout, monitoring.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0263 · Digital Identity & Authentication

- Card key: `service:digital-identity` (service)
- File: `htdocs/assets/_base/images/cards/img-0263.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Digital Identity & Authentication" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides SSO, eKYC, credential wallets.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0264 · Platform Engineering

- Card key: `service:platform-eng` (service)
- File: `htdocs/assets/_base/images/cards/img-0264.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Platform Engineering" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides internal developer platforms, SRE.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0265 · Geospatial & Remote Sensing

- Card key: `service:geospatial` (service)
- File: `htdocs/assets/_base/images/cards/img-0265.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Geospatial & Remote Sensing" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides GIS, satellite analytics, mapping.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0266 · Quantum & Advanced Computing

- Card key: `service:quantum` (service)
- File: `htdocs/assets/_base/images/cards/img-0266.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Quantum & Advanced Computing" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides simulation, algorithm design, education.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0267 · Blockchain & Distributed Systems

- Card key: `service:blockchain` (service)
- File: `htdocs/assets/_base/images/cards/img-0267.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Blockchain & Distributed Systems" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides ledgers, smart contracts, audit.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0268 · Robotics Software

- Card key: `service:robotics` (service)
- File: `htdocs/assets/_base/images/cards/img-0268.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Robotics Software" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides perception, control, simulation.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0269 · IT Governance & Compliance

- Card key: `service:it-governance` (service)
- File: `htdocs/assets/_base/images/cards/img-0269.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "IT Governance & Compliance" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides ISO 27001, audits, policies.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0270 · Construction Technology Deployment

- Card key: `service:construction-tech-deploy` (service)
- File: `htdocs/assets/_base/images/cards/img-0270.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Construction Technology Deployment" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides site sensors, digital twins, automation.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0271 · Renewable Energy Systems

- Card key: `service:renewable-systems` (service)
- File: `htdocs/assets/_base/images/cards/img-0271.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Renewable Energy Systems" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides solar, wind, storage installation.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0272 · Water Treatment Technology

- Card key: `service:water-treatment` (service)
- File: `htdocs/assets/_base/images/cards/img-0272.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Water Treatment Technology" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides desalination, filtration, reuse.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0273 · Biotech & Lab Automation

- Card key: `service:biotech` (service)
- File: `htdocs/assets/_base/images/cards/img-0273.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Biotech & Lab Automation" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides bioreactors, LIMS, quality systems.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0274 · Advanced Manufacturing

- Card key: `service:manufacturing` (service)
- File: `htdocs/assets/_base/images/cards/img-0274.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Advanced Manufacturing" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides CNC, additive, lean production.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0275 · Agricultural Technology

- Card key: `service:agri-tech` (service)
- File: `htdocs/assets/_base/images/cards/img-0275.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Agricultural Technology" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides precision irrigation, drones, sensors.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0276 · Energy Efficiency Audits

- Card key: `service:energy-audits` (service)
- File: `htdocs/assets/_base/images/cards/img-0276.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Energy Efficiency Audits" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides industrial audits, retrofits, monitoring.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0277 · Waste-to-Resource Technology

- Card key: `service:waste-to-resource` (service)
- File: `htdocs/assets/_base/images/cards/img-0277.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Waste-to-Resource Technology" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides sorting, composting, anaerobic digestion.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0278 · Medical Device & Diagnostics Tech

- Card key: `service:medical-devices` (service)
- File: `htdocs/assets/_base/images/cards/img-0278.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Medical Device & Diagnostics Tech" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides installation, maintenance, training.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0279 · Mining & Materials Processing Tech

- Card key: `service:mining-tech` (service)
- File: `htdocs/assets/_base/images/cards/img-0279.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Mining & Materials Processing Tech" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides extraction, safety, environmental controls.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0280 · Transportation Technology

- Card key: `service:transport-tech` (service)
- File: `htdocs/assets/_base/images/cards/img-0280.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Transportation Technology" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides EV charging, fleet telematics, ticketing.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0281 · Cold Chain & Logistics Tech

- Card key: `service:cold-chain` (service)
- File: `htdocs/assets/_base/images/cards/img-0281.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Cold Chain & Logistics Tech" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides refrigeration, tracking, last-mile.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0282 · Disaster Response Technology

- Card key: `service:disaster-tech` (service)
- File: `htdocs/assets/_base/images/cards/img-0282.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Disaster Response Technology" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: The service provides early warning, drones, portable comms.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0431 · Web Platform Delivery

- Card key: `service:web-platform-delivery` (service)
- File: `htdocs/assets/_base/images/cards/img-0431.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Web Platform Delivery" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: Design, build and release web platforms in accepted, reversible steps.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0432 · Mobile Application Delivery

- Card key: `service:mobile-app-delivery` (service)
- File: `htdocs/assets/_base/images/cards/img-0432.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Mobile Application Delivery" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: Build and ship mobile apps through signed, reviewed builds.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0433 · Educational Technology Product Design

- Card key: `service:edtech-product-design` (service)
- File: `htdocs/assets/_base/images/cards/img-0433.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Educational Technology Product Design" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: Specify and prototype learning products before anyone claims they teach.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0434 · Assessment and Certification Design

- Card key: `service:assessment-certification-design` (service)
- File: `htdocs/assets/_base/images/cards/img-0434.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Assessment and Certification Design" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: Design item banks, rubrics and validity reports for assessments.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0435 · Digital Presence and Search Visibility

- Card key: `service:digital-presence-search` (service)
- File: `htdocs/assets/_base/images/cards/img-0435.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Digital Presence and Search Visibility" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: Audit sites and fix structured data, speed and crawlability, with no ranking promise.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0436 · E-commerce Technology Integration

- Card key: `service:ecommerce-integration` (service)
- File: `htdocs/assets/_base/images/cards/img-0436.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "E-commerce Technology Integration" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: Connect shops to payment gateways: integration only, W5D never holds funds.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0437 · Visual Identity and Design Systems

- Card key: `service:visual-identity-design-systems` (service)
- File: `htdocs/assets/_base/images/cards/img-0437.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Visual Identity and Design Systems" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: Build design systems that keep a brand consistent across pages and languages.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0438 · Game-Based and Interactive Learning

- Card key: `service:game-based-learning` (service)
- File: `htdocs/assets/_base/images/cards/img-0438.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Game-Based and Interactive Learning" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: Prototype learning games and test them with real players before claiming an effect.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0439 · Customer Support Operations Design

- Card key: `service:support-operations-design` (service)
- File: `htdocs/assets/_base/images/cards/img-0439.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Customer Support Operations Design" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: Write support playbooks and service levels; W5D does not staff contact centres.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0440 · Learning Content and Educational Publishing

- Card key: `service:learning-content-publishing` (service)
- File: `htdocs/assets/_base/images/cards/img-0440.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Learning Content and Educational Publishing" (services page): the main deliverable of the service as a simple object on a tidy desk, one expert silhouette (no face). Context: Turn knowledge into structured learning units and web books, rights cleared.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: quick-paths

### IMG-0283 · Invest

- Card key: `path:invest` (path)
- File: `htdocs/assets/_base/images/cards/img-0283.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Invest" (quick-paths page): a signpost-like scene showing where this path leads, a single lit trail. Context: Take a part today and follow how it is used. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0284 · Learn

- Card key: `path:learn` (path)
- File: `htdocs/assets/_base/images/cards/img-0284.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Learn" (quick-paths page): a signpost-like scene showing where this path leads, a single lit trail. Context: Check eligibility and start the supervised path. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0285 · Manage

- Card key: `path:manage` (path)
- File: `htdocs/assets/_base/images/cards/img-0285.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Manage" (quick-paths page): a signpost-like scene showing where this path leads, a single lit trail. Context: Lead a team of experts as a manager. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0286 · Client

- Card key: `path:client` (path)
- File: `htdocs/assets/_base/images/cards/img-0286.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Client" (quick-paths page): a signpost-like scene showing where this path leads, a single lit trail. Context: Commission work from W5D. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0287 · Status

- Card key: `path:status` (path)
- File: `htdocs/assets/_base/images/cards/img-0287.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Status" (quick-paths page): a signpost-like scene showing where this path leads, a single lit trail. Context: Read the dated public status. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0288 · Help

- Card key: `path:help` (path)
- File: `htdocs/assets/_base/images/cards/img-0288.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Help" (quick-paths page): a signpost-like scene showing where this path leads, a single lit trail. Context: Answers to common questions. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0289 · Account

- Card key: `path:account` (path)
- File: `htdocs/assets/_base/images/cards/img-0289.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Account" (quick-paths page): a signpost-like scene showing where this path leads, a single lit trail. Context: Open your account or dashboard. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: affiliate

### IMG-0290 · Apply

- Card key: `steps:aff-how:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0290.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Apply" (affiliate page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Sign in, open the affiliate panel and apply. A person reviews each application unless the owner has opened automatic approval.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0291 · Share your link

- Card key: `steps:aff-how:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0291.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Share your link" (affiliate page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Copy the link or your code. Clicks are counted without storing anything about the visitor beyond a scrambled, short-lived marker.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0292 · Wait for the hold

- Card key: `steps:aff-how:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0292.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Wait for the hold" (affiliate page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A commission stays pending for days so that a reversed or failed payment never leaves a debt behind.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0293 · Request a payout

- Card key: `steps:aff-how:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0293.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Request a payout" (affiliate page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: From you can request a payout. The owner settles it by hand and records the reference.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: app-register

### IMG-0294 · Verification

- Card key: `steps:reg-next:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0294.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Verification" (app-register page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A person checks identity and diploma. You are told by e-mail and in your notifications.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0295 · Practice

- Card key: `steps:reg-next:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0295.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Practice" (app-register page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Free QCM practice rounds are open from your account straight away.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0296 · Certification

- Card key: `steps:reg-next:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0296.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Certification" (app-register page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A graded round can issue a certificate when you meet the requirements set for your level.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: certification

### IMG-0297 · Practice

- Card key: `steps:cert-purposes:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0297.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Practice" (certification page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Free. A random service at your level, the right answers and explanations shown at the end. No certificate.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0298 · Certification

- Card key: `steps:cert-purposes:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0298.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Certification" (certification page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A graded round that can issue a certificate. It may require a minimum level, a practice score, a task or a number of affiliates.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0299 · Upgrade

- Card key: `steps:cert-purposes:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0299.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Upgrade" (certification page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A graded round at the next level for an existing certificate holder. A fee for a new attempt may apply, set by the owner.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0300 · L1 Foundations

- Card key: `steps:cert-levels:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0300.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "L1 Foundations" (certification page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Vocabulary, evidence rules and the boundary of the service.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0301 · L2 Practice

- Card key: `steps:cert-levels:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0301.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "L2 Practice" (certification page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Applied judgement on realistic cases.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0302 · L3 Review

- Card key: `steps:cert-levels:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0302.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "L3 Review" (certification page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Checking other people’s work against a rubric.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0303 · L4 Lead

- Card key: `steps:cert-levels:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0303.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "L4 Lead" (certification page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Method, risk and sign-off for a team.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: checkout-done

### IMG-0304 · Keep the reference

- Card key: `steps:done-next:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0304.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Keep the reference" (checkout-done page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: The reference and the schedule are your proof. Your account shows them under Orders at any time.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0305 · Pay, if payment is open

- Card key: `steps:done-next:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0305.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Pay, if payment is open" (checkout-done page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: With D17 you send the transfer yourself and enter its reference. A person checks it by hand; until then the status stays awaiting.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0306 · Follow the progress

- Card key: `steps:done-next:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0306.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Follow the progress" (checkout-done page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Status changes are e-mailed and listed in your notifications. The public status page shows the programme as it really is.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: join-thanks

### IMG-0311 · Received

- Card key: `steps:thx-next:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0311.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Received" (join-thanks page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Your file is recorded with a date. You get an e-mail and a notification in your account.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0312 · Checked by a person

- Card key: `steps:thx-next:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0312.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Checked by a person" (join-thanks page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Identity and diploma are checked by hand. Nothing is automatic and nothing is guaranteed.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0313 · Practise while you wait

- Card key: `steps:thx-next:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0313.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Practise while you wait" (join-thanks page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Open the QCM panel for free practice rounds on the services. A certificate comes only from a passed graded round.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: subscription-manage

### IMG-0314 · Find it

- Card key: `steps:mng-how:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0314.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Find it" (subscription-manage page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Enter the reference (ORD-…) and the management key that was shown once when you created it.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0315 · Choose an action

- Card key: `steps:mng-how:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0315.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Choose an action" (subscription-manage page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Pause, resume or cancel. Cancelling stops future charges and cannot be undone; you can start a new subscription instead.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0316 · Lost the key?

- Card key: `steps:mng-how:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0316.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Lost the key?" (subscription-manage page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: The key is stored only in scrambled form, so nobody can read it back. Sign in and open Orders, or write to the contributors desk with your reference.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: trust-accessibility

### IMG-0317 · Automated checks on every release

- Card key: `steps:ac-howtest:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0317.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Automated checks on every release" (trust-accessibility page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A crawler script visits every page in all three languages and looks for pages without a language, empty links, images without a text alternative, forms without labels and pages with more than one main heading. The team r. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0318 · Keyboard walk-through

- Card key: `steps:ac-howtest:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0318.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Keyboard walk-through" (trust-accessibility page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Before each major change to the template, someone goes through the main journeys with the keyboard only: menu, language switch, forms, cookie notice, checkout.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0319 · Screen-reader and zoom spot checks

- Card key: `steps:ac-howtest:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0319.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Screen-reader and zoom spot checks" (trust-accessibility page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: We read key pages with a screen reader in each language and at 200% zoom. These are spot checks by the team, not a replacement for an audit by disabled users.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0320 · Reports from readers

- Card key: `steps:ac-howtest:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0320.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Reports from readers" (trust-accessibility page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A report is the most reliable test. It is logged, answered within working days and, if the barrier is real, fixed and noted on the [corrections page](/trust/corrections/).. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0321 · Review of this statement

- Card key: `steps:ac-howtest:4` (steps)
- File: `htdocs/assets/_base/images/cards/img-0321.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Review of this statement" (trust-accessibility page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: The statement is re-read whenever the template changes in a way that affects navigation, colour or forms, and at least every months.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: trust-ads-policy

### IMG-0322 · The content bar is met

- Card key: `steps:ad-steps:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0322.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "The content bar is met" (trust-ads-policy page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: The measured report shows enough substantive pages in each category, and this policy page exists and is published.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0323 · Cookie consent is in place

- Card key: `steps:ad-steps:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0323.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Cookie consent is in place" (trust-ads-policy page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Advertising scripts set third-party cookies. They load only after you choose to allow them in the [cookie notice](/trust/cookies/), and never before.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0324 · The owner applies and records it

- Card key: `steps:ad-steps:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0324.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "The owner applies and records it" (trust-ads-policy page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: The status moves from “not applied” to “pending”. The result, approval or refusal, is recorded as it happens, with the date.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0325 · Placement is added, and only where allowed

- Card key: `steps:ad-steps:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0325.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Placement is added, and only where allowed" (trust-ads-policy page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Only after approval does any slot exist, and only on the reading pages in the table above, each labelled as an advertisement.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0326 · Revenue is accrued, not spent

- Card key: `steps:ad-steps:4` (steps)
- File: `htdocs/assets/_base/images/cards/img-0326.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Revenue is accrued, not spent" (trust-ads-policy page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: See the next section. Withdrawal is blocked until the business can legally receive money.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: trust-cookies

### IMG-0327 · Open the settings

- Card key: `steps:ck-choice:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0327.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Open the settings" (trust-cookies page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Use “Cookie settings” in the footer of any page, or the link at the top of this page. The notice opens with your current choice shown.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0328 · Choose by category

- Card key: `steps:ck-choice:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0328.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Choose by category" (trust-cookies page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Strictly necessary cookies are always on. Measurement and advertising can be switched on or off on their own.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0329 · Save

- Card key: `steps:ck-choice:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0329.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Save" (trust-cookies page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Your choice and its date are stored on your device and respected immediately. You will be asked again after months.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0330 · Or clear everything

- Card key: `steps:ck-choice:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0330.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Or clear everything" (trust-cookies page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Your browser can delete all cookies and site data at any time. Doing so signs you out and asks the cookie question again.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: trust-corrections

### IMG-0331 · You report

- Card key: `steps:co-how:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0331.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "You report" (trust-corrections page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Use the form on this page, name the page or the figure and give your source if you have one. You receive a reference so that you can follow up. A report with a source is dealt with faster, but a report without one is sti. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0332 · We check

- Card key: `steps:co-how:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0332.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "We check" (trust-corrections page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A person other than the author of the original text reads the report, goes to the source and decides whether it is right, partly right or mistaken. You are told the answer and the reason within days.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0333 · We publish

- Card key: `steps:co-how:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0333.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "We publish" (trust-corrections page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: When we were wrong, the page is changed and the change is dated. A correction that matters, such as a figure that people may have used to decide, is noted on the page itself rather than replaced silently.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: trust-data-rights

### IMG-0334 · 1. You write

- Card key: `steps:dr-how:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0334.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "1. You write" (trust-data-rights page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Send a message to from the address on your account. Say which right you want to use. No form is required.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0335 · 2. We confirm

- Card key: `steps:dr-how:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0335.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "2. We confirm" (trust-data-rights page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A person acknowledges your request within working days and, if needed, asks one question to confirm who you are.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0336 · 3. We act

- Card key: `steps:dr-how:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0336.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "3. We act" (trust-data-rights page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: We complete the request within days. If it is complex, we tell you why and how much longer we need, before the deadline.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0337 · 4. We tell you

- Card key: `steps:dr-how:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0337.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "4. We tell you" (trust-data-rights page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: You receive a written answer that says what we did, or, if we refuse, which rule stops us and how to complain.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: trust-editorial

### IMG-0338 · Draft from sources

- Card key: `steps:ed-flow:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0338.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Draft from sources" (trust-editorial page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A draft is written from the settings, the platform’s records or a named source. Figures are tokens, never typed.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0339 · Automatic checks

- Card key: `steps:ed-flow:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0339.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Automatic checks" (trust-editorial page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A linter blocks a hard-coded price, a missing translation, a broken token or a second primary button in a section.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0340 · Review by a person

- Card key: `steps:ed-flow:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0340.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Review by a person" (trust-editorial page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: The owner reads the page. Legal pages also go to the Tunisian lawyer and accountant, and the review date is shown.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0341 · Publication and history

- Card key: `steps:ed-flow:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0341.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Publication and history" (trust-editorial page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: The change is committed to version control with a message that says what changed. The history is the record.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0342 · Correction when wrong

- Card key: `steps:ed-flow:4` (steps)
- File: `htdocs/assets/_base/images/cards/img-0342.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Correction when wrong" (trust-editorial page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A report through the [corrections desk](/trust/corrections/) gets an answer within days. If we were wrong, the fix is published and dated.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: trust-refunds

### IMG-0343 · 1. Write to us

- Card key: `steps:rf-how:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0343.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "1. Write to us" (trust-refunds page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Use the [contact form](/contact/) with your order reference, or reply to the confirmation e-mail.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0344 · 2. We acknowledge

- Card key: `steps:rf-how:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0344.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "2. We acknowledge" (trust-refunds page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A person answers within working days and may ask one question to match the request to the payment.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0345 · 3. We decide in writing

- Card key: `steps:rf-how:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0345.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "3. We decide in writing" (trust-refunds page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: You receive the decision and the reason. If we refuse, we cite the rule and tell you how to appeal.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0346 · 4. Money goes back

- Card key: `steps:rf-how:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0346.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "4. Money goes back" (trust-refunds page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: By the same channel, within days of the decision. Bank and wallet fees charged by the provider are refunded when the fault is ours.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: trust-sampling

### IMG-0347 · Draw

- Card key: `steps:sp-steps:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0347.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Draw" (trust-sampling page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: At the end of each reporting week, the accepted reports are listed and % of them are drawn at random. The draw does not look at who wrote a report, how long they have been in the programme or how their earlier reports fa. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0348 · Re-check

- Card key: `steps:sp-steps:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0348.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Re-check" (trust-sampling page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A reviewer who did not write and did not accept the report goes back to the source evidence cited in it, and checks that each claim is supported by what the source actually says. The reviewer works from the evidence, not. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0349 · Decide

- Card key: `steps:sp-steps:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0349.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Decide" (trust-sampling page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: The result is one of three: confirmed, confirmed with a note, or failed. A failure needs a written reason that points to the specific claim and the specific source, so that the person concerned can answer it.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0350 · Record

- Card key: `steps:sp-steps:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0350.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Record" (trust-sampling page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Every result is counted in the quality figures, including the confirmations. A figure that only counted failures would look worse than it is, and a figure that hid them would look better than it is. Both would be mislead. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: trust-security

### IMG-0351 · Acknowledge

- Card key: `steps:sc-handle:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0351.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Acknowledge" (trust-security page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: You receive an acknowledgement within hours on working days. If you do not, write again: a lost message is more likely than a refusal to answer.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0352 · Confirm

- Card key: `steps:sc-handle:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0352.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Confirm" (trust-security page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: We try to reproduce the problem and tell you whether we consider it confirmed, and how serious we think it is.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0353 · Fix

- Card key: `steps:sc-handle:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0353.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Fix" (trust-security page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: The fix is made and tested. Serious problems come before everything else on the list; minor ones are scheduled with the next release.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0354 · Tell the people affected

- Card key: `steps:sc-handle:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0354.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Tell the people affected" (trust-security page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: If personal data was exposed, the people concerned are told clearly and without delay, together with what they should do. The [privacy notice](/trust/privacy/) describes how.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: trust

### IMG-0355 · Declared limits

- Card key: `cards:tr-claims:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0355.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Declared limits" (trust page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Six limits stated before you contribute, apply or share: no job promised, a design ceiling and not a headcount, no return, a public price curve, the payment state and the programme dates.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0356 · Editorial policy

- Card key: `cards:tr-claims:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0356.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Editorial policy" (trust page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Where facts come from, how figures are dated, what is generated and what is written by hand, and why sponsors and advertisers cannot change a verdict.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0357 · Corrections

- Card key: `cards:tr-claims:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0357.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Corrections" (trust page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A form and a promise: name the page and the sentence, give your source, and receive a written answer within the stated number of days.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0360 · Privacy policy

- Card key: `cards:tr-data:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0360.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Privacy policy" (trust page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: What personal data is collected, why, for how long it is kept and who receives it, in plain words and with the retention periods as numbers.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0361 · Cookie policy

- Card key: `cards:tr-data:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0361.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Cookie policy" (trust page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Every cookie and every item of local storage the site sets, one by one, with its purpose and lifetime, and how to change your choice.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0362 · Your data rights

- Card key: `cards:tr-data:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0362.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Your data rights" (trust page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: How to ask for access, correction, deletion, portability or to object, what we need from you and when you will have an answer.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0363 · Terms of service

- Card key: `cards:tr-data:3` (cards)
- File: `htdocs/assets/_base/images/cards/img-0363.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Terms of service" (trust page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: The contract between you and W5D in plain language: what you buy, what we owe you, what you owe us, and what happens when something goes wrong.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0364 · Refunds and cancellations

- Card key: `cards:tr-data:4` (cards)
- File: `htdocs/assets/_base/images/cards/img-0364.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Refunds and cancellations" (trust page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: One rule per kind of payment, the right to change your mind, the escrow protection of pre-paid credits and the time a refund takes.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0365 · Imprint

- Card key: `cards:tr-org:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0365.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Imprint" (trust page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Who publishes the site, how to reach them, and an honest list of what is not yet registered instead of placeholder numbers.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0366 · Security

- Card key: `cards:tr-org:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0366.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Security" (trust page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: The controls that protect your account and your data, what we do not claim, and how to report a vulnerability without fear.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0367 · Accessibility

- Card key: `cards:tr-org:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0367.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Accessibility" (trust page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Our WCAG 2.2 AA target, what is in place, the known limits and how to report a barrier.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0368 · Advertising policy

- Card key: `cards:tr-org:3` (cards)
- File: `htdocs/assets/_base/images/cards/img-0368.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Advertising policy" (trust page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: No advertising today, where it may never appear, and why it is not part of the funding plan.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: businesses-group-founder

### IMG-0369 · Resolve problems

- Card key: `steps:bgf-path:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0369.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Resolve problems" (businesses-group-founder page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Offer help on small businesses’ software problems in Tunisia; record each closed problem with the owner’s confirmation.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0370 · Share solutions

- Card key: `steps:bgf-path:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0370.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Share solutions" (businesses-group-founder page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Publish checklists and templates from W5D’s own delivery work in the commons library, only what can be reused.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0371 · Exchange services and tools

- Card key: `steps:bgf-path:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0371.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Exchange services and tools" (businesses-group-founder page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Hand over documented scripts and tools; give services only when their status permits it.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0372 · Be reviewed like everyone

- Card key: `steps:bgf-path:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0372.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be reviewed like everyone" (businesses-group-founder page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Tier-up decisions come from a reviewer of another business; W5D’s own reviewers are excluded by a conflict-of-interest block.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: businesses-group-partner

### IMG-0373 · Direct reciprocal

- Card key: `cards:bgp-models:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0373.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Direct reciprocal" (businesses-group-partner page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Two businesses exchange services or tools with each other.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0374 · Multilateral

- Card key: `cards:bgp-models:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0374.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Multilateral" (businesses-group-partner page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Three or more businesses close a loop of contributions.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0375 · Hybrid

- Card key: `cards:bgp-models:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0375.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Hybrid" (businesses-group-partner page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Part non-cash exchange, part money.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0376 · Conventional

- Card key: `cards:bgp-models:3` (cards)
- File: `htdocs/assets/_base/images/cards/img-0376.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Conventional" (businesses-group-partner page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: An ordinary commercial transaction, recorded on the platform.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0377 · Check the status

- Card key: `steps:bgp-how:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0377.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Check the status" (businesses-group-partner page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Only an offerable service can be proposed. Planned services cannot.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0378 · One door per job

- Card key: `steps:bgp-how:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0378.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "One door per job" (businesses-group-partner page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Use either the Businesses.group exchange proposal or the W5D engagement flow, never both for the same job.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0379 · Regulated activity: ask a member

- Card key: `steps:bgp-how:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0379.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Regulated activity: ask a member" (businesses-group-partner page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: For work W5D does not deliver, ask a licensed member in that category. W5D only refers or coordinates.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: businesses-group-pyramid

### IMG-0380 · Member

- Card key: `cards:bgy-tiers:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0380.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Member" (businesses-group-pyramid page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Takes part, declares capabilities and needs, completes first exchanges. “I can do this, and I need that.”. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0381 · Leader

- Card key: `cards:bgy-tiers:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0381.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Leader" (businesses-group-pyramid page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Repeatedly resolves other members’ problems and helps others do the same. “I solve problems for others, reliably.”. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0382 · Partner

- Card key: `cards:bgy-tiers:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0382.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Partner" (businesses-group-pyramid page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Co-designs solutions and tools with other businesses and carries shared work across categories. “I build solutions with others.”. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0383 · Founder

- Card key: `cards:bgy-tiers:3` (cards)
- File: `htdocs/assets/_base/images/cards/img-0383.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Founder" (businesses-group-pyramid page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Shapes a category or the platform’s practice, mentors leaders and partners, keeps the commons healthy. “I keep a part of the commons alive.”. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0384 · Evidence only

- Card key: `steps:bgy-rules:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0384.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Evidence only" (businesses-group-pyramid page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Points come only from confirmed evidence, weighted by problem complexity and with diminishing returns per counterparty.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0385 · No purchase

- Card key: `steps:bgy-rules:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0385.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "No purchase" (businesses-group-pyramid page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Money, fees, ads, operator affiliation, account age and logins never give points.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0386 · Breadth gates

- Card key: `steps:bgy-rules:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0386.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Breadth gates" (businesses-group-pyramid page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Between tiers a business also needs several different counterparties, several categories and enough time.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0387 · Review and appeal

- Card key: `steps:bgy-rules:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0387.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Review and appeal" (businesses-group-pyramid page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A reviewer of the target tier or above, from another business, decides in writing; one appeal.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0388 · No leaderboard

- Card key: `steps:bgy-rules:4` (steps)
- File: `htdocs/assets/_base/images/cards/img-0388.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "No leaderboard" (businesses-group-pyramid page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: A profile shows its tier, level and evidence summary. There is no “top” list.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: businesses-group

### IMG-0389 · Founder: a goal and a seat

- Card key: `cards:bg-relations:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0389.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Founder: a goal and a seat" (businesses-group page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: The Founder level is where W5D wants to go. The founding seat of category C01 is a different, time-limited thing.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0390 · Partner: work with W5D

- Card key: `cards:bg-relations:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0390.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Partner: work with W5D" (businesses-group page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: How another business can propose an exchange to W5D, using only services whose status permits it.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0391 · Member: W5D’s profile

- Card key: `cards:bg-relations:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0391.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Member: W5D’s profile" (businesses-group page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: The same fields as every business: categories, capabilities, needs, verification state, affiliation badge.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0392 · The pyramid

- Card key: `cards:bg-relations:3` (cards)
- File: `htdocs/assets/_base/images/cards/img-0392.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "The pyramid" (businesses-group page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Member, Leader, Partner, Founder: how a business climbs, and where W5D stands today.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: ecosystem-2030b

### IMG-0393 · Be Smarter

- Card key: `cards:e30-projects:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0393.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Smarter" (ecosystem-2030b page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Knowledge and reasoning.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0394 · Be Honester

- Card key: `cards:e30-projects:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0394.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Honester" (ecosystem-2030b page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Honesty and integrity.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0395 · Be Healthier

- Card key: `cards:e30-projects:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0395.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Healthier" (ecosystem-2030b page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Body and mind health.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0396 · Be Creater

- Card key: `cards:e30-projects:3` (cards)
- File: `htdocs/assets/_base/images/cards/img-0396.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Creater" (ecosystem-2030b page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Creativity and making.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0397 · Be Kinder

- Card key: `cards:e30-projects:4` (cards)
- File: `htdocs/assets/_base/images/cards/img-0397.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Kinder" (ecosystem-2030b page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Kindness and care.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0398 · Be Braver

- Card key: `cards:e30-projects:5` (cards)
- File: `htdocs/assets/_base/images/cards/img-0398.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Braver" (ecosystem-2030b page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Courage in action.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0399 · Be Wiser

- Card key: `cards:e30-projects:6` (cards)
- File: `htdocs/assets/_base/images/cards/img-0399.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Wiser" (ecosystem-2030b page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Judgement and wisdom.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0400 · Be Fairer

- Card key: `cards:e30-projects:7` (cards)
- File: `htdocs/assets/_base/images/cards/img-0400.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Fairer" (ecosystem-2030b page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Fairness and justice.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0401 · Be Freer

- Card key: `cards:e30-projects:8` (cards)
- File: `htdocs/assets/_base/images/cards/img-0401.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Freer" (ecosystem-2030b page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Freedom with responsibility.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0402 · Be Grateful

- Card key: `cards:e30-projects:9` (cards)
- File: `htdocs/assets/_base/images/cards/img-0402.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Be Grateful" (ecosystem-2030b page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Gratitude and acknowledgement.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: ecosystem-dyon

### IMG-0403 · Local-first

- Card key: `cards:edy-facts:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0403.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Local-first" (ecosystem-dyon page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Data stays on the device. No account, no servers, no sharing.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0404 · No interest, no late fees

- Card key: `cards:edy-facts:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0404.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "No interest, no late fees" (ecosystem-dyon page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Stated as a rule of the design (RL-01): the ledger never adds interest or late fees to a commitment.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0405 · Islamic mode

- Card key: `cards:edy-facts:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0405.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Islamic mode" (ecosystem-dyon page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A cultural layer only: it changes wording and presentation, not the ledger’s rules.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0406 · In-app guide

- Card key: `cards:edy-facts:3` (cards)
- File: `htdocs/assets/_base/images/cards/img-0406.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "In-app guide" (ecosystem-dyon page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A guide inside the app explains how to use it.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0407 · English, French, Arabic

- Card key: `cards:edy-facts:4` (cards)
- File: `htdocs/assets/_base/images/cards/img-0407.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "English, French, Arabic" (ecosystem-dyon page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: The same three languages as W5D.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: ecosystem-metax-academy

### IMG-0408 · TopTech

- Card key: `cards:emx-pillars:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0408.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "TopTech" (ecosystem-metax-academy page): an editorial scene that explains the idea of the card in one clear visual metaphor. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0409 · Method

- Card key: `cards:emx-pillars:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0409.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Method" (ecosystem-metax-academy page): an editorial scene that explains the idea of the card in one clear visual metaphor. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0410 · Ascent

- Card key: `cards:emx-pillars:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0410.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Ascent" (ecosystem-metax-academy page): an editorial scene that explains the idea of the card in one clear visual metaphor. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0411 · Meta-X

- Card key: `cards:emx-pillars:3` (cards)
- File: `htdocs/assets/_base/images/cards/img-0411.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Meta-X" (ecosystem-metax-academy page): an editorial scene that explains the idea of the card in one clear visual metaphor. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0412 · Academies

- Card key: `cards:emx-pillars:4` (cards)
- File: `htdocs/assets/_base/images/cards/img-0412.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Academies" (ecosystem-metax-academy page): an editorial scene that explains the idea of the card in one clear visual metaphor. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0413 · Credentials

- Card key: `cards:emx-pillars:5` (cards)
- File: `htdocs/assets/_base/images/cards/img-0413.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Credentials" (ecosystem-metax-academy page): an editorial scene that explains the idea of the card in one clear visual metaphor. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0414 · Library

- Card key: `cards:emx-pillars:6` (cards)
- File: `htdocs/assets/_base/images/cards/img-0414.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Library" (ecosystem-metax-academy page): an editorial scene that explains the idea of the card in one clear visual metaphor. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0415 · License

- Card key: `cards:emx-pillars:7` (cards)
- File: `htdocs/assets/_base/images/cards/img-0415.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "License" (ecosystem-metax-academy page): an editorial scene that explains the idea of the card in one clear visual metaphor. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0416 · About

- Card key: `cards:emx-pillars:8` (cards)
- File: `htdocs/assets/_base/images/cards/img-0416.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "About" (ecosystem-metax-academy page): an editorial scene that explains the idea of the card in one clear visual metaphor. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: ecosystem-metax-expert-path

### IMG-0417 · State the claim

- Card key: `steps:emp-habits:0` (steps)
- File: `htdocs/assets/_base/images/cards/img-0417.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "State the claim" (ecosystem-metax-expert-path page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Write what you can now do in one sentence a stranger could test.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0418 · Say what would prove you wrong

- Card key: `steps:emp-habits:1` (steps)
- File: `htdocs/assets/_base/images/cards/img-0418.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Say what would prove you wrong" (ecosystem-metax-expert-path page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Name the test, the case or the reviewer that would show the claim fails.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0419 · Declare your limits

- Card key: `steps:emp-habits:2` (steps)
- File: `htdocs/assets/_base/images/cards/img-0419.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Declare your limits" (ecosystem-metax-expert-path page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: List what you cannot yet do. A short honest list is stronger than a long vague one.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0420 · Practise on real work

- Card key: `steps:emp-habits:3` (steps)
- File: `htdocs/assets/_base/images/cards/img-0420.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Practise on real work" (ecosystem-metax-expert-path page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: Do a small real task with a named beneficiary and an acceptance rule, as a W5D weekly work package does.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0421 · Correct and record

- Card key: `steps:emp-habits:4` (steps)
- File: `htdocs/assets/_base/images/cards/img-0421.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Correct and record" (ecosystem-metax-expert-path page): one stage of a process shown as a tangible step, with a path of light leading on to the next stage. Context: When a reviewer finds an error, fix it, record what changed and update your claim.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0422 · Check eligibility

- Card key: `cards:emp-combine:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0422.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Check eligibility" (ecosystem-metax-expert-path page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: See the service fields and diplomas W5D accepts, then choose where to practise.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0423 · Pick a service

- Card key: `cards:emp-combine:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0423.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Pick a service" (ecosystem-metax-expert-path page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Each service lists its deliverables, evidence and boundaries: the real task for habit four.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0424 · Take W5D certification

- Card key: `cards:emp-combine:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0424.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Take W5D certification" (ecosystem-metax-expert-path page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: The certification is W5D’s own check, with its own records. It is not a MetaX credential.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Cards: ecosystem

### IMG-0425 · 2030B

- Card key: `cards:eco-cards:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0425.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "2030B" (ecosystem page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: Ten projects, thirty books and a long-horizon frame for the whole person.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0426 · MetaX.academy

- Card key: `cards:eco-cards:1` (cards)
- File: `htdocs/assets/_base/images/cards/img-0426.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "MetaX.academy" (ecosystem page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: One estate, nine pillars: method, ascent, academies, credentials, library, licence.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0427 · How MetaX makes you more expert

- Card key: `cards:eco-cards:2` (cards)
- File: `htdocs/assets/_base/images/cards/img-0427.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "How MetaX makes you more expert" (ecosystem page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A candid reading: what the published method can do for you, and what it cannot yet show.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0428 · Dyon

- Card key: `cards:eco-cards:3` (cards)
- File: `htdocs/assets/_base/images/cards/img-0428.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Dyon" (ecosystem page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: The Commitments Ledger: local-first, no interest and no late fees by design.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

### IMG-0429 · Businesses.group

- Card key: `cards:eco-bg:0` (cards)
- File: `htdocs/assets/_base/images/cards/img-0429.webp` (640x360, plus a 320x180 variant made for you)

```text
Illustration for the card "Businesses.group" (ecosystem page): an editorial scene that explains the idea of the card in one clear visual metaphor. Context: A pyramid of businesses, Member to Founder. W5D is a member with the stated goal of reaching the Founder tier.. Flat editorial illustration with soft depth, rounded geometric shapes, a palette of violet, indigo, cyan and a touch of pink on a deep ink-violet or light lavender ground, subtle grid texture, generous negative space, calm and honest mood. No recognisable real people, no money piles, no promise of profit. Brand: integrate the W5D brand and its logo (the logo image is uploaded together with this prompt) naturally into the scene, as a physical part of an object or place such as a sign, a screen, a banner, an engraved plate, a building face or a product, with the same shape and colours as the uploaded logo; never as a tattoo, a sticker, a stamp, a corner overlay or a watermark. No text: no words, letters, numbers, captions, labels or UI text anywhere in the picture (this website is multilingual), and no other logo or brand mark; the uploaded logo is the only mark allowed. 16:9, 1280x720.
```

## Other brand files

| File | Size | Purpose |
|---|---|---|
| `images/icon-192.png`, `icon-512.png` | 192/512 | PWA manifest, Organization logo (JSON-LD) |
| `images/icon-maskable-512.png` | 512 | Maskable PWA icon |
| `images/apple-touch-icon.png` | 180 | iOS home screen |
| `images/favicon.svg`, `favicon-32.png`, `/favicon.ico` | any | Browser tabs |
| `images/team/maher-w5d-owner*.webp` | 576x1024, 360x640, 480x480 | Owner portrait (a real photograph: not generated) |
