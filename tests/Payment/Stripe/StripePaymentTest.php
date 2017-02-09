<?php

namespace Tests\Payment\Stripe;

use Tests\TestCase;
use AppBundle\Payment\Stripe\StripePayment;
use AppBundle\Payment\Stripe\StripeManager;

class StripePaymentTest extends TestCase
{
    protected function getSection()
    {
        return 'stripe';
    }
    /**
     * @var StripePayment $stripePayment
     */
    protected $stripePayment;
    public function setUp()
    {
        parent::setUp();
        $this->stripePayment = $this->container->get('providr.stripe_payment');
    }
    /**
     *
     */
    public function testGetManager()
    {
        $this->assertInstanceOf(StripeManager::class, $this->stripePayment->getManager());
    }
}
