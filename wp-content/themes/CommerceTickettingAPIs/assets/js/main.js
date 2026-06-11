(function () {
    'use strict';

    /* ===== SCROLL REVEAL ANIMATIONS ===== */
    function initReveal() {
        var els = document.querySelectorAll('.reveal');
        if (!els.length) return;
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
        els.forEach(function (el) { observer.observe(el); });
    }
    initReveal();

    /* ===== HEADER SCROLL ===== */
    function initHeaderScroll() {
        var header = document.querySelector('.site-header');
        if (!header) return;
        var ticking = false;
        window.addEventListener('scroll', function () {
            if (!ticking) {
                requestAnimationFrame(function () {
                    header.classList.toggle('scrolled', window.scrollY > 50);
                    ticking = false;
                });
                ticking = true;
            }
        });
    }
    initHeaderScroll();

    /* ===== MOBILE MENU ===== */
    function initMobileMenu() {
        var toggle = document.getElementById('menu-toggle');
        var menu = document.getElementById('primary-menu');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', function () {
            var expanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !expanded);
            menu.classList.toggle('hidden');
        });

        document.addEventListener('click', function (e) {
            if (!toggle.contains(e.target) && !menu.contains(e.target) && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }
    initMobileMenu();

    /* ===== SMOOTH ANCHOR SCROLL ===== */
    function initSmoothScroll() {
        document.addEventListener('click', function (e) {
            var a = e.target.closest('a[href^="#"]');
            if (!a || a.getAttribute('href') === '#') return;
            var el = document.querySelector(a.getAttribute('href'));
            if (!el) return;
            e.preventDefault();
            var top = el.getBoundingClientRect().top + window.scrollY - 80;
            window.scrollTo({ top: top, behavior: 'smooth' });
        });
    }
    initSmoothScroll();

    /* ===== LAZY LOAD IMAGES ===== */
    function initLazyImages() {
        document.querySelectorAll('.entry-content img, .post-card img').forEach(function (img) {
            img.setAttribute('loading', 'lazy');
        });
    }
    initLazyImages();

    /* ===== DYNAMIC CONTENT OBSERVER ===== */
    function initDynamicContent() {
        var observer = new MutationObserver(function () { initReveal(); });
        var content = document.getElementById('primary');
        if (content) observer.observe(content, { childList: true, subtree: true });
    }
    initDynamicContent();

})();
