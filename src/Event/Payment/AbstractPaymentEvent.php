<?php

namespace App\Event\Payment;

use Symfony\Component\EventDispatcher\Event;

abstract class AbstractPaymentEvent extends Event
{
    const NAME_INVOICE_CREATED = 'payment.invoice.created';
    const NAME_INVOICE_PAID = 'payment.invoice.paid';
    const NAME_INVOICE_UNPAID = 'payment.invoice.unpaid';
    const NAME_SUBSCRIPTION_CREATED = 'payment.subscription.created';
    const NAME_SUBSCRIPTION_DELETED = 'payment.subscription.deleted';

    /**
     * @return string
     */
    abstract public function getMethod();

    /**
     * @return string
     */
    abstract public function getInvoiceTitle();

    /**
     * @return string
     */
    abstract public function getInvoiceToken();

    /**
     * @return int
     */
    abstract public function getAmount();

    /**
     * @return bool
     */
    abstract public function isPaid();

    /**
     * @return string
     */
    abstract public function getPlan();

    /**
     * @return string
     */
    abstract public function getSubscriptionToken();

    /**
     * @return array[id] => 2 or array[stripeCustomerId] => cus_9zyfQC4f3gkCgh
     */
    abstract public function getUserIdentificationFields();

    /**
     * @return array[id] => 2 or array[payPalToken] => EC-53353556GV2817248
     */
    abstract public function getInvoiceIdentificationFields();
}
