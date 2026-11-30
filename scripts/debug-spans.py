#!/usr/bin/env python3
"""Debug: sample serialized spans and show why phpserialize rejects them."""
import sys, os
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import phpserialize
from bake_domain import DUMP, walk, PAT_ESC, is_serialized_value

data = open(DUMP, 'rb').read()
spans = list(walk(data, PAT_ESC))
print('total parseable spans:', len(spans))

shown = 0
fails = {}
for m, raw, end in spans[:1887]:
    starts_ser = raw[:2] in (b'a:', b'O:', b's:', b'i:', b'b:', b'd:', b'C:') or raw[:1] == b'{' or raw == b'N;'
    if not starts_ser:
        continue
    try:
        phpserialize.loads(raw, decode_bytes='utf-8', errors='strict')
        key = 'OK'
    except Exception as e:
        key = type(e).__name__ + ': ' + str(e)[:60]
    fails.setdefault(key, 0)
    fails[key] += 1
    if key != 'OK' and shown < 8:
        shown += 1
        print(f'--- {key}')
        print('   head:', raw[:120])
        print('   tail:', raw[-60:])

print()
for k, v in fails.items():
    print(f'{v:6}  {k}')
