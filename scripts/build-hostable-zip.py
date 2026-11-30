#!/usr/bin/env python3
"""Build hostable/website.zip — the complete deployment package for Hostinger.

Layout after extraction (directly inside public_html/):
  index.php, wp-admin/, wp-includes/, wp-content/ (all plugins + theme + media),
  .htaccess, wp-config.php (placeholder credentials — fill in during deploy).
"""
import os
import zipfile

ROOT = "/home/z/my-project/wp-local"
OUT = "/home/z/my-project/hostable/website.zip"

EXCLUDE_FILES = {
    "wp-config.php",          # replaced with the placeholder template
    "router.php",             # php -S dev router, not for production
    "wp-content/debug.log",
    "wp-content/bice-secure-media/index.php",  # keep? it IS wanted — see whitelist below
}
EXCLUDE_DIRS = {
    "wp-content/wc-logs",
    "wp-content/upgrade",
    "wp-content/et-cache",
    "wp-content/uploads/wc-logs",
}
EXCLUDE_SUFFIXES = (".log",)

WHITELIST_KEEP = {
    "wp-content/bice-secure-media/index.php",  # protect dir listing
}


def excluded(rel: str, is_dir: bool) -> bool:
    if rel in WHITELIST_KEEP:
        return False
    if rel in EXCLUDE_FILES:
        return True
    for d in EXCLUDE_DIRS:
        if rel == d or rel.startswith(d + "/"):
            return True
    if not is_dir and rel.endswith(EXCLUDE_SUFFIXES):
        return True
    return False


def main() -> None:
    # 1. Placeholder wp-config template.
    config = """<?php
/**
 * BICE LMS — WordPress configuration (DEPLOYMENT TEMPLATE).
 * Edit the values marked EDIT ME during Hostinger deployment.
 * Never commit the filled-in version to git.
 */

// ** EDIT ME — MySQL settings from Hostinger hPanel -> Databases ** //
define( 'DB_NAME', 'YOUR_DATABASE_NAME' );       // e.g. u123456789_bice
define( 'DB_USER', 'YOUR_DATABASE_USER' );
define( 'DB_PASSWORD', 'YOUR_DATABASE_PASSWORD' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 * EDIT ME — generate fresh values at https://api.wordpress.org/secret-key/1.1/salt/
 * and paste the whole block here. Do not reuse the sample values below.
 */
define( 'AUTH_KEY',         'put your unique phrase here' );
define( 'SECURE_AUTH_KEY',  'put your unique phrase here' );
define( 'LOGGED_IN_KEY',    'put your unique phrase here' );
define( 'NONCE_KEY',        'put your unique phrase here' );
define( 'AUTH_SALT',        'put your unique phrase here' );
define( 'SECURE_AUTH_SALT', 'put your unique phrase here' );
define( 'LOGGED_IN_SALT',   'put your unique phrase here' );
define( 'NONCE_SALT',       'put your unique phrase here' );
/**#@-*/

/**
 * EDIT ME — the database dump uses the bwp_ table prefix.
 * Keep this exactly as it is unless you import with a different prefix.
 */
$table_prefix = 'bwp_';

/**
 * EDIT ME — your live domain (same value in both lines).
 */
define( 'WP_HOME', 'https://YOUR-DOMAIN.com' );
define( 'WP_SITEURL', 'https://YOUR-DOMAIN.com' );

/**
 * Production hardening.
 */
define( 'WP_DEBUG', false );
define( 'WP_DEBUG_LOG', false );
define( 'WP_DEBUG_DISPLAY', false );
define( 'SCRIPT_DEBUG', false );
define( 'DISALLOW_FILE_EDIT', true );

define( 'WP_MEMORY_LIMIT', '512M' );
define( 'WP_MAX_MEMORY_LIMIT', '512M' );

/**
 * Firebase Web API config (PUBLIC client identifiers only).
 * EDIT ME — from Firebase console -> Project settings -> Your apps.
 * The PRIVATE service-account JSON must never be stored here or in git.
 */
define( 'BICE_FIREBASE_PROJECT_ID', '' );   // e.g. bice-lms
define( 'BICE_FIREBASE_API_KEY', '' );      // AIza... web API key

/* Add any custom values between this line and the "stop editing" line. */

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
"""
    cfg_tmp = "/tmp/wp-config-deploy.php"
    with open(cfg_tmp, "w") as f:
        f.write(config)

    # 2. Root .htaccess (WP rewrites + baseline protection).
    htaccess = """# BICE LMS — Apache/LiteSpeed configuration
# BEGIN WordPress
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule ^bice-stream/?$ index.php?bice_stream=1 [L]
RewriteRule ^bice-download/?$ index.php?bice_download=1 [L]
RewriteRule ^bice-certificate/?$ index.php?bice_certificate=1 [L]
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
RewriteBase /
RewriteRule ^index\\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>
# END WordPress

# Protect the secure media store (videos + resources).
# Only the signed /bice-stream/ and /bice-download/ endpoints may open these files.
RedirectMatch 403 ^/wp-content/bice-secure-media/.*$

# Baseline headers
<IfModule mod_headers.c>
Header always set X-Content-Type-Options "nosniff"
Header always set X-Frame-Options "SAMEORIGIN"
Header always set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>

# Do not list directory contents
Options -Indexes
"""
    ht_tmp = "/tmp/htaccess-deploy"
    with open(ht_tmp, "w") as f:
        f.write(htaccess)

    # 3. Zip everything.
    count = 0
    with zipfile.ZipFile(OUT, "w", zipfile.ZIP_DEFLATED, compresslevel=6) as z:
        z.write(ht_tmp, ".htaccess")
        count += 1
        z.write(cfg_tmp, "wp-config.php")
        count += 1
        for base, dirs, files in os.walk(ROOT):
            rel_base = os.path.relpath(base, ROOT)
            for d in dirs:
                rel = os.path.normpath(os.path.join(rel_base, d)) if rel_base != "." else d
                if excluded(rel, True):
                    dirs.remove(d)
            for f_ in files:
                rel = os.path.normpath(os.path.join(rel_base, f_)) if rel_base != "." else f_
                if excluded(rel, False):
                    continue
                z.write(os.path.join(base, f_), rel)
                count += 1

    size = os.path.getsize(OUT)
    print(f"website.zip: {count} entries, {size/1024/1024:.1f} MB")


if __name__ == "__main__":
    main()
