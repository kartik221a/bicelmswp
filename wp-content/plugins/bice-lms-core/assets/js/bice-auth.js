/**
 * BICE LMS - Firebase Authentication front-end controller.
 *
 * Handles the auth modal: email/password sign-in and sign-up, Google popup,
 * password reset, and hands the Firebase ID token to the WordPress server for
 * server-side verification and session creation.
 */
( function () {
	'use strict';

	if ( typeof window.firebase === 'undefined' || ! window.BICE_AUTH ) {
		return;
	}

	var app = null;
	var auth = null;

	try {
		app  = firebase.initializeApp( BICE_AUTH.config );
		auth = firebase.auth();
		auth.useDeviceLanguage();
	} catch ( err ) {
		console.error( 'BICE auth: Firebase init failed', err ); // eslint-disable-line no-console
		return;
	}

	var modal      = document.getElementById( 'bice-auth-modal' );
	var form       = document.getElementById( 'bice-auth-form' );
	var nameField  = modal ? modal.querySelector( '[data-field="name"]' ) : null;
	var nameInput  = document.getElementById( 'bice-auth-name' );
	var emailInput = document.getElementById( 'bice-auth-email' );
	var passInput  = document.getElementById( 'bice-auth-password' );
	var submitBtn  = document.getElementById( 'bice-auth-submit' );
	var errorBox   = document.getElementById( 'bice-auth-error' );
	var googleBtn  = document.getElementById( 'bice-google-login' );
	var forgotBtn  = document.getElementById( 'bice-forgot' );

	var mode = 'login';

	function showError( message ) {
		if ( errorBox ) {
			errorBox.textContent = message;
			errorBox.classList.add( 'is-visible' );
		}
	}

	function clearError() {
		if ( errorBox ) {
			errorBox.textContent = '';
			errorBox.classList.remove( 'is-visible' );
		}
	}

	function setBusy( busy ) {
		if ( ! submitBtn ) { return; }
		submitBtn.disabled = busy;
		if ( busy ) {
			submitBtn.innerHTML = '<span class="bice-auth-spin"></span>';
		} else {
			submitBtn.textContent = mode === 'register' ? 'Create account' : 'Log in';
		}
	}

	function setMode( next ) {
		mode = next;
		if ( nameField ) {
			nameField.style.display = next === 'register' ? 'block' : 'none';
		}
		if ( passInput ) {
			passInput.setAttribute( 'autocomplete', next === 'register' ? 'new-password' : 'current-password' );
		}
		var tabs = modal ? modal.querySelectorAll( '.bice-auth-tab' ) : [];
		tabs.forEach( function ( tab ) {
			tab.classList.toggle( 'is-active', tab.getAttribute( 'data-auth-tab' ) === next );
		} );
		if ( submitBtn ) {
			submitBtn.textContent = next === 'register' ? 'Create account' : 'Log in';
		}
		clearError();
	}

	function openModal( startMode ) {
		if ( ! modal ) { return; }
		setMode( startMode || 'login' );
		modal.classList.add( 'is-open' );
		document.body.style.overflow = 'hidden';
		if ( emailInput && startMode !== 'register' ) { emailInput.focus(); }
	}

	function closeModal() {
		if ( ! modal ) { return; }
		modal.classList.remove( 'is-open' );
		document.body.style.overflow = '';
	}

	// Openers: any element with .bice-login-trigger on the page.
	document.addEventListener( 'click', function ( e ) {
		var trigger = e.target.closest( '.bice-login-trigger' );
		if ( trigger ) {
			e.preventDefault();
			openModal( trigger.getAttribute( 'data-auth-mode' ) || 'login' );
			return;
		}
		if ( e.target.closest( '[data-bice-auth-close]' ) || e.target === modal ) {
			closeModal();
		}
	} );

	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' ) { closeModal(); }
	} );

	// Tab switching.
	if ( modal ) {
		modal.addEventListener( 'click', function ( e ) {
			var tab = e.target.closest( '.bice-auth-tab' );
			if ( tab ) {
				setMode( tab.getAttribute( 'data-auth-tab' ) );
			}
		} );
	}

	function friendlyError( err ) {
		var code = err && err.code ? err.code : '';
		var map = {
			'auth/invalid-email': 'Please enter a valid email address.',
			'auth/user-not-found': 'No account found with that email.',
			'auth/wrong-password': 'Incorrect password. Try again or reset it.',
			'auth/invalid-credential': 'Incorrect email or password.',
			'auth/email-already-in-use': 'An account already exists with this email. Try logging in.',
			'auth/weak-password': 'Password must be at least 6 characters.',
			'auth/too-many-requests': 'Too many attempts. Please wait a moment and try again.',
			'auth/popup-closed-by-user': 'Google sign-in was cancelled.',
			'auth/network-request-failed': 'Network error. Check your connection.'
		};
		return map[ code ] || ( err && err.message ? err.message : 'Sign-in failed. Please try again.' );
	}

	/**
	 * Exchange the Firebase ID token for a WordPress session.
	 */
	function syncWithWordPress( user ) {
		return user.getIdToken( true ).then( function ( idToken ) {
			return fetch( BICE_AUTH.restUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: {
					'Content-Type': 'application/json',
					'X-WP-Nonce': BICE_AUTH.nonce
				},
				body: JSON.stringify( { id_token: idToken } )
			} );
		} ).then( function ( response ) {
			return response.json().then( function ( data ) {
				if ( ! response.ok ) {
					throw new Error( data.message || BICE_AUTH.i18n.failed );
				}
				return data;
			} );
		} ).then( function ( data ) {
			window.location.href = ( data && data.redirect ) ? data.redirect : BICE_AUTH.dashboard;
		} );
	}

	// Email/password submit.
	if ( form ) {
		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			clearError();
			var email = emailInput ? emailInput.value.trim() : '';
			var pass  = passInput ? passInput.value : '';
			if ( ! email || ! pass ) {
				showError( 'Please enter your email and password.' );
				return;
			}
			setBusy( true );

			var promise = ( mode === 'register' )
				? auth.createUserWithEmailAndPassword( email, pass ).then( function ( cred ) {
					if ( nameInput && nameInput.value.trim() ) {
						return cred.user.updateProfile( { displayName: nameInput.value.trim() } ).then( function () {
							return cred.user;
						} );
					}
					return cred.user;
				} )
				: auth.signInWithEmailAndPassword( email, pass );

			promise.then( function ( user ) {
				return syncWithWordPress( user );
			} ).catch( function ( err ) {
				setBusy( false );
				showError( friendlyError( err ) );
			} );
		} );
	}

	// Google popup sign-in.
	if ( googleBtn ) {
		googleBtn.addEventListener( 'click', function () {
			clearError();
			var provider = new firebase.auth.GoogleAuthProvider();
			provider.setCustomParameters( { prompt: 'select_account' } );
			auth.signInWithPopup( provider ).then( function ( result ) {
				return syncWithWordPress( result.user );
			} ).catch( function ( err ) {
				showError( friendlyError( err ) );
			} );
		} );
	}

	// Password reset.
	if ( forgotBtn ) {
		forgotBtn.addEventListener( 'click', function () {
			clearError();
			var email = emailInput ? emailInput.value.trim() : '';
			if ( ! email ) {
				showError( 'Enter your email above first, then tap "Forgot password".' );
				return;
			}
			auth.sendPasswordResetEmail( email ).then( function () {
				showError( '' );
				if ( errorBox ) {
					errorBox.textContent = 'Password reset email sent. Check your inbox.';
					errorBox.classList.add( 'is-visible' );
					errorBox.style.background = 'rgba(16,185,129,.12)';
					errorBox.style.color = '#047857';
				}
			} ).catch( function ( err ) {
				errorBox.style.background = '';
				errorBox.style.color = '';
				showError( friendlyError( err ) );
			} );
		} );
	}
} )();
