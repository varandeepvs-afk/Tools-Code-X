<?php
/**
 * Template Name: My Account
 * Description: User dashboard with profile, bookmarks, upvotes, and reviews tabs.
 *
 * @package toolscodex
 */
get_header();
?>

<main id="main-content">
    <section class="tc-account-page">
        <div class="tc-account-container">

            <!-- Auth guard — shown before Firebase auth resolves -->
            <div id="tcAccountGuard" class="tc-account-guard">
                <div class="tc-spinner" style="width:40px;height:40px;border:3px solid var(--border);border-top-color:var(--primary);border-radius:50%;animation:tcSpin 0.7s linear infinite;margin:0 auto 16px;"></div>
                <p style="color:var(--text-light);">Loading your account...</p>
            </div>

            <!-- Account content — shown when logged in -->
            <div id="tcAccountContent" style="display:none;">

                <!-- Profile header -->
                <div class="tc-account-header">
                    <div class="tc-account-avatar" id="tcAccountAvatar">
                        <span class="tc-account-avatar__initial" id="tcAccountInitial">U</span>
                    </div>
                    <div class="tc-account-meta">
                        <h1 id="tcAccountName">User</h1>
                        <p id="tcAccountEmail">user@example.com</p>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="tc-account-tabs">
                    <button class="tc-account-tab is-active" data-tab="profile">
                        <i class="fas fa-user"></i> Profile
                    </button>
                    <button class="tc-account-tab" data-tab="bookmarks">
                        <i class="fas fa-bookmark"></i> Bookmarks
                    </button>
                    <button class="tc-account-tab" data-tab="upvotes">
                        <i class="fas fa-arrow-up"></i> Upvotes
                    </button>
                    <button class="tc-account-tab" data-tab="reviews">
                        <i class="fas fa-star"></i> Reviews
                    </button>
                </div>

                <!-- ─── Profile Panel ─── -->
                <div class="tc-account-panel is-active" id="tcPanelProfile" data-panel="profile">
                    <h2 style="font-size:1.15rem;font-weight:800;margin-bottom:20px;font-family:'Sora',system-ui,sans-serif;">Edit Profile</h2>
                    <form class="tc-profile-form" id="tcProfileForm">
                        <div class="tc-profile-field">
                            <label for="tcProfileName">Display Name</label>
                            <input type="text" id="tcProfileName" placeholder="Your name">
                        </div>
                        <div class="tc-profile-field">
                            <label for="tcProfileEmail">Email</label>
                            <input type="email" id="tcProfileEmail" readonly>
                        </div>
                        <div class="tc-profile-row">
                            <div class="tc-profile-field">
                                <label for="tcProfilePhone">Phone</label>
                                <input type="tel" id="tcProfilePhone" placeholder="+1 (555) 000-0000">
                            </div>
                            <div class="tc-profile-field">
                                <label for="tcProfileOccupation">Occupation</label>
                                <select id="tcProfileOccupation">
                                    <option value="">Select...</option>
                                    <option value="Developer">Developer</option>
                                    <option value="Designer">Designer</option>
                                    <option value="Marketer">Marketer</option>
                                    <option value="Writer">Writer / Content Creator</option>
                                    <option value="Student">Student</option>
                                    <option value="Entrepreneur">Entrepreneur</option>
                                    <option value="Researcher">Researcher</option>
                                    <option value="Product Manager">Product Manager</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="tc-profile-field">
                            <label for="tcProfileBio">Bio</label>
                            <textarea id="tcProfileBio" rows="3" placeholder="Tell us about yourself..."></textarea>
                        </div>
                        <button type="submit" class="tc-profile-save" id="tcProfileSave">Save Changes</button>
                    </form>
                    <button class="tc-signout-btn" id="tcAccountSignOut">
                        <i class="fas fa-sign-out-alt"></i> Sign Out
                    </button>
                </div>

                <!-- ─── Bookmarks Panel ─── -->
                <div class="tc-account-panel" id="tcPanelBookmarks" data-panel="bookmarks">
                    <h2 style="font-size:1.15rem;font-weight:800;margin-bottom:20px;font-family:'Sora',system-ui,sans-serif;">My Bookmarks</h2>
                    <div class="tc-new-collection">
                        <input type="text" id="tcNewCollectionName" placeholder="New collection name...">
                        <button id="tcCreateCollection">Create</button>
                    </div>
                    <div id="tcBookmarksList">
                        <div class="tc-empty-state">
                            <i class="fas fa-bookmark"></i>
                            <h4>No bookmarks yet</h4>
                            <p>Save AI tools you love by clicking the bookmark icon on any tool card.</p>
                        </div>
                    </div>
                </div>

                <!-- ─── Upvotes Panel ─── -->
                <div class="tc-account-panel" id="tcPanelUpvotes" data-panel="upvotes">
                    <h2 style="font-size:1.15rem;font-weight:800;margin-bottom:20px;font-family:'Sora',system-ui,sans-serif;">My Upvotes</h2>
                    <div id="tcUpvotesList">
                        <div class="tc-empty-state">
                            <i class="fas fa-arrow-up"></i>
                            <h4>No upvotes yet</h4>
                            <p>Upvote AI tools to help the community find the best ones.</p>
                        </div>
                    </div>
                </div>

                <!-- ─── Reviews Panel ─── -->
                <div class="tc-account-panel" id="tcPanelReviews" data-panel="reviews">
                    <h2 style="font-size:1.15rem;font-weight:800;margin-bottom:20px;font-family:'Sora',system-ui,sans-serif;">My Reviews</h2>
                    <div id="tcReviewsList">
                        <div class="tc-empty-state">
                            <i class="fas fa-star"></i>
                            <h4>No reviews yet</h4>
                            <p>Share your experience with AI tools by writing a review.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
