<?php

namespace AppBundle\Payment\Stripe;

use AppBundle\Payment\AbstractPayment;
use Stripe\Stripe;

class StripePayment extends AbstractPayment
{
    /**
     * {@inheritDoc}
     * @see \AppBundle\Payment\AbstractPayment::getPaymentFormTpl()
     */
    protected function getPaymentFormTpl()
    {
        return 'AppBundle:Payment:Stripe/create_account.html.twig';
    }
}
