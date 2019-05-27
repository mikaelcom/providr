<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfCustomPlaceLocation ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfCustomPlaceLocation.
 */
class ArrayOfCustomPlaceLocation extends AbstractStructArrayBase
{
    /**
     * The CustomPlaceLocation
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\CustomPlaceLocation[]
     */
    public $CustomPlaceLocation;

    /**
     * Constructor method for ArrayOfCustomPlaceLocation.
     *
     * @uses ArrayOfCustomPlaceLocation::setCustomPlaceLocation()
     *
     * @param \StructType\CustomPlaceLocation[] $customPlaceLocation
     */
    public function __construct(array $customPlaceLocation = [])
    {
        $this
            ->setCustomPlaceLocation($customPlaceLocation);
    }

    /**
     * Get CustomPlaceLocation value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\CustomPlaceLocation[]|null
     */
    public function getCustomPlaceLocation()
    {
        return isset($this->CustomPlaceLocation) ? $this->CustomPlaceLocation : null;
    }

    /**
     * Set CustomPlaceLocation value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\CustomPlaceLocation[] $customPlaceLocation
     *
     * @return \ArrayType\ArrayOfCustomPlaceLocation
     */
    public function setCustomPlaceLocation(array $customPlaceLocation = [])
    {
        foreach ($customPlaceLocation as $arrayOfCustomPlaceLocationCustomPlaceLocationItem) {
            // validation for constraint: itemType
            if (!$arrayOfCustomPlaceLocationCustomPlaceLocationItem instanceof \StructType\CustomPlaceLocation) {
                throw new \InvalidArgumentException(sprintf('The CustomPlaceLocation property can only contain items of \StructType\CustomPlaceLocation, "%s" given', is_object($arrayOfCustomPlaceLocationCustomPlaceLocationItem) ? get_class($arrayOfCustomPlaceLocationCustomPlaceLocationItem) : gettype($arrayOfCustomPlaceLocationCustomPlaceLocationItem)), __LINE__);
            }
        }
        if (is_null($customPlaceLocation) || (is_array($customPlaceLocation) && empty($customPlaceLocation))) {
            unset($this->CustomPlaceLocation);
        } else {
            $this->CustomPlaceLocation = $customPlaceLocation;
        }

        return $this;
    }

    /**
     * Add item to CustomPlaceLocation value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\CustomPlaceLocation $item
     *
     * @return \ArrayType\ArrayOfCustomPlaceLocation
     */
    public function addToCustomPlaceLocation(\StructType\CustomPlaceLocation $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\CustomPlaceLocation) {
            throw new \InvalidArgumentException(sprintf('The CustomPlaceLocation property can only contain items of \StructType\CustomPlaceLocation, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->CustomPlaceLocation[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\CustomPlaceLocation|null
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
     * @return \StructType\CustomPlaceLocation|null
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
     * @return \StructType\CustomPlaceLocation|null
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
     * @return \StructType\CustomPlaceLocation|null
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
     * @return \StructType\CustomPlaceLocation|null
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
     * @return string CustomPlaceLocation
     */
    public function getAttributeName()
    {
        return 'CustomPlaceLocation';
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
     * @return \ArrayType\ArrayOfCustomPlaceLocation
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
