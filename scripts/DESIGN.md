# BICE LMS — Premium Design System (Red / White / Black)

## Brand
BICE is a premium online learning platform (LMS). The visual identity is bold,
editorial and high-contrast: **crimson red** as the single accent color, **deep black**
for structure and text, **pure white** for surfaces. No other hues are allowed.
The feel is modern, confident and expensive — think premium fashion-brand minimalism
applied to an education product.

## Color Tokens
| Token | Hex | Usage |
|---|---|---|
| `brand-red` | `#C8102E` | Primary actions, links, active states, badges, progress |
| `brand-red-dark` | `#8C0D20` | Hover/pressed states, gradients with brand-red |
| `brand-red-tint` | `#FBE7EA` | Subtle highlight fills, tag backgrounds |
| `ink-black` | `#0A0A0A` | Headlines, dark sections, footer, sidebar (dark variant) |
| `ink-soft` | `#1A1A1A` | Cards on dark sections, elevated surfaces on black |
| `gray-700` | `#3D3D3D` | Body text on white |
| `gray-500` | `#6B6B6B` | Secondary text, captions, icons |
| `gray-300` | `#CFCFCF` | Borders, dividers |
| `gray-100` | `#F5F5F5` | Page background sections, input fills, hover surfaces |
| `surface-white` | `#FFFFFF` | Cards, sheets, primary surfaces |
| `on-red` | `#FFFFFF` | Text/icons on red fills |
| `on-dark` | `#FFFFFF` | Text on black sections |

Rules:
- Red is an ACCENT: never exceed ~10% of any screen. One red primary CTA per view.
- Black is used for text, dark hero/footer bands, and dark sidebars.
- White carries most content. Use `gray-100` sections to alternate rhythm.
- No gradients other than red→dark-red on hero CTAs or premium badges.
- Semantic states: success uses black on white with check icon, danger uses brand-red.

## Typography
- Display/Headings: **Sora** (weights 600–800). Tight tracking (-1% to -2%).
- Body/UI: **Inter** (400/500/600). Comfortable line-height 1.5–1.6.
- Numeric/data: Inter with tabular figures.
- Scale: display-lg 56/64, display-md 40/48, h1 32/40, h2 24/32, h3 20/28,
  body-lg 18/28, body-md 16/24, body-sm 14/20, label 12/16 uppercase (+4% tracking).

## Shape & Elevation
- Radius: cards 16px, inputs/buttons 8px, pills 999px, images 12px.
- Shadows are soft and rare: `0 1px 2px rgba(0,0,0,.06)`, hover `0 8px 24px rgba(0,0,0,.10)`.
- Borders 1px `gray-300` on white cards instead of heavy shadows.

## Components
- **Buttons**: primary = red fill, white text, 8px radius; secondary = black fill white
  text; tertiary = white fill, 1px black border; ghost = red text on white.
- **Navigation**: white sticky header with black logo mark (red dot accent), black CTA
  button; footer = full black band with red hover links.
- **Sidebar (dashboards)**: black background, white text, active item = red left rail +
  red text; icons 20px outline.
- **Cards (course)**: white card, 16px radius, course image 12px radius, red category
  tag (tint bg + red text), instructor row with avatar, price in black bold,
  rating stars in red.
- **Progress**: red progress bar on gray-100 track; percentage label in black.
- **Inputs**: gray-100 fill, 8px radius, black text, red focus ring 2px.
- **Badges/Tags**: pill, tint-red bg + red text, or black bg + white text.
- **Tables (admin)**: white, 1px gray-300 row dividers, black header band with white text.

## Imagery
- Photography: confident learners, modern workspaces; allow duotone red/black treatment
  on hero imagery.
- Icons: 20–24px outline, 1.5px stroke, black with red accents.

## Voice of the UI
- Short confident copy. Numbers large and bold. Generous whitespace, 8px spacing grid.
- Accessible contrast: white on brand-red ≥ 4.5:1, gray-500 only for captions ≥ 16px.
