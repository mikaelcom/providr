(function (angular) {
    let module = angular.module('providr');
    module.controller('ExecutionController', ExecutionController);
    module.directive('duplicableField', duplicableField);
    module.directive('structAbstractSelector', structAbstractSelector);
    /**
     * Project parts
     */
    ExecutionController.$inject = ['$scope', '$compile', '$q', '$location', '$sce'];
    function ExecutionController($scope, $compile, $q, $location, $sce) {
        let vm = this;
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
            gaEvent('execution', 'edit-request');
        }
        function loadStructDetails(event, parameterName, parameterType) {
            let defer = $q.defer();
            let parent = angular.element(event.target).closest('.load-struct-details');
            let trackLabel = [parameterName, parameterType].join('_');
            gaEvent('execution', 'load-struct-details', trackLabel);
            gaTimingStart('execution', 'load-struct-details');
            event.preventDefault();
            vm.loadingStructDetails = true;
            parent.addClass('loading');
            parent.removeClass('loaded').find('.display').html('');
            $.get($location.absUrl() + '/formpart', {
                struct_type: parameterType,
                field_name: parameterName
            }).done(handleResponse).fail(handleError).always(always);

            function handleResponse(data) {
                let content = $compile(data)($scope);
                parent.find('.display').html(content);
                angular.element('input[type=text], input[type=number], input[type=password], input[type=password], select', parent).first().focus();
                parent.addClass('loaded');
                defer.resolve();
                gaEvent('execution', 'load-struct-details-success', trackLabel);
            }

            function handleError() {
                gaEvent('execution', 'load-struct-details-error', trackLabel);
                defer.reject();
            }

            function always() {
                vm.loadingStructDetails = false;
                parent.removeClass('loading');
                $scope.$apply();
                gaTimingEnd('execution', 'load-struct-details', trackLabel);
            }
            return defer.promise;
        }
        function removeStructDetails(event, fieldName, fieldType) {
            event.preventDefault();
            gaEvent('execution', 'remove-struct-details', [fieldName, fieldType].join('_'));
            let parent = angular.element(event.target).closest('.load-struct-details');
            parent.removeClass('loaded').find('.display').html('');
        }
        function submitForm(event) {
            gaEvent('execution', 'submit');
            gaTimingStart('execution', 'submit-execution');
            let defer = $q.defer();
            event.preventDefault();
            vm.sendingRequest = true;
            vm.requestResponseReceived = false;
            vm.response = {};
            $.post(angular.element(event.target).attr('action'), angular.element(event.target).serialize()).done(handleResponse).fail(handleError).always(always);

            function handleResponse(data) {
                vm.requestResponseReceived = true;
                vm.response = data;
                defer.resolve();
                gaEvent('execution', 'submit-success');
            }

            function handleError(response) {
                defer.reject();
                if (response && response.responseJSON) {
                    swal({
                        title: 'Error',
                        text: response.responseJSON.errorMessage,
                        type: 'error',
                        confirmButtonColor: '#DD6B55'
                    });
                } else {
                    swal({
                        title: 'Error',
                        text: 'An unexpected error occured. Please check your parameters and retry after. We\'ve been informed of this error. We\'ll contact you as soon as possible.',
                        type: 'error',
                        confirmButtonColor: '#DD6B55'
                    });
                }
                gaEvent('execution', 'submit-error');
            }

            function always() {
                vm.sendingRequest = false;
                window.scrollTo(0, 0);
                $scope.$apply();
                gaTimingEnd('execution', 'submit-execution');
            }

            return defer.promise;
        }
    }

    /**
     * Duplicable field
     */
    function duplicableField() {
        let directive = {
            restrict: 'A',
            controller: DuplicableFieldController,
            controllerAs: 'duplicable',
            bindToController: true
        };

        return directive;
    }
    DuplicableFieldController.$inject = ['$element', '$attrs', '$compile', '$scope', '$location'];
    function DuplicableFieldController($element, $attrs, $compile, $scope, $location) {
        let vm = this;
        let fields = [];
        let fieldPrototype = $attrs.prototype;
        let label = $attrs.id.split('_').pop();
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
            let fieldHtml = $compile(fieldPrototype.replace(/__name__label__/g, label + ' n°' + (fields.length + 1) + '&nbsp;<a href="#" class="remove-duplicated text-danger"><i class="fa fa-minus"></i></a>').replace(/__name__/g, fields.length).replace(/__unicity__/g, fields.length + '_field'))($scope);
            let newField = angular.element(fieldHtml);
            newField.insertBefore($element.find('> .duplicable-link'));
            angular.element('input[type=text], input[type=number], input[type=password], input[type=password], select', newField).first().focus();
            fields.push(newField);
            $element.find('> .duplicable-link').blur();
            $element.find('> .form-group > .control-label > .remove-duplicated').unbind('click').click(deleteField);
            gaEvent('execution', 'add-field', $attrs.id);
        }
        function deleteField(event) {
            event ? event.preventDefault() : null;
            let field = fields.pop();
            field.remove();
            gaEvent('execution', 'delete-field', $attrs.id);
        }
    }

    /**
     * Struct abstract selecttor
     */
    function structAbstractSelector() {
        let directive = {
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
    StructAbstractSelectorController.$inject = ['$element', '$location'];
    function StructAbstractSelectorController($element, $location) {
        let vm = this;
        /**
         * PRIVATE methods
         */
        activate();
        function activate() {
            $element.unbind('change').bind('change', changeSelectedStruct);
        }
        function changeSelectedStruct(event) {
            let selectedStruct = angular.element(this).val();
            let fieldName = this.name;
            if (selectedStruct !== '') {
                $element.attr('disabled', 'disabled');
                angular.element('#' + $(this).data('input-id')).val(selectedStruct);
                vm.ctrl.loadStructDetails(event, fieldName, selectedStruct.replace(/\\/g, '$')).then(selectedStructLoaded);
            } else {
                vm.ctrl.removeStructDetails(event);
            }

            function selectedStructLoaded() {
                $element.removeAttr('disabled');
            }

            gaEvent('execution', 'change-selected-struct', selectedStruct);
        }
    }
})(require('angular'));
