<?php
/**
 * Auto-generate required pages once.
 *
 * Uses an option flag so the slug check only happens on FIRST activation,
 * not on every single page load. Re-runs automatically when the theme version
 * changes (e.g. after adding new pages to the array).
 */
add_action('after_setup_theme', 'tc_create_missing_pages');
function tc_create_missing_pages()
{
    $theme_version = wp_get_theme()->get('Version');
    $pages_version = get_option('toolscodex_pages_version', '');

    // Skip entirely if pages were already seeded for this theme version.
    if ($pages_version === $theme_version) {
        return;
    }

    $pages = array(
        'advertise' => array('title' => 'Advertise', 'template' => 'page-advertise.php'),
        'how-we-test' => array('title' => 'How We Test', 'template' => 'page-how-we-test.php'),
        'sitemap' => array('title' => 'Sitemap', 'template' => 'page-sitemap.php'),
        'privacy-policy' => array('title' => 'Privacy Policy', 'template' => 'page-privacy-policy.php'),
        'terms-of-service' => array('title' => 'Terms of Service', 'template' => 'page-terms-of-service.php'),
        'cookie-policy' => array('title' => 'Cookie Policy', 'template' => 'page-cookie-policy.php'),
        'contact-us' => array('title' => 'Contact Us', 'template' => 'page-contact-us.php'),
        'about-us' => array('title' => 'About Us', 'template' => 'page-about-us.php'),
        'latest-reviews' => array('title' => 'Latest Reviews', 'template' => 'page-latest-reviews.php'),
        'in-depth-guides' => array('title' => 'In-depth Guides', 'template' => 'page-in-depth-guides.php'),
        'ai-image-generators' => array('title' => 'AI Image Generators', 'template' => 'page-category-single.php'),
        'ai-writing-tools' => array('title' => 'AI Writing Tools', 'template' => 'page-category-single.php'),
        'ai-video-editors' => array('title' => 'AI Video Editors', 'template' => 'page-category-single.php'),
        'ai-video-generators' => array('title' => 'AI Video Generators', 'template' => 'page-category-single.php'),
        'ai-coding-assistants' => array('title' => 'AI Coding Assistants', 'template' => 'page-category-single.php'),
        'ai-productivity' => array('title' => 'AI Productivity', 'template' => 'page-category-single.php'),
        'ai-graphic-design' => array('title' => 'AI Graphic Design', 'template' => 'page-category-single.php'),
        'free-ai-tools' => array('title' => 'Free AI Tools', 'template' => 'page-category-single.php'),
        'comparisons' => array('title' => 'AI Comparisons', 'template' => 'page-latest-reviews.php'),
        'news' => array('title' => 'AI News', 'template' => 'page-in-depth-guides.php'),
        'ai-categories' => array('title' => 'AI Categories', 'template' => 'page-ai-categories.php'),
        'ai-tools' => array('title' => 'AI Tools', 'template' => 'page-ai-tools.php'),
        'sign-up' => array('title' => 'Sign Up', 'template' => 'page-signup.php'),
        'sign-in' => array('title' => 'Sign In', 'template' => 'page-login.php'),
        'my-account' => array('title' => 'My Account', 'template' => 'page-my-account.php')
    );

    foreach ($pages as $slug => $page_data) {
        $page_check = get_page_by_path($slug);
        if (!isset($page_check->ID)) {
            $new_page_id = wp_insert_post(array(
                'post_type' => 'page',
                'post_title' => $page_data['title'],
                'post_name' => $slug,
                'post_content' => '',
                'post_status' => 'publish',
                'post_author' => 1,
            ));

            if ($new_page_id && !is_wp_error($new_page_id)) {
                update_post_meta($new_page_id, '_wp_page_template', $page_data['template']);
            }
        } else {
            // Update template on existing pages if it has changed.
            $current_tpl = get_post_meta($page_check->ID, '_wp_page_template', true);
            if ($current_tpl !== $page_data['template']) {
                update_post_meta($page_check->ID, '_wp_page_template', $page_data['template']);
            }
        }
    }

    update_option('toolscodex_pages_version', $theme_version, true);
}
