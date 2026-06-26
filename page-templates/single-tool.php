<?php
/**
 * Single Tool Programmatic SEO Template
 *
 * Automatically generated virtual pages for every AI tool in the database.
 * This satisfies strict semantic SEO and capturing long-tail keywords.
 *
 * @package toolscodex
 */

$slug = get_query_var('tool_slug');
$all_tools = toolscodex_get_ai_tools_data();

// Find the specific tool
$current_tool = null;
foreach ($all_tools as $tool) {
    // Generate the slug manually since it's missing from the main data array
    $generated_slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $tool['name']));
    $generated_slug = trim($generated_slug, '-');
    
    if ($generated_slug === $slug) {
        $current_tool = $tool;
        break;
    }
}

if (!$current_tool) {
    global $wp_query;
    $wp_query->set_404();
    status_header(404);
    get_template_part('404');
    exit;
}

get_header();
?>

<main id="main-content" class="tc-single-tool" itemscope itemtype="https://schema.org/SoftwareApplication">
    
    <!-- Hero / Header -->
    <header class="tc-single-tool__hero" style="background: var(--bg-body); padding: 60px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
        <div class="container tc-single-tool__hero-inner" style="display: flex; gap: 30px; align-items: center;">
            <div class="tc-single-tool__logo" style="width: 100px; height: 100px; background: linear-gradient(135deg, var(--primary), var(--accent)); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: #fff; font-weight: 800; flex-shrink: 0;">
                <?php echo esc_html(substr($current_tool['name'], 0, 1)); ?>
            </div>
            <div class="tc-single-tool__meta">
                <h1 itemprop="name" style="margin-bottom: 10px;"><?php echo esc_html($current_tool['name']); ?> <span style="font-size: 0.5em; font-weight: 500; background: rgba(190,24,93,0.1); color: var(--accent); padding: 4px 10px; border-radius: 99px; vertical-align: middle; margin-left: 10px;">Expert Verified</span></h1>
                <p itemprop="description" style="color: var(--text-light); font-size: 1.1rem; max-width: 800px;"><?php echo esc_html($current_tool['description']); ?></p>
                
                <div class="tc-single-tool__tags" style="margin-top: 15px; display: flex; gap: 10px;">
                    <span style="padding: 4px 12px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 99px; font-size: 0.85rem; color: var(--text-light);" itemprop="applicationCategory"><?php echo esc_html(ucfirst($current_tool['category'])); ?></span>
                    <span style="padding: 4px 12px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 99px; font-size: 0.85rem; color: var(--text-light);"><?php echo esc_html($current_tool['price']); ?></span>
                    <span style="padding: 4px 12px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 99px; font-size: 0.85rem; color: var(--text-light);"><i class="fas fa-arrow-up" style="color: var(--primary);"></i> <?php echo esc_html($current_tool['likes']); ?> Upvotes</span>
                </div>
            </div>
            <div class="tc-single-tool__cta" style="margin-left: auto;">
                <a href="#" class="btn-sexy-signup" style="padding: 15px 30px; font-size: 1rem;">Visit Website <i class="fas fa-external-link-alt" style="margin-left: 8px;"></i></a>
            </div>
        </div>
    </header>

    <!-- Content Area -->
    <section class="container tc-single-tool__content" style="padding: 60px 0; display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
        
        <!-- Main Review Content -->
        <article class="tc-single-tool__main">
            <h2>Comprehensive Overview of <?php echo esc_html($current_tool['name']); ?></h2>
            <p>Welcome to the ultimate directory page for <strong><?php echo esc_html($current_tool['name']); ?></strong>. If you are looking for an advanced AI solution in the <?php echo esc_html($current_tool['category']); ?> space, this tool offers robust capabilities.</p>
            
            <h3>Key Features & Capabilities</h3>
            <ul style="list-style: none; padding: 0; margin-top: 20px;">
                <li style="margin-bottom: 15px; padding-left: 25px; position: relative;"><i class="fas fa-check-circle" style="color: var(--primary); position: absolute; left: 0; top: 4px;"></i> Enterprise-grade AI architecture</li>
                <li style="margin-bottom: 15px; padding-left: 25px; position: relative;"><i class="fas fa-check-circle" style="color: var(--primary); position: absolute; left: 0; top: 4px;"></i> Seamless integration workflows</li>
                <li style="margin-bottom: 15px; padding-left: 25px; position: relative;"><i class="fas fa-check-circle" style="color: var(--primary); position: absolute; left: 0; top: 4px;"></i> Optimized for high-performance <?php echo esc_html($current_tool['category']); ?> tasks</li>
            </ul>

            <h3 style="margin-top: 40px;">Is <?php echo esc_html($current_tool['name']); ?> Worth It?</h3>
            <p>Priced at <?php echo esc_html($current_tool['price']); ?>, it positions itself competitively within the market. Given its feature set, it is highly recommended for professionals and businesses aiming to scale their operations.</p>
        </article>

        <!-- Sidebar -->
        <aside class="tc-single-tool__sidebar">
            <div class="tc-widget" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); padding: 30px; border-radius: 16px;">
                <h3 style="margin-bottom: 20px; font-size: 1.2rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px;">At a Glance</h3>
                <dl style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <dt style="color: var(--text-light);">Pricing Model</dt>
                    <dd style="text-align: right; font-weight: 600;" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
                        <span itemprop="price"><?php echo esc_html($current_tool['price']); ?></span>
                        <meta itemprop="priceCurrency" content="USD">
                    </dd>
                    
                    <dt style="color: var(--text-light);">Category</dt>
                    <dd style="text-align: right; font-weight: 600;"><?php echo esc_html(ucfirst($current_tool['category'])); ?></dd>
                    
                    <dt style="color: var(--text-light);">User Rating</dt>
                    <dd style="text-align: right; font-weight: 600;"><i class="fas fa-star" style="color: var(--accent);"></i> 4.8/5</dd>
                </dl>
            </div>
            
            <div class="tc-widget" style="background: linear-gradient(135deg, rgba(67,56,202,0.1), rgba(190,24,93,0.1)); border: 1px solid rgba(67,56,202,0.3); padding: 30px; border-radius: 16px; margin-top: 30px; text-align: center;">
                <h3 style="margin-bottom: 15px; font-size: 1.2rem;">Try <?php echo esc_html($current_tool['name']); ?> Today</h3>
                <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 20px;">Unlock the full potential of AI for your workflow.</p>
                <a href="#" class="btn-sexy-signup" style="width: 100%; box-sizing: border-box;">Get Started</a>
            </div>

            <!-- Brian Dean SEO Backlink Strategy: Embed Badge -->
            <div class="tc-widget" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); padding: 20px; border-radius: 16px; margin-top: 30px;">
                <h3 style="margin-bottom: 10px; font-size: 1.1rem; color: var(--text-light);"><i class="fas fa-code"></i> Embed this Review</h3>
                <p style="color: var(--text-light); font-size: 0.85rem; margin-bottom: 15px;">Are you the creator of <?php echo esc_html($current_tool['name']); ?>? Show off your expert review by embedding this badge on your site.</p>
                
                <?php 
                $current_url = home_url( '/tool/' . $slug . '/' );
                $badge_html = '<a href="' . esc_url($current_url) . '"><img src="' . esc_url(get_template_directory_uri() . '/assets/img/reviewed-badge.svg') . '" alt="Reviewed on ToolsCodex" width="200" height="60"></a>';
                ?>
                <textarea readonly style="width: 100%; height: 80px; background: var(--bg-body); border: 1px solid rgba(255,255,255,0.1); color: var(--text-light); padding: 10px; font-family: monospace; font-size: 0.8rem; border-radius: 8px; resize: none;" onclick="this.select();"><?php echo esc_textarea($badge_html); ?></textarea>
                <p style="font-size: 0.75rem; color: var(--text-light); margin-top: 8px; text-align: center;">Click to copy HTML code</p>
            </div>
        </aside>

    </section>

</main>

<?php get_footer(); ?>
