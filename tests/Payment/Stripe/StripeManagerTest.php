<?php

namespace Tests\Payment\Stripe;

use AppBundle\Payment\Stripe\StripeManager;
use Tests\TestCase;

abstract class StripeManagerTest extends TestCase
{
    protected function getSection()
    {
        return 'stripe';
    }

    /**
     * @var StripeManager
     */
    protected $stripeManager;

    public function setUp()
    {
        parent::setUp();
        $this->stripeManager = $this->container->get('providr.stripe_manager');
    }
}
