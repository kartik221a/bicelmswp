<?php
/**
 * BICE LMS — one-shot URL search/replace for deployment.
 *
 * CLI ONLY (wp-cli):
 *   wp eval-file tools/search-replace.php
 *
 * Reads the domain from wp-config.php (WP_HOME / WP_SITEURL) and replaces the
 * placeholder https://YOUR-DOMAIN.com everywhere in the database,
 * PHP-serialization-safe. Refuses to run over HTTP so it cannot be abused.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( PHP_SAPI !== 'cli' && ! defined( 'WP_CLI' ) ) {
	status_header( 403 );
	exit( 'CLI only.' );
}

$placeholder = 'https://YOUR-DOMAIN.com';
$target      = rtrim( (string) ( defined( 'WP_HOME' ) ? WP_HOME : get_option( 'home' ) ), '/' );

if ( false !== strpos( $target, 'YOUR-DOMAIN.com' ) ) {
	echo "WP_HOME is still the placeholder — set the real domain in wp-config.php first.\n";
	exit( 1 );
}

echo "Replacing '{$placeholder}' with '{$target}' across all tables...\n";

if ( class_exists( 'WP_CLI' ) ) {
	WP_CLI::runcommand(
		'search-replace ' . escapeshellarg( $placeholder ) . ' ' . escapeshellarg( $target ) . ' --all-tables --report',
		array( 'return' => true, 'launch' => false, 'exit_error' => false )
	);
	echo "Done. Check Settings -> Permalinks -> Save to flush rewrite rules.\n";
} else {
	echo "This script requires wp-cli (use: wp eval-file tools/search-replace.php)\n";
	exit( 1 );
}
