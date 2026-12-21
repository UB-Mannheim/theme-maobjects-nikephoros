(function ($) {
    'use strict';

    $(function () {
        var config = window.matomoConfig;
        if (config && config.requireConsent && window._paq) {
            var $controls = $('.cookie-controls');
            var path = $controls.attr('data-path');
            var name = 'maobjectsTracking_' + encodeURIComponent(path + '|' + config.matomoURL + '|' + config.matomoSiteId);
            var choice = null;
            document.cookie.split(';').forEach(function (cookie) {
                var parts = cookie.trim().split('=');
                if (parts[0] === name && (parts[1] === '1' || parts[1] === '0')) {
                    choice = parts[1];
                }
            });

            function applyConsent() {
                // A callback preserves Matomo's startup order and cookie policy.
                window._paq.push([function () {
                    if (choice === '1') {
                        this.setConsentGiven(!config.trackingDisableCookies);
                    } else {
                        this.forgetConsentGiven();
                    }
                }]);
                $('.cookie-notice').toggleClass('hide', choice !== null).toggleClass('visible', choice === null);
                $('.cookie-status-accepted').toggleClass('hide', choice !== '1');
                $('.cookie-status-rejected').toggleClass('hide', choice === '1');
            }

            $('.cookie-accept, .cookie-reject').on('click', function () {
                choice = $(this).hasClass('cookie-accept') ? '1' : '0';
                applyConsent();
                document.cookie = name + '=' + choice + '; Max-Age=31536000; Path=' + path +
                    '; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
                $controls.find('button:visible').first().trigger('focus');
            });
            $('.insert-cookie-controls').first().append($controls);
            $controls.removeClass('hide');
            applyConsent();
        }
    });
}(jQuery));
