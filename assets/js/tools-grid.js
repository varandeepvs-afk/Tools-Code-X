// Front-page tools grid — Client-side pagination (20 per page).
// Performance-optimized: Hybrid CSR for massive DOM reduction.

(function () {
    'use strict';

    var grid = document.getElementById('toolsGrid');
    if (!grid) return;

    var paginationNav = document.getElementById('tcHomePagination');
    var emptyState = document.getElementById('emptyState');
    var categoryFilter = document.getElementById('categoryFilter');
    var mainSearch = document.getElementById('mainSearch');

    var cardNodes = Array.from(grid.querySelectorAll('[data-tool-card="1"]'));

    // Pre-cache DOM cards (first 20)
    var cardDataCache = cardNodes.map(function (card) {
        var h3 = card.querySelector('h3');
        var origName = card.getAttribute('data-name');
        if (h3 && h3.childNodes.length > 0) {
            origName = h3.childNodes[0].textContent.trim();
        }
        return {
            isRendered: true,
            el: card,
            originalName: origName,
            name: (card.getAttribute('data-name') || '').toLowerCase(),
            description: (card.getAttribute('data-description') || '').toLowerCase(),
            category: (card.getAttribute('data-category') || '').toLowerCase(),
            status: (card.getAttribute('data-status') || '').toLowerCase(),
            price: card.getAttribute('data-price') || '',
            free_plan: card.getAttribute('data-free-plan') || '',
            likes: Number(card.getAttribute('data-likes') || '0'),
            toolId: card.getAttribute('data-tool-id') || '',
            slug: (card.getAttribute('data-name') || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, ''),
            platforms: (card.getAttribute('data-platforms') || 'Web').split(','),
            best_for: card.getAttribute('data-best-for') || ''
        };
    });

    // Parse JSON cards (the rest)
    var jsonTag = document.getElementById('tc-tools-json');
    if (jsonTag) {
        (window.requestIdleCallback || setTimeout)(function() {
            try {
                var jsonTools = JSON.parse(jsonTag.textContent);
                
                var index = 0;
                var chunkSize = 20;
                function processChunk() {
                    var chunkEnd = Math.min(index + chunkSize, jsonTools.length);
                    for (; index < chunkEnd; index++) {
                        var tool = jsonTools[index];
                        cardDataCache.push({
                            isRendered: false,
                            el: null,
                            originalName: tool.original_name || '',
                            name: (tool.name || '').toLowerCase(),
                            description: (tool.description || '').toLowerCase(),
                            category: (tool.category || '').toLowerCase(),
                            status: (tool.status || '').toLowerCase(),
                            price: tool.price || '',
                            free_plan: tool.free_plan || '',
                            likes: Number(tool.likes || '0'),
                            toolId: tool.tool_id || '',
                            slug: tool.slug || '',
                            platforms: tool.platforms || ['Web'],
                            best_for: tool.best_for || ''
                        });
                    }
                    if (index < jsonTools.length) {
                        (window.requestIdleCallback || setTimeout)(processChunk);
                    } else {
                        render();
                    }
                }
                processChunk();
            } catch(e) {
                console.error('ToolsCodex: Failed to parse tools JSON', e);
            }
        }, { timeout: 2000 });
    }

    var PAGE_SIZE = 20;
    var currentPage = 1;

    var state = {
        isFreeOnly: false,
        category: '',
        searchQuery: '',
    };

    function createCardHTML(data) {
        var priceClass = 'paid';
        var priceVal = data.price || (data.status ? data.status.charAt(0).toUpperCase() + data.status.slice(1) : 'Paid');
        if ((data.price || '').toLowerCase() === 'free' || (data.status || '').toLowerCase() === 'free') {
            priceClass = 'free';
        } else if ((data.status || '').toLowerCase() === 'freemium') {
            priceClass = 'freemium';
        }

        var priceHtml = '<span class="price-tag ' + priceClass + '">' + priceVal + '</span>';
        if (data.free_plan) {
            priceHtml += ' <span class="price-tag free" style="background:rgba(16,185,129,0.1); color:#10b981; font-size:0.65rem; border:1px solid rgba(16,185,129,0.2);">' + data.free_plan + '</span>';
        }

        var badge = data.category ? '<span class="tool-badge">' + (data.category.charAt(0).toUpperCase() + data.category.slice(1)) + '</span>' : '';
        var initial = data.originalName ? data.originalName.charAt(0).toUpperCase() : '?';
        var thumbHtml = '<div class="tool-card-placeholder"><span>' + initial + '</span></div>';
        
        var descText = (data.description || '').replace(/<[^>]*>?/gm, '');
        var sentences = descText.split('.');
        var f1 = sentences[0] ? sentences[0].trim() : 'Powerful AI features for your workflow';
        var f2 = sentences[1] ? sentences[1].trim() : 'Improves productivity and efficiency';
        f1 = f1.split(' ').slice(0, 8).join(' ');
        f2 = f2.split(' ').slice(0, 8).join(' ');
        if(!f2 || f1 === f2) f2 = 'Enhances creative capabilities';

        return '<article class="tool-card" tabindex="0" ' +
            'aria-label="' + data.originalName + ' card" ' +
            'data-tool-card="1" ' +
            'data-tool-id="' + data.toolId + '" ' +
            'data-name="' + data.name + '" ' +
            'data-description="' + data.description.replace(/"/g, '&quot;') + '" ' +
            'data-category="' + data.category + '" ' +
            'data-status="' + data.status + '" ' +
            'data-price="' + data.price + '" ' +
            'data-free-plan="' + data.free_plan + '" ' +
            'data-price-raw="' + (data.price||'').toLowerCase() + '" ' +
            'data-likes="' + data.likes + '">' +
            
            '<div class="tool-card-thumbnail">' +
                '<button class="tool-bookmark" aria-label="Save tool" type="button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px;"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path></svg></button>' +
                thumbHtml +
            '</div>' +
            
            '<div class="tool-card-body">' +
                '<div class="card-header">' +
                    '<div class="tool-info" style="width:100%;">' +
                        '<h3 style="justify-content: space-between; flex-wrap: wrap; gap: 8px;">' +
                            '<span style="display:flex;align-items:center;">' +
                                data.originalName +
                                ' <span class="tool-verified" title="Expert Verified" style="display:inline-flex;align-items:center;margin-left:6px;"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px;color:var(--primary);"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg></span>' +
                            '</span>' +
                            '<span style="display:flex; gap:6px; align-items:center;">' +
                                badge +
                            '</span>' +
                        '</h3>' +
                    '</div>' +
                '</div>' +
                
                '<ul class="tool-features-list">' +
                    '<li><i class="fas fa-check"></i> ' + f1 + '</li>' +
                    '<li><i class="fas fa-check"></i> ' + f2 + '</li>' +
                '</ul>' +
                
                (data.best_for ? '<div class="tool-best-for" style="margin: 0 20px 16px; padding: 8px 12px; background: rgba(79, 70, 229, 0.2); border: 1px solid rgba(79, 70, 229, 0.4); border-radius: 8px; display: flex; align-items: center; gap: 8px;">' +
                    '<i class="fas fa-bullseye" style="color: #A5B4FC; font-size: 0.9rem;"></i>' +
                    '<span style="font-size: 0.8rem; font-weight: 700; color: #E2E8F0;">Best for: <span style="color: #FFFFFF; font-weight: 800;">' + data.best_for + '</span></span>' +
                '</div>' : '') +
                
                '<div class="tool-stats-row">' +
                    '<div class="tool-stat">' +
                        '<span class="tool-stat-label">Upvotes</span>' +
                        '<button type="button" class="tc-upvote-btn" data-tool-id="' + data.toolId + '" data-tool-name="' + data.originalName + '" data-static-count="' + data.likes + '">' +
                            '<i class="fas fa-arrow-up"></i>' +
                            '<span class="tc-upvote-count">' + data.likes + '</span>' +
                        '</button>' +
                    '</div>' +
                    '<div class="tool-stat" style="align-items:flex-end;">' +
                        '<span class="tool-stat-label">Pricing</span>' +
                        '<span class="tool-stat-val" style="display:flex; gap:6px; flex-wrap:wrap; align-items:center; justify-content:flex-end;">' + priceHtml + '</span>' +
                    '</div>' +
                '</div>' +
                
                '<div class="tool-footer">' +
                    '<div class="tool-actions">' +
                        '<a class="btn-small btn-review" href="/latest-reviews/' + data.slug + '-review/" aria-label="View ' + data.originalName + ' details">' +
                            'Review' +
                        '</a>' +
                        '<a class="btn-small btn-visit" href="https://' + data.slug + '.com" target="_blank" rel="noopener nofollow" aria-label="Visit ' + data.originalName + '">' +
                            'Visit Site <i class="fas fa-external-link-alt" style="margin-left:4px; font-size:0.7rem;"></i>' +
                        '</a>' +
                    '</div>' +
                '</div>' +
            '</div>' +
        '</article>';
    }

    function getFilteredCards() {
        var q = state.searchQuery.toLowerCase().trim();

        var filtered = cardDataCache.filter(function (data) {
            var freeMatch = !state.isFreeOnly || data.status === 'free' || data.free_plan !== '';
            var categoryMatch = !state.category || data.category === state.category.toLowerCase();
            var searchMatch =
                !q ||
                data.name.includes(q) ||
                data.description.includes(q) ||
                data.category.includes(q);

            return freeMatch && categoryMatch && searchMatch;
        });

        // Default sorting: popularity (likes) descending.
        filtered.sort(function (a, b) {
            return b.likes - a.likes;
        });

        return filtered;
    }

    function render() {
        var filtered = getFilteredCards();
        var totalPages = Math.ceil(filtered.length / PAGE_SIZE);
        
        // Clamp current page
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        var startIdx = (currentPage - 1) * PAGE_SIZE;
        var endIdx = Math.min(startIdx + PAGE_SIZE, filtered.length);
        
        var visibleSet = new Set();
        var newNodesAdded = false;
        var fragment = document.createDocumentFragment();
        var i, data;

        // 1. Handle Empty State
        if (emptyState) {
            emptyState.classList.toggle('hidden', filtered.length > 0);
        }

        // 2. Process visible tools for this page
        for (i = startIdx; i < endIdx; i++) {
            data = filtered[i];
            visibleSet.add(data.name);
            
            if (!data.isRendered) {
                var el = document.createElement('div');
                el.innerHTML = createCardHTML(data);
                var cardEl = el.firstElementChild;
                fragment.appendChild(cardEl);
                data.el = cardEl;
                data.isRendered = true;
                newNodesAdded = true;
            }
            
            if (data.el.style.order != (i - startIdx)) {
                data.el.style.order = (i - startIdx);
            }
            if (data.el.classList.contains('hidden')) {
                data.el.classList.remove('hidden');
            }
        }

        // Append all new cards at once
        if (newNodesAdded) {
            grid.appendChild(fragment);
        }

        // 3. Hide non-visible cards
        for (i = 0; i < cardDataCache.length; i++) {
            data = cardDataCache[i];
            if (data.isRendered && !visibleSet.has(data.name)) {
                if (!data.el.classList.contains('hidden')) {
                    data.el.classList.add('hidden');
                }
            }
        }

        // 4. Re-sync auth for new nodes
        if (newNodesAdded && window.tcFirebase && window.tcFirebase.user) {
            document.dispatchEvent(new CustomEvent('tc:auth-changed', {
                detail: { user: window.tcFirebase.user, isLoggedIn: true }
            }));
        }

        // 5. Render pagination
        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        if (!paginationNav) return;
        
        // Hide if only 1 page
        if (totalPages <= 1) {
            paginationNav.innerHTML = '';
            return;
        }

        var html = '';

        // Prev button
        if (currentPage > 1) {
            html += '<button class="tc-home-page-btn" data-page="' + (currentPage - 1) + '" aria-label="Previous page"><i class="fas fa-chevron-left"></i></button>';
        }

        // Page numbers with ellipsis
        var pages = buildPageNumbers(currentPage, totalPages);
        for (var i = 0; i < pages.length; i++) {
            if (pages[i] === '...') {
                html += '<span class="tc-home-page-ellipsis">&hellip;</span>';
            } else {
                var isCurrent = pages[i] === currentPage;
                html += '<button class="tc-home-page-btn' + (isCurrent ? ' is-active' : '') + '" data-page="' + pages[i] + '"' + (isCurrent ? ' aria-current="page"' : '') + '>' + pages[i] + '</button>';
            }
        }

        // Next button
        if (currentPage < totalPages) {
            html += '<button class="tc-home-page-btn" data-page="' + (currentPage + 1) + '" aria-label="Next page"><i class="fas fa-chevron-right"></i></button>';
        }

        paginationNav.innerHTML = html;

        // Attach click listeners
        paginationNav.querySelectorAll('[data-page]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var page = parseInt(this.getAttribute('data-page'), 10);
                if (page !== currentPage) {
                    currentPage = page;
                    render();
                    // Smooth scroll to tools section
                    var toolsSection = document.getElementById('tools');
                    if (toolsSection) {
                        toolsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            });
        });
    }

    function buildPageNumbers(current, total) {
        var pages = [];
        if (total <= 7) {
            for (var i = 1; i <= total; i++) pages.push(i);
            return pages;
        }

        pages.push(1);

        if (current > 3) pages.push('...');

        var start = Math.max(2, current - 1);
        var end = Math.min(total - 1, current + 1);

        for (var j = start; j <= end; j++) pages.push(j);

        if (current < total - 2) pages.push('...');

        pages.push(total);
        return pages;
    }

    function toggleFreeOnly(element) {
        state.isFreeOnly = !state.isFreeOnly;
        if (element) {
            if (state.isFreeOnly) {
                element.classList.add('active');
                element.setAttribute('aria-pressed', 'true');
            } else {
                element.classList.remove('active');
                element.setAttribute('aria-pressed', 'false');
            }
        }
        currentPage = 1;
        render();
    }

    function applyFilters() {
        if (categoryFilter) {
            state.category = categoryFilter.value || '';
        }
        currentPage = 1;
        render();
    }

    function resetFilters() {
        state.isFreeOnly = false;
        state.category = '';
        state.searchQuery = '';

        if (categoryFilter) categoryFilter.value = '';
        if (mainSearch) mainSearch.value = '';

        var freeBtn = document.getElementById('frontFreeOnly');
        if (freeBtn) {
            freeBtn.classList.remove('active');
            freeBtn.setAttribute('aria-pressed', 'false');
        }

        currentPage = 1;
        render();
    }

    function performSearch() {
        if (!mainSearch) return;
        state.searchQuery = mainSearch.value || '';
        currentPage = 1;
        render();
    }

    function debounce(fn, delay) {
        var t;
        return function () {
            var args = arguments;
            var ctx = this;
            clearTimeout(t);
            t = setTimeout(function () { fn.apply(ctx, args); }, delay);
        };
    }

    // Wire events to globally defined handlers used in markup.
    window.toolscodexToggleFreeOnly = function (el) {
        toggleFreeOnly(el);
    };

    window.toolscodexApplyFilters = applyFilters;
    window.toolscodexResetFilters = resetFilters;
    window.toolscodexPerformSearch = performSearch;
    window.toolscodexHandleSearchKey = function (e) {
        if (e.key === 'Enter') {
            performSearch();
        }
    };

    if (mainSearch) {
        mainSearch.addEventListener('input', debounce(performSearch, 250));
    }

    // Initialize ARIA states
    var freeBtn = document.getElementById('frontFreeOnly');
    if (freeBtn) {
        freeBtn.setAttribute('aria-pressed', freeBtn.classList.contains('active') ? 'true' : 'false');
    }

    // Initial render
    render();
})();
