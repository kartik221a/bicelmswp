/**
 * BICE LMS - protected video player.
 *
 * Custom controls (no download affordance), resume playback via server-side
 * progress, per-lesson watermarked container.
 */
( function () {
	'use strict';

	function fmt( t ) {
		t = Math.max( 0, Math.floor( t || 0 ) );
		var m = Math.floor( t / 60 );
		var s = t % 60;
		return m + ':' + ( s < 10 ? '0' : '' ) + s;
	}

	document.querySelectorAll( '.bice-player' ).forEach( function ( wrap ) {
		var video    = wrap.querySelector( 'video' );
		if ( ! video ) { return; }

		var lessonId = parseInt( wrap.getAttribute( 'data-lesson' ), 10 );
		var playBtn  = wrap.querySelector( '[data-player-action="play"]' );
		var muteBtn  = wrap.querySelector( '[data-player-action="mute"]' );
		var fsBtn    = wrap.querySelector( '[data-player-action="fullscreen"]' );
		var seekBar  = wrap.querySelector( '[data-player-action="seek"]' );
		var fill     = wrap.querySelector( '.bice-player__progress-fill' );
		var curTime  = wrap.querySelector( '[data-player-time-current]' );
		var totTime  = wrap.querySelector( '[data-player-time-total]' );
		var idleTimer = null;

		// Block native download affordances aggressively.
		video.setAttribute( 'controlslist', 'nodownload noplaybackrate noremoteplayback' );
		video.addEventListener( 'contextmenu', function ( e ) { e.preventDefault(); } );

		// Resume playback position.
		var resumeAt = 0;
		try {
			resumeAt = parseFloat( window.localStorage.getItem( 'bice-pos-' + lessonId ) || '0' );
		} catch ( err ) { /* private mode */ }

		video.addEventListener( 'loadedmetadata', function () {
			if ( totTime ) { totTime.textContent = fmt( video.duration ); }
			if ( resumeAt > 0 && resumeAt < video.duration - 5 ) {
				try { video.currentTime = resumeAt; } catch ( err ) { /* ignore */ }
			}
		} );

		video.addEventListener( 'play', function () {
			if ( playBtn ) { playBtn.innerHTML = '&#10074;&#10074;'; }
		} );
		video.addEventListener( 'pause', function () {
			if ( playBtn ) { playBtn.innerHTML = '&#9654;'; }
		} );

		function saveProgress() {
			if ( ! window.BICE_PLAYER || ! BICE_PLAYER.logged_in || ! lessonId ) { return; }
			var body = new URLSearchParams();
			body.set( 'lesson_id', lessonId );
			body.set( 'position', video.currentTime || 0 );
			body.set( 'duration', video.duration || 0 );
			fetch( BICE_PLAYER.restProgress, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'X-WP-Nonce': BICE_PLAYER.nonce, 'Content-Type': 'application/x-www-form-urlencoded' },
				body: body
			} ).catch( function () { /* best effort */ } );
		}

		var lastSave = 0;
		video.addEventListener( 'timeupdate', function () {
			var pct = video.duration ? ( video.currentTime / video.duration ) * 100 : 0;
			if ( fill ) { fill.style.width = pct + '%'; }
			if ( curTime ) { curTime.textContent = fmt( video.currentTime ); }
			var now = Date.now();
			if ( now - lastSave > 10000 ) {
				lastSave = now;
				saveProgress();
				try { window.localStorage.setItem( 'bice-pos-' + lessonId, String( video.currentTime || 0 ) ); } catch ( err ) { /* ignore */ }
			}
		} );

		video.addEventListener( 'ended', function () {
			saveProgress();
			try { window.localStorage.removeItem( 'bice-pos-' + lessonId ); } catch ( err ) { /* ignore */ }
			// Notify Tutor's "complete lesson" button area if present.
			var completeBtn = document.querySelector( '.tutor-single-lesson-complete-btn, [data-lesson-completion]' );
			if ( completeBtn && ! completeBtn.classList.contains( 'is-done' ) ) {
				completeBtn.scrollIntoView( { behavior: 'smooth', block: 'center' } );
			}
		} );

		// Custom controls.
		if ( playBtn ) {
			playBtn.addEventListener( 'click', function () {
				if ( video.paused ) { video.play(); } else { video.pause(); }
			} );
		}
		if ( muteBtn ) {
			muteBtn.addEventListener( 'click', function () {
				video.muted = ! video.muted;
				muteBtn.innerHTML = video.muted ? '&#128263;' : '&#128266;';
			} );
		}
		if ( fsBtn ) {
			fsBtn.addEventListener( 'click', function () {
				if ( document.fullscreenElement ) {
					document.exitFullscreen();
				} else if ( wrap.requestFullscreen ) {
					wrap.requestFullscreen();
				}
			} );
		}
		if ( seekBar ) {
			seekBar.addEventListener( 'click', function ( e ) {
				var rect = seekBar.getBoundingClientRect();
				var ratio = ( e.clientX - rect.left ) / rect.width;
				if ( video.duration ) { video.currentTime = ratio * video.duration; }
			} );
		}

		// Idle-hide controls.
		function poke() {
			wrap.classList.remove( 'is-idle' );
			clearTimeout( idleTimer );
			idleTimer = setTimeout( function () {
				if ( ! video.paused ) { wrap.classList.add( 'is-idle' ); }
			}, 2600 );
		}
		wrap.addEventListener( 'mousemove', poke );
		wrap.addEventListener( 'touchstart', poke );
		wrap.addEventListener( 'play', poke );
		poke();
	} );
} )();
