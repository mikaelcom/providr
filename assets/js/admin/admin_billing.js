(function (angular) {
    angular.module('providr').controller('BillingController', ['$scope', BillingController]);
    /**
     * Billing parts
     */
    function BillingController($scope) {
        let vm = this;
        /**
         * visible methods
         */
        vm.canUpgrade = canUpgrade;
        vm.submitPayment = submitPayment;
        /**
         * PUBLIC properties
         */
        // general properties
        vm.billingPeriodicity = angular.element('#form_billingPeriodicity option:first').val();
        vm.billingMethod = angular.element('#form_billingMethod option:first').val();
        vm.errorMessage = '';
        vm.submitted = false;
        vm.mode = angular.element('#form_mode option:first').val();
        // Stripe specific properties
        vm.stripe = {
            key: '',
            number: '',
            exp_month: '',
            exp_year: '',
            cvc: '',
            address_city: '',
            address_country: '',
            address_line1: '',
            address_country: ''
        };
        /**
         * PRIVATE methods
         */
        function getForm() {
            return vm.upgradeForm.$$element.get(0);
        }
        // Stripe payment submission
        function submitStripePayment() {
            gaTimingStart('stripe-payment', 'create-token');
            Stripe.setPublishableKey(vm.stripe.key);
            Stripe.card.createToken({
                number: vm.stripe.number,
                cvc: vm.stripe.cvc,
                exp_month: vm.stripe.exp_month,
                exp_year: vm.stripe.exp_year,
                address_zip: vm.stripe.address_zip,
                address_city: vm.stripe.address_city,
                address_country: vm.stripe.address_country,
                address_line1: vm.stripe.address_line1
            }, stripeResponseHandler);
            function stripeResponseHandler(status, response) {
                if (response.error) {
                    gaTimingEnd('stripe-payment', 'create-token', response.error.message);
                    gaEvent('stripe-payment', 'create-token-error', response.error.message);
                    vm.errorMessage = response.error.message;
                    vm.submitted = false;
                    $scope.$apply();
                } else {
                    gaTimingEnd('stripe-payment', 'create-token', 'success');
                    gaEvent('stripe-payment', 'create-token-success', response.id);
                    // Get the token ID:
                    let token = response.id;
                    // Insert the token into the form so it gets submitted to the server:
                    let tokenField = document.createElement('input');
                    tokenField.setAttribute('type', 'hidden');
                    tokenField.setAttribute('value', token);
                    tokenField.setAttribute('name', 'form[paymentToken]');
                    getForm().appendChild(tokenField);
                    // Submit the form:
                    getForm().submit();
                }
            }
        }
        function stripeMethodCanUpgrade() {
            return Stripe.card.validateCardNumber(vm.stripe.number) && Stripe.card.validateExpiry(vm.stripe.exp_month, vm.stripe.exp_year) && Stripe.card.validateCVC(vm.stripe.cvc);
        }
        /**
         * PUBLIC methods
         */
        // Method used to enable upgrade button
        function canUpgrade() {
            let methodCanUpgrade = true;
            switch (vm.billingMethod) {
                case 'stripe':
                    methodCanUpgrade = stripeMethodCanUpgrade();
                    break;
            }
            return methodCanUpgrade && angular.isDefined(vm.billingMethod) && vm.billingMethod !== null && angular.isDefined(vm.billingPeriodicity) && vm.billingPeriodicity !== null;
        }
        // generic payment method dispatching call to the right method
        function submitPayment(event) {
            vm.errorMessage = '';
            vm.submitted = true;
            gaEvent(vm.billingMethod + '-payment', 'submit');
            switch (vm.billingMethod) {
                case 'stripe':
                    event.preventDefault();
                    submitStripePayment();
                    break;
                default:
                    getForm().submit();
                    break;
            }
        }
    }
})(require('angular'));
