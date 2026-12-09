# Madar | ???? ??????

![ Madar ? Bin Faraj](docs/brand/social-preview.png)

[Project overview on Bin Faraj](https://binfaraj.tashgil.com/en/#project-madar) ? Former repository name: `estateengine-portal`.

**Evidence note:** This README describes the source repository; it is not independent production acceptance or proof of live customer outcomes.

> A framework-free PHP real-estate portal with an Arabic (RTL) site/branch/project listing model, a file-backed content store, an embedded CMS administration surface, a secured media-ingestion pipeline, and defense-in-depth request handling over Apache.

## At a Glance

| | |
| --- | --- |
| Domain | Real-estate listings, branches and content management (Arabic RTL) |
| Architecture | Flat procedural PHP — six entry points, shared includes, file-backed store |
| Backend | PHP 8.2+ — no framework, no ORM, no database server |
| Frontend | Server-rendered HTML5/CSS3 design system · vanilla JS · RTL-first |
| Storage | JSON file store (`data/content.json`) — atomic, no SQL |
| Admin CMS | Built-in `admin.php` — bcrypt + sessions + session-bound CSRF |
| Security | CSRF tokens, honeypots, MIME/extension whitelists, size caps, Apache hardening |
| Quality | CI runs `php -l` lint across the tree on PHP 8.2 |

## What It Solves

- A real-estate company maintains site, branch, and project content in Arabic without a CMS server or a relational database.
- Editors update every text and image leaf through a password-gated admin surface; changes persist atomically to a JSON store.
- Media intake is hardened — server-generated filenames, `finfo` MIME whitelist, size caps, and GD downscaling/WebP re-encode.
- Public forms (contact, job applications) are protected by CSRF tokens, honeypots, and rate limits, with fail-safe spooling when mail delivery fails.
- Apache layers (gzip, caching, per-directory `.htaccess`) harden uploads and the data directory.

## Screenshots

Captured against the included demo content store (`data/content.json`) using the documented `php -S` dev server.

| | |
| --- | --- |
| ![Home](screenshots/home.png) | ![Projects](screenshots/projects.png) |
| ![Branches](screenshots/branches.png) | ![About](screenshots/about.png) |
| ![Contact](screenshots/contact.png) | ![Admin login](screenshots/admin.png) |

## Architecture

```mermaid
flowchart LR
    Client[Browser - Arabic RTL] --> Apache[Apache 2.4 .htaccess + .user.ini]
    Apache --> Pages[index / projects / branches / about / contact / admin]
    Pages --> Inc[Shared includes - session / CSRF / content helper]
    Inc --> Store[data/content.json]
    Admin[admin.php CMS] --> Store
    Admin --> Uploads[uploads/content]
    Contact[contact.php] --> Mail[send-mail - mail / spool to inquiries.log]
    Apply[apply-job.php] --> CV[uploads/cv + applications.csv]
    CI[GitHub Actions] -. php -l .-> Pages
```

## Engineering Highlights

- **File-backed CMS** — the entire editable site lives in one JSON document resolved through a dot-path accessor, written atomically.
- **Defense-in-depth media intake** — MIME whitelist via `finfo`, hard size caps, server-generated filenames, GD re-encode to WebP.
- **CSRF + honeypot + rate limits** on every state-changing form and JSON endpoint.
- **Private-by-default CV storage** — `uploads/cv` issues `Require all denied`; CVs are never reachable over HTTP.
- **Zero dependencies** — no framework, no build step, no database server; flat `.php` entry points under Apache.

## Tech Stack Badges

[![CI](https://github.com/wehamed/madar/actions/workflows/ci.yml/badge.svg)](https://github.com/wehamed/madar/actions/workflows/ci.yml)
[![Release](https://img.shields.io/github/v/release/wehamed/madar?style=flat-square)](https://github.com/wehamed/madar/releases)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white)](#stack-infrastructure-matrix)
[![Apache](https://img.shields.io/badge/Apache-2.4-1B4B7A?style=flat-square&logo=apache&logoColor=white)](#stack-infrastructure-matrix)
[![Storage](https://img.shields.io/badge/Storage-JSON%20file--backed-blue?style=flat-square)](#stack-infrastructure-matrix)
[![Arabic RTL](https://img.shields.io/badge/Arabic%20RTL-localized-0B2545?style=flat-square)](#core-capabilities--key-technical-specifications)
[![MIT](https://img.shields.io/badge/MIT-%C2%A9%202026%20Hamed%20Elaraby-lightgrey?style=flat-square)](#license)

## Architecture Overview

EstateEngine-Portal is a flat PHP application — six top-level entry points (`index.php`, `projects.php`, `branches.php`, `about.php`, `contact.php`, `admin.php`) that bootstrap a shared session, CSRF seed, and content layer via reusable partials, then render RTL markup against the JSON content store. There is no framework, no ORM, and no relational database: all editable copy and media references live in `data/content.json`, resolved at render time through a dot-path accessor (`C('site.phone')`), and all runtime records (contact inquiries, job applications) are appended to flat-file logs.

- **Procedural page modules + shared includes** — `includes/header.php` (session, CSRF, nav) and `includes/footer.php` (footer, lightbox, script) wrap every page; `includes/content.php` provides the `C()` read/write helper and `is_image_leaf()` type detection.
- **CMS / static-content model** — a single self-contained admin controller (`admin.php`) recursively renders the JSON tree into edit fields, applies POST/FILES mutations back onto the structure, and persists atomically via `json_encode` (UTF-8, pretty-printed).
- **Upload pipeline** — server-generated filenames, `finfo` MIME whitelisting (PNG/JPG/WEBP/GIF/SVG for content, PDF/DOC/DOCX for CVs), size caps (8 MB images, 2 MB CVs), and GD-driven downscaling to ≤1600 px with WebP re-encode (quality 82) when available.
- **Apache configuration layer** — root `.htaccess` enables `mod_deflate` gzip, `mod_expires` caching, and `mod_headers` cache headers; `.user.ini` raises PHP upload limits. No rewrite rules are required — the app serves flat `.php` entry points. Per-directory `.htaccess` files harden `uploads/content/`, `uploads/cv/`, and `data/`.

## Core Capabilities & Key Technical Specifications

- **Listings module (`projects.php`)** — filterable project grid (Government / Infrastructure / Maintenance) driven by `projects.items[]` in the content store, with category badges, lazy-loaded imagery, and hover-tilt cards.
- **Branches module (`branches.php`)** — branch cards across six Saudi cities (address, phone, map link) plus a main-office embed, sourced from `branches.items[]`.
- **About module (`about.php`)** — company story, vision/mission, animated stat counters, and a certification grid with a shared full-screen lightbox rendered by `includes/footer.php`.
- **Contact module (`contact.php`)** — reusable `includes/contact-form.php` partial (CSRF + honeypot), handled by `includes/send-mail.php` with Post/Redirect/Get, `FILTER_VALIDATE_EMAIL`, an open-redirect-blocking return allowlist, `mail()` with a UTF-8-encoded subject, and a fail-safe spool to `data/inquiries.log` when delivery fails.
- **Employment intake** — `includes/apply-job.php` is a JSON endpoint (405/403 semantics) that enforces a 10-second per-session rate limit and validates CV extension + MIME before moving the file into `uploads/cv/` and appending to `applications.csv`.
- **Admin CMS (`admin.php`)** — password-gated (bcrypt via `password_verify`, `session_regenerate_id` on login, session-bound `admin_csrf`), renders recursive edit controls for every text/image leaf, supports image replacement/removal, writes password updates as a fresh hash to `data/admin.php`, and is unlinked + `noindex, nofollow`.
- **Data model** — hierarchical `site / home / about / projects / branches / contact` tree in `data/content.json`, including nested arrays (`hero_slides`, `partners`, `clients`, `certs`, `stats`, `projects.items`, `branches.items`) and a `{year}` runtime placeholder substituted by the content layer.
- **Frontend** — mobile-first RTL design system in `assets/css/style.css` (CSS custom properties, `dir="rtl"`, `lang="ar"`, Tajawal/IBM Plex Sans Arabic), vanilla `assets/js/main.js` (single `IntersectionObserver`, deferred scripts, `prefers-reduced-motion`), inline SVG iconography.
- **Continuous integration** — `.github/workflows/ci.yml` runs `php -l` lint across the tree on PHP 8.2 for every push/PR to `main`.

## Stack & Infrastructure Matrix

| Layer | Technology | Specification |
| --- | --- | --- |
| Runtime | PHP 8.2+ (procedural, no framework) | `php -l`-linted in CI; `fileinfo` required, `gd` recommended |
| Storage | File-backed, no SQL | `data/content.json` (CMS store), `data/inquiries.log`, `uploads/cv/applications.csv` |
| Web server | Apache 2.4 | `mod_deflate`, `mod_expires`, `mod_headers`; `AllowOverride All` |
| Media pipeline | GD + `finfo` | MIME whitelist, 8 MB / 2 MB caps, WebP re-encode ≤1600 px @ q82 |
| Frontend | HTML5, CSS3 (custom design system), Vanilla JS | RTL-first, mobile-first, no external libraries |
| Auth | bcrypt + sessions | `password_verify`, `session_regenerate_id`, session-bound CSRF |
| CI | GitHub Actions | `php -l` on PHP 8.2 (`shivammathur/setup-php@v2`) |

## Getting Started / Setup & Deployment

**Local development server:**

```bash
php -S localhost:8000
# http://localhost:8000/index.php  ...  http://localhost:8000/admin.php
```

**Apache vhost (production):**

```apache
<VirtualHost *:80>
    ServerName realestate.example.com
    DocumentRoot "C:/path/to/realestate"
    <Directory "C:/path/to/realestate">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

**Deployment steps:**

1. **No database import required.** There is no SQL schema in the repository; the content store ships as `data/content.json` and the credential file is generated on first access.
2. **Configure admin credentials.** On first hit, `admin.php` writes `data/admin.php` containing a bcrypt hash. Replace it immediately by generating your own:
   ```bash
   php -r "echo password_hash('YourStrongPassword', PASSWORD_DEFAULT), PHP_EOL;"
   ```
   Paste the printed hash into `data/admin.php`, or rotate it later from the panel's Security section. This file is git-ignored and holds authentication state only — never commit it.
3. **Set filesystem permissions** so the web server can write the content store and ingested media:
   ```bash
   chmod 755 data uploads uploads/content uploads/cv
   # or, where the server user must write:
   chmod 775 data uploads/content uploads/cv
   ```
4. **Verify server directives.** `AllowOverride All` is mandatory so the root `.htaccess` (gzip, cache headers) and the `.user.ini` upload limits take effect. `mod_rewrite` is not required — entry points are flat `.php` URLs.
5. **Configure the recipient inbox.** In `includes/send-mail.php`, replace the `$to` placeholder with your real address; `mail()` needs a configured sendmail/SMTP stack, otherwise messages spool to `data/inquiries.log` instead of being lost.

## Security & Governance

- **CSRF** — every state-changing form (contact, job application, admin login/save) embeds a session-bound token seeded via `bin2hex(random_bytes(32))` and verified with `hash_equals()`; the admin panel uses a separate `admin_csrf` token.
- **Honeypot fields** — invisible `website_url` / `company_url` fields trip bots into receiving a fabricated success response while the submission is discarded.
- **Upload restrictions** — extension + MIME whitelists (`finfo`), hard size caps, and server-generated filenames eliminate user-controlled paths and file types.
- **`.htaccess` hardening** — `uploads/content/.htaccess` denies script extensions (`.php`, `.phtml`, `.phar`, `.cgi`, …), disables the PHP engine per-module, forbids directory listing, and sends `X-Content-Type-Options: nosniff`. `uploads/cv/.htaccess` issues `Require all denied` (CVs are PII and unreachable over HTTP).
- **Credential file protection** — `data/admin.php` (bcrypt hash) is git-ignored and `data/` receives an auto-created `Require all denied` + `Options -Indexes` `.htaccess`; the admin panel is unlinked from the public site and emits `noindex, nofollow`.
- **Input handling** — all output is escaped (`htmlspecialchars` + `ENT_QUOTES`), emails pass `FILTER_VALIDATE_EMAIL`, and the redirect target is validated against an explicit allowlist to prevent open redirects.
- **Abuse controls** — the CV endpoint enforces a 10-second per-session rate limit; contact submissions follow Post/Redirect/Get to prevent duplicate sends.
- **Resilience** — failed `mail()` deliveries are appended to `data/inquiries.log` rather than silently dropped.

## License

MIT License — Copyright © 2026 Hamed Elaraby
