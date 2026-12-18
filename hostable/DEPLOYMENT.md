# BICE LMS — Hostinger Deployment Guide

This package turns a fresh Hostinger hosting plan into the complete BICE
Learning platform (WordPress + custom red/white/black theme + Tutor LMS +
Cashfree payments + Firebase authentication + protected video streaming).

The package has exactly three deliverables:

| File | What it is |
| --- | --- |
| `database.sql` | Full database dump: content, courses, lessons, pages, menus, users, plugin settings. Table prefix: `bwp_`. All 108 URLs are already pointed at `https://bice.annaadhya.com` — no search-replace needed unless you deploy under a different domain. |
| `website.zip` | The complete WordPress install (core + custom theme + all plugins + media + secure video store) **plus `elementor-kit/` (the 3D animated homepage template) and `tools/` (CLI search-replace script)**. Extract directly inside `public_html`. |
| `DEPLOYMENT.md` | This guide. |

Pre-configured accounts inside the database:

| Role | Login | Password |
| --- | --- | --- |
| Administrator | `Gourav` (gourav@annaadhya.com) | the admin password you set for Gourav (reset in Step 5 if forgotten) |
| Demo student | `demo_student` | *(reset in Step 5 too — or delete it)* |

---

## 0. What you need before starting

1. A Hostinger hosting plan (Business/Premium or better) with an empty `public_html`.
2. A domain (e.g. `bicelearning.in`) added to the hosting plan, **SSL enabled**.
3. Your Cashfree merchant **App ID** and **Secret Key** (test first: dashboard.cashfree.com → Development/Merchant dashboard).
4. A Firebase project (free Spark plan is enough) — see Step 10.

Total time: roughly 30–45 minutes.

---

## 1. Create the MySQL database

1. Hostinger hPanel → **Websites → Manage → Databases → Management** (or the standalone *MySQL Databases* panel).
2. Create a database:
   - **Database name:** `bice` (Hostinger prepends your account prefix — on this account it becomes `u921418187_bice`, which is already pre-filled in wp-config.php).
   - **Username:** `bice` (full name with prefix: `u921418187_bice` — also pre-filled).
   - **Password:** generate a strong one and save it.
3. On this account the host is `srv687.hstgr.io:3306` — wp-config.php already ships with it.

---

## 2. Import database.sql with phpMyAdmin

1. Open the database in **phpMyAdmin** (hPanel → Databases → Enter phpMyAdmin).
2. Tab **Import** → choose `database.sql` → **Import** (256 KB — well under every upload limit).
3. Verify: the table list shows ~70 tables, all prefixed `bwp_` (posts, users, wc_orders, tutor_*, bice_*).

> **If the database name/prefix differs** from `bwp_`, keep the prefix as-is:
> just make sure `wp-config.php` (Step 4) uses `$table_prefix = 'bwp_';` — this is already set.

---

## 3. Upload website.zip into public_html

1. hPanel → **Files → File Manager** → open `public_html`.
2. Delete any default files (`default.php`, `wp-config-sample.php` from other installs, etc.).
3. **Upload** `website.zip` (57 MB).
4. Right-click the zip → **Extract** → path: `public_html` (extract HERE — the zip already contains the correct structure: `index.php`, `wp-admin/`, `wp-content/`… at the top level).
5. Confirm the two bundled helper folders landed in `public_html`: `elementor-kit/` (Step 7) and `tools/` (Step 5). Both carry `index.php` guards against directory listing; `tools/search-replace.php` is CLI-only and refuses to run over HTTP.
6. Delete `website.zip` after extraction.

> **Re-deploying over an existing install?** Hostinger's extractor SKIPS
> files that already exist, so an over-extract would keep the OLD theme. To
> update: first delete `wp-content/themes/bice-lms` (the only folder that
> changes), then extract — your uploads, database and wp-config.php stay
> untouched. Afterwards purge LiteSpeed Cache in wp-admin if pages look
> stale.

---

## 4. Configure wp-config.php

1. In File Manager, right-click `wp-config.php` → **Edit**.
2. Almost everything is pre-filled — only fill what is marked `EDIT ME`:
   - `DB_PASSWORD` — the database password from Step 1 (name `u921418187_bice`, user and host `srv687.hstgr.io:3306` are already set).
   - `BICE_FIREBASE_PROJECT_ID` and `BICE_FIREBASE_API_KEY` — from Step 10 (can stay empty until Firebase is ready; email/password login then falls back to the standard WordPress form).
   - The salts block and `WP_HOME` / `WP_SITEURL` (`https://bice.annaadhya.com`) are already baked in — touch them only if the domain changes.
3. Save. Do **not** change `$table_prefix = 'bwp_';`.

---

## 5. Passwords & (only if needed) domain search-replace

**Domain:** the dump already points everything at `https://bice.annaadhya.com`
(108 references), so no search-replace is needed. Only if you deploy under a
different domain: update `WP_HOME` / `WP_SITEURL` in wp-config.php first, then
replace the old domain serialization-safe — easiest over SSH (Hostinger
Business+), from `public_html`:

```bash
wp search-replace 'https://bice.annaadhya.com' 'https://your-new-domain.com' --all-tables
```

A CLI-only helper ships in the zip at `tools/search-replace.php`
(`wp eval-file tools/search-replace.php` — it reads the domain from `WP_HOME`
and refuses to run over HTTP). No SSH? Use the **Better Search Replace**
plugin instead: search `bice.annaadhya.com`, replace with the new domain,
select all tables, dry-run first, then delete the plugin afterwards.

**Passwords (do this right after first login):**

1. Log in at `https://bice.annaadhya.com/wp-login.php` as **Gourav** with the
   admin password you chose. Forgotten it? **hPanel → Databases → phpMyAdmin
   → `bwp_users`** → edit the `Gourav` row → set `user_pass` to a new value
   with function **MD5** (temporary) → log in → **Users → Profile** → set a
   real password (WordPress re-hashes it).
2. Reset or delete `demo_student` the same way once real students exist.

> Emails (password resets, order receipts) need SMTP: install **WP Mail SMTP** free
> plugin and connect any provider (Hostinger's own SMTP works).

---

## 6. Permalinks & caching

1. WP Admin → **Settings → Permalinks** → "Post name" is already selected → click **Save Changes** once (flushes rewrite rules).
2. hPanel → LiteSpeed/Cache settings: enable **LiteSpeed Cache** plugin (pre-installed on Hostinger WP plans) with page cache ON and cache logged-in users OFF.
3. Test: homepage, `/courses/`, `/course/advanced-microsoft-excel/`, `/sign-in/`.

---

## 7. The 3D design system — automatic on every page, zero steps

The theme (v1.1.0) ships the animated React-Bits-style 3D homepage built in
via `front-page.php` + `template-parts/home/`: brand preloader, gradient
scroll progress, Three.js 3D hero (vendored locally, no CDN), count-up
stats, marquee ticker, spotlight course cards, bento grid, wave divider,
testimonials, starfield band, CTA, FAQ accordion and cursor glow. It renders
the moment the site is up — **no Elementor, no template import, nothing
manual**.

Editing the sections: open
`wp-content/themes/bice-lms/template-parts/home/*.php` in File Manager —
every editable spot is marked `✏️ EDIT` (headline, stats, prices, course
links, FAQ, testimonials).

Optional Elementor route: `elementor-kit/bice-home-v3.json` reproduces the
same 13 sections as an importable Elementor template (visual editing in the
page builder). Only use it if you want the Elementor workflow; the live
design preview is at `https://bice.annaadhya.com/elementor-kit/preview.html`
and the component guide at `elementor-kit/README.md`.

---

## 8. Connect Cashfree payments

1. WP Admin → **WooCommerce → Settings → Payments** (or Payments in the sidebar):
   - **Cashfree Payments** → toggle **Enable**.
   - **Manage** → paste **App ID** and **Secret Key** from Cashfree dashboard.
   - **Mode:** keep **Sandbox = yes** for the first test purchase, switch to `no` (production) after.
   - Save.
2. In the **Cashfree merchant dashboard** → Payment pages / Webhooks → add the webhook endpoint:
   `https://yourdomain.com/?wc-api=wc_cashfree` (the plugin registers this return/notify handler — check the exact URL shown in the plugin settings page).
3. Test a real ₹1 purchase of "Advanced Microsoft Excel" in Sandbox:
   - Buy from the course page → Cashfree checkout (UPI/card/netbanking all available) → pay → order completes.
   - WP Admin → WooCommerce → Orders: status `processing`/`completed`.
   - **Settings → BICE LMS** → the Payment audit trail shows `order_processing → enrol_created_verified`.
   - Log in as that student → Dashboard → course unlocked → video plays.
4. Refund the test payment in Cashfree dashboard → the enrolment is revoked automatically (`enrol_revoked` in the audit trail).

> A student gets course access ONLY when Cashfree's server-side verification
> marks the order paid. Opening a "success" page in the browser grants nothing.

---

## 9. Protected video library (admin how-to)

Videos and study materials live in `wp-content/bice-secure-media/` (deny-all —
direct URLs return 403). Delivery happens only through signed, 10-minute,
user-bound links from `/bice-stream/` and `/bice-download/`.

**Upload content:** WP Admin → **Settings → BICE LMS** → "Secure media — upload":

- **Protected videos**: upload MP4/WebM (up to 512 MB). File name without
  extension = the video id (e.g. `v1.mp4` → id `v1`).
- **Resources**: PDF/XLSX/CSV/DOCX/PPTX/ZIP (up to 50 MB) — notes, cheat
  sheets, practice files.

**Attach a video to a lesson:** edit the lesson → add custom field
`_bice_video_id` = the video id, plus `_bice_video_duration_sec` (seconds).
The BICE player replaces the default one automatically: download button
hidden, right-click disabled, per-student email watermark, resume tracking,
and playback only for enrolled students.

**Attach resources:** lesson custom field `_bice_resources` (JSON):
```json
[{"id":"r1","label":"Excel shortcuts cheat sheet (PDF)","file":"r1-excel-shortcuts.pdf"}]
```

**Upload very large videos?** Use Hostinger File Manager (SSH `curl -T` also
works) and drop the file straight into `wp-content/bice-secure-media/videos/`.

**Honest limitation note:** browser-delivered video can never be made
unconditionally un-recordable. This stack implements the strongest practical
protection (no public URLs, deny-all storage, session+enrolment checks on
every byte, short-lived signed tokens, watermarking, no-download controls).
It reliably stops casual sharing and hotlinking; a determined user with
screen-recording software can still capture playback — this is the industry
standard for self-hosted LMS on shared hosting (DRM/HLS signing would require
a paid CDN/Vimeo/Bunny-level service).

---

## 10. Connect Firebase authentication

1. console.firebase.google.com → **Add project** (e.g. `bice-lms`) → skip Analytics if you like.
2. **Build → Authentication → Get started**:
   - Enable **Email/Password**.
   - Enable **Google** sign-in (set support email).
3. **Project settings → General → Your apps → Web app (`</>`)** → register (no hosting needed) → copy the config values:
   - `apiKey` → `BICE_FIREBASE_API_KEY` in wp-config.php
   - `projectId` → `BICE_FIREBASE_PROJECT_ID`
   - (authDomain is derived automatically)
4. **Authentication → Settings → Authorized domains** → add your domain (`yourdomain.com`).
5. Done — the BICE sign-in page (`/sign-in/`) now uses Firebase for
   email/password, Google sign-in and password reset. Every Firebase login is
   verified server-side (RS256 JWT against Google's public keys) and synced to
   a WordPress user with the `subscriber` role, so enrolments and payments
   keep working together.
6. Optional hardening: enable **Email enumeration protection** (default on) and set an email-verification template under **Templates**.
7. **Email verification is automatic (plugin v1.1.0+):** every email/password signup receives a "Verify your email" message from Firebase (sent by Firebase itself, from a `noreply@` address — tell students to check spam). Signing in with an unverified email returns a friendly notice **and re-sends the link**, so a lost email self-heals on the next sign-in attempt. Google sign-ins carry a verified address and skip the gate. After clicking the email's "Continue" button the student lands back on `/sign-in/`.
8. **Confirming the deployed plugin version (v1.1.1+):** view the source of `/sign-in/` (Ctrl+U) and look for the `<!-- BICE Firebase Auth v... -->` comment — that is the version actually running on the server. The same version is shown under **wp-admin → Settings → BICE Firebase Auth**. If a mail outage ever disables the verification gate (safety fallback admits students without verification), that settings page shows a warning with the exact Firebase error; the notice clears itself on the next successful send.

---

## 11. Post-deployment checklist

- [ ] Homepage, catalog, course page render in the red/white/black theme
- [ ] 3D homepage (Three.js hero, marquee, bento, waves) renders automatically on `/` (theme v1.1.0)
- [ ] `/sign-in/` shows the BICE auth screen; register a test user (Firebase)
- [ ] Buy the paid course with Cashfree **Sandbox** → order completed → enrolment logged
- [ ] Student dashboard shows the course; video plays with the watermark; `Lesson downloads` shows the PDF
- [ ] Log out → `/bice-stream/?lesson=…` returns 401; direct video URL returns 403
- [ ] Refund in Cashfree sandbox → access revoked on next visit
- [ ] Free course enrolment works without payment
- [ ] Complete a course (Mark as complete on every lesson) → **My certificates** on the dashboard → certificate page opens with the code
- [ ] Mobile: homepage + learning page look right at 390px width
- [ ] Switch Cashfree to production keys and enable the gateway
- [ ] WP Mail SMTP configured; password-reset email delivers

---

## Troubleshooting

| Symptom | Fix |
| --- | --- |
| HTTP 500 / "This page isn't working" after deploy | Visit `/wp-content/bice-diag.php?run=bice` — a plain-text report pinpoints the broken layer (PHP version, wp-config syntax/BOM/smart quotes, DB connect, table prefix, siteurl, active theme). Remove the file afterwards with `?run=bice&delete=1`. |
| "Error establishing a database connection" | wp-config.php DB_NAME/USER/PASSWORD wrong; use the FULL prefixed names from hPanel. |
| Blank page after import | Edit wp-config → set `WP_DEBUG true` temporarily; usually a missing salt block or wrong `$table_prefix`. |
| Homepage works but inner pages 404 | Settings → Permalinks → Save (rewrite flush); confirm `.htaccess` exists in `public_html`. |
| Course price shows ₹0 / Free | Course → edit → "Price type" is `paid` and linked product has the price; check `_tutor_course_product_id` meta. |
| Videos 403 for enrolled students | WordPress → Settings → BICE LMS shows the status panel; if rewrites were lost, Settings → Permalinks → Save; confirm `wp-content/bice-secure-media/.htaccess` exists. |
| Firebase login "Firebase is not configured" | `BICE_FIREBASE_API_KEY`/`PROJECT_ID` empty in wp-config.php. |
| "Please verify your email before signing in" at login | Expected for unverified email/password accounts. The verification link was (re-)sent automatically — check inbox AND spam; then sign in again. |
| Updated the site but behavior/versions look old | Hostinger's extractor SKIPS files that already exist — an over-extract keeps the old plugin. Delete the folder first (`wp-content/plugins/bice-firebase-auth` for auth updates, `wp-content/themes/bice-lms` for theme updates), then extract. Verify with the version comment in the `/sign-in/` page source. |
| Cashfree payment completes but no enrolment | Cashfree webhook/notify URL wrong, or order stuck at `pending`. WooCommerce → Orders → check the order; run **Settings → BICE LMS → Repair enrolments** (idempotent). |
| Emails not arriving | Install WP Mail SMTP (Hostinger SMTP: `smtp.hostinger.com`, port 465). |
| Admin bar/dashboard slow on shared hosting | Enable LiteSpeed Cache object cache; the platform needs ≥256 MB PHP memory (wp-config sets 512M). |

---

## What is inside website.zip

- WordPress 6.x core (vanilla, no jailbreak edits)
- `wp-content/themes/bice-lms` v1.4.0 — the custom BICE theme (red/white/black Stitch design system: Sora + Inter, #C8102E / #0A0A0A / #FFFFFF) **with the full 3D design system built in: 3D homepage (`front-page.php` + `template-parts/home/`) AND the same design on courses catalog, sign-in, 404, blog and all content pages (`bz-pages.css` + `bz-shared.js` + `inc/bz-components.php`) — plus dark-glass sticky navbar site-wide, no gap above the footer, and the Privacy Policy page auto-published by the theme (`inc/content-pages.php`, runs once on first load; footer link `/privacy-policy` works out of the box), and the FAQ page force-rendered through a dedicated animated accordion template (`page-templates/page-faq.php` auto-applied to `/faq` — single-open, +/- chips, ignores the legacy DB markup) (Step 7)**
- `wp-content/plugins/bice-core` — custom engine: verified-payment enrolment, protected streaming, resource guard, certificates, audit trail, hardening
- `wp-content/plugins/bice-firebase-auth` v1.1.1 — custom Firebase authentication (JWT server verification, Google sign-in, user sync, email-verification gate with auto-resend for email/password signups, version fingerprint + mail-failure visibility in wp-admin)
- `wp-content/plugins/tutor` — Tutor LMS free 4.2.3 (GPL, bundled)
- `wp-content/plugins/woocommerce` — WooCommerce 11.3.1 (GPL, bundled)
- `wp-content/plugins/cashfree` — Cashfree Payments 4.8.1 (GPLv3, bundled)
- `wp-content/bice-secure-media/` — protected video + resource store (deny-all)
- `wp-content/bice-diag.php` — one-shot server diagnostic (inert until visited with `?run=bice`; prints pass/fail states only, never credentials; self-deletes via `&delete=1`)
- `wp-content/uploads/` — demo media
- `elementor-kit/` — optional Elementor template (`bice-home-v3.json`) + 13 component snippets + live preview for visually editing the same homepage sections
- `tools/` — CLI-only `search-replace.php` for future domain changes (Step 5)

License note: all bundled third-party plugins are GPL-licensed and legal to
redistribute. Keep their update channels active (WP Admin → Updates).
