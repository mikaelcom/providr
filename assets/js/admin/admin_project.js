(function (angular) {
    angular.module('providr').controller('ProjectController', ProjectController);
    /**
     * Project parts
     */
    function ProjectController() {
        let vm = this;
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
        function onModeChanged(element) {
            let canCreateValue = parseInt(angular.element('#form_mode option:selected').data('can-create'));
            let canCreate = canCreateValue === 1;
            let nextButton = angular.element('.actions a[href="#next"],.actions a[href="#next-disabled"]');
            let nextButtonParent = nextButton.parent();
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
})(require('angular'));
