<?php
/**
 * Front page template for toolscodex.
 *
 * @package toolscodex
 */
get_header();
?>

<main id="main-content" class="tc-main-dark">
    <section class="hero tc-section-hero full-section">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-content">
                    <h1>
                        <?php esc_html_e('Find the', 'toolscodex'); ?>
                        <span class="highlight-text animated-gradient-text"><?php esc_html_e('Best AI Tools', 'toolscodex'); ?></span>
                        <?php esc_html_e('in Seconds.', 'toolscodex'); ?>
                    </h1>
                    <p class="hero-subtitle">
                        <?php esc_html_e('Stop guessing which AI tools actually work. We rigorously test, review, and categorize over 500+ AI solutions—so you can skip the hype and instantly find the software that saves you time and money.', 'toolscodex'); ?>
                    </p>

                    <div class="search-container">
                        <div class="search-bar">
                            <svg class="tc-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                style="width:18px;height:18px;margin-right:12px;color:var(--text-light);">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="text" id="mainSearch"
                                placeholder="Search tools... e.g., 'AI image generator', 'chatbot', 'writing'"
                                onkeypress="toolscodexHandleSearchKey(event)" aria-label="Search AI tools">
                            <button type="button" onclick="toolscodexPerformSearch()">Search</button>
                        </div>
                    </div>

                    <div class="hero-stats-pills">
                        <div class="hero-stat-pill">
                            <i class="fas fa-star hero-stat-icon"></i>
                            <span><strong>500+</strong> Tools Reviewed</span>
                        </div>
                        <div class="hero-stat-pill">
                            <i class="fas fa-th-large hero-stat-icon"></i>
                            <span><strong>45+</strong> Categories</span>
                        </div>
                        <div class="hero-stat-pill">
                            <i class="fas fa-users hero-stat-icon"></i>
                            <span><strong>50k+</strong> Active Users</span>
                        </div>
                        <div class="hero-stat-pill">
                            <i class="fas fa-sync-alt hero-stat-icon"></i>
                            <span><strong>Daily</strong> Updates</span>
                        </div>
                    </div>
                </div>
                <div class="hero-robot">
                    <picture>
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/ai-robot-hero.png'); ?>"
                            alt="AI Robot Assistant — toolscodex AI Tools Directory" width="480" height="480" loading="eager" fetchpriority="high" decoding="async">
                    </picture>
                </div>
            </div>
        </div>
    </section>

    <section id="tools" class="full-section tc-section-tools">
        <div class="container">
            <div class="tc-filterbar" id="tcFilterBar">
                <div class="tc-filterbar__search">
                    <i class="fas fa-search" aria-hidden="true"></i>
                    <input type="text" id="tcGridSearch" placeholder="Search AI tools..."
                        aria-label="Search tools in grid" autocomplete="off">
                </div>

                <div class="tc-filterbar__actions">
                    <!-- AI Categories Mega Menu -->
                    <!-- AI Categories Modal Trigger -->
                    <button class="tc-filterbar__btn" type="button" id="tcCatToggle" aria-haspopup="dialog">
                        <i class="fas fa-th-large" aria-hidden="true"></i>
                        <span>AI Categories</span>
                    </button>

                    <!-- Pricing Buttons (direct page links) -->
                    <a href="<?php echo esc_url(home_url('/free-ai-tools/')); ?>"
                        class="tc-filterbar__btn tc-filterbar__btn--free">
                        <i class="fas fa-gift" aria-hidden="true"></i>
                        <span>Free AI Tools</span>
                    </a>
                    <a href="<?php echo esc_url(home_url('/freemium-ai-tools/')); ?>"
                        class="tc-filterbar__btn tc-filterbar__btn--freemium">
                        <i class="fas fa-star" aria-hidden="true"></i>
                        <span>Freemium</span>
                    </a>
                    <a href="<?php echo esc_url(home_url('/paid-ai-tools/')); ?>"
                        class="tc-filterbar__btn tc-filterbar__btn--paid">
                        <i class="fas fa-credit-card" aria-hidden="true"></i>
                        <span>Paid AI Tools</span>
                    </a>

                    <!-- Trending / Popular -->
                    <button class="tc-filterbar__btn tc-filterbar__btn--trending" type="button" id="tcTrendingBtn">
                        <i class="fas fa-fire" aria-hidden="true"></i>
                        <span>Trending</span>
                    </button>
                </div>
            </div> <!-- End of .tc-filterbar -->

            <div class="tools-grid" id="toolsGrid" aria-live="polite">
                <?php
                $tools = function_exists('toolscodex_get_ai_tools_data') ? toolscodex_get_ai_tools_data() : array();
                $json_tools = array();

                if (!empty($tools)):
                    foreach ($tools as $index => $tool):
                        $name = $tool['name'] ?? '';
                        $st = strtolower($tool['status'] ?? 'paid');
                        $status = in_array($st, array('free', 'freemium', 'paid'), true) ? $st : 'paid';

                        if ($index < 20) {
                            $tool['card_classes'] = 'tool-card';
                            get_template_part('template-parts/content', 'tool-card', $tool);
                        } else {
                            $json_tools[] = array(
                                'original_name' => $name,
                                'name' => strtolower($name),
                                'description' => wp_trim_words(strip_tags($tool['description'] ?? ''), 18),
                                'category' => $tool['category'] ?? '',
                                'status' => $status,
                                'price' => $tool['price'] ?? '',
                                'free_plan' => $tool['free_plan'] ?? '',
                                'likes' => (int) ($tool['likes'] ?? 0),
                                'tool_id' => abs(crc32($name)),
                                'slug' => sanitize_title($name),
                                'platforms' => isset($tool['platforms']) ? $tool['platforms'] : array('Web'),
                                'best_for' => $tool['best_for'] ?? ''
                            );
                        }
                    endforeach;
                else:
                    ?>
                    <p><?php esc_html_e('No tools found yet.', 'toolscodex'); ?></p>
                <?php endif; ?>
            </div>

            <?php if (!empty($json_tools)): ?>
                <script id="tc-tools-json" type="application/json">
                            <?php echo json_encode($json_tools); ?>
                        </script>
            <?php endif; ?>

            <div id="emptyState" class="hidden" style="text-align:center; padding:30px; color:var(--text-secondary);">
                No tools matched your filters. Try adjusting your search or category.
            </div>

            <nav class="tc-home-pagination" id="tcHomePagination" aria-label="Tools pagination"></nav>
        </div>
    </section>

    <section id="why" class="full-section tc-section-why">
        <div class="container">
            <div class="why-choose-section">
                <div class="why-choose-header">
                    <h2><?php esc_html_e('Why Choose toolscodex?', 'toolscodex'); ?></h2>
                    <p><?php esc_html_e('Choose toolscodex because we are the most trusted, unbiased AI tools directory on the internet. We provide independent evaluations to help you make truly informed decisions without any corporate influence.', 'toolscodex'); ?>
                    </p>
                </div>

                <div class="why-choose-subsection">
                    <div class="subsection-header">
                        <div class="subsection-icon"><i class="fas fa-flask-vial" aria-hidden="true"></i></div>
                        <div class="subsection-title">
                            <h3><?php esc_html_e('Expert Testing & Quality Assurance', 'toolscodex'); ?></h3>
                            <p><?php esc_html_e('Our expert testing and quality assurance guarantees reliability. Every single tool undergoes rigorous evaluation before being added to our directory.', 'toolscodex'); ?>
                            </p>
                        </div>
                    </div>
                    <div class="feature-list">
                        <div class="feature-item">
                            <h4><i class="fas fa-clock" aria-hidden="true"></i> Skip the Trial & Error</h4>
                            <p>We log 30+ hours of rigorous stress-testing per tool, so you don't waste 5 minutes on software that fails in production.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-user-tie" aria-hidden="true"></i> Elite Industry Vetting</h4>
                            <p>Evaluated exclusively by senior developers, designers, and AI researchers—not content writers reading press releases.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-certificate" aria-hidden="true"></i> Quality Standards</h4>
                            <p>We maintain strict quality benchmarks ensuring only the best tools are recommended to our
                                community.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-rotate" aria-hidden="true"></i> Continuous Updates</h4>
                            <p>Tools are re-tested when major updates are released to keep information current and
                                accurate.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-globe" aria-hidden="true"></i> Real-World Scenarios</h4>
                            <p>Testing includes practical use cases matching how users actually implement these tools
                                daily.</p>
                        </div>
                    </div>
                </div>

                <div class="why-choose-subsection">
                    <div class="subsection-header">
                        <div class="subsection-icon"><i class="fas fa-heart" aria-hidden="true"></i></div>
                        <div class="subsection-title">
                            <h3>100% Honest &amp; Unbiased Reviews</h3>
                            <p>No sponsorships, no affiliate bias, no hidden agendas</p>
                        </div>
                    </div>
                    <div class="feature-list">
                        <div class="feature-item">
                            <h4><i class="fas fa-ban" aria-hidden="true"></i> Zero Sponsorships</h4>
                            <p>We never accept sponsorships or payments from tool makers that could influence our
                                reviews.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-chart-line" aria-hidden="true"></i> No Affiliate Bias</h4>
                            <p>Honest comparisons regardless of affiliate commissions or financial incentives.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-dollar-sign" aria-hidden="true"></i> Unmasking Hidden Costs</h4>
                            <p>We expose sneaky overage charges and fake 'free tiers' before you hand over your credit card.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-balance-scale" aria-hidden="true"></i> Brutally Honest Flaws</h4>
                            <p>Every tool has weaknesses. We highlight exactly what the software <em>cannot</em> do, saving you endless frustration.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-users" aria-hidden="true"></i> User-Focused</h4>
                            <p>Our recommendations prioritize user benefits over vendor interests or marketing claims.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="why-choose-subsection">
                    <div class="subsection-header">
                        <div class="subsection-icon"><i class="fas fa-sync-alt" aria-hidden="true"></i></div>
                        <div class="subsection-title">
                            <h3>Always Updated &amp; Current</h3>
                            <p>New tools daily. Reviews refreshed when tools evolve</p>
                        </div>
                    </div>
                    <div class="feature-list">
                        <div class="feature-item">
                            <h4><i class="fas fa-calendar-plus" aria-hidden="true"></i> Daily Additions</h4>
                            <p>New AI tools are discovered and added to our directory every single day.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-tag" aria-hidden="true"></i> Pricing Updates</h4>
                            <p>Pricing information is refreshed regularly to reflect current market rates and plans.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-wrench" aria-hidden="true"></i> Feature Updates</h4>
                            <p>When tools release significant features, we update reviews to reflect new capabilities.
                            </p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-code-branch" aria-hidden="true"></i> Version Tracking</h4>
                            <p>We track major version releases and AI model upgrades affecting tool performance.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-comment" aria-hidden="true"></i> Community Feedback</h4>
                            <p>User reports and feedback help us identify when tools need review updates.</p>
                        </div>
                    </div>
                </div>

                <div class="why-choose-subsection">
                    <div class="subsection-header">
                        <div class="subsection-icon"><i class="fas fa-users" aria-hidden="true"></i></div>
                        <div class="subsection-title">
                            <h3>Vibrant Community &amp; Support</h3>
                            <p>Join thousands of AI enthusiasts sharing knowledge</p>
                        </div>
                    </div>
                    <div class="feature-list">
                        <div class="feature-item">
                            <h4><i class="fas fa-comments" aria-hidden="true"></i> Active Community</h4>
                            <p>Engaged users sharing tips, tricks, and real-world experiences with different tools.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-message" aria-hidden="true"></i> Discussion Forums</h4>
                            <p>Ask questions, get recommendations, and learn from experienced AI enthusiasts.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-star" aria-hidden="true"></i> User Reviews</h4>
                            <p>Real user reviews and ratings provide additional perspectives on tool effectiveness.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-plus-circle" aria-hidden="true"></i> Tool Suggestions</h4>
                            <p>Community members can suggest new tools, keeping our directory fresh and comprehensive.
                            </p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-headset" aria-hidden="true"></i> Expert Support</h4>
                            <p>Our team responds to questions and helps users find the right tool for their needs.</p>
                        </div>
                    </div>
                </div>

                <div class="why-choose-subsection">
                    <div class="subsection-header">
                        <div class="subsection-icon"><i class="fas fa-chart-line" aria-hidden="true"></i></div>
                        <div class="subsection-title">
                            <h3>Comprehensive &amp; Growing Directory</h3>
                            <p>500+ tools across 45+ categories</p>
                        </div>
                    </div>
                    <div class="feature-list">
                        <div class="feature-item">
                            <h4><i class="fas fa-database" aria-hidden="true"></i> Massive Database</h4>
                            <p>Over 500 AI tools across writing, design, coding, video, and 40+ other categories.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-scale-balanced" aria-hidden="true"></i> Deep Comparisons</h4>
                            <p>Side-by-side comparisons help you find the best tool for your specific use case.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-book-open" aria-hidden="true"></i> Detailed Guides</h4>
                            <p>In-depth guides and tutorials help you get the most from each tool.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-bullseye" aria-hidden="true"></i> Use Case Focus</h4>
                            <p>Tools categorized by use case, making it easy to find solutions for your goals.</p>
                        </div>
                        <div class="feature-item">
                            <h4><i class="fas fa-coins" aria-hidden="true"></i> Budget-Friendly</h4>
                            <p>Find free and low-cost alternatives to expensive enterprise solutions.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="full-section tc-section-master">
        <div class="container">
            <div class="master-section">
                <div class="master-header">
                    <h2><?php esc_html_e('Master AI Tools with Expert Tutorials', 'toolscodex'); ?></h2>
                    <p><?php esc_html_e('Master AI tools with our expert tutorials. We provide step-by-step video guides and comprehensive lessons to help you learn and utilize the best artificial intelligence tools effectively.', 'toolscodex'); ?>
                    </p>
                </div>
                <div class="master-grid">
                    <div class="master-card">
                        <div class="master-icon"><i class="fas fa-image" aria-hidden="true"></i></div>
                        <h4><?php esc_html_e('Image Generation Mastery', 'toolscodex'); ?></h4>
                        <p><?php esc_html_e('Achieve image generation mastery. We offer complete guides for Midjourney, DALL-E, Stable Diffusion, and Leonardo AI. Learn prompting, styles, and advanced techniques.', 'toolscodex'); ?>
                        </p>
                    </div>
                    <div class="master-card">
                        <div class="master-icon"><i class="fas fa-pen-fancy" aria-hidden="true"></i></div>
                        <h4><?php esc_html_e('AI Writing Mastery', 'toolscodex'); ?></h4>
                        <p><?php esc_html_e('Master AI writing techniques to create better content. Learn to write efficiently with ChatGPT, Claude, Jasper, and Copy.ai using methods for copywriting and editing.', 'toolscodex'); ?>
                        </p>
                    </div>
                    <div class="master-card">
                        <div class="master-icon"><i class="fas fa-film" aria-hidden="true"></i></div>
                        <h4><?php esc_html_e('Video Production with AI', 'toolscodex'); ?></h4>
                        <p><?php esc_html_e('Enhance your video production with AI tools. Create and edit videos with Runway ML, Synthesia, and Descript, from scripting to final cuts using artificial intelligence assistance.', 'toolscodex'); ?>
                        </p>
                    </div>
                    <div class="master-card">
                        <div class="master-icon"><i class="fas fa-code" aria-hidden="true"></i></div>
                        <h4><?php esc_html_e('AI Coding & Development', 'toolscodex'); ?></h4>
                        <p><?php esc_html_e('Accelerate your AI coding and development workflows. Use GitHub Copilot, Claude, and Tabnine to code faster, integrating techniques for debugging, architecture, and project setup.', 'toolscodex'); ?>
                        </p>
                    </div>
                    <div class="master-card">
                        <div class="master-icon"><i class="fas fa-palette" aria-hidden="true"></i></div>
                        <h4>Design with AI Tools</h4>
                        <p>Master Figma AI, Adobe Firefly, Canva, and Beautiful.ai. Create stunning graphics,
                            presentations, and designs.</p>
                    </div>
                    <div class="master-card">
                        <div class="master-icon"><i class="fas fa-rocket" aria-hidden="true"></i></div>
                        <h4>Productivity Automation</h4>
                        <p>Automate workflows with Zapier, Notion AI, and others. Workflows for teams, freelancers, and
                            entrepreneurs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="resources" class="full-section tc-section-resources">
        <div class="container">
            <div class="resources-section">
                <div class="resources-header">
                    <h2>Essential AI Resources &amp; Tools</h2>
                    <p>Curated collections and specialized tools to enhance your AI journey</p>
                </div>
                <div class="resources-grid">
                    <a href="<?php echo esc_url(home_url('/ai-categories/')); ?>" class="resource-link">
                        <div class="resource-top">
                            <div class="resource-icon-box"><i class="fas fa-robot" aria-hidden="true"></i></div>
                            <div class="arrow-icon"><i class="fas fa-arrow-right" aria-hidden="true"></i></div>
                        </div>
                        <h3>Custom GPTs &amp; AI Agents</h3>
                        <p>Explore custom-built GPTs and autonomous AI agents for specialized tasks. Build your own AI
                            assistants tailored to your needs.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/in-depth-guides/')); ?>" class="resource-link">
                        <div class="resource-top">
                            <div class="resource-icon-box"><i class="fas fa-magic" aria-hidden="true"></i></div>
                            <div class="arrow-icon"><i class="fas fa-arrow-right" aria-hidden="true"></i></div>
                        </div>
                        <h3>Prompt Engineering Collection</h3>
                        <p>Master prompt engineering with our comprehensive library of prompts and techniques. Learn the
                            art of better AI outputs.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/latest-reviews/')); ?>" class="resource-link">
                        <div class="resource-top">
                            <div class="resource-icon-box"><i class="fas fa-play-circle" aria-hidden="true"></i></div>
                            <div class="arrow-icon"><i class="fas fa-arrow-right" aria-hidden="true"></i></div>
                        </div>
                        <h3>Top YouTube AI Channels</h3>
                        <p>Discover the best YouTube channels covering AI tools, tutorials, reviews, and educational
                            content from industry experts.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/ai-coding-assistants/')); ?>" class="resource-link">
                        <div class="resource-top">
                            <div class="resource-icon-box"><i class="fas fa-github" aria-hidden="true"></i></div>
                            <div class="arrow-icon"><i class="fas fa-arrow-right" aria-hidden="true"></i></div>
                        </div>
                        <h3>Open-Source AI &amp; Development</h3>
                        <p>Access Hugging Face models, GitHub projects, and open-source AI resources. Perfect for
                            developers and researchers.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/about-us/')); ?>" class="resource-link">
                        <div class="resource-top">
                            <div class="resource-icon-box"><i class="fas fa-briefcase" aria-hidden="true"></i></div>
                            <div class="arrow-icon"><i class="fas fa-arrow-right" aria-hidden="true"></i></div>
                        </div>
                        <h3>AI &amp; ML Job Opportunities</h3>
                        <p>Explore thousands of AI and machine learning job opportunities globally. Find roles in
                            startups and tech companies.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="resource-link">
                        <div class="resource-top">
                            <div class="resource-icon-box"><i class="fas fa-comments" aria-hidden="true"></i></div>
                            <div class="arrow-icon"><i class="fas fa-arrow-right" aria-hidden="true"></i></div>
                        </div>
                        <h3>AI Communities &amp; Discord</h3>
                        <p>Join the top 200+ AI Discord communities and forums. Connect with thousands of AI enthusiasts
                            and professionals.</p>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="full-section tc-section-newsletter">
        <div class="container">
            <div class="newsletter-section">
                <h2>Get Weekly AI Updates</h2>
                <p>New tools, trends, expert reviews, and curated resources delivered straight to your inbox every week
                </p>
                <form class="newsletter-form" action="#" method="POST" onsubmit="event.preventDefault();">
                    <?php wp_nonce_field('toolscodex_newsletter', 'toolscodex_newsletter_nonce'); ?>
                    <input type="email" name="toolscodex_email" placeholder="Enter your email..."
                        aria-label="Email address" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>
    </section>

    <!-- ═══ AI Categories Modal Popup ═══ -->
    <div class="tc-cat-modal-overlay" id="tcCatModalOverlay" role="dialog" aria-modal="true" aria-label="AI Categories">
        <div class="tc-cat-modal">
            <div class="tc-cat-modal__header">
                <h3 class="tc-cat-modal__title">
                    <i class="fas fa-th-large" aria-hidden="true"></i>
                    AI Categories
                </h3>
                <button class="tc-cat-modal__close" id="tcCatModalClose" type="button" aria-label="Close categories">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>
            <div class="tc-cat-modal__body">
                <?php
                if (function_exists('toolscodex_get_category_groups')) {
                    $modal_groups = toolscodex_get_category_groups();
                    foreach ($modal_groups as $group) {
                        echo '<div class="tc-filterbar__mega-group">';
                        echo '<h4 class="tc-filterbar__mega-title"><i class="fas ' . esc_attr($group['icon']) . '" style="color:' . esc_attr($group['accent']) . ';"></i> ' . esc_html($group['name']) . '</h4>';
                        echo '<ul class="tc-filterbar__mega-list">';
                        foreach ($group['categories'] as $cat) {
                            echo '<li><a href="' . esc_url(home_url('/' . $cat['slug'] . '/')) . '">' . esc_html($cat['name']) . ' <span class="tc-filterbar__mega-count">' . esc_html($cat['count']) . '</span></a></li>';
                        }
                        echo '</ul>';
                        echo '</div>';
                    }
                }
                ?>
            </div>
            <div class="tc-cat-modal__footer">
                <a href="<?php echo esc_url(home_url('/ai-categories/')); ?>" class="tc-filterbar__mega-all">
                    <i class="fas fa-arrow-right"></i> View All Categories
                </a>
            </div>
        </div>
    </div>

</main>



<!-- Tools grid logic is handled by /assets/js/tools-grid.js -->


<?php
get_footer();
?>