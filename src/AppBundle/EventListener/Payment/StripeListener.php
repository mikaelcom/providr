<?php

namespace AppBundle\EventListener\Payment;

use AppBundle\Event\Payment\StripeEvent;

class StripeListener extends PaymentListener
{
    /**
     * @param StripeEvent $event
     */
    public function onStripeEvent(StripeEvent $event)
    {
        $type = str_replace('_', '.', $event->getType());
        $pieces = explode('.', ucwords($type, '.'));
        array_unshift($pieces, 'onStripeEvent');
        $method = implode('', $pieces);
        if (method_exists($this, $method)) {
            $this->logDebug(sprintf('Stripe Payment: event handled "%s" with method "%s"', $type, $method));
            return $this->$method($event);
        } else {
            $this->logDebug(sprintf('Stripe Payment: event not handled "%s", calling onStripeEventUnHandledEvent', $type));
            $this->onStripeEventUnHandledEvent($event);
        }
        return null;
    }
    /**
     * @param StripeEvent $event
     */
    protected function onStripeEventUnHandledEvent(StripeEvent $event)
    {
        return null;
    }
    /**
     * https://stripe.com/docs/api#event_types-charge.succeeded
     * Occurs whenever a new charge is created and is successful.
     * @param StripeEvent $event
     */
    protected function onStripeEventChargeSucceeded(StripeEvent $event)
    {
        return $this->onStripeEventUnHandledEvent($event);
    }
    /**
     * https://stripe.com/docs/api#event_types-charge.failed
     * Occurs whenever a failed charge attempt occurs.
     * @param StripeEvent $event
     */
    protected function onStripeEventChargeFailed(StripeEvent $event)
    {
        return $this->onStripeEventUnHandledEvent($event);
    }
    /**
     * https://stripe.com/docs/api#event_types-customer.subscription.created
     * Occurs whenever a customer with no subscription is signed up for a plan.
     * @param StripeEvent $event
     */
    protected function onStripeEventCustomerSubscriptionCreated(StripeEvent $event)
    {
        $this->dispatchPlanSubscribed($event);
    }
    /**
     * https://stripe.com/docs/api#event_types-customer.subscription.deleted
     * Occurs whenever a customer ends their subscription.
     * @param StripeEvent $event
     */
    protected function onStripeEventCustomerSubscriptionDeleted(StripeEvent $event)
    {
        $this->dispatchPlanUnsubscribed($event);
    }
    /**
     * https://stripe.com/docs/api#event_types-customer.subscription.updated
     * Occurs whenever a subscription changes. Examples would include switching from one plan to another, or switching status from trial to active.
     * @param StripeEvent $event
     */
    protected function onStripeEventCustomerSubscriptionUpdated(StripeEvent $event)
    {
        return $this->onStripeEventUnHandledEvent($event);
    }
    /**
     * https://stripe.com/docs/api#event_types-ping
     * May be sent by Stripe at any time to see if a provided webhook URL is working.
     * @param StripeEvent $event
     */
    protected function onStripeEventPing(StripeEvent $event)
    {
        return $this->onStripeEventUnHandledEvent($event);
    }
    /**
     * https://stripe.com/docs/api#event_types-customer.source.deleted
     * Occurs whenever a source is removed from a customer.
     * @param StripeEvent $event
     */
    protected function onStripeEventCustomerSourceDeleted(StripeEvent $event)
    {
        return $this->onStripeEventUnHandledEvent($event);
    }
    /**
     * https://stripe.com/docs/api#event_types-customer.deleted
     * Occurs whenever a customer is deleted.
     * @param StripeEvent $event
     */
    protected function onStripeEventCustomerDeleted(StripeEvent $event)
    {
        return $this->onStripeEventUnHandledEvent($event);
    }
    /**
     * https://stripe.com/docs/api#event_types-invoice.payment_succeeded
     * Occurs whenever an invoice attempts to be paid, and the payment succeeds.
     * @param StripeEvent $event
     */
    protected function onStripeEventInvoicePaymentSucceeded(StripeEvent $event)
    {
        $this->dispatchInvoicePaid($event);
    }
    /**
     * https://stripe.com/docs/api#event_types-invoice.payment_failed
     * Occurs whenever an invoice attempts to be paid, and the payment fails.
     * This can occur either due to a declined payment, or because the customer has no active card.
     * A particular case of note is that if a customer with no active card reaches the end of its free trial, an invoice.payment_failed notification will occur.
     * @param StripeEvent $event
     */
    protected function onStripeEventInvoicePaymentFailed(StripeEvent $event)
    {
        $this->dispatchInvoiceUnpaid($event);
    }
    /**
     * https://stripe.com/docs/api#event_types-invoice.created
     * Occurs whenever a new invoice is created.
     * If you are using webhooks, Stripe will wait one hour after they have all succeeded to attempt to pay the invoice;
     * the only exception here is on the first invoice, which gets created and paid immediately when you subscribe a customer to a plan.
     * If your webhooks do not all respond successfully, Stripe will continue retrying the webhooks every hour and will not attempt to pay the invoice.
     * After 3 days, Stripe will attempt to pay the invoice regardless of whether or not your webhooks have succeeded. See how to respond to a webhook.
     * @param StripeEvent $event
     */
    protected function onStripeEventInvoiceCreated(StripeEvent $event)
    {
        $this->dispatchInvoiceCreated($event);
    }
}
