<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfArrayOfdouble ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfArrayOfdouble.
 */
class ArrayOfArrayOfdouble extends AbstractStructArrayBase
{
    /**
     * The ArrayOfdouble
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \ArrayType\ArrayOfdouble[]
     */
    public $ArrayOfdouble;

    /**
     * Constructor method for ArrayOfArrayOfdouble.
     *
     * @uses ArrayOfArrayOfdouble::setArrayOfdouble()
     *
     * @param \ArrayType\ArrayOfdouble[] $arrayOfdouble
     */
    public function __construct(array $arrayOfdouble = [])
    {
        $this
            ->setArrayOfdouble($arrayOfdouble);
    }

    /**
     * Get ArrayOfdouble value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \ArrayType\ArrayOfdouble[]|null
     */
    public function getArrayOfdouble()
    {
        return isset($this->ArrayOfdouble) ? $this->ArrayOfdouble : null;
    }

    /**
     * Set ArrayOfdouble value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \ArrayType\ArrayOfdouble[] $arrayOfdouble
     *
     * @return \ArrayType\ArrayOfArrayOfdouble
     */
    public function setArrayOfdouble(array $arrayOfdouble = [])
    {
        foreach ($arrayOfdouble as $arrayOfArrayOfdoubleArrayOfdoubleItem) {
            // validation for constraint: itemType
            if (!$arrayOfArrayOfdoubleArrayOfdoubleItem instanceof \ArrayType\ArrayOfdouble) {
                throw new \InvalidArgumentException(sprintf('The ArrayOfdouble property can only contain items of \ArrayType\ArrayOfdouble, "%s" given', is_object($arrayOfArrayOfdoubleArrayOfdoubleItem) ? get_class($arrayOfArrayOfdoubleArrayOfdoubleItem) : gettype($arrayOfArrayOfdoubleArrayOfdoubleItem)), __LINE__);
            }
        }
        if (is_null($arrayOfdouble) || (is_array($arrayOfdouble) && empty($arrayOfdouble))) {
            unset($this->ArrayOfdouble);
        } else {
            $this->ArrayOfdouble = $arrayOfdouble;
        }

        return $this;
    }

    /**
     * Add item to ArrayOfdouble value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \ArrayType\ArrayOfdouble $item
     *
     * @return \ArrayType\ArrayOfArrayOfdouble
     */
    public function addToArrayOfdouble(\ArrayType\ArrayOfdouble $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \ArrayType\ArrayOfdouble) {
            throw new \InvalidArgumentException(sprintf('The ArrayOfdouble property can only contain items of \ArrayType\ArrayOfdouble, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->ArrayOfdouble[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \ArrayType\ArrayOfdouble|null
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
     * @return \ArrayType\ArrayOfdouble|null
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
     * @return \ArrayType\ArrayOfdouble|null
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
     * @return \ArrayType\ArrayOfdouble|null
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
     * @return \ArrayType\ArrayOfdouble|null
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
     * @return string ArrayOfdouble
     */
    public function getAttributeName()
    {
        return 'ArrayOfdouble';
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
     * @return \ArrayType\ArrayOfArrayOfdouble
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
