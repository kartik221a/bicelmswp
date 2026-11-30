#!/usr/bin/env python3
"""
Serialization-safe domain baking for the BICE LMS database dump.

Replaces YOUR-DOMAIN.com with bice.annaadhya.com in hostable/database.sql,
correctly handling PHP-serialized values (byte-length prefixes s:N:"..."),
including nested serialization and a:/O:/C: containers, working at the byte
level. A recursive-descent parser rebuilds each serialized value so every
length prefix stays exact.

Validation round-trips every serialized value through phpserialize and
compares semantics: decode(old_value) with token replaced == decode(new_value).

Usage:
  python3 bake_domain.py --analyze
  python3 bake_domain.py --bake
  python3 bake_domain.py --validate
"""
import re, sys, os, argparse, shutil
import phpserialize

DUMP = '/home/z/my-project/hostable/database.sql'
SNAPSHOT = '/tmp/database.pre-bake.sql'
OLD = b'YOUR-DOMAIN.com'
NEW = b'bice.annaadhya.com'

ESCAPES = {
    b'\\0': b'\x00', b"\\'": b"'", b'\\"': b'"', b'\\b': b'\x08',
    b'\\n': b'\n', b'\\r': b'\r', b'\\t': b'\t', b'\\Z': b'\x1a',
    b'\\\\': b'\\',
}


def sql_escape(raw):
    out = raw.replace(b'\\', b'\\\\').replace(b"'", b"\\'").replace(b'"', b'\\"')
    out = out.replace(b'\x00', b'\\0').replace(b'\x08', b'\\b').replace(b'\n', b'\\n')
    out = out.replace(b'\r', b'\\r').replace(b'\t', b'\\t').replace(b'\x1a', b'\\Z')
    return out


def sql_unescape(esc_bytes):
    raw = bytearray()
    i = 0
    while i < len(esc_bytes):
        if esc_bytes[i:i + 1] == b'\\':
            pair = esc_bytes[i:i + 2]
            raw += ESCAPES.get(pair, pair[1:])
            i += 2
        else:
            raw += esc_bytes[i:i + 1]
            i += 1
    return bytes(raw)


class PErr(Exception):
    pass


class Ser:
    """Recursive-descent parser/rewriter for PHP-serialized text.

    escaped=True  -> string delimiters are SQL-escaped (\") : dump level
    escaped=False -> raw PHP content level (plain ")
    """

    def __init__(self, buf, escaped=True):
        self.b = buf
        self.p = 0
        self.esc = escaped

    def fail(self, msg):
        raise PErr('%s @ %d: %r' % (msg, self.p, self.b[self.p:self.p + 40]))

    def expect(self, tok):
        if self.b[self.p:self.p + len(tok)] != tok:
            self.fail('expected ' + repr(tok))
        self.p += len(tok)

    def read_len(self):
        m = re.match(rb'\d+', self.b[self.p:])
        if not m:
            self.fail('bad length')
        self.p += m.end()
        return int(m.group())

    def walk_bytes(self, n):
        out = bytearray()
        remaining = n
        while remaining > 0:
            if self.p >= len(self.b):
                self.fail('string overrun')
            if self.b[self.p:self.p + 1] == b'\\':
                pair = self.b[self.p:self.p + 2]
                if pair not in ESCAPES:
                    self.fail('unknown escape ' + repr(pair))
                out += ESCAPES[pair]
                self.p += 2
            else:
                out += self.b[self.p:self.p + 1]
                self.p += 1
            remaining -= 1
        return bytes(out)

    def delim(self):
        return b'\\"' if self.esc else b'"'

    def expect_delim(self):
        d = self.delim()
        if self.b[self.p:self.p + len(d)] != d:
            self.fail('missing string terminator')
        self.p += len(d)

    def rw_scalar(self):
        st = self.p
        if self.b[self.p:self.p + 2] == b'N;':
            self.p += 2
            return self.b[st:self.p]
        e = self.b.find(b';', self.p)
        if e < 0:
            self.fail('unterminated scalar')
        self.p = e + 1
        return self.b[st:self.p]

    def read_string_raw(self):
        """Read s:N:delim raw delim at self.p; return raw content (no rewrite)."""
        self.expect(b's:')
        n = self.read_len()
        self.expect(b':')
        self.expect(self.delim())
        raw = self.walk_bytes(n)
        self.expect_delim()
        return raw

    def rw_string(self):
        raw = self.read_string_raw()
        new_raw = None
        if raw[:2] in (b'a:', b'O:', b's:', b'C:'):
            sub = Ser(raw, escaped=False)
            try:
                inner = sub.rw()
                if sub.p == len(raw):
                    new_raw = inner
            except PErr:
                new_raw = None
        if new_raw is None:
            new_raw = raw.replace(OLD, NEW)
        emit = sql_escape(new_raw) if self.esc else new_raw
        d = self.delim()
        out = b's:%d:%s%s%s' % (len(new_raw), d, emit, d)
        # PHP-serialized strings always carry a trailing ';' (part of the
        # encoding, also inside arrays) - consume and re-emit it.
        if self.b[self.p:self.p + 1] == b';':
            self.p += 1
            out += b';'
        return out

    def rw_members(self, count):
        return b''.join(self.rw_value() for _ in range(count))

    def rw_array(self):
        self.expect(b'a:')
        n = self.read_len()
        self.expect(b':{')
        members = self.rw_members(2 * n)
        self.expect(b'}')
        return b'a:%d:{' % n + members + b'}'

    def rw_object(self):
        self.expect(b'O:')
        self.read_len()          # class-name byte length
        self.expect(b':')
        cls = self.read_string_raw()
        self.expect(b':')
        n = self.read_len()
        self.expect(b':{')
        members = self.rw_members(2 * n)
        self.expect(b'}')
        d = self.delim()
        emit_cls = sql_escape(cls) if self.esc else cls
        return (b'O:%d:%s%s:%d:{' % (len(cls), d, emit_cls, n)) + members + b'}'

    def rw_custom(self):
        self.expect(b'C:')
        self.read_len()          # class-name byte length
        self.expect(b':')
        cls = self.read_string_raw()
        self.expect(b':')
        n = self.read_len()
        self.expect(b':{')
        raw = self.walk_bytes(n)
        self.expect(b'}')
        new_raw = raw.replace(OLD, NEW)
        d = self.delim()
        emit_cls = sql_escape(cls) if self.esc else cls
        emit_raw = sql_escape(new_raw) if self.esc else new_raw
        return (b'C:%d:%s%s:%d:{%s}' % (len(cls), d, emit_cls, len(new_raw), emit_raw))

    def rw_value(self):
        c = self.b[self.p:self.p + 2]
        if c == b's:':
            return self.rw_string()
        if c == b'a:':
            return self.rw_array()
        if c == b'O:':
            return self.rw_object()
        if c == b'C:':
            return self.rw_custom()
        if (c in (b'i:', b'b:', b'd:', b'R:', b'r:')) or c == b'N;':
            return self.rw_scalar()
        self.fail('not a serialized value token %r' % c)

    def rw(self):
        return self.rw_value()


VALUE_START = re.compile(
    rb"'(?=(a:\d+:\{|O:\d+:\"|C:\d+:\"|s:\d+:|b:[01];|i:-?\d+;|d:[0-9ENAI.+-]+;|N;))")


def find_values(data):
    """Yield (start, end) content byte ranges of SQL values that parse as
    complete serialized PHP values (content sits between SQL quotes)."""
    for m in VALUE_START.finditer(data):
        start = m.end()
        ser = Ser(data, escaped=True)
        ser.p = start
        try:
            ser.rw()
        except PErr:
            continue
        if data[ser.p:ser.p + 1] == b"'":
            yield start, ser.p


def collect(data):
    return [(s, e, sql_unescape(data[s:e])) for s, e in find_values(data)]


def deep_replace(obj):
    if isinstance(obj, dict):
        return {deep_replace(k): deep_replace(v) for k, v in obj.items()}
    if isinstance(obj, (list, tuple)):
        return [deep_replace(v) for v in obj]
    if isinstance(obj, bytes):
        return obj.replace(OLD, NEW)
    return obj


def report(data, label):
    vals = collect(data)
    n_ok = 0
    n_tok = 0
    unparsed_with_token = 0
    for _, _, raw in vals:
        try:
            phpserialize.loads(raw)
            n_ok += 1
        except Exception:
            if OLD in raw:
                unparsed_with_token += 1
        n_tok += raw.count(OLD)
    print('[%s] serialized values: %d | loads OK: %d | tokens inside: %d | '
          'unparseable-with-token: %d | tokens total: %d'
          % (label, len(vals), n_ok, n_tok, unparsed_with_token, data.count(OLD)))
    return vals, n_ok, n_tok, unparsed_with_token


def analyze():
    data = open(DUMP, 'rb').read()
    print('dump bytes:', len(data))
    report(data, 'analyze')
    vals, n_ok, n_tok, unp = report(data, 'analyze')  # noqa: F841
    for s, e, raw in vals:
        if OLD in raw:
            print('  TOKEN-IN-SERIALIZE @%d len=%d: %r' % (s, e - s, raw[:110]))


def bake():
    data = open(DUMP, 'rb').read()
    vals0, n_ok0, n_tok0, unp0 = report(data, 'before')
    if unp0:
        print('ABORT: %d serialized values contain the token but fail to parse '
              '— manual review needed' % unp0)
        sys.exit(1)
    shutil.copyfile(DUMP, SNAPSHOT)

    out = bytearray()
    pos = 0
    rewritten = 0
    no_token_but_changed = 0
    for s, e in find_values(data):
        if s < pos:
            continue
        ser = Ser(data, escaped=True)
        ser.p = s
        new_val = ser.rw()
        seg = data[s:e]
        if new_val != seg and OLD not in seg:
            no_token_but_changed += 1
            if no_token_but_changed <= 2:
                print('  round-trip diff @%d:\n   was: %r\n   now: %r' % (s, seg[:80], new_val[:80]))
        out += data[pos:s].replace(OLD, NEW)
        out += new_val
        pos = e
        rewritten += 1
    out += data[pos:].replace(OLD, NEW)
    new = bytes(out)
    print('values rewritten with byte-identical round-trip:', rewritten - no_token_but_changed)
    if no_token_but_changed:
        print('WARNING: %d value(s) changed without containing the token '
              '(escaping round-trip mismatch)' % no_token_but_changed)

    total_before = data.count(OLD)
    after_old, after_new = new.count(OLD), new.count(NEW)
    print('serialized values rewritten:', rewritten)
    print('tokens: total before=%d, OLD after=%d, NEW after=%d' %
          (total_before, after_old, after_new))
    if after_old != 0 or after_new != total_before:
        print('ABORT: token accounting mismatch')
        sys.exit(1)
    open(DUMP, 'wb').write(new)
    print('written %s: %d -> %d bytes' % (DUMP, len(data), len(new)))


def validate():
    data = open(DUMP, 'rb').read()
    ok = True
    vals, n_ok, n_tok, unp = report(data, 'after')
    if data.count(OLD) != 0:
        print('FAIL: OLD token still present'); ok = False
    if unp != 0:
        print('FAIL: unparseable serialized values'); ok = False
    if data.count(NEW) != 110:
        print('FAIL: expected exactly 110 NEW tokens, found %d' % data.count(NEW)); ok = False

    if os.path.exists(SNAPSHOT):
        old_vals = collect(open(SNAPSHOT, 'rb').read())
        print('semantic compare: %d values before vs %d after' % (len(old_vals), len(vals)))
        if len(old_vals) != len(vals):
            print('FAIL: serialized value count changed'); ok = False
        else:
            mismatch = 0
            for idx, ((_, _, oraw), (_, _, nraw)) in enumerate(zip(old_vals, vals)):
                try:
                    expected = deep_replace(phpserialize.loads(oraw))
                    actual = phpserialize.loads(nraw)
                    if expected != actual:
                        mismatch += 1
                        if mismatch <= 3:
                            print('  MISMATCH #%d\n   exp: %r\n   act: %r' % (idx, expected, actual))
                except Exception as ex:
                    mismatch += 1
                    print('  LOAD FAIL #%d: %s' % (idx, ex))
            print('semantic mismatches:', mismatch)
            if mismatch:
                ok = False
    else:
        print('NOTE: no pre-bake snapshot; semantic compare skipped')

    import subprocess
    r = subprocess.run([sys.executable, '/home/z/my-project/scripts/verify-sql.py'],
                       capture_output=True, text=True)
    print(r.stdout.strip())
    if r.returncode != 0:
        ok = False
    print('VALIDATE RESULT:', 'PASS' if ok else 'FAIL')
    sys.exit(0 if ok else 1)


if __name__ == '__main__':
    ap = argparse.ArgumentParser()
    ap.add_argument('--analyze', action='store_true')
    ap.add_argument('--bake', action='store_true')
    ap.add_argument('--validate', action='store_true')
    args = ap.parse_args()
    if args.analyze:
        analyze()
    if args.bake:
        bake()
    if args.validate:
        validate()
