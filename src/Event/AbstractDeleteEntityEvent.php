<?php

namespace App\Event;

use Symfony\Component\EventDispatcher\Event;

abstract class AbstractDeleteEntityEvent extends Event
{
    /**
     * @var return Entity
     */
    private $entity;

    /**
     * @param return Entity
     */
    public function __construct($entity)
    {
        $this->entity = $entity;
    }

    /**
     * @return return
     */
    protected function getEntity()
    {
        return $this->entity;
    }
}
