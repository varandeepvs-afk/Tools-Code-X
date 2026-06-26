<?php
/**
 * Template Name: Cookie Policy
 *
 * Futuristic telemetry dashboard rendering of a Cookie Policy.
 *
 * @package toolscodex
 */

get_header();
?>

<main id="main-content" class="tc-cook">
    
    <!-- HEADER -->
    <header class="tc-cook__hero">
        <div class="container tc-cook__hero-inner">
            <div class="tc-cook__radar">
                <div class="tc-cook__radar-circle"></div>
                <div class="tc-cook__radar-circle"></div>
                <div class="tc-cook__radar-sweep"></div>
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" class="tc-cook__radar-icon">
                    <circle cx="12" cy="12" r="10" stroke="#f59e0b" stroke-width="2"/>
                    <circle cx="9" cy="9" r="1.5" fill="#f59e0b"/>
                    <circle cx="15" cy="11" r="1.5" fill="#f59e0b"/>
                    <circle cx="11" cy="15" r="1.5" fill="#f59e0b"/>
                </svg>
            </div>
            
            <h1>Cookie <span class="tc-cook__highlight">Telemetry</span></h1>
            <p>We deploy localized browser cookies to maintain your session state, authenticate administration interfaces, and passively chart traffic analytics. Read below for exact module breakdowns.</p>
        </div>
    </header>

    <!-- ROBUST DASHBOARD LAYOUT -->
    <section class="tc-cook__dashboard container">
        
        <div class="tc-cook__dash-panel">
            <div class="tc-cook__dash-header">
                <h3>Active Modules</h3>
                <span class="tc-cook__status tc-cook__status--active">System Online</span>
            </div>

            <div class="tc-cook__modules">
                
                <!-- ESSENTIAL -->
                <div class="tc-cook__module tc-cook__module--essential">
                    <div class="tc-cook__module-top">
                        <div class="tc-cook__mod-title">
                            <span class="tc-cook__mod-icon">Core</span>
                            <h4>Essential Protocol</h4>
                        </div>
                        <div class="tc-cook__mod-toggle">Required</div>
                    </div>
                    <p>These binaries are non-negotiable. They manage CSRF token validation when you send messages, maintain your firewall whitelist, and ensure our load balancers route your request to the nearest server edge.</p>
                    <div class="tc-cook__code-snip">
                        <code>Set-Cookie: PHPSESSID=hash; Secure; HttpOnly; SameSite=Strict</code>
                    </div>
                </div>

                <!-- ANALYTICS -->
                <div class="tc-cook__module">
                    <div class="tc-cook__module-top">
                        <div class="tc-cook__mod-title">
                            <span class="tc-cook__mod-icon tc-cook__mod-icon--blue">Stat</span>
                            <h4>Performance Analytics</h4>
                        </div>
                        <div class="tc-cook__mod-toggle tc-cook__mod-toggle--optional">Opt-Out Available via Browser</div>
                    </div>
                    <p>Passive listeners that tally page views and measure how fast our JavaScript executes on your specific device. This is 100% anonymized. We don't know who you are; we just know a user in London loaded the page in 0.8 seconds.</p>
                </div>

                <!-- MARKETING -->
                <div class="tc-cook__module">
                    <div class="tc-cook__module-top">
                        <div class="tc-cook__mod-title">
                            <span class="tc-cook__mod-icon tc-cook__mod-icon--purple">Ads</span>
                            <h4>Sponsorship Tracking</h4>
                        </div>
                        <div class="tc-cook__mod-toggle tc-cook__mod-toggle--optional">Opt-Out Available via Browser</div>
                    </div>
                    <p>Tracks if you clicked a sponsor banner. We strictly mandate that our sponsors do not deploy invasive cross-site tracking pixels on our domain. We only record the initial outbound click telemetry to prove to sponsors that our audience is real.</p>
                </div>

            </div>
            
            <div class="tc-cook__dash-footer">
                <p>To purge these cookies, clear your browser cache or utilize native browser extension blockers. Our core content remains 100% accessible even with JavaScript disabled.</p>
            </div>
            
        </div>
    </section>

</main>

<?php get_footer(); ?>
