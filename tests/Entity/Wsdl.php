<?php

namespace Tests\Entity;

use AppBundle\Entity\Wsdl as WsdlEntity;

class Wsdl extends WsdlEntity
{
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }
}
