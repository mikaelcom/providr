<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfArrayOfArrayOfdouble ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfArrayOfArrayOfdouble.
 */
class ArrayOfArrayOfArrayOfdouble extends AbstractStructArrayBase
{
    /**
     * The ArrayOfArrayOfdouble
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfArrayOfdouble[]
     */
    public $ArrayOfArrayOfdouble;

    /**
     * Constructor method for ArrayOfArrayOfArrayOfdouble.
     *
     * @uses ArrayOfArrayOfArrayOfdouble::setArrayOfArrayOfdouble()
     *
     * @param \ArrayType\ArrayOfArrayOfdouble[] $arrayOfArrayOfdouble
     */
    public function __construct(array $arrayOfArrayOfdouble = [])
    {
        $this
            ->setArrayOfArrayOfdouble($arrayOfArrayOfdouble);
    }

    /**
     * Get ArrayOfArrayOfdouble value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfArrayOfdouble[]|null
     */
    public function getArrayOfArrayOfdouble()
    {
        return isset($this->ArrayOfArrayOfdouble) ? $this->ArrayOfArrayOfdouble : null;
    }

    /**
     * Set ArrayOfArrayOfdouble value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \ArrayType\ArrayOfArrayOfdouble[] $arrayOfArrayOfdouble
     *
     * @return \ArrayType\ArrayOfArrayOfArrayOfdouble
     */
    public function setArrayOfArrayOfdouble(array $arrayOfArrayOfdouble = [])
    {
        foreach ($arrayOfArrayOfdouble as $arrayOfArrayOfArrayOfdoubleArrayOfArrayOfdoubleItem) {
            // validation for constraint: itemType
            if (!$arrayOfArrayOfArrayOfdoubleArrayOfArrayOfdoubleItem instanceof \ArrayType\ArrayOfArrayOfdouble) {
                throw new \InvalidArgumentException(sprintf('The ArrayOfArrayOfdouble property can only contain items of \ArrayType\ArrayOfArrayOfdouble, "%s" given', is_object($arrayOfArrayOfArrayOfdoubleArrayOfArrayOfdoubleItem) ? get_class($arrayOfArrayOfArrayOfdoubleArrayOfArrayOfdoubleItem) : gettype($arrayOfArrayOfArrayOfdoubleArrayOfArrayOfdoubleItem)), __LINE__);
            }
        }
        if (is_null($arrayOfArrayOfdouble) || (is_array($arrayOfArrayOfdouble) && empty($arrayOfArrayOfdouble))) {
            unset($this->ArrayOfArrayOfdouble);
        } else {
            $this->ArrayOfArrayOfdouble = $arrayOfArrayOfdouble;
        }

        return $this;
    }

    /**
     * Add item to ArrayOfArrayOfdouble value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \ArrayType\ArrayOfArrayOfdouble $item
     *
     * @return \ArrayType\ArrayOfArrayOfArrayOfdouble
     */
    public function addToArrayOfArrayOfdouble(\ArrayType\ArrayOfArrayOfdouble $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \ArrayType\ArrayOfArrayOfdouble) {
            throw new \InvalidArgumentException(sprintf('The ArrayOfArrayOfdouble property can only contain items of \ArrayType\ArrayOfArrayOfdouble, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->ArrayOfArrayOfdouble[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \ArrayType\ArrayOfArrayOfdouble|null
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
     * @return \ArrayType\ArrayOfArrayOfdouble|null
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
     * @return \ArrayType\ArrayOfArrayOfdouble|null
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
     * @return \ArrayType\ArrayOfArrayOfdouble|null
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
     * @return \ArrayType\ArrayOfArrayOfdouble|null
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
     * @return string ArrayOfArrayOfdouble
     */
    public function getAttributeName()
    {
        return 'ArrayOfArrayOfdouble';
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
     * @return \ArrayType\ArrayOfArrayOfArrayOfdouble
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
