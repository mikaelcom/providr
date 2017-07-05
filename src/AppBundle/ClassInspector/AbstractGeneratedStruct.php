<?php

namespace AppBundle\ClassInspector;

use TokenReflection\ReflectionClass;
use TokenReflection\ReflectionBase;
use TokenReflection\ReflectionProperty;
use TokenReflection\ReflectionAnnotation;

abstract class AbstractGeneratedStruct extends AbstractInspectorAware
{
    /**
     * @var bool
     */
    private $isAbstractClass;
    /**
     * @var ReflectionClass[]|string[]
     */
    private $childrenClasses;
    /**
     * @var string
     */
    private $fileName;
    /**
     * @var null|bool|ReflectionClass
     */
    private $structClass;
    /**
     * @var null|bool|ReflectionClass
     */
    private $arrayClass;
    /**
     * @var null|bool|ReflectionClass
     */
    private $enumClass;
    /**
     * @var bool
     */
    private $isStructClass;
    /**
     * @var bool
     */
    private $isArrayClass;
    /**
     * @var bool
     */
    private $isEnumClass;
    /**
     * @var bool
     */
    private $isArrayOfValues;
    /**
     * @var AbstractGeneratedStruct[]|Property[]|Struct[]|StructArray[]|Parameter[]
     */
    private $properties;
    /**
     * @var bool
     */
    private $isRequired;
    /**
     * @var mixed
     */
    private $defaultValue;
    /**
     * @var string
     */
    private $pattern;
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
        if (!isset($this->isAbstractClass)) {
            if ($this->isStructClass()) {
                $this->isAbstractClass = $this->getStructClass()->isAbstract();
            } elseif ($this->isArrayClass()) {
                $this->isAbstractClass = $this->getArrayClass()->isAbstract();
            } elseif ($this->getReflection() instanceof ReflectionClass) {
                $this->isAbstractClass = $this->getReflection()->isAbstract();
            }
        }
        return $this->isAbstractClass;
    }
    /**
     * @return Struct[]
     */
    final public function getChildrenClasses($onlyNames = false)
    {
        if (!isset($this->childrenClasses)) {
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
            ksort($childrenClasses);
            $this->childrenClasses = $childrenClasses;
        }
        return $this->childrenClasses;
    }
    /**
     * @return string
     */
    final public function getFileName()
    {
        if (!isset($this->fileName)) {
            $filePath = $this->getFilePath();
            // in this case we want the fileName of the class that contains the Struct(Array)
            // instead of the fileName that contains this property
            if ($this->isArrayClass()) {
                $filePath = $this->getArrayClass()->getFileName();
            } elseif ($this->isStructClass()) {
                $filePath = $this->getStructClass()->getFileName();
            }
            $this->fileName = str_replace($this->inspector->getBasePath(), '', $filePath);
        }
        return $this->fileName;
    }
    /**
     * @return ReflectionClass|null
     */
    public function getStructClass()
    {
        if (!isset($this->structClass)) {
            $this->structClass = $this->inspector->getStructClass(str_replace('[]', '', $this->getType()));
        }
        return $this->structClass;
    }
    /**
     * @return boolean
     */
    public function isStructClass()
    {
        if (!isset($this->isStructClass)) {
            $this->isStructClass = $this->getStructClass() instanceof ReflectionClass;
        }
        return $this->isStructClass;
    }
    /**
     * @return ReflectionClass|null
     */
    public function getEnumClass()
    {
        if (!isset($this->enumClass)) {
            $this->enumClass = $this->inspector->getEnumClass(str_replace('[]', '', $this->getType()));
        }
        return $this->enumClass;
    }
    /**
     * @return boolean
     */
    public function isEnumClass()
    {
        if (!isset($this->isEnumClass)) {
            $enumClass = $this->getEnumClass();
            $this->isEnumClass = ($enumClass instanceof ReflectionClass) && count($enumClass->getOwnConstants()) > 0;
        }
        return $this->isEnumClass;
    }
    /**
     * @return ReflectionClass|null
     */
    public function getArrayClass()
    {
        if (!isset($this->arrayClass)) {
            $this->arrayClass = $this->inspector->getArrayClass(str_replace('[]', '', $this->getType()));
        }
        return $this->arrayClass;
    }
    /**
     * @return boolean
     */
    public function isArrayClass()
    {
        if (!isset($this->isArrayClass)) {
            $arrayClass = $this->getArrayClass();
            $this->isArrayClass = $arrayClass instanceof ReflectionClass && $arrayClass->hasOwnMethod('getAttributeName');
        }
        return $this->isArrayClass;
    }
    /**
     * @return bool
     */
    public function isArrayOfValues()
    {
        if (!isset($this->isArrayOfValues)) {
            $this->isArrayOfValues = strpos($this->getType(), '[]') !== false;
        }
        return $this->isArrayOfValues;
    }
    /**
     * @return AbstractGeneratedStruct[]|Property[]|Struct[]|StructArray[]|Parameter[]
     */
    public function getProperties()
    {
        if (!isset($this->properties)) {
            $properties = [];
            $classProperties = [];
            if ($this->isStructClass()) {
                $classProperties = $this->getStructClass()->getProperties();
            } elseif ($this->isArrayClass()) {
                $classProperties = $this->getArrayClass()->getProperties();
            }
            /** @var ReflectionProperty $property */
            foreach ($classProperties as $property) {
                $properties[$property->getName()] = new Property($this->inspector, $this->getParameter(), $property);
            }
            $this->properties = $properties;
        }
        return $this->properties;
    }
    /**
     * @param array $values
     * @return object
     */
    public function getInstanceFromStateValues(array $values)
    {
        $class = null;
        $instance = null;
        if ($this->isStructClass()) {
            $class = $this->getStructClass();
        } elseif ($this->isArrayClass()) {
            $class = $this->getArrayClass();
        } elseif ($this->getReflection() instanceof ReflectionClass) {
            $class = $this->getReflection();
        }
        if ($class instanceof ReflectionClass) {
            $instance = call_user_func_array(array(
                $class->getName(),
                '__set_state',
            ), [
                $values,
            ]);
        }
        return $instance;
    }
    /**
     * @return bool
     */
    public function isRequired()
    {
        if (!isset($this->isRequired)) {
            $isRequired = false;
            $shortDescription = $this->getReflection()->getAnnotation(ReflectionAnnotation::SHORT_DESCRIPTION);
            if (!empty($shortDescription)) {
                $parts = explode("\n", $shortDescription);
                foreach ($parts as $part) {
                    $isRequired |= stripos($part, 'required: true') !== false;
                    $isRequired |= stripos($part, 'required: 1') !== false;
                    $isRequired |= stripos($part, 'minOccurs: 1') !== false;
                }
            }
            $this->isRequired = $isRequired;
        }
        return (bool) $this->isRequired;
    }
    /**
     * @return mixed
     */
    public function getDefaultValue($useBasicType = false)
    {
        if (!isset($this->defaultValue) || $useBasicType) {
            if ($this->isArrayOfValues() && !$useBasicType) {
                $defaultValue = [];
            } elseif ($this->getType() === 'bool' || $this->getType() === 'boolean') {
                $defaultValue = false;
            } elseif ($this->getType() === 'int' || $this->getType() === 'float') {
                $defaultValue = null;
            } else {
                $defaultValue = '';
            }
            $shortDescription = $this->getReflection()->getAnnotation(ReflectionAnnotation::SHORT_DESCRIPTION);
            if (!empty($shortDescription)) {
                $parts = explode("\n", $shortDescription);
                foreach ($parts as $part) {
                    if (stripos($part, 'default: ') !== false) {
                        $defaultValue = str_replace('- default: ', '', $part);
                        break;
                    }
                }
            }
            $this->defaultValue = $defaultValue;
        }
        return $this->defaultValue;
    }
    /**
     * @return bool
     */
    public function getPattern()
    {
        if (!isset($this->pattern)) {
            $pattern = '';
            $shortDescription = $this->getReflection()->getAnnotation(ReflectionAnnotation::SHORT_DESCRIPTION);
            if (!empty($shortDescription)) {
                $parts = explode("\n", $shortDescription);
                foreach ($parts as $part) {
                    if (stripos($part, 'pattern: ') !== false) {
                        $pattern = str_replace('- pattern: ', '', $part);
                        break;
                    }
                }
            }
            $this->pattern = $pattern;
        }
        return $this->pattern;
    }
}
