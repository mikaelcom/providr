<?php

namespace Tests\Payment\Stripe;

use Tests\TestCase;
use AppBundle\Payment\Stripe\StripeManager;

class StripeManagerTest extends TestCase
{
    /**
     * @var StripeManager $stripeManager
     */
    protected $stripeManager;
    public function setUp()
    {
        parent::setUp();
        $this->stripeManager = $this->container->get('providr.stripe_manager');
    }
}
