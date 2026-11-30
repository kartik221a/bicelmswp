#!/usr/bin/env python3
"""Build preview index.html + zip package for the BICE LMS Stitch designs."""
import json, os, subprocess

OUT = '/home/z/my-project/download/stitch-designs'
man = json.load(open(f'{OUT}/manifest.json'))

GROUPS = [
    ('Public Website (Desktop)', ['desktop_home', 'desktop_courses']),
    ('Student Experience (Desktop)', ['desktop_student_dash', 'desktop_learning']),
    ('Admin & Auth & Payments (Desktop)', ['desktop_admin_dash', 'desktop_auth', 'desktop_checkout']),
    ('Mobile', ['mobile_home', 'mobile_student_dash']),
    ('Tablet', ['tablet_student_dash']),
]
LABELS = {
    'desktop_home': '01 · Public Homepage', 'desktop_courses': '02 · Courses Catalog',
    'desktop_student_dash': '03 · Student Dashboard', 'desktop_learning': '04 · Course Learning Interface',
    'desktop_admin_dash': '05 · Admin Dashboard', 'desktop_auth': '06 · Sign In / Auth',
    'desktop_checkout': '07 · Checkout & Payment (Cashfree)', 'mobile_home': '08 · Mobile Homepage',
    'mobile_student_dash': '09 · Mobile Student Dashboard', 'tablet_student_dash': '10 · Tablet Dashboard',
}
MOBILE = {'mobile_home', 'mobile_student_dash'}

cards = []
for gname, keys in GROUPS:
    cards.append(f'<h2 class="group">{gname}</h2><div class="grid">')
    for k in keys:
        e = next(x for x in man if x['key'] == k)
        w = '280px' if k in MOBILE else '100%'
        cls = 'card narrow' if k in MOBILE else 'card'
        cards.append(
            f'<a class="{cls}" href="{e["html"]}" target="_blank">'
            f'<img src="{e["image"]}" alt="{LABELS[k]}" style="width:{w}">'
            f'<div class="meta"><span class="t">{LABELS[k]}</span><span class="open">Open live HTML &#8599;</span></div></a>')
    cards.append('</div>')

html = f'''<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>BICE LMS — Design Preview · Red / White / Black</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*{{box-sizing:border-box;margin:0;padding:0}}
body{{font-family:Inter,sans-serif;background:#F5F5F5;color:#0A0A0A}}
header{{background:#0A0A0A;color:#fff;padding:40px 48px}}
header .dot{{color:#C8102E}} h1{{font-family:Sora;font-size:34px;font-weight:800}}
header p{{color:#9a9a9a;margin-top:8px;font-size:15px}}
.tokens{{display:flex;gap:10px;margin-top:20px;flex-wrap:wrap}}
.tok{{display:flex;align-items:center;gap:8px;background:#1A1A1A;border:1px solid #333;border-radius:8px;padding:8px 12px;font-size:13px;color:#ddd}}
.sw{{width:18px;height:18px;border-radius:4px;border:1px solid #444}}
main{{padding:36px 48px;max-width:1280px;margin:0 auto}}
h2.group{{font-family:Sora;font-size:20px;margin:36px 0 16px;border-left:4px solid #C8102E;padding-left:12px}}
.grid{{display:grid;grid-template-columns:repeat(auto-fill,minmax(420px,1fr));gap:22px}}
.card{{background:#fff;border-radius:16px;overflow:hidden;text-decoration:none;color:inherit;border:1px solid #CFCFCF;transition:box-shadow .2s;display:flex;justify-content:center}}
.card:hover{{box-shadow:0 8px 24px rgba(0,0,0,.12)}}
.card img{{display:block}}
.meta{{position:sticky;bottom:0;width:100%;display:flex;justify-content:space-between;align-items:center;background:#0A0A0A;color:#fff;padding:10px 16px}}
.meta .t{{font-family:Sora;font-weight:700;font-size:14px}}
.meta .open{{color:#C8102E;font-size:12px;font-weight:600}}
.note{{background:#FBE7EA;border-radius:8px;padding:14px 18px;font-size:14px;color:#0A0A0A;border-left:4px solid #C8102E;margin-bottom:8px}}
</style></head><body>
<header>
<h1>BICE<span class="dot">.</span> LMS — Design Preview</h1>
<p>Google Stitch · Premium design system · Red #C8102E / Black #0A0A0A / White · Sora + Inter · 10 screens · v1 for approval</p>
<div class="tokens">
<span class="tok"><span class="sw" style="background:#C8102E"></span>brand-red #C8102E</span>
<span class="tok"><span class="sw" style="background:#8C0D20"></span>red-dark #8C0D20</span>
<span class="tok"><span class="sw" style="background:#FBE7EA"></span>red-tint #FBE7EA</span>
<span class="tok"><span class="sw" style="background:#0A0A0A"></span>ink-black #0A0A0A</span>
<span class="tok"><span class="sw" style="background:#F5F5F5"></span>gray-100 #F5F5F5</span>
<span class="tok"><span class="sw" style="background:#FFFFFF"></span>surface-white</span>
</div>
</header>
<main>
<div class="note">Click any card to open the full interactive HTML design. Colors, typography and components follow the BICE red/white/black system on every screen.</div>
{''.join(cards)}
</main></body></html>'''

open(f'{OUT}/index.html', 'w', encoding='utf-8').write(html)
print('index.html written', os.path.getsize(f'{OUT}/index.html'))

# write DESIGN.md copy into package for the devs
import shutil
shutil.copy('/home/z/my-project/scripts/DESIGN.md', f'{OUT}/DESIGN.md')

subprocess.run(['zip', '-rq', '/home/z/my-project/download/BICE-LMS-design-red-white-black-v1.zip', '.'],
               cwd=OUT, check=True)
print('zip:', os.path.getsize('/home/z/my-project/download/BICE-LMS-design-red-white-black-v1.zip'))
