<?php

namespace Entity;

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
     * {@inheritDoc}
     * @see \Tests\TestCase::getSection()
     */
    protected function getSection()
    {
        return 'entity';
    }
}
