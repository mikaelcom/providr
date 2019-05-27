<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfPin ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfPin.
 */
class ArrayOfPin extends AbstractStructArrayBase
{
    /**
     * The Pin
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\Pin[]
     */
    public $Pin;

    /**
     * Constructor method for ArrayOfPin.
     *
     * @uses ArrayOfPin::setPin()
     *
     * @param \StructType\Pin[] $pin
     */
    public function __construct(array $pin = [])
    {
        $this
            ->setPin($pin);
    }

    /**
     * Get Pin value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\Pin[]|null
     */
    public function getPin()
    {
        return isset($this->Pin) ? $this->Pin : null;
    }

    /**
     * Set Pin value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\Pin[] $pin
     *
     * @return \ArrayType\ArrayOfPin
     */
    public function setPin(array $pin = [])
    {
        foreach ($pin as $arrayOfPinPinItem) {
            // validation for constraint: itemType
            if (!$arrayOfPinPinItem instanceof \StructType\Pin) {
                throw new \InvalidArgumentException(sprintf('The Pin property can only contain items of \StructType\Pin, "%s" given', is_object($arrayOfPinPinItem) ? get_class($arrayOfPinPinItem) : gettype($arrayOfPinPinItem)), __LINE__);
            }
        }
        if (is_null($pin) || (is_array($pin) && empty($pin))) {
            unset($this->Pin);
        } else {
            $this->Pin = $pin;
        }

        return $this;
    }

    /**
     * Add item to Pin value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\Pin $item
     *
     * @return \ArrayType\ArrayOfPin
     */
    public function addToPin(\StructType\Pin $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\Pin) {
            throw new \InvalidArgumentException(sprintf('The Pin property can only contain items of \StructType\Pin, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->Pin[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\Pin|null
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
     * @return \StructType\Pin|null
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
     * @return \StructType\Pin|null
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
     * @return \StructType\Pin|null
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
     * @return \StructType\Pin|null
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
     * @return string Pin
     */
    public function getAttributeName()
    {
        return 'Pin';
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
     * @return \ArrayType\ArrayOfPin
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
