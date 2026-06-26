<?php
/**
 * Template Name: In-depth Guides
 *
 * Premium AI Articles hub with semantic topical map categories,
 * large thumbnail cards, and optimized dark-theme design.
 *
 * @package toolscodex
 */

get_header();

$categories = function_exists( 'toolscodex_get_guides_categories' ) ? toolscodex_get_guides_categories() : array();

$total_articles = 0;
$total_categories = count($categories);
foreach ($categories as $cat) {
    $total_articles += count($cat['articles']);
}
?>

<!-- JSON-LD: CollectionPage for SEO -->
<script type="application/ld+json">
<?php
$ld_items = array();
$position = 1;
foreach ($categories as $cat) {
    foreach ($cat['articles'] as $article) {
        $ld_items[] = array(
            '@type'    => 'ListItem',
            'position' => $position,
            'item'     => array(
                '@type' => 'Article',
                'name'  => $article['title'],
                'url'   => esc_url(home_url('/in-depth-guides/' . $article['slug'] . '/')),
            ),
        );
        $position++;
    }
}

$ld = array(
    '@context'   => 'https://schema.org',
    '@type'      => 'CollectionPage',
    'name'       => 'AI Articles & In-Depth Guides',
    'description'=> 'Expert-written AI articles covering prompt engineering, image generation, coding, business, audio, and automation.',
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

<main id="main-content" class="tc-articles" itemscope itemtype="https://schema.org/CollectionPage">

    <!-- HERO SECTION (Two-column with AI chip visual) -->
    <section class="tc-articles-hero full-section">
        <div class="container">
            <div class="tc-articles-hero__grid">
                <div class="tc-articles-hero__content">
                    <!-- Breadcrumb -->
                    <nav class="tc-articles-breadcrumb" aria-label="Breadcrumb">
                        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                        <span class="tc-articles-breadcrumb__sep" aria-hidden="true">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                        <span aria-current="page">AI Articles</span>
                    </nav>

                    <h1>
                        <?php esc_html_e('Expert', 'toolscodex'); ?>
                        <span class="tc-articles-hero__accent"><?php esc_html_e('AI Articles', 'toolscodex'); ?></span>
                    </h1>
                    <p class="tc-articles-hero__desc">
                        <?php esc_html_e('Comprehensive expert tutorials and deep-dive articles mapping the entire workflow of modern AI integrations. From prompt engineering to local model deployment — learn from industry-leading specialists.', 'toolscodex'); ?>
                    </p>

                    <!-- Stats pills -->
                    <div class="tc-articles-hero__stats">
                        <div class="tc-articles-stat">
                            <div class="tc-articles-stat__icon"><i class="fas fa-file-alt" aria-hidden="true"></i></div>
                            <div class="tc-articles-stat__info">
                                <strong><?php echo esc_html($total_articles); ?>+</strong>
                                <span>Articles</span>
                            </div>
                        </div>
                        <div class="tc-articles-stat">
                            <div class="tc-articles-stat__icon"><i class="fas fa-sitemap" aria-hidden="true"></i></div>
                            <div class="tc-articles-stat__info">
                                <strong><?php echo esc_html($total_categories); ?></strong>
                                <span>Topic Maps</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tc-articles-hero__visual">
                    <picture>
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/ai-articles-hero.png?v=2'); ?>"
                            alt="AI Articles — toolscodex Knowledge Hub" width="480" height="480" loading="eager" fetchpriority="high" decoding="async">
                    </picture>
                </div>
            </div>
        </div>
    </section>

    <!-- TOPICAL MAP CATEGORY NAVIGATION -->
    <section class="tc-articles-topics full-section">
        <div class="container">
            <div class="tc-articles-topics__bar">
                <?php foreach ($categories as $ci => $cat) : ?>
                    <a href="#topic-<?php echo esc_attr($cat['slug']); ?>" class="tc-articles-topics__pill" style="--pill-accent: <?php echo esc_attr($cat['accent']); ?>;">
                        <i class="fas <?php echo esc_attr($cat['icon']); ?>" aria-hidden="true"></i>
                        <span><?php echo esc_html($cat['name']); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ARTICLE SECTIONS BY TOPICAL MAP -->
    <?php foreach ($categories as $cat_index => $category) : ?>
    <section class="tc-articles-section full-section" id="topic-<?php echo esc_attr($category['slug']); ?>" aria-label="<?php echo esc_attr($category['name']); ?> articles">
        <div class="container">
            <div class="tc-articles-section__header">
                <div class="tc-articles-section__icon" style="background: <?php echo esc_attr($category['accent_light']); ?>; color: <?php echo esc_attr($category['accent']); ?>;">
                    <i class="fas <?php echo esc_attr($category['icon']); ?>" aria-hidden="true"></i>
                </div>
                <h2><?php echo esc_html($category['name']); ?></h2>
            </div>

            <div class="tc-articles-grid">
                <?php foreach ($category['articles'] as $article) : 
                    // Generate a publish date for display
                    $publish_date = wp_date('M j, Y', strtotime('-' . rand(5, 90) . ' days'));
                ?>
                <article class="tc-article-card" itemscope itemtype="https://schema.org/Article">
                    <a href="#" class="tc-article-card__link">
                        <div class="tc-article-card__thumb" style="background: linear-gradient(135deg, <?php echo esc_attr($article['thumb_color']); ?>, <?php echo esc_attr($category['accent']); ?>80);">
                            <i class="fas <?php echo esc_attr($category['icon']); ?>" aria-hidden="true"></i>
                        </div>
                        <div class="tc-article-card__info">
                            <h3 itemprop="headline"><?php echo esc_html($article['title']); ?></h3>
                            <time class="tc-article-card__date" datetime="<?php echo esc_attr(wp_date('Y-m-d')); ?>" itemprop="datePublished">
                                <i class="far fa-calendar-alt" aria-hidden="true"></i>
                                <?php echo esc_html($publish_date); ?>
                            </time>
                        </div>
                    </a>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endforeach; ?>

</main>

<?php get_footer(); ?>
