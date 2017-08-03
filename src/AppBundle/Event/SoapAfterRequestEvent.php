<?php

namespace AppBundle\Event;

use Symfony\Component\EventDispatcher\Event;
use AppBundle\ServiceType\ServiceDecorator;

class SoapAfterRequestEvent extends Event
{
    const NAME = 'soap.request.after';
    /**
     * @var string|number $esDocumentId
     */
    protected $esDocumentId;
    /**
     * @var ServiceDecorator $service
     */
    protected $service;
    /**
     * @var \DateTime
     */
    protected $receivedAt;
    /**
     * @var bool
     */
    protected $onError;
    /**
     * @param string|number $esDocumentId
     * @param ServiceDecorator $service
     */
    public function __construct($esDocumentId, ServiceDecorator $service)
    {
        $dateTime = new \DateTime();
        $dateTime->setTimezone(new \DateTimeZone(date_default_timezone_get()));
        $this->setEsDocumentId($esDocumentId)->setService($service)->setReceivedAt($dateTime)->setOnError($service->getError() instanceof \SoapFault);
    }
    /**
     * @return the $esDocumentId
     */
    public function getEsDocumentId()
    {
        return $this->esDocumentId;
    }
    /**
     * @param EsDocument $esDocument
     * @return SoapAfterRequestEvent
     */
    public function setEsDocumentId($esDocumentId)
    {
        $this->esDocumentId = $esDocumentId;
        return $this;
    }
    /**
     * @return the $service
     */
    public function getService()
    {
        return $this->service;
    }
    /**
     * @param ServiceDecorator $service
     * @return SoapAfterRequestEvent
     */
    public function setService(ServiceDecorator $service)
    {
        $this->service = $service;
        return $this;
    }
    /**
     * @return the $receivedAt
     */
    public function getReceivedAt()
    {
        return $this->receivedAt;
    }
    /**
     * @param \DateTime $receivedAt
     * @return SoapAfterRequestEvent
     */
    public function setReceivedAt(\DateTime $receivedAt)
    {
        $this->receivedAt = $receivedAt;
        return $this;
    }
    /**
     * @return the $onError
     */
    public function getOnError()
    {
        return $this->onError;
    }
    /**
     * @param boolean $onError
     * @return SoapAfterRequestEvent
     */
    public function setOnError($onError)
    {
        $this->onError = $onError;
        return $this;
    }
}
