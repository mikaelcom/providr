<?php

namespace App\Repository;

use App\Entity\User;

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
