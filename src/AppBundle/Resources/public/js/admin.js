/*
 *
 *   INSPINIA - Responsive Admin Theme
 *   version 2.4
 *
 */

// Minimalize menu when screen is less than 768px
$(window).bind('resize', function() {
    if ($(this).width() < 769) {
        $('body').addClass('body-small')
    } else {
        $('body').removeClass('body-small')
    }
});

// check if browser support HTML5 local storage
function localStorageSupport() {
    return (('localStorage' in window) && window['localStorage'] !== null);
}

// For demo purpose - animation css script
function animationHover(element, animation) {
    element = $(element);
    element.hover(function() {
        element.addClass('animated ' + animation);
    }, function() {
        //wait for animation to finish before removing classes
        window.setTimeout(function() {
            element.removeClass('animated ' + animation);
        }, 2000);
    });
}

function SmoothlyMenu() {
    if (!$('body').hasClass('mini-navbar') || $('body').hasClass('body-small')) {
        // Hide menu in order to smoothly turn on when maximize menu
        $('#side-menu').hide();
        // For smoothly turn on menu
        setTimeout(function() {
            $('#side-menu').fadeIn(400);
        }, 200);
    } else if ($('body').hasClass('fixed-sidebar')) {
        $('#side-menu').hide();
        setTimeout(function() {
            $('#side-menu').fadeIn(400);
        }, 100);
    } else {
        // Remove all inline style from jquery fadeIn function to reset menu state
        $('#side-menu').removeAttr('style');
    }
}

// Dragable panels
function WinMove() {
    var element = '[class*=col]';
    var handle = '.ibox-title';
    var connect = '[class*=col]';
    $(element).sortable({
        handle: handle,
        connectWith: connect,
        tolerance: 'pointer',
        forcePlaceholderSize: true,
        opacity: 0.8
    }).disableSelection();
}

$(document).ready(function() {
    // Add body-small class if window less than 768px
    if ($(this).width() < 769) {
        $('body').addClass('body-small')
    } else {
        $('body').removeClass('body-small')
    }

    // MetsiMenu
    $('#side-menu').metisMenu();

    // Collapse ibox function
    $('.collapse-link').click(function() {
        var ibox = $(this).closest('div.ibox');
        var button = $(this).find('i');
        var content = ibox.find('div.ibox-content');
        content.slideToggle(200);
        button.toggleClass('fa-chevron-up').toggleClass('fa-chevron-down');
        ibox.toggleClass('').toggleClass('border-bottom');
        setTimeout(function() {
            ibox.resize();
            ibox.find('[id^=map-]').resize();
        }, 50);
    });

    // Close ibox function
    $('.close-link').click(function() {
        var content = $(this).closest('div.ibox');
        content.remove();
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

    // Close menu in canvas mode
    $('.close-canvas-menu').click(function() {
        $('body').toggleClass('mini-navbar');
        SmoothlyMenu();
    });

    // Run menu of canvas
    $('body.canvas-menu .sidebar-collapse').slimScroll({
        height: '100%',
        railOpacity: 0.9
    });

    // Open close right sidebar
    $('.right-sidebar-toggle').click(function() {
        $('#right-sidebar').toggleClass('sidebar-open');
    });

    // Initialize slimscroll for right sidebar
    $('.sidebar-container, .slimscroll').slimScroll({
        height: '100%',
        railOpacity: 0.4,
        wheelStep: 10
    });

    // Open close small chat
    $('.open-small-chat').click(function() {
        $(this).children().toggleClass('fa-comments').toggleClass('fa-remove');
        $('.small-chat-box').toggleClass('active');
    });

    // Initialize slimscroll for small chat
    $('.small-chat-box .content').slimScroll({
        height: '234px',
        railOpacity: 0.4
    });

    // Small todo handler
    $('.check-link').click(function() {
        var button = $(this).find('i');
        var label = $(this).next('span');
        button.toggleClass('fa-check-square').toggleClass('fa-square-o');
        label.toggleClass('todo-completed');
        return false;
    });

    // Minimalize menu
    $('.navbar-minimalize').click(function(event) {
        event.preventDefault();
        $('body').toggleClass('mini-navbar');
        if (localStorageSupport()) {
            localStorage.setItem('collapse_menu', $('body').hasClass('mini-navbar') ? 'on' : 'off');
        }
        SmoothlyMenu();

    });

    // Tooltips demo
    if ($('[data-toggle="tooltip"]').length > 0) {
        $('[data-toggle="tooltip"]').tooltip();
    }

    // Move modal to body
    // Fix Bootstrap backdrop issue with animation.css
    $('.modal').appendTo('body');

    // modals: focus first input
    $('*[id*=-modal]').on('shown.bs.modal', function(event) {
        $('input, textarea, select', event.target).first().focus();
    })

    // Full height of sidebar
    function fix_height() {
        var heightWithoutNavbar = $('body > #wrapper').height() - 61;
        $('.sidebard-panel').css('min-height', heightWithoutNavbar + 'px');

        var navbarHeigh = $('nav.navbar-default').height();
        var wrapperHeigh = $('#page-wrapper').height();

        if (navbarHeigh > wrapperHeigh) {
            $('#page-wrapper').css('min-height', navbarHeigh + 'px');
        }

        if (navbarHeigh < wrapperHeigh) {
            $('#page-wrapper').css('min-height', $(window).height() + 'px');
        }

        if ($('body').hasClass('fixed-nav')) {
            if (navbarHeigh > wrapperHeigh) {
                $('#page-wrapper').css('min-height', navbarHeigh - 60 + 'px');
            } else {
                $('#page-wrapper').css('min-height', $(window).height() - 60 + 'px');
            }
        }

    }

    fix_height();

    // Fixed Sidebar
    $(window).bind('load', function() {
        if ($('body').hasClass('fixed-sidebar')) {
            $('.sidebar-collapse').slimScroll({
                height: '100%',
                railOpacity: 0.9
            });
        }
    });

    // Move right sidebar top after scroll
    $(window).scroll(function() {
        if ($(window).scrollTop() > 0 && !$('body').hasClass('fixed-nav')) {
            $('#right-sidebar').addClass('sidebar-top');
        } else {
            $('#right-sidebar').removeClass('sidebar-top');
        }
    });

    $(window).bind('load resize scroll', function() {
        if (!$('body').hasClass('body-small')) {
            fix_height();
        }
    });

    $('[data-toggle=popover]').popover();

    // Add slimscroll to element
    $('.full-height-scroll').slimscroll({
        height: '100%'
    })

    // wizard forms with steps
    function onStepChanging(event, currentIndex, newIndex) {
        // Always allow going backward even if the current step contains invalid fields!
        if (currentIndex > newIndex) {
            return true;
        }

        var form = $(this);

        // Clean up if user went backward before
        if (currentIndex < newIndex) {
            // To remove error styles
            $('.body:eq(' + newIndex + ') label.error', form).remove();
            $('.body:eq(' + newIndex + ') .error', form).removeClass('error');
        }
        $('.editor.codemirror').each(function() {
            if (this.codeMirror) {
                $(this).val(this.codeMirror.getValue());
            }
        });

        // Disable validation on fields that are disabled or hidden.
        form.validate().settings.ignore = ':disabled,:hidden';

        // Start validation; Prevent going forward if false
        return form.valid();
    }
    function onStepChanged(event, currentIndex, priorIndex) {
        $('.editor.codemirror').each(function() {
            if (this.codeMirror) {
                this.codeMirror.refresh();
            }
        });
    }
    function onFinishing(event, currentIndex) {
        var form = $(this);

        // Disable validation on fields that are disabled.
        // At this point it's recommended to do an overall check (mean ignoring only disabled fields)
        form.validate().settings.ignore = ':disabled';

        // Start validation; Prevent form submission if false
        return form.valid();
    }
    function onFinished(event, currentIndex) {
        var form = $(this);

        // Submit form input
        form.submit();
    }
    function onCanceled() {

    }
    $('form.wizard.steps').steps({
        bodyTag: 'fieldset',
        onStepChanging: onStepChanging,
        onStepChanged: onStepChanged,
        onFinishing: onFinishing,
        onFinished: onFinished,
        onCanceled: onCanceled
    });
    var formRules = {};
    if ($('[class*=requireFromGroup]').length > 0) {
        $('[class*=requireFromGroup]').each(function() {
            var parts = $(this).attr('class').match(/requireFromGroup\-(\d+)\-(\w+)/);
            formRules[this.name] = {
                require_from_group: [parts[1], '.' + parts[2]]
            }
        });
    }
    $('form.wizard.steps').validate({
        rules: formRules,
        errorPlacement: function(error, element) {
            if ($(element).parent().find('label').length > 0) {
                element.before(error);
            } else {
                element.after(error);
            }
        }
    });

    // http://codemirror.net/mode/index.html
    $('.editor.codemirror').each(function() {
        this.codeMirror = CodeMirror.fromTextArea(this, {
            mode: $(this).data('mode'),
            lineNumbers: true,
            indentUnit: 4,
            indentWithTabs: false
        });
    });
    $('.viewer.codemirror').each(function() {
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

    // delete links
    $('a.delete').click(function(event) {
        event.preventDefault();
        if (confirm($(this).data('confirm'))) {
            var formId = this.getAttribute('id').replace(/_link/, '');
            $(this).parent().find('#' + formId).submit();
        }
    });

    // manual angular initialization (due to steps wizard essentially)
    angular ? angular.element(function() {
        angular.bootstrap(document, ['providr']);
    }) : null;

    // scroll to operation
    if (location.search.indexOf('operation') !== -1 && $('.cm-def').length > 0) {
        var parts = location.search.replace('?', '').split('=');
        var operationName = '';
        parts.forEach(function(part, index) {
            if (part === 'operation' && operationName === '') {
                operationName = parts[index + 1];
            }
        });
        if (operationName !== '') {
            $('.cm-def').each(function() {
                if ($(this).html() === operationName) {
                    $.smoothScroll({
                        scrollTarget: this,
                        speed: 1000
                    });
                }
            });
        }
    }

    //Local Storage functions
    //Set proper body class and plugins based on user configuration
    if (localStorageSupport()) {

        var collapse = localStorage.getItem('collapse_menu');
        var fixedsidebar = localStorage.getItem('fixedsidebar');
        var fixednavbar = localStorage.getItem('fixednavbar');
        var boxedlayout = localStorage.getItem('boxedlayout');
        var fixedfooter = localStorage.getItem('fixedfooter');

        var body = $('body');

        if (fixedsidebar == 'on') {
            body.addClass('fixed-sidebar');
            $('.sidebar-collapse').slimScroll({
                height: '100%',
                railOpacity: 0.9
            });
        }

        if (collapse == 'on') {
            if (body.hasClass('fixed-sidebar')) {
                if (!body.hasClass('body-small')) {
                    body.addClass('mini-navbar');
                }
            } else {
                if (!body.hasClass('body-small')) {
                    body.addClass('mini-navbar');
                }

            }
        }

        if (fixednavbar == 'on') {
            $('.navbar-static-top').removeClass('navbar-static-top').addClass('navbar-fixed-top');
            body.addClass('fixed-nav');
        }

        if (boxedlayout == 'on') {
            body.addClass('boxed-layout');
        }

        if (fixedfooter == 'on') {
            $('.footer').addClass('fixed');
        }
    }
});