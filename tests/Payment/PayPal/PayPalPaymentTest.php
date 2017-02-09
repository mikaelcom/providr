<?php

namespace Tests\Payment\PayPal;

use Tests\TestCase;
use AppBundle\Payment\PayPal\PayPalPayment;
use AppBundle\Payment\PayPal\PayPalManager;

class PayPalPaymentTest extends TestCase
{
    protected function getSection()
    {
        return 'paypal';
    }
    /**
     * @var PayPalPayment $paypalPayment
     */
    protected $paypalPayment;
    public function setUp()
    {
        parent::setUp();
        $this->paypalPayment = $this->container->get('providr.paypal_payment');
    }
    /**
     *
     */
    public function testGetManager()
    {
        $this->assertInstanceOf(PayPalManager::class, $this->paypalPayment->getManager());
    }
}
