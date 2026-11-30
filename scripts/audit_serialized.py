#!/usr/bin/env python3
"""End-to-end audit of every serialized PHP value across the three dump
states. Proves no s:N: length prefix was ever broken by any baking step:

  pre-bake (--YOUR-DOMAIN.com era) -> pre-admin (domain baked) -> current.

Every SQL string that LOOKS serialized (starts like a:/O:/C:/s: right after
its opening quote) is extracted with an escape-aware scanner, unescaped and
validated with phpserialize.loads (which itself enforces every length
prefix, recursively). Adjacent states are then compared semantically with
the expected token swap applied to the older side.

Exit 0 only if every value parses in every state and every pair matches.
"""
import re, sys
sys.path.insert(0, '/home/z/my-project/scripts')
from bake_domain import sql_unescape
import phpserialize

PRE_BAKE = '/tmp/database.pre-bake.sql'
PRE_ADMIN = '/tmp/database.pre-admin.sql'
CURRENT = '/home/z/my-project/hostable/database.sql'

SER_START = re.compile(rb"'(?=(a:\d+:\{|O:\d+:|C:\d+:|s:\d+:))")


def extract(data):
    """[(start, escaped_content)] for every SQL string that looks serialized."""
    vals = []
    for m in SER_START.finditer(data):
        q = m.start()
        if data[q - 1:q] == b'\\':
            continue  # an escaped quote inside a larger string - not a boundary
        j = q + 1
        end = None
        while True:
            j = data.find(b"'", j)
            if j < 0:
                break
            k = j - 1
            n = 0
            while data[k:k + 1] == b'\\':
                n += 1
                k -= 1
            if n % 2 == 0:
                end = j
                break
            j += 1
        if end is None:
            continue
        vals.append((q, data[q + 1:end]))
    return vals


def load(raw):
    """Parse a serialized value. Objects (O:) are structurally validated with
    phpserialize's phpobject hook and returned as a raw-bytes sentinel so the
    comparer falls back to a byte compare for them."""
    try:
        return phpserialize.loads(raw), True, None
    except ValueError as ex:
        if 'object_hook' in str(ex):
            # well-formed PHP object - verify structure, compare by bytes
            try:
                phpserialize.loads(raw, object_hook=phpserialize.phpobject)
                return raw, True, None
            except Exception as ex2:
                return None, False, str(ex2)
        return None, False, str(ex)


def deep_swap(obj, old, new):
    if isinstance(obj, dict):
        return {deep_swap(k, old, new): deep_swap(v, old, new) for k, v in obj.items()}
    if isinstance(obj, (list, tuple)):
        return [deep_swap(v, old, new) for v in obj]
    if isinstance(obj, bytes):
        return obj.replace(old, new)
    return obj


def summarize(label, vals):
    parsed = 0
    bad = []
    for s, c in vals:
        _, ok, _ = load(sql_unescape(c))
        if ok:
            parsed += 1
        else:
            bad.append((s, c))
    print('[%s] %d serialized-looking values | loads OK: %d | FAIL: %d'
          % (label, len(vals), parsed, len(bad)))
    for s, c in bad:
        print('   FAIL @%d: %r' % (s, sql_unescape(c)[:110]))
    return parsed, bad


def compare(list_a, list_b, old_tok, new_tok, label):
    ok = True
    if len(list_a) != len(list_b):
        print('FAIL %s: value count %d vs %d' % (label, len(list_a), len(list_b)))
        return False
    n_changed = 0
    for idx, ((sa, ca), (sb, cb)) in enumerate(zip(list_a, list_b)):
        va, oka, ea = load(sql_unescape(ca))
        vb, okb, eb = load(sql_unescape(cb))
        if oka and okb and not isinstance(va, bytes):
            if deep_swap(va, old_tok, new_tok) != vb:
                print('  SEMANTIC MISMATCH #%d @%d\n    exp: %r\n    act: %r'
                      % (idx, sa, deep_swap(va, old_tok, new_tok), vb)[:400])
                ok = False
            elif ca != cb:
                n_changed += 1
        elif oka and okb and isinstance(va, bytes):
            if cb != ca.replace(old_tok, new_tok):
                print('  BYTE MISMATCH (object) #%d @%d' % (idx, sa))
                ok = False
            elif ca != cb:
                n_changed += 1
        elif not oka and not okb:
            if cb != ca.replace(old_tok, new_tok):
                print('  BYTE MISMATCH (unparseable pair) #%d @%d' % (idx, sa))
                ok = False
            elif ca != cb:
                n_changed += 1
        else:
            print('  PARSE REGRESSION #%d @%d before_ok=%s after_ok=%s (%s | %s)'
                  % (idx, sa, oka, okb, ea, eb))
            ok = False
    print('[%s] values: %d | changed: %d | result: %s'
          % (label, len(list_a), n_changed, 'PASS' if ok else 'FAIL'))
    return ok


if __name__ == '__main__':
    b0 = open(PRE_BAKE, 'rb').read()
    b1 = open(PRE_ADMIN, 'rb').read()
    b2 = open(CURRENT, 'rb').read()
    ok = True
    for label, data in (('pre-bake (original export)', b0),
                        ('pre-admin (domain baked)', b1),
                        ('current (admin baked)', b2)):
        _, bad = summarize(label, extract(data))
        if bad:
            ok = False
    ok &= compare(extract(b0), extract(b1), b'YOUR-DOMAIN.com', b'bice.annaadhya.com',
                  'domain bake: pre-bake -> pre-admin')
    ok &= compare(extract(b1), extract(b2), b'admin@bice-learning.local', b'gourav@annaadhya.com',
                  'admin bake: pre-admin -> current')
    print('AUDIT RESULT:', 'PASS' if ok else 'FAIL')
    sys.exit(0 if ok else 1)
