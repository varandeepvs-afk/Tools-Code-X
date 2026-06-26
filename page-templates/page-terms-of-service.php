<?php
/**
 * Template Name: Terms of Service
 *
 * Modern alternating Z-pattern legal layout with abstract vectors.
 *
 * @package toolscodex
 */

get_header();
?>

<main id="main-content" class="tc-terms">
    
    <!-- HEADER -->
    <header class="tc-terms__hero">
        <div class="tc-terms__hero-grid" aria-hidden="true"></div>
        <div class="container">
            <div class="tc-terms__icon-wrap">
                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" class="tc-terms__hero-svg">
                    <!-- Base Document -->
                    <rect x="5" y="2" width="14" height="20" rx="2" stroke="url(#terms-grad)" stroke-width="1.5"/>
                    <path d="M9 6H15" stroke="rgba(255,255,255,0.4)" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M9 10H15" stroke="rgba(255,255,255,0.4)" stroke-width="1.5" stroke-linecap="round"/>
                    
                    <!-- Floating Gavel Overlay -->
                    <path d="M12 21L18 15L15 12L9 18L12 21Z" fill="#60a5fa" stroke="#8b5cf6" stroke-width="1"/>
                    <path d="M18 15L21 12L18 9L15 12" fill="#d8b4fe" stroke="#8b5cf6" stroke-width="1"/>
                    <circle cx="15" cy="12" r="1.5" fill="#5b21b6"/>

                    <defs>
                        <linearGradient id="terms-grad" x1="5" y1="2" x2="19" y2="22" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#8b5cf6"/>
                            <stop offset="1" stop-color="#4f46e5"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <h1>Terms of <span class="tc-terms__highlight">Service</span></h1>
            <p>Our operational contract. Clear, straightforward guidelines governing your use of toolscodex's data, reviews, and infrastructure.</p>
        </div>
    </header>

    <!-- CONTENT ALONG Z-PATTERN -->
    <section class="tc-terms__body container">
        
        <!-- BLOCK 1: LEFT ALIGNED -->
        <div class="tc-terms__z-block">
            <div class="tc-terms__z-text">
                <span class="tc-terms__number">01</span>
                <h2>Licensing & Distribution</h2>
                <p>All reviews, imagery, benchmarks, and architectural methodologies published on this domain are the exclusive intellectual property of toolscodex. You are granted a non-exclusive, revocable license to view this content strictly for personal, non-commercial utilization.</p>
                <div class="tc-terms__tldr">
                    <strong>TL;DR:</strong> You can read our reviews, but you can't copy-paste them onto your own blog or scrape our data to train your LLM.
                </div>
            </div>
            <div class="tc-terms__z-visual">
                <div class="tc-terms__abstract-box tc-terms__abstract-box--p1"></div>
            </div>
        </div>

        <!-- BLOCK 2: RIGHT ALIGNED -->
        <div class="tc-terms__z-block tc-terms__z-block--reverse">
            <div class="tc-terms__z-visual tc-terms__z-visual--reverse">
                <div class="tc-terms__abstract-box tc-terms__abstract-box--p2"></div>
            </div>
            <div class="tc-terms__z-text">
                <span class="tc-terms__number">02</span>
                <h2>Sponsorship Integrity</h2>
                <p>We accept advertising placements, clearly denoted by "Sponsored" tags. However, purchasing an ad slot does not mathematically bind or alter the editorial score given in an organic review. Any attempt to mandate a positive review via financial leverage will result in a permanent ban from our network.</p>
                <div class="tc-terms__tldr">
                    <strong>TL;DR:</strong> You can buy an ad, but you cannot buy a 5-star review. Our scores are mathematically isolated from our sales department.
                </div>
            </div>
        </div>

        <!-- BLOCK 3: LEFT ALIGNED -->
        <div class="tc-terms__z-block">
            <div class="tc-terms__z-text">
                <span class="tc-terms__number">03</span>
                <h2>Limitation of Liability</h2>
                <p>The AI landscape mutates weekly. While we strive to update pricing strings and feature lists, the data representations here are snapped at the time of the review. We accept zero liability for financial losses incurred if a third-party tool changes their API pricing without our immediate detection.</p>
                <div class="tc-terms__tldr">
                    <strong>TL;DR:</strong> AI tools change fast. Double-check a tool's pricing on their actual website before whipping out your credit card.
                </div>
            </div>
            <div class="tc-terms__z-visual">
                <div class="tc-terms__abstract-box tc-terms__abstract-box--p3"></div>
            </div>
        </div>

    </section>

</main>

<?php get_footer(); ?>

