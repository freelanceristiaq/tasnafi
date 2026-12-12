(function () {
  'use strict';

  var root = document.documentElement;
  var reduceMotion = window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (reduceMotion) return;
  root.classList.add('trh-motion-ready');

  function init() {
    var home = document.querySelector('.tasnafi-reference-home');
    if (!home) {
      root.classList.remove('trh-motion-ready');
      return;
    }

    var selectors = [
      '.trh-hero-copy > *',
      '.trh-hero-visual',
      '.trh-category-section .trh-section-heading',
      '.trh-category-card',
      '.trh-story-inner > *',
      '.trh-favorites-section .trh-section-heading',
      '.trh-products ul.products li.product',
      '.trh-centered-heading',
      '.trh-steps article',
      '.trh-review-card',
      '.trh-follow-heading',
      '.trh-follow-tiles > div',
      '.trh-newsletter > *'
    ];

    var items = [];
    selectors.forEach(function (selector) {
      home.querySelectorAll(selector).forEach(function (element) {
        if (items.indexOf(element) === -1) {
          element.classList.add('trh-motion-item');
          items.push(element);
        }
      });
    });

    if (!('IntersectionObserver' in window)) {
      items.forEach(function (element) {
        element.classList.add('trh-is-visible');
      });
      return;
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('trh-is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.12,
      rootMargin: '0px 0px -7% 0px'
    });

    items.forEach(function (element) {
      observer.observe(element);
    });

    var heroVisual = home.querySelector('.trh-hero-visual');
    var ticking = false;
    function updateParallax() {
      if (!heroVisual) return;
      var rect = heroVisual.getBoundingClientRect();
      var viewport = window.innerHeight || document.documentElement.clientHeight;
      if (rect.bottom > 0 && rect.top < viewport) {
        var offset = Math.max(-22, Math.min(22, (rect.top - viewport * 0.18) * -0.035));
        heroVisual.style.setProperty('--trh-parallax', offset.toFixed(1) + 'px');
      }
      ticking = false;
    }
    function onScroll() {
      if (!ticking) {
        window.requestAnimationFrame(updateParallax);
        ticking = true;
      }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    updateParallax();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();