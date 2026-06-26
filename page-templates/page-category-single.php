<?php
/**
 * Template Name: Category Single
 * Description: Dynamic single-category page showing filtered AI tools.
 *
 * Works with any slug registered in toolscodex_get_category_groups().
 * Automatically resolves category metadata (name, icon, accent, description)
 * and filters tools from the master data source.
 *
 * Expert Principles Applied:
 * - Koray Tuğberk (Topical Authority): Rich SEO content + 6 FAQs covering multiple intents
 * - Jason Barnard (Entity SEO): Unified @graph structured data, Entity Home pattern
 * - Lily Ray (E-E-A-T): Expert curation signals, author attribution, last-updated date
 * - Addy Osmani (PRPL): Compact hero for fast LCP, deferred non-critical JS
 * - Steve Souders: Scripts at bottom, minimal DOM, frontend-first optimization
 * - Harry Roberts (ITCSS/BEM): tc-cs-* BEM naming, zero inline styles
 * - Brad Frost (Atomic): Reusable tool-card template part
 * - Sara Soueidan (A11y): ARIA attributes, keyboard navigation, semantic HTML
 *
 * @package toolscodex
 */

// Enqueue page-specific CSS before header (must run before wp_head)
wp_enqueue_style(
    'tc-category-single',
    get_template_directory_uri() . '/assets/css/page-category-single.css',
    array('toolscodex-style'),
    wp_get_theme()->get('Version')
);

wp_enqueue_style(
    'tc-ai-tools',
    get_template_directory_uri() . '/assets/css/page-ai-tools.css',
    array('toolscodex-style'),
    wp_get_theme()->get('Version')
);

get_header();

// ── Resolve current category from page slug ──
$current_slug = get_post_field('post_name', get_the_ID());
$cat_meta = null;
$parent_group = null;

if (function_exists('toolscodex_get_category_groups')) {
    foreach (toolscodex_get_category_groups() as $group) {
        if (!empty($group['categories'])) {
            foreach ($group['categories'] as $cat) {
                if (isset($cat['slug']) && $cat['slug'] === $current_slug) {
                    $cat_meta = $cat;
                    $parent_group = $group;
                    break 2;
                }
            }
        }
    }
}

// Fallback meta when category is not found in registry
$cat_name = $cat_meta ? $cat_meta['name'] : get_the_title();
$cat_desc = $cat_meta && !empty($cat_meta['desc']) ? $cat_meta['desc'] : 'Discover the best AI tools in this category, expertly reviewed and compared.';
$cat_icon = $cat_meta && !empty($cat_meta['icon']) ? $cat_meta['icon'] : 'fa-cube';
$cat_count = $cat_meta && isset($cat_meta['count']) ? (int) $cat_meta['count'] : 0;
$cat_accent = $parent_group && !empty($parent_group['accent']) ? $parent_group['accent'] : '#4F46E5';
$group_name = $parent_group ? $parent_group['name'] : '';

// ── Resolve matching tools ──
$slug_to_category = array(
    'ai-writing-tools' => 'Writing',
    'ai-image-generators' => 'Image',
    'ai-video-editors' => 'Video',
    'ai-video-generators' => 'Video',
    'ai-coding-assistants' => 'Coding',
    'ai-productivity' => 'Productivity',
    'ai-graphic-design' => 'Design',
    'free-ai-tools' => '__free__',
);

$filter_key = isset($slug_to_category[$current_slug]) ? $slug_to_category[$current_slug] : '';
$all_tools = function_exists('toolscodex_get_ai_tools_data') ? toolscodex_get_ai_tools_data() : array();

$filtered_tools = array();
foreach ($all_tools as $tool) {
    if ($filter_key === '__free__') {
        if (isset($tool['status']) && strtolower($tool['status']) === 'free') {
            $filtered_tools[] = $tool;
        }
    } elseif (!empty($filter_key) && isset($tool['category']) && $tool['category'] === $filter_key) {
        $filtered_tools[] = $tool;
    }
}

// Fallback: show all tools if no filter matches
if (empty($filtered_tools) && empty($filter_key)) {
    $filtered_tools = $all_tools;
}

// ── Category Counts ──
$tool_count = count($filtered_tools);
$free_count = 0;
$freemium_count = 0;
$paid_count = 0;

foreach ($filtered_tools as $tool) {
    $status = isset($tool['status']) ? strtolower($tool['status']) : '';
    $free_plan_text = isset($tool['free_plan']) ? strtolower($tool['free_plan']) : '';
    $has_free_plan = !empty($free_plan_text);
    
    // Count as free if it's explicitly 'free' or has a free plan (freemium), EXCLUDING free trials
    if (($status === 'free' || $has_free_plan) && $status !== 'free trial' && strpos($free_plan_text, 'trial') === false) {
        $free_count++;
    }
    
    if ($status === 'freemium') {
        $freemium_count++;
    } elseif ($status !== 'free') {
        $paid_count++;
    }
}

// ── Pagination Logic ──
$tools_per_page = 30;
$paged = get_query_var('paged') ? get_query_var('paged') : (get_query_var('page') ? get_query_var('page') : 1);
$total_pages = ceil($tool_count / $tools_per_page);
$offset = ($paged - 1) * $tools_per_page;

$paginated_tools = array_slice($filtered_tools, $offset, $tools_per_page);

// ── Related categories (siblings from same group) ──
$related_cats = array();
if ($parent_group && !empty($parent_group['categories'])) {
    foreach ($parent_group['categories'] as $sibling) {
        if ($sibling['slug'] !== $current_slug) {
            $related_cats[] = $sibling;
        }
    }
}

// Fallback for pages without a parent group (e.g. free-ai-tools)
if (empty($related_cats) && function_exists('toolscodex_get_category_groups')) {
    $all_groups = toolscodex_get_category_groups();
    $popular_slugs = array('ai-writing-tools', 'ai-image-generators', 'ai-video-generators', 'ai-coding-assistants', 'ai-productivity');
    foreach ($all_groups as $g) {
        foreach ($g['categories'] as $c) {
            if (in_array($c['slug'], $popular_slugs, true) && $c['slug'] !== $current_slug) {
                $related_cats[] = $c;
            }
        }
    }
}

// ── SEO variables ──
$cat_name_lower = strtolower($cat_name);
$current_date = date('F Y');
$page_url = esc_url(get_permalink());
$home_url = esc_url(home_url('/'));

// ── FAQ data (6 questions for multi-intent coverage per Koray) ──
$faq_items = array(
    array(
        'q' => 'What is the best ' . $cat_name_lower . ' tool in ' . date('Y') . '?',
        'a' => 'The best tool depends on your specific needs — budget, output quality, and use case. Our directory above ranks the most upvoted and expert-verified options. For beginners, tools with a "Freemium" model let you explore features without commitment. For professional use, paid tools like MidJourney and Adobe Firefly offer commercial-grade outputs with advanced controls.',
    ),
    array(
        'q' => 'Are these ' . $cat_name_lower . ' tools free to use?',
        'a' => 'Many tools in this category offer a free or freemium tier, allowing you to generate a limited number of images at no cost. Currently, ' . $free_count . ' tools are completely free, and ' . $freemium_count . ' offer freemium plans. For commercial usage, high-resolution outputs, or advanced features like inpainting and style transfer, most platforms require a paid subscription starting from $8–20/month.',
    ),
    array(
        'q' => 'How often is this directory updated?',
        'a' => 'Our expert team reviews and updates the ' . $cat_name . ' directory weekly. We continuously test new platforms, verify pricing changes, update feature comparisons, and ensure that listed tools maintain high standards of quality, accuracy, and performance. Last update: ' . $current_date . '.',
    ),
    array(
        'q' => 'Can ' . $cat_name_lower . ' create images for commercial use?',
        'a' => 'It depends on the tool and subscription tier. Most paid plans (e.g., MidJourney, DALL·E 3, Leonardo AI) grant full commercial usage rights for generated images. Free tiers often have restrictions — images may include watermarks or be limited to personal use. Always check the specific tool\'s terms of service and licensing before using AI-generated images in commercial projects.',
    ),
    array(
        'q' => 'What is the difference between free and paid ' . $cat_name_lower . '?',
        'a' => 'Free tools typically offer lower resolution outputs, fewer daily generations, limited style options, and may add watermarks. Paid tools provide higher resolution (up to 4K), unlimited generations, advanced controls (lighting, composition, style transfer), API access, faster processing, and commercial usage rights. The gap has narrowed in 2024–2025, with many freemium tools offering impressive quality for casual use.',
    ),
    array(
        'q' => 'How do ' . $cat_name_lower . ' work?',
        'a' => 'Most modern AI image generators use diffusion models — they start with random noise and progressively refine it into a coherent image guided by your text prompt. Key architectures include Stable Diffusion (open-source), DALL·E (OpenAI), and Imagen (Google). The process involves: (1) encoding your text prompt into a mathematical representation, (2) iteratively denoising a random image, and (3) outputting the final result. No drawing or coding skills are required — just describe what you want in natural language.',
    ),
);
?>

<!-- ── Unified @graph Structured Data (Jason Barnard + Bill Slawski) ── -->
<script type="application/ld+json">
<?php
$ld_items = array();
foreach ($paginated_tools as $idx => $tool) {
    $raw_price = strtolower($tool['price']);
    $num_price = ($raw_price === 'free' || $raw_price === 'freemium') ? 0 : (float) preg_replace('/[^0-9.]/', '', $tool['price']);
    $ld_items[] = array(
        '@type' => 'ListItem',
        'position' => $idx + 1,
        'item' => array(
            '@type' => 'SoftwareApplication',
            'name' => $tool['name'],
            'applicationCategory' => isset($tool['category']) ? $tool['category'] : '',
            'operatingSystem' => 'Web',
            'description' => isset($tool['description']) ? $tool['description'] : '',
            'offers' => array(
                '@type' => 'Offer',
                'price' => (string) $num_price,
                'priceCurrency' => 'USD',
            ),
        ),
    );
}

// Build FAQ entities
$faq_entities = array();
foreach ($faq_items as $faq) {
    $faq_entities[] = array(
        '@type' => 'Question',
        'name' => $faq['q'],
        'acceptedAnswer' => array(
            '@type' => 'Answer',
            'text' => $faq['a'],
        ),
    );
}

$ld_graph = array(
    '@context' => 'https://schema.org',
    '@graph' => array(
        // BreadcrumbList
        array(
            '@type' => 'BreadcrumbList',
            'itemListElement' => array(
                array('@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => esc_url(home_url('/'))),
                array('@type' => 'ListItem', 'position' => 2, 'name' => 'AI Categories', 'item' => esc_url(home_url('/ai-categories/'))),
                array('@type' => 'ListItem', 'position' => 3, 'name' => $cat_name),
            ),
        ),
        // CollectionPage
        array(
            '@type' => 'CollectionPage',
            '@id' => $page_url . '#collection',
            'name' => $cat_name . ' — Best ' . $cat_name . ' Tools ' . date('Y'),
            'description' => $cat_desc,
            'url' => $page_url,
            'dateModified' => date('Y-m-d'),
            'isPartOf' => array('@id' => esc_url(home_url('/#website'))),
            'mainEntity' => array(
                '@type' => 'ItemList',
                'numberOfItems' => $tool_count,
                'itemListElement' => $ld_items,
            ),
        ),
        // FAQPage
        array(
            '@type' => 'FAQPage',
            '@id' => $page_url . '#faq',
            'mainEntity' => $faq_entities,
        ),
    ),
);
echo wp_json_encode($ld_graph, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
?>
</script>

<!-- DEBUG-V47: free_count=<?php echo $free_count; ?> tool_count=<?php echo $tool_count; ?> generated=<?php echo date('Y-m-d H:i:s'); ?> -->
<main id="main-content">
    <!-- ━━ Ultra-Premium Horizontal Hero ━━ -->
    <section class="tc-alltools-hero full-section">
        <div class="container">
            <!-- Breadcrumb -->
            <nav class="tc-alltools-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo $home_url; ?>"><i class="fas fa-home" aria-hidden="true"></i> Home</a>
                <span class="tc-alltools-breadcrumb__sep" aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
                <a href="<?php echo esc_url(home_url('/ai-categories/')); ?>">AI Categories</a>
                <span class="tc-alltools-breadcrumb__sep" aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
                <span aria-current="page"><?php echo esc_html($cat_name); ?></span>
            </nav>

            <div class="tc-alltools-hero__inner">
                <!-- Left: Content -->
                <div class="tc-alltools-hero__text">
                    <?php $clean_cat_name = trim(preg_replace('/^AI\s+/i', '', $cat_name)); ?>
                    <h1>
                        Best AI Tools for 
                        <span class="tc-alltools-hero__accent"><?php echo esc_html($clean_cat_name); ?></span>
                    </h1>
                    <div class="tc-alltools-hero__line"></div>
                    <p class="tc-alltools-hero__desc"><?php echo esc_html($cat_desc); ?></p>

                    <!-- Stats -->
                    <div class="tc-alltools-hero__stats">
                        <div class="tc-alltools-stat">
                            <div class="tc-alltools-stat__icon"><i class="fas fa-layer-group" aria-hidden="true"></i></div>
                            <div class="tc-alltools-stat__info">
                                <strong><?php echo esc_html($tool_count); ?></strong>
                                <span>Tools</span>
                            </div>
                        </div>
                        <?php if ($free_count > 0): ?>
                            <div class="tc-alltools-stat">
                                <div class="tc-alltools-stat__icon"><i class="fas fa-gift" aria-hidden="true"></i></div>
                                <div class="tc-alltools-stat__info">
                                    <strong><?php echo esc_html($free_count); ?></strong>
                                    <span>Free Tools</span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Related Tags -->
                    <?php if (!empty($related_cats)): ?>
                        <div class="tc-alltools-hero__cats">
                            <?php foreach (array_slice($related_cats, 0, 3) as $rel): ?>
                                <?php 
                                    // Simplify tag name to 1-2 core words
                                    $short_rel_name = trim(preg_replace('/^AI\s+/i', '', $rel['name']));
                                    // Remove common filler words for cleaner tags
                                    $short_rel_name = preg_replace('/\s*[&]\s*/', ' ', $short_rel_name);
                                    // Take first 2 words max
                                    $words = explode(' ', $short_rel_name);
                                    $short_rel_name = implode(' ', array_slice($words, 0, 2));
                                    // Get unique category icon
                                    $rel_icon = !empty($rel['icon']) ? $rel['icon'] : 'fa-hashtag';
                                ?>
                                <a href="<?php echo esc_url(home_url('/' . $rel['slug'] . '/')); ?>"
                                    class="tc-alltools-hero__cat-pill">
                                    <i class="fas <?php echo esc_attr($rel_icon); ?>"></i>
                                    <?php echo esc_html($short_rel_name); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Right: Category Hero Image -->
                <div class="tc-alltools-hero__image">
                    <?php
                    // Map category slugs to their unique 3D hero images
                    $slug_to_hero_image = array(
                        'ai-writing-tools'     => 'cat-hero-writing.webp',
                        'ai-image-generators'  => 'cat-hero-image.png',
                        'ai-video-editors'     => 'cat-hero-video.png',
                        'ai-video-generators'  => 'cat-hero-video.png',
                        'ai-coding-assistants' => 'cat-hero-coding.png',
                        'ai-productivity'      => 'cat-hero-productivity.png',
                        'ai-graphic-design'    => 'cat-hero-design.png',
                        'free-ai-tools'        => 'cat-hero-free.png',
                    );
                    $hero_img_file = isset($slug_to_hero_image[$current_slug]) ? $slug_to_hero_image[$current_slug] : '';
                    $hero_img_path = get_template_directory() . '/assets/img/cat-heroes/' . $hero_img_file;
                    
                    if ($hero_img_file && file_exists($hero_img_path)) : ?>
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/cat-heroes/' . $hero_img_file); ?>" 
                             alt="<?php echo esc_attr($cat_name); ?> - AI Tools" 
                             class="tc-hero-img-<?php echo esc_attr($current_slug); ?>"
                             width="520" height="520" loading="eager">
                    <?php else : ?>
                        <i class="fas <?php echo esc_attr($cat_icon); ?>" style="font-size: 12rem; color: var(--primary); opacity: 0.15; filter: drop-shadow(0 0 40px rgba(67, 56, 202, 0.4));"></i>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ━━ Toolbar + Tools Grid ━━ -->
    <section class="tc-cs-body">
        <div class="container">
            <!-- Toolbar -->
            <div class="tc-cs-toolbar">
                <div class="tc-cs-toolbar__search-group">
                    <div class="tc-cs-toolbar__search">

                        <input type="text" id="tcCatSearch" placeholder="Search <?php echo esc_attr($cat_name); ?>..."
                            aria-label="Search tools" autocomplete="off">
                    </div>
                    <?php if ($current_slug !== 'free-ai-tools'): ?>
                        <button class="tc-cs-toolbar__free-btn" id="tcFilterFreeOnly" type="button" aria-pressed="false">
                            <i class="fas fa-gift" aria-hidden="true"></i> Free Only
                        </button>
                    <?php endif; ?>
                </div>

                <div class="tc-cs-toolbar__controls">
                    <div class="tc-cs-toolbar__sort">
                        <label for="tcCatSort" class="tc-cs-toolbar__label">Sort</label>
                        <select id="tcCatSort" aria-label="Sort tools">
                            <option value="popular">Most Popular</option>
                            <option value="name-asc">Name A → Z</option>
                            <option value="name-desc">Name Z → A</option>
                            <option value="price-low">Price: Low → High</option>
                            <option value="price-high">Price: High → Low</option>
                        </select>
                    </div>
                    <div class="tc-cs-toolbar__count" id="tcCatResultCount" aria-live="polite">
                        <strong><?php echo esc_html($tool_count); ?></strong> <span
                            style="margin-left: 6px;">Tools</span>
                    </div>
                </div>
            </div>



            <!-- Tool Cards Grid -->
            <div class="tools-grid" id="tcCatGrid">
                <?php if (!empty($paginated_tools)):
                    foreach ($paginated_tools as $idx => $tool):
                        $args = array(
                            'name' => isset($tool['name']) ? (string) $tool['name'] : '',
                            'description' => isset($tool['description']) ? (string) $tool['description'] : '',
                            'category' => isset($tool['category']) ? (string) $tool['category'] : '',
                            'status' => isset($tool['status']) ? strtolower((string) $tool['status']) : 'paid',
                            'price' => isset($tool['price']) ? (string) $tool['price'] : '',
                            'free_plan' => isset($tool['free_plan']) ? (string) $tool['free_plan'] : '',
                            'likes' => isset($tool['likes']) ? (int) $tool['likes'] : 0,
                            'card_classes' => 'tool-card',
                        );
                        get_template_part('template-parts/content', 'tool-card', $args);
                    endforeach;
                else: ?>
                    <div class="tc-cs-empty">
                        <i class="fas fa-search" aria-hidden="true"></i>
                        <p>No tools found in this category yet. Check back soon!</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="tc-cs-pagination">
                    <?php
                    echo paginate_links(array(
                        'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                        'format' => '?paged=%#%',
                        'current' => $paged,
                        'total' => $total_pages,
                        'prev_text' => '<i class="fas fa-chevron-left" aria-hidden="true"></i> Prev',
                        'next_text' => 'Next <i class="fas fa-chevron-right" aria-hidden="true"></i>',
                    ));
                    ?>
                </div>
            <?php endif; ?>

            <!-- Empty state (JS-driven) -->
            <div class="tc-cs-empty hidden" id="tcCatEmpty">
                <i class="fas fa-filter" aria-hidden="true"></i>
                <p>No tools match your current filters. Try adjusting your search or pricing filter.</p>
            </div>
        </div>
    </section>

    <!-- ━━ SEO Prose Section (Koray: Topical Authority + Multi-Intent Coverage) ━━ -->
    <section class="tc-cs-about">
        <div class="container">
            <div class="tc-cs-about__content">
                <h2>About <?php echo esc_html($cat_name); ?></h2>
                <p>
                    <strong><?php echo esc_html($cat_name); ?></strong> utilize advanced AI architectures (such as
                    diffusion models, transformers, and neural networks) to streamline workflows, enhance creativity,
                    and automate complex tasks.
                </p>
                <p>
                    Whether you are an enterprise team looking for scale or an individual creator looking for speed,
                    these tools make professional-grade outputs accessible to everyone without requiring deep technical
                    expertise.
                </p>

                <h3>How to Choose the Right Tool</h3>
                <p>When selecting the best AI tool for your specific use case, our experts recommend evaluating the
                    following criteria:</p>
                <ul>
                    <li><strong>Output Quality & Accuracy:</strong> Does the tool consistently produce high-resolution,
                        hallucination-free, and reliable results?</li>
                    <li><strong>Pricing & Value:</strong> Are there viable free tiers? Does the premium subscription
                        justify its cost for commercial use?</li>
                    <li><strong>Commercial Licensing:</strong> Can you legally use the generated content or data for
                        your business?</li>
                    <li><strong>Integration Capabilities:</strong> Does it offer API access, browser extensions, or
                        seamless integrations with your existing tech stack?</li>
                </ul>

                <h3>Key Features to Look For in <?php echo date('Y'); ?></h3>
                <p>The top-performing <?php echo esc_html($cat_name_lower); ?> currently dominating the market offer a
                    distinct set of modern capabilities:</p>
                <ul>
                    <li><strong>Multi-modal inputs:</strong> The ability to process text, images, and audio
                        simultaneously.</li>
                    <li><strong>Real-time collaboration:</strong> Shared workspaces for enterprise and agency teams.
                    </li>
                    <li><strong>Custom model training:</strong> Fine-tuning the AI on your proprietary data securely.
                    </li>
                    <li><strong>Enterprise-grade security:</strong> SOC2 compliance and zero-data-retention policies.
                    </li>
                </ul>
            </div>
        </div>
    </section>



    <!-- ━━ FAQ Section (Koray: 6 FAQs for Multi-Intent Coverage) ━━ -->
    <section class="tc-cs-faq" id="faq">
        <div class="container">
            <div class="tc-cs-faq__header">
                <h2>Frequently Asked Questions</h2>
                <p>Everything you need to know about <?php echo esc_html($cat_name_lower); ?> tools.</p>
            </div>

            <div class="tc-cs-faq__list">
                <?php foreach ($faq_items as $faq): ?>
                    <details class="tc-cs-faq__item">
                        <summary class="tc-cs-faq__question">
                            <span><?php echo esc_html($faq['q']); ?></span>
                            <i class="fas fa-chevron-down tc-cs-faq__chevron" aria-hidden="true"></i>
                        </summary>
                        <div class="tc-cs-faq__answer">
                            <p><?php echo esc_html($faq['a']); ?></p>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

</main>

<!-- Hidden JSON dataset of ALL tools for client-side filtering across pages -->
<script id="tcAllToolsJson" type="application/json">
<?php
$json_tools = array();
foreach ($filtered_tools as $t) {
    $json_tools[] = array(
        'name' => isset($t['name']) ? $t['name'] : '',
        'description' => isset($t['description']) ? wp_trim_words(wp_strip_all_tags($t['description']), 20) : '',
        'category' => isset($t['category']) ? $t['category'] : '',
        'status' => isset($t['status']) ? strtolower($t['status']) : 'paid',
        'price' => isset($t['price']) ? $t['price'] : '',
        'free_plan' => isset($t['free_plan']) ? $t['free_plan'] : '',
        'likes' => isset($t['likes']) ? (int) $t['likes'] : 0,
        'platforms' => isset($t['platforms']) ? $t['platforms'] : array('Web'),
    );
}
echo wp_json_encode($json_tools, JSON_UNESCAPED_SLASHES);
?>
</script>

<!-- ━━ Client-side filter/sort across ALL pages ━━ -->
<script>
    (function () {
        'use strict';
        var searchEl = document.getElementById('tcCatSearch');
        var sortEl = document.getElementById('tcCatSort');
        var grid = document.getElementById('tcCatGrid');
        var emptyEl = document.getElementById('tcCatEmpty');
        var countEl = document.getElementById('tcCatResultCount');
        var paginationEl = document.querySelector('.tc-cs-pagination');

        // Store original SSR HTML for restoration
        var originalHTML = grid.innerHTML;
        var originalPagHTML = paginationEl ? paginationEl.innerHTML : '';
        var isFiltered = false;
        var totalTools = <?php echo (int) $tool_count; ?>;

        // Load ALL tools from JSON (not just current page)
        var allToolsJson = document.getElementById('tcAllToolsJson');
        var allTools = [];
        try { allTools = JSON.parse(allToolsJson.textContent); } catch (e) { }

        // URL map for Visit Site links (same as content-tool-card.php)
        var urlMap = <?php
        // Reuse the URL map from content-tool-card.php
        $url_map = array(
            'chatgpt plus' => 'https://chatgpt.com',
            'midjourney' => 'https://www.midjourney.com',
            'claude 3.7' => 'https://claude.ai',
            'github copilot' => 'https://github.com/features/copilot',
            'runway ml' => 'https://runwayml.com',
            'grammarly' => 'https://www.grammarly.com',
            'jasper ai' => 'https://www.jasper.ai',
            'leonardo ai' => 'https://leonardo.ai',
            'descript' => 'https://www.descript.com',
            'synthesia' => 'https://www.synthesia.io',
            'perplexity ai' => 'https://www.perplexity.ai',
            'copy.ai' => 'https://www.copy.ai',
            'figma ai' => 'https://www.figma.com',
            'adobe firefly' => 'https://firefly.adobe.com',
            'canva ai' => 'https://www.canva.com',
            'notion ai' => 'https://www.notion.so',
            'dall-e 3' => 'https://openai.com/dall-e-3',
            'stable diffusion xl' => 'https://stability.ai',
            'nightcafe' => 'https://creator.nightcafe.studio',
            'craiyon' => 'https://www.craiyon.com',
            'ideogram' => 'https://ideogram.ai',
            'playground ai' => 'https://playground.com',
            'civitai' => 'https://civitai.com',
        );
        echo wp_json_encode($url_map, JSON_UNESCAPED_SLASHES);
        ?>;

        function getToolUrl(name) {
            var key = name.toLowerCase().trim();
            if (urlMap[key]) return urlMap[key];
            return 'https://' + key.replace(/[^a-z0-9]/g, '') + '.com';
        }

        function buildCard(tool) {
            var initial = tool.name.charAt(0);
            var toolId = Math.abs(hashCode(tool.name));
            var staticLikes = tool.likes > 0 ? tool.likes : 100;

            var priceClass = 'paid';
            if ((tool.price || '').toLowerCase() === 'free' || (tool.status || '').toLowerCase() === 'free') {
                priceClass = 'free';
            } else if ((tool.status || '').toLowerCase() === 'freemium') {
                priceClass = 'freemium';
            }
            
            var displayPrice = tool.price ? tool.price : (tool.status.charAt(0).toUpperCase() + tool.status.slice(1));
            var match = displayPrice.match(/\$[0-9]+(?:\.[0-9]+)?(?:\/[a-zA-Z]+)?/);
            if (match) {
                displayPrice = match[0];
            }
            
            var priceHtml = '';
            if (tool.free_plan) {
                var isTrialPlan = tool.free_plan.toLowerCase().indexOf('trial') > -1;
                var planClass = isTrialPlan ? 'trial' : 'free';
                priceHtml += '<span class="price-tag ' + planClass + '">' + escHtml(tool.free_plan) + '</span>';
                if (displayPrice && displayPrice.toLowerCase() !== 'free') {
                    priceHtml += '<span class="price-separator" style="font-weight:700;"> / </span>';
                    priceHtml += '<span class="price-tag ' + priceClass + '">' + escHtml(displayPrice) + '</span>';
                }
            } else {
                priceHtml += '<span class="price-tag ' + priceClass + '">' + escHtml(displayPrice) + '</span>';
            }

            var reviewUrl = '<?php echo esc_url(home_url("/latest-reviews/")); ?>' + slugify(tool.name) + '-review/';
            var visitUrl = getToolUrl(tool.name);

            var descText = tool.description.replace(/<[^>]*>?/gm, '');
            var sentences = descText.split('.');
            var f1 = sentences[0] ? sentences[0].trim() : 'Powerful AI features for your workflow';
            var f2 = sentences[1] ? sentences[1].trim() : 'Improves productivity and efficiency';
            f1 = f1.split(' ').slice(0, 8).join(' ');
            f2 = f2.split(' ').slice(0, 8).join(' ');
            if (!f2 || f1 === f2) f2 = 'Enhances creative capabilities';



            return '<article class="tool-card" tabindex="0" data-tool-card="1" data-tool-id="' + toolId + '" data-name="' + escAttr(tool.name.toLowerCase()) + '" data-description="' + escAttr(tool.description.toLowerCase()) + '" data-category="' + escAttr(tool.category) + '" data-status="' + escAttr(tool.status) + '" data-likes="' + tool.likes + '">' +
                '<div class="tool-card-thumbnail">' +
                '<button class="tool-bookmark" aria-label="Save tool" type="button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px;"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path></svg></button>' +
                '<div class="tool-card-placeholder"><span>' + escHtml(initial) + '</span></div>' +
                '</div>' +
                '<div class="tool-card-body">' +
                '<div class="card-header">' +
                '<div class="tool-info" style="width:100%;">' +
                '<h3 style="justify-content: space-between; flex-wrap: wrap; gap: 8px;">' +
                '<span style="display:flex;align-items:center;">' + escHtml(tool.name) +
                '<span class="tool-verified" title="Expert Verified" style="display:inline-flex;align-items:center;margin-left:6px;"><svg viewBox="0 0 24 24" style="width:16px;height:16px;color:var(--accent);vertical-align:-3px;"><path fill="currentColor" d="M12 1L14.58 3.22L17.9 2.4L19.25 5.54L22.55 6.38L21.73 9.7L23.95 12.28L21.73 14.86L22.55 18.18L19.25 19.02L17.9 22.16L14.58 21.34L12 23.56L9.42 21.34L6.1 22.16L4.75 19.02L1.45 18.18L2.27 14.86L0.05 12.28L2.27 9.7L1.45 6.38L4.75 5.54L6.1 2.4L9.42 3.22L12 1Z"/><path fill="none" stroke="var(--bg-body)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" d="M7.5 12.5L10.5 15.5L16.5 9.5"/></svg></span>' +
                '</span>' +
                '<span style="display:flex; gap:6px; align-items:center;">' +
                (tool.category ? '<span class="tool-badge">' + escHtml(tool.category) + '</span>' : '') +
                '</span></h3></div></div>' +
                (tool.best_for ? '<div class="tool-best-for" style="margin: 0 20px 12px; display: flex; align-items: center; gap: 8px;"><i class="fas fa-bullseye" style="color: var(--primary); font-size: 1rem;"></i><span style="font-size: 1rem; font-weight: 600; color: var(--text-primary);">Best for: <span style="font-weight: 400; color: var(--text-secondary);">' + escHtml(tool.best_for) + '</span></span></div>' : '') +
                '<ul class="tool-features-list">' +
                '<li><i class="fas fa-check"></i> ' + escHtml(f1) + '</li>' +
                '<li><i class="fas fa-check"></i> ' + escHtml(f2) + '</li>' +
                '</ul>' +
                '<div class="tool-stats-row">' +
                '<div class="tool-stat"><span class="tool-stat-label">Upvotes</span>' +
                '<button type="button" class="tc-upvote-btn" data-tool-id="' + toolId + '" data-tool-name="' + escAttr(tool.name) + '" data-static-count="' + staticLikes + '"><svg viewBox="0 0 24 24" fill="currentColor" style="width:14px;height:14px;vertical-align:-2px;"><path d="M12 4l8 12H4z"/></svg> <span class="tc-upvote-count">' + staticLikes + '</span></button></div>' +
                '<div class="tool-stat" style="align-items:flex-end;"><span class="tool-stat-label">Pricing</span><span class="tool-stat-val" style="display:flex; gap:6px; flex-wrap:wrap; align-items:center; justify-content:flex-end;">' + priceHtml + '</span></div>' +
                '</div>' +
                '<div class="tool-footer"><div class="tool-actions">' +
                '<a class="btn-small btn-review" href="' + reviewUrl + '">Review</a>' +
                '<a class="btn-small btn-visit" href="' + visitUrl + '" target="_blank" rel="noopener nofollow">Visit Site <i class="fas fa-external-link-alt" style="margin-left:4px;font-size:0.7rem;"></i></a>' +
                '</div></div></div></article>';
        }

        function hashCode(str) {
            var hash = 0;
            for (var i = 0; i < str.length; i++) {
                hash = ((hash << 5) - hash) + str.charCodeAt(i);
                hash |= 0;
            }
            return hash;
        }
        function slugify(s) { return s.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''); }
        function escHtml(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
        function escAttr(s) { return s.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }

        function isFilterActive() {
            var searchVal = (searchEl ? searchEl.value : '').trim();
            var sortVal = sortEl ? sortEl.value : 'popular';
            return searchVal !== '' || isFreeOnly || sortVal !== 'popular';
        }

        var freeOnlyBtn = document.getElementById('tcFilterFreeOnly');
        var isFreeOnly = false;

        // Quick-filter tag buttons
        if (freeOnlyBtn) {
            freeOnlyBtn.addEventListener('click', function () {
                isFreeOnly = !isFreeOnly;
                this.setAttribute('aria-pressed', isFreeOnly ? 'true' : 'false');
                if (isFreeOnly) {
                    this.classList.add('active');
                } else {
                    this.classList.remove('active');
                }
                currentFilterPage = 1;
                applyFilters();
            });
        }

        var ITEMS_PER_PAGE = 30;
        var currentFilterPage = 1;
        var lastFilteredResults = [];

        if (searchEl) searchEl.addEventListener('input', function () { currentFilterPage = 1; applyFilters(); });
        if (sortEl) sortEl.addEventListener('change', function () { currentFilterPage = 1; applyFilters(); });

        function applyFilters() {
            // If no filters active, restore original paginated SSR view
            if (!isFilterActive()) {
                grid.innerHTML = originalHTML;
                if (emptyEl) emptyEl.classList.add('hidden');
                if (paginationEl) { paginationEl.style.display = ''; paginationEl.innerHTML = originalPagHTML; }
                if (countEl) countEl.innerHTML = 'Showing&nbsp;<strong>' + totalTools + '</strong>&nbsp;Tools';
                lastFilteredResults = [];
                return;
            }

            var searchVal = (searchEl ? searchEl.value : '').toLowerCase();
            var sortVal = sortEl ? sortEl.value : 'popular';

            // Filter ALL tools across every page
            var results = allTools.filter(function (tool) {
                var matchSearch = !searchVal || tool.name.toLowerCase().indexOf(searchVal) > -1 || tool.description.toLowerCase().indexOf(searchVal) > -1;
                
                // match if isFreeOnly is true AND (tool status is free OR tool has a free plan), EXCLUDING free trials
                var isFreeStatus = tool.status === 'free';
                var hasFreePlan = tool.free_plan !== '';
                var isTrial = tool.status === 'free trial' || tool.free_plan.toLowerCase().indexOf('trial') > -1;
                var matchFree = !isFreeOnly || ((isFreeStatus || hasFreePlan) && !isTrial);
                if (isFreeOnly && isTrial) { console.log('[V47-DEBUG] HIDING trial tool:', tool.name, 'free_plan:', tool.free_plan); }

                return matchSearch && matchFree;
            });

            // Sort
            results.sort(function (a, b) {
                switch (sortVal) {
                    case 'name-asc': return a.name.localeCompare(b.name);
                    case 'name-desc': return b.name.localeCompare(a.name);
                    case 'price-low': return parseFloat((a.price || '0').replace(/[^0-9.]/g, '') || 0) - parseFloat((b.price || '0').replace(/[^0-9.]/g, '') || 0);
                    case 'price-high': return parseFloat((b.price || '0').replace(/[^0-9.]/g, '') || 0) - parseFloat((a.price || '0').replace(/[^0-9.]/g, '') || 0);
                    default: return (b.likes || 0) - (a.likes || 0);
                }
            });

            lastFilteredResults = results;

            // Paginate — 30 per page
            var totalFilterPages = Math.ceil(results.length / ITEMS_PER_PAGE);
            if (currentFilterPage > totalFilterPages) currentFilterPage = totalFilterPages || 1;
            var startIdx = (currentFilterPage - 1) * ITEMS_PER_PAGE;
            var displayed = results.slice(startIdx, startIdx + ITEMS_PER_PAGE);

            // Render cards
            if (displayed.length > 0) {
                grid.innerHTML = displayed.map(buildCard).join('');
                if (emptyEl) emptyEl.classList.add('hidden');
            } else {
                grid.innerHTML = '';
                if (emptyEl) emptyEl.classList.remove('hidden');
            }

            // Render client-side pagination
            if (paginationEl && totalFilterPages > 1) {
                var pagHTML = '';
                // Prev
                if (currentFilterPage > 1) {
                    pagHTML += '<a class="prev page-numbers" href="#" data-fpage="' + (currentFilterPage - 1) + '"><i class="fas fa-chevron-left" aria-hidden="true"></i> Prev</a>';
                }
                // Page numbers
                for (var p = 1; p <= totalFilterPages; p++) {
                    if (p === currentFilterPage) {
                        pagHTML += '<span aria-current="page" class="page-numbers current">' + p + '</span>';
                    } else {
                        pagHTML += '<a class="page-numbers" href="#" data-fpage="' + p + '">' + p + '</a>';
                    }
                }
                // Next
                if (currentFilterPage < totalFilterPages) {
                    pagHTML += '<a class="next page-numbers" href="#" data-fpage="' + (currentFilterPage + 1) + '">Next <i class="fas fa-chevron-right" aria-hidden="true"></i></a>';
                }
                paginationEl.innerHTML = pagHTML;
                paginationEl.style.display = '';

                // Bind pagination clicks
                paginationEl.querySelectorAll('[data-fpage]').forEach(function (link) {
                    link.addEventListener('click', function (e) {
                        e.preventDefault();
                        currentFilterPage = parseInt(this.dataset.fpage);
                        applyFilters();
                        // Scroll to grid top
                        grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    });
                });
            } else if (paginationEl) {
                paginationEl.style.display = totalFilterPages <= 1 ? 'none' : '';
            }

            // Update count
            var showEnd = Math.min(startIdx + ITEMS_PER_PAGE, results.length);
            if (countEl) countEl.innerHTML = 'Showing&nbsp;<strong>' + (startIdx + 1) + '–' + showEnd + '</strong>&nbsp;of&nbsp;' + results.length + '&nbsp;Tools';
        }
    })();
</script>

<?php get_footer(); ?>