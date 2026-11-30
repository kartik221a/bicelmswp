<?php
/**
 * Seed BICE demo content: catalog template, sign-in page, menus,
 * extra courses (products, categories, levels, durations), lessons,
 * and one enrollment for the demo student.
 *
 * Run: wp eval-file scripts/seed-bice-demo.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo "== BICE demo seed ==\n";

/* ---------- 1. Page templates ---------- */
update_post_meta( 52, '_wp_page_template', 'page-templates/page-courses.php' );
echo "  catalog template -> page 52\n";

$sign_in = get_page_by_path( 'sign-in' );
if ( ! $sign_in ) {
	$sign_in_id = wp_insert_post( array(
		'post_title'   => 'Sign in',
		'post_name'    => 'sign-in',
		'post_status'  => 'publish',
		'post_type'    => 'page',
	) );
	update_post_meta( $sign_in_id, '_wp_page_template', 'page-templates/page-auth.php' );
	echo "  created Sign in page ($sign_in_id)\n";
} else {
	update_post_meta( $sign_in->ID, '_wp_page_template', 'page-templates/page-auth.php' );
	echo "  sign-in page exists ({$sign_in->ID})\n";
}

/* ---------- 2. Featured images ---------- */
$img_dir = BICE_THEME_DIR ? get_template_directory() . '/assets/img' : '';
function bice_seed_attach_image( $path, $title ) {
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	$existing = get_posts( array( 'post_type' => 'attachment', 'title' => $title, 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}
	$bits = wp_upload_bits( basename( $path ), null, file_get_contents( $path ) );
	if ( ! empty( $bits['error'] ) ) {
		return 0;
	}
	$filetype = wp_check_filetype( $bits['file'] );
	$attach_id = wp_insert_attachment( array(
		'post_mime_type' => $filetype['type'],
		'post_title'     => $title,
		'post_status'    => 'inherit',
	), $bits['file'] );
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $attach_id, wp_generate_attachment_metadata( $attach_id, $bits['file'] ) );
	return (int) $attach_id;
}

$img_charts = bice_seed_attach_image( $img_dir . '/course-placeholder.png', 'BICE course cover — charts' );
$img_dash   = bice_seed_attach_image( $img_dir . '/course-placeholder-2.png', 'BICE course cover — dashboard' );
echo "  attachments: charts=$img_charts dash=$img_dash\n";

/* ---------- 3. Courses ---------- */
function bice_seed_course( $args ) {
	$existing = get_page_by_path( $args['slug'], OBJECT, 'courses' );
	if ( $existing ) {
		echo "  course exists: {$args['slug']}\n";
		return $existing->ID;
	}
	$course_id = wp_insert_post( array(
		'post_title'    => $args['title'],
		'post_name'     => $args['slug'],
		'post_status'   => 'publish',
		'post_type'     => 'courses',
		'post_content'  => $args['content'],
		'post_excerpt'  => $args['excerpt'],
	) );
	if ( is_wp_error( $course_id ) || ! $course_id ) {
		echo "  FAILED course {$args['slug']}\n";
		return 0;
	}
	update_post_meta( $course_id, '_tutor_course_level', $args['level'] );
	update_post_meta( $course_id, '_tutor_course_duration', $args['duration'] );
	if ( ! empty( $args['thumb'] ) ) {
		set_post_thumbnail( $course_id, $args['thumb'] );
	}
	if ( ! empty( $args['terms'] ) ) {
		wp_set_object_terms( $course_id, $args['terms'], 'course-category', false );
	}
	// Product for paid courses (WooCommerce monetization).
	if ( ! empty( $args['price'] ) ) {
		$product_id = wp_insert_post( array(
			'post_title'  => $args['title'] . ' (Course)',
			'post_status' => 'publish',
			'post_type'   => 'product',
		) );
		update_post_meta( $product_id, '_price', $args['price'] );
		update_post_meta( $product_id, '_regular_price', $args['price'] );
		update_post_meta( $product_id, '_virtual', 'yes' );
		update_post_meta( $product_id, '_downloadable', 'no' );
		wp_set_object_terms( $product_id, 'simple', 'product_type' );
		update_post_meta( $course_id, '_tutor_course_product_id', $product_id );
		echo "  product $product_id @ {$args['price']}\n";
	}
	echo "  course created: {$args['slug']} ($course_id)\n";
	return (int) $course_id;
}

$course_pq = bice_seed_course( array(
	'title'    => 'Power Query Deep Dive: Clean & Transform Data',
	'slug'     => 'power-query-deep-dive',
	'content'  => "Stop cleaning data by hand. This track turns messy exports into repeatable, refreshable pipelines inside Excel and Power BI.\n\nYou will build parameterised queries, master M language fundamentals, handle slow transforms, and ship a fully automated reporting pipeline by the final module.",
	'excerpt'  => 'Automate the boring parts of reporting: merge, unpivot, profile and refresh — all without a single manual copy-paste.',
	'level'    => 'intermediate',
	'duration' => array( 'hours' => 11, 'minutes' => 15 ),
	'terms'    => array( 'power-query', 'data-analysis' ),
	'price'    => 1299,
	'thumb'    => $img_charts,
) );

$course_ds = bice_seed_course( array(
	'title'    => 'Data Storytelling with Power BI Dashboards',
	'slug'     => 'data-storytelling-power-bi',
	'content'  => "Dashboards that get decisions made, not just data displayed. Learn layout systems, DAX measures that survive scale, and the narrative structure behind every high-impact report.\n\nBy the end you will ship a portfolio-grade executive dashboard with drill-through, bookmarks and a clean semantic model.",
	'excerpt'  => 'Design executive-grade Power BI reports: DAX foundations, layout systems and the narrative patterns behind decisions.',
	'level'    => 'advanced',
	'duration' => array( 'hours' => 14, 'minutes' => 0 ),
	'terms'    => array( 'power-bi', 'data-analysis' ),
	'price'    => 1999,
	'thumb'    => $img_dash,
) );

$course_ef = bice_seed_course( array(
	'title'    => 'Excel Formulas & Functions Bootcamp (Free Starter)',
	'slug'     => 'excel-formulas-bootcamp-free',
	'content'  => "Your free starting point into the BICE analytics track. Master XLOOKUP, dynamic arrays, IF-logic and error handling with hands-on worksheets for every lesson.\n\nFinish all lessons and you are ready for the Advanced Microsoft Excel track.",
	'excerpt'  => 'A free starter track: XLOOKUP, dynamic arrays and bulletproof IF-logic — with worksheets for every lesson.',
	'level'    => 'beginner',
	'duration' => array( 'hours' => 4, 'minutes' => 45 ),
	'terms'    => array( 'ms-excel' ),
	'price'    => 0,
	'thumb'    => $img_charts,
) );

/* ---------- 4. Lessons ---------- */
function bice_seed_lessons( $course_id, $titles ) {
	// Courses seeded with a full modular curriculum elsewhere are left alone.
	$existing = new WP_Query( array(
		'post_type'      => 'lesson',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_query'     => array(
			array( 'key' => '_tutor_course_id_for_lessons', 'value' => (int) $course_id ),
		),
	) );
	if ( $existing->found_posts ) {
		echo "  course {$course_id} already has curriculum - skipping flat lessons\n";
		return;
	}
	if ( ! $course_id ) {
		return;
	}
	$have = get_posts( array(
		'post_type'      => 'lesson',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_key'       => '_tutor_course_id_for_lessons',
		'meta_value'     => $course_id,
	) );
	if ( ! empty( $have ) ) {
		echo "  lessons exist for course $course_id\n";
		return;
	}
	$order = 0;
	foreach ( $titles as $title ) {
		$order++;
		$lesson_id = wp_insert_post( array(
			'post_title'   => $title,
			'post_status'  => 'publish',
			'post_type'    => 'lesson',
			'post_content' => 'Lesson content goes here. Watch the walkthrough, follow along with the worksheet, and post your result to the cohort discussion for feedback.',
			'menu_order'   => $order,
		) );
		update_post_meta( $lesson_id, '_tutor_course_id_for_lessons', $course_id );
	}
	echo "  seeded " . count( $titles ) . " lessons for course $course_id\n";
}

bice_seed_lessons( 18, array(
	'Orientation: the analyst toolkit',
	'Power Excel: tables, names & structure',
	'XLOOKUP & the modern lookup patterns',
	'Dynamic arrays: FILTER, UNIQUE, SEQUENCE',
	'Financial modelling guardrails',
	'Capstone: build a board-ready model',
) );
bice_seed_lessons( 39, array(
	'Welcome to Power BI: the 5-minute overview',
	'Connecting & shaping your first source',
	'Your first measure: total sales',
	'Visual grammar: choosing the right chart',
	'Publishing to the workspace',
) );
bice_seed_lessons( $course_pq, array(
	'Why Power Query changes everything',
	'Import patterns: CSV, folder & web sources',
	'Unpivot, merge & append in practice',
	'M language fundamentals',
	'Parameters & refresh-safe design',
	'Capstone: the automated reporting pipeline',
) );
bice_seed_lessons( $course_ds, array(
	'The anatomy of a decision dashboard',
	'Semantic models: star schema essentials',
	'DAX measures: time intelligence patterns',
	'Layout systems & visual hierarchy',
	'Bookmarks, drill-through & report interactivity',
	'Capstone: the executive portfolio piece',
) );
bice_seed_lessons( $course_ef, array(
	'Formula first-aid: errors & auditing',
	'Lookup legends: XLOOKUP vs INDEX-MATCH',
	'Dynamic arrays crash course',
	'IF logic: from nested to IFS & SWITCH',
	'Practice set: solve the 10 real-world cases',
) );

/* ---------- 5. Enrollment for demo student (course 39) ---------- */
$student = get_user_by( 'login', 'demo_student' );
if ( $student && function_exists( 'tutor_utils' ) && method_exists( tutor_utils(), 'do_enroll' ) ) {
	$already = tutor_utils()->is_enrolled( 39, $student->ID );
	if ( ! $already ) {
		tutor_utils()->do_enroll( 39, 0, $student->ID );
		echo "  demo_student enrolled in course 39\n";
	} else {
		echo "  demo_student already enrolled\n";
	}
}

/* ---------- 6. Menus ---------- */
$existing_menu = wp_get_nav_menu_object( 'Primary' );
if ( ! $existing_menu ) {
	$menu_id = wp_create_nav_menu( 'Primary' );
	$home    = get_page_by_path( 'home' );
	wp_update_nav_menu_item( $menu_id, 0, array(
		'menu-item-title'  => 'Home',
		'menu-item-url'    => home_url( '/' ),
		'menu-item-type'   => 'custom',
		'menu-item-status' => 'publish',
	) );
	foreach ( array( 52 => 'Courses', 5 => 'Dashboard', 53 => 'About', 54 => 'Contact' ) as $pid => $label ) {
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'       => $label,
			'menu-item-object'      => 'page',
			'menu-item-object-id'   => $pid,
			'menu-item-type'        => 'post_type',
			'menu-item-status'      => 'publish',
		) );
	}
	$locations            = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	echo "  primary menu created ($menu_id)\n";
} else {
	echo "  primary menu exists\n";
}

/* ---------- 7. Reading: static front page is handled by front-page.php ---------- */
echo "\nDONE\n";
