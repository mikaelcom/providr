<?php

namespace AppBundle\ClassInspector;

class StructArray extends Struct
{
    /**
     * {@inheritDoc}
     * @see \AppBundle\ClassInspector\AbstractGeneratedStruct::getProperties()
     */
    public function getProperties()
    {
        $properties = parent::getProperties();
        unset($properties['internArray'], $properties['internArrayIsArray'], $properties['internArrayOffset']);
        return $properties;
    }
}
