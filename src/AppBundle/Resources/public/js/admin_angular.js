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
        function canUpgrade() {
            return angular.isDefined(vm.billingMethod) && vm.billingMethod !== null && angular.isDefined(vm.billingPeriodicity) && vm.billingPeriodicity !== null;
        }
    }
})();