(function ($) {
    'use strict';

    // Reproduce the shared scroll button behavior, including footer avoidance classes.
    function updateScrollButtonState() {
        var $window = $(window);
        var $body = $('body');
        var isNearMetafooter = false;
        var $metafooter = $('.metafooter');
        var $footer = $('footer').first();

        $body.toggleClass('enable-scroll-top-button', $window.scrollTop() > $window.height() / 3);

        if ($metafooter.length) {
            var metafooterOffset = $metafooter.offset().top;
            var metafooterWidth = $metafooter.width();
            var isWithinMetafooterRange =
                $window.scrollTop() > metafooterOffset - $window.height() + 32 &&
                $window.scrollTop() <= metafooterOffset + $metafooter.outerHeight() - $window.height() + 32 &&
                ($window.width() - metafooterWidth) / 2 <= 80;

            isNearMetafooter = isWithinMetafooterRange;
            $body.toggleClass('scroll-pos-metafooter', isWithinMetafooterRange);
        } else {
            $body.removeClass('scroll-pos-metafooter');
        }

        if ($footer.length) {
            var isNearFooter = $window.scrollTop() > $footer.offset().top - $window.height() + 32 && !isNearMetafooter;
            $body.toggleClass('scroll-pos-footer', isNearFooter);
        } else {
            $body.removeClass('scroll-pos-footer');
        }
    }

    $(function () {
        // Smooth-scroll back to the top when the floating button is used.
        $('#scroll-to-top').on('click', function () {
            $('html, body').animate({scrollTop: 0}, 400).promise().done(function () {
                $('#skipnav').trigger('focus');
            });
            return false;
        });

        updateScrollButtonState();
        $(window).on('scroll resize orientationchange', updateScrollButtonState);
    });
}(jQuery));
