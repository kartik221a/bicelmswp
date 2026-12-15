#!/bin/bash
# Build a static simulation of the WordPress front page render:
# static-ified header.php + 13 template parts + static-ified footer.php,
# served with the real theme CSS/JS so a browser QA can validate the
# theme integration (CSS leak check, three.js local load, header overlap).
set -e
THEME=/tmp/wz/wp-content/themes/bice-lms
SIM=/tmp/sim
rm -rf "$SIM" && mkdir -p "$SIM/assets/vendor" "$SIM/assets/css" "$SIM/assets/js"

# Real theme assets, same relative URLs the enqueues produce.
cp "$THEME/style.css" "$SIM/style.css"
cp "$THEME/assets/css/tutor-overrides.css" "$SIM/assets/css/"
cp "$THEME/assets/js/bice.js" "$SIM/assets/js/"
cp "$THEME/assets/vendor/three.min.js" "$SIM/assets/vendor/"
cp "$THEME/assets/img/"*.png "$SIM/assets/img/" 2>/dev/null || { mkdir -p "$SIM/assets/img"; cp "$THEME/assets/img/"*.png "$SIM/assets/img/"; }

# Header: header.php with PHP values resolved (logged-out state, fallback nav).
cat > "$SIM/_header.html" << 'EOF'
<!DOCTYPE html>
<html lang="en-US">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>BICE – Learn. Build. Lead.</title>
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap">
	<link rel="stylesheet" href="style.css">
	<link rel="stylesheet" href="assets/css/tutor-overrides.css">
</head>
<body class="bice-theme bice-front home">
<a class="bice-skip" href="#bice-main">Skip to content</a>
<header class="bice-header" id="bice-header">
	<div class="bice-container bice-header__inner">
		<a class="bice-logo" href="#" aria-label="BICE">BICE<span class="dot">.</span></a>
		<nav class="bice-nav" id="bice-nav" aria-label="Primary">
			<ul><li><a href="#">Home</a></li><li><a href="/courses">Courses</a></li><li><a href="/dashboard">Dashboard</a></li><li><a href="/about">About</a></li></ul>
		</nav>
		<div class="bice-header__actions">
			<a class="bice-btn bice-btn--outline bice-btn--sm" href="/sign-in">Log in</a>
			<a class="bice-btn bice-btn--primary bice-btn--sm" href="/sign-in">Get started</a>
			<button class="bice-burger" id="bice-burger" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
		</div>
	</div>
</header>
<main id="bice-main" class="bice-main">
EOF

# Footer: footer.php with PHP values resolved.
cat > "$SIM/_footer.html" << 'EOF'
</main>
<footer class="bice-footer">
	<div class="bice-container">
		<div class="bice-footer__grid">
			<div>
				<a class="bice-logo" href="#" aria-label="BICE">BICE<span class="dot">.</span></a>
				<p class="bice-footer__about">Master high-impact craft in design, software engineering, and artificial intelligence with world-class practitioners.</p>
			</div>
			<div><h4>Platform</h4><ul><li><a href="/courses">All Courses</a></li><li><a href="/dashboard">Student Dashboard</a></li><li><a href="/sign-in">Sign In</a></li></ul></div>
			<div><h4>Company</h4><ul><li><a href="/about">About</a></li><li><a href="/contact">Contact</a></li><li><a href="/privacy-policy">Privacy Policy</a></li></ul></div>
			<div class="bice-footer__news">
				<h4>Stay in the loop</h4>
				<p>New courses, live sessions and career playbooks — once a week.</p>
				<form class="bice-footer__form" action="#" method="post" onsubmit="return false;">
					<input type="email" placeholder="Email address" aria-label="Email address">
					<button class="bice-btn bice-btn--primary bice-btn--sm" type="submit">Subscribe</button>
				</form>
				<p style="margin-top:16px;font-size:13px;">hello@bicelearning.com · +91 98765 43210</p>
			</div>
		</div>
		<div class="bice-footer__bottom">
			<span>&copy; 2026 BICE. All rights reserved.</span>
			<div class="bice-footer__social"><a href="#" aria-label="LinkedIn">LinkedIn</a><a href="#" aria-label="YouTube">YouTube</a><a href="#" aria-label="Instagram">Instagram</a></div>
		</div>
	</div>
</footer>
<script src="assets/js/bice.js"></script>
</body>
</html>
EOF

# Assemble: header + 13 parts in order + footer (hero PHP echo -> relative URL).
cd "$THEME"
cat "$SIM/_header.html" \
	template-parts/home/preloader.php \
	template-parts/home/scroll-progress.php \
	<(sed 's|<?php echo esc_url( BICE_THEME_URI ); ?>/assets/vendor/three.min.js|assets/vendor/three.min.js|' template-parts/home/hero-aurora.php) \
	template-parts/home/countup-stats.php \
	template-parts/home/marquee-loop.php \
	template-parts/home/spotlight-courses.php \
	template-parts/home/bento-grid.php \
	template-parts/home/wave-divider.php \
	template-parts/home/testimonials.php \
	template-parts/home/starfield-band.php \
	template-parts/home/cta-shine.php \
	template-parts/home/faq-accordion.php \
	template-parts/home/cursor-glow.php \
	"$SIM/_footer.html" > "$SIM/index.html"

# No PHP residue may remain in the simulation.
if rg -n '<\?' "$SIM/index.html" > /dev/null; then echo "FAIL: PHP residue in sim"; exit 1; fi
echo "SIM OK: $(wc -l < "$SIM/index.html") lines, $(du -sh "$SIM" | cut -f1)"
