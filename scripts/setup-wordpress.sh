#!/bin/bash
# BICE LMS - download WordPress core + plugins + wp-cli, then install WP into bice_lms DB
set -e
BASE=/home/z/my-project
WP=$BASE/wp-local
PHP=$BASE/runtime/php-bulk/bin/php
WPCLI=$BASE/runtime/wp-cli.phar
TMP=$BASE/tmp
mkdir -p "$WP" "$TMP"

dl() { # url outfile
  if [ ! -s "$2" ]; then curl -sL --max-time 400 -o "$2" "$1" && echo "[dl ok] $2 ($(du -h "$2" | cut -f1))" || echo "[dl FAIL] $1"; else echo "[cached] $2"; fi
}

echo "== [1/4] Downloads =="
dl "https://wordpress.org/latest.zip" "$TMP/wordpress.zip" &
dl "https://downloads.wordpress.org/plugin/elementor.latest-stable.zip" "$TMP/elementor.zip" &
dl "https://downloads.wordpress.org/plugin/tutor.latest-stable.zip" "$TMP/tutor.zip" &
dl "https://downloads.wordpress.org/plugin/woocommerce.latest-stable.zip" "$TMP/woocommerce.zip" &
dl "https://downloads.wordpress.org/plugin/razorpay.latest-stable.zip" "$TMP/razorpay.zip" &
dl "https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar" "$WPCLI" &
wait

echo "== [2/4] Extract WordPress core =="
if [ ! -f "$WP/wp-load.php" ]; then
  unzip -q -o "$TMP/wordpress.zip" -d "$BASE/tmp/wp-extract"
  cp -a "$BASE/tmp/wp-extract/wordpress/." "$WP/"
fi
echo "core files: $(ls "$WP" | tr '\n' ' ')"

echo "== [3/4] Extract plugins =="
mkdir -p "$WP/wp-content/plugins"
for p in elementor tutor woocommerce razorpay; do
  if [ ! -d "$WP/wp-content/plugins/$p" ] && [ -s "$TMP/$p.zip" ]; then
    unzip -q -o "$TMP/$p.zip" -d "$WP/wp-content/plugins/" && echo "[plugin] $p extracted"
  fi
done
ls "$WP/wp-content/plugins"

echo "== [4/4] Done =="
