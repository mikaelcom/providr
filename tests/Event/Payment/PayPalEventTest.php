<?php

namespace Event\Payment;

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
        $this->assertTrue($this->getEvent('event.invoice.payment_succeeded.json')->isPaid());
        $this->assertTrue($this->getEvent('event.charge.succeeded.json')->isPaid());
    }
    /**
     *
     */
    public function testGetAmount()
    {
        $this->assertSame(500, $this->getEvent('event.invoice.payment_succeeded.json')->getAmount());
        $this->assertSame(500, $this->getEvent('event.charge.succeeded.json')->getAmount());
    }
    /**
     *
     */
    public function testGetUserIdentificationFields()
    {
        $customerFields = array(
            'stripeCustomerId' => 'cus_9zyfQC4f3gkCgh',
        );
        $this->assertSame($customerFields, $this->getEvent('event.invoice.payment_succeeded.json')->getUserIdentificationFields());
        $this->assertSame($customerFields, $this->getEvent('event.invoice.created.json')->getUserIdentificationFields());
        $this->assertSame($customerFields, $this->getEvent('event.charge.succeeded.json')->getUserIdentificationFields());
        $this->assertSame($customerFields, $this->getEvent('event.customer.subscription.created.json')->getUserIdentificationFields());
        $this->assertSame($customerFields, $this->getEvent('event.customer.subscription.deleted.json')->getUserIdentificationFields());
    }
    /**
     *
     */
    public function testGetPlan()
    {
        $this->assertSame(UpgradePlan::PLAN_PRIVATE, $this->getEvent('event.invoice.payment_succeeded.json')->getPlan());
        $this->assertSame(UpgradePlan::PLAN_PRIVATE, $this->getEvent('event.customer.subscription.created.json')->getPlan());
        $this->assertSame(UpgradePlan::PLAN_PRIVATE, $this->getEvent('event.customer.subscription.deleted.json')->getPlan());
    }
    /**
     *
     */
    public function testGetInvoiceToken()
    {
        $this->assertSame('in_19fyiWB3ccCMeUb2kCcPIfEx', $this->getEvent('event.invoice.payment_succeeded.json')->getInvoiceToken());
        $this->assertSame('in_19fyiWB3ccCMeUb2kCcPIfEx', $this->getEvent('event.invoice.created.json')->getInvoiceToken());
    }
    /**
     *
     */
    public function testGetInvoiceTitle()
    {
        $this->assertSame(PayPalEvent::INVOICE_TITLE, $this->getEvent('event.invoice.payment_succeeded.json')->getInvoiceTitle());
        $this->assertSame(PayPalEvent::INVOICE_TITLE, $this->getEvent('event.invoice.created.json')->getInvoiceTitle());
    }
    /**
     *
     */
    public function testGetSubscriptionToken()
    {
        $this->assertSame('sub_9zyfiwGIUGTyiR', $this->getEvent('event.customer.subscription.created.json')->getSubscriptionToken());
        $this->assertSame('sub_9zyfiwGIUGTyiR', $this->getEvent('event.invoice.payment_succeeded.json')->getSubscriptionToken());
    }
    /**
     *
     */
    public function testGetMethod()
    {
        $this->assertSame(PayPalManager::METHOD, $this->getEvent('event.invoice.payment_succeeded.json')->getMethod());
        $this->assertSame(PayPalManager::METHOD, $this->getEvent('event.invoice.created.json')->getMethod());
    }
    /**
     * @param string $eventResource
     * @return PayPalEvent
     */
    public function getEvent($eventResource)
    {
        return new PayPalEvent(require $this->getResourceContent($eventResource));
    }
}
