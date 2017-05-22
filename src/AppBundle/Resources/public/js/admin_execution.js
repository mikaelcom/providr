(function() {
    angular.module('providr').controller('ExecutionController', ExecutionController);
    /**
     * Project parts
     */
    ExecutionController.$inject = ['$scope'];
    function ExecutionController($scope) {
        var vm = this;
        /**
         * visible methods
         */
        vm.loadStructDetails = loadStructDetails;
        /**
         * PUBLIC properties
         */
        vm.loadingStructDetails = false;
        /**
         * PRIVATE methods
         */
        activate();
        function activate() {
        }
        /**
         * PUBLIC methods
         */
        function loadStructDetails(event, parameterName, parameterType) {
            event.preventDefault();
            vm.loadingStructDetails = true;
            var parent = angular.element(event.target).closest('.load-struct-details')
            parent.addClass('loading');
            setTimeout(function() {
                vm.loadingStructDetails = false;
                parent.removeClass('loading');
                $scope.$apply();
            }, 2000);
        }
    }
})();