<?php
/**
 * Template Name: Submit Tool
 * @package toolscodex
 */
get_header();
?>

<main id="main-content" class="tc-submit">

    <section class="tc-submit__hero full-section">
        <div class="tc-submit__hero-bg"></div>
        <div class="container">
            <nav class="tc-alltools-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>"><i class="fas fa-home"></i> Home</a>
                <span class="tc-alltools-breadcrumb__sep"><i class="fas fa-chevron-right"></i></span>
                <span aria-current="page">Submit a Tool</span>
            </nav>

            <div class="tc-submit__hero-content">
                <div class="tc-submit__badge"><i class="fas fa-rocket"></i> Get Listed</div>
                <h1>Submit Your <span class="tc-submit__accent">AI Tool</span></h1>
                <div class="tc-alltools-hero__line"></div>
                <p class="tc-submit__desc">Have an AI tool you'd like to see listed on toolscodex? Submit it below and our editorial team will review it within 3–5 business days.</p>

                <div class="tc-submit__stats">
                    <div class="tc-submit__stat"><i class="fas fa-check-circle"></i> Expert Reviewed</div>
                    <div class="tc-submit__stat"><i class="fas fa-bolt"></i> Fast Listing</div>
                    <div class="tc-submit__stat"><i class="fas fa-eye"></i> 50K+ Monthly Readers</div>
                </div>
            </div>
        </div>
    </section>

    <section class="tc-submit__form-section">
        <div class="container">
            <div class="tc-submit__layout">

                <!-- Form -->
                <div class="tc-submit__form-wrap">
                    <h2>Tool Details</h2>
                    <p class="tc-submit__form-sub">Fill in all the details about your AI tool. The more detail you provide, the faster we can review it.</p>

                    <form class="tc-submit__form" id="submitToolForm" novalidate>
                        <div class="tc-submit__field">
                            <label for="tool_name">Tool Name <span class="req">*</span></label>
                            <input type="text" id="tool_name" name="tool_name" placeholder="e.g. ChatGPT, Midjourney" required>
                        </div>

                        <div class="tc-submit__field">
                            <label for="tool_url">Website URL <span class="req">*</span></label>
                            <input type="url" id="tool_url" name="tool_url" placeholder="https://yourtool.com" required>
                        </div>

                        <div class="tc-submit__field">
                            <label for="tool_category">Category <span class="req">*</span></label>
                            <select id="tool_category" name="tool_category" required>
                                <option value="">Select a category...</option>
                                <option value="Writing Assistant">Writing Assistant</option>
                                <option value="Image Generation">Image Generation</option>
                                <option value="Video Generation">Video Generation</option>
                                <option value="Video Editing">Video Editing</option>
                                <option value="Coding Assistant">Coding Assistant</option>
                                <option value="Graphic Design">Graphic Design</option>
                                <option value="Productivity">Productivity</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="tc-submit__field">
                            <label for="tool_pricing">Pricing Model <span class="req">*</span></label>
                            <select id="tool_pricing" name="tool_pricing" required>
                                <option value="">Select pricing...</option>
                                <option value="Free">Free</option>
                                <option value="Freemium">Freemium</option>
                                <option value="Paid">Paid</option>
                                <option value="Open Source">Open Source</option>
                            </select>
                        </div>

                        <div class="tc-submit__field">
                            <label for="tool_desc">Short Description <span class="req">*</span></label>
                            <textarea id="tool_desc" name="tool_desc" rows="4" placeholder="Describe what your tool does in 2-3 sentences..." required></textarea>
                        </div>

                        <div class="tc-submit__field">
                            <label for="submitter_email">Your Email <span class="req">*</span></label>
                            <input type="email" id="submitter_email" name="submitter_email" placeholder="you@example.com" required>
                        </div>

                        <div class="tc-submit__field">
                            <label for="tool_features">Key Features (optional)</label>
                            <textarea id="tool_features" name="tool_features" rows="3" placeholder="List 3-5 key features of your tool..."></textarea>
                        </div>

                        <button type="submit" class="tc-submit__btn" id="submitToolBtn">
                            <i class="fas fa-paper-plane"></i> Submit for Review
                        </button>

                        <div class="tc-submit__msg" id="submitMsg" style="display:none;"></div>
                    </form>
                </div>

                <!-- Sidebar -->
                <div class="tc-submit__sidebar">
                    <div class="tc-submit__info-card">
                        <h3><i class="fas fa-info-circle"></i> What Happens Next?</h3>
                        <ol class="tc-submit__steps">
                            <li><strong>We Review</strong> — Our editorial team evaluates your tool within 3–5 days.</li>
                            <li><strong>We Test</strong> — We hands-on test the tool against our 12-point framework.</li>
                            <li><strong>We List</strong> — Approved tools get a full listing page with a detailed review.</li>
                            <li><strong>You're Notified</strong> — We email you the result either way.</li>
                        </ol>
                    </div>

                    <div class="tc-submit__info-card tc-submit__info-card--blue">
                        <h3><i class="fas fa-star"></i> Listing Criteria</h3>
                        <ul class="tc-submit__criteria">
                            <li><i class="fas fa-check"></i> Genuinely AI-powered</li>
                            <li><i class="fas fa-check"></i> Publicly accessible</li>
                            <li><i class="fas fa-check"></i> Provides real value to users</li>
                            <li><i class="fas fa-check"></i> Has a working website</li>
                        </ul>
                    </div>

                    <div class="tc-submit__info-card tc-submit__info-card--dark">
                        <p>Need help or have questions?</p>
                        <a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="tc-submit__contact-link">
                            <i class="fas fa-envelope"></i> Contact Our Team
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<style>
/* ── Submit Tool Page ── */
.tc-submit__hero { background: #000; color: #fff; padding: 80px 0 60px; position: relative; overflow: hidden; }
.tc-submit__hero-bg { position: absolute; inset: 0; background: radial-gradient(ellipse at 70% 50%, rgba(37,99,235,0.08) 0%, transparent 70%); pointer-events: none; }
.tc-submit__hero-content { max-width: 700px; position: relative; z-index: 1; }
.tc-submit__badge { display: inline-flex; align-items: center; gap: 8px; background: rgba(37,99,235,0.1); border: 1px solid rgba(37,99,235,0.3); color: #60a5fa; padding: 6px 16px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; letter-spacing: 0.05em; margin-bottom: 20px; }
.tc-submit__hero h1 { font-family: "Sora", sans-serif; font-size: 3rem; font-weight: 700; letter-spacing: -0.04em; line-height: 1.1; margin-bottom: 20px; }
.tc-submit__accent { background: linear-gradient(to bottom, #ffffff 0%, #cbd5e1 45%, #94a3b8 50%, #f1f5f9 55%, #ffffff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.tc-submit__desc { font-size: 1.1rem; color: rgba(255,255,255,0.65); line-height: 1.75; margin-bottom: 32px; }
.tc-submit__stats { display: flex; gap: 24px; flex-wrap: wrap; }
.tc-submit__stat { display: flex; align-items: center; gap: 8px; font-size: 0.85rem; color: rgba(255,255,255,0.6); font-weight: 500; }
.tc-submit__stat i { color: #2563eb; }

/* Form Section */
.tc-submit__form-section { background: #000; padding: 80px 0; }
.tc-submit__layout { display: grid; grid-template-columns: 1fr 380px; gap: 48px; align-items: start; }
.tc-submit__form-wrap h2 { font-family: "Sora", sans-serif; font-size: 1.6rem; font-weight: 700; color: #fff; margin-bottom: 8px; }
.tc-submit__form-sub { color: rgba(255,255,255,0.5); font-size: 0.95rem; margin-bottom: 32px; }

.tc-submit__form { display: flex; flex-direction: column; gap: 20px; }
.tc-submit__field { display: flex; flex-direction: column; gap: 8px; }
.tc-submit__field label { font-size: 0.88rem; font-weight: 600; color: rgba(255,255,255,0.8); letter-spacing: 0.02em; }
.tc-submit__field .req { color: #2563eb; }
.tc-submit__field input,
.tc-submit__field select,
.tc-submit__field textarea { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 12px 16px; color: #f8fafc; font-family: "Inter", sans-serif; font-size: 0.95rem; outline: none; transition: border-color 0.3s, box-shadow 0.3s; width: 100%; }
.tc-submit__field select option { background: #0a0a0a; }
.tc-submit__field input:focus,
.tc-submit__field select:focus,
.tc-submit__field textarea:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.15); }
.tc-submit__field input::placeholder,
.tc-submit__field textarea::placeholder { color: rgba(255,255,255,0.25); }

.tc-submit__btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; background: #2563eb; color: #fff; border: none; border-radius: 10px; padding: 14px 32px; font-size: 1rem; font-weight: 600; font-family: "Inter", sans-serif; cursor: pointer; transition: all 0.3s; margin-top: 8px; position: relative; overflow: hidden; }
.tc-submit__btn::after { content: ''; position: absolute; top: -50%; left: -60%; width: 30%; height: 200%; background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%); transform: rotate(35deg); transition: left 0.6s cubic-bezier(0.19,1,0.22,1); }
.tc-submit__btn:hover::after { left: 140%; }
.tc-submit__btn:hover { background: #1d4ed8; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(37,99,235,0.4); }

.tc-submit__msg { padding: 14px 18px; border-radius: 10px; font-size: 0.9rem; font-weight: 500; margin-top: 8px; }
.tc-submit__msg.success { background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.3); color: #86efac; }
.tc-submit__msg.error { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #fca5a5; }

/* Sidebar */
.tc-submit__sidebar { display: flex; flex-direction: column; gap: 20px; }
.tc-submit__info-card { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); box-shadow: inset 0 1px 0 rgba(255,255,255,0.05); border-radius: 16px; padding: 24px; }
.tc-submit__info-card--blue { border-color: rgba(37,99,235,0.2); background: rgba(37,99,235,0.05); }
.tc-submit__info-card--dark { text-align: center; }
.tc-submit__info-card h3 { font-family: "Sora", sans-serif; font-size: 1rem; font-weight: 600; color: #fff; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
.tc-submit__info-card h3 i { color: #2563eb; }
.tc-submit__steps { list-style: none; counter-reset: steps; display: flex; flex-direction: column; gap: 14px; }
.tc-submit__steps li { display: flex; gap: 12px; font-size: 0.88rem; color: rgba(255,255,255,0.65); line-height: 1.5; counter-increment: steps; }
.tc-submit__steps li::before { content: counter(steps); min-width: 22px; height: 22px; background: rgba(37,99,235,0.2); border: 1px solid rgba(37,99,235,0.4); color: #60a5fa; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700; flex-shrink: 0; margin-top: 1px; }
.tc-submit__criteria { list-style: none; display: flex; flex-direction: column; gap: 10px; }
.tc-submit__criteria li { display: flex; align-items: center; gap: 10px; font-size: 0.88rem; color: rgba(255,255,255,0.7); }
.tc-submit__criteria li i { color: #2563eb; font-size: 0.8rem; }
.tc-submit__info-card--dark p { color: rgba(255,255,255,0.5); font-size: 0.88rem; margin-bottom: 12px; }
.tc-submit__contact-link { display: inline-flex; align-items: center; gap: 8px; color: #60a5fa; font-weight: 600; font-size: 0.9rem; text-decoration: none; transition: color 0.3s; }
.tc-submit__contact-link:hover { color: #fff; }

@media (max-width: 991px) {
    .tc-submit__layout { grid-template-columns: 1fr; }
    .tc-submit__hero h1 { font-size: 2.2rem; }
}
</style>

<script>
document.getElementById('submitToolForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var btn = document.getElementById('submitToolBtn');
    var msg = document.getElementById('submitMsg');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';

    // Simulate submission (replace with actual API/email endpoint)
    setTimeout(function() {
        msg.style.display = 'block';
        msg.className = 'tc-submit__msg success';
        msg.innerHTML = '<i class="fas fa-check-circle"></i> Thank you! Your tool has been submitted for review. We\'ll get back to you within 3–5 business days.';
        btn.innerHTML = '<i class="fas fa-check"></i> Submitted!';
        document.getElementById('submitToolForm').reset();
    }, 1200);
});
</script>

<?php get_footer(); ?>
