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
        $user->setBillingPlan(User::PLAN_PRIVATE)->setBillingPlanIsPaid(false);
        $this->assertFalse($user->canHavePrivateProject());
        $user->setBillingPlanIsPaid(true);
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
        $user->setBillingPlan(User::PLAN_PRIVATE)->setBillingPlanIsPaid(false);
        $this->assertFalse($user->canCreateProjectInMode(Wsdl::MODE_PRIVATE));
        $user->setBillingPlanIsPaid(true);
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
        $user->setBillingPlan(User::PLAN_PRIVATE)->setBillingPlanIsPaid(false);
        $this->assertTrue($user->canCreateProjectInMode(Wsdl::MODE_PUBLIC));
        $user->setBillingPlanIsPaid(true);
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
     *
     */
    public function testRenewPlanForPeriodicity()
    {
        $user = new User();
        $user->setBillingPlanEndAt(new \DateTime('2017-09-01 00:00:00'))->setBillingPeriodicity(UpgradePlan::PERIODICITY_MONTHLY);
        $monthExpecting = new \DateTime('2017-10-01 00:00:00');
        $yearExpecting = new \DateTime('2018-09-01 00:00:00');
        $this->assertSame($monthExpecting->format(\DateTime::ISO8601), $user->renewPlanEndAt()->getBillingPlanEndAt()->format(\DateTime::ISO8601));
        $user->setBillingPlanEndAt(new \DateTime('2017-09-01 00:00:00'));
        $this->assertSame($yearExpecting->format(\DateTime::ISO8601), $user->renewPlanEndAt(UpgradePlan::PERIODICITY_YEARLY)->getBillingPlanEndAt()->format(\DateTime::ISO8601));
        $this->assertSame($yearExpecting->add(new \DateInterval('P1Y'))->format(\DateTime::ISO8601), $user->renewPlanEndAt(UpgradePlan::PERIODICITY_YEARLY, clone $yearExpecting->sub(new \DateInterval('P1Y')))->getBillingPlanEndAt()->format(\DateTime::ISO8601));
        $user->setBillingPlanEndAt(new \DateTime('2017-09-01 00:00:00'))->setBillingPeriodicity(UpgradePlan::PERIODICITY_YEARLY);
        $this->assertSame($yearExpecting->format(\DateTime::ISO8601), $user->renewPlanEndAt()->getBillingPlanEndAt()->format(\DateTime::ISO8601));
        $user->setBillingPlanEndAt(new \DateTime('2017-09-01 00:00:00'));
        $this->assertSame($monthExpecting->format(\DateTime::ISO8601), $user->renewPlanEndAt(UpgradePlan::PERIODICITY_MONTHLY)->getBillingPlanEndAt()->format(\DateTime::ISO8601));
        $this->assertSame($monthExpecting->add(new \DateInterval('P1M'))->format(\DateTime::ISO8601), $user->renewPlanEndAt(UpgradePlan::PERIODICITY_MONTHLY, clone $monthExpecting->sub(new \DateInterval('P1M')))->getBillingPlanEndAt()->format(\DateTime::ISO8601));
        // from no existing data
        $user = new User();
        $monthExpecting = new \DateTime('2017-10-01 00:00:00');
        $this->assertSame($monthExpecting->format(\DateTime::ISO8601), $user->renewPlanEndAt(UpgradePlan::PERIODICITY_MONTHLY, clone $monthExpecting->sub(new \DateInterval('P1M')))->getBillingPlanEndAt()->format(\DateTime::ISO8601));
        $user = new User();
        $yearExpecting = new \DateTime('2017-10-01 00:00:00');
        $this->assertSame($yearExpecting->format(\DateTime::ISO8601), $user->renewPlanEndAt(UpgradePlan::PERIODICITY_YEARLY, clone $yearExpecting->sub(new \DateInterval('P1Y')))->getBillingPlanEndAt()->format(\DateTime::ISO8601));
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
