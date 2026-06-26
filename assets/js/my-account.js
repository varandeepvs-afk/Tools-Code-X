/**
 * My Account JS — Profile, bookmarks, upvotes, reviews management.
 * Loaded only on /my-account/.
 *
 * @package toolscodex
 */

(function () {
    'use strict';

    function $(id) { return document.getElementById(id); }

    // ════════════════════════════════════════
    // AUTH GUARD
    // ════════════════════════════════════════
    document.addEventListener('tc:auth-changed', function (e) {
        var guard = $('tcAccountGuard');
        var content = $('tcAccountContent');
        if (!guard || !content) return;

        if (!e.detail.isLoggedIn) {
            // Not logged in — redirect to login
            window.location.href = '/login/?redirect=' + encodeURIComponent('/my-account/');
            return;
        }

        // Logged in — show content
        guard.style.display = 'none';
        content.style.display = 'block';

        var user = e.detail.user;
        populateHeader(user);
        loadProfile(user);
        initTabs();
        loadBookmarks(user);
        loadUpvotes(user);
        loadReviews(user);
    });

    // ════════════════════════════════════════
    // HEADER
    // ════════════════════════════════════════
    function populateHeader(user) {
        var nameEl = $('tcAccountName');
        var emailEl = $('tcAccountEmail');
        var avatarEl = $('tcAccountAvatar');

        if (nameEl) nameEl.textContent = user.displayName || 'User';
        if (emailEl) emailEl.textContent = user.email || '';

        if (avatarEl && user.photoURL) {
            avatarEl.innerHTML = '<img src="' + user.photoURL + '" alt="Avatar">';
        } else if (avatarEl) {
            var initial = (user.displayName || user.email || 'U').charAt(0).toUpperCase();
            avatarEl.innerHTML = '<span class="tc-account-avatar__initial">' + initial + '</span>';
        }
    }

    // ════════════════════════════════════════
    // TAB SWITCHING
    // ════════════════════════════════════════
    function initTabs() {
        var tabs = document.querySelectorAll('.tc-account-tab');
        var panels = document.querySelectorAll('.tc-account-panel');

        // Check URL hash
        var hash = window.location.hash.replace('#', '');
        if (hash) {
            activateTab(hash, tabs, panels);
        }

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var target = this.getAttribute('data-tab');
                activateTab(target, tabs, panels);
                window.location.hash = target;
            });
        });
    }

    function activateTab(target, tabs, panels) {
        tabs.forEach(function (t) { t.classList.remove('is-active'); });
        panels.forEach(function (p) { p.classList.remove('is-active'); });

        var activeTab = document.querySelector('[data-tab="' + target + '"]');
        var activePanel = document.querySelector('[data-panel="' + target + '"]');
        if (activeTab) activeTab.classList.add('is-active');
        if (activePanel) activePanel.classList.add('is-active');
    }

    // ════════════════════════════════════════
    // PROFILE
    // ════════════════════════════════════════
    function loadProfile(user) {
        var db = window.tcFirebase.db;

        // Set basic fields
        if ($('tcProfileName')) $('tcProfileName').value = user.displayName || '';
        if ($('tcProfileEmail')) $('tcProfileEmail').value = user.email || '';

        // Load Firestore profile
        db.collection('users').doc(user.uid).get().then(function (doc) {
            if (doc.exists) {
                var data = doc.data();
                if ($('tcProfilePhone')) $('tcProfilePhone').value = data.phone || '';
                if ($('tcProfileOccupation')) $('tcProfileOccupation').value = data.occupation || '';
                if ($('tcProfileBio')) $('tcProfileBio').value = data.bio || '';
            }
        });

        // Save profile
        var form = $('tcProfileForm');
        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var saveBtn = $('tcProfileSave');
                if (saveBtn) { saveBtn.disabled = true; saveBtn.textContent = 'Saving...'; }

                var updates = {
                    displayName: $('tcProfileName') ? $('tcProfileName').value.trim() : '',
                    phone: $('tcProfilePhone') ? $('tcProfilePhone').value.trim() : '',
                    occupation: $('tcProfileOccupation') ? $('tcProfileOccupation').value : '',
                    bio: $('tcProfileBio') ? $('tcProfileBio').value.trim() : '',
                    updatedAt: firebase.firestore.FieldValue.serverTimestamp()
                };

                // Update Firebase Auth display name
                user.updateProfile({ displayName: updates.displayName }).then(function () {
                    return db.collection('users').doc(user.uid).update(updates);
                }).then(function () {
                    if (saveBtn) { saveBtn.disabled = false; saveBtn.textContent = 'Save Changes'; }
                    if (window.tcShowToast) window.tcShowToast('Profile updated!', 'success');
                    // Update header name
                    var nameEl = $('tcAccountName');
                    if (nameEl) nameEl.textContent = updates.displayName;
                }).catch(function () {
                    if (saveBtn) { saveBtn.disabled = false; saveBtn.textContent = 'Save Changes'; }
                    if (window.tcShowToast) window.tcShowToast('Error saving profile', 'error');
                });
            });
        }

        // Sign out
        var signOutBtn = $('tcAccountSignOut');
        if (signOutBtn) {
            signOutBtn.addEventListener('click', function () {
                window.tcFirebase.auth.signOut().then(function () {
                    window.location.href = '/';
                });
            });
        }
    }

    // ════════════════════════════════════════
    // BOOKMARKS
    // ════════════════════════════════════════
    function loadBookmarks(user) {
        var db = window.tcFirebase.db;
        var container = $('tcBookmarksList');
        if (!container) return;

        db.collection('bookmarks')
            .where('userId', '==', user.uid)
            .orderBy('createdAt', 'desc')
            .get()
            .then(function (snapshot) {
                if (snapshot.empty) return; // Keep empty state

                // Group by collection
                var collections = {};
                snapshot.forEach(function (doc) {
                    var data = doc.data();
                    data._id = doc.id;
                    var name = data.collectionName || 'My Bookmarks';
                    if (!collections[name]) collections[name] = [];
                    collections[name].push(data);
                });

                var html = '';
                Object.keys(collections).forEach(function (name) {
                    var tools = collections[name];
                    html += '<div class="tc-collection">';
                    html += '<div class="tc-collection__header" onclick="this.parentElement.classList.toggle(\'is-open\')">';
                    html += '<span class="tc-collection__name"><i class="fas fa-folder"></i> ' + name + ' <span class="tc-collection__count">' + tools.length + ' tools</span></span>';
                    html += '<i class="fas fa-chevron-down tc-collection__chevron"></i>';
                    html += '</div>';
                    html += '<div class="tc-collection__body"><div class="tc-bookmark-grid">';

                    tools.forEach(function (tool) {
                        html += '<div class="tc-bookmark-card" data-bookmark-id="' + tool._id + '">';
                        html += '<span class="tc-bookmark-card__name">' + (tool.toolName || 'Tool #' + tool.toolId) + '</span>';
                        html += '<button class="tc-bookmark-card__remove" data-id="' + tool._id + '" title="Remove"><i class="fas fa-times"></i></button>';
                        html += '</div>';
                    });

                    html += '</div></div></div>';
                });

                container.innerHTML = html;

                // Remove bookmark handlers
                container.querySelectorAll('.tc-bookmark-card__remove').forEach(function (btn) {
                    btn.addEventListener('click', function (e) {
                        e.stopPropagation();
                        var id = this.getAttribute('data-id');
                        var card = this.closest('.tc-bookmark-card');
                        db.collection('bookmarks').doc(id).delete().then(function () {
                            card.remove();
                            if (window.tcShowToast) window.tcShowToast('Bookmark removed', 'info');
                        });
                    });
                });
            })
            .catch(function (err) {
                console.warn('Bookmarks load error:', err);
            });

        // Create collection
        var createBtn = $('tcCreateCollection');
        var nameInput = $('tcNewCollectionName');
        if (createBtn && nameInput) {
            createBtn.addEventListener('click', function () {
                var name = nameInput.value.trim();
                if (!name) { if (window.tcShowToast) window.tcShowToast('Enter a collection name', 'error'); return; }

                // Add an empty bookmark entry as collection marker (or just toast success)
                nameInput.value = '';
                if (window.tcShowToast) window.tcShowToast('Collection "' + name + '" created! Bookmark tools into it.', 'success');
            });
        }
    }

    // ════════════════════════════════════════
    // UPVOTES
    // ════════════════════════════════════════
    function loadUpvotes(user) {
        var db = window.tcFirebase.db;
        var container = $('tcUpvotesList');
        if (!container) return;

        db.collection('upvotes')
            .where('userId', '==', user.uid)
            .orderBy('createdAt', 'desc')
            .get()
            .then(function (snapshot) {
                if (snapshot.empty) return;

                var html = '<div class="tc-upvote-list">';
                snapshot.forEach(function (doc) {
                    var data = doc.data();
                    var date = data.createdAt ? data.createdAt.toDate().toLocaleDateString() : '';
                    html += '<div class="tc-upvote-card" data-upvote-id="' + doc.id + '">';
                    html += '<div class="tc-upvote-card__info">';
                    html += '<span class="tc-upvote-card__name">' + (data.toolName || 'Tool #' + data.toolId) + '</span>';
                    html += '<span class="tc-upvote-card__date">' + date + '</span>';
                    html += '</div>';
                    html += '<button class="tc-upvote-card__remove" data-id="' + doc.id + '">Remove</button>';
                    html += '</div>';
                });
                html += '</div>';
                container.innerHTML = html;

                container.querySelectorAll('.tc-upvote-card__remove').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var id = this.getAttribute('data-id');
                        var card = this.closest('.tc-upvote-card');
                        db.collection('upvotes').doc(id).delete().then(function () {
                            card.remove();
                            if (window.tcShowToast) window.tcShowToast('Upvote removed', 'info');
                        });
                    });
                });
            });
    }

    // ════════════════════════════════════════
    // REVIEWS
    // ════════════════════════════════════════
    function loadReviews(user) {
        var db = window.tcFirebase.db;
        var container = $('tcReviewsList');
        if (!container) return;

        db.collection('reviews')
            .where('userId', '==', user.uid)
            .orderBy('createdAt', 'desc')
            .get()
            .then(function (snapshot) {
                if (snapshot.empty) return;

                var html = '';
                snapshot.forEach(function (doc) {
                    var data = doc.data();
                    var stars = '';
                    for (var i = 0; i < 5; i++) {
                        stars += '<i class="fas fa-star" style="color:' + (i < data.rating ? '#F59E0B' : '#D1D5DB') + '"></i>';
                    }
                    var statusClass = data.status === 'approved' ? 'approved' : 'pending';
                    var statusLabel = data.status === 'approved' ? 'Approved' : 'Pending';

                    html += '<div class="tc-review-card">';
                    html += '<div class="tc-review-card__header">';
                    html += '<span class="tc-review-card__tool">' + (data.toolName || 'Tool') + '</span>';
                    html += '<span class="tc-review-card__status tc-review-card__status--' + statusClass + '">' + statusLabel + '</span>';
                    html += '</div>';
                    html += '<div class="tc-review-card__stars">' + stars + '</div>';

                    if (data.pros) html += '<div class="tc-review-card__text"><strong>Pros:</strong> ' + data.pros + '</div>';
                    if (data.cons) html += '<div class="tc-review-card__text"><strong>Cons:</strong> ' + data.cons + '</div>';
                    if (data.comment) html += '<div class="tc-review-card__text" style="margin-top:6px;">' + data.comment + '</div>';

                    html += '</div>';
                });

                container.innerHTML = html;
            });
    }

})();
