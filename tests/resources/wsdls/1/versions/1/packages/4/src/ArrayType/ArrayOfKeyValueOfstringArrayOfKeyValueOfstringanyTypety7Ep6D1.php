<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for
 * ArrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1.
 */
class ArrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 extends AbstractStructArrayBase
{
    /**
     * The KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1[]
     */
    public $KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1;

    /**
     * Constructor method for
     * ArrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1.
     *
     * @uses ArrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1::setKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1()
     *
     * @param \StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1[] $keyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1
     */
    public function __construct(array $keyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 = [])
    {
        $this
            ->setKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1($keyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1);
    }

    /**
     * Get KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 value.
     *
     * @return \StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1[]|null
     */
    public function getKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1()
    {
        return $this->KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1;
    }

    /**
     * Set KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1[] $keyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1
     *
     * @return \ArrayType\ArrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1
     */
    public function setKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1(array $keyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 = [])
    {
        foreach ($keyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 as $arrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1Item) {
            // validation for constraint: itemType
            if (!$arrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1Item instanceof \StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1) {
                throw new \InvalidArgumentException(sprintf('The KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 property can only contain items of \StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1, "%s" given', is_object($arrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1Item) ? get_class($arrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1Item) : gettype($arrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1Item)), __LINE__);
            }
        }
        $this->KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 = $keyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1;

        return $this;
    }

    /**
     * Add item to KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 $item
     *
     * @return \ArrayType\ArrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1
     */
    public function addToKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1(\StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1) {
            throw new \InvalidArgumentException(sprintf('The KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1 property can only contain items of \StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1|null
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
     * @return \StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1|null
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
     * @return \StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1|null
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
     * @return \StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1|null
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
     * @return \StructType\KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1|null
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
     * @return string KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1
     */
    public function getAttributeName()
    {
        return 'KeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1';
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
     * @return \ArrayType\ArrayOfKeyValueOfstringArrayOfKeyValueOfstringanyTypety7Ep6D1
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
