<?php

namespace ArrayType;

use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfRoadReportLine ArrayType
 * Meta informations extracted from the WSDL
 * - nillable: true
 * - type: tns:ArrayOfRoadReportLine.
 */
class ArrayOfRoadReportLine extends AbstractStructArrayBase
{
    /**
     * The RoadReportLine
     * Meta informations extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true.
     *
     * @var \StructType\RoadReportLine[]
     */
    public $RoadReportLine;

    /**
     * Constructor method for ArrayOfRoadReportLine.
     *
     * @uses ArrayOfRoadReportLine::setRoadReportLine()
     *
     * @param \StructType\RoadReportLine[] $roadReportLine
     */
    public function __construct(array $roadReportLine = [])
    {
        $this
            ->setRoadReportLine($roadReportLine);
    }

    /**
     * Get RoadReportLine value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0).
     *
     * @return \StructType\RoadReportLine[]|null
     */
    public function getRoadReportLine()
    {
        return isset($this->RoadReportLine) ? $this->RoadReportLine : null;
    }

    /**
     * Set RoadReportLine value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\RoadReportLine[] $roadReportLine
     *
     * @return \ArrayType\ArrayOfRoadReportLine
     */
    public function setRoadReportLine(array $roadReportLine = [])
    {
        foreach ($roadReportLine as $arrayOfRoadReportLineRoadReportLineItem) {
            // validation for constraint: itemType
            if (!$arrayOfRoadReportLineRoadReportLineItem instanceof \StructType\RoadReportLine) {
                throw new \InvalidArgumentException(sprintf('The RoadReportLine property can only contain items of \StructType\RoadReportLine, "%s" given', is_object($arrayOfRoadReportLineRoadReportLineItem) ? get_class($arrayOfRoadReportLineRoadReportLineItem) : gettype($arrayOfRoadReportLineRoadReportLineItem)), __LINE__);
            }
        }
        if (is_null($roadReportLine) || (is_array($roadReportLine) && empty($roadReportLine))) {
            unset($this->RoadReportLine);
        } else {
            $this->RoadReportLine = $roadReportLine;
        }

        return $this;
    }

    /**
     * Add item to RoadReportLine value.
     *
     * @throws \InvalidArgumentException
     *
     * @param \StructType\RoadReportLine $item
     *
     * @return \ArrayType\ArrayOfRoadReportLine
     */
    public function addToRoadReportLine(\StructType\RoadReportLine $item)
    {
        // validation for constraint: itemType
        if (!$item instanceof \StructType\RoadReportLine) {
            throw new \InvalidArgumentException(sprintf('The RoadReportLine property can only contain items of \StructType\RoadReportLine, "%s" given', is_object($item) ? get_class($item) : gettype($item)), __LINE__);
        }
        $this->RoadReportLine[] = $item;

        return $this;
    }

    /**
     * Returns the current element.
     *
     * @see AbstractStructArrayBase::current()
     *
     * @return \StructType\RoadReportLine|null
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
     * @return \StructType\RoadReportLine|null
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
     * @return \StructType\RoadReportLine|null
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
     * @return \StructType\RoadReportLine|null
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
     * @return \StructType\RoadReportLine|null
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
     * @return string RoadReportLine
     */
    public function getAttributeName()
    {
        return 'RoadReportLine';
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
     * @return \ArrayType\ArrayOfRoadReportLine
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
