<?php
/**
 * Template Name: Privacy Policy
 *
 * Highly secure, premium vector layout for Privacy Policy.
 *
 * @package toolscodex
 */

get_header();
?>

<main id="main-content" class="tc-priv">

    <!-- HERO: MASSIVE PADLOCK -->
    <header class="tc-priv__hero">
        <div class="tc-priv__bg-mesh" aria-hidden="true"></div>
        <div class="container tc-priv__hero-inner">
            <div class="tc-priv__lock-vector">
                <svg viewBox="0 0 200 200" fill="none" class="tc-priv__lock-svg">
                    <!-- Glowing rings -->
                    <circle cx="100" cy="100" r="90" stroke="rgba(16,185,129,0.15)" stroke-width="4" stroke-dasharray="10 10">
                        <animateTransform attributeName="transform" type="rotate" from="0 100 100" to="360 100 100" dur="30s" repeatCount="indefinite"/>
                    </circle>
                    <circle cx="100" cy="100" r="70" stroke="rgba(16,185,129,0.3)" stroke-width="2"/>
                    
                    <!-- Padlock icon -->
                    <path d="M125 100H75C66.7157 100 60 106.716 60 115V140C60 148.284 66.7157 155 75 155H125C133.284 155 140 148.284 140 140V115C140 106.716 133.284 100 125 100Z" fill="url(#priv-grad-1)"/>
                    <path d="M75 100V80C75 66.1929 86.1929 55 100 55C113.807 55 125 66.1929 125 80V100" stroke="url(#priv-grad-1)" stroke-width="12" stroke-linecap="round"/>
                    <circle cx="100" cy="125" r="8" fill="#0f172a"/>
                    <path d="M100 133V143" stroke="#0f172a" stroke-width="4" stroke-linecap="round"/>
                    
                    <defs>
                        <linearGradient id="priv-grad-1" x1="60" y1="55" x2="140" y2="155" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#34d399"/>
                            <stop offset="1" stop-color="#059669"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <h1>Privacy <span class="tc-priv__highlight">Policy</span></h1>
            <p>Your data is yours. We believe in absolute transparency about how we collect, process, and encrypt your footprint on our platform.</p>
            <div class="tc-priv__meta">
                <span>Last Updated: March 2026</span>
                <span>Version 3.0.1</span>
            </div>
        </div>
    </header>

    <!-- READER MODE LAYOUT -->
    <section class="tc-priv__reader container">
        <div class="tc-priv__layout">
            
            <!-- STICKY SIDEBAR -->
            <aside class="tc-priv__sidebar">
                <nav class="tc-priv__nav">
                    <h3 class="tc-priv__nav-title">Quick Jump</h3>
                    <ul>
                        <li><a href="#collection">1. Information Collection</a></li>
                        <li><a href="#usage">2. How We Use Data</a></li>
                        <li><a href="#sharing">3. Data Sharing & Partners</a></li>
                        <li><a href="#security">4. Vault-Level Security</a></li>
                        <li><a href="#rights">5. Your Data Rights (GDPR/CCPA)</a></li>
                        <li><a href="#contact">6. Privacy Contacts</a></li>
                    </ul>
                </nav>
            </aside>

            <!-- LEGAL CONTENT -->
            <article class="tc-priv__document">
                
                <section id="collection" class="tc-priv__doc-section">
                    <h2>1. Information We Collect</h2>
                    <p>When you navigate toolscodex, we capture minimal telemetry required to keep the site blazing fast and perfectly secure. We categorize data into two forms:</p>
                    <div class="tc-priv__bento">
                        <div class="tc-priv__bento-block">
                            <h4>Voluntary Data</h4>
                            <p>Information you physically surrender through forms (e.g., Contact Us, Newsletter). This involves your verified name and encrypted email.</p>
                        </div>
                        <div class="tc-priv__bento-block">
                            <h4>Telemetry Data</h4>
                            <p>Anonymized routing hashes, device screen viewports (flawless mobile rendering), and browser agents. We strictly omit personal IP storage post-firewall traversal.</p>
                        </div>
                    </div>
                </section>

                <div class="tc-priv__divider"></div>

                <section id="usage" class="tc-priv__doc-section">
                    <h2>2. How We Use This Data</h2>
                    <p>We do not sell data to third-party ad brokers. Telemetry is utilized exclusively for:</p>
                    <ul>
                        <li><strong>Performance Scaling:</strong> Ensuring our infrastructure loads in under 200ms globally.</li>
                        <li><strong>Editorial Curation:</strong> Understanding which AI tool categories demand deeper review pipelines based on anonymous traffic heatmaps.</li>
                        <li><strong>Spam Liquidation:</strong> Filtering bots from corrupting our review comments or contact networks using zero-day threat analysis.</li>
                    </ul>
                </section>

                <div class="tc-priv__divider"></div>

                <section id="sharing" class="tc-priv__doc-section">
                    <h2>3. Data Sharing & Partners</h2>
                    <p>We do not sell, trade, or transfer your personal information to third parties. The only exceptions involve:</p>
                    <ul>
                        <li><strong>Infrastructure Providers:</strong> Hosting and CDN partners who process requests on our behalf under strict data processing agreements.</li>
                        <li><strong>Legal Obligations:</strong> If required by law enforcement with valid legal process (e.g., court orders).</li>
                        <li><strong>Anonymized Analytics:</strong> Aggregated, non-identifiable usage statistics may be shared in public transparency reports.</li>
                    </ul>
                    <p>All partner agreements mandate GDPR-equivalent data handling standards regardless of geographic jurisdiction.</p>
                </section>

                <div class="tc-priv__divider"></div>

                <section id="security" class="tc-priv__doc-section">
                    <h2>4. Vault-Level Security Standards</h2>
                    <p>As professionals analyzing the bleeding edge of AI, we apply enterprise-grade defensive architectures to our own systems.</p>
                    <blockquote>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="tc-priv__quote-icon"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        All internal transmission is locked behind TLS 1.3 cryptographic handshakes. Physical server drives housing contact logs are encrypted at rest using AES-256 protocols.
                    </blockquote>
                </section>
                
                <div class="tc-priv__divider"></div>

                <section id="rights" class="tc-priv__doc-section">
                    <h2>5. Your Unrestricted Data Rights</h2>
                    <p>Under GDPR and CCPA directives, you possess supreme authority over your residual footprint. You may unconditionally demand a full telemetry wipe or extraction log by utilizing our secure <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">support channel</a>.</p>
                </section>

                <div class="tc-priv__divider"></div>

                <section id="contact" class="tc-priv__doc-section">
                    <h2>5. Privacy Contacts</h2>
                    <p>For any privacy-related inquiries, data access requests, or deletion demands, contact our dedicated privacy team:</p>
                    <ul>
                        <li><strong>Contact Form:</strong> <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">toolscodex.com/contact-us</a></li>
                        <li><strong>Response SLA:</strong> All privacy requests are acknowledged within 48 hours and resolved within 30 calendar days.</li>
                    </ul>
                </section>

            </article>

        </div>
    </section>

</main>

<?php get_footer(); ?>
