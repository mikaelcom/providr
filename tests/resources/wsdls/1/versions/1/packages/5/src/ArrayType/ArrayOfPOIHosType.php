<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfPOIHosType ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfPOIHosType.
 */
class ArrayOfPOIHosType extends AbstractStructArrayBase
{
    /**
     * The POIHosType
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0.
     *
     * @var string[]
     */
    public $POIHosType;

    /**
     * Constructor method for ArrayOfPOIHosType.
     *
     * @uses ArrayOfPOIHosType::setPOIHosType()
     *
     * @param string[] $pOIHosType
     */
    public function __construct(array $pOIHosType = [])
    {
        $this
            ->setPOIHosType($pOIHosType);
    }

    /**
     * Get POIHosType value.
     *
     * @return string[]|null
     */
    public function getPOIHosType()
    {
        return $this->POIHosType;
    }

    /**
     * Set POIHosType value.
     *
     * @throws \InvalidArgumentException
     *
     * @param string[] $pOIHosType
     *
     * @return \ArrayType\ArrayOfPOIHosType
     */
    public function setPOIHosType(array $pOIHosType = [])
    {
        $invalidValues = [];
        foreach ($pOIHosType as $arrayOfPOIHosTypePOIHosTypeItem) {
            if (!\EnumType\POIHosType::valueIsValid($arrayOfPOIHosTypePOIHosTypeItem)) {
                $invalidValues[] = var_export($arrayOfPOIHosTypePOIHosTypeItem);
            }
        }
        if (!empty($invalidValues)) {
            throw new \InvalidArgumentException(sprintf('Value(s) "%s" is/are invalid, please use one of: %s', implode(', ', $invalidValues), implode(', ', \EnumType\POIHosType::getValidValues())), __LINE__);
        }
        $this->POIHosType = $pOIHosType;

        return $this;
    }

    /**
     * Add item to POIHosType value.
     *
     * @uses \EnumType\POIHosType::valueIsValid()
     * @uses \EnumType\POIHosType::getValidValues()
     *
     * @throws \InvalidArgumentException
     *
     * @param string $item
     *
     * @return \ArrayType\ArrayOfPOIHosType
     */
    public function addToPOIHosType($item)
    {
        // validation for constraint: enumeration
        if (!\EnumType\POIHosType::valueIsValid($item)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $item, implode(', ', \EnumType\POIHosType::getValidValues())), __LINE__);
        }
        $this->POIHosType[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return string|null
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
     * @return string|null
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
     * @return string|null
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
     * @return string|null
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
     * @return string|null
     */
    public function offsetGet($offset)
    {
        return parent::offsetGet($offset);
    }

    /**
     * Add element to array.
     *
     * @see AbstractStructArrayBase::add()
     *
     * @throws \InvalidArgumentException
     *
     * @uses \EnumType\POIHosType::valueIsValid()
     *
     * @param string $item
     *
     * @return \ArrayType\ArrayOfPOIHosType
     */
    public function add($item)
    {
        if (!\EnumType\POIHosType::valueIsValid($item)) {
            throw new \InvalidArgumentException(sprintf('Value "%s" is invalid, please use one of: %s', $item, implode(', ', \EnumType\POIHosType::getValidValues())), __LINE__);
        }

        return parent::add($item);
    }

    /**
     * Returns the attribute name.
     *
     * @see AbstractStructArrayBase::getAttributeName()
     *
     * @return string POIHosType
     */
    public function getAttributeName()
    {
        return 'POIHosType';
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
     * @return \ArrayType\ArrayOfPOIHosType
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
