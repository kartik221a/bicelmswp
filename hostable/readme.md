# BICE LMS — Hostinger Deployment Guide

This package turns a fresh Hostinger hosting plan into the complete BICE
Learning platform (WordPress + custom red/white/black theme + Tutor LMS +
Cashfree payments + Firebase authentication + protected video streaming).

The package has exactly three deliverables:

| File | What it is |
| --- | --- |
| `database.sql` | Full database dump: content, courses, lessons, pages, menus, users, plugin settings. Table prefix: `bwp_`. All 110 URLs are already set to the live domain `https://bice.annaadhya.com` — no search-replace needed. |
| `website.zip` | The complete WordPress install (core + custom theme + all plugins + media + secure video store). Extract directly inside `public_html`. |
| `readme.md` | This guide. |

Pre-configured accounts inside the database:

| Role | Login | Password |
| --- | --- | --- |
| Administrator | `Gourav` | already set (proper bcrypt hash) — sent privately in Discord; change it after first login |
| Demo student | `demo_student` | *(reset via Step 5 if you want to use it)* |

---

## 0. What you need before starting

1. A Hostinger hosting plan (Business/Premium or better) with an empty `public_html`.
2. A domain added to the hosting plan with **SSL enabled** — this package is pre-configured for `https://bice.annaadhya.com` (live).
3. Your Cashfree merchant **App ID** and **Secret Key** (test first: dashboard.cashfree.com → Development/Merchant dashboard).
4. A Firebase project (free Spark plan is enough) — see Step 9.

Total time: roughly 30–45 minutes.

---

## 1. MySQL database (already created)

The database exists on the Hostinger account and matches the package:

| Setting | Value |
| --- | --- |
| Host | `srv687.hstgr.io:3306` |
| Database | `u921418187_bice` |
| Username | `u921418187_bice` |
| Password | *(the one you set when creating it — needed in Step 4)* |

All of these are already written into `wp-config.php` except the password.
If you ever re-create the database, keep the user name identical to the DB
name (Hostinger convention) and update wp-config.php to match.

---

## 2. Import database.sql with phpMyAdmin

1. Open the database in **phpMyAdmin** (hPanel → Databases → Enter phpMyAdmin).
2. Tab **Import** → choose `database.sql` → **Import** (251 KB — well under every upload limit).
3. Verify: the table list shows ~70 tables, all prefixed `bwp_` (posts, users, wc_orders, tutor_*, bice_*).

> **If the database name/prefix differs** from `bwp_`, keep the prefix as-is:
> just make sure `wp-config.php` (Step 4) uses `$table_prefix = 'bwp_';` — this is already set.

---

## 3. Upload website.zip into public_html

1. hPanel → **Files → File Manager** → open `public_html`.
2. Delete any default files (`default.php`, `wp-config-sample.php` from other installs, etc.).
3. **Upload** `website.zip` (57 MB).
4. Right-click the zip → **Extract** → path: `public_html` (extract HERE — the zip already contains the correct structure: `index.php`, `wp-admin/`, `wp-content/`… at the top level).
5. Delete `website.zip` after extraction.

---

## 4. Configure wp-config.php (one fill)

1. In File Manager, right-click `wp-config.php` → **Edit**.
2. Only ONE thing to fill:
   - `DB_PASSWORD` — replace `EDIT_ME_PASTE_DB_PASSWORD` with the database password from Step 1 (keep the quotes). This is the only edit left in the whole file.
   - Everything else is already set: DB name/user/host (`srv687.hstgr.io:3306`), the 8 authentication keys & salts (unique values generated at build time — nothing to paste), `$table_prefix = 'bwp_';`, `WP_HOME`/`WP_SITEURL` = `https://bice.annaadhya.com`.
   - `BICE_FIREBASE_PROJECT_ID` and `BICE_FIREBASE_API_KEY` — from Step 9 (can be left empty until Firebase is ready; email/password login then falls back to the standard WordPress form).
3. Save. Do **not** change `$table_prefix = 'bwp_';`.

> Optional hardening: the salts are committed in this (public) repo. Once the
> site is live you can rotate them — generate a fresh block at
> <https://api.wordpress.org/secret-key/1.1/salt/> and paste it over the same
> 8 lines. This logs out all current sessions once.

---

## 5. First login (administrator)

The live domain is already baked into the package — the database (all 110 URL
references in posts, menus, media and settings) and `wp-config.php` both point
to `https://bice.annaadhya.com`, so **no search-and-replace is needed**.

> Only if you ever redeploy under a DIFFERENT domain: install the
> **Better Search Replace** plugin, replace `bice.annaadhya.com` with the new
> domain across all tables, and update `WP_HOME`/`WP_SITEURL` in wp-config.php.

**Login (works right after Step 4):**

1. Open `https://bice.annaadhya.com/wp-login.php` and log in as **Gourav** with the admin password sent to you in Discord — it is already baked into the database as a proper bcrypt hash, nothing to reset.
2. After first login: **Users → Profile** → set your own password, and update the profile email (currently `gourav@annaadhya.com`, a placeholder on your domain — change it to a real inbox you read; check **Settings → General → administration email address** too).
3. `demo_student` — reset its password in **Users** if you want to keep the demo account, or delete it once real students exist.

> Locked out someday? phpMyAdmin → `bwp_users` → edit `Gourav` → set
> `user_pass` to the MD5 of a temporary password (function `MD5`) → log in →
> set a real password in Profile (WordPress re-hashes it).

> Emails (password resets, order receipts) need SMTP: install **WP Mail SMTP** free
> plugin and connect any provider (Hostinger's own SMTP works).

---

## 6. Permalinks & caching

1. WP Admin → **Settings → Permalinks** → "Post name" is already selected → click **Save Changes** once (flushes rewrite rules).
2. hPanel → LiteSpeed/Cache settings: enable **LiteSpeed Cache** plugin (pre-installed on Hostinger WP plans) with page cache ON and cache logged-in users OFF.
3. Test: homepage, `/courses/`, `/course/advanced-microsoft-excel/`, `/sign-in/`.

---

## 7. Connect Cashfree payments

1. WP Admin → **WooCommerce → Settings → Payments** (or Payments in the sidebar):
   - **Cashfree Payments** → toggle **Enable**.
   - **Manage** → paste **App ID** and **Secret Key** from Cashfree dashboard.
   - **Mode:** keep **Sandbox = yes** for the first test purchase, switch to `no` (production) after.
   - Save.
2. In the **Cashfree merchant dashboard** → Payment pages / Webhooks → add the webhook endpoint:
   `https://bice.annaadhya.com/?wc-api=wc_cashfree` (the plugin registers this return/notify handler — check the exact URL shown in the plugin settings page).
3. Test a real ₹1 purchase of "Advanced Microsoft Excel" in Sandbox:
   - Buy from the course page → Cashfree checkout (UPI/card/netbanking all available) → pay → order completes.
   - WP Admin → WooCommerce → Orders: status `processing`/`completed`.
   - **Settings → BICE LMS** → the Payment audit trail shows `order_processing → enrol_created_verified`.
   - Log in as that student → Dashboard → course unlocked → video plays.
4. Refund the test payment in Cashfree dashboard → the enrolment is revoked automatically (`enrol_revoked` in the audit trail).

> A student gets course access ONLY when Cashfree's server-side verification
> marks the order paid. Opening a "success" page in the browser grants nothing.

---

## 8. Protected video library (admin how-to)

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

## 9. Connect Firebase authentication

1. console.firebase.google.com → **Add project** (e.g. `bice-lms`) → skip Analytics if you like.
2. **Build → Authentication → Get started**:
   - Enable **Email/Password**.
   - Enable **Google** sign-in (set support email).
3. **Project settings → General → Your apps → Web app (`</>`)** → register (no hosting needed) → copy the config values:
   - `apiKey` → `BICE_FIREBASE_API_KEY` in wp-config.php
   - `projectId` → `BICE_FIREBASE_PROJECT_ID`
   - (authDomain is derived automatically)
4. **Authentication → Settings → Authorized domains** → add `bice.annaadhya.com`.
5. Done — the BICE sign-in page (`/sign-in/`) now uses Firebase for
   email/password, Google sign-in and password reset. Every Firebase login is
   verified server-side (RS256 JWT against Google's public keys) and synced to
   a WordPress user with the `subscriber` role, so enrolments and payments
   keep working together.
6. Optional hardening: enable **Email enumeration protection** (default on) and set an email-verification template under **Templates**.

---

## 10. Post-deployment checklist

- [ ] Homepage, catalog, course page render in the red/white/black theme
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
| "Error establishing a database connection" | wp-config.php `DB_PASSWORD` wrong (name/user/host are pre-filled) — re-check the DB password; host must be `srv687.hstgr.io:3306`. |
| Blank page after import | Edit wp-config → set `WP_DEBUG true` temporarily; usually a wrong `$table_prefix` (must be `bwp_`). |
| Homepage works but inner pages 404 | Settings → Permalinks → Save (rewrite flush); confirm `.htaccess` exists in `public_html`. |
| Course price shows ₹0 / Free | Course → edit → "Price type" is `paid` and linked product has the price; check `_tutor_course_product_id` meta. |
| Videos 403 for enrolled students | WordPress → Settings → BICE LMS shows the status panel; if rewrites were lost, Settings → Permalinks → Save; confirm `wp-content/bice-secure-media/.htaccess` exists. |
| Firebase login "Firebase is not configured" | `BICE_FIREBASE_API_KEY`/`PROJECT_ID` empty in wp-config.php. |
| Cashfree payment completes but no enrolment | Cashfree webhook/notify URL wrong, or order stuck at `pending`. WooCommerce → Orders → check the order; run **Settings → BICE LMS → Repair enrolments** (idempotent). |
| Emails not arriving | Install WP Mail SMTP (Hostinger SMTP: `smtp.hostinger.com`, port 465). |
| Admin bar/dashboard slow on shared hosting | Enable LiteSpeed Cache object cache; the platform needs ≥256 MB PHP memory (wp-config sets 512M). |

---

## What is inside website.zip

- WordPress 6.x core (vanilla, no jailbreak edits)
- `wp-content/themes/bice-lms` — the custom BICE theme (red/white/black Stitch design system: Sora + Inter, #C8102E / #0A0A0A / #FFFFFF)
- `wp-content/plugins/bice-core` — custom engine: verified-payment enrolment, protected streaming, resource guard, certificates, audit trail, hardening
- `wp-content/plugins/bice-firebase-auth` — custom Firebase authentication (JWT server verification, Google sign-in, user sync)
- `wp-content/plugins/tutor` — Tutor LMS free 4.2.3 (GPL, bundled)
- `wp-content/plugins/woocommerce` — WooCommerce 11.3.1 (GPL, bundled)
- `wp-content/plugins/cashfree` — Cashfree Payments 4.8.1 (GPLv3, bundled)
- `wp-content/bice-secure-media/` — protected video + resource store (deny-all)
- `wp-content/uploads/` — demo media

License note: all bundled third-party plugins are GPL-licensed and legal to
redistribute. Keep their update channels active (WP Admin → Updates).
