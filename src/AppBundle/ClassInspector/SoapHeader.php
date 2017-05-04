<?php

namespace AppBundle\ClassInspector;

use TokenReflection\ReflectionClass;

class SoapHeader extends AbstractInspectorAware
{
    /**
     * @var string
     */
    protected $name;
    /**
     * @var string
     */
    protected $namespace;
    /**
     * @var string
     */
    protected $classname;
    /**
     * @var boolean
     */
    protected $required;
    /**
     * @var ReflectionClass
     */
    protected $class;
    /**
     * @param Inspector $inspector
     * @param string $name
     * @param string $namespace
     * @param string $classname
     * @param boolean $required
     */
    public function __construct(Inspector $inspector, $name, $namespace, $classname, $required)
    {
        parent::__construct($inspector);
        $this->name = $name;
        $this->namespace = $namespace;
        $this->classname = $classname;
        $this->required = $required;
        $this->class = $this->inspector->getStructClass($classname);
    }
    /**
     * @return ReflectionClass
     */
    public function getClass()
    {
        return $this->class;
    }
}
