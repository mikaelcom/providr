$(document).ready(function() {

    $('body').scrollspy({
        target: '.navbar-fixed-top',
        offset: 80
    });

    // Page scrolling feature
    $('a.page-scroll').bind('click', function(event) {
        var link = $(this);
        $('html, body').stop().animate({
            scrollTop: $(link.attr('href')).offset().top - 50
        }, 500);
        event.preventDefault();
        $("#navbar").collapse('hide');
    });

    // reset button with clear-and-submit class
    $('button[type="reset"].clear-and-submit').click(function() {
        $('input[type="text"],input[type="search"]', this.form).val('');
        this.form.submit();
    });

    // Fullscreen ibox function
    $('.fullscreen-link').click(function() {
        var ibox = $(this).closest('div.ibox');
        var button = $(this).find('i');
        $('body').toggleClass('fullscreen-ibox-mode');
        button.toggleClass('fa-expand').toggleClass('fa-compress');
        ibox.toggleClass('fullscreen');
        setTimeout(function() {
            $(window).trigger('resize');
        }, 100);
    });

    // http://codemirror.net/mode/index.html
    $('.viewer.codemirror').each(function() {
        var div = this;
        this.codeMirror = CodeMirror.fromTextArea(this, {
            mode: $(this).data('mode'),
            lineNumbers: true,
            indentUnit: 4,
            indentWithTabs: false,
            readOnly: true,
            value: $(this).text(),
            matchBrackets: true,
            json: true
        });
    });

    // copy to clipboard
    (new Clipboard('.clipboard', {
        text: function(trigger) {
            return $($(trigger).data('clipboard-target')).text();
        }
    }));
});

var cbpAnimatedHeader = (function() {
    var docElem = document.documentElement, header = document.querySelector('.navbar-default'), didScroll = false, changeHeaderOn = 50;
    function init() {
        window.addEventListener('scroll', function(event) {
            if (!didScroll) {
                didScroll = true;
                setTimeout(scrollPage, 250);
            }
        }, false);
    }
    function scrollPage() {
        var sy = scrollY();
        if (sy >= changeHeaderOn) {
            $(header).addClass('navbar-scroll')
        } else {
            $(header).removeClass('navbar-scroll')
        }
        didScroll = false;
    }
    function scrollY() {
        return window.pageYOffset || docElem.scrollTop;
    }
    init();

})();

// Activate WOW.js plugin for animation on scrol
new WOW().init();

// send event
function gaEvent(cat, action, label, value) {
    typeof ga === 'function' ? ga('send', 'event', cat, action, label, value) : null;
}

var gaTimings = {};
function gaTimingStart(category, label) {
    gaTimings[[category, label].join('|')] = moment();
}
function gaTimingEnd(category, label, extraLabel) {
    if (typeof gaTimings[[category, label].join('|')] !== 'undefined') {
        typeof ga === 'function' ? ga('send', 'timing', category, label, moment.duration(moment().diff(gaTimings[[category, label].join('|')])).asMilliseconds(), extraLabel) : null;
    }
}