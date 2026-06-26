<?php
/**
 * Template Name: How We Test
 *
 * Methodology documentation with vertical stepper and testing criteria.
 *
 * @package toolscodex
 */

get_header();
?>

<main id="main-content" class="tc-hwt">

    <!-- HERO SECTION -->
    <section class="tc-hwt__hero">
        <div class="tc-hwt__grid" aria-hidden="true"></div>
        <div class="tc-hwt__hero-content container">
            <div class="tc-hwt__icon-wrap">
                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" class="tc-hwt__hero-svg">
                    <circle cx="11" cy="11" r="8" stroke="url(#hwt-grad)" stroke-width="2"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65" stroke="url(#hwt-grad)" stroke-width="2" stroke-linecap="round"/>
                    <path d="M11 8v6M8 11h6" stroke="rgba(255,255,255,0.4)" stroke-width="1.5" stroke-linecap="round"/>
                    <defs>
                        <linearGradient id="hwt-grad" x1="3" y1="3" x2="21" y2="21" gradientUnits="userSpaceOnUse">
                            <stop stop-color="var(--primary)"/>
                            <stop offset="1" stop-color="var(--accent)"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <h1>Our <span class="tc-hwt__highlight">Methodology</span></h1>
            <p>We don't just read press releases. We spend hundreds of hours rigorously stress-testing every AI tool in our directory to provide you with raw, unbiased data.</p>
        </div>
    </section>

    <!-- HORIZONTAL CRITERIA CARDS -->
    <section class="tc-hwt__criteria">
        <div class="container tc-hwt__criteria-grid">
            <div class="tc-hwt__card">
                <div class="tc-hwt__card-icon" style="color: var(--primary); background: rgba(67, 56, 202, 0.1);">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                </div>
                <h3>Performance Benchmarks</h3>
                <p>We measure Generation Speed (TTFB), output consistency, and downtime across heavy loads.</p>
            </div>
            <div class="tc-hwt__card">
                <div class="tc-hwt__card-icon" style="color: var(--accent); background: rgba(190, 24, 93, 0.1);">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                </div>
                <h3>Output Ecosystem UX</h3>
                <p>We judge the UI intuitiveness, onboarding friction, and workflow integrations.</p>
            </div>
            <div class="tc-hwt__card">
                <div class="tc-hwt__card-icon" style="color: var(--text-primary); background: rgba(255, 255, 255, 0.1);">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <h3>Value to Cost</h3>
                <p>We compare token limits, hidden API costs, and feature gating against industry standard competitors.</p>
            </div>
        </div>
    </section>

    <!-- TIMELINE STEPPER -->
    <section class="tc-hwt__timeline">
        <div class="container">
            <div class="tc-hwt__section-titles">
                <h2>The Review Process</h2>
                <p>From discovery to publication, a transparent look at how a tool makes it onto our platform.</p>
            </div>

            <div class="tc-hwt__timeline-container">
                <div class="tc-hwt__timeline-line" aria-hidden="true"></div>

                <!-- STEP 1 -->
                <div class="tc-hwt__step">
                    <div class="tc-hwt__step-marker">
                        <div class="tc-hwt__step-dot tc-hwt__step-dot--1"></div>
                    </div>
                    <div class="tc-hwt__step-content">
                        <span class="tc-hwt__step-num">Step 01</span>
                        <h3>Discovery & Initialization</h3>
                        <p>We log the tool into our testing database, review the claimed features, and create identical test accounts bypassing special VIP access to experience precisely what a standard user experiences.</p>
                    </div>
                </div>

                <!-- STEP 2 -->
                <div class="tc-hwt__step">
                    <div class="tc-hwt__step-marker">
                        <div class="tc-hwt__step-dot tc-hwt__step-dot--2"></div>
                    </div>
                    <div class="tc-hwt__step-content">
                        <span class="tc-hwt__step-num">Step 02</span>
                        <h3>Stress Testing & Benchmarking</h3>
                        <p>Our engineers run the tool through a gauntlet of 50 standardized prompts. We measure hallucination rates (for LLMs), artifacting (for image/video diffusers), and clock the Time to First Byte (TTFB) on their servers.</p>
                    </div>
                </div>

                <!-- STEP 3 -->
                <div class="tc-hwt__step">
                    <div class="tc-hwt__step-marker">
                        <div class="tc-hwt__step-dot tc-hwt__step-dot--3"></div>
                    </div>
                    <div class="tc-hwt__step-content">
                        <span class="tc-hwt__step-num">Step 03</span>
                        <h3>Comparative Analysis</h3>
                        <p>We place the tool side-by-side with the current Top 3 tools in its category. If it's a writing tool, we compare its grammar logic against established platforms. If it fails to meet the baseline, it doesn't get recommended.</p>
                    </div>
                </div>

                <!-- STEP 4 -->
                <div class="tc-hwt__step">
                    <div class="tc-hwt__step-marker">
                        <div class="tc-hwt__step-dot tc-hwt__step-dot--4"></div>
                    </div>
                    <div class="tc-hwt__step-content">
                        <span class="tc-hwt__step-num">Step 04</span>
                        <h3>Editorial Consensus & Publication</h3>
                        <p>Our senior editors review the raw data and draft the written review. The final score is a weighted average of UI/UX, Performance, Feature Depth, and Pricing. We then publish and update the review quarterly.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
