#!/usr/bin/env python3
"""Debug: why are the Tutor / PayPal serialized option values missed by
bake_domain.find_values()? Extract them manually and test both parsers."""
import re, sys
sys.path.insert(0, '/home/z/my-project/scripts')
from bake_domain import Ser, PErr, find_values, sql_unescape
import phpserialize

data = open('/home/z/my-project/hostable/database.sql', 'rb').read()

NEEDLES = [b'email_from_address', b'receiver_email']


def value_span(p):
    """Return (vstart, vend) of the SQL single-quoted string containing p."""
    rstart = data.rfind(b'\n(', 0, p) + 1
    m = re.match(rb"\((\d+),'([^']*)','", data[rstart:rstart + 160])
    if not m:
        return None, None, None
    vstart = rstart + m.end()
    j = vstart
    while True:
        j = data.find(b"'", j)
        if j < 0:
            return vstart, None, m.group(2)
        k = j - 1
        n = 0
        while data[k:k + 1] == b'\\':
            n += 1
            k -= 1
        if n % 2 == 0:
            return vstart, j, m.group(2)
        j += 1


for needle in NEEDLES:
    i = data.find(needle)
    vstart, vend, name = value_span(i)
    print('=====', needle.decode(), '| option:', name, '| value @', vstart, '..', vend,
          '| len', (vend or 0) - (vstart or 0))
    if vstart is None or vend is None:
        continue
    content = data[vstart:vend]
    try:
        v = phpserialize.loads(sql_unescape(content))
        print('phpserialize loads: OK; email inside:',
              sql_unescape(content).count(b'gourav@annaadhya.com'))
    except Exception as ex:
        print('phpserialize loads FAIL:', ex)
    ser = Ser(data, escaped=True)
    ser.p = vstart
    try:
        ser.rw()
        ok = data[ser.p:ser.p + 1] == b"'"
        print('Ser rw: consumed', ser.p - vstart, 'of', len(content),
              '| closing quote right after:', ok)
        if not ok:
            print('  tail:', data[ser.p - 20:ser.p + 20])
    except PErr as ex:
        print('Ser rw FAIL:', ex)
        print('  head:', content[:120])

captured = [(s, e, sql_unescape(data[s:e])) for s, e in find_values(data)]
print('===== find_values captured', len(captured), 'values =====')
for s, e, raw in captured:
    tag = 'EMAIL-IN' if b'gourav@annaadhya.com' in raw else ''
    print(' @%d len=%d %s %r' % (s, e - s, tag, raw[:60]))
