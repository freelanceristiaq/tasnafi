
(function ($) {
    'use strict';

    function updateWishlistUI(data) {
        if (!data) return;

        $('.tasnafi-wishlist-count').text(data.count);
        $('.header-wishlist-link .header-count').text(data.count);

        if (Array.isArray(data.ids)) {
            $('.tasnafi-wishlist-button').each(function () {
                var $button = $(this);
                var id = parseInt($button.attr('data-product-id'), 10);
                var saved = data.ids.indexOf(id) !== -1;

                $button.toggleClass('is-active', saved)
                    .attr('aria-pressed', saved ? 'true' : 'false')
                    .attr('data-wishlist-state', saved ? 'saved' : 'unsaved')
                    .attr('aria-label', saved ? 'Remove from wishlist' : 'Add to wishlist');

                $button.find('.tasnafi-wishlist-heart').text(saved ? '♥' : '♡');
                $button.find('.tasnafi-wishlist-label').text(saved ? 'Saved' : 'Save');
            });
        }

        $('.tasnafi-wishlist-page-count').text(data.count + (data.count === 1 ? ' item' : ' items'));
    }

    $(document).on('click', '.tasnafi-wishlist-button', function (event) {
        event.preventDefault();

        var $button = $(this);
        if ($button.hasClass('is-loading')) return;

        var productId = parseInt($button.attr('data-product-id'), 10);
        var action = $button.attr('data-wishlist-state') === 'saved' ? 'remove' : 'add';

        $button.addClass('is-loading').prop('disabled', true);

        $.post(tasnafiWishlist.ajaxUrl, {
            action: 'tasnafi_wishlist_toggle',
            nonce: tasnafiWishlist.nonce,
            product_id: productId,
            wishlist_action: action
        })
        .done(function (response) {
            if (response && response.success && response.data) {
                updateWishlistUI(response.data);
                if ($('.tasnafi-wishlist-page').length && action === 'remove') {
                    window.location.reload();
                }
            } else {
                window.alert((response && response.data && response.data.message) || tasnafiWishlist.messages.error);
            }
        })
        .fail(function (xhr) {
            var message = tasnafiWishlist.messages.error;
            if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
                message = xhr.responseJSON.data.message;
            }
            window.alert(message);
        })
        .always(function () {
            $button.removeClass('is-loading').prop('disabled', false);
        });
    });
})(jQuery);
