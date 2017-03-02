<?php

namespace Tests\Payment\PayPal;

use Tests\TestCase;
use AppBundle\Payment\PayPal\PayPalManager;
use PayPal\ServiceType\Set;
use PayPal\ServiceType\_Do;
use PayPal\ServiceType\Create;
use PayPal\ServiceType\Get;
use PayPal\ServiceType\Manage;

class PayPalManagerTest extends TestCase
{
    protected function getSection()
    {
        return 'paypal';
    }
    /**
     * @var PayPalManager $paypalManager
     */
    protected $paypalManager;
    public function setUp()
    {
        parent::setUp();
        $this->paypalManager = $this->container->get('providr.paypal_manager');
    }
    /**
     *
     */
    public function testGetSetCaller()
    {
        $caller = $this->paypalManager->getSetCaller();
        $this->assertInstanceOf(Set::class, $caller);
    }
    /**
     *
     */
    public function testGetDoCaller()
    {
        $caller = $this->paypalManager->getDoCaller();
        $this->assertInstanceOf(_Do::class, $caller);
    }
    /**
     *
     */
    public function testGetCreateCaller()
    {
        $caller = $this->paypalManager->getCreateCaller();
        $this->assertInstanceOf(Create::class, $caller);
    }
    /**
     *
     */
    public function testGetCaller()
    {
        $caller = $this->paypalManager->getGetCaller();
        $this->assertInstanceOf(Get::class, $caller);
    }
    /**
     *
     */
    public function testManageCaller()
    {
        $caller = $this->paypalManager->getManageCaller();
        $this->assertInstanceOf(Manage::class, $caller);
    }
}
