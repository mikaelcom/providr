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
     * @param string|number $esDocumentId
     * @param ServiceDecorator $service
     */
    public function __construct($esDocumentId, ServiceDecorator $service)
    {
        $dateTime = new \DateTime();
        $dateTime->setTimezone(new \DateTimeZone(date_default_timezone_get()));
        $this->setEsDocumentId($esDocumentId)->setService($service)->setReceivedAt($dateTime);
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
     * @return
     */
    public function setReceivedAt(\DateTime $receivedAt)
    {
        $this->receivedAt = $receivedAt;
        return $this;
    }
}
