/**
 * Firebase Configuration & Initialization for ToolsCodex.
 *
 * Uses the compat SDK (loaded via CDN in functions.php).
 * Exports auth + db instances and manages global auth state.
 *
 * @package toolscodex
 */

(function () {
    'use strict';

    // Firebase project configuration
    var firebaseConfig = {
        apiKey: "AIzaSyD8zXJGKkXOAEvInmXt8EB_eLi9UW4E9eE",
        authDomain: "toolscodex.firebaseapp.com",
        projectId: "toolscodex",
        storageBucket: "toolscodex.firebasestorage.app",
        messagingSenderId: "657861637483",
        appId: "1:657861637483:web:7da906bb857129c823082e"
    };

    // Initialize Firebase (compat SDK)
    if (!firebase.apps.length) {
        firebase.initializeApp(firebaseConfig);
    }

    // Global references — Firestore may not be loaded on every page
    var auth = firebase.auth();
    var db = (typeof firebase.firestore === 'function') ? firebase.firestore() : null;
    var googleProvider = new firebase.auth.GoogleAuthProvider();
    googleProvider.addScope('email');
    googleProvider.addScope('profile');

    // Persist auth across browser sessions
    auth.setPersistence(firebase.auth.Auth.Persistence.LOCAL);

    // Global auth state — accessible everywhere
    window.tcFirebase = {
        auth: auth,
        db: db,
        googleProvider: googleProvider,
        user: null,
        isReady: false
    };

    // Listen for auth state changes and broadcast
    auth.onAuthStateChanged(function (user) {
        window.tcFirebase.user = user;
        window.tcFirebase.isReady = true;

        // Dispatch custom event so all components can react
        var event = new CustomEvent('tc:auth-changed', {
            detail: { user: user, isLoggedIn: !!user }
        });
        document.dispatchEvent(event);

        // Save/update user profile in Firestore on login (only if Firestore loaded)
        if (user && db) {
            var userRef = db.collection('users').doc(user.uid);
            userRef.get().then(function (doc) {
                if (!doc.exists) {
                    // First-time user — create profile
                    userRef.set({
                        displayName: user.displayName || '',
                        email: user.email || '',
                        photoURL: user.photoURL || '',
                        phone: '',
                        occupation: '',
                        bio: '',
                        createdAt: firebase.firestore.FieldValue.serverTimestamp(),
                        updatedAt: firebase.firestore.FieldValue.serverTimestamp()
                    });
                } else {
                    // Existing user — update last seen
                    userRef.update({
                        updatedAt: firebase.firestore.FieldValue.serverTimestamp()
                    });
                }
            }).catch(function (err) {
                console.warn('Firestore user sync error:', err);
            });
        }
    });

})();
