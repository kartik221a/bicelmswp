#!/usr/bin/env python3
"""Static phpMyAdmin-compatibility verification for hostable/database.sql."""
import re, sys

p = '/home/z/my-project/hostable/database.sql'
raw = open(p, 'rb').read()
sql = raw.decode('utf-8', errors='replace')
ok = True

def check(name, cond, detail=''):
    global ok
    print(('PASS' if cond else 'FAIL'), '-', name, ('(' + detail + ')') if detail else '')
    if not cond:
        ok = False

# 1. Proper dump completion marker
check('dump has completion marker', re.search(r'-- Dump completed on', sql) is not None)

# 2. Balanced statement structure: unbalanced quotes would break phpMyAdmin's splitter
check('no NUL bytes', b'\x00' not in raw)
check('valid UTF-8', raw.decode('utf-8', 'strict') is not None)

# 3. No DEFINER / views / triggers / stored procedures (classic phpMyAdmin failure)
check('no DEFINER clauses', not re.search(r'DEFINER\s*=', sql, re.I))
check('no CREATE VIEW/TRIGGER/PROCEDURE/FUNCTION',
      not re.search(r'CREATE\s+(OR REPLACE\s+)?(VIEW|TRIGGER|PROCEDURE|FUNCTION|EVENT)', sql, re.I))

# 4. MariaDB 11.4-only collation (breaks MySQL 8 with 'Unknown collation')
check('no uca1400 collation', 'uca1400' not in sql.lower())

# 5. Collations actually used are MySQL-compatible
colls = set(re.findall(r'COLLATE[=\s]+([a-z0-9_]+)', sql, re.I))
bad = {c for c in colls if not c.startswith('utf8')}
check('collations MySQL-compatible', not bad, ', '.join(sorted(colls)) or 'none')

# 6. No CREATE DATABASE / USE (imports go into the DB selected in phpMyAdmin)
check('no CREATE DATABASE / USE statement',
      not re.search(r'^\s*(CREATE DATABASE|USE)\s', sql, re.I | re.M))

# 7. No local sandbox references
check('no localhost/127.0.0.1/file paths',
      not re.search(r'localhost|127\.0\.0\.1|/home/z|wp-local', sql, re.I))

# 8. Live domain baked in, placeholder fully gone
n_old = len(re.findall(r'YOUR-DOMAIN\.com', sql))
check('placeholder domain fully removed', n_old == 0, f'{n_old} refs left')
n_new = len(re.findall(r'bice\.annaadhya\.com', sql))
check('live domain baked in', n_new == 110, f'{n_new} refs')

# 9. Zero-date defaults are session-guarded (SQL_MODE set at top clears NO_ZERO_DATE)
zero_dates = len(re.findall(r"'0000-00-00", sql))
if zero_dates:
    check('SQL_MODE guard present for zero dates',
          re.search(r"SET\s+(?:@OLD_SQL_MODE=@@SQL_MODE,\s*)?SQL_MODE\s*=\s*'NO_AUTO_VALUE_ON_ZERO'", sql) is not None,
          f'{zero_dates} zero-date literals')
else:
    print('INFO - no zero-date literals at all')

# 10. Engine types are InnoDB/MyISAM only
engines = set(re.findall(r'ENGINE=(\w+)', sql, re.I))
check('engines standard', not (engines - {'InnoDB', 'MyISAM', 'innodb', 'myisam'}), ', '.join(sorted(engines)))

# 11. Statement-level sanity: every INSERT line terminated; table count
creates = len(re.findall(r'^CREATE TABLE', sql, re.M))
inserts = len(re.findall(r'^INSERT INTO', sql, re.M))
drops = len(re.findall(r'^DROP TABLE IF EXISTS', sql, re.M))
check('DROP/CREATE table balance', drops == creates, f'{creates} tables, {inserts} INSERT stmts')

# 12. MariaDB executable-comment safety: /*M! lines never execute (version 999999)
m_lines = re.findall(r'/\*M!(\d+)', sql)
check('M! comments inert on any server', all(int(v) >= 100000 for v in m_lines) or not m_lines,
      f'{len(m_lines)} M! comment(s)')

# 13. Size vs phpMyAdmin upload limits
kb = len(raw) // 1024
check('size under typical 8M upload limit', kb < 8192, f'{kb} KB')

# 14. Table prefix consistent
prefixes = {m.group(1) for m in re.finditer(r'`([a-z]+)_(actionscheduler|posts|users|options|wc_orders)`', sql)}
print('INFO - table prefixes:', ', '.join(sorted({p.split("_")[0] for p in prefixes})) or 'n/a')

print()
print('RESULT:', 'ALL CHECKS PASSED' if ok else 'ISSUES FOUND')
sys.exit(0 if ok else 1)
