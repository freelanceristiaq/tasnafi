(function () {
  'use strict';
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.primary-navigation');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!open));
      nav.classList.toggle('is-open', !open);
      document.body.classList.toggle('menu-open', !open);
    });
  }
  document.querySelectorAll('.primary-navigation a').forEach(function (link) {
    link.addEventListener('click', function () {
      if (toggle && nav) {
        toggle.setAttribute('aria-expanded', 'false');
        nav.classList.remove('is-open');
        document.body.classList.remove('menu-open');
      }
    });
  });
})();



/* ==========================================
   TASNAFI — Related Products Carousel
========================================== */

(function () {
    'use strict';

    function initTasnafiCarousel() {
        var sections = document.querySelectorAll(
            'body.single-product .related.products'
        );

        sections.forEach(function (section) {
            if (section.dataset.tasnafiCarousel === 'ready') return;

            var track = section.querySelector(':scope > ul.products');
            var heading = section.querySelector(':scope > h2');

            if (!track || !heading || track.children.length < 2) return;

            section.dataset.tasnafiCarousel = 'ready';

            var controls = document.createElement('div');
            controls.className = 'tasnafi-carousel-controls';

            var previous = document.createElement('button');
            previous.type = 'button';
            previous.className = 'tasnafi-carousel-btn';
            previous.setAttribute('aria-label', 'Previous products');
            previous.innerHTML = '&#8592;';

            var next = document.createElement('button');
            next.type = 'button';
            next.className = 'tasnafi-carousel-btn';
            next.setAttribute('aria-label', 'Next products');
            next.innerHTML = '&#8594;';

            controls.appendChild(previous);
            controls.appendChild(next);

            heading.insertAdjacentElement('afterend', controls);

            function getScrollAmount() {
                var card = track.querySelector('li.product');
                if (!card) return track.clientWidth;

                var styles = window.getComputedStyle(track);
                var gap = parseFloat(styles.columnGap) || 0;

                return card.getBoundingClientRect().width + gap;
            }

            function updateButtons() {
                var maxScroll = track.scrollWidth - track.clientWidth;

                previous.disabled = track.scrollLeft <= 2;
                next.disabled = track.scrollLeft >= maxScroll - 2;
            }

            previous.addEventListener('click', function () {
                track.scrollBy({
                    left: -getScrollAmount(),
                    behavior: 'smooth'
                });
            });

            next.addEventListener('click', function () {
                track.scrollBy({
                    left: getScrollAmount(),
                    behavior: 'smooth'
                });
            });

            track.addEventListener('scroll', updateButtons, {
                passive: true
            });

            window.addEventListener('resize', updateButtons);

            /* Mouse drag support for desktop */
            var isDragging = false;
            var startX = 0;
            var startScroll = 0;

            track.addEventListener('pointerdown', function (event) {
                if (event.pointerType !== 'mouse' || event.button !== 0) return;
                if (event.target.closest('a, button')) return;

                isDragging = true;
                startX = event.clientX;
                startScroll = track.scrollLeft;
                track.classList.add('tasnafi-carousel-dragging');
            });

            window.addEventListener('pointermove', function (event) {
                if (!isDragging) return;

                track.scrollLeft = startScroll - (event.clientX - startX);
            });

            window.addEventListener('pointerup', function () {
                isDragging = false;
                track.classList.remove('tasnafi-carousel-dragging');
            });

            window.addEventListener('pointercancel', function () {
                isDragging = false;
                track.classList.remove('tasnafi-carousel-dragging');
            });

            updateButtons();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTasnafiCarousel);
    } else {
        initTasnafiCarousel();
    }
})();
