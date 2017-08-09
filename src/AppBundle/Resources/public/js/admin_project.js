(function() {
    angular.module('providr').controller('ProjectController', ProjectController);
    /**
     * Project parts
     */
    function ProjectController() {
        var vm = this;
        /**
         * visible methods
         */
        vm.onModeChanged = onModeChanged;
        /**
         * PUBLIC properties
         */
        vm.mode = angular.element('#form_mode option:first').val();
        /**
         * PUBLIC methods
         */
        // on mode changed
        function onModeChanged(element) {
            var canCreateValue = parseInt(angular.element('#form_mode option:selected').data('can-create'));
            var canCreate = canCreateValue === 1;
            var nextButton = angular.element('.actions a[href="#next"],.actions a[href="#next-disabled"]');
            var nextButtonParent = nextButton.parent();
            if (canCreate) {
                nextButton.attr('href', nextButton.attr('href').replace(/\-disabled/, ''));
                nextButtonParent.removeClass('disabled');
            } else {
                nextButton.attr('href', nextButton.attr('href') + '-disabled');
                nextButtonParent.addClass('disabled');
            }
            gaEvent('project', 'change-mode', angular.element('#form_mode option:selected').html(), canCreateValue);
        }
    }
})();