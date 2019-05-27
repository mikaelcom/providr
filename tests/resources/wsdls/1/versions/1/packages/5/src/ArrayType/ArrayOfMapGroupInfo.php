<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfMapGroupInfo ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfMapGroupInfo.
 */
class ArrayOfMapGroupInfo extends AbstractStructArrayBase
{
    /**
     * The MapGroupInfo
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\MapGroupInfo[]
     */
    public $MapGroupInfo;

    /**
     * Constructor method for ArrayOfMapGroupInfo.
     *
     * @uses ArrayOfMapGroupInfo::setMapGroupInfo()
     *
     * @param \StructType\MapGroupInfo[] $mapGroupInfo
     */
    public function __construct(array $mapGroupInfo = [])
    {
        $this
            ->setMapGroupInfo($mapGroupInfo);
    }

    /**
     * Get MapGroupInfo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\MapGroupInfo[]|null
     */
    public function getMapGroupInfo()
    {
        return isset($this->MapGroupInfo) ? $this->MapGroupInfo : null;
    }

    /**
     * Set MapGroupInfo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\MapGroupInfo[] $mapGroupInfo
     *
     * @return \ArrayType\ArrayOfMapGroupInfo
     */
    public function setMapGroupInfo(array $mapGroupInfo = [])
    {
        foreach ($mapGroupInfo as $arrayOfMapGroupInfoMapGroupInfoItem) {
            // validation for constraint: itemType
            if (!$arrayOfMapGroupInfoMapGroupInfoItem instanceof \StructType\MapGroupInfo) {
                throw new \InvalidArgumentException(sprintf('The MapGroupInfo property can only contain items of \StructType\MapGroupInfo, "%s" given', is_object($arrayOfMapGroupInfoMapGroupInfoItem) ? get_class($arrayOfMapGroupInfoMapGroupInfoItem) : gettype($arrayOfMapGroupInfoMapGroupInfoItem)), __LINE__);
            }
        }
        if (is_null($mapGroupInfo) || (is_array($mapGroupInfo) && empty($mapGroupInfo))) {
            unset($this->MapGroupInfo);
        } else {
            $this->MapGroupInfo = $mapGroupInfo;
        }

        return $this;
    }

    /**
     * Add item to MapGroupInfo value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\MapGroupInfo $item
     *
     * @return \ArrayType\ArrayOfMapGroupInfo
     */
    public function addToMapGroupInfo(\StructType\MapGroupInfo $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\MapGroupInfo) {
            throw new \InvalidArgumentException(sprintf('The MapGroupInfo property can only contain items of \StructType\MapGroupInfo, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->MapGroupInfo[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\MapGroupInfo|null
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
     * @return \StructType\MapGroupInfo|null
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
     * @return \StructType\MapGroupInfo|null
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
     * @return \StructType\MapGroupInfo|null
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
     * @return \StructType\MapGroupInfo|null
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
     * @return string MapGroupInfo
     */
    public function getAttributeName()
    {
        return 'MapGroupInfo';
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
     * @return \ArrayType\ArrayOfMapGroupInfo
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
