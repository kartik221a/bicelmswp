# BICE LMS - Third-party plugins

All plugins on this list are free and GPL-compatible (redistributable under the
WordPress GPL model). No premium purchases are required - in line with the
project rule that paid plugins/subscriptions need explicit approval.

| Plugin | Version (tested) | Purpose | Licence |
| --- | --- | --- | --- |
| Elementor | 4.4.2 | Marketing page builder (home, about, contact, FAQ) | GPL-3.0 |
| Tutor LMS | 4.2.3 | Courses, curriculum, lessons, quizzes, dashboard, enrolments | GPL-2.0 |
| WooCommerce | 11.3.1 | Orders, checkout, product catalogue for paid courses | GPL-3.0 |
| Razorpay for WooCommerce (`woo-razorpay`) | 4.8.10 | Indian payments: UPI, cards, net banking; server-side webhooks | MIT (plugin) |

Deliberately NOT used:

- Tutor LMS Pro (paid): certificates implemented natively in bice-lms-core.
- Page-cache/optimisation plugins: configured at hosting level instead
  (LiteSpeed Cache on Hostinger is optional and free if desired).
- Firebase Auth plugins: replaced by bice-lms-core (server-side token
  verification; the common free plugins do not verify tokens server-side).

Redistribution note: `website.zip` bundles these plugins for a one-shot
deployment. Each can also be installed fresh from wordpress.org - the deployment
guide covers both paths.
