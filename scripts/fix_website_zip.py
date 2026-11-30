#!/usr/bin/env python3
"""Rewrite wp-config.php inside website.zip (targeted byte replacement on the
original entry, preserving formatting and every other entry byte-for-byte).

Round 2 (already applied to the delivered zip): pre-filled Hostinger DB
credentials (password stays EDIT ME).
Round 3: pre-generate the 8 authentication keys & salts (fresh random values
each run) so the ONLY remaining edit in wp-config.php is DB_PASSWORD.
"""
import zipfile, shutil, sys, re, secrets

ZIP = '/home/z/my-project/hostable/website.zip'
BAK = '/tmp/website.pre-bake.zip'
OLD = b'YOUR-DOMAIN.com'
NEW = b'bice.annaadhya.com'

# Round-2 credential entries are already baked into the delivered zip
# (commit 0f0da79) - nothing left here; round 3 only bakes salts/keys.
REPLACEMENTS = []

SALT_COMMENT_OLD = (
    b" * EDIT ME \xe2\x80\x94 generate fresh values at https://api.wordpress.org/secret-key/1.1/salt/\n"
    b" * and paste the whole block here. Do not reuse the sample values below.")
SALT_COMMENT_NEW = (
    b" * Pre-generated unique values baked into this deployment.\n"
    b" * Do not reuse them on any other site or commit them to another repo.")

SALT_LINE = re.compile(rb"define\( '([A-Z_]+)',(\s+)'put your unique phrase here' \);")


def salt_replacements(data):
    """Fresh 64-hex values for the 8 key/salt lines, keeping the alignment."""
    reps = []
    for m in SALT_LINE.finditer(data):
        value = secrets.token_hex(32).encode()
        new = b"define( '" + m.group(1) + b"'," + m.group(2) + b"'" + value + b"' );"
        reps.append((m.group(0), new, True))
    if len(reps) != 8:
        print('ABORT: expected 8 salt lines, regex matched %d' % len(reps))
        sys.exit(1)
    reps.append((SALT_COMMENT_OLD, SALT_COMMENT_NEW, True))
    return reps


def rewrite(path, out_path):
    replaced = False
    with zipfile.ZipFile(path) as zin, \
         zipfile.ZipFile(out_path, 'w', zipfile.ZIP_DEFLATED, compresslevel=6) as zout:
        for info in zin.infolist():
            data = zin.read(info)
            if info.filename == 'wp-config.php':
                for old, new, required in salt_replacements(data):
                    c = data.count(old)
                    if c != 1:
                        msg = f'{c}x {old[:60]!r}'
                        if required:
                            print('ABORT: expected exactly 1 occurrence, found', msg)
                            sys.exit(1)
                        print('skip (optional):', msg)
                        continue
                    data = data.replace(old, new)
                replaced = True
                ni = zipfile.ZipInfo(info.filename, date_time=info.date_time)
                ni.external_attr = info.external_attr
                ni.compress_type = zipfile.ZIP_DEFLATED
                zout.writestr(ni, data)
            else:
                zout.writestr(info, data)
    return replaced


if __name__ == '__main__':
    mode = sys.argv[1] if len(sys.argv) > 1 else 'check'
    if mode == 'rewrite':
        shutil.copyfile(ZIP, BAK)
        n_before = len(zipfile.ZipFile(ZIP).infolist())
        if not rewrite(ZIP, '/tmp/website.new.zip'):
            print('ABORT: wp-config.php not found'); sys.exit(1)
        shutil.move('/tmp/website.new.zip', ZIP)
        n_after = len(zipfile.ZipFile(ZIP).infolist())
        print(f'wp-config.php rewritten; entries {n_before} -> {n_after}')
        with zipfile.ZipFile(ZIP) as z:
            bad = z.testzip()
            print('zip integrity:', 'OK' if bad is None else f'BAD: {bad}')
            cfg = z.read('wp-config.php')
            for line in cfg.split(b'\n'):
                if b'WP_HOME' in line or b'WP_SITEURL' in line or b'Live domain' in line:
                    print('  ', line.decode().strip())
            for m in re.finditer(rb"define\( '([A-Z_]+)',\s+'([0-9a-f]{64})' \);", cfg):
                print('   salt baked:', m.group(1).decode(), '-', len(m.group(2)), 'hex chars')
            print('remaining sample salt lines:', cfg.count(b'put your unique phrase here'))
            print('EDIT_ME markers left:')
            for line in cfg.split(b'\n'):
                if b'EDIT_ME' in line:
                    print('  ', line.decode().strip())
            hits = sum(z.read(i).count(OLD) for i in z.infolist() if not i.is_dir())
            print('placeholder occurrences left in zip:', hits)
    elif mode == 'check':
        with zipfile.ZipFile(ZIP) as z:
            print(z.read('wp-config.php').decode('utf-8', 'replace'))
