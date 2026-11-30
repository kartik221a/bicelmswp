<?php
/**
 * Seed demo learning resources (tiny PDFs) + attach to lessons.
 * Run: wp eval-file scripts/seed-resources.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dir = bice_secure_media_dir() . '/resources';
if ( ! is_dir( $dir ) ) {
	wp_mkdir_p( $dir );
}

/**
 * Minimal valid single-page PDF.
 */
function bice_demo_pdf( $title, $lines ) {
	$y = 740;
	$content = "BT /F1 20 Tf 72 {$y} Td ({$title}) Tj ET\n";
	$y -= 40;
	foreach ( $lines as $line ) {
		$line = str_replace( array( '(', ')' ), array( '\(', '\)' ), $line );
		$content .= "BT /F1 11 Tf 72 {$y} Td ({$line}) Tj ET\n";
		$y -= 22;
	}
	$stream = $content;

	$objects = array();
	$objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
	$objects[2] = "<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
	$objects[3] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>";
	$objects[4] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
	$objects[5] = "<< /Length " . strlen( $stream ) . " >>\nstream\n" . $stream . "endstream";

	$pdf = "%PDF-1.4\n";
	$offsets = array();
	$pos = strlen( $pdf );
	foreach ( $objects as $i => $body ) {
		$offsets[ $i ] = $pos;
		$pdf .= "{$i} 0 obj\n{$body}\nendobj\n";
		$pos = strlen( $pdf );
	}
	$xref_pos = strlen( $pdf );
	$pdf .= "xref\n0 " . ( count( $objects ) + 1 ) . "\n0000000000 65535 f \n";
	foreach ( $objects as $i => $body ) {
		$pdf .= sprintf( "%010d 00000 n \n", $offsets[ $i ] );
	}
	$pdf .= "trailer\n<< /Size " . ( count( $objects ) + 1 ) . " /Root 1 0 R >>\nstartxref\n{$xref_pos}\n%%EOF";

	return $pdf;
}

$files = array(
	'r1-excel-shortcuts.pdf' => array( 'Excel Keyboard Shortcuts Cheat Sheet', array( 'Ctrl+Shift+Arrow - select to edge of data', 'Ctrl+T - convert range to Table', 'Alt+= - AutoSum', 'Ctrl+Shift+L - toggle filters', 'Ctrl+Shift+1..5 - number formats', 'F4 - repeat last action / lock reference' ) ),
	'r2-xlookup-guide.pdf' => array( 'XLOOKUP Quick Reference', array( '=XLOOKUP(value, lookup_array, return_array)', '4th arg: "not found" text fallback', '5th arg: match mode (0 exact, -1 next smaller, 1 next larger)', '6th arg: search mode (-1 reverse, 2 binary)' ) ),
	'r3-pivot-checklist.pdf' => array( 'Pivot Table Build Checklist', array( '1. Source must be a Table, not a range', '2. Check for blank headers before creating', '3. Value field settings: Sum vs Count vs Distinct', '4. Group dates by months/quarters/years', '5. Refresh All after data changes (Ctrl+Alt+F5)' ) ),
	'r4-powerbi-setup.pdf' => array( 'Power BI Desktop Setup Guide', array( 'Install from Microsoft Store for auto-updates', 'Get data: Excel workbook / CSV / folder', 'Power Query: change type of every imported column', 'Model view: verify relationship cardinality', 'Publish requires a free Power BI account' ) ),
);

foreach ( $files as $name => $spec ) {
	$path = $dir . '/' . $name;
	if ( ! file_exists( $path ) ) {
		file_put_contents( $path, bice_demo_pdf( $spec[0], $spec[1] ) );
		echo "created {$name}\n";
	} else {
		echo "exists  {$name}\n";
	}
}

// Attach resources to lessons: [lesson_id => [ [id,label,file], ... ]].
$map = array(
	20 => array( array( 'id' => 'r1', 'label' => 'Excel shortcuts cheat sheet (PDF)', 'file' => 'r1-excel-shortcuts.pdf' ) ),
	25 => array( array( 'id' => 'r2', 'label' => 'XLOOKUP quick reference (PDF)', 'file' => 'r2-xlookup-guide.pdf' ) ),
	30 => array( array( 'id' => 'r3', 'label' => 'Pivot table build checklist (PDF)', 'file' => 'r3-pivot-checklist.pdf' ) ),
	41 => array( array( 'id' => 'r4', 'label' => 'Power BI setup guide (PDF)', 'file' => 'r4-powerbi-setup.pdf' ) ),
);

foreach ( $map as $lesson_id => $resources ) {
	update_post_meta( $lesson_id, '_bice_resources', $resources );
	echo "meta set on lesson {$lesson_id}: " . count( $resources ) . " resource(s)\n";
}

echo "== done ==\n";
