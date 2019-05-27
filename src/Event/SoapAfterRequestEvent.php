<?php

namespace App\Event;

use DateTime;
use DateTimeZone;
use SoapFault;
use Symfony\Component\EventDispatcher\Event;
use App\ServiceType\ServiceDecorator;

class SoapAfterRequestEvent extends Event
{
    const NAME = 'soap.request.after';
    /**
     * @var string|number
     */
    protected $esDocumentId;
    /**
     * @var ServiceDecorator
     */
    protected $service;
    /**
     * @var DateTime
     */
    protected $receivedAt;
    /**
     * @var bool
     */
    protected $onError;

    /**
     * @param string|number    $esDocumentId
     * @param ServiceDecorator $service
     *
     * @throws \Exception
     */
    public function __construct($esDocumentId, ServiceDecorator $service)
    {
        $dateTime = new DateTime();
        $dateTime->setTimezone(new DateTimeZone(date_default_timezone_get()));
        $this->setEsDocumentId($esDocumentId)->setService($service)->setReceivedAt($dateTime)->setOnError($service->getError() instanceof SoapFault);
    }

    /**
     * @return the $esDocumentId
     */
    public function getEsDocumentId()
    {
        return $this->esDocumentId;
    }

    /**
     * @param $esDocumentId
     *
     * @return SoapAfterRequestEvent
     */
    public function setEsDocumentId($esDocumentId)
    {
        $this->esDocumentId = $esDocumentId;

        return $this;
    }

    /**
     * @return ServiceDecorator $service
     */
    public function getService()
    {
        return $this->service;
    }

    /**
     * @param ServiceDecorator $service
     *
     * @return SoapAfterRequestEvent
     */
    public function setService(ServiceDecorator $service)
    {
        $this->service = $service;

        return $this;
    }

    /**
     * @return DateTime $receivedAt
     */
    public function getReceivedAt()
    {
        return $this->receivedAt;
    }

    /**
     * @param DateTime $receivedAt
     *
     * @return SoapAfterRequestEvent
     */
    public function setReceivedAt(DateTime $receivedAt)
    {
        $this->receivedAt = $receivedAt;

        return $this;
    }

    /**
     * @return bool $onError
     */
    public function getOnError()
    {
        return $this->onError;
    }

    /**
     * @param bool $onError
     *
     * @return SoapAfterRequestEvent
     */
    public function setOnError($onError)
    {
        $this->onError = $onError;

        return $this;
    }
}
