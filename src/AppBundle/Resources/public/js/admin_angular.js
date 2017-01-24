(function() {
    angular.module('providr', []).config(['$compileProvider', function($compileProvider) {
        $compileProvider.debugInfoEnabled(false);
    }]).controller('BillingController', BillingController);
    /**
     * Billing parts
     */
    function BillingController() {
        var vm = this;
        vm.canUpgrade = canUpgrade;
        vm.billingPeriodicity = angular.element('#form_billingPeriodicity option:first').val();
        vm.billingMethod = angular.element('#form_billingMethod option:first').val();
        function canUpgrade() {
            return angular.isDefined(vm.billingMethod) && vm.billingMethod !== null && angular.isDefined(vm.billingPeriodicity) && vm.billingPeriodicity !== null;
        }
    }
})();