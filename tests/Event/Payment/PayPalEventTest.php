<?php

namespace Tests\Event\Payment;

use AppBundle\Event\Payment\PayPalEvent;
use AppBundle\Entity\UpgradePlan;
use AppBundle\Payment\PayPal\PayPalManager;

class PayPalEventTest extends AbstractPaymentEventTest
{
    protected function getSection()
    {
        return 'paypal';
    }
    /**
     *
     */
    public function testIsPaid()
    {
        $this->assertTrue($this->getEvent('event.express_checkout.completed.json')->isPaid());
    }
    /**
     *
     */
    public function testGetAmount()
    {
        $this->assertSame(6000, $this->getEvent('event.express_checkout.completed.json')->getAmount());
    }
    /**
     *
     */
    public function testGetUserIdentificationFields()
    {
        $customerFields = [
            'payPalCustomerId' => '4PXXP33VJPHMN',
        ];
        $this->assertSame($customerFields, $this->getEvent('event.express_checkout.completed.json')->getUserIdentificationFields());
    }
    /**
     *
     */
    public function testGetInvoiceIdentificationFields()
    {
        $customerFields = [
            'payPalToken' => 'EC-2Y561436EV9708402',
            'paymentMethod' => PayPalManager::METHOD,
        ];
        $this->assertSame($customerFields, $this->getEvent('event.express_checkout.completed.json')->getInvoiceIdentificationFields());
    }
    /**
     *
     */
    public function testGetPlan()
    {
        $this->assertSame(UpgradePlan::PLAN_PRIVATE, $this->getEvent('event.express_checkout.completed.json')->getPlan());
    }
    /**
     *
     */
    public function testGetInvoiceToken()
    {
        $this->assertSame('65W21196T7643545H', $this->getEvent('event.express_checkout.completed.json')->getInvoiceToken());
    }
    /**
     *
     */
    public function testGetInvoiceTitle()
    {
        $this->assertSame(PayPalEvent::INVOICE_TITLE, $this->getEvent('event.express_checkout.completed.json')->getInvoiceTitle());
    }
    /**
     *
     */
    public function testGetSubscriptionToken()
    {
        $this->assertSame('I-YD80WTJNB9YX', $this->getEvent('event.express_checkout.completed.json')->getSubscriptionToken());
    }
    /**
     *
     */
    public function testGetMethod()
    {
        $this->assertSame(PayPalManager::METHOD, $this->getEvent('event.express_checkout.completed.json')->getMethod());
    }
    /**
     *
     */
    public function testGetCustomValue()
    {
        $this->assertNull($this->getEvent('event.express_checkout.empty_custom.json')->getPlan());
        $this->assertNull($this->getEvent('event.express_checkout.empty_custom.json')->getSubscriptionToken());
    }
    /**
     *
     */
    public function testSetSubscripionToken()
    {
        $this->assertSame('I-1234567890', $this->getEvent('event.express_checkout.empty_custom.json')->setSubscriptionToken('I-1234567890')->getSubscriptionToken());
        $this->assertSame('I-0987654321', $this->getEvent('event.express_checkout.completed.json')->setSubscriptionToken('I-0987654321')->getSubscriptionToken());
    }
    /**
     *
     */
    public function testIsPayPalIpnEventForProvidrPayment()
    {
        $this->assertTrue($this->getEvent('event.express_checkout.completed.json')->isPayPalIpnEventForProvidrPayment());
        $this->assertFalse($this->getEvent('event.express_checkout.empty_custom.json')->isPayPalIpnEventForProvidrPayment());
    }
    /**
     * @param string $eventResource
     * @return PayPalEvent
     */
    public function getEvent($eventResource)
    {
        return new PayPalEvent(json_decode($this->getResourceContent($eventResource), true));
    }
    /**
     *
     */
    public function testRecurringPaymentDetails()
    {
        $event = $this->getEvent('event.recurring_payment.json');
        $this->assertSame(PayPalEvent::INVOICE_TITLE, $event->getInvoiceTitle());
        $this->assertSame(500, $event->getAmount());
        $this->assertSame('2TY4695841017274S', $event->getInvoiceToken());
        $this->assertSame(UpgradePlan::PLAN_PRIVATE, $event->getPlan());
        $this->assertSame(PayPalManager::METHOD, $event->getMethod());
    }
}
