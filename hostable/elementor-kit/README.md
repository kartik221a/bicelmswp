# BICE Elementor Kit v3 — React Bits 3D Edition

A drop-in visual upgrade for the BICE Learning homepage. All the animated,
React-Bits-style components — plus a **real Three.js 3D layer** — rebuilt as
**plain HTML/CSS/JS** so they run inside the **Elementor HTML widget**.
No React, no Next.js, no Elementor Pro. Brand palette preserved: red
`#C8102E` / black `#0A0A0A` / white, extended with pink `#FF3D6E` and violet
`#8B5CF6` gradients. Sora + Inter (loaded by the `bice-lms` theme).

> **Note:** the `bice-lms` theme v1.2.0 now renders this exact homepage
> natively via `front-page.php` — deploying website.zip is enough, no
> Elementor needed. This kit is only for editing the sections visually
> inside the Elementor builder.

---

## What's inside (13 components)

| File | Component | React Bits inspiration |
| --- | --- | --- |
| `snippets/13-preloader.html` | Brand splash screen (red ring + wordmark), fades on load | Preloader |
| `snippets/10-scroll-progress.html` | 3px gradient reading-progress bar | Scroll progress |
| `snippets/01-hero-aurora.html` | **3D hero**: Three.js particle-wave floor + floating wireframe solids + mouse parallax, aurora orbs + grid, blur-in 3D headline, scramble-in badge, gradient keyword, magnetic glare buttons, rotating ring portrait, spinning circular text badge | Aurora, BlurText, GradientText, DecryptedText |
| `snippets/02-countup-stats.html` | Stats strip that counts up on scroll | CountUp |
| `snippets/03-marquee-loop.html` | Infinite red skill ticker, pauses on hover | LogoLoop / Marquee |
| `snippets/04-spotlight-courses.html` | Course cards: cursor-following glow, 3D tilt, glare sweep on images | SpotlightCard, TiltedCard |
| `snippets/05-bento-grid.html` | "Why BICE" bento grid: 3D tile tilt, cursor glow, animated XL tile | BentoGrid |
| `snippets/11-wave-divider.html` | Three layers of sliding red/violet waves | GradientWaves |
| `snippets/06-testimonials.html` | Glassmorphism quotes with 3D tilt + glow | Glass cards |
| `snippets/12-starfield-band.html` | Drifting twinkling starfield behind a bold statement | Stars / Particles |
| `snippets/07-cta-shine.html` | CTA banner: starfield background, rotating border beam, shine sweep | Border Beam |
| `snippets/08-faq-accordion.html` | Smooth single-open FAQ accordion | Accordion |
| `snippets/09-cursor-glow.html` | Soft red-violet light blob that follows the cursor site-wide | Blob Cursor |
| `bice-home-v3.json` | **Importable Elementor template** with all 13 sections wired in order | — |
| `preview.html` | Open in any browser — includes a vendored Three.js so the 3D hero works offline | — |
| `assets/` | Theme images + `vendor/three.min.js` | — |

Homepage order: **13 preloader → 10 progress → 01 hero → 02 stats → 03 marquee → 04 courses → 05 bento → 11 waves → 06 testimonials → 12 starfield → 07 CTA → 08 FAQ → 09 cursor glow** (the fixed overlays 13/10/09 can sit anywhere, but keep them once per page).

---

## Install / upgrade (one-time, ~5 minutes)

1. **Install Elementor (free)** — Plugins → Add New → search **"Elementor Website Builder"** → Install → Activate. (Pro not required.)
2. **If you imported the older `bice-home-v2` template**: delete it first (Templates → Saved Templates → trash) to avoid confusion.
3. **Import** — Templates → Saved Templates → Import Templates → upload `bice-home-v3.json` (it ships inside `website.zip` → extracted to `public_html/elementor-kit/`; download it from the GitHub repo or from `https://your-domain/elementor-kit/bice-home-v3.json`). It shows up as **"BICE Home — React Bits 3D Edition"**.
4. **Create the page** — Pages → Add New "Home" → Edit with Elementor → folder icon → My Templates → insert it (apply page settings: **Yes**).
5. **Set as homepage** — Settings → Reading → *A static page* → Homepage: `Home` → Save.

> Keep the `bice-lms` theme active: it loads the Sora/Inter fonts, header,
> footer, and all Tutor LMS pages. The Elementor page only replaces the front
> page content.

---

## Editing content

Every section is an Elementor **HTML widget** — click it, open the widget, edit
the code. All editable spots are marked `✏️ EDIT`:

- **Headline / subtext** — `01` (the `<span class="bz-grad">career</span>` word gets the animated gradient).
- **Stats** — `data-target`, `data-suffix`, `data-decimals` + labels in `02`.
- **Marquee keywords** — keep BOTH `.bz-mq__group` blocks identical in `03`.
- **Courses** — titles, meta, prices, links, images in `04`. Point the Enroll buttons at real course URLs.
- **Statement band** — headline + sub in `12`.
- **Testimonials / FAQ / CTA / preloader** — plain text edits in `06`–`08`, `13`.
- **Images** — currently the theme artwork; swap `src` for Media Library URLs when you have real photos.

---

## Notes & troubleshooting

- **3D hero**: loads Three.js `0.152.2` from jsDelivr. If the CDN is blocked or
  the browser can't do WebGL, the hero silently falls back to the animated CSS
  aurora — nothing breaks. To self-host instead: upload
  `assets/vendor/three.min.js` via the Media Library (or your theme folder) and
  replace the CDN URL inside snippet 01's first `<script>` block.
- **Once-per-page components**: 09 (cursor glow), 10 (scroll progress) and 13
  (preloader) are fixed overlays — use exactly one copy each per page.
- **Animations in the Elementor editor**: some scripts fire on the live page;
  reload the editor or check the published page.
- **Reduced motion**: every component respects `prefers-reduced-motion` with
  static, fully readable fallbacks (the preloader and cursor glow disable
  themselves completely).
- **Performance**: everything is CSS/canvas-driven; the Three.js scene is a
  single particle mesh + three low-poly wireframes — light on GPUs. On touch
  devices the cursor glow is off; the hero keeps full effect.
- **Fonts/colors**: Sora + Inter come from the theme; palette vars (`--bz-red`,
  `--bz-pink`, `--bz-violet`, `--bz-amber`) sit at the top of each component.
- **Prices** (`₹1,999`, `₹999`, `FREE`) are placeholders — match them to your
  real WooCommerce/Tutor LMS prices.

---

## Credits

Component effects inspired by [reactbits.dev](https://reactbits.dev)
(Aurora, BlurText, GradientText, CountUp, LogoLoop, SpotlightCard, TiltedCard,
BentoGrid, Border Beam, DecryptedText, Blob Cursor, GradientWaves), rebuilt
dependency-light (Three.js only) for WordPress + Elementor. 3D layer uses
[three.js](https://threejs.org) r152 (MIT). Brand: BICE Learning (Annaadhya).
