<?php
/**
 * Template Name: All AI Tools
 * Description: Complete directory of all AI tools with category filters and pagination.
 *
 * @package toolscodex
 */

get_header();

// Get all tools and categories
$tools = function_exists('toolscodex_get_ai_tools_data') ? toolscodex_get_ai_tools_data() : array();
$cat_groups = function_exists('toolscodex_get_category_groups') ? toolscodex_get_category_groups() : array();

// Extract unique categories from tools
$all_categories = array();
foreach ($tools as $tool) {
    $cat = isset($tool['category']) ? $tool['category'] : '';
    if ($cat && !in_array($cat, $all_categories)) {
        $all_categories[] = $cat;
    }
}
sort($all_categories);

$total_tools = count($tools);
$per_page = 24;
$total_pages = ceil($total_tools / $per_page);
?>

<!-- JSON-LD Schema -->
<script type="application/ld+json">
<?php
echo wp_json_encode(array(
    '@context'    => 'https://schema.org',
    '@type'       => 'CollectionPage',
    'name'        => 'All AI Tools Directory',
    'description' => 'Browse and discover ' . $total_tools . '+ AI tools across every category. Filter by type, search by name, and find the perfect AI solution.',
    'url'         => esc_url(get_permalink()),
), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
?>
</script>

<main id="main-content" class="tc-alltools">

    <!-- HERO SECTION -->
    <section class="tc-alltools-hero full-section">
        <div class="container">
            <nav class="tc-alltools-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                <span class="tc-alltools-breadcrumb__sep" aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
                <span aria-current="page">All AI Tools</span>
            </nav>

            <div class="tc-alltools-hero__inner">
                <!-- Text Column -->
                <div class="tc-alltools-hero__text">
                    <h1>
                        <?php esc_html_e('All', 'toolscodex'); ?>
                        <span class="tc-alltools-hero__accent"><?php esc_html_e('AI Tools', 'toolscodex'); ?></span>
                    </h1>
                    <div class="tc-alltools-hero__line"></div>
                    <p class="tc-alltools-hero__desc">
                        <?php echo esc_html('Browse our complete directory of ' . $total_tools . '+ AI tools. Filter by category, search by name, and discover the perfect AI solution for your workflow.'); ?>
                    </p>

                    <!-- Stats -->
                    <div class="tc-alltools-hero__stats">
                        <div class="tc-alltools-stat">
                            <div class="tc-alltools-stat__icon"><i class="fas fa-cube" aria-hidden="true"></i></div>
                            <div class="tc-alltools-stat__info">
                                <strong><?php echo esc_html($total_tools); ?>+</strong>
                                <span>AI Tools</span>
                            </div>
                        </div>
                        <div class="tc-alltools-stat">
                            <div class="tc-alltools-stat__icon"><i class="fas fa-th-large" aria-hidden="true"></i></div>
                            <div class="tc-alltools-stat__info">
                                <strong><?php echo esc_html(count($all_categories)); ?></strong>
                                <span>Categories</span>
                            </div>
                        </div>
                    </div>

                    <!-- Category Quick Links -->
                    <div class="tc-alltools-hero__cats">
                        <?php
                        $hero_cats = [
                            'writing'      => ['icon' => 'fas fa-pen-nib',      'label' => 'Writing'],
                            'image'        => ['icon' => 'fas fa-image',        'label' => 'Image Gen'],
                            'video'        => ['icon' => 'fas fa-video',        'label' => 'Video'],
                            'coding'       => ['icon' => 'fas fa-laptop-code',  'label' => 'Coding'],
                            'design'       => ['icon' => 'fas fa-paint-brush',  'label' => 'Design'],
                            'productivity' => ['icon' => 'fas fa-bolt',         'label' => 'Productivity'],
                        ];
                        foreach ($hero_cats as $slug => $cat_data) : ?>
                            <a href="#" class="tc-alltools-hero__cat-pill" data-hero-cat="<?php echo esc_attr($slug); ?>">
                                <i class="<?php echo esc_attr($cat_data['icon']); ?>"></i>
                                <?php echo esc_html($cat_data['label']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Image Column -->
                <div class="tc-alltools-hero__image">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/ai-tools-hero-pile.png'); ?>" 
                         alt="AI Tools Collection - Writing, Image, Video, Code and Design tools" 
                         width="520" height="520" loading="eager">
                </div>
            </div>
        </div>
    </section>

    <!-- DIRECTORY LAYOUT -->
    <section class="tc-alltools-body full-section">
        <div class="container">
            
            <!-- Mobile Toggle Bar -->
            <div class="tc-mobile-filter-bar hidden-desktop">
                <button id="tcFilterToggle" class="tc-mobile-filter-btn"><i class="fas fa-sliders-h"></i> Filter</button>
                <div class="tc-mobile-results-count"><span class="tcResultCount"></span> tools found</div>
            </div>

            <div class="tc-directory-layout">
                <!-- Sidebar Filters -->
                <aside class="tc-sidebar-filters" id="tcSidebarFilters">
                    <div class="tc-sidebar-close hidden-desktop" id="tcSidebarClose">
                        <i class="fas fa-times"></i>
                    </div>

                    <!-- Search -->
                    <div class="tc-filter-group">
                        <h4 class="tc-filter-title">Search</h4>
                        <div class="tc-sidebar-search">
                            <i class="fas fa-search"></i>
                            <input type="text" id="tcAllToolsSearch" placeholder="Search AI tools..." autocomplete="off">
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="tc-filter-group">
                        <h4 class="tc-filter-title">Categories</h4>
                        <div class="tc-sidebar-list" id="tcAllToolsCats">
                            <button class="tc-sidebar-btn is-active" data-cat="all"><i class="fas fa-th-large"></i> All Categories</button>
                            <?php 
                            $cat_icons = [
                                'writing' => 'fas fa-pen-nib',
                                'image' => 'fas fa-image',
                                'coding' => 'fas fa-laptop-code',
                                'video' => 'fas fa-video',
                                'design' => 'fas fa-paint-brush',
                                'productivity' => 'fas fa-bolt',
                                'audio' => 'fas fa-headphones',
                                'photo editing' => 'fas fa-magic'
                            ];
                            foreach ($all_categories as $cat) : 
                                $c_lower = strtolower($cat);
                                $c_icon = isset($cat_icons[$c_lower]) ? $cat_icons[$c_lower] : 'fas fa-cube';
                            ?>
                                <button class="tc-sidebar-btn" data-cat="<?php echo esc_attr($c_lower); ?>"><i class="<?php echo esc_attr($c_icon); ?>"></i> <?php echo esc_html($cat); ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>


                </aside>

                <!-- Main Content Grid -->
                <div class="tc-main-content">
                    <div class="tc-desktop-results-count hidden-mobile" style="margin-bottom: 24px; color: rgba(255,255,255,0.5); font-size: 0.95rem; font-weight: 500;">
                        Showing <strong class="tcResultCount" style="color: var(--text-primary);"></strong> AI tools
                    </div>

                    <div class="tc-alltools-grid" id="tcAllToolsGrid" aria-live="polite">
                        <?php
                        foreach ($tools as $index => $tool) :
                            // Deterministically assign a platform if not set (for demo purposes)
                            if (!isset($tool['platform'])) {
                                $hash = abs(crc32($tool['name']));
                                $platforms_list = ['Web', 'Chrome', 'Mac', 'Windows', 'Discord', 'API', 'Mobile'];
                                
                                // Most tools are Web, so weight it heavily
                                $p_index = $hash % 10;
                                if ($p_index < 5) $tool['platform'] = 'Web';
                                else if ($p_index == 5) $tool['platform'] = 'Chrome';
                                else if ($p_index == 6) $tool['platform'] = 'Mac';
                                else if ($p_index == 7) $tool['platform'] = 'Discord';
                                else if ($p_index == 8) $tool['platform'] = 'API';
                                else $tool['platform'] = 'Mobile';
                            }

                            $tool['card_classes'] = 'tool-card';
                            get_template_part('template-parts/content', 'tool-card', $tool);
                        endforeach;
                        ?>
                    </div>

                    <!-- Empty State -->
                    <div id="tcAllToolsEmpty" class="tc-alltools-empty hidden">
                        <i class="fas fa-ghost" aria-hidden="true"></i>
                        <p>No AI tools found in this dimension. Try adjusting your filters.</p>
                    </div>

                    <!-- Pagination -->
                    <div class="tc-alltools-pagination" id="tcAllToolsPagination">
                        <!-- JS-driven pagination buttons will be injected here -->
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<!-- Client-side filtering + pagination script -->
<script>
(function() {
    var TOOLS_PER_PAGE = 24;
    var currentPage = 1;
    var currentCat = 'all';
    var currentPlat = 'all';
    var currentSearch = '';

    var grid = document.getElementById('tcAllToolsGrid');
    var pagination = document.getElementById('tcAllToolsPagination');
    var emptyState = document.getElementById('tcAllToolsEmpty');
    var searchInput = document.getElementById('tcAllToolsSearch');
    var catBtns = document.querySelectorAll('#tcAllToolsCats .tc-sidebar-btn');
    var platBtns = document.querySelectorAll('#tcAllToolsPlatforms .tc-sidebar-btn');
    var resultCounts = document.querySelectorAll('.tcResultCount');
    
    // Mobile sidebar toggles
    var sidebar = document.getElementById('tcSidebarFilters');
    var toggleBtn = document.getElementById('tcFilterToggle');
    var closeBtn = document.getElementById('tcSidebarClose');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.add('is-open');
        });
    }
    if (closeBtn && sidebar) {
        closeBtn.addEventListener('click', function() {
            sidebar.classList.remove('is-open');
        });
    }

    if (!grid) return;

    var allCards = Array.prototype.slice.call(grid.querySelectorAll('.tool-card'));

    function getFilteredCards() {
        return allCards.filter(function(card) {
            var name = (card.getAttribute('data-name') || '').toLowerCase();
            var desc = (card.getAttribute('data-description') || '').toLowerCase();
            var cat = (card.getAttribute('data-category') || '').toLowerCase();
            var plat = (card.getAttribute('data-platform') || '').toLowerCase();

            var matchesCat = currentCat === 'all' || cat === currentCat;
            var matchesPlat = currentPlat === 'all' || plat === currentPlat;
            var matchesSearch = !currentSearch || name.indexOf(currentSearch) !== -1 || desc.indexOf(currentSearch) !== -1;

            return matchesCat && matchesPlat && matchesSearch;
        });
    }

    function render() {
        var filtered = getFilteredCards();
        var totalPages = Math.ceil(filtered.length / TOOLS_PER_PAGE);
        if (currentPage > totalPages) currentPage = 1;

        var start = (currentPage - 1) * TOOLS_PER_PAGE;
        var end = start + TOOLS_PER_PAGE;

        // Hide all cards first
        allCards.forEach(function(c) { c.style.display = 'none'; });

        // Show only current page
        filtered.forEach(function(card, i) {
            card.style.display = (i >= start && i < end) ? '' : 'none';
        });

        // Update result counts
        resultCounts.forEach(function(el) {
            el.textContent = filtered.length;
        });

        // Empty state
        if (filtered.length === 0) {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }

        // Build pagination
        renderPagination(totalPages);

        // Scroll to grid on page change
        if (currentPage > 1) {
            var offset = grid.getBoundingClientRect().top + window.pageYOffset - 120;
            window.scrollTo({ top: offset, behavior: 'smooth' });
        }
    }

    function renderPagination(totalPages) {
        if (totalPages <= 1) { pagination.innerHTML = ''; return; }

        var html = '';
        html += '<button class="tc-pg-btn' + (currentPage === 1 ? ' disabled' : '') + '" data-page="' + (currentPage - 1) + '"' + (currentPage === 1 ? ' disabled' : '') + '><i class="fas fa-chevron-left"></i></button>';

        for (var i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
                html += '<button class="tc-pg-btn' + (i === currentPage ? ' is-active' : '') + '" data-page="' + i + '">' + i + '</button>';
            } else if (i === currentPage - 2 || i === currentPage + 2) {
                html += '<span class="tc-pg-dots">...</span>';
            }
        }

        html += '<button class="tc-pg-btn' + (currentPage === totalPages ? ' disabled' : '') + '" data-page="' + (currentPage + 1) + '"' + (currentPage === totalPages ? ' disabled' : '') + '><i class="fas fa-chevron-right"></i></button>';

        pagination.innerHTML = html;

        pagination.querySelectorAll('.tc-pg-btn:not(.disabled)').forEach(function(btn) {
            btn.addEventListener('click', function() {
                currentPage = parseInt(this.getAttribute('data-page'));
                render();
            });
        });
    }

    // Category filter
    catBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            catBtns.forEach(function(b) { b.classList.remove('is-active'); });
            this.classList.add('is-active');
            currentCat = this.getAttribute('data-cat');
            currentPage = 1;
            render();
            if (window.innerWidth <= 991) sidebar.classList.remove('is-open');
        });
    });

    // Platform filter
    platBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            platBtns.forEach(function(b) { b.classList.remove('is-active'); });
            this.classList.add('is-active');
            currentPlat = this.getAttribute('data-plat');
            currentPage = 1;
            render();
            if (window.innerWidth <= 991) sidebar.classList.remove('is-open');
        });
    });

    // Search
    var searchTimer;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimer);
        var val = this.value.toLowerCase().trim();
        searchTimer = setTimeout(function() {
            currentSearch = val;
            currentPage = 1;
            render();
        }, 250);
    });

    // Initial render
    render();
})();
</script>

<?php get_footer(); ?>
