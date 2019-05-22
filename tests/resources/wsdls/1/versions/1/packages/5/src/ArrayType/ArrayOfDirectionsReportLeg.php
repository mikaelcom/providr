<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfDirectionsReportLeg ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfDirectionsReportLeg.
 */
class ArrayOfDirectionsReportLeg extends AbstractStructArrayBase
{
    /**
     * The DirectionsReportLeg
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\DirectionsReportLeg[]
     */
    public $DirectionsReportLeg;

    /**
     * Constructor method for ArrayOfDirectionsReportLeg.
     *
     * @uses ArrayOfDirectionsReportLeg::setDirectionsReportLeg()
     *
     * @param \StructType\DirectionsReportLeg[] $directionsReportLeg
     */
    public function __construct(array $directionsReportLeg = [])
    {
        $this
            ->setDirectionsReportLeg($directionsReportLeg);
    }

    /**
     * Get DirectionsReportLeg value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\DirectionsReportLeg[]|null
     */
    public function getDirectionsReportLeg()
    {
        return isset($this->DirectionsReportLeg) ? $this->DirectionsReportLeg : null;
    }

    /**
     * Set DirectionsReportLeg value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\DirectionsReportLeg[] $directionsReportLeg
     *
     * @return \ArrayType\ArrayOfDirectionsReportLeg
     */
    public function setDirectionsReportLeg(array $directionsReportLeg = [])
    {
        foreach ($directionsReportLeg as $arrayOfDirectionsReportLegDirectionsReportLegItem) {
            // validation for constraint: itemType
            if (!$arrayOfDirectionsReportLegDirectionsReportLegItem instanceof \StructType\DirectionsReportLeg) {
                throw new \InvalidArgumentException(sprintf('The DirectionsReportLeg property can only contain items of \StructType\DirectionsReportLeg, "%s" given', is_object($arrayOfDirectionsReportLegDirectionsReportLegItem) ? get_class($arrayOfDirectionsReportLegDirectionsReportLegItem) : gettype($arrayOfDirectionsReportLegDirectionsReportLegItem)), __LINE__);
            }
        }
        if (is_null($directionsReportLeg) || (is_array($directionsReportLeg) && empty($directionsReportLeg))) {
            unset($this->DirectionsReportLeg);
        } else {
            $this->DirectionsReportLeg = $directionsReportLeg;
        }

        return $this;
    }

    /**
     * Add item to DirectionsReportLeg value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\DirectionsReportLeg $item
     *
     * @return \ArrayType\ArrayOfDirectionsReportLeg
     */
    public function addToDirectionsReportLeg(\StructType\DirectionsReportLeg $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\DirectionsReportLeg) {
            throw new \InvalidArgumentException(sprintf('The DirectionsReportLeg property can only contain items of \StructType\DirectionsReportLeg, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->DirectionsReportLeg[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\DirectionsReportLeg|null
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
     * @return \StructType\DirectionsReportLeg|null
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
     * @return \StructType\DirectionsReportLeg|null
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
     * @return \StructType\DirectionsReportLeg|null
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
     * @return \StructType\DirectionsReportLeg|null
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
     * @return string DirectionsReportLeg
     */
    public function getAttributeName()
    {
        return 'DirectionsReportLeg';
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
     * @return \ArrayType\ArrayOfDirectionsReportLeg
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
