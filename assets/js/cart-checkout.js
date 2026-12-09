(function ($) {
    'use strict';

    var updateTimer = null;

    function getNumber(value, fallback) {
        var number = parseFloat(value);
        return Number.isFinite(number) ? number : fallback;
    }

    function updateCartSoon($input) {
        window.clearTimeout(updateTimer);

        updateTimer = window.setTimeout(function () {
            var $form = $input.closest('form.woocommerce-cart-form');
            var $updateButton = $form.find('button[name="update_cart"], input[name="update_cart"]');

            if ($updateButton.length) {
                $updateButton.prop('disabled', false).trigger('click');
            }
        }, 500);
    }

    $(document).on('click', '.tasnafi-qty-button', function (event) {
        event.preventDefault();

        var $button = $(this);
        var $quantity = $button.closest('.quantity');
        var $input = $quantity.find('input.qty').first();

        if (!$input.length || $input.prop('disabled')) {
            return;
        }

        var current = getNumber($input.val(), 1);
        var min = getNumber($input.attr('min'), 1);
        var max = getNumber($input.attr('max'), Infinity);
        var step = getNumber($input.attr('step'), 1);
        var next = $button.hasClass('tasnafi-qty-plus') ? current + step : current - step;

        next = Math.max(min, Math.min(max, next));
        next = Math.round(next * 100000) / 100000;

        if (next !== current) {
            $input.val(next).trigger('change');
            updateCartSoon($input);
        }
    });
})(jQuery);
