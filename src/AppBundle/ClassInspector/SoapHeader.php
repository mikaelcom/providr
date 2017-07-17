<?php

namespace AppBundle\ClassInspector;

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
     * @var boolean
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
        if ($this->inspector->getStructClass($classname)) {
            $this->class = new Struct($this->inspector, $this->inspector->getStructClass($classname));
        } elseif ($this->inspector->getEnumClass($classname)) {
            $this->class = new StructEnum($this->inspector, $this->inspector->getEnumClass($classname));
        } elseif ($this->inspector->getArrayClass($classname)) {
            $this->class = new StructArray($this->inspector, $this->inspector->getArrayClass($classname));
        }
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\ClassInspector\AbstractGeneratedStruct::getFilePath()
     */
    protected function getFilePath()
    {
        return $this->class->getFilePath();
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\ClassInspector\AbstractGeneratedStruct::getName()
     */
    public function getName()
    {
        return lcfirst($this->name);
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\ClassInspector\AbstractGeneratedStruct::getParameter()
     */
    public function getParameter()
    {
        return $this->class->getParameter();
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\ClassInspector\AbstractGeneratedStruct::getReflection()
     */
    public function getReflection()
    {
        return $this->class->getReflection();
    }
    /**
     * {@inheritDoc}
     * @see \AppBundle\ClassInspector\AbstractGeneratedStruct::getType()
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
            if ($enumerationClass instanceof \ReflectionClass) {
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
