#!/usr/bin/env python3
"""Rebuild hostable/website.zip for firebase-auth v1.1.1 (byte-preserving) and
build the fast micro-update zip hostable/firebase-auth-v1.1.1.zip.

Big zip: every entry of the git-HEAD zip is copied through unchanged EXCEPT the
four modified bice-firebase-auth files (content from wp-local/, source of truth).
Order, timestamps and metadata of all other entries stay identical.
"""
import zipfile, os, sys, subprocess

REPO = '/home/z/my-project'
OUT = f'{REPO}/hostable/website.zip'
SRC_ZIP = '/tmp/orig-website.zip'
MICRO = f'{REPO}/hostable/firebase-auth-v1.1.1.zip'
PLUG = 'wp-content/plugins/bice-firebase-auth/'

OVERLAY = [
    'bice-firebase-auth.php',
    'includes/rest.php',
    'includes/settings.php',
    'assets/auth.js',
]

# 1. Source zip from git HEAD.
with open(SRC_ZIP, 'wb') as fh:
    fh.write(subprocess.run(
        ['git', '-C', REPO, 'show', 'HEAD:hostable/website.zip'],
        check=True, capture_output=True).stdout)

new_data = {}
for rel in OVERLAY:
    with open(f'{REPO}/wp-local/{PLUG}{rel}', 'rb') as fh:
        new_data[PLUG + rel] = fh.read()

# 2. Byte-preserving rewrite.
with zipfile.ZipFile(SRC_ZIP) as zin, \
     zipfile.ZipFile(OUT, 'w', zipfile.ZIP_DEFLATED, compresslevel=6) as zout:
    for info in zin.infolist():
        data = new_data[info.filename] if info.filename in new_data else zin.read(info)
        zout.writestr(info, data)

# 3. Micro zip: only the plugin folder, same relative paths as public_html.
with zipfile.ZipFile(MICRO, 'w', zipfile.ZIP_DEFLATED, compresslevel=9) as mz:
    for rel, data in new_data.items():
        mz.writestr(rel, data)

# 4. Verify.
with zipfile.ZipFile(OUT) as zn, zipfile.ZipFile(SRC_ZIP) as zo:
    assert zn.namelist() == zo.namelist(), 'entry list changed'
    assert zn.read('wp-config.php') == zo.read('wp-config.php'), 'wp-config.php changed'
    php = zn.read(PLUG + 'bice-firebase-auth.php').decode()
    rest = zn.read(PLUG + 'includes/rest.php').decode()
    st = zn.read(PLUG + 'includes/settings.php').decode()
    js = zn.read(PLUG + 'assets/auth.js').decode()
    assert "BICE_FA_VERSION', '1.1.1'" in php and 'BICE Firebase Auth v' in php
    assert 'bice_fa_last_mail_failure' in rest
    assert 'bice_fa_last_mail_failure' in st
    assert 'verification_required' in js
with zipfile.ZipFile(MICRO) as mz:
    assert len(mz.namelist()) == 4
    assert "BICE_FA_VERSION', '1.1.1'" in mz.read(PLUG + 'bice-firebase-auth.php').decode()
print('big zip OK (entries/order/wp-config preserved, v1.1.1 present) size MB:',
      round(os.path.getsize(OUT) / 1048576, 1))
print('micro zip OK (4 files) size KB:', round(os.path.getsize(MICRO) / 1024, 1))
