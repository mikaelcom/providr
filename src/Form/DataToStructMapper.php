<?php

namespace App\Form;

use App\ClassInspector\Inspector;
use App\ClassInspector\AbstractGeneratedStruct;
use App\ClassInspector\StructArray;
use App\ClassInspector\Struct;
use App\ClassInspector\Property;
use App\Entity\WsdlPackage;

class DataToStructMapper
{
    /**
     * @var Inspector
     */
    protected $inspector;

    /**
     * @param Inspector $inspector
     */
    public function __construct(Inspector $inspector)
    {
        $this->inspector = $inspector;
    }

    /**
     * @return Inspector
     */
    public function getInspector()
    {
        return $this->inspector;
    }

    /**
     * @param WsdlPackage $wsdlPackage
     * @param string      $operationName
     * @param mixed[]     $data
     *
     * @return mixed
     */
    public function transformData(WsdlPackage $wsdlPackage, $operationName, $data)
    {
        $this->inspector->setWsdlPackage($wsdlPackage);

        return $this->transformOperationData($data, $operationName);
    }

    /**
     * @param mixed[] $data
     * @param string  $operationName
     *
     * @return mixed
     *
     * @throws \ReflectionException
     */
    protected function transformOperationData($data, $operationName)
    {
        return $this->transformProperties($this->inspector->getServicesOperationParameters($operationName), $data);
    }

    /**
     * @param mixed[]                 $data
     * @param AbstractGeneratedStruct $struct
     * @param bool                    $populateStructArray
     *
     * @return mixed
     *
     * @throws \ReflectionException
     */
    protected function transformStructData($data, AbstractGeneratedStruct $struct = null, $populateStructArray = false)
    {
        return $this->transformProperties($struct ? $struct->getProperties() : [], $data, $struct, $populateStructArray);
    }

    /**
     * @param string[]                $properties
     * @param mixed[]                 $data
     * @param AbstractGeneratedStruct $struct
     * @param bool                    $populateStructArray
     *
     * @return mixed[]
     *
     * @throws \ReflectionException
     */
    protected function transformProperties($properties, $data, AbstractGeneratedStruct $struct = null, $populateStructArray = false)
    {
        if (is_array($data)) {
            $stateValues = [];
            if (array_key_exists('__CLASS__', $data)) {
                $className = $data['__CLASS__'];
                if (!empty($className)) {
                    unset($data['__CLASS__']);
                    $class = $this->inspector->getStructClass($className);
                    if (!$class) {
                        $class = new StructArray($this->inspector, $this->inspector->getArrayClass($className));
                    } else {
                        $class = new Struct($this->inspector, $class);
                    }

                    return $this->transformStructData($data, $class);
                }

                return null;
            } else {
                $isArrayOfValues = $struct && $struct->isArrayOfValues() && !$populateStructArray;
                foreach ($data as $index => $parameter) {
                    if ($isArrayOfValues) {
                        $stateValues[] = $this->transformStructData($parameter, $struct, true);
                    } else {
                        $stateValues[$index] = $this->transformStructData($parameter, $properties[$index]);
                    }
                }
                if ($isArrayOfValues) {
                    return $stateValues;
                }
            }

            return $struct ? $struct->getInstanceFromStateValues($stateValues) : $stateValues;
        } elseif (is_scalar($data)) {
            if ($struct instanceof Property) {
                if ($struct->isValueAnEnumerationValue() && empty($data)) {
                    $data = null;
                } elseif ('int' === $struct->getType() && !empty($data)) {
                    $data = (int) $data;
                } elseif ('float' === $struct->getType() && !empty($data)) {
                    $data = (float) $data;
                } elseif ('bool' === $struct->getType() || 'boolean' === $struct->getType()) {
                    $data = (bool) $data;
                }
            }

            return $data;
        }
    }
}
