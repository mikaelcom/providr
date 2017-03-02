<?php

namespace Tests\Controller;

use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Bundle\FrameworkBundle\Client;
use Tests\TestCase;

abstract class AbstractControllerTest extends TestCase
{
    /**
     * @var Client $client
     */
    protected $client;
    /**
     * @param string $method
     * @param string $uri
     * @param string $content
     * @param array $parameters
     * @return Crawler
     */
    protected function sendRequest($method, $uri, $content = null, array $parameters = array())
    {
        $this->client = self::createClient();
        return $this->client->request($method, sprintf('%s://%s%s', $this->container->getParameter('router.request_context.scheme'), $this->container->getParameter('router.request_context.host'), $uri), $parameters, array(), array(), $content);
    }
}
