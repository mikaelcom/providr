<?php
namespace AppBundle\Ping;

use Symfony\Component\DependencyInjection\Container;
use GuzzleHttp\Psr7\Request as HttpRequest;
use GuzzleHttp\Client as HttpClient;
use Symfony\Bridge\Twig\TwigEngine;
use AppBundle\Entity\WsdlPackage;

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
     * @param Container $container
     */
    public function __construct(Container $container)
    {
        $this->container = $container;
        $this->twig = $this->container->get('templating');
    }
    /**
     * @param WsdlPackage $package
     */
    public function sendPackage(WsdlPackage $package)
    {
        return $this->send('AppBundle:Pingomatic:wsdl_package.xml.twig', array(
            'package' => $package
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
        die($xmlString);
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
        if ($this->container->getParameter('proxy') !== '') {
            $config['proxy'] = $this->container->getParameter('proxy');
        }
        $client = new HttpClient($config);
        $client->sendAsync($request);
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
