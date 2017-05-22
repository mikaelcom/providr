(function() {
    angular.module('providr').controller('ExecutionController', ExecutionController);
    /**
     * Project parts
     */
    ExecutionController.$inject = ['$scope', '$compile'];
    function ExecutionController($scope, $compile) {
        var vm = this;
        /**
         * visible methods
         */
        vm.loadStructDetails = loadStructDetails;
        vm.removeStructDetails = removeStructDetails;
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
            var parent = angular.element(event.target).closest('.load-struct-details');
            parent.addClass('loading');
            $.get('execution/formpart', {
                struct_type: parameterType,
                field_name: parameterName
            }).done(handleResponse).fail(handleError).always(always);

            function handleResponse(data) {
                parent.find('.display').html(data);
                $compile(parent.contents())($scope)
                parent.addClass('loaded');
            }

            function handleError() {
            }

            function always() {
                vm.loadingStructDetails = false;
                parent.removeClass('loading');
                $scope.$apply();
            }
        }
        function removeStructDetails(event) {
            event.preventDefault();
            var parent = angular.element(event.target).closest('.load-struct-details');
            parent.removeClass('loaded').find('.display').html('');
        }
    }
})();