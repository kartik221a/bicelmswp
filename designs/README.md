# BICE LMS — Platform Design Package

Design phase for the BICE LMS platform (public site + student app + admin),
built as the visual source of truth for the upcoming Next.js implementation.

## What is inside

| Path | Purpose |
| --- | --- |
| `design-system.css` | Shared design system (tokens + components) — extracted from `docs/DESIGN-SYSTEM.md` |
| `CONTENT.md` | Shared content spec: courses, prices, testimonials, demo data, reusable SVG icons |
| `screens/` | 15 screen mockups (static HTML, no JS) |
| `screenshots/` | Full-page renders of every screen |
| `screenshots/_contact_sheet.png` | All 15 screens in one overview image |
| `index.html` | Browsable gallery — open in a browser |

## Screens

| # | Screen | Device width |
| --- | --- | --- |
| 01 | Homepage | 1440 |
| 02 | Course catalog | 1440 |
| 03 | Course landing (Power BI Mastery) | 1440 |
| 04 | Login | 1440 |
| 05 | Register | 1440 |
| 06 | Student dashboard | 1440 |
| 07 | Course learning interface | 1440 |
| 08 | Admin dashboard | 1440 |
| 09 | Checkout (Cashfree) | 1440 |
| 10 | Payment success | 1440 |
| 11 | Homepage | 375 mobile |
| 12 | Student dashboard | 375 mobile |
| 13 | Learning interface | 375 mobile |
| 14 | Course landing | 768 tablet |
| 15 | Learning interface | 768 tablet |

## Design decisions

- Tokens follow `docs/DESIGN-SYSTEM.md`: primary navy `#0F1F44/#1E3A8A/#3B5BDB`,
  accent amber `#F59E0B`, Sora for display, Inter for body, 16/12/8px radius scale.
- Payments are shown as **Cashfree** (UPI / cards / net banking / wallets) —
  Razorpay is replaced per product decision. Firebase auth slots stay as planned
  (login/register include Google + email/password).
- Learning interface shows the protected-player pattern: per-student watermark
  (`name · masked email`), no-download controls, resume position.
- Course names/prices/figures are realistic sample content until the real
  catalog is confirmed.

## Status

- Generated 2026-11-26 as the approved-visual reference for Next.js implementation.
- Google Stitch MCP access returned 401 on every tool call (endpoint requires
  Google OAuth user token; API keys are rejected). If Stitch access is fixed,
  these layouts can be regenerated there using the same prompts + tokens.
