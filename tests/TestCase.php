<?php

namespace Tests;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class TestCase extends KernelTestCase
{
    protected $container;
    public function setUp()
    {
        self::bootKernel(array(
            'environment' => 'dev',
            'debug' => true
        ));
        $this->container = static::$kernel->getContainer();
        fwrite(STDERR, PHP_EOL . 'ENV: ' . static::$kernel->getEnvironment());
    }
}
