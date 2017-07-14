(function() {
    var module = angular.module('providr', []);
    module.directive('codeMirror', codeMirror);

    /**
     * Code mirror field
     */
    function codeMirror() {
        var directive = {
            restrict: 'E',
            controller: CodeMirrorController,
            controllerAs: 'codeMirror',
            bindToController: true,
            scope: {
                mode: '@',
                text: '=',
                options: '='
            }
        };

        return directive;
    }
    CodeMirrorController.$inject = ['$element', '$timeout', '$scope'];
    function CodeMirrorController($element, $timeout, $scope) {
        var vm = this;
        var codeMirror = null;
        vm.options = vm.options || {};
        /**
         * PRIVATE method
         */
        /**
         * the timeout allows to avoid having empty code mirror if code mirror is hidden at first then displayed
         * when hidden, code mirror does not fill the zone with the content as it does not find the element properly
         */
        $timeout(activate, 0);
        function activate() {
            codeMirror = CodeMirror($element.get(0), {
                mode: vm.mode,
                lineNumbers: angular.isDefined(vm.options.lineNumbers) ? vm.options.lineNumbers : true,
                indentUnit: angular.isDefined(vm.options.indentUnit) ? vm.options.indentUnit : 4,
                indentWithTabs: angular.isDefined(vm.options.indentWithTabs) ? vm.options.indentWithTabs : false,
                readOnly: angular.isDefined(vm.options.readOnly) ? vm.options.readOnly : true,
                value: vm.text,
                matchBrackets: angular.isDefined(vm.options.matchBrackets) ? vm.options.matchBrackets : true,
                json: angular.isDefined(vm.options.json) ? vm.options.json : true
            });
        }
    }
})();