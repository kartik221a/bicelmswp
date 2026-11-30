#!/bin/bash
# BICE LMS - start the local PHP dev server for the WordPress site.
BASE=/home/z/my-project
PHP=$BASE/runtime/php-bulk/bin/php
WP=$BASE/wp-local
LOGDIR=$BASE/logs
mkdir -p "$LOGDIR"

# Router for pretty permalinks under php -S.
cat > "$WP/router.php" <<'ROUTER'
<?php
// php -S router: serve static files directly, route everything else to WordPress.
$path = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );

// Secure media must NEVER be served directly. On Apache/LiteSpeed (Hostinger)
// the .htaccess deny-all handles this; the built-in server ignores .htaccess,
// so mirror the rule here.
if ( $path && false !== strpos( $path, '/bice-secure-media/' ) ) {
    http_response_code( 403 );
    exit( 'Forbidden' );
}

if ( '/' !== $path && file_exists( __DIR__ . $path ) && ! is_dir( __DIR__ . $path ) ) {
    return false;
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/index.php';
ROUTER

# Already running?
if curl -s -o /dev/null --max-time 3 http://127.0.0.1:8080/ ; then
  echo "[php-server] already running on :8080"
else
  nohup "$PHP" -d error_reporting=E_ALL -d display_errors=0 \
    -S 127.0.0.1:8080 -t "$WP" "$WP/router.php" \
    > "$LOGDIR/php-server.log" 2>&1 &
  echo $! > "$BASE/runtime/php-server.pid"
  sleep 2
  if curl -s -o /dev/null --max-time 5 http://127.0.0.1:8080/ ; then
    echo "[php-server] started on http://127.0.0.1:8080 (pid $(cat $BASE/runtime/php-server.pid))"
  else
    echo "[php-server] FAILED"; tail -10 "$LOGDIR/php-server.log"; exit 1
  fi
fi
