<?php
/**
 * Seed modular curricula for the 3 courses not covered by seed-content.php
 * (Power Query 82, Power BI Storytelling 84, Excel Formulas 86) using Tutor 4
 * post-type structure: topics -> lesson/tutor_quiz, parent-chain links.
 * Also attaches protected videos + resources.
 *
 * Run: wp eval-file scripts/seed-curriculum-extra.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo "== Seeding extra curricula ==\n";

$resources = array(
	'r1' => array( 'r1-excel-shortcuts.pdf', 'Excel shortcuts cheat sheet (PDF)' ),
	'r2' => array( 'r2-xlookup-guide.pdf', 'XLOOKUP quick reference (PDF)' ),
	'r3' => array( 'r3-pivot-checklist.pdf', 'Capstone build checklist (PDF)' ),
	'r4' => array( 'r4-powerbi-setup.pdf', 'Power BI setup guide (PDF)' ),
	'r5' => array( 'r5-unpivot-recipes.pdf', 'Unpivot & merge recipes (PDF)' ),
	'r6' => array( 'r6-dax-patterns.pdf', 'DAX time-intelligence patterns (PDF)' ),
);

function bice_extra_seed_lesson( $topic_id, $lesson_data, $order ) {
	$lesson_id = (int) wp_insert_post( array(
		'post_type'    => 'lesson',
		'post_parent'  => $topic_id,
		'post_status'  => 'publish',
		'post_title'   => $lesson_data['title'],
		'post_content' => $lesson_data['content'],
		'menu_order'   => $order,
	) );

	if ( ! empty( $lesson_data['video'] ) ) {
		update_post_meta( $lesson_id, '_bice_video_id', $lesson_data['video'] );
		update_post_meta( $lesson_id, '_bice_video_duration_sec', $lesson_data['duration'] ?? 300 );
		bice_sync_lesson_video_meta( $lesson_id );
	}
	if ( ! empty( $lesson_data['duration'] ) ) {
		update_post_meta( $lesson_id, '_tutor_lesson_duration', $lesson_data['duration'] );
	}
	if ( ! empty( $lesson_data['preview'] ) ) {
		update_post_meta( $lesson_id, '_tutor_is_preview', 1 );
	}
	if ( ! empty( $lesson_data['resources'] ) ) {
		$meta = array();
		foreach ( $lesson_data['resources'] as $rid ) {
			if ( isset( $GLOBALS['resources'][ $rid ] ) ) {
				$meta[] = array(
					'id'    => $rid,
					'label' => $GLOBALS['resources'][ $rid ][1],
					'file'  => $GLOBALS['resources'][ $rid ][0],
				);
			}
		}
		if ( $meta ) {
			update_post_meta( $lesson_id, '_bice_resources', $meta );
		}
	}

	return $lesson_id;
}

function bice_extra_seed_quiz( $topic_id, $title, $order ) {
	$quiz_id = (int) wp_insert_post( array(
		'post_type'    => 'tutor_quiz',
		'post_parent'  => $topic_id,
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_content' => $title . ' - knowledge check',
		'menu_order'   => $order,
	) );
	update_post_meta( $quiz_id, 'quiz_option', array(
		'time_limit'                   => array( 'value' => 15, 'time_type' => 'mins', 'check_limit' => 1 ),
		'hide_question_number'         => 0,
		'feedback_mode'                => 'default',
		'attempts_allowed'             => 5,
		'passing_grade'                => 70,
		'max_question_allowed_at_once' => 5,
		'question_layout_view'         => 'question_below_question',
	) );
	return $quiz_id;
}

function bice_extra_seed_course( $course_id, array $topics ) {
	global $resources;

	// Idempotent: skip when this course already has topics.
	$existing = get_posts( array(
		'post_type'      => 'topics',
		'post_parent'    => (int) $course_id,
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );
	if ( $existing ) {
		echo "  course {$course_id} already has topics - skipping\n";
		return;
	}

	$t = 0;
	foreach ( $topics as $topic_data ) {
		$topic_id = (int) wp_insert_post( array(
			'post_type'   => 'topics',
			'post_parent' => (int) $course_id,
			'post_status' => 'publish',
			'post_title'  => $topic_data['title'],
			'menu_order'  => $t++,
		) );

		$l = 0;
		foreach ( $topic_data['lessons'] as $lesson_data ) {
			bice_extra_seed_lesson( $topic_id, $lesson_data, $l++ );
		}
		if ( ! empty( $topic_data['quiz'] ) ) {
			bice_extra_seed_quiz( $topic_id, $topic_data['quiz'], $l );
		}
	}
	echo "  course {$course_id}: " . count( $topics ) . " topics seeded\n";
}

// Price type + duration for the extra courses.
update_post_meta( 82, '_tutor_course_price_type', 'paid' );
update_post_meta( 82, '_tutor_course_duration', array( 'hours' => 6, 'minutes' => 20 ) );
update_post_meta( 84, '_tutor_course_price_type', 'paid' );
update_post_meta( 84, '_tutor_course_duration', array( 'hours' => 7, 'minutes' => 15 ) );
update_post_meta( 86, '_tutor_course_price_type', 'free' );
update_post_meta( 86, '_tutor_course_duration', array( 'hours' => 3, 'minutes' => 45 ) );

/* ---------- Course 82: Power Query Deep Dive (PAID, product 83) ---------- */
bice_extra_seed_course( 82, array(
	array(
		'title'   => 'Module 1: Power Query Foundations',
		'lessons' => array(
			array(
				'title'    => 'Why Power Query changes everything',
				'preview'  => true,
				'video'    => 'v3',
				'duration' => 420,
				'resources' => array( 'r5' ),
				'content'  => 'Meet the ETL engine built into Excel and Power BI. We load a messy monthly sales export, show the refresh pain of manual cleanup, then solve the same task with a repeatable query. You learn the interface: applied steps, the formula bar, and the Advanced Editor.',
			),
			array(
				'title'    => 'Import patterns: CSV, folder & web sources',
				'content'  => 'Connect to single CSV files, entire folders that grow every month, and tables scraped from web pages. We cover the combine-and-transform pattern for folder sources so new files are picked up on every refresh without touching the query.',
			),
			array(
				'title'    => 'Applied steps: the audit trail of your cleanup',
				'content'  => 'Every transformation becomes a step you can reorder, edit, or delete. Learn to read the applied-steps list like a script, rename steps for teammates, and avoid the fragile clicks that break when data changes shape.',
			),
		),
		'quiz' => 'Power Query foundations check',
	),
	array(
		'title'   => 'Module 2: Transforming Real-World Data',
		'lessons' => array(
			array(
				'title'    => 'Unpivot, merge & append in practice',
				'content'  => 'Turn wide cross-tab reports into tidy long tables with Unpivot, stack twelve regional files with Append, and enrich a sales table with a lookup table using Merge. We finish with a practical recipe sheet you keep.',
			),
			array(
				'title'    => 'M language fundamentals',
				'content'  => 'Behind every click sits an M expression. Read let-in blocks, write custom columns, and build a reusable function for text cleanup. By the end you can debug formula errors instead of deleting the query.',
			),
			array(
				'title'    => 'Parameters & refresh-safe design',
				'content'  => 'Parameterize file paths and month selections so one query serves many reports. We design for the day the folder moves, the column names change, and the client asks for last quarter only.',
			),
		),
		'quiz' => 'Transformation patterns check',
	),
	array(
		'title'   => 'Module 3: Capstone — the automated reporting pipeline',
		'lessons' => array(
			array(
				'title'    => 'Capstone: build the monthly pipeline',
				'content'  => 'Combine everything: folder import, type-safe cleanup, unpivot, merge with a reference table, and a parameterized output sheet. The brief mirrors a real monthly reporting job.',
			),
		),
	),
) );

/* ---------- Course 84: Data Storytelling with Power BI (PAID, product 85) ---------- */
bice_extra_seed_course( 84, array(
	array(
		'title'   => 'Module 1: Design Before Dashboards',
		'lessons' => array(
			array(
				'title'    => 'The anatomy of a decision dashboard',
				'preview'  => true,
				'video'    => 'v4',
				'duration' => 380,
				'content'  => 'Good reports answer a question in five seconds. We dissect three real dashboards, name the audience and the decision behind each visual, and draft our own report brief before touching Power BI.',
			),
			array(
				'title'    => 'Semantic models: star schema essentials',
				'content'  => 'Facts, dimensions and clean relationships make DAX easy. We reshape a flat export into a star model, set cardinality and filter direction, and see how the model — not the visual — decides report speed.',
			),
		),
	),
	array(
		'title'   => 'Module 2: Measures that Tell the Story',
		'lessons' => array(
			array(
				'title'    => 'DAX measures: time intelligence patterns',
				'resources' => array( 'r6' ),
				'content'  => 'Year-to-date, month-over-month, rolling twelve months, and vs-target measures built once and reused everywhere. We also cover the date table rules that keep time intelligence honest.',
			),
			array(
				'title'    => 'Layout systems & visual hierarchy',
				'content'  => 'A grid, a consistent color system, and deliberate typography make a dashboard feel professional. We build a reusable layout and style template in Power BI Desktop.',
			),
		),
		'quiz' => 'Modeling and DAX check',
	),
	array(
		'title'   => 'Module 3: Interactive Reports & Capstone',
		'lessons' => array(
			array(
				'title'    => 'Bookmarks, drill-through & report interactivity',
				'content'  => 'Give executives a guided walkthrough with bookmarks, give analysts detail with drill-through pages, and control slicer interactions so the story stays clear.',
			),
			array(
				'title'    => 'Capstone: the executive portfolio piece',
				'resources' => array( 'r3' ),
				'content'  => 'Build a complete multi-page report from a raw dataset: brief, model, measures, visuals, and a one-page summary. This becomes the centerpiece of your portfolio.',
			),
		),
	),
) );

/* ---------- Course 86: Excel Formulas Bootcamp (FREE) ---------- */
bice_extra_seed_course( 86, array(
	array(
		'title'   => 'Module 1: Formula First-Aid',
		'lessons' => array(
			array(
				'title'    => 'Formula first-aid: errors & auditing',
				'preview'  => true,
				'video'    => 'v5',
				'duration' => 300,
				'resources' => array( 'r1' ),
				'content'  => 'Every #N/A, #REF! and #VALUE! explained with a fix. Trace precedents and dependents, evaluate a formula step by step, and wrap errors gracefully with IFNA and IFERROR.',
			),
			array(
				'title'    => 'Lookup legends: XLOOKUP vs INDEX-MATCH',
				'resources' => array( 'r2' ),
				'content'  => 'Exact matches, nearest matches, and two-way lookups. We translate the classic INDEX-MATCH patterns into modern XLOOKUP and show when each still wins.',
			),
		),
	),
	array(
		'title'   => 'Module 2: Dynamic Arrays & Logic',
		'lessons' => array(
			array(
				'title'    => 'Dynamic arrays crash course',
				'content'  => 'FILTER, UNIQUE, SORT and SEQUENCE replace half your helper columns. Build a live-filtered summary block that updates itself as data changes.',
			),
			array(
				'title'    => 'IF logic: from nested to IFS & SWITCH',
				'content'  => 'Refactor four-level nested IFs into readable IFS and SWITCH blocks, then combine them with AND/OR for policy-style rules.',
			),
		),
		'quiz' => 'Formulas bootcamp check',
	),
	array(
		'title'   => 'Module 3: Practice Set',
		'lessons' => array(
			array(
				'title'    => 'Practice set: solve the 10 real-world cases',
				'content'  => 'Ten messy scenarios from finance, sales and HR. Solve them before watching the walkthroughs. This is where formulas become instinct.',
			),
		),
	),
) );

echo "== done ==\n";
