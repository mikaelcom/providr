<?php

namespace Tests\Entity;

use Tests\TestCase;
use AppBundle\Entity\User;

class UserTest extends TestCase
{
    /**
     *
     */
    public function testGetFreePlanFee()
    {
        $user = new User();
        $this->assertSame(User::PLAN_PUBLIC_FEE, $user->getPlanFee(User::PLAN_PUBLIC));
    }
    /**
     *
     */
    public function testGetPrivatePlanFee()
    {
        $user = new User();
        $this->assertSame(User::PLAN_PRIVATE_FEE, $user->getPlanFee(User::PLAN_PRIVATE));
    }
    /**
     *
     */
    public function testCanCreatePrivateProjects()
    {
        $user = new User();
        $user->setBillingPlan(User::PLAN_PRIVATE)->setBillingPlanIsPaid(false)->setBillingPlanIsActive(false);
        $this->assertFalse($user->canCreatePrivateProject());
        $user->setBillingPlan(User::PLAN_PRIVATE)->setBillingPlanIsPaid(true)->setBillingPlanIsActive(true);
        $this->assertTrue($user->canCreatePrivateProject());
        $user->setBillingPlan(User::PLAN_PUBLIC);
        $this->assertFalse($user->canCreatePrivateProject());
    }
    /**
     * {@inheritDoc}
     * @see \Tests\TestCase::getSection()
     */
    protected function getSection()
    {
        return 'entity';
    }
}
