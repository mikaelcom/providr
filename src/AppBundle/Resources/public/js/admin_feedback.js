(function() {
    angular.module('providr').controller('FeedbackController', FeedbackController);
    /**
     * Feedback parts
     */
    FeedbackController.$inject = ['$q', '$scope', '$timeout', '$location'];
    function FeedbackController($q, $scope, $timeout, $location) {
        var vm = this;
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
            $timeout(function() {
                angular.element('button[type=reset]', event.target).click();
                reset(event);
            }, 3000);
        }
        /**
         * PUBLIC methods
         */
        function submitForm(event) {
            gaEvent(angular.element('#feedback_form_type', event.target).val(), 'submit', $location.absUrl());
            gaTimingStart('feedback', 'submit');
            var defer = $q.defer();
            vm.sendingRequest = true;
            vm.onError = false;
            vm.onValid = false;
            event.preventDefault();
            $.post(event.target.action, angular.element(event.target).serialize()).done(handleResponse).fail(handleError).always(always);

            function handleResponse(data) {
                if (data === true) {
                    gaEvent('feedback', 'submit-success', $location.absUrl());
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
                gaEvent(angular.element('#feedback_form_type', event.target).val(), 'submit-error', $location.absUrl());
            }

            function always() {
                $scope.$apply();
                gaTimingEnd(angular.element('#feedback_form_type', event.target).val(), 'submit');
            }

            return defer.promise;
        }
    }
})();