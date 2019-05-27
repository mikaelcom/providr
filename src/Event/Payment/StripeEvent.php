<?php

namespace App\Event\Payment;

use Stripe\Event as EventStripe;
use App\Payment\Stripe\StripeManager;
use App\Payment\Stripe\StripePayment;
use App\Entity\UpgradePlan;

class StripeEvent extends AbstractPaymentEvent
{
    /**
     * @var string
     */
    const INVOICE_TITLE = 'Stripe invoice';
    /**
     * Symfony event.
     *
     * @var string
     */
    const NAME = 'stripe.event';
    /**
     * Stripe event type for an invoice payment.
     *
     * @var string
     */
    const STRIPE_INVOICE_PAYMENT_SUCCEEDED = 'invoice.payment_succeeded';
    /**
     * Strip event for a created invoice.
     *
     * @var string
     */
    const STRIPE_INVOICE_CREATED = 'invoice.created';
    /**
     * Strip event for a charged.
     *
     * @var string
     */
    const STRIPE_CHARGE_SUCCEEDED = 'charge.succeeded';
    /**
     * Strip event for a customer subscription created.
     *
     * @var string
     */
    const STRIPE_CUSTOMER_SUBSCRIPTION_CREATED = 'customer.subscription.created';
    /**
     * Strip event for a customer subscription deleted.
     *
     * @var string
     */
    const STRIPE_CUSTOMER_SUBSCRIPTION_DELETED = 'customer.subscription.deleted';
    /**
     * @var EventStripe
     */
    private $event;

    /**
     * @param EventStripe $event
     */
    public function __construct(EventStripe $event)
    {
        $this->event = $event;
    }

    /**
     * @return string
     */
    public function getType()
    {
        return $this->event->type;
    }

    /**
     * @return string
     */
    public function getCustomerId()
    {
        return $this->event->data->object->customer;
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Event\Payment\AbstractPaymentEvent::getAmount()
     */
    public function getAmount()
    {
        $amount = 0;
        switch ($this->getType()) {
            case self::STRIPE_INVOICE_PAYMENT_SUCCEEDED:
            case self::STRIPE_INVOICE_CREATED:
                $amount = $this->event->data->object->amount_due;
                break;
            case self::STRIPE_CHARGE_SUCCEEDED:
                $amount = $this->event->data->object->amount;
                break;
        }

        return $amount;
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Event\Payment\AbstractPaymentEvent::getPlan()
     */
    public function getPlan()
    {
        $plan = null;
        switch ($this->getType()) {
            case self::STRIPE_INVOICE_PAYMENT_SUCCEEDED:
            case self::STRIPE_INVOICE_CREATED:
                $lines = $this->event->data->object->lines->data;
                if (is_array($lines)) {
                    foreach ($lines as $line) {
                        if ('subscription' === $line->type) {
                            $plan = $line->plan->id;
                            break;
                        }
                    }
                }
                break;
            case self::STRIPE_CUSTOMER_SUBSCRIPTION_CREATED:
            case self::STRIPE_CUSTOMER_SUBSCRIPTION_DELETED:
                $plan = $this->event->data->object->plan->id;
                break;
        }
        switch ($plan) {
            case StripePayment::MONTHLY_PAID_PRIVATE_PLAN:
            case StripePayment::YEARLY_PAID_PRIVATE_PLAN:
                $plan = UpgradePlan::PLAN_PRIVATE;
                break;
        }

        return $plan;
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Event\Payment\AbstractPaymentEvent::getUserIdentificationFields()
     */
    public function getUserIdentificationFields()
    {
        return [
            'stripeCustomerId' => $this->getCustomerId(),
        ];
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Event\Payment\AbstractPaymentEvent::getInvoiceIdentificationFields()
     */
    public function getInvoiceIdentificationFields()
    {
        return [
            'token' => $this->getInvoiceToken(),
            'paymentMethod' => StripeManager::METHOD,
        ];
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Event\Payment\AbstractPaymentEvent::isPaid()
     */
    public function isPaid()
    {
        $paid = false;
        switch ($this->getType()) {
            case self::STRIPE_INVOICE_PAYMENT_SUCCEEDED:
                $paid = (bool) $this->event->data->object->paid;
                break;
            case self::STRIPE_CHARGE_SUCCEEDED:
                $paid = (bool) $this->event->data->object->paid && !(bool) $this->event->data->object->refunded && 'succeeded' === $this->event->data->object->status;
                break;
        }

        return $paid;
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Event\Payment\AbstractPaymentEvent::getInvoiceToken()
     */
    public function getInvoiceToken()
    {
        $token = null;
        switch ($this->getType()) {
            case self::STRIPE_INVOICE_CREATED:
            case self::STRIPE_INVOICE_PAYMENT_SUCCEEDED:
                $token = $this->event->data->object->id;
                break;
        }

        return $token;
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Event\Payment\AbstractPaymentEvent::getInvoiceTitle()
     */
    public function getInvoiceTitle()
    {
        return self::INVOICE_TITLE;
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Event\Payment\AbstractPaymentEvent::getMethod()
     */
    public function getMethod()
    {
        return StripeManager::METHOD;
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Event\Payment\AbstractPaymentEvent::getSubscriptionToken()
     */
    public function getSubscriptionToken()
    {
        $token = null;
        switch ($this->getType()) {
            case self::STRIPE_CUSTOMER_SUBSCRIPTION_CREATED:
                $token = $this->event->data->object->id;
                break;
            case self::STRIPE_INVOICE_PAYMENT_SUCCEEDED:
                $token = $this->event->data->object->subscription;
                break;
        }

        return $token;
    }
}
