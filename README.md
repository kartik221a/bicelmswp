# BICE LMS - WordPress Learning Platform

A complete, production-ready online learning platform for BICE (Excel, Power Query, Power BI, Data Analysis courses), built on WordPress + Elementor + Tutor LMS + WooCommerce with Indian payments (Razorpay) and Firebase Authentication.

## Repository structure

```
bicelmswp/
├── wp-content/
│   ├── themes/
│   │   └── bice-lms/            Custom premium theme (design system, course pages, Tutor overrides)
│   └── plugins/
│       └── bice-lms-core/       Custom platform plugin:
│                                  - Firebase Authentication bridge (server-side JWT verification)
│                                  - Protected video streaming (signed URLs + enrolment checks)
│                                  - Learning resources with purchase-gated downloads
│                                  - WooCommerce <-> Tutor enrolment verification & repair
│                                  - Certificates, wishlist, notifications
│                                  - Admin analytics + payment audit log
│                                  - Security hardening
├── docs/
│   ├── ARCHITECTURE.md          System design and data flow
│   ├── DESIGN-SYSTEM.md         Brand tokens, typography, components
│   ├── SECURITY-MODEL.md        Video protection + threat model (honest limitations)
│   └── PLUGINS.md               Third-party plugin list + licensing
├── hostable/
│   ├── database.sql             Deployment-ready MySQL dump (phpMyAdmin import)
│   ├── website.zip              Complete deployment package (upload to public_html)
│   └── DEPLOYMENT.md            Step-by-step Hostinger deployment guide
└── .gitignore
```

## Technology stack (fixed by requirements)

| Layer | Technology |
| --- | --- |
| CMS | WordPress |
| Page building | Elementor (marketing pages) |
| LMS engine | Tutor LMS (free) |
| Payments | WooCommerce + Razorpay for WooCommerce (UPI/cards/net banking, INR) |
| Auth | Firebase Authentication (email/password + Google) synced to WordPress users |
| Database | MySQL / MariaDB (utf8mb4) |
| Hosting | Hostinger |

## Security model (summary)

- Videos live outside the public web root (`wp-content/bice-secure-media/videos`, deny-all `.htaccess`) and stream ONLY through `/bice-stream/` which verifies: logged-in session + short-lived HMAC token bound to (user, lesson) + Tutor enrolment.
- Signed tokens cannot be shared: they are bound to the user id and expire in 10 minutes.
- Course enrolment is granted ONLY by verified WooCommerce orders (Razorpay server-side callbacks). Opening a payment-success page grants nothing.
- Firebase ID tokens are verified server-side (RS256 via Google public certs: signature, issuer, audience, expiry) before any WordPress session is created.
- Resources (PDF notes, practice files) download through `/bice-download/` with the same verification model.

See `docs/SECURITY-MODEL.md` for the full threat model and honest limitations.

## Development

Local development runs WordPress in a sandbox (see `scripts/` in the project workspace):

```bash
scripts/setup-runtime.sh      # PHP 8.4 + MariaDB 11.4 (user-space, no root)
scripts/dev-up.sh             # start MariaDB + create database
scripts/setup-wordpress.sh    # download WP core + plugins
scripts/dev-server.sh         # start PHP dev server on :8080
scripts/seed-content.sh       # demo courses, pages, menus
scripts/test-firebase-auth.php            # auth verification test suite
scripts/test-enrolment-streaming.php      # order -> enrolment -> access test
scripts/test-http-security.sh             # streaming security tests (curl)
```

## Deployment

See `hostable/DEPLOYMENT.md`. In short: create a MySQL database on Hostinger, import `database.sql` via phpMyAdmin, upload + extract `website.zip` into `public_html`, configure `wp-config.php` (database + Firebase public config), add Razorpay keys in WooCommerce settings, and configure the two secure-media deny rules.

## Licence

Custom theme and plugin code: GPL-2.0-or-later (WordPress compatible). Third-party plugins are bundled/installed under their own GPL-compatible licences - see `docs/PLUGINS.md`.
