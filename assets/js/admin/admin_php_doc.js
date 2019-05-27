(function (angular) {
    angular.module('providr').directive('phpDoc', phpDoc);
    /**
     * Code mirror field
     */
    function phpDoc() {
        let directive = {
            restrict: 'A',
            controller: PhpDocController,
            controllerAs: 'phpDoc',
            bindToController: true
        };

        return directive;
    }
    PhpDocController.$inject = ['$element', '$location'];
    function PhpDocController($element, $location) {
        let vm = this;
        let previousValue = '';
        let inputSearch = angular.element('#left-column .file-manager #searchbox input[type="search"]', $element);
        let resetSearch = angular.element('#left-column .file-manager #searchbox button[type="button"]', $element);
        let nameSpaceName = angular.element('div[data-name]', $element).first().data('name');

        activate();
        function activate() {
            angular.element('#left-column .file-manager .folder-list li .fa.fa-play,#left-column .file-manager .folder-list li a[href="#"]', $element).click(toggleChildren);
            let selected = angular.element('#left-column .file-manager .folder-list li[data-name="' + nameSpaceName + '"]', $element);
            if (selected) {
                let dataName = selected.data('name');
                if (dataName && dataName.match(/class:/)) {
                    selected = selected.parents('[data-name*="namespace:"]').first();
                }
                if (selected) {
                    selected.find('.fa.fa-play').first().trigger('click');
                }
            }
            angular.element('#left-column .file-manager .folder-list li a[href*="' + $location.absUrl().match(/\/documentation\/(.*.html)/)[1] + '"]', $element).addClass('selected');
            initSearch();
        }
        function clearSearch() {
            inputSearch.val('');
            updateResults('');
        }
        function initSearch() {
            resetSearch.on('click', clearSearch);
            inputSearch.on('keyup', search);
            angular.element('#left-column .file-manager #searchbox', $element).toggle().removeClass('hidden');
        }
        function search() {
            updateResults(this.value);
        }
        function toggleChildren() {
            let li = angular.element(this).closest('li');
            li.toggleClass('opened').find('>.bd').toggle();
            if (li.hasClass('opened')) {
                while (li.parent().closest('li').length === 1) {
                    if (!li.parent().closest('li').hasClass('opened')) {
                        li.parent().closest('li').find('.fa.fa-play').first().trigger('click');
                    }
                    li = li.parent();
                }
            }
        }
        function updateResults(value) {
            if (previousValue.length > value.length) {
                angular.element('#left-column .file-manager .folder-list li ul li', $element).removeClass('matching').removeClass('not-matching');
            }
            if ('' !== value) {
                previousValue = value;
                let regExp = new RegExp(value, 'i');
                angular.element('#left-column .file-manager .folder-list li ul li').removeClass('matching');
                angular.element('#left-column .file-manager .folder-list li ul li[data-name]', $element).each(function () {
                    if ($(this).data('name').match(regExp)) {
                        $(this).addClass('matching');
                    }
                });
                angular.element('#left-column .file-manager .folder-list li ul li:not(.matching)', $element).addClass('not-matching');
                resetSearch.removeAttr('disabled');
            } else {
                angular.element('#left-column .file-manager .folder-list li ul li').removeClass('matching').removeClass('not-matching');
                resetSearch.attr('disabled', 'disabled');
            }
        }
    }
})(require ('angular'));
