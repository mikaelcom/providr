<?php

use \Rocketeer\Facades\Rocketeer;

Rocketeer::listenTo('deploy.before-symlink', function (\Rocketeer\Tasks\Closure $task) {
    $env = $task->artisan()->getOption('stage');
    $comp = '';
    $cache = '';
    switch ($env) {
        case 'production':
            $env = 'prod';
            $comp = '--no-dev';
            break;
        case 'develop':
            $env = 'dev';
            $cache = ' --no-warmup';
            break;
    }
    $commands = [
        'export SYMFONY_ENV=' . $env . ' && /usr/bin/php70 /usr/bin/composer install ' . $comp . ' --optimize-autoloader',
        'export SYMFONY_ENV=' . $env . ' && /usr/bin/php70 bin/console assets:install --symlink --verbose',
        'bower install',
        '/usr/bin/php70 bin/console cache:clear --env=' . $env . $cache. ' --verbose',
        '/usr/bin/php70 bin/console doctrine:schema:update --dump-sql --force --env=' . $env . ' --verbose',
        'export SYMFONY_ENV=' . $env . ' && /usr/bin/php70 bin/console assetic:dump --env=' . $env . ' --verbose',
        'rm -rf bower.json .bowerrc clearcache.sh composer.json composer.lock dumpsql.sh genentities.sh .git .gitignore  LICENSE phpunit.xml.dist prod.clearcache.sh README.md .rocketeer upsql.sh web/config.php'
    ];
    foreach ($commands as $command) {
        $task->runForCurrentRelease($command);
    }
});