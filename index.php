<?php
/**
 * Default fallback template for toolscodex.
 *
 * Catches any request that does not match a more specific template.
 * Displays a clean, branded "page not found" experience with search
 * and navigation back to the homepage, rather than a blank white page.
 *
 * @package toolscodex
 */

get_header();
?>

<main id="main-content">
    <section class="container" style="padding: 80px 0 100px; text-align: center;">
        <h1 style="font-size: 2.4rem; font-weight: 800; margin-bottom: 16px;">
            <?php esc_html_e( 'Content Not Available', 'toolscodex' ); ?>
        </h1>
        <p style="color: var(--text-secondary); max-width: 520px; margin: 0 auto 32px; font-size: 1.05rem; line-height: 1.7;">
            <?php esc_html_e( 'The page you requested could not be found. Try searching for what you need, or return to the homepage.', 'toolscodex' ); ?>
        </p>

        <?php get_search_form(); ?>

        <div style="margin-top: 24px;">
            <a class="btn-small btn-visit" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php esc_html_e( 'Go to Homepage', 'toolscodex' ); ?>
            </a>
        </div>
    </section>
</main>

<?php
get_footer();
