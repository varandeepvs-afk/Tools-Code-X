<?php
/**
 * Template part for displaying an AI Tool Card
 *
 * @package toolscodex
 */

$name = isset($args['name']) ? $args['name'] : '';
$description = isset($args['description']) ? $args['description'] : '';
$category = isset($args['category']) ? $args['category'] : '';
$status = isset($args['status']) ? $args['status'] : '';
$price = isset($args['price']) ? $args['price'] : '';
$likes = isset($args['likes']) ? $args['likes'] : 0;
$free_plan = isset($args['free_plan']) ? $args['free_plan'] : '';
$platform = isset($args['platform']) ? $args['platform'] : '';
$card_classes = isset($args['card_classes']) ? $args['card_classes'] : 'tool-card';

// Calculated fields
$tool_id = abs(crc32($name));
$static_likes = $likes > 0 ? $likes : rand(40, 200);
$price_raw = strtolower($price);

// Fallbacks for data attributes to ensure clean HTML
$data_name = strtolower($name);
$data_desc = strtolower(wp_strip_all_tags($description));
$data_plat = strtolower($platform);

// Generate Thumbnail
$initial = mb_substr($name, 0, 1);
$thumb_url = isset($args['thumbnail']) && !empty($args['thumbnail']) ? $args['thumbnail'] : '';

// Generate Features
$desc_text = wp_strip_all_tags($description);
$sentences = explode('.', $desc_text);
$f1 = !empty($sentences[0]) ? trim($sentences[0]) : 'Powerful AI features for your workflow';
$f2 = !empty($sentences[1]) ? trim($sentences[1]) : 'Improves productivity and efficiency';
$f1 = wp_trim_words($f1, 8, '');
$f2 = wp_trim_words($f2, 8, '');
if(empty($f2) || $f1 === $f2) $f2 = 'Enhances creative capabilities';

?>
<article class="<?php echo esc_attr($card_classes); ?>" tabindex="0"
    aria-label="<?php echo esc_attr($name); ?> card" 
    data-tool-card="1"
    data-tool-id="<?php echo esc_attr($tool_id); ?>"
    data-name="<?php echo esc_attr($data_name); ?>"
    data-description="<?php echo esc_attr($data_desc); ?>"
    data-category="<?php echo esc_attr($category); ?>"
    data-platform="<?php echo esc_attr($data_plat); ?>"
    data-status="<?php echo esc_attr($status); ?>" 
    data-price="<?php echo esc_attr($price); ?>"
    data-price-raw="<?php echo esc_attr($price_raw); ?>"
    data-platforms="<?php echo esc_attr($data_plat ? $data_plat : 'Web'); ?>"
    data-best-for="<?php echo esc_attr(isset($args['best_for']) ? $args['best_for'] : ''); ?>"
    data-likes="<?php echo esc_attr($likes); ?>">
    
    <div class="tool-card-thumbnail">
        <button class="tool-bookmark" aria-label="Save tool" type="button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px;"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path></svg></button>
        <?php if ($thumb_url): ?>
            <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($name); ?> thumbnail" loading="lazy">
        <?php else: ?>
            <div class="tool-card-placeholder">
                <span><?php echo esc_html($initial); ?></span>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="tool-card-body">
        <div class="card-header">
            <div class="tool-info" style="width:100%;">
                <h3 style="justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                    <span style="display:flex;align-items:center;">
                        <?php echo esc_html($name); ?>
                        <span class="tool-verified" title="Expert Verified" style="display:inline-flex;align-items:center;margin-left:6px;"><svg viewBox="0 0 24 24" style="width:16px;height:16px;color:var(--accent);vertical-align:-3px;"><path fill="currentColor" d="M12 1L14.58 3.22L17.9 2.4L19.25 5.54L22.55 6.38L21.73 9.7L23.95 12.28L21.73 14.86L22.55 18.18L19.25 19.02L17.9 22.16L14.58 21.34L12 23.56L9.42 21.34L6.1 22.16L4.75 19.02L1.45 18.18L2.27 14.86L0.05 12.28L2.27 9.7L1.45 6.38L4.75 5.54L6.1 2.4L9.42 3.22L12 1Z"/><path fill="none" stroke="var(--bg-body)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" d="M7.5 12.5L10.5 15.5L16.5 9.5"/></svg></span>
                    </span>
                    <span style="display:flex; gap:6px; align-items:center;">
                        <?php if ($category): ?>
                            <span class="tool-badge"><?php echo esc_html($category); ?></span>
                        <?php endif; ?>
                    </span>
                </h3>
            </div>
        </div>
        
        <?php if (!empty($args['best_for'])): ?>
        <div class="tool-best-for" style="margin: 0 20px 12px; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-bullseye" style="color: var(--primary); font-size: 1rem;"></i>
            <span style="font-size: 1rem; font-weight: 600; color: var(--text-primary);">Best for: <span style="font-weight: 400; color: var(--text-secondary);"><?php echo esc_html($args['best_for']); ?></span></span>
        </div>
        <?php endif; ?>

        <ul class="tool-features-list">
            <li><i class="fas fa-check"></i> <?php echo esc_html($f1); ?></li>
            <li><i class="fas fa-check"></i> <?php echo esc_html($f2); ?></li>
        </ul>
        
        <div class="tool-stats-row">
            <div class="tool-stat">
                <span class="tool-stat-label">Upvotes</span>
                <button type="button" class="tc-upvote-btn" 
                    data-tool-id="<?php echo esc_attr($tool_id); ?>" 
                    data-tool-name="<?php echo esc_attr($name); ?>" 
                    data-static-count="<?php echo esc_attr($static_likes); ?>">
                    <svg viewBox="0 0 24 24" fill="currentColor" style="width:14px;height:14px;vertical-align:-2px;"><path d="M12 4l8 12H4z"/></svg> 
                    <span class="tc-upvote-count"><?php echo esc_html($static_likes); ?></span>
                </button>
            </div>
            <div class="tool-stat" style="align-items:flex-end;">
                <span class="tool-stat-label">Pricing</span>
                <span class="tool-stat-val" style="display:flex; gap:6px; flex-wrap:wrap; align-items:center; justify-content:flex-end;">
                    <?php 
                        $price_class = 'paid';
                        if (strtolower($price) === 'free' || strtolower($status) === 'free') {
                            $price_class = 'free';
                        } elseif (strtolower($status) === 'freemium') {
                            $price_class = 'freemium';
                        }
                        
                        $display_price = $price ? $price : ucfirst($status);
                        if (preg_match('/\$[0-9]+(?:\.[0-9]+)?(?:\/[a-zA-Z]+)?/', $display_price, $matches)) {
                            $display_price = $matches[0];
                        }
                    ?>
                    <?php if ($free_plan): ?>
                        <?php 
                            $is_trial = stripos($free_plan, 'trial') !== false;
                            $plan_class = $is_trial ? 'trial' : 'free';
                        ?>
                        <span class="price-tag <?php echo esc_attr($plan_class); ?>"><?php echo esc_html($free_plan); ?></span>
                        <?php if ($display_price && strtolower($display_price) !== 'free'): ?>
                            <span class="price-separator" style="font-weight:700;"> / </span>
                            <span class="price-tag <?php echo esc_attr($price_class); ?>"><?php echo esc_html($display_price); ?></span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="price-tag <?php echo esc_attr($price_class); ?>"><?php echo esc_html($display_price); ?></span>
                    <?php endif; ?>
                </span>
            </div>
        </div>

        <div class="tool-footer">
            <div class="tool-actions">
                <a class="btn-small btn-review" 
                    href="<?php echo esc_url(home_url('/latest-reviews/' . sanitize_title($name) . '-review/')); ?>"
                    aria-label="<?php echo esc_attr(sprintf(__('Read %s review', 'toolscodex'), $name)); ?>">
                    <?php esc_html_e('Review', 'toolscodex'); ?>
                </a>
                <?php 
                    $tool_url = (isset($args['url']) && !empty($args['url'])) 
                        ? $args['url'] 
                        : (function_exists('toolscodex_get_tool_url') ? toolscodex_get_tool_url($name) : '#');
                ?>
                <a class="btn-small btn-visit" 
                    href="<?php echo esc_url($tool_url); ?>" 
                    target="_blank" rel="noopener nofollow"
                    aria-label="<?php echo esc_attr(sprintf(__('Visit %s', 'toolscodex'), $name)); ?>">
                    <?php esc_html_e('Visit Site', 'toolscodex'); ?> <i class="fas fa-external-link-alt" style="margin-left:4px; font-size:0.7rem;"></i>
                </a>
            </div>
        </div>
    </div>
</article>
