/**
 * Filter Bar Interactions — Dropdown toggles, search, pricing, trending
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    /* ── Dropdown toggle helper (for pricing only) ── */
    function setupDropdown(toggleId, menuId) {
      var toggle = document.getElementById(toggleId);
      var menu = document.getElementById(menuId);
      if (!toggle || !menu) return;

      toggle.addEventListener('click', function (e) {
        e.stopPropagation();
        var isOpen = menu.classList.contains('is-open');
        closeAllDropdowns();
        if (!isOpen) {
          menu.classList.add('is-open');
          toggle.setAttribute('aria-expanded', 'true');
        }
      });
    }

    function closeAllDropdowns() {
      document.querySelectorAll('.tc-filterbar__menu').forEach(function (el) {
        el.classList.remove('is-open');
      });
      document.querySelectorAll('.tc-filterbar__btn[aria-expanded]').forEach(function (btn) {
        btn.setAttribute('aria-expanded', 'false');
      });
    }

    /* Close on outside click */
    document.addEventListener('click', function (e) {
      if (!e.target.closest('.tc-filterbar__dropdown')) {
        closeAllDropdowns();
      }
    });

    /* Close on Escape */
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        closeAllDropdowns();
        closeCatModal();
      }
    });

    /* Setup pricing dropdown */
    setupDropdown('tcPriceToggle', 'tcPriceMenu');

    /* ── Categories Modal ── */
    var catToggle = document.getElementById('tcCatToggle');
    var catOverlay = document.getElementById('tcCatModalOverlay');
    var catClose = document.getElementById('tcCatModalClose');

    function openCatModal() {
      if (catOverlay) {
        catOverlay.classList.add('is-open');
        document.body.style.overflow = 'hidden';
      }
    }
    function closeCatModal() {
      if (catOverlay) {
        catOverlay.classList.remove('is-open');
        document.body.style.overflow = '';
      }
    }

    if (catToggle) catToggle.addEventListener('click', openCatModal);
    if (catClose) catClose.addEventListener('click', closeCatModal);
    if (catOverlay) {
      catOverlay.addEventListener('click', function (e) {
        if (e.target === catOverlay) closeCatModal();
      });
    }

    /* ── Grid Search ── */
    var gridSearch = document.getElementById('tcGridSearch');
    if (gridSearch) {
      var debounce;
      gridSearch.addEventListener('input', function () {
        clearTimeout(debounce);
        debounce = setTimeout(function () {
          var query = gridSearch.value.toLowerCase().trim();
          var cards = document.querySelectorAll('#toolsGrid .tool-card');
          cards.forEach(function (card) {
            var text = card.textContent.toLowerCase();
            card.style.display = text.indexOf(query) !== -1 ? '' : 'none';
          });
          var emptyState = document.getElementById('emptyState');
          var visible = document.querySelectorAll('#toolsGrid .tool-card[style=""], #toolsGrid .tool-card:not([style])');
          if (emptyState) {
            emptyState.classList.toggle('hidden', visible.length > 0);
          }
        }, 250);
      });
    }

    /* ── Pricing filter ── */
    var priceItems = document.querySelectorAll('.tc-filterbar__menu-item[data-price]');
    priceItems.forEach(function (item) {
      item.addEventListener('click', function () {
        var price = this.getAttribute('data-price');
        priceItems.forEach(function (i) { i.classList.remove('active'); });
        this.classList.add('active');
        closeAllDropdowns();

        /* Filter visible cards */
        var cards = document.querySelectorAll('#toolsGrid .tool-card');
        cards.forEach(function (card) {
          if (!price) { card.style.display = ''; return; }
          var badge = card.querySelector('.price-tag');
          if (badge) {
            var match = badge.classList.contains(price);
            card.style.display = match ? '' : 'none';
          }
        });
      });
    });

    /* ── Category select (keeps existing logic compatible) ── */
    var catSelect = document.getElementById('categoryFilter');
    if (catSelect) {
      catSelect.addEventListener('change', function () {
        if (typeof toolscodexApplyFilters === 'function') {
          toolscodexApplyFilters();
        }
      });
    }

    /* ── Trending button ── */
    var trendBtn = document.getElementById('tcTrendingBtn');
    if (trendBtn) {
      trendBtn.addEventListener('click', function () {
        this.classList.toggle('active');
        var cards = Array.from(document.querySelectorAll('#toolsGrid .tool-card'));
        if (this.classList.contains('active')) {
          /* Sort by likes (highest first) */
          cards.sort(function (a, b) {
            var aLikes = parseInt(a.querySelector('.tc-upvote-btn') ? a.querySelector('.tc-upvote-btn').textContent : '0', 10) || 0;
            var bLikes = parseInt(b.querySelector('.tc-upvote-btn') ? b.querySelector('.tc-upvote-btn').textContent : '0', 10) || 0;
            return bLikes - aLikes;
          });
          var grid = document.getElementById('toolsGrid');
          cards.forEach(function (card) { grid.appendChild(card); });
        }
      });
    }

  });
})();
