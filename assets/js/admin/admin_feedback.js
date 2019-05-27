(function (angular) {
    angular.module('providr').controller('FeedbackController', FeedbackController);
    /**
     * Feedback parts
     */
    FeedbackController.$inject = ['$q', '$scope', '$timeout'];
    function FeedbackController($q, $scope, $timeout) {
        let vm = this;
        /**
         * visible methods
         */
        vm.submitForm = submitForm;
        /**
         * PUBLIC properties
         */
        vm.onValid = false;
        vm.onError = false;
        vm.sendingRequest = false;
        /**
         * PRIVATE methods
         */
        function reset(event) {
            vm.sendingRequest = false;
            vm.onError = false;
            vm.onValid = false;
            angular.element('.form-group > input[type=text], .form-group > textarea', event.target).val('');
            $scope.$apply();
        }
        function autoClose(event) {
            $timeout(function () {
                angular.element('button[type=reset]', event.target).click();
                reset(event);
            }, 3000);
        }
        /**
         * PUBLIC methods
         */
        function submitForm(event) {
            let type = angular.element('#feedback_form_type', event.target).val();
            let defer = $q.defer();
            gaEvent('feedback', 'submit', type);
            gaTimingStart('feedback', 'submit');
            vm.sendingRequest = true;
            vm.onError = false;
            vm.onValid = false;
            event.preventDefault();
            $.post(event.target.action, angular.element(event.target).serialize()).done(handleResponse).fail(handleError).always(always);

            function handleResponse(data) {
                if (data === true) {
                    gaEvent('feedback', 'submit-success', type);
                    vm.onValid = true;
                    autoClose(event);
                    defer.resolve();
                } else {
                    handleError();
                }
            }

            function handleError() {
                vm.onError = true;
                autoClose(event);
                defer.reject();
                gaEvent('feedback', 'submit-error', type);
            }

            function always() {
                $scope.$apply();
                gaTimingEnd('feedback', 'submit', type);
            }

            return defer.promise;
        }
    }
})(require ('angular'));
