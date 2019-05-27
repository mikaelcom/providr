<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfMapPointInfo ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfMapPointInfo.
 */
class ArrayOfMapPointInfo extends AbstractStructArrayBase
{
    /**
     * The MapPointInfo
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\MapPointInfo[]
     */
    public $MapPointInfo;

    /**
     * Constructor method for ArrayOfMapPointInfo.
     *
     * @uses ArrayOfMapPointInfo::setMapPointInfo()
     *
     * @param \StructType\MapPointInfo[] $mapPointInfo
     */
    public function __construct(array $mapPointInfo = [])
    {
        $this
            ->setMapPointInfo($mapPointInfo);
    }

    /**
     * Get MapPointInfo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\MapPointInfo[]|null
     */
    public function getMapPointInfo()
    {
        return isset($this->MapPointInfo) ? $this->MapPointInfo : null;
    }

    /**
     * Set MapPointInfo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\MapPointInfo[] $mapPointInfo
     *
     * @return \ArrayType\ArrayOfMapPointInfo
     */
    public function setMapPointInfo(array $mapPointInfo = [])
    {
        foreach ($mapPointInfo as $arrayOfMapPointInfoMapPointInfoItem) {
            // validation for constraint: itemType
            if (!$arrayOfMapPointInfoMapPointInfoItem instanceof \StructType\MapPointInfo) {
                throw new \InvalidArgumentException(sprintf('The MapPointInfo property can only contain items of \StructType\MapPointInfo, "%s" given', is_object($arrayOfMapPointInfoMapPointInfoItem) ? get_class($arrayOfMapPointInfoMapPointInfoItem) : gettype($arrayOfMapPointInfoMapPointInfoItem)), __LINE__);
            }
        }
        if (is_null($mapPointInfo) || (is_array($mapPointInfo) && empty($mapPointInfo))) {
            unset($this->MapPointInfo);
        } else {
            $this->MapPointInfo = $mapPointInfo;
        }

        return $this;
    }

    /**
     * Add item to MapPointInfo value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\MapPointInfo $item
     *
     * @return \ArrayType\ArrayOfMapPointInfo
     */
    public function addToMapPointInfo(\StructType\MapPointInfo $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\MapPointInfo) {
            throw new \InvalidArgumentException(sprintf('The MapPointInfo property can only contain items of \StructType\MapPointInfo, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->MapPointInfo[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\MapPointInfo|null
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
     * @return \StructType\MapPointInfo|null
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
     * @return \StructType\MapPointInfo|null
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
     * @return \StructType\MapPointInfo|null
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
     * @return \StructType\MapPointInfo|null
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
     * @return string MapPointInfo
     */
    public function getAttributeName()
    {
        return 'MapPointInfo';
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
     * @return \ArrayType\ArrayOfMapPointInfo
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
