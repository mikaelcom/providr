<?php

namespace AppBundle\ClassInspector;

class Parameter extends AbstractGeneratedStruct
{
    /**
     * @var \ReflectionParameter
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
    public function __construct(Inspector $inspector, Operation $operation, \ReflectionParameter $parameter)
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
        return $this->parameter->getType();
    }
    /**
     * @return Parameter
     */
    public function getParameter()
    {
        return $this;
    }
    /**
     * @return string
     */
    protected function getFilePath()
    {
        return $this->operation->getFileName();
    }
    /**
     * @return \ReflectionParameter
     */
    public function getReflection()
    {
        return $this->parameter;
    }
}
