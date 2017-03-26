<?php

namespace AppBundle\ClassInspector;

use TokenReflection\ReflectionMethod;
use TokenReflection\ReflectionClass;

class Operation
{
    /**
     * @var ReflectionMethod $method
     */
    protected $method;
    /**
     * @param ReflectionMethod $method
     */
    public function __construct(ReflectionMethod $method)
    {
        $this->method = $method;
    }
    /**
     * @return string
     */
    public function getName()
    {
        return $this->method->getName();
    }
    /**
     * @return ReflectionClass
     */
    public function getClass()
    {
        return $this->method->getDeclaringClass();
    }
}
