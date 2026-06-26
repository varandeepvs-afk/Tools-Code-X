<?php
/**
 * Unique About Us Page – toolscodex
 * @package toolscodex
 */
get_header();
?>
<main id="main-content" class="tc-au">

<!-- ══════ 1. MODERN BENTO HERO ══════ -->
<section class="tc-au__hero-v2">
  <div class="tc-au__bg-mesh" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/about-us-hero.png'); ?>');"></div>
  <div class="container">
    <div class="tc-au__hero-bento">
      <!-- Main Content Card -->
      <div class="tc-au__bento-main tc-au__reveal">
        <div class="tc-au__badge"><span>Our Mission</span></div>
        <h1>Elevating AI Intelligence <br><span class="tc-au__gradient-text">Through Radical Honesty</span></h1>
        <p>In a world of sponsored content and AI hype, toolscodex stands as the independent beacon for professionals who need truth over trends. We test, break, and benchmark AI tools so you can build with confidence.</p>
        <div class="tc-au__hero-actions">
          <a href="<?php echo esc_url(home_url('/latest-reviews/')); ?>" class="btn-primary">Read Our Reviews</a>
          <a href="<?php echo esc_url(home_url('/how-we-test/')); ?>" class="btn-secondary-glass">How We Test</a>
        </div>
      </div>
      
      <!-- Right Side Bento Items -->
      <div class="tc-au__bento-sidebar">
        <!-- Stats Card -->
        <div class="tc-au__bento-stat-card tc-au__reveal" style="transition-delay: 0.1s;">
          <div class="tc-au__stat-grid">
            <div class="tc-au__mini-stat">
              <span class="tc-au__stat-num">500+</span>
              <span class="tc-au__stat-label">AI Tools Tested</span>
            </div>
            <div class="tc-au__mini-stat">
              <span class="tc-au__stat-num">50K+</span>
              <span class="tc-au__stat-label">Monthly Readers</span>
            </div>
          </div>
        </div>
        
        <!-- Trusted Card -->
        <div class="tc-au__bento-trust-card tc-au__reveal" style="transition-delay: 0.2s;">
          <div class="tc-au__trust-header">
            <svg class="tc-au__trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            <span>Expert Verified</span>
          </div>
          <p>Every single tool in our directory undergoes a 12-point quality check by domain experts.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════ 2. THE PROBLEM & SOLUTION ══════ -->
<section class="tc-au__why-us">
  <div class="container">
    <div class="tc-au__why-grid">
      <div class="tc-au__why-content tc-au__reveal">
        <span class="tc-au__label">The Problem</span>
        <h2>Why we created <span class="tc-au__text-indigo">toolscodex</span></h2>
        <p>The AI market is moving faster than most people can keep up with. Every day, dozens of new tools launch, each promising to "revolutionize" your workflow. But most reviews are just rewritten marketing copy or sponsored fluff.</p>
        <div class="tc-au__bullet-list">
          <div class="tc-au__bullet">
            <div class="tc-au__bullet-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            <span><strong>No Sponsored Scores:</strong> We don't take money to change our ratings.</span>
          </div>
          <div class="tc-au__bullet">
            <div class="tc-au__bullet-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            <span><strong>Real Data:</strong> We run benchmarks, not just feature lists.</span>
          </div>
        </div>
      </div>
      <div class="tc-au__why-visual tc-au__reveal">
        <div class="tc-au__glass-stack">
          <div class="tc-au__glass-item tc-au__glass-item--1"><span>8.9/10 Quality</span></div>
          <div class="tc-au__glass-item tc-au__glass-item--2"><span>Verified Expert Review</span></div>
          <div class="tc-au__glass-item tc-au__glass-item--3"><span>$20/mo Value</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════ 3. EXPERTISE — staggered masonry + noise texture ══════ -->
<section class="tc-au__expertise">
  <div class="tc-au__noise" aria-hidden="true"></div>
  <!-- scattered shapes -->
  <svg class="tc-au__shape tc-au__shape--1" width="80" height="80" viewBox="0 0 80 80" aria-hidden="true"><polygon points="40,5 75,65 5,65" fill="none" stroke="rgba(37, 99, 235,.12)" stroke-width="2"/></svg>
  <svg class="tc-au__shape tc-au__shape--2" width="60" height="60" viewBox="0 0 60 60" aria-hidden="true"><circle cx="30" cy="30" r="26" fill="none" stroke="rgba(124,58,237,.10)" stroke-width="2"/></svg>
  <svg class="tc-au__shape tc-au__shape--3" width="50" height="50" viewBox="0 0 50 50" aria-hidden="true"><rect x="8" y="8" width="34" height="34" rx="4" fill="none" stroke="rgba(37, 99, 235,.10)" stroke-width="2" transform="rotate(15 25 25)"/></svg>
  <div class="container" style="position:relative;z-index:1">
    <div class="tc-au__section-head">
      <span class="tc-au__label">What We Excel At</span>
      <h2>Deep Expertise That Drives Every Review</h2>
    </div>
    <div class="tc-au__masonry">
      <?php
      $exp = array(
        array('c'=>'#4f46e5','i'=>'<svg width="26" height="26" viewBox="0 0 24 24" fill="none"><path d="M12 2a7 7 0 017 7c0 2.5-1.5 4.6-3.5 5.8V17a2 2 0 01-2 2h-3a2 2 0 01-2-2v-2.2C6.5 13.6 5 11.5 5 9a7 7 0 017-7z" stroke="currentColor" stroke-width="2"/><path d="M10 17h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>','t'=>'AI & Machine Learning','d'=>'Deep understanding of transformer architectures, model fine-tuning, and output quality evaluation across every major AI vertical.','tall'=>true),
        array('c'=>'#7c3aed','i'=>'<svg width="26" height="26" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="7" height="7" rx="2" stroke="currentColor" stroke-width="2"/><rect x="14" y="3" width="7" height="7" rx="2" stroke="currentColor" stroke-width="2"/><rect x="3" y="14" width="7" height="7" rx="2" stroke="currentColor" stroke-width="2"/><rect x="14" y="14" width="7" height="7" rx="2" stroke="currentColor" stroke-width="2"/></svg>','t'=>'Product & UX Analysis','d'=>'Evaluating onboarding friction, workflow integration, and interface clarity.','tall'=>false),
        array('c'=>'#2563eb','i'=>'<svg width="26" height="26" viewBox="0 0 24 24" fill="none"><path d="M3 3v18h18" stroke="currentColor" stroke-width="2"/><path d="M7 16l4-5 4 3 5-7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>','t'=>'Data-Driven Benchmarks','d'=>'Structured tests measuring quality, speed, and cost-efficiency with real numbers.','tall'=>false),
        array('c'=>'#ef4444','i'=>'<svg width="26" height="26" viewBox="0 0 24 24" fill="none"><path d="M12 2l8 4v6c0 5-3.4 9.4-8 10-4.6-.6-8-5-8-10V6l8-4z" stroke="currentColor" stroke-width="2"/><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>','t'=>'Unbiased Standards','d'=>'Zero sponsorships, no affiliate bias. Every recommendation is earned through genuine testing and honest evaluation.','tall'=>true),
        array('c'=>'#4f46e5','i'=>'<svg width="26" height="26" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>','t'=>'Content & SEO','d'=>'Search-optimized reviews reaching 50K+ readers every month globally.','tall'=>false),
        array('c'=>'#7c3aed','i'=>'<svg width="26" height="26" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10A15.3 15.3 0 0112 2z" stroke="currentColor" stroke-width="1.5"/></svg>','t'=>'Global Perspective','d'=>'Evaluating tools for diverse markets, languages, and worldwide use cases.','tall'=>false),
      );
      foreach($exp as $e):
        $cls = $e['tall'] ? ' tc-au__masonry-card--tall' : '';
      ?>
      <div class="tc-au__masonry-card<?php echo $cls; ?> tc-au__reveal">
        <div class="tc-au__masonry-icon" style="color:<?php echo $e['c']; ?>;background:<?php echo $e['c']; ?>14"><?php echo $e['i']; ?></div>
        <h3><?php echo esc_html($e['t']); ?></h3>
        <p><?php echo esc_html($e['d']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════ 4. METHODOLOGY — horizontal stepper + grid-line bg ══════ -->
<section class="tc-au__method">
  <div class="tc-au__gridlines" aria-hidden="true"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="tc-au__section-head tc-au__section-head--light" style="text-align:center">
      <span class="tc-au__label tc-au__label--light">Our Process</span>
      <h2>How Every Review Gets Made</h2>
    </div>
    <div class="tc-au__stepper">
      <div class="tc-au__stepper-line" aria-hidden="true"></div>
      <?php
      $steps = array(
        array('n'=>'01','t'=>'Research & Discovery','d'=>'We track 200+ sources for new tools, launches, and updates weekly.','c'=>'#4f46e5'),
        array('n'=>'02','t'=>'Hands-On Testing','d'=>'Every tool is tested in real workflows by domain experts.','c'=>'#7c3aed'),
        array('n'=>'03','t'=>'Benchmark & Score','d'=>'Data-backed scoring against competitors on speed, quality, pricing.','c'=>'#2563eb'),
        array('n'=>'04','t'=>'Write & Publish','d'=>'Multiple editorial rounds ensure clarity and accuracy.','c'=>'#ef4444'),
      );
      foreach($steps as $i=>$s): ?>
      <div class="tc-au__stepper-item tc-au__reveal">
        <div class="tc-au__stepper-dot" style="background:<?php echo $s['c']; ?>">
          <span class="tc-au__stepper-pulse" style="background:<?php echo $s['c']; ?>" aria-hidden="true"></span>
          <span><?php echo $s['n']; ?></span>
        </div>
        <div class="tc-au__stepper-card">
          <h4><?php echo esc_html($s['t']); ?></h4>
          <p><?php echo esc_html($s['d']); ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════ 5. JOURNEY — zigzag cards with glowing orbs ══════ -->
<section class="tc-au__journey">
  <div class="container" style="position:relative;z-index:1">
    <div class="tc-au__section-head tc-au__section-head--light" style="text-align:center">
      <span class="tc-au__label tc-au__label--light">Our Story</span>
      <h2>The Journey That Shaped Us</h2>
    </div>
    <div class="tc-au__zigzag">
      <!-- SVG connecting path -->
      <svg class="tc-au__zigzag-path" viewBox="0 0 800 600" preserveAspectRatio="none" aria-hidden="true">
        <path d="M400 0 Q200 100 400 200 Q600 300 400 400 Q200 500 400 600" fill="none" stroke="url(#zigGrad)" stroke-width="2" stroke-dasharray="8 6"/>
        <defs><linearGradient id="zigGrad" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#4f46e5"/><stop offset="50%" stop-color="#7c3aed"/><stop offset="100%" stop-color="#2563eb"/></linearGradient></defs>
      </svg>
      <?php
      $journey = array(
        array('y'=>'2025','t'=>'The Spark','d'=>'Frustrated by unreliable AI reviews, we envisioned a platform built on real testing and radical honesty.','up'=>false,'side'=>'left'),
        array('y'=>'2026','t'=>'Launch & Liftoff','d'=>'toolscodex went live with 500+ curated reviews, growing to 50K+ monthly readers within months.','up'=>false,'side'=>'right'),
        array('y'=>'2027','t'=>'Community & Intelligence','d'=>'Launching interactive comparisons, community forums, and AI-powered recommendation engine.','up'=>true,'side'=>'left'),
        array('y'=>'2028','t'=>'Global Scale','d'=>'Expanding to 10+ languages with quarterly industry benchmark reports distributed worldwide.','up'=>true,'side'=>'right'),
      );
      foreach($journey as $i=>$j): ?>
      <div class="tc-au__zigzag-node tc-au__zigzag-node--<?php echo $j['side']; ?> tc-au__reveal">
        <div class="tc-au__zigzag-orb" aria-hidden="true"></div>
        <div class="tc-au__zigzag-card">
          <div class="tc-au__zigzag-yr">
            <span class="tc-au__yr-badge"><?php echo esc_html($j['y']); ?></span>
            <?php if($j['up']): ?><span class="tc-au__yr-soon">Upcoming</span><?php endif; ?>
          </div>
          <h3><?php echo esc_html($j['t']); ?></h3>
          <p><?php echo esc_html($j['d']); ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════ 6. GOALS — bento grid + glassmorphism + mesh bg ══════ -->
<section class="tc-au__goals">
  <div class="tc-au__mesh" aria-hidden="true"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="tc-au__section-head" style="text-align:center">
      <span class="tc-au__label">Looking Ahead</span>
      <h2>Our Goals & Future Vision</h2>
    </div>
    <div class="tc-au__bento">
      <?php
      $goals = array(
        array('span'=>'wide','c'=>'#4f46e5','i'=>'<svg width="28" height="28" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="6" stroke="currentColor" stroke-width="1.5" opacity=".5"/><circle cx="12" cy="12" r="2.5" fill="currentColor"/></svg>','t'=>'1,000+ Tools by 2027','d'=>'Doubling our directory with in-depth reviews across every emerging AI vertical.'),
        array('span'=>'normal','c'=>'#7c3aed','i'=>'<svg width="28" height="28" viewBox="0 0 24 24" fill="none"><path d="M4 6h16M4 12h10M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>','t'=>'Comparison Engine','d'=>'Side-by-side tool comparisons with live data.'),
        array('span'=>'normal','c'=>'#2563eb','i'=>'<svg width="28" height="28" viewBox="0 0 24 24" fill="none"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="2"/><circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2"/><path d="M23 21v-2a4 4 0 00-3-3.87" stroke="currentColor" stroke-width="2"/></svg>','t'=>'Community Platform','d'=>'User forums, expert AMAs, and crowd reviews.'),
        array('span'=>'normal','c'=>'#ef4444','i'=>'<svg width="28" height="28" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10" stroke="currentColor" stroke-width="1.5"/></svg>','t'=>'10+ Languages','d'=>'Localized reviews for global audiences.'),
        array('span'=>'wide','c'=>'#7c3aed','i'=>'<svg width="28" height="28" viewBox="0 0 24 24" fill="none"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z" stroke="currentColor" stroke-width="2"/><line x1="4" y1="22" x2="4" y2="15" stroke="currentColor" stroke-width="2"/></svg>','t'=>'Industry Benchmark Reports','d'=>'Quarterly data reports setting the gold standard for AI tool evaluation worldwide—trusted by professionals.'),
      );
      foreach($goals as $g):
        $cls = $g['span']==='wide' ? ' tc-au__bento-card--wide' : '';
      ?>
      <div class="tc-au__bento-card<?php echo $cls; ?> tc-au__reveal">
        <div class="tc-au__bento-icon" style="color:<?php echo $g['c']; ?>"><?php echo $g['i']; ?></div>
        <h3><?php echo esc_html($g['t']); ?></h3>
        <p><?php echo esc_html($g['d']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════ 7. AUDIENCE — wave divider + offset depth cards ══════ -->
<section class="tc-au__audience">
  <div class="container">
    <div class="tc-au__section-head" style="text-align:center">
      <span class="tc-au__label">Who Is It For</span>
      <h2>Built for People Who Value Their Time</h2>
    </div>
    <div class="tc-au__offset-grid">
      <?php
      $aud = array(
        array('i'=>'<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke="currentColor" stroke-width="1.8"/></svg>','t'=>'Professionals & Teams','d'=>'Find AI tools for productivity, marketing, dev, and operations.'),
        array('i'=>'<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>','t'=>'Entrepreneurs','d'=>'Spot opportunities, test new tools, and move fast with confidence.'),
        array('i'=>'<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 19l7-7-3-3-7 7v3h3z" stroke="currentColor" stroke-width="1.8"/><path d="M18 13l-1.5-7.5L9 7l2 5" stroke="currentColor" stroke-width="1.8"/></svg>','t'=>'Creators & Freelancers','d'=>'Accelerate design, writing, video, and content production workflows.'),
        array('i'=>'<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2zM22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z" stroke="currentColor" stroke-width="1.8"/></svg>','t'=>'Enthusiasts & Learners','d'=>'Explore the AI landscape and understand the tools shaping the future.'),
      );
      foreach($aud as $i=>$a): ?>
      <div class="tc-au__offset-card tc-au__reveal" style="--offset:<?php echo $i*12; ?>px">
        <div class="tc-au__offset-icon"><?php echo $a['i']; ?></div>
        <h3><?php echo esc_html($a['t']); ?></h3>
        <p><?php echo esc_html($a['d']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════ 8. DEDICATION — large typography + vertical accent + pills ══════ -->
<section class="tc-au__dedication">
  <div class="tc-au__dedication-split" aria-hidden="true"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="tc-au__dedication-layout">
      <div class="tc-au__dedication-text">

        <h2>Built with Purpose.<br>Driven by Honesty.</h2>
        <p>Every review, comparison, and guide is fueled by a genuine desire to help people make better AI decisions. We never cut corners.</p>
      </div>
      <div class="tc-au__dedication-pills">
        <?php
        $vals = array(
          array('c'=>'#4f46e5','l'=>'Integrity First'),
          array('c'=>'#7c3aed','l'=>'Radical Transparency'),
          array('c'=>'#2563eb','l'=>'Relentless Quality'),
          array('c'=>'#ef4444','l'=>'Community Driven'),
          array('c'=>'#4f46e5','l'=>'Continuous Innovation'),
          array('c'=>'#7c3aed','l'=>'Passion for AI'),
        );
        foreach($vals as $v): ?>
        <div class="tc-au__pill-val" style="--pill-c:<?php echo $v['c']; ?>">
          <span class="tc-au__pill-dot" aria-hidden="true"></span>
          <?php echo esc_html($v['l']); ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ══════ 9. FAQ — minimal single-column accordion ══════ -->
<section class="tc-au__faq">
  <div class="container">
    <div class="tc-au__section-head" style="text-align:center">
      <span class="tc-au__label">FAQ</span>
      <h2>Frequently Asked Questions</h2>
    </div>
    <div class="tc-au__faq-list">
      <?php
      $faqs = array(
        array('q'=>'What is toolscodex?','a'=>'An independent AI tools directory with expert reviews, honest benchmarks, and transparent comparisons—no sponsorships, no bias.'),
        array('q'=>'How do you review tools?','a'=>'Every tool goes through hands-on testing, feature analysis, UX evaluation, benchmark scoring, and editorial review before publishing.'),
        array('q'=>'Is toolscodex free?','a'=>'Yes. We believe access to honest AI tool reviews should be free for everyone.'),
        array('q'=>'Do you accept paid reviews?','a'=>'Never. Our editorial independence is non-negotiable—no payment influences our scores.'),
        array('q'=>'How can I submit an AI tool?','a'=>'Through our Submit page or contact form. Our team personally reviews every submission.'),
      );
      foreach($faqs as $fi=>$f): ?>
      <div class="tc-au__faq-item<?php echo $fi===0?' tc-au__faq-open':''; ?>">
        <button class="tc-au__faq-q" type="button"><span><?php echo esc_html($f['q']); ?></span><span class="tc-au__faq-toggle"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg></span></button>
        <div class="tc-au__faq-a"><div class="tc-au__faq-a-inner"><p><?php echo esc_html($f['a']); ?></p></div></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════ 10. CTA — corner-cut shape + dot overlay ══════ -->
<section class="tc-au__cta">
  <div class="container">
    <div class="tc-au__cta-card">
      <div class="tc-au__cta-dots" aria-hidden="true"></div>
      <div class="tc-au__cta-inner">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="margin-bottom:12px"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" stroke="white" stroke-width="2"/></svg>
        <h2>Want to Collaborate?</h2>
        <p>Have a tool to submit, a partnership idea, or just feedback? We'd love to hear from you.</p>
        <div class="tc-au__cta-btns">
          <a class="tc-au__cta-btn tc-au__cta-btn--white" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact Us</a>
          <a class="tc-au__cta-btn tc-au__cta-btn--ghost" href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a>
        </div>
      </div>
    </div>
  </div>
</section>

</main>
<?php get_footer(); ?>


