(function (w, $, moment) {

    function gaEvent(category, action, label, value) {
        typeof ga === 'function' ? ga('send', 'event', category, action, label, value) : null;
    }

    let gaTimings = {};
    function gaTimingStart(category, label) {
        gaTimings[[category, label].join('|')] = moment();
    }
    function gaTimingEnd(category, label, extraLabel) {
        if (typeof gaTimings[[category, label].join('|')] !== 'undefined') {
            typeof ga === 'function' ? ga('send', 'timing', category, label, moment.duration(moment().diff(gaTimings[[category, label].join('|')])).asMilliseconds(), extraLabel) : null;
        }
    }
    $(document).ready(function () {
        $('.ga-event').click(function () {
            gaEvent($(this).data('ga-category'), $(this).data('ga-action'), $(this).data('ga-label'), $(this).data('ga-value'));
        });
    });

    w.gaEvent = gaEvent;
    w.gaTimingStart = gaTimingStart;
    w.gaTimingEnd = gaTimingEnd;

})(window, require('jquery'), require('moment'));
