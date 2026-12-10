# W5D OS website

**W5D OS is the website and operating system of the W5D Team (w5d.tech). It is used only to develop websites, and only with the permission of the W5D Team and under its copyright.**

> Copyright © 2026 Maher Kaddoussi / W5D. All rights reserved.
> This is proprietary software. Seeing the source, having a copy of it, or finding it on a public page does not give you any right to use it. See [Permission and copyright](#permission-and-copyright).

---

## Contents

- [Permission and copyright](#permission-and-copyright)
- [What W5D OS is](#what-w5d-os-is)
- [What it is not](#what-it-is-not)
- [Technology](#technology)
- [What is inside](#what-is-inside)
- [Quick start (authorised developers only)](#quick-start-authorised-developers-only)
- [Configuration and secrets](#configuration-and-secrets)
- [Tests](#tests)
- [Project layout](#project-layout)
- [Documentation map](#documentation-map)
- [Security](#security)
- [Working rules for contributors](#working-rules-for-contributors)
- [Contact](#contact)

---

## Permission and copyright

1. **Owner.** Maher Kaddoussi / W5D (the W5D Team) owns the code, the content, the texts in English, French and Arabic, the name W5D, the logo and the ontology vocabulary (macro works, services, layers L0 to L5).
2. **Permission first.** You may use, copy, deploy, change or build a website from W5D OS **only with the written permission of the W5D Team**. Without it, do not clone, fork, run, deploy or reuse any part of it.
3. **Purpose.** Permission is given for one purpose: developing websites with W5D OS as the W5D Team approves. It is not given for anything else.
4. **Not allowed, even with access to the files:**
   - reselling, sub-licensing or redistributing W5D OS or the `w5d` template as a product, a template or a service;
   - removing or changing the licence text, the copyright notice or the licence footer;
   - using the W5D name, logo or vocabulary for a product that is not W5D OS as delivered by the W5D Team;
   - presenting the software as a source of jobs, salaries or a hiring pipeline.
5. **Full terms.** The [`LICENSE`](LICENSE) file holds the licence terms, the rates for implementation work and the honesty constraint. If this README and the `LICENSE` ever differ, the stricter rule applies until the W5D Team says otherwise in writing.
6. **Private material.** Private owner files, secrets, the database and personal data are never part of the public repository. If you find any, do not use it, and tell the owner at the address below.

To ask for permission, a quote or a multi-site agreement, write to **owner@w5d.tech**.

---

## What W5D OS is

A dynamic website system written for the W5D Team. It renders the W5D ontology (5 macro works, 130 services, 25 projects, six layers) as a live website with an account area, a certification path, payments checked by a person, and an owner portal.

- **Three languages:** English, French and Arabic (right to left). Every text exists in all three.
- **One template:** `w5d`, rendered by an in-house Blade-style engine.
- **Two layers of data:** content as JSON files in `data/content/`, and state (accounts, payments, tickets, settings) in the database.
- **One fact, one place:** numbers and wording are declared once and used everywhere by token. A linter fails the build on duplicates, hard-coded prices or years, and missing translations.
- **Honest by design:** today W5D is one developer in Tunisia. The figure "130,000" is a design equation, not a headcount. No page promises a job. The trust statement page explains this, and the linter enforces it.

## What it is not

- Not a framework, a theme or a product to resell.
- Not a public open-source project. The repository may be visible; that does not make it open source.
- Not a job board or a recruitment promise.

---

## Technology

| Item | Choice |
|---|---|
| Language | PHP 8.4 (`pdo_sqlite`, `mbstring`, `json`, `openssl`, `curl`) |
| Database | SQLite by default; optional MySQL-compatible profile (for example TiDB Cloud Starter) switched from the owner portal or `php bin/db-switch.php` |
| Pictures | Local disk, optional Cloudflare R2 bucket managed from the owner portal |
| Front end | Tailwind compiled locally, vendored icons, self-hosted fonts, no CDN, no jQuery, no icon font |
| Server | Apache 2.4 with `mod_rewrite` (the `htdocs/.htaccess` file forces HTTPS and the bare domain), or an Nginx equivalent |
| Composer | Not used |
| Scripts | Content security policy without inline scripts; every script is an external file |

## What is inside

- **Public site:** home, macro works, services, projects, trust pages, pricing, help, contact, sitemap, search, installable app shell.
- **Accounts:** registration with e-mail check, sign-in, password reset, roles (user, customer, contributor, member, manager, leader, admin, owner).
- **Owner portal:** 64 menus in 9 groups behind a secret mount path, each with help in three languages; roles and permissions; audit log.
- **Payments:** manual wallets and bank transfer checked by a person, plus online gateway adapters, all configured in the portal. Secrets are stored encrypted.
- **Certification and QCM:** question banks per service, attempts, certificates with public verification.
- **Documents:** 179 official document types in en/fr/ar, managed as Markdown with an approval step.
- **Messages and mail:** site messages editable by the owner (audited), transactional mail with unsubscribe.
- **W5D Analytics:** cookieless visit counter that stores daily totals only.
- **Cache manager, installer (CLI and browser), cron runner, backup, archive.**

---

## Quick start (authorised developers only)

You need written permission first (see above).

```bash
git clone https://github.com/W5Downer/w5d.tech.git
cd w5d.tech
php bin/install.php --check      # shows what is missing, changes nothing
php bin/install.php              # guided: creates .env, folders, database, signing key, view cache
```

Run it locally:

```bash
PHP_CLI_SERVER_WORKERS=8 php -S 0.0.0.0:8080 -t htdocs htdocs/index.php
```

Rebuild the front-end bundles after changing CSS or the form/cookie scripts:

```bash
cd tools && npm install && node build.mjs
```

Clear the compiled templates after editing a view:

```bash
php bin/view.php cache
```

Deployment, updates, backups and recovery are in [`docs/INSTALL.md`](docs/INSTALL.md). The same guides exist in three languages inside the owner portal under *Setup guide*.

Cron (one line, every 5 minutes; only due jobs run):

```cron
*/5 * * * *  php /path/to/w5d/bin/cron.php
```

## Configuration and secrets

- Copy `.env.example` to `.env` and fill it in on the server. **Never commit `.env`.**
- Keep the owner portal path secret and change the default from `.env.example` before going live. Do not write it in documents, tickets or screenshots.
- `.env`, `storage/` (database, logs, sessions, backups, signing key, uploads), `*.sqlite` and `docs/private/` are git-ignored on purpose.
- Owner password: `php bin/password-hash.php`, then paste the hash in `.env` between single quotes.

---

## Tests

The tests are the contract. Run the linter and the language check before and after every change:

```bash
php bin/lint.php          # tokens, translations, banned wording, one main button per section, templates compile
python3 tests/i18n.py     # en/fr/ar parity
```

Then the suites that touch your change, for example `tests/auth.py`, `tests/seo.py`, `tests/nav.py`, `tests/help.py`, `tests/mail.py`, `tests/https.py`, `tests/analytics.py`, `tests/messages.py`, `tests/integrations.py`. Browser suites need Playwright and a running local server:

```bash
python3 tests/a11y.py --langs en,fr,ar   # whole-site structure audit: headings, labels, text size, touch targets
python3 tests/audit_browser.py           # 25 key pages, desktop and phone, en and ar
python3 tests/ux.py                      # links, CSRF, confirmation dialogs
python3 tests/mobile.py                  # 320/360/390 px, run it alone
```

`bash tests/production.sh` simulates a full production install in a throw-away copy.

## Project layout

```
htdocs/        web root: front controller and assets (css, js, fonts, images)
src/           core classes; src/controllers/ for request handlers
views/         the w5d template (layouts, pages, blocks, components, admin, mail)
data/          content JSON (en/fr/ar leaves), QCM banks, countries, public documents
config/        variables, roles and menus, payment methods, help texts, integrations
lang/          interface strings, en / fr / ar
db/migrations/ SQL migrations, applied automatically
bin/           installer, linter, cron, backup, preflight, db-switch, view cache
tools/         asset build and content generators
tests/         test suites
docs/          architecture, install guide, pricing, ontology, reference
install/       browser installer (delete after use)
storage/       runtime data (git-ignored)
```

## Documentation map

| File | Use |
|---|---|
| [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) | Current map of the code and the rules learned round by round |
| [`docs/INSTALL.md`](docs/INSTALL.md) | First upload, owner set-up, updates, restore, troubleshooting |
| [`docs/product-reference.md`](docs/product-reference.md) | The former long README: strategy, pricing doctrine, design system, page catalogue |
| [`docs/pricing.md`](docs/pricing.md) | Progressive price function |
| [`docs/ontology-six-layers.md`](docs/ontology-six-layers.md) | Layers L0 to L5 and the honesty constraint |
| [`docs/templates.md`](docs/templates.md) | Template engine and block list |
| [`AGENTS.md`](AGENTS.md) | Hand-over notes for AI developer agents |
| [`LICENSE`](LICENSE) | Licence terms and copyright |

## Security

- CSRF token on every form that changes state; sessions regenerated on sign-in; HttpOnly, SameSite and Secure cookies.
- Argon2id password hashes; prepared statements everywhere; rate limits on sign-in and registration.
- HTTPS forced; strict content security policy; `.htaccess` denies `src/`, `config/`, `data/`, `lang/`, `db/`, `bin/`, `storage/`, `docs/` and every `.env`, `.sqlite`, `.log`, `.md`.
- Payment, mail and storage secrets are encrypted in the settings store and are never shown again after saving.
- The owner portal is mounted at a secret path and answers 404 to everyone who is not allowed.
- Personal data (names, contacts, payments) lives only in the database, never in this repository. Applicable law includes the Tunisian Organic Law 2004-63 (INPDP); confirm with counsel.

To report a vulnerability, write privately to the owner address below. Do not open a public issue.

## Working rules for contributors

- Write to the `genspark_ai_developer` branch or another working branch, never straight to `main`; open a pull request.
- Every text has English, French and Arabic. Use `tr3()` or the three-language JSON leaves.
- No hard-coded prices, years or counts: use tokens from `config/variables.php`.
- Say "contribution" and "contributor". Do not use "investment", "investor" or "dividend". Do not promise jobs or salaries.
- No marketing superlatives and no claim that cannot be checked.
- One main button (`btn-peak`) per section. No inline scripts.
- Never commit `.env`, the database, backups, keys or private owner files.

## Contact

**W5D Team, Maher Kaddoussi (owner)**
E-mail: owner@w5d.tech
Website: https://w5d.tech
Repository: https://github.com/W5Downer/w5d.tech

© 2026 Maher Kaddoussi / W5D. All rights reserved.
