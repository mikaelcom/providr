<?php

namespace AppBundle\ServiceType;

use AppBundle\Form\DataToStructMapper;
use AppBundle\Entity\WsdlPackage;
use WsdlToPhp\PackageBase\AbstractSoapClientBase;
use WsdlToPhp\PackageGenerator\ConfigurationReader\GeneratorOptions;
use Symfony\Component\DependencyInjection\Container;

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
        $parameters = array_key_exists('parameters', $formData) ? $formData['parameters'] : [];
        $soapHeaders = array_key_exists('soapheaders', $formData) ? $formData['soapheaders'] : [];
        // transformed data
        if (!empty($parameters)) {
            $parameters = $this->mapper->transformData($wsdlPackage, $operationName, $parameters);
        }
        if (!empty($soapHeaders)) {
            foreach ($soapHeaders as $soapHeaderName => $soapHeaderData) {
                $soapHeaders[$soapHeaderName] = $this->mapper->transformData($wsdlPackage, sprintf('setSoapHeader%s', ucfirst($soapHeaderName)), $soapHeaderData);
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
        if ($this->container->getParameter('proxy.host')) {
            $options[AbstractSoapClientBase::WSDL_PROXY_HOST] = $this->container->getParameter('proxy.host');
        }
        if ($this->container->getParameter('proxy.port')) {
            $options[AbstractSoapClientBase::WSDL_PROXY_PORT] = $this->container->getParameter('proxy.port');
        }
        if ($this->container->getParameter('proxy.login')) {
            $options[AbstractSoapClientBase::WSDL_PROXY_LOGIN] = $this->container->getParameter('proxy.login');
        }
        if ($this->container->getParameter('proxy.password')) {
            $options[AbstractSoapClientBase::WSDL_PROXY_PASSWORD] = $this->container->getParameter('proxy.password');
        }
        // create service
        $service = new ServiceDecorator($inspector->getServicesOperation($operationName)->getReflection()->getDeclaringClass()->newInstanceArgs([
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
        // call operation
        call_user_func_array([
            $service,
            $operationName,
        ], $parameters);
        return $service;
    }
}
