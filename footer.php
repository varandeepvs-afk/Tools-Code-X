<!-- FOOTER SECTION - DARK & PROFESSIONAL (from your design) -->
<footer class="site-footer" role="contentinfo">
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="logo">
                <picture>
                    <source srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/logo.webp'); ?>" type="image/webp">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logo.png'); ?>"
                        alt="<?php echo esc_attr(get_bloginfo('name')); ?> Logo"
                        width="280" height="55"
                        style="height: 38px; width: auto; object-fit: contain;"
                        loading="lazy">
                </picture>
                </div>
                <p><?php echo esc_html('Your trusted directory for unbiased AI tool reviews, guides, and comparisons. We help you choose the right software for your needs.'); ?>
                </p>
                <div class="social-links">
                    <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter" aria-hidden="true"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin" aria-hidden="true"></i></a>
                    <a href="#" aria-label="GitHub"><i class="fa-brands fa-github" aria-hidden="true"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube" aria-hidden="true"></i></a>
                    <a href="#" aria-label="Discord"><i class="fa-brands fa-discord" aria-hidden="true"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <span class="footer-heading"><?php echo esc_html('Explore AI'); ?></span>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/ai-categories/')); ?>"><?php echo esc_html('All AI Categories'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/ai-tools/')); ?>"><?php echo esc_html('All AI Tools'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/ai-image-generators/')); ?>"><?php echo esc_html('AI Image Generators'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/ai-writing-tools/')); ?>"><?php echo esc_html('AI Writing Tools'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/ai-video-editors/')); ?>"><?php echo esc_html('AI Video Editors'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/ai-coding-assistants/')); ?>"><?php echo esc_html('AI Coding Assistants'); ?></a></li>
                </ul>
            </div>

            <div class="footer-col">
                <span class="footer-heading"><?php echo esc_html('For Creators'); ?></span>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/submit-tool/')); ?>"><?php echo esc_html('Submit an AI Tool'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/advertise/')); ?>"><?php echo esc_html('Advertise with Us'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/claim-listing/')); ?>"><?php echo esc_html('Claim Your Listing'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/api-access/')); ?>"><?php echo esc_html('API Access'); ?></a></li>
                </ul>
            </div>

            <div class="footer-col">
                <span class="footer-heading"><?php echo esc_html('Resources'); ?></span>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/in-depth-guides/')); ?>"><?php echo esc_html('AI Articles'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/in-depth-guides/')); ?>"><?php echo esc_html('In-Depth Guides'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/latest-reviews/')); ?>"><?php echo esc_html('Latest Expert Reviews'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/how-we-test/')); ?>"><?php echo esc_html('Our Testing Methodology'); ?></a></li>
                </ul>
            </div>

            <div class="footer-col">
                <span class="footer-heading"><?php echo esc_html('Company'); ?></span>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>"><?php echo esc_html('About toolscodex'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>"><?php echo esc_html('Contact Support'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php echo esc_html('Privacy Policy'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/terms-of-service/')); ?>"><?php echo esc_html('Terms of Service'); ?></a></li>
                </ul>
            </div>


        </div>

        <div class="footer-bottom">
            <span>&copy;
                <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo('name') . ' ' . __('All rights reserved.', 'toolscodex') ); ?></span>
            <div class="footer-legal">
                <a
                    href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php echo esc_html('Privacy Policy'); ?></a>
                <a
                    href="<?php echo esc_url(home_url('/terms-of-service/')); ?>"><?php echo esc_html('Terms of Service'); ?></a>
                <a
                    href="<?php echo esc_url(home_url('/cookie-policy/')); ?>"><?php echo esc_html('Cookie Policy'); ?></a>
                <a href="<?php echo esc_url(home_url('/sitemap/')); ?>"><?php echo esc_html('Sitemap'); ?></a>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>