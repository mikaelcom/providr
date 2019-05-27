<?php

namespace App\EventListener;

use App\Event\SoapBeforeRequestEvent;
use App\Elastic\Type;
use App\Event\SoapAfterRequestEvent;
use DateTime;

class SoapRequestListener
{
    /**
     * @var Type
     */
    protected $type;

    /**
     * @param Type $type
     */
    public function __construct(Type $type)
    {
        $this->type = $type;
    }

    /**
     * @param SoapBeforeRequestEvent $event
     *
     * @throws \Exception
     */
    public function onBeforeSendRequest(SoapBeforeRequestEvent $event)
    {
        $this->type->add([
            'userId' => $event->getPackage()->getWsdlVersion()->getWsdl()->getUser()->getId(),
            'wsdlId' => $event->getPackage()->getWsdlVersion()->getWsdl()->getId(),
            'versionId' => $event->getPackage()->getWsdlVersion()->getId(),
            'packageId' => $event->getPackage()->getId(),
            'serviceName' => $event->getServiceName(),
            'operationName' => $event->getOperationName(),
            'soapOptions' => $event->getSoapOptions(),
            'soapHeaders' => $event->getSoapHeaders(),
            'httpHeaders' => $event->getHttpHeaders(),
            'soapParameters' => $event->getSoapParameters(),
            '@sentAt' => $event->getSentAt()->format(DateTime::ISO8601),
        ], $event->getEsDocumentId());
    }

    /**
     * @param SoapAfterRequestEvent $event
     */
    public function onAfterSendRequest(SoapAfterRequestEvent $event)
    {
        $this->type->update($event->getEsDocumentId(), [
            'xmlRequest' => $event->getService()->getLastRequest(),
            'xmlResponse' => $event->getService()->getLastResponse(),
            'headersRequest' => $event->getService()->getLastRequestHeaders(true),
            'headersResponse' => $event->getService()->getLastResponseHeaders(true),
            'onError' => $event->getOnError(),
            '@receivedAt' => $event->getReceivedAt()->format(DateTime::ISO8601),
        ]);
    }
}
