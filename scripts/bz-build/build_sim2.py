#!/usr/bin/env python3
"""Build multi-page static sim of the bice-lms theme 3D edition.
Mirrors what front-page.php (already shipped) and the new inner-page
templates + bz helpers will render, for browser QA before deploy."""
import os, shutil

B = '/home/z/my-project/scripts/bz-build'
THEME = '/tmp/wz/wp-content/themes/bice-lms'
SIM = '/tmp/sim2'

for d in ('assets/css', 'assets/js', 'assets/img', 'assets/vendor'):
    os.makedirs(f'{SIM}/{d}', exist_ok=True)
shutil.copy(f'{THEME}/style.css', f'{SIM}/style.css')
shutil.copy(f'{THEME}/assets/css/bz-pages.css', f'{SIM}/assets/css/bz-pages.css')
shutil.copy(f'{THEME}/assets/css/tutor-overrides.css', f'{SIM}/assets/css/tutor-overrides.css')
shutil.copy(f'{THEME}/assets/js/bice.js', f'{SIM}/assets/js/bice.js')
shutil.copy(f'{THEME}/assets/js/bz-shared.js', f'{SIM}/assets/js/bz-shared.js')
for f in os.listdir(f'{THEME}/assets/img'):
    shutil.copy(f'{THEME}/assets/img/{f}', f'{SIM}/assets/img/')

STAR = '<svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z"/></svg>'

def effects():
    return '<div class="bz-progress" aria-hidden="true"></div>\n<div class="bz-glow" aria-hidden="true"></div>'

def header(title):
    return f'''<!DOCTYPE html>
<html lang="en-US">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{title} – BICE</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="assets/css/bz-pages.css">
<link rel="stylesheet" href="assets/css/tutor-overrides.css">
</head>
<body class="bice-theme">
{effects()}
<a class="bice-skip" href="#bice-main">Skip to content</a>
<header class="bice-header" id="bice-header">
<div class="bice-container bice-header__inner">
<a class="bice-logo" href="#">BICE<span class="dot">.</span></a>
<nav class="bice-nav" id="bice-nav"><ul><li><a href="#">Home</a></li><li><a href="courses.html">Courses</a></li><li><a href="#">Dashboard</a></li><li><a href="about.html">About</a></li></ul></nav>
<div class="bice-header__actions">
<a class="bice-btn bice-btn--outline bice-btn--sm" href="auth.html">Log in</a>
<a class="bice-btn bice-btn--primary bice-btn--sm" href="auth.html">Get started</a>
<button class="bice-burger" id="bice-burger" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
</div></div></header>
<main id="bice-main" class="bice-main">
'''

FOOTER = '''</main>
<footer class="bice-footer">
<div class="bice-container"><div class="bice-footer__grid">
<div><a class="bice-logo" href="#">BICE<span class="dot">.</span></a><p class="bice-footer__about">Master high-impact craft in design, software engineering, and artificial intelligence.</p></div>
<div><h4>Platform</h4><ul><li><a href="courses.html">All Courses</a></li><li><a href="#">Student Dashboard</a></li><li><a href="auth.html">Sign In</a></li></ul></div>
<div><h4>Company</h4><ul><li><a href="about.html">About</a></li><li><a href="#">Contact</a></li><li><a href="#">Privacy Policy</a></li></ul></div>
<div class="bice-footer__news"><h4>Stay in the loop</h4><p>New courses, live sessions and career playbooks — once a week.</p>
<form class="bice-footer__form" action="#" onsubmit="return false;"><input type="email" placeholder="Email address" aria-label="Email address"><button class="bice-btn bice-btn--primary bice-btn--sm" type="submit">Subscribe</button></form>
<p style="margin-top:16px;font-size:13px;">hello@bicelearning.com · +91 98765 43210</p></div>
</div>
<div class="bice-footer__bottom"><span>&copy; 2026 BICE. All rights reserved.</span>
<div class="bice-footer__social"><a href="#">LinkedIn</a><a href="#">YouTube</a><a href="#">Instagram</a></div></div>
</div>
</footer>
<script src="assets/js/bice.js"></script>
<script src="assets/js/bz-shared.js"></script>
</body>
</html>'''

def hero(crumb, eyebrow, title, sub='', btns=None):
    out = ['<section class="bzph" data-bz-root>']
    out.append('<div class="bzph__orb bzph__orb--a" aria-hidden="true"></div><div class="bzph__orb bzph__orb--b" aria-hidden="true"></div><div class="bzph__orb bzph__orb--c" aria-hidden="true"></div>')
    out.append('<div class="bzph__inner">')
    if crumb:
        out.append('<nav class="bzph__crumb" data-bzr style="--d:0">')
        out.append('<a href="#">BICE</a><span aria-hidden="true">/</span><span>' + crumb + '</span></nav>')
    if eyebrow:
        out.append(f'<span class="bzph__chip" data-bzr style="--d:1"><span class="bz-dot" aria-hidden="true"></span><span class="bz-chip__txt">{eyebrow}</span></span>')
    if title:
        out.append(f'<h1 class="bzph__title" data-bz-words>{title}</h1>')
    if sub:
        out.append(f'<p class="bzph__sub" data-bzr style="--d:2">{sub}</p>')
    if btns:
        out.append('<div class="bzph__btns" data-bzr style="--d:3>')
        out.append('</div>')
    out.append('</div></section>')
    html = '\n'.join(out)
    if btns:
        b = ''.join(f'<a class="bzbtn{" bzbtn--ghost" if g else ""}" href="{u}">{t}</a>' for t, u, g in btns)
        html = html.replace('<div class="bzph__btns" data-bzr style="--d:3>', f'<div class="bzph__btns" data-bzr style="--d:3">{b}</div>')
    return html

def stats(items):
    rows = []
    for i, (t, sfx, d, lb) in enumerate(items):
        dec = f' data-decimals="{d}"' if d else ''
        rows.append(
            f'<div class="bz-stat" style="--d:{i}">'
            f'<div class="bz-stat__num" data-target="{t}" data-suffix="{sfx}"{dec}>0</div>'
            f'<div class="bz-stat__label">{lb}</div></div>')
    return '<section class="bz-stats" data-bz-root><div class="bz-stats__inner">' + ''.join(rows) + '</div></section>'

def marquee():
    items = ['Excel', 'Power BI', 'Data Analytics', 'Dashboarding', 'AI Tools', 'SQL', 'Capstone Projects', 'Verified Certificates']
    group = ''.join(f'<span class="bz-mq__item">{it} {STAR}</span>' for it in items)
    return f'<div class="bz-mq" aria-hidden="true"><div class="bz-mq__viewport"><div class="bz-mq__track"><div class="bz-mq__group">{group}</div><div class="bz-mq__group">{group}</div></div></div></div>'

def card(i, img, tag_cls, tag_txt, title, meta, price, price_sub, btn, free=False):
    return f'''<article class="bz-card" style="--d:{i}" data-tilt>
<div class="bz-card__media"><img src="{img}" alt="" loading="lazy"><span class="bz-card__tag {tag_cls}">{tag_txt}</span></div>
<div class="bz-card__body">
<h3 class="bz-card__title"><a href="#" style="color:inherit;text-decoration:none">{title}</a></h3>
<div class="bz-card__meta"><span class="bz-card__rate">★★★★<span style="color:#4a4a52">★</span> <span>4.6 (28)</span></span>{''.join(f'<span>{m}</span>' for m in meta)}</div>
<div class="bz-card__foot"><div class="bz-card__price{' bz-card__price--free' if free else ''}">{price}<small>{price_sub}</small></div>
<a class="bz-card__btn{' bz-card__btn--ghost' if free else ''}" href="#">{btn}</a></div>
</div></article>'''

def cta():
    return '''<section class="bz-cta" data-bz-root>
<canvas class="bz-cta__stars" aria-hidden="true"></canvas>
<div class="bz-cta__inner"><div class="bz-cta__banner"><div class="bz-cta__beam" aria-hidden="true"></div>
<div class="bz-cta__content">
<h2>Your next role starts with <span class="bz-grad">one decision</span></h2>
<p>Join thousands of learners building data careers with BICE. Start free today — upgrade whenever you are ready.</p>
<div class="bz-cta__btns"><a class="bz-cta__btn bz-cta__btn--primary" href="auth.html">Start learning free</a><a class="bz-cta__btn bz-cta__btn--ghost" href="courses.html">Browse courses</a></div>
<div class="bz-cta__note">No credit card required for free courses · Cancel anytime</div>
</div></div></div></section>'''

# ---------- courses.html ----------
courses_cards = ''.join([
    card(0, 'assets/img/course-placeholder.png', 'bz-card__tag--hot', 'Bestseller',
         'Advanced Microsoft Excel: Zero to Analyst', ['26 lessons', 'Intermediate', 'Data Analytics'],
         '₹1,999', 'one-time · lifetime access', 'Enroll now'),
    card(1, 'assets/img/course-placeholder-2.png', 'bz-card__tag--free', 'Free',
         'Power BI Foundations', ['18 lessons', 'Beginner', 'Dashboarding'],
         'FREE', 'no card required', 'Start free', free=True),
    card(2, 'assets/img/course-placeholder.png', 'bz-card__tag--new', 'SQL',
         'Dynamic Arrays Crash Course', ['5 lessons', 'All levels', 'Excel'],
         '₹999', 'one-time · lifetime access', 'Enroll now'),
])
filter_side = '''<aside class="bzcat__side" data-bzr style="--d:0">
<h4>Search</h4><form onsubmit="return false"><input class="bzcat__input" type="text" placeholder="Search courses…"></form>
<h4>Course categories</h4>
<label class="bzcat__check"><input type="checkbox"><span>Data Analytics</span><span class="bzcat__count">2</span></label>
<label class="bzcat__check"><input type="checkbox"><span>Dashboarding</span><span class="bzcat__count">1</span></label>
<h4>Difficulty level</h4><div class="bzcat__pills">
<a class="bzcat__pill is-active" href="#">Beginner</a><a class="bzcat__pill" href="#">Intermediate</a><a class="bzcat__pill" href="#">Advanced</a></div>
<h4>Reset</h4><a class="bzcat__clear" href="#">Clear all filters</a></aside>'''
pagination = '''<nav class="bzpage"><span class="page-numbers current">1</span><a class="page-numbers" href="#">2</a><a class="page-numbers" href="#">→</a></nav>'''
courses_page = (header('Courses')
    + hero('Courses', 'Course catalog',
           'Master <span class="bz-grad">high-impact skills</span>.',
           'Curated, intensive, industry programs led by active practitioners — every course ships with a graded capstone and a verifiable certificate.',
           [('Explore the catalog', '#catalog', False), ('Start learning free', 'auth.html', True)])
    + stats([(3, '+', 0, 'Rigorous courses &amp; hands-on tracks'), (49, '+', 0, 'Lessons with graded capstones'), (12500, '+', 0, 'Learners already inside the cohort')])
    + marquee()
    + '<section class="bzcat" id="catalog" data-bz-root><div class="bzcat__inner">'
    + filter_side
    + '<div><div class="bzcat__bar" data-bzr style="--d:1"><span class="bzcat__count">Showing <strong>3</strong> of <strong>3</strong> courses</span>'
    + '<label class="bzcat__sort">Sort by <select><option>Newest</option><option>Price: low to high</option></select></label></div>'
    + f'<div class="bzcat__grid">{courses_cards}</div>{pagination}</div></div></section>'
    + cta() + FOOTER)
open(f'{SIM}/courses.html', 'w').write(courses_page)

# ---------- auth.html ----------
auth_page = header('Sign in') + '''
<div class="bzauth">
<div class="bzauth__brand">
<div class="bzauth__orb bzauth__orb--a" aria-hidden="true"></div>
<div class="bzauth__orb bzauth__orb--b" aria-hidden="true"></div>
<div class="bzauth__chip bzauth__chip--a" aria-hidden="true"><strong>50K+</strong><span>Active learners</span></div>
<div class="bzauth__chip bzauth__chip--b" aria-hidden="true"><strong>4.8/5</strong><span>Avg. learner rating</span></div>
<div class="bzauth__content">
<a class="bzauth__logo" href="#">BICE<span class="dot">.</span></a>
<h2 class="bzauth__title">Welcome back to <span class="bz-grad">BICE</span>.</h2>
<p class="bzauth__sub">The premium cohort-based platform for serious engineers, designers and analysts.</p>
<ul class="bzauth__bullets">
<li><span class="tick">✓</span> Curated learning tracks vetted by senior staff worldwide</li>
<li><span class="tick">✓</span> Interactive live critiques and personal feedback</li>
<li><span class="tick">✓</span> Verified certificates recognized by hiring teams</li>
</ul></div></div>
<div class="bzauth__formwrap">
<div class="bzauth__box" id="bice-auth-box">
<h2>Sign in</h2><p class="lead">Access your curriculum, live cohorts, and personal workspace.</p>
<div class="bzauth__tabs" role="tablist"><button type="button" id="bice-tab-login" class="is-active">Sign in</button><button type="button" id="bice-tab-register">Create account</button></div>
<div class="bzauth__msg" id="bice-auth-msg" role="alert"></div>
<form id="bice-login-form" autocomplete="on" onsubmit="return false">
<div class="bzauth__field"><label for="bice-login-email">Email</label><input type="email" id="bice-login-email" required placeholder="you@example.com"></div>
<div class="bzauth__field"><label for="bice-login-password">Password</label><input type="password" id="bice-login-password" required placeholder="••••••••"></div>
<div class="bzauth__row"><a href="#" id="bice-forgot">Forgot password?</a></div>
<button class="bzbtn" type="submit" id="bice-login-submit" style="width:100%;justify-content:center">Sign in</button>
</form>
<div class="bzauth__or">or</div>
<button type="button" class="bice-btn bice-btn--google bice-btn--block" id="bice-google-btn"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.2-1.6 3.6-5.5 3.6-3.3 0-6-2.7-6-6.1s2.7-6.1 6-6.1c1.9 0 3.1.8 3.9 1.5l2.7-2.6C16.9 2.9 14.7 2 12 2 6.9 2 2.8 6.1 2.8 11.6S6.9 21.2 12 21.2c5.6 0 9.3-3.9 9.3-9.4 0-.6-.1-1.1-.2-1.6H12z"/></svg> Continue with Google</button>
<p class="bzauth__foot"><span id="bice-switch-hint">New to BICE?</span> <a href="#" id="bice-switch-link">Create account</a></p>
</div></div></div>''' + FOOTER
open(f'{SIM}/auth.html', 'w').write(auth_page)

# ---------- 404.html ----------
notfound = (header('404')
    + '''<section class="bz404" data-bz-root>
<canvas class="bz-space__canvas" aria-hidden="true"></canvas>
<div class="bz404__inner">
<h1 class="bz404__code">404</h1>
<p class="bz404__sub">This page wandered off the syllabus. Head back to the courses instead — they are all still there.</p>
<div class="bz404__btns"><a class="bzbtn" href="courses.html">Browse courses</a><a class="bzbtn bzbtn--ghost" href="#">Back to homepage</a></div>
</div></section>'''
    + marquee() + FOOTER)
open(f'{SIM}/404.html', 'w').write(notfound)

# ---------- about.html (generic page) ----------
about = (header('About')
    + hero('About', 'BICE', 'About <span class="bz-grad">BICE</span>',
           'The cohort-based learning platform built by practitioners.',
           [('Explore courses', 'courses.html', False)])
    + '''<section class="bzpg"><div class="bzpg__wrap"><div class="bzpg__card" data-bzr style="--d:1">
<h2>Built by practitioners, not content farms</h2>
<p>BICE exists for one reason: most online courses are passive video libraries. Every BICE cohort ships with <strong>graded capstones</strong>, live critique sessions and personal feedback from senior staff who still work in the industry.</p>
<h3>What that means for you</h3>
<ul><li>Direct syllabus accreditation vetted by tech directors worldwide</li><li>Projects reviewed line-by-line, not auto-graded</li><li>Verifiable certificates recruiters can check in one click</li></ul>
<blockquote>I walked into my interview with three graded projects and the confidence of someone who had already done the job.</blockquote>
<p>Ready to see the catalog? <a href="courses.html">Browse every track</a> — free courses need no card.</p>
</div></div></section>''' + cta() + FOOTER)
open(f'{SIM}/about.html', 'w').write(about)

# ---------- blog.html ----------
blog_cards = ''.join([
    card(0, 'assets/img/course-placeholder-2.png', 'bz-card__tag--new', 'Dec 12, 2026',
         'How to build a hiring-ready Excel portfolio', ['Aarav Sharma'], '', '', 'Read article'),
    card(1, 'assets/img/course-placeholder.png', 'bz-card__tag--new', 'Dec 5, 2026',
         'Power BI vs Excel dashboards: when to switch', ['Gourav'], '', '', 'Read article'),
])
blog = (header('Updates')
    + hero('Updates', 'The BICE desk', 'Playbooks &amp; <span class="bz-grad">career notes</span>',
           'Playbooks, course announcements and career notes from the BICE faculty.')
    + '<section class="bzcat" data-bz-root><div style="max-width:1240px;margin:0 auto;position:relative;">'
    + f'<div class="bzcat__grid">{blog_cards}</div>'
    + '<nav class="bzpage"><span class="page-numbers current">1</span></nav></div></section>'
    + cta() + FOOTER)
open(f'{SIM}/blog.html', 'w').write(blog)

# ---------- privacy.html (content rendered from inc/content-pages.php) ----------
privacy_body = '''<p>This policy explains what data the BICE learning platform (<strong>bice.annaadhya.com</strong>) collects, why we collect it, and the control you have over it. It applies to every visitor, student and instructor using the platform. <em>Last updated: December 16, 2026.</em></p>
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
<p>Questions about privacy, or a data request? Write to <a href="mailto:hello@bicelearning.com">hello@bicelearning.com</a> — a human replies, usually within a day.</p>'''
privacy = (header('Privacy Policy')
    + hero('Privacy Policy', 'BICE', 'Privacy <span class="bz-grad">Policy</span>',
           'How BICE collects, uses and protects your data — in plain language.')
    + '<section class="bzpg"><div class="bzpg__wrap"><div class="bzpg__card" data-bzr style="--d:1">'
    + privacy_body
    + '</div></div></section>' + FOOTER)
open(f'{SIM}/privacy.html', 'w').write(privacy)

# ---------- faq.html (component extracted verbatim from page-templates/page-faq.php) ----------
tpl = open(f'{THEME}/page-templates/page-faq.php').read()
comp = tpl.split('<!-- BZ-FAQ-COMPONENT-START -->')[1].split('<!-- BZ-FAQ-COMPONENT-END -->')[0]
faq = (header('FAQ')
    + hero('FAQ', 'FAQ', 'Your questions, <span class="bz-grad">answered</span>',
           'Payments, certificates, refunds, team training — the short version.')
    + '<section class="bzpg"><div class="bzpg__wrap"><div class="bzpg__card" data-bzr style="--d:1">'
    + comp
    + '</div></div></section>' + FOOTER)
open(f'{SIM}/faq.html', 'w').write(faq)

print('SIM2 built:', os.listdir(SIM))
