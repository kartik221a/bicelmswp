# BICE LMS - Design System

Brand: professional, premium education platform. Indian audience, INR pricing.
Feel: trustworthy, modern, energetic - not a generic WordPress template.

## Tokens

### Colour

| Token | Value | Use |
| --- | --- | --- |
| `--bice-primary-900` | `#0F1F44` | Footer, deep surfaces |
| `--bice-primary-700` | `#1E3A8A` | Headings accent, hover |
| `--bice-primary-500` | `#3B5BDB` | Primary buttons, links |
| `--bice-primary-100` | `#E8EDFB` | Badges, icon chips |
| `--bice-accent` | `#F59E0B` | CTA highlight, progress fill, stars |
| `--bice-accent-strong` | `#D97706` | Accent hover |
| `--bice-ink` | `#0F172A` | Body text |
| `--bice-slate-600` | `#475569` | Secondary text |
| `--bice-slate-400` | `#94A3B8` | Meta text |
| `--bice-border` | `#E2E8F0` | Borders |
| `--bice-bg` | `#F8FAFC` | Page background |
| `--bice-surface` | `#FFFFFF` | Cards |
| `--bice-success` | `#10B981` | Free badges, checklist ticks |
| `--bice-danger` | `#EF4444` | Errors |

### Typography

- Display: **Sora** (600/700/800) - headings, prices, logo.
- Body: **Inter** (400/500/600/700) - everything else.
- Base size 16px, line-height 1.65. H1 `clamp(2rem, 4vw, 3rem)`.
- Self-host on production for performance (Google Fonts fallback acceptable).

### Shape & elevation

- Radius: 16px cards, 12px inputs, 8px buttons, 999px pills.
- Shadows: soft 2-layer (sm), lifted (md), floating (lg).
- Spacing: 8px grid; section padding 72px desktop / 48px mobile.

## Components (bice-lms/assets/css/main.css)

- `bice-btn` (+ primary / accent / ghost / sm / lg / block)
- `bice-header` sticky glass navigation + mobile drawer
- `bice-hero` gradient hero with eyebrow/title/sub/CTA
- `bice-course-card` thumbnail + level badge + price + lesson count
- `bice-course-hero` landing page header (breadcrumb, badges, facts, instructor)
- `bice-course-section` content cards, `bice-checklist`, `bice-dotlist`
- `bice-course-entry` sticky purchase/enrolment box
- `bice-testimonial`, `bice-stars`
- `bice-faq` accordion (theme JS)
- `bice-player` protected video player (watermark, custom controls)
- `bice-modal` auth modal (login/register/reset + Google)
- `bice-footer` 4-column footer with payment pills (UPI/RuPay/Visa/...)

## Voice

- Short, concrete, job-focused. "Master Excel, Power Query and Power BI",
  "Learn the skills employers actually want".
- No jargon without explanation. INR prices with strike-through discounts.

## Google Stitch integration

When Stitch MCP access is provided, designs will be generated for: homepage,
about, catalogue, course landing, registration/login, student dashboard,
learning interface, checkout, success/failure, instructor + admin dashboards,
FAQ/policy pages - desktop + mobile - using these tokens as the shared
foundation, then implemented in Elementor/Tutor templates.
