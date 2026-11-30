# BICE LMS - Architecture

## 1. Stack overview

```
┌─────────────────────────────────────────────────────────────┐
│                        Browser                              │
│  Elementor pages  ·  Tutor learning area  ·  Firebase SDK   │
│  bice-auth.js (login modal)  ·  bice-player.js (video)      │
└───────────────┬─────────────────────────────────────────────┘
                │ HTTPS
┌───────────────▼─────────────────────────────────────────────┐
│              WordPress (Hostinger, LiteSpeed)               │
│                                                             │
│  Theme: bice-lms                                            │
│    - Design system (assets/css/main.css)                    │
│    - Course landing/catalogue (tutor/ overrides)            │
│    - Learning-area override (secure video slot)             │
│                                                             │
│  Plugin: bice-lms-core                                      │
│    ├─ BICE_Firebase_Auth   REST /bice/v1/auth/login         │
│    ├─ BICE_Video_Guard     /bice-stream/  + /bice-download/ │
│    ├─ BICE_Resources       secure resource registry         │
│    ├─ BICE_Enrolment       WooCommerce ↔ Tutor bridge       │
│    ├─ BICE_Extras          certificates/wishlist/analytics  │
│    └─ BICE_Security        headers, rate limits, hardening  │
│                                                             │
│  Tutor LMS  ·  WooCommerce  ·  Razorpay  ·  Elementor       │
└───────────────┬─────────────────────────────────────────────┘
                │
        MySQL (bwp_ prefix)  +  secure media dir (outside uploads)
```

## 2. Authentication flow (Firebase → WordPress)

1. Front-end loads Firebase JS SDK (compat 10.x) with the PUBLIC web config
   (defined in wp-config as `BICE_FIREBASE_API_KEY` / `BICE_FIREBASE_PROJECT_ID`).
2. User signs in (email/password, Google popup) or resets password via Firebase.
3. JS posts the Firebase ID token to `POST /wp-json/bice/v1/auth/login`.
4. Server verifies the JWT itself:
   - RS256 signature against Google x509 certs (cached 1h),
   - `aud` == project id, `iss` == securetoken.google.com/<project>,
   - `exp`/`iat`/`auth_time` sanity, `sub` required.
5. User resolution: meta `bice_firebase_uid` → verified email → create subscriber.
6. `wp_set_auth_cookie()` creates the WordPress session; profile photo/name sync.

Fail-closed design: any verification failure returns 401 and no session exists.
Rate limit: 15 attempts / 5 min / IP.

## 3. Enrolment and payments (Razorpay via WooCommerce)

- Courses priced in INR; paid course = WooCommerce product linked via course meta
  `_tutor_course_product_id` (Tutor 4.x native linkage).
- Checkout uses WooCommerce (Razorpay gateway: UPI, cards, net banking).
- Razorpay plugin performs server-side webhook signature verification; WooCommerce
  order status updates only from verified gateway events.
- On `processing`/`completed` order: Tutor's native integration enrolls the student
  (enrollment post type `tutor_enrolled`, status pending → completed).
- `BICE_Enrolment` adds: audit log (bwp_bice_payment_log), idempotent verification
  (direct DB reads, bypassing Tutor's request cache), hourly repair sweep, refund
  revocation.
- Free courses enroll directly via `EnrollmentModel::do_enroll()`.
- Guest checkout disabled: orders must belong to accounts (enrolment requires users).

## 4. Protected video delivery

Storage: `wp-content/bice-secure-media/videos/` (deny-all `.htaccess`, no public URL).
Registry: option `bice_video_registry` (id → file, size, name). Lessons reference
`v1`, `v2`... via meta `_bice_video_id`.

Playback:
1. Lesson page renders → `BICE_Video_Guard::playback_url()` mints a token:
   HMAC(secret, action|lesson|user|exp|nonce)[:32] - expires in 10 minutes.
2. `<video src="/bice-stream/?lesson=20&t=TOKEN">`.
3. Endpoint gate (template_redirect, normal cookie auth):
   - logged-in? (401 otherwise)
   - same-site referer (403 on foreign hotlink)
   - token valid + not expired + user match (403 otherwise)
   - enrolment via direct DB check (403 otherwise)
4. `serve_file_with_range()` streams with HTTP Range support (206 partial content),
   `Accept-Ranges`, no-store caching, `Content-Disposition: inline`.

Player: custom controls (no download, no PiP, no context menu, nodownload
controlsList), resume position saved server-side every 10 s (bice/v1/progress),
per-student watermark overlay (name + masked email).

Downloads (notes/resources): same pattern via `/bice-download/` with
`Content-Disposition: attachment`, enrolment-gated, but intentionally NOT blocked
- resources are meant to be downloadable.

## 5. Certificates

Tutor LMS free has no certificates, so `BICE_Extras` issues them: hook
`tutor_course_complete_after` → record (bwp_bice_certificates: user, course,
verification code, completed_at). Public verification page
`/certificate/<code>` renders a printable, verifiable certificate.

## 6. Data model additions

| Object | Storage |
| --- | --- |
| Secure videos | option `bice_video_registry` + files in secure dir |
| Resources | option `bice_resource_registry` + files in secure dir |
| Watch progress | user meta `bice_watch_progress` (lesson → position/duration) |
| Wishlist | user meta `bice_wishlist` (course ids) |
| Notifications | user meta `bice_notifications` |
| Payment audit | table `bwp_bice_payment_log` |
| Certificates | table `bwp_bice_certificates` |
| Firebase uid | user meta `bice_firebase_uid`, `bice_photo_url`, `bice_email_verified` |
| Signing secret | option `bice_signing_secret` (auto-generated) |

## 7. Customisation points

- Design tokens: `bice-lms/assets/css/main.css` (`:root` variables).
- Homepage content: Elementor page + `front-page.php` fallback.
- Testimonials: option `bice_home_testimonials` (admin-manageable).
- Login redirect: filter `bice_login_redirect`.
- Firebase config: filter `bice_firebase_config` (overrides wp-config defines).
