#!/usr/bin/env python3
"""Bake the Gourav administrator account + real mailbox into database.sql.

- WP user #1 becomes user_login 'Gourav' with a WP 7.x password hash.
  WP 7.1.5 wp_check_password() verifies hashes starting with '$wp' as:
      bcrypt( base64( hmac_sha384(password, 'wp-sha384') ) )
  against substr(hash, 3)  ->  we store '$wp' + '$2y$12$...' exactly.
- user_nicename/display_name/nickname/first_name -> Gourav.
- 'admin@bice-learning.local' placeholder replaced by the admin mailbox in:
  * bwp_users row (plain string)
  * bwp_options admin_email (plain string)
  * WooCommerce plain option values (stock recipient, from address, POS email)
  * serialized values (Tutor email_from_address, PayPal email/receiver_email)
    where the s:N: length prefix is recomputed.
- user_url keeps https://bice.annaadhya.com so the domain count stays at 110.

Validation: exact occurrence counts, phpserialize round-trip of EVERY
serialized value before/after, domain count, then verify-sql.py.

Usage: python3 bake_admin_user.py            (bake + validate)
       python3 bake_admin_user.py --check    (report only, no writes)
"""
import base64, hashlib, hmac, re, shutil, subprocess, sys

try:
    import bcrypt
except ImportError:
    subprocess.run([sys.executable, '-m', 'pip', 'install', '-q', 'bcrypt'], check=True)
    import bcrypt

sys.path.insert(0, '/home/z/my-project/scripts')
import phpserialize
from bake_domain import collect  # serialized-value locator + sql_unescape

DUMP = '/home/z/my-project/hostable/database.sql'
SNAPSHOT = '/tmp/database.pre-admin.sql'
VERIFY = '/home/z/my-project/scripts/verify-sql.py'

EMAIL_OLD = b'admin@bice-learning.local'
EMAIL_NEW = b'gourav@annaadhya.com'
PASSWORD = '@Gourav085'

USERS_ROW_OLD = (b"(1,'bice_admin',"
                 b"'$wp$2y$12$16gdhrpe4LW8.mTxzskMke9GhFKTWSOIuvuSOl4NzyDaWLMxIs9QC',"
                 b"'bice_admin','admin@bice-learning.local','https://bice.annaadhya.com',"
                 b"'2026-11-26 13:00:48','',0,'bice_admin'),")


def wp_hash_password(pw, cost=12):
    """WordPress 7.x bcrypt hash, verified exactly like wp_check_password()."""
    msg = base64.b64encode(hmac.new(b'wp-sha384', pw.encode(), hashlib.sha384).digest())
    raw = bcrypt.hashpw(msg, bcrypt.gensalt(rounds=cost, prefix=b'2b')).decode()
    assert raw.startswith('$2b$'), raw[:8]
    stored = '$wp' + '$2y$' + raw[4:]
    # same check wp_check_password() performs: password_verify(msg, substr(stored,3))
    try:
        assert bcrypt.checkpw(msg, stored[3:].encode())
    except ValueError:
        # some libbcrypt builds refuse the $2y$ salt label; 2b/2y are identical
        assert bcrypt.checkpw(msg, ('$2b$' + stored[6:]).encode())
    assert re.fullmatch(r'\$wp\$2y\$12\$[./A-Za-z0-9]{53}', stored), stored
    return stored


def build_replacements(data):
    stored = wp_hash_password(PASSWORD).encode()
    users_row_new = (b"(1,'Gourav','" + stored + b"','gourav','" + EMAIL_NEW +
                     b"','https://bice.annaadhya.com','2026-11-26 13:00:48','',0,'Gourav'),")
    # serialized blob token with recomputed length prefix (dump layer: \")
    ser_old = b's:%d:\\"%s\\"' % (len(EMAIL_OLD), EMAIL_OLD)
    ser_new = b's:%d:\\"%s\\"' % (len(EMAIL_NEW), EMAIL_NEW)
    return [
        # 1. users row: login Gourav, bcrypt pass, nicename, email, display name
        (USERS_ROW_OLD, users_row_new, 1),
        # 2. nickname meta
        (b"(1,1,'nickname','bice_admin')", b"(1,1,'nickname','Gourav')", 1),
        # 3. first name meta
        (b"(2,1,'first_name','')", b"(2,1,'first_name','Gourav')", 1),
        # 4. site admin email option
        (b"(7,'admin_email','" + EMAIL_OLD + b"','on')",
         b"(7,'admin_email','" + EMAIL_NEW + b"','on')", 1),
        # 5. serialized values (Tutor + PayPal settings): length prefix rebuilt
        (ser_old, ser_new, None),
        # 6. remaining plain WooCommerce option values
        (b"'" + EMAIL_OLD + b"'", b"'" + EMAIL_NEW + b"'", None),
    ]


def deep_swap(obj):
    if isinstance(obj, dict):
        return {deep_swap(k): deep_swap(v) for k, v in obj.items()}
    if isinstance(obj, (list, tuple)):
        return [deep_swap(v) for v in obj]
    if isinstance(obj, bytes):
        return obj.replace(EMAIL_OLD, EMAIL_NEW)
    return obj


def load_any(raw):
    """phpserialize.loads with structural validation for O: objects
    (returns None sentinel for objects - they carry no replaceable tokens)."""
    try:
        return phpserialize.loads(raw)
    except ValueError as ex:
        if 'object_hook' in str(ex):
            phpserialize.loads(raw, object_hook=phpserialize.phpobject)
            return None
        raise


def validate(before, after):
    ok = True
    if after.count(EMAIL_OLD) != 0:
        print('FAIL: old email still present:', after.count(EMAIL_OLD)); ok = False
    if after.count(b'bice_admin') != 0:
        print('FAIL: bice_admin still present:', after.count(b'bice_admin')); ok = False
    if after.count(EMAIL_NEW) != 8:
        print('FAIL: expected 8 new-email occurrences, found', after.count(EMAIL_NEW)); ok = False
    if after.count(b'bice.annaadhya.com') != 110:
        print('FAIL: live-domain count changed:', after.count(b'bice.annaadhya.com')); ok = False

    vals_b = collect(before)
    vals_a = collect(after)
    print('serialized values: %d before vs %d after' % (len(vals_b), len(vals_a)))
    if len(vals_b) != len(vals_a):
        print('FAIL: serialized value count changed'); ok = False
    else:
        changed = 0
        bad = 0
        for idx, ((_, _, rb), (_, _, ra)) in enumerate(zip(vals_b, vals_a)):
            try:
                exp = load_any(rb)
                act = load_any(ra)
                if rb != ra:
                    changed += 1
                    if exp is None or act is None:
                        continue  # O: object - byte-diff tracked, no tokens inside
                    expected = deep_swap(exp)
                    if expected != act:
                        bad += 1
                        print('  SEMANTIC MISMATCH #%d\n   exp: %r\n   act: %r' % (idx, expected, act)[:300])
            except Exception as ex:
                bad += 1
                print('  LOAD FAIL #%d: %s' % (idx, ex))
        print('serialized values changed: %d | semantic mismatches: %d' % (changed, bad))
        if bad:
            ok = False

    r = subprocess.run([sys.executable, VERIFY], capture_output=True, text=True)
    print(r.stdout.strip())
    if r.returncode != 0:
        ok = False
    print('VALIDATE RESULT:', 'PASS' if ok else 'FAIL')
    return ok


if __name__ == '__main__':
    if '--validate' in sys.argv:
        before = open(SNAPSHOT, 'rb').read()
        sys.exit(0 if validate(before, open(DUMP, 'rb').read()) else 1)
    check_only = '--check' in sys.argv
    data = open(DUMP, 'rb').read()
    print('hash for %r -> %s (len %d)' % (PASSWORD, wp_hash_password(PASSWORD), 63))
    reps = build_replacements(data)
    new = data
    print('--- replacements ---')
    for old, newb, expected in reps:
        c = new.count(old)
        label = expected if expected is not None else '>=1'
        status = 'OK' if (c == expected or (expected is None and c >= 1)) else 'FAIL'
        print('%s: %dx (expected %s) %r' % (status, c, label, old[:70]))
        if status == 'FAIL':
            sys.exit(1)
        new = new.replace(old, newb)
    print('counts after: old email=%d, new email=%d, bice_admin=%d, Gourav=%d'
          % (new.count(EMAIL_OLD), new.count(EMAIL_NEW), new.count(b'bice_admin'),
             new.count(b'Gourav')))
    if check_only:
        print('CHECK ONLY - nothing written')
        sys.exit(0)
    shutil.copyfile(DUMP, SNAPSHOT)
    open(DUMP, 'wb').write(new)
    print('written %s: %d -> %d bytes' % (DUMP, len(data), len(new)))
    before = open(SNAPSHOT, 'rb').read()
    sys.exit(0 if validate(before, open(DUMP, 'rb').read()) else 1)
