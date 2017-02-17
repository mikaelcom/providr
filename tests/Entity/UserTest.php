<?php

namespace Tests\Entity;

use Tests\TestCase;
use AppBundle\Entity\User;
use AppBundle\Entity\Wsdl;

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
    public function testCanCreatePrivateProject()
    {
        $user = new User();
        $user->setBillingPlan(User::PLAN_PRIVATE)->setBillingPlanIsPaid(false)->setBillingPlanIsActive(false);
        $this->assertFalse($user->canCreatePrivateProject());
        $user->setBillingPlanIsPaid(true)->setBillingPlanIsActive(true);
        $this->assertTrue($user->canCreatePrivateProject());
        $user->setBillingPlan(User::PLAN_PUBLIC);
        $this->assertFalse($user->canCreatePrivateProject());
    }
    /**
     *
     */
    public function testCanCreatePrivateProjectInMode()
    {
        $user = new User();
        $user->setBillingPlan(User::PLAN_PRIVATE)->setBillingPlanIsPaid(false)->setBillingPlanIsActive(false);
        $this->assertFalse($user->canCreateProjectInMode(Wsdl::MODE_PRIVATE));
        $user->setBillingPlanIsPaid(true)->setBillingPlanIsActive(true);
        $this->assertTrue($user->canCreateProjectInMode(Wsdl::MODE_PRIVATE));
        $user->setBillingPlan(User::PLAN_PUBLIC);
        $this->assertFalse($user->canCreateProjectInMode(Wsdl::MODE_PRIVATE));
    }
    /**
     *
     */
    public function testCanCreatePublicProjectInMode()
    {
        $user = new User();
        $user->setBillingPlan(User::PLAN_PRIVATE)->setBillingPlanIsPaid(false)->setBillingPlanIsActive(false);
        $this->assertTrue($user->canCreateProjectInMode(Wsdl::MODE_PUBLIC));
        $user->setBillingPlanIsPaid(true)->setBillingPlanIsActive(true);
        $this->assertTrue($user->canCreateProjectInMode(Wsdl::MODE_PUBLIC));
        $user->setBillingPlan(User::PLAN_PUBLIC);
        $this->assertTrue($user->canCreateProjectInMode(Wsdl::MODE_PUBLIC));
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
