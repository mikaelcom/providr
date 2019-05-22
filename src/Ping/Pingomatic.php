<?php

namespace App\Ping;

use Psr\Container\ContainerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\TwigEngine;
use GuzzleHttp\Psr7\Request as HttpRequest;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Exception\RequestException;
use Psr\Http\Message\ResponseInterface;
use App\Entity\WsdlPackage;
use Monolog\Logger;
use Twig\Environment;

class Pingomatic
{
    /**
     * @var TwigEngine
     */
    protected $twig;

    /**
     * @var Logger
     */
    protected $log;

    /**
     * @var array
     */
    protected $pingServices;

    public function __construct(
        Environment $twig,
        LoggerInterface $logger,
        array $pingServices
    )
    {
        $this->twig = $twig;
        $this->log = $logger;
        $this->pingServices = $pingServices;
    }

    /**
     * @param WsdlPackage $package
     *
     * @throws \Twig\Error\Error
     */
    public function sendPackage(WsdlPackage $package)
    {
        return $this->send('Pingomatic/wsdl_package.xml.twig', [
            'package' => $package,
        ]);
    }

    /**
     * @param string $tpl
     * @param array  $data
     *
     * @throws \Twig\Error\Error
     */
    protected function send($tpl, array $data)
    {
        $xmlString = $this->generateXml($tpl, $data);
        if (is_array($this->pingServices)) {
            foreach ($this->pingServices as $service) {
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
        $client = new HttpClient();
        $client->sendAsync($request)->then(function (ResponseInterface $response) use ($serviceUrl) {
            $this->log->info(sprintf('Ping success, sent on %s, response is: %s', $serviceUrl, $response->getBody()));
        }, function (RequestException $exception) use ($serviceUrl) {
            $this->log->warn(sprintf('Ping error, sent on %s, response is: %s', $serviceUrl, $exception->getMessage()));
        });
    }

    protected function generateXml($tpl, array $data)
    {
        return $this->twig->render($tpl, $data);
    }
}
