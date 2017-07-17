(function() {
    var module = angular.module('providr');
    module.controller('ExecutionController', ExecutionController);
    module.directive('duplicableField', duplicableField);
    module.directive('structAbstractSelector', structAbstractSelector);
    /**
     * Project parts
     */
    ExecutionController.$inject = ['$scope', '$compile', '$q', '$location', '$sce'];
    function ExecutionController($scope, $compile, $q, $location, $sce) {
        var vm = this;
        /**
         * visible methods
         */
        vm.editRequest = editRequest;
        vm.loadStructDetails = loadStructDetails;
        vm.removeStructDetails = removeStructDetails;
        vm.submitForm = submitForm;
        /**
         * PUBLIC properties
         */
        vm.loadingStructDetails = false;
        vm.form = {};
        vm.requestResponseReceived = false;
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
        function editRequest() {
            vm.requestResponseReceived = false;
        }
        function loadStructDetails(event, parameterName, parameterType) {
            var defer = $q.defer();
            event.preventDefault();
            vm.loadingStructDetails = true;
            var parent = angular.element(event.target).closest('.load-struct-details');
            parent.addClass('loading');
            parent.removeClass('loaded').find('.display').html('');
            $.get($location.absUrl() + '/formpart', {
                struct_type: parameterType,
                field_name: parameterName
            }).done(handleResponse).fail(handleError).always(always);

            function handleResponse(data) {
                var content = $compile(data)($scope);
                parent.find('.display').html(content);
                angular.element('input[type=text], input[type=number], input[type=password], input[type=password], select', parent).first().focus();
                parent.addClass('loaded');
            }

            function handleError() {
                defer.reject();
            }

            function always() {
                vm.loadingStructDetails = false;
                parent.removeClass('loading');
                $scope.$apply();
                defer.resolve();
            }
            return defer.promise;
        }
        function removeStructDetails(event) {
            event.preventDefault();
            var parent = angular.element(event.target).closest('.load-struct-details');
            parent.removeClass('loaded').find('.display').html('');
        }
        function submitForm(event) {
            var defer = $q.defer();
            event.preventDefault();
            vm.sendingRequest = true;
            vm.requestResponseReceived = false;
            vm.response = {};
            $.post($location.absUrl() + '/request', angular.element(event.target).serialize()).done(handleResponse).fail(handleError).always(always);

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

    /**
     * Duplicable field
     */
    function duplicableField() {
        var directive = {
            restrict: 'A',
            controller: DuplicableFieldController,
            controllerAs: 'duplicable',
            bindToController: true
        };

        return directive;
    }
    DuplicableFieldController.$inject = ['$element', '$attrs', '$compile', '$scope'];
    function DuplicableFieldController($element, $attrs, $compile, $scope) {
        var vm = this;
        var fields = [];
        var fieldPrototype = $attrs.prototype;
        var label = $attrs.id.split('_').pop();
        /**
         * PRIVATE methods
         */
        activate();
        function activate() {
            $element.find('> .duplicable-link').click(addField);
            addField();
        }
        function addField(event) {
            event ? event.preventDefault() : null;
            var fieldHtml = $compile(fieldPrototype.replace(/__name__label__/g, label + ' n°' + (fields.length + 1) + '&nbsp;<a href="#" class="remove-duplicated text-danger"><i class="fa fa-minus"></i></a>').replace(/__name__/g, fields.length).replace(/__unicity__/g, fields.length + '_field'))($scope);
            var newField = angular.element(fieldHtml);
            newField.insertBefore($element.find('> .duplicable-link'));
            angular.element('input[type=text], input[type=number], input[type=password], input[type=password], select', newField).first().focus();
            fields.push(newField);
            $element.find('> .duplicable-link').blur();
            $element.find('> .form-group > .control-label > .remove-duplicated').unbind('click').click(deleteField);
        }
        function deleteField(event) {
            event ? event.preventDefault() : null;
            var field = fields.pop();
            field.remove();
        }
        /**
         * PUBLIC methods
         */
    }

    /**
     * Struct abstract selecttor
     */
    function structAbstractSelector() {
        var directive = {
            restrict: 'A',
            controller: StructAbstractSelectorController,
            controllerAs: 'abstractSelector',
            bindToController: true,
            scope: {
                ctrl: '='
            }
        };

        return directive;
    }
    StructAbstractSelectorController.$inject = ['$element'];
    function StructAbstractSelectorController($element) {
        var vm = this;
        /**
         * PRIVATE methods
         */
        activate();
        function activate() {
            $element.unbind('change').bind('change', changeSelectedStruct);
        }
        function changeSelectedStruct(event) {
            var selectedStruct = angular.element(this).val().replace(/\\/g, '$');
            var fieldName = this.name;
            if (selectedStruct !== '') {
                $element.attr('disabled', 'disabled');
                vm.ctrl.loadStructDetails(event, fieldName, selectedStruct).then(selectedStructLoaded);
            } else {
                vm.ctrl.removeStructDetails(event);
            }

            function selectedStructLoaded() {
                $element.removeAttr('disabled');
            }
        }
    }
})();