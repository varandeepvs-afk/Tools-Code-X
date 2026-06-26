<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    
    <!-- SEO / Meta -->
    <?php
    // Per-page meta descriptions for accurate SEO.
    $tc_meta_desc = '';
    if ( is_front_page() || is_home() ) {
        $tc_meta_desc = 'Discover 500+ AI tools with expert reviews, ratings, and comparisons. From writing to image generation, find the best AI software tested by professionals.';
    } elseif ( is_page( 'about-us' ) ) {
        $tc_meta_desc = 'Learn about toolscodex — the independent AI tools directory with expert reviews, honest benchmarks, and transparent comparisons. No sponsorships, no bias.';
    } elseif ( is_page( 'contact-us' ) ) {
        $tc_meta_desc = 'Contact the toolscodex team for partnerships, technical support, tool submissions, or editorial feedback. We reply within 24-48 hours.';
    } elseif ( is_page( 'latest-reviews' ) ) {
        $tc_meta_desc = 'Read the latest independent AI tool reviews with rigorous benchmarks, structured data, and expert analysis from the toolscodex testing panel.';
    } elseif ( is_page( 'in-depth-guides' ) ) {
        $tc_meta_desc = 'Comprehensive AI tutorials covering prompt engineering, image generation, coding assistants, business automation, and audio production workflows.';
    } elseif ( is_page( 'privacy-policy' ) ) {
        $tc_meta_desc = 'toolscodex privacy policy — how we collect, process, and protect your data with full GDPR and CCPA compliance.';
    } elseif ( is_page( 'terms-of-service' ) ) {
        $tc_meta_desc = 'toolscodex terms of service — licensing, sponsorship integrity, and limitation of liability for our AI tools directory.';
    } elseif ( is_page( 'cookie-policy' ) ) {
        $tc_meta_desc = 'toolscodex cookie policy — what cookies we use, why, and how you can manage them.';
    } elseif ( is_page( 'advertise' ) ) {
        $tc_meta_desc = 'Advertise on toolscodex — reach 50,000+ monthly AI enthusiasts, developers, and professionals with premium sponsorship placements.';
    } elseif ( is_page( 'how-we-test' ) ) {
        $tc_meta_desc = 'Our AI tool testing methodology — performance benchmarks, UX analysis, value-to-cost evaluation, and editorial consensus process.';
    } elseif ( is_page( 'sitemap' ) ) {
        $tc_meta_desc = 'Navigate the complete toolscodex platform — AI tool categories, editorial resources, legal pages, and more.';
    } elseif ( is_page( 'ai-categories' ) ) {
        $tc_meta_desc = 'Browse all AI tool categories — writing, image generation, video, coding, audio, design, productivity, and more. Discover 500+ expert-reviewed tools organized by use case.';
    } elseif ( is_page_template( 'page-templates/page-category-single.php' ) ) {
        // Dynamic meta for category single pages
        $tc_cat_slug = get_post_field( 'post_name', get_the_ID() );
        $tc_meta_desc = 'Discover the best ' . get_the_title() . ' — expert-reviewed and compared on toolscodex.';
        if ( function_exists( 'toolscodex_get_category_groups' ) ) {
            foreach ( toolscodex_get_category_groups() as $grp ) {
                foreach ( $grp['categories'] as $c ) {
                    if ( isset( $c['slug'] ) && $c['slug'] === $tc_cat_slug && ! empty( $c['desc'] ) ) {
                        $tc_meta_desc = $c['desc'] . ' Expert-reviewed on toolscodex.';
                        break 2;
                    }
                }
            }
        }
    } else {
        $tc_meta_desc = get_bloginfo( 'description', 'display' );
    }
    if ( empty( $tc_meta_desc ) ) {
        $tc_meta_desc = 'Discover 500+ AI tools with expert reviews, ratings, and comparisons.';
    }
    ?>
    <meta name="description" content="<?php echo esc_attr( $tc_meta_desc ); ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="language" content="English">
    <meta name="author" content="toolscodex">
    
    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo esc_attr( wp_get_document_title() ); ?>">
    <meta property="og:description" content="<?php echo esc_attr( $tc_meta_desc ); ?>">
    <meta property="og:url" content="<?php echo esc_url( is_front_page() ? home_url( '/' ) : get_permalink() ); ?>">
    <meta property="og:image" content="<?php echo esc_url( get_template_directory_uri() . '/assets/img/ai-robot-hero.png' ); ?>">
    <meta property="og:image:width" content="480">
    <meta property="og:image:height" content="480">
    <meta property="og:image:alt" content="<?php echo esc_attr( wp_get_document_title() ); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="<?php echo esc_url( get_template_directory_uri() . '/assets/img/ai-robot-hero.png' ); ?>">
    
    <!-- Canonical & Favicon -->
    <link rel="canonical" href="<?php echo esc_url( is_front_page() ? home_url( '/' ) : get_permalink() ); ?>">
    <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/favicon.ico' ); ?>">
    
    <!-- Preconnect handled by toolscodex_fonts_head() -->

    <!-- Inline Critical Fonts — font-display:swap ensures text is always visible -->
    
    <?php
    // Top 1% Optimization: Inline logo as Base64 to eliminate image request bottleneck
    $logo_path = get_template_directory() . '/assets/logo.webp';
    $logo_base64 = '';
    if (file_exists($logo_path)) {
        $logo_data = file_get_contents($logo_path);
        $logo_base64 = 'data:image/webp;base64,' . base64_encode($logo_data);
    }
    ?>
    
    <!-- Semantic SEO / Entity Injection (JSON-LD) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "Organization",
                "@id": "<?php echo esc_url( home_url( '/#organization' ) ); ?>",
                "name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?>",
                "url": "<?php echo esc_url( home_url() ); ?>",
                "logo": {
                    "@type": "ImageObject",
                    "url": "<?php echo esc_url( get_template_directory_uri() . '/assets/logo.png' ); ?>"
                }
            },
            {
                "@type": "WebSite",
                "@id": "<?php echo esc_url( home_url( '/#website' ) ); ?>",
                "url": "<?php echo esc_url( home_url() ); ?>",
                "name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?>",
                "publisher": {
                    "@id": "<?php echo esc_url( home_url( '/#organization' ) ); ?>"
                },
                "potentialAction": {
                    "@type": "SearchAction",
                    "target": "<?php echo esc_url( home_url( '/?s={search_term_string}' ) ); ?>",
                    "query-input": "required name=search_term_string"
                }
            }
            <?php if ( ! is_front_page() && ! is_home() ) : ?>,
            {
                "@type": "BreadcrumbList",
                "itemListElement": [
                    {
                        "@type": "ListItem",
                        "position": 1,
                        "name": "Home",
                        "item": "<?php echo esc_url( home_url() ); ?>"
                    },
                    {
                        "@type": "ListItem",
                        "position": 2,
                        "name": "<?php echo esc_js( wp_get_document_title() ); ?>",
                        "item": "<?php echo esc_url( get_permalink() ); ?>"
                    }
                ]
            }
            <?php endif; ?>
        ]
    }
    </script>

    <!-- Hero image preload for LCP optimization -->
    <?php if ( is_front_page() ) : ?>
    <link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/ai-robot-hero.png' ); ?>" as="image" fetchpriority="high">
    <?php endif; ?>

    <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Skip link for accessibility -->
<a href="#main-content" class="skip-link"><?php esc_html_e( 'Skip to main content', 'toolscodex' ); ?></a>



<!-- Header — BestOfAI-inspired clean minimal design -->
<header class="site-header" id="siteHeader" role="banner">
    <div class="container header-inner">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="<?php bloginfo( 'name' ); ?> home">
            <?php if (!empty($logo_base64)): ?>
                <img src="<?php echo $logo_base64; ?>" alt="<?php bloginfo( 'name' ); ?> Logo" width="280" height="55" style="height: 40px; width: auto; object-fit: contain;" fetchpriority="high">
            <?php else: ?>
                <picture>
                    <source srcset="<?php echo esc_url( get_template_directory_uri() . '/assets/logo.avif' ); ?>" type="image/avif">
                    <source srcset="<?php echo esc_url( get_template_directory_uri() . '/assets/logo.webp' ); ?>" type="image/webp">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?> Logo" width="280" height="55" style="height: 40px; width: auto; object-fit: contain;" fetchpriority="high" decoding="async">
                </picture>
            <?php endif; ?>
        </a>

        <nav class="nav-wrapper" id="mainNav" role="navigation" aria-label="<?php esc_attr_e( 'Main', 'toolscodex' ); ?>">
            <ul class="nav-menu">
                <?php
                $current_path = $_SERVER['REQUEST_URI'];
                
                $nav_items = [
                    '/ai-categories/' => 'AI Categories',
                    '/in-depth-guides/' => 'AI Articles',
                    '/ai-tools/' => 'All AI Tools',
                    '/submit-tool/' => 'Submit Tool'
                ];
                
                foreach ($nav_items as $path => $label) {
                    $is_active = (strpos($current_path, $path) !== false);
                    $active_class = $is_active ? ' active' : '';
                    $aria_current = $is_active ? ' aria-current="page"' : '';
                    echo '<li><a href="' . esc_url(home_url($path)) . '" class="nav-link' . $active_class . '"' . $aria_current . '>' . esc_html($label) . '</a></li>';
                }
                ?>
            </ul>
            
            <div class="mobile-nav-actions">
                <div class="mobile-auth-buttons" id="tcMobileAuthButtons" style="display: flex; gap: 12px; align-items: center; justify-content: center; width: 100%;">
                    <a href="<?php echo esc_url(home_url('/sign-in/')); ?>" class="tc-auth-link" style="color:var(--text-primary); text-decoration:none; font-weight:600;">Log In</a>
                    <a href="<?php echo esc_url(home_url('/sign-up/')); ?>" class="btn-header tc-signup-link" style="flex:1;">Sign Up</a>
                </div>
            </div>
        </nav>

        <!-- Header right actions -->
        <div class="header-right-actions">
            <div class="tc-user-actions" id="tcUserActions">
                <a href="<?php echo esc_url(home_url('/sign-in/')); ?>" class="tc-auth-link">Log In</a>
                <a href="<?php echo esc_url(home_url('/sign-up/')); ?>" class="btn-header tc-signup-link">Sign Up</a>
            </div>
            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'toolscodex' ); ?>" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>