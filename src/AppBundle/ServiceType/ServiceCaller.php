<?php

namespace AppBundle\ServiceType;

use AppBundle\Form\DataToStructMapper;
use AppBundle\Entity\WsdlPackage;
use WsdlToPhp\PackageBase\AbstractSoapClientBase;
use WsdlToPhp\PackageGenerator\ConfigurationReader\GeneratorOptions;

class ServiceCaller
{
    /**
     * @var DataToStructMapper
     */
    protected $mapper;
    /**
     * @param DataToStructMapper $mapper
     */
    public function __construct(DataToStructMapper $mapper)
    {
        $this->mapper = $mapper;
    }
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
                $soapHeaders[$soapHeaderName] = $this->mapper->transformData($wsdlPackage, sprintf('setSoapHeader%s', ucfirst($soapHeaderName)), $soapHeaders);
            }
        }
        // options
        $options = [
            AbstractSoapClientBase::WSDL_URL => $wsdlPackage->getWsdlVersion()->getUri() ?? $wsdlPackage->getWsdlVersion()->getFile(),
            AbstractSoapClientBase::WSDL_TRACE => true,
            AbstractSoapClientBase::WSDL_LOGIN => $wsdlPackage->getOptionValue(GeneratorOptions::BASIC_LOGIN),
            AbstractSoapClientBase::WSDL_PASSWORD => $wsdlPackage->getOptionValue(GeneratorOptions::BASIC_PASSWORD),
        ];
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
