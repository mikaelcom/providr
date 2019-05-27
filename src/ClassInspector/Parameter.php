<?php

namespace App\ClassInspector;

use ReflectionParameter;
use ReflectionType;

class Parameter extends AbstractGeneratedStruct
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
     * @param Inspector           $inspector
     * @param Operation           $operation
     * @param ReflectionParameter $parameter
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
     *
     * @throws \ReflectionException
     */
    public function getType()
    {
        $type = $this->parameter->getType();
        if (is_null($type)) {
            $annotations = $this->operation->getAnnotation($this->operation->getReflection());
            $matches = [];
            if (preg_match(sprintf('/@param\s(.*)\s\$%s\n/i', $this->getName()), $annotations, $matches)) {
                $type = $matches[1];
            }
        } elseif ($type instanceof ReflectionType) {
            $type = $type->__toString();
        }

        return $type;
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
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    protected function getFilePath()
    {
        return $this->operation->getFileName();
    }

    /**
     * @return ReflectionParameter
     */
    public function getReflection()
    {
        return $this->parameter;
    }
}
