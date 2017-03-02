<?php

namespace Tests\Entity;

use Tests\TestCase;
use AppBundle\Entity\UpgradePlan;
use AppBundle\Entity\User;

class UpgradePlanTest extends TestCase
{
    /**
     * {@inheritDoc}
     * @see \Tests\TestCase::getSection()
     */
    protected function getSection()
    {
        return 'entity';
    }
    /**
     *
     */
    public function testGetPublicPlanAmount()
    {
        $plan = new UpgradePlan();
        $plan->setBillingPlan(User::PLAN_PUBLIC)->setUser(new User());
        $this->assertSame(User::PLAN_PUBLIC_FEE, $plan->getAmount());
    }
    /**
     *
     */
    public function testIsPublicPlanFree()
    {
        $plan = new UpgradePlan();
        $plan->setBillingPlan(User::PLAN_PUBLIC)->setUser(new User());
        $this->assertTrue($plan->isFree());
    }
    /**
     *
     */
    public function testGetPrivatePlanAmount()
    {
        $plan = new UpgradePlan();
        $plan->setBillingPlan(User::PLAN_PRIVATE)->setUser(new User());
        $this->assertSame(User::PLAN_PRIVATE_FEE, $plan->getAmount());
    }
    /**
     *
     */
    public function testIsPrivatePlanFree()
    {
        $plan = new UpgradePlan();
        $plan->setBillingPlan(User::PLAN_PRIVATE)->setUser(new User());
        $this->assertFalse($plan->isFree());
    }
}
