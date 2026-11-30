<?php
/**
 * Wipe ALL curriculum posts (lessons/quizzes/topics, both post-type naming
 * generations) so the curriculum can be re-seeded deterministically.
 * Courses, products, orders and users are kept.
 *
 * Run: wp eval-file scripts/wipe-curriculum.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;

echo "== Wiping curriculum ==\n";

$types = array( 'lesson', 'tutor_lesson', 'topics', 'tutor_quiz' );

foreach ( $types as $type ) {
	$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s", $type ) );
	$n   = count( $ids );
	foreach ( $ids as $id ) {
		wp_delete_post( (int) $id, true );
	}
	echo "  {$type}: {$n} deleted\n";
}

// Completion records + attempts reference deleted content.
$wpdb->query( "DELETE FROM {$wpdb->comments} WHERE comment_type IN ('course_completed','tutor_quiz_attempt')" );
$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}tutor_quiz_attempt_answers" );
$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}tutor_quiz_attempts" );

// Course progress meta on users.
$wpdb->query( "DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE '%tutor%completed%'" );

echo "== done ==\n";
