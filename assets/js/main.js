// Mobile menu toggle and smooth scrolling shared across the site.

(function () {
    // ── Header scroll state ──
    const siteHeader = document.getElementById('siteHeader');
    if (siteHeader) {
        let ticking = false;
        const scrollThreshold = 10;
        function updateHeaderScroll() {
            const sy = window.scrollY || window.pageYOffset;
            if (sy > scrollThreshold) {
                siteHeader.classList.add('header-scrolled');
            } else {
                siteHeader.classList.remove('header-scrolled');
            }
            ticking = false;
        }
        window.addEventListener('scroll', function() {
            if (!ticking) {
                window.requestAnimationFrame(updateHeaderScroll);
                ticking = true;
            }
        }, { passive: true });
        updateHeaderScroll();
    }

    // ── Search panel toggle ──
    const searchToggle = document.getElementById('headerSearchToggle');
    const searchPanel = document.getElementById('headerSearchPanel');
    const searchInput = document.getElementById('headerSearchInput');

    if (searchToggle && searchPanel) {
        searchToggle.addEventListener('click', function () {
            const isOpen = searchPanel.classList.toggle('is-open');
            if (isOpen && searchInput) {
                setTimeout(function () { searchInput.focus(); }, 150);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && searchPanel.classList.contains('is-open')) {
                searchPanel.classList.remove('is-open');
                searchToggle.focus();
            }
        });

        document.addEventListener('click', function (e) {
            if (
                searchPanel.classList.contains('is-open') &&
                !searchPanel.contains(e.target) &&
                !searchToggle.contains(e.target)
            ) {
                searchPanel.classList.remove('is-open');
            }
        });
    }

    // ── Mobile menu toggle ──
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mainNav = document.getElementById('mainNav');

    if (mobileMenuToggle && mainNav) {
        mobileMenuToggle.addEventListener('click', function () {
            const isActive = this.classList.toggle('active');
            mainNav.classList.toggle('active');
            this.setAttribute('aria-expanded', isActive ? 'true' : 'false');
        });

        const navLinks = mainNav.querySelectorAll('a');
        navLinks.forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenuToggle.classList.remove('active');
                mainNav.classList.remove('active');
                mobileMenuToggle.setAttribute('aria-expanded', 'false');
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && mobileMenuToggle.classList.contains('active')) {
                mobileMenuToggle.classList.remove('active');
                mainNav.classList.remove('active');
                mobileMenuToggle.setAttribute('aria-expanded', 'false');
            }
        });

        // Close menu when clicking anywhere outside
        document.addEventListener('click', function (e) {
            if (
                mobileMenuToggle.classList.contains('active') &&
                !mainNav.contains(e.target) &&
                !mobileMenuToggle.contains(e.target)
            ) {
                mobileMenuToggle.classList.remove('active');
                mainNav.classList.remove('active');
                mobileMenuToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Smooth scroll for in-page anchors.
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href && href !== '#') {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });

    // FAQ accordion (About Us page).
    const faqItems = document.querySelectorAll('.tc-au__faq-item');
    if (faqItems.length) {
        faqItems.forEach(function (item) {
            const btn = item.querySelector('.tc-au__faq-q');
            if (!btn) return;

            btn.setAttribute('aria-expanded', item.classList.contains('tc-au__faq-open') ? 'true' : 'false');

            btn.addEventListener('click', function () {
                const isOpen = item.classList.contains('tc-au__faq-open');

                // Close all other FAQs first (single-open accordion).
                faqItems.forEach(function (other) {
                    other.classList.remove('tc-au__faq-open');
                    const otherBtn = other.querySelector('.tc-au__faq-q');
                    if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                });

                // Toggle current.
                if (!isOpen) {
                    item.classList.add('tc-au__faq-open');
                    btn.setAttribute('aria-expanded', 'true');
                }
            });
        });
    }

    // Scroll reveal animation (About Us page .tc-au__reveal elements).
    var revealEls = document.querySelectorAll('.tc-au__reveal');
    if (revealEls.length && 'IntersectionObserver' in window) {
        var revealObserver = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('tc-au--visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
        );
        revealEls.forEach(function (el) {
            revealObserver.observe(el);
        });
    }
})();

