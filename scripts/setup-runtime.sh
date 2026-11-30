#!/bin/bash
# BICE LMS - sandbox runtime setup (no root required)
# Installs static PHP 8.4 CLI + user-space MariaDB 11.4 under /home/z/my-project/runtime
set -e
BASE=/home/z/my-project
RT=$BASE/runtime
mkdir -p "$RT" "$BASE/tmp"

echo "== [1/4] Downloading static PHP 8.4.23 CLI =="
if [ ! -x "$RT/php/bin/php" ]; then
  curl -sL --max-time 300 -o "$BASE/tmp/php-cli.tar.gz" \
    "https://dl.static-php.dev/static-php-cli/common/php-8.4.23-cli-linux-x86_64.tar.gz"
  mkdir -p "$RT/php/bin"
  tar -xzf "$BASE/tmp/php-cli.tar.gz" -C "$RT/php/bin"
  chmod +x "$RT/php/bin/php" || true
fi
"$RT/php/bin/php" -v | head -1

echo "== [2/4] Downloading MariaDB 11.4.7 bintar (374MB, cached) =="
if [ ! -d "$RT/mariadb/mariadb-11.4.7-linux-systemd-x86_64" ]; then
  curl -sL --max-time 590 -o "$BASE/tmp/mariadb.tar.gz" \
    "https://archive.mariadb.org/mariadb-11.4.7/bintar-linux-systemd-x86_64/mariadb-11.4.7-linux-systemd-x86_64.tar.gz"
  mkdir -p "$RT/mariadb"
  tar -xzf "$BASE/tmp/mariadb.tar.gz" -C "$RT/mariadb"
fi
ls "$RT/mariadb"

echo "== [3/4] Verifying PHP extensions needed by WordPress =="
"$RT/php/bin/php" -m | grep -E "mysqli|pdo_mysql|gd|curl|mbstring|xml|zip|openssl" | sort | tr '\n' ' '
echo
echo "== [4/4] Done =="
