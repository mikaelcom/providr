<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfCihazLog ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfCihazLog.
 */
class ArrayOfCihazLog extends AbstractStructArrayBase
{
    /**
     * The CihazLog
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\CihazLog[]
     */
    public $CihazLog;

    /**
     * Constructor method for ArrayOfCihazLog.
     *
     * @uses ArrayOfCihazLog::setCihazLog()
     *
     * @param \StructType\CihazLog[] $cihazLog
     */
    public function __construct(array $cihazLog = [])
    {
        $this
            ->setCihazLog($cihazLog);
    }

    /**
     * Get CihazLog value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\CihazLog[]|null
     */
    public function getCihazLog()
    {
        return isset($this->CihazLog) ? $this->CihazLog : null;
    }

    /**
     * Set CihazLog value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\CihazLog[] $cihazLog
     *
     * @return \ArrayType\ArrayOfCihazLog
     */
    public function setCihazLog(array $cihazLog = [])
    {
        foreach ($cihazLog as $arrayOfCihazLogCihazLogItem) {
            // validation for constraint: itemType
            if (!$arrayOfCihazLogCihazLogItem instanceof \StructType\CihazLog) {
                throw new \InvalidArgumentException(sprintf('The CihazLog property can only contain items of \StructType\CihazLog, "%s" given', is_object($arrayOfCihazLogCihazLogItem) ? get_class($arrayOfCihazLogCihazLogItem) : gettype($arrayOfCihazLogCihazLogItem)), __LINE__);
            }
        }
        if (is_null($cihazLog) || (is_array($cihazLog) && empty($cihazLog))) {
            unset($this->CihazLog);
        } else {
            $this->CihazLog = $cihazLog;
        }

        return $this;
    }

    /**
     * Add item to CihazLog value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\CihazLog $item
     *
     * @return \ArrayType\ArrayOfCihazLog
     */
    public function addToCihazLog(\StructType\CihazLog $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\CihazLog) {
            throw new \InvalidArgumentException(sprintf('The CihazLog property can only contain items of \StructType\CihazLog, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->CihazLog[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\CihazLog|null
     */
    public function current()
    {
        return parent::current();
    }

    /**
     * Returns the indexed element.
     *
     * @see AbstractStructArrayBase::item()
     *
     * @param int $index
     *
     * @return \StructType\CihazLog|null
     */
    public function item($index)
    {
        return parent::item($index);
    }

    /**
     * Returns the first element.
     *
     * @see AbstractStructArrayBase::first()
     *
     * @return \StructType\CihazLog|null
     */
    public function first()
    {
        return parent::first();
    }

    /**
     * Returns the last element.
     *
     * @see AbstractStructArrayBase::last()
     *
     * @return \StructType\CihazLog|null
     */
    public function last()
    {
        return parent::last();
    }

    /**
     * Returns the element at the offset.
     *
     * @see AbstractStructArrayBase::offsetGet()
     *
     * @param int $offset
     *
     * @return \StructType\CihazLog|null
     */
    public function offsetGet($offset)
    {
        return parent::offsetGet($offset);
    }

    /**
     * Returns the attribute name.
     *
     * @see AbstractStructArrayBase::getAttributeName()
     *
     * @return string CihazLog
     */
    public function getAttributeName()
    {
        return 'CihazLog';
    }

    /**
     * Method called when an object has been exported with var_export() functions
     * It allows to return an object instantiated with the values.
     *
     * @see AbstractStructArrayBase::__set_state()
     *
     * @uses AbstractStructArrayBase::__set_state()
     *
     * @param array $array the exported values
     *
     * @return \ArrayType\ArrayOfCihazLog
     */
    public static function __set_state(array $array)
    {
        return parent::__set_state($array);
    }

    /**
     * Method returning the class name.
     *
     * @return string __CLASS__
     */
    public function __toString()
    {
        return __CLASS__;
    }
}
