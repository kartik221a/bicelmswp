<?php
/**
 * BICE LMS — content page auto-seeding.
 *
 * One-time, zero-manual-step fix: publishes a real Privacy Policy page at
 * /privacy-policy (the WP default page shipped as a DRAFT with placeholder
 * boilerplate, so the footer link 404'd for visitors) and retires the stray
 * /privacy stub that contained outdated payment-provider copy.
 *
 * Runs once: guarded by the `bice_pages_seeded_v1` option, so it never
 * overwrites manual edits made afterwards in wp-admin.
 *
 * @package bice-lms
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

/**
 * Privacy policy body (plain HTML; rendered inside the dark bzpg glass card).
 *
 * ✏️ EDIT: company legal name / address if this policy should carry them.
 */
function bice_privacy_policy_content() {
        return <<<HTML
<p>This policy explains what data the BICE learning platform (<strong>bice.annaadhya.com</strong>) collects, why we collect it, and the control you have over it. It applies to every visitor, student and instructor using the platform. <em>Last updated: December 16, 2026.</em></p>

<h2>1. What we collect</h2>
<ul>
<li><strong>Account data</strong> — your name and email address, created when you sign in with email or Google through our authentication provider (Google Firebase).</li>
<li><strong>Learning data</strong> — the courses you enrol in, lesson and quiz progress, capstone submissions and the certificates you earn, so your dashboard and results stay accurate.</li>
<li><strong>Payment references</strong> — order ID, plan purchased and payment status, kept for invoices and refund requests.</li>
<li><strong>Technical data</strong> — standard server logs (IP address, browser type) kept by our hosting provider for security and troubleshooting.</li>
</ul>

<h2>2. Payments</h2>
<p>Payments are processed by <strong>Cashfree Payments</strong>. Your card, UPI or net-banking details go directly to Cashfree's secure gateway and are <strong>never stored on our servers</strong>. We only receive the payment status and a reference ID. Paid courses carry a 7-day refund window — email us and we will process it through the same gateway.</p>

<h2>3. How we use your data</h2>
<ul>
<li>To run your learning account: enrolments, progress tracking, certificates and support.</li>
<li>To send service emails — enrolment confirmations, receipts, course updates you are enrolled in.</li>
<li>To keep the platform secure: fraud checks, abuse prevention and server monitoring.</li>
</ul>
<p>We do <strong>not</strong> sell your personal data, and we do not use it for third-party advertising.</p>

<h2>4. Who we share it with</h2>
<p>Only the service providers required to run the platform, each bound to process data on our behalf:</p>
<ul>
<li><strong>Cashfree Payments</strong> — payment processing.</li>
<li><strong>Google Firebase</strong> — authentication (sign-in and account security).</li>
<li><strong>Hostinger</strong> — website hosting and infrastructure.</li>
</ul>

<h2>5. Cookies</h2>
<p>We use a small set of essential cookies: a session cookie when you browse, and login cookies that keep you signed in (up to two weeks with "Remember Me"). These carry no personal data beyond your login session and are not used for tracking or advertising. You can clear or block cookies in your browser at any time — the site will simply ask you to sign in again.</p>

<h2>6. How long we keep data</h2>
<p>Account and learning data stay for as long as your account is active, so your certificates remain verifiable. Payment references are kept as required for accounting and refunds. Server logs are rotated automatically. When you ask us to delete your account, we remove your personal data within 30 days.</p>

<h2>7. Your rights</h2>
<p>You can request a copy of your data, correct it, or have it erased entirely — including your learning history — at any time. Email <a href="mailto:hello@bicelearning.com">hello@bicelearning.com</a> from your registered address and we will respond within 7 working days.</p>

<h2>8. Children</h2>
<p>BICE is a professional-skills platform and is not directed at children under 13. We do not knowingly create accounts for anyone below that age; if we learn of one, we delete it.</p>

<h2>9. Changes to this policy</h2>
<p>If we change how we handle data, we will update this page and the date above. Continued use of the platform after an update means you accept the revised policy.</p>

<h2>10. Contact</h2>
<p>Questions about privacy, or a data request? Write to <a href="mailto:hello@bicelearning.com">hello@bicelearning.com</a> — a human replies, usually within a day.</p>
HTML;
}

/**
 * Seed / repair core content pages. Runs once (option-flag guarded).
 */
function bice_seed_content_pages() {
        if ( get_option( 'bice_pages_seeded_v1' ) ) {
                return;
        }

        try {
                bice_seed_content_pages_run();
                update_option( 'bice_pages_seeded_v1', 1 );
        } catch ( Throwable $e ) {
                // A seeding hiccup must never take the whole site down.
                // The flag stays unset, so the next request retries.
        }
}

/**
 * Actual seeding work — split out in v1.3.1 so a failure here is contained
 * by bice_seed_content_pages() instead of crashing every page load.
 */
function bice_seed_content_pages_run() {
        // 1. Publish the real privacy policy at /privacy-policy.
        $page = get_page_by_path( 'privacy-policy' );
        $args = array(
                'post_title'   => __( 'Privacy Policy', 'bice-lms' ),
                'post_content' => bice_privacy_policy_content(),
                'post_excerpt' => __( 'How BICE collects, uses and protects your data — in plain language.', 'bice-lms' ),
                'post_type'    => 'page',
                'post_status'  => 'publish',
        );
        if ( $page ) {
                $args['ID'] = $page->ID;
                wp_update_post( $args );
                $page_id = $page->ID;
        } else {
                $args['post_name'] = 'privacy-policy';
                $page_id           = wp_insert_post( $args );
        }
        if ( $page_id ) {
                update_option( 'wp_page_for_privacy_policy', (int) $page_id );
        }

        // 2. Retire the stray /privacy stub (outdated copy, wrong payment provider).
        $stub = get_page_by_path( 'privacy' );
        if ( $stub && (int) $stub->ID !== (int) $page_id ) {
                wp_update_post( array( 'ID' => $stub->ID, 'post_status' => 'draft' ) );
        }
}
add_action( 'init', 'bice_seed_content_pages', 20 );

/**
 * FAQ page — force-render through the dedicated animated template.
 *
 * The DB ships the FAQ page (slug `faq`) with legacy static markup that
 * has no behaviour. Rather than rewriting DB content, any page whose
 * slug is `faq`/`faqs` is rendered through page-templates/page-faq.php,
 * which carries the animated accordion (single-open, +/- chips). This
 * keeps it a zero-manual-step fix and immune to DB content edits.
 */
function bice_is_faq_page() {
        if ( ! is_page() ) {
                return false;
        }
        $q = get_queried_object();
        if ( ! $q || empty( $q->post_name ) ) {
                return false;
        }
        $slug = (string) $q->post_name;
        return ( 'faq' === $slug || 'faqs' === $slug );
}

function bice_faq_page_template( $template ) {
        if ( bice_is_faq_page() ) {
                $custom = locate_template( 'page-templates/page-faq.php' );
                if ( $custom ) {
                        return $custom;
                }
        }
        return $template;
}
add_filter( 'template_include', 'bice_faq_page_template', 20 );

/**
 * Seed v2: make sure a published page exists at /faq (installs built
 * without the DB dump still get the working FAQ page). One-time,
 * flag-guarded; failure retries on the next request without fatals.
 */
function bice_seed_faq_page() {
        if ( get_option( 'bice_pages_seeded_v2' ) ) {
                return;
        }
        try {
                $page = get_page_by_path( 'faq' );
                if ( ! $page ) {
                        wp_insert_post( array(
                                'post_title'   => __( 'FAQ', 'bice-lms' ),
                                'post_name'    => 'faq',
                                'post_content' => '',
                                'post_excerpt' => __( 'Payments, certificates, refunds, team training — the short version.', 'bice-lms' ),
                                'post_status'  => 'publish',
                                'post_type'    => 'page',
                        ) );
                } elseif ( 'publish' !== $page->post_status ) {
                        wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish' ) );
                }
                update_option( 'bice_pages_seeded_v2', 1 );
        } catch ( Throwable $e ) {
                // A seeding hiccup must never take the whole site down.
                // The flag stays unset, so the next request retries.
        }
}
add_action( 'init', 'bice_seed_faq_page', 20 );
