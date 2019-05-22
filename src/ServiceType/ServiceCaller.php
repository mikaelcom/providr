<?php

namespace App\ServiceType;

use App\Form\DataToStructMapper;
use App\Entity\WsdlPackage;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use WsdlToPhp\PackageBase\AbstractSoapClientBase;
use WsdlToPhp\PackageGenerator\ConfigurationReader\GeneratorOptions;
use Psr\Container\ContainerInterface;
use App\Event\SoapBeforeRequestEvent;
use App\Event\SoapAfterRequestEvent;

class ServiceCaller
{
    /**
     * @var DataToStructMapper
     */
    protected $mapper;
    /**
     * @var EventDispatcherInterface
     */
    protected $eventDispatcher;

    public function __construct(
        DataToStructMapper $mapper,
        EventDispatcherInterface $eventDispatcher
    )
    {
        $this->mapper = $mapper;
        $this->eventDispatcher = $eventDispatcher;
    }

    /**
     * @param WsdlPackage $wsdlPackage
     * @param string      $operationName
     * @param array       $formData
     *
     * @return ServiceDecorator
     *
     * @throws \Exception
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
            AbstractSoapClientBase::WSDL_URL => $this->mapper->getInspector()->getWsdlPackageFile()->getPackageFile()->getWsdlVersionFile()->getWsdlPath(),
            AbstractSoapClientBase::WSDL_TRACE => true,
            AbstractSoapClientBase::WSDL_LOGIN => $wsdlPackage->getOptionValue(GeneratorOptions::BASIC_LOGIN),
            AbstractSoapClientBase::WSDL_PASSWORD => $wsdlPackage->getOptionValue(GeneratorOptions::BASIC_PASSWORD),
        ];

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
        $this->eventDispatcher->dispatch(SoapBeforeRequestEvent::NAME, new SoapBeforeRequestEvent($esRequestId, $wsdlPackage, $serviceClass->getName(), $operationName, [], $soapHeadersData, [], $parametersData));

        // call operation
        call_user_func_array([
            $service,
            $operationName,
        ], $parameters);

        // send event after request
        $this->eventDispatcher->dispatch(SoapAfterRequestEvent::NAME, new SoapAfterRequestEvent($esRequestId, $service));

        return $service;
    }
}
