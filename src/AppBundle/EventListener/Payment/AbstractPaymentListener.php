<?php

namespace AppBundle\EventListener\Payment;

use AppBundle\EventListener\AbstractListener;
use AppBundle\Event\Payment\AbstractPaymentEvent;

class AbstractPaymentListener extends AbstractListener
{
    /**
     * @param string $message
     */
    protected function logDebug($message)
    {
        $this->container->get('logger')->info($message);
    }
    /**
     * @param AbstractPaymentEvent $event
     */
    protected function dispatchInvoiceCreated(AbstractPaymentEvent $event)
    {
        $this->dispatchEvent(AbstractPaymentEvent::NAME_INVOICE_CREATED, $event);
    }
    /**
     * @param AbstractPaymentEvent $event
     */
    protected function dispatchInvoicePaid(AbstractPaymentEvent $event)
    {
        $this->dispatchEvent(AbstractPaymentEvent::NAME_INVOICE_PAID, $event);
    }
    /**
     * @param AbstractPaymentEvent $event
     */
    protected function dispatchInvoiceUnpaid(AbstractPaymentEvent $event)
    {
        $this->dispatchEvent(AbstractPaymentEvent::NAME_INVOICE_UNPAID, $event);
    }
    /**
     * @param AbstractPaymentEvent $event
     */
    protected function dispatchPlanSubscribed(AbstractPaymentEvent $event)
    {
        $this->dispatchEvent(AbstractPaymentEvent::NAME_SUBSCRIPTION_CREATED, $event);
    }
    /**
     * @param AbstractPaymentEvent $event
     */
    protected function dispatchPlanUnsubscribed(AbstractPaymentEvent $event)
    {
        $this->dispatchEvent(AbstractPaymentEvent::NAME_SUBSCRIPTION_DELETED, $event);
    }
}
