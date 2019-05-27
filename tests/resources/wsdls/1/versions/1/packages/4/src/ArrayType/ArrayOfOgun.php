<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfOgun ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfOgun.
 */
class ArrayOfOgun extends AbstractStructArrayBase
{
    /**
     * The Ogun
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\Ogun[]
     */
    public $Ogun;

    /**
     * Constructor method for ArrayOfOgun.
     *
     * @uses ArrayOfOgun::setOgun()
     *
     * @param \StructType\Ogun[] $ogun
     */
    public function __construct(array $ogun = [])
    {
        $this
            ->setOgun($ogun);
    }

    /**
     * Get Ogun value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\Ogun[]|null
     */
    public function getOgun()
    {
        return isset($this->Ogun) ? $this->Ogun : null;
    }

    /**
     * Set Ogun value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\Ogun[] $ogun
     *
     * @return \ArrayType\ArrayOfOgun
     */
    public function setOgun(array $ogun = [])
    {
        foreach ($ogun as $arrayOfOgunOgunItem) {
            // validation for constraint: itemType
            if (!$arrayOfOgunOgunItem instanceof \StructType\Ogun) {
                throw new \InvalidArgumentException(sprintf('The Ogun property can only contain items of \StructType\Ogun, "%s" given', is_object($arrayOfOgunOgunItem) ? get_class($arrayOfOgunOgunItem) : gettype($arrayOfOgunOgunItem)), __LINE__);
            }
        }
        if (is_null($ogun) || (is_array($ogun) && empty($ogun))) {
            unset($this->Ogun);
        } else {
            $this->Ogun = $ogun;
        }

        return $this;
    }

    /**
     * Add item to Ogun value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\Ogun $item
     *
     * @return \ArrayType\ArrayOfOgun
     */
    public function addToOgun(\StructType\Ogun $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\Ogun) {
            throw new \InvalidArgumentException(sprintf('The Ogun property can only contain items of \StructType\Ogun, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->Ogun[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\Ogun|null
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
     * @return \StructType\Ogun|null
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
     * @return \StructType\Ogun|null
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
     * @return \StructType\Ogun|null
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
     * @return \StructType\Ogun|null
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
     * @return string Ogun
     */
    public function getAttributeName()
    {
        return 'Ogun';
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
     * @return \ArrayType\ArrayOfOgun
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
