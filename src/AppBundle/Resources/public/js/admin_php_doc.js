(function() {
    angular.module('providr').directive('phpDoc', phpDoc);
    /**
     * Code mirror field
     */
    function phpDoc() {
        var directive = {
            restrict: 'A',
            controller: PhpDocController,
            controllerAs: 'phpDoc',
            bindToController: true
        };

        return directive;
    }
    PhpDocController.$inject = ['$element', '$location'];
    function PhpDocController($element, $location) {
        var vm = this;
        var previousValue = '';
        var inputSearch = angular.element('#left-column .file-manager #searchbox input[type="search"]', $element);
        var resetSearch = angular.element('#left-column .file-manager #searchbox button[type="button"]', $element);
        var nameSpaceName = angular.element('div[data-name]', $element).first().data('name');

        console.log(nameSpaceName);

        activate();
        function activate() {
            angular.element('#left-column .file-manager .folder-list li .fa.fa-play,#left-column .file-manager .folder-list li a[href="#"]', $element).click(toggleChildren);
            angular.element('#left-column .file-manager .folder-list li[data-name="' + nameSpaceName + '"]', $element).find('.fa.fa-play').first().click();
            //angular.element('#left-column .file-manager .folder-list li[data-name="' + nameSpaceName + '"]', $element).closest('li[data-name*="namespace"]').addClass('opened').find('.bd').toggle();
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
            var li = angular.element(this).closest('li');
            li.toggleClass('opened').find('>.bd').toggle();
            if (li.hasClass('opened')) {
                while (li.parent().closest('li').length === 1) {
                    if (!li.parent().closest('li').hasClass('opened')) {
                        li.parent().closest('li').find('.fa.fa-play').first().click();
                    }
                    li = li.parent();
                }
            }
        }
        function updateResults(value) {
            if (previousValue.length > value.length) {
                angular.element('#left-column .file-manager .folder-list li ul li', $element).removeClass('matching').removeClass('not-matching');
            }
            if (value !== '') {
                previousValue = value;
                angular.element('#left-column .file-manager .folder-list li ul li[data-name*="' + value + '"]', $element).addClass('matching');
                angular.element('#left-column .file-manager .folder-list li ul li:not([data-name*="' + value + '"])', $element).addClass('not-matching');
                resetSearch.removeAttr('disabled');
            } else {
                angular.element('#left-column .file-manager .folder-list li ul li').removeClass('matching').removeClass('not-matching');
                resetSearch.attr('disabled', 'disabled');
            }
        }
    }
})();