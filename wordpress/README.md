# EEA on WordPress

The EEA platform rebuilt as a WordPress plugin (`eea-core`) and theme (`eea`), in the same eight languages and with the same design as the Next.js version.

## Install

Needs WordPress 6.5+, PHP 8.1+ with the `intl` extension, and MySQL 8 or MariaDB 10.5+.

1. Copy `eea-core` to `wp-content/plugins/` and `eea-theme` to `wp-content/themes/eea`.
2. Activate the **EEA Core** plugin first, then the **EEA** theme. Activation creates the EEA tables and staff roles, adds the four olympiads (grades, dates and fees still empty, so the site shows "coming soon"), and sets permalinks to `/news/%postname%`.
3. Open **EEA → Settings** and fill in the contact details. Untick **Preview mode** only when you are ready to launch, because it keeps search engines away.
4. Under **Users**, give staff the **Competition Manager** or **Operations** role. Only administrators can change settings.

Building the CSS and JavaScript (only needed after editing templates): `bash build.sh` (uses Node via `npx`).

## Where things are

| Part | Where |
|---|---|
| Public pages (all eight languages) | `eea-theme/templates/*.php`, wording in `eea-core/data/i18n/public.{lang}.json` |
| Language in the address (`/fr/...`, English has none) | `eea-core/includes/routes.php`, `i18n.php` |
| Forms: contact, partnership, school sign-up, parent sign-up, result lookup | `eea-core/includes/forms.php` |
| Competitions, schools | `eea-core/includes/competitions.php`, `schools.php` |
| Staff screens (EEA menu in wp-admin) | `eea-core/admin/admin.php` |
| Audit log | `eea-core/includes/audit.php` |
| News | ordinary WordPress posts, written in wp-admin |

## Module checklist

Stage 1 — foundation (this release)

- [x] Theme with the EEA design, the 3D winners' stage on the home page, mobile menu
- [x] Every public page in English, Arabic (right-to-left), Malay, Turkish, Japanese, Dutch, French and Russian
- [x] International partnership page with the enquiry form and share images per language
- [x] Contact form; enquiries listed in wp-admin, partner enquiries labelled
- [x] Competitions edited in wp-admin with checks (grades, dates in the right order, unique code and address); only a Competition Manager or admin can publish
- [x] School sign-up → pending → staff approve, reject, suspend or reinstate; approval issues the school ID (e.g. `EEA-LAH-00101`)
- [x] Pending, rejected and suspended coordinators cannot sign in; suspension signs them out
- [x] Parent sign-up
- [x] Portal accounts are kept out of wp-admin
- [x] Audit log of sign-ins, approvals, competition and settings changes
- [x] Spam protection (hidden field, rate limits), nonces on every form, all input validated on the server
- [x] Sitemap with every language, hreflang, canonical links, structured data
- [x] Result lookup and certificate check pages work, but answer "no published result" / "no certificate found" until stage 4 adds results and certificates. Nothing is faked.

Stage 2 — families and schools: parent and school portals, Excel student import, registrations, manual payments, roll numbers
Stage 3 — exams: question bank with two-person approval, paper generator and print sets, timed online exam with autosave
Stage 4 — results: ranking and awards, second-person approval, certificates with QR and live verification, admit cards, staff two-step sign-in

Before launch, still needed outside the code:

- Native speakers should review the seven translations.
- A lawyer should review the privacy, terms and refund policies (they are marked as drafts on the site).

## Tests

`tests/e2e.py` (Python Playwright) runs against a local test site: pages in several languages, filters, the mobile menu, every form, school approval, sign-in blocking and competition editing. Set `EEA_WP_URL` and `EEA_WP_ADMIN_PASS`.
