<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfPOIAlongRouteMatch ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfPOIAlongRouteMatch.
 */
class ArrayOfPOIAlongRouteMatch extends AbstractStructArrayBase
{
    /**
     * The POIAlongRouteMatch
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\POIAlongRouteMatch[]
     */
    public $POIAlongRouteMatch;

    /**
     * Constructor method for ArrayOfPOIAlongRouteMatch.
     *
     * @uses ArrayOfPOIAlongRouteMatch::setPOIAlongRouteMatch()
     *
     * @param \StructType\POIAlongRouteMatch[] $pOIAlongRouteMatch
     */
    public function __construct(array $pOIAlongRouteMatch = [])
    {
        $this
            ->setPOIAlongRouteMatch($pOIAlongRouteMatch);
    }

    /**
     * Get POIAlongRouteMatch value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\POIAlongRouteMatch[]|null
     */
    public function getPOIAlongRouteMatch()
    {
        return isset($this->POIAlongRouteMatch) ? $this->POIAlongRouteMatch : null;
    }

    /**
     * Set POIAlongRouteMatch value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\POIAlongRouteMatch[] $pOIAlongRouteMatch
     *
     * @return \ArrayType\ArrayOfPOIAlongRouteMatch
     */
    public function setPOIAlongRouteMatch(array $pOIAlongRouteMatch = [])
    {
        foreach ($pOIAlongRouteMatch as $arrayOfPOIAlongRouteMatchPOIAlongRouteMatchItem) {
            // validation for constraint: itemType
            if (!$arrayOfPOIAlongRouteMatchPOIAlongRouteMatchItem instanceof \StructType\POIAlongRouteMatch) {
                throw new \InvalidArgumentException(sprintf('The POIAlongRouteMatch property can only contain items of \StructType\POIAlongRouteMatch, "%s" given', is_object($arrayOfPOIAlongRouteMatchPOIAlongRouteMatchItem) ? get_class($arrayOfPOIAlongRouteMatchPOIAlongRouteMatchItem) : gettype($arrayOfPOIAlongRouteMatchPOIAlongRouteMatchItem)), __LINE__);
            }
        }
        if (is_null($pOIAlongRouteMatch) || (is_array($pOIAlongRouteMatch) && empty($pOIAlongRouteMatch))) {
            unset($this->POIAlongRouteMatch);
        } else {
            $this->POIAlongRouteMatch = $pOIAlongRouteMatch;
        }

        return $this;
    }

    /**
     * Add item to POIAlongRouteMatch value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\POIAlongRouteMatch $item
     *
     * @return \ArrayType\ArrayOfPOIAlongRouteMatch
     */
    public function addToPOIAlongRouteMatch(\StructType\POIAlongRouteMatch $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\POIAlongRouteMatch) {
            throw new \InvalidArgumentException(sprintf('The POIAlongRouteMatch property can only contain items of \StructType\POIAlongRouteMatch, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->POIAlongRouteMatch[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\POIAlongRouteMatch|null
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
     * @return \StructType\POIAlongRouteMatch|null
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
     * @return \StructType\POIAlongRouteMatch|null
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
     * @return \StructType\POIAlongRouteMatch|null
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
     * @return \StructType\POIAlongRouteMatch|null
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
     * @return string POIAlongRouteMatch
     */
    public function getAttributeName()
    {
        return 'POIAlongRouteMatch';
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
     * @return \ArrayType\ArrayOfPOIAlongRouteMatch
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
