<?php

namespace App\ClassInspector;

class StructArray extends Struct
{
    /**
     * {@inheritdoc}
     *
     * @see App\ClassInspector\AbstractGeneratedStruct::getProperties()
     */
    public function getProperties()
    {
        $properties = parent::getProperties();
        unset($properties['internArray'], $properties['internArrayIsArray'], $properties['internArrayOffset']);

        return $properties;
    }
}
