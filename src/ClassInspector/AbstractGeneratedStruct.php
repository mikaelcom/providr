<?php

namespace App\ClassInspector;

use ReflectionClass;
use ReflectionParameter;
use ReflectionProperty;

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
     * @var bool|ReflectionClass|null
     */
    private $structClass;
    /**
     * @var bool|ReflectionClass|null
     */
    private $arrayClass;
    /**
     * @var bool|ReflectionClass|null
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
     * @var mixed[]
     */
    private $commentValues;

    /**
     * @return ReflectionClass|ReflectionParameter|ReflectionProperty
     */
    abstract public function getReflection();

    /**
     * @return string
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
     * @param bool $onlyNames
     *
     * @return Struct[]
     *
     * @throws \ReflectionException
     */
    final public function getChildrenClasses($onlyNames = false)
    {
        if (!isset($this->childrenClasses)) {
            $childrenClasses = [];
            if ($this->isAbstractClass()) {
                $classes = [];
                if ($this->isStructClass()) {
                    $classes = $this->getSubClasses($this->getStructClass());
                } elseif ($this->isArrayClass()) {
                    $classes = $this->getSubClasses($this->getArrayClass());
                } elseif ($this->getReflection() instanceof ReflectionClass) {
                    $classes = $this->getSubClasses($this->getReflection());
                }
                /** @var ReflectionClass $class */
                foreach ($classes as $class) {
                    $childrenClasses['\\'.ltrim($class->getName(), '\\')] = $onlyNames ? '\\'.$class->getName() : new Struct($this->inspector, $class);
                }
            }
            ksort($childrenClasses);
            $this->childrenClasses = $childrenClasses;
        }

        return $this->childrenClasses;
    }

    /**
     * @return string
     *
     * @throws \App\Exception\UndefinedPropertyException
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
            $this->fileName = str_replace(realpath($this->inspector->getBasePath()).DIRECTORY_SEPARATOR, '', realpath($filePath));
        }

        return $this->fileName;
    }

    /**
     * @return ReflectionClass|null
     *
     * @throws \ReflectionException
     */
    public function getStructClass()
    {
        if (!isset($this->structClass)) {
            $this->structClass = $this->inspector->getStructClass(str_replace('[]', '', $this->getType()));
        }

        return $this->structClass;
    }

    /**
     * @return bool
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
     *
     * @throws \ReflectionException
     */
    public function getEnumClass()
    {
        if (!isset($this->enumClass)) {
            $this->enumClass = $this->inspector->getEnumClass(str_replace('[]', '', $this->getType()));
        }

        return $this->enumClass;
    }

    /**
     * @return bool
     */
    public function isEnumClass()
    {
        if (!isset($this->isEnumClass)) {
            $enumClass = $this->getEnumClass();
            $this->isEnumClass = ($enumClass instanceof ReflectionClass) && count($enumClass->getConstants()) > 0;
        }

        return $this->isEnumClass;
    }

    /**
     * @return ReflectionClass|null
     *
     * @throws \ReflectionException
     */
    public function getArrayClass()
    {
        if (!isset($this->arrayClass)) {
            $this->arrayClass = $this->inspector->getArrayClass(str_replace('[]', '', $this->getType()));
        }

        return $this->arrayClass;
    }

    /**
     * @return bool
     */
    public function isArrayClass()
    {
        if (!isset($this->isArrayClass)) {
            $arrayClass = $this->getArrayClass();
            $this->isArrayClass = $arrayClass instanceof ReflectionClass && $arrayClass->hasMethod('getAttributeName');
        }

        return $this->isArrayClass;
    }

    /**
     * @return bool
     */
    public function isArrayOfValues()
    {
        if (!isset($this->isArrayOfValues)) {
            $this->isArrayOfValues = false !== strpos($this->getType(), '[]');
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
     *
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
            $instance = call_user_func_array([
                $class->getName(),
                '__set_state',
            ], [
                $values,
            ]);
        }

        return $instance;
    }

    /**
     * @return bool
     *
     * @throws \ReflectionException
     */
    public function isRequired()
    {
        if (!isset($this->isRequired)) {
            $isRequired = false;
            $shortDescription = $this->getAnnotation($this->getReflection());
            if (!empty($shortDescription)) {
                $parts = explode("\n", $shortDescription);
                foreach ($parts as $part) {
                    $isRequired |= false !== stripos($part, 'required: true');
                    $isRequired |= false !== stripos($part, 'required: 1');
                    $isRequired |= false !== stripos($part, 'minOccurs: 1');
                }
            }
            $this->isRequired = $isRequired;
        }

        return (bool) $this->isRequired;
    }

    /**
     * @param bool $useBasicType
     *
     * @return mixed
     *
     * @throws \ReflectionException
     */
    public function getDefaultValue($useBasicType = false)
    {
        if (!isset($this->defaultValue) || $useBasicType) {
            $type = str_replace('[]', '', $this->getType());
            if ($this->isArrayOfValues() && !$useBasicType) {
                $defaultValue = null;
            } elseif ('bool' === $type || 'boolean' === $type) {
                $defaultValue = false;
            } elseif ('int' === $type || 'float' === $type) {
                $defaultValue = null;
            } else {
                $defaultValue = '';
            }
            $this->defaultValue = $this->getDocCommentValue('default', $defaultValue);
            if (!empty($this->defaultValue)) {
                switch ($type) {
                    case 'bool':
                    case 'boolean':
                        $this->defaultValue = (bool) ('true' === $this->defaultValue || true === $this->defaultValue);
                        break;
                    case 'int':
                        $this->defaultValue = (int) $this->defaultValue;
                        break;
                    case 'float':
                        $this->defaultValue = (float) $this->defaultValue;
                        break;
                }
            }
        }

        return $this->defaultValue;
    }

    /**
     * @return string
     *
     * @throws \ReflectionException
     */
    public function getPattern()
    {
        return $this->getDocCommentValue('pattern', '');
    }

    /**
     * @return int
     *
     * @throws \ReflectionException
     */
    public function getMinLength()
    {
        return (int) $this->getDocCommentValue('minLength', 0);
    }

    /**
     * @return int
     *
     * @throws \ReflectionException
     */
    public function getMaxLength()
    {
        return (int) $this->getDocCommentValue('maxLength', 0);
    }

    /**
     * @return int
     *
     * @throws \ReflectionException
     */
    public function getLength()
    {
        return (int) $this->getDocCommentValue('length', 0);
    }

    /**
     * @return string
     *
     * @throws \ReflectionException
     */
    public function getDocumentation()
    {
        return (string) $this->getDocCommentValue('documentation', '');
    }

    /**
     * @param string $name
     * @param string $fallback
     *
     * @return string
     *
     * @throws \ReflectionException
     */
    public function getDocCommentValue($name, $fallback = '')
    {
        if (!isset($this->commentValues)) {
            $this->commentValues = [];
        }
        if (!isset($this->commentValues[$name])) {
            $value = $fallback;
            $shortDescription = $this->getAnnotation($this->getReflection());
            if (!empty($shortDescription)) {
                $parts = explode("\n", $shortDescription);
                foreach ($parts as $part) {
                    if (false !== stripos($part, sprintf('%s: ', $name))) {
                        $value = trim(str_replace(sprintf('* - %s: ', $name), '', $part));
                        break;
                    }
                }
            }
            $this->commentValues[$name] = $value;
        }

        return $this->commentValues[$name];
    }

    /**
     * @param ReflectionClass $parentClass
     *
     * @return ReflectionClass[]
     *
     * @throws \ReflectionException
     */
    protected function getSubClasses(ReflectionClass $parentClass)
    {
        $subClasses = [];
        $classes = $this->inspector->getStructClasses();
        /** @var ReflectionClass $class */
        foreach ($classes as $class) {
            if ($class->getParentClass() && $class->getParentClass()->getName() === $parentClass->getName()) {
                $subClasses[] = $class;
            }
        }

        return $subClasses;
    }
}
