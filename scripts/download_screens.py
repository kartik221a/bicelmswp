#!/usr/bin/env python3
"""Download all generated screens (HTML + screenshots) from Stitch."""
import json, base64, os, sys
sys.path.insert(0, '/home/z/my-project/scripts')
from stitch import call_tool

OUT = '/home/z/my-project/download/stitch-designs'
os.makedirs(f'{OUT}/html', exist_ok=True)
os.makedirs(f'{OUT}/images', exist_ok=True)

KEYS = ['desktop_home', 'desktop_courses', 'desktop_student_dash', 'desktop_learning',
        'desktop_admin_dash', 'desktop_auth', 'desktop_checkout',
        'mobile_home', 'mobile_student_dash', 'tablet_student_dash']

manifest = []
for key in KEYS:
    d = json.load(open(f'/tmp/stitch_gen_{key}.json'))
    comps = d['data'].get('outputComponents', [])
    got = False
    for c in comps:
        for s in c.get('design', {}).get('screens', []):
            if got:
                continue
            sname = s.get('name')
            title = s.get('title', key)
            shot = (s.get('screenshot') or {}).get('name')
            html = (s.get('htmlCode') or {}).get('name')
            if not sname:
                continue
            got = True
            entry = {'key': key, 'screen': sname, 'title': title}
            if shot:
                r = call_tool('download_file', {'name': shot}, timeout=300)
                b64data = (r.get('data') or {}).get('image')
                if b64data:
                    raw = base64.b64decode(b64data)
                    p = f'{OUT}/images/{key}.png'
                    open(p, 'wb').write(raw)
                    entry['image'] = f'images/{key}.png'
                    entry['image_bytes'] = len(raw)
            if html:
                r = call_tool('download_file', {'name': html}, timeout=300)
                content = (r.get('data') or {}).get('html')
                if content:
                    p = f'{OUT}/html/{key}.html'
                    open(p, 'w', encoding='utf-8').write(content)
                    entry['html'] = f'html/{key}.html'
                    entry['html_bytes'] = os.path.getsize(p)
            manifest.append(entry)
            print('OK', key, 'img:', entry.get('image_bytes'), 'html:', entry.get('html_bytes'))

json.dump(manifest, open(f'{OUT}/manifest.json', 'w'), indent=1)
print('manifest entries:', len(manifest))
