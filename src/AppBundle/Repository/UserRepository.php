<?php

namespace AppBundle\Repository;

use AppBundle\Entity\User;

class UserRepository extends EntityRepository
{
    /**
     * @return User[]
     */
    public function findActiveUsers()
    {
        return $this->findByEnabled(true);
    }
}
