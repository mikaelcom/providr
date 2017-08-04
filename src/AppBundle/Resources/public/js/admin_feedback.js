(function() {
    angular.module('providr').controller('FeedbackController', FeedbackController);
    /**
     * Feedback parts
     */
    FeedbackController.$inject = ['$q'];
    function FeedbackController($q) {
        var vm = this;
        /**
         * visible methods
         */
        vm.submitForm = submitForm;
        /**
         * PUBLIC properties
         */
        vm.form = {};
        vm.response = {};
        vm.sendingRequest = false;
        /**
         * PRIVATE methods
         */
        activate();
        function activate() {
        }
        /**
         * PUBLIC methods
         */
        function submitForm(event) {
            var defer = $q.defer();
            event.preventDefault();
            vm.sendingRequest = true;
            vm.response = {};
            console.log(angular.element(event.target).serialize());

            function handleResponse(data) {
                vm.requestResponseReceived = true;
                vm.response = data;
                defer.resolve();
            }

            function handleError() {
                defer.reject();
            }

            function always() {
                vm.sendingRequest = false;
                window.scrollTo(0, 0);
                $scope.$apply();
                defer.resolve();
            }

            return defer.promise;
        }
    }
})();