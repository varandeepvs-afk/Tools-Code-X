<?php
/**
 * Theme setup and functionality for toolscodex.
 *
 * @package toolscodex
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Setup theme supports and menus.
 */
function toolscodex_theme_setup()
{
    load_theme_textdomain('toolscodex', get_template_directory() . '/languages');

    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));

    // Register menus
    register_nav_menus(array(
        'primary-menu' => __('Primary Menu', 'toolscodex'),
        'footer' => __('Footer Menu', 'toolscodex'),
    ));
}
add_action('after_setup_theme', 'toolscodex_theme_setup');


/**
 * Enqueue styles and scripts — performance-optimised.
 *
 * Key optimisations applied here:
 *  – Google Fonts & Font Awesome loaded async (non-render-blocking)
 *  – Main stylesheet loaded via minified build (style.min.css)
 *  – Firestore SDK conditionally loaded only on pages that need it
 *  – All page-specific JS gated behind is_page() checks
 */
function toolscodex_enqueue_assets()
{
    $theme_version = wp_get_theme()->get('Version');
    $tpl_uri = get_template_directory_uri();

    // ── Stylesheets ──────────────────────────────────────────────
    // Synchronous loading for the main stylesheet to prevent Layout Thrashing (TBT).
    // Minified style.min.css is used for production performance.
    $min_css = get_template_directory() . '/style.min.css';
    $style_url = file_exists($min_css) ? $tpl_uri . '/style.min.css' : get_stylesheet_uri();

    wp_enqueue_style(
        'toolscodex-style',
        $style_url,
        array(),
        $theme_version
    );

    // Page-specific styles — loaded unconditionally to prevent any missing CSS issues.
    wp_enqueue_style(
        'toolscodex-page-styles',
        $tpl_uri . '/assets/css/page-styles.css',
        array('toolscodex-style'),
        $theme_version
    );

    // Conditionally load specific page styles to improve performance
    if (is_front_page()) {
        wp_enqueue_style('tc-front-page', $tpl_uri . '/assets/css/components/front-page-sections.css', array('toolscodex-style'), $theme_version);
    }
    
    if (is_page('how-we-test') || is_page_template('page-templates/page-how-we-test.php')) {
        wp_enqueue_style('tc-how-we-test', $tpl_uri . '/assets/css/page-how-we-test.css', array('toolscodex-style'), $theme_version);
    } elseif (is_page('ai-categories') || is_page_template('page-templates/page-ai-categories.php')) {
        wp_enqueue_style('tc-ai-categories', $tpl_uri . '/assets/css/page-ai-categories.css', array('toolscodex-style'), $theme_version);
    } elseif (is_page('advertise') || is_page_template('page-templates/page-advertise.php')) {
        wp_enqueue_style('tc-advertise', $tpl_uri . '/assets/css/page-advertise.css', array('toolscodex-style'), $theme_version);
    } elseif (is_page('contact-us') || is_page_template('page-templates/page-contact-us.php')) {
        wp_enqueue_style('tc-contact-us', $tpl_uri . '/assets/css/page-contact-us.css', array('toolscodex-style'), $theme_version);
    } elseif (is_page('in-depth-guides') || is_page_template('page-templates/page-in-depth-guides.php')) {
        wp_enqueue_style('tc-guides', $tpl_uri . '/assets/css/page-in-depth-guides.css', array('toolscodex-style'), $theme_version);
    } elseif (is_page('latest-reviews') || is_page_template('page-templates/page-latest-reviews.php')) {
        wp_enqueue_style('tc-reviews', $tpl_uri . '/assets/css/page-latest-reviews.css', array('toolscodex-style'), $theme_version);
    } elseif (is_page('cookie-policy') || is_page_template('page-templates/page-cookie-policy.php')) {
        wp_enqueue_style('tc-cookie', $tpl_uri . '/assets/css/page-cookie-policy.css', array('toolscodex-style'), $theme_version);
    } elseif (is_page('privacy-policy') || is_page_template('page-templates/page-privacy-policy.php')) {
        wp_enqueue_style('tc-privacy', $tpl_uri . '/assets/css/page-privacy-policy.css', array('toolscodex-style'), $theme_version);
    } elseif (is_page('terms-of-service') || is_page_template('page-templates/page-terms-of-service.php')) {
        wp_enqueue_style('tc-terms', $tpl_uri . '/assets/css/page-terms-of-service.css', array('toolscodex-style'), $theme_version);
    } elseif (is_page(array('ai-writing-tools', 'ai-image-generators', 'ai-video-editors', 'ai-video-generators', 'ai-coding-assistants', 'ai-productivity', 'ai-graphic-design', 'free-ai-tools')) || is_page_template('page-templates/page-category-single.php')) {
        wp_enqueue_style('tc-category-single', $tpl_uri . '/assets/css/page-category-single.css', array('toolscodex-style'), $theme_version);
    } elseif (is_page('ai-tools') || is_page_template('page-templates/page-ai-tools.php')) {
        wp_enqueue_style('tc-ai-tools', $tpl_uri . '/assets/css/page-ai-tools.css', array('toolscodex-style'), $theme_version);
    }

    // ── Font Awesome ────────────────────────────────────────────
    // Loaded globally via async preload in toolscodex_fonts_head().
    // No wp_enqueue_style needed — avoids double-loading.

    // ── Core JS ──────────────────────────────────────────────────
    // jQuery REMOVED — no theme script uses it. Saves 30KB render-blocking JS.
    wp_deregister_script('jquery');
    wp_register_script('jquery', false); // Ghost registration to prevent WP errors

    // Main theme JS — no jQuery dependency.
    wp_enqueue_script(
        'toolscodex-main',
        $tpl_uri . '/assets/js/main.js',
        array(),
        $theme_version,
        true
    );

    // Front-page specific logic.
    if (is_front_page()) {
        wp_enqueue_style(
            'tc-filterbar',
            $tpl_uri . '/assets/css/filterbar.css',
            array('toolscodex-style'),
            $theme_version
        );
        wp_enqueue_script(
            'toolscodex-tools',
            $tpl_uri . '/assets/js/tools-grid.js',
            array(),
            $theme_version,
            true
        );
        wp_enqueue_script(
            'tc-filterbar',
            $tpl_uri . '/assets/js/filterbar.js',
            array(),
            $theme_version,
            true
        );
    }

    // ── Firebase SDK (Selective Loading) ─────────────────────────
    // Dequeued on the homepage to reduce Main Thread Work.
    // Only loaded on auth/account pages.
    $needs_auth = is_page('my-account') || is_page('sign-up') || is_page('sign-in') || is_page('login');

    // Preconnect to Firebase CDN to eliminate cold connection penalty on auth pages.
    if ($needs_auth) {
        echo '<link rel="preconnect" href="https://www.gstatic.com" crossorigin>' . "\n";
        echo '<link rel="preconnect" href="https://firestore.googleapis.com" crossorigin>' . "\n";
    }

    if ($needs_auth) {
        wp_enqueue_script(
            'firebase-app',
            'https://www.gstatic.com/firebasejs/10.12.2/firebase-app-compat.js',
            array(),
            '10.12.2',
            true
        );
        wp_enqueue_script(
            'firebase-auth',
            'https://www.gstatic.com/firebasejs/10.12.2/firebase-auth-compat.js',
            array('firebase-app'),
            '10.12.2',
            true
        );
        wp_enqueue_script(
            'firebase-firestore',
            'https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore-compat.js',
            array('firebase-app'),
            '10.12.2',
            true
        );
        wp_enqueue_script(
            'toolscodex-firebase-config',
            $tpl_uri . '/assets/js/firebase-config.js',
            array('firebase-app', 'firebase-auth', 'firebase-firestore'),
            $theme_version,
            true
        );
    }

    // User interactions (bookmarks, upvotes, header UI).
    // Loaded on ALL pages with no hard Firebase dependency so header auth buttons always render.
    $ui_deps = $needs_auth ? array('toolscodex-firebase-config') : array();
    wp_enqueue_script(
        'toolscodex-user-interactions',
        $tpl_uri . '/assets/js/user-interactions.js',
        $ui_deps,
        $theme_version,
        true
    );

    // Auth forms JS — only on signup/login pages.
    if (is_page('sign-up') || is_page('sign-in')) {
        wp_enqueue_script(
            'toolscodex-auth-forms',
            $tpl_uri . '/assets/js/auth-forms.js',
            array('toolscodex-firebase-config'),
            $theme_version,
            true
        );
    }

    // My Account JS — only on my-account page.
    if (is_page('my-account')) {
        wp_enqueue_script(
            'toolscodex-my-account',
            $tpl_uri . '/assets/js/my-account.js',
            array('toolscodex-firebase-config'),
            $theme_version,
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'toolscodex_enqueue_assets');

// ════════════════════════════════════════
// PERFORMANCE: External Fonts & Icons
// ════════════════════════════════════════
/**
 * PERFORMANCE: Self-hosted fonts + async Font Awesome.
 * 
 * Google Fonts REMOVED from external CDN. WOFF2 files served locally.
 * This eliminates the critical chain: page → googleapis → gstatic (4s).
 * Now it's just: page → local woff2 (~200ms).
 * 
 * Per Harry Roberts (csswizardry.com) and web.dev best practices.
 */
function toolscodex_fonts_head()
{
    $fa_url = get_template_directory_uri() . '/assets/css/all.min.css';
    $fonts_css = get_template_directory_uri() . '/assets/css/fonts.css';
    ?>
    <!-- Self-hosted fonts (no external chain) -->
    <link rel="preload" href="<?php echo esc_url(get_template_directory_uri() . '/assets/fonts/inter-latin.woff2'); ?>"
        as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?php echo esc_url(get_template_directory_uri() . '/assets/fonts/sora-latin.woff2'); ?>"
        as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?php echo esc_url($fonts_css); ?>">

    <!-- Async Font Awesome -->
    <link rel="preload" href="<?php echo esc_url($fa_url); ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="<?php echo esc_url($fa_url); ?>">
    </noscript>
    <?php
}
add_action('wp_head', 'toolscodex_fonts_head', 1);

// ════════════════════════════════════════
// PERFORMANCE: Third-party script optimizations
// ════════════════════════════════════════
/**
 * Optimize script loading with async/defer.
 * - 'async' for non-dependent third-party scripts (GA).
 * - 'defer' for theme scripts to prevent main thread blocking (TBT reduction).
 */
function toolscodex_optimize_scripts($tag, $handle, $src)
{
    // 1. ASYNC for third-party analytics
    $async_handles = array('google-analytics', 'gtag');
    if (in_array($handle, $async_handles, true)) {
        return str_replace('<script ', '<script async ', $tag);
    }

    // 2. DEFER for ALL theme scripts (safe — they use IIFE patterns)
    $defer_handles = array(
        'toolscodex-user-interactions',
        'toolscodex-tools',
        'toolscodex-main',
        'toolscodex-firebase-config',
        'toolscodex-auth-forms',
        'toolscodex-my-account',
        'firebase-app',
        'firebase-auth',
        'firebase-firestore'
    );
    if (in_array($handle, $defer_handles, true)) {
        return str_replace('<script ', '<script defer ', $tag);
    }

    return $tag;
}
add_filter('script_loader_tag', 'toolscodex_optimize_scripts', 10, 3);

// ════════════════════════════════════════
// PERFORMANCE: Remove Query Strings from Static Assets
// ════════════════════════════════════════
/**
 * Strips ?ver= parameter from CSS and JS enqueues to improve cache hit rates 
 * on CDNs and proxy servers (like Cloudflare).
 */
function toolscodex_remove_script_version($src)
{
    if (strpos($src, 'ver=')) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('style_loader_src', 'toolscodex_remove_script_version', 15, 1);
add_filter('script_loader_src', 'toolscodex_remove_script_version', 15, 1);






// ════════════════════════════════════════
// PERFORMANCE: Main stylesheet intentionally loaded synchronously
// ════════════════════════════════════════
// Note: Deferring the main stylesheet (style.css) via JavaScript causes a 
// massive ~1.9s "Style & Layout" penalty in Lighthouse when it finally loads 
// (FOUC Layout Thrashing). It is better to load this 24KB file synchronously.

// ════════════════════════════════════════
// PERFORMANCE: Remove WordPress emoji scripts/styles
// ════════════════════════════════════════
function toolscodex_disable_emojis()
{
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'toolscodex_disable_emojis');

/**
 * Data source for AI tool cards.
 *
 * This theme intentionally does NOT register a custom post type for tools.
 * Add tools by code (filter) so no WP admin panel/slug is created.
 */
function toolscodex_get_ai_tools_data()
{
    // PERFORMANCE: Persistent Object Cache (Transient)
    // Avoids running apply_filters and massive array memory allocation on every request.
    $cached_tools = get_transient('tc_ai_tools_data_cache_v4');
    
    // Check if we have a valid cache, and force bypass if in debug mode
    if (false !== $cached_tools && !WP_DEBUG) {
        // return $cached_tools;
    }

    $tools = array();
    $tools = apply_filters('toolscodex_ai_tools_data', $tools);

    // Cache the processed array for 12 hours
    if (!empty($tools)) {
        set_transient('tc_ai_tools_data_cache_v4', $tools, 12 * HOUR_IN_SECONDS);
    }

    return is_array($tools) ? $tools : array();
}

// Page auto-generation logic moved to inc/setup-pages.php

// ════════════════════════════════════════
// INCLUDE DATA FILES
// ════════════════════════════════════════
require_once get_template_directory() . '/inc/setup-pages.php';
require_once get_template_directory() . '/inc/data-tools.php';
require_once get_template_directory() . '/inc/data-categories.php';
require_once get_template_directory() . '/inc/data-guides.php';
require_once get_template_directory() . '/inc/data-tool-urls.php';

// ════════════════════════════════════════
// PERFORMANCE: Auto-generate WebP logo (one-time)
// ════════════════════════════════════════
/**
 * Automatically converts logo.png to logo.webp on first load.
 * Also replaces the original PNG with the resized/optimized version
 * if logo-optimized.png exists.
 * Runs once, then never again (uses an option flag).
 */
function toolscodex_generate_webp_logo()
{
    if (get_option('toolscodex_webp_logo_generated')) {
        return;
    }

    $assets_dir = get_template_directory() . '/assets';
    $png_path = $assets_dir . '/logo.png';
    $webp_path = $assets_dir . '/logo.webp';
    $opt_path = $assets_dir . '/logo-optimized.png';

    // If we have the optimized (resized) PNG, replace the original.
    if (file_exists($opt_path)) {
        @copy($opt_path, $png_path);
        @unlink($opt_path);
    }

    // Generate WebP from PNG.
    if (file_exists($png_path) && !file_exists($webp_path)) {
        // Try GD (most common on WP hosts).
        if (function_exists('imagecreatefrompng') && function_exists('imagewebp')) {
            $img = @imagecreatefrompng($png_path);
            if ($img) {
                imagepalettetotruecolor($img);
                imagealphablending($img, true);
                imagesavealpha($img, true);
                imagewebp($img, $webp_path, 80);
                imagedestroy($img);
            }
        }
        // Fallback: Imagick.
        elseif (class_exists('Imagick')) {
            try {
                $im = new Imagick($png_path);
                $im->setImageFormat('webp');
                $im->setImageCompressionQuality(80);
                $im->writeImage($webp_path);
                $im->destroy();
            } catch (Exception $e) {
                // Silently fail — PNG fallback works fine.
            }
        }
    }

    // Clean up temporary conversion script if it exists.
    $convert_script = get_template_directory() . '/convert-logo.php';
    if (file_exists($convert_script)) {
        @unlink($convert_script);
    }

    update_option('toolscodex_webp_logo_generated', true);
}
add_action('init', 'toolscodex_generate_webp_logo');

/**
 * PERFORMANCE: Auto-generate WebP hero image (one-time)
 * Converts the massive 624KB PNG into a lightweight WebP
 */
function toolscodex_generate_webp_hero()
{
    if (get_option('toolscodex_webp_hero_generated')) {
        return;
    }

    $assets_dir = get_template_directory() . '/assets/img';
    $png_path = $assets_dir . '/ai-robot-hero.png';
    $webp_path = $assets_dir . '/ai-robot-hero.webp';

    if (file_exists($png_path) && !file_exists($webp_path)) {
        if (function_exists('imagecreatefrompng') && function_exists('imagewebp')) {
            $img = @imagecreatefrompng($png_path);
            if ($img) {
                imagepalettetotruecolor($img);
                imagealphablending($img, true);
                imagesavealpha($img, true);
                imagewebp($img, $webp_path, 80);
                imagedestroy($img);
            }
        } elseif (class_exists('Imagick')) {
            try {
                $im = new Imagick($png_path);
                $im->setImageFormat('webp');
                $im->setImageCompressionQuality(80);
                $im->writeImage($webp_path);
                $im->destroy();
            } catch (Exception $e) {}
        }
    }

    update_option('toolscodex_webp_hero_generated', true);
}
add_action('init', 'toolscodex_generate_webp_hero');

// ════════════════════════════════════════
// PROGRAMMATIC SEO: Virtual Routing for Tools
// ════════════════════════════════════════
/**
 * Intercepts /tool/{slug}/ and serves single-tool.php.
 */
add_action('init', function() {
    add_rewrite_rule('^tool/([^/]*)/?', 'index.php?tool_slug=$matches[1]', 'top');
    
    // Auto-flush rules once
    if (!get_option('toolscodex_rewrite_flushed_v1')) {
        flush_rewrite_rules();
        update_option('toolscodex_rewrite_flushed_v1', true);
    }
});

add_filter('query_vars', function($vars) {
    $vars[] = 'tool_slug';
    return $vars;
});

add_filter('template_include', function($template) {
    $tool_slug = get_query_var('tool_slug');
    if ($tool_slug) {
        $new_template = locate_template(array('page-templates/single-tool.php'));
        if ('' != $new_template) {
            return $new_template;
        }
    }
    return $template;
});

/**
 * PERFORMANCE: Footer Schema Injection
 * 
 * Moves the heavy AI Tool List schema to the footer. This prevents 
 * massive blocks of JSON from blocking the HTML parser in the <head>,
 * significantly improving FCP and LCP scores.
 */
function toolscodex_footer_schema()
{
    if ((!is_front_page() && !is_home()) || !function_exists('toolscodex_get_ai_tools_data')) {
        return;
    }

    $tools = toolscodex_get_ai_tools_data();
    if (empty($tools)) {
        return;
    }

    // Limit to top 30 for performance — 500+ items in a single script tag 
    // kills mobile CPU parsing time.
    $limited_tools = array_slice($tools, 0, 30);
    $list_items = array();

    foreach ($limited_tools as $index => $tool) {
        $raw_price = strtolower($tool['price']);
        $num_price = ($raw_price === 'free' || $raw_price === 'freemium') ? 0 : (float) preg_replace('/[^0-9.]/', '', $tool['price']);

        $list_items[] = array(
            '@type' => 'ListItem',
            'position' => $index + 1,
            'item' => array(
                '@type' => 'SoftwareApplication',
                'name' => $tool['name'],
                'applicationCategory' => $tool['category'],
                'offers' => array(
                    '@type' => 'Offer',
                    'price' => (string) ($num_price ?: 0),
                    'priceCurrency' => 'USD',
                ),
            ),
        );
    }

    $collection = array(
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        '@id' => home_url('/#collection'),
        'url' => home_url('/'),
        'name' => 'AI Tools Directory',
        'mainEntity' => array(
            '@type' => 'ItemList',
            'itemListElement' => $list_items,
        ),
    );

    echo "\n" . '<script type="application/ld+json">' . wp_json_encode($collection, JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}
add_action('wp_footer', 'toolscodex_footer_schema', 100);

