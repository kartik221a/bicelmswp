#!/usr/bin/env python3
"""Build the BICE Elementor Kit deliverables (v2 — React Bits 3D Edition).

Source of truth: hostable/elementor-kit/
- Extracts theme images referenced by the snippets into kit/assets/
- Assembles bice-home-v3.json (importable Elementor page template, one
  full-width section + HTML widget per snippet)
- Assembles preview.html (standalone browser preview; swaps the Three.js CDN
  for the vendored copy in assets/vendor/ so the 3D layer works offline)
- Zips the whole kit into download/bice-elementor-kit-v2.zip
- Validates the generated JSON by round-tripping it
"""
import json
import random
import zipfile
from pathlib import Path

ROOT = Path("/home/z/my-project")
KIT = ROOT / "hostable" / "elementor-kit"
SNIPPETS = KIT / "snippets"
WEBSITE_ZIP = ROOT / "hostable" / "website.zip"
DOWNLOAD = ROOT / "download"

SNIPPET_ORDER = [
    "13-preloader.html",        # fixed overlay — placed first
    "10-scroll-progress.html",  # fixed bar
    "01-hero-aurora.html",
    "02-countup-stats.html",
    "03-marquee-loop.html",
    "04-spotlight-courses.html",
    "05-bento-grid.html",
    "11-wave-divider.html",
    "06-testimonials.html",
    "12-starfield-band.html",
    "07-cta-shine.html",
    "08-faq-accordion.html",
    "09-cursor-glow.html",      # fixed blob — placed last
]

TEMPLATE_TITLE = "BICE Home — React Bits 3D Edition"
TEMPLATE_FILE = "bice-home-v3.json"
ZIP_NAME = "bice-elementor-kit-v2.zip"

THREE_CDN = "https://cdn.jsdelivr.net/npm/three@0.152.2/build/three.min.js"
THREE_LOCAL = "assets/vendor/three.min.js"

THEME_IMGS = [
    "wp-content/themes/bice-lms/assets/img/hero-portrait.png",
    "wp-content/themes/bice-lms/assets/img/course-placeholder.png",
    "wp-content/themes/bice-lms/assets/img/course-placeholder-2.png",
]


def rid() -> str:
    return format(random.getrandbits(28), "07x")


def read_snippets() -> dict:
    out = {}
    for name in SNIPPET_ORDER:
        html = (SNIPPETS / name).read_text(encoding="utf-8").strip()
        if not html:
            raise SystemExit(f"empty snippet: {name}")
        out[name] = html
    return out


def extract_assets() -> None:
    assets = KIT / "assets"
    assets.mkdir(exist_ok=True)
    with zipfile.ZipFile(WEBSITE_ZIP) as z:
        for name in THEME_IMGS:
            target = assets / Path(name).name
            target.write_bytes(z.read(name))
    vend = assets / "vendor"
    vend.mkdir(exist_ok=True)
    print(f"assets: {len(list(assets.glob('*.png')))} images + vendor ready")


def build_template(snips: dict) -> Path:
    sections = []
    for name in SNIPPET_ORDER:
        widget = {
            "id": rid(),
            "elType": "widget",
            "widgetType": "html",
            "settings": {"html": snips[name]},
            "elements": [],
        }
        column = {
            "id": rid(),
            "elType": "column",
            "settings": {"_column_size": 100, "_inline_size": None},
            "elements": [widget],
            "isInner": False,
        }
        section = {
            "id": rid(),
            "elType": "section",
            "settings": {
                "gap": "no",
                "layout": "full_width",
                "stretch_section": "section-stretched",
                "padding": {"unit": "px", "top": "0", "right": "0", "bottom": "0", "left": "0", "isLinked": False},
            },
            "elements": [column],
            "isInner": False,
        }
        sections.append(section)

    template = {
        "content": sections,
        "page_settings": {
            "hide_title": "yes",
            "background_background": "classic",
            "background_color": "#0A0A0A",
        },
        "version": "0.4",
        "title": TEMPLATE_TITLE,
        "type": "page",
    }

    out = KIT / TEMPLATE_FILE
    old = KIT / "bice-home-v2.json"
    if old.exists():
        old.unlink()
    out.write_text(json.dumps(template, ensure_ascii=False), encoding="utf-8")
    check = json.loads(out.read_text(encoding="utf-8"))
    assert len(check["content"]) == len(SNIPPET_ORDER)
    print(f"template: {out.name} ({out.stat().st_size/1024:.0f} KB, {len(check['content'])} sections)")
    return out


def build_preview(snips: dict) -> Path:
    body = []
    for name in SNIPPET_ORDER:
        html = snips[name]
        html = html.replace("/wp-content/themes/bice-lms/assets/img/", "assets/")
        html = html.replace(THREE_CDN, THREE_LOCAL)
        body.append(f"<!-- {name} -->\n{html}")

    page = f"""<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>BICE Home — React Bits 3D Edition (preview)</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  html,body{{margin:0;padding:0;background:#0a0a0a}}
  body{{font-family:'Inter',sans-serif}}
</style>
</head>
<body>
{chr(10).join(body)}
</body>
</html>
"""
    out = KIT / "preview.html"
    out.write_text(page, encoding="utf-8")
    print(f"preview: {out.name} ({out.stat().st_size/1024:.0f} KB)")
    return out


def build_zip() -> Path:
    DOWNLOAD.mkdir(exist_ok=True)
    out = DOWNLOAD / ZIP_NAME
    if out.exists():
        out.unlink()
    with zipfile.ZipFile(out, "w", zipfile.ZIP_DEFLATED) as z:
        for p in sorted(KIT.rglob("*")):
            if p.is_file() and p.suffix != ".py":
                z.write(p, p.relative_to(KIT))
    print(f"zip: {out.name} ({out.stat().st_size/1024:.0f} KB)")
    return out


def main() -> None:
    snips = read_snippets()
    extract_assets()
    build_template(snips)
    build_preview(snips)
    build_zip()
    print("DONE")


if __name__ == "__main__":
    main()
