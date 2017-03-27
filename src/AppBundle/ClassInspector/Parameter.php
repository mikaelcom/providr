<?php

namespace AppBundle\ClassInspector;

use TokenReflection\ReflectionParameter;
use TokenReflection\ReflectionClass;

class Parameter extends AbstractInspectorAware
{
    /**
     * @var ReflectionParameter
     */
    protected $parameter;
    /**
     * @var Operation
     */
    protected $operation;
    /**
     * @param Inspector $inspector
     * @param Operation $operation
     */
    public function __construct(Inspector $inspector, Operation $operation, ReflectionParameter $parameter)
    {
        parent::__construct($inspector);
        $this->operation = $operation;
        $this->parameter = $parameter;
    }
    /**
     * @return mixed|string
     */
    public function getName()
    {
        return $this->parameter->getName();
    }
    /**
     * @return mixed|string
     */
    public function getType()
    {
        return $this->parameter->getOriginalTypeHint();
    }
    /**
     * @return ReflectionClass|null
     */
    public function getStructClass()
    {
        return $this->inspector->getStructClass($this->getType());
    }
    /**
     * @return boolean
     */
    public function isStructClass()
    {
        return $this->getStructClass() instanceof ReflectionClass;
    }
    /**
     * @return ReflectionClass|null
     */
    public function getEnumClass()
    {
        return $this->inspector->getEnumClass($this->getType());
    }
    /**
     * @return boolean
     */
    public function isEnumClass()
    {
        return $this->getEnumClass() instanceof ReflectionClass;
    }
    /**
     * @return ReflectionClass|null
     */
    public function getArrayClass()
    {
        return $this->inspector->getArrayClass($this->getType());
    }
    /**
     * @return boolean
     */
    public function isArrayClass()
    {
        return $this->getArrayClass() instanceof ReflectionClass;
    }
}
