# BICE LMS - Security Model

## Principles

1. Server-side verification for everything that grants access or money.
2. Short-lived, user-bound credentials for any protected content delivery.
3. Fail closed: ambiguous requests get 401/403, never content.
4. Honest limitations documented (no pretending browser video can be DRM-locked).

## Video protection - what is implemented

| Threat | Mitigation |
| --- | --- |
| Direct file URL leak | Videos stored outside uploads in `wp-content/bice-secure-media/videos/` with `Require all denied` .htaccess (Hostinger runs LiteSpeed which honours it). Files have no public URL at all. |
| URL sharing (copying the playback link) | Tokens are HMAC-bound to the specific user id AND lesson id AND expiry (10 min). A shared link is useless without the owner's logged-in session cookie, and after 10 minutes regardless. |
| Anonymous hotlinking | Endpoint requires a logged-in session; cross-site referer rejected; tokens unsigned = rejected. |
| Buying one course, watching another | Enrolment verified per lesson via direct DB check (bypasses Tutor's request cache so a stale false/true result can never leak access). |
| Download button / right-click save | Custom player: no download control, `controlsList="nodownload noplaybackrate noremoteplayback"`, `disablePictureInPicture`, context menu suppressed on the player, streaming responses use `Content-Disposition: inline`. |
| Screen recording | Cannot be fully prevented in any browser-based system (honest limitation - see below). Mitigation: per-student watermark overlay (name + masked email) to discourage redistribution and enable tracing. |
| Token forgery | HMAC-SHA256 with a 32-byte secret auto-generated per site; secrets live only in the DB; tokens truncated and compared with `hash_equals`. |

## Authentication - Firebase bridge

- The client-side Firebase session is NEVER trusted. The ID token is verified
  server-side: RS256 signature (Google x509 certs, cached 1h), issuer, audience,
  expiry, auth_time, subject.
- `alg=none`, token swapping, tampered payloads, wrong audience/issuer all fail
  closed (verified by the automated test suite: 15 checks).
- Accounts match by firebase uid first, then verified email; new accounts are
  created as `subscriber` with random passwords (Firebase owns credentials).
- Rate limiting: 15 login attempts / 5 min / IP.

## Payments

- Enrolment is driven by verified WooCommerce order status transitions only
  (Razorpay webhook signature verified by the gateway plugin server-side).
- The payment-success page grants nothing by itself.
- Refund/cancel revokes enrolment idempotently; a repair sweep runs hourly.
- All order/enrolment/refund/view events are logged to `bwp_bice_payment_log`
  with a verified flag for audit.

## WordPress hardening (bice-lms-core)

- XML-RPC disabled (unused attack surface).
- Generator version removed.
- `/wp/v2/users` REST endpoints hidden from anonymous visitors.
- Author-archive username scans blocked.
- Security headers: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`,
  `Permissions-Policy`.
- File upload validation: videos/resources verified by extension + content MIME;
  paths resolved with realpath containment checks before any read/write/delete.

## Honest limitations (documented by requirement)

1. **Browser video cannot be made capture-proof.** Any video a browser plays can
   be screen-recorded. The design prevents the realistic sharing vectors (public
   URLs, link sharing, hotlinking, downloads) and adds watermarks to make
   redistribution traceable. True DRM (Widevine/FairPlay) requires a licensed
   DRM streaming service and is not feasible on shared hosting.
2. **Shared hosting upload limits.** Large video uploads go via SFTP into the
   secure folder (admin auto-detects files placed there).
3. **Referer check is best-effort.** Some privacy tools strip referers; the
   token + session binding remains the primary gate, so this is defence in
   depth, not a single point of failure.
4. **DoS-level protection** (CDN rate limiting / WAF) is a Hostinger platform
   feature; application-level rate limiting protects sensitive endpoints only.

## Recommendation for production hardening (optional upgrades)

- Move video storage to an object storage/S3-compatible service with signed URL
  delivery + CDN (Cloudflare/R2 or Bunny Stream) when course volume grows.
- Consider Bunny Stream / Cloudflare Stream: embed-based DRM-grade signed
  playback with watermarks for ~$1/1000 views, still fully compatible with the
  enrolment checks in this codebase.
