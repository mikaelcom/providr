<?php

namespace AppBundle\Event;

use WsdlToPhp\PackageBase\AbstractSoapClientBase;
use Symfony\Component\EventDispatcher\Event;

class SoapAfterRequestEvent extends Event
{
    const NAME = 'soap.request.after';
    /**
     * @var string|number $esDocumentId
     */
    protected $esDocumentId;
    /**
     * @var AbstractSoapClientBase $service
     */
    protected $service;
    /**
     * @param string|number $esDocumentId
     * @param AbstractSoapClientBase $service
     */
    public function __construct($esDocumentId, AbstractSoapClientBase $service)
    {
        $this->setEsDocumentId($esDocumentId)->setService($service);
    }
    /**
     * @return the $esDocumentId
     */
    public function getEsDocumentId()
    {
        return $this->esDocument;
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
     * @param AbstractSoapClientBase $service
     * @return SoapResponseEvent
     */
    public function setService(AbstractSoapClientBase $service)
    {
        $this->service = $service;
        return $this;
    }
}
