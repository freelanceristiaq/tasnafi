/**
 * TASNAFI Product Experience — Phase 6
 * Preserves the existing gallery, Color/Size swatch markup and product layout.
 * Adds validated AJAX add-to-cart for simple and variable products.
 */
(function ($) {
    'use strict';

    if (!$ || !$.ajax) return;

    function getAjaxUrl() {
        if (window.wc_add_to_cart_params && window.wc_add_to_cart_params.wc_ajax_url) {
            return window.wc_add_to_cart_params.wc_ajax_url.replace('%%endpoint%%', 'add_to_cart');
        }
        return '';
    }

    function setButtonState($button, loading) {
        if (loading) {
            if (!$button.data('tasnafi-original-text')) {
                $button.data('tasnafi-original-text', $button.text());
            }
            $button.addClass('tasnafi-is-adding').prop('disabled', true).attr('aria-busy', 'true');
            $button.text('Adding…');
        } else {
            var original = $button.data('tasnafi-original-text');
            if (original) $button.text(original);
            $button.removeClass('tasnafi-is-adding').prop('disabled', false).removeAttr('aria-busy');
        }
    }

    function getLiveRegion($form) {
        var $region = $form.find('.tasnafi-product-cart-status');
        if (!$region.length) {
            $region = $('<div class="tasnafi-product-cart-status" role="status" aria-live="polite" aria-atomic="true"></div>');
            var $button = $form.find('.single_add_to_cart_button').last();
            if ($button.length) $button.after($region);
            else $form.append($region);
        }
        return $region;
    }

    function applyFragments(fragments) {
        if (!fragments || typeof fragments !== 'object') return;
        $.each(fragments, function (selector, html) {
            var $target = $(selector);
            if ($target.length) $target.replaceWith(html);
        });
    }

    $(document).on('submit.tasnafiProductExperience', 'body.single-product form.cart', function (event) {
        var $form = $(this);
        var $button = $form.find('.single_add_to_cart_button').last();
        var ajaxUrl = getAjaxUrl();

        // Let WooCommerce handle the normal submission if its AJAX endpoint is unavailable.
        if (!ajaxUrl || !$button.length || $button.is(':disabled')) return;

        // Do not intercept a variable product until WooCommerce has resolved a valid variation.
        var $variationId = $form.find('input[name="variation_id"]');
        if ($variationId.length && parseInt($variationId.val(), 10) < 1) return;

        // Native browser validation and WooCommerce variation validation remain authoritative.
        if (this.checkValidity && !this.checkValidity()) return;

        event.preventDefault();
        if ($form.data('tasnafi-ajax-submitting')) return;

        var $status = getLiveRegion($form);
        $form.data('tasnafi-ajax-submitting', true);
        $status.removeClass('is-error is-success').text('Adding this item to your bag…');
        setButtonState($button, true);

        $.ajax({
            type: 'POST',
            url: ajaxUrl,
            data: $form.serialize(),
            dataType: 'json'
        }).done(function (response) {
            if (response && response.error && response.product_url) {
                window.location.href = response.product_url;
                return;
            }

            if (!response || response.error || !response.fragments) {
                var message = response && response.error
                    ? 'This option could not be added. Please check your selection and try again.'
                    : 'We could not confirm the cart update. Please try again.';
                $status.addClass('is-error').text(message);
                return;
            }

            applyFragments(response.fragments);
            $(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $button]);
            $status.addClass('is-success').text('Added to your bag.');
        }).fail(function () {
            $status.addClass('is-error').text('Something went wrong. Please try again.');
        }).always(function () {
            $form.data('tasnafi-ajax-submitting', false);
            setButtonState($button, false);
        });
    });

    // Keep the existing Color and Size selectors intact; only clear stale cart feedback on a new choice.
    $(document).on('change.tasnafiProductExperience', 'body.single-product form.variations_form select', function () {
        var $status = $(this).closest('form').find('.tasnafi-product-cart-status');
        if ($status.length) $status.removeClass('is-error is-success').empty();
    });

})(jQuery);
