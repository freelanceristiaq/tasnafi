(function () {
    'use strict';

    var header = document.querySelector('.tasnafi-premium-header');
    var toggle = document.querySelector('.menu-toggle');
    var nav = document.querySelector('.primary-navigation');
    var moreButton = document.querySelector('.tasnafi-dock-more');
    var topButton = document.querySelector('.tasnafi-back-to-top');
    var mobileQuery = window.matchMedia('(max-width: 650px)');

    function setMenu(open) {
        if (!toggle || !nav) return;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
        nav.classList.toggle('is-open', open);
        document.body.classList.toggle('menu-open', open);
        if (moreButton) moreButton.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            setMenu(toggle.getAttribute('aria-expanded') !== 'true');
        });
    }

    if (moreButton) {
        moreButton.addEventListener('click', function () {
            var open = moreButton.getAttribute('aria-expanded') !== 'true';
            setMenu(open);
            if (open && toggle) toggle.focus();
        });
    }

    if (nav) {
        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                setMenu(false);
            });
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') setMenu(false);
    });

    document.addEventListener('click', function (event) {
        if (!nav || !nav.classList.contains('is-open')) return;
        if (nav.contains(event.target) || (toggle && toggle.contains(event.target)) || (moreButton && moreButton.contains(event.target))) return;
        setMenu(false);
    });

    function updateScrollUI() {
        var y = window.scrollY || document.documentElement.scrollTop || 0;
        if (header) header.classList.toggle('is-scrolled', y > 12);
        if (topButton) topButton.classList.toggle('is-visible', y > 420);
    }

    window.addEventListener('scroll', updateScrollUI, { passive: true });
    updateScrollUI();

    if (topButton) {
        topButton.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        });
    }

    function handleBreakpointChange() {
        setMenu(false);
    }
    if (mobileQuery.addEventListener) mobileQuery.addEventListener('change', handleBreakpointChange);
    else if (mobileQuery.addListener) mobileQuery.addListener(handleBreakpointChange);
})();
