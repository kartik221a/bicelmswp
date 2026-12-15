/**
 * BICE bz-shared — animation engine for all inner pages.
 * Same engines as the homepage snippets (reveal, count-up, 3D tilt,
 * scramble, magnetic buttons, starfield, cursor glow, reading progress),
 * consolidated. Skips anything inside a container marked data-bz-init —
 * those run their own inline scripts (homepage parts).
 */
(function () {
	'use strict';
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function init() {

		/* ---------- Reading progress bar ---------- */
		document.querySelectorAll('.bz-progress').forEach(function (bar) {
			if (bar.dataset.bzInit) return;
			bar.dataset.bzInit = '1';
			var ticking = false;
			function update() {
				ticking = false;
				var doc = document.documentElement;
				var max = doc.scrollHeight - window.innerHeight;
				var p = max > 0 ? (window.scrollY || doc.scrollTop) / max : 0;
				bar.style.width = (Math.min(Math.max(p, 0), 1) * 100).toFixed(2) + '%';
			}
			window.addEventListener('scroll', function () {
				if (!ticking) { ticking = true; requestAnimationFrame(update); }
			}, { passive: true });
			window.addEventListener('resize', update);
			update();
		});

		/* ---------- Cursor glow (site-wide, non-touch only) ---------- */
		if (!(window.matchMedia && (window.matchMedia('(hover: none)').matches || window.matchMedia('(pointer: coarse)').matches)) && !reduce) {
			document.querySelectorAll('.bz-glow').forEach(function (blob) {
				if (blob.dataset.bzInit) return;
				blob.dataset.bzInit = '1';
				var tx = window.innerWidth / 2, ty = window.innerHeight * 0.4, cx = tx, cy = ty, seen = false;
				window.addEventListener('pointermove', function (e) {
					tx = e.clientX; ty = e.clientY;
					if (!seen) { seen = true; cx = tx; cy = ty; blob.classList.add('bz-on'); }
				}, { passive: true });
				(function loop() {
					requestAnimationFrame(loop);
					cx += (tx - cx) * 0.11;
					cy += (ty - cy) * 0.11;
					blob.style.transform = 'translate3d(' + cx.toFixed(1) + 'px,' + cy.toFixed(1) + 'px,0)';
				})();
			});
		}

		/* ---------- Reveal roots: [data-bz-root] gets bz-armed then bz-in ---------- */
		document.querySelectorAll('[data-bz-root]').forEach(function (root) {
			if (root.dataset.bzShared) return;
			root.dataset.bzShared = '1';
			if (reduce || !('IntersectionObserver' in window)) { root.classList.add('bz-in'); return; }
			root.classList.add('bz-armed');
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (en) {
					if (en.isIntersecting) { root.classList.add('bz-in'); io.disconnect(); }
				});
			}, { threshold: 0.12 });
			io.observe(root);
		});

		/* ---------- Count-up numbers (.bz-stats not already managed) ---------- */
		function format(v, dec) {
			var s = v.toFixed(dec);
			var parts = s.split('.');
			parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
			return parts.join('.');
		}
		function runCounter(el) {
			var target = parseFloat(el.dataset.target || '0');
			var dec = parseInt(el.dataset.decimals || '0', 10);
			var suffix = el.dataset.suffix || '';
			if (reduce) { el.textContent = format(target, dec) + suffix; return; }
			var dur = 1700, t0 = null;
			function tick(ts) {
				if (!t0) t0 = ts;
				var p = Math.min((ts - t0) / dur, 1);
				var eased = 1 - Math.pow(2, -10 * p);
				el.textContent = format(target * eased, dec) + suffix;
				if (p < 1) requestAnimationFrame(tick); else el.textContent = format(target, dec) + suffix;
			}
			requestAnimationFrame(tick);
		}
		document.querySelectorAll('.bz-stats').forEach(function (root) {
			if (root.dataset.bzInit) return;
			root.dataset.bzInit = '1';
			var nums = root.querySelectorAll('.bz-stat__num');
			if (!('IntersectionObserver' in window) || reduce) {
				root.classList.add('bz-in');
				nums.forEach(runCounter);
				return;
			}
			root.classList.add('bz-armed');
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (en) {
					if (en.isIntersecting) {
						root.classList.add('bz-in');
						nums.forEach(runCounter);
						io.disconnect();
					}
				});
			}, { threshold: 0.35 });
			io.observe(root);
		});

		/* ---------- 3D tilt + cursor glow on [data-tilt] cards ---------- */
		if (!reduce) {
			document.querySelectorAll('[data-tilt]').forEach(function (card) {
				if (card.dataset.bzTilt || card.closest('[data-bz-init]')) return;
				card.dataset.bzTilt = '1';
				card.addEventListener('pointermove', function (e) {
					var r = card.getBoundingClientRect();
					var x = e.clientX - r.left, y = e.clientY - r.top;
					card.style.setProperty('--mx', x + 'px');
					card.style.setProperty('--my', y + 'px');
					var rx = ((y / r.height) - 0.5) * -5;
					var ry = ((x / r.width) - 0.5) * 5;
					card.style.transform = 'perspective(800px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg) translateY(-4px)';
				});
				card.addEventListener('pointerleave', function () { card.style.transform = ''; });
			});
		}

		/* ---------- Scramble-in chips (.bz-chip__txt inside [data-bz-root]) ---------- */
		document.querySelectorAll('[data-bz-root] .bz-chip__txt').forEach(function (chip) {
			if (chip.dataset.bzScramble || reduce) return;
			chip.dataset.bzScramble = '1';
			var orig = chip.textContent;
			var chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789#@$%&*+=';
			var frame = 0, total = Math.max(26, orig.length * 1.6);
			setTimeout(function () {
				var iv = setInterval(function () {
					frame++;
					var done = Math.floor((frame / total) * orig.length);
					var out = '';
					for (var i = 0; i < orig.length; i++) {
						out += i < done ? orig[i] : (orig[i] === ' ' ? ' ' : chars[Math.floor(Math.random() * chars.length)]);
					}
					chip.textContent = out;
					if (done >= orig.length) { clearInterval(iv); chip.textContent = orig; }
				}, 26);
			}, 500);
		});

		/* ---------- Blur-in word splitter ([data-bz-words]) ---------- */
		document.querySelectorAll('[data-bz-words]').forEach(function (title) {
			if (title.dataset.bzWords || reduce) return;
			title.dataset.bzWords = '1';
			var idx = 0;
			Array.prototype.slice.call(title.childNodes).forEach(function (node) {
				if (node.nodeType === 3) {
					var frag = document.createDocumentFragment();
					node.textContent.split(/(\s+)/).forEach(function (part) {
						if (!part) return;
						if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(' ')); return; }
						var s = document.createElement('span');
						s.className = 'bz-word';
						s.style.setProperty('--i', idx++);
						s.textContent = part;
						frag.appendChild(s);
					});
					title.replaceChild(frag, node);
				} else if (node.nodeType === 1) {
					node.classList.add('bz-word');
					node.style.setProperty('--i', idx++);
				}
			});
		});

		/* ---------- Magnetic buttons (.bzbtn inside [data-bz-root]) ---------- */
		if (!reduce) {
			document.querySelectorAll('[data-bz-root] .bzbtn').forEach(function (btn) {
				if (btn.dataset.bzMag) return;
				btn.dataset.bzMag = '1';
				btn.addEventListener('pointermove', function (e) {
					var r = btn.getBoundingClientRect();
					var dx = e.clientX - (r.left + r.width / 2);
					var dy = e.clientY - (r.top + r.height / 2);
					btn.style.transform = 'translate(' + (dx * 0.14).toFixed(1) + 'px,' + (dy * 0.2 - 2).toFixed(1) + 'px)';
				});
				btn.addEventListener('pointerleave', function () { btn.style.transform = ''; });
			});
		}

		/* ---------- Starfield canvases (.bz-space, .bz-cta, .bz404) ---------- */
		function paintStars(canvas) {
			var ctx = canvas.getContext('2d');
			if (!ctx) return;
			var stars = [], W = 0, H = 0;
			var tint = ['rgba(255,255,255,', 'rgba(255,90,110,', 'rgba(196,165,255,'];
			function size() {
				W = canvas.width = canvas.offsetWidth;
				H = canvas.height = canvas.offsetHeight;
				stars = [];
				var n = Math.min(220, Math.max(40, Math.floor(W / 6)));
				for (var i = 0; i < n; i++) {
					stars.push({ x: Math.random() * W, y: Math.random() * H, r: Math.random() * 1.6 + 0.4, a: Math.random(), va: (Math.random() * 0.02 + 0.006) * (Math.random() < 0.5 ? -1 : 1), vy: Math.random() * 0.16 + 0.04, vx: (Math.random() - 0.5) * 0.1, c: tint[Math.floor(Math.random() * tint.length)] });
				}
			}
			size();
			window.addEventListener('resize', size);
			(function loop() {
				requestAnimationFrame(loop);
				ctx.clearRect(0, 0, W, H);
				stars.forEach(function (s) {
					s.a += s.va;
					var alpha = 0.25 + Math.abs(Math.sin(s.a)) * 0.75;
					s.y -= s.vy;
					s.x += s.vx;
					if (s.y < -2) { s.y = H + 2; s.x = Math.random() * W; }
					if (s.x < -2) s.x = W + 2; else if (s.x > W + 2) s.x = -2;
					ctx.beginPath();
					ctx.arc(s.x, s.y, s.r, 0, 7);
					ctx.fillStyle = s.c + alpha.toFixed(3) + ')';
					ctx.fill();
				});
			})();
		}
		document.querySelectorAll('.bz-space, .bz404').forEach(function (root) {
			if (root.dataset.bzInit) return;
			root.dataset.bzInit = '1';
			var canvas = root.querySelector('.bz-space__canvas');
			if (canvas && !reduce) paintStars(canvas);
		});
		document.querySelectorAll('.bz-cta').forEach(function (root) {
			if (root.dataset.bzInit) return;
			root.dataset.bzInit = '1';
			var canvas = root.querySelector('.bz-cta__stars');
			if (canvas && !reduce) paintStars(canvas);
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
