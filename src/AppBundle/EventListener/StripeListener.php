<?php

namespace AppBundle\EventListener;

use AppBundle\Event\StripeEvent;

class StripeListener extends AbstractListener
{
    /**
     * @param StripeEvent $event
     */
    public function onStripeEvent(StripeEvent $event)
    {
        $pieces = explode('.', ucwords($event->event->type, '.'));
        array_unshift($pieces, 'on');
        $method = implode('', $pieces);
        if (method_exists($this, $method)) {
            return $this->$method($event);
        } else {
            $this->onUnHandledEvent($event);
        }
        return null;
    }
    /**
     * @param StripeEvent $event
     */
    protected function onUnHandledEvent(StripeEvent $event)
    {
    }
    /**
     * https://stripe.com/docs/api#event_types-charge.succeeded
     * Occurs whenever a new charge is created and is successful.
     * @param StripeEvent $event
     */
    protected function onChargeSucceeded(StripeEvent $event)
    {
    }
    /**
     * https://stripe.com/docs/api#event_types-charge.failed
     * Occurs whenever a failed charge attempt occurs.
     * @param StripeEvent $event
     */
    protected function onChargeFailed(StripeEvent $event)
    {
    }
    /**
     * https://stripe.com/docs/api#event_types-customer.subscription.created
     * Occurs whenever a customer with no subscription is signed up for a plan.
     * @param StripeEvent $event
     */
    protected function onCustomerSubscriptionCreated(StripeEvent $event)
    {
    }
    /**
     * https://stripe.com/docs/api#event_types-customer.subscription.deleted
     * Occurs whenever a customer ends their subscription.
     * @param StripeEvent $event
     */
    protected function onCustomerSubscriptionDeleted(StripeEvent $event)
    {
    }
    /**
     * https://stripe.com/docs/api#event_types-customer.subscription.updated
     * Occurs whenever a subscription changes. Examples would include switching from one plan to another, or switching status from trial to active.
     * @param StripeEvent $event
     */
    protected function onCustomerSubscriptionUpdated(StripeEvent $event)
    {
    }
    /**
     * https://stripe.com/docs/api#event_types-ping
     * May be sent by Stripe at any time to see if a provided webhook URL is working.
     * @param StripeEvent $event
     */
    protected function onPing(StripeEvent $event)
    {
    }
    /**
     * https://stripe.com/docs/api#event_types-customer.source.deleted
     * Occurs whenever a source is removed from a customer.
     * @param StripeEvent $event
     */
    protected function onCustomerSourceDeleted(StripeEvent $event)
    {
    }
    /**
     * https://stripe.com/docs/api#event_types-customer.deleted
     * Occurs whenever a customer is deleted.
     * @param StripeEvent $event
     */
    protected function onCustomerDeleted(StripeEvent $event)
    {
    }
}
