<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfAFLink ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfAFLink.
 */
class ArrayOfAFLink extends AbstractStructArrayBase
{
    /**
     * The AFLink
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\AFLink[]
     */
    public $AFLink;

    /**
     * Constructor method for ArrayOfAFLink.
     *
     * @uses ArrayOfAFLink::setAFLink()
     *
     * @param \StructType\AFLink[] $aFLink
     */
    public function __construct(array $aFLink = [])
    {
        $this
            ->setAFLink($aFLink);
    }

    /**
     * Get AFLink value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\AFLink[]|null
     */
    public function getAFLink()
    {
        return isset($this->AFLink) ? $this->AFLink : null;
    }

    /**
     * Set AFLink value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\AFLink[] $aFLink
     *
     * @return \ArrayType\ArrayOfAFLink
     */
    public function setAFLink(array $aFLink = [])
    {
        foreach ($aFLink as $arrayOfAFLinkAFLinkItem) {
            // validation for constraint: itemType
            if (!$arrayOfAFLinkAFLinkItem instanceof \StructType\AFLink) {
                throw new \InvalidArgumentException(sprintf('The AFLink property can only contain items of \StructType\AFLink, "%s" given', is_object($arrayOfAFLinkAFLinkItem) ? get_class($arrayOfAFLinkAFLinkItem) : gettype($arrayOfAFLinkAFLinkItem)), __LINE__);
            }
        }
        if (is_null($aFLink) || (is_array($aFLink) && empty($aFLink))) {
            unset($this->AFLink);
        } else {
            $this->AFLink = $aFLink;
        }

        return $this;
    }

    /**
     * Add item to AFLink value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\AFLink $item
     *
     * @return \ArrayType\ArrayOfAFLink
     */
    public function addToAFLink(\StructType\AFLink $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\AFLink) {
            throw new \InvalidArgumentException(sprintf('The AFLink property can only contain items of \StructType\AFLink, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->AFLink[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\AFLink|null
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
     * @return \StructType\AFLink|null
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
     * @return \StructType\AFLink|null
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
     * @return \StructType\AFLink|null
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
     * @return \StructType\AFLink|null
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
     * @return string AFLink
     */
    public function getAttributeName()
    {
        return 'AFLink';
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
     * @return \ArrayType\ArrayOfAFLink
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
