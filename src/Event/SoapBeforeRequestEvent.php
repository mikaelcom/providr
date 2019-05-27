<?php

namespace App\Event;

use App\Entity\WsdlPackage;
use DateTime;
use DateTimeZone;
use Symfony\Component\EventDispatcher\Event;

class SoapBeforeRequestEvent extends Event
{
    const NAME = 'soap.request.before';
    /**
     * @var string
     */
    protected $esDocumentId;
    /**
     * @var WsdlPackage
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
     * @var DateTime
     */
    protected $sentAt;

    /**
     * @param string      $esDocumentId
     * @param WsdlPackage $package
     * @param string      $serviceName
     * @param string      $operationName
     * @param array       $soapOptions
     * @param array       $soapHeaders
     * @param array       $httpHeaders
     * @param array       $soapParameters
     *
     * @throws \Exception
     */
    public function __construct($esDocumentId, WsdlPackage $package, $serviceName, $operationName, array $soapOptions, array $soapHeaders, array $httpHeaders, array $soapParameters)
    {
        $dateTime = new DateTime();
        $dateTime->setTimezone(new DateTimeZone(date_default_timezone_get()));
        $this->setEsDocumentId($esDocumentId)
            ->setPackage($package)
            ->setServiceName($serviceName)
            ->setOperationName($operationName)
            ->setSoapOptions($soapOptions)
            ->setSoapHeaders($soapHeaders)
            ->setHttpHeaders($httpHeaders)
            ->setSoapParameters($soapParameters)
            ->setSentAt($dateTime);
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
     *
     * @return SoapBeforeRequestEvent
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
     *
     * @return SoapBeforeRequestEvent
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
     *
     * @return SoapBeforeRequestEvent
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
     *
     * @return SoapBeforeRequestEvent
     */
    public function setOperationName($operationName)
    {
        $this->operationName = $operationName;

        return $this;
    }

    /**
     * @return array $soapOptions
     */
    public function getSoapOptions()
    {
        return $this->soapOptions;
    }

    /**
     * @param array $soapOptions
     *
     * @return SoapBeforeRequestEvent
     */
    public function setSoapOptions(array $soapOptions)
    {
        $this->soapOptions = $soapOptions;

        return $this;
    }

    /**
     * @return array $soapHeaders
     */
    public function getSoapHeaders()
    {
        return $this->soapHeaders;
    }

    /**
     * @param array $soapHeaders
     *
     * @return SoapBeforeRequestEvent
     */
    public function setSoapHeaders(array $soapHeaders)
    {
        $this->soapHeaders = $soapHeaders;

        return $this;
    }

    /**
     * @return array $httpHeaders
     */
    public function getHttpHeaders()
    {
        return $this->httpHeaders;
    }

    /**
     * @param array $httpHeaders
     *
     * @return SoapBeforeRequestEvent
     */
    public function setHttpHeaders(array $httpHeaders)
    {
        $this->httpHeaders = $httpHeaders;

        return $this;
    }

    /**
     * @return array $soapParameters
     */
    public function getSoapParameters()
    {
        return $this->soapParameters;
    }

    /**
     * @param array $soapParameters
     *
     * @return SoapBeforeRequestEvent
     */
    public function setSoapParameters(array $soapParameters)
    {
        $this->soapParameters = $soapParameters;

        return $this;
    }

    /**
     * @return DateTime $sentAt
     */
    public function getSentAt()
    {
        return $this->sentAt;
    }

    /**
     * @param DateTime $sentAt
     *
     * @return SoapBeforeRequestEvent
     */
    public function setSentAt(DateTime $sentAt)
    {
        $this->sentAt = $sentAt;

        return $this;
    }
}
