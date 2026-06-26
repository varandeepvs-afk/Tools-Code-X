<?php
/**
 * 404 template for toolscodex.
 *
 * @package toolscodex
 */
get_header();
?>

<main id="main-content">
    <section class="container" style="padding: 90px 0 120px;">
        <div class="toolscodex-404-card">
            <div aria-hidden="true" class="toolscodex-404-bg"></div>

            <div class="toolscodex-404-layout">
                <div>
                    <h1>
                        <?php echo esc_html__( 'Page not found', 'toolscodex' ); ?>
                    </h1>
                    <p class="toolscodex-404-desc">
                        <?php echo esc_html__( 'The page you’re looking for doesn’t exist, was moved, or the link is incorrect. Try searching, or go back to the homepage.', 'toolscodex' ); ?>
                    </p>

                    <?php get_search_form(); ?>

                    <div class="toolscodex-404-actions">
                        <a class="btn-small btn-visit" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <?php echo esc_html__( 'Go to Homepage', 'toolscodex' ); ?>
                        </a>
                        <a class="btn-small" href="<?php echo esc_url( home_url( '/#tools' ) ); ?>">
                            <?php echo esc_html__( 'Browse Tools', 'toolscodex' ); ?>
                        </a>
                    </div>

                    <p class="toolscodex-404-tip">
                        <?php echo esc_html__( 'Tip: If you typed the URL, double-check the spelling.', 'toolscodex' ); ?>
                    </p>
                </div>

                <div class="toolscodex-404-art">
                    <svg width="380" height="280" viewBox="0 0 380 280" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="404 illustration">
                        <defs>
                            <linearGradient id="g1" x1="66" y1="40" x2="314" y2="240" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#4f46e5"/>
                                <stop offset="1" stop-color="#7c3aed"/>
                            </linearGradient>
                            <filter id="blur" x="-30%" y="-30%" width="160%" height="160%">
                                <feGaussianBlur stdDeviation="14"/>
                            </filter>
                        </defs>

                        <circle cx="105" cy="80" r="54" fill="url(#g1)" opacity="0.16" filter="url(#blur)"/>
                        <circle cx="295" cy="120" r="62" fill="url(#g1)" opacity="0.14" filter="url(#blur)"/>
                        <circle cx="210" cy="220" r="70" fill="url(#g1)" opacity="0.10" filter="url(#blur)"/>

                        <path d="M88 236c40 18 86 24 132 16 49-9 90-34 120-72" stroke="#ffffff" stroke-width="10" stroke-linecap="round"/>
                        <path d="M98 232c36 16 78 21 120 14 44-8 82-30 109-63" stroke="url(#g1)" stroke-width="10" stroke-linecap="round" opacity="0.9"/>

                        <g>
                            <text x="190" y="160" text-anchor="middle" font-size="120" font-weight="900" font-family="Sora, Inter, system-ui, -apple-system, Segoe UI, sans-serif" fill="url(#g1)" letter-spacing="-6">404</text>
                            <text x="190" y="190" text-anchor="middle" font-size="16" font-weight="700" font-family="Inter, system-ui, -apple-system, Segoe UI, sans-serif" fill="#475569">Not Found</text>
                        </g>

                        <g opacity="0.9">
                            <path d="M64 72c7 0 12 5 12 12s-5 12-12 12-12-5-12-12 5-12 12-12Z" fill="#ffffff" stroke="#ffffff"/>
                            <path d="M320 58c6 0 11 5 11 11s-5 11-11 11-11-5-11-11 5-11 11-11Z" fill="#ffffff" stroke="#ffffff"/>
                            <path d="M312 214c8 0 14 6 14 14s-6 14-14 14-14-6-14-14 6-14 14-14Z" fill="#ffffff" stroke="#ffffff"/>
                        </g>
                    </svg>
                </div>
            </div>

            <style>
                /* Scoped styling for the 404 page only */
                .toolscodex-404-card{
                    background: rgba(255,255,255,0.9);
                    border: 1px solid var(--border);
                    border-radius: 40px;
                    padding: 56px 42px;
                    box-shadow: var(--card-shadow);
                    overflow: hidden;
                    position: relative;
                }

                .toolscodex-404-bg{
                    position:absolute;
                    inset: -2px;
                    background: radial-gradient(800px 220px at 20% 20%, rgba(37, 99, 235,0.18), transparent 60%),
                                radial-gradient(700px 220px at 80% 30%, rgba(124,58,237,0.16), transparent 60%),
                                radial-gradient(900px 240px at 60% 90%, rgba(37, 99, 235,0.10), transparent 60%);
                    pointer-events:none;
                }

                .toolscodex-404-layout{
                    display:grid;
                    grid-template-columns: 1.05fr 0.95fr;
                    gap: 36px;
                    align-items:center;
                    position: relative;
                    z-index: 1;
                }

                .toolscodex-404-card h1{
                    font-size: clamp(2.1rem, 4vw, 3.2rem);
                    line-height: 1.08;
                    font-weight: 900;
                    letter-spacing: -0.02em;
                    margin-bottom: 14px;
                }

                .toolscodex-404-desc{
                    color: var(--text-secondary);
                    font-size: 1.1rem;
                    max-width: 58ch;
                    margin-bottom: 22px;
                }

                .toolscodex-404-actions{
                    display: flex;
                    gap: 12px;
                    flex-wrap: wrap;
                    margin-top: 18px;
                }

                .toolscodex-404-tip{
                    margin-top: 16px;
                    color: var(--text-light);
                    font-size: 0.95rem;
                }

                .toolscodex-404-art{
                    display:flex;
                    justify-content:center;
                    align-items:center;
                    padding: 8px 0;
                }

                .toolscodex-404-card .search-form {
                    width: 100%;
                    display:flex;
                    gap: 12px;
                    flex-wrap: wrap;
                    align-items:center;
                    margin: 0;
                }

                .toolscodex-404-card .search-form label{
                    flex: 1 1 260px;
                    display:block;
                }

                .toolscodex-404-card .search-form .search-field{
                    width: 100%;
                    min-height: 52px;
                    border-radius: 18px;
                    border: 2px solid var(--border);
                    padding: 12px 16px;
                    outline: none;
                    transition: var(--transition);
                    font-size: 1rem;
                    background: #fff;
                }

                .toolscodex-404-card .search-form .search-field:focus {
                    border-color: var(--primary);
                    box-shadow: 0 0 0 6px rgba(37, 99, 235, 0.12);
                }

                .toolscodex-404-card .search-form .search-submit{
                    min-height: 52px;
                    padding: 12px 22px;
                    border-radius: 40px;
                    border: none;
                    font-weight: 800;
                    cursor: pointer;
                    background: linear-gradient(135deg, var(--primary), var(--accent));
                    color: #fff;
                    box-shadow: 0 8px 16px rgba(37, 99, 235, 0.25);
                    transition: var(--transition);
                }

                .toolscodex-404-card .search-form .search-submit:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 12px 24px rgba(37, 99, 235, 0.35);
                }

                /* Responsive: stack for mobile/tablet */
                @media (max-width: 900px) {
                    .toolscodex-404-layout{
                        grid-template-columns: 1fr;
                        gap: 26px;
                    }
                    .toolscodex-404-art svg{
                        width: min(360px, 100%);
                        height: auto;
                    }
                }
            </style>
        </div>
    </section>
</main>

<?php
get_footer();
?>




