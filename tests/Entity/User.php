<?php

namespace Tests\Entity;

use AppBundle\Entity\User as UserEntity;

class User extends UserEntity
{
    public function __construct()
    {
        parent::__construct();
        $this->enabled = true;
    }
}
