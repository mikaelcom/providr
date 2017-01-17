<?php

namespace AppBundle\Event;

use Symfony\Component\EventDispatcher\Event;
use AppBundle\Entity\Entity;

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
     * @return Entity
     */
    protected function getEntity()
    {
        return $this->entity;
    }
}
