# BICE LMS — Shared content spec for all design screens

All screens import `../design-system.css` (one level up from the HTML file).
Reusable inline SVG helpers (use verbatim, stroke inherits `currentColor`):

```html
<!-- icon: chart (bar) -->
<svg class="cc-chart" viewBox="0 0 96 64" fill="none"><rect x="6" y="36" width="14" height="24" rx="3" fill="#fff" opacity=".55"/><rect x="28" y="22" width="14" height="38" rx="3" fill="#fff" opacity=".75"/><rect x="50" y="10" width="14" height="50" rx="3" fill="#F59E0B"/><rect x="72" y="28" width="14" height="32" rx="3" fill="#fff" opacity=".4"/></svg>
<!-- icon: check circle -->
<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.1V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
<!-- icon: play (in circle button, white fill) -->
<svg width="30" height="30" viewBox="0 0 24 24" fill="#0F1F44"><path d="M8 5.5v13l11-6.5z"/></svg>
<!-- icon: lock -->
<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
<!-- icon: clock -->
<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
<!-- icon: lessons/list -->
<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 6h13M8 12h13M8 18h13M3.5 6h.01M3.5 12h.01M3.5 18h.01"/></svg>
<!-- icon: arrow right -->
<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
<!-- icon: chevron down -->
<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="m6 9 6 6 6-6"/></svg>
<!-- icon: download -->
<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m0 0 4-4m-4 4-4-4"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
<!-- icon: search -->
<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
<!-- icon: bell -->
<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 8-3 8h18s-3-1-3-8"/><path d="M13.7 20a2 2 0 0 1-3.4 0"/></svg>
<!-- icon: video -->
<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m10 9 5 3-5 3z" fill="currentColor" stroke="none"/></svg>
<!-- icon: doc/notes -->
<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
<!-- icon: trophy/certificate -->
<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21h8M12 17v4M7 4h10v4a5 5 0 0 1-10 0z"/><path d="M7 6H4a1 1 0 0 0-1 1 4 4 0 0 0 4 4M17 6h3a1 1 0 0 1 1 1 4 4 0 0 1-4 4"/></svg>
<!-- icon: devices -->
<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="14" height="10" rx="2"/><path d="M6 18h6"/><rect x="16" y="9" width="6" height="11" rx="1.5"/></svg>
```

## Courses (sample catalog — final names/prices to be confirmed by Kartik)

| # | Title | Category | Level | Lessons | Hours | Price | Old price | Thumb class |
|---|-------|----------|-------|---------|-------|-------|-----------|-------------|
| 1 | Excel: Foundations to Advanced | Microsoft Excel | Beginner | 62 | 18h | ₹1,499 | ₹2,999 | `cc-thumb--excel` |
| 2 | Power Query Deep Dive: Clean & Automate Data | Power Query | Intermediate | 48 | 14h | ₹1,999 | ₹3,999 | `cc-thumb--pq` |
| 3 | Power BI Mastery: Dashboards & DAX | Power BI | Intermediate | 96 | 32h | ₹4,999 | ₹9,999 | `cc-thumb--pbi` |
| 4 | SQL for Data Analysis | SQL | Beginner | 55 | 16h | ₹1,799 | ₹3,499 | `cc-thumb--sql` |
| 5 | Data Analyst Bootcamp: Excel to Power BI | Career Track | All levels | 180 | 60h | ₹7,999 | ₹14,999 | `cc-thumb--boot` |
| 6 | Python for Analysts | Python | Intermediate | 70 | 22h | ₹2,999 | ₹5,999 | `cc-thumb--py` |

All paid courses: ratings 4.8–4.9, language "Hindi + English", certificate included.
Course #3 (Power BI Mastery) is the Bestseller; course #6 is New.

## Testimonials (real copy from repo front-page.php)

1. Priya S. — MIS Analyst — "The Power Query course finally made sense of messy reports. The practice files are exactly like my daily work files."
2. Rahul M. — Data Analyst — "Loved how every concept was followed by a real exercise. The dashboard lessons in Power BI were outstanding."
3. Ankit K. — Commerce Student — "Started with zero Excel knowledge, now I build automation-ready sheets for my internship team."

## Hero copy (real, from repo)

- Eyebrow: `Practical data-skills training`
- H1: `Master Excel, Power Query and Power BI`
- Sub: `Project-based courses with downloadable notes, practice files and step-by-step video lessons. Learn at your pace, track your progress, and get certified.`
- CTAs: `Explore courses` (accent) + `Create free account` (ghost)

## Stats strip (sample values)

12,000+ learners • 300+ video lessons • 40+ hrs new content monthly • 4.8/5 average rating

## Feature cards (real copy from repo)

1. Structured video lessons — "Every module builds on the last. Watch in HD, resume where you left off, and revisit any lesson any time." (icon: video)
2. Notes and practice files — "Cheat sheets, formula guides and real practice datasets accompany every module." (icon: doc)
3. Certificates on completion — "Finish quizzes and assignments to earn a verifiable course completion certificate." (icon: trophy)
4. Learn on any device — "Desktop, tablet or phone - your dashboard and lessons are fully responsive." (icon: devices)

## Nav / Footer (shared)

- Nav: Courses, Resources, About, Contact  |  right: `Log in` link + `Get started` accent button
- Footer columns: Brand + about ("Practical, project-based training in Excel, Power Query, Power BI and SQL for Indian learners. Learn the skills employers actually want."), Learn (All courses, Free resources, Certificates, Pricing), Company (About, Contact, FAQs, Privacy policy, Refund policy), Payments ("Secure payments via Cashfree. UPI, cards, net banking accepted.") + pay pills: UPI, RuPay, Visa, Mastercard, Net Banking, `Cashfree secured` (class `pay-pill--cashfree`)
- Footer bottom: "© 2026 BICE. All rights reserved." + "Made for Indian learners" + links Terms / Privacy / Refunds

## Demo user (student dashboards)

Name: Priya Sharma, email priya.s@gmail.com, avatar initial "P".
Enrolled: Power BI Mastery 68% (resume lesson "DAX: CALCULATE deep dive"), Excel Foundations 100% (certificate ready), SQL for Data Analysis 24%, Power Query 12%.

## Admin demo data

Revenue ₹8,64,500 this month (+18.2%), 12,048 students (+312), 1,284 enrollments this month (+9.4%), refund rate 0.8%.
Top courses: Data Analyst Bootcamp ₹2.4L, Power BI Mastery ₹2.1L, Excel Foundations ₹1.6L.
Monthly revenue bars: Apr ₹4.2L, May ₹5.1L, Jun ₹4.8L, Jul ₹6.0L, Aug ₹5.6L, Sep ₹6.8L, Oct ₹7.3L, Nov ₹8.64L (accent last bar).
Recent orders (Cashfree): #CF-20871 Priya Sharma Power BI Mastery ₹4,999 Paid; #CF-20870 Rahul Mehta Data Analyst Bootcamp ₹7,999 Paid; #CF-20869 Ankit Kumar Excel Foundations ₹1,499 Pending; #CF-20868 Neha Verma Power Query Deep Dive ₹1,999 Paid; #CF-20867 Vikram Singh Python for Analysts ₹2,999 Refunded.
