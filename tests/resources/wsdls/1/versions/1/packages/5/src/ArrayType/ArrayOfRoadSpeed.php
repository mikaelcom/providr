<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfRoadSpeed ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfRoadSpeed.
 */
class ArrayOfRoadSpeed extends AbstractStructArrayBase
{
    /**
     * The RoadSpeed
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\RoadSpeed[]
     */
    public $RoadSpeed;

    /**
     * Constructor method for ArrayOfRoadSpeed.
     *
     * @uses ArrayOfRoadSpeed::setRoadSpeed()
     *
     * @param \StructType\RoadSpeed[] $roadSpeed
     */
    public function __construct(array $roadSpeed = [])
    {
        $this
            ->setRoadSpeed($roadSpeed);
    }

    /**
     * Get RoadSpeed value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\RoadSpeed[]|null
     */
    public function getRoadSpeed()
    {
        return isset($this->RoadSpeed) ? $this->RoadSpeed : null;
    }

    /**
     * Set RoadSpeed value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\RoadSpeed[] $roadSpeed
     *
     * @return \ArrayType\ArrayOfRoadSpeed
     */
    public function setRoadSpeed(array $roadSpeed = [])
    {
        foreach ($roadSpeed as $arrayOfRoadSpeedRoadSpeedItem) {
            // validation for constraint: itemType
            if (!$arrayOfRoadSpeedRoadSpeedItem instanceof \StructType\RoadSpeed) {
                throw new \InvalidArgumentException(sprintf('The RoadSpeed property can only contain items of \StructType\RoadSpeed, "%s" given', is_object($arrayOfRoadSpeedRoadSpeedItem) ? get_class($arrayOfRoadSpeedRoadSpeedItem) : gettype($arrayOfRoadSpeedRoadSpeedItem)), __LINE__);
            }
        }
        if (is_null($roadSpeed) || (is_array($roadSpeed) && empty($roadSpeed))) {
            unset($this->RoadSpeed);
        } else {
            $this->RoadSpeed = $roadSpeed;
        }

        return $this;
    }

    /**
     * Add item to RoadSpeed value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\RoadSpeed $item
     *
     * @return \ArrayType\ArrayOfRoadSpeed
     */
    public function addToRoadSpeed(\StructType\RoadSpeed $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\RoadSpeed) {
            throw new \InvalidArgumentException(sprintf('The RoadSpeed property can only contain items of \StructType\RoadSpeed, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->RoadSpeed[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\RoadSpeed|null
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
     * @return \StructType\RoadSpeed|null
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
     * @return \StructType\RoadSpeed|null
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
     * @return \StructType\RoadSpeed|null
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
     * @return \StructType\RoadSpeed|null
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
     * @return string RoadSpeed
     */
    public function getAttributeName()
    {
        return 'RoadSpeed';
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
     * @return \ArrayType\ArrayOfRoadSpeed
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
