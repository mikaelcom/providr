<?php

namespace Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Bundle\FrameworkBundle\Client;

abstract class AbstractControllerTest extends WebTestCase
{
    /**
     * @var Container $container
     */
    protected $container;
    /**
     * @var Client $client
     */
    protected $client;
    public function setUp()
    {
        self::bootKernel(array(
            'environment' => 'dev',
            'debug' => true
        ));
        $this->container = static::$kernel->getContainer();
    }
    /**
     * @param string $method
     * @param string $uri
     * @param string $content
     * @return Crawler
     */
    protected function sendRequest($method, $uri, $content = null)
    {
        $this->client = self::createClient();
        return $this->client->request($method, sprintf('%s://%s%s', $this->container->getParameter('router.request_context.scheme'), $this->container->getParameter('router.request_context.host'), $uri), array(), array(), array(), $content);
    }
}

