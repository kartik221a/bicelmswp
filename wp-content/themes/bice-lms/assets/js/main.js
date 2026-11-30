/**
 * BICE LMS - front-end behaviours.
 * - Mobile navigation toggle
 * - FAQ accordion
 * - Video player idle-hide controls (player core logic lives in bice-lms-core assets)
 */
( function () {
	'use strict';

	// Mobile nav.
	var burger = document.getElementById( 'bice-burger' );
	var mobileNav = document.getElementById( 'bice-mobile-nav' );
	if ( burger && mobileNav ) {
		burger.addEventListener( 'click', function () {
			var open = mobileNav.classList.toggle( 'is-open' );
			burger.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	}

	// FAQ accordion (delegated so Elementor-imported content works too).
	document.addEventListener( 'click', function ( e ) {
		var q = e.target.closest( '.bice-faq__q' );
		if ( q ) {
			q.parentElement.classList.toggle( 'is-open' );
		}
	} );
} )();
