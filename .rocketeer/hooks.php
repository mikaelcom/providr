<?php
$afterDeploy = function (Rocketeer\Tasks\Closure $task) {
    $env = $task->artisan()->getOption('stage');
    $comp = '';
    switch ($env) {
        case 'production':
            $env = 'prod';
            $comp = '--no-dev';
            break;
        case 'develop':
            $env = 'dev';
            break;
    }
    $commands = [
        'export SYMFONY_ENV=' . $env . ' && /usr/bin/php70 /usr/bin/composer install ' . $comp . ' --optimize-autoloader',
        'export SYMFONY_ENV=' . $env . ' && /usr/bin/php70 bin/console assets:install --symlink --verbose',
        'export SYMFONY_ENV=' . $env . ' && /usr/bin/php70 bin/console assetic:dump --env=' . $env . ' --verbose',
        'bower install',
        '/usr/bin/php70 bin/console cache:clear --env=' . $env . ' --verbose',
        '/usr/bin/php70 bin/console doctrine:schema:update --dump-sql --force --env=' . $env . ' --verbose',
        'rm -rf bower.json .bowerrc clearcache.sh composer.json composer.lock dumpsql.sh genentities.sh .git .gitignore  LICENSE phpunit.xml.dist prod.clearcache.sh README.md .rocketeer upsql.sh web/config.php'
    ];
    foreach ($commands as $command) {
        $task->runForCurrentRelease($command);
    }
};
return [
    // Tasks
    //
    // Here you can define in the `before` and `after` array, Tasks to execute
    // before or after the core Rocketeer Tasks. You can either put a simple command,
    // a closure which receives a $task object, or the name of a class extending
    // the Rocketeer\Abstracts\AbstractTask class
    //
    // In the `custom` array you can list custom Tasks classes to be added
    // to Rocketeer. Those will then be available in the command line
    // with all the other tasks
    // ////////////////////////////////////////////////////////////////////
    // Tasks to execute before the core Rocketeer Tasks
    'before' => [
        'setup' => [],
        'deploy' => [],
        'cleanup' => []
    ],
    // Tasks to execute after the core Rocketeer Tasks
    'after' => [
        'setup' => [],
        'deploy' => [
            $afterDeploy
        ],
        'cleanup' => []
    ],
    // Custom Tasks to register with Rocketeer
    'custom' => []
];
