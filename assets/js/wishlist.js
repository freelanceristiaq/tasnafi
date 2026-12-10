(function ($) {
    'use strict';

    function updateWishlistUI(data) {
        if (!data) return;

        var count = parseInt(data.count, 10);
        if (!Number.isFinite(count)) count = 0;

        $('.tasnafi-wishlist-count').text(count);
        $('.header-wishlist-link .header-count').text(count);

        if (Array.isArray(data.ids)) {
            var ids = data.ids.map(function (id) {
                return parseInt(id, 10);
            });

            $('.tasnafi-wishlist-button').each(function () {
                var $button = $(this);
                var id = parseInt($button.attr('data-product-id'), 10);
                var saved = ids.indexOf(id) !== -1;

                $button.toggleClass('is-active', saved)
                    .attr('aria-pressed', saved ? 'true' : 'false')
                    .attr('data-wishlist-state', saved ? 'saved' : 'unsaved')
                    .attr('aria-label', saved ? 'Remove from wishlist' : 'Add to wishlist');

                $button.find('.tasnafi-wishlist-heart').text(saved ? '♥' : '♡');
                $button.find('.tasnafi-wishlist-label').text(saved ? 'Saved' : 'Save');
            });
        }

        $('.tasnafi-wishlist-page-count').text(
            count + (count === 1 ? ' item' : ' items')
        );
    }

    function getErrorMessage(xhr) {
        if (xhr && xhr.responseJSON && xhr.responseJSON.data) {
            return xhr.responseJSON.data.message ||
                (window.tasnafiWishlist && tasnafiWishlist.messages
                    ? tasnafiWishlist.messages.error
                    : 'Something went wrong. Please try again.');
        }

        return window.tasnafiWishlist && tasnafiWishlist.messages
            ? tasnafiWishlist.messages.error
            : 'Something went wrong. Please try again.';
    }

    $(document).on('click', '.tasnafi-wishlist-button', function (event) {
        event.preventDefault();

        var $button = $(this);
        if ($button.hasClass('is-loading')) return;

        if (!window.tasnafiWishlist ||
            !tasnafiWishlist.ajaxUrl ||
            !tasnafiWishlist.nonce) {
            window.alert('Wishlist configuration is missing. Please refresh the page.');
            return;
        }

        var productId = parseInt($button.attr('data-product-id'), 10);
        var action = $button.attr('data-wishlist-state') === 'saved' ? 'remove' : 'add';

        if (!productId) {
            window.alert('Invalid product. Please refresh the page and try again.');
            return;
        }

        $button.addClass('is-loading').prop('disabled', true);

        $.ajax({
            url: tasnafiWishlist.ajaxUrl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'tasnafi_wishlist_toggle',
                nonce: tasnafiWishlist.nonce,
                product_id: productId,
                wishlist_action: action
            }
        })
        .done(function (response) {
            if (response && response.success === true && response.data) {
                updateWishlistUI(response.data);

                if ($('.tasnafi-wishlist-page').length && action === 'remove') {
                    window.location.reload();
                }
                return;
            }

            var message = response && response.data && response.data.message
                ? response.data.message
                : getErrorMessage();

            window.alert(message);
        })
        .fail(function (xhr) {
            window.alert(getErrorMessage(xhr));
        })
        .always(function () {
            $button.removeClass('is-loading').prop('disabled', false);
        });
    });
})(jQuery);
