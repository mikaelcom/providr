<?php

namespace AppBundle\Event\Payment;

use AppBundle\Payment\PayPal\PayPalManager;
use PayPal\EnumType\PaymentStatusCodeType;

class PayPalEvent extends AbstractPaymentEvent
{
    /**
     * @var string
     */
    const INVOICE_TITLE = 'PayPal invoice';
    /**
     * Symfony event
     * @var string
     */
    const NAME = 'paypal.event';
    /**
     * Payment received for a single item; source is Express Checkout
     * @var string
     */
    const PAYPAL_EXPRESS_CHECKOUT = 'express_checkout';
    /**
     * Payment sent using Mass Pay
     * @var string
     */
    const PAYPAL_MASSPAY = 'masspay';
    /**
     * Monthly subscription paid for Website Payments Pro, Reference transactions, or Billing Agreement payments
     * @var string
     */
    const PAYPAL_SUBSCRIPTION_PAYMENT = 'merch_pmt';
    /**
     * Billing agreement cancelled
     * @var string
     */
    const PAYPAL_SUBSCRIPTION_CANCELLED = 'mp_cancel';
    /**
     * Created a billing agreement
     * @var string
     */
    const PAYPAL_SUBSCRIPTION_CREATED = 'mp_signup';
    /**
     * Recurring payment received
     * @var string
     */
    const PAYPAL_RECURRING_PAYMENT_RECEIVED = 'recurring_payment';
    /**
     * Recurring payment expired
     * @var string
     */
    const PAYPAL_RECURRING_PAYMENT_EXPIRED = 'recurring_payment_expired';
    /**
     * Recurring payment failed. This transaction type is sent if:
     *  - The attempt to collect a recurring payment fails
     *  - The "max failed payments" setting in the customer's recurring payment profile is 0. In this case, PayPal tries to collect the recurring payment an unlimited number of times without ever suspending the customer's recurring payments profile.
     * @var string
     */
    const PAYPAL_RECURRING_PAYMENT_FAILED = 'recurring_payment_failed';
    /**
     * @var string[]
     */
    private $event;
    /**
     * @param string[] $event
     */
    public function __construct(array $event)
    {
        $this->event = $event;
    }
    /**
     * @return string
     */
    public function getType()
    {
        return $this->event['txn_type'];
    }
    /**
     * @return string
     */
    public function getCustomerId()
    {
        return $this->event['payer_id'];
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Event\Payment\AbstractPaymentEvent::getAmount()
     */
    public function getAmount()
    {
        return (int) $this->event['mc_gross'] * 100;
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Event\Payment\AbstractPaymentEvent::getPlan()
     */
    public function getPlan()
    {
        switch ($this->getType()) {
            case self::PAYPAL_SUBSCRIPTION_PAYMENT:
            case self::PAYPAL_EXPRESS_CHECKOUT:
                return json_decode($this->event['custom'], false)->plan;
                break;
        }
        return $this->event['custom'];
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Event\Payment\AbstractPaymentEvent::getUserIdentificationFields()
     */
    public function getUserIdentificationFields()
    {
        return array(
            'payPalCustomerId' => $this->getCustomerId(),
        );
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Event\Payment\AbstractPaymentEvent::isPaid()
     */
    public function isPaid()
    {
        return $this->event['payment_status'] === PaymentStatusCodeType::VALUE_COMPLETED;
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Event\Payment\AbstractPaymentEvent::getInvoiceToken()
     */
    public function getInvoiceToken()
    {
        return $this->event['txn_id'];
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Event\Payment\AbstractPaymentEvent::getInvoiceTitle()
     */
    public function getInvoiceTitle()
    {
        return self::INVOICE_TITLE;
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Event\Payment\AbstractPaymentEvent::getMethod()
     */
    public function getMethod()
    {
        return PayPalManager::METHOD;
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\Event\Payment\AbstractPaymentEvent::getSubscriptionToken()
     */
    public function getSubscriptionToken()
    {
        return $this->event['mp_id'];
    }
}
