<?php

namespace Tests\Entity;

use AppBundle\Entity\WsdlPackage as WsdlPackageEntity;

class WsdlPackage extends WsdlPackageEntity
{
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    public function setOptionsValue($name, $value)
    {
        $options = $this->getOptions();
        $options[$name] = $value;
        $this->setOptions($options);

        return $this;
    }
}
