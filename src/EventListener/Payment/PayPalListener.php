<?php

namespace App\EventListener\Payment;

use App\Event\Payment\PayPalEvent;
use App\Entity\User;
use App\Entity\Invoice;

class PayPalListener extends PaymentListener
{
    /**
     * @param PayPalEvent $event
     *
     * @return |null |null |null
     */
    public function onPayPalEvent(PayPalEvent $event)
    {
        $type = $event->getType();
        $pieces = explode('_', ucwords($type, '_'));
        array_unshift($pieces, 'onPayPalEvent');
        $method = implode('', $pieces);
        if (method_exists($this, $method) && $event->isPayPalIpnEventForProvidrPayment()) {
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
        $this->getLogger()->warning(sprintf('PayPal event not handled details: %s', print_r($event, true)));

        return null;
    }

    /**
     * https://developer.paypal.com/webapps/developer/docs/classic/ipn/integration-guide/IPNandPDTVariables/#ipn-transaction-types
     * Monthly subscription paid for Website Payments Pro, Reference transactions, or Billing Agreement payments.
     *
     * @param PayPalEvent $event
     */
    protected function onPayPalEventMerchPmt(PayPalEvent $event)
    {
        $this->dispatchPlanSubscribed($event);
        $this->dispatchInvoicePaid($event);
    }

    /**
     * https://developer.paypal.com/webapps/developer/docs/classic/ipn/integration-guide/IPNandPDTVariables/#ipn-transaction-types
     * Monthly subscription paid for Website Payments Pro, Reference transactions, or Billing Agreement payments.
     *
     * @param PayPalEvent $event
     */
    protected function onPayPalEventRecurringPayment(PayPalEvent $event)
    {
        $this->dispatchPlanSubscribed($event);
        $this->dispatchInvoicePaid($event);
    }

    /**
     * https://developer.paypal.com/webapps/developer/docs/classic/ipn/integration-guide/IPNandPDTVariables/#ipn-transaction-types
     * Monthly subscription paid for Website Payments Pro, Reference transactions, or Billing Agreement payments.
     *
     * @param PayPalEvent $event
     */
    protected function onPayPalEventRecurringPaymentProfileCreated(PayPalEvent $event)
    {
        $this->dispatchPlanSubscribed($event);
        $this->dispatchInvoicePaid($event);
    }

    /**
     * https://developer.paypal.com/webapps/developer/docs/classic/ipn/integration-guide/IPNandPDTVariables/#ipn-transaction-types
     *    Payment received for a single item; source is Express Checkout.
     *
     * @param PayPalEvent $event
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    protected function onPayPalEventExpressCheckout(PayPalEvent $event)
    {
        // if the event concerns a subscription, we have to hack the event in order to conserve a generic behaviour in the PaymentListener methods,
        // this is why if the payment is paid and the plan is defined and the payPalPaymentToken is defined and match an invoice
        // (previously created during the subscription process), then we can be confident and establish that this completed payment concerns the subscription,
        // so we can define the subscription token with the subscription token stored in the user account
        if ($event->isPaid() && !empty($paymentToken = $event->getPaymentToken()) && !empty($plan = $event->getPlan())) {
            $user = $this->getUserRepository()->findOneByPayPalCustomerId($event->getCustomerId());
            if ($user instanceof User && $user->getBillingPlanToken()) {
                // ensure invoice exists as it should have been created during the subscription process
                $invoice = $this->getInvoiceRepository()->findOneBy([
                    'user' => $user,
                    'payPalToken' => $paymentToken,
                    'plan' => $plan,
                ]);
                if ($invoice instanceof Invoice) {
                    $event->setSubscriptionToken($user->getBillingPlanToken());
                }
            }
        }
        $this->dispatchPlanSubscribed($event);
        $this->dispatchInvoicePaid($event);
    }
}
