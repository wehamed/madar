# EstateEngine-Portal

A production-grade **Arabic (RTL) real-estate portal** — a fully localized, secure, database-free website built with **vanilla PHP, HTML5, CSS3, and JavaScript** (no frameworks, no build step). Ships with a password-protected admin panel, a file-based content system, spam-hardened forms, and safe content/CV uploads.

[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](#license)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?logo=php&logoColor=white)](#requirements)
[![Apache](https://img.shields.io/badge/Apache-ready-1B4B7A)](#setup)
[![Database](https://img.shields.io/badge/database-none%20(JSON)-lightgrey)](#architecture)
[![Arabic RTL](https://img.shields.io/badge/Arabic%20RTL-fully%20localized-0B2545)](#)
[![CI](https://github.com/YOUR-ORG/YOUR-REPO/actions/workflows/ci.yml/badge.svg)](https://github.com/YOUR-ORG/YOUR-REPO/actions/workflows/ci.yml)

> Replace `YOUR-ORG/YOUR-REPO` in the CI badge above with your GitHub repository slug.

---

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Architecture](#architecture)
  - [Project Structure](#project-structure)
- [Getting Started](#getting-started)
  - [Requirements](#requirements)
  - [Setup](#setup)
  - [Local Development](#local-development)
- [Configuration](#configuration)
  - [Admin Credentials](#admin-credentials)
  - [Uploads](#uploads)
- [Security Notes](#security-notes)
- [Contributing](#contributing)
- [License](#license)
- [Security](#security)

---

## Features

**Public website (5 pages, Arabic + RTL)**

- **Home** (`index.php`) — auto-playing hero slider with parallax, "Who We Are" intro with a company video (MP4 + VTT captions), vision/mission cards, a horizontal projects slider, partner and client logo marquees, and an embedded contact mini-form with an interactive map.
- **Projects** (`projects.php`) — a filterable, responsive project grid (Government / Infrastructure / Maintenance categories) with hover-tilt cards, category badges, and lazy-loaded imagery.
- **Branches** (`branches.php`) — branch cards across 6 Saudi cities (address, phone, and map links) plus an embedded main-office map.
- **About** (`about.php`) — company story, certifications grid with a full-screen lightbox, vision/mission, core values, and animated statistics counters.
- **Contact** (`contact.php`) — a working contact form with server-side validation and **Post/Redirect/Get** flow, contact details, embedded map, and an employment section opening a job-application modal with **CV upload** (PDF/DOC/DOCX, ≤ 2 MB, logged to `applications.csv`).

**Admin panel** (`admin.php`)

- Password-protected (bcrypt hash, session-based auth with session ID regeneration on login).
- Edit every text and image on the site from one screen — no code edits required.
- Image uploads with MIME whitelisting, 8 MB limit, and automatic **optimization + WebP conversion** via the GD extension (downscale to ≤ 1600 px, quality 82).
- Password-change form integrated into the panel.
- The panel is intentionally unlinked from the public site; access it only via the direct URL.

**Content system**

- A lightweight, database-free CMS backed by `data/content.json`. A dot-path helper `C('site.phone')` reads values with an automatic `{year}` placeholder, so templates stay clean and content stays editable.

**Spam & abuse protection**

- CSRF tokens on **every** form (contact, admin, and job application).
- Hidden honeypot fields on all public forms — bots are silently handed a fake "success".
- Input sanitization (`htmlspecialchars` + `trim`), strict email validation, and a redirect-to whitelist that blocks open-redirect attacks.

**Polish**

- Fully responsive, mobile-first, RTL-first layout with a custom design system (CSS variables for colors, spacing, type, shadows, motion).
- Accessibility: semantic landmarks, ARIA labels, keyboard-focus outlines, and `prefers-reduced-motion` support.
- Performance: GPU-friendly `transform`/`opacity` animations, a single shared `IntersectionObserver`, lazy-loaded media, and deferred non-critical JavaScript.

---

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8+ (procedural, **no framework**), file-based storage |
| Storage | `data/content.json` + flat-file logs (CSV/TXT) — **no database required** |
| Frontend | HTML5, CSS3 (custom design system), Vanilla JavaScript (no libraries) |
| Server | Apache 2.4 (`mod_deflate`, `mod_expires`, `mod_headers`) or PHP built-in server |
| Images | GD extension (`imagecreatefrom*` → WebP optimization) |
| CI | GitHub Actions — `php -l` lint on PHP 8.2 for every push/PR to `main` |

---

## Architecture

The application is a set of **procedural PHP pages** that share two reusable partials:

- `includes/header.php` — opens the session, seeds the CSRF token, loads the content system, and renders the header/nav. Pages declare `$page_title`, `$page_description`, and `$current_page` **before** including it so the header can render the correct title, meta description, and active nav state.
- `includes/footer.php` — renders the footer (brand, quick links, contact info, social links), the shared certificate lightbox, and loads `assets/js/main.js`.

Every page reads its copy and media through the `C()` content helper, which resolves dotted paths against `data/content.json`. Two shared form handlers power all public forms:

- `includes/send-mail.php` — contact form handler (CSRF + honeypot + PRG + `mail()`, with a fail-safe spool to `data/inquiries.log`).
- `includes/apply-job.php` — JSON endpoint for the job-application modal (CSRF + honeypot + rate limit + validated CV upload).

The admin panel is a self-contained single file (`admin.php`) that renders recursive edit fields from the JSON tree, handles authenticated saves, and processes uploads.

### Project Structure

```
realestate/
├── .github/
│   └── workflows/
│       └── ci.yml                  # GitHub Actions: php -l lint (PHP 8.2)
├── assets/
│   ├── css/
│   │   └── style.css               # Design system + all page styles (RTL, mobile-first)
│   ├── images/                     # Static SVGs (hero layers, icons, favicon)
│   ├── js/
│   │   └── main.js                 # All interactivity (vanilla JS)
│   └── videos/
│       ├── about.mp4               # Company intro video
│       └── captions.vtt            # Arabic captions for the video
├── data/
│   ├── admin.php                   # Admin password hash (git-ignored, auto-generated)
│   └── content.json                # All site content (the CMS store)
├── includes/
│   ├── header.php                  # <head>, nav, session + CSRF bootstrap
│   ├── footer.php                  # Footer, lightbox, script tag
│   ├── content.php                 # C() content reader/writer helper
│   ├── contact-form.php            # Reusable contact form partial (honeypot + CSRF)
│   ├── send-mail.php               # Contact form handler (CSRF, PRG, spool)
│   └── apply-job.php               # Job application endpoint (JSON, CV upload)
├── uploads/
│   ├── content/                    # Admin-uploaded images (PHP engine disabled)
│   │   └── .htaccess               # Blocks script execution + listing
│   └── cv/                         # Submitted CVs (PII — denied via web)
│       └── .htaccess               # Require all denied
├── index.php                       # Home
├── about.php                       # About
├── projects.php                    # Projects
├── branches.php                    # Branches
├── contact.php                     # Contact + employment
├── admin.php                       # Admin panel (noindex, unlinked)
├── .htaccess                       # gzip, cache headers for static assets
├── .user.ini                       # PHP upload limits (16M/64M/256M)
├── .gitignore
├── CHANGELOG.md
├── CONTRIBUTING.md
├── LICENSE                         # MIT
├── README.md
└── SECURITY.md
```

Runtime-generated files (git-ignored, created on first use):

- `data/inquiries.log` — appended when `mail()` fails, so no message is ever lost.
- `uploads/cv/applications.csv` — structured log of job applications.

---

## Getting Started

### Requirements

- **PHP 8.0+** (8.2 recommended — the CI pipeline lints on 8.2). Required extensions: `fileinfo` (CV uploads), `gd` (image optimization; optional but recommended).
- **MySQL is not required.** The portal stores all content in JSON and flat-file logs. There is no SQL schema to import.
- **Web server**: Apache 2.4 with `AllowOverride All` (so `.htaccess` and `.user.ini` take effect) **or** the PHP built-in server for local development.
- **Writable directories**: `uploads/`, `uploads/content/`, `uploads/cv/`, and `data/`.

### Setup

1. **Place the files in your web root.** Point your Apache vhost's `DocumentRoot` (or a subdirectory like `public_html/`) at the project folder.

2. **Verify server configuration.** Apache must have `AllowOverride All` so the shipped `.htaccess` files (gzip, caching, and the uploads security rules) are honored. On shared hosting this is usually the default.

3. **Set up the admin password.**
   - `data/admin.php` is created automatically on first access with a default hash for password `admin123`.
   - **Change it immediately** — either from the panel's "Security" section, or by regenerating the hash:
     ```bash
     php -r "echo password_hash('YourStrongPassword', PASSWORD_DEFAULT);"
     ```
     then replace the value in `data/admin.php`.
   - Keep `data/admin.php` out of version control (already covered by `.gitignore`).

4. **Set permissions.** Ensure the web server can write to `data/`, `uploads/content/`, and `uploads/cv/`:
   ```bash
   chmod 755 data uploads uploads/content uploads/cv
   # or, where the server user must write:
   chmod 775 data uploads/content uploads/cv
   ```
   `uploads/cv/` is blocked from web access entirely by its `.htaccess`, so CVs (personal data) stay server-side only.

5. **Configure the recipient email.** Open `includes/send-mail.php` (line ~65) and replace `info@example.com` with your real inbox. `mail()` requires a configured `sendmail`/SMTP stack in `php.ini`; on managed hosting it is usually pre-configured.

6. **(Recommended) Hardening for mail.** Add SPF/DKIM DNS records for your domain to keep replies out of spam, or swap `mail()` for PHPMailer + SMTP (noted as a TODO inside `send-mail.php`).

### Local Development

```bash
# from the project root — PHP built-in server
php -S localhost:8000
```

Then open:

- http://localhost:8000/index.php
- http://localhost:8000/about.php
- http://localhost:8000/projects.php
- http://localhost:8000/branches.php
- http://localhost:8000/contact.php
- http://localhost:8000/admin.php

> Note: `mail()` typically does **not** work under `php -S` without a local mail setup — messages will fall back to `data/inquiries.log`, which is exactly what the spool is for.

---

## Configuration

### Admin Credentials

| Setting | Where | Notes |
| --- | --- | --- |
| Admin password | `data/admin.php` | bcrypt hash; default `admin123` — **must be changed on first login** |
| Change password | Admin panel → *Security* | Writes a fresh hash back to `data/admin.php` |
| Session | PHP `$_SESSION` | Session ID regenerated after login (`session_regenerate_id`) |

### Uploads

| Setting | Location | Value |
| --- | --- | --- |
| Max file size (images) | `admin.php` | 8 MB |
| Max CV size | `includes/apply-job.php` | 2 MB |
| Allowed CV formats | `includes/apply-job.php` | PDF, DOC, DOCX (validated by extension **and** MIME) |
| Allowed image formats | `admin.php` | PNG, JPG, WEBP, GIF, SVG (MIME-checked) |
| PHP upload limits | `.user.ini` | `upload_max_filesize = 16M`, `post_max_size = 64M`, `max_file_uploads = 40` |
| Output format | `admin.php` | Uploads auto-converted to WebP (≤ 1600 px) when GD is available |

Content itself (brand name, phone, address, hours, map embed, social links, project/branch items, hero slides, etc.) is edited from the admin panel and persisted to `data/content.json`.

---

## Security Notes

- **CSRF protection** — every form embeds a session-bound token (`bin2hex(random_bytes(32))`), verified with `hash_equals()`. Tokens cover the contact form, the admin login/save forms, and the job-application endpoint.
- **Honeypot fields** — invisible fields (`website_url`, `company_url`) trip bots into receiving a fake success while the real submission is discarded.
- **Post/Redirect/Get** — contact submissions redirect after handling, preventing duplicate sends on refresh.
- **Input handling** — all user input is trimmed and escaped (`htmlspecialchars`), emails are validated with `FILTER_VALIDATE_EMAIL`, and the CV endpoint also enforces a 10-second rate limit.
- **Uploads hardening** — extension + MIME whitelists (`finfo`), size limits, and server-generated filenames. `uploads/content/.htaccess` disables the PHP engine, blocks script extensions (`.php`, `.phtml`, `.phar`, `.cgi`, …), forbids directory listing, and sends `X-Content-Type-Options: nosniff`. `uploads/cv/.htaccess` denies all web access (PII).
- **Admin access** — the panel is unlinked, sends `noindex, nofollow`, and its credential file (`data/admin.php`) is git-ignored. Login failures are rate-friendly and session IDs rotate on success.
- **Open-redirect prevention** — `redirect_to` is validated against an explicit allowlist.
- **Sensitive files** — `data/` receives a `Require all denied` + `Options -Indexes` `.htaccess` automatically when first needed, and `uploads/cv/` is unreachable over HTTP.
- **Resilience** — if `mail()` fails, the message is appended to `data/inquiries.log` rather than silently dropped.

---

## Contributing

Contributions are welcome. Please read [`CONTRIBUTING.md`](CONTRIBUTING.md) for the code of conduct, PR guidelines, and commit style. Do **not** report security issues in public issues — see [`SECURITY.md`](SECURITY.md).

---

## License

Distributed under the [MIT License](LICENSE).

---

## Security

To report a vulnerability, please follow the private reporting process in [`SECURITY.md`](SECURITY.md) — do not open a public issue.
