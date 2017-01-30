<?php

namespace AppBundle\Payment\Stripe;

use AppBundle\Payment\AbstractPaymentManager;
use Stripe\Stripe;

class StripeManager extends AbstractPaymentManager
{
    public function initApi()
    {
        Stripe::setApiKey($this->getSetting('secret_key'));
    }
}
