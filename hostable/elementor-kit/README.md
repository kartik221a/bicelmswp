# BICE Elementor Kit — React Bits Edition

A drop-in visual upgrade for the BICE Learning homepage. All the animated,
React-Bits-style components (aurora backgrounds, blur-in headlines, spotlight
cards, count-up stats, border beams…) rebuilt as **plain HTML/CSS/JS** so they
run inside the **Elementor HTML widget** — no React, no Next.js, no page
builder lock-in. Brand palette preserved: red `#C8102E` / black `#0A0A0A` /
white, Sora + Inter (loaded by the `bice-lms` theme).

---

## What's inside

| File | Component | React Bits inspiration |
| --- | --- | --- |
| `snippets/01-hero-aurora.html` | Full-screen hero: aurora orbs, grid, blur-in headline, gradient keyword, magnetic buttons, rotating ring portrait, floating glass badges | Aurora, BlurText, GradientText |
| `snippets/02-countup-stats.html` | Stats strip that counts up when scrolled into view | CountUp |
| `snippets/03-marquee-loop.html` | Infinite red ticker of skills, pauses on hover | LogoLoop / Marquee |
| `snippets/04-spotlight-courses.html` | Course cards with cursor-following glow + 3D tilt | SpotlightCard, TiltedCard |
| `snippets/05-bento-grid.html` | "Why BICE" mixed-size bento grid with staggered reveal | BentoGrid |
| `snippets/06-testimonials.html` | Glassmorphism testimonial cards | Glass cards |
| `snippets/07-cta-shine.html` | CTA banner with rotating border beam + shine sweep | Border Beam, Shine Effect |
| `snippets/08-faq-accordion.html` | Smooth single-open FAQ accordion | Accordion |
| `bice-home-v2.json` | **Importable Elementor template** with all 8 sections in order | — |
| `preview.html` | Open in any browser to see the full page without WordPress | — |
| `assets/` | Copies of the theme images used by the components | — |

---

## Install (one-time, ~5 minutes)

1. **Install Elementor (free)**
   WP Admin → Plugins → Add New → search **"Elementor Website Builder"** → Install → Activate.
   (Elementor Pro is **not** required — everything here uses the free HTML widget.)

2. **Import the template**
   WP Admin → Templates → Saved Templates → **Import Templates** → upload `bice-home-v2.json`.
   It appears in your template library as **"BICE Home — React Bits Edition"**.

3. **Create the page**
   Pages → Add New → title it `Home` → click **Edit with Elementor**.
   In the Elementor editor, click the grey **folder icon** (Add Template) →
   **My Templates** → insert **"BICE Home — React Bits Edition"** → when asked
   to apply page settings, choose **Yes** (it sets the page background + hides
   the page title).

4. **Make it the homepage**
   WP Admin → Settings → Reading → *Your homepage displays* → **A static page**
   → Homepage: `Home` → Save.

5. **Reload the site** — the new homepage should be live at `https://bice.annaadhya.com`.

> Keep the `bice-lms` theme active: it loads the Sora/Inter fonts, the header,
> footer, and all Tutor LMS course pages. The Elementor page only replaces the
> front page content.

---

## Editing content

Every section is an Elementor **HTML widget** — click the section, open the
widget, and edit the code. All editable spots are marked with
`✏️ EDIT` comments inside the HTML:

- **Headline / subtext** — `01-hero-aurora.html` (the `<span class="bz-grad">career</span>` word gets the animated gradient).
- **Stats** — change `data-target`, `data-suffix`, `data-decimals` and the label text in `02-countup-stats.html`.
- **Marquee keywords** — keep BOTH `.bz-mq__group` blocks identical.
- **Courses** — titles, meta, prices, links and images in `04-spotlight-courses.html`.
  Point the **Enroll** buttons at the real course URLs (e.g. `/courses/advanced-microsoft-excel-zero-to-analyst`).
- **Testimonials / FAQ / CTA** — plain text edits in files 06–08.
- **Images** — currently using the theme artwork at
  `/wp-content/themes/bice-lms/assets/img/…`. Replace with uploads from the
  Media Library when you have real photography (upload in Elementor's Media
  panel, copy the URL, paste into the `src`).

---

## Reusing components on other pages

Each file in `snippets/` is fully self-contained (its own `<style>`, markup and
`<script>`). To use one anywhere:

1. Edit any page with Elementor.
2. Drag in an **HTML** widget.
3. Paste the entire contents of the snippet file.

Order of sections on the homepage (top → bottom):
**01 hero → 02 stats → 03 marquee → 04 courses → 05 bento → 06 testimonials → 07 CTA → 08 FAQ**.

---

## Notes & troubleshooting

- **Animations don't run in the Elementor editor?** They run on the live page.
  In the editor, some scripts only fire after a reload of the editor iframe —
  reload the editor or check the published page.
- **Reduced motion**: every component respects `prefers-reduced-motion` and
  falls back to static, fully readable layouts.
- **Fonts**: Sora + Inter are enqueued by the `bice-lms` theme. If you switch
  themes someday, add the Google Fonts `<link>` shown at the top of
  `preview.html` to your child theme or an HTML widget.
- **Colors**: the palette variables (`--bz-red`, `--bz-red2`, `--bz-amber`) sit
  at the top of each component's `<style>` block — tweak in one place per
  component.
- **Performance**: all animations are CSS-driven (no canvas, no external JS
  libraries), so the page stays light.
- **Prices** (`₹1,999`, `₹999`, `FREE`) are placeholders — edit them to match
  the real WooCommerce/Tutor LMS prices.

---

## Credits

Component effects inspired by [reactbits.dev](https://reactbits.dev)
(Aurora, BlurText, GradientText, CountUp, LogoLoop, SpotlightCard, TiltedCard,
BentoGrid, Border Beam), re-implemented dependency-free for WordPress +
Elementor. Brand: BICE Learning (Annaadhya) — red/white/black Stitch design
system.
