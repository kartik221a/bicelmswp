#!/bin/bash
# BICE LMS - start local dev services (MariaDB + checks). Idempotent.
BASE=/home/z/my-project
RT=$BASE/runtime
MB=$RT/mariadb/mariadb-11.4.7-linux-systemd-x86_64
PHP=$RT/php-bulk/bin/php
SOCK=$RT/mysql.sock
DATA=$RT/mysql-data
LOGDIR=$BASE/logs
mkdir -p "$LOGDIR"

# 1. MariaDB
if "$MB/bin/mariadb" -h127.0.0.1 -P3306 -uroot -e "SELECT 1" >/dev/null 2>&1; then
  echo "[mariadb] already running"
else
  nohup "$MB/bin/mariadbd" \
    --basedir="$MB" \
    --datadir="$DATA" \
    --socket="$SOCK" \
    --port=3306 \
    --bind-address=127.0.0.1 \
    --skip-networking=0 \
    --log-error="$LOGDIR/mariadb.err" \
    --pid-file="$RT/mariadb.pid" \
    > "$LOGDIR/mariadb.out" 2>&1 &
  for i in $(seq 1 40); do
    if "$MB/bin/mariadb" -h127.0.0.1 -P3306 -uroot -e "SELECT 1" >/dev/null 2>&1; then
      echo "[mariadb] started (pid $(cat $RT/mariadb.pid 2>/dev/null))"; break
    fi
    sleep 0.5
    if [ $i -eq 40 ]; then echo "[mariadb] FAILED TO START"; tail -20 "$LOGDIR/mariadb.err"; exit 1; fi
  done
fi

# 2. Ensure databases/users exist
"$MB/bin/mariadb" -h127.0.0.1 -P3306 -uroot <<'SQL'
CREATE DATABASE IF NOT EXISTS bice_lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'bice'@'localhost' IDENTIFIED BY 'bice_local_dev_2026';
CREATE USER IF NOT EXISTS 'bice'@'127.0.0.1' IDENTIFIED BY 'bice_local_dev_2026';
GRANT ALL PRIVILEGES ON bice_lms.* TO 'bice'@'localhost';
GRANT ALL PRIVILEGES ON bice_lms.* TO 'bice'@'127.0.0.1';
FLUSH PRIVILEGES;
SQL
echo "[mariadb] database bice_lms ready"

# 3. PHP sanity check
echo "[php] $($PHP -v | head -1)"
echo "READY"
