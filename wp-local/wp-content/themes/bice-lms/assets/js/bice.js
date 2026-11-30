/**
 * BICE LMS theme behaviors: header scroll state, mobile nav.
 */
(function () {
	'use strict';

	// Header scroll shadow.
	var header = document.getElementById('bice-header');
	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 4);
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	// Mobile menu.
	var burger = document.getElementById('bice-burger');
	var nav = document.getElementById('bice-nav');
	if (burger && nav) {
		burger.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			burger.classList.toggle('is-open', open);
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}
})();
