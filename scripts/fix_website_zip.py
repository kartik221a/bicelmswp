#!/usr/bin/env python3
"""Rewrite wp-config.php inside website.zip with the live domain, using
targeted byte replacement on the original entry (preserves formatting)."""
import zipfile, shutil, sys

ZIP = '/home/z/my-project/hostable/website.zip'
BAK = '/tmp/website.pre-bake.zip'
OLD = b'YOUR-DOMAIN.com'
NEW = b'bice.annaadhya.com'

REPLACEMENTS = [
    # required (must appear exactly once each)
    (b"define( 'WP_HOME', 'https://YOUR-DOMAIN.com' );",
     b"define( 'WP_HOME', 'https://bice.annaadhya.com' );", True),
    (b"define( 'WP_SITEURL', 'https://YOUR-DOMAIN.com' );",
     b"define( 'WP_SITEURL', 'https://bice.annaadhya.com' );", True),
    # optional comment refresh (em-dash tolerant)
    (b" * EDIT ME \xe2\x80\x94 your live domain (same value in both lines).",
     b" * Live domain - already set to https://bice.annaadhya.com (no edit needed).", False),
]


def rewrite(path, out_path):
    replaced = False
    with zipfile.ZipFile(path) as zin, \
         zipfile.ZipFile(out_path, 'w', zipfile.ZIP_DEFLATED, compresslevel=6) as zout:
        for info in zin.infolist():
            data = zin.read(info)
            if info.filename == 'wp-config.php':
                for old, new, required in REPLACEMENTS:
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
            hits = sum(z.read(i).count(OLD) for i in z.infolist() if not i.is_dir())
            print('placeholder occurrences left in zip:', hits)
    elif mode == 'check':
        with zipfile.ZipFile(ZIP) as z:
            cfg = z.read('wp-config.php')
            print(cfg.decode('utf-8', 'replace'))
