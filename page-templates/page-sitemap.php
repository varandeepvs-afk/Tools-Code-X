<?php
/**
 * Template Name: Sitemap
 *
 * Visual architectural map of the site.
 *
 * @package toolscodex
 */

get_header();
?>

<main id="main-content" class="tc-site">
    
    <!-- HEADER -->
    <header class="tc-site__header">
        <div class="tc-site__network-bg" aria-hidden="true">
            <svg viewBox="0 0 800 400" preserveAspectRatio="none">
                <path d="M100 200 L300 100 L500 300 L700 150" fill="none" stroke="rgba(37, 99, 235,0.15)" stroke-width="2"/>
                <circle cx="100" cy="200" r="4" fill="#4f46e5"/>
                <circle cx="300" cy="100" r="6" fill="#7c3aed"/>
                <circle cx="500" cy="300" r="5" fill="#ffffff"/>
                <circle cx="700" cy="150" r="8" fill="#4f46e5"/>
            </svg>
        </div>
        <div class="container tc-site__header-inner">
            <div class="tc-site__icon">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            </div>
            <h1>Platform <span class="tc-site__highlight">Architecture</span></h1>
            <p>Our complete index of categories, tools, and resources mapped out visually for easy navigation.</p>
        </div>
    </header>

    <!-- CONTENT -->
    <section class="tc-site__content container">
        
        <div class="tc-site__blueprint">
            
            <!-- MAIN PAGES -->
            <div class="tc-site__column">
                <div class="tc-site__node-group">
                    <h2 class="tc-site__group-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        Main Hub
                    </h2>
                    <ul class="tc-site__list">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Homepage</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/advertise/' ) ); ?>">Advertise</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/how-we-test/' ) ); ?>">How We Test</a></li>
                    </ul>
                </div>

                <div class="tc-site__node-group">
                    <h2 class="tc-site__group-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        Legal & Policies
                    </h2>
                    <ul class="tc-site__list">
                        <li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/terms-of-service/' ) ); ?>">Terms of Service</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/cookie-policy/' ) ); ?>">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>

            <!-- CATEGORIES -->
            <div class="tc-site__column tc-site__column--main">
                <div class="tc-site__node-group tc-site__node-group--featured">
                    <h2 class="tc-site__group-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        AI Categories Archive
                    </h2>
                    <div class="tc-site__grid-list">
                        <a href="<?php echo esc_url( home_url( '/ai-image-generators/' ) ); ?>" class="tc-site__grid-item">
                            <span class="tc-site__grid-icon">🎨</span>
                            <span>Image Generators</span>
                        </a>
                        <a href="<?php echo esc_url( home_url( '/ai-writing-tools/' ) ); ?>" class="tc-site__grid-item">
                            <span class="tc-site__grid-icon">✍️</span>
                            <span>Writing Tools</span>
                        </a>
                        <a href="<?php echo esc_url( home_url( '/ai-video-editors/' ) ); ?>" class="tc-site__grid-item">
                            <span class="tc-site__grid-icon">🎬</span>
                            <span>Video Editors</span>
                        </a>
                        <a href="<?php echo esc_url( home_url( '/ai-coding-assistants/' ) ); ?>" class="tc-site__grid-item">
                            <span class="tc-site__grid-icon">💻</span>
                            <span>Coding Assistants</span>
                        </a>
                        <a href="<?php echo esc_url( home_url( '/ai-productivity/' ) ); ?>" class="tc-site__grid-item">
                            <span class="tc-site__grid-icon">⚡</span>
                            <span>Productivity</span>
                        </a>
                        <a href="<?php echo esc_url( home_url( '/free-ai-tools/' ) ); ?>" class="tc-site__grid-item">
                            <span class="tc-site__grid-icon">🔓</span>
                            <span>Free Tools</span>
                        </a>
                    </div>
                </div>

                <div class="tc-site__node-group">
                    <h2 class="tc-site__group-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                        Editorial Resources
                    </h2>
                    <div class="tc-site__grid-list tc-site__grid-list--small">
                        <a href="<?php echo esc_url( home_url( '/latest-reviews/' ) ); ?>" class="tc-site__grid-item">Latest Reviews</a>
                        <a href="<?php echo esc_url( home_url( '/in-depth-guides/' ) ); ?>" class="tc-site__grid-item">In-depth Guides</a>
                        <a href="<?php echo esc_url( home_url( '/comparisons/' ) ); ?>" class="tc-site__grid-item">Comparisons</a>
                        <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" class="tc-site__grid-item">AI News</a>
                    </div>
                </div>
            </div>
            
            <!-- PROGRAMMATIC SEO: VIRTUAL TOOL ENDPOINTS -->
            <div class="tc-site__column tc-site__column--full" style="flex: 1 1 100%; margin-top: 40px;">
                <div class="tc-site__node-group">
                    <h2 class="tc-site__group-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                        Expert Tools Registry
                    </h2>
                    <p style="color: var(--text-light); font-size: 0.85rem; margin-bottom: 20px;">Complete directory of all dynamically evaluated AI algorithms and software.</p>
                    <div class="tc-site__grid-list tc-site__grid-list--small" style="grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));">
                        <?php
                        $tools = function_exists('toolscodex_get_ai_tools_data') ? toolscodex_get_ai_tools_data() : array();
                        if ( !empty($tools) ) {
                            foreach ( $tools as $tool ) {
                                $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $tool['name']));
                                $slug = trim($slug, '-');
                                ?>
                                <a href="<?php echo esc_url( home_url( '/tool/' . $slug . '/' ) ); ?>" class="tc-site__grid-item"><?php echo esc_html($tool['name']); ?></a>
                                <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>

        </div>

    </section>

</main>

<?php get_footer(); ?>




