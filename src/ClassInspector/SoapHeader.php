<?php

namespace App\ClassInspector;

use ReflectionClass;

class SoapHeader extends AbstractGeneratedStruct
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
     * @var bool
     */
    protected $required;
    /**
     * @var Struct
     */
    protected $class;
    /**
     * @var string[]
     */
    protected $enumerationValues;

    /**
     * @param Inspector $inspector
     * @param string    $name
     * @param string    $namespace
     * @param string    $classname
     * @param bool      $required
     *
     * @throws \ReflectionException
     */
    public function __construct(Inspector $inspector, $name, $namespace, $classname, $required)
    {
        parent::__construct($inspector);
        $this->name = $name;
        $this->namespace = $namespace;
        $this->classname = $classname;
        $this->required = $required;
        if ($this->inspector->getStructClass($classname)) {
            $this->class = new Struct($this->inspector, $this->inspector->getStructClass($classname));
        } elseif ($this->inspector->getEnumClass($classname)) {
            $this->class = new StructEnum($this->inspector, $this->inspector->getEnumClass($classname));
        } elseif ($this->inspector->getArrayClass($classname)) {
            $this->class = new StructArray($this->inspector, $this->inspector->getArrayClass($classname));
        }
    }

    /**
     * {@inheritdoc}
     *
     * @see App\ClassInspector\AbstractGeneratedStruct::getFilePath()
     */
    protected function getFilePath()
    {
        return $this->class->getFilePath();
    }

    /**
     * {@inheritdoc}
     *
     * @see App\ClassInspector\AbstractGeneratedStruct::getName()
     */
    public function getName()
    {
        return lcfirst($this->name);
    }

    /**
     * {@inheritdoc}
     *
     * @see App\ClassInspector\AbstractGeneratedStruct::getParameter()
     */
    public function getParameter()
    {
        return $this->class->getParameter();
    }

    /**
     * {@inheritdoc}
     *
     * @see App\ClassInspector\AbstractGeneratedStruct::getReflection()
     */
    public function getReflection()
    {
        return $this->class->getReflection();
    }

    /**
     * {@inheritdoc}
     *
     * @see App\ClassInspector\AbstractGeneratedStruct::getType()
     */
    public function getType()
    {
        return $this->class->getType();
    }

    /**
     * @return array
     */
    public function getUsedEnumerationValues()
    {
        if (!isset($this->enumerationValues)) {
            $values = [];
            $enumerationClass = $this->class->getReflection();
            if ($enumerationClass instanceof ReflectionClass) {
                $constants = $enumerationClass->getConstants();
                foreach ($constants as $value) {
                    $values[$value] = $value;
                }
            }
            asort($values);
            $this->enumerationValues = $values;
        }

        return $this->enumerationValues;
    }
}
