<?php
/**
 * BICE LMS demo content seeder.
 *
 * Creates: categories, 2 courses (1 paid via WooCommerce product, 1 free)
 * with topics/lessons/quiz, secure video registry entries, demo student,
 * marketing pages, navigation menus.
 *
 * Run: wp eval-file scripts/seed-content.php
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

echo "== Seeding BICE content ==\n";

/* ---------------------------------------------------------------
 * 0. Base options: currency, permalinks
 * ------------------------------------------------------------- */
update_option( 'woocommerce_currency', 'INR' );
update_option( 'woocommerce_currency_pos', 'left' );
update_option( 'permalink_structure', '/%postname%/' );
update_option( 'blogname', 'BICE Learning' );
update_option( 'blogdescription', 'Practical Excel, Power Query & Power BI training' );
update_option( 'timezone_string', 'Asia/Kolkata' );
// Disable WooCommerce guest checkout (orders must belong to accounts for enrolment).
update_option( 'woocommerce_enable_guest_checkout', 'no' );
update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'yes' );
update_option( 'woocommerce_registration_generate_password', 'yes' );

/* ---------------------------------------------------------------
 * 1. Course categories
 * ------------------------------------------------------------- */
$categories = array(
        'MS Excel'      => 'Spreadsheet mastery: formulas, pivots, dashboards.',
        'Power Query'   => 'Automate data cleanup and transformation.',
        'Power BI'      => 'Business intelligence, DAX and interactive reports.',
        'Data Analysis' => 'From raw data to decisions.',
);

$cat_ids = array();
foreach ( $categories as $name => $desc ) {
        $term = term_exists( $name, 'course-category' );
        if ( ! $term ) {
                $term = wp_insert_term( $name, 'course-category', array( 'description' => $desc ) );
        }
        $cat_ids[ $name ] = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
}
echo "categories: " . implode( ', ', $cat_ids ) . "\n";

/* ---------------------------------------------------------------
 * 2. Secure video registry (files already in secure dir)
 * ------------------------------------------------------------- */
$video_dir = bice_secure_media_dir() . '/videos';
$videos    = get_option( 'bice_video_registry', array() );

$seed_videos = array(
        'v1' => array( 'name' => 'M1L1 - Meet the Excel interface (demo)', 'file' => $video_dir . '/v1.mp4' ),
        'v2' => array( 'name' => 'M1L1 - What is Power BI (demo)', 'file' => $video_dir . '/v2.mp4' ),
);
foreach ( $seed_videos as $id => $info ) {
        if ( file_exists( $info['file'] ) ) {
                $videos[ $id ] = array(
                        'file'     => $info['file'],
                        'name'     => $info['name'],
                        'size'     => filesize( $info['file'] ),
                        'ext'      => strtolower( pathinfo( $info['file'], PATHINFO_EXTENSION ) ),
                        'uploaded' => current_time( 'mysql' ),
                );
        }
}
update_option( 'bice_video_registry', $videos, false );
echo "video registry: " . count( $videos ) . " entries\n";

/* ---------------------------------------------------------------
 * 3. Demo student (local testing only)
 * ------------------------------------------------------------- */
$student = get_user_by( 'email', 'student@bice-learning.local' );
if ( ! $student ) {
        $student_id = wp_insert_user( array(
                'user_login' => 'demo_student',
                'user_email' => 'student@bice-learning.local',
                'user_pass'  => 'demo_student_pass_2026',
                'first_name' => 'Demo',
                'display_name' => 'Demo Student',
                'role'       => 'subscriber',
        ) );
        update_user_meta( $student_id, 'bice_firebase_uid', 'demo-uid-local-001' );
} else {
        $student_id = $student->ID;
}
echo "demo student id: $student_id\n";

/* ---------------------------------------------------------------
 * Helper: create a course with curriculum
 * ------------------------------------------------------------- */
function bice_seed_course( array $data ): int {
        $course_id = (int) wp_insert_post( array(
                'post_type'    => 'courses',
                'post_title'   => $data['title'],
                'post_name'    => $data['slug'],
                'post_status'  => 'publish',
                'post_content' => $data['description'],
        ) );

        update_post_meta( $course_id, '_tutor_course_level', $data['level'] );
        update_post_meta( $course_id, '_tutor_course_duration', array( 'hours' => $data['hours'], 'minutes' => $data['minutes'] ) );
        update_post_meta( $course_id, '_tutor_course_benefits', $data['benefits'] );
        update_post_meta( $course_id, '_tutor_course_requirements', $data['requirements'] );
        update_post_meta( $course_id, '_tutor_course_target_audience', $data['audience'] );
        update_post_meta( $course_id, '_tutor_course_material_includes', implode( "\n", $data['materials'] ) );

        wp_set_object_terms( $course_id, array( (int) $data['category_id'] ), 'course-category' );

        bice_seed_curriculum_topics( $course_id, $data['topics'] );

        return $course_id;
}

/**
 * Idempotent modular curriculum seeder for one course (Tutor 4 post types:
 * topics -> lesson/tutor_quiz, parent-chain links). Safe to run repeatedly.
 */
function bice_seed_curriculum_topics( int $course_id, array $topics ): void {
	$already = get_posts( array(
		'post_type'      => 'topics',
		'post_parent'    => $course_id,
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );
	if ( $already ) {
		echo "  course {$course_id} already has topics - skipping\n";
		return;
	}
        $topic_order = 0;
        foreach ( $topics as $topic_data ) {
                $topic_id = (int) wp_insert_post( array(
                        'post_type'    => 'topics',
                        'post_parent'  => $course_id,
                        'post_status'  => 'publish',
                        'post_title'   => $topic_data['title'],
                        'menu_order'   => $topic_order++,
                ) );

                $lesson_order = 0;
                foreach ( $topic_data['lessons'] as $lesson_data ) {
                        $lesson_id = (int) wp_insert_post( array(
                                'post_type'    => 'lesson',
                                'post_parent'  => $topic_id,
                                'post_status'  => 'publish',
                                'post_title'   => $lesson_data['title'],
                                'post_content' => $lesson_data['content'],
                                'menu_order'   => $lesson_order++,
                        ) );

                        if ( ! empty( $lesson_data['video'] ) ) {
                                update_post_meta( $lesson_id, '_bice_video_id', $lesson_data['video'] );
                        }
                        if ( ! empty( $lesson_data['duration'] ) ) {
                                update_post_meta( $lesson_id, '_tutor_lesson_duration', $lesson_data['duration'] );
                        }
                        if ( ! empty( $lesson_data['preview'] ) ) {
                                update_post_meta( $lesson_id, '_tutor_is_preview', 1 );
                        }
                }

                if ( ! empty( $topic_data['quiz'] ) ) {
                        $quiz_id = (int) wp_insert_post( array(
                                'post_type'    => 'tutor_quiz',
                                'post_parent'  => $topic_id,
                                'post_status'  => 'publish',
                                'post_title'   => $topic_data['quiz']['title'],
                                'post_content' => $topic_data['quiz']['title'] . ' - knowledge check',
                                'menu_order'   => $lesson_order,
                        ) );

                        update_post_meta( $quiz_id, 'quiz_option', array(
                                'time_limit'              => array( 'value' => 15, 'time_type' => 'mins', 'check_limit' => 1 ),
                                'hide_question_number'    => 0,
                                'feedback_mode'           => 'default',
                                'attempts_allowed'        => 5,
                                'passing_grade'           => 70,
                                'max_question_allowed_at_once' => 5,
                                'question_layout_view'    => 'question_below_question',
                        ) );
                }
        }

}

/* ---------------------------------------------------------------
 * 4. Course 1: Advanced Microsoft Excel (PAID)
 * ------------------------------------------------------------- */
$excel = get_posts( array( 'post_type' => 'courses', 'name' => 'advanced-microsoft-excel', 'posts_per_page' => 1 ) );
$excel_data = array(
                'title'       => 'Advanced Microsoft Excel: Zero to Analyst',
                'slug'        => 'advanced-microsoft-excel',
                'category_id' => $cat_ids['MS Excel'],
                'level'       => 'intermediate',
                'hours'       => 9,
                'minutes'     => 30,
                'description' => "<p>Excel is still the #1 tool in Indian offices - and the difference between a data operator and a data analyst is exactly what this course teaches.</p><p>You will build real MIS reports, automate repetitive work with lookup and dynamic-array formulas, create pivot-table dashboards, and finish with a complete sales-analysis project you can show in interviews.</p><p>Every module ships with practice files, cheat sheets and assignments. Finish everything to earn your BICE certificate.</p>",
                'benefits'    => array(
                        'Build MIS reports that survive audits',
                        'Write XLOOKUP, INDEX-MATCH and dynamic arrays with confidence',
                        'Create pivot-table dashboards with slicers',
                        'Automate reports in minutes, not hours',
                        'Present data so managers act on it',
                ),
                'requirements' => array(
                        'A laptop with Microsoft Excel 2016 or later (Excel 365 recommended)',
                        'Basic computer skills - no prior Excel experience needed',
                ),
                'audience'    => array(
                        'College students preparing for internships and placements',
                        'Working professionals in MIS, finance, HR and operations',
                        'Small-business owners who want to manage their own data',
                ),
                'materials'   => array(
                        '12 practice workbooks (xslx)',
                        'Formula cheat sheet PDF',
                        'Shortcut reference card',
                        '2 real-world assignments',
                ),
                'topics'      => array(
                        array(
                                'title' => 'Module 1: Excel Foundations Refresher',
                                'lessons' => array(
                                        array(
                                                'title'    => 'Meet the Excel interface (demo)',
                                                'video'    => 'v1',
                                                'preview'  => true,
                                                'duration' => 10,
                                                'content'  => "<p>A guided tour of the Excel window: ribbon, quick-access toolbar, formula bar and status bar. Watch this free preview, then continue with the full course.</p>",
                                        ),
                                        array( 'title' => 'Formatting that stays professional', 'duration' => 14, 'content' => "<p>Number formats, custom formats, conditional formatting rules and cell styles that keep large sheets readable.</p>" ),
                                        array( 'title' => 'Tables, ranges and structured references', 'duration' => 12, 'content' => "<p>Why Excel Tables change everything: auto-expanding ranges, structured references and cleaner formulas.</p>" ),
                                ),
                                'quiz' => array( 'title' => 'Module 1 knowledge check' ),
                        ),
                        array(
                                'title' => 'Module 2: Lookup and Dynamic Array Formulas',
                                'lessons' => array(
                                        array( 'title' => 'XLOOKUP deep dive', 'duration' => 18, 'content' => "<p>Exact matches, approximate matches, search from the end, and error handling with IFNA.</p>" ),
                                        array( 'title' => 'INDEX-MATCH for legacy files', 'duration' => 16, 'content' => "<p>Where XLOOKUP is not available, INDEX-MATCH remains the professional standard.</p>" ),
                                        array( 'title' => 'FILTER, UNIQUE and dynamic arrays', 'duration' => 15, 'content' => "<p>Excel 365 dynamic arrays: FILTER, UNIQUE, SORT and building spill-aware reports.</p>" ),
                                        array( 'title' => 'Assignment 1: Build a lookup-driven gradebook', 'duration' => 30, 'content' => "<p>Apply module 2 skills to build a working gradebook from the provided practice file.</p>" ),
                                ),
                        ),
                        array(
                                'title' => 'Module 3: Pivot Tables and Dashboards',
                                'lessons' => array(
                                        array( 'title' => 'Pivot table fundamentals', 'duration' => 17, 'content' => "<p>Rows, columns, values, filters and grouping - the complete mental model.</p>" ),
                                        array( 'title' => 'Calculated fields and GETPIVOTDATA', 'duration' => 13, 'content' => "<p>Go beyond drag-and-drop with calculated fields and stable dashboard references.</p>" ),
                                        array( 'title' => 'Slicer-driven one-page dashboard', 'duration' => 20, 'content' => "<p>Design a sales dashboard with slicers, timeline controls and conditional charts.</p>" ),
                                ),
                                'quiz' => array( 'title' => 'Module 3 knowledge check' ),
                        ),
                        array(
                                'title' => 'Module 4: Capstone - Sales Analysis Project',
                                'lessons' => array(
                                        array( 'title' => 'Project briefing and dataset walkthrough', 'duration' => 12, 'content' => "<p>Understand the capstone dataset: raw sales data, targets and returns across three regions.</p>" ),
                                        array( 'title' => 'Building the full report, step by step', 'duration' => 25, 'content' => "<p>From raw sheets to a formatted multi-page report with an executive summary.</p>" ),
                                        array( 'title' => 'Submitting your capstone and certificate', 'duration' => 8, 'content' => "<p>How to submit the capstone workbook and claim your BICE certificate.</p>" ),
                                ),
                        ),
                ),
);

if ( empty( $excel ) ) {
        $excel_id = bice_seed_course( $excel_data );

        // WooCommerce product for the paid course.
        $product = new WC_Product_Simple();
        $product->set_name( 'Advanced Microsoft Excel: Zero to Analyst (Course)' );
        $product->set_status( 'publish' );
        $product->set_regular_price( '2999' );
        $product->set_sale_price( '1499' );
        $product->set_virtual( true );
        $product->set_downloadable( false );
        $product->set_description( 'Lifetime access to the complete Advanced Microsoft Excel course.' );
        $product_id = $product->save();

        update_post_meta( $excel_id, '_tutor_course_product_id', $product_id );
        echo "excel course: $excel_id, product: $product_id\n";
} else {
        $excel_id = (int) $excel[0]->ID;
        echo "excel course exists: $excel_id\n";
}

// Curriculum runs for both fresh and existing courses (idempotent).
bice_seed_curriculum_topics( $excel_id, $excel_data['topics'] );

// Course meta (idempotent).
update_post_meta( $excel_id, '_tutor_course_price_type', 'paid' );
update_post_meta( $excel_id, '_tutor_course_duration', array( 'hours' => 9, 'minutes' => 30 ) );

/* ---------------------------------------------------------------
 * 5. Course 2: Power BI Foundations (FREE)
 * ------------------------------------------------------------- */
$pbi = get_posts( array( 'post_type' => 'courses', 'name' => 'power-bi-foundations', 'posts_per_page' => 1 ) );
$pbi_data = array(
                'title'       => 'Power BI Foundations (Free Starter Course)',
                'slug'        => 'power-bi-foundations',
                'category_id' => $cat_ids['Power BI'],
                'level'       => 'beginner',
                'hours'       => 3,
                'minutes'     => 45,
                'description' => "<p>A free starter course that takes you from zero to your first interactive Power BI report: install, load data, build a model, create visuals and publish.</p><p>Use it to decide whether the full Power BI career track is right for you.</p>",
                'benefits'    => array(
                        'Install and configure Power BI Desktop',
                        'Load and clean data from Excel and CSV',
                        'Build your first data model with relationships',
                        'Create interactive visuals and publish them',
                ),
                'requirements' => array( 'Windows PC with Power BI Desktop (free download from Microsoft)' ),
                'audience'    => array( 'Absolute beginners in business intelligence', 'Excel users moving to modern BI tools' ),
                'materials'   => array( 'Practice dataset (CSV)', 'Report design checklist' ),
                'topics'      => array(
                        array(
                                'title' => 'Module 1: Getting Started',
                                'lessons' => array(
                                        array(
                                                'title'    => 'What is Power BI (demo)',
                                                'video'    => 'v2',
                                                'preview'  => true,
                                                'duration' => 10,
                                                'content'  => "<p>Free preview lesson. The Power BI landscape: Desktop, Service and Mobile - and how they fit together.</p>",
                                        ),
                                        array( 'title' => 'Installing Power BI Desktop', 'duration' => 8, 'content' => "<p>Microsoft Store vs standalone installer, and required settings for the course.</p>" ),
                                ),
                        ),
                        array(
                                'title' => 'Module 2: Loading and Cleaning Data',
                                'lessons' => array(
                                        array( 'title' => 'Importing Excel and CSV files', 'duration' => 14, 'content' => "<p>Connect to files, preview data and set data types correctly.</p>" ),
                                        array( 'title' => 'Basic transformations in Power Query', 'duration' => 18, 'content' => "<p>Remove columns, split fields, change types and understand applied steps.</p>" ),
                                        array( 'title' => 'Building relationships between tables', 'duration' => 15, 'content' => "<p>Star schema basics: fact and dimension tables for clean reporting.</p>" ),
                                ),
                        ),
                        array(
                                'title' => 'Module 3: Your First Report',
                                'lessons' => array(
                                        array( 'title' => 'Choosing the right visual', 'duration' => 12, 'content' => "<p>Bars, cards, line charts and when each one tells the story best.</p>" ),
                                        array( 'title' => 'Filters, slicers and interactions', 'duration' => 13, 'content' => "<p>Make the report interactive and prevent misleading cross-filtering.</p>" ),
                                        array( 'title' => 'Publishing and sharing', 'duration' => 10, 'content' => "<p>Publish to the Power BI Service and understand workspace sharing basics.</p>" ),
                                ),
                                'quiz' => array( 'title' => 'Power BI foundations wrap-up quiz' ),
                        ),
                ),
);

if ( empty( $pbi ) ) {
        $pbi_id = bice_seed_course( $pbi_data );
        echo "power bi course: $pbi_id\n";
} else {
        $pbi_id = (int) $pbi[0]->ID;
        echo "power bi course exists: $pbi_id\n";
}

// Curriculum runs for both fresh and existing courses (idempotent).
bice_seed_curriculum_topics( $pbi_id, $pbi_data['topics'] );

update_post_meta( $pbi_id, '_tutor_course_price_type', 'free' );
update_post_meta( $pbi_id, '_tutor_course_duration', array( 'hours' => 2, 'minutes' => 40 ) );

// Enroll the demo student in the free course (Tutor native path).
$enrolled = \Tutor\Models\EnrollmentModel::do_enroll( $pbi_id, 0, $student_id );
echo "demo student enrolled in free course: " . ( $enrolled ? 'yes (#' . $enrolled . ')' : 'failed' ) . "\n";

/* ---------------------------------------------------------------
 * 6. Marketing pages
 * ------------------------------------------------------------- */
$pages = array(
        'courses'  => array( 'All courses', '<!-- Tutor course archive -->' ),
        'about'    => array( 'About us', '<h2>Built by practitioners, for practitioners</h2><p>BICE Learning was started by working data professionals who were tired of theory-heavy courses that never matched the job. Our curriculum is built from real reporting work - messy exports, tight deadlines and managers who want answers, not features.</p><p>Every course is project-first: you learn a concept, then immediately apply it to a realistic dataset. By the end, your portfolio proves the skill.</p><h2>What we promise</h2><ul><li><strong>Practice files with every module</strong> - learn by doing, not by watching.</li><li><strong>Plain-language teaching</strong> - no jargon without an explanation.</li><li><strong>Lifetime access</strong> - revisit lessons whenever the job demands it.</li><li><strong>Verifiable certificates</strong> - every certificate has a public verification link.</li></ul>' ),
        'contact'  => array( 'Contact & support', '<h2>Talk to us</h2><p>Course questions, payment issues, corporate training - we reply within one working day.</p><p><strong>Email:</strong> support@bice-learning.in</p><p><strong>Support hours:</strong> Mon-Sat, 10:00-19:00 IST</p>' ),
        'faq'      => array( 'FAQ', '' ),
        'privacy'  => array( 'Privacy policy', '<p>We collect only the data needed to run your learning account: your name, email, course progress and purchase history. We never sell your data. Payment details are processed by Razorpay and never stored on our servers.</p><p>You can request deletion of your account and data at any time by contacting support.</p>' ),
        'terms'    => array( 'Terms of use', '<p>Course purchases grant a personal, non-transferable licence to access the purchased content. Sharing account credentials or redistributing course videos or materials is prohibited and may result in account termination without refund.</p>' ),
        'refunds'  => array( 'Refund policy', '<p>If a course is not right for you, request a refund within 7 days of purchase, provided you have completed less than 30% of the lessons. Refunds are processed through the original payment method within 5-7 working days.</p>' ),
);

$page_ids = array();
foreach ( $pages as $slug => $p ) {
        $existing = get_page_by_path( $slug );
        if ( ! $existing ) {
                $page_ids[ $slug ] = (int) wp_insert_post( array(
                        'post_type'    => 'page',
                        'post_title'   => $p[0],
                        'post_name'    => $slug,
                        'post_status'  => 'publish',
                        'post_content' => $p[1],
                ) );
        } else {
                $page_ids[ $slug ] = (int) $existing->ID;
        }
}
update_option( 'page_on_front', 0 );
update_option( 'show_on_front', 'posts' );

// FAQ content (accordion markup rendered by theme JS).
$faq_page = get_page_by_path( 'faq' );
if ( $faq_page ) {
        $faq_html = ''
                . '<div class="bice-faq">'
                . '<div class="bice-faq__item"><button class="bice-faq__q">How long do I have access to a course?</button><div class="bice-faq__a">Forever. Once you enrol, the course stays in your dashboard with lifetime access, including future updates to the same course.</div></div>'
                . '<div class="bice-faq__item"><button class="bice-faq__q">Which payment methods do you accept?</button><div class="bice-faq__a">UPI, debit cards, credit cards and net banking through Razorpay. All prices are in INR.</div></div>'
                . '<div class="bice-faq__item"><button class="bice-faq__q">Do I get a certificate?</button><div class="bice-faq__a">Yes. Complete all lessons and pass the module quizzes to receive a BICE certificate with a public verification link you can share on LinkedIn.</div></div>'
                . '<div class="bice-faq__item"><button class="bice-faq__q">Can I download the videos?</button><div class="bice-faq__a">Videos stream securely inside your learning dashboard and cannot be downloaded - this protects our instructors work. Notes, practice files and cheat sheets are fully downloadable.</div></div>'
                . '<div class="bice-faq__item"><button class="bice-faq__q">What if the course is not right for me?</button><div class="bice-faq__a">Request a refund within 7 days if you have completed under 30% of lessons. See our refund policy for details.</div></div>'
                . '<div class="bice-faq__item"><button class="bice-faq__q">I need training for my team. Do you offer that?</button><div class="bice-faq__a">Yes - write to support@bice-learning.in with your team size and requirements for corporate pricing.</div></div>'
                . '</div>';
        wp_update_post( array( 'ID' => $faq_page->ID, 'post_content' => $faq_html ) );
}
echo "pages: " . implode( ', ', $page_ids ) . "\n";

/* ---------------------------------------------------------------
 * 7. Menus
 * ------------------------------------------------------------- */
$menu_name = 'Primary';
$menu = wp_get_nav_menu_object( $menu_name );
if ( ! $menu ) {
        $menu_id = wp_create_nav_menu( $menu_name );
        wp_update_nav_menu_item( $menu_id, 0, array(
                'menu-item-title'  => 'Home',
                'menu-item-url'    => home_url( '/' ),
                'menu-item-type'   => 'custom',
                'menu-item-status' => 'publish',
        ) );
        wp_update_nav_menu_item( $menu_id, 0, array(
                'menu-item-title'  => 'Courses',
                'menu-item-object' => 'page',
                'menu-item-object-id' => $page_ids['courses'],
                'menu-item-type'   => 'post_type',
                'menu-item-status' => 'publish',
        ) );
        wp_update_nav_menu_item( $menu_id, 0, array(
                'menu-item-title'  => 'About',
                'menu-item-object' => 'page',
                'menu-item-object-id' => $page_ids['about'],
                'menu-item-type'   => 'post_type',
                'menu-item-status' => 'publish',
        ) );
        wp_update_nav_menu_item( $menu_id, 0, array(
                'menu-item-title'  => 'Contact',
                'menu-item-object' => 'page',
                'menu-item-object-id' => $page_ids['contact'],
                'menu-item-type'   => 'post_type',
                'menu-item-status' => 'publish',
        ) );
        wp_update_nav_menu_item( $menu_id, 0, array(
                'menu-item-title'  => 'FAQ',
                'menu-item-object' => 'page',
                'menu-item-object-id' => $page_ids['faq'],
                'menu-item-type'   => 'post_type',
                'menu-item-status' => 'publish',
        ) );
        $locations = get_theme_mod( 'nav_menu_locations', array() );
        $locations['primary'] = $menu_id;
        $locations['footer']  = $menu_id;
        set_theme_mod( 'nav_menu_locations', $locations );
        echo "menus created: $menu_id\n";
}

/* ---------------------------------------------------------------
 * 8. Permalinks
 * ------------------------------------------------------------- */
flush_rewrite_rules();

echo "\n== Seed complete ==\n";
echo "Courses: excel=$excel_id pbi=$pbi_id\n";
echo "Student: $student_id\n";
