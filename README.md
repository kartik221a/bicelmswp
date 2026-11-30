# BICE LMS — WordPress Online Learning Platform

Production-ready WordPress LMS for the BICE coaching institute: premium
red/white/black design (Google Stitch design system, `#C8102E` / `#0A0A0A` /
white, Sora + Inter), **Tutor LMS** course engine, **WooCommerce + Cashfree**
payments (UPI / cards / netbanking), **Firebase Authentication** (email +
Google sign-in) and a **protected video learning system** with signed
short-lived playback tokens.

```
Purchase → Cashfree (verified server-side) → WooCommerce order
         → BICE Core enrolment engine (idempotent + audited)
         → Tutor LMS enrolment → signed 10-min, session-bound playback URL
         → /bice-stream/ endpoint → per-student watermark, no download
```

## Repository layout

```
hostable/                          ← DEPLOYMENT PACKAGE (Hostinger-ready)
├── database.sql                   ← full DB dump (prefix bwp_, live domain bice.annaadhya.com baked in)
├── website.zip                    ← complete WordPress + theme + all plugins (wp-config pre-set for bice.annaadhya.com)
└── readme.md                      ← step-by-step Hostinger guide

wp-local/wp-content/
├── themes/bice-lms/               ← custom BICE theme (Stitch design system)
├── plugins/bice-core/             ← enrolment + streaming + resources + certs + hardening
├── plugins/bice-firebase-auth/    ← Firebase auth (server-verified JWT)
└── plugins/{tutor,woocommerce,cashfree}/  ← third-party (GPL) engines

scripts/                           ← local dev + test tooling
├── dev-up.sh / dev-server.sh      ← MariaDB + PHP server bootstrap
├── seed-content.php               ← demo courses/curricula/media
├── test-e2e-v2.php                ← order → enrolment → refund e2e
├── test-enrolment-streaming.php   ← token security suite
├── test-http-security.sh          ← 16 HTTP checks (401/403/206/…)
└── test-firebase-auth.php         ← JWT verification suite
```

## Security model (video + resources)

- Storage is deny-all (`wp-content/bice-secure-media/`, `.htaccess`).
- Delivery only via `/bice-stream/` and `/bice-download/`:
  1. authenticated session (401 anonymous),
  2. HMAC-signed token bound to scope + lesson + session user + expiry (403),
  3. verified Tutor enrolment into the owning course (403),
  4. per-user rate limiting (429).
- Payments grant access ONLY from WooCommerce `processing`/`completed`
  (gateway-verified) states; refunds/cancellations revoke enrolment.
- Every payment state change lands in the `bwp_bice_payment_log` audit table
  (visible in Settings → BICE LMS).
- Honest limitation: browser video cannot be made screen-record-proof — this
  stack implements the strongest practical self-hosted protection.

## Quick start (local)

```bash
bash scripts/dev-up.sh          # MariaDB + PHP 8.4
bash scripts/dev-server.sh      # http://127.0.0.1:8080
wp eval-file scripts/seed-content.php   # demo courses (idempotent)
```

## Deployment

See **`hostable/readme.md`** — hPanel database → import `database.sql` →
upload `website.zip` into `public_html` → paste the DB password in
wp-config.php (name/user/host and the 8 authentication salts are pre-baked;
that is the only edit left) → log in as `Gourav` → connect Cashfree +
Firebase. The live domain `https://bice.annaadhya.com` is already baked into
the dump and wp-config — no search-replace needed. ~30 minutes end to end.
