<?php

use \Rocketeer\Facades\Rocketeer;

Rocketeer::listenTo('deploy.before-symlink', function (\Rocketeer\Tasks\Closure $task) {
    $env = $task->artisan()->getOption('stage');
    $comp = '';
    switch ($env) {
        case 'prod':
            $comp = '--no-dev';
            break;
    }
    $commands = [
        'rm -rf var/cache/*',
        '/usr/bin/php72 /usr/bin/composer install ' . $comp . ' -a',
        '/usr/bin/php72 bin/console doctrine:migrations:migrate -n',
    ];
    foreach ($commands as $command) {
        $task->runForCurrentRelease($command);
    }
});
