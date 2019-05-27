<?php

namespace App\ClassInspector;

use ReflectionClass;
use ReflectionMethod;
use ReflectionProperty;

class Property extends AbstractGeneratedStruct
{
    /**
     * @var AbstractGeneratedStruct
     */
    protected $parameter;
    /**
     * @var ReflectionProperty
     */
    protected $property;
    /**
     * @var string[]
     */
    private $enumerationValues;
    /**
     * @var bool
     */
    private $isValueAnEnumerationValue;

    /**
     * @param Inspector               $inspector
     * @param AbstractGeneratedStruct $parameter
     * @param ReflectionProperty      $property
     */
    public function __construct(Inspector $inspector, AbstractGeneratedStruct $parameter, ReflectionProperty $property)
    {
        parent::__construct($inspector);
        $this->parameter = $parameter;
        $this->property = $property;
    }

    /**
     * @return mixed|string
     */
    public function getName()
    {
        return $this->property->getName();
    }

    /**
     * @return mixed|string
     *
     * @throws \ReflectionException
     */
    public function getType()
    {
        return $this->getAnnotation($this->property, 'var');
    }

    /**
     * @return AbstractGeneratedStruct
     */
    public function getParameter()
    {
        return $this->parameter;
    }

    /**
     * @return ReflectionMethod
     *
     * @throws \ReflectionException
     */
    public function getSetterMethod()
    {
        return $this->property->getDeclaringClass()->getMethod('set'.ucfirst($this->getName()));
    }

    /**
     * @return string|string[]
     *
     * @throws \ReflectionException
     */
    public function getSetterMethodUsesAnnotations()
    {
        $setterMethod = $this->getSetterMethod();
        if ($setterMethod instanceof ReflectionMethod) {
            $annotations = $this->getAnnotation($setterMethod, 'uses');

            return is_array($annotations) ? $annotations : [
                $annotations,
            ];
        }

        return [];
    }

    /**
     * @return string|null
     *
     * @throws \ReflectionException
     */
    public function getUsedEnumerationClassInSetter()
    {
        $usedEnumerationClass = null;
        $setterAnnotations = $this->getSetterMethodUsesAnnotations();
        foreach ($setterAnnotations as $setterAnnotation) {
            $matches = [];
            preg_match('/(.*)::valueIsValid/', $setterAnnotation, $matches);
            if (2 === count($matches)) {
                $usedEnumerationClass = $matches[1];
                break;
            }
        }

        return $usedEnumerationClass;
    }

    /**
     * @return bool
     *
     * @throws \ReflectionException
     */
    public function isValueAnEnumerationValue()
    {
        if (!isset($this->isValueAnEnumerationValue)) {
            $this->isValueAnEnumerationValue = !empty($this->getUsedEnumerationClassInSetter());
        }

        return $this->isValueAnEnumerationValue;
    }

    /**
     * @return array
     *
     * @throws \ReflectionException
     */
    public function getUsedEnumerationValues()
    {
        if (!isset($this->enumerationValues)) {
            $values = [];
            if ($this->isValueAnEnumerationValue()) {
                $enumerationClass = $this->inspector->getEnumClass($this->getUsedEnumerationClassInSetter());
                if ($enumerationClass instanceof ReflectionClass) {
                    $constants = $enumerationClass->getConstants();
                    foreach ($constants as $value) {
                        $values[$value] = $value;
                    }
                }
            }
            asort($values);
            $this->enumerationValues = $values;
        }

        return $this->enumerationValues;
    }

    /**
     * @return string
     *
     * @throws \App\Exception\UndefinedPropertyException
     */
    protected function getFilePath()
    {
        return $this->parameter->getFileName();
    }

    /**
     * @return ReflectionProperty
     */
    public function getReflection()
    {
        return $this->property;
    }

    /**
     * {@inheritdoc}
     *
     * @see App\ClassInspector\AbstractGeneratedStruct::getInstanceFromStateValues()
     */
    public function getInstanceFromStateValues(array $values)
    {
        if ($this->isValueAnEnumerationValue() && array_key_exists($this->getName(), $values)) {
            return $values[$this->getName()];
        }

        return parent::getInstanceFromStateValues($values);
    }
}
