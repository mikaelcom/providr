<?php

namespace AppBundle\Entity;

class DeleteEntity
{
    public $id;
    public function __construct($id)
    {
        $this->id = $id;
    }
}
