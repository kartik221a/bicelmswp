<?php
/**
 * BICE LMS — one-shot server diagnostic (ships in website.zip, theme v1.3.1+).
 *
 * When the site shows "This page isn't working" / HTTP 500, visit:
 *     https://<site>/wp-content/bice-diag.php?run=bice
 * It prints a plain-text, layer-by-layer health report (PHP version,
 * wp-config.php sanity, database connection, table prefix, siteurl vs host,
 * active theme) — without needing wp-admin, SSH or FTP.
 *
 * Security rules:
 *   - Without the ?run=bice parameter the file outputs NOTHING.
 *   - It NEVER prints DB credentials, keys or salts — only pass/fail states.
 *   - Remove it after use:  ...bice-diag.php?run=bice&delete=1
 */

if ( ! isset( $_GET['run'] ) || 'bice' !== $_GET['run'] ) {
	exit;
}

error_reporting( 0 );
@ini_set( 'display_errors', '0' );
header( 'Content-Type: text/plain; charset=utf-8' );

$abs = dirname( __DIR__ ) . '/';   // WordPress root (wp-content sits inside it).

echo "=== BICE SERVER DIAGNOSTIC ===\n";
echo "time (UTC): " . gmdate( 'Y-m-d H:i:s' ) . "\n";

/**
 * Read a string define() value out of wp-config.php source (no execution).
 */
function bice_diag_pick( $src, $name ) {
	if ( preg_match( "/define\s*\(\s*['\"]" . $name . "['\"]\s*,\s*['\"]([^'\"]*)['\"]\s*\)\s*;/", $src, $m ) ) {
		return $m[1];
	}
	return null;
}

/* ── [1] PHP engine ─────────────────────────────────────────────────── */
$php_ok = version_compare( PHP_VERSION, '7.4', '>=' );

echo "\n[1] PHP\n";
echo "    version: " . PHP_VERSION . " (" . php_sapi_name() . ")\n";
echo "    https flag on this request: " . ( isset( $_SERVER['HTTPS'] ) ? $_SERVER['HTTPS'] : '(unset)' ) . "\n";
if ( ! $php_ok ) {
	echo "    WARNING: WordPress 6.x needs PHP 7.4+. Switch the PHP version in hPanel.\n";
}

/* ── [2] wp-config.php sanity (static analysis — never executed) ─────── */
echo "\n[2] wp-config.php\n";
$db_name = null; $db_user = null; $db_pass = null; $db_host = null; $cfg_prefix = null;
$cfg_broken = false;
$cfg_notes = array();

if ( ! is_file( $abs . 'wp-config.php' ) ) {
	$cfg_broken = true;
	$cfg_notes[] = 'MISSING — WordPress cannot boot without it. Restore the file.';
} else {
	$src = file_get_contents( $abs . 'wp-config.php' );

	if ( substr( $src, 0, 3 ) === "\xEF\xBB\xBF" ) {
		$cfg_broken = true;
		$cfg_notes[] = 'BOM found (3 hidden bytes before <?php) — this crashes the PHP parser. Re-save the file as plain UTF-8 WITHOUT BOM.';
	}
	$opens = substr_count( $src, '<?php' );
	if ( $opens !== 1 ) {
		$cfg_broken = true;
		$cfg_notes[] = 'php open-tag count = ' . $opens . ' (expected exactly 1)';
	}
	foreach ( array( "\xE2\x80\x9C", "\xE2\x80\x9D", "\xE2\x80\x98", "\xE2\x80\x99" ) as $b ) {
		if ( strpos( $src, $b ) !== false ) {
			$cfg_broken = true;
			$cfg_notes[] = 'SMART/CURLY QUOTES found — copy-paste from chat/docs turns \' into \'\' and crashes the parser. Re-type the values with straight ASCII quotes.';
			break;
		}
	}

	$db_name = bice_diag_pick( $src, 'DB_NAME' );
	$db_user = bice_diag_pick( $src, 'DB_USER' );
	$db_pass = bice_diag_pick( $src, 'DB_PASSWORD' );
	$db_host = bice_diag_pick( $src, 'DB_HOST' );
	if ( $db_name === null || $db_user === null || $db_pass === null || $db_host === null ) {
		$cfg_broken = true;
		$cfg_notes[] = 'Could not read the DB_NAME / DB_USER / DB_PASSWORD / DB_HOST defines — they are malformed (check quoting, commas and semicolons; each define() must be one line).';
	} else {
		$cfg_notes[] = 'defines readable (values hidden)';
	}
	if ( preg_match( "/table_prefix\s*=\s*['\"]([^'\"]*)['\"]/", $src, $mp ) ) {
		$cfg_prefix = $mp[1];
	} else {
		$cfg_broken = true;
		$cfg_notes[] = 'table_prefix line not found or malformed.';
	}
}
foreach ( $cfg_notes as $n ) { echo "    - " . $n . "\n"; }

/* ── [3] Database connection + content ───────────────────────────────── */
echo "\n[3] Database\n";
$db_ok = false; $db_empty = false; $prefix_mismatch = false; $host_mismatch = false;
$siteurl = ''; $active_template = '';

if ( $db_host === null ) {
	echo "    skipped — wp-config defines unreadable (see [2])\n";
} elseif ( ! function_exists( 'mysqli_connect' ) && ! extension_loaded( 'pdo_mysql' ) ) {
	echo "    FAILED — PHP has neither mysqli nor pdo_mysql. Pick a standard PHP build in hPanel.\n";
} else {
	$h = $db_host; $port = 0; $sock = null;
	$colon = strpos( $h, ':' );
	if ( $colon !== false ) {
		$after = substr( $h, $colon + 1 );
		$h = substr( $h, 0, $colon );
		if ( is_numeric( $after ) ) { $port = (int) $after; } else { $sock = $after; }
	}

	if ( function_exists( 'mysqli_connect' ) ) {
		$link = false;
		if ( $sock !== null ) { $link = @mysqli_connect( $h, $db_user, $db_pass, $db_name, 0, $sock ); }
		elseif ( $port > 0 ) { $link = @mysqli_connect( $h, $db_user, $db_pass, $db_name, $port ); }
		else                 { $link = @mysqli_connect( $h, $db_user, $db_pass, $db_name ); }

		if ( $link ) {
			$db_ok = true;
			echo "    connect: OK (host reachable, credentials accepted)\n";
			$res = @mysqli_query( $link, 'SHOW TABLES' );
			$list = array();
			while ( $res && ( $row = @mysqli_fetch_row( $res ) ) ) { $list[] = $row[0]; }
			echo "    tables in DB: " . count( $list ) . "\n";
			if ( count( $list ) === 0 ) {
				$db_empty = true;
				echo "    DATABASE IS EMPTY — import the BICE database dump or finish the WP installer.\n";
			} else {
				$opt_table = '';
				foreach ( $list as $t ) { if ( substr( $t, -8 ) === '_options' ) { $opt_table = $t; break; } }
				if ( $opt_table === '' ) {
					echo "    no *_options table found — wrong database or unusual prefixes.\n";
				} else {
					$found_prefix = substr( $opt_table, 0, strlen( $opt_table ) - 8 );
					echo "    options table: " . $opt_table . "  (prefix: '" . $found_prefix . "')\n";
					if ( $cfg_prefix !== null && $cfg_prefix !== $found_prefix ) {
						$prefix_mismatch = true;
						echo "    PREFIX MISMATCH — wp-config says '" . $cfg_prefix . "' but tables use '" . $found_prefix . "'. WP will think it is not installed. Align the table_prefix line in wp-config.php.\n";
					}
					$ores = @mysqli_query( $link, "SELECT option_name, option_value FROM `" . $opt_table . "` WHERE option_name IN ('siteurl','home','template','stylesheet')" );
					while ( $ores && ( $orow = @mysqli_fetch_row( $ores ) ) ) {
						echo "    " . $orow[0] . ": " . $orow[1] . "\n";
						if ( $orow[0] === 'siteurl' ) { $siteurl = $orow[1]; }
						if ( $orow[0] === 'template' ) { $active_template = $orow[1]; }
					}
				}
			}
		} else {
			$err = @mysqli_connect_error();
			echo "    connect: FAILED — " . ( $err ? $err : 'unknown error' ) . "\n";
			echo "    Checks: password/user typed correctly (no trailing spaces)? Database still exists in hPanel?\n";
			echo "    Remote MySQL access allowed for this host? Database re-created recently (fresh/empty creds)?\n";
		}
	} else {
		try {
			$dsn = 'mysql:host=' . $h . ';dbname=' . $db_name . ( $port > 0 ? ';port=' . $port : '' );
			$pdo = new PDO( $dsn, $db_user, $db_pass, array( PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 8 ) );
			$db_ok = true;
			echo "    connect: OK (via PDO; table detail skipped)\n";
		} catch ( Exception $e ) {
			echo "    connect: FAILED — " . $e->getMessage() . "\n";
		}
	}
}

if ( isset( $_SERVER['HTTP_HOST'] ) && $siteurl !== '' ) {
	$sh = parse_url( $siteurl, PHP_URL_HOST );
	if ( $sh && strtolower( $sh ) !== strtolower( $_SERVER['HTTP_HOST'] ) ) {
		$host_mismatch = true;
		echo "    HOST MISMATCH — siteurl host '" . $sh . "' vs requested '" . $_SERVER['HTTP_HOST'] . "'. This causes redirect loops (\"This page isn't working / redirected too many times\").\n";
	}
}

/* ── [4] Files on disk ──────────────────────────────────────────────── */
echo "\n[4] Files on disk\n";
$wp_core = is_file( $abs . 'wp-settings.php' ) && is_file( $abs . 'wp-load.php' );
echo "    WordPress core files: " . ( $wp_core ? "present" : "MISSING — no wp-load.php/wp-settings.php in the site root" ) . "\n";
$style_path = $abs . 'wp-content/themes/bice-lms/style.css';
if ( is_file( $style_path ) ) {
	$head = file_get_contents( $style_path, false, null, 0, 700 );
	$ver = '';
	if ( preg_match( '/Version:\s*([0-9.]+)/', $head, $mv ) ) { $ver = $mv[1]; }
	echo "    bice-lms theme: present (style.css Version " . ( $ver !== '' ? $ver : 'unreadable' ) . ")\n";
} else {
	echo "    bice-lms theme: MISSING — re-extract website.zip so wp-content/themes/bice-lms exists.\n";
}

/* ── [5] Result ─────────────────────────────────────────────────────── */
echo "\n[5] RESULT\n";
if ( $cfg_broken ) {
	echo "    wp-config.php is DAMAGED — fix it first (notes under [2]).\n";
	echo "    The website.zip ships a working wp-config.php: re-extract it, then edit credentials in a PLAIN TEXT editor (ASCII quotes only, no Word/Notes smart quotes).\n";
} elseif ( ! $db_ok ) {
	echo "    Database connection FAILED — follow the checks under [3].\n";
} elseif ( $db_empty ) {
	echo "    Database is EMPTY — import the BICE dump or complete the WP installer.\n";
} elseif ( $prefix_mismatch ) {
	echo "    Table prefix mismatch — align the table_prefix line in wp-config.php with the prefix shown in [3].\n";
} elseif ( $host_mismatch ) {
	echo "    siteurl vs requested host mismatch — align WP_HOME/WP_SITEURL with the browsed domain (fixes redirect loops).\n";
} elseif ( ! $wp_core ) {
	echo "    WordPress core files are missing — re-host WordPress core + website.zip.\n";
} elseif ( $active_template !== '' && $active_template !== 'bice-lms' ) {
	echo "    Theme on disk is fine, but the ACTIVE theme is '" . $active_template . "' — switch to BICE LMS in wp-admin > Appearance > Themes.\n";
} else {
	echo "    PHP / wp-config.php / database / theme files all look healthy.\n";
	echo "    If the browser still shows an error page: purge all caches (LiteSpeed) and retry in a private window.\n";
}

/* ── optional self-delete ───────────────────────────────────────────── */
if ( isset( $_GET['delete'] ) && '1' === $_GET['delete'] ) {
	if ( @unlink( __FILE__ ) ) {
		echo "\n(diagnostic file deleted from the server)\n";
	} else {
		echo "\n(could not delete the file — remove wp-content/bice-diag.php manually)\n";
	}
}
