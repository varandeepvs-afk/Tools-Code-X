/**
 * User Interactions — Header auth UI, bookmarks, upvotes, reviews, toasts.
 * Loaded globally on every page.
 *
 * @package toolscodex
 */

(function () {
    'use strict';

    // ════════════════════════════════════════════════════
    // TOAST NOTIFICATIONS
    // ════════════════════════════════════════════════════
    function showToast(message, type) {
        type = type || 'info';
        var container = document.getElementById('tcToastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'tcToastContainer';
            container.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:10000;display:flex;flex-direction:column;gap:10px;pointer-events:none;';
            document.body.appendChild(container);
        }
        var toast = document.createElement('div');
        toast.className = 'tc-toast tc-toast--' + type;
        var iconMap = { success: 'fa-check-circle', error: 'fa-exclamation-circle', info: 'fa-info-circle' };
        toast.innerHTML = '<i class="fas ' + (iconMap[type] || iconMap.info) + '"></i><span>' + message + '</span>';
        container.appendChild(toast);

        // Animate in
        requestAnimationFrame(function () { toast.classList.add('tc-toast--visible'); });
        setTimeout(function () {
            toast.classList.remove('tc-toast--visible');
            setTimeout(function () { toast.remove(); }, 300);
        }, 3500);
    }
    window.tcShowToast = showToast;

    // ════════════════════════════════════════════════════
    // HEADER AUTH UI
    // ════════════════════════════════════════════════════
    function renderHeaderAuth(user) {
        var container = document.getElementById('tcUserActions');
        if (!container) return;

        if (!user) {
            // Logged out
            container.innerHTML =
                '<a href="/sign-in/" class="tc-auth-link">Log In</a>' +
                '<a href="/sign-up/" class="btn-header tc-signup-link">Sign Up</a>';
            container.className = 'tc-user-actions';
            return;
        }

        // Logged in
        var photo = user.photoURL || '';
        var initial = (user.displayName || user.email || 'U').charAt(0).toUpperCase();
        var avatarContent = photo
            ? '<img src="' + photo + '" alt="Avatar" class="tc-user-avatar__img">'
            : '<span class="tc-user-avatar__initial">' + initial + '</span>';

        container.innerHTML =
            '<div class="tc-user-menu">' +
                '<button class="tc-user-avatar" id="tcUserAvatarBtn" aria-label="Account menu" aria-expanded="false">' +
                    avatarContent +
                '</button>' +
                '<div class="tc-user-dropdown" id="tcUserDropdown">' +
                    '<div class="tc-user-dropdown__header">' +
                        '<strong>' + (user.displayName || 'User') + '</strong>' +
                        '<small>' + (user.email || '') + '</small>' +
                    '</div>' +
                    '<div class="tc-user-dropdown__divider"></div>' +
                    '<a href="/my-account/" class="tc-user-dropdown__item"><i class="fas fa-user"></i> My Account</a>' +
                    '<a href="/my-account/#bookmarks" class="tc-user-dropdown__item"><i class="fas fa-bookmark"></i> My Bookmarks</a>' +
                    '<a href="/my-account/#reviews" class="tc-user-dropdown__item"><i class="fas fa-star"></i> My Reviews</a>' +
                    '<div class="tc-user-dropdown__divider"></div>' +
                    '<button class="tc-user-dropdown__item tc-user-dropdown__signout" id="tcSignOutBtn"><i class="fas fa-sign-out-alt"></i> Sign Out</button>' +
                '</div>' +
            '</div>';
        container.className = 'tc-user-actions tc-user-actions--logged-in';

        // Dropdown toggle
        var avatarBtn = document.getElementById('tcUserAvatarBtn');
        var dropdown = document.getElementById('tcUserDropdown');
        if (avatarBtn && dropdown) {
            avatarBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                var isOpen = dropdown.classList.toggle('is-open');
                avatarBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
            document.addEventListener('click', function (e) {
                if (!dropdown.contains(e.target) && e.target !== avatarBtn) {
                    dropdown.classList.remove('is-open');
                    avatarBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        // Sign out
        var signOutBtn = document.getElementById('tcSignOutBtn');
        if (signOutBtn) {
            signOutBtn.addEventListener('click', function () {
                window.tcFirebase.auth.signOut().then(function () {
                    showToast('Signed out successfully', 'success');
                    setTimeout(function () { window.location.href = '/'; }, 800);
                });
            });
        }
    }

    // ════════════════════════════════════════════════════
    // FOOTER AUTH UI
    // ════════════════════════════════════════════════════
    function renderFooterAuth(user) {
        var container = document.getElementById('tcFooterAccount');
        if (!container) return;
        var ul = container.querySelector('ul');
        if (!ul) return;

        if (!user) {
            ul.innerHTML =
                '<li><a href="/sign-up/">Create Account</a></li>' +
                '<li><a href="/sign-in/">Sign In</a></li>';
        } else {
            ul.innerHTML =
                '<li><a href="/my-account/">My Account</a></li>' +
                '<li><a href="/my-account/#bookmarks">My Bookmarks</a></li>' +
                '<li><a href="/my-account/#upvotes">My Upvotes</a></li>' +
                '<li><a href="/my-account/#reviews">My Reviews</a></li>';
        }
    }

    // ════════════════════════════════════════════════════
    // FOCUS TRAPPING (A11Y)
    // ════════════════════════════════════════════════════
    var currentModalKeydown = null;

    function bindFocusTrap(modal) {
        if (currentModalKeydown) {
            document.removeEventListener('keydown', currentModalKeydown);
        }
        
        var focusableElements = 'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])';
        var focusableContent = modal.querySelectorAll(focusableElements);
        if(focusableContent.length === 0) return;
        var firstFocusableElement = focusableContent[0];
        var lastFocusableElement = focusableContent[focusableContent.length - 1];

        currentModalKeydown = function(e) {
            var isTabPressed = e.key === 'Tab' || e.keyCode === 9;
            if (!isTabPressed) return;

            if (e.shiftKey) { 
                if (document.activeElement === firstFocusableElement) {
                    lastFocusableElement.focus();
                    e.preventDefault();
                }
            } else { 
                if (document.activeElement === lastFocusableElement) {
                    firstFocusableElement.focus();
                    e.preventDefault();
                }
            }
        };

        document.addEventListener('keydown', currentModalKeydown);
        setTimeout(function() { firstFocusableElement.focus(); }, 100);
    }
    
    function unbindFocusTrap() {
        if (currentModalKeydown) {
            document.removeEventListener('keydown', currentModalKeydown);
            currentModalKeydown = null;
        }
    }

    // ════════════════════════════════════════════════════
    // LOGIN PROMPT MODAL
    // ════════════════════════════════════════════════════
    function showLoginPrompt(action) {
        action = action || 'continue';
        var existing = document.getElementById('tcLoginPrompt');
        if (existing) existing.remove();

        var modal = document.createElement('div');
        modal.id = 'tcLoginPrompt';
        modal.className = 'tc-modal-overlay';
        modal.innerHTML =
            '<div class="tc-modal-card">' +
                '<button class="tc-modal-close" aria-label="Close"><i class="fas fa-times"></i></button>' +
                '<div class="tc-modal-icon"><i class="fas fa-lock"></i></div>' +
                '<h3>Sign in to ' + action + '</h3>' +
                '<p>Create a free account to bookmark tools, upvote your favorites, and write reviews.</p>' +
                '<div class="tc-modal-actions">' +
                    '<a href="/sign-in/?redirect=' + encodeURIComponent(window.location.pathname) + '" class="tc-modal-btn tc-modal-btn--primary">Sign In</a>' +
                    '<a href="/sign-up/?redirect=' + encodeURIComponent(window.location.pathname) + '" class="tc-modal-btn tc-modal-btn--secondary">Create Account</a>' +
                '</div>' +
            '</div>';

        document.body.appendChild(modal);
        requestAnimationFrame(function () { modal.classList.add('is-open'); });
        bindFocusTrap(modal);

        modal.querySelector('.tc-modal-close').addEventListener('click', function () {
            modal.classList.remove('is-open');
            unbindFocusTrap();
            setTimeout(function () { modal.remove(); }, 300);
        });
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                modal.classList.remove('is-open');
                unbindFocusTrap();
                setTimeout(function () { modal.remove(); }, 300);
            }
        });
        
        // Allow escaping with Escape key
        modal.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                modal.classList.remove('is-open');
                unbindFocusTrap();
                setTimeout(function () { modal.remove(); }, 300);
            }
        });
    }

    // ════════════════════════════════════════════════════
    // BOOKMARKS
    // ════════════════════════════════════════════════════
    function handleBookmarkClick(e) {
        var btn = e.target.closest('.tool-bookmark');
        if (!btn) return;

        var user = window.tcFirebase.user;
        if (!user) { showLoginPrompt('bookmark tools'); return; }

        var card = btn.closest('[data-tool-id]') || btn.closest('.tool-card');
        if (!card) return;

        var toolId = parseInt(card.getAttribute('data-tool-id') || '0');
        var toolName = card.getAttribute('data-name') || card.querySelector('h3') && card.querySelector('h3').textContent.trim() || '';
        if (!toolId) return;

        var db = window.tcFirebase.db;
        if (!db) return; // Firestore not loaded on this page
        var icon = btn.querySelector('i');

        // Check if already bookmarked
        db.collection('bookmarks')
            .where('userId', '==', user.uid)
            .where('toolId', '==', toolId)
            .get()
            .then(function (snapshot) {
                if (!snapshot.empty) {
                    // Remove bookmark
                    var batch = db.batch();
                    snapshot.forEach(function (doc) { batch.delete(doc.ref); });
                    return batch.commit().then(function () {
                        if (icon) { icon.className = 'far fa-bookmark'; }
                        showToast('Bookmark removed', 'info');
                    });
                } else {
                    // Add bookmark
                    return db.collection('bookmarks').add({
                        userId: user.uid,
                        toolId: toolId,
                        toolName: toolName,
                        collectionName: 'My Bookmarks',
                        createdAt: firebase.firestore.FieldValue.serverTimestamp()
                    }).then(function () {
                        if (icon) { icon.className = 'fas fa-bookmark'; }
                        showToast('Bookmarked! View in My Account', 'success');
                    });
                }
            })
            .catch(function () {
                showToast('Error saving bookmark', 'error');
            });
    }

    // Load bookmark state for visible cards
    function loadBookmarkStates() {
        var user = window.tcFirebase.user;
        var db = window.tcFirebase.db;
        if (!user || !db) return;

        db.collection('bookmarks')
            .where('userId', '==', user.uid)
            .get()
            .then(function (snapshot) {
                var bookmarkedIds = {};
                snapshot.forEach(function (doc) {
                    bookmarkedIds[doc.data().toolId] = true;
                });

                document.querySelectorAll('[data-tool-id]').forEach(function (card) {
                    var toolId = parseInt(card.getAttribute('data-tool-id') || '0');
                    var btn = card.querySelector('.tool-bookmark i');
                    if (btn && bookmarkedIds[toolId]) {
                        btn.className = 'fas fa-bookmark';
                    }
                });
            });
    }

    // ════════════════════════════════════════════════════
    // UPVOTES
    // ════════════════════════════════════════════════════
    function handleUpvoteClick(e) {
        var btn = e.target.closest('.tc-upvote-btn');
        if (!btn) return;

        var user = window.tcFirebase.user;
        if (!user) { showLoginPrompt('upvote tools'); return; }

        var toolId = parseInt(btn.getAttribute('data-tool-id') || '0');
        var toolName = btn.getAttribute('data-tool-name') || '';
        if (!toolId) return;

        var db = window.tcFirebase.db;
        if (!db) return; // Firestore not loaded
        var countEl = btn.querySelector('.tc-upvote-count');
        var currentCount = parseInt(countEl ? countEl.textContent : '0');

        db.collection('upvotes')
            .where('userId', '==', user.uid)
            .where('toolId', '==', toolId)
            .get()
            .then(function (snapshot) {
                if (!snapshot.empty) {
                    // Remove upvote
                    var batch = db.batch();
                    snapshot.forEach(function (doc) { batch.delete(doc.ref); });
                    return batch.commit().then(function () {
                        btn.classList.remove('is-upvoted');
                        if (countEl) countEl.textContent = Math.max(0, currentCount - 1);
                        showToast('Upvote removed', 'info');
                    });
                } else {
                    // Add upvote
                    return db.collection('upvotes').add({
                        userId: user.uid,
                        toolId: toolId,
                        toolName: toolName,
                        createdAt: firebase.firestore.FieldValue.serverTimestamp()
                    }).then(function () {
                        btn.classList.add('is-upvoted');
                        if (countEl) countEl.textContent = currentCount + 1;
                        showToast('Upvoted!', 'success');
                    });
                }
            })
            .catch(function () {
                showToast('Error processing upvote', 'error');
            });
    }

    // Load upvote counts and states
    function loadUpvoteStates() {
        var db = window.tcFirebase.db;
        var user = window.tcFirebase.user;
        if (!db) return;

        // Get all tool IDs on page
        var toolIds = [];
        document.querySelectorAll('.tc-upvote-btn').forEach(function (btn) {
            var id = parseInt(btn.getAttribute('data-tool-id') || '0');
            if (id) toolIds.push(id);
        });
        if (!toolIds.length) return;

        // Get counts for all tools on page
        db.collection('upvotes')
            .where('toolId', 'in', toolIds.slice(0, 10)) // Firestore 'in' limit is 10
            .get()
            .then(function (snapshot) {
                var counts = {};
                var userVotes = {};
                snapshot.forEach(function (doc) {
                    var data = doc.data();
                    counts[data.toolId] = (counts[data.toolId] || 0) + 1;
                    if (user && data.userId === user.uid) {
                        userVotes[data.toolId] = true;
                    }
                });

                document.querySelectorAll('.tc-upvote-btn').forEach(function (btn) {
                    var id = parseInt(btn.getAttribute('data-tool-id') || '0');
                    var countEl = btn.querySelector('.tc-upvote-count');
                    // Add Firestore count to existing static count
                    if (countEl && counts[id]) {
                        var staticCount = parseInt(btn.getAttribute('data-static-count') || '0');
                        countEl.textContent = staticCount + (counts[id] || 0);
                    }
                    if (userVotes[id]) {
                        btn.classList.add('is-upvoted');
                    }
                });
            });

        // Handle remaining tool IDs beyond first 10
        if (toolIds.length > 10) {
            var remaining = toolIds.slice(10);
            for (var i = 0; i < remaining.length; i += 10) {
                (function(chunk) {
                    db.collection('upvotes')
                        .where('toolId', 'in', chunk)
                        .get()
                        .then(function (snapshot) {
                            var counts = {};
                            var userVotes = {};
                            snapshot.forEach(function (doc) {
                                var data = doc.data();
                                counts[data.toolId] = (counts[data.toolId] || 0) + 1;
                                if (user && data.userId === user.uid) {
                                    userVotes[data.toolId] = true;
                                }
                            });
                            document.querySelectorAll('.tc-upvote-btn').forEach(function (btn) {
                                var id = parseInt(btn.getAttribute('data-tool-id') || '0');
                                var countEl = btn.querySelector('.tc-upvote-count');
                                if (countEl && counts[id]) {
                                    var staticCount = parseInt(btn.getAttribute('data-static-count') || '0');
                                    countEl.textContent = staticCount + (counts[id] || 0);
                                }
                                if (userVotes[id]) btn.classList.add('is-upvoted');
                            });
                        });
                })(remaining.slice(i, i + 10));
            }
        }
    }

    // ════════════════════════════════════════════════════
    // REVIEW MODAL
    // ════════════════════════════════════════════════════
    function handleReviewClick(e) {
        var btn = e.target.closest('.btn-review');
        if (!btn) return;

        var user = window.tcFirebase.user;
        if (!user) { showLoginPrompt('write reviews'); return; }

        var toolId = parseInt(btn.getAttribute('data-tool-id') || '0');
        var toolName = btn.getAttribute('data-tool-name') || '';
        if (!toolId) return;

        showReviewModal(toolId, toolName, user);
    }

    function showReviewModal(toolId, toolName, user) {
        var existing = document.getElementById('tcReviewModal');
        if (existing) existing.remove();

        var modal = document.createElement('div');
        modal.id = 'tcReviewModal';
        modal.className = 'tc-modal-overlay';
        modal.innerHTML =
            '<div class="tc-modal-card tc-modal-card--review">' +
                '<button class="tc-modal-close" aria-label="Close"><i class="fas fa-times"></i></button>' +
                '<h3>Review ' + toolName + '</h3>' +
                '<p style="color:var(--text-light);font-size:0.88rem;margin-bottom:20px;">Share your experience to help others make better decisions.</p>' +
                '<div class="tc-review-stars" id="tcReviewStars">' +
                    '<label style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-secondary);display:block;margin-bottom:8px;">Rating</label>' +
                    '<div class="tc-stars-row">' +
                        '<i class="far fa-star" data-star="1"></i>' +
                        '<i class="far fa-star" data-star="2"></i>' +
                        '<i class="far fa-star" data-star="3"></i>' +
                        '<i class="far fa-star" data-star="4"></i>' +
                        '<i class="far fa-star" data-star="5"></i>' +
                    '</div>' +
                '</div>' +
                '<div style="margin-bottom:14px;">' +
                    '<label style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-secondary);display:block;margin-bottom:6px;">What\'s great about it?</label>' +
                    '<textarea id="tcReviewPros" rows="2" placeholder="Best features, ease of use..." style="width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:8px;font-size:0.9rem;resize:vertical;font-family:inherit;"></textarea>' +
                '</div>' +
                '<div style="margin-bottom:14px;">' +
                    '<label style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-secondary);display:block;margin-bottom:6px;">What could be better?</label>' +
                    '<textarea id="tcReviewCons" rows="2" placeholder="Limitations, pricing concerns..." style="width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:8px;font-size:0.9rem;resize:vertical;font-family:inherit;"></textarea>' +
                '</div>' +
                '<div style="margin-bottom:18px;">' +
                    '<label style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-secondary);display:block;margin-bottom:6px;">Additional Comments</label>' +
                    '<textarea id="tcReviewComment" rows="2" placeholder="Anything else to share..." style="width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:8px;font-size:0.9rem;resize:vertical;font-family:inherit;"></textarea>' +
                '</div>' +
                '<button class="tc-modal-btn tc-modal-btn--primary" id="tcSubmitReview" style="width:100%;">Submit Review</button>' +
            '</div>';

        document.body.appendChild(modal);
        requestAnimationFrame(function () { modal.classList.add('is-open'); });
        bindFocusTrap(modal);

        // Close handlers
        modal.querySelector('.tc-modal-close').addEventListener('click', function () {
            modal.classList.remove('is-open');
            unbindFocusTrap();
            setTimeout(function () { modal.remove(); }, 300);
        });
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                modal.classList.remove('is-open');
                unbindFocusTrap();
                setTimeout(function () { modal.remove(); }, 300);
            }
        });
        
        // Allow escaping with Escape key
        modal.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                modal.classList.remove('is-open');
                unbindFocusTrap();
                setTimeout(function () { modal.remove(); }, 300);
            }
        });

        // Star rating
        var selectedRating = 0;
        var starsRow = modal.querySelector('.tc-stars-row');
        if (starsRow) {
            starsRow.addEventListener('click', function (e) {
                var star = e.target.closest('[data-star]');
                if (!star) return;
                selectedRating = parseInt(star.getAttribute('data-star'));
                starsRow.querySelectorAll('i').forEach(function (s, idx) {
                    s.className = idx < selectedRating ? 'fas fa-star' : 'far fa-star';
                    s.style.color = idx < selectedRating ? '#F59E0B' : '';
                });
            });
            starsRow.addEventListener('mouseover', function (e) {
                var star = e.target.closest('[data-star]');
                if (!star) return;
                var hoverVal = parseInt(star.getAttribute('data-star'));
                starsRow.querySelectorAll('i').forEach(function (s, idx) {
                    s.style.color = idx < hoverVal ? '#F59E0B' : '';
                });
            });
            starsRow.addEventListener('mouseleave', function () {
                starsRow.querySelectorAll('i').forEach(function (s, idx) {
                    s.style.color = idx < selectedRating ? '#F59E0B' : '';
                });
            });
        }

        // Submit
        var submitBtn = document.getElementById('tcSubmitReview');
        if (submitBtn) {
            submitBtn.addEventListener('click', function () {
                if (!selectedRating) { showToast('Please select a star rating', 'error'); return; }

                submitBtn.disabled = true;
                submitBtn.textContent = 'Submitting...';

                if (!window.tcFirebase.db) {
                    showToast('Reviews are currently unavailable.', 'error');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Submit Review';
                    return;
                }

                window.tcFirebase.db.collection('reviews').add({
                    userId: user.uid,
                    userName: user.displayName || user.email || 'Anonymous',
                    toolId: toolId,
                    toolName: toolName,
                    rating: selectedRating,
                    pros: document.getElementById('tcReviewPros').value.trim(),
                    cons: document.getElementById('tcReviewCons').value.trim(),
                    comment: document.getElementById('tcReviewComment').value.trim(),
                    status: 'pending',
                    createdAt: firebase.firestore.FieldValue.serverTimestamp()
                }).then(function () {
                    modal.classList.remove('is-open');
                    setTimeout(function () { modal.remove(); }, 300);
                    showToast('Review submitted! It will appear after approval.', 'success');
                }).catch(function () {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Submit Review';
                    showToast('Error submitting review. Try again.', 'error');
                });
            });
        }
    }

    // ════════════════════════════════════════════════════
    // EVENT DELEGATION
    // ════════════════════════════════════════════════════
    document.addEventListener('click', function (e) {
        handleBookmarkClick(e);
        handleUpvoteClick(e);
        handleReviewClick(e);
    });

    // ════════════════════════════════════════════════════
    // AUTH STATE LISTENER
    // ════════════════════════════════════════════════════
    document.addEventListener('tc:auth-changed', function (e) {
        renderHeaderAuth(e.detail.user);
        renderFooterAuth(e.detail.user);
        if (e.detail.isLoggedIn) {
            loadBookmarkStates();
            loadUpvoteStates();
        }
    });

    // Initial render (logged out state) before Firebase loads
    renderHeaderAuth(null);
    renderFooterAuth(null);

})();
