#!/usr/bin/env python3
"""Rebuild hostable/website.zip by targeted entry replacement (byte-preserving).

For every entry of the git-HEAD zip, copy it through unchanged EXCEPT the three
modified bice-firebase-auth files, whose content comes from wp-local/ (source of
truth). Order, timestamps and metadata of all other entries stay identical.
"""
import zipfile, os, sys

REPO = '/home/z/my-project'
OUT = f'{REPO}/hostable/website.zip'
SRC_ZIP = '/tmp/orig-website.zip'

OVERLAY = {
    'wp-content/plugins/bice-firebase-auth/bice-firebase-auth.php',
    'wp-content/plugins/bice-firebase-auth/includes/rest.php',
    'wp-content/plugins/bice-firebase-auth/assets/auth.js',
}

new_data = {}
for rel in OVERLAY:
    with open(f'{REPO}/wp-local/{rel}', 'rb') as fh:
        new_data[rel] = fh.read()

with zipfile.ZipFile(SRC_ZIP) as zin, \
     zipfile.ZipFile(OUT, 'w', zipfile.ZIP_DEFLATED, compresslevel=6) as zout:
    for info in zin.infolist():
        data = new_data[info.filename] if info.filename in OVERLAY else zin.read(info)
        zout.writestr(info, data)

with zipfile.ZipFile(OUT) as zn, zipfile.ZipFile(SRC_ZIP) as zo:
    assert zn.namelist() == zo.namelist(), 'entry list changed'
    assert zn.read('wp-config.php') == zo.read('wp-config.php'), 'wp-config.php changed'
    rest = zn.read('wp-content/plugins/bice-firebase-auth/includes/rest.php').decode()
    js = zn.read('wp-content/plugins/bice-firebase-auth/assets/auth.js').decode()
    php = zn.read('wp-content/plugins/bice-firebase-auth/bice-firebase-auth.php').decode()
    assert 'bice_fa_send_verification_email' in rest and "'requestType' => 'VERIFY_EMAIL'" in rest
    assert 'verification_required' in js
    assert "BICE_FA_VERSION', '1.1.0'" in php
print('rebuilt OK: entries+order+wp-config preserved; verification flow present')
print('size MB:', round(os.path.getsize(OUT) / 1048576, 1))
