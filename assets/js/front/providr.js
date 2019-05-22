import './../../../node_modules/codemirror/mode/htmlmixed/htmlmixed.js';
import './../../../node_modules/codemirror/mode/css/css.js';
import './../../../node_modules/codemirror/mode/javascript/javascript.js';
import './../../../node_modules/codemirror/mode/xml/xml.js';
import './../../../node_modules/codemirror/mode/php/php.js';
import './../../../node_modules/codemirror/mode/yaml/yaml.js';
import './../../../node_modules/codemirror/mode/markdown/markdown.js';
import './../../../node_modules/codemirror/mode/clike/clike.js';

(function ($, ClipboardJS, WOW, CodeMirror) {
    'use strict';

    $(document).ready(function () {

        $('body').scrollspy({
            target: '.navbar-fixed-top',
            offset: 80
        });

        // Page scrolling feature
        $('a.page-scroll').bind('click', function (event) {
            let link = $(this);
            $('html, body').stop().animate({
                scrollTop: $(link.attr('href')).offset().top - 50
            }, 500);
            event.preventDefault();
            $("#navbar").collapse('hide');
        });

        // reset button with clear-and-submit class
        $('button[type="reset"].clear-and-submit').click(function () {
            $('input[type="text"],input[type="search"]', this.form).val('');
            this.form.submit();
        });

        // Fullscreen ibox function
        $('.fullscreen-link').click(function () {
            let ibox = $(this).closest('div.ibox');
            let button = $(this).find('i');
            $('body').toggleClass('fullscreen-ibox-mode');
            button.toggleClass('fa-expand').toggleClass('fa-compress');
            ibox.toggleClass('fullscreen');
            setTimeout(function () {
                $(window).trigger('resize');
            }, 100);
        });

        // http://codemirror.net/mode/index.html
        $('.viewer.codemirror').each(function () {
            let div = this;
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
        (new ClipboardJS('.clipboard', {
            text: function (trigger) {
                return $($(trigger).data('clipboard-target')).text();
            }
        }));
    });

    (function () {
        let docElem = document.documentElement, header = document.querySelector('.navbar-default'), didScroll = false, changeHeaderOn = 50;
        function init() {
            window.addEventListener('scroll', function (event) {
                if (!didScroll) {
                    didScroll = true;
                    setTimeout(scrollPage, 250);
                }
            }, false);
        }
        function scrollPage() {
            let sy = scrollY();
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
})(require('jquery'), require('clipboard'), require('wowjs').WOW, require('codemirror'));
