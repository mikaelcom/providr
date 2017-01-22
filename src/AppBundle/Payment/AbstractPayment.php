<?php

namespace AppBundle\Payment;

abstract class AbstractPayment
{
    /**
     * @var PaymentSettings
     */
    protected $settings;
    /**
     * @param PaymentSettings $settings
     */
    public function __construct(PaymentSettings $settings)
    {
        $this->settings = $settings;
    }
}
