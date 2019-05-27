<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfAFSet ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfAFSet.
 */
class ArrayOfAFSet extends AbstractStructArrayBase
{
    /**
     * The AFSet
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\AFSet[]
     */
    public $AFSet;

    /**
     * Constructor method for ArrayOfAFSet.
     *
     * @uses ArrayOfAFSet::setAFSet()
     *
     * @param \StructType\AFSet[] $aFSet
     */
    public function __construct(array $aFSet = [])
    {
        $this
            ->setAFSet($aFSet);
    }

    /**
     * Get AFSet value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\AFSet[]|null
     */
    public function getAFSet()
    {
        return isset($this->AFSet) ? $this->AFSet : null;
    }

    /**
     * Set AFSet value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\AFSet[] $aFSet
     *
     * @return \ArrayType\ArrayOfAFSet
     */
    public function setAFSet(array $aFSet = [])
    {
        foreach ($aFSet as $arrayOfAFSetAFSetItem) {
            // validation for constraint: itemType
            if (!$arrayOfAFSetAFSetItem instanceof \StructType\AFSet) {
                throw new \InvalidArgumentException(sprintf('The AFSet property can only contain items of \StructType\AFSet, "%s" given', is_object($arrayOfAFSetAFSetItem) ? get_class($arrayOfAFSetAFSetItem) : gettype($arrayOfAFSetAFSetItem)), __LINE__);
            }
        }
        if (is_null($aFSet) || (is_array($aFSet) && empty($aFSet))) {
            unset($this->AFSet);
        } else {
            $this->AFSet = $aFSet;
        }

        return $this;
    }

    /**
     * Add item to AFSet value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\AFSet $item
     *
     * @return \ArrayType\ArrayOfAFSet
     */
    public function addToAFSet(\StructType\AFSet $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\AFSet) {
            throw new \InvalidArgumentException(sprintf('The AFSet property can only contain items of \StructType\AFSet, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->AFSet[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\AFSet|null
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
     * @return \StructType\AFSet|null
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
     * @return \StructType\AFSet|null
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
     * @return \StructType\AFSet|null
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
     * @return \StructType\AFSet|null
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
     * @return string AFSet
     */
    public function getAttributeName()
    {
        return 'AFSet';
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
     * @return \ArrayType\ArrayOfAFSet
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
