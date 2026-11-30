#!/usr/bin/env python3
"""Inspect WP 7.1.5 password hash/verify implementation + placeholder email spots."""
import re, zipfile

z = zipfile.ZipFile('/home/z/my-project/hostable/website.zip')

def show(name, needle, before=4, after=30):
    src = z.read(name).decode('utf-8', 'replace').split('\n')
    for i, line in enumerate(src):
        if needle in line:
            print(f'===== {name} : {needle} (line {i+1}) =====')
            for j in range(max(0, i-before), min(len(src), i+after)):
                print(f'{j+1:5d} {src[j]}')
            print()

show('wp-includes/pluggable.php', 'function wp_hash_password', 0, 25)
show('wp-includes/pluggable.php', 'function wp_check_password', 0, 40)
show('wp-includes/functions.php', 'CheckPassword( $message', 15, 10)

# password fields / bcrypt helpers elsewhere
for name in z.namelist():
    if name.startswith('wp-includes/') and name.endswith('.php'):
        s = z.read(name).decode('utf-8', 'replace')
        if 'wp_hash_password' in s and 'pluggable' not in name:
            pass
        for i, line in enumerate(s):
            if 'password_verify(' in line or "str_starts_with( $hash, '$wp$' )" in line:
                print(f'{name}:{i+1}: {line.strip()[:120]}')

# email occurrences in dump
s = open('/home/z/my-project/hostable/database.sql', encoding='utf-8', errors='replace').read()
print('===== admin@bice-learning.local occurrences =====')
start = 0
n = 0
while True:
    i = s.find('admin@bice-learning.local', start)
    if i < 0:
        break
    n += 1
    ctx = s[max(0, i-160):i+80].replace('\n', ' | ')
    print(f'[{n}] ...{ctx}')
    start = i + 1
