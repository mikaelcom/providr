<?php

namespace Tests\Payment\Stripe;

use Tests\TestCase;
use AppBundle\Payment\Stripe\StripePayment;
use AppBundle\Payment\Stripe\StripeManager;
use AppBundle\Entity\UpgradePlan;
use AppBundle\Entity\User;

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
    /**
     *
     */
    public function testGetStripePlan()
    {
        $plan = new UpgradePlan();
        $plan->setBillingPlan((string) User::PLAN_PRIVATE)->setBillingPeriodicity(UpgradePlan::PERIODICITY_MONTHLY);
        $this->assertSame(StripePayment::MONTHLY_PAID_PRIVATE_PLAN, StripePayment::getStripePlan($plan));
        $plan->setBillingPeriodicity(UpgradePlan::PERIODICITY_YEARLY);
        $this->assertSame(StripePayment::YEARLY_PAID_PRIVATE_PLAN, StripePayment::getStripePlan($plan));
        $plan->setBillingPlan((string) User::PLAN_PUBLIC);
        $this->assertEmpty(StripePayment::getStripePlan($plan));
        $plan->setBillingPeriodicity(UpgradePlan::PERIODICITY_MONTHLY);
        $this->assertEmpty(StripePayment::getStripePlan($plan));
    }
}
