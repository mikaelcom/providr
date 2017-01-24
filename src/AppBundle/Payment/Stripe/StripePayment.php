<?php

namespace AppBundle\Payment\Stripe;

use AppBundle\Payment\AbstractPayment;
use Stripe\Stripe;

class StripePayment extends AbstractPayment
{
    public function __construct($settings, $section)
    {
        parent::__construct($settings, $section);
        Stripe::setApiKey($this->getSetting('secret_key'));
    }
}
