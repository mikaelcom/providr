<?php

namespace App\Payment\Stripe;

use App\Payment\AbstractPaymentManager;
use Stripe\Stripe;

class StripeManager extends AbstractPaymentManager
{
    /**
     * @var string
     */
    const METHOD = 'stripe';

    public function initApi()
    {
        Stripe::setApiKey($this->getSetting('secret_key'));
    }
}
