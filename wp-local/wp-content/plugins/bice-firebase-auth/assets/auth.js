/**
 * BICE Firebase Auth — front-end behaviors for the auth page.
 * Email/password flows go through the plugin's REST endpoints.
 * Google sign-in uses the Firebase JS SDK + /token endpoint.
 */
(function () {
        'use strict';

        var cfg = window.BICE_AUTH || {};
        if (!cfg.restUrl) { return; }

        var msg = document.getElementById('bice-auth-msg');
        var tabLogin = document.getElementById('bice-tab-login');
        var tabRegister = document.getElementById('bice-tab-register');
        var formLogin = document.getElementById('bice-login-form');
        var formRegister = document.getElementById('bice-register-form');
        var formReset = document.getElementById('bice-reset-form');
        var switchLink = document.getElementById('bice-switch-link');
        var switchHint = document.getElementById('bice-switch-hint');
        var forgot = document.getElementById('bice-forgot');

        function showMsg(text, type) {
                if (!msg) { return; }
                msg.textContent = text;
                msg.className = 'bice-auth__msg ' + (type === 'error' ? 'is-error' : 'is-ok');
        }
        function clearMsg() {
                if (msg) { msg.className = 'bice-auth__msg'; msg.textContent = ''; }
        }
        function setBusy(btn, busy, label) {
                if (!btn) { return; }
                if (busy) {
                        btn.dataset.label = btn.textContent;
                        btn.textContent = cfg.i18n && cfg.i18n.working ? cfg.i18n.working : 'Please wait…';
                        btn.disabled = true;
                } else {
                        btn.textContent = label || btn.dataset.label || btn.textContent;
                        btn.disabled = false;
                }
        }

        /* ---------- Tabs ---------- */
        function showTab(which) {
                var isLogin = which === 'login';
                var isRegister = which === 'register';
                var isReset = which === 'reset';

                tabLogin && tabLogin.classList.toggle('is-active', isLogin);
                tabRegister && tabRegister.classList.toggle('is-active', isRegister);
                formLogin && (formLogin.style.display = isLogin ? '' : 'none');
                formRegister && (formRegister.style.display = isRegister ? '' : 'none');
                formReset && (formReset.style.display = isReset ? '' : 'none');

                if (switchHint && switchLink) {
                        if (isLogin) {
                                switchHint.textContent = 'New to BICE?';
                                switchLink.textContent = 'Create account';
                                switchLink.dataset.target = 'register';
                        } else {
                                switchHint.textContent = 'Already have an account?';
                                switchLink.textContent = 'Sign in';
                                switchLink.dataset.target = 'login';
                        }
                }
                clearMsg();
        }
        tabLogin && tabLogin.addEventListener('click', function () { showTab('login'); });
        tabRegister && tabRegister.addEventListener('click', function () { showTab('register'); });
        forgot && forgot.addEventListener('click', function (e) { e.preventDefault(); showTab('reset'); });
        switchLink && switchLink.addEventListener('click', function (e) {
                e.preventDefault();
                showTab(switchLink.dataset.target === 'register' ? 'register' : 'login');
        });
        showTab('login');

        /* ---------- REST helpers ---------- */
        function post(path, body) {
                return fetch(cfg.restUrl + path, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                                'Content-Type': 'application/json',
                                'X-WP-Nonce': cfg.nonce || ''
                        },
                        body: JSON.stringify(body || {})
                }).then(function (res) {
                        return res.json().then(function (data) {
                                if (!res.ok) {
                                        throw new Error((data && data.message) || (cfg.i18n && cfg.i18n.networkError) || 'Request failed');
                                }
                                return data;
                        });
                });
        }

        /* ---------- Login ---------- */
        formLogin && formLogin.addEventListener('submit', function (e) {
                e.preventDefault();
                clearMsg();
                var email = document.getElementById('bice-login-email').value.trim();
                var password = document.getElementById('bice-login-password').value;
                if (!email || !password) { showMsg(cfg.i18n.invalid, 'error'); return; }
                setBusy(document.getElementById('bice-login-submit'), true);
                post('login', { email: email, password: password })
                        .then(function (data) { window.location.href = (data && data.redirect) || cfg.redirect || '/dashboard'; })
                        .catch(function (err) { showMsg(err.message, 'error'); setBusy(document.getElementById('bice-login-submit'), false); });
        });

        /* ---------- Register ---------- */
        formRegister && formRegister.addEventListener('submit', function (e) {
                e.preventDefault();
                clearMsg();
                var name = document.getElementById('bice-reg-name').value.trim();
                var email = document.getElementById('bice-reg-email').value.trim();
                var password = document.getElementById('bice-reg-password').value;
                if (!email || password.length < 8) { showMsg('Please use a valid email and a password of at least 8 characters.', 'error'); return; }
                setBusy(document.getElementById('bice-register-submit'), true);
                post('register', { name: name, email: email, password: password })
                        .then(function (data) {
                                if (data && data.verification_required) {
                                        // Account created; verification link is on its way.
                                        // No session yet — the student verifies, then signs in.
                                        setBusy(document.getElementById('bice-register-submit'), false);
                                        formRegister.reset();
                                        var loginEmail = document.getElementById('bice-login-email');
                                        if (loginEmail && email) { loginEmail.value = email; }
                                        showTab('login');
                                        showMsg(data.message || 'Verification email sent — open the link (check spam), then sign in.', 'ok');
                                        return;
                                }
                                window.location.href = (data && data.redirect) || cfg.redirect || '/dashboard';
                        })
                        .catch(function (err) { showMsg(err.message, 'error'); setBusy(document.getElementById('bice-register-submit'), false); });
        });

        /* ---------- Reset ---------- */
        formReset && formReset.addEventListener('submit', function (e) {
                e.preventDefault();
                clearMsg();
                var email = document.getElementById('bice-reset-email').value.trim();
                if (!email) { showMsg(cfg.i18n.invalid, 'error'); return; }
                setBusy(formReset.querySelector('button[type="submit"]'), true);
                post('reset', { email: email })
                        .then(function (data) {
                                showMsg((data && data.message) || cfg.i18n.resetOk, 'ok');
                                setBusy(formReset.querySelector('button[type="submit"]'), false);
                        })
                        .catch(function (err) { showMsg(err.message, 'error'); setBusy(formReset.querySelector('button[type="submit"]'), false); });
        });

        /* ---------- Google sign-in via Firebase JS SDK ---------- */
        var googleBtn = document.getElementById('bice-google-btn');
        if (googleBtn && cfg.googleEnabled && cfg.apiKey && cfg.authDomain) {
                // Load the modular SDK from gstatic as a module script and wire it up.
                var s = document.createElement('script');
                s.type = 'module';
                s.textContent = [
                        "import { initializeApp } from 'https://www.gstatic.com/firebasejs/11.10.0/firebase-app.js';",
                        "import { getAuth, GoogleAuthProvider, signInWithPopup } from 'https://www.gstatic.com/firebasejs/11.10.0/firebase-auth.js';",
                        'const app = initializeApp({ apiKey: ' + JSON.stringify(cfg.apiKey) + ', authDomain: ' + JSON.stringify(cfg.authDomain) + ', projectId: ' + JSON.stringify(cfg.projectId) + ' });',
                        'const auth = getAuth(app);',
                        'document.getElementById("bice-google-btn").addEventListener("click", async () => {',
                        '  try {',
                        '    const provider = new GoogleAuthProvider();',
                        '    const cred = await signInWithPopup(auth, provider);',
                        '    const idToken = await cred.user.getIdToken(true);',
                        '    const res = await fetch(' + JSON.stringify(cfg.restUrl) + ' + "token", {',
                        '      method: "POST", credentials: "same-origin",',
                        '      headers: { "Content-Type": "application/json", "X-WP-Nonce": ' + JSON.stringify(cfg.nonce) + ' },',
                        '      body: JSON.stringify({ id_token: idToken })',
                        '    });',
                        '    const data = await res.json();',
                        '    if (!res.ok) { throw new Error(data.message || "Google sign-in failed"); }',
                        '    window.location.href = (data && data.redirect) || ' + JSON.stringify(cfg.redirect || "/dashboard") + ';',
                        '  } catch (err) {',
                        '    var m = document.getElementById("bice-auth-msg");',
                        '    if (m) { m.textContent = err.message || "Google sign-in failed"; m.className = "bice-auth__msg is-error"; }',
                        '  }',
                        '});'
                ].join('\n');
                document.head.appendChild(s);
        }
})();
