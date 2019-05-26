<?php

namespace App\Event;

use App\Entity\User;

class DeleteUserEvent extends AbstractDeleteEntityEvent
{
    const NAME = 'delete.user';

    /**
     * @param User $user
     */
    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    /**
     * @return User
     */
    public function getUser()
    {
        return $this->getEntity();
    }
}
