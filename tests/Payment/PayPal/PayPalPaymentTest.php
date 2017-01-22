<?php

namespace Payment\PayPal;

use Tests\TestCase;
use AppBundle\Payment\PayPal\PayPalPayment;

class PayPalPaymentTest extends TestCase
{
    /**
     * @var PayPalPayment $paypalPayment
     */
    protected $paypalPayment;
    public function setUp()
    {
        parent::setUp();
        $this->paypalPayment = $this->container->get('providr.paypal_payment');
    }
    public function testGetClientId()
    {
        $this->assertNotNull($this->paypalPayment->getClientId());
        $this->assertNotEmpty($this->paypalPayment->getClientId());
    }
    public function testGetClientSecret()
    {
        $this->assertNotNull($this->paypalPayment->getClientSecret());
        $this->assertNotEmpty($this->paypalPayment->getClientSecret());
    }
    public function testGetSellerName()
    {
        $this->assertSame($this->paypalPayment->getSellerName(), 'Providr.IO');
    }
}
