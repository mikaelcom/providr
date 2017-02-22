<?php

namespace Tests\Security\Voter;

use Tests\Security\Voter\AbstractVoterTest;
use AppBundle\Security\Voter\ProjectVoter;
use AppBundle\Entity\Wsdl;
use AppBundle\Entity\User;

class ProjectVoterTest extends AbstractVoterTest
{
    /**
     *
     */
    public function testAccessPrivateProjectForAnonymousUserIsDenied()
    {
        $this->logInWithAnonymous();
        $wsdl = new Wsdl();
        $wsdl->setMode(Wsdl::MODE_PRIVATE);
        $user = new User();
        $user->setBillingPlanIsPaid(true)->setBillingPlanIsActive(true)->setBillingPlan(User::PLAN_PRIVATE);
        $wsdl->setUser($user);
        $this->assertFalse($this->isGranted(ProjectVoter::ACCESS_PRIVATE_PROJECT, $wsdl));
    }
    /**
     *
     */
    public function testAccessPrivateProjectForLoggedInUserUsingPublicPanIsDenied()
    {
        $this->logInWithPublicPlan();
        $wsdl = new Wsdl();
        $wsdl->setMode(Wsdl::MODE_PRIVATE);
        $user = new User();
        $user->setBillingPlanIsPaid(true)->setBillingPlanIsActive(true)->setBillingPlan(User::PLAN_PRIVATE);
        $wsdl->setUser($user);
        $this->assertFalse($this->isGranted(ProjectVoter::ACCESS_PRIVATE_PROJECT, $wsdl));
    }
    /**
     *
     */
    public function testAccessPrivateProjectForLoggedInUserUsingPrivatePlanOwningProjectIsDenied()
    {
        $user = $this->logInWithPrivatePlan();
        $user->setBillingPlanIsPaid(false)->setBillingPlanIsActive(false);
        $wsdl = new Wsdl();
        $wsdl->setMode(Wsdl::MODE_PRIVATE);
        $wsdl->setUser($user);
        $this->assertFalse($this->isGranted(ProjectVoter::ACCESS_PRIVATE_PROJECT, $wsdl));
    }
    /**
     *
     */
    public function testAccessPrivateProjectForLoggedInUserUsingPrivatePlanOwningProjectIsGranted()
    {
        $user = $this->logInWithPrivatePlan();
        $wsdl = new Wsdl();
        $wsdl->setMode(Wsdl::MODE_PRIVATE);
        $wsdl->setUser($user);
        $this->assertTrue($this->isGranted(ProjectVoter::ACCESS_PRIVATE_PROJECT, $wsdl));
    }
}
