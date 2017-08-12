<?php

namespace AppBundle\ServiceType;

use AppBundle\Form\DataToStructMapper;
use AppBundle\Entity\WsdlPackage;
use WsdlToPhp\PackageBase\AbstractSoapClientBase;
use WsdlToPhp\PackageGenerator\ConfigurationReader\GeneratorOptions;
use Symfony\Component\DependencyInjection\Container;
use AppBundle\Event\SoapBeforeRequestEvent;
use AppBundle\Event\SoapAfterRequestEvent;

class ServiceCaller
{
    /**
     * @var DataToStructMapper
     */
    protected $mapper;
    /**
     * @var Container
     */
    protected $container;
    /**
     * @param DataToStructMapper $mapper
     */
    public function __construct(DataToStructMapper $mapper, Container $container)
    {
        $this->mapper = $mapper;
        $this->container = $container;
    }
    /**
     * @param WsdlPackage $wsdlPackage
     * @param string $operationName
     * @param array $formData
     * @return ServiceDecorator
     */
    public function callOperation(WsdlPackage $wsdlPackage, $operationName, array $formData)
    {
        $inspector = $this->mapper->getInspector()->setWsdlPackage($wsdlPackage);
        // base data
        $parametersData = array_key_exists('parameters', $formData) ? $formData['parameters'] : [];
        $parameters = [];
        $soapHeadersData = array_key_exists('soapheaders', $formData) ? $formData['soapheaders'] : [];
        $soapHeaders = [];
        $esRequestId = implode('_', [
            $wsdlPackage->getWsdlVersion()->getWsdl()->getUser()->getId(),
            $wsdlPackage->getWsdlVersion()->getWsdl()->getId(),
            $wsdlPackage->getWsdlVersion()->getId(),
            $wsdlPackage->getId(),
            time(),
        ]);
        // transformed data
        if (!empty($parametersData)) {
            $parameters = $this->mapper->transformData($wsdlPackage, $operationName, $parametersData);
        }
        if (!empty($soapHeadersData)) {
            foreach ($soapHeadersData as $soapHeaderName => $soapHeaderData) {
                $soapHeaders[$soapHeaderName] = $this->mapper->transformData($wsdlPackage, sprintf('setSoapHeader%s', ucfirst($soapHeaderName)), [
                    $soapHeaderName => $soapHeaderData,
                ]);
            }
        }
        // options
        $options = [
            AbstractSoapClientBase::WSDL_URL => $this->mapper->getInspector()->getWsdlPackageFile()->getWsdlVersionFile()->getWsdlPath(),
            AbstractSoapClientBase::WSDL_TRACE => true,
            AbstractSoapClientBase::WSDL_LOGIN => $wsdlPackage->getOptionValue(GeneratorOptions::BASIC_LOGIN),
            AbstractSoapClientBase::WSDL_PASSWORD => $wsdlPackage->getOptionValue(GeneratorOptions::BASIC_PASSWORD),
        ];
        // proxy settings
        if ($this->container->hasParameter('proxy.host')) {
            $options[AbstractSoapClientBase::WSDL_PROXY_HOST] = $this->container->getParameter('proxy.host');
        }
        if ($this->container->hasParameter('proxy.port')) {
            $options[AbstractSoapClientBase::WSDL_PROXY_PORT] = $this->container->getParameter('proxy.port');
        }
        if ($this->container->hasParameter('proxy.login')) {
            $options[AbstractSoapClientBase::WSDL_PROXY_LOGIN] = $this->container->getParameter('proxy.login');
        }
        if ($this->container->hasParameter('proxy.password')) {
            $options[AbstractSoapClientBase::WSDL_PROXY_PASSWORD] = $this->container->getParameter('proxy.password');
        }
        // create service
        $serviceClass = $inspector->getServicesOperation($operationName)->getReflection()->getDeclaringClass();
        $service = new ServiceDecorator($serviceClass->newInstanceArgs([
            $options,
        ]));
        // set soap headers
        foreach ($soapHeaders as $soapHeaderName => $soapHeaderData) {
            $setSoapHeaderMethod = sprintf('setSoapheader%s', ucfirst($soapHeaderName));
            call_user_func_array([
                $service,
                $setSoapHeaderMethod,
            ], $soapHeaderData);
        }
        // send event before request
        $this->container->get('event_dispatcher')->dispatch(SoapBeforeRequestEvent::NAME, new SoapBeforeRequestEvent($esRequestId, $wsdlPackage, $serviceClass->getName(), $operationName, [], $soapHeadersData, [], $parametersData));
        // call operation
        call_user_func_array([
            $service,
            $operationName,
        ], $parameters);
        // send event after request
        $this->container->get('event_dispatcher')->dispatch(SoapAfterRequestEvent::NAME, new SoapAfterRequestEvent($esRequestId, $service));
        return $service;
    }
}
