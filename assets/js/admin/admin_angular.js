(function (angular, Raven, RavenAngularPlugin, CodeMirror) {
    'use strict';

    Raven
        .config('https://d8abc2b55aa94f77b5520a05b18f6b09@sentry.io/200050', {
            environment: location.hostname === 'providr.io' ? 'prod' : 'dev'
        })
        .addPlugin(RavenAngularPlugin, angular)
        .install();

    let module = angular.module('providr', ['ngRaven']);

    module.directive('codeMirror', codeMirror);
    module.config(locationConfiguration);

    locationConfiguration.$inject = ['$locationProvider'];
    function locationConfiguration($locationProvider) {
        $locationProvider.html5Mode({
            enabled: true,
            requireBase: false,
            rewriteLinks: false
        }).hashPrefix('');
    }

    /**
     * Code mirror field
     */
    function codeMirror() {
        let directive = {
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
    CodeMirrorController.$inject = ['$element', '$timeout'];
    function CodeMirrorController($element, $timeout) {
        let vm = this;
        let codeMirror = null;
        vm.options = vm.options || {};
        /**
         * PRIVATE method
         */
        /**
         * the timeout allows to avoid having empty code mirror if code mirror is hidden at first then displayed
         * when hidden, code mirror does not fill the zone with the content as it does not find the element properly
         */
        $timeout(activate, 50);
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
})(require('angular'), require('raven-js'), require('raven-js/plugins/angular'), require('codemirror'));
