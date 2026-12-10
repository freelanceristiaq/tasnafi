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



jQuery(function ($) {
    'use strict';

    const colorMap = {
        'black': '#222222',
        'white': '#ffffff',
        'red': '#e85b55',
        'blue': '#4778ad',
        'navy': '#26374d',
        'pink': '#e9b6c2',
        'sage': '#a8b59a',
        'sage-green': '#a8b59a',
        'green': '#718b68',
        'olive': '#85865b',
        'beige': '#e7d7bd',
        'cream': '#f5eddf',
        'brown': '#8b6549',
        'grey': '#999999',
        'gray': '#999999'
    };

    function getColor(label, value) {
        const key = (value || label)
            .toLowerCase()
            .trim()
            .replace(/_/g, '-')
            .replace(/\s+/g, '-');

        return colorMap[key] || '#dedede';
    }

    function getType(select) {
        const name = select.attr('name') || '';

        if (/attribute_(pa_)?color/i.test(name)) return 'color';
        if (/attribute_(pa_)?size/i.test(name)) return 'size';

        return null;
    }

    function updateButtons(select, wrapper) {
        const selectedValue = select.val();

        wrapper.find('.tasnafi-option-button').each(function () {
            const button = $(this);
            const value = button.attr('data-value');
            const option = select.find('option').filter(function () {
                return this.value === value;
            });

            const disabled = !option.length ||
                option.prop('disabled') ||
                !value;

            button.prop('disabled', disabled);
            button.attr('aria-pressed', value === selectedValue ? 'true' : 'false');
            button.toggleClass('is-selected', value === selectedValue);
        });
    }

    function buildSwatches(form) {
        form.find('select').each(function () {
            const select = $(this);
            const type = getType(select);

            if (!type || select.data('tasnafi-ready')) return;

            select.data('tasnafi-ready', true);

            const wrapper = $('<div>', {
                class: 'tasnafi-variation-options tasnafi-' + type + '-options',
                role: 'group',
                'aria-label': type === 'color' ? 'Choose a color' : 'Choose a size'
            });

            select.find('option').each(function () {
                const option = $(this);
                const value = option.val();
                const label = option.text().trim();

                if (!value) return;

                const button = $('<button>', {
                    type: 'button',
                    class: 'tasnafi-option-button',
                    'data-value': value,
                    'aria-pressed': 'false',
                    title: label
                });

                if (type === 'color') {
                    button.addClass('tasnafi-color-button tasnafi-color-image-button');

                    const attributeName = select.attr('name');
                    const variations = form.data('product_variations') || [];
                    const matchingVariation = variations.find(function (variation) {
                        return variation.attributes && variation.attributes[attributeName] === value;
                    });
                    const variationImage = matchingVariation && matchingVariation.image
                        ? (matchingVariation.image.thumb_src || matchingVariation.image.src)
                        : '';

                    if (variationImage) {
                        button.append($('<img>', {
                            class: 'tasnafi-color-variation-image',
                            src: variationImage,
                            alt: label,
                            loading: 'lazy'
                        }));
                    } else {
                        const dot = $('<span>', {
                            class: 'tasnafi-color-dot',
                            'aria-hidden': 'true'
                        }).css('--tasnafi-swatch-color', getColor(label, value));
                        button.append(dot);
                    }
                    button.append($('<span>', { class: 'tasnafi-option-label', text: label }));
                } else {
                    button.addClass('tasnafi-size-button').text(label);
                }

                button.on('click', function () {
                    if (button.prop('disabled')) return;

                    select.val(value).trigger('change');
                    updateButtons(select, wrapper);
                });

                wrapper.append(button);
            });

            if (!wrapper.children().length) return;

            select.after(wrapper);
            select.addClass('tasnafi-native-variation-select');

            updateButtons(select, wrapper);

            select.on('change', function () {
                updateButtons(select, wrapper);
            });
        });
    }

    $('.variations_form').each(function () {
        const form = $(this);

        buildSwatches(form);

        form.on(
            'woocommerce_update_variation_values reset_data found_variation hide_variation',
            function () {
                form.find('select').each(function () {
                    const select = $(this);
                    const wrapper = select.next('.tasnafi-variation-options');

                    if (wrapper.length) {
                        updateButtons(select, wrapper);
                    }
                });
            }
        );
    });
});




/* =========================================================
   TASNAFI — Local wishlist toggle
   Stored in this browser only; no account sync is implied.
========================================================= */
(function () {
    'use strict';

    var storageKey = 'tasnafi_wishlist_v1';

    function readWishlist() {
        try {
            var value = window.localStorage.getItem(storageKey);
            var parsed = value ? JSON.parse(value) : [];
            return Array.isArray(parsed) ? parsed.map(String) : [];
        } catch (error) {
            return [];
        }
    }

    function writeWishlist(items) {
        try {
            window.localStorage.setItem(storageKey, JSON.stringify(items));
        } catch (error) {
            /* Storage may be unavailable in private browsing. */
        }
    }

    function updateButton(button, selected) {
        button.classList.toggle('is-saved', selected);
        button.setAttribute('aria-pressed', selected ? 'true' : 'false');
        button.setAttribute('aria-label', selected ? 'Remove from wishlist' : 'Add to wishlist');

        var icon = button.querySelector('[aria-hidden="true"]');
        var label = button.querySelector('.tasnafi-wishlist-label');

        if (icon) icon.textContent = selected ? '♥' : '♡';
        if (label) label.textContent = selected ? 'Saved' : 'Save';
    }

    document.addEventListener('click', function (event) {
        var button = event.target.closest('.tasnafi-wishlist-button');
        if (!button) return;

        var productId = String(button.getAttribute('data-product-id') || '');
        if (!productId) return;

        var items = readWishlist();
        var index = items.indexOf(productId);

        if (index === -1) {
            items.push(productId);
        } else {
            items.splice(index, 1);
        }

        writeWishlist(items);
        updateButton(button, items.indexOf(productId) !== -1);
    });

    function initWishlist() {
        var items = readWishlist();
        document.querySelectorAll('.tasnafi-wishlist-button').forEach(function (button) {
            var productId = String(button.getAttribute('data-product-id') || '');
            updateButton(button, items.indexOf(productId) !== -1);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initWishlist);
    } else {
        initWishlist();
    }
})();


/* ==========================================
   TASNAFI — AJAX MINI CART DRAWER
========================================== */

jQuery(function ($) {
    'use strict';

    const drawer = $('.tasnafi-mini-cart-drawer');
    const overlay = $('.tasnafi-mini-cart-overlay');
    const content = $('.tasnafi-mini-cart-content');

    if (!drawer.length || !window.tasnafiData) {
        return;
    }

    let previousFocus = null;
    let request = null;

    function openDrawer() {
        previousFocus = document.activeElement;

        drawer.attr('aria-hidden', 'false').addClass('is-open');
        overlay.attr('aria-hidden', 'false').addClass('is-visible');
        $('body').addClass('tasnafi-cart-drawer-open');

        refreshMiniCart();

        drawer.find('.tasnafi-mini-cart-close').trigger('focus');
    }

    function closeDrawer() {
        drawer.attr('aria-hidden', 'true').removeClass('is-open');
        overlay.attr('aria-hidden', 'true').removeClass('is-visible');
        $('body').removeClass('tasnafi-cart-drawer-open');

        if (previousFocus) {
            $(previousFocus).trigger('focus');
        }
    }

    function refreshMiniCart() {
        if (request) {
            request.abort();
        }

        content.html('<div class="tasnafi-mini-cart-loading">Updating your cart...</div>');

        request = $.ajax({
            url: tasnafiData.ajaxUrl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'tasnafi_get_mini_cart',
                nonce: tasnafiData.miniCartNonce
            }
        });

        request.done(function (response) {
            if (!response || !response.success || !response.data) {
                content.html('<p class="tasnafi-mini-cart-error">Unable to load your cart. Please try again.</p>');
                return;
            }

            content.html(response.data.html);
            $('.tasnafi-mini-cart-subtotal-value').html(response.data.subtotal);
            $('.cart-count').text(response.data.count);
        });

        request.fail(function (xhr, status) {
            if (status !== 'abort') {
                content.html('<p class="tasnafi-mini-cart-error">Something went wrong. Please refresh and try again.</p>');
            }
        });
    }

    // Open from header cart icon.
    $(document).on('click', '.header-cart-link', function (event) {
        event.preventDefault();
        openDrawer();
    });

    $(document).on('click', '.tasnafi-mini-cart-close, .tasnafi-mini-cart-overlay', function () {
        closeDrawer();
    });

    $(document).on('keydown', function (event) {
        if (event.key === 'Escape' && drawer.hasClass('is-open')) {
            closeDrawer();
        }
    });

    // Refresh after WooCommerce AJAX cart events.
    $(document.body).on(
        'added_to_cart removed_from_cart wc_fragments_refreshed updated_cart_totals',
        function () {
            if (drawer.hasClass('is-open')) {
                refreshMiniCart();
            }
        }
    );

    // Refresh when the mini-cart remove link is used.
    $(document).on('click', '.tasnafi-mini-cart-drawer .remove_from_cart_button', function () {
        window.setTimeout(refreshMiniCart, 700);
    });

    // Keep focus inside the drawer while it is open.
    drawer.on('keydown', function (event) {
        if (event.key !== 'Tab') return;

        const focusable = drawer.find(
            'a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])'
        ).filter(':visible');

        if (!focusable.length) return;

        const first = focusable.first()[0];
        const last = focusable.last()[0];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });
});
