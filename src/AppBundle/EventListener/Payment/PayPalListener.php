<?php

namespace AppBundle\EventListener\Payment;

use AppBundle\Event\Payment\PayPalEvent;

class PayPalListener extends PaymentListener
{
    /**
     * @param PayPalEvent $event
     */
    public function onPayPalEvent(PayPalEvent $event)
    {
        $type = $event->getType();
        $pieces = explode('_', ucwords($type, '_'));
        array_unshift($pieces, 'onPayPalEvent');
        $method = implode('', $pieces);
        if (method_exists($this, $method)) {
            $this->logDebug(sprintf('PayPal Payment: event handled "%s" with method "%s"', $type, $method));
            return $this->$method($event);
        } else {
            $this->logDebug(sprintf('PayPal Payment: event not handled "%s", calling onPayPalEventUnHandledEvent', $type));
            $this->onPayPalEventUnHandledEvent($event);
        }
        return null;
    }
    /**
     * @param PayPalEvent $event
     */
    protected function onPayPalEventUnHandledEvent(PayPalEvent $event)
    {
        $this->getLogger()->warn(sprintf('PayPal event not handled details: %s', print_r($event, true)));
        return null;
    }
    /**
     * https://developer.paypal.com/webapps/developer/docs/classic/ipn/integration-guide/IPNandPDTVariables/#ipn-transaction-types
     * Monthly subscription paid for Website Payments Pro, Reference transactions, or Billing Agreement payments
     * @param PayPalEvent $event
     */
    protected function onPayPalEventMerchPmt(PayPalEvent $event)
    {
        $this->dispatchPlanSubscribed($event);
        $this->dispatchInvoicePaid($event);
    }
    /**
     * https://developer.paypal.com/webapps/developer/docs/classic/ipn/integration-guide/IPNandPDTVariables/#ipn-transaction-types
     * 	Payment received for a single item; source is Express Checkout
     * @param PayPalEvent $event
     */
    protected function onPayPalEventExpressCheckout(PayPalEvent $event)
    {
        $this->dispatchPlanSubscribed($event);
        $this->dispatchInvoicePaid($event);
    }
}
