(function() {
    angular.module('providr').controller('ExecutionController', ExecutionController).directive('duplicableField', duplicableField);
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
                var content = $compile(data)($scope);
                parent.find('.display').html(content);
                //$compile(parent.contents())($scope);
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
            var fieldHtml = $compile(fieldPrototype.replace(/__name__label__/g, label + ' n°' + (fields.length + 1) + '&nbsp;<a href="#" class="remove-duplicated text-danger"><i class="fa fa-minus"></i></a>').replace(/__name__/g, fields.length))($scope);
            var newField = angular.element(fieldHtml);
            newField.insertBefore($element.find('> .duplicable-link'));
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
})();