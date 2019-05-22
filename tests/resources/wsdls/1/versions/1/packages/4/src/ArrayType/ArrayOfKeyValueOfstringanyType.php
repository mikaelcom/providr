<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfKeyValueOfstringanyType ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfKeyValueOfstringanyType.
 */
class ArrayOfKeyValueOfstringanyType extends AbstractStructArrayBase
{
    /**
     * The KeyValueOfstringanyType
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var \StructType\KeyValueOfstringanyType[]
     */
    public $KeyValueOfstringanyType;

    /**
     * Constructor method for ArrayOfKeyValueOfstringanyType.
     *
     * @uses ArrayOfKeyValueOfstringanyType::setKeyValueOfstringanyType()
     *
     * @param \StructType\KeyValueOfstringanyType[] $keyValueOfstringanyType
     */
    public function __construct(array $keyValueOfstringanyType = [])
    {
        $this
            ->setKeyValueOfstringanyType($keyValueOfstringanyType);
    }

    /**
     * Get KeyValueOfstringanyType value.
     *
     * @return \StructType\KeyValueOfstringanyType[]|null
     */
    public function getKeyValueOfstringanyType()
    {
        return $this->KeyValueOfstringanyType;
    }

    /**
     * Set KeyValueOfstringanyType value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KeyValueOfstringanyType[] $keyValueOfstringanyType
     *
     * @return \ArrayType\ArrayOfKeyValueOfstringanyType
     */
    public function setKeyValueOfstringanyType(array $keyValueOfstringanyType = [])
    {
        foreach ($keyValueOfstringanyType as $arrayOfKeyValueOfstringanyTypeKeyValueOfstringanyTypeItem) {
            // validation for constraint: itemType
            if (!$arrayOfKeyValueOfstringanyTypeKeyValueOfstringanyTypeItem instanceof \StructType\KeyValueOfstringanyType) {
                throw new \InvalidArgumentException(sprintf('The KeyValueOfstringanyType property can only contain items of \StructType\KeyValueOfstringanyType, "%s" given', is_object($arrayOfKeyValueOfstringanyTypeKeyValueOfstringanyTypeItem) ? get_class($arrayOfKeyValueOfstringanyTypeKeyValueOfstringanyTypeItem) : gettype($arrayOfKeyValueOfstringanyTypeKeyValueOfstringanyTypeItem)), __LINE__);
            }
        }
        $this->KeyValueOfstringanyType = $keyValueOfstringanyType;

        return $this;
    }

    /**
     * Add item to KeyValueOfstringanyType value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\KeyValueOfstringanyType $item
     *
     * @return \ArrayType\ArrayOfKeyValueOfstringanyType
     */
    public function addToKeyValueOfstringanyType(\StructType\KeyValueOfstringanyType $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\KeyValueOfstringanyType) {
            throw new \InvalidArgumentException(sprintf('The KeyValueOfstringanyType property can only contain items of \StructType\KeyValueOfstringanyType, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->KeyValueOfstringanyType[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\KeyValueOfstringanyType|null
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
     * @return \StructType\KeyValueOfstringanyType|null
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
     * @return \StructType\KeyValueOfstringanyType|null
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
     * @return \StructType\KeyValueOfstringanyType|null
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
     * @return \StructType\KeyValueOfstringanyType|null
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
     * @return string KeyValueOfstringanyType
     */
    public function getAttributeName()
    {
        return 'KeyValueOfstringanyType';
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
     * @return \ArrayType\ArrayOfKeyValueOfstringanyType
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
