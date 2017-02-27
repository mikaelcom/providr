<?php

namespace Tests\Entity;

use Tests\TestCase;
use AppBundle\Entity\User;
use AppBundle\Entity\Wsdl;
use AppBundle\Entity\UpgradePlan;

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
        $this->assertFalse($user->canHavePrivateProject());
        $user->setBillingPlanIsPaid(true)->setBillingPlanIsActive(true);
        $this->assertFalse($user->canHavePrivateProject());
        $user->setBillingPlanEndAt(new \DateTime('now + 1 second'));
        $this->assertTrue($user->canHavePrivateProject());
        $user->setBillingPlan(User::PLAN_PUBLIC);
        $this->assertFalse($user->canHavePrivateProject());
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
        $this->assertFalse($user->canCreateProjectInMode(Wsdl::MODE_PRIVATE));
        $user->setBillingPlanEndAt(new \DateTime('now + 1 second'));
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
     *
     */
    public function testGetPlanFee()
    {
        $user = new User();
        $this->assertSame(User::PLAN_PRIVATE_FEE, $user->getPlanFee(User::PLAN_PRIVATE, UpgradePlan::PERIODICITY_MONTHLY));
        $this->assertSame(User::PLAN_PRIVATE_FEE * User::PLAN_PRIVATE_YEARLY_FACTOR, $user->getPlanFee(User::PLAN_PRIVATE, UpgradePlan::PERIODICITY_YEARLY));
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
