<?php

namespace App\Event\Payment;

use App\Entity\UpgradePlan;
use App\Payment\PayPal\PayPalManager;
use PayPal\EnumType\PaymentStatusCodeType;

class PayPalEvent extends AbstractPaymentEvent
{
    /**
     * @var string
     */
    const INVOICE_TITLE = 'PayPal invoice';
    /**
     * Symfony event.
     *
     * @var string
     */
    const NAME = 'paypal.event';
    /**
     * Payment received for a single item; source is Express Checkout.
     *
     * @var string
     */
    const PAYPAL_EXPRESS_CHECKOUT = 'express_checkout';
    /**
     * Payment sent using Mass Pay.
     *
     * @var string
     */
    const PAYPAL_MASSPAY = 'masspay';
    /**
     * Monthly subscription paid for Website Payments Pro, Reference transactions, or Billing Agreement payments.
     *
     * @var string
     */
    const PAYPAL_SUBSCRIPTION_PAYMENT = 'merch_pmt';
    /**
     * Billing agreement cancelled.
     *
     * @var string
     */
    const PAYPAL_SUBSCRIPTION_CANCELLED = 'mp_cancel';
    /**
     * Created a billing agreement.
     *
     * @var string
     */
    const PAYPAL_SUBSCRIPTION_CREATED = 'mp_signup';
    /**
     * Recurring payment received.
     *
     * @var string
     */
    const PAYPAL_RECURRING_PAYMENT = 'recurring_payment';
    /**
     * Recurring payment expired.
     *
     * @var string
     */
    const PAYPAL_RECURRING_PAYMENT_EXPIRED = 'recurring_payment_expired';
    /**
     * Recurring payment failed. This transaction type is sent if:
     *  - The attempt to collect a recurring payment fails
     *  - The "max failed payments" setting in the customer's recurring payment profile is 0. In this case, PayPal tries to collect the recurring payment an unlimited number of times without ever suspending the customer's recurring payments profile.
     *
     * @var string
     */
    const PAYPAL_RECURRING_PAYMENT_FAILED = 'recurring_payment_failed';
    /**
     * Recurring payment profile has been created.
     *
     * @var string
     */
    const PAYPAL_RECURRING_PAYMENT_PROFILE_CREATED = 'recurring_payment_profile_created';
    /**
     * @var string
     */
    const SUBSCRIPTION_TOKEN_KEY = 'payPalSubscriptionToken';
    /**
     * @var string
     */
    const PAYMENT_TOKEN_KEY = 'payPalPaymentToken';
    /**
     * @var string
     */
    const PLAN_TOKEN_KEY = 'payPalPlanToken';
    /**
     * @var string
     */
    const PROVIDR_PAYPAL_IPN_EVENT = 'payPalProvidrIpnEvent';
    /**
     * @var string
     */
    const PAYPAL_PAYMENT_CYCLE_MONTHLY = 'Monthly';
    /**
     * @var string
     */
    const PAYPAL_PAYMENT_CYCLE_YEARLY = 'Yearly';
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
     * Check if the ipn event is for Providr (could be for wsdltophp.com or any other platform).
     *
     * @return bool
     */
    public function isPayPalIpnEventForProvidrPayment()
    {
        return true === $this->getCustomValue(self::PROVIDR_PAYPAL_IPN_EVENT, false) ||
            self::PAYPAL_RECURRING_PAYMENT === $this->getType() ||
            self::PAYPAL_RECURRING_PAYMENT_PROFILE_CREATED === $this->getType();
    }

    /**
     * @return string
     */
    public function getType()
    {
        return $this->getValue('txn_type');
    }

    /**
     * @return string
     */
    public function getCustomerId()
    {
        return $this->getValue('payer_id');
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Event\Payment\AbstractPaymentEvent::getAmount()
     */
    public function getAmount()
    {
        return (int) $this->getValue('mc_gross', 0) * 100;
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Event\Payment\AbstractPaymentEvent::getPlan()
     */
    public function getPlan()
    {
        $plan = $this->getValue('custom');
        switch ($this->getType()) {
            case self::PAYPAL_SUBSCRIPTION_PAYMENT:
            case self::PAYPAL_EXPRESS_CHECKOUT:
                $plan = $this->getCustomValue(self::PLAN_TOKEN_KEY);
                break;
            case self::PAYPAL_RECURRING_PAYMENT:
                switch ($this->getValue('payment_cycle')) {
                    case self::PAYPAL_PAYMENT_CYCLE_MONTHLY:
                    case self::PAYPAL_PAYMENT_CYCLE_YEARLY:
                        $plan = UpgradePlan::PLAN_PRIVATE;
                        break;
                }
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
            'payPalCustomerId' => $this->getCustomerId(),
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
            'payPalToken' => $this->getPaymentToken(),
            'paymentMethod' => PayPalManager::METHOD,
        ];
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Event\Payment\AbstractPaymentEvent::isPaid()
     */
    public function isPaid()
    {
        $key = 'payment_status';
        switch ($this->getType()) {
            case self::PAYPAL_RECURRING_PAYMENT_PROFILE_CREATED:
                $key = 'initial_payment_status';
                break;
        }

        return PaymentStatusCodeType::VALUE_COMPLETED === $this->getValue($key);
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Event\Payment\AbstractPaymentEvent::getInvoiceToken()
     */
    public function getInvoiceToken()
    {
        $key = 'txn_id';
        switch ($this->getType()) {
            case self::PAYPAL_RECURRING_PAYMENT_PROFILE_CREATED:
                $key = 'initial_payment_txn_id';
                break;
        }

        return $this->getValue($key);
    }

    /**
     * {@inheritdoc}
     *
     * @see App\Event\Payment\AbstractPaymentEvent::getInvoiceToken()
     */
    public function getPaymentToken()
    {
        return $this->getCustomValue(self::PAYMENT_TOKEN_KEY);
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
        return PayPalManager::METHOD;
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
            case self::PAYPAL_EXPRESS_CHECKOUT:
                $token = $this->getCustomValue(self::SUBSCRIPTION_TOKEN_KEY);
                break;
            case self::PAYPAL_RECURRING_PAYMENT:
            case self::PAYPAL_RECURRING_PAYMENT_PROFILE_CREATED:
                return $this->getValue('recurring_payment_id');
                break;
        }

        return $token;
    }

    /**
     * @param sring $key
     * @param mixed $value
     *
     * @return PayPalEvent
     */
    protected function setCustomValue($key, $value)
    {
        $custom = json_decode($this->getValue('custom', 'null'), false);
        if (is_object($custom)) {
            $custom->{$key} = $value;
        } else {
            $custom = [
                $key => $value,
            ];
        }
        $this->event['custom'] = json_encode($custom);

        return $this;
    }

    /**
     * @param string $token
     *
     * @return PayPalEvent
     */
    public function setSubscriptionToken($token)
    {
        return $this->setCustomValue(self::SUBSCRIPTION_TOKEN_KEY, $token);
    }

    /**
     * @param string $key
     * @param string $fallback
     *
     * @return string
     */
    protected function getValue($key, $fallback = null)
    {
        return array_key_exists($key, $this->event) ? $this->event[$key] : $fallback;
    }

    /**
     * @param string $key
     * @param string $fallback
     *
     * @return string
     */
    protected function getCustomValue($key, $fallback = null)
    {
        $custom = json_decode($this->getValue('custom', 'null'), false);

        return is_object($custom) && isset($custom->{$key}) ? $custom->{$key} : $fallback;
    }
}
