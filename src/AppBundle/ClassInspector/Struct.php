<?php

namespace AppBundle\ClassInspector;

use TokenReflection\ReflectionClass;

class Struct extends AbstractGeneratedStruct
{
    /**
     * @var ReflectionClass
     */
    protected $struct;
    /**
     * @param Inspector $inspector
     * @param Operation $operation
     */
    public function __construct(Inspector $inspector, ReflectionClass $struct)
    {
        parent::__construct($inspector);
        $this->struct = $struct;
    }
    /**
     * @return mixed|string
     */
    public function getName()
    {
        return $this->struct->getName();
    }
    /**
     * @return mixed|string
     */
    public function getType()
    {
        return $this->struct->getName();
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
        return $this->struct->getFileName();
    }
    /**
     * @return ReflectionClass
     */
    public function getReflection()
    {
        return $this->struct;
    }
}
