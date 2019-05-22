<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfRouteLabelOptions ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfRouteLabelOptions.
 */
class ArrayOfRouteLabelOptions extends AbstractStructArrayBase
{
    /**
     * The RouteLabelOptions
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\RouteLabelOptions[]
     */
    public $RouteLabelOptions;

    /**
     * Constructor method for ArrayOfRouteLabelOptions.
     *
     * @uses ArrayOfRouteLabelOptions::setRouteLabelOptions()
     *
     * @param \StructType\RouteLabelOptions[] $routeLabelOptions
     */
    public function __construct(array $routeLabelOptions = [])
    {
        $this
            ->setRouteLabelOptions($routeLabelOptions);
    }

    /**
     * Get RouteLabelOptions value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\RouteLabelOptions[]|null
     */
    public function getRouteLabelOptions()
    {
        return isset($this->RouteLabelOptions) ? $this->RouteLabelOptions : null;
    }

    /**
     * Set RouteLabelOptions value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\RouteLabelOptions[] $routeLabelOptions
     *
     * @return \ArrayType\ArrayOfRouteLabelOptions
     */
    public function setRouteLabelOptions(array $routeLabelOptions = [])
    {
        foreach ($routeLabelOptions as $arrayOfRouteLabelOptionsRouteLabelOptionsItem) {
            // validation for constraint: itemType
            if (!$arrayOfRouteLabelOptionsRouteLabelOptionsItem instanceof \StructType\RouteLabelOptions) {
                throw new \InvalidArgumentException(sprintf('The RouteLabelOptions property can only contain items of \StructType\RouteLabelOptions, "%s" given', is_object($arrayOfRouteLabelOptionsRouteLabelOptionsItem) ? get_class($arrayOfRouteLabelOptionsRouteLabelOptionsItem) : gettype($arrayOfRouteLabelOptionsRouteLabelOptionsItem)), __LINE__);
            }
        }
        if (is_null($routeLabelOptions) || (is_array($routeLabelOptions) && empty($routeLabelOptions))) {
            unset($this->RouteLabelOptions);
        } else {
            $this->RouteLabelOptions = $routeLabelOptions;
        }

        return $this;
    }

    /**
     * Add item to RouteLabelOptions value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\RouteLabelOptions $item
     *
     * @return \ArrayType\ArrayOfRouteLabelOptions
     */
    public function addToRouteLabelOptions(\StructType\RouteLabelOptions $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\RouteLabelOptions) {
            throw new \InvalidArgumentException(sprintf('The RouteLabelOptions property can only contain items of \StructType\RouteLabelOptions, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->RouteLabelOptions[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\RouteLabelOptions|null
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
     * @return \StructType\RouteLabelOptions|null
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
     * @return \StructType\RouteLabelOptions|null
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
     * @return \StructType\RouteLabelOptions|null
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
     * @return \StructType\RouteLabelOptions|null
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
     * @return string RouteLabelOptions
     */
    public function getAttributeName()
    {
        return 'RouteLabelOptions';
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
     * @return \ArrayType\ArrayOfRouteLabelOptions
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
