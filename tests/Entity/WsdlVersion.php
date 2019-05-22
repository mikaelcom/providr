<?php

namespace Tests\Entity;

use AppBundle\Entity\WsdlVersion as WsdlVersionEntity;

class WsdlVersion extends WsdlVersionEntity
{
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }
}
