<?php

namespace App\EventListener\Payment;

use App\Event\Payment\AbstractPaymentEvent;
use App\EventListener\AbstractListener;

class AbstractPaymentListener extends AbstractListener
{
    /**
     * @param string $message
     */
    protected function logDebug($message)
    {
        $this->getLogger()->info($message);
    }

    protected function dispatchInvoiceCreated(AbstractPaymentEvent $event)
    {
        $this->dispatchEvent(AbstractPaymentEvent::NAME_INVOICE_CREATED, $event);
    }

    protected function dispatchInvoicePaid(AbstractPaymentEvent $event)
    {
        $this->dispatchEvent(AbstractPaymentEvent::NAME_INVOICE_PAID, $event);
    }

    protected function dispatchInvoiceUnpaid(AbstractPaymentEvent $event)
    {
        $this->dispatchEvent(AbstractPaymentEvent::NAME_INVOICE_UNPAID, $event);
    }

    protected function dispatchPlanSubscribed(AbstractPaymentEvent $event)
    {
        $this->dispatchEvent(AbstractPaymentEvent::NAME_SUBSCRIPTION_CREATED, $event);
    }

    protected function dispatchPlanUnsubscribed(AbstractPaymentEvent $event)
    {
        $this->dispatchEvent(AbstractPaymentEvent::NAME_SUBSCRIPTION_DELETED, $event);
    }
}
