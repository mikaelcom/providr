<?php

namespace AppBundle\Form;

use AppBundle\ClassInspector\Inspector;
use AppBundle\ClassInspector\AbstractGeneratedStruct;
use AppBundle\ClassInspector\StructArray;
use AppBundle\ClassInspector\Struct;
use AppBundle\ClassInspector\Property;
use AppBundle\Entity\WsdlPackage;

class DataToStructMapper
{
    /**
     * @var Inspector $inspector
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
     * @param string $operationName
     * @param mixed[] $data
     */
    public function transformData(WsdlPackage $wsdlPackage, $operationName, $data)
    {
        $this->inspector->setWsdlPackage($wsdlPackage);
        return $this->transformOperationData($data, $operationName);
    }
    /**
     * @param mixed[] $data
     * @param string $operationName
     * @return mixed
     */
    protected function transformOperationData($data, $operationName)
    {
        return $this->transformProperties($this->inspector->getServicesOperationParameters($operationName), $data);
    }
    /**
     * @param mixed[] $data
     * @param AbstractGeneratedStruct $struct
     * @param string $populateStructArray
     * @return mixed
     */
    protected function transformStructData($data, AbstractGeneratedStruct $struct = null, $populateStructArray = false)
    {
        return $this->transformProperties($struct ? $struct->getProperties() : [], $data, $struct, $populateStructArray);
    }
    /**
     * @param string[] $properties
     * @param mixed[] $data
     * @param AbstractGeneratedStruct $struct
     * @param string $populateStructArray
     * @return mixed[]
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
                } elseif ($struct->getType() === 'int' && !empty($data)) {
                    $data = (int) $data;
                } elseif ($struct->getType() === 'float' && !empty($data)) {
                    $data = (float) $data;
                } elseif ($struct->getType() === 'bool' || $struct->getType() === 'boolean') {
                    $data = (bool) $data;
                }
            }
            return $data;
        }
    }
}
