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

    /**
     * @return User[]
     */
    public function findUsersToDelete()
    {
        return $this->findEntitiesToDelete('enabled', 0);
    }
}
