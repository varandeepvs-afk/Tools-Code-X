<?php
/**
 * Template Name: Advertise
 *
 * Professional B2B Sponsorship/Advertising page.
 *
 * @package toolscodex
 */

get_header();
?>

<main id="main-content" class="tc-adv">

    <!-- HERO SECTION -->
    <section class="tc-adv__hero">
        <div class="tc-adv__hero-bg" aria-hidden="true">
            <svg viewBox="0 0 1440 600" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 600V0H1440V600L0 600Z" fill="url(#adv-grad-1)"/>
                <path d="M1440 200C1100 200 800 400 0 400V600H1440V200Z" fill="url(#adv-grad-2)" opacity="0.3"/>
                <defs>
                    <linearGradient id="adv-grad-1" x1="0" y1="0" x2="1440" y2="600" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#0f172a"/>
                        <stop offset="1" stop-color="#1e1b4b"/>
                    </linearGradient>
                    <linearGradient id="adv-grad-2" x1="0" y1="600" x2="1440" y2="0" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#4f46e5"/>
                        <stop offset="1" stop-color="#ffffff"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
        <div class="tc-adv__floating-shapes" aria-hidden="true">
            <div class="tc-adv__shape tc-adv__shape--1"></div>
            <div class="tc-adv__shape tc-adv__shape--2"></div>
        </div>

        <div class="container tc-adv__hero-container">
            <span class="tc-adv__badge">Sponsorship Opportunities</span>
            <h1 class="tc-adv__title">Reach the World's Most <br><span class="tc-adv__title-gradient">Engaged AI Audience</span></h1>
            <p class="tc-adv__subtitle">Connect your brand directly with 50,000+ monthly professionals, developers, and creators actively searching for their next AI tool.</p>
            <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="tc-adv__cta-btn">Request Media Kit</a>
        </div>
    </section>

    <!-- METRICS SECTION -->
    <section class="tc-adv__metrics">
        <div class="container">
            <div class="tc-adv__metrics-grid">
                <div class="tc-adv__metric-card">
                    <div class="tc-adv__metric-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </div>
                    <h3>50K+</h3>
                    <p>Monthly Active Readers</p>
                </div>
                <div class="tc-adv__metric-card">
                    <div class="tc-adv__metric-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                    </div>
                    <h3>4.5%</h3>
                    <p>Average Click-Through Rate</p>
                </div>
                <div class="tc-adv__metric-card">
                    <div class="tc-adv__metric-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                    </div>
                    <h3>#1</h3>
                    <p>Ranking in AI Tool Discovery</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PACKAGES BENTO GRID -->
    <section class="tc-adv__packages">
        <div class="container">
            <div class="tc-adv__section-header">
                <h2>Partnership Placements</h2>
                <p>High-visibility real estate designed strictly for premium brands.</p>
            </div>

            <div class="tc-adv__bento">
                <!-- FEATURED LISTING -->
                <div class="tc-adv__bento-item tc-adv__bento-item--large">
                    <div class="tc-adv__bento-content">
                        <div class="tc-adv__bento-tag">Most Popular</div>
                        <h3>Featured Tool Listings</h3>
                        <p>Pin your tool to the top of its respective category (e.g., AI Writing, Image Generation). Includes a 'Featured' badge, premium border highlighting, and direct outgoing links bypassing standard directories.</p>
                        <ul class="tc-adv__features">
                            <li><span>✓</span> Category Top Placement</li>
                            <li><span>✓</span> Exclusivity (Max 3 per category)</li>
                            <li><span>✓</span> Dofollow Links Available</li>
                        </ul>
                    </div>
                    <div class="tc-adv__bento-visual">
                        <svg viewBox="0 0 200 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="20" y="20" width="160" height="40" rx="8" fill="url(#bento-grad-1)"/>
                            <rect x="20" y="75" width="160" height="20" rx="4" fill="#ffffff"/>
                            <rect x="20" y="110" width="160" height="20" rx="4" fill="#ffffff"/>
                            <defs>
                                <linearGradient id="bento-grad-1" x1="20" y1="20" x2="180" y2="60" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#4f46e5"/><stop offset="1" stop-color="#7c3aed"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                </div>

                <!-- NEWSLETTER -->
                <div class="tc-adv__bento-item">
                    <div class="tc-adv__bento-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                    </div>
                    <h3>Newsletter Takeover</h3>
                    <p>Primary sponsorship slot in our weekly intelligence dispatch sent to 25,000+ highly engaged subscribers.</p>
                </div>

                <!-- DISPLAY ADS -->
                <div class="tc-adv__bento-item">
                    <div class="tc-adv__bento-icon tc-adv__bento-icon--orange">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
                    </div>
                    <h3>Native Display Ads</h3>
                    <p>Clean, non-intrusive banner placements integrated directly into our deep-dive tutorial and review paths.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TRUST SECTION -->
    <section class="tc-adv__trust">
        <div class="container">
            <div class="tc-adv__trust-box">
                <h2>Strict Integrity Guidelines</h2>
                <p>We do not accept payment to alter review scores. All sponsored placements are strictly marked as 'Sponsored' to maintain absolute trust with our reading community. Your brand benefits from our uncompromised editorial integrity.</p>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>



