<?php

namespace Tests;

use Symfony\Component\DependencyInjection\Dump\Container;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

abstract class TestCase extends WebTestCase
{
    /**
     * @var Container $container
     */
    protected $container;
    public function setUp()
    {
        self::bootKernel(array(
            'environment' => 'test',
            'debug' => true,
        ));
        $this->container = static::$kernel->getContainer();
    }
    /**
     * Should return the section
     * @return string
     */
    abstract protected function getSection();
    /**
     * @param string $name
     * @return string
     */
    protected function getResourceContent($name, $subFolder)
    {
        return file_get_contents(sprintf(__DIR__ . '/resources/%s/%s/%s', $subFolder, $this->getSection(), $name));
    }
}
