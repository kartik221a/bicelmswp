# BICE LMS — WordPress Theme + Firebase Auth

Premium WordPress build for the BICE learning platform, designed in **Google Stitch**
(red `#C8102E` / black `#0A0A0A` / white, Sora + Inter) and implemented as a
custom theme on top of **Tutor LMS**, with **Firebase Authentication** for
sign-in / sign-up / password reset / Google login.

## Repo layout

```
wp-content/
├── themes/bice-lms/                 # The BICE custom theme (Stitch design system)
└── plugins/bice-firebase-auth/      # Firebase authentication plugin
```

`wp-local/` is a local development WordPress (not part of the deliverable).

## Requirements

| Component | Version |
|---|---|
| WordPress | 6.4+ (tested on 7.1.5) |
| PHP | 8.0+ |
| Tutor LMS (free) | 4.x |
| WooCommerce | 10.x (course monetization via WC products) |

## Installation

1. **Theme** — `wp-admin → Appearance → Themes → Add New → Upload` →
   `bice-lms.zip` → Activate.
2. **Plugins**
   - Install **Tutor LMS** and run its setup wizard
     (monetization: WooCommerce recommended).
   - Upload and activate `bice-firebase-auth.zip`.
3. **Pages**
   - `All Courses` page → set *Template* to **“BICE — Courses Catalog”** (slug `courses`).
   - Create a `Sign in` page → set *Template* to **“BICE — Sign In / Register (Firebase)”** (slug `sign-in`).
   - Menu *Settings → Reading*: the homepage renders automatically via `front-page.php`.
4. **Menus** — Appearance → Menus: assign your menu to *Primary*; footer columns use
   *Footer — Platform* and *Footer — Company* locations.
5. **Homepage content** — Appearance → Customize → *BICE Homepage*:
   hero eyebrow / headline (put the red word between `|pipes|`), subtext,
   hero image, stats numbers & labels, contact details.

## Firebase Authentication setup

1. Firebase console → *Project settings → General → Your apps* → Web app →
   copy the **Web API Key** and **Project ID**.
2. Paste them into *Settings → BICE Firebase Auth* (or define
   `BICE_FIREBASE_API_KEY` / `BICE_FIREBASE_PROJECT_ID` in `wp-config.php`).
3. Enable **Email/Password** (and **Google** if desired) under
   *Authentication → Sign-in method*.
4. Add your domain under *Authentication → Settings → Authorized domains*.

What you get:
- `POST /wp-json/bice-auth/v1/register` — Firebase signUp → WP user sync → auto login
- `POST /wp-json/bice-auth/v1/login` — Firebase signInWithPassword → auto login
- `POST /wp-json/bice-auth/v1/reset` — Firebase password reset email
- `POST /wp-json/bice-auth/v1/token` — verifies a Firebase ID token (RS256, Google
  x509 certs) — used by the Google sign-in button

WordPress users are created/synced automatically (subscriber role, Firebase UID
stored in `bice_firebase_uid`), so Tutor LMS enrollments keep working.

## Tutor LMS notes

- Course singles live under `/course/<slug>`; the designed catalog page is `/courses`.
- The theme restyles Tutor's dashboard (black sidebar, red active states), course
  pages, progress bars and checkout via `assets/css/tutor-overrides.css`.
- Courses use the WooCommerce monetization path: attach a simple product to each
  paid course (free courses need no product).

## Payments

Cashfree: install the Cashfree payment gateway for WooCommerce and enable it in
*WooCommerce → Settings → Payments*. Tutor's checkout inherits the gateway.
(Razorpay was intentionally excluded per project decision.)

## Security notes

- ID tokens verified server-side (RS256 + Google cert cache); `alg=none` rejected.
- `.env` / `wp-config.php` / `runtime/` are not committed.
- Never commit real Firebase keys — use `wp-config.php` constants on the server.
