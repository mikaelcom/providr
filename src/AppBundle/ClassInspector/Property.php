<?php

namespace AppBundle\ClassInspector;

use TokenReflection\ReflectionProperty;

class Property extends AbstractGeneratedStruct
{
    /**
     * @var ReflectionParameter
     */
    protected $parameter;
    /**
     * @var ReflectionProperty
     */
    protected $property;
    /**
     * @param Inspector $inspector
     * @param AbstractGeneratedStruct $parameter
     * @param Operation $operation
     */
    public function __construct(Inspector $inspector, AbstractGeneratedStruct $parameter, ReflectionProperty $property)
    {
        parent::__construct($inspector);
        $this->parameter = $parameter;
        $this->property = $property;
    }
    /**
     * @return mixed|string
     */
    public function getName()
    {
        return $this->property->getName();
    }
    /**
     * @return mixed|string
     */
    public function getType()
    {
        return implode('', $this->property->getAnnotation('var'));
    }
    /**
     * @return AbstractGeneratedStruct
     */
    public function getParameter()
    {
        return $this->parameter;
    }
    /**
     * @return mixed|string
     */
    public function getDefaultValue()
    {
        return $this->property->getDefaultValue();
    }
}
