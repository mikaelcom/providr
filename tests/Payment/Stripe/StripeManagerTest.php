<?php

namespace Tests\Payment\Stripe;

use Tests\TestCase;
use AppBundle\Payment\Stripe\StripeManager;

abstract class StripeManagerTest extends TestCase
{
    protected function getSection()
    {
        return 'stripe';
    }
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
