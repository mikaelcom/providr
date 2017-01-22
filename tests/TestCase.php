<?php

namespace Tests;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DependencyInjection\Dump\Container;

class TestCase extends KernelTestCase
{
    /**
     * @var Container $container
     */
    protected $container;
    public function setUp()
    {
        self::bootKernel(array(
            'environment' => 'dev',
            'debug' => true
        ));
        $this->container = static::$kernel->getContainer();
    }
}
