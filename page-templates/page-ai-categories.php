<?php
/**
 * Template Name: AI Categories
 * Description: All AI tool categories overview page.
 *
 * @package toolscodex
 */
get_header();

// Get category data from functions.php
$tc_cat_groups = function_exists('toolscodex_get_category_groups') ? toolscodex_get_category_groups() : array();

// Count totals for the hero stats
$total_categories = 0;
$total_tools = 0;
foreach ($tc_cat_groups as $group) {
    if (!empty($group['categories'])) {
        foreach ($group['categories'] as $cat) {
            $total_categories++;
            $total_tools += isset($cat['count']) ? (int) $cat['count'] : 0;
        }
    }
}
?>

<!-- JSON-LD: CollectionPage + ItemList for category SEO -->
<script type="application/ld+json">
<?php
$ld_items = array();
$position = 1;
foreach ($tc_cat_groups as $group) {
    if (!empty($group['categories'])) {
        foreach ($group['categories'] as $cat) {
            $ld_items[] = array(
                '@type'    => 'ListItem',
                'position' => $position,
                'item'     => array(
                    '@type' => 'CollectionPage',
                    'name'  => $cat['name'],
                    'url'   => esc_url(home_url('/' . $cat['slug'] . '/')),
                ),
            );
            $position++;
        }
    }
}

$ld = array(
    '@context'   => 'https://schema.org',
    '@type'      => 'CollectionPage',
    'name'       => 'All AI Tool Categories',
    'description'=> 'Browse all AI tool categories to discover the best artificial intelligence software organized by use case.',
    'url'        => esc_url(get_permalink()),
    'isPartOf'   => array('@id' => esc_url(home_url('/#website'))),
    'mainEntity' => array(
        '@type'           => 'ItemList',
        'itemListElement' => $ld_items,
    ),
);
echo wp_json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
?>
</script>

<main id="main-content">
    <!-- Hero Section -->
    <section class="tc-catpage-hero full-section" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/img/ai-categories-bg.png'); ?>'); background-size: cover; background-position: center; background-repeat: no-repeat;">
        <div class="tc-catpage-hero__overlay"></div>
        <div class="container" style="position: relative; z-index: 2;">
            <!-- Breadcrumb -->
            <nav class="tc-catpage-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                <span class="tc-catpage-breadcrumb__sep" aria-hidden="true">
                    <i class="fas fa-chevron-right"></i>
                </span>
                <span aria-current="page">AI Categories</span>
            </nav>

            <h1>
                <?php esc_html_e('Browse All', 'toolscodex'); ?>
                <span class="tc-catpage-hero__accent"><?php esc_html_e('AI Categories', 'toolscodex'); ?></span>
            </h1>
            <p class="tc-catpage-hero__desc">
                <?php esc_html_e('Explore every AI tool category in one place. From writing assistants to video generators, find the perfect category for your workflow and discover top-rated tools tested by our expert panel.', 'toolscodex'); ?>
            </p>

            <!-- Stats pills -->
            <div class="tc-catpage-hero__stats">
                <div class="tc-catpage-stat">
                    <div class="tc-catpage-stat__icon"><i class="fas fa-layer-group" aria-hidden="true"></i></div>
                    <div class="tc-catpage-stat__info">
                        <strong><?php echo esc_html($total_categories); ?></strong>
                        <span>Categories</span>
                    </div>
                </div>
                <div class="tc-catpage-stat">
                    <div class="tc-catpage-stat__icon"><i class="fas fa-cube" aria-hidden="true"></i></div>
                    <div class="tc-catpage-stat__info">
                        <strong><?php echo esc_html(number_format($total_tools)); ?>+</strong>
                        <span>Tools Listed</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Groups -->
    <section class="tc-catpage-body full-section">
        <div class="container">
            <?php if (!empty($tc_cat_groups)): ?>
                <?php foreach ($tc_cat_groups as $gindex => $group):
                    $group_name  = isset($group['name']) ? $group['name'] : '';
                    $group_icon  = isset($group['icon']) ? $group['icon'] : 'fa-folder';
                    $group_accent = isset($group['accent']) ? $group['accent'] : 'var(--primary)';
                    $categories  = isset($group['categories']) ? $group['categories'] : array();
                ?>
                    <div class="tc-catpage-group" style="--group-accent: <?php echo esc_attr($group_accent); ?>;">
                        <div class="tc-catpage-group__header">
                            <div class="tc-catpage-group__icon" aria-hidden="true">
                                <i class="fas <?php echo esc_attr($group_icon); ?>"></i>
                            </div>
                            <h2 class="tc-catpage-group__title"><?php echo esc_html($group_name); ?></h2>
                        </div>

                        <div class="tc-catpage-grid">
                            <?php foreach ($categories as $cat):
                                $cat_name  = isset($cat['name']) ? $cat['name'] : '';
                                $cat_slug  = isset($cat['slug']) ? $cat['slug'] : '#';
                                $cat_count = isset($cat['count']) ? (int) $cat['count'] : 0;
                                $cat_icon  = isset($cat['icon']) ? $cat['icon'] : 'fa-puzzle-piece';
                                $cat_desc  = isset($cat['desc']) ? $cat['desc'] : '';
                                $cat_url   = home_url('/' . $cat_slug . '/');
                            ?>
                                <a href="<?php echo esc_url($cat_url); ?>" class="tc-catpage-card" aria-label="<?php echo esc_attr($cat_name . ' — ' . $cat_count . ' tools'); ?>">
                                    <div class="tc-catpage-card__icon" aria-hidden="true">
                                        <i class="fas <?php echo esc_attr($cat_icon); ?>"></i>
                                    </div>
                                    <div class="tc-catpage-card__body">
                                        <h3 class="tc-catpage-card__name"><?php echo esc_html($cat_name); ?></h3>
                                        <?php if ($cat_desc): ?>
                                            <p class="tc-catpage-card__desc"><?php echo esc_html($cat_desc); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="tc-catpage-card__meta">
                                        <span class="tc-catpage-card__count"><?php echo esc_html($cat_count); ?> tools</span>
                                        <span class="tc-catpage-card__arrow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p><?php esc_html_e('No categories found.', 'toolscodex'); ?></p>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php
get_footer();
?>
