<?php
/**
 * Template Name: Latest Reviews
 *
 * Implements strict Koray Tuğberk Semantic SEO structures (Entity-Attribute-Value arrays)
 * alongside a premium mobile-first AI tools review showcase.
 *
 * @package toolscodex
 */

get_header();
?>

<main id="main-content" class="tc-rev" itemscope itemtype="https://schema.org/CollectionPage">

    <!-- FULL-BLEED NEURAL CORE HERO -->
    <header class="tc-rev__hero">
        
        <div class="tc-rev__hero-bg" aria-hidden="true">
            <svg viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice" class="tc-rev__neural-svg">
                <defs>
                    <linearGradient id="neural-glow" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="var(--primary, #4f46e5)" stop-opacity="0.8" />
                        <stop offset="100%" stop-color="var(--accent, #ffffff)" stop-opacity="0.3" />
                    </linearGradient>
                    <linearGradient id="neural-ring" x1="100%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="var(--accent, #ffffff)" stop-opacity="0.9" />
                        <stop offset="100%" stop-color="var(--primary, #4f46e5)" stop-opacity="0.1" />
                    </linearGradient>
                    <filter id="core-glow">
                        <feDropShadow dx="0" dy="0" stdDeviation="25" flood-color="var(--primary, #4f46e5)" flood-opacity="0.5" />
                    </filter>
                </defs>
                
                <g class="tc-rev__neural-system">
                    <!-- Data Transfer Grid -->
                    <path d="M-200,300 C200,100 800,500 1400,300" stroke="url(#neural-glow)" stroke-width="2" fill="none" class="tc-rev__data-pulse-1" />
                    <path d="M-200,350 C300,50 700,550 1400,350" stroke="url(#neural-ring)" stroke-width="1.5" fill="none" class="tc-rev__data-pulse-2" />
                    <path d="M-200,400 C400,0 600,600 1400,400" stroke="url(#neural-glow)" stroke-width="3" fill="none" class="tc-rev__data-pulse-3" />
                    
                    <!-- Additional flowing data lines for visual depth -->
                    <path d="M-200,200 C100,300 500,100 1400,250" stroke="url(#neural-ring)" stroke-width="1" fill="none" class="tc-rev__data-pulse-2" />
                    <path d="M-200,500 C300,400 900,550 1400,450" stroke="url(#neural-glow)" stroke-width="1.5" fill="none" class="tc-rev__data-pulse-1" />
                </g>
            </svg>
        </div>
        
        <div class="container tc-rev__hero-content">
            <span class="tc-rev__badge">
                <i class="fas fa-microchip tc-rev__icon-glow" aria-hidden="true"></i> Architecture Evaluations
            </span>
            <h1 class="tc-rev__hero-title">Latest <span class="tc-rev__gradient-text">Reviews</span></h1>
            <p class="tc-rev__hero-desc">Independent, rigorous benchmarking of the newest AI models and SaaS platforms. Highly structured data mapping for complete technical transparency.</p>
        </div>
    </header>

    <!-- EDITOR'S SHOWCASE: TOP 4 FEATURED REVIEWS -->
    <section class="tc-rev__showcase container" aria-label="Featured AI tool reviews">
        <div class="tc-rev__showcase-header">
            <h2><i class="fas fa-star" aria-hidden="true"></i> Editor's Top Picks</h2>
            <p>Hand-selected evaluations of the most impactful AI tools this quarter, scored by our expert testing panel.</p>
        </div>

        <div class="tc-rev__showcase-grid">
            <?php 
            $reviews = toolscodex_get_reviews_data();
            $hero_review = array_shift($reviews);
            if ($hero_review) :
            ?>
            <!-- HERO CARD -->
            <article class="tc-rev__showcase-hero" itemscope itemtype="https://schema.org/Review">
                <meta itemprop="author" content="<?php echo esc_attr( get_bloginfo('name') ); ?> Experts">
                <meta itemprop="datePublished" content="<?php echo esc_attr( wp_date( 'c' ) ); ?>">
                <div itemprop="itemReviewed" itemscope itemtype="https://schema.org/SoftwareApplication">
                    <meta itemprop="name" content="<?php echo esc_attr($hero_review['title']); ?>">
                </div>
                <div itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">
                    <meta itemprop="ratingValue" content="<?php echo esc_attr($hero_review['score']); ?>">
                    <meta itemprop="bestRating" content="10">
                </div>
                <div class="tc-rev__showcase-hero-inner">
                    <div class="tc-rev__showcase-glow" aria-hidden="true"></div>
                    <div class="tc-rev__showcase-content">
                        <div class="tc-rev__showcase-top">
                            <span class="tc-rev__showcase-label"><i class="fas fa-crown" aria-hidden="true"></i> Editor's Choice</span>
                            <div class="tc-rev__showcase-score tc-rev__showcase-score--epic">
                                <span><?php echo esc_html($hero_review['score']); ?></span><small>/10</small>
                            </div>
                        </div>
                        
                        <div class="tc-rev__showcase-logo-lg">
                            <div class="tc-rev__logo-avatar tc-rev__logo-avatar--lg" aria-hidden="true"><?php echo esc_html($hero_review['initial']); ?></div>
                        </div>
                        
                        <h3 itemprop="name"><?php echo esc_html($hero_review['title']); ?></h3>
                        <span class="tc-rev__showcase-cat"><?php echo esc_html($hero_review['category']); ?></span>
                        <p class="tc-rev__showcase-verdict" itemprop="description">Expertly tested and reviewed for technical performance and user experience standards.</p>
                        
                        <dl class="tc-rev__showcase-specs">
                            <div class="tc-rev__spec-item">
                                <dt>Engine</dt>
                                <dd><?php echo esc_html($hero_review['engine']); ?></dd>
                            </div>
                            <div class="tc-rev__spec-item">
                                <dt>Context</dt>
                                <dd><?php echo esc_html($hero_review['context']); ?></dd>
                            </div>
                            <div class="tc-rev__spec-item">
                                <dt>Pricing</dt>
                                <dd><?php echo esc_html($hero_review['price']); ?></dd>
                            </div>
                        </dl>
                        
                        <a href="<?php echo esc_url( home_url( '/reviews/' . $hero_review['slug'] . '/' ) ); ?>" class="tc-rev__showcase-cta" itemprop="url">
                            Read Full Evaluation <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </article>
            <?php endif; ?>

            <!-- RIGHT STACK -->
            <div class="tc-rev__showcase-stack">
                <?php foreach ($reviews as $rev) : ?>
                <article class="tc-rev__showcase-card" itemscope itemtype="https://schema.org/Review">
                    <meta itemprop="author" content="<?php echo esc_attr( get_bloginfo('name') ); ?> Experts">
                    <meta itemprop="datePublished" content="<?php echo esc_attr( wp_date( 'c' ) ); ?>">
                    <div itemprop="itemReviewed" itemscope itemtype="https://schema.org/SoftwareApplication">
                        <meta itemprop="name" content="<?php echo esc_attr($rev['title']); ?>">
                    </div>
                    <div itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">
                        <meta itemprop="ratingValue" content="<?php echo esc_attr($rev['score']); ?>">
                        <meta itemprop="bestRating" content="10">
                    </div>
                    <div class="tc-rev__showcase-card-inner">
                        <div class="tc-rev__logo-avatar tc-rev__logo-avatar--alt" aria-hidden="true"><?php echo esc_html($rev['initial']); ?></div>
                        <div class="tc-rev__showcase-card-body">
                            <div class="tc-rev__showcase-card-top">
                                <h3 itemprop="name"><?php echo esc_html($rev['title']); ?></h3>
                                <div class="tc-rev__showcase-score"><?php echo esc_html($rev['score']); ?></div>
                            </div>
                            <span class="tc-rev__showcase-cat-sm"><?php echo esc_html($rev['category']); ?></span>
                            <dl class="tc-rev__showcase-specs-sm">
                                <div><dt>Engine:</dt><dd><?php echo esc_html($rev['engine']); ?></dd></div>
                                <div><dt>Price:</dt><dd><?php echo esc_html($rev['price']); ?></dd></div>
                            </dl>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/reviews/' . $rev['slug'] . '/' ) ); ?>" class="tc-rev__showcase-arrow" aria-label="Read evaluation" itemprop="url"><i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- KORAY TUĞBERK SEMANTIC SEO DIRECTORY (Entity-Attribute-Value arrays) -->
    <section class="container tc-rev__semantic-archive" aria-label="AI tools benchmark directory">
        <div class="tc-rev__list-header">
            <div class="tc-rev__list-header-icon" aria-hidden="true">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="tc-rev__list-header-text">
                <h2>Structured Benchmark Directory</h2>
                <p>Comprehensive semantic database of extended system evaluations and metadata extraction across all AI tool categories.</p>
            </div>
        </div>
        <div class="tc-rev__semantic-grid">
            <?php
            $dataset = toolscodex_get_reviews_data();
            foreach ( $dataset as $data ) {
                $score = $data['score'];
                $score_class = ($score >= 9) ? 'tc-rev__dir-score--epic' : (($score >= 8) ? 'tc-rev__dir-score--high' : 'tc-rev__dir-score--good');
                ?>
                <a href="<?php echo esc_url( home_url( '/reviews/' . $data['slug'] . '/' ) ); ?>" class="tc-rev__dir-card" aria-label="Review of <?php echo esc_attr($data['title']); ?>">
                    <div class="tc-rev__dir-logo" style="background-color: var(--primary);" aria-hidden="true">
                        <span><?php echo esc_html($data['initial']); ?></span>
                    </div>
                    
                    <div class="tc-rev__dir-info">
                        <h3 class="tc-rev__dir-title"><?php echo esc_html($data['title']); ?></h3>
                        <span class="tc-rev__dir-cat"><?php echo esc_html($data['category']); ?></span>
                        
                        <dl class="tc-rev__dir-attrs">
                            <div class="tc-rev__dir-attr">
                                <dt>Engine</dt>
                                <dd><?php echo esc_html($data['engine']); ?></dd>
                            </div>
                            <div class="tc-rev__dir-attr">
                                <dt>Context</dt>
                                <dd><?php echo esc_html($data['context']); ?></dd>
                            </div>
                            <div class="tc-rev__dir-attr">
                                <dt>Pricing</dt>
                                <dd><?php echo esc_html($data['price']); ?></dd>
                            </div>
                        </dl>
                    </div>

                    <div class="tc-rev__dir-score <?php echo esc_attr($score_class); ?>">
                        <?php echo number_format($score, 1); ?>
                    </div>
                    
                    <div class="tc-rev__dir-action" aria-hidden="true">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>
                <?php
            }
            ?>
        </div> </div>
    </section>

</main>

<?php get_footer(); ?>



