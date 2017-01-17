<?php

namespace AppBundle\Ping;

use Symfony\Component\DependencyInjection\Container;
use Symfony\Bridge\Twig\TwigEngine;
use GuzzleHttp\Psr7\Request as HttpRequest;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Exception\RequestException;
use Psr\Http\Message\ResponseInterface;
use AppBundle\Entity\WsdlPackage;
use Monolog\Logger;

class Pingomatic
{
    /**
     * @var Container
     */
    protected $container;
    /**
     * @var TwigEngine
     */
    protected $twig;
    /**
     * @var Logger
     */
    protected $log;
    /**
     * @param Container $container
     */
    public function __construct(Container $container)
    {
        $this->container = $container;
        $this->twig = $this->container->get('templating');
        $this->log = $this->container->get('logger');
    }
    /**
     * @param WsdlPackage $package
     */
    public function sendPackage(WsdlPackage $package)
    {
        return $this->send('AppBundle:Pingomatic:wsdl_package.xml.twig', array(
            'package' => $package,
        ));
    }
    /**
     * @param string $tpl
     * @param array $data
     */
    protected function send($tpl, array $data)
    {
        $services = $this->container->getParameter('ping_services');
        $xmlString = $this->generateXml($tpl, $data);
        if (is_array($services)) {
            foreach ($services as $service) {
                $this->pingToService($xmlString, $service);
            }
        }
    }
    /**
     * @param string $xmlString
     * @param string $serviceUrl
     */
    protected function pingToService($xmlString, $serviceUrl)
    {
        $request = new HttpRequest('POST', $serviceUrl, [], $xmlString);
        $config = [];
        if ($this->container->hasParameter('proxy')) {
            $config['proxy'] = $this->container->getParameter('proxy');
        }
        $client = new HttpClient($config);
        $client->sendAsync($request)->then(function (ResponseInterface $response) use ($serviceUrl) {
            $this->log->info(sprintf('Ping success, sent on %s, response is: %s', $serviceUrl, $response->getBody()));
        }, function (RequestException $exception) use ($serviceUrl) {
            $this->log->warn(sprintf('Ping error, sent on %s, response is: %s', $serviceUrl, $exception->getMessage()));
        });
    }
    /**
     * @param string $tpl
     * @param array $data
     * @return string
     */
    protected function generateXml($tpl, array $data)
    {
        return $this->twig->render($tpl, $data);
    }
}
