<?php

namespace Tests\Payment\PayPal;

use AppBundle\Payment\PayPal\PayPalManager;
use AppBundle\Payment\PayPal\PayPalPayment;
use Tests\TestCase;

class PayPalPaymentTest extends TestCase
{
    protected function getSection()
    {
        return 'paypal';
    }

    /**
     * @var PayPalPayment
     */
    protected $paypalPayment;

    public function setUp()
    {
        parent::setUp();
        $this->paypalPayment = $this->container->get('providr.paypal_payment');
    }

    public function testGetManager()
    {
        $this->assertInstanceOf(PayPalManager::class, $this->paypalPayment->getManager());
    }
}
