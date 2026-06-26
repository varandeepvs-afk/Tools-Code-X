/**
 * Auth Forms JS — Handles signup and login form logic.
 * Loaded only on /signup/ and /login/ pages.
 *
 * @package toolscodex
 */

(function () {
    'use strict';

    // Wait for Firebase to be ready
    function waitForFirebase(cb) {
        if (window.tcFirebase && window.tcFirebase.auth) { cb(); return; }
        var attempts = 0;
        var interval = setInterval(function () {
            attempts++;
            if (window.tcFirebase && window.tcFirebase.auth) {
                clearInterval(interval);
                cb();
            }
            if (attempts > 50) clearInterval(interval);
        }, 100);
    }

    // Helpers
    function $(id) { return document.getElementById(id); }

    function showError(msg) {
        var banner = $('tcAuthError');
        var msgEl = $('tcAuthErrorMsg');
        if (banner && msgEl) {
            msgEl.textContent = msg;
            banner.classList.add('is-visible');
        }
    }

    function hideError() {
        var banner = $('tcAuthError');
        if (banner) banner.classList.remove('is-visible');
    }

    function showSuccess(msg) {
        var banner = $('tcAuthSuccess');
        var msgEl = $('tcAuthSuccessMsg');
        if (banner && msgEl) {
            msgEl.textContent = msg;
            banner.classList.add('is-visible');
        }
    }

    function setLoading(btn, loading) {
        if (!btn) return;
        if (loading) {
            btn.classList.add('is-loading');
            btn.disabled = true;
        } else {
            btn.classList.remove('is-loading');
            btn.disabled = false;
        }
    }

    function setFieldError(fieldEl, errEl, msg) {
        if (fieldEl) fieldEl.closest('.tc-auth-field').classList.add('is-error');
        if (errEl) errEl.textContent = msg;
    }

    function clearFieldError(fieldEl, errEl) {
        if (fieldEl) fieldEl.closest('.tc-auth-field').classList.remove('is-error');
        if (errEl) errEl.textContent = '';
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function getRedirectUrl() {
        var params = new URLSearchParams(window.location.search);
        return params.get('redirect') || null;
    }

    // Password toggle
    document.querySelectorAll('.tc-auth-pass-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = this.previousElementSibling || this.parentElement.querySelector('input');
            if (!input) return;
            var isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            this.querySelector('i').className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    });

    // If user is already logged in, redirect
    document.addEventListener('tc:auth-changed', function (e) {
        if (e.detail.isLoggedIn) {
            var redirect = getRedirectUrl();
            // Small delay for profile sync
            setTimeout(function () {
                window.location.href = redirect || (window.tcHomeUrl || '/') + 'my-account/';
            }, 500);
        }
    });

    waitForFirebase(function () {
        var auth = window.tcFirebase.auth;
        var db = window.tcFirebase.db;
        var googleProvider = window.tcFirebase.googleProvider;

        // ════════════════════════════════════════
        // SIGNUP FORM
        // ════════════════════════════════════════
        var signupForm = $('tcSignupForm');
        if (signupForm) {
            signupForm.addEventListener('submit', function (e) {
                e.preventDefault();
                hideError();

                var name = $('tcSignupName').value.trim();
                var email = $('tcSignupEmail').value.trim();
                var pass = $('tcSignupPass').value;
                var passConfirm = $('tcSignupPassConfirm').value;
                var phone = $('tcSignupPhone') ? $('tcSignupPhone').value.trim() : '';
                var occupation = $('tcSignupOccupation') ? $('tcSignupOccupation').value : '';

                // Clear previous errors
                clearFieldError($('tcSignupName'), $('tcSignupNameErr'));
                clearFieldError($('tcSignupEmail'), $('tcSignupEmailErr'));
                clearFieldError($('tcSignupPass'), $('tcSignupPassErr'));
                clearFieldError($('tcSignupPassConfirm'), $('tcSignupPassConfirmErr'));

                // Validate
                var hasError = false;
                if (!name) {
                    setFieldError($('tcSignupName'), $('tcSignupNameErr'), 'Name is required');
                    hasError = true;
                }
                if (!email || !isValidEmail(email)) {
                    setFieldError($('tcSignupEmail'), $('tcSignupEmailErr'), 'Enter a valid email');
                    hasError = true;
                }
                if (!pass || pass.length < 8) {
                    setFieldError($('tcSignupPass'), $('tcSignupPassErr'), 'Minimum 8 characters');
                    hasError = true;
                }
                if (pass !== passConfirm) {
                    setFieldError($('tcSignupPassConfirm'), $('tcSignupPassConfirmErr'), 'Passwords don\'t match');
                    hasError = true;
                }
                if (hasError) return;

                setLoading($('tcSignupBtn'), true);

                auth.createUserWithEmailAndPassword(email, pass)
                    .then(function (result) {
                        // Update display name
                        return result.user.updateProfile({ displayName: name }).then(function () {
                            // Save extra profile data to Firestore
                            return db.collection('users').doc(result.user.uid).set({
                                displayName: name,
                                email: email,
                                phone: phone,
                                occupation: occupation,
                                bio: '',
                                photoURL: '',
                                createdAt: firebase.firestore.FieldValue.serverTimestamp(),
                                updatedAt: firebase.firestore.FieldValue.serverTimestamp()
                            });
                        });
                    })
                    .then(function () {
                        showSuccess('Account created! Redirecting...');
                        // Redirect handled by auth state listener
                    })
                    .catch(function (error) {
                        setLoading($('tcSignupBtn'), false);
                        var msg = 'Something went wrong. Please try again.';
                        if (error.code === 'auth/email-already-in-use') {
                            msg = 'This email is already registered. Try signing in instead.';
                        } else if (error.code === 'auth/weak-password') {
                            msg = 'Password is too weak. Use at least 8 characters.';
                        } else if (error.code === 'auth/invalid-email') {
                            msg = 'Invalid email address format.';
                        }
                        showError(msg);
                    });
            });

            // Google signup
            var googleSignupBtn = $('tcGoogleSignup');
            if (googleSignupBtn) {
                googleSignupBtn.addEventListener('click', function () {
                    hideError();
                    auth.signInWithPopup(googleProvider)
                        .then(function () {
                            showSuccess('Signed in with Google! Redirecting...');
                        })
                        .catch(function (error) {
                            if (error.code !== 'auth/popup-closed-by-user') {
                                showError('Google sign-in failed. Please try again.');
                            }
                        });
                });
            }
        }

        // ════════════════════════════════════════
        // LOGIN FORM
        // ════════════════════════════════════════
        var loginForm = $('tcLoginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', function (e) {
                e.preventDefault();
                hideError();

                var email = $('tcLoginEmail').value.trim();
                var pass = $('tcLoginPass').value;

                clearFieldError($('tcLoginEmail'), $('tcLoginEmailErr'));
                clearFieldError($('tcLoginPass'), $('tcLoginPassErr'));

                var hasError = false;
                if (!email || !isValidEmail(email)) {
                    setFieldError($('tcLoginEmail'), $('tcLoginEmailErr'), 'Enter a valid email');
                    hasError = true;
                }
                if (!pass) {
                    setFieldError($('tcLoginPass'), $('tcLoginPassErr'), 'Password is required');
                    hasError = true;
                }
                if (hasError) return;

                setLoading($('tcLoginBtn'), true);

                auth.signInWithEmailAndPassword(email, pass)
                    .then(function () {
                        showSuccess('Signed in! Redirecting...');
                        // Redirect handled by auth state listener
                    })
                    .catch(function (error) {
                        setLoading($('tcLoginBtn'), false);
                        var msg = 'Invalid email or password.';
                        if (error.code === 'auth/user-not-found') {
                            msg = 'No account found with this email. Try signing up.';
                        } else if (error.code === 'auth/wrong-password') {
                            msg = 'Incorrect password. Try again or reset it.';
                        } else if (error.code === 'auth/too-many-requests') {
                            msg = 'Too many failed attempts. Please try again later.';
                        } else if (error.code === 'auth/invalid-credential') {
                            msg = 'Invalid email or password. Please check and try again.';
                        }
                        showError(msg);
                    });
            });

            // Google login
            var googleLoginBtn = $('tcGoogleLogin');
            if (googleLoginBtn) {
                googleLoginBtn.addEventListener('click', function () {
                    hideError();
                    auth.signInWithPopup(googleProvider)
                        .then(function () {
                            showSuccess('Signed in with Google! Redirecting...');
                        })
                        .catch(function (error) {
                            if (error.code !== 'auth/popup-closed-by-user') {
                                showError('Google sign-in failed. Please try again.');
                            }
                        });
                });
            }

            // Forgot password
            var forgotBtn = $('tcForgotPassword');
            if (forgotBtn) {
                forgotBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    hideError();

                    var email = $('tcLoginEmail').value.trim();
                    if (!email || !isValidEmail(email)) {
                        showError('Enter your email above, then click "Forgot password?"');
                        return;
                    }

                    auth.sendPasswordResetEmail(email)
                        .then(function () {
                            showSuccess('Password reset email sent! Check your inbox.');
                        })
                        .catch(function (error) {
                            if (error.code === 'auth/user-not-found') {
                                showError('No account found with this email.');
                            } else {
                                showError('Could not send reset email. Try again.');
                            }
                        });
                });
            }
        }
    });

})();
