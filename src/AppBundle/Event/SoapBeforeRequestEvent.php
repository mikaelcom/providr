<?php

namespace AppBundle\Event;

use AppBundle\Entity\WsdlPackage;
use Symfony\Component\EventDispatcher\Event;

class SoapBeforeRequestEvent extends Event
{
    const NAME = 'soap.request.before';
    /**
     * @var string
     */
    protected $esDocumentId;
    /**
     * @var WsdlPackage $package
     */
    protected $package;
    /**
     * @var string
     */
    protected $serviceName;
    /**
     * @var string
     */
    protected $operationName;
    /**
     * @var array
     */
    protected $soapOptions;
    /**
     * @var array
     */
    protected $soapHeaders;
    /**
     * @var array
     */
    protected $httpHeaders;
    /**
     * @var array
     */
    protected $soapParameters;
    /**
     * @param string $esDocumentId
     * @param WsdlPackage $package
     * @param string $serviceName
     * @param string $operationName
     * @param array $soapOptions
     * @param array $soapHeaders
     * @param array $httpHeaders
     * @param array $soapParameters
     */
    public function __construct($esDocumentId, WsdlPackage $package, $serviceName, $operationName, array $soapOptions, array $soapHeaders, array $httpHeaders, array $soapParameters)
    {
        $this
            ->setEsDocumentId($esDocumentId)
            ->setPackage($package)
            ->setServiceName($serviceName)
            ->setOperationName($operationName)
            ->setSoapOptions($soapOptions)
            ->setSoapHeaders($soapHeaders)
            ->setHttpHeaders($httpHeaders)
            ->setSoapParameters($soapParameters);
    }
    /**
     * @return the $esDocumentId
     */
    public function getEsDocumentId()
    {
        return $this->esDocumentId;
    }
    /**
     * @param string $esDocumentId
     * @return
     */
    public function setEsDocumentId($esDocumentId)
    {
        $this->esDocumentId = $esDocumentId;
        return $this;
    }
    /**
     * @return WsdlPackage
     */
    public function getPackage()
    {
        return $this->package;
    }
    /**
     * @param WsdlPackage $package
     * @return
     */
    public function setPackage(WsdlPackage $package)
    {
        $this->package = $package;
        return $this;
    }
    /**
     * @return the $serviceName
     */
    public function getServiceName()
    {
        return $this->serviceName;
    }
    /**
     * @param string $serviceName
     * @return
     */
    public function setServiceName($serviceName)
    {
        $this->serviceName = $serviceName;
        return $this;
    }
    /**
     * @return the $operationName
     */
    public function getOperationName()
    {
        return $this->operationName;
    }
    /**
     * @param string $operationName
     * @return
     */
    public function setOperationName($operationName)
    {
        $this->operationName = $operationName;
        return $this;
    }
    /**
     * @return the $soapOptions
     */
    public function getSoapOptions()
    {
        return $this->soapOptions;
    }
    /**
     * @param array $soapOptions
     * @return
     */
    public function setSoapOptions(array $soapOptions)
    {
        $this->soapOptions = $soapOptions;
        return $this;
    }
    /**
     * @return the $soapHeaders
     */
    public function getSoapHeaders()
    {
        return $this->soapHeaders;
    }
    /**
     * @param array $soapHeaders
     * @return
     */
    public function setSoapHeaders(array $soapHeaders)
    {
        $this->soapHeaders = $soapHeaders;
        return $this;
    }
    /**
     * @return the $httpHeaders
     */
    public function getHttpHeaders()
    {
        return $this->httpHeaders;
    }
    /**
     * @param array $httpHeaders
     * @return
     */
    public function setHttpHeaders(array $httpHeaders)
    {
        $this->httpHeaders = $httpHeaders;
        return $this;
    }
    /**
     * @return the $soapParameters
     */
    public function getSoapParameters()
    {
        return $this->soapParameters;
    }
    /**
     * @param array $soapParameters
     * @return
     */
    public function setSoapParameters(array $soapParameters)
    {
        $this->soapParameters = $soapParameters;
        return $this;
    }
}
