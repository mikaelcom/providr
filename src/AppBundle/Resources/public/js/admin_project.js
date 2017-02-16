(function() {
    angular.module('providr', []).controller('ProjectController', [ProjectController]);
    /**
     * Project parts
     */
    function ProjectController() {
        var vm = this;
        // visible properties
        vm.mode = angular.element('#form_mode option:first').val();
    }
})();