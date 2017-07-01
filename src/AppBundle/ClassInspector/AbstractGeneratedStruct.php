<?php

namespace AppBundle\ClassInspector;

use TokenReflection\ReflectionClass;
use TokenReflection\ReflectionBase;
use TokenReflection\ReflectionProperty;

abstract class AbstractGeneratedStruct extends AbstractInspectorAware
{
    /**
     * @return ReflectionBase|ReflectionClass
     */
    abstract public function getReflection();
    /**
     * @return ReflectionBase
     */
    abstract protected function getFilePath();
    /**
     * @return mixed|string
     */
    abstract public function getName();
    /**
     * @return mixed|string
     */
    abstract public function getType();
    /**
     * @return Parameter
     */
    abstract public function getParameter();
    /**
     * @return bool
     */
    final public function isAbstractClass()
    {
        if ($this->isStructClass()) {
            return $this->getStructClass()->isAbstract();
        } elseif ($this->isArrayClass()) {
            return $this->getArrayClass()->isAbstract();
        } elseif ($this->getReflection() instanceof ReflectionClass) {
            return $this->getReflection()->isAbstract();
        }
        return false;
    }
    /**
     * @return Struct[]
     */
    final public function getChildrenClasses($onlyNames = false)
    {
        $childrenClasses = [];
        if ($this->isAbstractClass()) {
            $classes = [];
            if ($this->isStructClass()) {
                $classes = $this->getStructClass()->getDirectSubclasses();
            } elseif ($this->isArrayClass()) {
                $classes = $this->getArrayClass()->getDirectSubclasses();
            } elseif ($this->getReflection() instanceof ReflectionClass) {
                $classes = $this->getReflection()->getDirectSubclasses();
            }
            /** @var ReflectionClass $class */
            foreach ($classes as $class) {
                $childrenClasses['\\' . $class->getName()] = $onlyNames ? '\\' . $class->getName() : new Struct($this->inspector, $class);
            }
        }
        return $childrenClasses;
    }
    /**
     * @return string
     */
    final public function getFileName()
    {
        $filePath = $this->getFilePath();
        // in this case we want the fileName of the class that contains the Struct(Array)
        // instead of the fileName that contains this property
        if ($this->isArrayClass()) {
            $filePath = $this->getArrayClass()->getFileName();
        } elseif ($this->isStructClass()) {
            $filePath = $this->getStructClass()->getFileName();
        }
        return str_replace($this->inspector->getBasePath(), '', $filePath);
    }
    /**
     * @return ReflectionClass|null
     */
    public function getStructClass()
    {
        return $this->inspector->getStructClass(str_replace('[]', '', $this->getType()));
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
        return $this->inspector->getEnumClass(str_replace('[]', '', $this->getType()));
    }
    /**
     * @return boolean
     */
    public function isEnumClass()
    {
        $enumClass = $this->getEnumClass();
        return ($enumClass instanceof ReflectionClass) && count($enumClass->getOwnConstants()) > 0;
    }
    /**
     * @return ReflectionClass|null
     */
    public function getArrayClass()
    {
        return $this->inspector->getArrayClass(str_replace('[]', '', $this->getType()));
    }
    /**
     * @return boolean
     */
    public function isArrayClass()
    {
        $arrayClass = $this->getArrayClass();
        return $arrayClass instanceof ReflectionClass && $arrayClass->hasOwnMethod('getAttributeName');
    }
    /**
     * @return AbstractGeneratedStruct[]|Property[]|Struct[]|StructArray[]|Parameter[]
     */
    public function getProperties()
    {
        $properties = array();
        $classProperties = array();
        if ($this->isStructClass()) {
            $classProperties = $this->getStructClass()->getProperties();
        } elseif ($this->isArrayClass()) {
            $classProperties = $this->getArrayClass()->getProperties();
        }
        /** @var ReflectionProperty $property */
        foreach ($classProperties as $property) {
            $properties[$property->getName()] = new Property($this->inspector, $this->getParameter(), $property);
        }
        return $properties;
    }
    /**
     * @param array $values
     * @return object
     */
    public function getInstanceFromStateValues(array $values)
    {
        $instance = null;
        if ($this->isStructClass()) {
            $class = $this->getStructClass();
        } elseif ($this->isArrayClass()) {
            $class = $this->getArrayClass();
        } elseif ($this->getReflection() instanceof ReflectionClass) {
            $class = $this->getReflection();
        }
        if ($class instanceof ReflectionClass) {
            $parentClass = $class->getParentClass();
            while ($parentClass instanceof ReflectionClass) {
                require_once $parentClass->getFileName();
                $parentClass = $parentClass->getParentClass();
            }
            require_once $class->getFileName();
            $instance = $class->newInstanceWithoutConstructor();
            foreach ($values as $name => $value) {
                $instance->{$name} = $value;
            }
        }
        return $instance;
    }
}
