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
     * @param string|number $esDocumentId
     * @param ServiceDecorator $service
     */
    public function __construct($esDocumentId, ServiceDecorator $service)
    {
        $this->setEsDocumentId($esDocumentId)->setService($service);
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
     * @return SoapResponseEvent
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
     * @return SoapResponseEvent
     */
    public function setService(ServiceDecorator$service)
    {
        $this->service = $service;
        return $this;
    }
}
