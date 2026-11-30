#!/usr/bin/env python3
"""Inspect WP version, password hashing setup, and SQL dump user rows."""
import re, zipfile

ZIP = '/home/z/my-project/hostable/website.zip'
SQL = '/home/z/my-project/hostable/database.sql'

z = zipfile.ZipFile(ZIP)

# 1. WP version
d = z.read('wp-includes/version.php').decode()
m = re.search(r"wp_version = '([^']+)'", d)
print('WP version:', m.group(1) if m else '?')

# 2. extract class-phpass.php for porting
src = z.read('wp-includes/class-phpass.php').decode()
open('/tmp/class-phpass.php', 'w').write(src)
print('class-phpass.php extracted,', len(src), 'bytes')

# 3. who constructs PasswordHash and with which rounds
for name in z.namelist():
    if name.startswith('wp-includes/') and name.endswith('.php'):
        s = z.read(name).decode('utf-8', 'replace')
        for i, line in enumerate(s.split('\n'), 1):
            if 'new PasswordHash(' in line:
                print(f'{name}:{i}: {line.strip()[:130]}')

# 4. dump users row
s = open(SQL, encoding='utf-8', errors='replace').read()
t = 'INSERT INTO ' + chr(96) + 'bwp_users' + chr(96)
i = s.find(t)
print('--- bwp_users region ---')
print(s[i:i+1600] if i >= 0 else 'NOT FOUND')

# 5. usermeta rows for user 1 tail
a = s.find('(15,1,')
b = s.find('(35,3,')
print('--- usermeta rows 15..34 (user 1 tail) ---')
print(s[a:b] if 0 <= a < b else 'not found')

# 6. reference counts
for pat in ['session_tokens', 'bice_admin', 'admin@bice-learning.local', 'user_activation_key']:
    print(f'count {pat!r}:', s.count(pat))
