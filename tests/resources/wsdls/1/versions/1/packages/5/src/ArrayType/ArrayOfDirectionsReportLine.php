<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfDirectionsReportLine ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfDirectionsReportLine.
 */
class ArrayOfDirectionsReportLine extends AbstractStructArrayBase
{
    /**
     * The DirectionsReportLine
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\DirectionsReportLine[]
     */
    public $DirectionsReportLine;

    /**
     * Constructor method for ArrayOfDirectionsReportLine.
     *
     * @uses ArrayOfDirectionsReportLine::setDirectionsReportLine()
     *
     * @param \StructType\DirectionsReportLine[] $directionsReportLine
     */
    public function __construct(array $directionsReportLine = [])
    {
        $this
            ->setDirectionsReportLine($directionsReportLine);
    }

    /**
     * Get DirectionsReportLine value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\DirectionsReportLine[]|null
     */
    public function getDirectionsReportLine()
    {
        return isset($this->DirectionsReportLine) ? $this->DirectionsReportLine : null;
    }

    /**
     * Set DirectionsReportLine value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\DirectionsReportLine[] $directionsReportLine
     *
     * @return \ArrayType\ArrayOfDirectionsReportLine
     */
    public function setDirectionsReportLine(array $directionsReportLine = [])
    {
        foreach ($directionsReportLine as $arrayOfDirectionsReportLineDirectionsReportLineItem) {
            // validation for constraint: itemType
            if (!$arrayOfDirectionsReportLineDirectionsReportLineItem instanceof \StructType\DirectionsReportLine) {
                throw new \InvalidArgumentException(sprintf('The DirectionsReportLine property can only contain items of \StructType\DirectionsReportLine, "%s" given', is_object($arrayOfDirectionsReportLineDirectionsReportLineItem) ? get_class($arrayOfDirectionsReportLineDirectionsReportLineItem) : gettype($arrayOfDirectionsReportLineDirectionsReportLineItem)), __LINE__);
            }
        }
        if (is_null($directionsReportLine) || (is_array($directionsReportLine) && empty($directionsReportLine))) {
            unset($this->DirectionsReportLine);
        } else {
            $this->DirectionsReportLine = $directionsReportLine;
        }

        return $this;
    }

    /**
     * Add item to DirectionsReportLine value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\DirectionsReportLine $item
     *
     * @return \ArrayType\ArrayOfDirectionsReportLine
     */
    public function addToDirectionsReportLine(\StructType\DirectionsReportLine $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\DirectionsReportLine) {
            throw new \InvalidArgumentException(sprintf('The DirectionsReportLine property can only contain items of \StructType\DirectionsReportLine, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->DirectionsReportLine[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\DirectionsReportLine|null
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
     * @return \StructType\DirectionsReportLine|null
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
     * @return \StructType\DirectionsReportLine|null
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
     * @return \StructType\DirectionsReportLine|null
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
     * @return \StructType\DirectionsReportLine|null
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
     * @return string DirectionsReportLine
     */
    public function getAttributeName()
    {
        return 'DirectionsReportLine';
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
     * @return \ArrayType\ArrayOfDirectionsReportLine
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
